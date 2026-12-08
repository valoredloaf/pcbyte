<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsTechnician
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! in_array($request->user()?->role, ['technician', 'admin'], true)) {
            abort(403, 'Technicians only.');
        }

        return $next($request);
    }
}