@extends('layouts.app')
@section('title', 'Margin Penjualan')
@section('heading', 'Margin Penjualan')
@section('content')
<div class="content-card mb-4">
    <h5 class="fw-bold mb-3">Tambah Margin Baru</h5>
    @if ($errors->any()) <div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div> @endif
    @if (session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
    <form method="POST" action="{{ route('margin.store') }}">@csrf
        <div class="row"><div class="col-md-6 mb-3"><label class="form-label">Persentase Margin (%)</label><input type="number" name="persen" class="form-control" min="0" max="100" step="0.01" required></div>
        <div class="col-md-6 mb-3"><label class="form-label">Pengguna</label><select name="iduser" class="form-select" required>@foreach ($pengguna as $u)<option value="{{ $u->iduser }}">{{ $u->username }}</option>@endforeach</select></div></div>
        <button class="btn btn-primary">Simpan dan Aktifkan</button>
    </form>
</div>
<div class="content-card"><h5 class="fw-bold mb-3">Riwayat Margin</h5><div class="table-responsive"><table class="table table-hover align-middle"><thead class="table-light"><tr><th>ID</th><th>Dibuat</th><th>Persentase</th><th>Status</th><th>Pengguna</th><th>Diubah</th></tr></thead><tbody>
@forelse ($margin as $item)
<tr><td>{{ $item->idmargin_penjualan }}</td><td>{{ $item->created_at }}</td><td>{{ $item->persen }}%</td><td>@if ($item->status == 1)<span class="badge bg-success">Aktif</span>@else<span class="badge bg-secondary">Tidak Aktif</span>@endif</td><td>{{ $item->username }}</td><td>{{ $item->updated_at ?? '-' }}</td></tr>
@empty <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data margin.</td></tr> @endforelse
</tbody></table></div></div>
@endsection
