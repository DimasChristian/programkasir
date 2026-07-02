<?php

namespace App\Models;

use CodeIgniter\Model;

class SupplierModel extends Model
{
    protected $table         = 'supplier';
    protected $primaryKey    = 'id_supplier';
    protected $allowedFields = [
        'id_produk',
        'nama_supplier',
        'tanggal_masuk',
        'qty',
        'harga_beli'
        // total_beli tidak perlu dimasukkan karena sudah generated (computed column)
    ];

    protected $usePagination = true;
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = ''; 
}
