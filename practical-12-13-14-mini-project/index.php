<?php
require 'includes/db.php';
$pageTitle = 'Home | Department of Software Engineering';

$counts = [
    'Programmes' => $conn->query('SELECT COUNT(*) FROM programmes')->fetch_row()[0],
    'Staff'      => $conn->query('SELECT COUNT(*) FROM staff')->fetch_row()[0],
    'Students'   => $conn->query('SELECT COUNT(*) FROM students')->fetch_row()[0],
];
include 'includes/header.php';
?>
<section class="hero home-hero">
  <div class="hero-copy">
    <p class="eyebrow">Department of Software Engineering</p>
    <h2>Ideas become impact.</h2>
    <p>Build the knowledge and practical skills to solve real problems in software, data and cybersecurity.</p>
    <div class="hero-actions">
      <a class="btn" href="register.php">Register as a Student</a>
      <a class="btn btn-outline" href="programmes.php">Explore Programmes</a>
    </div>
  </div>
  <aside class="hero-card" aria-label="Academic programmes">
    <span class="hero-card-label">Find your direction</span>
    <strong><?= e($counts['Programmes']) ?></strong>
    <p>academic programmes to explore</p>
    <a href="programmes.php">View all programmes <span aria-hidden="true">&rarr;</span></a>
  </aside>
</section>

<section class="home-overview" aria-labelledby="overview-title">
  <div class="section-heading">
    <div>
      <p class="eyebrow">Explore the department</p>
      <h2 id="overview-title">A place to learn and grow</h2>
    </div>
    <p>Meet our people, discover what you can study, and take your next step.</p>
  </div>
  <div class="grid stats-grid">
    <a class="stat-card" href="programmes.php">
      <span class="stat-value"><?= e($counts['Programmes']) ?></span>
      <span class="stat-label">Academic programmes</span>
      <span class="stat-link">Find a programme <span aria-hidden="true">&rarr;</span></span>
    </a>
    <a class="stat-card" href="staff.php">
      <span class="stat-value"><?= e($counts['Staff']) ?></span>
      <span class="stat-label">Staff members</span>
      <span class="stat-link">Meet the staff <span aria-hidden="true">&rarr;</span></span>
    </a>
    <a class="stat-card" href="register.php">
      <span class="stat-value"><?= e($counts['Students']) ?></span>
      <span class="stat-label">Registered students</span>
      <span class="stat-link">Join our community <span aria-hidden="true">&rarr;</span></span>
    </a>
  </div>
</section>
<?php include 'includes/footer.php'; ?>
