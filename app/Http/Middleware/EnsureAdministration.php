<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Only users at an Administration location may continue. */
class EnsureAdministration
{
    public function handle(Request $request, Closure $next): Response
    {
        abort_unless($request->user()?->isAdministration(), 403, 'Administration privileges required.');

        return $next($request);
    }
}
