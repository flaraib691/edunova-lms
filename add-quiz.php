<?php
include 'header.php';

if (!isset($_SESSION['user_id']) || ($_SESSION['user_role'] != 'admin' && $_SESSION['user_role'] != 'instructor')) {
    echo "<script>alert('Only admin and instructor can add quiz.'); window.location='login.php';</script>";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $course_id = (int)$_POST['course_id'];
    $lesson_id = (int)$_POST['lesson_id'];
    $marks = (int)$_POST['marks'];

    $questions = $_POST['question'];
    $total_questions = 0;

    for ($i = 0; $i < count($questions); $i++) {
        if (trim($questions[$i]) == '') continue;

        $question = mysqli_real_escape_string($conn, $questions[$i]);
        $a = mysqli_real_escape_string($conn, $_POST['option_a'][$i]);
        $b = mysqli_real_escape_string($conn, $_POST['option_b'][$i]);
        $c = mysqli_real_escape_string($conn, $_POST['option_c'][$i]);
        $d = mysqli_real_escape_string($conn, $_POST['option_d'][$i]);
        $correct = $_POST['correct_option'][$i];

        mysqli_query($conn, "INSERT INTO quizzes (course_id, lesson_id, question, option_a, option_b, option_c, option_d, correct_option, marks) VALUES ($course_id, $lesson_id, '$question', '$a', '$b', '$c', '$d', '$correct', $marks)");
        $total_questions++;
    }

    $course = mysqli_fetch_assoc(mysqli_query($conn, "SELECT title FROM courses WHERE id = $course_id"));
    $lesson = mysqli_fetch_assoc(mysqli_query($conn, "SELECT title, lesson_order FROM lessons WHERE id = $lesson_id"));
    $course_name = $course ? $course['title'] : "Course";
    $lesson_name = $lesson ? "Lecture " . $lesson['lesson_order'] . ": " . $lesson['title'] : "Lecture";

    $notification = mysqli_real_escape_string($conn, "New quiz assign ho gayi hai: $course_name - $lesson_name. Is quiz me $total_questions MCQs hain. My Quizzes me ja kar quiz do.");

    $students = mysqli_query($conn, "SELECT user_id FROM enrollments WHERE course_id = $course_id");
    while ($student = mysqli_fetch_assoc($students)) {
        $student_id = (int)$student['user_id'];
        mysqli_query($conn, "INSERT INTO notifications (user_id, message) VALUES ($student_id, '$notification')");
    }

    echo "<script>alert('Quiz added successfully! $total_questions MCQs add ho gaye, students ko notification bhej di hai.'); window.location='add-quiz.php';</script>";
    exit;
}

$courses = mysqli_query($conn, "SELECT id, title FROM courses");
$lessons = mysqli_query($conn, "SELECT id, course_id, title, lesson_order FROM lessons ORDER BY course_id, lesson_order");
?>

<div class="quiz-box">
    <h2>Add Quiz</h2>

    <form method="POST">
        <label>Select Course</label>
        <select name="course_id" id="course_id" class="quiz-input" required onchange="filterLectures()">
            <?php while ($course = mysqli_fetch_assoc($courses)) { ?>
                <option value="<?php echo $course['id']; ?>">
                    <?php echo $course['title']; ?>
                </option>
            <?php } ?>
        </select>

        <label>Select Lecture</label>
        <select name="lesson_id" id="lesson_id" class="quiz-input" required>
            <?php while ($lesson = mysqli_fetch_assoc($lessons)) { ?>
                <option value="<?php echo $lesson['id']; ?>" data-course="<?php echo $lesson['course_id']; ?>">
                    <?php echo 'Lecture ' . $lesson['lesson_order'] . ': ' . $lesson['title']; ?>
                </option>
            <?php } ?>
        </select>

        <label>Marks Per Question</label>
        <input type="number" name="marks" class="quiz-input" value="1" min="1" required>

        <div id="questions-box">
            <div class="question-block">
                <h3 class="question-title">Question 1</h3>

                <label>Question</label>
                <input type="text" name="question[]" class="quiz-input" required>

                <label>Option A</label>
                <input type="text" name="option_a[]" class="quiz-input" required>

                <label>Option B</label>
                <input type="text" name="option_b[]" class="quiz-input" required>

                <label>Option C</label>
                <input type="text" name="option_c[]" class="quiz-input" required>

                <label>Option D</label>
                <input type="text" name="option_d[]" class="quiz-input" required>

                <label>Correct Option</label>
                <select name="correct_option[]" class="quiz-input" required>
                    <option value="A">A</option>
                    <option value="B">B</option>
                    <option value="C">C</option>
                    <option value="D">D</option>
                </select>
            </div>
        </div>

        <button type="button" class="details-btn" onclick="addQuestion()">Add More Question</button>
        <button type="submit" class="details-btn">Add Quiz</button>
    </form>
</div>

<script>
function filterLectures() {
    var courseId = document.getElementById('course_id').value;
    var lectures = document.getElementById('lesson_id').options;
    var firstVisible = null;

    for (var i = 0; i < lectures.length; i++) {
        if (lectures[i].getAttribute('data-course') == courseId) {
            lectures[i].style.display = '';
            if (firstVisible === null) firstVisible = i;
        } else {
            lectures[i].style.display = 'none';
        }
    }

    if (firstVisible !== null) {
        document.getElementById('lesson_id').selectedIndex = firstVisible;
    }
}
filterLectures();

function addQuestion() {
    var box = document.getElementById('questions-box');
    var blocks = box.getElementsByClassName('question-block');
    var newBlock = blocks[0].cloneNode(true);

    var inputs = newBlock.getElementsByTagName('input');
    for (var i = 0; i < inputs.length; i++) {
        inputs[i].value = '';
    }
    newBlock.getElementsByTagName('select')[0].selectedIndex = 0;
    newBlock.getElementsByClassName('question-title')[0].innerText = 'Question ' + (blocks.length + 1);

    box.appendChild(newBlock);
}
</script>

<?php include 'footer.php'; ?>