<?php include 'header.php'; ?>

<?php
$id = 0;
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
}

$sql = "SELECT courses.*, categories.name AS category_name 
        FROM courses 
        LEFT JOIN categories ON courses.category_id = categories.id 
        WHERE courses.id = $id";
$result = mysqli_query($conn, $sql);

if (!$result) {
    $result = mysqli_query($conn, "SELECT * FROM courses WHERE id = $id");
}

$row = $result ? mysqli_fetch_assoc($result) : null;

if (!$row) {
    echo "<section class='section'><h2>Course <span>Not Found</span></h2><p class='sub'>This course was not found.</p><p style='text-align:center'><a href='courses.php' class='details-btn'>Back to Courses</a></p></section>";
    include 'footer.php';
    exit;
}

$lessons = mysqli_query($conn, "SELECT * FROM lessons WHERE course_id = $id ORDER BY lesson_order ASC");
?>

<section class="details-hero">
  <div class="details-text">
    <span class="cat-badge"><?php echo $row['category_name'] ?? $row['category'] ?? 'Course'; ?></span>
    <h1><?php echo $row['title']; ?></h1>
    <p><?php echo $row['description'] ?? 'Complete practical course with projects, assignments and certificate.'; ?></p>

    <div class="details-meta">
      <span><i class="fa-solid fa-star" style="color:#f59e0b"></i> <?php echo $row['rating'] ?? '4.8'; ?> Rating</span>
      <span><i class="fa-regular fa-clock"></i> <?php echo $row['duration'] ?? '40 Hours'; ?></span>
      <span><i class="fa-solid fa-signal"></i> <?php echo $row['level'] ?? 'Beginner'; ?></span>
      <span><i class="fa-solid fa-user-tie"></i> <?php echo $row['instructor'] ?? $row['instructor_name'] ?? 'Expert Instructor'; ?></span>
    </div>
  </div>

  <div class="details-card">
    <img src="<?php echo getCourseImage($row['title']); ?>" alt="<?php echo htmlspecialchars($row['title']); ?>">
    <div class="details-card-body">
      <h2>Rs. <?php echo number_format($row['price']); ?></h2>
      <a href="enroll.php?id=<?php echo $row['id']; ?>" class="enroll-btn">Enroll Now</a>
      <a href="courses.php" class="back-btn">Back to Courses</a>
      <p><i class="fa-solid fa-infinity"></i> Lifetime access</p>
      <p><i class="fa-solid fa-certificate"></i> Certificate of completion</p>
      <p><i class="fa-solid fa-mobile-screen"></i> Access on mobile and laptop</p>
      <p><i class="fa-solid fa-code"></i> Practical projects included</p>
    </div>
  </div>
</section>

<section class="section details-section">
  <div class="details-box">
    <h2>What You Will <span>Learn</span></h2>
    <ul class="learn-list">
      <li><i class="fa-solid fa-circle-check"></i> Complete concepts from basics to advanced</li>
      <li><i class="fa-solid fa-circle-check"></i> Real world practical projects</li>
      <li><i class="fa-solid fa-circle-check"></i> Assignments and practice tasks</li>
      <li><i class="fa-solid fa-circle-check"></i> Preparation for interviews and jobs</li>
      <li><i class="fa-solid fa-circle-check"></i> Certificate at the end of the course</li>
    </ul>
  </div>

  <div class="details-box">
    <h2>Course <span>Content</span></h2>
    <?php if ($lessons && mysqli_num_rows($lessons) > 0) { ?>
      <?php $no = 1; while ($lesson = mysqli_fetch_assoc($lessons)) { ?>
        <?php $link = $lesson['video_url'] ?? $lesson['lecture_link'] ?? $lesson['link'] ?? $lesson['url'] ?? ''; ?>
        <?php if ($link != '') { ?>
        <div class="lesson">
          <span><?php echo str_pad($no, 2, '0', STR_PAD_LEFT); ?>. <?php echo $lesson['title']; ?></span>
          <span>
            <a href="<?php echo $link; ?>" target="_blank" class="lesson-watch">▶ Watch</a>
            <?php if (!empty($lesson['attachment'])) { ?>
              <a href="uploads/<?php echo $lesson['attachment']; ?>" target="_blank" class="lesson-watch">⬇ Notes</a>
            <?php } ?>
            <a href="complete-lesson.php?course_id=<?php echo $id; ?>&lesson_id=<?php echo $lesson['id']; ?>" class="lesson-done">✓ Complete</a>
          </span>
        </div>
        <?php } else { ?>
          <div class="lesson">
            <span><?php echo str_pad($no, 2, '0', STR_PAD_LEFT); ?>. <?php echo $lesson['title']; ?></span>
            <span>
              <?php if (!empty($lesson['attachment'])) { ?>
                <a href="uploads/<?php echo $lesson['attachment']; ?>" target="_blank" class="lesson-watch">⬇ Notes</a>
              <?php } else { ?>
                <i class="fa-solid fa-lock"></i>
              <?php } ?>
            </span>
          </div>
        <?php } ?>
      <?php $no++; } ?>
    <?php } else { ?>
      <div class="lesson"><span>01. Introduction</span><span>Preview</span></div>
      <div class="lesson"><span>02. Getting Started</span><span><i class="fa-solid fa-lock"></i></span></div>
      <div class="lesson"><span>03. Core Concepts</span><span><i class="fa-solid fa-lock"></i></span></div>
      <div class="lesson"><span>04. Practical Project</span><span><i class="fa-solid fa-lock"></i></span></div>
      <div class="lesson"><span>05. Final Assignment</span><span><i class="fa-solid fa-lock"></i></span></div>
    <?php } ?>
  </div>
</section>

<?php include 'footer.php'; ?>