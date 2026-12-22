<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PenerimaanController extends Controller
{
    public function index()
    {
        $penerimaan = collect(DB::select(
            'SELECT p.idpenerimaan, p.created_at, p.status, p.idpengadaan, u.username,
                    COUNT(dp.iddetail_penerimaan) AS jumlah_detail,
                    COALESCE(SUM(dp.sub_total_terima), 0) AS total_penerimaan
             FROM penerimaan p
             INNER JOIN `user` u ON u.iduser = p.iduser
             LEFT JOIN detail_penerimaan dp ON dp.idpenerimaan = p.idpenerimaan
             GROUP BY p.idpenerimaan, p.created_at, p.status, p.idpengadaan, u.username
             ORDER BY p.idpenerimaan DESC'
        ));
        return view('penerimaan.index', compact('penerimaan'));
    }

    public function create()
    {
        $pengadaan = collect(DB::select(
            'SELECT dp.iddetail_pengadaan, dp.idpengadaan, dp.idbarang, dp.jumlah,
                    dp.harga_satuan, b.nama AS nama_barang, p.timestamp
             FROM detail_pengadaan dp
             INNER JOIN barang b ON b.idbarang = dp.idbarang
             INNER JOIN pengadaan p ON p.idpengadaan = dp.idpengadaan
             ORDER BY dp.iddetail_pengadaan DESC'
        ));
        $pengguna = collect(DB::select('SELECT iduser, username FROM `user` ORDER BY username'));
        return view('penerimaan.create', compact('pengadaan', 'pengguna'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'iddetail_pengadaan' => 'required|integer|min:1',
            'iduser' => 'required|integer|min:1',
            'jumlah_terima' => 'required|integer|min:1',
            'harga_satuan_terima' => 'required|integer|min:0',
        ]);

        $detailPengadaan = DB::selectOne(
            'SELECT dp.idpengadaan, dp.idbarang, dp.jumlah,
                    COALESCE((SELECT SUM(dpr.jumlah_terima)
                              FROM detail_penerimaan dpr
                              INNER JOIN penerimaan pr ON pr.idpenerimaan = dpr.idpenerimaan
                              WHERE pr.idpengadaan = dp.idpengadaan
                                AND dpr.barang_idbarang = dp.idbarang), 0) AS sudah_diterima
             FROM detail_pengadaan dp
             WHERE dp.iddetail_pengadaan = ?
             LIMIT 1',
            [$data['iddetail_pengadaan']]
        );

        if (!$detailPengadaan || !DB::selectOne('SELECT iduser FROM `user` WHERE iduser = ? LIMIT 1', [$data['iduser']])) {
            return back()->withErrors(['iddetail_pengadaan' => 'Detail pengadaan atau pengguna tidak ditemukan.'])->withInput();
        }

        $sisa = (int) $detailPengadaan->jumlah - (int) $detailPengadaan->sudah_diterima;
        if ((int) $data['jumlah_terima'] > $sisa) {
            return back()->withErrors(['jumlah_terima' => "Jumlah melebihi sisa pesanan ({$sisa})."])->withInput();
        }

        $subtotal = (int) $data['jumlah_terima'] * (int) $data['harga_satuan_terima'];

        DB::transaction(function () use ($data, $detailPengadaan, $subtotal) {
            DB::insert(
                'INSERT INTO penerimaan (status, idpengadaan, iduser) VALUES (?, ?, ?)',
                ['1', $detailPengadaan->idpengadaan, $data['iduser']]
            );
            $idPenerimaan = (int) DB::getPdo()->lastInsertId();

            // Trigger trg_stok_penerimaan akan mencatat stok masuk secara otomatis.
            DB::insert(
                'INSERT INTO detail_penerimaan
                 (idpenerimaan, barang_idbarang, jumlah_terima, harga_satuan_terima, sub_total_terima)
                 VALUES (?, ?, ?, ?, ?)',
                [
                    $idPenerimaan,
                    $detailPengadaan->idbarang,
                    $data['jumlah_terima'],
                    $data['harga_satuan_terima'],
                    $subtotal,
                ]
            );
        });

        return redirect()->route('penerimaan.index')->with('success', 'Penerimaan berhasil dicatat dan stok diperbarui.');
    }
}
