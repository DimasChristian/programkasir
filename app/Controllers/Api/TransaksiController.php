<?php

namespace App\Controllers\Api;

use App\Models\DetailTransaksiModel;
use App\Models\ProdukModel;
use App\Models\TransaksiModel;

class TransaksiController extends BaseApiController
{
    /**
     * GET /api/transaksi
     * Riwayat transaksi milik kasir yang sedang login
     */
    public function index()
    {
        $user = $this->currentUser();

        $transaksi = (new TransaksiModel())
            ->select('transaksi.*, tblogin.username')
            ->join('tblogin', 'tblogin.id_login = transaksi.id_kasir')
            ->where('transaksi.id_kasir', $user->id_login)
            ->orderBy('transaksi.tanggal', 'DESC')
            ->findAll();

        return $this->success($transaksi);
    }

    /**
     * GET /api/transaksi/{id}
     * Detail satu transaksi beserta item-nya
     */
    public function show($id = null)
    {
        $transaksiModel = new TransaksiModel();
        $detailModel = new DetailTransaksiModel();

        $transaksi = $transaksiModel
            ->select('transaksi.*, tblogin.username')
            ->join('tblogin', 'tblogin.id_login = transaksi.id_kasir')
            ->where('id_transaksi', $id)
            ->first();

        if (!$transaksi) {
            return $this->error('Transaksi tidak ditemukan.', 404);
        }

        $transaksi['detail'] = $detailModel
            ->select('detail_transaksi.*, produk.nama_produk, produk.harga, produk.gambar')
            ->join('produk', 'produk.id_produk = detail_transaksi.id_produk')
            ->where('id_transaksi', $id)
            ->findAll();

        return $this->success($transaksi);
    }

    /**
     * POST /api/transaksi
     * body (JSON):
     * {
     *   "total_harga": 50000,
     *   "produk": [
     *       {"kode_produk": "P001", "jumlah": 2, "subtotal": 20000},
     *       {"kode_produk": "P002", "jumlah": 1, "subtotal": 30000}
     *   ]
     * }
     */
    public function store()
    {
        $user = $this->currentUser();

        $totalHarga = $this->request->getJsonVar('total_harga');
        $produkList = $this->request->getJsonVar('produk');

        if (empty($totalHarga) || empty($produkList) || !is_array($produkList)) {
            return $this->error('Data transaksi tidak lengkap.', 422);
        }

        $transaksiModel = new TransaksiModel();
        $detailModel = new DetailTransaksiModel();
        $produkModel = new ProdukModel();
        $db = \Config\Database::connect();

        $db->transStart();

        try {
            $idTransaksi = $transaksiModel->insert([
                'id_kasir'          => $user->id_login,
                'tanggal'           => date('Y-m-d H:i:s'),
                'total_harga'       => $totalHarga,
                'metode_pembayaran' => 'Tunai',
            ]);

            foreach ($produkList as $item) {
                $produk = $produkModel->where('kode_produk', $item['kode_produk'])->first();

                if (!$produk) {
                    throw new \Exception('Produk dengan kode ' . $item['kode_produk'] . ' tidak ditemukan.');
                }
                if ($produk['stok'] < $item['jumlah']) {
                    throw new \Exception('Stok produk ' . $produk['nama_produk'] . ' tidak mencukupi.');
                }

                $detailModel->insert([
                    'id_transaksi' => $idTransaksi,
                    'id_produk'    => $produk['id_produk'],
                    'jumlah'       => $item['jumlah'],
                    'subtotal'     => $item['subtotal'],
                ]);

                $produkModel->update($produk['id_produk'], [
                    'stok' => $produk['stok'] - $item['jumlah'],
                ]);
            }

            $db->transComplete();

            if ($db->transStatus() === false) {
                throw new \Exception('Transaksi gagal disimpan.');
            }

            return $this->success(['id_transaksi' => $idTransaksi], 'Transaksi berhasil disimpan.', 201);

        } catch (\Exception $e) {
            $db->transRollback();
            return $this->error($e->getMessage(), 400);
        }
    }
}
