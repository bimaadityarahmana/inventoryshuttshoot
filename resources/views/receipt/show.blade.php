@extends('layouts.app')

@section('title', 'Struk Penyewaan')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-lg">
                <div class="card-header bg-primary text-white text-center">
                    <h4 class="mb-0">
                        <i class="fas fa-receipt"></i> Struk Penyewaan Barang
                    </h4>
                </div>
                <div class="card-body p-4">
                    <div class="text-center mb-4">
                        <h5 class="text-muted">Penyewaan Barang Bima</h5>
                        <p class="mb-0">Jl. Contoh No. 123, Kota</p>
                        <p class="mb-0">Telp: 0812-3456-7890</p>
                        <hr>
                    </div>

                    <div class="row mb-3">
                        <div class="col-6">
                            <strong>No. Transaksi:</strong>
                        </div>
                        <div class="col-6 text-end">
                            #{{ str_pad($penyewaan->id, 6, '0', STR_PAD_LEFT) }}
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-6">
                            <strong>Tanggal:</strong>
                        </div>
                        <div class="col-6 text-end">
                            {{ $penyewaan->created_at->format('d/m/Y H:i') }}
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-6">
                            <strong>Nama Peminjam:</strong>
                        </div>
                        <div class="col-6 text-end">
                            {{ $penyewaan->nama_peminjam }}
                        </div>
                    </div>

                    <hr>

                    <div class="row mb-2">
                        <div class="col-6">
                            <strong>Nama Barang:</strong>
                        </div>
                        <div class="col-6 text-end">
                            {{ $penyewaan->barang->nama_barang }}
                        </div>
                    </div>

                    <div class="row mb-2">
                        <div class="col-6">
                            <strong>Kategori:</strong>
                        </div>
                        <div class="col-6 text-end">
                            {{ $penyewaan->barang->kategori->nama_kategori ?? '-' }}
                        </div>
                    </div>

                    <div class="row mb-2">
                        <div class="col-6">
                            <strong>Jumlah:</strong>
                        </div>
                        <div class="col-6 text-end">
                            {{ $penyewaan->jumlah }} unit
                        </div>
                    </div>

                    <div class="row mb-2">
                        <div class="col-6">
                            <strong>Tanggal Sewa:</strong>
                        </div>
                        <div class="col-6 text-end">
                            {{ $penyewaan->tanggal_sewa->format('d/m/Y') }}
                        </div>
                    </div>

                    <div class="row mb-2">
                        <div class="col-6">
                            <strong>Tanggal Kembali:</strong>
                        </div>
                        <div class="col-6 text-end">
                            {{ $penyewaan->tanggal_kembali->format('d/m/Y') }}
                        </div>
                    </div>

                    <div class="row mb-2">
                        <div class="col-6">
                            <strong>Status:</strong>
                        </div>
                        <div class="col-6 text-end">
                            <span class="badge bg-{{ $penyewaan->status == 'dipinjam' ? 'warning' : 'success' }}">
                                {{ ucfirst($penyewaan->status) }}
                            </span>
                        </div>
                    </div>

                    <hr>

                    <div class="text-center mt-4">
                        <p class="text-muted mb-0">Terima kasih atas penyewaan Anda!</p>
                        <p class="text-muted">Simpan struk ini sebagai bukti penyewaan.</p>
                    </div>

                    <div class="text-center mt-4">
                        <button class="btn btn-primary" onclick="window.print()">
                            <i class="fas fa-print"></i> Cetak Struk
                        </button>
                        <a href="{{ route('transaksi.penyewaan') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    @media print {
        body * {
            visibility: hidden;
        }
        .card, .card * {
            visibility: visible;
        }
        .card {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
        }
        .btn {
            display: none;
        }
    }
</style>
@endsection
