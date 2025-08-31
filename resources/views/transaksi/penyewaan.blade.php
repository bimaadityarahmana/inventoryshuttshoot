@extends('layouts.app')

@section('title', 'Transaksi Penyewaan')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h4 class="mb-0">
                        <i class="fas fa-handshake"></i> Transaksi Penyewaan Barang
                    </h4>
                </div>
                <div class="card-body">
                    
                    @if(session('success'))
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle"></i> {{ session('success') }}
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
                        </div>
                    @endif

                    <div class="row">
                        <div class="col-md-8">
                            <div class="card">
                                <div class="card-header bg-primary text-white">
                                    <h5 class="mb-0">Form Penyewaan Barang</h5>
                                </div>
                                <div class="card-body">
                                    <form action="{{ route('transaksi.penyewaan.store') }}" method="POST">
                                        @csrf
                                        <div class="mb-3">
                                            <label for="nama_peminjam" class="form-label">Nama Peminjam</label>
                                            <input type="text" class="form-control @error('nama_peminjam') is-invalid @enderror" 
                                                   id="nama_peminjam" name="nama_peminjam" 
                                                   value="{{ old('nama_peminjam') }}" required>
                                            @error('nama_peminjam')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label for="barang_id" class="form-label">Pilih Barang</label>
                                            <select class="form-select @error('barang_id') is-invalid @enderror" 
                                                    id="barang_id" name="barang_id" required>
                                                <option value="">-- Pilih Barang --</option>
                                                @foreach($barangs as $barang)
                                                    @php
                                                        $jumlahDipinjam = $barang->penyewaan()
                                                            ->where('status', 'dipinjam')
                                                            ->sum('jumlah');
                                                        $jumlahTersedia = $barang->jumlah_barang - $jumlahDipinjam;
                                                    @endphp
                                                    <option value="{{ $barang->id }}" 
                                                            data-stok="{{ $jumlahTersedia }}"
                                                            {{ old('barang_id') == $barang->id ? 'selected' : '' }}>
                                                        {{ $barang->nama_barang }} - {{ $barang->kategori->nama_kategori ?? 'Tidak ada kategori' }} 
                                                        (Tersedia: {{ $jumlahTersedia }} unit)
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('barang_id')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label for="jumlah" class="form-label">Jumlah</label>
                                            <input type="number" class="form-control @error('jumlah') is-invalid @enderror" 
                                                   id="jumlah" name="jumlah" min="1" 
                                                   value="{{ old('jumlah', 1) }}" required>
                                            <small class="text-muted" id="stok-info">Pilih barang terlebih dahulu untuk melihat stok tersedia</small>
                                            @error('jumlah')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label for="tanggal_sewa" class="form-label">Tanggal Sewa</label>
                                            <input type="date" class="form-control @error('tanggal_sewa') is-invalid @enderror" 
                                                   id="tanggal_sewa" name="tanggal_sewa" 
                                                   value="{{ old('tanggal_sewa', date('Y-m-d')) }}" required>
                                            @error('tanggal_sewa')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label for="tanggal_kembali" class="form-label">Tanggal Kembali</label>
                                            <input type="date" class="form-control @error('tanggal_kembali') is-invalid @enderror" 
                                                   id="tanggal_kembali" name="tanggal_kembali" 
                                                   value="{{ old('tanggal_kembali', date('Y-m-d', strtotime('+1 day'))) }}" required>
                                            @error('tanggal_kembali')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        
                                        <button type="submit" class="btn btn-success">
                                            <i class="fas fa-save"></i> Simpan Transaksi
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-header bg-info text-white">
                                    <h5 class="mb-0">Informasi</h5>
                                </div>
                                <div class="card-body">
                                    <div class="alert alert-info">
                                        <h6><i class="fas fa-info-circle"></i> Petunjuk:</h6>
                                        <ul class="mb-0">
                                            <li>Pilih barang yang tersedia</li>
                                            <li>Isi jumlah sesuai kebutuhan</li>
                                            <li>Pastikan tanggal sewa dan kembali benar</li>
                                        </ul>
                                    </div>
                                    
                                    <div class="alert alert-warning">
                                        <h6><i class="fas fa-exclamation-triangle"></i> Perhatian:</h6>
                                        <p class="mb-0">Pastikan barang dikembalikan tepat waktu untuk menghindari denda.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header bg-secondary text-white">
                                    <h5 class="mb-0">Daftar Transaksi Penyewaan</h5>
                                </div>
                                <div class="card-body">
                                    @if($penyewaan->isEmpty())
                                        <div class="alert alert-info">
                                            <i class="fas fa-info-circle"></i> Belum ada transaksi penyewaan.
                                        </div>
                                    @else
                                        <div class="table-responsive">
                                            <table class="table table-striped">
                                                <thead>
                                                    <tr>
                                                        <th>No</th>
                                                        <th>Nama Peminjam</th>
                                                        <th>Barang</th>
                                                        <th>Kategori</th>
                                                        <th>Jumlah</th>
                                                        <th>Tanggal Sewa</th>
                                                        <th>Tanggal Kembali</th>
                                                        <th>Status</th>
                                                        <th>Aksi</th>
                                                        <th>Struk</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($penyewaan as $index => $sewa)
                                                        <tr>
                                                            <td>{{ $index + 1 }}</td>
                                                            <td>{{ $sewa->nama_peminjam }}</td>
                                                            <td>{{ $sewa->barang->nama_barang ?? 'Barang tidak ditemukan' }}</td>
                                                            <td>{{ $sewa->barang->kategori->nama_kategori ?? '-' }}</td>
                                                            <td>{{ $sewa->jumlah }}</td>
                                                            <td>{{ $sewa->tanggal_sewa->format('d/m/Y') }}</td>
                                                            <td>{{ $sewa->tanggal_kembali->format('d/m/Y') }}</td>
                                                            <td>{!! $sewa->getStatusBadge() !!}</td>
                                                            <td>
                                                                @if($sewa->status == 'dipinjam')
                                                                    <form action="{{ route('transaksi.penyewaan.return', $sewa->id) }}" method="POST" class="d-inline">
                                                                        @csrf
                                                                        <button type="submit" class="btn btn-success btn-sm" 
                                                                                onclick="return confirm('Apakah Anda yakin barang sudah dikembalikan?')">
                                                                            <i class="fas fa-check"></i> Kembali
                                                                        </button>
                                                                    </form>
                                                                @else
                                                                    <span class="badge bg-success">Sudah Kembali</span>
                                                                @endif
                                                            </td>
                                                            <td>
                                                                <a href="{{ route('receipt.show', $sewa->id) }}" target="_blank" class="btn btn-primary btn-sm">
                                                                    <i class="fas fa-print"></i> Cetak Struk
                                                                </a>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('barang_id').addEventListener('change', function() {
    const selectedOption = this.options[this.selectedIndex];
    const stok = selectedOption.getAttribute('data-stok');
    const stokInfo = document.getElementById('stok-info');
    
    if (stok) {
        stokInfo.textContent = `Stok tersedia: ${stok} unit`;
        document.getElementById('jumlah').max = stok;
    } else {
        stokInfo.textContent = 'Pilih barang terlebih dahulu untuk melihat stok tersedia';
        document.getElementById('jumlah').max = '';
    }
});

document.getElementById('tanggal_sewa').addEventListener('change', function() {
    const sewaDate = new Date(this.value);
    const kembaliInput = document.getElementById('tanggal_kembali');
    const kembaliDate = new Date(sewaDate);
    kembaliDate.setDate(kembaliDate.getDate() + 1);
    
    const formatDate = (date) => {
        return date.toISOString().split('T')[0];
    };
    
    kembaliInput.min = formatDate(kembaliDate);
    if (new Date(kembaliInput.value) <= sewaDate) {
        kembaliInput.value = formatDate(kembaliDate);
    }
});
</script>
@endsection
