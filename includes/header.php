<?php

/* Check User Login session and notification */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$unread_messages = 0;

if (isset($_SESSION["user_id"])) {

    require_once __DIR__ . "/../config/database.php";

    $user_id = $_SESSION["user_id"];

    $sql = "SELECT COUNT(*) AS unread_count
            FROM messages
            WHERE receiver_id = ?
            AND is_read = 0";

    $unread_stmt = $conn->prepare($sql);

    $unread_stmt->bind_param(
        "i",
        $user_id
    );

    $unread_stmt->execute();

    $unread_result = $unread_stmt->get_result();

    $unread_row = $unread_result->fetch_assoc();

    $unread_messages = $unread_row["unread_count"];

    $unread_stmt->close();
}

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Uni Market | Your Campus Marketplace</title>

    <meta
        name="description"
        content="Uni Market is a university marketplace where students can buy and sell products and services within their campus community."
    >

    <!-- Stylesheet -->

    <link rel="stylesheet" href="/uni-market/css/style.css">

    <?php if (isset($page_css)): ?>

        <link
            rel="stylesheet"
            href="/uni-market/css/<?php echo htmlspecialchars($page_css); ?>"
        >

    <?php endif; ?>

    <link rel="stylesheet" href="/uni-market/css/products.css">


    <!-- Google Fonts -->

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link
        rel="preconnect"
        href="https://fonts.gstatic.com"
        crossorigin
    >

    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap"
        rel="stylesheet"
    >

</head>

<body>

<header class="navbar">

    <div class="container nav-container">


        <!-- Logo -->

        <a href="/uni-market/index.php" class="logo">

            <img
                src="/uni-market/images/logo.jpg"
                alt="Uni Market Logo"
                class="logo-img"
            >

            <span>UNI MARKET</span>

        </a>


        <!-- Navigation -->

        <nav class="nav-links" id="navLinks">

            <a href="/uni-market/index.php">
                Home
            </a>

            <a href="/uni-market/products.php">
                Marketplace
            </a>

            <a href="/uni-market/products.php">
                Categories
            </a>

            <a href="/uni-market/about.php">
                About
            </a>

        </nav>


        <!-- Login and Signup Buttons -->

        <div class="nav-actions">

            <?php if (isset($_SESSION["user_id"])): ?>

                <span>
                    Hi, 
                    <?php echo htmlspecialchars($_SESSION["user_name"]); ?>
                </span>


                <?php if (isset($_SESSION["user_role"]) && $_SESSION["user_role"] === "admin"): ?>

    <a href="/uni-market/admin/dashboard.php">
        Dashboard
    </a>

<?php else: ?>

    <a href="/uni-market/dashboard.php">
        Dashboard
    </a>

<?php endif; ?>


                <a href="/uni-market/profile.php">
                    Profile
                </a>


                <a href="/uni-market/my-products.php">
                    My Products
                </a>


                <a href="/uni-market/messages.php">

                    Messages

                    <?php if ($unread_messages > 0): ?>

                        <span class="unread-count">
                            <?php echo $unread_messages; ?>
                        </span>

                    <?php endif; ?>

                </a>


                <a href="/uni-market/logout.php" onclick="showLogoutModal(event)">
                    Logout
                </a>


            <?php else: ?>


                <a
                    href="/uni-market/login.php"
                    class="login-btn"
                >
                    Login
                </a>


                <a
                    href="/uni-market/register.php"
                    class="signup-btn"
                >
                    Sign Up
                </a>


            <?php endif; ?>

        </div>


        <!-- Mobile Menu Button -->

        <button
            class="menu-btn"
            id="menuBtn"
        >
            ☰
        </button>

    </div>

</header>