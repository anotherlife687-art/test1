<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SiswaProfileController extends Controller
{
    public function create()
    {
        return view('siswa.complete-profile'); // arahkan ke blade yang kamu buat
    }

    public function store(Request $request)
    {
        $request->validate([
            'nisn' => 'required|string|max:20',
            'nama_lengkap' => 'required|string|max:255',
            'kelas' => 'required|string|max:50',
            'tanggal_lahir' => 'required|date',
            'alamat' => 'required|string',
            'no_hp' => 'required|string|max:20',
            'email' => 'required|email|max:255',
        ]);

        // simpan ke tabel siswa (pastikan sudah ada model & migration)
        $siswa = Auth::user()->siswa()->create([
            'nisn' => $request->nisn,
            'nama_lengkap' => $request->nama_lengkap,
            'kelas' => $request->kelas,
            'tanggal_lahir' => $request->tanggal_lahir,
            'alamat' => $request->alamat,
            'no_hp' => $request->no_hp,
            'email' => $request->email,
        ]);

    return redirect()->route('siswa.dashboard')
     ->with('success', 'Profil '.$siswa->nama_lengkap.' berhasil disimpan!');

    }
}
