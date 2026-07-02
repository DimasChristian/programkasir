<?php

namespace App\Models;
use CodeIgniter\Model;

class JenisModel extends Model
{
    protected $table = 'jenis_produk';
    protected $primaryKey = 'id_jenis';
    protected $allowedFields = ['nama_jenis'];
    public $timestamps = false;
}
