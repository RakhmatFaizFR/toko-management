@extends('layouts.app')
@section('title', 'Pengadaan')
@section('heading', 'Pengadaan')
@section('content')
<div class="content-card">
    @if (session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
    <div class="d-flex justify-content-between align-items-center mb-4"><div><h5 class="fw-bold mb-1">Daftar Pengadaan</h5><p class="text-muted mb-0">Catatan pembelian barang dari vendor.</p></div><a href="{{ route('pengadaan.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Buat Pengadaan</a></div>
    <div class="table-responsive"><table class="table table-hover align-middle"><thead class="table-light"><tr><th>ID</th><th>Tanggal</th><th>Vendor</th><th>Pengguna</th><th>Status</th><th>Total</th></tr></thead><tbody>
    @forelse ($pengadaan as $item)
        <tr><td>{{ $item->idpengadaan }}</td><td>{{ $item->timestamp }}</td><td>{{ $item->nama_vendor }}</td><td>{{ $item->username }}</td><td>{{ $item->status }}</td><td>Rp {{ number_format($item->total_nilai ?? 0, 0, ',', '.') }}</td></tr>
    @empty <tr><td colspan="6" class="text-center text-muted py-4">Belum ada pengadaan.</td></tr> @endforelse
    </tbody></table></div>
</div>
@endsection
