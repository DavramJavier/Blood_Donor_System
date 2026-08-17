<?php
session_start();

// If already logged in, redirect to the correct dashboard
if (isset($_SESSION["user_id"])) {

    if ($_SESSION["role"] === "admin") {
        header("Location: admin/dashboard.php");
        exit;
    }

    header("Location: dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Login - BloodLink</title>

    <link rel="stylesheet" href="css/style.css">

</head>

<body>

<div class="auth-container">

    <div class="auth-card">

        <h1>BloodLink</h1>

        <p class="subtitle">
            Blood Donor Management System
        </p>

        <?php if (isset($_GET["registered"])): ?>

            <div class="success-message">
                Registration successful! You can now log in.
            </div>

        <?php endif; ?>

        <?php if (isset($_GET["error"])): ?>

            <div class="error-message">
                Invalid email or password.
            </div>

        <?php endif; ?>

        <form action="login.php" method="POST">

            <div class="input-group">

                <label for="email">
                    Email Address
                </label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Enter your email"
                    required
                >

            </div>

            <div class="input-group">

                <label for="password">
                    Password
                </label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Enter your password"
                    required
                >

            </div>

            <button type="submit" class="main-button">
                Login
            </button>

        </form>

        <p class="switch-text">

            Don't have an account?

            <a href="register.php">
                Sign Up
            </a>

        </p>

    </div>

</div>

</body>

</html>