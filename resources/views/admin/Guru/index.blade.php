@extends('layouts.app')

@section('content')
<div class="container p-6">
    <h1 class="text-xl font-bold mb-4">👨‍🏫 Daftar Guru</h1>

    <a href="{{ route('admin.guru.create') }}" class="bg-green-500 text-white px-3 py-2 rounded mb-4 inline-block">
        ➕ Tambah Guru
    </a>

    <table class="min-w-full border">
        <thead class="bg-gray-100">
            <tr>
               <th class="py-2 px-4 border">NIP</th>
                <th class="py-2 px-4 border">Nama Lengkap</th>
                <th class="py-2 px-4 border">Mapel</th>
                <th class="py-2 px-4 border">Tanggal Lahir</th>
                <th class="py-2 px-4 border">Alamat</th>
                <th class="py-2 px-4 border">Email</th>
                <th class="py-2 px-4 border">No HP</th>
                <th class="py-2 px-4 border">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($guru as $user)
                <tr>
                   <td class="py-2 px-4 border">{{ $user->guru->nip ?? '-' }}</td>
                <td class="py-2 px-4 border">{{ $user->name ?? '-' }}</td>
                <td class="py-2 px-4 border">{{ $user->guru->mapel ?? '-' }}</td>
                <td class="py-4 px-6 border">{{ $user->guru->tanggal_lahir ?? '-' }}</td>
                <td class="py-2 px-4 border">{{ $user->guru->alamat ?? '-' }}</td>
                <td class="py-2 px-4 border">{{ $user->email }}</td>
                <td class="py-2 px-4 border">{{ $user->guru->no_hp ?? '-' }}</td>
                    <td class="py-2 px-4 border">
                        <a href="{{ route('admin.guru.edit',  $user->id) }}" class="bg-yellow-500 text-white px-2 py-1 rounded">✏️ Edit</a>
                        <form action="{{ route('admin.guru.destroy',  $user->id) }}" method="POST" class="inline"
                              onsubmit="return confirm('Yakin hapus guru ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-red-500 text-white px-2 py-1 rounded">🗑 Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
