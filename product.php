<?php

require_once "config/database.php";

$page_css = "product.css";

/* Start session if it has not already been started */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


/* =========================================
   CHECK PRODUCT ID
   ========================================= */

if (!isset($_GET["id"]) || !is_numeric($_GET["id"])) {
    die("Invalid product ID.");
}

$product_id = (int) $_GET["id"];


/* =========================================
   GET PRODUCT
   ========================================= */

$sql = "SELECT
            products.*,
            users.full_name AS seller_name
        FROM products
        LEFT JOIN users
            ON products.seller_id = users.id
        WHERE products.id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $product_id);
$stmt->execute();

$result = $stmt->get_result();


/* =========================================
   CHECK IF PRODUCT EXISTS
   ========================================= */

if ($result->num_rows === 0) {
    die("Product not found.");
}

$product = $result->fetch_assoc();

$stmt->close();


/* =========================================
   CHECK CURRENT USER
   ========================================= */

$current_user_id = $_SESSION["user_id"] ?? null;
$current_user_role = "";


/* If a user is logged in, get their role */

if ($current_user_id !== null) {

    $user_stmt = $conn->prepare(
        "SELECT role
         FROM users
         WHERE id = ?"
    );

    $user_stmt->bind_param("i", $current_user_id);
    $user_stmt->execute();

    $user_result = $user_stmt->get_result();

    if ($user_result->num_rows > 0) {

        $current_user = $user_result->fetch_assoc();

        $current_user_role = $current_user["role"];
    }

    $user_stmt->close();
}


/* =========================================
   CHECK PERMISSIONS
   ========================================= */

$is_admin = ($current_user_role === "admin");

$is_owner = (
    $current_user_id !== null &&
    (int) $current_user_id === (int) $product["seller_id"]
);

?>

<?php include "includes/header.php"; ?>

<main class="product-details-page">

    <div class="container">

        <!-- BACK LINK -->

        <a href="products.php" class="back-link">
            ← Back to Marketplace
        </a>


        <div class="product-details">


            <!-- =========================================
                 PRODUCT IMAGE
            ========================================== -->

            <div class="product-details-image">

                <?php if (!empty($product["image"])): ?>

                    <img
                        src="images/products/<?php echo htmlspecialchars($product["image"]); ?>"
                        alt="<?php echo htmlspecialchars($product["name"]); ?>"
                    >

                <?php else: ?>

                    <div class="placeholder-image">
                        🛍️
                    </div>

                <?php endif; ?>

            </div>


            <!-- =========================================
                 PRODUCT INFORMATION
            ========================================== -->

            <div class="product-details-info">


                <!-- CATEGORY -->

                <?php if (!empty($product["category"])): ?>

                    <span class="product-category">
                        <?php echo htmlspecialchars($product["category"]); ?>
                    </span>

                <?php endif; ?>


                <!-- PRODUCT NAME -->

                <h1>
                    <?php echo htmlspecialchars($product["name"]); ?>
                </h1>


                <!-- PRICE -->

                <div class="product-price">

                    <?php echo number_format($product["price"], 0); ?> XAF

                </div>


                <!-- SELLER -->

                <div class="product-seller">

                    <strong>Seller:</strong>

                    <?php if (!empty($product["seller_name"])): ?>

                        <?php echo htmlspecialchars($product["seller_name"]); ?>

                    <?php else: ?>

                        Seller information unavailable

                    <?php endif; ?>

                </div>


                <!-- CONDITION -->

                <p class="product-condition">

                    Condition:

                    <strong>
                        <?php echo htmlspecialchars($product["condition_status"]); ?>
                    </strong>

                </p>


                <!-- DESCRIPTION -->

                <div class="product-description">

                    <h2>Description</h2>

                    <p>

                        <?php

                        echo nl2br(
                            htmlspecialchars($product["description"])
                        );

                        ?>

                    </p>

                </div>


                <!-- =========================================
                     PRODUCT ACTIONS
                ========================================== -->

                <div class="product-actions">


                    <?php if ($is_admin): ?>


                        <!-- ADMIN ACTIONS -->

                        <a
                            href="edit-product.php?id=<?php echo $product_id; ?>"
                            class="edit-product-btn"
                        >
                            Edit Product
                        </a>


                        <form
                            method="POST"
                            action="delete-product.php"
                            onsubmit="return confirm(
                                'Are you sure you want to delete this product?'
                            );"
                            style="display: inline;"
                        >

                            <input
                                type="hidden"
                                name="product_id"
                                value="<?php echo $product_id; ?>"
                            >

                            <button
                                type="submit"
                                name="delete_product"
                                class="delete-product-btn"
                            >
                                Delete Product
                            </button>

                        </form>


                        <a
                            href="contact-seller.php?id=<?php echo $product_id; ?>"
                            class="contact-seller-btn"
                        >
                            Contact Seller
                        </a>


                    <?php elseif ($is_owner): ?>


                        <!-- PRODUCT OWNER ACTIONS -->

                        <a
                            href="edit-product.php?id=<?php echo $product_id; ?>"
                            class="edit-product-btn"
                        >
                            Edit Product
                        </a>


                        <form
                            method="POST"
                            action="delete-product.php"
                            onsubmit="return confirm(
                                'Are you sure you want to delete this product?'
                            );"
                            style="display: inline;"
                        >

                            <input
                                type="hidden"
                                name="product_id"
                                value="<?php echo $product_id; ?>"
                            >

                            <button
                                type="submit"
                                name="delete_product"
                                class="delete-product-btn"
                            >
                                Delete Product
                            </button>

                        </form>


                    <?php else: ?>


                        <!-- OTHER USERS / VISITORS -->

                        <a
                            href="contact-seller.php?id=<?php echo $product_id; ?>"
                            class="contact-seller-btn"
                        >
                            Contact Seller
                        </a>


                    <?php endif; ?>


                </div>

            </div>

        </div>

    </div>

</main>

<?php include "includes/footer.php"; ?>