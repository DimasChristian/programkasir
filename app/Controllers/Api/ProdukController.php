<?php

namespace App\Controllers\Api;

use App\Models\ProdukModel;

class ProdukController extends BaseApiController
{
    /**
     * GET /api/produk
     * Ambil semua produk (untuk ditampilkan di app mobile)
     */
    public function index()
    {
        $produkModel = new ProdukModel();
        return $this->success($produkModel->getProduk());
    }

    /**
     * GET /api/produk/search?keyword=...
     */
    public function search()
    {
        $keyword = $this->request->getGet('keyword');

        if (empty($keyword)) {
            return $this->error('Parameter keyword wajib diisi.', 422);
        }

        $produkModel = new ProdukModel();
        return $this->success($produkModel->searchProduk($keyword));
    }

    /**
     * GET /api/produk/kode/{kode_produk}
     * Dipakai saat scan barcode di app mobile
     */
    public function byKode($kodeProduk = null)
    {
        if (empty($kodeProduk)) {
            return $this->error('Kode produk wajib diisi.', 422);
        }

        $produkModel = new ProdukModel();
        $produk = $produkModel->where('kode_produk', $kodeProduk)->first();

        if (!$produk) {
            return $this->error('Produk tidak ditemukan.', 404);
        }

        return $this->success($produk);
    }
}
