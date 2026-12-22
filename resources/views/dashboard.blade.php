
@extends('layouts.app')

@section('title', 'Dashboard - Toko Management')
@section('heading', 'Dashboard')

@section('content')

<div class="mb-4">
    <h4 class="fw-bold">Selamat Datang, Administrator!</h4>
    <p class="text-secondary">
        Berikut ringkasan informasi sistem manajemen toko kamu.
    </p>
</div>

{{-- Statistik --}}
<div class="row g-4 mb-4">

    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between">
                <div>
                    <p class="text-secondary mb-2">Total Barang</p>
                    <h3 class="fw-bold">{{ $totalBarang }}</h3>
                    <small class="text-secondary">Data barang terdaftar</small>
                </div>
                <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                    <i class="bi bi-box-seam"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between">
                <div>
                    <p class="text-secondary mb-2">Total Vendor</p>
                    <h3 class="fw-bold">{{ $totalVendor }}</h3>
                    <small class="text-secondary">Vendor terdaftar</small>
                </div>
                <div class="stat-icon bg-success bg-opacity-10 text-success">
                    <i class="bi bi-truck"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between">
                <div>
                    <p class="text-secondary mb-2">Total Pengadaan</p>
                    <h3 class="fw-bold">{{ $totalPengadaan }}</h3>
                    <small class="text-secondary">Transaksi pengadaan</small>
                </div>
                <div class="stat-icon bg-warning bg-opacity-10 text-warning">
                    <i class="bi bi-cart-plus"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between">
                <div>
                    <p class="text-secondary mb-2">Total Penjualan</p>
                    <h3 class="fw-bold">{{ $totalPenjualan }}</h3>
                    <small class="text-secondary">Transaksi penjualan</small>
                </div>
                <div class="stat-icon bg-info bg-opacity-10 text-info">
                    <i class="bi bi-cart-check"></i>
                </div>
            </div>
        </div>
    </div>

</div>

{{-- Tabel barang --}}
<div class="content-card">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h5 class="fw-bold mb-1">Data Barang Terbaru</h5>
            <small class="text-secondary">
                Lima data barang berdasarkan ID terbaru
            </small>
        </div>

        <a href="{{ route('barang.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg me-1"></i>
            Tambah Barang
        </a>
    </div>

    <div class="table-responsive">
        <table class="table align-middle">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Nama Barang</th>
                    <th>Jenis</th>
                    <th>Harga</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($barangTerbaru as $barang)
                    <tr>
                        <td>{{ $barang->idbarang }}</td>
                        <td class="fw-semibold">
                            {{ $barang->nama }}
                        </td>
                        <td>{{ $barang->jenis }}</td>
                        <td>
                            Rp {{ number_format($barang->harga, 0, ',', '.') }}
                        </td>
                        <td>
                            @if ($barang->status == 1)
                                <span class="badge bg-success bg-opacity-10 text-success">
                                    Aktif
                                </span>
                            @else
                                <span class="badge bg-secondary bg-opacity-10 text-secondary">
                                    Tidak Aktif
                                </span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-secondary py-4">
                            Belum ada data barang.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

@endsection
