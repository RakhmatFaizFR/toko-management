@extends('layouts.app')
@section('title', 'Catat Retur')
@section('heading', 'Catat Retur')
@section('content')
<div class="content-card"><h5 class="fw-bold mb-3">Form Retur Barang ke Vendor</h5>
@if ($errors->any()) <div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div> @endif
@if (count($detailPenerimaan) === 0) <div class="alert alert-warning">Belum ada detail penerimaan yang dapat diretur.</div> @else
<form method="POST" action="{{ route('retur.store') }}">@csrf
<div class="mb-3"><label class="form-label">Barang dari Penerimaan</label><select name="iddetail_penerimaan" class="form-select" required>@foreach ($detailPenerimaan as $d)<option value="{{ $d->iddetail_penerimaan }}" @selected(old('iddetail_penerimaan') == $d->iddetail_penerimaan)>Penerimaan #{{ $d->idpenerimaan }} — {{ $d->nama_barang }} (diterima {{ $d->jumlah_terima }})</option>@endforeach</select></div>
<div class="mb-3"><label class="form-label">Pengguna</label><select name="iduser" class="form-select" required>@foreach ($pengguna as $u)<option value="{{ $u->iduser }}" @selected(old('iduser') == $u->iduser)>{{ $u->username }}</option>@endforeach</select></div>
<div class="row"><div class="col-md-6 mb-3"><label class="form-label">Jumlah Retur</label><input type="number" name="jumlah" class="form-control" min="1" value="{{ old('jumlah', 1) }}" required></div><div class="col-md-6 mb-3"><label class="form-label">Alasan</label><input name="alasan" class="form-control" maxlength="200" value="{{ old('alasan') }}" required></div></div>
<div class="alert alert-info small">Retur ke vendor akan dicatat sebagai barang keluar dengan kode transaksi R pada kartu stok.</div>
<button class="btn btn-primary">Simpan Retur</button> <a href="{{ route('retur.index') }}" class="btn btn-light border">Kembali</a>
</form>@endif
</div>
@endsection
