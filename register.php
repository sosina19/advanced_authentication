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
    <title>Registration Form</title>
    <link rel="stylesheet" href="style.css">
</head>

<body class="auth-page">

<div class="registration-form auth-shell">

    <div class="brand-mark"><span></span> Secure Auth</div>
    <h3 class="form-title">Registration System</h3>
    <p class="form-subtitle">Create your account to get started.</p>
 
    <form action="php/process_register.php" method="post">

     <input 
    type="hidden"
    name="csrf_token"
     value="<?= $token ?>"
            >

        <div class="field">
        <label for="full-name">Full Name:</label>

        <input 
            type="text" 
            id="full-name" 
            name="full-name"
            value="<?= htmlspecialchars($_SESSION['old']['full-name'] ?? '') ?>"
            required>

        <?php if(isset($_SESSION['errors']['full-name'])): ?>

            <p class="error">
                <?= $_SESSION['errors']['full-name'] ?>
            </p>

        <?php endif; ?>
        </div>


        <div class="field">
        <label for="new-username">Username:</label>

        <input 
            type="text" 
            id="new-username" 
            name="new-username"
            value="<?= htmlspecialchars($_SESSION['old']['new-username'] ?? '') ?>"
            required>


        <?php if(isset($_SESSION['errors']['username'])): ?>

            <p class="error">
                <?= $_SESSION['errors']['username'] ?>
            </p>

        <?php endif; ?>
        </div>


        <div class="field">
        <label for="email">Email:</label>

        <input 
            type="email" 
            id="email" 
            name="email"
            value="<?= htmlspecialchars($_SESSION['old']['email'] ?? '') ?>"
            required>


        <?php if(isset($_SESSION['errors']['email'])): ?>

            <p class="error">
                <?= $_SESSION['errors']['email'] ?>
            </p>

        <?php endif; ?>
        </div>


        <div class="field">
        <label for="new-password">Password:</label>

        <input 
            type="password" 
            id="new-password" 
            name="new-password"
            required>


        <?php if(isset($_SESSION['errors']['password'])): ?>

            <p class="error">
                <?= $_SESSION['errors']['password'] ?>
            </p>

        <?php endif; ?>
        </div>


        <div class="field">
        <label for="confirm-password">Confirm Password:</label>

        <input 
            type="password" 
            id="confirm-password" 
            name="confirm-password"
            required>


        <?php if(isset($_SESSION['errors']['confirm-password'])): ?>

            <p class="error">
                <?= $_SESSION['errors']['confirm-password'] ?>
            </p>

        <?php endif; ?>
        </div>


        <div class="field">
        <label for="phone">Phone:</label>

        <input 
            type="tel" 
            id="phone" 
            name="phone"
            value="<?= htmlspecialchars($_SESSION['old']['phone'] ?? '') ?>"
            required>


        <?php if(isset($_SESSION['errors']['phone'])): ?>

            <p class="error">
                <?= $_SESSION['errors']['phone'] ?>
            </p>

        <?php endif; ?>
        </div>


        <input type="submit" value="Register">


        <p class="form-footer">
            Already have an account?
            <a href="index.php">Login</a>
        </p>


    </form>

</div>


<?php

// remove messages after displaying them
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
