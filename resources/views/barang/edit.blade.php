
@extends('layouts.app')

@section('title', 'Edit Barang')
@section('heading', 'Edit Barang')

@section('content')

<div class="content-card">

    <div class="mb-4">
        <h5 class="fw-bold mb-1">Form Edit Barang</h5>
        <p class="text-muted mb-0">
            Perbarui informasi barang yang sudah tersimpan.
        </p>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

   <form action="{{ route('barang.update', $barang->idbarang) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold">Nama Barang</label>
                <input type="text" name="nama" class="form-control"
                    value="{{ old('nama', $barang->nama) }}" required>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold">Jenis Barang</label>
                <select name="jenis" class="form-select">
                    <option value="Makanan" {{ old('jenis', $barang->jenis) == 'Makanan' ? 'selected' : '' }}>Makanan</option>
                    <option value="Minuman" {{ old('jenis', $barang->jenis) == 'Minuman' ? 'selected' : '' }}>Minuman</option>
                    <option value="Perlengkapan" {{ old('jenis', $barang->jenis) == 'Perlengkapan' ? 'selected' : '' }}>Perlengkapan</option>
                </select>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold">Satuan</label>
                <select name="idsatuan" class="form-select">
                    @foreach ($satuan as $item)
                        <option value="{{ $item->idsatuan }}"
                            {{ old('idsatuan', $barang->idsatuan) == $item->idsatuan ? 'selected' : '' }}>
                            {{ $item->nama_satuan }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold">Harga</label>
                <input type="number" name="harga" class="form-control"
                    value="{{ old('harga', $barang->harga) }}" min="0" required>
            </div>
        </div>

        <div class="d-flex gap-2 mt-3">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save me-1"></i> Simpan Perubahan
            </button>

            <a href="{{ route('barang.index') }}" class="btn btn-light border">
                Kembali
            </a>
        </div>
    </form>

</div>

@endsection
