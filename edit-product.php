<?php

require_once "config/database.php";
require_once "includes/auth.php";

// =========================================
// START SESSION
// =========================================

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// =========================================
// CURRENT USER
// =========================================

$user_id = (int) $_SESSION["user_id"];

// Get current user's role
$sql = "SELECT role
        FROM users
        WHERE id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("User account not found.");
}

$user = $result->fetch_assoc();
$user_role = $user["role"];

$stmt->close();

// Check if current user is admin
$is_admin = ($user_role === "admin");

// =========================================
// GET CATEGORIES FROM DATABASE
// =========================================

$sql = "SELECT id, name
        FROM categories
        ORDER BY name ASC";

$category_result = $conn->query($sql);

$page_css = "add-product.css";

// =========================================
// GET PRODUCT ID
// =========================================

if (!isset($_GET["id"]) || !is_numeric($_GET["id"])) {
    die("Invalid product ID.");
}

$product_id = (int) $_GET["id"];

// =========================================
// GET EXISTING PRODUCT
// =========================================
//
// Admins can edit any product.
// Normal users can only edit products
// that they own.
//

if ($is_admin) {

    $sql = "SELECT *
            FROM products
            WHERE id = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        "i",
        $product_id
    );

} else {

    $sql = "SELECT *
            FROM products
            WHERE id = ?
            AND seller_id = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        "ii",
        $product_id,
        $user_id
    );
}

$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("You do not have permission to edit this product.");
}

$product = $result->fetch_assoc();

$stmt->close();

// =========================================
// UPDATE PRODUCT
// =========================================

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["name"] ?? "");
    $description = trim($_POST["description"] ?? "");
    $price = trim($_POST["price"] ?? "");
    $category = trim($_POST["category"] ?? "");
    $condition_status = trim($_POST["condition_status"] ?? "");

    // =========================================
    // VALIDATE REQUIRED FIELDS
    // =========================================

    if (
        empty($name) ||
        empty($description) ||
        empty($price) ||
        empty($category) ||
        empty($condition_status)
    ) {
        die("Please fill in all required fields.");
    }

    // =========================================
    // VALIDATE PRICE
    // =========================================

    if (!is_numeric($price) || $price < 0) {
        die("Please enter a valid price.");
    }

    // =========================================
    // CHECK IF NEW IMAGE WAS UPLOADED
    // =========================================

    if (
        isset($_FILES["image"]) &&
        $_FILES["image"]["error"] === 0
    ) {

        $allowed_types = [
            "image/jpeg",
            "image/png",
            "image/webp"
        ];

        // =========================================
        // CHECK IMAGE TYPE
        // =========================================

        if (!in_array($_FILES["image"]["type"], $allowed_types)) {
            die("Only JPG, PNG and WebP images are allowed.");
        }

        // =========================================
        // CREATE NEW IMAGE NAME
        // =========================================

        $image_name =
            time() . "_" .
            basename($_FILES["image"]["name"]);

        $image_destination =
            "images/products/" . $image_name;

        // =========================================
        // UPLOAD NEW IMAGE
        // =========================================

        if (
            move_uploaded_file(
                $_FILES["image"]["tmp_name"],
                $image_destination
            )
        ) {

            // =========================================
            // DELETE OLD IMAGE
            // =========================================

            if (
                !empty($product["image"]) &&
                file_exists("images/products/" . $product["image"])
            ) {
                unlink(
                    "images/products/" . $product["image"]
                );
            }

            // =========================================
            // UPDATE PRODUCT WITH NEW IMAGE
            // =========================================

            if ($is_admin) {

                $sql = "UPDATE products
                        SET name = ?,
                            description = ?,
                            price = ?,
                            category = ?,
                            condition_status = ?,
                            image = ?
                        WHERE id = ?";

                $stmt = $conn->prepare($sql);

                $stmt->bind_param(
                    "ssdsssi",
                    $name,
                    $description,
                    $price,
                    $category,
                    $condition_status,
                    $image_name,
                    $product_id
                );

            } else {

                $sql = "UPDATE products
                        SET name = ?,
                            description = ?,
                            price = ?,
                            category = ?,
                            condition_status = ?,
                            image = ?
                        WHERE id = ?
                        AND seller_id = ?";

                $stmt = $conn->prepare($sql);

                $stmt->bind_param(
                    "ssdssssi",
                    $name,
                    $description,
                    $price,
                    $category,
                    $condition_status,
                    $image_name,
                    $product_id,
                    $user_id
                );
            }

        } else {

            die("Could not upload the new image.");
        }

    } else {

        // =========================================
        // UPDATE WITHOUT CHANGING IMAGE
        // =========================================

        if ($is_admin) {

            $sql = "UPDATE products
                    SET name = ?,
                        description = ?,
                        price = ?,
                        category = ?,
                        condition_status = ?
                    WHERE id = ?";

            $stmt = $conn->prepare($sql);

            $stmt->bind_param(
                "ssdssi",
                $name,
                $description,
                $price,
                $category,
                $condition_status,
                $product_id
            );

        } else {

            $sql = "UPDATE products
                    SET name = ?,
                        description = ?,
                        price = ?,
                        category = ?,
                        condition_status = ?
                    WHERE id = ?
                    AND seller_id = ?";

            $stmt = $conn->prepare($sql);

            $stmt->bind_param(
                "ssdssii",
                $name,
                $description,
                $price,
                $category,
                $condition_status,
                $product_id,
                $user_id
            );
        }
    }

    // =========================================
    // EXECUTE UPDATE
    // =========================================

    if ($stmt->execute()) {

        $stmt->close();

        // Send user back to product page
        header(
            "Location: product.php?id=" . $product_id
        );

        exit;

    } else {

        $stmt->close();

        die("Could not update the product.");
    }
}

