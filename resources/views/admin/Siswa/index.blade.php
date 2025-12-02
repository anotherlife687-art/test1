@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6">
    <h1 class="text-xl font-bold mb-4">👨‍🎓 Daftar Siswa</h1>

    <a href="{{ route('admin.siswa.create') }}" class="bg-blue-500 text-white px-3 py-2 rounded mb-4 inline-block">
        ➕ Tambah Siswa
    </a>

    <table class="min-w-full border">
        <thead class="bg-gray-100">
            <tr>
                   <th class="py-2 px-4 border">NISN</th>
                    <th class="py-2 px-4 border">Nama Lengkap</th>
                    <th class="py-2 px-4 border">Kelas</th>
                    <th class="py-2 px-4 border">Tanggal Lahir</th>
                    <th class="py-2 px-4 border">Email</th>
                    <th class="py-2 px-4 border">No HP</th>
                    <th class="py-2 px-4 border">Aksi</th>
            </tr>
        </thead>
        <tbody>
          <tbody>
    @foreach ($siswa as $row)
        <tr>
            <td class="py-2 px-4 border">{{ $row->nisn }}</td>
            <td class="py-2 px-4 border">{{ $row->nama_lengkap }}</td>
            <td class="py-2 px-4 border">{{ $row->kelas }}</td>
            <td class="py-2 px-4 border">{{ $row->tanggal_lahir }}</td>
            <td class="py-2 px-4 border">{{ $row->email }}</td>
            <td class="py-2 px-4 border">{{ $row->no_hp }}</td>
                    <td class="py-2 px-4 border">
                        <a href="{{ route('admin.siswa.edit', $row->id) }}" class="bg-yellow-500 text-white px-2 py-1 rounded">✏️ Edit</a>
                        <form action="{{ route('admin.siswa.destroy', $row->id) }}" method="POST" class="inline"
                              onsubmit="return confirm('Yakin hapus siswa ini?')">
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
