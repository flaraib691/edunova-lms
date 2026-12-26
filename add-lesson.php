<?php
include 'header.php';

if (!isset($_SESSION['user_id']) || ($_SESSION['user_role'] != 'admin' && $_SESSION['user_role'] != 'instructor')) {
    echo "<script>alert('Only admin and instructor can add lesson.'); window.location='login.php';</script>";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $course_id = (int)$_POST['course_id'];
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $video_url = mysqli_real_escape_string($conn, $_POST['video_url']);
    $duration = mysqli_real_escape_string($conn, $_POST['duration']);

    $attachment = '';
    if (isset($_FILES['attachment']) && $_FILES['attachment']['error'] == 0) {
        if (!is_dir('uploads')) {
            mkdir('uploads');
        }
        $file_name = time() . '_' . basename($_FILES['attachment']['name']);
        move_uploaded_file($_FILES['attachment']['tmp_name'], 'uploads/' . $file_name);
        $attachment = mysqli_real_escape_string($conn, $file_name);
    }

    $row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COALESCE(MAX(lesson_order), 0) + 1 AS next_order FROM lessons WHERE course_id = $course_id"));
    $lesson_order = (int)$row['next_order'];

    mysqli_query($conn, "INSERT INTO lessons (course_id, title, video_url, duration, lesson_order, attachment) VALUES ($course_id, '$title', '$video_url', '$duration', $lesson_order, '$attachment')");

    $course = mysqli_fetch_assoc(mysqli_query($conn, "SELECT title FROM courses WHERE id = $course_id"));
    $course_name = $course ? $course['title'] : "Course";

    $notification = mysqli_real_escape_string($conn, "New lecture add ho gaya hai: $course_name - Lecture $lesson_order: $title");

    $students = mysqli_query($conn, "SELECT user_id FROM enrollments WHERE course_id = $course_id");
    while ($student = mysqli_fetch_assoc($students)) {
        $student_id = (int)$student['user_id'];
        mysqli_query($conn, "INSERT INTO notifications (user_id, message) VALUES ($student_id, '$notification')");
    }

    echo "<script>alert('Lesson added successfully! Lecture $lesson_order add ho gaya, students ko notification bhej di hai.'); window.location='add-lesson.php';</script>";
    exit;
}

$courses = mysqli_query($conn, "SELECT id, title FROM courses");
?>

<div class="quiz-box">
    <h2>Add Lesson</h2>

    <form method="POST" enctype="multipart/form-data">
        <label>Select Course</label>
        <select name="course_id" class="quiz-input" required>
            <?php while ($course = mysqli_fetch_assoc($courses)) { ?>
                <option value="<?php echo $course['id']; ?>">
                    <?php echo $course['title']; ?>
                </option>
            <?php } ?>
        </select>

        <label>Lecture Title</label>
        <input type="text" name="title" class="quiz-input" placeholder="e.g. Introduction to HTML" required>

        <label>Video URL</label>
        <input type="text" name="video_url" class="quiz-input" placeholder="YouTube video link paste karo">

        <label>Duration</label>
        <input type="text" name="duration" class="quiz-input" placeholder="e.g. 10:30">

        <label>Attachment (PDF Notes)</label>
        <input type="file" name="attachment" class="quiz-input">

        <button type="submit" class="details-btn">Add Lesson</button>
    </form>
</div>

<?php include 'footer.php'; ?>