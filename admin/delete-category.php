<?php

require_once "admin-auth.php";


/* Check category ID */

if (!isset($_GET["id"]) || !is_numeric($_GET["id"])) {

    die("Invalid category ID.");

}

$category_id = (int) $_GET["id"];


/* Get category */

$sql = "SELECT name
        FROM categories
        WHERE id = ?";

$stmt = $conn->prepare($sql);

$stmt->bind_param(
    "i",
    $category_id
);

$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows !== 1) {

    $stmt->close();

    die("Category not found.");

}

$category = $result->fetch_assoc();

$stmt->close();


/* Check if products use this category */

$sql = "SELECT COUNT(*) AS product_count
        FROM products
        WHERE category = ?";

$stmt = $conn->prepare($sql);

$stmt->bind_param(
    "s",
    $category["name"]
);

$stmt->execute();

$result = $stmt->get_result();

$row = $result->fetch_assoc();

$stmt->close();


$product_count = (int) $row["product_count"];


/* Do not delete category if products use it */

if ($product_count > 0) {

    die(
        "Cannot delete this category because " .
        $product_count .
        " product(s) are using it. " .
        "Please change the products to another category first."
    );

}


/* Delete category */

$sql = "DELETE FROM categories
        WHERE id = ?";

$stmt = $conn->prepare($sql);

$stmt->bind_param(
    "i",
    $category_id
);

if ($stmt->execute()) {

    $stmt->close();

    header("Location: categories.php");

    exit;

}

$stmt->close();

die("Could not delete category.");

?>