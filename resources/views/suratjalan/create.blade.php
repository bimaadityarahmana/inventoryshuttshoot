@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4>Buat Surat Jalan Event</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('suratjalan.store') }}" method="POST">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="nama_event" class="form-label">Nama Event *</label>
                                    <input type="text" class="form-control" id="nama_event" name="nama_event" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="tanggal_event" class="form-label">Tanggal Event *</label>
                                    <input type="date" class="form-control" id="tanggal_event" name="tanggal_event" required>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="lokasi_event" class="form-label">Lokasi Event *</label>
                            <input type="text" class="form-control" id="lokasi_event" name="lokasi_event" required>
                        </div>

                        <div class="mb-3">
                            <label for="deskripsi_event" class="form-label">Deskripsi Event</label>
                            <textarea class="form-control" id="deskripsi_event" name="deskripsi_event" rows="3"></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Crew yang Berangkat *</label>
                            <div id="crew-container">
                                <div class="input-group mb-2">
                                    <input type="text" class="form-control" name="crew_berangkat[]" placeholder="Nama crew" required>
                                    <button type="button" class="btn btn-danger" onclick="removeCrewField(this)">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                            </div>
                            <button type="button" class="btn btn-secondary btn-sm mt-2" onclick="addCrewField()">
                                <i class="fas fa-plus"></i> Tambah Crew
                            </button>
                        </div>

                        <hr>
                        <h5>Barang yang Dibawa</h5>

                        <div id="barang-container">
                            <div class="barang-item card mb-3">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-5">
                                            <div class="mb-3">
                                                <label class="form-label">Barang *</label>
                                                <select class="form-select" name="barang_id[]" required>
                                                    <option value="">Pilih Barang</option>
                                                    @foreach($barangs as $barang)
                                                        <option value="{{ $barang->id }}">{{ $barang->nama_barang }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="mb-3">
                                                <label class="form-label">Jumlah *</label>
                                                <input type="number" class="form-control" name="jumlah[]" min="1" required>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="mb-3">
                                                <label class="form-label">Keterangan</label>
                                                <input type="text" class="form-control" name="keterangan[]">
                                            </div>
                                        </div>
                                        <div class="col-md-1">
                                            <div class="mb-3">
                                                <label class="form-label">&nbsp;</label>
                                                <button type="button" class="btn btn-danger w-100" onclick="removeBarangField(this)">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <button type="button" class="btn btn-secondary mb-3" onclick="addBarangField()">
                            <i class="fas fa-plus"></i> Tambah Barang
                        </button>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">Simpan Surat Jalan</button>
                            <a href="{{ route('suratjalan.index') }}" class="btn btn-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function addCrewField() {
    const container = document.getElementById('crew-container');
    const newField = document.createElement('div');
    newField.className = 'input-group mb-2';
    newField.innerHTML = `
        <input type="text" class="form-control" name="crew_berangkat[]" placeholder="Nama crew" required>
        <button type="button" class="btn btn-danger" onclick="removeCrewField(this)">
            <i class="fas fa-times"></i>
        </button>
    `;
    container.appendChild(newField);
}

function removeCrewField(button) {
    if (document.querySelectorAll('#crew-container .input-group').length > 1) {
        button.parentElement.remove();
    }
}

function addBarangField() {
    const container = document.getElementById('barang-container');
    const newField = document.createElement('div');
    newField.className = 'barang-item card mb-3';
    newField.innerHTML = `
        <div class="card-body">
            <div class="row">
                <div class="col-md-5">
                    <div class="mb-3">
                        <label class="form-label">Barang *</label>
                        <select class="form-select" name="barang_id[]" required>
                            <option value="">Pilih Barang</option>
                            @foreach($barangs as $barang)
                                <option value="{{ $barang->id }}">{{ $barang->nama_barang }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="mb-3">
                        <label class="form-label">Jumlah *</label>
                        <input type="number" class="form-control" name="jumlah[]" min="1" required>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="mb-3">
                        <label class="form-label">Keterangan</label>
                        <input type="text" class="form-control" name="keterangan[]">
                    </div>
                </div>
                <div class="col-md-1">
                    <div class="mb-3">
                        <label class="form-label">&nbsp;</label>
                        <button type="button" class="btn btn-danger w-100" onclick="removeBarangField(this)">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    `;
    container.appendChild(newField);
}

function removeBarangField(button) {
    if (document.querySelectorAll('#barang-container .barang-item').length > 1) {
        button.closest('.barang-item').remove();
    }
}
</script>
@endsection
