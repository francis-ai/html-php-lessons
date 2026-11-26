<?php
require 'includes/db.php';
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrfToken = $_SESSION['csrf_token'];
$pageTitle = 'Students | Department of Software Engineering';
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
            $errors[] = 'Invalid student action.';
        } elseif ($action === 'update') {
            $values = [];
            foreach (['full_name', 'matric_no', 'email', 'phone', 'gender', 'programme_id', 'dob'] as $field) {
                $value = $_POST[$field] ?? '';
                $values[$field] = is_string($value) ? trim($value) : '';
                if ($values[$field] === '') {
                    $errors[] = ucfirst(str_replace('_', ' ', $field)) . ' is required.';
                }
            }

            if ($values['email'] !== '' && !filter_var($values['email'], FILTER_VALIDATE_EMAIL)) {
                $errors[] = 'Enter a valid email address.';
            }
            if ($values['phone'] !== '' && !preg_match('/^[0-9]{11}$/', $values['phone'])) {
                $errors[] = 'Phone number must be 11 digits.';
            }
            if ($values['gender'] !== '' && !in_array($values['gender'], ['Male', 'Female'], true)) {
                $errors[] = 'Select a valid gender.';
            }

            $programmeId = false;
            if ($values['programme_id'] !== '') {
                $programmeId = filter_var(
                    $values['programme_id'],
                    FILTER_VALIDATE_INT,
                    ['options' => ['min_range' => 1]]
                );
                if ($programmeId === false) {
                    $errors[] = 'Select a valid programme.';
                } else {
                    $programmeStmt = $conn->prepare('SELECT id FROM programmes WHERE id = ?');
                    $programmeStmt->bind_param('i', $programmeId);
                    $programmeStmt->execute();
                    if (!$programmeStmt->get_result()->fetch_assoc()) {
                        $errors[] = 'Select a valid programme.';
                    }
                }
            }

            if ($values['dob'] !== '') {
                $dateMatches = preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $values['dob'], $dateParts);
                if (!$dateMatches || !checkdate((int) $dateParts[2], (int) $dateParts[3], (int) $dateParts[1])) {
                    $errors[] = 'Enter a valid date of birth.';
                }
            }

            $edit = array_merge(['id' => $id], $values);
            if (!$errors) {
                $stmt = $conn->prepare(
                    'UPDATE students
                     SET full_name = ?, matric_no = ?, email = ?, phone = ?, gender = ?, programme_id = ?, dob = ?
                     WHERE id = ?'
                );
                $fullName = $values['full_name'];
                $matricNo = $values['matric_no'];
                $email = $values['email'];
                $phone = $values['phone'];
                $gender = $values['gender'];
                $dateOfBirth = $values['dob'];
                $studentId = (int) $id;
                $stmt->bind_param(
                    'sssssisi',
                    $fullName,
                    $matricNo,
                    $email,
                    $phone,
                    $gender,
                    $programmeId,
                    $dateOfBirth,
                    $studentId
                );
                try {
                    $stmt->execute();
                    header('Location: students.php?status=updated');
                    exit;
                } catch (mysqli_sql_exception $e) {
                    if ($e->getCode() !== 1062) {
                        throw $e;
                    }
                    $errors[] = 'A student with that matriculation number already exists.';
                }
            }
        } elseif ($action === 'delete') {
            $stmt = $conn->prepare('DELETE FROM students WHERE id = ?');
            $stmt->bind_param('i', $id);
            $stmt->execute();
            header('Location: students.php?status=deleted');
            exit;
        } else {
            $errors[] = 'Invalid student action.';
        }
    }
}

if ($edit === null && isset($_GET['edit'])) {
    $editParam = $_GET['edit'];
    $editId = is_string($editParam)
        ? filter_var($editParam, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]])
        : false;
    if ($editId === false) {
        $errors[] = 'Invalid student record.';
    } else {
        $stmt = $conn->prepare(
            'SELECT id, full_name, matric_no, email, phone, gender, programme_id, dob
             FROM students WHERE id = ?'
        );
        $stmt->bind_param('i', $editId);
        $stmt->execute();
        $edit = $stmt->get_result()->fetch_assoc();
        if ($edit === null) {
            $errors[] = 'That student record could not be found.';
        }
    }
}

