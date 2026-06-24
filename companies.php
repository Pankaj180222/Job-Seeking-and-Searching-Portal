<?php
session_start();
require "config/db.php";

/**
 * Companies are derived from jobs posted by admin/employers.
 * We group by company + recruiter_email to show correct recruiter contact.
 */
$stmt = $pdo->query("
  SELECT 
    company,
    recruiter_email,
    COUNT(*) AS total_jobs,
    MAX(created_at) AS last_posted
  FROM jobs
  GROUP BY company, recruiter_email
  ORDER BY last_posted DESC
");
$companies = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Companies - KPRO GROUP</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<!-- NAVBAR (same style across site) -->
<header class="nav">
  <div style="display:flex;align-items:center;gap:12px;">
    <img src="assets/img/logo.jpg" class="logo" alt="KPR GROUP">
    <strong style="letter-spacing:.5px;">KPRO GROUP</strong>
  </div>

  <nav style="display:flex;gap:22px;align-items:center; padding:0 380px;">
    <a href="index.php">Find Jobs</a>
            <a href="companies.php">Companies</a>
                    <a href="career_advice.php">Career Advice</a>
  
    <a href="salaries.php" style="opacity:.75;">Salaries</a>
  </nav>


</header>

<!-- PAGE HEADER -->
<section class="hero" style="padding:70px 10% 30px; text-align:left;">
  <h1 style="font-size:44px;line-height:1.15;">Top <span>Companies</span></h1>
  <p style="opacity:.8;max-width:680px;margin-top:10px;">
    These companies are actively hiring on KPR. Contact the recruiter email directly for faster coordination.
  </p>
</section>

<!-- COMPANIES GRID -->
<section class="grid" style="grid-template-columns:repeat(3,1fr); padding-top:20px;">
  <?php if(empty($companies)): ?>
    <div class="card" style="grid-column:1/-1;">
      <h3>No companies yet</h3>
      <p style="opacity:.8;margin-top:8px;">Admin hasn’t posted jobs yet. Add jobs from Admin → Add Job.</p>
      <a class="btn" href="auth/login.php" style="display:inline-block;margin-top:14px;">Go to Login</a>
    </div>
  <?php endif; ?>

  <?php foreach($companies as $c): ?>
    <div class="card">
      <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:10px;">
        <div>
          <h3 style="margin-bottom:6px;"><?= htmlspecialchars($c['company']) ?></h3>
          <p style="opacity:.8;font-size:14px;">
            Recruiter: <strong><?= htmlspecialchars($c['recruiter_email']) ?></strong>
          </p>
        </div>

        <div style="background:rgba(22,119,255,.12); border:1px solid rgba(22,119,255,.35); padding:6px 10px; border-radius:999px; font-size:12px;">
          <?= (int)$c['total_jobs'] ?> Jobs
        </div>
      </div>

      <div style="margin-top:16px; display:flex; gap:10px; align-items:center;">
        <!-- View Jobs by Company -->
        <a class="btn" style="flex:1;text-align:center;" href="jobs.php?company=<?= urlencode($c['company']) ?>">
          View Jobs
        </a>

        <!-- Mail recruiter -->
        <a class="btn" style="background:rgba(255,255,255,.08);" href="mailto:<?= htmlspecialchars($c['recruiter_email']) ?>">
          Email
        </a>
      </div>

      <p style="opacity:.55;font-size:12px;margin-top:12px;">
        Last posted: <?= htmlspecialchars($c['last_posted']) ?>
      </p>
    </div>
  <?php endforeach; ?>
</section>

<script src="assets/js/app.js"></script>
</body>
</html>
