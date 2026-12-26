<?php
include 'header.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'admin') {
    echo "<script>alert('Only admin can access this page.'); window.location='login.php';</script>";
    exit;
}

$users = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM users"))['c'];
$courses = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM courses"))['c'];
$enrollments = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM enrollments"))['c'];
$results = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM quiz_results"))['c'];
$revenue = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COALESCE(SUM(courses.price), 0) AS r FROM enrollments JOIN courses ON courses.id = enrollments.course_id"))['r'];

$recent_enrollments = mysqli_query($conn, "SELECT users.name AS student_name, courses.title AS course_title FROM enrollments JOIN users ON enrollments.user_id = users.id JOIN courses ON enrollments.course_id = courses.id ORDER BY enrollments.id DESC LIMIT 5");

$recent_results = mysqli_query($conn, "SELECT users.name AS student_name, courses.title AS course_title, quiz_results.score, quiz_results.total_questions FROM quiz_results JOIN users ON quiz_results.user_id = users.id JOIN courses ON quiz_results.course_id = courses.id ORDER BY quiz_results.id DESC LIMIT 5");

$activities = mysqli_query($conn, "SELECT activities.*, users.name AS student_name, courses.title AS course_title FROM activities JOIN users ON activities.user_id = users.id JOIN courses ON activities.course_id = courses.id ORDER BY activities.id DESC LIMIT 20");

$recent_assignments = mysqli_query($conn, "SELECT assignments.*, courses.title AS course_title, lessons.title AS lesson_title, lessons.lesson_order FROM assignments JOIN courses ON assignments.course_id = courses.id JOIN lessons ON assignments.lesson_id = lessons.id ORDER BY assignments.id DESC LIMIT 10");

$assignment_results = mysqli_query($conn, "SELECT submissions.marks, submissions.feedback, submissions.submitted_at, users.name AS student_name, assignments.title AS assignment_title, assignments.total_marks, courses.title AS course_title, lessons.title AS lesson_title, lessons.lesson_order FROM submissions JOIN users ON submissions.user_id = users.id JOIN assignments ON submissions.assignment_id = assignments.id JOIN courses ON assignments.course_id = courses.id JOIN lessons ON assignments.lesson_id = lessons.id ORDER BY submissions.id DESC LIMIT 10");

$recent_quizzes = mysqli_query($conn, "SELECT quizzes.*, courses.title AS course_title, lessons.title AS lesson_title, lessons.lesson_order FROM quizzes JOIN courses ON quizzes.course_id = courses.id LEFT JOIN lessons ON quizzes.lesson_id = lessons.id ORDER BY quizzes.id DESC LIMIT 10");
?>

