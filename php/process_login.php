<?php

session_start();

require "db.php";


// Check request method
if ($_SERVER["REQUEST_METHOD"] !== "POST") {

    header("Location: ../index.php");
    exit();

}


// Get data from login form
$username = trim($_POST["username"]);
$password = $_POST["password"];


// Find user from database
$stmt = $conn->prepare(
    "SELECT * FROM users WHERE username = ?"
);


$stmt->bind_param(
    "s",
    $username
);


$stmt->execute();


$result = $stmt->get_result();


$user = $result->fetch_assoc();
// Check if account is locked

if ($user && $user["locked_until"] != NULL) {


    if (strtotime($user["locked_until"]) > time()) {


        $_SESSION["errors"]["password"] =
        "Account is temporarily locked. Try again later.";


        $_SESSION["old"]["username"] = $username;


        header("Location: ../index.php");
        exit();

    }

}

// Check if user exists
if (!$user) {

    echo "Invalid username or password.";
    exit();

}


// Check password
if (password_verify($password, $user["password"])) {


    // Reset failed attempts after successful login

    $stmt = $conn->prepare(
        "UPDATE users 
         SET failed_attempts = 0,
         locked_until = NULL
         WHERE id = ?"
    );


    $stmt->bind_param(
        "i",
        $user["id"]
    );


    $stmt->execute();



    // Create session

    $_SESSION["user_id"] = $user["id"];
    $_SESSION["username"] = $user["username"];


    header("Location: ../dashboard.php");
    exit();



} else {


    // Wrong password

    $attempts = $user["failed_attempts"] + 1;



    if($attempts >= 3){


        // Lock account for 5 minutes

        $lockTime = date(
            "Y-m-d H:i:s",
            strtotime("+5 minutes")
        );


        $stmt = $conn->prepare(
            "UPDATE users
             SET failed_attempts=?,
             locked_until=?
             WHERE id=?"
        );


        $stmt->bind_param(
            "isi",
            $attempts,
            $lockTime,
            $user["id"]
        );


        $stmt->execute();



        $_SESSION["errors"]["password"] =
        "Too many failed attempts. Account locked for 5 minutes.";


    }
    else {


        $stmt = $conn->prepare(
            "UPDATE users
             SET failed_attempts=?
             WHERE id=?"
        );


        $stmt->bind_param(
            "ii",
            $attempts,
            $user["id"]
        );


        $stmt->execute();



        $_SESSION["errors"]["password"] =
        "Invalid username or password. Attempt $attempts of 3.";

    }


    $_SESSION["old"]["username"] = $username;


    header("Location: ../index.php");
    exit();

}

$stmt->close();
$conn->close();

?>