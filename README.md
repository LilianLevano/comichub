# ComicHub

## Projectbeschrijving
ComicHub is een dynamische webapplicatie gebouwd met Laravel 13. 

Het platform laat gebruikers toe om comics te ontdekken, te delen en te bespreken. 
Bezoekers kunnen comics bladeren, categorieën en tags verkennen, FAQ's raadplegen en contact opnemen met de beheerder. Ingelogde gebruikers kunnen comics posten, liken en becommentariëren. Admins beheren alle content via een apart adminpaneel.

Het hele website werd gebouwd op een custom starter pack van onze leerkracht Backend Web. 

## Functionaliteiten

### Publiek (niet ingelogd)
- Comics bekijken en doorbladeren
- Categorieën en tags verkennen
- FAQ pagina raadplegen
- Gebruikersprofielen bekijken
- Contactformulier invullen

### Ingelogde gebruiker
- Account aanmaken en inloggen
- Eigen profiel bewerken (naam, bio, verjaardag, profielfoto)
- Comics posten
- Comics liken/unliken
- Commentaar plaatsen op comics
- FAQ vragen stellen

### Admin
- Volledig CRUD beheer van comics, categorieën, tags, FAQ's en gebruikers
- Gebruikers admin-rechten geven of afnemen
- Nieuwe gebruikers manueel aanmaken
- Email ontvangen bij contactformulier
- Email ontvangen bij nieuwe FAQ vraag dat via datzelfde email beantwoord kan worden

### Extra features
- Commentaarsysteem op comics
- Like/unlike systeem op comics
- Tag systeem met many-to-many relatie

---

## Technische vereisten — Implementatie

### Views

#### Minstens twee layouts
- **Publieke layout** : `resources/views/components/site-layout.blade.php`
- **Admin/gebruiker layout** : `resources/views/layouts/app.blade.php`
- **Guest layout** (login/register) : `resources/views/layouts/guest.blade.php`

#### Componenten
- Flash message : `resources/views/components/flash-message.blade.php`
- Navigatiebalk : `resources/views/components/site-layout-navigation.blade.php`
- Footer : `resources/views/components/site-layout-footer.blade.php`
- Knoppen : `resources/views/components/buttons/`
- Formuliervelden : `resources/views/components/form-fields/`
- Comic componenten : `resources/views/components/comics/`
- Gebruiker avatar : `resources/views/components/user/show-avatar-user.blade.php`

#### XSS bescherming
- Alle variabelen worden weergegeven via `{{ }}` (automatisch geëscaped door Blade)
- Voorbeeld : `resources/views/comics/index.blade.php`

#### CSRF bescherming
- `@csrf` aanwezig op alle formulieren
- Voorbeeld : `resources/views/comics/create.blade.php`

#### Client-side validatie
- HTML5 attributen (`required`, `maxlength`, `minlength`) op alle formulieren
- Voorbeeld : `resources/views/admin/comics/create.blade.php`

#### Control structures
- `@foreach`, `@if`, `@auth`, `@guest`, `@error`, `@forelse` gebruikt doorheen alle views
- Voorbeeld : `resources/views/comics/index.blade.php`

---

### Routes

#### Alle routes gebruiken controller methods
- Publieke routes : `routes/web.php`
- Auth routes : `routes/auth.php`

#### Middleware
- `auth` middleware op gebruikersroutes : `routes/web.php`
- `IsAdmin` middleware op adminroutes : `routes/web.php`

#### Gegroepeerde routes
```php
// Admin routes gegroepeerd met prefix, middleware en naam
Route::prefix('admin')->middleware(IsAdmin::class)->name('admin.')->group(function() {
    // routes/web.php
});
```

---

### Controllers

#### Resource controllers
- `App\Http\Controllers\Admin\ComicController` — CRUD comics (admin)
- `App\Http\Controllers\Admin\CategoryController` — CRUD categorieën
- `App\Http\Controllers\Admin\FaqController` — CRUD FAQ's
- `App\Http\Controllers\Admin\TagController` — CRUD tags
- `App\Http\Controllers\Admin\UserController` — CRUD gebruikers
- `App\Http\Controllers\ComicController` — publieke comics
- `App\Http\Controllers\FaqController` — publieke FAQ's
- `App\Http\Controllers\ContactController` — contactformulier

---

