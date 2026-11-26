<?php
require 'includes/db.php';
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrfToken = $_SESSION['csrf_token'];
$pageTitle = 'Add Programme | Department of Software Engineering';
$errors = [];
$values = ['name' => '', 'level' => '', 'duration' => '', 'description' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $postedToken = $_POST['csrf_token'] ?? '';
    if (!is_string($postedToken) || !hash_equals($csrfToken, $postedToken)) {
        $errors[] = 'Your session expired. Refresh the page and try again.';
    } else {
        foreach ($values as $field => $_) {
            $value = $_POST[$field] ?? '';
            $values[$field] = is_string($value) ? trim($value) : '';
            if ($values[$field] === '') {
                $errors[] = ucfirst($field) . ' is required.';
            }
        }

        if (!$errors) {
            $stmt = $conn->prepare(
                'INSERT INTO programmes (name, level, duration, description) VALUES (?, ?, ?, ?)'
            );
            $stmt->bind_param(
                'ssss',
                $values['name'],
                $values['level'],
                $values['duration'],
                $values['description']
            );
            $stmt->execute();
            header('Location: programmes.php?status=created');
            exit;
        }
    }
}
include 'includes/header.php';
?>
<h2>Add Academic Programme</h2>
<?php if ($errors): ?>
  <div class="alert error"><?php foreach ($errors as $error): ?><div><?= e($error) ?></div><?php endforeach; ?></div>
<?php endif; ?>

<div class="panel edit-panel">
  <form method="post" action="add-programme.php">
    <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">

    <label for="name">Programme Name</label>
    <input type="text" id="name" name="name" maxlength="150" value="<?= e($values['name']) ?>" required>

    <label for="level">Level</label>
    <input type="text" id="level" name="level" maxlength="50" value="<?= e($values['level']) ?>" required>

    <label for="duration">Duration</label>
    <input type="text" id="duration" name="duration" maxlength="50" value="<?= e($values['duration']) ?>" required>

    <label for="description">Description</label>
    <textarea id="description" name="description" rows="4" required><?= e($values['description']) ?></textarea>

    <button type="submit">Add Programme</button>
    <a class="btn btn-secondary" href="programmes.php">Cancel</a>
  </form>
</div>
<?php include 'includes/footer.php'; ?>
