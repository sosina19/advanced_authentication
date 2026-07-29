<?php

require "../vendor/autoload.php";
require "../config.php";

$client = new Google_Client();

$client->setClientId(GOOGLE_CLIENT_ID);
$client->setClientSecret(GOOGLE_CLIENT_SECRET);
$client->setRedirectUri(GOOGLE_REDIRECT_URI);

$token = $client->fetchAccessTokenWithAuthCode($_GET["code"]);

if (isset($token["error"])) {
    die("Google authentication failed.");
}

$client->setAccessToken($token["access_token"]);

$oauth = new Google_Service_Oauth2($client);

$user = $oauth->userinfo->get();

require "db.php";
require_once"session.php";
require "jwt.php";
// Check if user exists in the database 
$email = $user->email;

$stmt = $conn->prepare(
    "SELECT * FROM users WHERE email = ?"
);

$stmt->bind_param(
    "s",
    $email
);

$stmt->execute();

$result = $stmt->get_result();

$dbUser = $result->fetch_assoc();

if (!$dbUser) {

    die("No account exists with this Google email.");

}
//generate access token and refresh token
$accessToken = generateAccessToken($dbUser);

$refreshToken = generateRefreshToken();

$refreshExpiry = date(
    "Y-m-d H:i:s",
    time() + REFRESH_TOKEN_EXPIRY
);

$loginStartedAt = date(
    "Y-m-d H:i:s"
);

$stmt = $conn->prepare(
    "UPDATE users
     SET refresh_token = ?,
         refresh_expires_at = ?,
         login_started_at = ?
     WHERE id = ?"
);

$stmt->bind_param(
    "sssi",
    $refreshToken,
    $refreshExpiry,
    $loginStartedAt,
    $dbUser["id"]
);

$stmt->execute();
// 
session_regenerate_id(true);

$_SESSION["user_id"] = $dbUser["id"];
$_SESSION["username"] = $dbUser["username"];
$_SESSION["logged_in"] = true;
$_SESSION["last_activity"] = time();


setcookie(
    "access_token",
    $accessToken,
    [
        "expires" => time() + ACCESS_TOKEN_EXPIRY,
        "path" => "/",
        "httponly" => true,
        "secure" => false,
        "samesite" => "lax"
    ]
);

// Send Refresh Token cookie
setcookie(
    "refresh_token",
    $refreshToken,
    [
        "expires" => time() + REFRESH_TOKEN_EXPIRY,
        "path" => "/",
        "httponly" => true,
        "secure" => false,
        "samesite" => "lax"
    ]
);

header("Location: ../dashboard.php");
exit();