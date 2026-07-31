<?php
require_once "php/session.php";
require "php/csrf.php";
$token = generateCsrfToken();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login System</title>
    <link rel="stylesheet" href="style.css">
</head>

<body class="auth-page">

<div class="login-form auth-shell">

    <div class="brand-mark"><span></span> Secure Auth</div>
    <h3 class="form-title">Login System</h3>
    <p class="form-subtitle">Sign in to continue to your account.</p>

    <form action="php/process_login.php" method="post">

     <input 
    type="hidden"
    name="csrf_token"
     value="<?= $token ?>"
        >

        <div class="field">
        <label for="username">Username:</label>

        <input 
            type="text" 
            id="username" 
            name="username"
            value="<?= htmlspecialchars($_SESSION['old']['username'] ?? '') ?>"
            required
        >


        <?php if(isset($_SESSION['errors']['username'])): ?>

            <p class="error">
                <?= htmlspecialchars($_SESSION['errors']['username']) ?>
            </p>
git 
        <?php endif; ?>
        </div>


        <div class="field">
        <label for="password">Password:</label>

        <input 
            type="password" 
            id="password" 
            name="password"
            required
        >


        <?php if(isset($_SESSION['errors']['password'])): ?>

            <p class="error">
                <?= htmlspecialchars($_SESSION['errors']['password']) ?>
            </p>

        <?php endif; ?>
        </div>


        <input type="submit" value="Login">
        <a class="oauth-link" href="php/google_login.php">
            Sign in with Google
        </a>

        <p class="form-footer">
            Don't have an account?
            <a href="register.php">Register</a>
        </p>


    </form>

</div>


<?php

// remove messages after displaying
unset($_SESSION['errors']);
unset($_SESSION['old']);

?>

<script>
setTimeout(function () {

    // Remove error messages
    const errors = document.querySelectorAll(".error");

    errors.forEach(function(error) {
        error.remove();
    });


    // Clear input values
    document.querySelectorAll("input").forEach(function(input) {

        if (input.type !== "submit" && input.type !== "hidden") {
            input.value = "";
        }

    });

}, 5000);
</script>


</body>
</html>
