<?php

require_once "config/database.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $full_name = trim($_POST["full_name"]);
    $email = trim($_POST["email"]);
    $phone = trim($_POST["phone"]);
    $password = $_POST["password"];
    $confirm_password = $_POST["confirm_password"];
    $blood_type = $_POST["blood_type"];
    $address = trim($_POST["address"]);

    // Check password
    if ($password !== $confirm_password) {

        $error = "Passwords do not match.";

    } else {

        // Check if email already exists
        $stmt = $pdo->prepare(
            "SELECT id FROM users WHERE email = ? LIMIT 1"
        );

        $stmt->execute([$email]);

        if ($stmt->fetch()) {

            $error = "This email is already registered.";

        } else {

            // Hash password
            $hashed_password = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            // IMPORTANT:
            // New registrations are always donors
            $role = "donor";

            $stmt = $pdo->prepare("
                INSERT INTO users
                (
                    full_name,
                    email,
                    phone,
                    password,
                    blood_type,
                    address,
                    role
                )
                VALUES (?, ?, ?, ?, ?, ?, ?)
            ");

            $stmt->execute([
                $full_name,
                $email,
                $phone,
                $hashed_password,
                $blood_type,
                $address,
                $role
            ]);

            header("Location: index.php?registered=1");
            exit;
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Sign Up - BloodLink</title>

    <link rel="stylesheet" href="css/style.css">

</head>

<body>

<div class="auth-container">

    <div class="auth-card">

        <h1>Create Account</h1>

        <p class="subtitle">
            Join BloodLink as a Blood Donor
        </p>

        <?php if ($error): ?>

            <div class="error-message">
                <?php echo htmlspecialchars($error); ?>
            </div>

        <?php endif; ?>

        <form action="register.php" method="POST">

            <div class="input-group">

                <label for="full_name">
                    Full Name
                </label>

                <input
                    type="text"
                    id="full_name"
                    name="full_name"
                    placeholder="Enter your full name"
                    required
                >

            </div>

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

                <label for="phone">
                    Phone Number
                </label>

                <input
                    type="text"
                    id="phone"
                    name="phone"
                    placeholder="Enter your phone number"
                    required
                >

            </div>

            <div class="input-row">

                <div class="input-group">

                    <label for="password">
                        Password
                    </label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Create password"
                        minlength="6"
                        required
                    >

                </div>

                <div class="input-group">

                    <label for="confirm_password">
                        Confirm Password
                    </label>

                    <input
                        type="password"
                        id="confirm_password"
                        name="confirm_password"
                        placeholder="Confirm password"
                        minlength="6"
                        required
                    >

                </div>

            </div>

            <div class="input-group">

                <label for="blood_type">
                    Blood Type
                </label>

                <select
                    id="blood_type"
                    name="blood_type"
                    required
                >

                    <option value="">
                        Select blood type
                    </option>

                    <option value="A+">A+</option>
                    <option value="A-">A-</option>

                    <option value="B+">B+</option>
                    <option value="B-">B-</option>

                    <option value="AB+">AB+</option>
                    <option value="AB-">AB-</option>

                    <option value="O+">O+</option>
                    <option value="O-">O-</option>

                </select>

            </div>

            <div class="input-group">

                <label for="address">
                    Address
                </label>

                <input
                    type="text"
                    id="address"
                    name="address"
                    placeholder="Enter your address"
                >

            </div>

            <button
                type="submit"
                class="main-button"
            >
                Create Account
            </button>

        </form>

        <p class="switch-text">

            Already have an account?

            <a href="index.php">
                Login
            </a>

        </p>

    </div>

</div>

</body>

</html>