<?php

require_once "admin-auth.php";

$page_css = "admin.css";

$message = "";
$message_type = "";

// =========================================
// HANDLE USER DELETION
// =========================================

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["delete_user"])) {

    $user_id = (int) $_POST["user_id"];

    // Prevent admin from deleting their own account
    if (
        isset($_SESSION["user_id"]) &&
        $user_id === (int) $_SESSION["user_id"]
    ) {

        $message = "You cannot delete your own admin account.";
        $message_type = "error";

    } else {

        // =========================================
        // CHECK IF USER HAS PRODUCTS
        // =========================================

        $product_stmt = $conn->prepare(
            "SELECT COUNT(*) AS product_count
             FROM products
             WHERE seller_id = ?"
        );

        $product_stmt->bind_param("i", $user_id);
        $product_stmt->execute();

        $product_result = $product_stmt->get_result();
        $product_row = $product_result->fetch_assoc();

        $product_count = (int) $product_row["product_count"];

        $product_stmt->close();

        // =========================================
        // BLOCK DELETION IF USER HAS PRODUCTS
        // =========================================

        if ($product_count > 0) {

            $message =
                "This user cannot be removed because they have "
                . $product_count
                . " product"
                . ($product_count === 1 ? "" : "s")
                . " listed on Uni Market. Please remove or manage their products first.";

            $message_type = "error";

        } else {

            // =========================================
            // DELETE USER
            // =========================================

            $stmt = $conn->prepare(
                "DELETE FROM users WHERE id = ?"
            );

            $stmt->bind_param("i", $user_id);

            if ($stmt->execute()) {

                if ($stmt->affected_rows > 0) {

                    $message = "User removed successfully.";
                    $message_type = "success";

                } else {

                    $message = "User was not found.";
                    $message_type = "error";
                }

            } else {

                $message =
                    "Unable to remove this user. "
                    . "The user may still have related records.";

                $message_type = "error";
            }

            $stmt->close();
        }
    }
}


// =========================================
// GET ALL USERS
// =========================================

$sql = "SELECT
            id,
            full_name,
            email,
            phone,
            role,
            created_at
        FROM users
        ORDER BY created_at DESC";

$result = $conn->query($sql);

?>

<?php include "../includes/header.php"; ?>

<main class="admin-page">

    <div class="container">

        <div class="admin-header">

            <h1>Manage Users</h1>

            <p>
                View and manage registered Uni Market users.
            </p>

        </div>


        <!-- =========================================
             MESSAGE
        ========================================== -->

        <?php if (!empty($message)): ?>

            <div class="message <?php echo htmlspecialchars($message_type); ?>">

                <?php echo htmlspecialchars($message); ?>

            </div>

        <?php endif; ?>


        <!-- =========================================
             USERS TABLE
        ========================================== -->

        <?php if ($result && $result->num_rows > 0): ?>

            <div class="verification-table-container">

                <table class="verification-table">

                    <thead>

                        <tr>

                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Role</th>
                            <th>Joined</th>
                            <th>Action</th>

                        </tr>

                    </thead>


                    <tbody>

                        <?php while ($user = $result->fetch_assoc()): ?>

                            <tr>

                                <td>
                                    <?php echo (int) $user["id"]; ?>
                                </td>


                                <td>
                                    <?php echo htmlspecialchars($user["full_name"]); ?>
                                </td>


                                <td>
                                    <?php echo htmlspecialchars($user["email"]); ?>
                                </td>


                                <td>

                                    <?php echo htmlspecialchars(
                                        $user["phone"] ?? "Not provided"
                                    ); ?>

                                </td>


                                <td>

                                    <span class="status-badge
                                        <?php
                                        echo $user["role"] === "admin"
                                            ? "verified"
                                            : "pending";
                                        ?>
                                    ">

                                        <?php echo htmlspecialchars(
                                            ucfirst($user["role"])
                                        ); ?>

                                    </span>

                                </td>


                                <td>

                                    <?php

                                    echo date(
                                        "M j, Y",
                                        strtotime($user["created_at"])
                                    );

                                    ?>

                                </td>


                                <td>

                                    <?php if (
                                        isset($_SESSION["user_id"]) &&
                                        (int) $user["id"] === (int) $_SESSION["user_id"]
                                    ): ?>

                                        <span>
                                            Current Admin
                                        </span>

                                    <?php else: ?>

                                        <form
                                            method="POST"
                                            action="users.php"
                                            onsubmit="return confirm(
                                                'Are you sure you want to remove this user? This action cannot be undone.'
                                            );"
                                        >

                                            <input
                                                type="hidden"
                                                name="user_id"
                                                value="<?php echo (int) $user["id"]; ?>"
                                            >

                                            <button
                                                type="submit"
                                                name="delete_user"
                                                class="delete-btn"
                                            >
                                                Remove
                                            </button>

                                        </form>

                                    <?php endif; ?>

                                </td>

                            </tr>

                        <?php endwhile; ?>

                    </tbody>

                </table>

            </div>

        <?php else: ?>

            <div class="no-verifications">

                <h2>No Users Found</h2>

                <p>
                    There are currently no registered users.
                </p>

            </div>

        <?php endif; ?>

    </div>

</main>

<?php include "../includes/footer.php"; ?>