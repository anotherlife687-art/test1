<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Guru;
use App\Models\Mapel;

class GuruProfileController extends Controller
{
    public function create()
    {
        return view('guru.profile'); 
    }

public function store(Request $request)
{
    $request->validate([
        'nip' => 'required|unique:gurus,nip',
        'mapel_id' => 'required',
        'tanggal_lahir' => 'required|date',
        'alamat' => 'required|string',
        'no_hp' => 'required|string',
    ]);

   $user = Auth::user();

    $guru = Guru::create([
        'user_id' => Auth::id(),
        'nip' => $request->nip,
        'nama_lengkap' => $user->name, // otomatis ambil dari user login
        'tanggal_lahir' => $request->tanggal_lahir,
        'alamat' => $request->alamat,
        'no_hp' => $request->no_hp,
    ]);

    $mapel = Mapel::findOrFail($request->mapel_id);

    if ($mapel->kategori === 'produktif') {
        // Bisa lebih dari 1 pengampu
        $guru->mapelsProduktif()->attach($mapel->id);
    } else {
        // Mapel umum → hanya 1 guru
        $mapel->guru_id = $guru->id;
        $mapel->save();
    }
    
 // Update status profil selesai
    $user = Auth::user();
    $user->is_profile_completed = true;
    $user->save();

         // --- Cek status persetujuan ---
    if ($user->role === 'guru' && $user->is_approved) {
        return redirect()->route('guru.dashboard')
            ->with('success', 'Profil guru berhasil disimpan dan sudah disetujui.');
    }

        return redirect()->route('siswa.dashboard')->with('success', 'Profil guru berhasil disimpan.');
    }
}
