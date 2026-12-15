<?php

require_once "config/database.php";

/* Get categories */

$sql = "SELECT id, name, description
        FROM categories
        ORDER BY name ASC";

$category_result = $conn->query($sql);


/* Get latest products */

$sql = "SELECT products.id,
               products.name,
               products.description,
               products.price,
               products.category,
               products.image,
               users.full_name AS seller_name
        FROM products
        LEFT JOIN users
            ON products.seller_id = users.id
        ORDER BY products.created_at DESC
        LIMIT 4";

$product_result = $conn->query($sql);

?>

<?php include "includes/header.php"; ?>
 
<body>

     <!--nav bar gors here--->



<!--Hero Section--->

      <main>

          <section class="hero">
            <div class="container hero-content">
                <div class="hero-text">
                    <span class="hero-label">
                       🎓 UNIVERSITY MARKETPLACE
</span>  
        
               <h1>
                        Your Campus
                        <span>Your Marketplace </span>
                    </h1>

                    <p>
                        Buy and sell products and services within your
                        university community. Find what you need and
                        connect with other students.
                    </p>

                    <div class="hero-buttons">
                        <a href="products.php" class="primary-btn">
                            Explore Marketplace →
                        </a>

                        <a href="add-product.php" class="secondary-btn">
                            Sell an Item
                        </a>
                    </div>

                </div>

            </div>

        </section>


        <!--  SEARCH  -->
        <section class="search-section">

            <div class="container">

                <form class="search-box" action="products.php" method="GET">

                    <span class="search-icon">🔍</span>

                    <input
                        type="text"
                        name="search"
                        placeholder="Search products, categories, or keywords..."
                    >

                    <button type="submit">
                        Search
                    </button>

                </form>

            </div>

        </section>


        <!--  CATEGORIES  -->
          
        <section class="categories-section">

    <div class="container">

        <div class="section-heading">

            <div>
                <span class="small-title">EXPLORE</span>
                <h2>Popular Categories</h2>
            </div>

            <a href="products.php">
                View All →
            </a>

        </div>


        <div class="categories-grid">

            <?php if ($category_result->num_rows > 0): ?>

                <?php while ($category = $category_result->fetch_assoc()): ?>

                    <a
                        href="products.php?category=<?php echo urlencode($category["name"]); ?>"
                        class="category-card"
                    >

                        <div class="category-icon other">
                            🛍️
                        </div>

                        <h3>
                            <?php echo htmlspecialchars($category["name"]); ?>
                        </h3>

                        <p>
                            <?php echo htmlspecialchars(
                                $category["description"] ?? "Explore products in this category"
                            ); ?>
                        </p>

                    </a>

                <?php endwhile; ?>

            <?php else: ?>

                <p>No categories available.</p>

            <?php endif; ?>

        </div>

    </div>

</section>


        <!--  FEATURED PRODUCTS  -->

       <section class="products-section">

    <div class="container">

        <div class="section-heading">

            <div>
                <span class="small-title">MARKETPLACE</span>
                <h2>Featured Products</h2>
            </div>

            <a href="products.php">
                View All →
            </a>

        </div>


        <div class="products-grid">

            <?php if ($product_result->num_rows > 0): ?>

                <?php while ($product = $product_result->fetch_assoc()): ?>

                    <article class="product-card">

                        <div class="product-image">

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


                        <div class="product-info">

                            <span class="product-category">
                                <?php echo htmlspecialchars($product["category"]); ?>
                            </span>


                            <h3>
                                <?php echo htmlspecialchars($product["name"]); ?>
                            </h3>


                            <p class="product-description">

                                <?php
                                $description = $product["description"];

                                if (strlen($description) > 80) {
                                    $description = substr($description, 0, 80) . "...";
                                }

                                echo htmlspecialchars($description);
                                ?>

                            </p>


                            <div class="product-bottom">

                                <strong>
                                    <?php echo number_format($product["price"], 0); ?> XAF
                                </strong>

                                <span>
                                    📍 Campus
                                </span>

                            </div>


                            <a
                                href="product.php?id=<?php echo $product["id"]; ?>"
                                class="view-product"
                            >
                                View Details
                            </a>

                        </div>

                    </article>

                <?php endwhile; ?>

            <?php else: ?>

                <p>No products available yet.</p>

            <?php endif; ?>

        </div>

    </div>

</section>

        <!-- CALL TO ACTION  -->
        <section class="cta-section">

            <div class="container cta-content">

                <div>
                    <span class="small-title">SELL ON UNI MARKET</span>

                    <h2>
                        Have something to sell?
                    </h2>

                    <p>
                        Turn your unused items into extra money
                        while helping another student find what they need.
                    </p>
                </div>

                <a href="add-product.php" class="primary-btn">
                    Start Selling →
                </a>

            </div>

        </section>

    </main>


    <!--FOOTER -->
  
<?php include 'includes/footer.php'; ?>

    <script src="js/script.js"></script>

</body>
</html>