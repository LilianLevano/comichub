<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check() || !auth()->user()->is_admin) {        // als de user niet ingelogd is OF de ingegelogde user is geen admin, dan abort met 403 = forbidden
            abort(403);                                         // we checken eerst of de user ingelogd is om NULL te vermijden bij !auth()->user()->is_admin
        }

        return $next($request);
    }
}
