<?php

require_once "config/database.php";
require_once "includes/auth.php";

$user_id = $_SESSION["user_id"];

if (
    !isset($_POST["product_id"]) ||
    !is_numeric($_POST["product_id"]) ||
    !isset($_POST["receiver_id"]) ||
    !is_numeric($_POST["receiver_id"])
) {
    die("Invalid message information.");
}

$product_id = (int) $_POST["product_id"];
$receiver_id = (int) $_POST["receiver_id"];
$message_text = trim($_POST["message"]);

/*
    Make sure the message is not empty.
*/
if (empty($message_text)) {
    header("Location: conversation.php?product_id=" . $product_id);
    exit;
}

/*
    Make sure the receiver exists.
*/
$sql = "SELECT id FROM users WHERE id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $receiver_id);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    die("Receiver not found.");
}

$stmt->close();

/*
    Prevent users from sending messages to themselves.
*/
if ($user_id == $receiver_id) {
    die("You cannot send a message to yourself.");
}

/*
    Insert the reply.
*/
$sql = "INSERT INTO messages
        (sender_id, receiver_id, product_id, message)
        VALUES (?, ?, ?, ?)";

$stmt = $conn->prepare($sql);

$stmt->bind_param(
    "iiis",
    $user_id,
    $receiver_id,
    $product_id,
    $message_text
);

if ($stmt->execute()) {

    $stmt->close();

    header(
        "Location: conversation.php?product_id=" . $product_id
    );

    exit;

} else {

    $stmt->close();

    die("Could not send reply.");
}

?>