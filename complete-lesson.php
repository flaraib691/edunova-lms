<?php
include 'header.php';

if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Please login first.'); window.location='login.php';</script>";
    exit;
}

$user_id = $_SESSION['user_id'];
$course_id = isset($_GET['course_id']) ? (int)$_GET['course_id'] : 0;
$lesson_id = isset($_GET['lesson_id']) ? (int)$_GET['lesson_id'] : 0;

$stmt = mysqli_prepare($conn, "INSERT IGNORE INTO lesson_progress (user_id, course_id, lesson_id) VALUES (?, ?, ?)");
mysqli_stmt_bind_param($stmt, "iii", $user_id, $course_id, $lesson_id);
mysqli_stmt_execute($stmt);
$newly_completed = mysqli_stmt_affected_rows($stmt) > 0;

$total = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM lessons WHERE course_id = $course_id"))['c'];
$done = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM lesson_progress WHERE user_id = $user_id AND course_id = $course_id"))['c'];
$progress = $total > 0 ? round(($done / $total) * 100) : 0;

// Har lecture complete hone par admin ke liye activity
if ($newly_completed) {
    $lesson = mysqli_fetch_assoc(mysqli_query($conn, "SELECT title, lesson_order FROM lessons WHERE id = $lesson_id"));
    $lesson_name = $lesson ? "Lecture " . $lesson['lesson_order'] . ": " . $lesson['title'] : "Lecture";
    $message = mysqli_real_escape_string($conn, "Completed $lesson_name");

    mysqli_query($conn, "INSERT INTO activities (user_id, course_id, lesson_id, type, message)
                         VALUES ($user_id, $course_id, $lesson_id, 'lesson_completed', '$message')");

    // Instructor ko notification ke student ne lecture complete kar liya, ab quiz aur assignment assign karo
    $student = mysqli_fetch_assoc(mysqli_query($conn, "SELECT name FROM users WHERE id = $user_id"));
    $course = mysqli_fetch_assoc(mysqli_query($conn, "SELECT title FROM courses WHERE id = $course_id"));
    $student_name = $student ? $student['name'] : "Student";
    $course_name = $course ? $course['title'] : "Course";

    $notification = mysqli_real_escape_string($conn, "$student_name ne $course_name ka $lesson_name complete kar liya hai. Ab is lecture ki quiz aur assignment assign karo.");

    $instructors = mysqli_query($conn, "SELECT id FROM users WHERE role = 'instructor'");
    while ($instructor = mysqli_fetch_assoc($instructors)) {
        $instructor_id = (int)$instructor['id'];
        mysqli_query($conn, "INSERT INTO notifications (user_id, message) VALUES ($instructor_id, '$notification')");
    }

    // Course ke sare lectures complete ho jayen to us ki bhi activity
    if ($total > 0 && $done == $total) {
        $message = mysqli_real_escape_string($conn, "Completed full course: $course_name");

        mysqli_query($conn, "INSERT INTO activities (user_id, course_id, lesson_id, type, message)
                             VALUES ($user_id, $course_id, $lesson_id, 'course_completed', '$message')");
    }
}

mysqli_query($conn, "UPDATE enrollments SET progress = $progress WHERE user_id = $user_id AND course_id = $course_id");

echo "<script>alert('Lesson completed! Your progress is $progress%'); window.location='course-details.php?id=$course_id';</script>";
exit;
?>