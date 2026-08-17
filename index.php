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