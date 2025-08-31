@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4>Detail Surat Jalan Event</h4>
                    <div>
                        <a href="{{ route('suratjalan.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h5>Informasi Event</h5>
                            <table class="table table-bordered">
                                <tr>
                                    <th width="30%">Nama Event</th>
                                    <td>{{ $suratJalan->nama_event }}</td>
                                </tr>
                                <tr>
                                    <th>Tanggal Event</th>
                                    <td>{{ $suratJalan->tanggal_event->format('d F Y') }}</td>
                                </tr>
                                <tr>
                                    <th>Lokasi</th>
                                    <td>{{ $suratJalan->lokasi_event }}</td>
                                </tr>
                                <tr>
                                    <th>Deskripsi</th>
                                    <td>{{ $suratJalan->deskripsi_event ?? '-' }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h5>Informasi Crew</h5>
                            <div class="card">
                                <div class="card-body">
                                    @if(is_array($suratJalan->crew_berangkat))
                                        <ul class="list-group">
                                            @foreach($suratJalan->crew_berangkat as $crew)
                                                <li class="list-group-item">{{ $crew }}</li>
                                            @endforeach
                                        </ul>
                                    @else
                                        <p class="text-muted">{{ $suratJalan->crew_berangkat }}</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <h5>Daftar Barang yang Dibawa</h5>
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Barang</th>
                                    <th>Jumlah</th>
                                    <th>Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($suratJalan->barangs as $index => $barang)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $barang->nama_barang }}</td>
                                    <td>{{ $barang->pivot->jumlah }}</td>
                                    <td>{{ $barang->pivot->keterangan ?? '-' }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th colspan="2">Total</th>
                                    <th>{{ $suratJalan->total_barang }} item</th>
                                    <th></th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <div class="mt-4">
                        <div class="d-flex justify-content-between">
                            <div>
                                <small class="text-muted">Dibuat pada: {{ $suratJalan->created_at->format('d/m/Y H:i') }}</small>
                            </div>
                            <div>
                                <form action="{{ route('suratjalan.destroy', $suratJalan->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus surat jalan ini?')">
                                        <i class="fas fa-trash"></i> Hapus Surat Jalan
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
