@extends('layouts.master')

@section('content')
<div class="container mt-3">
    <h1>Hubungi Kami</h1>
    <hr>

    <div class="alert alert-info">
        <b>Nama : </b> Benediktus Evan Saputra <br>
        <b>NIM : </b> 707082400015 <br>
        <b>Kelas : </b> D4SM4802 <br>
        <b>Email : </b> email@contoh.com <br>
        <b>Alamat : </b> Jl. Terus Jadian Kagak
    </div>

    <div class="card">
        <div class="card-header">Kirim Pesan</div>
        <div class="card-body">
            <div class="mb-3">
                <label for="nama" class="form-label">Nama</label>
                <input type="text" class="form-control" id="nama" placeholder="Masukkan nama">
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" placeholder="nama@contoh.com">
            </div>
            <div class="mb-3">
                <label for="pesan" class="form-label">Pesan</label>
                <textarea class="form-control" id="pesan" rows="4" placeholder="Tulis pesan kamu"></textarea>
            </div>
            <button type="button" class="btn btn-primary">Kirim</button>
        </div>
    </div>
</div>
@endsection