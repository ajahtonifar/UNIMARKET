<?php

require_once "config/database.php";

/* =========================================
   GET CATEGORIES
   ========================================= */

$sql_categories = "SELECT id, name
                   FROM categories
                   ORDER BY name ASC";

$category_result = $conn->query($sql_categories);


/* =========================================
   GET SEARCH AND CATEGORY VALUES
   ========================================= */

$search = isset($_GET["search"])
    ? trim($_GET["search"])
    : "";

$category = isset($_GET["category"])
    ? trim($_GET["category"])
    : "";


/* =========================================
   START PRODUCT QUERY
   ========================================= */

$sql = "SELECT *
        FROM products
        WHERE 1=1";

$params = [];
$types = "";


/* =========================================
   SEARCH FILTER
   ========================================= */

if ($search !== "") {

    $sql .= " AND (
        name LIKE ?
        OR description LIKE ?
    )";

    $search_value = "%" . $search . "%";

    $params[] = $search_value;
    $params[] = $search_value;

    $types .= "ss";
}


/* =========================================
   CATEGORY FILTER
   ========================================= */

if ($category !== "") {

    $sql .= " AND category = ?";

    $params[] = $category;

    $types .= "s";
}


/* =========================================
   NEWEST PRODUCTS FIRST
   ========================================= */

$sql .= " ORDER BY created_at DESC";


/* =========================================
   PREPARE PRODUCT QUERY
   ========================================= */

$stmt = $conn->prepare($sql);

if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();

$result = $stmt->get_result();

?>

<?php include "includes/header.php"; ?>

<main class="products-page">

    <div class="container">

        <!-- PAGE HEADER -->

        <div class="products-header">

            <div>

                <h1>Marketplace</h1>

                        <!--find products-->
                <p>
                    Find products and services from students on your campus.
                </p><br>

            </div>

            <a href="add-product.php" class="sell-btn">
                + Sell Something
            </a>

        </div>


        <!-- SEARCH -->

        <form
            method="GET"
            action="products.php"
            class="marketplace-search"
        >

            <input
                type="text"
                name="search"
                placeholder="Search products..."
                value="<?php echo htmlspecialchars($search); ?>"
            >

            <button type="submit">
                Search
            </button>

        </form>


        <div class="marketplace-content">

            <!-- CATEGORY SIDEBAR -->

            <aside class="category-sidebar">

                <h3>Categories</h3>

                <a href="products.php">
                    All Products
                </a>

                <?php if ($category_result && $category_result->num_rows > 0): ?>

                    <?php while ($cat = $category_result->fetch_assoc()): ?>

                        <a
                            href="products.php?category=<?php echo urlencode($cat["name"]); ?>"
                        >
                            <?php echo htmlspecialchars($cat["name"]); ?>
                        </a>

                    <?php endwhile; ?>

                <?php else: ?>

                    <p>No categories available.</p>

                <?php endif; ?>

            </aside>


            <!-- PRODUCTS -->

            <section class="products-section">

                <div class="products-grid">

                    <?php if ($result && $result->num_rows > 0): ?>

                        <?php while ($product = $result->fetch_assoc()): ?>

                            <div class="product-card">

                                <!-- PRODUCT IMAGE -->

                                <div class="product-image">

                                    <?php if (!empty($product["image"])): ?>

                                        <img
                                            src="images/products/<?php echo htmlspecialchars($product["image"]); ?>"
                                            alt="<?php echo htmlspecialchars($product["name"]); ?>"
                                        >

                                    <?php else: ?>

                                        <img
                                            src="images/hero.jpg"
                                            alt="No product image"
                                        >

                                    <?php endif; ?>

                                </div>


                                <!-- PRODUCT INFORMATION -->

                                <div class="product-info">

                                    <span class="product-category">

                                        <?php echo htmlspecialchars(
                                            $product["category"]
                                        ); ?>

                                    </span>


                                    <h3>

                                        <?php echo htmlspecialchars(
                                            $product["name"]
                                        ); ?>

                                    </h3>


                                    <p class="product-description">

                                        <?php echo htmlspecialchars(
                                            $product["description"]
                                        ); ?>

                                    </p>


                                    <div class="product-bottom">

                                        <strong class="product-price">

                                            <?php echo number_format(
                                                $product["price"],
                                                2
                                            ); ?>

                                            XAF

                                        </strong>


                                        <a
                                            href="product.php?id=<?php echo (int) $product["id"]; ?>"
                                            class="view-product-btn"
                                        >
                                            View
                                        </a>

                                    </div>

                                </div>

                            </div>

                        <?php endwhile; ?>

                    <?php else: ?>

                        <div class="no-products">

                            <h2>No products found</h2>

                            <p>
                                Try another search or category.
                            </p>

                        </div>

                    <?php endif; ?>

                </div>

            </section>

        </div>

    </div>

</main>

<?php include "includes/footer.php"; ?>