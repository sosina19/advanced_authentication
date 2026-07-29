<?php

require_once "php/session.php";
require "php/db.php";

if(isset($_SESSION["user_id"])) {

    $stmt = $conn->prepare(
        "UPDATE users 
         SET refresh_token = NULL,
             refresh_expires_at = NULL
         WHERE id = ?"
    );

    $stmt->bind_param(
        "i",
        $_SESSION["user_id"]
    );

    $stmt->execute();

}


setcookie(
    "access_token",
    "",
    [
        "expires" => time() - 3600,
        "path" => "/"
    ]
);


setcookie(
    "refresh_token",
    "",
    [
        "expires" => time() - 3600,
        "path" => "/"
    ]
);


$_SESSION = [];

session_destroy();


header("Location: index.php");
exit();

?>