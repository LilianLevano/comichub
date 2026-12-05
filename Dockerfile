# syntax=docker/dockerfile:1

FROM php:8.4-apache

RUN apt-get update \
    && apt-get install -y --no-install-recommends unzip \
    && rm -rf /var/lib/apt/lists/* \
    && docker-php-ext-install opcache
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# PHP: production defaults + OPcache (the code never changes inside a built image)
RUN mv "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"
COPY <<'EOF' /usr/local/etc/php/conf.d/zz-comichub.ini
expose_php = Off
memory_limit = 256M
upload_max_filesize = 4M
post_max_size = 8M
realpath_cache_size = 4096K
realpath_cache_ttl = 600

opcache.enable = 1
opcache.memory_consumption = 128
opcache.interned_strings_buffer = 16
opcache.max_accelerated_files = 20000
opcache.validate_timestamps = 0
EOF

# Apache: hide version, never run PHP from uploads, cache static files (+ gzip via mod_deflate)
COPY <<'EOF' /etc/apache2/conf-available/zz-comichub.conf
ServerName localhost
ServerTokens Prod
ServerSignature Off
TraceEnable Off

# Uploaded files (public/storage) are served as-is, never executed
<LocationMatch "^/storage/.*\.(?i:ph(p\d?|tml|ar|ps)|cgi|pl|py|sh)$">
    Require all denied
</LocationMatch>

# Dotfiles (except .well-known) are never served
<LocationMatch "/\.(?!well-known/)">
    Require all denied
</LocationMatch>

<IfModule mod_headers.c>
    Header set X-Content-Type-Options "nosniff"

    # Static files: cache in browsers and at the Cloudflare edge for a week
    <FilesMatch "\.(?i:ico|png|jpe?g|gif|webp|avif|svg|css|js|woff2?)$">
        Header set Cache-Control "public, max-age=604800"
    </FilesMatch>

    # Covers and avatars get a unique file name on every upload, so they never change
    <LocationMatch "^/storage/(covers|avatars)/">
        Header set Cache-Control "public, max-age=31536000, immutable"
    </LocationMatch>
</IfModule>
EOF

RUN a2enmod rewrite headers deflate \
    && a2enconf zz-comichub \
    && sed -i 's#/var/www/html#/var/www/html/public#g' /etc/apache2/sites-available/000-default.conf \
    && sed -i '/<Directory \/var\/www\/>/,/<\/Directory>/ s/AllowOverride None/AllowOverride All/' /etc/apache2/apache2.conf \
    && sed -i '/<Directory \/var\/www\/>/,/<\/Directory>/ s/Options Indexes FollowSymLinks/Options FollowSymLinks/' /etc/apache2/apache2.conf

# On start: build Laravel's config/route/view/event caches from the runtime env, then start Apache
COPY --chmod=755 <<'EOF' /usr/local/bin/comichub-entrypoint
#!/bin/sh
set -e

cd /var/www/html
mkdir -p storage/app/public storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs
php artisan optimize
chown -R www-data:www-data storage bootstrap/cache /data

exec docker-php-entrypoint "$@"
EOF

WORKDIR /var/www/html

COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --no-interaction --prefer-dist

COPY . .
RUN mkdir -p storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache /data \
    && touch /data/database.sqlite \
    && composer dump-autoload --optimize --no-dev \
    && php artisan storage:link \
    && chown -R www-data:www-data storage bootstrap/cache /data

HEALTHCHECK --interval=30s --timeout=5s --start-period=30s --retries=3 \
    CMD curl -fsS -o /dev/null http://localhost/up || exit 1

ENTRYPOINT ["comichub-entrypoint"]
CMD ["apache2-foreground"]
