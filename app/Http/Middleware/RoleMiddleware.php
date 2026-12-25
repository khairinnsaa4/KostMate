<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (!$user) {
            return redirect()->route('login');
        }

        if ($user->status_akun !== 'aktif') {
            auth()->logout();
            return redirect()->route('login')->withErrors(['email' => 'Akun Anda sedang dinonaktifkan.']);
        }

        if (!in_array($user->peran, $roles, true)) {
            $dashboardRoute = match ($user->peran) {
                'admin' => 'admin.dashboard',
                'pemilik' => 'pemilik.dashboard',
                default => 'mahasiswa.dashboard',
            };

            return redirect()->route($dashboardRoute)->with('error', 'Anda tidak memiliki akses ke halaman tersebut.');
        }

        return $next($request);
    }
}
