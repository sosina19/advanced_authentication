<?php
require_once "session.php";
require "csrf.php";
verifyCsrfToken();
require "jwt.php";
require "db.php";


// Check request method
if ($_SERVER["REQUEST_METHOD"] !== "POST") {

    header("Location: ../index.php");
    exit();

}

$username = trim($_POST["username"]);
$password = $_POST["password"];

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

if (!$user) {

    echo "Invalid username or password.";
    exit();

}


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

    // Generate tokens
    $accessToken = generateAccessToken($user);

    $refreshToken = generateRefreshToken();

    $refreshExpiry = date(
        "Y-m-d H:i:s",
        time() + REFRESH_TOKEN_EXPIRY
    );
// Log login time and IP address
$loginTime = date("Y-m-d H:i:s");
$ipAddress = $_SERVER["REMOTE_ADDR"];
$userAgent = $_SERVER["HTTP_USER_AGENT"];
// You can log this information to a database or a log file for auditing purposes. For example, you could insert it into a `login_logs` table in your database:
    $loginStartedAt = date(
    "Y-m-d H:i:s"
    );
 // Save refresh token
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
        $user["id"]
    );

    $stmt->execute();

// Save this login as a new session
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
    $user["id"],
    $refreshToken,
    $loginTime,
    $loginTime,
    $refreshExpiry,
    $ipAddress,
    $userAgent
);

$stmt->execute();
// Get the ID of this session
$sessionId = $conn->insert_id;    

// Create a new session ID 
session_regenerate_id(true);

// Store user information
$_SESSION["user_id"] = $user["id"];
$_SESSION["session_id"] = $sessionId;
$_SESSION["username"] = $user["username"];
$_SESSION["logged_in"] = true;
$_SESSION["last_activity"] = time();

// Send Access Token cookie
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

// Send Refresh Token cookie
setcookie(
    "refresh_token",
    $refreshToken,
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