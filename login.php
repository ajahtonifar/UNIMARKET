<!--Login processing Logic-->

<?php

require_once "config/database.php";
$page_css = "auth.css";

// Start session

session_start();

$message = "";
$message_type = "";


// =========================================
// HANDLE LOGIN
// =========================================

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"]);
    $password = $_POST["password"];


    // Check fields

    if (empty($email) || empty($password)) {

        $message = "Please enter your email and password.";
        $message_type = "error";

    } else {

        // Find user by email

       $sql = "SELECT id, full_name, email, password, role
        FROM users
        WHERE email = ?";

        $stmt = $conn->prepare($sql);

        $stmt->bind_param("s", $email);

        $stmt->execute();

        $result = $stmt->get_result();


        // Check if user exists

        if ($result->num_rows === 1) {

            $user = $result->fetch_assoc();


            // Verify password

            if (password_verify($password, $user["password"])) {

                // Store user information in session

               $_SESSION["user_id"] = $user["id"];
$_SESSION["user_name"] = $user["full_name"];
$_SESSION["user_email"] = $user["email"];
$_SESSION["user_role"] = $user["role"];

                // Redirect to homepage

                header("Location: index.php");
                exit;

            } else {

                $message = "Incorrect email or password.";
                $message_type = "error";

            }

        } else {

            $message = "Incorrect email or password.";
            $message_type = "error";

        }

        $stmt->close();

    }

}

?>


<!-- Login Form -->

<?php include "includes/header.php"; ?>

<main class="auth-page">

    <div class="auth-container">

        <div class="auth-heading">

            <h1>Welcome Back</h1>

            <p>
                Login to your Uni Market account.
            </p>

        </div>


        <!-- LOGIN MESSAGE -->

        <?php if ($message !== ""): ?>

            <div class="auth-message <?php echo $message_type; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>

        <?php endif; ?>


        <!-- LOGIN FORM -->

        <form
            action="login.php"
            method="POST"
            class="auth-form"
        >

            <!-- EMAIL -->

            <div class="form-group">

                <label for="email">
                    Email *
                </label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Enter your email"
                    value="<?php echo htmlspecialchars($_POST["email"] ?? ""); ?>"
                    required
                >

            </div>


            <!-- PASSWORD -->

            <div class="form-group">

                <label for="password">
                    Password *
                </label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Enter your password"
                    required
                >

            </div>


            <!-- LOGIN BUTTON -->

            <button
                type="submit"
                class="auth-submit-btn"
            >
                Login
            </button>

        </form>


        <!-- REGISTER LINK -->

        <p class="auth-footer">

            Don't have an account?

            <a href="register.php">
                Create an account
            </a>

        </p>

    </div>

</main>

<?php include "includes/footer.php"; ?>