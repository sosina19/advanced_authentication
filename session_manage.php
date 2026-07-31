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
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Sessions</title>
    <link rel="stylesheet" href="style.css">
</head>

<body class="app-page">

<div class="app-frame">

    <nav class="app-nav">
        <a class="brand" href="dashboard.php">Secure Auth</a>
        <div class="nav-actions">
            <a class="nav-link" href="dashboard.php">Dashboard</a>
            <a class="logout-link" href="logout.php">Logout</a>
        </div>
    </nav>

    <div class="app-panel">

        <h2>My Active Sessions</h2>
        <p class="panel-lead">Review devices signed in to your account and end any session you do not recognize.</p>

        <div class="table-wrap">
        <table class="sessions-table">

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

            echo '<span class="badge-current">Current Session</span>';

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
        </div>

        <p class="back-row">
            <a href="dashboard.php">&larr; Back to Dashboard</a>
        </p>

    </div>

</div>

</body>
</html>
