<?php
require "php/auth.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="app-page">

<div class="app-frame">

    <nav class="app-nav">
        <a class="brand" href="dashboard.php">Secure Auth</a>
        <div class="nav-actions">
            <a class="nav-link" href="session_manage.php">Manage Sessions</a>
            <a class="logout-link" href="logout.php">Logout</a>
        </div>
    </nav>

    <div class="app-panel">
        <h1>authentication</h1>
        <p class="panel-lead">You are signed in. Manage your active sessions or sign out when you are done.</p>

        <div class="dash-actions">
            <a class="action-card" href="session_manage.php">Manage Sessions</a>
        </div>
    </div>

</div>

</body>
</html>
