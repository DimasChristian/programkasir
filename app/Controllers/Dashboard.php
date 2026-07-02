<?php

namespace App\Controllers;

use App\Models\TransaksiModel;
use App\Models\DetailTransaksiModel;
use App\Models\ProdukModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $transaksiModel = new TransaksiModel();
        $detailModel = new DetailTransaksiModel();
        $produkModel = new ProdukModel();

        $idKasir = session()->get('id_login'); // kasir yang sedang login
        $today = date('Y-m-d');

        // Total transaksi hari ini oleh kasir ini
        $totalTransaksi = $transaksiModel
            ->where('id_kasir', $idKasir)
            ->where('DATE(tanggal)', $today)
            ->countAllResults();

        // Total pendapatan hari ini
        $totalPendapatan = $transaksiModel
            ->selectSum('total_harga', 'total')
            ->where('id_kasir', $idKasir)
            ->where('DATE(tanggal)', $today)
            ->first()['total'] ?? 0;

        // Produk terlaris (berdasarkan jumlah terbanyak)
        $produkTerlaris = $detailModel
            ->select('produk.nama_produk, SUM(detail_transaksi.jumlah) as total_jual')
            ->join('produk', 'produk.id_produk = detail_transaksi.id_produk')
            ->join('transaksi', 'transaksi.id_transaksi = detail_transaksi.id_transaksi')
            ->where('transaksi.id_kasir', $idKasir)
            ->groupBy('produk.id_produk')
            ->orderBy('total_jual', 'DESC')
            ->first();

        // Aktivitas terbaru (5 transaksi terakhir)
        $aktivitas = $transaksiModel
            ->where('id_kasir', $idKasir)
            ->orderBy('tanggal', 'DESC')
            ->limit(5)
            ->findAll();

        return view('kasir/dashboard', [
            'totalTransaksi' => $totalTransaksi,
            'totalPendapatan' => $totalPendapatan,
            'produkTerlaris' => $produkTerlaris['nama_produk'] ?? '-',
            'aktivitas' => $aktivitas
        ]);
    }
}
