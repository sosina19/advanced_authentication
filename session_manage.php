<?php

require "php/auth.php";
require "php/db.php";

$userId = $_SESSION["user_id"];

$stmt = $conn->prepare(
    "SELECT *
     FROM user_sessions
     WHERE user_id = ?
     AND is_active = TRUE
     ORDER BY login_time DESC"
);

$stmt->bind_param(
    "i",
    $userId
);

$stmt->execute();

$result = $stmt->get_result();

?>
<!DOCTYPE html>
<html>

<head>
    <title>My Sessions</title>
</head>

<body>

<h2>My Active Sessions</h2>

<table border="1">

<tr>
    <th>IP Address</th>
    <th>Login Time</th>
    <th>Last Activity</th>
    <th>Status</th>
</tr>

<?php while ($row = $result->fetch_assoc()) { ?>

<tr>

<td><?= $row["ip_address"] ?></td>

<td><?= $row["login_time"] ?></td>

<td><?= $row["last_activity"] ?></td>

<td>

<?php
if ($row["id"] == $_SESSION["session_id"]) {

    echo "Current Session";

} else {

?>

<form action="php/logout_session.php" method="POST">

    <input
        type="hidden"
        name="session_id"
        value="<?= $row["id"] ?>"
    >

    <button type="submit">
        Logout
    </button>

</form>

<?php

}
?>

</td>

</tr>

<?php } ?>

</table>

</body>
</html>