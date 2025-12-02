<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mapel;

class SiswaMapelController extends Controller
{
    public function index()
    {
        $mapel = Mapel::all(); // ambil semua mapel
        return view('siswa.mapel.index', compact('mapel'));
    }
}
