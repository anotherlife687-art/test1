@extends('layouts.clean')

@section('content')
<div class="container">

    @if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

    <h2>Lengkapi Profil Guru</h2>

    <form action="{{ route('guru.store-profile') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>NIP</label>
            <input type="text" name="nip" class="form-control" required>
        </div>

       <div class="mb-3">
    <label for="nama_lengkap" class="form-label">Nama Lengkap</label>
    <input type="text" name="nama_lengkap" id="nama_lengkap" class="form-control" 
        value="{{ Auth::user()->name }}" readonly>
</div>


        <div class="mb-3">
            <label>Mapel yang diampu</label>
            <select name="mapel_id" class="form-select" required>
                <option value="">-- Pilih Mapel --</option>
                @foreach($mapels as $mapel)
                    <option 
                        value="{{ $mapel->id }}"
                        @if($mapel->guru && $mapel->kategori !== 'produktif') disabled @endif
                    >
                        {{ $mapel->nama_mapel }}
                        ({{ $mapel->kategori }})
                        @if($mapel->guru && $mapel->kategori !== 'produktif')
                            - sudah ada guru
                        @endif
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Tanggal Lahir</label>
            <input type="date" name="tanggal_lahir" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Alamat</label>
            <textarea name="alamat" class="form-control" required></textarea>
        </div>

        <div class="mb-3">
            <label>No HP</label>
            <input type="text" name="no_hp" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
</div>
@endsection
