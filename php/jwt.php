<?php

require __DIR__ . "/../vendor/autoload.php";
require_once __DIR__ . "/../config.php";

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

function generateAccessToken(array $user)
{
    $issuedAt = time();

    $expiresAt = $issuedAt + ACCESS_TOKEN_EXPIRY;

    $payload = [
        "iat" => $issuedAt,
        "exp" => $expiresAt,
        "sub" => $user["id"],
        "username" => $user["username"]
    ];

    return JWT::encode(
        $payload,
        JWT_SECRET,
        "HS256"
    );
}

function verifyAccessToken(string $token)
{
    try {
        return JWT::decode(
            $token,
            new Key(JWT_SECRET, "HS256")
        );
    } catch (Exception $e) {
        return false;
    }
}
function generateRefreshToken()
{
   return bin2hex(random_bytes(32));
}