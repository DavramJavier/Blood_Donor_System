<?php

session_start();

require_once "../config/database.php";

/*
|--------------------------------------------------------------------------
| ADMIN SECURITY CHECK
|--------------------------------------------------------------------------
*/

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "admin") {
    header("Location: ../index.php");
    exit;
}


/*
|--------------------------------------------------------------------------
| DASHBOARD STATISTICS
|--------------------------------------------------------------------------
*/

// Total users
$stmt = $pdo->query("
    SELECT COUNT(*)
    FROM users
");

$total_users = $stmt->fetchColumn();


// Total donors
$stmt = $pdo->query("
    SELECT COUNT(*)
    FROM users
    WHERE role = 'donor'
");

$total_donors = $stmt->fetchColumn();


// Available donors
$stmt = $pdo->query("
    SELECT COUNT(*)
    FROM users
    WHERE role = 'donor'
    AND is_available = 1
");

$available_donors = $stmt->fetchColumn();


// Unavailable donors
$stmt = $pdo->query("
    SELECT COUNT(*)
    FROM users
    WHERE role = 'donor'
    AND is_available = 0
");

$unavailable_donors = $stmt->fetchColumn();


/*
|--------------------------------------------------------------------------
| BLOOD TYPE COUNTS
|--------------------------------------------------------------------------
*/

$blood_types = [
    "A+" => 0,
    "A-" => 0,
    "B+" => 0,
    "B-" => 0,
    "AB+" => 0,
    "AB-" => 0,
    "O+" => 0,
    "O-" => 0
];

$stmt = $pdo->query("
    SELECT blood_type, COUNT(*) AS total
    FROM users
    WHERE role = 'donor'
    GROUP BY blood_type
");

$blood_results = $stmt->fetchAll();

foreach ($blood_results as $blood) {

    if (isset($blood_types[$blood["blood_type"]])) {

        $blood_types[$blood["blood_type"]] =
            $blood["total"];

    }
}


/*
|--------------------------------------------------------------------------
| GET ALL USERS
|--------------------------------------------------------------------------
*/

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

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Admin Dashboard - BloodLink</title>

    <link
        rel="stylesheet"
        href="../css/style.css"
    >

    <style>

        /* =================================
           ADMIN CONTAINER
        ================================= */

        .admin-container {
            padding: 35px;
        }


        /* =================================
           WELCOME
        ================================= */

        .admin-welcome {
            background: white;
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 25px;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.08);
        }

        .admin-welcome h2 {
            margin-bottom: 8px;
        }

        .admin-welcome p {
            color: #777;
        }


        /* =================================
           STATISTICS
        ================================= */

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.08);
        }

        .stat-card h3 {
            font-size: 15px;
            color: #777;
            margin-bottom: 10px;
        }

        .stat-number {
            font-size: 32px;
            font-weight: bold;
            color: #c62828;
        }


        /* =================================
           ADMIN SECTIONS
        ================================= */

        .admin-section {
            background: white;
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 25px;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.08);
        }

        .admin-section h2 {
            margin-bottom: 8px;
        }

        .admin-section-description {
            color: #777;
            margin-bottom: 20px;
        }


        /* =================================
           MANAGEMENT CARDS
        ================================= */

        .admin-menu {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
        }

        .admin-menu-card {
            border: 1px solid #eee;
            border-radius: 8px;
            padding: 20px;
            text-decoration: none;
            color: #333;
            transition: 0.2s;
        }

        .admin-menu-card:hover {
            border-color: #c62828;
            transform: translateY(-2px);
        }

        .admin-menu-card h3 {
            margin-bottom: 8px;
        }

        .admin-menu-card p {
            color: #777;
            font-size: 14px;
            line-height: 1.5;
        }


        /* =================================
           BLOOD TYPES
        ================================= */

        .blood-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
            margin-top: 20px;
        }

        .blood-card {
            border: 1px solid #eee;
            border-radius: 8px;
            padding: 20px;
            text-align: center;
        }

        .blood-card h3 {
            font-size: 24px;
            margin-bottom: 8px;
            color: #c62828;
        }

        .blood-card p {
            color: #777;
        }


        /* =================================
           USERS TABLE
        ================================= */

        .users-table-container {
            overflow-x: auto;
            margin-top: 20px;
        }

        .users-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 900px;
        }

        .users-table th {
            background: #f5f5f5;
            padding: 12px;
            text-align: left;
            border-bottom: 2px solid #ddd;
            white-space: nowrap;
        }

        .users-table td {
            padding: 12px;
            border-bottom: 1px solid #eee;
            white-space: nowrap;
        }

        .users-table tr:hover {
            background: #fafafa;
        }


        /* =================================
           ROLE BADGES
        ================================= */

        .role-admin {
            background: #ffebee;
            color: #c62828;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: bold;
        }

        .role-donor {
            background: #e8f5e9;
            color: #2e7d32;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: bold;
        }


        /* =================================
           AVAILABILITY
        ================================= */

        .available {
            color: #2e7d32;
            font-weight: bold;
        }

        .unavailable {
            color: #777;
            font-weight: bold;
        }


        /* =================================
           RESPONSIVE
        ================================= */

        @media (max-width: 1000px) {

            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .admin-menu {
                grid-template-columns: repeat(2, 1fr);
            }

            .blood-grid {
                grid-template-columns: repeat(2, 1fr);
            }

        }


        @media (max-width: 600px) {

            .admin-container {
                padding: 20px;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .admin-menu {
                grid-template-columns: 1fr;
            }

            .blood-grid {
                grid-template-columns: 1fr 1fr;
            }

            .dashboard-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }

        }

    </style>

