@extends('layouts.app')

@section('title', 'Halaman Utama')

@section('content')
<div class="container mt-5">
    <div class="jumbotron p-5 bg-light rounded-3">
        <h1 class="display-4">Selamat Datang di Aplikasi Inventory ShuttShoot</h1>
        <p class="lead"></p>
        <hr class="my-4">
        <p>Anda dapat mulai dengan mengelola <a href="{{ route('barang.index') }}">Nama Barang</a> atau melihat <a href="{{ route('master.kategori') }}">Kategori Barang</a>.</p>
        <a class="btn btn-primary btn-lg" href="{{ route('barang.index') }}" role="button">Kelola Barang</a>
    </div>
</div>
@endsection
