<?php

require_once "config/database.php";

$page_css = "auth.css";

$message = "";
$message_type = "";


/*
    HANDLE REGISTRATION
*/

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $full_name = trim($_POST["full_name"]);
    $email = trim($_POST["email"]);
    $phone = trim($_POST["phone"]);

    $university_name = trim($_POST["university_name"]);
    $student_id = trim($_POST["student_id"]);
    $student_email = trim($_POST["student_email"]);

    $password = $_POST["password"];
    $confirm_password = $_POST["confirm_password"];


    /*
        CHECK REQUIRED FIELDS
    */

    if (
        empty($full_name) ||
        empty($email) ||
        empty($university_name) ||
        empty($student_id) ||
        empty($student_email) ||
        empty($password) ||
        empty($confirm_password)
    ) {

        $message = "Please fill in all required fields.";
        $message_type = "error";
    }


    /*
        CHECK ACCOUNT EMAIL
    */

    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $message = "Please enter a valid email address.";
        $message_type = "error";
    }


    /*
        CHECK STUDENT EMAIL
    */

    elseif (!filter_var($student_email, FILTER_VALIDATE_EMAIL)) {

        $message = "Please enter a valid student email address.";
        $message_type = "error";
    }


    /*
        CHECK PASSWORDS
    */

    elseif ($password !== $confirm_password) {

        $message = "Passwords do not match.";
        $message_type = "error";
    }


    /*
        CHECK PASSWORD LENGTH
    */

    elseif (strlen($password) < 6) {

        $message = "Password must be at least 6 characters.";
        $message_type = "error";
    }


    else {

        /*
            CHECK IF ACCOUNT EMAIL ALREADY EXISTS
        */

        $sql = "SELECT id
                FROM users
                WHERE email = ?";

        $stmt = $conn->prepare($sql);

        $stmt->bind_param(
            "s",
            $email
        );

        $stmt->execute();

        $result = $stmt->get_result();

        $stmt->close();


        if ($result->num_rows > 0) {

            $message = "An account with this email already exists.";
            $message_type = "error";

        } else {

            /*
                HASH PASSWORD
            */

            $hashed_password = password_hash(
                $password,
                PASSWORD_DEFAULT
            );


            /*
                START DATABASE TRANSACTION

                We want both:
                1. User account
                2. Student verification

                to be created successfully.
            */

            $conn->begin_transaction();


            try {

                /*
                    INSERT USER
                */

                $sql = "INSERT INTO users
                        (
                            full_name,
                            email,
                            password,
                            phone
                        )
                        VALUES (?, ?, ?, ?)";

                $stmt = $conn->prepare($sql);

                $stmt->bind_param(
                    "ssss",
                    $full_name,
                    $email,
                    $hashed_password,
                    $phone
                );

                $stmt->execute();

                /*
                    Get the ID of the newly created user
                */

                $user_id = $conn->insert_id;

                $stmt->close();


                /*
                    CREATE STUDENT VERIFICATION

                    Status automatically becomes:
                    pending
                */

                $sql = "INSERT INTO student_verifications
                        (
                            user_id,
                            university_name,
                            student_id,
                            student_email
                        )
                        VALUES (?, ?, ?, ?)";

                $stmt = $conn->prepare($sql);

                $stmt->bind_param(
                    "isss",
                    $user_id,
                    $university_name,
                    $student_id,
                    $student_email
                );

                $stmt->execute();

                $stmt->close();


                /*
                    SAVE EVERYTHING
                */

                $conn->commit();


                $message = "Account created successfully! Your student verification is pending.";
                $message_type = "success";


            } catch (Exception $e) {

                /*
                    Something went wrong.
                    Undo the database changes.
                */

                $conn->rollback();

                $message = "Registration failed. Please try again.";
                $message_type = "error";
            }
        }
    }
}

?>

<?php include "includes/header.php"; ?>


<main class="auth-page">

    <div class="auth-container">

        <div class="auth-heading">

            <h1>Create Uni Market Account</h1>

            <p>
                Join Uni Market and start buying and selling on campus.
            </p>

        </div>


        <?php if ($message !== ""): ?>

            <div class="auth-message <?php echo $message_type; ?>">

                <?php echo htmlspecialchars($message); ?>

            </div>

        <?php endif; ?>


        <form
            action="register.php"
            method="POST"
            class="auth-form"
        >

            <!-- FULL NAME -->

            <div class="form-group">

                <label for="full_name">
                    Full Name *
                </label>

                <input
                    type="text"
                    id="full_name"
                    name="full_name"
                    placeholder="Enter your full name"
                    value="<?php echo htmlspecialchars($_POST["full_name"] ?? ""); ?>"
                    required
                >

            </div>


            <!-- ACCOUNT EMAIL -->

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


            <!-- PHONE -->

            <div class="form-group">

                <label for="phone">
                    Phone Number
                </label>

                <input
                    type="tel"
                    id="phone"
                    name="phone"
                    placeholder="Enter your phone number"
                    value="<?php echo htmlspecialchars($_POST["phone"] ?? ""); ?>"
                >

            </div>


            <!-- UNIVERSITY -->

            <div class="form-group">

                <label for="university_name">
                    University Name *
                </label>

                <input
                    type="text"
                    id="university_name"
                    name="university_name"
                    placeholder="Enter your university name"
                    value="<?php echo htmlspecialchars($_POST["university_name"] ?? ""); ?>"
                    required
                >

            </div>


            <!-- STUDENT ID -->

            <div class="form-group">

                <label for="student_id">
                    Student ID *
                </label>

                <input
                    type="text"
                    id="student_id"
                    name="student_id"
                    placeholder="Enter your student ID"
                    value="<?php echo htmlspecialchars($_POST["student_id"] ?? ""); ?>"
                    required
                >

            </div>


            <!-- STUDENT EMAIL -->

            <div class="form-group">

                <label for="student_email">
                    Student Email *
                </label>

                <input
                    type="email"
                    id="student_email"
                    name="student_email"
                    placeholder="Enter your university/student email"
                    value="<?php echo htmlspecialchars($_POST["student_email"] ?? ""); ?>"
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
                    placeholder="Create a password"
                    required
                >

            </div>


            <!-- CONFIRM PASSWORD -->

            <div class="form-group">

                <label for="confirm_password">
                    Confirm Password *
                </label>

                <input
                    type="password"
                    id="confirm_password"
                    name="confirm_password"
                    placeholder="Confirm your password"
                    required
                >

            </div>


            <!-- SUBMIT -->

            <button
                type="submit"
                class="auth-submit-btn"
            >
                Create Account
            </button>

        </form>


        <p class="auth-footer">

            Already have an account?

            <a href="login.php">
                Login
            </a>

        </p>

    </div>

</main>


<?php include "includes/footer.php"; ?>