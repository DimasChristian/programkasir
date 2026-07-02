<?php

namespace App\Controllers;
use App\Models\LoginModel;

class Register extends BaseController
{
    public function index()
    {
        return view('register');
    }

    public function proses()
    {
        $loginModel = new LoginModel();
        $username = $this->request->getPost('username');

    // 🔍 Cek apakah username sudah terdaftar
    $cekUsername = $loginModel
        ->where('username', $username)
        ->first();

    if ($cekUsername) {
        return redirect()->back()
            ->withInput()
            ->with('error', 'Username sudah terdaftar, silakan gunakan username lain!');
    }
        $data = [
            'kode_login'   => 'USR' . rand(1000, 9999),
            'username'     => $this->request->getPost('username'),
            'password'     => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'nama_lengkap' => $this->request->getPost('nama_lengkap'),
            'level'        => 'Kasir',
            'shift_kerja'  => $this->request->getPost('shift_kerja'),
            'status'       => 'Offline',
            'verifikasi'   => 'pending'
        ];

        $loginModel->insert($data);
        return redirect()->to('/login')->with('success', 'Akun kasir berhasil dibuat!');
    }
}
