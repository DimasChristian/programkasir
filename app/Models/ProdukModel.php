<?php

namespace App\Models;
use CodeIgniter\Model;

class ProdukModel extends Model
{
    protected $table = 'produk';
    protected $primaryKey = 'id_produk';
    protected $allowedFields = [
        'kode_produk',
        'barcode',
        'nama_produk',
        'harga',
        'stok',
        'gambar',
        'asal_pt',
        'id_jenis'
    ];

    // 🔹 Ambil semua produk
    public function getProduk()
    {
        return $this->select('produk.*, jenis_produk.nama_jenis')
            ->join('jenis_produk', 'jenis_produk.id_jenis = produk.id_jenis', 'left')
            ->orderBy('produk.nama_produk', 'ASC')
            ->findAll();
    }

    // 🔍 Fitur Search
    public function searchProduk($keyword)
    {
        return $this->select('produk.*, jenis_produk.nama_jenis')
            ->join('jenis_produk', 'jenis_produk.id_jenis = produk.id_jenis', 'left')
            ->groupStart()
                ->like('produk.kode_produk', $keyword)
                ->orLike('produk.nama_produk', $keyword)
                ->orLike('jenis_produk.nama_jenis', $keyword)
            ->groupEnd()
            ->orderBy('produk.nama_produk', 'ASC')
            ->findAll();
    }
}
