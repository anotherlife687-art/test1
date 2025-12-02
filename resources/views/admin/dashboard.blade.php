@extends('layouts.app')

@section('content')
<div class="container py-5" name="header">
    <h1 class="mb-4 font-weight-bold text-black h3">Dashboard Admin</h1>

   <!-- Content Row -->
   <div class="container-fluid">
   <div class="row">

     <!-- Card: admin -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-danger shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                           Jumlah Admin</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $jumlahAdmin }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="bi bi-shield-lock fs-2 text-gray-300"></i> <!-- untuk admin -->
                    </div>
                </div>
            </div>
        </div>
    </div>

      <!-- Card: siswa -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                           Jumlah Siswa</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $jumlahSiswa }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="bi bi-people fs-2 text-gray-300"></i> <!-- untuk admin -->
                    </div>
                </div>
            </div>
        </div>
    </div>

      <!-- Card: guru -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                           Jumlah Guru</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $jumlahGuru }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="bi bi-person-workspace fs-2 text-gray-300"></i> <!-- untuk admin -->
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Card: mapel -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-warning shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                           Jumlah Mapel</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $jumlahMapel }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="bi bi-book fs-2 text-gray-300"></i> <!-- untuk admin -->
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<br>

    {{-- Permintaan Menjadi Guru --}}
    <div class="mb-5">
        <h2 class="mb-4 font-weight-bold text-black h4">Permintaan Menjadi Guru</h2>
        @if ($requestedGurus->count())
           <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover align-middle">
                    <thead class="table-light table-bordered">
                        <tr>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($requestedGurus as $user)
                            <tr>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td class="py-2 px-4 border-b">
                                    <div class="flex space-x-3">
                                    <form action="{{ route('admin.approveGuru', $user->id) }}" method="POST"  onsubmit="return confirm('Apakah Anda yakin ingin menerima permintaan ini?');">
                                        @csrf
                                        <button type="submit" class="btn btn-success btn-sm">
                                            Setujui
                                        </button>
                                    </form>
                                    
                                    {{-- Tombol Tolak --}}
                        <form action="{{ route('admin.reject-guru', $user->id) }}" method="POST" 
                              onsubmit="return confirm('Apakah Anda yakin ingin menolak permintaan ini?');">
                            @csrf
                            <button type="submit" class="btn btn-danger btn-sm">
                                Tidak Setuju
                            </button>
                        </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="alert alert-info">
                Tidak ada permintaan menjadi guru.
            </div>
        @endif
    </div>

    <hr>

    <p class="mb-5 font-weight-bold text-black h4">Berikut daftar user berdasarkan role:</p>

    {{-- Guru Aktif --}}
    <div class="mb-5">
        <h2 class="h4 mb-3">Guru</h2>
        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover align-middle">
                    <thead class="table-light table-bordered">
                    <tr>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Role</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($gurus as $guru)
                        <tr>
                            <td>{{ $guru->name }}</td>
                            <td>{{ $guru->email }}</td>
                            <td>
        <!-- Form ubah role -->
            <form action="{{ route('admin.changeRole', $guru->id) }}" method="POST"
                  onsubmit="return confirm('Yakin ingin mengubah role user ini?');"
                  style="display:inline-block; margin-right:6px;">
                @csrf
                <select name="role" class="form-select d-inline w-auto">
                    <option value="siswa" {{ $guru->role == 'siswa' ? 'selected' : '' }}>Siswa</option>
                    <option value="guru"  {{ $guru->role == 'guru'  ? 'selected' : '' }}>Guru</option>
                    <option value="admin" {{ $guru->role == 'admin' ? 'selected' : '' }}>Admin</option>
                </select>
                <button type="submit" class="btn btn-primary btn-sm">Ubah</button>
            </form>
    </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <hr>

    {{-- Siswa --}}
    <div class="mb-5">
        <h2 class="h4 mb-3">Siswa</h2>
        <div class="table-responsive">
           <table class="table table-bordered table-striped table-hover align-middle">
                    <thead class="table-light table-bordered">
                    <tr>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Role</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($siswas as $siswa)
                        <tr>
                            <td>{{ $siswa->name }}</td>
                            <td>{{ $siswa->email }}</td>
                                <td>
        <!-- Form ubah role -->
            <form action="{{ route('admin.changeRole', $siswa->id) }}" method="POST"
                  onsubmit="return confirm('Yakin ingin mengubah role user ini?');"
                  style="display:inline-block; margin-right:6px;">
                @csrf
                <select name="role" class="form-select d-inline w-auto">
                    <option value="siswa" {{ $siswa->role == 'siswa' ? 'selected' : '' }}>Siswa</option>
                    <option value="guru"  {{ $siswa->role == 'guru'  ? 'selected' : '' }}>Guru</option>
                    <option value="admin" {{ $siswa->role == 'admin' ? 'selected' : '' }}>Admin</option>
                </select>
                <button type="submit" class="btn btn-primary btn-sm">Ubah</button>
            </form>
    </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
