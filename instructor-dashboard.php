<?php
include 'header.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'instructor') {
    echo "<script>alert('Only instructor can access this page.'); window.location='login.php';</script>";
    exit;
}

$courses = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM courses"))['c'];
$lessons = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM lessons"))['c'];
$quizzes = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM quizzes"))['c'];
$results = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM quiz_results"))['c'];
?>

<div class="dashboard-box">
    <h2>Instructor Dashboard</h2>
    <p class="welcome">Welcome, <?php echo $_SESSION['user_name']; ?></p>

    <div class="stats">
        <div class="stat-card">
            <h3><?php echo $courses; ?></h3>
            <p>Total Courses</p>
        </div>
        <div class="stat-card">
            <h3><?php echo $lessons; ?></h3>
            <p>Total Lessons</p>
        </div>
        <div class="stat-card">
            <h3><?php echo $quizzes; ?></h3>
            <p>Quiz Questions</p>
        </div>
        <div class="stat-card">
            <h3><?php echo $results; ?></h3>
            <p>Quiz Submitted</p>
        </div>
    </div>

    <div class="dashboard-btns">
        <a href="add-lesson.php">Add Lesson</a>
        <a href="add-quiz.php">Add Quiz</a>
        <a href="view-results.php">View Student Results</a>
        <a href="courses.php">View Courses</a>
        <a href="logout.php">Logout</a>
    </div>
</div>

<?php include 'footer.php'; ?>