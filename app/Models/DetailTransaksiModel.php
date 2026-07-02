<?php

namespace App\Models;

use CodeIgniter\Model;

class DetailTransaksiModel extends Model
{
    protected $table = 'detail_transaksi';
    protected $primaryKey = 'id_detail';
    protected $allowedFields = ['id_transaksi', 'id_produk', 'jumlah', 'subtotal'];

    // Relasi ke produk
    public function getDetailByTransaksi($id_transaksi)
    {
        return $this->select('detail_transaksi.*, produk.nama_produk, produk.harga')
                    ->join('produk', 'produk.id_produk = detail_transaksi.id_produk')
                    ->where('id_transaksi', $id_transaksi)
                    ->findAll();
    }
}
