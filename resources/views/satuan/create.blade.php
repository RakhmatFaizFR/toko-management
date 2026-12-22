
@extends('layouts.app')

@section('title', 'Tambah Satuan')
@section('heading', 'Tambah Satuan')

@section('content')
<div class="content-card">

    <div class="mb-4">
        <h5 class="fw-bold mb-1">Form Tambah Satuan</h5>
        <p class="text-muted mb-0">Masukkan nama satuan baru.</p>
    </div>

    <form action="{{ route('satuan.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label fw-semibold">Nama Satuan</label>
            <input
                type="text"
                name="nama_satuan"
                class="form-control @error('nama_satuan') is-invalid @enderror"
                placeholder="Contoh: Kilogram, Liter, Pcs"
                value="{{ old('nama_satuan') }}"
                required
            >

            @error('nama_satuan')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save me-1"></i> Simpan Satuan
            </button>

            <a href="{{ route('satuan.index') }}" class="btn btn-light">
                Kembali
            </a>
        </div>
    </form>

</div>
@endsection