### Models & Relaties

#### Eloquent models
- `App\Models\User`
- `App\Models\Comic`
- `App\Models\Category`
- `App\Models\Tag`
- `App\Models\Faq`
- `App\Models\Comment`

#### One-to-many relaties
- `Category` → `Comic` : `app/Models/Category.php`
- `User` → `Comic` : `app/Models/User.php`
- `Comic` → `Comment` : `app/Models/Comic.php`
- `User` → `Comment` : `app/Models/User.php`

#### Many-to-many relaties
- `Comic` ↔ `Tag` (pivot tabel `comic_tag`) : `app/Models/Comic.php`
- `Comic` ↔ `User` likes (pivot tabel `comic_user_likes`) : `app/Models/Comic.php`

---

### Database

#### Migraties
- `database/migrations/`
- Uitvoeren via : `php artisan migrate:fresh --seed`

#### Seeders
- `database/seeders/DatabaseSeeder.php`
- Bevat : 10 gebruikers, 20 categorieën, 15 tags, 20 comics, 20 FAQ's

#### Default admin account
- **Username** : admin
- **Email** : admin@ehb.be
- **Password** : Password!321

#### Default gebruiker account
- **Username** : test
- **Email** : test@test.com
- **Password** : test

#### Read-only test admin
- **Email** : testadmin@test.com
- **Password** : Password1234
- Kan het adminpaneel bekijken, maar geen gegevens wijzigen

