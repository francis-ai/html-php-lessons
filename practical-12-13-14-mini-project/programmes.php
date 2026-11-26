<?php
require 'includes/db.php';
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrfToken = $_SESSION['csrf_token'];
$pageTitle = 'Academic Programmes | Department of Software Engineering';
$errors = [];
$edit = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $postedToken = $_POST['csrf_token'] ?? '';
    if (!is_string($postedToken) || !hash_equals($csrfToken, $postedToken)) {
        $errors[] = 'Your session expired. Refresh the page and try again.';
    } else {
        $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        $action = $_POST['action'] ?? '';

        if ($id === false || !is_string($action)) {
            $errors[] = 'Invalid programme action.';
        } elseif ($action === 'update') {
            $values = [];
            foreach (['name', 'level', 'duration', 'description'] as $field) {
                $value = $_POST[$field] ?? '';
                $values[$field] = is_string($value) ? trim($value) : '';
                if ($values[$field] === '') {
                    $errors[] = ucfirst($field) . ' is required.';
                }
            }

            if (!$errors) {
                $stmt = $conn->prepare(
                    'UPDATE programmes SET name = ?, level = ?, duration = ?, description = ? WHERE id = ?'
                );
                $stmt->bind_param(
                    'ssssi',
                    $values['name'],
                    $values['level'],
                    $values['duration'],
                    $values['description'],
                    $id
                );
                $stmt->execute();
                header('Location: programmes.php?status=updated');
                exit;
            }
            $edit = array_merge(['id' => $id], $values);
        } elseif ($action === 'delete') {
            $studentCountStmt = $conn->prepare('SELECT COUNT(*) FROM students WHERE programme_id = ?');
            $studentCountStmt->bind_param('i', $id);
            $studentCountStmt->execute();
            $studentCountStmt->bind_result($studentCount);
            $studentCountStmt->fetch();
            $studentCountStmt->close();

            if ($studentCount > 0) {
                $errors[] = 'This programme has registered students and cannot be deleted.';
            } else {
                $stmt = $conn->prepare('DELETE FROM programmes WHERE id = ?');
                $stmt->bind_param('i', $id);
                $stmt->execute();
                header('Location: programmes.php?status=deleted');
                exit;
            }
        } else {
            $errors[] = 'Invalid programme action.';
        }
    }
}

if ($edit === null && isset($_GET['edit'])) {
    $editParam = $_GET['edit'];
    $editId = is_string($editParam)
        ? filter_var($editParam, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]])
        : false;
    if ($editId === false) {
        $errors[] = 'Invalid programme.';
    } else {
        $stmt = $conn->prepare('SELECT id, name, level, duration, description FROM programmes WHERE id = ?');
        $stmt->bind_param('i', $editId);
        $stmt->execute();
        $edit = $stmt->get_result()->fetch_assoc();
        if ($edit === null) {
            $errors[] = 'That programme could not be found.';
        }
    }
}

$statusMessages = [
    'created' => 'Academic programme added.',
    'updated' => 'Programme updated.',
    'deleted' => 'Programme deleted.',
];
$status = $_GET['status'] ?? '';
if (!is_string($status)) {
    $status = '';
}
$programmes = $conn->query('SELECT * FROM programmes ORDER BY level DESC, name');
include 'includes/header.php';
?>
<div class="page-heading">
  <h2>Academic Programmes</h2>
  <a class="btn" href="add-programme.php">Add Programme</a>
</div>
<?php if (isset($statusMessages[$status])): ?>
  <div class="alert success"><?= e($statusMessages[$status]) ?></div>
<?php endif; ?>
<?php if ($errors): ?>
  <div class="alert error"><?php foreach ($errors as $error): ?><div><?= e($error) ?></div><?php endforeach; ?></div>
<?php endif; ?>

<?php if ($edit !== null): ?>
  <div class="panel edit-panel">
    <h3>Edit Programme</h3>
    <form method="post" action="programmes.php">
      <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
      <input type="hidden" name="id" value="<?= (int) $edit['id'] ?>">
      <input type="hidden" name="action" value="update">

      <label for="name">Programme Name</label>
      <input type="text" id="name" name="name" maxlength="150" value="<?= e($edit['name']) ?>" required>

      <label for="level">Level</label>
      <input type="text" id="level" name="level" maxlength="50" value="<?= e($edit['level']) ?>" required>

      <label for="duration">Duration</label>
      <input type="text" id="duration" name="duration" maxlength="50" value="<?= e($edit['duration']) ?>" required>

      <label for="description">Description</label>
      <textarea id="description" name="description" rows="4" required><?= e($edit['description']) ?></textarea>

      <button type="submit">Save Changes</button>
      <a class="btn btn-secondary" href="programmes.php">Cancel</a>
    </form>
  </div>
<?php endif; ?>

<div class="table-wrap">
  <table class="data-table">
    <thead>
      <tr>
        <th scope="col">Programme</th>
        <th scope="col">Level</th>
        <th scope="col">Duration</th>
        <th scope="col">Description</th>
        <th scope="col">Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php if ($programmes->num_rows === 0): ?>
        <tr><td colspan="5">No academic programmes are listed yet.</td></tr>
      <?php else: ?>
        <?php while ($programme = $programmes->fetch_assoc()): ?>
          <tr>
            <td><?= e($programme['name']) ?></td>
            <td><?= e($programme['level']) ?></td>
            <td><?= e($programme['duration']) ?></td>
            <td><?= e($programme['description']) ?></td>
            <td>
              <div class="actions">
                <a class="btn btn-secondary" href="programmes.php?edit=<?= (int) $programme['id'] ?>">Edit</a>
                <form method="post" action="programmes.php" onsubmit="return confirm('Delete this programme?');">
                  <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
                  <input type="hidden" name="id" value="<?= (int) $programme['id'] ?>">
                  <input type="hidden" name="action" value="delete">
                  <button class="btn btn-danger" type="submit">Delete</button>
                </form>
              </div>
            </td>
          </tr>
        <?php endwhile; ?>
      <?php endif; ?>
    </tbody>
  </table>
</div>
<?php include 'includes/footer.php'; ?>
