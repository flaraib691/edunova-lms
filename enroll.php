<?php
include 'header.php';

if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Please login first to enroll.'); window.location='login.php';</script>";
    exit;
}

$user_id = $_SESSION['user_id'];
$course_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($course_id > 0) {
    $stmt = mysqli_prepare($conn, "INSERT IGNORE INTO enrollments (user_id, course_id) VALUES (?, ?)");
    mysqli_stmt_bind_param($stmt, "ii", $user_id, $course_id);
    mysqli_stmt_execute($stmt);

    if (mysqli_stmt_affected_rows($stmt) > 0) {
        $course = mysqli_fetch_assoc(mysqli_query($conn, "SELECT title FROM courses WHERE id = $course_id"));
        $msg = "You enrolled in " . $course['title'];
        $note = mysqli_prepare($conn, "INSERT INTO notifications (user_id, message) VALUES (?, ?)");
        mysqli_stmt_bind_param($note, "is", $user_id, $msg);
        mysqli_stmt_execute($note);
        echo "<script>alert('Enrolled successfully!'); window.location='student-dashboard.php';</script>";
    } else {
        echo "<script>alert('You are already enrolled in this course.'); window.location='student-dashboard.php';</script>";
    }
} else {
    echo "<script>window.location='courses.php';</script>";
}
exit;
?>