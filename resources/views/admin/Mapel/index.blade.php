@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Kelola Mapel</h1>

    {{-- Tombol tambah mapel --}}
    <a href="{{ route('admin.mapel.create') }}" class="btn btn-primary mb-3">+ Tambah Mapel</a>

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- Tabel --}}
    <div class="card shadow">
        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Nama Mapel</th>
                        <th>Kategori</th>
                        <th>Durasi</th>
                        <th>Pengampu</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($mapels as $mapel)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $mapel->nama_mapel }}</td>
                            <td>{{ $mapel->kategori }}</td>
                           <td>{{ $mapel->durasi }}</td>
                          <td>
                                @if($mapel->guru)
                                    <span class="badge bg-info">{{ $mapel->guru->nama_lengkap }}</span>
                                @else
                                    <span class="text-muted">Belum ada guru</span>
                                @endif
                            </td>

                            <td>
                                <a href="{{ route('admin.mapel.edit', $mapel->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                <form action="{{ route('admin.mapel.destroy', $mapel->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus mapel ini?')">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">Belum ada mapel</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
