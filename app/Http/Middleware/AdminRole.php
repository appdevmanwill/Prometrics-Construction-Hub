<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (!$request->user() || !$request->user()->isAdmin()) {
            abort(403, 'You are not authorized to access the administration portal.');
        }

        if (!empty($roles) && !in_array($request->user()->role, $roles)) {
            abort(403, 'Your account role is not permitted to perform this operation.');
        }

        return $next($request);
    }
}
