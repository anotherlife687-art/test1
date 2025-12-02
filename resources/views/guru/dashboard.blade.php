@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h2 class="card-title mb-3">Selamat Datang, {{ $user->name }}</h2>
                    <p class="card-text">
                        Ini adalah <strong>dashboard khusus untuk guru</strong> yang telah disetujui oleh admin.
                    </p>
                    <div class="alert alert-success mt-4">
                        Akun Anda telah diverifikasi sebagai guru. Silakan mulai mengelola materi atau siswa.
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
