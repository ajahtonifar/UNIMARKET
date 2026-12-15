<?php

require_once "config/database.php";
require_once "includes/auth.php";

$page_css = "student-verification.css";

$user_id = $_SESSION["user_id"];

$message = "";
$message_type = "";


/*
    Handle verification form
*/

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $university_name = trim($_POST["university_name"]);
    $student_id = trim($_POST["student_id"]);
    $student_email = trim($_POST["student_email"]);


    if (
        empty($university_name) ||
        empty($student_id) ||
        empty($student_email)
    ) {

        $message = "Please fill in all fields.";
        $message_type = "error";

    } elseif (!filter_var($student_email, FILTER_VALIDATE_EMAIL)) {

        $message = "Please enter a valid student email.";
        $message_type = "error";

    } else {

        /*
            Check if the user already submitted verification
        */

        $sql = "SELECT id
                FROM student_verifications
                WHERE user_id = ?";

        $stmt = $conn->prepare($sql);

        $stmt->bind_param(
            "i",
            $user_id
        );

        $stmt->execute();

        $result = $stmt->get_result();

        $stmt->close();


        if ($result->num_rows > 0) {

            $message = "You have already submitted a verification request.";
            $message_type = "error";

        } else {

            /*
                Save verification request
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

            if ($stmt->execute()) {

                $message = "Verification request submitted successfully.";
                $message_type = "success";

            } else {

                $message = "Could not submit your verification request.";
                $message_type = "error";
            }

            $stmt->close();
        }
    }
}

?>

<?php include "includes/header.php"; ?>


<main class="verification-page">

    <div class="container">

        <div class="verification-container">

            <div class="verification-header">

                <h1>Student Verification</h1>

                <p>
                    Verify your student status to use Uni Market.
                </p>

            </div>


            <?php if ($message !== ""): ?>

                <div class="verification-message <?php echo $message_type; ?>">

                    <?php echo htmlspecialchars($message); ?>

                </div>

            <?php endif; ?>


            <form
                action="student-verification.php"
                method="POST"
                class="verification-form"
            >

                <div class="form-group">

                    <label for="university_name">
                        University Name
                    </label>

                    <input
                        type="text"
                        id="university_name"
                        name="university_name"
                        placeholder="Enter your university name"
                        required
                    >

                </div>


                <div class="form-group">

                    <label for="student_id">
                        Student ID
                    </label>

                    <input
                        type="text"
                        id="student_id"
                        name="student_id"
                        placeholder="Enter your student ID"
                        required
                    >

                </div>


                <div class="form-group">

                    <label for="student_email">
                        Student Email
                    </label>

                    <input
                        type="email"
                        id="student_email"
                        name="student_email"
                        placeholder="Enter your university email"
                        required
                    >

                </div>


                <button
                    type="submit"
                    class="verification-btn"
                >
                    Submit Verification
                </button>

            </form>


            <div class="verification-note">

                <strong>Why do we verify students?</strong>

                <p>
                    Student verification helps keep Uni Market
                    focused on the university community.
                </p>

            </div>

        </div>

    </div>

</main>


<?php include "includes/footer.php"; ?>