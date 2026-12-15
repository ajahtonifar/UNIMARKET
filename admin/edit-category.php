<?php

require_once "admin-auth.php";

$page_css = "admin.css";

$message = "";
$message_type = "";


/* Check category ID */

if (!isset($_GET["id"]) || !is_numeric($_GET["id"])) {

    die("Invalid category ID.");

}

$category_id = (int) $_GET["id"];


/* Get the current category */

$sql = "SELECT id,
               name,
               description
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


/* Update category */

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["name"]);

    $description = trim($_POST["description"]);


    /* Check category name */

    if (empty($name)) {

        $message = "Category name is required.";

        $message_type = "error";

    } else {


        /* Check if another category already uses this name */

        $sql = "SELECT id
                FROM categories
                WHERE name = ?
                AND id != ?";

        $stmt = $conn->prepare($sql);

        $stmt->bind_param(
            "si",
            $name,
            $category_id
        );

        $stmt->execute();

        $result = $stmt->get_result();

        $stmt->close();


        if ($result->num_rows > 0) {

            $message = "Another category already uses this name.";

            $message_type = "error";

        } else {


            /* Store the old category name */

            $old_category_name = $category["name"];


            /* Start database transaction */

            $conn->begin_transaction();

            try {


                /* Update category */

                $sql = "UPDATE categories
                        SET name = ?,
                            description = ?
                        WHERE id = ?";

                $stmt = $conn->prepare($sql);

                $stmt->bind_param(
                    "ssi",
                    $name,
                    $description,
                    $category_id
                );

                if (!$stmt->execute()) {

                    throw new Exception("Could not update category.");

                }

                $stmt->close();


                /* Update products using the old category name */

                $sql = "UPDATE products
                        SET category = ?
                        WHERE category = ?";

                $stmt = $conn->prepare($sql);

                $stmt->bind_param(
                    "ss",
                    $name,
                    $old_category_name
                );

                if (!$stmt->execute()) {

                    throw new Exception("Could not update product categories.");

                }

                $stmt->close();


                /* Save all changes */

                $conn->commit();


                /* Return to categories page */

                header("Location: categories.php");

                exit;


            } catch (Exception $e) {


                /* Undo changes if something failed */

                $conn->rollback();

                $message = $e->getMessage();

                $message_type = "error";

            }

        }

    }

}

?>

<?php include "../includes/header.php"; ?>


<main class="admin-page">

    <div class="container">


        <div class="admin-header">

            <h1>Edit Category</h1>

            <p>
                Update the marketplace category.
            </p>

        </div>


        <?php if ($message !== ""): ?>

            <div class="auth-message <?php echo $message_type; ?>">

                <?php echo htmlspecialchars($message); ?>

            </div>

        <?php endif; ?>


        <div class="admin-card">

            <h2>Edit Category</h2>


            <form method="POST">


                <div class="form-group">

                    <label for="name">
                        Category Name
                    </label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="<?php echo htmlspecialchars($category["name"]); ?>"
                        required
                    >

                </div>


                <div class="form-group">

                    <label for="description">
                        Description
                    </label>

                    <input
                        type="text"
                        id="description"
                        name="description"
                        value="<?php echo htmlspecialchars($category["description"] ?? ""); ?>"
                    >

                </div>


                <button
                    type="submit"
                    class="auth-submit-btn"
                >
                    Update Category
                </button>


                <a
                    href="categories.php"
                    class="login-btn"
                    style="display: inline-block; margin-top: 10px;"
                >
                    Cancel
                </a>


            </form>

        </div>

    </div>

</main>


<?php include "../includes/footer.php"; ?>