@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4>Daftar Surat Jalan Event</h4>
                    <a href="{{ route('suratjalan.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Buat Surat Jalan Baru
                    </a>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Event</th>
                                    <th>Tanggal Event</th>
                                    <th>Lokasi</th>
                                    <th>Crew</th>
                                    <th>Jumlah Barang</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($suratJalan as $index => $sj)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $sj->nama_event }}</td>
                                    <td>{{ $sj->tanggal_event->format('d/m/Y') }}</td>
                                    <td>{{ $sj->lokasi_event }}</td>
                                    <td>{{ $sj->crew_list }}</td>
                                    <td>{{ $sj->total_barang }} item</td>
                                    <td>
                                        <a href="{{ route('suratjalan.show', $sj->id) }}" class="btn btn-info btn-sm">
                                            <i class="fas fa-eye"></i> Lihat
                                        </a>
                                        <a href="{{ route('suratjalan.print', $sj->id) }}" class="btn btn-success btn-sm" target="_blank">
                                            <i class="fas fa-print"></i> Cetak
                                        </a>
                                        <form action="{{ route('suratjalan.destroy', $sj->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus surat jalan ini?')">
                                                <i class="fas fa-trash"></i> Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
