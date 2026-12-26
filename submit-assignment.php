<?php
include 'header.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'student') {
    echo "<script>alert('Please login as student first.'); window.location='login.php';</script>";
    exit;
}

$user_id = (int)$_SESSION['user_id'];
$assignment_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$assignment = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT assignments.*, courses.title AS course_title, lessons.title AS lesson_title, lessons.lesson_order
     FROM assignments
     JOIN courses ON assignments.course_id = courses.id
     JOIN lessons ON assignments.lesson_id = lessons.id
     WHERE assignments.id = $assignment_id"));

if (!$assignment) {
    echo "<script>alert('Assignment not found.'); window.location='assignments.php';</script>";
    exit;
}

$already = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT id FROM submissions WHERE assignment_id = $assignment_id AND user_id = $user_id"));
if ($already) {
    echo "<script>alert('You have already submitted this assignment.'); window.location='assignments.php?course_id=" . $assignment['course_id'] . "';</script>";
    exit;
}

if (isset($_POST['submit_assignment'])) {
    $answer = trim($_POST['answer']);
    $live_link = trim($_POST['live_link']) != '' ? trim($_POST['live_link']) : null;
    $file_path = null;

    if (!empty($_FILES['assignment_file']['name'])) {
        if (!is_dir('uploads')) mkdir('uploads');
        $file_name = time() . '_' . basename($_FILES['assignment_file']['name']);
        $file_path = 'uploads/' . $file_name;
        move_uploaded_file($_FILES['assignment_file']['tmp_name'], $file_path);
    }

    if ($answer == '' && !$file_path && !$live_link) {
        echo "<script>alert('Please write your answer, upload a file, or paste your live link.');</script>";
    } else {
        $stmt = mysqli_prepare($conn, "INSERT INTO submissions (assignment_id, user_id, answer, file_path, live_link) VALUES (?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "iisss", $assignment_id, $user_id, $answer, $file_path, $live_link);

        if (mysqli_stmt_execute($stmt)) {
            $student = mysqli_fetch_assoc(mysqli_query($conn, "SELECT name FROM users WHERE id = $user_id"));
            $student_name = $student ? $student['name'] : "Student";
            $notification = mysqli_real_escape_string($conn, "$student_name ne assignment submit kar di hai: " . $assignment['title'] . " (" . $assignment['course_title'] . " - Lecture " . $assignment['lesson_order'] . "). Check karke marks do.");

            $instructors = mysqli_query($conn, "SELECT id FROM users WHERE role = 'instructor'");
            while ($instructor = mysqli_fetch_assoc($instructors)) {
                $instructor_id = (int)$instructor['id'];
                mysqli_query($conn, "INSERT INTO notifications (user_id, message) VALUES ($instructor_id, '$notification')");
            }

            echo "<script>alert('Assignment submitted successfully!'); window.location='assignments.php?course_id=" . $assignment['course_id'] . "';</script>";
            exit;
        } else {
            echo "<script>alert('Assignment could not be submitted.');</script>";
        }
    }
}
?>

<div class="quiz-box">
    <h2>Submit Assignment</h2>

    <p><b><?php echo htmlspecialchars($assignment['course_title']); ?></b></p>
    <p>Lecture <?php echo $assignment['lesson_order']; ?>: <?php echo htmlspecialchars($assignment['lesson_title']); ?></p>
    <p style="margin-top:15px;"><b><?php echo htmlspecialchars($assignment['title']); ?></b></p>
    <p><?php echo nl2br(htmlspecialchars($assignment['description'])); ?></p>
    <p style="margin-top:10px;">📊 Total Marks: <?php echo $assignment['total_marks']; ?>
    <?php if (!empty($assignment['due_date'])) { ?> &nbsp; ⏰ Due: <?php echo $assignment['due_date']; } ?></p>

    <form method="POST" enctype="multipart/form-data">
        <label>Your Answer</label>
        <textarea name="answer" class="quiz-input" rows="10" placeholder="Apna jawab yahan likho..."></textarea>

        <label>Live Link (code wale task ke liye)</label>
        <input type="url" name="live_link" class="quiz-input" placeholder="https://github.com/... ya apni website ka link paste karo">

        <label>Upload File (optional)</label>
        <input type="file" name="assignment_file" class="quiz-input">

        <button type="submit" name="submit_assignment" class="details-btn">Submit Assignment</button>
    </form>
</div>

<?php include 'footer.php'; ?>