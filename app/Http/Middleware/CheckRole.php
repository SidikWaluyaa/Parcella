<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (! $request->user() || ! $request->user()->hasRole($role)) {
            // Allow Admin to access everything? Maybe not for strict separation, but usually yes.
            // For this system, let's keep it strict or allow Admin to override.
            // Let's assume strict for now based on the prompt's specific roles.
            
            // However, Admin usually needs access to everything or specific admin panel.
            if ($request->user()->hasRole('admin')) {
                return $next($request);
            }

            abort(403, 'Unauthorized access.');
        }

        return $next($request);
    }
}
