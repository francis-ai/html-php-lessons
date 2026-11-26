<?php
// Only accept form submissions
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.html');
    exit;
}

$name   = trim($_POST['name'] ?? '');
$scores = [
    'Score 1' => $_POST['score1'] ?? '',
    'Score 2' => $_POST['score2'] ?? '',
    'Score 3' => $_POST['score3'] ?? '',
];

// Validate input on the server (never trust the browser alone)
$errors = [];
if ($name === '') {
    $errors[] = 'Name is required.';
}
foreach ($scores as $label => $value) {
    if (!is_numeric($value) || $value < 0 || $value > 100) {
        $errors[] = "$label must be a number between 0 and 100.";
    }
}

if (!$errors) {
    $total   = array_sum($scores);
    $average = $total / count($scores);

    if     ($average >= 70) { $grade = 'A'; }
    elseif ($average >= 60) { $grade = 'B'; }
    elseif ($average >= 50) { $grade = 'C'; }
    elseif ($average >= 45) { $grade = 'D'; }
    else                    { $grade = 'F'; }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Result</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container">
    <h1>Result</h1>

    <?php if ($errors): ?>
      <div class="alert error">
        <?php foreach ($errors as $e): ?>
          <div><?= htmlspecialchars($e) ?></div>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <p><strong>Student:</strong> <?= htmlspecialchars($name) ?></p>
      <table>
        <tr><th>Score 1</th><th>Score 2</th><th>Score 3</th><th>Total</th><th>Average</th><th>Grade</th></tr>
        <tr>
          <td><?= $scores['Score 1'] ?></td>
          <td><?= $scores['Score 2'] ?></td>
          <td><?= $scores['Score 3'] ?></td>
          <td><?= $total ?></td>
          <td><?= number_format($average, 2) ?></td>
          <td><?= $grade ?></td>
        </tr>
      </table>
    <?php endif; ?>

    <a class="btn" href="index.html">Back</a>
  </div>
</body>
</html>
