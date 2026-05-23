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
               // als de user niet ingelogd is OF de ingegelogde user is geen admin, dan abort met 403 = forbidden
                                                     // we checken eerst of de user ingelogd is om NULL te vermijden bij !auth()->user()->is_admin


        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'You must be logged in.');
        }

        if (!auth()->user()->is_admin) {
            return redirect()->route('welcome')->with('error', 'You do not have access to this page.');
        }

        return $next($request);
    }
}
