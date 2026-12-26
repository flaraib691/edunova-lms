<?php
include 'header.php';

if (!isset($_SESSION['user_id']) || ($_SESSION['user_role'] != 'instructor' && $_SESSION['user_role'] != 'admin')) {
    echo "<script>alert('Only instructor and admin can view results.'); window.location='login.php';</script>";
    exit;
}

$results = mysqli_query($conn, "SELECT quiz_results.*, users.name AS student_name, courses.title AS course_title FROM quiz_results JOIN users ON quiz_results.user_id = users.id JOIN courses ON quiz_results.course_id = courses.id ORDER BY quiz_results.id DESC");
?>

<div class="results-box">
    <h2>Student Quiz Results</h2>

    <?php if (mysqli_num_rows($results) == 0) { ?>
        <p class="no-result">No student has submitted quiz yet.</p>
    <?php } else { ?>
        <table class="results-table">
            <tr>
                <th>Student</th>
                <th>Course</th>
                <th>Score</th>
                <th>Total Questions</th>
            </tr>
            <?php while ($row = mysqli_fetch_assoc($results)) { ?>
                <tr>
                    <td><?php echo $row['student_name']; ?></td>
                    <td><?php echo $row['course_title']; ?></td>
                    <td><span class="score-badge"><?php echo $row['score']; ?></span></td>
                    <td><?php echo $row['total_questions']; ?></td>
                </tr>
            <?php } ?>
        </table>
    <?php } ?>

    <?php if ($_SESSION['user_role'] == 'admin') { ?>
        <a href="admin-dashboard.php" class="back-btn">Back to Dashboard</a>
    <?php } else { ?>
        <a href="instructor-dashboard.php" class="back-btn">Back to Dashboard</a>
    <?php } ?>
</div>

<?php include 'footer.php'; ?>