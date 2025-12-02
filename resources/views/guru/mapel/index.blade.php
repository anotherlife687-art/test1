@extends('layouts.app')

@section('content')
<div class="container">
    <h4>Mapel Saya</h4>

    @if($mapels->count())
        @foreach($mapels as $mapel)
            <div class="card mt-3">
                <div class="card-body">
                    <h5 class="card-title">{{ $mapel->nama_mapel }}</h5>
                    <p><strong>Kategori:</strong> {{ $mapel->kategori }}</p>
                    <p><strong>Durasi:</strong> {{ $mapel->durasi ?? '-' }}</p>
                </div>
            </div>
        @endforeach
    @else
        <div class="alert alert-warning mt-3">
            Belum ada mapel yang ditugaskan kepada Anda.
        </div>
    @endif
</div>
@endsection
