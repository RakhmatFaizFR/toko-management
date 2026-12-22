@extends('layouts.app')
@section('title', 'Kartu Stok')
@section('heading', 'Kartu Stok')
@section('content')
<div class="content-card"><div class="mb-4"><h5 class="fw-bold mb-1">Riwayat Pergerakan Stok</h5><p class="text-muted mb-0">Saldo stok dihitung dari penerimaan, penjualan, dan retur.</p></div>
<div class="table-responsive"><table class="table table-hover align-middle"><thead class="table-light"><tr><th>ID</th><th>Waktu</th><th>Barang</th><th>Jenis</th><th>Masuk</th><th>Keluar</th><th>Saldo</th><th>ID Transaksi</th></tr></thead><tbody>
@forelse ($kartuStok as $item)
<tr><td>{{ $item->idkartu_stok }}</td><td>{{ $item->created_at }}</td><td>{{ $item->nama }} (#{{ $item->idbarang }})</td><td><span class="badge {{ $item->jenis_transaksi === 'P' ? 'bg-success' : ($item->jenis_transaksi === 'J' ? 'bg-primary' : 'bg-warning text-dark') }}">{{ $item->jenis_transaksi }}</span></td><td>{{ $item->masuk }}</td><td>{{ $item->keluar }}</td><td class="fw-bold">{{ $item->stock }}</td><td>{{ $item->idtransaksi }}</td></tr>
@empty <tr><td colspan="8" class="text-center text-muted py-4">Belum ada riwayat stok.</td></tr> @endforelse
</tbody></table></div><div class="small text-muted">Total catatan: {{ count($kartuStok) }}</div></div>
@endsection
