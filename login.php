<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'header.php';

$message = "";

if (isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE email = ?");
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);

    if ($user && (password_verify($password, $user['password']) || $password === $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_role'] = $user['role'];

        if ($user['role'] == 'admin') {
            $page = 'admin-dashboard.php';
        } elseif ($user['role'] == 'instructor') {
            $page = 'instructor-dashboard.php';
        } else {
            $page = 'student-dashboard.php';
        }
        echo "<script>alert('Welcome back, " . $user['name'] . "!'); window.location='$page';</script>";
        exit;
    } else {
        $message = "Invalid email or password.";
    }
}
?>

<section class="auth-wrap">
    <div class="auth-card">
        <span class="teacher-badge">Welcome Back</span>
        <h1>Login</h1>
        <p>Login to continue your learning journey.</p>

        <?php if ($message) { ?>
            <div class="auth-error"><?php echo $message; ?></div>
        <?php } ?>

        <form method="POST">
            <label>Email Address</label>
            <input type="email" name="email" placeholder="Enter your email" required>

            <label>Password</label>
            <input type="password" name="password" placeholder="Enter your password" required>

            <button type="submit" name="login" class="auth-btn">Login</button>
        </form>

        <p class="auth-link">Don't have an account? <a href="register.php">Register</a></p>
    </div>
</section>

<?php include 'footer.php'; ?>