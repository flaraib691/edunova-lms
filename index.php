<?php include 'header.php'; ?>

<section class="hero">
  <div class="hero-text">
    <span class="badge">🔥 Pakistan's Premium Learning Platform</span>
    <h1>Learn Skills.<br><span>Build Future.</span></h1>
    <p>MERN Stack, Full Stack, AI, Cyber Security aur bohat kuch. Expert instructors ke sath video lessons, quizzes aur certificate ke sath seekho.</p>
    <form class="search-box" action="courses.php" method="GET">
      <input type="text" name="search" placeholder="Search courses... MERN, AI, Python">
      <button type="submit"><i class="fa-solid fa-magnifying-glass"></i> Search</button>
    </form>
    <div class="hero-stats">
      <div><h3>20+</h3><p>Courses</p></div>
      <div><h3>10</h3><p>Categories</p></div>
      <div><h3>10</h3><p>Instructors</p></div>
      <div><h3>60+</h3><p>Video Lessons</p></div>
    </div>
  </div>
  <div class="hero-img">
    <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?w=900" alt="Students Learning">
    <div class="float-card card1">🎓 Certificate Included</div>
    <div class="float-card card2">▶️ 60+ Video Lessons</div>
  </div>
</section>

<section class="section">
  <h2>Explore <span>Categories</span></h2>
  <p class="sub">Apni pasand ki category chuno aur seekhna shuru karo</p>
  <div class="category-grid">
    <?php
    $cats = mysqli_query($conn, "SELECT * FROM categories");
    while($cat = mysqli_fetch_assoc($cats)){
    ?>
    <a href="courses.php?category_id=<?php echo $cat['id']; ?>" class="category-card">
      <?php if($cat['is_trending']){ ?><span class="trending">🔥 Trending</span><?php } ?>
      <i class="<?php echo $cat['icon']; ?>"></i>
      <h3><?php echo $cat['name']; ?></h3>
      <p>View Courses →</p>
    </a>
    <?php } ?>
  </div>
</section>

<section class="section">
  <h2>Popular <span>Courses</span></h2>
  <p class="sub">Sab se zyada pasand kiye jane wale courses</p>
  <div class="course-grid">
    <?php
    $courses = mysqli_query($conn, "SELECT courses.*, categories.name AS category_name, users.name AS instructor_name FROM courses JOIN categories ON courses.category_id = categories.id JOIN users ON courses.instructor_id = users.id LIMIT 6");
    while($course = mysqli_fetch_assoc($courses)){
    ?>
    <div class="course-card">
      <img src="<?php echo getCourseImage($course['title']); ?>" alt="Course">
      <div class="course-body">
        <span class="cat-badge"><?php echo $course['category_name']; ?></span>
        <h3><?php echo $course['title']; ?></h3>
        <p>By <?php echo $course['instructor_name']; ?></p>
        <p>⭐ <?php echo $course['rating']; ?> &nbsp; ⏱ <?php echo $course['duration']; ?> &nbsp; 📊 <?php echo $course['level']; ?></p>
        <div class="course-footer">
          <strong>Rs. <?php echo number_format($course['price']); ?></strong>
          <a href="course-details.php?id=<?php echo $course['id']; ?>">View Details</a>
        </div>
      </div>
    </div>
    <?php } ?>
  </div>
</section>

<?php include 'footer.php'; ?>