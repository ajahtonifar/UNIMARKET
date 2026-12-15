<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION["user_id"])) {
    header("Location: ../login.php");
    exit;
}

require_once __DIR__ . "/../config/database.php";

$user_id = $_SESSION["user_id"];

$sql = "SELECT role
        FROM users
        WHERE id = ?";

$stmt = $conn->prepare($sql);

$stmt->bind_param(
    "i",
    $user_id
);

$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    header("Location: ../index.php");
    exit;
}

$user = $result->fetch_assoc();

$stmt->close();


/*
    Only administrators can continue
*/

if ($user["role"] !== "admin") {
    header("Location: ../index.php");
    exit;
}

?>