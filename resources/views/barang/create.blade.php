
@extends('layouts.app')

@section('title', 'Tambah Barang')
@section('heading', 'Tambah Barang')

@section('content')

<div class="content-card">

    <div class="mb-4">
        <h5 class="fw-bold mb-1">Form Tambah Barang</h5>
        <p class="text-muted mb-0">
            Masukkan informasi barang yang ingin ditambahkan.
        </p>
    </div>

   <form action="{{ route('barang.store') }}" method="POST">
        @csrf

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold">Nama Barang</label>
                <input type="text" name="nama" class="form-control"
                    placeholder="Contoh: Indomie Goreng" value="{{ old('nama') }}" required>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold">Jenis Barang</label>
                <input type="text" name="jenis" class="form-control"
                    placeholder="Contoh: Makanan" value="{{ old('jenis') }}" required>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold">Satuan</label>
                <select name="idsatuan" class="form-select" required>
                    <option value="">Pilih Satuan</option>
                    @foreach ($satuan as $item)
                        <option value="{{ $item->idsatuan }}" {{ old('idsatuan') == $item->idsatuan ? 'selected' : '' }}>
                            {{ $item->nama_satuan }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold">Harga</label>
                <input type="number" name="harga" class="form-control"
                    placeholder="Contoh: 5000" value="{{ old('harga') }}" min="0" required>
            </div>
        </div>

        <div class="d-flex gap-2 mt-3">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save me-1"></i> Simpan Barang
            </button>

            <a href="{{ route('barang.index') }}" class="btn btn-light border">
                Kembali
            </a>
        </div>
    </form>

</div>

@endsection
