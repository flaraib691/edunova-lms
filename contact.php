<?php include 'header.php'; ?>

<?php
$success = "";
if (isset($_POST['send'])) {
    $success = "Thank you! Your message has been sent successfully.";
}
?>

<section class="page-hero">
  <span class="badge">Contact Us</span>
  <h1>Get in <span>Touch</span></h1>
  <p>Have a question about courses, enrollment or your account? Send us a message and we will reply soon.</p>
</section>

<section class="section contact-section">
  <div class="category-grid">
    <div class="category-card">
      <i class="fa-solid fa-envelope"></i>
      <h3>Email Us</h3>
      <p>sheikhhlaraibfatima@gmail.com</p>
    </div>
    <div class="category-card">
      <i class="fa-solid fa-phone"></i>
      <h3>Call Us</h3>
      <p>+92 312 8889768</p>
    </div>
    <div class="category-card">
      <i class="fa-solid fa-location-dot"></i>
      <h3>Location</h3>
      <p>Lahore, Pakistan</p>
    </div>
  </div>

  <div class="auth-card contact-card">
    <h1>Send Message</h1>
    <p>Fill the form below and we will contact you.</p>

    <?php if ($success != "") { ?>
      <div class="auth-error" style="background:#dcfce7;color:#166534"><?php echo $success; ?></div>
    <?php } ?>

    <form method="POST">
      <label>Your Name</label>
      <input type="text" name="name" placeholder="Enter your name" required>

      <label>Your Email</label>
      <input type="email" name="email" placeholder="Enter your email" required>

      <label>Subject</label>
      <input type="text" name="subject" placeholder="Enter subject" required>

      <label>Message</label>
      <textarea name="message" placeholder="Write your message" required></textarea>

      <button type="submit" name="send" class="auth-btn">Send Message</button>
    </form>
  </div>
</section>

<?php include 'footer.php'; ?>