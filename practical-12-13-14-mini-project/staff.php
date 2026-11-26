<?php
require 'includes/db.php';
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrfToken = $_SESSION['csrf_token'];
$pageTitle = 'Staff | Department of Software Engineering';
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
            $errors[] = 'Invalid staff action.';
        } elseif ($action === 'update') {
            $values = [];
            foreach (['full_name', 'title', 'specialization', 'email'] as $field) {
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
                    'UPDATE staff SET full_name = ?, title = ?, specialization = ?, email = ? WHERE id = ?'
                );
                $stmt->bind_param(
                    'ssssi',
                    $values['full_name'],
                    $values['title'],
                    $values['specialization'],
                    $values['email'],
                    $id
                );
                $stmt->execute();
                header('Location: staff.php?status=updated');
                exit;
            }
            $edit = array_merge(['id' => $id], $values);
        } elseif ($action === 'delete') {
            $stmt = $conn->prepare('DELETE FROM staff WHERE id = ?');
            $stmt->bind_param('i', $id);
            $stmt->execute();
            header('Location: staff.php?status=deleted');
            exit;
        } else {
            $errors[] = 'Invalid staff action.';
        }
    }
}

if ($edit === null && isset($_GET['edit'])) {
    $editParam = $_GET['edit'];
    $editId = is_string($editParam)
        ? filter_var($editParam, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]])
        : false;
    if ($editId === false) {
        $errors[] = 'Invalid staff member.';
    } else {
        $stmt = $conn->prepare('SELECT id, full_name, title, specialization, email FROM staff WHERE id = ?');
        $stmt->bind_param('i', $editId);
        $stmt->execute();
        $edit = $stmt->get_result()->fetch_assoc();
        if ($edit === null) {
            $errors[] = 'That staff member could not be found.';
        }
    }
}

$statusMessages = [
    'created' => 'Staff member added.',
    'updated' => 'Staff member updated.',
    'deleted' => 'Staff member deleted.',
];
$status = $_GET['status'] ?? '';
if (!is_string($status)) {
    $status = '';
}
$staff = $conn->query('SELECT * FROM staff ORDER BY id');
include 'includes/header.php';
?>
<div class="page-heading">
  <h2>Staff Information</h2>
  <a class="btn" href="add-staff.php">Add Staff</a>
</div>
<?php if (isset($statusMessages[$status])): ?>
  <div class="alert success"><?= e($statusMessages[$status]) ?></div>
<?php endif; ?>
<?php if ($errors): ?>
  <div class="alert error"><?php foreach ($errors as $error): ?><div><?= e($error) ?></div><?php endforeach; ?></div>
<?php endif; ?>

<?php if ($edit !== null): ?>
  <div class="panel edit-panel">
    <h3>Edit Staff Member</h3>
    <form method="post" action="staff.php">
      <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
      <input type="hidden" name="id" value="<?= (int) $edit['id'] ?>">
      <input type="hidden" name="action" value="update">

      <label for="full_name">Full Name</label>
      <input type="text" id="full_name" name="full_name" maxlength="150" value="<?= e($edit['full_name']) ?>" required>

      <label for="title">Title</label>
      <input type="text" id="title" name="title" maxlength="100" value="<?= e($edit['title']) ?>" required>

      <label for="specialization">Specialization</label>
      <input type="text" id="specialization" name="specialization" maxlength="150" value="<?= e($edit['specialization']) ?>" required>

      <label for="email">Email</label>
      <input type="email" id="email" name="email" maxlength="150" value="<?= e($edit['email']) ?>" required>

      <button type="submit">Save Changes</button>
      <a class="btn btn-secondary" href="staff.php">Cancel</a>
    </form>
  </div>
<?php endif; ?>

<div class="table-wrap">
  <table class="data-table">
    <thead>
      <tr>
        <th scope="col">Name</th>
        <th scope="col">Title</th>
        <th scope="col">Specialization</th>
        <th scope="col">Email</th>
        <th scope="col">Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php if ($staff->num_rows === 0): ?>
        <tr><td colspan="5">No staff members are listed yet.</td></tr>
      <?php else: ?>
        <?php while ($member = $staff->fetch_assoc()): ?>
          <tr>
            <td><?= e($member['full_name']) ?></td>
            <td><?= e($member['title']) ?></td>
            <td><?= e($member['specialization']) ?></td>
            <td><a href="mailto:<?= e($member['email']) ?>"><?= e($member['email']) ?></a></td>
            <td>
              <div class="actions">
                <a class="btn btn-secondary" href="staff.php?edit=<?= (int) $member['id'] ?>">Edit</a>
                <form method="post" action="staff.php" onsubmit="return confirm('Delete this staff member?');">
                  <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
                  <input type="hidden" name="id" value="<?= (int) $member['id'] ?>">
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
