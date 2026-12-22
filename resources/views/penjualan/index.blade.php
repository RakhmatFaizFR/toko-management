@extends('layouts.app')
@section('title', 'Penjualan')
@section('heading', 'Penjualan')
@section('content')
<div class="content-card">
    @if (session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
    <div class="d-flex justify-content-between align-items-center mb-4"><div><h5 class="fw-bold mb-1">Daftar Penjualan</h5><p class="text-muted mb-0">Riwayat transaksi penjualan toko.</p></div><a href="{{ route('penjualan.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Buat Penjualan</a></div>
    <div class="table-responsive"><table class="table table-hover align-middle"><thead class="table-light"><tr><th>ID</th><th>Tanggal</th><th>Kasir</th><th>Subtotal</th><th>PPN</th><th>Total</th></tr></thead><tbody>
    @forelse ($penjualan as $item)
        <tr><td>{{ $item->idpenjualan }}</td><td>{{ $item->created_at }}</td><td>{{ $item->username }}</td><td>Rp {{ number_format($item->subtotal_nilai ?? 0, 0, ',', '.') }}</td><td>Rp {{ number_format($item->ppn ?? 0, 0, ',', '.') }}</td><td class="fw-bold">Rp {{ number_format($item->total_nilai ?? 0, 0, ',', '.') }}</td></tr>
    @empty <tr><td colspan="6" class="text-center text-muted py-4">Belum ada penjualan.</td></tr> @endforelse
    </tbody></table></div>
</div>
@endsection
