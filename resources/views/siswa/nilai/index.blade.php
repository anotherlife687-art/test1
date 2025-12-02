@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Nilai Saya</h1>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Mata Pelajaran</th>
                <th>Nilai</th>
            </tr>
        </thead>
        <tbody>
            @foreach($nilai as $n)
                <tr>
                    <td>{{ $n['mapel'] }}</td>
                    <td>{{ $n['nilai'] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
