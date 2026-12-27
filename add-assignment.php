<?php
include 'header.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'instructor') {
    echo "<script>alert('Only instructor can add assignment.'); window.location='login.php';</script>";
    exit;
}

$selected_course = isset($_GET['course_id']) ? (int)$_GET['course_id'] : 0;
$selected_lesson = isset($_GET['lesson_id']) ? (int)$_GET['lesson_id'] : 0;

if (isset($_POST['add_assignment'])) {
    $course_id = (int)$_POST['course_id'];
    $lesson_id = (int)$_POST['lesson_id'];
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $due_date = $_POST['due_date'] != '' ? $_POST['due_date'] : null;
    $total_marks = (int)$_POST['total_marks'];

    $check = mysqli_query($conn, "SELECT id FROM lessons WHERE id = $lesson_id AND course_id = $course_id");

    if (mysqli_num_rows($check) == 0) {
        echo "<script>alert('Please select a lesson of the selected course.');</script>";
    } else {
        $stmt = mysqli_prepare($conn, "INSERT INTO assignments (course_id, lesson_id, title, description, due_date, total_marks) VALUES (?, ?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "iisssi", $course_id, $lesson_id, $title, $description, $due_date, $total_marks);

        if (mysqli_stmt_execute($stmt)) {
            // Send notification to all students of this course
            $course = mysqli_fetch_assoc(mysqli_query($conn, "SELECT title FROM courses WHERE id = $course_id"));
            $lesson = mysqli_fetch_assoc(mysqli_query($conn, "SELECT title, lesson_order FROM lessons WHERE id = $lesson_id"));
            $course_name = $course ? $course['title'] : "Course";
            $lesson_name = $lesson ? "Lecture " . $lesson['lesson_order'] . ": " . $lesson['title'] : "Lecture";

            $notification = mysqli_real_escape_string($conn, "A new assignment has been assigned: $title ($course_name - $lesson_name). Go to My Assignments to submit it.");

            $students = mysqli_query($conn, "SELECT user_id FROM enrollments WHERE course_id = $course_id");
            while ($student = mysqli_fetch_assoc($students)) {
                $student_id = (int)$student['user_id'];
                mysqli_query($conn, "INSERT INTO notifications (user_id, message) VALUES ($student_id, '$notification')");
            }

            echo "<script>alert('Assignment added successfully!'); window.location='instructor-dashboard.php';</script>";
            exit;
        } else {
            echo "<script>alert('Assignment could not be added.');</script>";
        }
    }
}

$courses = mysqli_query($conn, "SELECT id, title FROM courses ORDER BY title");
$lessons = mysqli_query($conn, "SELECT lessons.id, lessons.course_id, lessons.title, lessons.lesson_order, courses.title AS course_title FROM lessons JOIN courses ON lessons.course_id = courses.id ORDER BY courses.title, lessons.lesson_order");
?>

<div class="quiz-box">
    <h2>Add Assignment</h2>

    <form method="POST">
        <label>Select Course</label>
        <select name="course_id" class="quiz-input" required>
            <option value="">Select Course</option>
            <?php while ($course = mysqli_fetch_assoc($courses)) { ?>
                <option value="<?php echo $course['id']; ?>" <?php if ($course['id'] == $selected_course) echo 'selected'; ?>>
                    <?php echo $course['title']; ?>
                </option>
            <?php } ?>
        </select>

        <label>Select Lecture</label>
        <select name="lesson_id" class="quiz-input" required>
            <option value="">Select Lecture</option>
            <?php while ($lesson = mysqli_fetch_assoc($lessons)) { ?>
                <option value="<?php echo $lesson['id']; ?>" <?php if ($lesson['id'] == $selected_lesson) echo 'selected'; ?>>
                    <?php echo $lesson['course_title'] . ' - Lecture ' . $lesson['lesson_order'] . ': ' . $lesson['title']; ?>
                </option>
            <?php } ?>
        </select>

        <label>Assignment Title</label>
        <input type="text" name="title" class="quiz-input" placeholder="e.g. Lecture 1 Assignment" required>

        <label>Description</label>
        <textarea name="description" class="quiz-input" rows="4" placeholder="Write assignment instructions"></textarea>

        <label>Due Date</label>
        <input type="date" name="due_date" class="quiz-input">

        <label>Total Marks</label>
        <input type="number" name="total_marks" class="quiz-input" value="10" min="1" required>

        <button type="submit" name="add_assignment" class="details-btn">Add Assignment</button>
    </form>
</div>

<?php include 'footer.php'; ?>