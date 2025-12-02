<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Illuminate\Validation\ValidationException; // ✅ Tambahkan ini


class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(Request $request): RedirectResponse
{
    $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    if (! Auth::attempt($request->only('email', 'password'), $request->filled('remember'))) {
        throw ValidationException::withMessages([
            'email' => __('auth.failed'),
        ]);
    }

    $request->session()->regenerate();

     // ✅ Redirect berdasarkan role
    $user = Auth::user();
    if ($user->role === 'admin') {
        return redirect()->route('admin.dashboard');
    } 
    
    elseif ($user->role === 'guru') {
         $guru = $user->guru; // relasi ke tabel guru

         if (
        !$user->is_profile_completed ||
        !$guru ||
        empty($guru->nip) ||
        !$guru->mapel ||   // langsung cek relasi
        empty($guru->tanggal_lahir) ||
        empty($guru->alamat) ||
        empty($guru->no_hp)
    ) {
        return redirect()->route('guru.complete-profile')
            ->with('status', 'Lengkapi profil guru terlebih dahulu.');
    }

        if (!$user->is_approved) {
            Auth::logout();
            return redirect()->route('login')->with('status', 'Akun guru belum disetujui.');
        }
        return redirect('/guru/dashboard');
    } 
    
    elseif ($user->role === 'siswa') {
        return redirect()->route('siswa.dashboard');
    }

    Auth::logout();
    return redirect('/login')->with('status', 'Role tidak dikenali.');
}




    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
