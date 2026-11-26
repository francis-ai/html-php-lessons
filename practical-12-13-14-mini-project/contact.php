<?php
require 'includes/db.php';
$pageTitle = 'Contact Us | Department of Software Engineering';

$errors = [];
$success = false;
$old = ['name' => '', 'email' => '', 'subject' => '', 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($old as $k => $_) {
        $old[$k] = trim($_POST[$k] ?? '');
        if ($old[$k] === '') {
            $errors[] = ucfirst($k) . ' is required.';
        }
    }
    if ($old['email'] !== '' && !filter_var($old['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Enter a valid email address.';
    }

    if (!$errors) {
        $stmt = $conn->prepare('INSERT INTO messages (name, email, subject, message) VALUES (?, ?, ?, ?)');
        $stmt->bind_param('ssss', $old['name'], $old['email'], $old['subject'], $old['message']);
        $stmt->execute();
        $success = true;
        $old = ['name' => '', 'email' => '', 'subject' => '', 'message' => ''];
    }
}
include 'includes/header.php';
?>
<h2>Contact Us</h2>
<div class="grid contact-layout">
  <div class="card">
    <h3>Get in touch</h3>
    <p><strong>Address:</strong><br>Department of Software Engineering,<br>University Campus, Nigeria</p>
    <p><strong>Email:</strong><br>csc.dept@example.edu</p>
    <p><strong>Phone:</strong><br>0800 000 0000</p>
  </div>

  <div class="panel">
    <?php if ($success): ?><div class="alert success">Thank you! Your message has been sent.</div><?php endif; ?>
    <?php if ($errors): ?>
      <div class="alert error"><?php foreach ($errors as $err): ?><div><?= e($err) ?></div><?php endforeach; ?></div>
    <?php endif; ?>

    <form method="post" action="contact.php">
      <label for="name">Your Name</label>
      <input type="text" id="name" name="name" value="<?= e($old['name']) ?>" required>

      <label for="email">Email</label>
      <input type="email" id="email" name="email" value="<?= e($old['email']) ?>" required>

      <label for="subject">Subject</label>
      <input type="text" id="subject" name="subject" value="<?= e($old['subject']) ?>" required>

      <label for="message">Message</label>
      <textarea id="message" name="message" rows="5" required><?= e($old['message']) ?></textarea>

      <button type="submit">Send Message</button>
    </form>
  </div>
</div>
<?php include 'includes/footer.php'; ?>
