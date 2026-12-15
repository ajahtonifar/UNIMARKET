<?php

require_once "admin-auth.php";

$page_css = "admin.css";

$message = "";
$message_type = "";

/* Add new category */

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["name"]);
    $description = trim($_POST["description"]);

    if (empty($name)) {

        $message = "Category name is required.";
        $message_type = "error";

    } else {

        /* Check if category already exists */

        $sql = "SELECT id
                FROM categories
                WHERE name = ?";

        $stmt = $conn->prepare($sql);

        $stmt->bind_param(
            "s",
            $name
        );

        $stmt->execute();

        $result = $stmt->get_result();

        $stmt->close();

        if ($result->num_rows > 0) {

            $message = "This category already exists.";
            $message_type = "error";

        } else {

            /* Insert category */

            $sql = "INSERT INTO categories
                    (name, description)
                    VALUES (?, ?)";

            $stmt = $conn->prepare($sql);

            $stmt->bind_param(
                "ss",
                $name,
                $description
            );

            if ($stmt->execute()) {

                $message = "Category added successfully.";
                $message_type = "success";

            } else {

                $message = "Could not add category.";
                $message_type = "error";
            }

            $stmt->close();
        }
    }
}


/* Get all categories */

$sql = "SELECT id,
               name,
               description,
               created_at
        FROM categories
        ORDER BY created_at DESC";

$result = $conn->query($sql);

?>

<?php include "../includes/header.php"; ?>


<main class="admin-page">

    <div class="container">

        <div class="admin-header">

            <h1>Manage Categories</h1>

            <p>
                Add and manage Uni Market marketplace categories.
            </p>

        </div>


        <!-- Messages -->

        <?php if ($message !== ""): ?>

            <div class="auth-message <?php echo $message_type; ?>">

                <?php echo htmlspecialchars($message); ?>

            </div>

        <?php endif; ?>


        <!-- Add Category -->

        <div class="admin-card">

            <h2>Add New Category</h2>

            <form method="POST">

                <div class="form-group">

                    <label for="name">
                        Category Name
                    </label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        placeholder="Example: Electronics"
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
                        placeholder="Short description of the category"
                    >

                </div>


                <button
                    type="submit"
                    class="auth-submit-btn"
                >
                    Add Category
                </button>

            </form>

        </div>


        <!-- Category List -->

        <div style="margin-top: 30px;">

            <?php if ($result->num_rows > 0): ?>

                <div class="verification-table-container">

                    <table class="verification-table">

                        <thead>

                            <tr>
    <th>ID</th>
    <th>Category</th>
    <th>Description</th>
    <th>Created</th>
    <th>Action</th>
</tr>

                        </thead>


                        <tbody>

                            <?php while ($category = $result->fetch_assoc()): ?>

                               <tr>
    <td><?php echo $category["id"]; ?></td>

    <td>
        <?php echo htmlspecialchars($category["name"]); ?>
    </td>

    <td>
        <?php echo htmlspecialchars($category["description"] ?? ""); ?>
    </td>

    <td>
        <?php echo date("M j, Y", strtotime($category["created_at"])); ?>
    </td>

    <td>

    <a
        href="edit-category.php?id=<?php echo $category["id"]; ?>"
        class="approve-btn"
    >
        Edit
    </a>

    <a
        href="delete-category.php?id=<?php echo $category["id"]; ?>"
        class="reject-btn"
        onclick="return confirm('Are you sure you want to delete this category?');"
    >
        Delete
    </a>

</td>
</tr>

                            <?php endwhile; ?>

                        </tbody>

                    </table>

                </div>

            <?php else: ?>

                <div class="no-verifications">

                    <h2>No Categories</h2>

                    <p>
                        There are currently no marketplace categories.
                    </p>

                </div>

            <?php endif; ?>

        </div>

    </div>

</main>


<?php include "../includes/footer.php"; ?>