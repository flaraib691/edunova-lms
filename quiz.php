<?php
include 'header.php';

if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Please login first.'); window.location='login.php';</script>";
    exit;
}

$user_id = $_SESSION['user_id'];
$course_id = isset($_GET['course_id']) ? (int)$_GET['course_id'] : 0;
$lesson_id = isset($_GET['lesson_id']) ? (int)$_GET['lesson_id'] : 0;

if ($course_id == 0) {
    $my_courses = mysqli_query($conn, "SELECT courses.id, courses.title FROM enrollments JOIN courses ON enrollments.course_id = courses.id WHERE enrollments.user_id = $user_id");
    ?>
    <div class="quiz-box">
        <h2>My Quizzes</h2><br>
        <?php if (mysqli_num_rows($my_courses) == 0) { ?>
            <p>You are not enrolled in any course yet.</p><br>
            <a href="courses.php" class="details-btn">View Courses</a>
        <?php } else { while ($course = mysqli_fetch_assoc($my_courses)) { ?>
            <div class="quiz-question">
                <p><b><?php echo $course['title']; ?></b></p><br>
                <a href="quiz.php?course_id=<?php echo $course['id']; ?>" class="details-btn">View Lecture Quizzes</a>
            </div>
        <?php } } ?>
    </div>
    <?php include 'footer.php'; exit;
}

$course = mysqli_fetch_assoc(mysqli_query($conn, "SELECT title FROM courses WHERE id = $course_id"));

$done = [];
$r = mysqli_query($conn, "SELECT lesson_id FROM lesson_progress WHERE user_id = $user_id AND course_id = $course_id");
while ($row = mysqli_fetch_assoc($r)) { $done[] = $row['lesson_id']; }

$lessons = [];
$r = mysqli_query($conn, "SELECT * FROM lessons WHERE course_id = $course_id ORDER BY lesson_order ASC");
while ($row = mysqli_fetch_assoc($r)) { $lessons[] = $row; }

if ($lesson_id == 0) {
    ?>
    <div class="quiz-box">
        <h2><?php echo $course ? $course['title'] : 'Course'; ?> - Lecture Quizzes</h2><br>
        <?php if (count($lessons) == 0) { ?>
            <p>No lectures in this course yet.</p>
        <?php } else { $prev_done = true; foreach ($lessons as $lesson) {
            $lid = $lesson['id'];
            $qcount = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM quizzes WHERE course_id = $course_id AND lesson_id = $lid"))['c'];
            $result_row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM quiz_results WHERE user_id = $user_id AND course_id = $course_id AND lesson_id = $lid ORDER BY id DESC LIMIT 1"));
            $unlocked = $prev_done;
        ?>
            <div class="quiz-question">
                <p><b>Lecture <?php echo $lesson['lesson_order']; ?>: <?php echo $lesson['title']; ?></b></p><br>
                <?php if ($result_row) { ?>
                    <p>✅ Attempted - Score: <?php echo $result_row['score']; ?> / <?php echo $result_row['total_questions']; ?></p>
                <?php } elseif (!$unlocked) { ?>
                    <p>🔒 Locked - Complete the previous lecture first.</p>
                <?php } elseif (!in_array($lid, $done)) { ?>
                    <p>🔒 Complete this lecture first.</p>
                <?php } elseif ($qcount == 0) { ?>
                    <p>No quiz assigned for this lecture yet.</p>
                <?php } else { ?>
                    <a href="quiz.php?course_id=<?php echo $course_id; ?>&lesson_id=<?php echo $lid; ?>" class="details-btn">Take Quiz</a>
                <?php } ?>
            </div>
        <?php $prev_done = in_array($lid, $done); } } ?>
        <br><a href="quiz.php" class="details-btn">Back to My Quizzes</a>
    </div>
    <?php include 'footer.php'; exit;
}

$lesson = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM lessons WHERE id = $lesson_id AND course_id = $course_id"));
if (!$lesson) { echo "<div class='quiz-box'><p>Lecture not found.</p></div>"; include 'footer.php'; exit; }

$questions = [];
$r = mysqli_query($conn, "SELECT * FROM quizzes WHERE course_id = $course_id AND lesson_id = $lesson_id");
while ($row = mysqli_fetch_assoc($r)) { $questions[] = $row; }

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $score = 0;
    foreach ($questions as $q) {
        if (isset($_POST['q'][$q['id']]) && $_POST['q'][$q['id']] == $q['correct_option']) { $score++; }
    }
    $total = count($questions);
    mysqli_query($conn, "INSERT INTO quiz_results (user_id, course_id, lesson_id, score, total_questions) VALUES ($user_id, $course_id, $lesson_id, $score, $total)");
    echo "<div class='quiz-box'><h2>Your Score: $score / $total</h2><br>";
    echo "<a href='quiz.php?course_id=$course_id' class='details-btn'>Back to Lecture Quizzes</a></div>";
    include 'footer.php'; exit;
}
?>

<div class="quiz-box">
    <h2>Lecture <?php echo $lesson['lesson_order']; ?>: <?php echo $lesson['title']; ?> Quiz</h2>
    <p>⚠️ Monitored Quiz: Do not switch tabs during the quiz.</p><br>
    <?php if (count($questions) == 0) { ?>
        <p>No quiz assigned for this lecture yet.</p><br>
        <a href="quiz.php?course_id=<?php echo $course_id; ?>" class="details-btn">Back</a>
    <?php } else { ?>
        <form method="POST">
            <?php $no = 1; foreach ($questions as $q) { ?>
                <div class="quiz-question">
                    <p><b><?php echo $no++; ?>. <?php echo $q['question']; ?></b></p>
                    <label><input type="radio" name="q[<?php echo $q['id']; ?>]" value="A" required> <?php echo $q['option_a']; ?></label>
                    <label><input type="radio" name="q[<?php echo $q['id']; ?>]" value="B"> <?php echo $q['option_b']; ?></label>
                    <label><input type="radio" name="q[<?php echo $q['id']; ?>]" value="C"> <?php echo $q['option_c']; ?></label>
                    <label><input type="radio" name="q[<?php echo $q['id']; ?>]" value="D"> <?php echo $q['option_d']; ?></label>
                </div>
            <?php } ?>
            <button type="submit" class="details-btn">Submit Quiz</button>
        </form>
    <?php } ?>
</div>

<script>
let warnings = 0;
document.addEventListener('visibilitychange', function() {
    if (document.hidden) {
        warnings++;
        alert('Warning ' + warnings + ': Tab switching is not allowed during monitored quiz!');
    }
});
</script>

<?php include 'footer.php'; ?>