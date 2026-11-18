<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu untuk mengakses halaman ini.');
        }

        $user = auth()->user();

        if (!in_array($user->role, $roles)) {
            // Redirect ke dashboard masing-masing sesuai role
            return match ($user->role) {
                'admin' => redirect()->route('admin.dashboard')->with('error', 'Anda tidak memiliki hak akses ke halaman tersebut.'),
                'petugas' => redirect()->route('petugas.dashboard')->with('error', 'Anda tidak memiliki hak akses ke halaman tersebut.'),
                'masyarakat' => redirect()->route('masyarakat.dashboard')->with('error', 'Anda tidak memiliki hak akses ke halaman tersebut.'),
                default => redirect()->route('home')->with('error', 'Role pengguna tidak valid.'),
            };
        }

        return $next($request);
    }
}
