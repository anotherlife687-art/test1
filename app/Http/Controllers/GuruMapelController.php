<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Guru;
use App\Models\Mapel;

class GuruMapelController extends Controller
{
    // Tampilkan mapel milik guru yang login
    public function index()
    {
        $user = Auth::user();

        // Cari data guru berdasarkan user yang login
        $guru = Guru::where('user_id', $user->id)->first();

        if (!$guru) {
            return redirect()->route('dashboard')
                ->with('error', 'Data guru tidak ditemukan. Silakan hubungi admin.');
        }

        // Ambil semua mapel yang diampu oleh guru ini
        $mapels = Mapel::where('guru_id', $guru->id)->get();

        return view('guru.mapel.index', compact('mapels'));
    }
}
