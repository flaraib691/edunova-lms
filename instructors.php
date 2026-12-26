<?php
include 'header.php';
$result = mysqli_query($conn, "SELECT * FROM instructors");
?>

<section class="teacher-hero">
    <span class="teacher-badge">👨‍🏫 Our Expert Instructors</span>
    <h1>Learn From <span>Industry Experts</span></h1>
    <p>Meet our professional instructors who will guide you with practical skills, real projects and years of experience.</p>
</section>

<section class="teacher-stats">
    <div><h2>20+</h2><p>Expert Instructors</p></div>
    <div><h2>50,000+</h2><p>Happy Students</p></div>
    <div><h2>4.9 ⭐</h2><p>Average Rating</p></div>
    <div><h2>10+</h2><p>Categories</p></div>
</section>

<section class="teacher-wrap">
    <div class="teacher-grid">
    <?php while($ins = mysqli_fetch_assoc($result)) {
        $subject = $ins['title'] ?? 'Expert Instructor';
        $rating = $ins['rating'] ?? '4.9';
        $bio = $ins['bio'] ?? 'Experienced instructor with practical teaching skills.';
        $letter = strtoupper(substr($ins['name'], 0, 1));
        $lecture = "https://www.youtube.com/results?search_query=" . urlencode($subject . " full course lecture");
    ?>
        <div class="teacher-card">
            <div class="teacher-avatar"><?php echo $letter; ?></div>
            <span class="teacher-subject"><?php echo $subject; ?></span>
            <h3><?php echo $ins['name']; ?></h3>
            <p class="teacher-rating">⭐ <?php echo $rating; ?> Rating</p>
            <p class="teacher-bio"><?php echo substr($bio, 0, 90); ?>...</p>
            <div class="teacher-btns">
                <a href="instructor-profile.php?id=<?php echo $ins['id']; ?>" class="teacher-profile">View Profile</a>
                <a href="<?php echo $lecture; ?>" target="_blank" class="teacher-lecture">▶ Watch Lecture</a>
            </div>
        </div>
    <?php } ?>
    </div>
</section>

<section class="teacher-cta">
    <h2>Want to Become an Instructor?</h2>
    <p>Share your knowledge with thousands of students on EduNova.</p>
    <a href="contact.php" class="details-btn">Join EduNova</a>
</section>

<?php include 'footer.php'; ?>