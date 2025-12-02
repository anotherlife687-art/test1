<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Nilai;
use App\Models\Siswa;
use Illuminate\Support\Facades\Auth;

class GuruNilaiController extends Controller
{
    // Halaman daftar mapel guru
    public function index()
    {
        $guru = Auth::user()->guru;

        if (!$guru || !$guru->mapel) {
            return redirect()->route('dashboard')->with('error', 'Guru belum memiliki mapel.');
        }

        $mapel = $guru->mapel;

        // Ambil jumlah siswa & progress penilaian
        $totalSiswa = Siswa::count(); // karena hanya 1 kelas
        $sudahDinilai = Nilai::where('mapel_id', $mapel->id)
        ->where('guru_id', $guru->id)
        ->whereNotNull('nilai')
        ->count();

        $persentase = $totalSiswa > 0 ? round(($sudahDinilai / $totalSiswa) * 100) : 0;

        $rekap = [
            [
                'nama_mapel' => $mapel->nama_mapel,
                'total_siswa' => $totalSiswa,
                'sudah_dinilai' => $sudahDinilai,
                'persentase' => $persentase,
            ]
        ];

        return view('guru.nilai.index', compact('rekap'));
    }

    // Halaman input nilai (untuk semua siswa di satu kelas)
    public function input()
    {
        $guru = Auth::user()->guru;

        if (!$guru || !$guru->mapel) {
            return redirect()->route('guru.nilai.index')->with('error', 'Guru belum memiliki mapel.');
        }

        $mapel = $guru->mapel;

        // Ambil semua siswa diurutkan berdasarkan nama
        $siswas = Siswa::orderBy('nama_lengkap', 'asc')->get();

        // Ambil nilai yang sudah diisi
        $nilaiSiswa = Nilai::where('mapel_id', $mapel->id)
        ->where('guru_id', $guru->id)
        ->get()
        ->keyBy('siswa_id'); // agar mudah dicek di view

        $totalSiswa = $siswas->count();
        $sudahDinilai = $nilaiSiswa->count();
        $progres = $totalSiswa > 0 ? round(($sudahDinilai / $totalSiswa) * 100, 2) : 0;


        return view('guru.nilai.input', compact('mapel', 'siswas', 'nilaiSiswa', 'progres', 'totalSiswa', 'sudahDinilai'));
    }

    // Simpan nilai
    public function storeInput(Request $request)
    {
        $guru = Auth::user()->guru;

    if (!$guru || !$guru->mapel) {
        return redirect()->route('guru.nilai.index')->with('error', 'Guru tidak memiliki mapel.');
    }

        
    // pastikan $mapel_id langsung diambil dari relasi guru
    $mapelId = $guru->mapel->id;

        $request->validate([
            'nilai' => 'required|array',
            'nilai.*' => 'nullable|numeric|min:0|max:100',
        ]);

          foreach ($request->nilai as $siswaId => $nilai) {
        // Lewati jika tidak ada input nilai
        if ($nilai === null || $nilai === '') {
            continue;
        }

        foreach ($request->nilai as $siswaId => $nilai) {
            Nilai::updateOrCreate(
                [
                    'siswa_id' => $siswaId,
                    'mapel_id' => $mapelId,
                    'guru_id' => $guru->id,
                ],
                [
                    'nilai' => $nilai,
                    
                ]
            );
        }

        return redirect()
            ->route('guru.nilai.index')
            ->with('success', 'Nilai berhasil disimpan.');
    }
}

}