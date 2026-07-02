<?php

namespace App\Controllers;

use App\Models\UserModel;

class LoginController extends BaseController
{
    public function index()
    {
        // tampilkan halaman login
        return view('index'); 
    }

    public function process()
    {
        $session = session();
        $model = new UserModel();

        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        $data = $model->where('username', $username)->first();

        if ($data) {
            $pass = $data['password'];
            if ($password === $pass) { // nanti bisa diganti password_verify kalau pakai hash
                $sessionData = [
                    'id' => $data['id'],
                    'username' => $data['username'],
                    'nama_lengkap' => $data['nama_lengkap'],
                    'level' => $data['level'],
                    'logged_in' => TRUE
                ];
                $session->set($sessionData);
                return redirect()->to('/dashboard');
            } else {
                return redirect()->back()->with('error', 'Password salah');
            }
        } else {
            return redirect()->back()->with('error', 'Username tidak ditemukan');
        }
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/');
    }
}
