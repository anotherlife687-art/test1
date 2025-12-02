<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Mapel;
use Illuminate\Http\Request;

class AdminUserController extends Controller
{
    public function index()
{
    $gurus = User::where('role', 'guru')->get();
    $siswas = User::where('role', 'siswa')->whereNull('requested_role')->get();
    $requestedGurus = User::where('role', 'siswa')->where('requested_role', 'guru')->get();
    // Ambil hanya user yang request jadi guru
    $users = User::where('is_request_guru', 1)->get();

    return view('admin.dashboard', compact('gurus', 'siswas', 'requestedGurus'));
}


    public function changeRole(Request $request, $id)
    {
        $request->validate([
            'role' => 'required|in:admin,guru,siswa',
        ]);

        $user = User::findOrFail($id);
        $user->role = $request->role;
        $user->save();

        return redirect()->back()->with('success', "Role {$user->name} berhasil diubah menjadi {$user->role}");
    }

    public function dashboard()
{
    $gurus = User::where('role', 'guru')->get();
    $siswas = User::where('role', 'siswa')->whereNull('requested_role')->get();
      $jumlahAdmin = User::where('role', 'admin')->count();
        $jumlahGuru = User::where('role', 'guru')->count();
        $jumlahSiswa = User::where('role', 'siswa')->count();
        $jumlahMapel = Mapel::count();
      
    // Gunakan nama variabel yang sama seperti di Blade
    $requestedGurus = User::where('role', 'siswa')->where('requested_role', 'guru')->get();

    return view('admin.dashboard', compact('gurus', 'siswas', 'requestedGurus', 'jumlahAdmin', 'jumlahGuru', 'jumlahSiswa', 'jumlahMapel'));
}


    // Menampilkan daftar user yang ingin jadi guru
    public function guruApproval()
    {
        $users = User::where('requested_role', 'guru')
                     ->where('role', 'siswa')
                     ->get();

        return view('admin.guru-approval', compact('users'));
    }

    // Menyetujui jadi guru
    public function approveGuru($id)
    {
        $user = User::findOrFail($id);
        $user->role = 'guru';
        $user->is_approved = 1; // ✅ Ini WAJIB agar bisa login
        $user->requested_role = null;
        $user->save();

        return redirect()->back()->with('success', 'Permintaan menjadi guru disetujui!');
    }

    // 2. Jalur ubah role manual lewat dashboard
public function updateRole(Request $request, $id)
{
    $user = User::findOrFail($id);
    $user->role = $request->role;

    if ($request->role === 'guru') {
        $user->is_approved = 1;       // ✅ langsung aktif (tanpa approval)
        $user->requested_role = null;
    } else {
        $user->is_approved = null;    // reset kalau balik jadi siswa
        $user->requested_role = null;
    }

    $user->save();

    return redirect()->back()->with('success', 'Role berhasil diubah');
}


   public function rejectGuru($id)
{
    $user = User::findOrFail($id);
    $user->role = 'siswa'; // tetap siswa
    $user->is_request_guru = 0; // reset status permintaan
    $user->save();

    return redirect()->back()->with('success', 'Permintaan menjadi guru ditolak.');
}

public function kelolaGuru()
{
    $gurus = \App\Models\User::where('role', 'guru')
        ->with('guru') // ambil data relasi
        ->get();

    return view('admin.guru.index', compact('gurus'));
}



}


