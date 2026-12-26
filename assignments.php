<?php include 'header.php'; ?>

<?php
if (!isset($_SESSION['user_id'])) {
    echo "<section class='section'><h2>Please <span>Login</span></h2><p class='sub'>Assignments dekhne ke liye pehle login karo.</p><p style='text-align:center'><a href='login.php' class='details-btn'>Login</a></p></section>";
    include 'footer.php';
    exit;
}

$user_id = intval($_SESSION['user_id']);
$course_id = isset($_GET['course_id']) ? (int)$_GET['course_id'] : 0;
?>

<section class="page-hero">
  <h1>My <span>Assignments</span></h1>
  <p>Tumhare enrolled courses ki assignments yahan show hongi.</p>
</section>

<section class="section">
  <div class="course-grid">
<?php
if ($course_id == 0) {
    $my_courses = mysqli_query($conn, "SELECT courses.id, courses.title FROM enrollments JOIN courses ON enrollments.course_id = courses.id WHERE enrollments.user_id = $user_id");
    if (mysqli_num_rows($my_courses) == 0) {
        echo "<p style='text-align:center;grid-column:1/-1;'>You are not enrolled in any course yet.</p>";
    } else {
        while ($course = mysqli_fetch_assoc($my_courses)) { ?>
          <div class="course-card">
            <img src="<?php echo getCourseImage($course['title']); ?>" alt="Assignment">
            <div class="course-body">
              <h3><?php echo htmlspecialchars($course['title']); ?></h3>
              <div class="course-footer">
                <strong>Assignments</strong>
                <a href="assignments.php?course_id=<?php echo $course['id']; ?>">View Lecture Assignments</a>
              </div>
            </div>
          </div>
        <?php }
    }
} else {
    $done = [];
    $r = mysqli_query($conn, "SELECT lesson_id FROM lesson_progress WHERE user_id = $user_id AND course_id = $course_id");
    while ($row = mysqli_fetch_assoc($r)) { $done[] = $row['lesson_id']; }

    $lessons = [];
    $r = mysqli_query($conn, "SELECT * FROM lessons WHERE course_id = $course_id ORDER BY lesson_order ASC");
    while ($row = mysqli_fetch_assoc($r)) { $lessons[] = $row; }

    if (count($lessons) == 0) {
        echo "<p style='text-align:center;grid-column:1/-1;'>No lectures in this course yet.</p>";
    } else {
        $prev_done = true;
        foreach ($lessons as $lesson) {
            $lid = $lesson['id'];
            $unlocked = $prev_done;

            $assignment = mysqli_fetch_assoc(mysqli_query($conn,
                "SELECT assignments.*, submissions.id AS submission_id, submissions.marks, submissions.feedback
                 FROM assignments
                 LEFT JOIN submissions ON submissions.assignment_id = assignments.id AND submissions.user_id = $user_id
                 WHERE assignments.course_id = $course_id AND assignments.lesson_id = $lid
                 ORDER BY assignments.id DESC LIMIT 1"));
            ?>
            <div class="course-card">
              <div class="course-body">
                <h3>Lecture <?php echo $lesson['lesson_order']; ?>: <?php echo htmlspecialchars($lesson['title']); ?></h3>

                <?php if (!$unlocked) { ?>
                  <p>🔒 Locked - Complete the previous lecture first.</p>

                <?php } elseif (!in_array($lid, $done)) { ?>
                  <p>🔒 Complete this lecture first.</p>

                <?php } elseif (!$assignment) { ?>
                  <p>No assignment assigned for this lecture yet.</p>

                <?php } else { ?>
                  <p><b><?php echo htmlspecialchars($assignment['title']); ?></b></p>
                  <p><?php echo htmlspecialchars($assignment['description']); ?></p>
                  <p>📊 Total Marks: <?php echo $assignment['total_marks'] ?? 10; ?>
                  <?php if (!empty($assignment['due_date'])) { ?> &nbsp; ⏰ Due: <?php echo $assignment['due_date']; ?><?php } ?></p>

                  <?php if (!empty($assignment['submission_id'])) { ?>
                    <p>✅ Submitted
                    <?php if ($assignment['marks'] !== null && $assignment['marks'] !== '') { ?>
                      &nbsp;|&nbsp; Marks: <?php echo $assignment['marks']; ?>/<?php echo $assignment['total_marks'] ?? 10; ?>
                    <?php } else { ?>
                      &nbsp;|&nbsp; Marks pending
                    <?php } ?></p>
                    <?php if (!empty($assignment['feedback'])) { ?>
                      <p>💬 <?php echo htmlspecialchars($assignment['feedback']); ?></p>
                    <?php } ?>
                  <?php } else { ?>
                    <p>⏳ Pending</p>
                    <div class="course-footer">
                      <strong>Not Submitted</strong>
                      <a href="submit-assignment.php?id=<?php echo $assignment['id']; ?>">Submit</a>
                    </div>
                  <?php } ?>
                <?php } ?>
              </div>
            </div>
            <?php
            $prev_done = in_array($lid, $done);
        }
    }
    echo "<p style='text-align:center;grid-column:1/-1;'><a href='assignments.php' class='details-btn'>Back to My Assignments</a></p>";
}
?>
  </div>
</section>

<?php include 'footer.php'; ?>