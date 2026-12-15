<?php

require_once "config/database.php";
require_once "includes/auth.php";

$page_css = "conversation.css";

$user_id = $_SESSION["user_id"];

if (!isset($_GET["product_id"]) || !is_numeric($_GET["product_id"])) {
    die("Invalid product ID.");
}

$product_id = (int) $_GET["product_id"];

/*
    Get the product
*/
$sql = "SELECT products.id,
               products.name,
               products.seller_id
        FROM products
        WHERE products.id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $product_id);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    die("Product not found.");
}

$product = $result->fetch_assoc();

$stmt->close();

/*
    Mark messages received by the logged-in user
    for this product as read.
*/

$sql = "UPDATE messages
        SET is_read = 1
        WHERE product_id = ?
        AND receiver_id = ?";

$stmt = $conn->prepare($sql);

$stmt->bind_param(
    "ii",
    $product_id,
    $user_id
);

$stmt->execute();

$stmt->close();


/*
    Get messages involving the logged-in user
    for this product
*/
$sql = "SELECT messages.*,
               sender.full_name AS sender_name,
               receiver.full_name AS receiver_name
        FROM messages
        JOIN users AS sender
            ON messages.sender_id = sender.id
        JOIN users AS receiver
            ON messages.receiver_id = receiver.id
        WHERE messages.product_id = ?
        AND (
            messages.sender_id = ?
            OR messages.receiver_id = ?
        )
        ORDER BY messages.created_at ASC";

$stmt = $conn->prepare($sql);

$stmt->bind_param(
    "iii",
    $product_id,
    $user_id,
    $user_id
);

$stmt->execute();

$messages = $stmt->get_result();

$stmt->close();
$receiver_id = null;

if ($messages->num_rows > 0) {

    $messages_array = $messages->fetch_all(MYSQLI_ASSOC);

    $first_message = $messages_array[0];

    if ($first_message["sender_id"] == $user_id) {
        $receiver_id = $first_message["receiver_id"];
    } else {
        $receiver_id = $first_message["sender_id"];
    }

} else {

    $messages_array = [];

}

?>

<?php include "includes/header.php"; ?>

<main class="conversation-page">

    <div class="container">

        <div class="conversation-container">

            <div class="conversation-header">

                <a
                    href="messages.php"
                    class="back-messages-link"
                >
                    ← Back to Messages
                </a>

                <h1>
                    <?php echo htmlspecialchars($product["name"]); ?>
                </h1>

                <p>Conversation about this product</p>

            </div>


            <div class="conversation-messages">

                <?php if ($messages->num_rows > 0): ?>

                    <?php foreach ($messages_array as $message): ?>

                        <?php
                        $is_mine = ($message["sender_id"] == $user_id);
                        ?>

                        <div
                            class="message-bubble
                            <?php echo $is_mine ? 'my-message' : 'other-message'; ?>"
                        >

                            <div class="message-sender">

                                <?php
                                echo htmlspecialchars(
                                    $is_mine
                                    ? "You"
                                    : $message["sender_name"]
                                );
                                ?>

                            </div>

                            <div class="message-text">

                                <?php
                                echo nl2br(
                                    htmlspecialchars($message["message"])
                                );
                                ?>

                            </div>

                            <div class="message-time">

                                <?php
                                echo date(
                                    "M j, Y g:i A",
                                    strtotime($message["created_at"])
                                );
                                ?>

                            </div>

                        </div>

                    <?php endforeach; ?>

                <?php else: ?>

                    <div class="no-messages">

                        <p>No messages yet.</p>

                    </div>

                <?php endif; ?>

            </div>


            <form
    action="reply.php"
    method="POST"
    class="reply-form"
>

    <input
        type="hidden"
        name="product_id"
        value="<?php echo $product_id; ?>"
    >

    <input
        type="hidden"
        name="receiver_id"
        value="<?php echo $receiver_id; ?>"
    >

    <div class="form-group">

        <label for="message">
            Reply
        </label>

        <textarea
            name="message"
            id="message"
            rows="4"
            placeholder="Type your message..."
            required
        ></textarea>

    </div>

    <button
        type="submit"
        class="send-reply-btn"
    >
        Send Reply
    </button>

</form>

            

        </div>

    </div>

</main>

<?php include "includes/footer.php"; ?>