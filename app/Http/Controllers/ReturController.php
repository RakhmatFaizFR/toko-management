<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReturController extends Controller
{
    public function index()
    {
        $retur = collect(DB::select(
            'SELECT r.idretur, r.created_at, r.idpenerimaan, u.username,
                    COUNT(dr.iddetail_retur) AS jumlah_detail,
                    COALESCE(SUM(dr.jumlah), 0) AS total_barang
             FROM retur r
             INNER JOIN `user` u ON u.iduser = r.iduser
             LEFT JOIN detail_retur dr ON dr.idretur = r.idretur
             GROUP BY r.idretur, r.created_at, r.idpenerimaan, u.username
             ORDER BY r.idretur DESC'
        ));
        return view('retur.index', compact('retur'));
    }

    public function create()
    {
        $detailPenerimaan = collect(DB::select(
            'SELECT dp.iddetail_penerimaan, dp.idpenerimaan, dp.barang_idbarang,
                    dp.jumlah_terima, b.nama AS nama_barang, p.created_at
             FROM detail_penerimaan dp
             INNER JOIN barang b ON b.idbarang = dp.barang_idbarang
             INNER JOIN penerimaan p ON p.idpenerimaan = dp.idpenerimaan
             ORDER BY dp.iddetail_penerimaan DESC'
        ));
        $pengguna = collect(DB::select('SELECT iduser, username FROM `user` ORDER BY username'));
        return view('retur.create', compact('detailPenerimaan', 'pengguna'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'iddetail_penerimaan' => 'required|integer|min:1',
            'iduser' => 'required|integer|min:1',
            'jumlah' => 'required|integer|min:1',
            'alasan' => 'required|string|max:200',
        ]);

        $detail = DB::selectOne(
            'SELECT dp.idpenerimaan, dp.barang_idbarang, dp.jumlah_terima,
                    COALESCE((SELECT SUM(masuk - keluar) FROM kartu_stok WHERE idbarang = dp.barang_idbarang), 0) AS stok,
                    COALESCE((SELECT SUM(dr.jumlah) FROM detail_retur dr
                              WHERE dr.iddetail_penerimaan = dp.iddetail_penerimaan), 0) AS sudah_diretur
             FROM detail_penerimaan dp
             WHERE dp.iddetail_penerimaan = ?
             LIMIT 1',
            [$data['iddetail_penerimaan']]
        );

        if (!$detail || !DB::selectOne('SELECT iduser FROM `user` WHERE iduser = ? LIMIT 1', [$data['iduser']])) {
            return back()->withErrors(['iddetail_penerimaan' => 'Detail penerimaan atau pengguna tidak ditemukan.'])->withInput();
        }
        $sisaDariPenerimaan = (int) $detail->jumlah_terima - (int) $detail->sudah_diretur;
        if ((int) $data['jumlah'] > $sisaDariPenerimaan) {
            return back()->withErrors(['jumlah' => "Jumlah retur melebihi sisa barang dari penerimaan ({$sisaDariPenerimaan})."])->withInput();
        }
        if ((int) $data['jumlah'] > (int) $detail->stok) {
            return back()->withErrors(['jumlah' => 'Jumlah retur melebihi stok tersedia.'])->withInput();
        }

        DB::transaction(function () use ($data, $detail) {
            DB::insert(
                'INSERT INTO retur (idpenerimaan, iduser) VALUES (?, ?)',
                [$detail->idpenerimaan, $data['iduser']]
            );
            $idRetur = (int) DB::getPdo()->lastInsertId();

            DB::insert(
                'INSERT INTO detail_retur (jumlah, alasan, idretur, iddetail_penerimaan)
                 VALUES (?, ?, ?, ?)',
                [$data['jumlah'], $data['alasan'], $idRetur, $data['iddetail_penerimaan']]
            );

            $stokBaru = (int) $detail->stok - (int) $data['jumlah'];
            DB::insert(
                'INSERT INTO kartu_stok (jenis_transaksi, masuk, keluar, stock, idtransaksi, idbarang)
                 VALUES (?, 0, ?, ?, ?, ?)',
                ['R', $data['jumlah'], $stokBaru, $idRetur, $detail->barang_idbarang]
            );
        });

        return redirect()->route('retur.index')->with('success', 'Retur berhasil dicatat dan stok dikurangi.');
    }
}
