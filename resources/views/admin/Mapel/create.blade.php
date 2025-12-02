@extends('layouts.app') {{-- ganti sesuai layout yang kamu pakai --}}

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    Tambah Mapel
                </div>
                <div class="card-body">
                    {{-- form ke route mapel.store --}}
                    <form action="{{ route('admin.mapel.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="nama_mapel" class="form-label">Nama Mapel</label>
                            <input type="text" name="nama_mapel" id="nama_mapel" 
                                   class="form-control @error('nama_mapel') is-invalid @enderror"
                                   value="{{ old('nama_mapel') }}" required>
                            @error('nama_mapel')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
    <label for="kategori" class="form-label">Kategori</label>
    <input type="text" name="kategori" id="kategori"
           class="form-control @error('kategori') is-invalid @enderror"
           value="{{ old('kategori') }}" required>
    @error('kategori')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>


                       <div class="mb-3">
    <label for="durasi" class="form-label">Durasi Mapel</label>
    <input type="text" name="durasi" id="durasi" class="form-control" value="{{ old('durasi', $mapel->durasi ?? '') }}" required>
</div>


                        {{-- Kalau ada relasi ke guru --}}
                        <div class="mb-3">
                            <label for="guru_id" class="form-label">Guru Pengampu</label>
                            <select name="guru_id" id="guru_id" 
                                    class="form-select @error('guru_id') is-invalid @enderror">
                                <option value="">-- Pilih Guru --</option>
                                @foreach($gurus as $guru)
                                    <option value="{{ $guru->id }}" 
                                        {{ old('guru_id') == $guru->id ? 'selected' : '' }}>
                                        {{ $guru->nama_lengkap }}
                                    </option>
                                @endforeach
                            </select>
                            @error('guru_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-success">Simpan</button>
                        <a href="{{ route('admin.mapel.index') }}" class="btn btn-secondary">Kembali</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
```
