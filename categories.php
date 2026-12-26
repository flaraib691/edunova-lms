<?php include 'header.php'; ?>
<?php
$sql = "SELECT categories.*, COUNT(courses.id) AS total_courses
        FROM categories
        LEFT JOIN courses ON courses.category_id = categories.id
        GROUP BY categories.id
        ORDER BY categories.id ASC";
$result = mysqli_query($conn, $sql);

if (!$result) {
    $result = mysqli_query($conn, "SELECT * FROM categories ORDER BY id ASC");
}

function categoryIcon($name) {
    $name = strtolower($name);
    if (strpos($name, 'web') !== false) return 'fa-solid fa-code';
    if (strpos($name, 'design') !== false) return 'fa-solid fa-pen-nib';
    if (strpos($name, 'business') !== false) return 'fa-solid fa-briefcase';
    if (strpos($name, 'marketing') !== false) return 'fa-solid fa-bullhorn';
    if (strpos($name, 'data') !== false) return 'fa-solid fa-chart-line';
    if (strpos($name, 'english') !== false || strpos($name, 'ielts') !== false || strpos($name, 'language') !== false) return 'fa-solid fa-language';
    if (strpos($name, 'mobile') !== false || strpos($name, 'app') !== false) return 'fa-solid fa-mobile-screen';
    if (strpos($name, 'ai') !== false) return 'fa-solid fa-robot';
    return 'fa-solid fa-graduation-cap';
}
?>

<section class="page-hero">
  <h1>Explore <span>Categories</span></h1>
  <p>Apni interest ki category choose karo aur uske best courses dekho.</p>
</section>

<section class="section">
  <h2>All <span>Categories</span></h2>
  <p class="sub">Har category me expert instructors ke practical courses</p>

  <div class="category-grid">
    <?php if ($result && mysqli_num_rows($result) > 0) { ?>
      <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <a href="courses.php?category_id=<?php echo $row['id']; ?>" class="category-card">
          <i class="<?php echo categoryIcon($row['name']); ?>"></i>
          <h3><?php echo $row['name']; ?></h3>
          <p><?php echo $row['total_courses'] ?? 0; ?> Courses</p>
        </a>
      <?php } ?>
    <?php } else { ?>
      <p style="text-align:center;grid-column:1/-1;">Abhi koi category nahi mili.</p>
    <?php } ?>
  </div>
</section>

<?php include 'footer.php'; ?>