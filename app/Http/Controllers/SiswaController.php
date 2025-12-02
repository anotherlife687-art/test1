<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Siswa;
use Illuminate\Support\Facades\Auth;

class SiswaController extends Controller
{
    public function index()
    {
        return view('siswa.dashboard');
    }

    public function create()
    {
        return view('siswa.complete-profile');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nisn' => 'required|unique:siswa,nisn',
            'nama_lengkap' => 'required|string|max:255',
            'kelas' => 'required|string|max:50',
            'tanggal_lahir' => 'required|date',
            'alamat' => 'required|string',
            'no_hp' => 'required|string',
        ]);

        Siswa::create([
            'user_id' => Auth::id(),
            'nisn' => $request->nisn,
            'nama_lengkap' => $request->nama_lengkap,
            'kelas' => $request->kelas,
            'tanggal_lahir' => $request->tanggal_lahir,
            'alamat' => $request->alamat,
            'no_hp' => $request->no_hp,
            'email' => Auth::user()->email,
        ]);

        // Tandai user sudah melengkapi profil
        Auth::user()->update(['is_profile_completed' => true]);

        return redirect()->route('siswa.dashboard')->with('success', 'Data diri berhasil disimpan.');
    }
}
