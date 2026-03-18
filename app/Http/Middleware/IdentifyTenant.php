<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IdentifyTenant
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->check() && !auth()->user()->tenant_id) {
            // If user is logged in but has no tenant, we might want to redirect them to a tenant registration page
            // For now, we will just continue, assuming the tenant is assigned during registration/invitation
            // In a production app, you might abort(403) or redirect.
        }

        return $next($request);
    }
}
