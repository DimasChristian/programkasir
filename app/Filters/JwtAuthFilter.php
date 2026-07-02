<?php

namespace App\Filters;

use App\Libraries\JwtHelper;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Firebase\JWT\ExpiredException;

class JwtAuthFilter implements FilterInterface
{
    /**
     * Dijalankan sebelum controller API diakses.
     * Mengecek header: Authorization: Bearer <token>
     */
    public function before(RequestInterface $request, $arguments = null)
    {
        $authHeader = $request->getHeaderLine('Authorization');

        if (empty($authHeader) || stripos($authHeader, 'Bearer ') !== 0) {
            return service('response')
                ->setStatusCode(401)
                ->setJSON([
                    'status'  => false,
                    'message' => 'Token tidak ditemukan. Sertakan header Authorization: Bearer <token>',
                ]);
        }

        $token = trim(substr($authHeader, 7));

        try {
            $decoded = JwtHelper::decode($token);

            // Simpan data user hasil decode token ke request supaya bisa dipakai controller
            $request->userData = $decoded->data;

        } catch (ExpiredException $e) {
            return service('response')
                ->setStatusCode(401)
                ->setJSON([
                    'status'  => false,
                    'message' => 'Token sudah kadaluarsa, silakan login ulang.',
                ]);
        } catch (\Exception $e) {
            return service('response')
                ->setStatusCode(401)
                ->setJSON([
                    'status'  => false,
                    'message' => 'Token tidak valid.',
                ]);
        }
    }

    /**
     * Dijalankan setelah controller selesai. Tidak dipakai di sini.
     */
    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Tidak ada aksi tambahan setelah response
    }
}
