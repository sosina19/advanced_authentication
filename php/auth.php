<?php
require_once "session.php";
require "jwt.php";

if (!isset($_SESSION["logged_in"])) {
    header("Location: ../index.php");
    exit();
}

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