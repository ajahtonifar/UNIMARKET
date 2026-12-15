<?php

require_once "config/database.php";
require_once "includes/auth.php";

$page_css = "dashboard.css";

$user_id = $_SESSION["user_id"];
$user_name = $_SESSION["user_name"];


/*
    Count user's products
*/

$sql = "SELECT COUNT(*) AS product_count
        FROM products
        WHERE seller_id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();

$result = $stmt->get_result();
$row = $result->fetch_assoc();

$product_count = $row["product_count"];

$stmt->close();


/*
    Count unread messages
*/

$sql = "SELECT COUNT(*) AS unread_count
        FROM messages
        WHERE receiver_id = ?
        AND is_read = 0";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();

$result = $stmt->get_result();
$row = $result->fetch_assoc();

$unread_count = $row["unread_count"];

$stmt->close();

?>

<?php include "includes/header.php"; ?>


<main class="dashboard-page">

    <div class="container">

        <div class="dashboard-header">

            <h1>
                Welcome, <?php echo htmlspecialchars($user_name); ?>!
            </h1>

            <p>
                Manage your Uni Market account from here.
            </p>

        </div>


        <!-- Statistics -->

        <div class="dashboard-stats">

            <div class="stat-card">

                <div class="stat-number">
                    <?php echo $product_count; ?>
                </div>

                <div class="stat-label">
                    My Products
                </div>

            </div>


            <div class="stat-card">

                <div class="stat-number">
                    <?php echo $unread_count; ?>
                </div>

                <div class="stat-label">
                    Unread Messages
                </div>

            </div>

        </div>


        <!-- Dashboard Actions -->

        <div class="dashboard-grid">

            <a
                href="my-products.php"
                class="dashboard-card"
            >

                <h2>My Products</h2>

                <p>
                    View and manage the products you are selling.
                </p>

                <span>
                    View Products →
                </span>

            </a>


            <a
                href="messages.php"
                class="dashboard-card"
            >

                <h2>Messages</h2>

                <p>
                    View messages from buyers and sellers.
                </p>

                <span>
                    Open Messages →
                </span>

            </a>


            <a
                href="add-product.php"
                class="dashboard-card"
            >

                <h2>Sell Something</h2>

                <p>
                    Create a new product listing.
                </p>

                <span>
                    Add Product →
                </span>

            </a>


            <a
                href="profile.php"
                class="dashboard-card"
            >

                <h2>My Profile</h2>

                <p>
                    View and manage your account information.
                </p>

                <span>
                    View Profile →
                </span>

            </a>

        </div>

    </div>

</main>


<?php include "includes/footer.php"; ?>