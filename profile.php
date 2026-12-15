<?php

require_once "config/database.php";
require_once "includes/auth.php";

$page_css = "profile.css";

$user_id = $_SESSION["user_id"];

$message = "";
$message_type = "";


/*
    Update profile
*/

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $full_name = trim($_POST["full_name"]);
    $phone = trim($_POST["phone"]);

    if (empty($full_name)) {

        $message = "Full name is required.";
        $message_type = "error";

    } else {

        $sql = "UPDATE users
                SET full_name = ?,
                    phone = ?
                WHERE id = ?";

        $stmt = $conn->prepare($sql);

        $stmt->bind_param(
            "ssi",
            $full_name,
            $phone,
            $user_id
        );

        if ($stmt->execute()) {

            $message = "Profile updated successfully.";
            $message_type = "success";

            /*
                Update the session name so the navbar
                immediately shows the new name.
            */

            $_SESSION["user_name"] = $full_name;

        } else {

            $message = "Could not update your profile.";
            $message_type = "error";
        }

        $stmt->close();
    }
}


/*
    Get current user information
*/

$sql = "SELECT id,
               full_name,
               email,
               phone,
               created_at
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
    die("User not found.");
}

$user = $result->fetch_assoc();

$stmt->close();

?>

<?php include "includes/header.php"; ?>


<main class="profile-page">

    <div class="container">

        <div class="profile-container">

            <div class="profile-header">

                <div class="profile-avatar">

                    <?php
                    echo strtoupper(
                        substr($user["full_name"], 0, 1)
                    );
                    ?>

                </div>

                <h1>
                    My Profile
                </h1>

                <p>
                    Manage your account information.
                </p>

            </div>


            <?php if ($message !== ""): ?>

                <div class="profile-message <?php echo $message_type; ?>">

                    <?php
                    echo htmlspecialchars($message);
                    ?>

                </div>

            <?php endif; ?>


            <form
                action="profile.php"
                method="POST"
                class="profile-form"
            >

                <div class="form-group">

                    <label for="full_name">
                        Full Name
                    </label>

                    <input
                        type="text"
                        id="full_name"
                        name="full_name"
                        value="<?php echo htmlspecialchars($user["full_name"]); ?>"
                        required
                    >

                </div>


                <div class="form-group">

                    <label for="email">
                        Email Address
                    </label>

                    <input
                        type="email"
                        id="email"
                        value="<?php echo htmlspecialchars($user["email"]); ?>"
                        disabled
                    >

                    <small>
                        Email is used as your login address.
                    </small>

                </div>


                <div class="form-group">

                    <label for="phone">
                        Phone Number
                    </label>

                    <input
                        type="text"
                        id="phone"
                        name="phone"
                        value="<?php echo htmlspecialchars($user["phone"] ?? ""); ?>"
                        placeholder="Enter your phone number"
                    >

                </div>


                <div class="form-group">

                    <label>
                        Member Since
                    </label>

                    <input
                        type="text"
                        value="<?php
                        echo date(
                            "F j, Y",
                            strtotime($user["created_at"])
                        );
                        ?>"
                        disabled
                    >

                </div>


                <button
                    type="submit"
                    class="update-profile-btn"
                >
                    Update Profile
                </button>

            </form>


            <div class="profile-actions">

                <a
                    href="dashboard.php"
                    class="profile-action-btn"
                >
                    ← Back to Dashboard
                </a>

                <a
                    href="logout.php"
                    class="profile-action-btn logout-btn"
                >
                    Logout
                </a>

            </div>

        </div>

    </div>

</main>


<?php include "includes/footer.php"; ?>