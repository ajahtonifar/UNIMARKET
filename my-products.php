<?php

require_once "config/database.php";
require_once "includes/auth.php";

$page_css = "products.css";

$user_id = $_SESSION["user_id"];

// Get products belonging to the logged-in user
$sql = "SELECT * FROM products
        WHERE seller_id = ?
        ORDER BY created_at DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();

$result = $stmt->get_result();

?>

<?php include "includes/header.php"; ?>

<main class="products-page">

    <div class="container">

        <div class="products-header">

            <div>
                <h1>My Products</h1>

                <p>
                    Manage the products you have listed on Uni Market.
                </p>
            </div>

            <a href="add-product.php" class="sell-product-btn">
                + Sell Something
            </a>

        </div>


        <?php if ($result->num_rows > 0): ?>

            <div class="products-grid">

                <?php while ($product = $result->fetch_assoc()): ?>

                    <div class="product-card">

                        <div class="product-image">

                            <?php if (!empty($product["image"])): ?>

                                <img
                                    src="images/products/<?php echo htmlspecialchars($product["image"]); ?>"
                                    alt="<?php echo htmlspecialchars($product["name"]); ?>"
                                >

                            <?php else: ?>

                                <img
                                    src="images/hero.jpg"
                                    alt="Product image"
                                >

                            <?php endif; ?>

                        </div>


                        <div class="product-card-content">

                            <span class="product-category">
                                <?php echo htmlspecialchars($product["category"]); ?>
                            </span>

                            <h3>
                                <?php echo htmlspecialchars($product["name"]); ?>
                            </h3>

                            <p class="product-price">
                                <?php echo number_format($product["price"], 2); ?> XAF
                            </p>

                            <p class="product-condition">
                                <?php echo htmlspecialchars($product["condition_status"]); ?>
                            </p>


                            <div class="product-card-actions">

                                <a
                                    href="product.php?id=<?php echo $product["id"]; ?>"
                                    class="view-product-btn"
                                >
                                    View
                                </a>

                                <a
                                    href="edit-product.php?id=<?php echo $product["id"]; ?>"
                                    class="edit-product-btn"
                                >
                                    Edit
                                </a>

                                <a
                                    href="delete-product.php?id=<?php echo $product["id"]; ?>"
                                    class="delete-product-btn"
                                    onclick="return confirm('Are you sure you want to delete this product?');"
                                >
                                    Delete
                                </a>

                            </div>

                        </div>

                    </div>

                <?php endwhile; ?>

            </div>

        <?php else: ?>

            <div class="no-products">

                <h2>You haven't listed any products yet.</h2>

                <p>
                    Start selling to students on your campus.
                </p>

                <a href="add-product.php" class="sell-product-btn">
                    Add Your First Product
                </a>

            </div>

        <?php endif; ?>

    </div>

</main>

<?php

$stmt->close();

include "includes/footer.php";

?>