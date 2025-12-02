@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h2 class="mb-3">Dashboard Siswa</h2>
                    <p class="mb-4">Selamat datang di halaman siswa, <strong>{{ Auth::user()->name }}</strong>!</p>

                    <div class="alert alert-info">
                        Kamu dapat mengakses materi, tugas, dan pengumuman yang dibagikan oleh guru di platform ini.
                    </div>

                    {{-- Contoh navigasi fitur siswa --}}
                    <div class="mt-4">
                        <a href="#" class="btn btn-primary me-2">Lihat Materi</a>
                        <a href="#" class="btn btn-success me-2">Tugas</a>
                        <a href="#" class="btn btn-warning text-white">Pengumuman</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
