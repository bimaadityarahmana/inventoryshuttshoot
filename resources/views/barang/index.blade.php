@extends('layouts.app-mobile')

@section('title', 'Daftar Barang Penyewaan')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h3 class="mb-0">
                        <i class="fas fa-box"></i> Daftar Data Barang
                    </h3>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <div class="mb-3">
                        <a href="{{ route('barang.create') }}" class="btn btn-success">
                            <i class="fas fa-plus"></i> Tambah Barang Baru
                        </a>
                    </div>

                    <div class="table-responsive">
                        @forelse($kategoris as $kategori)
                            @if($kategori->barangs->count() > 0)
                                <div class="mb-4">
                                    <h4 class="text-primary mb-3">
                                        <i class="fas fa-folder"></i> Kategori: {{ $kategori->nama_kategori }}
                                    </h4>
                                    <table class="table table-striped table-hover mb-4">
                                        <thead class="table-dark">
                                            <tr>
                                                <th>No</th>
                                                <th>Nama Barang</th>
                                                <th>Jumlah Barang</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($kategori->barangs as $index => $barang)
                                                <tr>
                                                    <td>{{ $index + 1 }}</td>
                                                    <td>{{ $barang->nama_barang }}</td>
                                                    <td>
                                                        <span class="badge bg-info">{{ $barang->jumlah_barang }}</span>
                                                    </td>
                                                    <td>
                                                        <a href="{{ route('barang.edit', $barang) }}" class="btn btn-warning btn-sm">
                                                            <i class="fas fa-edit"></i> Edit
                                                        </a>
                                                        <form action="{{ route('barang.destroy', $barang) }}" method="POST" class="d-inline">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-danger btn-sm" 
                                                                    onclick="return confirm('Apakah Anda yakin ingin menghapus barang ini?')">
                                                                <i class="fas fa-trash"></i> Hapus
                                                            </button>
                                                        </form>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endif
                        @empty
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle"></i> Belum ada kategori yang terdaftar
                            </div>
                        @endforelse

                        {{-- Tampilkan barang tanpa kategori --}}
                        @php
                            $barangTanpaKategori = \App\Models\Barang::whereNull('kategori_id')->get();
                        @endphp
                        @if($barangTanpaKategori->count() > 0)
                            <div class="mb-4">
                                <h4 class="text-warning mb-3">
                                    <i class="fas fa-question-circle"></i> Barang Tanpa Kategori
                                </h4>
                                <table class="table table-striped table-hover mb-4">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>No</th>
                                            <th>Nama Barang</th>
                                            <th>Jumlah Barang</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($barangTanpaKategori as $index => $barang)
                                            <tr>
                                                <td>{{ $index + 1 }}</td>
                                                <td>{{ $barang->nama_barang }}</td>
                                                <td>
                                                    <span class="badge bg-info">{{ $barang->jumlah_barang }}</span>
                                                </td>
                                                <td>
                                                    <a href="{{ route('barang.edit', $barang) }}" class="btn btn-warning btn-sm">
                                                        <i class="fas fa-edit"></i> Edit
                                                    </a>
                                                    <form action="{{ route('barang.destroy', $barang) }}" method="POST" class="d-inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-danger btn-sm" 
                                                                onclick="return confirm('Apakah Anda yakin ingin menghapus barang ini?')">
                                                            <i class="fas fa-trash"></i> Hapus
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif

                        {{-- Tampilkan pesan jika tidak ada barang sama sekali --}}
                        @if($kategoris->count() == 0 && $barangTanpaKategori->count() == 0)
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle"></i> Belum ada barang yang terdaftar
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
