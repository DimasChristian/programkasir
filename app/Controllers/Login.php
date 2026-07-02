<?php

namespace App\Controllers;

use App\Models\LoginModel;

class Login extends BaseController
{
    public function index()
    {
        return view('login');
    }

    public function proses()
{
    $loginModel = new LoginModel();
    $username = $this->request->getPost('username');
    $password = $this->request->getPost('password');

    $user = $loginModel->where('username', $username)->first();

    if ($user && password_verify($password, $user['password'])) {

        $level = strtolower(trim($user['level']));

        // =============================
        // 🕒 CEK SHIFT — HANYA UNTUK KASIR
        // =============================
        if ($level === 'kasir') {

            date_default_timezone_set('Asia/Makassar');

            $shift = strtolower(trim($user['shift_kerja']));
            $now = new \DateTime('now');

            $startPagi = new \DateTime('06:00');
            $endPagi   = new \DateTime('18:00');
            $startMalam = new \DateTime('18:00');
            $endMalam   = (new \DateTime('06:00'))->modify('+1 day');

            $inShift = false;

            if ($shift === 'pagi') {
                $inShift = ($now >= $startPagi && $now < $endPagi);
            } elseif ($shift === 'malam') {
                $inShift = ($now >= $startMalam && $now < $endMalam);
            }

            if (!$inShift) {
                return redirect()->back()->with('error',
                    '⏰ Anda hanya bisa login pada jam shift Anda! (Pagi: 06:00–18:00 | Malam: 18:00–06:00)');
            }

            // Kasir wajib verifikasi juga
            if ($user['verifikasi'] !== 'active') {
                return redirect()->back()->with('error',
                    'Akun Anda belum diverifikasi oleh admin!');
            }
        }

        // =============================
        // ADMIN TIDAK PERLU SHIFT & VERIFIKASI
        // =============================

        // Update status
        $loginModel->update($user['id_login'], ['status' => 'Online']);

        // Set session
        session()->set([
            'logged_in' => true,
            'id_login'  => $user['id_login'],
            'username'  => $user['username'],
            'level'     => $level,
            'shift_kerja' => $user['shift_kerja'],
            'nama_lengkap' => $user['nama_lengkap'] ?? ''
        ]);

        // Redirect berdasarkan level
        if ($level === 'admin') {
            return redirect()->to('/admin/dashboard');
        } else {
            return redirect()->to('/kasir/dashboard');
        }

    } else {
        return redirect()->back()->with('error', 'Username atau password salah');
    }
    }

    public function logout()
    {
        $loginModel = new LoginModel();

        $id_login = session()->get('id_login');

        if ($id_login) {
            $loginModel->update($id_login, ['status' => 'Offline']);
        }

        session()->destroy();

        return redirect()->to('/login')->with('success', 'Berhasil logout');
    }
}
