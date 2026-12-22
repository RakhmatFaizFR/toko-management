@extends('layouts.app')
@section('title', 'Penerimaan')
@section('heading', 'Penerimaan')
@section('content')
<div class="content-card">
    @if (session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
    <div class="d-flex justify-content-between align-items-center mb-4"><div><h5 class="fw-bold mb-1">Daftar Penerimaan</h5><p class="text-muted mb-0">Barang yang sudah diterima dari vendor.</p></div><a href="{{ route('penerimaan.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Catat Penerimaan</a></div>
    <div class="table-responsive"><table class="table table-hover align-middle"><thead class="table-light"><tr><th>ID</th><th>Tanggal</th><th>ID Pengadaan</th><th>Pengguna</th><th>Jumlah Detail</th><th>Total</th></tr></thead><tbody>
    @forelse ($penerimaan as $item)
        <tr><td>{{ $item->idpenerimaan }}</td><td>{{ $item->created_at }}</td><td>{{ $item->idpengadaan }}</td><td>{{ $item->username }}</td><td>{{ $item->jumlah_detail }}</td><td>Rp {{ number_format($item->total_penerimaan, 0, ',', '.') }}</td></tr>
    @empty <tr><td colspan="6" class="text-center text-muted py-4">Belum ada penerimaan.</td></tr> @endforelse
    </tbody></table></div>
</div>
@endsection
