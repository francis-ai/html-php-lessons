<?php
require 'includes/db.php';
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrfToken = $_SESSION['csrf_token'];
$pageTitle = 'Add Staff | Department of Software Engineering';
$errors = [];
$values = ['full_name' => '', 'title' => '', 'specialization' => '', 'email' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $postedToken = $_POST['csrf_token'] ?? '';
    if (!is_string($postedToken) || !hash_equals($csrfToken, $postedToken)) {
        $errors[] = 'Your session expired. Refresh the page and try again.';
    } else {
        foreach ($values as $field => $_) {
            $value = $_POST[$field] ?? '';
            $values[$field] = is_string($value) ? trim($value) : '';
            if ($values[$field] === '') {
                $errors[] = ucfirst(str_replace('_', ' ', $field)) . ' is required.';
            }
        }
        if ($values['email'] !== '' && !filter_var($values['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Enter a valid email address.';
        }

        if (!$errors) {
            $stmt = $conn->prepare(
                'INSERT INTO staff (full_name, title, specialization, email) VALUES (?, ?, ?, ?)'
            );
            $stmt->bind_param(
                'ssss',
                $values['full_name'],
                $values['title'],
                $values['specialization'],
                $values['email']
            );
            $stmt->execute();
            header('Location: staff.php?status=created');
            exit;
        }
    }
}
include 'includes/header.php';
?>
<h2>Add Staff Member</h2>
<?php if ($errors): ?>
  <div class="alert error"><?php foreach ($errors as $error): ?><div><?= e($error) ?></div><?php endforeach; ?></div>
<?php endif; ?>

<div class="panel edit-panel">
  <form method="post" action="add-staff.php">
    <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">

    <label for="full_name">Full Name</label>
    <input type="text" id="full_name" name="full_name" maxlength="150" value="<?= e($values['full_name']) ?>" required>

    <label for="title">Title</label>
    <input type="text" id="title" name="title" maxlength="100" value="<?= e($values['title']) ?>" required>

    <label for="specialization">Specialization</label>
    <input type="text" id="specialization" name="specialization" maxlength="150" value="<?= e($values['specialization']) ?>" required>

    <label for="email">Email</label>
    <input type="email" id="email" name="email" maxlength="150" value="<?= e($values['email']) ?>" required>

    <button type="submit">Add Staff Member</button>
    <a class="btn btn-secondary" href="staff.php">Cancel</a>
  </form>
</div>
<?php include 'includes/footer.php'; ?>
