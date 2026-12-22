@extends('layouts.app')
@section('title', 'Buat Pengadaan')
@section('heading', 'Buat Pengadaan')
@section('content')
<div class="content-card"><h5 class="fw-bold mb-3">Form Pengadaan Barang</h5>
@if ($errors->any()) <div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div> @endif
<form method="POST" action="{{ route('pengadaan.store') }}">@csrf
<div class="row">
    <div class="col-md-6 mb-3"><label class="form-label">Pengguna</label><select name="iduser" class="form-select" required>@foreach ($pengguna as $u)<option value="{{ $u->iduser }}" @selected(old('iduser') == $u->iduser)>{{ $u->username }}</option>@endforeach</select></div>
    <div class="col-md-6 mb-3"><label class="form-label">Vendor</label><select name="idvendor" class="form-select" required>@foreach ($vendor as $v)<option value="{{ $v->idvendor }}" @selected(old('idvendor') == $v->idvendor)>{{ $v->nama_vendor }}</option>@endforeach</select></div>
    <div class="col-md-6 mb-3"><label class="form-label">Barang</label><select name="idbarang" class="form-select" required>@foreach ($barang as $b)<option value="{{ $b->idbarang }}" @selected(old('idbarang') == $b->idbarang)>{{ $b->nama }} (ID {{ $b->idbarang }})</option>@endforeach</select></div>
    <div class="col-md-6 mb-3"><label class="form-label">Harga Satuan</label><input type="number" name="harga_satuan" class="form-control" min="0" value="{{ old('harga_satuan') }}" required></div>
    <div class="col-md-6 mb-3"><label class="form-label">Jumlah</label><input type="number" name="jumlah" class="form-control" min="1" value="{{ old('jumlah', 1) }}" required></div>
    <div class="col-md-6 mb-3"><label class="form-label">PPN (%)</label><input type="number" name="ppn_persen" class="form-control" min="0" max="100" step="0.01" value="{{ old('ppn_persen', 0) }}" required></div>
</div>
<div class="alert alert-info small">Pengadaan mencatat pesanan ke vendor. Stok baru bertambah setelah proses penerimaan dicatat.</div>
<button class="btn btn-primary">Simpan Pengadaan</button> <a href="{{ route('pengadaan.index') }}" class="btn btn-light border">Kembali</a>
</form></div>
@endsection
