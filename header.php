<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>EduNova - Learn Skills. Build Future.</title>
<link rel="stylesheet" href="assets/css/style.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body>

<?php
$notification_count = 0;
if (isset($_SESSION['user_id']) && isset($_SESSION['user_role']) && $_SESSION['user_role'] == 'student') {
    $uid = (int)$_SESSION['user_id'];
    $result = mysqli_query($conn, "SELECT COUNT(*) AS c FROM notifications WHERE user_id = $uid AND is_read = 0");
    if ($result) {
        $notification_count = mysqli_fetch_assoc($result)['c'];
    }
}
?>

<nav class="navbar">
  <a href="index.php" class="logo">
    <img src="https://cdn-icons-png.flaticon.com/512/3135/3135755.png" alt="EduNova Logo">
    Edu<span>Nova</span>
  </a>
  <button class="menu-btn" id="menuBtn" type="button">☰</button>
  <ul class="nav-links" id="navLinks">
    <li><a href="index.php">Home</a></li>
    <li><a href="courses.php">Courses</a></li>
    <li><a href="categories.php">Categories</a></li>
    <li><a href="instructors.php">Instructors</a></li>
    <li><a href="about.php">About</a></li>
    <li><a href="contact.php">Contact</a></li>
    <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] == 'student') { ?>
      <li><a href="assignments.php">Assignments</a></li>
      <li><a href="quiz.php">Quizzes</a></li>
      <li><a href="notifications.php">🔔 Notifications<?php if ($notification_count > 0) { ?> (<?php echo $notification_count; ?>)<?php } ?></a></li>
    <?php } ?>
    <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] == 'instructor') { ?>
      <li><a href="add-assignment.php">Add Assignment</a></li>
      <li><a href="add-quiz.php">Add Quiz</a></li>
      <li><a href="check-assignments.php">Check Assignments</a></li>
      <li><a href="notifications.php">🔔 Notifications</a></li>
    <?php } ?>
    <li class="mobile-btns">
      <?php if (isset($_SESSION['user_id'])) { ?>
        <a href="logout.php" class="login-btn">Logout</a>
      <?php } else { ?>
        <a href="login.php" class="login-btn">Login</a>
        <a href="register.php" class="register-btn">Register</a>
      <?php } ?>
    </li>
  </ul>

  <div class="nav-btns">
    <?php if (isset($_SESSION['user_id'])) { ?>
      <a href="logout.php" class="login-btn">Logout</a>
    <?php } else { ?>
      <a href="login.php" class="login-btn">Login</a>
      <a href="register.php" class="register-btn">Register</a>
    <?php } ?>
  </div>
</nav>