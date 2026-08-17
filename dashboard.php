<?php

session_start();

if (!isset($_SESSION["user_id"])) {

    header("Location: index.php");
    exit;
}

// Prevent admin from accessing the donor dashboard
if ($_SESSION["role"] !== "donor") {

    header("Location: admin/dashboard.php");
    exit;
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>User Dashboard - BloodLink</title>

    <link rel="stylesheet" href="css/style.css">

</head>

<body>

<div class="dashboard">

    <div class="dashboard-header">

        <div>

            <h1>BloodLink</h1>

            <p>
                Welcome,
                <?php echo htmlspecialchars($_SESSION["full_name"]); ?>!
            </p>

        </div>

        <a href="logout.php" class="logout-button">
            Logout
        </a>

    </div>

    <div class="dashboard-content">

        <div class="welcome-card">

            <h2>User / Donor Dashboard</h2>

            <p>
                Welcome to BloodLink.
                Your donor features will appear here.
            </p>

        </div>

        <div class="coming-soon">

            <h3>Donor Features</h3>

            <p>
                Profile, blood type, availability,
                blood requests, donor matching,
                and notifications will be added here.
            </p>

        </div>

    </div>

</div>

</body>

</html>