<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Guru;
use App\Models\Mapel;
use Illuminate\Support\Facades\Auth;

class GuruController extends Controller
{
    public function index()
    {
        // Ambil user yang sedang login
        $user = auth::user();

        // Jika belum disetujui oleh admin, arahkan kembali
        if (!$user->is_approved) {
            return redirect('/siswa/dashboard')->with('error', 'Akun Anda belum disetujui sebagai guru.');
        }

        // Jika sudah disetujui, tampilkan dashboard guru
        return view('guru.dashboard', compact('user'));
    }

     public function create()
{
    // ambil semua mapel untuk ditampilkan di form
    $mapels = Mapel::with('guru')->get();


    return view('guru.complete-profile', compact('mapels'));
}

    public function store(Request $request)
{
    $request->validate([
        'nip' => 'required|unique:gurus,nip',
        'nama_lengkap' => 'required|string|max:255',
        'mapel_id' => 'required',
        'tanggal_lahir' => 'required|date',
        'alamat' => 'required|string',
        'no_hp' => 'required|string',
    ]);

    $user = Auth::user();

    $guru = Guru::create([
        'user_id' => Auth::id(),
        'nip' => $request->nip,
        'nama_lengkap' => $user->name, // ✅ inilah yang sebelumnya kosong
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

    // Kalau sudah disetujui admin → langsung ke dashboard guru
    if ($user->is_approved) {
        return redirect()->route('guru.dashboard')
            ->with('success', 'Profil guru berhasil dilengkapi.');
    }

    // Kalau belum disetujui → tetap ke siswa dashboard
    return redirect()->route('siswa.dashboard')
        ->with('info', 'Data guru disimpan. Tunggu persetujuan admin.');
}

protected function authenticated(Request $request, $user)
{
    if ($user->role === 'guru') {
        if (!$user->is_profile_completed) {
            // Belum isi data diri → arahkan ke lengkapi profil
            return redirect()->route('guru.complete-profile');
        }

        // Sudah isi data diri → ke dashboard guru
        return redirect()->route('guru.dashboard');
    }

    if ($user->role === 'siswa') {
        if (!$user->is_profile_completed) {
            return redirect()->route('siswa.complete-profile');
        }

        return redirect()->route('siswa.dashboard');
    }

    if ($user->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }

    // Default fallback
    return redirect('/dashboard');
}

}
