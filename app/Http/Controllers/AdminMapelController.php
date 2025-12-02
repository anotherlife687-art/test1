<?php

namespace App\Http\Controllers;

use App\Models\Mapel;
use App\Models\Guru;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminMapelController extends Controller
{
    public function index()
    {
        $mapels = Mapel::with('guru')->get();
        return view('admin.mapel.index', compact('mapels'));
    }

    public function create()
    {
        $gurus = Guru::all();
    return view('admin.Mapel.create', compact('gurus'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_mapel' => 'required|string|max:255',
            'kategori' => 'required|string|max:255',
            'durasi'     => 'required|string|max:50',
            'guru_id' => 'nullable|exists:gurus,id',
        ]);

        Mapel::create([
            'nama_mapel' => $request->nama_mapel,
            'kategori' => $request->kategori,
             'durasi'     => $request->durasi,
            'guru_id' => $request->guru_id,
        ]);

        return redirect()->route('admin.mapel.index')->with('success', 'Mapel berhasil ditambahkan');
    }

    public function edit(Mapel $mapel)
    {
        return view('admin.mapel.edit', compact('mapel'));
    }

    public function update(Request $request, Mapel $mapel)
    {
        $request->validate([
           'nama_mapel' => 'required|string|max:255',
            'kategori' => 'required|string|max:255',
              'durasi'     => 'required|string|max:50',
            'guru_id' => 'nullable|exists:gurus,id',
        ]);

        $mapel->update([
            'nama_mapel' => $request->nama_mapel,
            'kategori' => $request->kategori,
               'durasi'     => $request->durasi,
            'guru_id' => $request->guru_id,
        ]);

        return redirect()->route('admin.mapel.index')->with('success', 'Mapel berhasil diperbarui');
    }

    public function destroy(Mapel $mapel)
    {
        $mapel->delete();
        return redirect()->route('admin.mapel.index')->with('success', 'Mapel berhasil dihapus');
    }
}