$statusMessages = [
    'updated' => 'Student record updated.',
    'deleted' => 'Student record deleted.',
];
$status = $_GET['status'] ?? '';
if (!is_string($status)) {
    $status = '';
}
$programmes = $conn->query('SELECT id, name FROM programmes ORDER BY name');
$students = $conn->query(
    'SELECT s.id, s.full_name, s.matric_no, s.email, s.phone, s.gender, s.programme_id, s.dob,
            p.name AS programme_name
     FROM students s
     INNER JOIN programmes p ON p.id = s.programme_id
     ORDER BY s.full_name, s.id'
);
include 'includes/header.php';
?>
<div class="page-heading">
  <h2>Student Records</h2>
  <a class="btn" href="register.php">Register a Student</a>
</div>
<?php if (isset($statusMessages[$status])): ?>
  <div class="alert success"><?= e($statusMessages[$status]) ?></div>
<?php endif; ?>
<?php if ($errors): ?>
  <div class="alert error"><?php foreach ($errors as $error): ?><div><?= e($error) ?></div><?php endforeach; ?></div>
<?php endif; ?>

<?php if ($edit !== null): ?>
  <div class="panel edit-panel">
    <h3>Edit Student Record</h3>
    <form method="post" action="students.php">
      <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
      <input type="hidden" name="id" value="<?= (int) $edit['id'] ?>">
      <input type="hidden" name="action" value="update">

      <label for="full_name">Full Name</label>
      <input type="text" id="full_name" name="full_name" maxlength="150" value="<?= e($edit['full_name']) ?>" required>

      <label for="matric_no">Matriculation Number</label>
      <input type="text" id="matric_no" name="matric_no" maxlength="30" value="<?= e($edit['matric_no']) ?>" required>

      <label for="email">Email Address</label>
      <input type="email" id="email" name="email" maxlength="150" value="<?= e($edit['email']) ?>" required>

      <label for="phone">Phone Number</label>
      <input type="tel" id="phone" name="phone" maxlength="20" pattern="[0-9]{11}" title="11 digits" value="<?= e($edit['phone']) ?>" required>

      <label for="gender">Gender</label>
      <select id="gender" name="gender" required>
        <option value="">-- Select gender --</option>
        <?php foreach (['Male', 'Female'] as $gender): ?>
          <option value="<?= e($gender) ?>" <?= $edit['gender'] === $gender ? 'selected' : '' ?>><?= e($gender) ?></option>
        <?php endforeach; ?>
      </select>

      <label for="programme_id">Programme</label>
      <select id="programme_id" name="programme_id" required>
        <option value="">-- Select programme --</option>
        <?php while ($programme = $programmes->fetch_assoc()): ?>
          <option value="<?= (int) $programme['id'] ?>" <?= (string) $edit['programme_id'] === (string) $programme['id'] ? 'selected' : '' ?>>
            <?= e($programme['name']) ?>
          </option>
        <?php endwhile; ?>
      </select>

      <label for="dob">Date of Birth</label>
      <input type="date" id="dob" name="dob" value="<?= e($edit['dob']) ?>" required>

      <button type="submit">Save Changes</button>
      <a class="btn btn-secondary" href="students.php">Cancel</a>
    </form>
  </div>
<?php endif; ?>

<div class="table-wrap">
  <table class="data-table students-table">
    <thead>
      <tr>
        <th scope="col">Full Name</th>
        <th scope="col">Matriculation Number</th>
        <th scope="col">Email</th>
        <th scope="col">Phone</th>
        <th scope="col">Gender</th>
        <th scope="col">Programme</th>
        <th scope="col">Date of Birth</th>
        <th scope="col">Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php if ($students->num_rows === 0): ?>
        <tr><td colspan="8">No students are registered yet.</td></tr>
      <?php else: ?>
        <?php while ($student = $students->fetch_assoc()): ?>
          <tr>
            <td><?= e($student['full_name']) ?></td>
            <td><?= e($student['matric_no']) ?></td>
            <td><a href="mailto:<?= e($student['email']) ?>"><?= e($student['email']) ?></a></td>
            <td><?= e($student['phone']) ?></td>
            <td><?= e($student['gender']) ?></td>
            <td><?= e($student['programme_name']) ?></td>
            <td><?= e($student['dob']) ?></td>
            <td>
              <div class="actions">
                <a class="btn btn-secondary" href="students.php?edit=<?= (int) $student['id'] ?>">Edit</a>
                <form method="post" action="students.php" onsubmit="return confirm('Delete this student record?');">
                  <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
                  <input type="hidden" name="id" value="<?= (int) $student['id'] ?>">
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
