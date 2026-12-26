<?php include 'header.php'; ?>

<?php
$search = "";
if (isset($_GET['search'])) {
    $search = mysqli_real_escape_string($conn, $_GET['search']);
}

$category_id = 0;
if (isset($_GET['category_id'])) {
    $category_id = intval($_GET['category_id']);
}

$sql = "SELECT courses.*, categories.name AS category_name 
        FROM courses 
        LEFT JOIN categories ON courses.category_id = categories.id
        WHERE 1=1";

if ($search != "") {
    $sql .= " AND courses.title LIKE '%$search%'";
}
if ($category_id > 0) {
    $sql .= " AND courses.category_id = $category_id";
}
$sql .= " ORDER BY courses.id DESC";
$result = mysqli_query($conn, $sql);

if (!$result) {
    $sql = "SELECT * FROM courses WHERE 1=1";
    if ($search != "") {
        $sql .= " AND title LIKE '%$search%'";
    }
    if ($category_id > 0) {
        $sql .= " AND category_id = $category_id";
    }
    $sql .= " ORDER BY id DESC";
    $result = mysqli_query($conn, $sql);
}
?>

<section class="page-hero">
  <h1>Our <span>Courses</span></h1>
  <p>Apni pasand ka course choose karo aur aaj se seekhna shuru karo.</p>
  <form method="GET" class="search-box page-search">
    <input type="text" name="search" placeholder="Search courses... MERN, React, Python" value="<?php echo htmlspecialchars($search); ?>">
    <button type="submit"><i class="fa-solid fa-magnifying-glass"></i> Search</button>
  </form>
</section>

<section class="section">
  <h2>All <span>Courses</span></h2>
  <p class="sub">Expert instructors ke sath practical courses</p>

  <div class="course-grid">
    <?php if ($result && mysqli_num_rows($result) > 0) { ?>
      <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <div class="course-card">
          <img src="<?php echo getCourseImage($row['title']); ?>" alt="<?php echo htmlspecialchars($row['title']); ?>">
          <div class="course-body">
            <span class="cat-badge"><?php echo $row['category_name'] ?? $row['category'] ?? 'Course'; ?></span>
            <h3><?php echo $row['title']; ?></h3>
            <p><?php echo $row['description'] ?? 'Complete practical course with projects.'; ?></p>
            <p>
              <i class="fa-solid fa-star" style="color:#f59e0b"></i>
              <?php echo $row['rating'] ?? '4.8'; ?> &nbsp;|&nbsp;
              <i class="fa-regular fa-clock"></i>
              <?php echo $row['duration'] ?? '40 Hours'; ?> &nbsp;|&nbsp;
              <?php echo $row['level'] ?? 'Beginner'; ?>
            </p>
            <div class="course-footer">
              <strong>Rs. <?php echo number_format($row['price']); ?></strong>
              <a href="course-details.php?id=<?php echo $row['id']; ?>">View Details</a>
            </div>
          </div>
        </div>
      <?php } ?>
    <?php } else { ?>
      <p style="text-align:center;grid-column:1/-1;">Is category me abhi koi course nahi mila.</p>
    <?php } ?>
  </div>
</section>

<?php include 'footer.php'; ?>