@extends('layouts.app')

@section('content')
<div class="container">
    <h4>Daftar Penilaian Mapel</h4>
    <table class="table table-bordered mt-3">
        <thead>
            <tr>
                <th>Nama Mapel</th>
                <th>Progress Penilaian</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($rekap as $mapel)
                <tr>
                    <td>{{ $mapel['nama_mapel'] }}</td>
                    <td>
                        <div class="d-flex align-items-center justify-content-between">
                            <small>{{ $mapel['sudah_dinilai'] }} / {{ $mapel['total_siswa'] }} siswa</small>
                            <div class="progress w-50" style="height: 10px;">
                                <div class="progress-bar bg-success" style="width: {{ $mapel['persentase'] }}%"></div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <a href="{{ route('guru.nilai.input') }}" class="btn btn-primary btn-sm">Input Nilai</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
