<?php

require_once "admin-auth.php";

// =========================================
// CHECK REQUEST METHOD
// =========================================

if ($_SERVER["REQUEST_METHOD"] !== "POST") {

    die("Invalid verification request.");

}

// =========================================
// CHECK VERIFICATION ID
// =========================================

if (
    !isset($_POST["verification_id"]) ||
    !is_numeric($_POST["verification_id"])
) {

    die("Invalid verification ID.");

}

$verification_id = (int) $_POST["verification_id"];

// =========================================
// CHECK ACTION
// =========================================

if (!isset($_POST["action"])) {

    die("Invalid action.");

}

$action = $_POST["action"];

// =========================================
// DETERMINE NEW VERIFICATION STATUS
// =========================================

if ($action === "approve") {

    $status = "verified";

} elseif ($action === "reject") {

    $status = "rejected";

} else {

    die("Invalid action.");

}

// =========================================
// UPDATE VERIFICATION STATUS
// =========================================

$sql = "UPDATE student_verifications
        SET verification_status = ?
        WHERE id = ?";

$stmt = $conn->prepare($sql);

$stmt->bind_param(
    "si",
    $status,
    $verification_id
);

// =========================================
// EXECUTE UPDATE
// =========================================

if ($stmt->execute()) {

    $stmt->close();

    header("Location: verifications.php");
    exit;

}

$stmt->close();

die("Could not update verification status.");

?>