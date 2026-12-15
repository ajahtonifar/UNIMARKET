<?php

require_once "admin-auth.php";

if (!isset($_GET["id"]) || !is_numeric($_GET["id"])) {
    die("Invalid product ID.");
}

$product_id = (int) $_GET["id"];

/* Get the product image before deleting the product */

$sql = "SELECT image
        FROM products
        WHERE id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $product_id);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    $stmt->close();
    die("Product not found.");
}

$product = $result->fetch_assoc();

$stmt->close();

/* Delete the product from the database */

$sql = "DELETE FROM products
        WHERE id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $product_id);

if ($stmt->execute()) {

    $stmt->close();

    /* Delete the uploaded image */

    if (!empty($product["image"])) {

        $image_path = "../images/products/" . $product["image"];

        if (file_exists($image_path)) {
            unlink($image_path);
        }
    }

    header("Location: products.php");
    exit;
}

$stmt->close();

die("Could not delete product.");

?>