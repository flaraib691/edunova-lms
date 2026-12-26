<?php
include 'header.php';

if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Please login first.'); window.location='login.php';</script>";
    exit;
}

$user_id = $_SESSION['user_id'];
$name = $_SESSION['user_name'];

$total = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM enrollments WHERE user_id = $user_id"))['c'];
$completed = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM enrollments WHERE user_id = $user_id AND progress >= 100"))['c'];
$quizzes = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM quiz_results WHERE user_id = $user_id"))['c'];

$courses = mysqli_query($conn, "SELECT courses.*, enrollments.progress FROM enrollments JOIN courses ON courses.id = enrollments.course_id WHERE enrollments.user_id = $user_id ORDER BY enrollments.id DESC");
?>

<section class="dash-wrap">
    <div class="dash-head">
        <div>
            <span class="teacher-badge">Student Dashboard</span>
            <h1>Welcome, <?php echo $name; ?> 👋</h1>
            <p>Continue your learning journey from where you left.</p>
        </div>
        <a href="logout.php" class="back-btn dash-logout">Logout</a>
    </div>

    <div class="dash-stats">
        <div><h2><?php echo $total; ?></h2><p>Enrolled Courses</p></div>
        <div><h2><?php echo $completed; ?></h2><p>Completed</p></div>
        <div><h2><?php echo $quizzes; ?></h2><p>Quizzes Attempted</p></div>
        <div><h2><?php echo $completed; ?></h2><p>Certificates</p></div>
    </div>

    <h2 class="prof-heading">My Courses</h2>

    <?php if (mysqli_num_rows($courses) == 0) { ?>
        <div class="dash-empty">
            <h3>You have not enrolled in any course yet</h3>
            <p>Explore our courses and start learning today.</p>
            <a href="courses.php" class="details-btn">Browse Courses</a>
        </div>
    <?php } else { ?>
        <div class="prof-grid">
        <?php while ($course = mysqli_fetch_assoc($courses)) { ?>
            <div class="prof-course">
                <div class="prof-course-body">
                    <h3><?php echo $course['title']; ?></h3>
                    <p>⭐ <?php echo $course['rating'] ?? '4.9'; ?> | <?php echo $course['level'] ?? 'Beginner'; ?></p>
                    <div class="progress-bar"><span style="width:<?php echo $course['progress']; ?>%"></span></div>
                    <p><?php echo $course['progress']; ?>% Completed</p>
                    <a href="course-details.php?id=<?php echo $course['id']; ?>" class="details-btn">Continue Learning</a>
                    <?php if ($course['progress'] >= 100) { ?>
                        <a href="certificate.php?course_id=<?php echo $course['id']; ?>" class="details-btn" style="margin-top:10px;">🎓 Download Certificate</a>
                    <?php } ?>
                    <a href="unenroll.php?id=<?php echo $course['id']; ?>" class="unenroll-btn" onclick="return confirm('Are you sure you want to remove this course?')">Remove Course</a>
                </div>
            </div>
        <?php } ?>
        </div>
    <?php } ?>
</section>

<?php include 'footer.php'; ?>