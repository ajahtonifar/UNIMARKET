<?php

require_once "admin-auth.php";

$page_css = "admin.css";

/* Get all products with seller information */

$sql = "SELECT products.id,
               products.name,
               products.price,
               products.category,
               products.condition_status,
               products.image,
               products.created_at,
               users.full_name AS seller_name
        FROM products
        LEFT JOIN users
            ON products.seller_id = users.id
        ORDER BY products.created_at DESC";

$result = $conn->query($sql);

?>

<?php include "../includes/header.php"; ?>

<main class="admin-page">

    <div class="container">

        <div class="admin-header">
            <h1>Manage Products</h1>
            <p>View products listed on Uni Market.</p>
        </div>

        <?php if ($result->num_rows > 0): ?>

            <div class="verification-table-container">

                <table class="verification-table">

                    <thead>

                        <tr>
                            <th>Image</th>
                            <th>Product</th>
                            <th>Seller</th>
                            <th>Price</th>
                            <th>Category</th>
                            <th>Condition</th>
                            <th>Listed</th>
                            <th>Action</th>
                        </tr>

                    </thead>

                    <tbody>

                        <?php while ($product = $result->fetch_assoc()): ?>

                            <tr>

                                <td>

                                    <?php if (!empty($product["image"])): ?>

                                        <img
                                            src="../images/products/<?php echo htmlspecialchars($product["image"]); ?>"
                                            alt="<?php echo htmlspecialchars($product["name"]); ?>"
                                            style="width: 60px; height: 60px; object-fit: cover; border-radius: 8px;"
                                        >

                                    <?php else: ?>

                                        No image

                                    <?php endif; ?>

                                </td>

                                <td>
                                    <?php echo htmlspecialchars($product["name"]); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($product["seller_name"] ?? "Unknown"); ?>
                                </td>

                                <td>
                                    <?php echo number_format($product["price"], 2); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($product["category"]); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($product["condition_status"]); ?>
                                </td>

                                <td>
                                    <?php echo date("M j, Y", strtotime($product["created_at"])); ?>
                                </td>

                                <td>
    <a
        href="delete-product.php?id=<?php echo $product["id"]; ?>"
        class="reject-btn"
        onclick="return confirm('Are you sure you want to delete this product?');"
    >
        Delete
    </a>
</td>

                            </tr>

                        <?php endwhile; ?>

                    </tbody>

                </table>

            </div>

        <?php else: ?>

            <div class="no-verifications">

                <h2>No Products Found</h2>

                <p>There are currently no products listed on Uni Market.</p>

            </div>

        <?php endif; ?>

    </div>

</main>

<?php include "../includes/footer.php"; ?>