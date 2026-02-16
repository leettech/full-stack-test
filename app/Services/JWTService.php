<?php

namespace App\Services;

use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Firebase\JWT\SignatureInvalidException;

class JWTService
{
    private $jwtKey;

    public function __construct()
    {
        $this->jwtKey = config('services.jwt.key');
    }

    public function generateToken(): string
    {
        return JWT::encode(['exp' => time() + 300], $this->jwtKey, 'HS256');
    }

    public function verifyToken(string $token): bool
    {
        try {
            JWT::decode($token, new Key($this->jwtKey, 'HS256'));

            return true;
        } catch (SignatureInvalidException $e) {
            return false;
        }
    }
}
