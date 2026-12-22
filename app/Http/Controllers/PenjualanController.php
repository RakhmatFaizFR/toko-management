<?php

namespace App\Http\Controllers;

use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PenjualanController extends Controller
{
    public function index()
    {
        $penjualan = collect(DB::select(
            'SELECT p.idpenjualan, p.created_at, p.subtotal_nilai, p.ppn, p.total_nilai,
                    u.username, m.persen AS margin_persen
             FROM penjualan p
             INNER JOIN `user` u ON u.iduser = p.iduser
             INNER JOIN margin_penjualan m ON m.idmargin_penjualan = p.idmargin_penjualan
             ORDER BY p.idpenjualan DESC'
        ));
        return view('penjualan.index', compact('penjualan'));
    }

    public function create()
    {
        $pengguna = collect(DB::select('SELECT iduser, username FROM `user` ORDER BY username'));
        $barang = collect(DB::select('SELECT idbarang, nama, harga FROM barang WHERE status = 1 ORDER BY nama'));
        $marginAktif = DB::selectOne('SELECT idmargin_penjualan, persen FROM margin_penjualan WHERE status = 1 ORDER BY idmargin_penjualan DESC LIMIT 1');
        return view('penjualan.create', compact('pengguna', 'barang', 'marginAktif'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'iduser' => 'required|integer|min:1',
            'idbarang' => 'required|integer|min:1',
            'jumlah' => 'required|integer|min:1',
            'ppn_persen' => 'required|numeric|min:0|max:100',
        ]);

        if (!$dataMargin = DB::selectOne(
            'SELECT idmargin_penjualan FROM margin_penjualan WHERE status = 1 ORDER BY idmargin_penjualan DESC LIMIT 1'
        )) {
            return back()->withErrors(['idbarang' => 'Margin penjualan aktif belum tersedia.'])->withInput();
        }
        if (!DB::selectOne('SELECT iduser FROM `user` WHERE iduser = ? LIMIT 1', [$data['iduser']])) {
            return back()->withErrors(['iduser' => 'Pengguna tidak ditemukan.'])->withInput();
        }

        try {
            DB::transaction(function () use ($data, $dataMargin) {
                $harga = DB::selectOne(
                    'SELECT fn_harga_jual(?) AS harga_jual',
                    [$data['idbarang']]
                );

                if (!$harga || $harga->harga_jual === null) {
                    throw new \RuntimeException('Harga jual tidak dapat dihitung. Periksa barang dan margin aktif.');
                }

                $subtotal = (int) round((float) $harga->harga_jual * (int) $data['jumlah']);

                DB::insert(
                    'INSERT INTO penjualan (subtotal_nilai, ppn, total_nilai, iduser, idmargin_penjualan)
                     VALUES (0, 0, 0, ?, ?)',
                    [$data['iduser'], $dataMargin->idmargin_penjualan]
                );
                $idPenjualan = (int) DB::getPdo()->lastInsertId();

                // Trigger memeriksa stok dan mencatat barang keluar.
                DB::insert(
                    'INSERT INTO detail_penjualan
                     (harga_satuan, jumlah, subtotal, penjualan_idpenjualan, idbarang)
                     VALUES (?, ?, ?, ?, ?)',
                    [
                        (int) round((float) $harga->harga_jual),
                        $data['jumlah'],
                        $subtotal,
                        $idPenjualan,
                        $data['idbarang'],
                    ]
                );

                // Stored Procedure menghitung subtotal, PPN, dan total transaksi.
                DB::statement(
                    'CALL sp_hitung_total_penjualan(?, ?)',
                    [$idPenjualan, $data['ppn_persen']]
                );
            });
        } catch (QueryException $exception) {
            return back()->withErrors(['penjualan' => 'Penjualan gagal. Pastikan stok cukup dan Function, Trigger, serta Stored Procedure sudah tersedia.'])->withInput();
        } catch (\RuntimeException $exception) {
            return back()->withErrors(['penjualan' => $exception->getMessage()])->withInput();
        }

        return redirect()->route('penjualan.index')->with('success', 'Penjualan berhasil disimpan. Harga dihitung melalui Function dan total dihitung melalui Stored Procedure.');
    }
}
