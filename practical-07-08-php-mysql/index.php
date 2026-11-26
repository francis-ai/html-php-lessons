<?php
require 'config.php';

$result = $conn->query('SELECT * FROM students ORDER BY id DESC');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Student Records</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container">
    <nav><a href="index.php">All Students</a><a href="register.php">Register Student</a></nav>
    <h1>Registered Students</h1>

    <?php if (($_GET['msg'] ?? '') === 'registered'): ?>
      <div class="alert success">Student registered successfully.</div>
    <?php endif; ?>

    <table>
      <thead>
        <tr><th>#</th><th>Full Name</th><th>Matric No.</th><th>Email</th><th>Phone</th><th>Gender</th><th>Department</th><th>DOB</th></tr>
      </thead>
      <tbody>
        <?php if ($result->num_rows === 0): ?>
          <tr><td colspan="8">No students registered yet.</td></tr>
        <?php endif; ?>
        <?php $n = 1; while ($row = $result->fetch_assoc()): ?>
          <tr>
            <td><?= $n++ ?></td>
            <td><?= htmlspecialchars($row['full_name']) ?></td>
            <td><?= htmlspecialchars($row['matric_no']) ?></td>
            <td><?= htmlspecialchars($row['email']) ?></td>
            <td><?= htmlspecialchars($row['phone']) ?></td>
            <td><?= htmlspecialchars($row['gender']) ?></td>
            <td><?= htmlspecialchars($row['department']) ?></td>
            <td><?= htmlspecialchars($row['dob']) ?></td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</body>
</html>
