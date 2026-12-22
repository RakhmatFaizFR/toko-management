
@extends('layouts.app')

@section('title', 'Edit Satuan')
@section('heading', 'Edit Satuan')

@section('content')
<div class="content-card">

    <div class="mb-4">
        <h5 class="fw-bold mb-1">Form Edit Satuan</h5>
        <p class="text-muted mb-0">Ubah informasi satuan barang.</p>
    </div>

    <form action="{{ route('satuan.update', $satuan->idsatuan) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label fw-semibold">Nama Satuan</label>
            <input
                type="text"
                name="nama_satuan"
                class="form-control @error('nama_satuan') is-invalid @enderror"
                value="{{ old('nama_satuan', $satuan->nama_satuan) }}"
                placeholder="Contoh: Kilogram, Liter, Pcs"
                required
            >

            @error('nama_satuan')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save me-1"></i> Simpan Perubahan
            </button>

            <a href="{{ route('satuan.index') }}" class="btn btn-light">
                Kembali
            </a>
        </div>
    </form>

</div>
@endsection
