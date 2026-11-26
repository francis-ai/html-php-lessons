<?php
require 'config.php';

$errors = [];
$old = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fields = ['full_name', 'matric_no', 'email', 'phone', 'gender', 'department', 'dob'];
    foreach ($fields as $f) {
        $old[$f] = trim($_POST[$f] ?? '');
    }

    foreach ($fields as $f) {
        if ($old[$f] === '') {
            $errors[] = ucfirst(str_replace('_', ' ', $f)) . ' is required.';
        }
    }
    if ($old['email'] !== '' && !filter_var($old['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Enter a valid email address.';
    }
    if ($old['phone'] !== '' && !preg_match('/^[0-9]{11}$/', $old['phone'])) {
        $errors[] = 'Phone number must be 11 digits.';
    }
    if (!in_array($old['gender'], ['Male', 'Female'], true)) {
        $errors[] = 'Select a valid gender.';
    }

    if (!$errors) {
        try {
            // Prepared statement protects against SQL injection
            $stmt = $conn->prepare(
                'INSERT INTO students (full_name, matric_no, email, phone, gender, department, dob)
                 VALUES (?, ?, ?, ?, ?, ?, ?)'
            );
            $stmt->bind_param('sssssss',
                $old['full_name'], $old['matric_no'], $old['email'],
                $old['phone'], $old['gender'], $old['department'], $old['dob']
            );
            $stmt->execute();
            header('Location: index.php?msg=registered');
            exit;
        } catch (mysqli_sql_exception $e) {
            if ($e->getCode() === 1062) {
                $errors[] = 'A student with that matriculation number already exists.';
            } else {
                $errors[] = 'Could not save the record. Please try again.';
            }
        }
    }
}

function old($key, $old) { return htmlspecialchars($old[$key] ?? ''); }
$departments = ['Computer Science', 'Software Engineering', 'Information Technology', 'Cyber Security'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register Student</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container">
    <nav><a href="index.php">All Students</a><a href="register.php">Register Student</a></nav>
    <h1>Register Student</h1>

    <?php if ($errors): ?>
      <div class="alert error">
        <?php foreach ($errors as $e): ?><div><?= htmlspecialchars($e) ?></div><?php endforeach; ?>
      </div>
    <?php endif; ?>

    <form method="post" action="register.php">
      <label for="full_name">Full Name</label>
      <input type="text" id="full_name" name="full_name" value="<?= old('full_name', $old) ?>" required>

      <label for="matric_no">Matriculation Number</label>
      <input type="text" id="matric_no" name="matric_no" value="<?= old('matric_no', $old) ?>" required>

      <label for="email">Email Address</label>
      <input type="email" id="email" name="email" value="<?= old('email', $old) ?>" required>

      <label for="phone">Phone Number</label>
      <input type="tel" id="phone" name="phone" value="<?= old('phone', $old) ?>" pattern="[0-9]{11}" required>

      <label>Gender</label>
      <div class="radio-group">
        <?php foreach (['Male', 'Female'] as $g): ?>
          <label><input type="radio" name="gender" value="<?= $g ?>" <?= ($old['gender'] ?? '') === $g ? 'checked' : '' ?> required> <?= $g ?></label>
        <?php endforeach; ?>
      </div>

      <label for="department">Department</label>
      <select id="department" name="department" required>
        <option value="">-- Select department --</option>
        <?php foreach ($departments as $d): ?>
          <option <?= ($old['department'] ?? '') === $d ? 'selected' : '' ?>><?= $d ?></option>
        <?php endforeach; ?>
      </select>

      <label for="dob">Date of Birth</label>
      <input type="date" id="dob" name="dob" value="<?= old('dob', $old) ?>" required>

      <button type="submit">Register</button>
    </form>
  </div>
</body>
</html>
