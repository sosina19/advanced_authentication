<?php

session_start();

require "db.php";


if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../register.php");
    exit();
}


$fullName = trim($_POST["full-name"]);
$username = trim($_POST["new-username"]);
$email = trim($_POST["email"]);
$password = $_POST["new-password"];
$confirmPassword = $_POST["confirm-password"];
$phone = trim($_POST["phone"]);


$errors = [];

if (empty($fullName)) {
    $errors["full-name"] = "Full name is required.";
}

if (empty($username)) {
    $errors["username"] = "Username is required.";
}

if (empty($email)) {
    $errors["email"] = "Email is required.";
}

if (empty($password)) {
    $errors["password"] = "Password is required.";
}

if (empty($confirmPassword)) {
    $errors["confirm-password"] = "Please confirm your password.";
}

if (empty($phone)) {
    $errors["phone"] = "Phone number is required.";
}

if (!empty($fullName)) {

    if (mb_strlen($fullName) < 4 || mb_strlen($fullName) > 100) {
        $errors["full-name"] = 
        "Full name must be greater than 4 characters.";
    }

    if (!preg_match("/^[\p{L}\s'-]+$/u", $fullName)) {
        $errors["full-name"] =
        "Full name can only contain letters, spaces, apostrophes and hyphens.";
    }
}

if (!empty($username)) {

    if (!preg_match("/^[A-Za-z0-9_]{4,20}$/", $username)) {
        $errors["username"] =
        "invalid username.";
    }
}

if (!empty($email)) {

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors["email"] =
        "Please enter a valid email address.";
    }
}


if (!empty($phone)) {

    if (!preg_match("/^(09\d{8}|\+2519\d{8})$/", $phone)) {
        $errors["phone"] =
        "Invalid phone number.";
    }
}


if (!empty($password)) {

    if (
        !preg_match(
        "/^(?=.*[A-Z])(?=.*[a-z])(?=.*\d)(?=.*[\W_])$/",
        $password
        )
    ) {

        $errors["password"] =
        "Password must contain uppercase, number and special character.";

    }
    else if (mb_strlen($password) <8) {

        $errors["password"] =
        "Password must be atleaset 8 characters long.";

    }
}

if ($password !== $confirmPassword) {

    $errors["confirm-password"] =
    "Passwords do not match.";

}

$blockedPasswords = [
    "123456",
    "12345678",
    "123456789",
    "password",
    "password123",
    "qwerty",
    "admin",
    "welcome",
    "letmein"
];


if (in_array(strtolower($password), $blockedPasswords, true)) {

    $errors["password"] =
    "This password is too common. Choose another one.";

}


if (empty($errors["username"])) {

    $stmt = $conn->prepare(
        "SELECT id FROM users WHERE username = ?"
    );

    $stmt->bind_param("s", $username);
    $stmt->execute();

    $result = $stmt->get_result();


    if ($result->num_rows > 0) {

        $errors["username"] =
        "Username already exists.";

    }

    $stmt->close();

}


if (empty($errors["email"])) {

    $stmt = $conn->prepare(
        "SELECT id FROM users WHERE email = ?"
    );


    $stmt->bind_param("s", $email);
    $stmt->execute();


    $result = $stmt->get_result();


    if ($result->num_rows > 0) {

        $errors["email"] =
        "Email already exists.";

    }

    $stmt->close();

}


if (!empty($errors)) {

    $_SESSION["errors"] = $errors;

    $_SESSION["old"] = [
        "full-name" => $fullName,
        "new-username" => $username,
        "email" => $email,
        "phone" => $phone
    ];


    header("Location: ../register.php");
    exit();

}



$hashedPassword = password_hash(
    $password,
    PASSWORD_DEFAULT
);



$stmt = $conn->prepare(
"
INSERT INTO users
(full_name, username, email, password, phone)
VALUES (?, ?, ?, ?, ?)
"
);



$stmt->bind_param(
    "sssss",
    $fullName,
    $username,
    $email,
    $hashedPassword,
    $phone
);



if ($stmt->execute()) {

    echo "Registration successful.";

} else {

    echo "Registration failed.";

}



$stmt->close();
$conn->close();

?>