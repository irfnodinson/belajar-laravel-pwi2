@extends('layouts.master')

@section('content')
<div class="container mt-3">
    <h1>Selamat Datang di Halaman About</h1>
    <div class="alert alert-info">
        Selamat datang {{ $nama }}, dari kelas {{ $kelas }} dengan NIM {{ $nim }}
    </div>
</div>
@endsection