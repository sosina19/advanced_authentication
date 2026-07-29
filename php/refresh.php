<?php

require_once "session.php";
require "jwt.php";
require "db.php";


if (!isset($_COOKIE["refresh_token"])) {

    header("Location: ../index.php");
    exit();

}

$refreshToken = $_COOKIE["refresh_token"];


$stmt = $conn->prepare(
    "SELECT * FROM users
     WHERE refresh_token = ?"
);


$stmt->bind_param(
    "s",
    $refreshToken
);


$stmt->execute();


$result = $stmt->get_result();


$user = $result->fetch_assoc();


if (!$user) {

    header("Location: ../index.php");
    exit();

}
// Check if refresh token is expired
if (
    strtotime($user["login_started_at"]) + MAX_SESSION_LIFETIME < time()
) {

    header("Location: ../index.php");
    exit();

}

if (strtotime($user["refresh_expires_at"]) < time()) {

    header("Location: ../index.php");
    exit();

}


// Create new refresh token
$newRefreshToken = generateRefreshToken();

$newRefreshExpiry = date(
    "Y-m-d H:i:s",
    time() + REFRESH_TOKEN_EXPIRY
);


// Replace old refresh token
$stmt = $conn->prepare(
    "UPDATE users
     SET refresh_token = ?,
         refresh_expires_at = ?
     WHERE id = ?"
);


$stmt->bind_param(
    "ssi",
    $newRefreshToken,
    $newRefreshExpiry,
    $user["id"]
);


$stmt->execute();


// Create new access token
$accessToken = generateAccessToken($user);


// Replace access token cookie
setcookie(
    "access_token",
    $accessToken,
    [
        "expires" => time() + ACCESS_TOKEN_EXPIRY,
        "path" => "/",
        "httponly" => true,
        "secure" => isset($_SERVER["HTTPS"]),
        "samesite" => "Strict"
    ]
);


// Replace refresh token cookie
setcookie(
    "refresh_token",
    $newRefreshToken,
    [
        "expires" => time() + REFRESH_TOKEN_EXPIRY,
        "path" => "/",
        "httponly" => true,
        "secure" => isset($_SERVER["HTTPS"]),
        "samesite" => "Strict"
    ]
);


header("Location: ../dashboard.php");
exit();
?>