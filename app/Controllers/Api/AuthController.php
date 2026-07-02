<?php

namespace App\Controllers\Api;

use App\Libraries\JwtHelper;
use App\Models\LoginModel;

class AuthController extends BaseApiController
{
    /**
     * POST /api/login
     * body: username, password
     */
    public function login()
    {
        $username = $this->request->getPost('username') ?? $this->request->getJsonVar('username');
        $password = $this->request->getPost('password') ?? $this->request->getJsonVar('password');

        if (empty($username) || empty($password)) {
            return $this->error('Username dan password wajib diisi.', 422);
        }

        $loginModel = new LoginModel();
        $user = $loginModel->where('username', $username)->first();

        if (!$user || !password_verify($password, $user['password'])) {
            return $this->error('Username atau password salah.', 401);
        }

        $level = strtolower(trim($user['level']));

        // Kasir wajib berstatus terverifikasi (aturan sama seperti login web)
        if ($level === 'kasir' && $user['verifikasi'] !== 'active') {
            return $this->error('Akun Anda belum diverifikasi oleh admin.', 403);
        }

        // Catatan: pengecekan jam shift sengaja TIDAK diterapkan di API,
        // karena aplikasi mobile bisa dipakai kasir untuk cek riwayat/profil
        // di luar jam shift. Terapkan kembali di sini kalau memang wajib.

        $payload = [
            'id_login'     => $user['id_login'],
            'username'     => $user['username'],
            'level'        => $level,
            'nama_lengkap' => $user['nama_lengkap'] ?? '',
        ];

        $token = JwtHelper::generate($payload, 60 * 60 * 8); // berlaku 8 jam

        $loginModel->update($user['id_login'], ['status' => 'Online']);

        return $this->success([
            'token'      => $token,
            'token_type' => 'Bearer',
            'expires_in' => 60 * 60 * 8,
            'user'       => $payload,
        ], 'Login berhasil.');
    }

    /**
     * POST /api/logout
     * Butuh header Authorization: Bearer <token>
     */
    public function logout()
    {
        $user = $this->currentUser();
        if ($user) {
            (new LoginModel())->update($user->id_login, ['status' => 'Offline']);
        }

        return $this->success([], 'Berhasil logout.');
    }

    /**
     * GET /api/profil
     * Butuh header Authorization: Bearer <token>
     */
    public function profil()
    {
        $user = $this->currentUser();

        $data = (new LoginModel())
            ->select('username, nama_lengkap, level, shift_kerja, status')
            ->find($user->id_login);

        if (!$data) {
            return $this->error('Data user tidak ditemukan.', 404);
        }

        return $this->success($data);
    }
}
