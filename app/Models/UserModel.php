<?php

namespace App\Models;
use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'tblogin';       // 👈 nama tabel kamu
    protected $primaryKey = 'KodeLogin'; // 👈 kolom primary key kamu
    protected $allowedFields = ['Username', 'Password', 'NamaLengkap', 'Level'];
}
