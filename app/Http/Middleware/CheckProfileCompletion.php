<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class CheckProfileCompletion
{
    public function handle($request, Closure $next)
    {
        $user = Auth::user();

        // Kalau belum isi data diri
        if (!$user->is_profile_completed) {
            if ($user->role === 'siswa') {
                return redirect()->route('siswa.complete-profile');
            } elseif ($user->role === 'guru') {
                return redirect()->route('guru.complete-profile');
            }
        }

        return $next($request);
    }
}