Deze wachtwoorden gelden enkel lokaal. In productie (ook in Docker) krijgen alle demo-accounts een willekeurig wachtwoord,
zie [Met Docker](#met-docker).

---

### Authenticatie

- Login / Logout : `app/Http/Controllers/Auth/AuthenticatedSessionController.php`
- Registratie : `app/Http/Controllers/Auth/RegisteredUserController.php`
- Wachtwoord vergeten : `app/Http/Controllers/Auth/PasswordResetLinkController.php`
- Wachtwoord resetten : `app/Http/Controllers/Auth/NewPasswordController.php`
- Remember me : aanwezig in loginformulier `resources/views/auth/login.blade.php`
- Admin middleware : `app/Http/Middleware/IsAdmin.php`

---

## Installatiehandleiding

De applicatie kan op twee manieren draaien:
- **Lokaal** met PHP, Composer en NPM (om te ontwikkelen)
- **Met Docker**, ook gebruikt voor de productieserver achter een Cloudflare Tunnel

### Lokaal (zonder Docker)

#### Vereisten
- PHP 8.4
- Composer
- Node.js & NPM

#### Stappen
Dit zijn commandos om in eender welk terminal uit te voeren. Het kan vanuit de IDE zelf zijn, maar ook de gewone PowerShell
applicatie in windows. 
1. **Repository klonen**

Clone deze repository in een bestand.

Windows:
```bash
mkdir comichub
cd comichub
git clone https://github.com/LilianLevano/comichub
```


2. **Dependencies installeren**
```bash
composer install
npm install
```

3. **Environment configureren**
```bash
cp .env.example .env
php artisan key:generate
```

4. **Database instellen**
```bash
php artisan migrate:fresh --seed
```

5. **Storage linken**
<br>Indien de storage nog niet gelinkt is
```bash
php artisan storage:link
```


#### Inloggen als admin
- **Email** : admin@ehb.be
- **Wachtwoord** : Password!321

### Met Docker

De repository bevat een `Dockerfile` en een `docker-compose.yml` die een productie-image bouwen:
PHP 8.4 met Apache, OPcache en een SQLite database. De frontend (Tailwind, Alpine.js, Tom Select) wordt via een CDN geladen,
dus Node.js en `npm run build` zijn niet nodig in de container.

#### Vereisten
- Docker met Docker Compose v2

#### Configuratie (`.env`)
Docker Compose leest de `.env` naast `docker-compose.yml`, maar enkel de variabelen die in `docker-compose.yml` staan
(de `.env` zelf wordt niet in de image gekopieerd). Database, sessies, cache en logs zijn al vastgelegd in `docker-compose.yml`
(`APP_ENV=production`, `APP_DEBUG=false`, SQLite, versleutelde sessies, logs naar stderr).

| Variabele | Verplicht | Uitleg |
|---|---|---|
| `APP_KEY` | ja | Applicatiesleutel (`base64:...`) |
| `APP_URL` | ja | Exacte URL van de site. Andere hostnamen worden geweigerd, en met `https://` worden alle links in HTTPS gegenereerd |
| `APP_PORT` | nee | Poort op de server, standaard `8001`. Enkel bereikbaar via `127.0.0.1` |
| `SESSION_SECURE_COOKIE` | nee | Standaard `true`. Op `false` zetten om lokaal via `http://` te testen |
| `LOG_LEVEL` | nee | Standaard `warning` |
| `MAIL_*` | nee | SMTP-gegevens (contactformulier, FAQ-vragen, wachtwoord resetten). Standaard `MAIL_MAILER=log` |
| `MAIL_ADMIN_ADDRESS` | nee | Adres dat de admin-mails ontvangt, valt terug op `MAIL_FROM_ADDRESS` |
| `COMPOSE_PROFILES` | nee | `cloudflare` om de Cloudflare Tunnel mee te starten |
| `CLOUDFLARE_TUNNEL_TOKEN` | met tunnel | Token van de Cloudflare Tunnel |

Een `APP_KEY` genereren (zonder lokale PHP):
```bash
docker compose run --rm comichub php artisan key:generate --show
```

#### Lokaal testen met Docker
1. **`.env` invullen**
```env
APP_KEY=base64:...
APP_URL=http://localhost:8001
SESSION_SECURE_COOKIE=false
```

2. **Image bouwen en starten**
```bash
docker compose up -d --build
```

3. **Database aanmaken** (de container draait in productie, dus `--force` is nodig)
```bash
docker compose exec comichub php artisan migrate --force
docker compose exec comichub php artisan db:seed --force
```

4. De site staat op http://localhost:8001

> In productie (`APP_ENV=production`, dus ook in Docker) krijgen alle demo-accounts van de seeder een willekeurig wachtwoord,
> omdat de demo-wachtwoorden publiek in deze repository staan. Maak zelf een admin aan (zie hieronder).

#### Admin aanmaken
```bash
docker compose exec comichub php artisan tinker
```
```php
App\Models\User::create(['name' => 'admin', 'email' => 'jij@voorbeeld.be', 'password' => 'een-sterk-wachtwoord', 'is_admin' => true]);

// Optioneel: de read-only test admin een gekend wachtwoord geven (hij kan het adminpaneel bekijken maar niets wijzigen)
App\Models\User::firstWhere('email', 'testadmin@test.com')->update(['password' => 'een-ander-wachtwoord']);
```

#### Productie achter een Cloudflare Tunnel
De container luistert enkel op `127.0.0.1`: het publieke verkeer komt binnen via de `cloudflared` container,
die een uitgaande verbinding met Cloudflare opent. Er moet dus geen poort opengezet worden op de server.

1. **Tunnel aanmaken** in het Cloudflare Zero Trust dashboard (*Networks → Tunnels*), type `cloudflared`, en het token kopiëren.
   Voeg een *public hostname* toe (bv. `comichub.jouwdomein.be`) met als service `http://comichub:80`.

2. **`.env` op de server**
```env
APP_KEY=base64:...
APP_URL=https://comichub.jouwdomein.be
COMPOSE_PROFILES=cloudflare
CLOUDFLARE_TUNNEL_TOKEN=...

MAIL_MAILER=smtp
MAIL_HOST=smtp.jouwprovider.be
MAIL_PORT=587
MAIL_USERNAME=...
MAIL_PASSWORD=...
MAIL_FROM_ADDRESS=noreply@jouwdomein.be
MAIL_ADMIN_ADDRESS=admin@jouwdomein.be
```

3. **Starten, database aanmaken en een admin aanmaken** zoals hierboven. `cloudflared` start pas wanneer de app gezond is
   (healthcheck op `/up`).

#### Wat zit er in de image
- **PHP** : productie-instellingen, `expose_php` uit, uploads tot 4 MB, OPcache zonder timestamp-controle
  (codewijzigingen vereisen dus een nieuwe build)
- **Apache** : versie verborgen, PHP-bestanden in `/storage` worden nooit uitgevoerd, dotfiles worden niet geserveerd,
  gzip, statische bestanden een week gecachet en covers/avatars een jaar (unieke bestandsnaam per upload)
- **Bij elke start** : `php artisan optimize` (config-, route-, view- en event-cache) op basis van de omgevingsvariabelen
- **Proxies** : enkel Cloudflare en private netwerken (Docker) zijn vertrouwd voor de `X-Forwarded-*` headers
  (`config/trustedproxy.php`)
- **Containers** draaien met `no-new-privileges`

#### Data en beheer
- **Volumes** : `db_data` (SQLite database `/data/database.sqlite`) en `uploads` (`storage/app/public`: covers en avatars).
  Ze blijven bewaard bij een rebuild of `docker compose down`; `docker compose down -v` verwijdert ze.
- **Logs** : `docker compose logs -f comichub`
- **`.env` gewijzigd** : `docker compose up -d` (de container wordt herstart en de cache opnieuw opgebouwd)
- **Updaten** :
```bash
git pull
docker compose up -d --build
docker compose exec comichub php artisan migrate --force
```

---

## Screenshots

### Publieke pagina's

#### Homepage
![Homepage](docs/appscreenshots/homepage.png)

#### Comics (index and show)
![Comics](docs/appscreenshots/index-comics.png)
![Show Comic](docs/appscreenshots/show-comic.png)

#### Categories (index and show)
![Categories](docs/appscreenshots/index-categories.png)
![Show Category](docs/appscreenshots/show-category.png)

#### Tags (index and show)
![Tags](docs/appscreenshots/tags-index.png)
![Show Tag](docs/appscreenshots/show-tag.png)

#### FAQ (index and show)
![FAQ](docs/appscreenshots/faqs-index.png)
![Show FAQ](docs/appscreenshots/show-faq.png)

#### Contact
![Contact](docs/appscreenshots/contact-page.png)

#### Users (index and show)
![Users](docs/appscreenshots/users-index.png)
![Show User](docs/appscreenshots/show-user.png)

### User pagina's
Enige verschillen:

#### Comics (index and show)
Post button om een comic te posten en like button
![ComicsUser](docs/appscreenshots/index-user-comics.png)

Comment section om de post te commenteren
![ComicsShowUser](docs/appscreenshots/show-comic-user.png)

#### FAQ (index)
Ask button om een vraag op te stellen
![FAQUser](docs/appscreenshots/faq-user-index.png)

#### User setting
Sectie om profiel informatie aan te passen.
![UserSettings](docs/appscreenshots/user-info.png)

### Admin pagina's
#### Dashboard
![Dashboard](docs/appscreenshots/admin/dashboard.png)

#### Categories
![CategoriesAdmin](docs/appscreenshots/admin/categories/index.png)
![CategoriesCreate](docs/appscreenshots/admin/categories/create.png)
![CategoriesEdit](docs/appscreenshots/admin/categories/edit.png)

#### Comics
![ComicsAdmin](docs/appscreenshots/admin/comics/index.png)
![ComicsCreate](docs/appscreenshots/admin/comics/create.png)
![ComicsEdit](docs/appscreenshots/admin/comics/edit.png)

#### Users
![UsersAdmin](docs/appscreenshots/admin/users/index.png)
![UsersCreate](docs/appscreenshots/admin/users/create.png)
![UsersEdit](docs/appscreenshots/admin/users/edit.png)

#### FAQS
![FAQSAdmin](docs/appscreenshots/admin/FAQS/index.png)
![FAQSCreate](docs/appscreenshots/admin/FAQS/create.png)
![FAQSEdit](docs/appscreenshots/admin/FAQS/edit.png)

#### Tags
![TagsAdmin](docs/appscreenshots/admin/Tags/index.png)
![TagsCreate](docs/appscreenshots/admin/Tags/create.png)
![TagsEdit](docs/appscreenshots/admin/Tags/edit.png)

## Gebruikte bronnen

- [Laravel documentatie](https://laravel.com/docs)
- [Tailwind CSS documentatie](https://tailwindcss.com/docs)
- [Tom Select](https://tom-select.js.org/)
- [Alpine.js](https://alpinejs.dev/)
- AI chatlog (bijvoorbeeld) : *https://claude.ai/share/5b7a31a4-2b91-4cff-af8b-2e828e96a69e*
  - AI werd gebruikt om de stijl te maken van de hele website, fouten op te sporen in de code en heeft geholpen bij het realiseren van moeilijkere systemen zoals het like- en comment-systeem. 
