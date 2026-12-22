<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MarginPenjualanController extends Controller
{
    public function index()
    {
        $margin = collect(DB::select(
            'SELECT m.idmargin_penjualan, m.created_at, m.persen, m.status,
                    m.updated_at, u.username
             FROM margin_penjualan m
             INNER JOIN `user` u ON u.iduser = m.iduser
             ORDER BY m.idmargin_penjualan DESC'
        ));
        $pengguna = collect(DB::select('SELECT iduser, username FROM `user` ORDER BY username'));
        return view('margin.index', compact('margin', 'pengguna'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'persen' => 'required|numeric|min:0|max:100',
            'iduser' => 'required|integer|min:1',
        ]);

        if (!DB::selectOne('SELECT iduser FROM `user` WHERE iduser = ? LIMIT 1', [$data['iduser']])) {
            return back()->withErrors(['iduser' => 'Pengguna tidak ditemukan.']);
        }

        DB::transaction(function () use ($data) {
            DB::update('UPDATE margin_penjualan SET status = 0, updated_at = CURRENT_TIMESTAMP WHERE status = 1');
            DB::insert(
                'INSERT INTO margin_penjualan (persen, status, iduser, created_at)
                 VALUES (?, 1, ?, CURRENT_TIMESTAMP)',
                [$data['persen'], $data['iduser']]
            );
        });

        return redirect()->route('margin.index')->with('success', 'Margin baru berhasil disimpan dan diaktifkan.');
    }
}
