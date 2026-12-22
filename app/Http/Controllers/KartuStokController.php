<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class KartuStokController extends Controller
{
    public function index()
    {
        $kartuStok = collect(DB::select(
            'SELECT ks.idkartu_stok, ks.jenis_transaksi, ks.masuk, ks.keluar,
                    ks.stock, ks.created_at, ks.idtransaksi, ks.idbarang, b.nama
             FROM kartu_stok ks
             INNER JOIN barang b ON b.idbarang = ks.idbarang
             ORDER BY ks.idkartu_stok DESC'
        ));
        return view('kartu-stok.index', compact('kartuStok'));
    }
}
