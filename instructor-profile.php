<?php
include 'header.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 1;
$result = mysqli_query($conn, "SELECT * FROM instructors WHERE id = $id");
$ins = mysqli_fetch_assoc($result);

if(!$ins){
    echo "<h2 style='text-align:center;padding:60px'>Instructor not found</h2>";
    include 'footer.php';
    exit;
}

$subject = $ins['title'] ?? 'Expert Instructor';
$rating = $ins['rating'] ?? '4.9';
$bio = $ins['bio'] ?? 'Experienced instructor with practical teaching skills.';
$letter = strtoupper(substr($ins['name'], 0, 1));
$firstName = explode(' ', $ins['name'])[0];
$lecture = "https://www.youtube.com/results?search_query=" . urlencode($subject . " full course lecture");

$s = strtolower($subject);
if(strpos($s,'web') !== false) $where = "title LIKE '%web%' OR title LIKE '%html%' OR title LIKE '%php%' OR title LIKE '%javascript%' OR title LIKE '%mern%' OR title LIKE '%full stack%'";
elseif(strpos($s,'python') !== false) $where = "title LIKE '%python%'";
elseif(strpos($s,'security') !== false) $where = "title LIKE '%security%' OR title LIKE '%hacking%' OR title LIKE '%network%' OR title LIKE '%cyber%'";
elseif(strpos($s,'ui') !== false) $where = "title LIKE '%ui%' OR title LIKE '%figma%' OR title LIKE '%design%'";
elseif(strpos($s,'data') !== false) $where = "title LIKE '%data%' OR title LIKE '%power bi%' OR title LIKE '%machine%'";
elseif(strpos($s,'marketing') !== false) $where = "title LIKE '%marketing%' OR title LIKE '%seo%'";
elseif(strpos($s,'mobile') !== false) $where = "title LIKE '%mobile%' OR title LIKE '%flutter%' OR title LIKE '%android%'";
elseif(strpos($s,'english') !== false) $where = "title LIKE '%english%' OR title LIKE '%ielts%'";
else $where = "1";

$courses = mysqli_query($conn, "SELECT * FROM courses WHERE ($where) LIMIT 3");
if(mysqli_num_rows($courses) == 0){
    $courses = mysqli_query($conn, "SELECT * FROM courses ORDER BY RAND() LIMIT 3");
}
?>

<section class="prof-hero">
    <div class="prof-avatar"><?php echo $letter; ?></div>
    <span class="teacher-subject"><?php echo $subject; ?></span>
    <h1><?php echo $ins['name']; ?></h1>
    <p class="prof-rating">⭐ <?php echo $rating; ?> Rating &nbsp;|&nbsp; 👨‍🎓 5,000+ Students &nbsp;|&nbsp; 📚 Expert Instructor</p>
    <p class="prof-bio"><?php echo $bio; ?></p>
    <div class="prof-btns">
        <a href="<?php echo $lecture; ?>" target="_blank" class="details-btn">▶ Watch Lecture</a>
        <a href="instructors.php" class="back-btn prof-back">← All Instructors</a>
    </div>
</section>

<section class="teacher-wrap">
    <h2 class="prof-heading">Courses by <?php echo $firstName; ?></h2>
    <div class="prof-grid">
    <?php while($course = mysqli_fetch_assoc($courses)) { ?>
        <div class="prof-course">
            <img src="<?php echo getCourseImage($course['title']); ?>" alt="<?php echo htmlspecialchars($course['title']); ?>">
            <div class="prof-course-body">
                <h3><?php echo $course['title']; ?></h3>
                <p>⭐ <?php echo $course['rating'] ?? '4.9'; ?> &nbsp;|&nbsp; <?php echo $course['level'] ?? 'Beginner'; ?></p>
                <h4><?php echo isset($course['price']) ? '$' . $course['price'] : ''; ?></h4>
                <a href="course-details.php?id=<?php echo $course['id']; ?>" class="details-btn">View Course</a>
            </div>
        </div>
    <?php } ?>
    </div>

    <h2 class="prof-heading">Free Lectures</h2>
    <div class="prof-lectures">
        <a class="lesson lesson-link" href="<?php echo $lecture; ?>" target="_blank"><span><i class="fa-solid fa-circle-play"></i> <?php echo $subject; ?> - Complete Lecture</span><span>Watch ▶</span></a>
        <a class="lesson lesson-link" href="https://www.youtube.com/results?search_query=<?php echo urlencode($subject . ' for beginners'); ?>" target="_blank"><span><i class="fa-solid fa-circle-play"></i> <?php echo $subject; ?> - For Beginners</span><span>Watch ▶</span></a>
        <a class="lesson lesson-link" href="https://www.youtube.com/results?search_query=<?php echo urlencode($subject . ' projects'); ?>" target="_blank"><span><i class="fa-solid fa-circle-play"></i> <?php echo $subject; ?> - Practical Projects</span><span>Watch ▶</span></a>
    </div>
</section>

<?php include 'footer.php'; ?>