?>

<?php include "includes/header.php"; ?>

<main class="add-product-page">

    <div class="container">

        <div class="add-product-container">

            <div class="add-product-heading">

                <h1>Edit Product</h1>

                <p>
                    Update your product information.
                </p>

            </div>

            <form
                action="edit-product.php?id=<?php echo $product_id; ?>"
                method="POST"
                enctype="multipart/form-data"
                class="add-product-form"
            >

                <!-- PRODUCT IMAGE -->

                <div class="form-group">

                    <label for="image">
                        Product Image
                    </label>

                    <?php if (!empty($product["image"])): ?>

                        <img
                            src="images/products/<?php echo htmlspecialchars($product["image"]); ?>"
                            alt="Current product image"
                            style="width: 150px; height: 150px; object-fit: cover; border-radius: 8px; margin-bottom: 10px;"
                        >

                    <?php endif; ?>

                    <input
                        type="file"
                        id="image"
                        name="image"
                        accept=".jpg,.jpeg,.png,.webp"
                    >

                    <small>
                        Leave empty if you want to keep the current image.
                    </small>

                </div>


                <!-- PRODUCT NAME -->

                <div class="form-group">

                    <label for="name">
                        Product Name *
                    </label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="<?php echo htmlspecialchars($product["name"]); ?>"
                        required
                    >

                </div>


                <!-- DESCRIPTION -->

                <div class="form-group">

                    <label for="description">
                        Description *
                    </label>

                    <textarea
                        id="description"
                        name="description"
                        rows="5"
                        required
                    ><?php echo htmlspecialchars($product["description"]); ?></textarea>

                </div>


                <!-- PRICE -->

                <div class="form-group">

                    <label for="price">
                        Price (XAF) *
                    </label>

                    <input
                        type="number"
                        id="price"
                        name="price"
                        step="0.01"
                        min="0"
                        value="<?php echo htmlspecialchars($product["price"]); ?>"
                        required
                    >

                </div>


                <!-- CATEGORY -->

                <div class="form-group">

                    <label for="category">
                        Category *
                    </label>

                    <select
                        id="category"
                        name="category"
                        required
                    >

                        <option value="">
                            Select Category
                        </option>

                        <?php if ($category_result->num_rows > 0): ?>

                            <?php while ($category = $category_result->fetch_assoc()): ?>

                                <option
                                    value="<?php echo htmlspecialchars($category["name"]); ?>"
                                    <?php
                                    if (
                                        $product["category"] ===
                                        $category["name"]
                                    ) {
                                        echo "selected";
                                    }
                                    ?>
                                >

                                    <?php echo htmlspecialchars($category["name"]); ?>

                                </option>

                            <?php endwhile; ?>

                        <?php endif; ?>

                    </select>

                </div>


                <!-- CONDITION -->

                <div class="form-group">

                    <label for="condition_status">
                        Condition *
                    </label>

                    <select
                        id="condition_status"
                        name="condition_status"
                        required
                    >

                        <option
                            value="New"
                            <?php
                            echo (
                                $product["condition_status"] === "New"
                            ) ? "selected" : "";
                            ?>
                        >
                            New
                        </option>

                        <option
                            value="Like New"
                            <?php
                            echo (
                                $product["condition_status"] === "Like New"
                            ) ? "selected" : "";
                            ?>
                        >
                            Like New
                        </option>

                        <option
                            value="Good"
                            <?php
                            echo (
                                $product["condition_status"] === "Good"
                            ) ? "selected" : "";
                            ?>
                        >
                            Good
                        </option>

                        <option
                            value="Fair"
                            <?php
                            echo (
                                $product["condition_status"] === "Fair"
                            ) ? "selected" : "";
                            ?>
                        >
                            Fair
                        </option>

                        <option
                            value="Professional"
                            <?php
                            echo (
                                $product["condition_status"] === "Professional"
                            ) ? "selected" : "";
                            ?>
                        >
                            Professional
                        </option>

                    </select>

                </div>


                <!-- BUTTONS -->

                <button
                    type="submit"
                    class="submit-product-btn"
                >
                    Update Product
                </button>

                <a
                    href="product.php?id=<?php echo $product_id; ?>"
                    style="display: block; text-align: center; margin-top: 10px;"
                >
                    Cancel
                </a>

            </form>

        </div>

    </div>

</main>

<?php include "includes/footer.php"; ?>