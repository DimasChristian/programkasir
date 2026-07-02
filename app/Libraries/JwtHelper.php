<?php

namespace App\Libraries;

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

/**
 * Helper sederhana untuk generate & validasi JWT.
 * Secret key & masa berlaku token diambil dari .env
 */
class JwtHelper
{
    protected static function secretKey(): string
    {
        return getenv('JWT_SECRET_KEY') ?: 'ganti_dengan_secret_key_yang_panjang_dan_acak';
    }

    protected static function algo(): string
    {
        return 'HS256';
    }

    /**
     * Buat token JWT baru untuk user tertentu.
     */
    public static function generate(array $payload, int $expiredSeconds = 3600): string
    {
        $issuedAt = time();

        $data = [
            'iat'  => $issuedAt,               // waktu token dibuat
            'exp'  => $issuedAt + $expiredSeconds, // waktu token kadaluarsa
            'data' => $payload,                // data user (id, username, level, dst)
        ];

        return JWT::encode($data, self::secretKey(), self::algo());
    }

    /**
     * Decode & validasi token. Melempar Exception kalau token tidak valid/expired.
     * Mengembalikan object hasil decode kalau valid.
     */
    public static function decode(string $token)
    {
        return JWT::decode($token, new Key(self::secretKey(), self::algo()));
    }
}
