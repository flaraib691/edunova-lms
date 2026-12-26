<?php
include 'header.php';

if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Please login first.'); window.location='login.php';</script>";
    exit;
}

$user_id = (int)$_SESSION['user_id'];
$course_id = (int)$_GET['course_id'];
$name = $_SESSION['user_name'];

$check = mysqli_fetch_assoc(mysqli_query($conn, "SELECT courses.title, enrollments.progress FROM enrollments JOIN courses ON courses.id = enrollments.course_id WHERE enrollments.user_id = $user_id AND enrollments.course_id = $course_id"));

if (!$check || $check['progress'] < 100) {
    echo "<script>alert('Pehle course 100% complete karo, phir certificate milega.'); window.location='student-dashboard.php';</script>";
    exit;
}

$course_name = $check['title'];
$date = date('d F Y');
?>

<section class="dash-wrap">
    <div class="certificate-box">
        <p class="certificate-icon">🎓</p>
        <h1 class="certificate-title">Certificate of Completion</h1>
        <p class="certificate-text">This certificate is proudly presented to</p>
        <h2 class="certificate-name"><?php echo $name; ?></h2>
        <p class="certificate-text">for successfully completing the course<br><strong class="certificate-course"><?php echo $course_name; ?></strong></p>
        <p class="certificate-date">Date: <?php echo $date; ?></p>
        <p class="certificate-brand">EduNova</p>
    </div>

    <div class="no-print certificate-btns">
        <button onclick="window.print()" class="details-btn">Download / Print Certificate</button>
        <a href="student-dashboard.php" class="back-btn">Back to Dashboard</a>
    </div>
</section>

<?php include 'footer.php'; ?>