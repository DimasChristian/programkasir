<?php

namespace App\Models;
use CodeIgniter\Model;

class LoginModel extends Model
{
    protected $table      = 'tblogin';
    protected $primaryKey = 'id_login';

    protected $allowedFields = [
        'kode_login',
        'username',
        'password',
        'nama_lengkap',
        'level',
        'status', 
        'shift_kerja',
        'verifikasi',
        'created_at',
        'updated_at',
    ];

    protected $useTimestamps = false;
}
