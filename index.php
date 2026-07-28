<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="login-form">
        <h3 class="form-title">Login System</h3>
        <form action="login.php" method="post">
            <label for="username">Username:</label>
            <input type="text" id="username" name="username" required>
            <br>  <br>
            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>
            <br>  <br>
            <input type="submit" value="Login" > 
            <p> Don't have an account?  <a href="register.php" id="show-register">Register</a>
     </p>
        </form>
    </div>
    
</body>
</html>