<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email:rfc,dns',
 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'requested_role' => 'required|in:siswa,guru',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'siswa', // Semua pendaftar langsung jadi siswa
            'requested_role' => $request->requested_role === 'guru' ? 'guru' : null,
            'is_profile_completed'   => false, // Tambahkan field ini di tabel users
        ]);

        event(new Registered($user));

   // Login otomatis
    Auth::login($user);


     // --- ADMIN ---
    if ($user->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }

    // --- GURU ---
if ($user->requested_role === 'guru') {
    // Belum isi profil → wajib isi profil guru
    if (!$user->is_profile_completed) {
        return redirect()->route('guru.complete-profile')
            ->with('status', 'Silakan lengkapi data diri guru terlebih dahulu.');
    }

    // Sudah isi profil tapi BELUM disetujui admin
    if (!$user->is_approved) {
        return redirect()->route('siswa.dashboard')
            ->with('info', 'Data guru Anda sedang menunggu persetujuan admin.');
    }

    // Jika SUDAH disetujui admin
    return redirect()->route('guru.dashboard');
}


    // --- SISWA ---
    if ($user->role === 'siswa') {
        if (!$user->is_profile_completed) {
            return redirect()->route('siswa.complete-profile')
                ->with('status', 'Silakan lengkapi data diri siswa terlebih dahulu.');
        }

        return redirect()->route('siswa.dashboard');
    }

    // --- Fallback ---
    return redirect('/home');
}

}
