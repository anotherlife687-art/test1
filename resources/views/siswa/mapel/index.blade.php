@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Daftar Mata Pelajaran</h1>
    <ul>
        @foreach($mapel as $m)
            <li>{{ $m->nama_mapel }}</li>
        @endforeach
    </ul>
</div>
@endsection
