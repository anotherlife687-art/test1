<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class GuruProfileCheck
{
    public function handle($request, Closure $next)
    {
        $user = Auth::user();

        if ($user && $user->role === 'guru') {
            if (!$user->is_profile_completed) {
                return redirect()->route('guru.complete-profile');
            }
        }

        return $next($request);
    }
}
