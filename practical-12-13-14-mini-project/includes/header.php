<?php
require_once __DIR__ . '/helpers.php';
// Each page sets $pageTitle before including this file
$current = basename($_SERVER['PHP_SELF']);
$links = [
    'index.php'      => 'Home',
    'about.php'      => 'About',
    'programmes.php'   => 'Academic Programmes',
    'staff.php'        => 'Staff',
    'students.php'     => 'Students',
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle ?? 'Department of Software Engineering') ?></title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <header class="site-header">
    <div class="wrap">
      <h1 class="logo">Department of Software Engineering</h1>
      <nav aria-label="Primary navigation">
        <?php foreach ($links as $file => $label): ?>
          <a href="<?= $file ?>" class="<?= $current === $file ? 'active' : '' ?>"><?= $label ?></a>
        <?php endforeach; ?>
      </nav>
      <a class="nav-contact <?= $current === 'contact.php' ? 'active' : '' ?>" href="contact.php">Contact Us</a>
    </div>
  </header>
  <main class="wrap">
