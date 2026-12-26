<?php
include 'header.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'instructor') {
    echo "<script>alert('Only instructor can check assignments.'); window.location='login.php';</script>";
    exit;
}

// Marks aur feedback save karna
if (isset($_POST['give_marks'])) {
    $submission_id = (int)$_POST['submission_id'];
    $marks = (int)$_POST['marks'];
    $feedback = trim($_POST['feedback']);

    $submission = mysqli_fetch_assoc(mysqli_query($conn,
        "SELECT submissions.user_id, assignments.title, assignments.total_marks
         FROM submissions
         JOIN assignments ON submissions.assignment_id = assignments.id
         WHERE submissions.id = $submission_id"));

    if ($submission) {
        if ($marks < 0) $marks = 0;
        if ($marks > $submission['total_marks']) $marks = $submission['total_marks'];

        $stmt = mysqli_prepare($conn, "UPDATE submissions SET marks = ?, feedback = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "isi", $marks, $feedback, $submission_id);
        mysqli_stmt_execute($stmt);

        // Student ko notification
        $notification = mysqli_real_escape_string($conn, "Tumhari assignment check ho gayi hai: " . $submission['title'] . ". Marks: $marks/" . $submission['total_marks'] . ". Feedback: $feedback");
        $student_id = (int)$submission['user_id'];
        mysqli_query($conn, "INSERT INTO notifications (user_id, message) VALUES ($student_id, '$notification')");

        echo "<script>alert('Marks and feedback saved! Student ko notification bhej di hai.'); window.location='check-assignments.php';</script>";
        exit;
    }
}

$submissions = mysqli_query($conn,
    "SELECT submissions.*, users.name AS student_name, assignments.title AS assignment_title,
            assignments.total_marks, courses.title AS course_title, lessons.lesson_order, lessons.title AS lesson_title
     FROM submissions
     JOIN users ON submissions.user_id = users.id
     JOIN assignments ON submissions.assignment_id = assignments.id
     JOIN courses ON assignments.course_id = courses.id
     JOIN lessons ON assignments.lesson_id = lessons.id
     ORDER BY submissions.marks IS NOT NULL, submissions.id DESC");
?>

<div class="dashboard-box">
    <h2>📝 Check Assignments</h2>
    <p class="welcome">Students ki submit ki hui assignments yahan check karo.</p>

    <?php if (mysqli_num_rows($submissions) == 0) { ?>
        <p>Abhi kisi student ne assignment submit nahi ki.</p>
    <?php } ?>

    <?php while ($row = mysqli_fetch_assoc($submissions)) { ?>
        <div class="notification-box">
            <p><b><?php echo htmlspecialchars($row['student_name']); ?></b></p>
            <p><?php echo htmlspecialchars($row['course_title']); ?> - Lecture <?php echo $row['lesson_order']; ?>: <?php echo htmlspecialchars($row['lesson_title']); ?></p>
            <p><b><?php echo htmlspecialchars($row['assignment_title']); ?></b> (Total Marks: <?php echo $row['total_marks']; ?>)</p>
            <small>Submitted: <?php echo $row['submitted_at']; ?></small>

            <?php if (!empty($row['answer'])) { ?>
                <p style="margin-top:12px;"><b>Answer:</b><br><?php echo nl2br(htmlspecialchars($row['answer'])); ?></p>
            <?php } ?>

            <?php if (!empty($row['live_link'])) { ?>
                <p style="margin-top:10px;">🔗 <b>Live Link:</b> <a href="<?php echo htmlspecialchars($row['live_link']); ?>" target="_blank"><?php echo htmlspecialchars($row['live_link']); ?></a></p>
            <?php } ?>

            <?php if (!empty($row['file_path'])) { ?>
                <p style="margin-top:10px;">📎 <b>File:</b> <a href="<?php echo htmlspecialchars($row['file_path']); ?>" target="_blank">Open File</a></p>
            <?php } ?>

            <form method="POST" style="margin-top:15px;">
                <input type="hidden" name="submission_id" value="<?php echo $row['id']; ?>">

                <label><b>Marks</b></label>
                <input type="number" name="marks" class="quiz-input" min="0" max="<?php echo $row['total_marks']; ?>"
                       value="<?php echo $row['marks'] !== null ? $row['marks'] : ''; ?>" placeholder="Marks likho" required>

                <label><b>Feedback</b></label>
                <textarea name="feedback" class="quiz-input" rows="3" placeholder="Student ke liye feedback likho..."><?php echo htmlspecialchars($row['feedback'] ?? ''); ?></textarea>

                <button type="submit" name="give_marks" class="details-btn">
                    <?php echo $row['marks'] !== null ? 'Update Marks' : 'Give Marks'; ?>
                </button>
            </form>
        </div>
    <?php } ?>
</div>

<?php include 'footer.php'; ?>