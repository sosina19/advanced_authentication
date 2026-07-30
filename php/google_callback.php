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


    // Create new user from Google information

    $googleId = $user->id;
    $fullName = $user->name;
    $email = $user->email;


    // Create username from email
    $username = explode("@", $email)[0] . rand(100,999);


    // Insert new user

   $stmt = $conn->prepare(
    "INSERT INTO users
    (full_name, username, email, password, phone, google_id)
    VALUES (?, ?, ?, ?, ?, ?)"
);
$password = password_hash(
    bin2hex(random_bytes(16)),
    PASSWORD_DEFAULT
);

$phone = "";
    $stmt->bind_param(
    "ssssss",
    $fullName,
    $username,
    $email,
    $password,
    $phone,
    $googleId
);

    $stmt->execute();


    // Get the newly created user

    $userId = $conn->insert_id;


    $stmt = $conn->prepare(
        "SELECT * FROM users WHERE id = ?"
    );

    $stmt->bind_param(
        "i",
        $userId
    );
    $stmt->execute();

    $result = $stmt->get_result();
    $dbUser = $result->fetch_assoc();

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

// Log this Google login in user_sessions
$loginTime = date("Y-m-d H:i:s");
$ipAddress = $_SERVER["REMOTE_ADDR"];
$userAgent = $_SERVER["HTTP_USER_AGENT"];

$stmt = $conn->prepare(
    "INSERT INTO user_sessions
    (
        user_id,
        refresh_token,
        login_time,
        last_activity,
        expires_at,
        ip_address,
        user_agent
    )
    VALUES (?, ?, ?, ?, ?, ?, ?)"
);
$stmt->bind_param(
    "issssss",
    $dbUser["id"],
    $refreshToken,
    $loginTime,
    $loginTime,
    $refreshExpiry,
    $ipAddress,
    $userAgent
);
$stmt->execute();

$sessionId = $conn->insert_id;
// 
session_regenerate_id(true);

$_SESSION["user_id"] = $dbUser["id"];
$_SESSION["session_id"] = $sessionId;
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