<?php

session_start();

require_once "config/database.php";

// Only allow POST requests
if ($_SERVER["REQUEST_METHOD"] !== "POST") {

    header("Location: index.php");
    exit;
}

$email = trim($_POST["email"]);
$password = $_POST["password"];

// Find user
$stmt = $pdo->prepare("
    SELECT *
    FROM users
    WHERE email = ?
    LIMIT 1
");

$stmt->execute([$email]);

$user = $stmt->fetch();

// Check password
if ($user && password_verify($password, $user["password"])) {

    // Prevent session fixation
    session_regenerate_id(true);

    $_SESSION["user_id"] = $user["id"];
    $_SESSION["full_name"] = $user["full_name"];
    $_SESSION["email"] = $user["email"];
    $_SESSION["role"] = $user["role"];

    // ADMIN
    if ($user["role"] === "admin") {

        header("Location: admin/dashboard.php");
        exit;
    }

    // DONOR / USER
    header("Location: dashboard.php");
    exit;
}

// Login failed
header("Location: index.php?error=1");
exit;