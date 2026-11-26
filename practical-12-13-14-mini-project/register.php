<?php
require 'includes/db.php';
$pageTitle = 'Student Registration | Department of Software Engineering';

$errors = [];
$success = false;
$old = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fields = ['full_name', 'matric_no', 'email', 'phone', 'gender', 'programme_id', 'dob'];
    foreach ($fields as $f) {
        $old[$f] = trim($_POST[$f] ?? '');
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
            $stmt = $conn->prepare(
                'INSERT INTO students (full_name, matric_no, email, phone, gender, programme_id, dob)
                 VALUES (?, ?, ?, ?, ?, ?, ?)'
            );
            $programmeId = (int) $old['programme_id'];
            $stmt->bind_param('sssssis',
                $old['full_name'], $old['matric_no'], $old['email'],
                $old['phone'], $old['gender'], $programmeId, $old['dob']
            );
            $stmt->execute();
            $success = true;
            $old = [];
        } catch (mysqli_sql_exception $e) {
            $errors[] = $e->getCode() === 1062
                ? 'A student with that matriculation number already exists.'
                : 'Could not save your registration. Please check your details and try again.';
        }
    }
}

$programmes = $conn->query('SELECT id, name FROM programmes ORDER BY name');
include 'includes/header.php';
?>
<h2>Student Registration</h2>
<div class="panel">
  <?php if ($success): ?>
    <div class="alert success">Registration successful. Welcome to the department!</div>
  <?php endif; ?>
  <?php if ($errors): ?>
    <div class="alert error"><?php foreach ($errors as $err): ?><div><?= e($err) ?></div><?php endforeach; ?></div>
  <?php endif; ?>

  <form method="post" action="register.php">
    <label for="full_name">Full Name</label>
    <input type="text" id="full_name" name="full_name" value="<?= e($old['full_name'] ?? '') ?>" required>

    <label for="matric_no">Matriculation Number</label>
    <input type="text" id="matric_no" name="matric_no" value="<?= e($old['matric_no'] ?? '') ?>" required>

    <label for="email">Email Address</label>
    <input type="email" id="email" name="email" value="<?= e($old['email'] ?? '') ?>" required>

    <label for="phone">Phone Number</label>
    <input type="tel" id="phone" name="phone" value="<?= e($old['phone'] ?? '') ?>" pattern="[0-9]{11}" title="11 digits" required>

    <label>Gender</label>
    <div class="radio-group">
      <?php foreach (['Male', 'Female'] as $g): ?>
        <label><input type="radio" name="gender" value="<?= $g ?>" <?= ($old['gender'] ?? '') === $g ? 'checked' : '' ?> required> <?= $g ?></label>
      <?php endforeach; ?>
    </div>

    <label for="programme_id">Programme</label>
    <select id="programme_id" name="programme_id" required>
      <option value="">-- Select programme --</option>
      <?php while ($p = $programmes->fetch_assoc()): ?>
        <option value="<?= $p['id'] ?>" <?= ($old['programme_id'] ?? '') == $p['id'] ? 'selected' : '' ?>><?= e($p['name']) ?></option>
      <?php endwhile; ?>
    </select>

    <label for="dob">Date of Birth</label>
    <input type="date" id="dob" name="dob" value="<?= e($old['dob'] ?? '') ?>" required>

    <button type="submit">Register</button>
  </form>
</div>
<?php include 'includes/footer.php'; ?>