<div class="dashboard-box">
    <h2>Admin Dashboard</h2>
    <p class="welcome">Welcome, <?php echo $_SESSION['user_name']; ?></p>

    <div class="stats">
        <div class="stat-card">
            <h3><?php echo $users; ?></h3>
            <p>Total Users</p>
        </div>
        <div class="stat-card">
            <h3><?php echo $courses; ?></h3>
            <p>Total Courses</p>
        </div>
        <div class="stat-card">
            <h3><?php echo $enrollments; ?></h3>
            <p>Total Enrollments</p>
        </div>
        <div class="stat-card">
            <h3><?php echo $results; ?></h3>
            <p>Quiz Submitted</p>
        </div>
        <div class="stat-card">
            <h3>Rs. <?php echo number_format($revenue); ?></h3>
            <p>Total Revenue</p>
        </div>
    </div>

    <div class="activity-box">
        <h3>Student Activities</h3>
        <table class="results-table">
            <tr>
                <th>Student</th>
                <th>Course</th>
                <th>Activity</th>
                <th>Time</th>
            </tr>
            <?php if (mysqli_num_rows($activities) == 0) { ?>
                <tr>
                    <td colspan="4">No activities yet.</td>
                </tr>
            <?php } else { while ($row = mysqli_fetch_assoc($activities)) { ?>
                <tr>
                    <td><?php echo $row['student_name']; ?></td>
                    <td><?php echo $row['course_title']; ?></td>
                    <td><?php echo $row['message']; ?></td>
                    <td><?php echo $row['created_at']; ?></td>
                </tr>
            <?php } } ?>
        </table>
    </div>

    <div class="activity-box">
        <h3>Recent Assignments</h3>
        <table class="results-table">
            <tr>
                <th>Assignment</th>
                <th>Course</th>
                <th>Lecture</th>
                <th>Total Marks</th>
                <th>Due Date</th>
            </tr>
            <?php if (mysqli_num_rows($recent_assignments) == 0) { ?>
                <tr>
                    <td colspan="5">No assignments yet.</td>
                </tr>
            <?php } else { while ($row = mysqli_fetch_assoc($recent_assignments)) { ?>
                <tr>
                    <td><?php echo $row['title']; ?></td>
                    <td><?php echo $row['course_title']; ?></td>
                    <td><?php echo 'Lecture ' . $row['lesson_order'] . ': ' . $row['lesson_title']; ?></td>
                    <td><?php echo $row['total_marks']; ?></td>
                    <td><?php echo $row['due_date']; ?></td>
                </tr>
            <?php } } ?>
        </table>
    </div>

    <div class="activity-box">
        <h3>Assignment Results</h3>
        <table class="results-table">
            <tr>
                <th>Student</th>
                <th>Course</th>
                <th>Lecture</th>
                <th>Marks</th>
                <th>Feedback</th>
            </tr>
            <?php if (mysqli_num_rows($assignment_results) == 0) { ?>
                <tr>
                    <td colspan="5">No assignment submitted yet.</td>
                </tr>
            <?php } else { while ($row = mysqli_fetch_assoc($assignment_results)) { ?>
                <tr>
                    <td><?php echo $row['student_name']; ?></td>
                    <td><?php echo $row['course_title']; ?></td>
                    <td><?php echo 'Lecture ' . $row['lesson_order'] . ': ' . $row['lesson_title']; ?></td>
                    <td>
                        <?php if ($row['marks'] !== null && $row['marks'] !== '') { ?>
                            <span class="score-badge"><?php echo $row['marks']; ?>/<?php echo $row['total_marks']; ?></span>
                        <?php } else { ?>
                            Pending
                        <?php } ?>
                    </td>
                    <td><?php echo $row['feedback'] ? $row['feedback'] : '-'; ?></td>
                </tr>
            <?php } } ?>
        </table>
    </div>

    <div class="activity-box">
        <h3>Recent Quiz Questions</h3>
        <table class="results-table">
            <tr>
                <th>Question</th>
                <th>Course</th>
                <th>Lecture</th>
                <th>Correct Option</th>
                <th>Total Marks</th>
            </tr>
            <?php if (mysqli_num_rows($recent_quizzes) == 0) { ?>
                <tr>
                    <td colspan="5">No quiz questions yet.</td>
                </tr>
            <?php } else { while ($row = mysqli_fetch_assoc($recent_quizzes)) { ?>
                <tr>
                    <td><?php echo $row['question']; ?></td>
                    <td><?php echo $row['course_title']; ?></td>
                    <td><?php echo $row['lesson_title'] ? 'Lecture ' . $row['lesson_order'] . ': ' . $row['lesson_title'] : '-'; ?></td>
                    <td><?php echo $row['correct_option']; ?></td>
                    <td><?php echo $row['marks']; ?></td>
                </tr>
            <?php } } ?>
        </table>
    </div>

    <div class="activity-box">
        <h3>Recent Student Enrollments</h3>
        <table class="results-table">
            <tr>
                <th>Student</th>
                <th>Enrolled Course</th>
            </tr>
            <?php while ($row = mysqli_fetch_assoc($recent_enrollments)) { ?>
                <tr>
                    <td><?php echo $row['student_name']; ?></td>
                    <td><?php echo $row['course_title']; ?></td>
                </tr>
            <?php } ?>
        </table>
    </div>

    <div class="activity-box">
        <h3>Recent Quiz Results</h3>
        <table class="results-table">
            <tr>
                <th>Student</th>
                <th>Course</th>
                <th>Score</th>
                <th>Total Questions</th>
            </tr>
            <?php while ($row = mysqli_fetch_assoc($recent_results)) { ?>
                <tr>
                    <td><?php echo $row['student_name']; ?></td>
                    <td><?php echo $row['course_title']; ?></td>
                    <td><span class="score-badge"><?php echo $row['score']; ?></span></td>
                    <td><?php echo $row['total_questions']; ?></td>
                </tr>
            <?php } ?>
        </table>
    </div>

    <div class="dashboard-btns">
        <a href="courses.php">View Courses</a>
        <a href="view-results.php">View All Results</a>
        <a href="logout.php">Logout</a>
    </div>
</div>

<?php include 'footer.php'; ?>