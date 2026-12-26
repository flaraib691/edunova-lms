<?php
include 'header.php';

if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Please login first.'); window.location='login.php';</script>";
    exit;
}

$user_id = $_SESSION['user_id'];
$course_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = mysqli_prepare($conn, "DELETE FROM enrollments WHERE user_id = ? AND course_id = ?");
mysqli_stmt_bind_param($stmt, "ii", $user_id, $course_id);
mysqli_stmt_execute($stmt);

$stmt2 = mysqli_prepare($conn, "DELETE FROM lesson_progress WHERE user_id = ? AND course_id = ?");
mysqli_stmt_bind_param($stmt2, "ii", $user_id, $course_id);
mysqli_stmt_execute($stmt2);

echo "<script>alert('Course removed successfully.'); window.location='student-dashboard.php';</script>";
exit;
?>