<?php
require_once "session.php";
require "jwt.php";
require "db.php";
if (!isset($_SESSION["logged_in"])) {
    header("Location: ../index.php");
    exit();
}

// Check whether this login session is still active
$stmt = $conn->prepare(
    "SELECT *
     FROM user_sessions
     WHERE id = ?
     AND is_active = TRUE"
);

$stmt->bind_param(
    "i",
    $_SESSION["session_id"]
);

$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows === 0) {

    session_unset();
    session_destroy();

    header("Location: ../index.php");
    exit();
}
// Update last activity timestamp
$stmt = $conn->prepare(
    "UPDATE user_sessions
     SET last_activity = NOW()
     WHERE id = ?"
);

$stmt->bind_param(
    "i",
    $_SESSION["session_id"]
);

$stmt->execute();

// Access token cookie missing (expired or deleted)
if (!isset($_COOKIE["access_token"])) {
   header("Location: /php/refresh.php");
    exit();
}


$payload = verifyAccessToken($_COOKIE["access_token"]);

if (!$payload) {

    header("Location: /php/refresh.php");
    exit();

}

// 30-minute inactivity timeout
$timeout = 1800;

if (isset($_SESSION["last_activity"])) {

    if (time() - $_SESSION["last_activity"] > $timeout) {

        session_unset();
        session_destroy();

        header("Location: ../index.php");
        exit();
    }
}

$_SESSION["last_activity"] = time();
?>