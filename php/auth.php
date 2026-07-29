<?php

require "session.php";

if (!isset($_SESSION["logged_in"])) {
    header("Location: ../index.php");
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