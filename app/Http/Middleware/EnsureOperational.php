<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Only Store, Lab, Ward and Pharmacy users may continue. */
class EnsureOperational
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        abort_if(! $user || $user->isAdministration(), 403, 'Administration users cannot perform operational transactions.');

        return $next($request);
    }
}
