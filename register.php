<?php
include 'header.php';

$message = "";

if (isset($_POST['register'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'] == 'instructor' ? 'instructor' : 'student';

    $check = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ?");
    mysqli_stmt_bind_param($check, "s", $email);
    mysqli_stmt_execute($check);
    mysqli_stmt_store_result($check);

    if (mysqli_stmt_num_rows($check) > 0) {
        $message = "This email is already registered. Please login.";
    } else {
        $stmt = mysqli_prepare($conn, "INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "ssss", $name, $email, $password, $role);
        if (mysqli_stmt_execute($stmt)) {
            echo "<script>alert('Account created successfully! Please login.'); window.location='login.php';</script>";
            exit;
        } else {
            $message = "Something went wrong. Please try again.";
        }
    }
}
?>

<section class="auth-wrap">
    <div class="auth-card">
        <span class="teacher-badge">Join EduNova</span>
        <h1>Create Account</h1>
        <p>Start learning with expert instructors today.</p>

        <?php if ($message) { ?>
            <div class="auth-error"><?php echo $message; ?></div>
        <?php } ?>

        <form method="POST">
            <label>Full Name</label>
            <input type="text" name="name" placeholder="Enter your name" required>

            <label>Email Address</label>
            <input type="email" name="email" placeholder="Enter your email" required>

            <label>Password</label>
            <input type="password" name="password" placeholder="Minimum 6 characters" required minlength="6">

            <label>I am a</label>
            <select name="role">
                <option value="student">Student</option>
                <option value="instructor">Instructor</option>
                 <option value="admin">Admin</option>
            </select>

            <button type="submit" name="register" class="auth-btn">Create Account</button>
        </form>

        <p class="auth-link">Already have an account? <a href="login.php">Login</a></p>
    </div>
</section>

<?php include 'footer.php'; ?>