<?php

session_start();

require_once "../config/database.php";

// Only admins can access this page
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "admin") {

    header("Location: ../index.php");
    exit;

}

// Get all registered users
$stmt = $pdo->query("
    SELECT
        id,
        full_name,
        email,
        phone,
        blood_type,
        address,
        role,
        is_available,
        created_at
    FROM users
    ORDER BY created_at DESC
");

$users = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Manage Users - BloodLink</title>

    <link rel="stylesheet" href="../css/style.css">

</head>

<body>

<div class="dashboard">

    <div class="dashboard-header">

        <div>

            <h1>BloodLink Admin</h1>

            <p>
                Manage Registered Users
            </p>

        </div>

        <div>

            <a href="dashboard.php" class="logout-button">
                Dashboard
            </a>

            <a href="../logout.php" class="logout-button">
                Logout
            </a>

        </div>

    </div>


    <div class="dashboard-content">

        <div class="welcome-card">

            <h2>Registered Users</h2>

            <p>
                View users and registered blood donors.
            </p>

        </div>


        <div class="users-table-container">

            <table>

                <thead>

                    <tr>

                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Blood Type</th>
                        <th>Address</th>
                        <th>Role</th>
                        <th>Availability</th>
                        <th>Date Registered</th>

                    </tr>

                </thead>

                <tbody>

                <?php if (count($users) > 0): ?>

                    <?php foreach ($users as $user): ?>

                        <tr>

                            <td>
                                <?php echo htmlspecialchars($user["id"]); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($user["full_name"]); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($user["email"]); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($user["phone"]); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($user["blood_type"]); ?>
                            </td>

                            <td>
                                <?php
                                echo htmlspecialchars(
                                    $user["address"] ?? "N/A"
                                );
                                ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($user["role"]); ?>
                            </td>

                            <td>

                                <?php if ($user["is_available"] == 1): ?>

                                    <span>Available</span>

                                <?php else: ?>

                                    <span>Unavailable</span>

                                <?php endif; ?>

                            </td>

                            <td>
                                <?php echo htmlspecialchars($user["created_at"]); ?>
                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>

                        <td colspan="9">
                            No users found.
                        </td>

                    </tr>

                <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

</body>

</html>