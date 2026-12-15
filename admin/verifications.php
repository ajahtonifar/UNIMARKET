<?php

require_once "admin-auth.php";

$page_css = "admin.css";

// =========================================
// GET ALL STUDENT VERIFICATION REQUESTS
// =========================================

$sql = "SELECT student_verifications.*,
               users.full_name,
               users.email
        FROM student_verifications
        JOIN users
            ON student_verifications.user_id = users.id
        ORDER BY student_verifications.submitted_at DESC";

$result = $conn->query($sql);

?>

<?php include "../includes/header.php"; ?>

<main class="admin-page">

    <div class="container">

        <div class="admin-header">

            <h1>Student Verifications</h1>

            <p>
                Review student verification requests.
            </p>

        </div>

        <?php if ($result->num_rows > 0): ?>

            <div class="verification-table-container">

                <table class="verification-table">

                    <thead>

                        <tr>

                            <th>Student</th>
                            <th>Email</th>
                            <th>University</th>
                            <th>Student ID</th>
                            <th>Status</th>
                            <th>Submitted</th>
                            <th>Action</th>

                        </tr>

                    </thead>

                    <tbody>

                        <?php while ($verification = $result->fetch_assoc()): ?>

                            <tr>

                                <td>
                                    <?php
                                    echo htmlspecialchars(
                                        $verification["full_name"]
                                    );
                                    ?>
                                </td>

                                <td>
                                    <?php
                                    echo htmlspecialchars(
                                        $verification["email"]
                                    );
                                    ?>
                                </td>

                                <td>
                                    <?php
                                    echo htmlspecialchars(
                                        $verification["university_name"]
                                    );
                                    ?>
                                </td>

                                <td>
                                    <?php
                                    echo htmlspecialchars(
                                        $verification["student_id"]
                                    );
                                    ?>
                                </td>

                                <td>

                                    <span
                                        class="status-badge
                                        <?php
                                        echo strtolower(
                                            $verification["verification_status"]
                                        );
                                        ?>"
                                    >

                                        <?php
                                        echo htmlspecialchars(
                                            ucfirst(
                                                $verification["verification_status"]
                                            )
                                        );
                                        ?>

                                    </span>

                                </td>

                                <td>

                                    <?php
                                    echo date(
                                        "M j, Y",
                                        strtotime(
                                            $verification["submitted_at"]
                                        )
                                    );
                                    ?>

                                </td>

                                <td>

                                    <?php if ($verification["verification_status"] === "pending"): ?>

                                        <!-- APPROVE -->

                                        <form
                                            method="POST"
                                            action="verify-student.php"
                                            style="display: inline;"
                                        >

                                            <input
                                                type="hidden"
                                                name="verification_id"
                                                value="<?php echo (int) $verification["id"]; ?>"
                                            >

                                            <input
                                                type="hidden"
                                                name="action"
                                                value="approve"
                                            >

                                            <button
                                                type="submit"
                                                class="approve-btn"
                                            >
                                                Approve
                                            </button>

                                        </form>

                                        <!-- REJECT -->

                                        <form
                                            method="POST"
                                            action="verify-student.php"
                                            style="display: inline;"
                                            onsubmit="return confirm('Are you sure you want to reject this student?');"
                                        >

                                            <input
                                                type="hidden"
                                                name="verification_id"
                                                value="<?php echo (int) $verification["id"]; ?>"
                                            >

                                            <input
                                                type="hidden"
                                                name="action"
                                                value="reject"
                                            >

                                            <button
                                                type="submit"
                                                class="reject-btn"
                                            >
                                                Reject
                                            </button>

                                        </form>

                                    <?php else: ?>

                                        <span class="action-completed">
                                            Reviewed
                                        </span>

                                    <?php endif; ?>

                                </td>

                            </tr>

                        <?php endwhile; ?>

                    </tbody>

                </table>

            </div>

        <?php else: ?>

            <div class="no-verifications">

                <h2>No Verification Requests</h2>

                <p>
                    There are currently no student verification requests.
                </p>

            </div>

        <?php endif; ?>

    </div>

</main>

<?php include "../includes/footer.php"; ?>