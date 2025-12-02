<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckRole
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        if (Auth::check()) {
            $user = Auth::user();

            foreach ($roles as $role) {
                if ($user->role === $role) {
                    // Cek jika guru tapi belum disetujui
                    if ($role === 'guru' && !$user->is_approved) {
                        Auth::logout();
                        return redirect()->route('login')->with('status', 'Akun guru belum disetujui.');
                    }

                    return $next($request);
                }
            }

            // Role tidak sesuai
            Auth::logout();
            return redirect()->route('login')->with('status', 'Anda sudah di setujui, Silahkan login kembali.');
        }

        return redirect()->route('login');
    }
}
