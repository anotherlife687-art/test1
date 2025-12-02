@extends('layouts.app')

@section('content')
<div class="container">
    <h4>Input Nilai - {{ $mapel->nama_mapel }}</h4>

    @if(session('success'))
        <div class="alert alert-success mt-2">{{ session('success') }}</div>
    @endif


    <form action="{{ route('guru.nilai.storeInput') }}" method="POST" class="mt-3">
        @csrf
        <table class="table table-striped table-bordered">
            <thead class="table-light">
                <tr>
                    <th style="width: 5%">No</th>
                    <th>Nama Siswa</th>
                    <th style="width: 20%">Nilai</th>
                </tr>
            </thead>
            <tbody>
                @foreach($siswas as $index => $siswa)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $siswa->nama_lengkap }}</td>
                        <td>
                            <input 
                                type="number" 
                                name="nilai[{{ $siswa->id }}]"
                                value="{{ $nilaiSiswa[$siswa->id]->nilai ?? '' }}"
                                class="form-control" 
                                min="0" max="100">
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <button type="submit" class="btn btn-success mt-3">Simpan Nilai</button>
    </form>
</div>
@endsection
