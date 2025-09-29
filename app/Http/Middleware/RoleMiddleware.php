<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    /**
     * Pakai: ->middleware('role:admin') atau ->middleware('role:admin,karyawan')
     */
    public function handle(Request $request, Closure $next, ...$roles)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // $roles sekarang array seperti ['admin'] atau ['admin','karyawan']
        $allowed = array_map('trim', $roles);

        if (!in_array((string) Auth::user()->role, $allowed, true)) {
            // Tentukan halaman fallback sesuai role aktif
            $redirect = Auth::user()->role === 'admin' ? 'admin.mode' : 'user.home';

            // Hindari self-redirect loop jika sudah di halaman target (pengaman tambahan)
            if ($request->routeIs($redirect)) {
                // Bisa juga return abort(403) atau redirect ke login dengan pesan
                return redirect()->route('login')
                    ->withErrors(['auth' => 'Anda tidak punya akses ke halaman ini.']);
            }

            return redirect()->route($redirect)
                ->withErrors(['auth' => 'Anda tidak punya akses ke halaman ini']);
        }

        return $next($request);
    }
}
