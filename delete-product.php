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
// CHECK DELETE REQUEST
// =========================================

if (
    $_SERVER["REQUEST_METHOD"] !== "POST" ||
    !isset($_POST["delete_product"])
) {
    die("Invalid delete request.");
}

// =========================================
// CHECK PRODUCT ID
// =========================================

if (
    !isset($_POST["product_id"]) ||
    !is_numeric($_POST["product_id"])
) {
    die("Invalid product ID.");
}

$product_id = (int) $_POST["product_id"];

// =========================================
// GET PRODUCT
// =========================================

// Admins can delete any product.
// Normal users can only delete products
// that they own.

if ($is_admin) {

    $sql = "SELECT image
            FROM products
            WHERE id = ?";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "i",
        $product_id
    );

} else {

    $sql = "SELECT image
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

// =========================================
// CHECK PRODUCT EXISTS / PERMISSION
// =========================================

if ($result->num_rows === 0) {

    $stmt->close();

    die("You do not have permission to delete this product.");
}

$product = $result->fetch_assoc();

$stmt->close();

// =========================================
// DELETE PRODUCT FROM DATABASE
// =========================================

if ($is_admin) {

    $sql = "DELETE FROM products
            WHERE id = ?";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "i",
        $product_id
    );

} else {

    $sql = "DELETE FROM products
            WHERE id = ?
            AND seller_id = ?";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "ii",
        $product_id,
        $user_id
    );
}

// =========================================
// EXECUTE DELETE
// =========================================

if ($stmt->execute()) {

    $stmt->close();

    // =========================================
    // DELETE PRODUCT IMAGE
    // =========================================

    if (!empty($product["image"])) {

        $image_path =
            "images/products/" .
            $product["image"];

        if (file_exists($image_path)) {
            unlink($image_path);
        }
    }

    // =========================================
    // GO BACK TO MARKETPLACE
    // =========================================

    header("Location: products.php");
    exit;

} else {

    $stmt->close();

    die("Could not delete the product.");
}

?>