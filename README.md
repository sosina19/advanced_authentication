# Authentication System

## Overview

This project is a secure authentication system developed using PHP and MySQL. It supports traditional username/password authentication as well as Google Sign-In through OAuth 2.0. The system uses JSON Web Tokens (JWT), refresh tokens, PHP sessions, CSRF protection, account lockout mechanisms, and secure password hashing to provide a modern authentication workflow.

The project demonstrates secure user authentication practices commonly used in real-world web applications.

---

# Features

* User Registration
* User Login
* Google Sign-In (OAuth 2.0)
* JWT Access Tokens
* Refresh Token Rotation
* PHP Session Management
* Secure Password Hashing
* CSRF Protection
* Account Lock After Multiple Failed Login Attempts
* Automatic Access Token Refresh
* Maximum Login Lifetime Control
* Secure Logout
* Google Account Registration
* Existing Google Account Login

---

# Technologies Used

* PHP
* MySQL
* HTML
* CSS
* Composer
* Google API Client Library
* JSON Web Tokens (JWT)

---

# Project Structure

```
AUTHENTICATION/

├── config.php
├── index.php
├── register.php
├── logout.php
├── dashboard.php
├── style.css
├── vendor/
│
└── php/
    ├── auth.php
    ├── process_login.php
    ├── process_register.php
    ├── refresh.php
    ├── jwt.php
    ├── csrf.php
    ├── session.php
    ├── db.php
    ├── google_login.php
    └── google_callback.php
```

---

# Authentication Flow

## 1. User Login

The user enters a username and password.

The system:

* Validates the CSRF token.
* Searches for the user in the database.
* Verifies the password using `password_verify()`.
* Resets failed login attempts after a successful login.
* Creates an Access Token.
* Creates a Refresh Token.
* Stores the Refresh Token in the database.
* Creates a secure PHP session.
* Stores user information in the session.
* Sends JWT cookies to the browser.
* Redirects the user to the dashboard.

---

## 2. Access Token

After login, the system generates a JWT Access Token.

The Access Token:

* contains the user ID
* contains the username
* contains the issue time
* contains the expiration time

The Access Token is valid for **15 minutes**.

It is stored as an HTTP-only cookie.

---

## 3. Refresh Token

A Refresh Token is also generated during login.

The Refresh Token:

* is randomly generated
* is stored inside the database
* is sent as an HTTP-only cookie
* is valid for 7 days

Whenever the Access Token expires, the Refresh Token is used to generate a new Access Token.

Every refresh operation creates a brand-new Refresh Token. This process is called **Refresh Token Rotation**, which helps reduce the impact of stolen tokens.

---

## 4. Maximum Login Lifetime

The project also enforces a maximum login lifetime.

When the user logs in, the login start time is stored in the database.

Even if Refresh Tokens continue to rotate successfully, the user must authenticate again after the maximum session lifetime expires.

Maximum login lifetime:

30 days

---

# Dashboard Protection

Every protected page performs the following checks:

1. Verify that the PHP session exists.
2. Verify that the Access Token cookie exists.
3. Verify that the JWT signature is valid.
4. Verify that the Access Token has not expired.
5. Redirect to the Refresh endpoint if the Access Token has expired.
6. Check inactivity timeout.
7. Allow access only if all checks succeed.

---

# Refresh Token Flow

When the Access Token expires:

1. The browser is redirected to `refresh.php`.
2. The Refresh Token cookie is verified.
3. The Refresh Token stored in the database is compared.
4. The Refresh Token expiration date is checked.
5. The maximum login lifetime is checked.
6. A new Refresh Token is generated.
7. A new Access Token is generated.
8. Both cookies are replaced.
9. The user returns to the dashboard without logging in again.

---

# Google Sign-In

The system supports authentication using Google OAuth 2.0.

## Existing User

If the Google email already exists in the database:

* the account is located
* JWT tokens are generated
* a session is created
* the user is redirected to the dashboard

## New User

If the Google email does not exist:

* a new account is automatically created
* a unique username is generated
* a secure random password hash is stored
* the Google ID is saved
* the profile picture can be stored
* JWT tokens are generated
* the session is created
* the user is redirected to the dashboard

---

# Password Security

Passwords are never stored in plain text.

The system uses:

```
password_hash()
```

to hash passwords before storing them.

During login:

```
password_verify()
```

is used to compare the entered password with the stored hash.

---

# CSRF Protection

Every authentication form contains a CSRF token.

The server validates the token before processing any request.

This prevents Cross-Site Request Forgery attacks.

---

# Account Lock Protection

To reduce brute-force attacks:

* failed login attempts are counted
* after three incorrect passwords
* the account is temporarily locked
* successful login resets the failed attempt counter

---

# Session Management

The application uses PHP Sessions to maintain authenticated users.

During login:

* a new Session ID is generated
* user information is stored securely
* session activity time is tracked

Inactive sessions automatically expire after the configured timeout.

---

# Cookies

The project uses secure HTTP-only cookies.

Cookies used:

* Access Token
* Refresh Token
* PHP Session Cookie

These cookies cannot be accessed using JavaScript.

---

# Database

The database stores:

* User information
* Password hashes
* Refresh Tokens
* Refresh Token expiration dates
* Login start time
* Failed login attempts
* Account lock status
* Google ID
* Profile picture

---

# Security Features

* Password Hashing
* JWT Authentication
* Refresh Token Rotation
* Secure Cookies
* CSRF Protection
* Session Regeneration
* Inactivity Timeout
* Maximum Login Lifetime
* Account Lockout
* Google OAuth 2.0 Authentication

---

# How to Run the Project

1. Clone the repository.
2. Import the MySQL database.
3. Configure database credentials in `db.php`.
4. Install Composer dependencies.

```
composer install
```

5. Configure Google OAuth credentials in `config.php`.

6. Start the PHP development server.

```
php -S localhost:8000
```

7. Open:

```
http://localhost:8000
```

---

# Future Improvements

* Email Verification
* Password Reset via Email
* Two-Factor Authentication (2FA)
* Login Activity History
* Active Session Management
* Suspicious Login Detection
* Remember Me Functionality
* Rate Limiting
* Audit Logs
* Multi-Device Session Support
