<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckAdminRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // pengecekan Role
        if ($request->user() && $request->user()->role == 'admin') {
            
            // Jika Admin
            return $next($request);
        }

        // Jika Bukan Admin
        abort(403, 'ANDA TIDAK MEMILIKI HAK AKSES.');
    }
}