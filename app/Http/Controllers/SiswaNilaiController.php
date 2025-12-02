<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SiswaNilaiController extends Controller
{
    public function index()
    {
        // sementara data dummy, nanti bisa diambil dari tabel nilai
        $nilai = [
            ['mapel' => 'Matematika', 'nilai' => 90],
            ['mapel' => 'Bahasa Indonesia', 'nilai' => 85],
            ['mapel' => 'Bahasa Inggris', 'nilai' => 90],
            ['mapel' => 'IPA', 'nilai' => 88],
            ['mapel' => 'PJOK', 'nilai' => 83],
            ['mapel' => 'PAI', 'nilai' => 88],
            ['mapel' => 'Produktif', 'nilai' => 88],
            ['mapel' => 'IPS', 'nilai' => 88],
            ['mapel' => 'PPKN', 'nilai' => 88],
            ['mapel' => 'PKWU', 'nilai' => 88],
        ];

        return view('siswa.nilai.index', compact('nilai'));
    }
}
