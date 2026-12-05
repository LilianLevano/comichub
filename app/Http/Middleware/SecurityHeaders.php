<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeaders
{
    /**
     * Content Security Policy matching what the layouts load: Tailwind, Alpine and
     * Tom Select from jsDelivr, fonts from Bunny Fonts and the optional Cloudflare
     * Web Analytics beacon. Inline scripts and Alpine expressions need the
     * 'unsafe-inline' and 'unsafe-eval' sources.
     *
     * @var array<string, list<string>>
     */
    private const array CONTENT_SECURITY_POLICY = [
        'default-src' => ["'self'"],
        'script-src' => ["'self'", "'unsafe-inline'", "'unsafe-eval'", 'https://cdn.jsdelivr.net', 'https://static.cloudflareinsights.com'],
        'style-src' => ["'self'", "'unsafe-inline'", 'https://cdn.jsdelivr.net', 'https://fonts.bunny.net'],
        'font-src' => ["'self'", 'data:', 'https://fonts.bunny.net'],
        'img-src' => ["'self'", 'data:', 'blob:'],
        'connect-src' => ["'self'", 'https://cdn.jsdelivr.net', 'https://cloudflareinsights.com'],
        'frame-ancestors' => ["'self'"],
        'form-action' => ["'self'"],
        'base-uri' => ["'self'"],
        'object-src' => ["'none'"],
    ];

    /**
     * Add browser security headers to every web response.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $response->headers->set('Content-Security-Policy', $this->contentSecurityPolicy($request));
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set('Permissions-Policy', 'camera=(), microphone=(), geolocation=(), payment=(), usb=()');
        $response->headers->set('Cross-Origin-Opener-Policy', 'same-origin');
        $response->headers->remove('X-Powered-By');

        if ($request->isSecure() && app()->isProduction()) {
            $response->headers->set('Strict-Transport-Security', 'max-age=31536000');
        }

        return $response;
    }

    private function contentSecurityPolicy(Request $request): string
    {
        $directives = collect(self::CONTENT_SECURITY_POLICY)
            ->map(fn (array $sources, string $directive): string => $directive.' '.implode(' ', $sources));

        if ($request->isSecure()) {
            $directives->push('upgrade-insecure-requests');
        }

        return $directives->implode('; ');
    }
}
