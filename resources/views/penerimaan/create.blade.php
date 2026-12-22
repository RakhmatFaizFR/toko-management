@extends('layouts.app')
@section('title', 'Catat Penerimaan')
@section('heading', 'Catat Penerimaan')
@section('content')
<div class="content-card"><h5 class="fw-bold mb-3">Form Penerimaan Barang</h5>
@if ($errors->any()) <div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div> @endif
@if (count($pengadaan) === 0) <div class="alert alert-warning">Belum ada detail pengadaan. Buat pengadaan terlebih dahulu.</div> @else
<form method="POST" action="{{ route('penerimaan.store') }}">@csrf
<div class="mb-3"><label class="form-label">Detail Pengadaan</label><select name="iddetail_pengadaan" class="form-select" required>@foreach ($pengadaan as $d)<option value="{{ $d->iddetail_pengadaan }}" @selected(old('iddetail_pengadaan') == $d->iddetail_pengadaan)>Pengadaan #{{ $d->idpengadaan }} — {{ $d->nama_barang }} (pesanan {{ $d->jumlah }})</option>@endforeach</select></div>
<div class="mb-3"><label class="form-label">Pengguna Penerima</label><select name="iduser" class="form-select" required>@foreach ($pengguna as $u)<option value="{{ $u->iduser }}" @selected(old('iduser') == $u->iduser)>{{ $u->username }}</option>@endforeach</select></div>
<div class="row"><div class="col-md-6 mb-3"><label class="form-label">Jumlah Diterima</label><input type="number" name="jumlah_terima" class="form-control" min="1" value="{{ old('jumlah_terima', 1) }}" required></div><div class="col-md-6 mb-3"><label class="form-label">Harga Satuan Terima</label><input type="number" name="harga_satuan_terima" class="form-control" min="0" value="{{ old('harga_satuan_terima', 0) }}" required></div></div>
<div class="alert alert-info small">Setelah detail penerimaan disimpan, Trigger <code>trg_stok_penerimaan</code> akan mencatat stok masuk secara otomatis.</div>
<button class="btn btn-primary">Simpan Penerimaan</button> <a href="{{ route('penerimaan.index') }}" class="btn btn-light border">Kembali</a>
</form>@endif
</div>
@endsection
