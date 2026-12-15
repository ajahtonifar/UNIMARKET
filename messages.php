<?php

require_once "config/database.php";
require_once "includes/auth.php";

$page_css = "messages.css";

$user_id = $_SESSION["user_id"];

/*
    Get all messages involving the logged-in user.
*/
$sql = "SELECT messages.*,
               products.name AS product_name,
               sender.full_name AS sender_name,
               receiver.full_name AS receiver_name
        FROM messages

        JOIN products
            ON messages.product_id = products.id

        JOIN users AS sender
            ON messages.sender_id = sender.id

        JOIN users AS receiver
            ON messages.receiver_id = receiver.id

        WHERE messages.id IN (

            SELECT MAX(id)
            FROM messages
            WHERE sender_id = ?
               OR receiver_id = ?
            GROUP BY product_id,
                     LEAST(sender_id, receiver_id),
                     GREATEST(sender_id, receiver_id)

        )

        ORDER BY messages.created_at DESC";

$stmt = $conn->prepare($sql);

$stmt->bind_param(
    "ii",
    $user_id,
    $user_id
);

$stmt->execute();

$result = $stmt->get_result();

?>

<?php include "includes/header.php"; ?>

<main class="messages-page">

    <div class="container">

        <div class="messages-header">

            <h1>My Messages</h1>

            <p>
                View messages from buyers and sellers.
            </p>

        </div>


        <?php if ($result->num_rows > 0): ?>

            <div class="messages-list">

                <?php while ($message = $result->fetch_assoc()): ?>

                    <?php

                    if ($message["sender_id"] == $user_id) {
                        $other_person = $message["receiver_name"];
                    } else {
                        $other_person = $message["sender_name"];
                    }

                    ?>

                    <div class="message-card">

                        <div class="message-card-info">

                            <h3>
                                <?php
                                echo htmlspecialchars($other_person);
                                ?>
                            </h3>

                            <p class="message-product">

                                Product:
                                <strong>
                                    <?php
                                    echo htmlspecialchars(
                                        $message["product_name"]
                                    );
                                    ?>
                                </strong>

                            </p>

                            <p class="message-preview">

                                <?php
                                echo htmlspecialchars(
                                    $message["message"]
                                );
                                ?>

                            </p>

                            <span class="message-date">

                                <?php
                                echo date(
                                    "M j, Y g:i A",
                                    strtotime($message["created_at"])
                                );
                                ?>

                            </span>

                        </div>


                        <div class="message-card-action">

                            <a
                                href="conversation.php?product_id=<?php echo $message["product_id"]; ?>"
                                class="view-message-btn"
                            >
                                View Conversation
                            </a>

                        </div>

                    </div>

                <?php endwhile; ?>

            </div>

        <?php else: ?>

            <div class="no-messages">

                <h2>No Messages Yet</h2>

                <p>
                    When you contact a seller or someone contacts you,
                    your messages will appear here.
                </p>

                <a
                    href="products.php"
                    class="browse-products-btn"
                >
                    Browse Products
                </a>

            </div>

        <?php endif; ?>

    </div>

</main>

<?php include "includes/footer.php"; ?>