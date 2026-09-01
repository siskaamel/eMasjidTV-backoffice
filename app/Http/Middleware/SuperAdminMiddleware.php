<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SuperAdminMiddleware
{
    public function handle(
        Request $request,
        Closure $next
    ): Response {

        if (
            !$request->user() ||
            $request->user()->role !== 'super_admin'
        ) {
            abort(403, 'Anda tidak memiliki akses ke area Super Admin.');
        }

        return $next($request);
    }
}