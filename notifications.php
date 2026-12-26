<?php
include 'header.php';

if (!isset($_SESSION['user_id']) || ($_SESSION['user_role'] != 'student' && $_SESSION['user_role'] != 'instructor')) {
    echo "<script>alert('Only student and instructor can see notifications.'); window.location='login.php';</script>";
    exit;
}

$user_id = (int)$_SESSION['user_id'];
$notifications = mysqli_query($conn, "SELECT * FROM notifications WHERE user_id = $user_id ORDER BY id DESC");
?>

<div class="dashboard-box">
    <h2>🔔 My Notifications</h2>

    <?php if (mysqli_num_rows($notifications) == 0) { ?>
        <p>Abhi koi notification nahi hai.</p>
    <?php } else { while ($row = mysqli_fetch_assoc($notifications)) { ?>
        <div class="notification-box">
            <p><?php echo $row['message']; ?></p>
            <small><?php echo $row['created_at']; ?></small>
        </div>
    <?php } } ?>
</div>

<?php
mysqli_query($conn, "UPDATE notifications SET is_read = 1 WHERE user_id = $user_id");
include 'footer.php';
?>