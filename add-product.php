<?php

require_once "config/database.php";
require_once "includes/auth.php";

// Get categories from database
$sql = "SELECT id, name
        FROM categories
        ORDER BY name ASC";

$category_result = $conn->query($sql);

$page_css = "add-product.css";

$seller_id = $_SESSION["user_id"];

$message = "";
$message_type = "";

// Check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Get form data
    $name = trim($_POST["name"]);
    $description = trim($_POST["description"]);
    $price = trim($_POST["price"]);
    $category = trim($_POST["category"]);
    $condition_status = trim($_POST["condition_status"]);

    // Image information
    $image_name = "";

    // Check that all required fields are filled
    if (
        empty($name) ||
        empty($description) ||
        empty($price) ||
        empty($category) ||
        empty($condition_status)
    ) {

        $message = "Please fill in all required fields.";
        $message_type = "error";

    } elseif (!is_numeric($price) || $price < 0) {

        $message = "Please enter a valid price.";
        $message_type = "error";

    } elseif (!isset($_FILES["image"]) || $_FILES["image"]["error"] !== 0) {

        $message = "Please select a product image.";
        $message_type = "error";

    } else {

        // Allowed image types
        $allowed_types = [
            "image/jpeg",
            "image/png",
            "image/webp"
        ];

        // Check image type
        if (!in_array($_FILES["image"]["type"], $allowed_types)) {

            $message = "Only JPG, PNG and WebP images are allowed.";
            $message_type = "error";

        } else {

            // Create a unique image name
            $image_name =
                time() . "_" .
                basename($_FILES["image"]["name"]);

            // Image destination
            $image_destination =
                "images/products/" . $image_name;

            // Move uploaded image
            if (move_uploaded_file(
                $_FILES["image"]["tmp_name"],
                $image_destination
            )) {

                // Insert product into database
                $sql = "INSERT INTO products
                        (seller_id, name, description, price, category, condition_status, image)
                        VALUES (?, ?, ?, ?, ?, ?, ?)";

                $stmt = $conn->prepare($sql);

                $stmt->bind_param(
                    "issdsss",
                    $seller_id,
                    $name,
                    $description,
                    $price,
                    $category,
                    $condition_status,
                    $image_name
                );

                if ($stmt->execute()) {

                    $message = "Product added successfully!";
                    $message_type = "success";

                } else {

                    // Remove uploaded image if database insert fails
                    unlink($image_destination);

                    $message = "Could not save the product.";
                    $message_type = "error";
                }

                $stmt->close();

            } else {

                $message = "Could not upload the image.";
                $message_type = "error";
            }
        }
    }
}
?>

<?php include "includes/header.php"; ?>

<main class="add-product-page">

    <div class="container">

        <div class="add-product-container">

            <div class="add-product-heading">

                <h1>Sell Something</h1>

                <p>
                    Create a listing and connect with students on your campus.
                </p>

            </div>


            <!-- Success/Error Message -->

            <?php if ($message !== ""): ?>

                <div class="form-message <?php echo $message_type; ?>">
                    <?php echo htmlspecialchars($message); ?>
                </div>

            <?php endif; ?>


            <!-- Product Form -->

            <form
                action="add-product.php"
                method="POST"
                enctype="multipart/form-data"
                class="add-product-form"
            >

                <!-- Product Image -->

                <div class="form-group">

                    <label for="image">
                        Product Image *
                    </label>

                    <input
                        type="file"
                        id="image"
                        name="image"
                        accept=".jpg,.jpeg,.png,.webp"
                        required
                    >

                    <small>
                        JPG, PNG or WebP. Choose a clear image of your product.
                    </small>

                </div>


                <!-- Product Name -->

                <div class="form-group">

                    <label for="name">
                        Product Name *
                    </label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        placeholder="e.g. HP Laptop"
                        required
                    >

                </div>


                <!-- Description -->

                <div class="form-group">

                    <label for="description">
                        Description *
                    </label>

                    <textarea
                        id="description"
                        name="description"
                        rows="5"
                        placeholder="Describe your product..."
                        required
                    ></textarea>

                </div>


                <!-- Price -->

                <div class="form-group">

                    <label for="price">
                        Price (XAF) 
                    </label>

                    <input
                        type="number"
                        id="price"
                        name="price"
                        step="0.01"
                        min="0"
                        placeholder="e.g. 50"
                        required
                    >

                </div>


                <!-- Category -->

                <div class="form-group">

                    <label for="category">
                        Category
                    </label>

                   <select name="category" required>

    <option value="">Select Category</option>

    <?php if ($category_result->num_rows > 0): ?>

        <?php while ($category = $category_result->fetch_assoc()): ?>

            <option value="<?php echo htmlspecialchars($category["name"]); ?>">
                <?php echo htmlspecialchars($category["name"]); ?>
            </option>

        <?php endwhile; ?>

    <?php endif; ?>

</select>

                </div>


                <!-- Condition -->

                <div class="form-group">

                    <label for="condition_status">
                        Condition 
                    </label>

                    <select
                        id="condition_status"
                        name="condition_status"
                        required
                    >

                        <option value="">
                            Select condition
                        </option>

                        <option value="New">
                            New
                        </option>

                        <option value="Like New">
                            Like New
                        </option>

                        <option value="Good">
                            Good
                        </option>

                        <option value="Fair">
                            Fair
                        </option>

                        <option value="Professional">
                            Professional
                        </option>

                    </select>

                </div>


                <!-- Submit -->

                <button
                    type="submit"
                    class="submit-product-btn"
                >
                    Add Product
                </button>

            </form>

        </div>

    </div>

</main>

<?php include "includes/footer.php"; ?>