</head>


<body>


<!-- =========================================
     ADMIN HEADER
========================================= -->

<div class="dashboard-header">

    <div>

        <h1>BloodLink Admin</h1>

        <p>

            Welcome,
            <?php
            echo htmlspecialchars(
                $_SESSION["full_name"]
            );
            ?>

        </p>

    </div>


    <a
        href="../logout.php"
        class="logout-button"
    >
        Logout
    </a>

</div>



<!-- =========================================
     ADMIN CONTENT
========================================= -->

<div class="admin-container">


    <!-- =====================================
         WELCOME
    ====================================== -->

    <div class="admin-welcome">

        <h2>Admin Dashboard</h2>

        <p>
            Manage BloodLink users, donors,
            blood types, and system activities.
        </p>

    </div>



    <!-- =====================================
         STATISTICS
    ====================================== -->

    <div class="stats-grid">


        <div class="stat-card">

            <h3>Total Users</h3>

            <div class="stat-number">
                <?php echo $total_users; ?>
            </div>

        </div>


        <div class="stat-card">

            <h3>Total Donors</h3>

            <div class="stat-number">
                <?php echo $total_donors; ?>
            </div>

        </div>


        <div class="stat-card">

            <h3>Available Donors</h3>

            <div class="stat-number">
                <?php echo $available_donors; ?>
            </div>

        </div>


        <div class="stat-card">

            <h3>Unavailable Donors</h3>

            <div class="stat-number">
                <?php echo $unavailable_donors; ?>
            </div>

        </div>


    </div>



    <!-- =====================================
         SYSTEM MANAGEMENT
    ====================================== -->

    <div class="admin-section">

        <h2>System Management</h2>

        <p class="admin-section-description">

            Manage the main features of the
            BloodLink system.

        </p>


        <div class="admin-menu">


            <a
                href="#users"
                class="admin-menu-card"
            >

                <h3>Manage Users</h3>

                <p>
                    View all registered users
                    and blood donors.
                </p>

            </a>


            <a
                href="#blood-requests"
                class="admin-menu-card"
            >

                <h3>Blood Requests</h3>

                <p>
                    View and manage blood
                    donation requests.
                </p>

            </a>


            <a
                href="#notifications"
                class="admin-menu-card"
            >

                <h3>Notifications</h3>

                <p>
                    Manage system notifications
                    and donor alerts.
                </p>

            </a>


            <a
                href="#locations"
                class="admin-menu-card"
            >

                <h3>Donor Locations</h3>

                <p>
                    View donor addresses and
                    future map locations.
                </p>

            </a>


            <a
                href="#availability"
                class="admin-menu-card"
            >

                <h3>Donor Availability</h3>

                <p>
                    Monitor donors who are
                    currently available.
                </p>

            </a>


            <a
                href="#reports"
                class="admin-menu-card"
            >

                <h3>Reports</h3>

                <p>
                    View system statistics
                    and reports.
                </p>

            </a>


        </div>

    </div>



    <!-- =====================================
         MANAGE USERS
    ====================================== -->

    <div
        class="admin-section"
        id="users"
    >

        <h2>Manage Users</h2>

        <p class="admin-section-description">

            View all registered users and
            blood donors in the BloodLink system.

        </p>


        <div class="users-table-container">

            <table class="users-table">

                <thead>

                    <tr>

                        <th>ID</th>

                        <th>Full Name</th>

                        <th>Email</th>

                        <th>Phone</th>

                        <th>Blood Type</th>

                        <th>Address</th>

                        <th>Role</th>

                        <th>Availability</th>

                        <th>Registered</th>

                    </tr>

                </thead>


                <tbody>

                <?php if (count($users) > 0): ?>

                    <?php foreach ($users as $user): ?>

                        <tr>

                            <td>
                                <?php
                                echo htmlspecialchars(
                                    $user["id"]
                                );
                                ?>
                            </td>


                            <td>
                                <?php
                                echo htmlspecialchars(
                                    $user["full_name"]
                                );
                                ?>
                            </td>


                            <td>
                                <?php
                                echo htmlspecialchars(
                                    $user["email"]
                                );
                                ?>
                            </td>


                            <td>
                                <?php
                                echo htmlspecialchars(
                                    $user["phone"]
                                );
                                ?>
                            </td>


                            <td>

                                <strong>
                                    <?php
                                    echo htmlspecialchars(
                                        $user["blood_type"]
                                    );
                                    ?>
                                </strong>

                            </td>


                            <td>

                                <?php

                                echo htmlspecialchars(
                                    $user["address"]
                                    ?? "N/A"
                                );

                                ?>

                            </td>


                            <td>

                                <?php
                                if ($user["role"] === "admin"):
                                ?>

                                    <span class="role-admin">
                                        Admin
                                    </span>

                                <?php else: ?>

                                    <span class="role-donor">
                                        Donor
                                    </span>

                                <?php endif; ?>

                            </td>


                            <td>

                                <?php
                                if ($user["is_available"] == 1):
                                ?>

                                    <span class="available">
                                        Available
                                    </span>

                                <?php else: ?>

                                    <span class="unavailable">
                                        Unavailable
                                    </span>

                                <?php endif; ?>

                            </td>


                            <td>

                                <?php
                                echo htmlspecialchars(
                                    $user["created_at"]
                                );
                                ?>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>

                        <td
                            colspan="9"
                            style="text-align: center; padding: 25px;"
                        >

                            No registered users found.

                        </td>

                    </tr>

                <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>



    <!-- =====================================
         BLOOD TYPE SUMMARY
    ====================================== -->

    <div class="admin-section">

        <h2>Donor Blood Types</h2>

        <p class="admin-section-description">

            Number of registered donors for
            each blood type.

        </p>


        <div class="blood-grid">


            <div class="blood-card">

                <h3>A+</h3>

                <p>
                    <?php echo $blood_types["A+"]; ?>
                    Donors
                </p>

            </div>


            <div class="blood-card">

                <h3>A-</h3>

                <p>
                    <?php echo $blood_types["A-"]; ?>
                    Donors
                </p>

            </div>


            <div class="blood-card">

                <h3>B+</h3>

                <p>
                    <?php echo $blood_types["B+"]; ?>
                    Donors
                </p>

            </div>


            <div class="blood-card">

                <h3>B-</h3>

                <p>
                    <?php echo $blood_types["B-"]; ?>
                    Donors
                </p>

            </div>


            <div class="blood-card">

                <h3>AB+</h3>

                <p>
                    <?php echo $blood_types["AB+"]; ?>
                    Donors
                </p>

            </div>


            <div class="blood-card">

                <h3>AB-</h3>

                <p>
                    <?php echo $blood_types["AB-"]; ?>
                    Donors
                </p>

            </div>


            <div class="blood-card">

                <h3>O+</h3>

                <p>
                    <?php echo $blood_types["O+"]; ?>
                    Donors
                </p>

            </div>


            <div class="blood-card">

                <h3>O-</h3>

                <p>
                    <?php echo $blood_types["O-"]; ?>
                    Donors
                </p>

            </div>


        </div>

    </div>



    <!-- =====================================
         BLOOD REQUESTS
    ====================================== -->

    <div
        class="admin-section"
        id="blood-requests"
    >

        <h2>Blood Requests</h2>

        <p class="admin-section-description">

            Blood request management will be
            added here.

        </p>

    </div>



    <!-- =====================================
         NOTIFICATIONS
    ====================================== -->

    <div
        class="admin-section"
        id="notifications"
    >

        <h2>Notifications</h2>

        <p class="admin-section-description">

            SMS and system notifications will
            be managed here.

        </p>

    </div>



    <!-- =====================================
         DONOR LOCATIONS
    ====================================== -->

    <div
        class="admin-section"
        id="locations"
    >

        <h2>Donor Locations</h2>

        <p class="admin-section-description">

            Donor mapping and location features
            will be added here.

        </p>

    </div>



    <!-- =====================================
         AVAILABILITY
    ====================================== -->

    <div
        class="admin-section"
        id="availability"
    >

        <h2>Donor Availability</h2>

        <p class="admin-section-description">

            Donor availability management will
            be added here.

        </p>

    </div>



    <!-- =====================================
         REPORTS
    ====================================== -->

    <div
        class="admin-section"
        id="reports"
    >

        <h2>Reports</h2>

        <p class="admin-section-description">

            System reports and statistics will
            be added here.

        </p>

    </div>


</div>


</body>

</html>