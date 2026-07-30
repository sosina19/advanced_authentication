<?php

require_once "session.php";
require "auth.php";
require "db.php";

$sessionId = $_POST["session_id"];
$userId = $_SESSION["user_id"];
// Check if the session belongs to the logged-in user
$stmt = $conn->prepare(
    "SELECT *
     FROM user_sessions
     WHERE id = ?
     AND user_id = ?"
);

$stmt->bind_param(
    "ii",
    $sessionId,
    $userId
);

$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows === 0) {

    die("Invalid session.");

}
// Deactivate the session
$stmt = $conn->prepare(
    "UPDATE user_sessions
     SET is_active = FALSE
     WHERE id = ?"
);

$stmt->bind_param(
    "i",
    $sessionId
);

$stmt->execute();
header("Location: ../session_manage.php");
exit();