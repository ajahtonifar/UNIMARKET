<?php

require_once "admin-auth.php";

$page_css = "admin.css";

/*
    Count total users
*/

$sql = "SELECT COUNT(*) AS total_users
        FROM users";

$result = $conn->query($sql);
$row = $result->fetch_assoc();

$total_users = $row["total_users"];


/*
    Count total products
*/

$sql = "SELECT COUNT(*) AS total_products
        FROM products";

$result = $conn->query($sql);
$row = $result->fetch_assoc();

$total_products = $row["total_products"];


/*
    Count pending student verifications
*/

$sql = "SELECT COUNT(*) AS pending_verifications
        FROM student_verifications
        WHERE verification_status = 'pending'";

$result = $conn->query($sql);
$row = $result->fetch_assoc();

$pending_verifications = $row["pending_verifications"];


/*
    Count total messages
*/

$sql = "SELECT COUNT(*) AS total_messages
        FROM messages";

$result = $conn->query($sql);
$row = $result->fetch_assoc();

$total_messages = $row["total_messages"];

?>

<?php include "../includes/header.php"; ?>


<main class="admin-page">

    <div class="container">

        <!-- ADMIN HEADER -->

        <div class="admin-header">

            <h1>
                Admin Dashboard
            </h1>

            <p>
                Manage and monitor Uni Market.
            </p>

        </div>


        <!-- STATISTICS -->

        <div class="admin-stats">

            <div class="admin-stat-card">

                <div class="admin-stat-number">
                    <?php echo $total_users; ?>
                </div>

                <div class="admin-stat-label">
                    Total Users
                </div>

            </div>


            <div class="admin-stat-card">

                <div class="admin-stat-number">
                    <?php echo $total_products; ?>
                </div>

                <div class="admin-stat-label">
                    Total Products
                </div>

            </div>


            <div class="admin-stat-card">

                <div class="admin-stat-number">
                    <?php echo $pending_verifications; ?>
                </div>

                <div class="admin-stat-label">
                    Pending Verifications
                </div>

            </div>


            <div class="admin-stat-card">

                <div class="admin-stat-number">
                    <?php echo $total_messages; ?>
                </div>

                <div class="admin-stat-label">
                    Total Messages
                </div>

            </div>

        </div>


        <!-- ADMIN ACTIONS -->

        <div class="admin-grid">


            <a
                href="users.php"
                class="admin-card"
            >

                <h2>
                    Manage Users
                </h2>

                <p>
                    View and manage registered Uni Market users.
                </p>

                <span>
                    View Users →
                </span>

            </a>


            <a
                href="products.php"
                class="admin-card"
            >

                <h2>
                    Manage Products
                </h2>

                <p>
                    View and manage products listed on Uni Market.
                </p>

                <span>
                    View Products →
                </span>

            </a>


            <a
                href="verifications.php"
                class="admin-card"
            >

                <h2>
                    Student Verifications
                </h2>

                <p>
                    Review student verification requests.
                </p>

                <span>
                    Review Verifications →
                </span>

            </a>


            <a
                href="categories.php"
                class="admin-card"
            >

                <h2>
                    Categories
                </h2>

                <p>
                    Manage marketplace product categories.
                </p>

                <span>
                    Manage Categories →
                </span>

            </a>


        </div>

    </div>

</main>


<?php include "../includes/footer.php"; ?>