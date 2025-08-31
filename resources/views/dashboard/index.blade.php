@extends('layouts.app-mobile')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <h1 class="h3 mb-4">Dashboard</h1>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total Barang</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalBarang }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-boxes fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Total Kategori</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalKategori }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-tags fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Total Penyewaan</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalPenyewaan }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-exchange-alt fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Penyewaan Aktif</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $penyewaanAktif }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-clock fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-secondary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-secondary text-uppercase mb-1">
                                Total Surat Jalan</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalSuratJalan }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-file-alt fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Recent Transactions -->
        <div class="col-lg-8 mb-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold">Data Sewa Alat</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>Nama Peminjam</th>
                                    <th>Barang</th>
                                    <th>Jumlah</th>
                                    <th>Tanggal Sewa</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentPenyewaan as $penyewaan)
                                <tr>
                                    <td>{{ $penyewaan->nama_peminjam }}</td>
                                    <td>{{ $penyewaan->barang->nama_barang ?? '-' }}</td>
                                    <td>{{ $penyewaan->jumlah }}</td>
                                    <td>{{ $penyewaan->tanggal_sewa->format('d/m/Y') }}</td>
                                    <td>{!! $penyewaan->getStatusBadge() !!}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center">Belum ada transaksi</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Low Stock Items -->
        <div class="col-lg-4 mb-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold">Data Barang</h6>
                </div>
                <div class="card-body">
                    @forelse($lowStockItems as $item)
                    <div class="mb-2">
                        <div class="d-flex justify-content-between">
                            <span>{{ $item->nama_barang }}</span>
                            <span class="badge badge-danger">{{ $item->jumlah_barang }} unit</span>
                        </div>
                    </div>
                    @empty
                    <p class="text-center">Semua stok barang aman</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Surat Jalan Updates -->
    <div class="row">
        <div class="col-12 mb-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold">Surat Jalan Terbaru</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>Nama Event</th>
                                    <th>Tanggal Event</th>
                                    <th>Lokasi</th>
                                    <th>Jumlah Barang</th>
                                    <th>Update Terakhir</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentSuratJalan as $suratJalan)
                                <tr>
                                    <td>{{ $suratJalan->nama_event }}</td>
                                    <td>{{ $suratJalan->tanggal_event->format('d/m/Y') }}</td>
                                    <td>{{ $suratJalan->lokasi_event }}</td>
                                    <td>{{ $suratJalan->total_barang }} unit</td>
                                    <td>{{ $suratJalan->updated_at->diffForHumans() }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center">Belum ada surat jalan</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
    .border-left-primary {
        border-left: .25rem solid #f8f8f8 !important;
    }
    .border-left-success {
        border-left: .25rem solid #1cc88a !important;
    }
    .border-left-info {
        border-left: .25rem solid #36b9cc !important;
    }
    .border-left-warning {
        border-left: .25rem solid #f6c23e !important;
    }
</style>
@endsection
