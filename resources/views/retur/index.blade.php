@extends('layouts.app')
@section('title', 'Retur')
@section('heading', 'Retur Barang')
@section('content')
<div class="content-card">
    @if (session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
    <div class="d-flex justify-content-between align-items-center mb-4"><div><h5 class="fw-bold mb-1">Daftar Retur</h5><p class="text-muted mb-0">Riwayat pengembalian barang ke vendor.</p></div><a href="{{ route('retur.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Catat Retur</a></div>
    <div class="table-responsive"><table class="table table-hover align-middle"><thead class="table-light"><tr><th>ID Retur</th><th>Tanggal</th><th>ID Penerimaan</th><th>Pengguna</th><th>Jumlah Barang</th></tr></thead><tbody>
    @forelse ($retur as $item)
        <tr><td>{{ $item->idretur }}</td><td>{{ $item->created_at }}</td><td>{{ $item->idpenerimaan }}</td><td>{{ $item->username }}</td><td>{{ $item->total_barang }}</td></tr>
    @empty <tr><td colspan="5" class="text-center text-muted py-4">Belum ada retur.</td></tr> @endforelse
    </tbody></table></div>
</div>
@endsection
