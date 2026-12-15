<?php

require_once "config/database.php";
require_once "includes/auth.php";

$page_css = "contact-seller.css";

$buyer_id = $_SESSION["user_id"];

// Check product ID
if (!isset($_GET["id"]) || !is_numeric($_GET["id"])) {
    die("Invalid product ID.");
}

$product_id = (int) $_GET["id"];

// Get product and seller
$sql = "SELECT products.id,
               products.name,
               products.seller_id,
               users.full_name AS seller_name
        FROM products
        LEFT JOIN users
        ON products.seller_id = users.id
        WHERE products.id = ?";

$stmt = $conn->prepare($sql);

$stmt->bind_param(
    "i",
    $product_id
);

$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    die("Product not found.");
}

$product = $result->fetch_assoc();

$stmt->close();

// Prevent seller from messaging themselves
if ($product["seller_id"] == $buyer_id) {
    die("You cannot contact yourself about your own product.");
}

$message = "";
$message_type = "";


// Handle message submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $message_text = trim($_POST["message"]);

    if (empty($message_text)) {

        $message = "Please enter a message.";
        $message_type = "error";

    } else {

        $sql = "INSERT INTO messages
                (sender_id, receiver_id, product_id, message)
                VALUES (?, ?, ?, ?)";

        $stmt = $conn->prepare($sql);

        $stmt->bind_param(
            "iiis",
            $buyer_id,
            $product["seller_id"],
            $product_id,
            $message_text
        );

        if ($stmt->execute()) {

            $message = "Message sent successfully!";
            $message_type = "success";

        } else {

            $message = "Could not send the message.";
            $message_type = "error";
        }

        $stmt->close();
    }
}

?>

<?php include "includes/header.php"; ?>

<main class="contact-seller-page">

    <div class="container">

        <div class="contact-seller-container">

            <div class="contact-heading">

                <h1>Contact Seller</h1>

                <p>
                    Send a message about this product.
                </p>

            </div>


            <div class="product-summary">

                <strong>
                    <?php echo htmlspecialchars($product["name"]); ?>
                </strong>

                <span>
                    Seller:
                    <?php echo htmlspecialchars($product["seller_name"]); ?>
                </span>

            </div>


            <?php if ($message !== ""): ?>

                <div class="form-message <?php echo $message_type; ?>">

                    <?php echo htmlspecialchars($message); ?>

                </div>

            <?php endif; ?>


            <form
                action="contact-seller.php?id=<?php echo $product_id; ?>"
                method="POST"
                class="contact-form"
            >

                <div class="form-group">

                    <label for="message">
                        Your Message *
                    </label>

                    <textarea
                        id="message"
                        name="message"
                        rows="6"
                        placeholder="Hi, is this product still available?"
                        required
                    ></textarea>

                </div>


                <button
                    type="submit"
                    class="send-message-btn"
                >
                    Send Message
                </button>

            </form>


            <a
                href="product.php?id=<?php echo $product_id; ?>"
                class="back-product-link"
            >
                ← Back to Product
            </a>

        </div>

    </div>

</main>

<?php include "includes/footer.php"; ?>