<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PreventReadOnlyWrites
{
    public const string MESSAGE = 'This is a read-only test account: changes are not saved.';

    /**
     * A read-only account (the test admin) may browse every page it has access to,
     * but every request that would change data is refused. Logging out stays allowed.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user()?->is_read_only || $request->isMethodSafe() || $request->routeIs('logout')) {
            return $next($request);
        }

        if ($request->expectsJson()) {
            abort(Response::HTTP_FORBIDDEN, self::MESSAGE);
        }

        return redirect()->back()->with('read_only', self::MESSAGE);
    }
}
