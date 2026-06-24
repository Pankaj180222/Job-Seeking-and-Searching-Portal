<?php
session_start();
require __DIR__ . "/config/db.php";

// Latest feedback
$fbStmt = $pdo->query("
  SELECT f.rating, u.name
  FROM feedback f
  JOIN users u ON u.id = f.user_id
  ORDER BY f.created_at DESC
  LIMIT 8
");
$feedbacks = $fbStmt->fetchAll(PDO::FETCH_ASSOC);
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KPRO GROUP - Find Your Dream Career</title>
    <link rel="stylesheet" href="assets/css/d.css">
    <style>
        .logo{height:40px}
        </style>

</head>
<body>
    <!-- Navigation -->
    <header class="navbar">
        <div class="container">
            <div class="nav-wrapper">
                <div class="logo">
                    <img src="assets/img/logo.jpg" class="logo" alt="KPR GROUP">
                    <span class="logo-text">KPRO GROUP</span>
                </div>
                <nav class="nav-links">
                    <a href="index.php">Find Jobs</a>
                    <a href="companies.php">Companies</a>
                    <a href="career_advice.php">Career Advice</a>
                    <a href="salaries.php">Salaries</a>
                    <a href="about.php">About Us</a>
                </nav>
                <div class="nav-actions">
                    <a href="auth/login.php" class="login-btn">Log in</a>
                    <a href="auth/register.php" class="btn-primary">Post a Job</a>
                </div>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <div class="hero-content">
                <span class="hero-badge">REVOLUTIONIZING RECRUITMENT</span>
                <h1 class="hero-title">
                    Find Your Dream<br>
                    <span class="highlight">Career at KPRO</span>
                </h1>
                <p class="hero-subtitle">
                    Connecting top global talent with industry-leading opportunities. Discover the<br>
                    role that defines your future.
                </p>
                
                <!-- Search Form -->
                <!-- <form action="jobs.php" method="GET" class="search-form">
                    <div class="search-wrapper">
                        <div class="search-input-group">
                            <span class="search-icon">🔍</span>
                            <input type="text" name="q" placeholder="Job Title, Keywords" class="search-input">
                        </div>
                        <div class="search-input-group">
                            <span class="search-icon">📍</span>
                            <input type="text" name="loc" placeholder="City, State, or Remote" class="search-input">
                        </div>
                        <button type="submit" class="btn-search">Search Jobs</button>
                    </div>
                </form> -->

                <div class="popular-searches">
                    Popular: <a href="#">UI Designer</a>, <a href="#">React Developer</a>, <a href="#">Marketing Lead</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Job Openings -->
    <section class="featured-jobs">
        <div class="container">
            <div class="section-header">
                <div>
                    <h2>Featured Job Openings</h2>
                    <p class="section-subtitle">The most sought-after positions at KPRO and partners.</p>
                </div>
                <a href="#" class="view-all">View all 1,200+ jobs →</a>
            </div>

            <div class="job-grid">
                <!-- Job Card 1 -->
                <div class="job-card">
                    <div class="job-header">
                        <div class="job-icon">💻</div>
                        <span class="job-badge">REMOTE</span>
                    </div>
                    <h3 class="job-title">Senior Software Engineer</h3>
                    <p class="job-company">KPRO GROUP • Tech Solutions</p>
                    <div class="job-meta">
                        <span class="salary">$120k - $180k</span>
                        <span class="job-type">Full-time</span>
                        <span class="employment-type">Equity</span>
                    </div>
                    <div class="job-actions">
                        <button class="btn-apply">Apply Now</button>
                        <button class="btn-save">🔖</button>
                    </div>
                </div>

                <!-- Job Card 2 -->
                <div class="job-card">
                    <div class="job-header">
                        <div class="job-icon">🎨</div>
                        <span class="job-badge job-badge-location">NEW YORK</span>
                    </div>
                    <h3 class="job-title">Lead Product Designer</h3>
                    <p class="job-company">KPRO GROUP • Design Lab</p>
                    <div class="job-meta">
                        <span class="salary">$110k - $145k</span>
                        <span class="job-type">Full-time</span>
                    </div>
                    <div class="job-actions">
                        <button class="btn-apply">Apply Now</button>
                        <button class="btn-save">🔖</button>
                    </div>
                </div>

                <!-- Job Card 3 -->
                <div class="job-card">
                    <div class="job-header">
                        <div class="job-icon">📊</div>
                        <span class="job-badge job-badge-hybrid">HYBRID</span>
                    </div>
                    <h3 class="job-title">Marketing Manager</h3>
                    <p class="job-company">KPRO GROUP • Growth Division</p>
                    <div class="job-meta">
                        <span class="salary">$90k - $130k</span>
                        <span class="job-type">Contract</span>
                    </div>
                    <div class="job-actions">
                        <button class="btn-apply">Apply Now</button>
                        <button class="btn-save">🔖</button>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!-- Feedback Section -->
<section class="featured-jobs">
  <div class="container">
    <div class="section-header">
      <div>
        <h2>User Feedback</h2>
        <p class="section-subtitle">Recent ratings from candidates using KPRO GROUP.</p>
      </div>
    </div>

    <div class="job-grid">
      <?php if(count($feedbacks) === 0): ?>
        <div class="job-card">
          <h3 class="job-title">No feedback yet</h3>
          <p class="job-company">Be the first to rate us from your dashboard.</p>
        </div>
      <?php else: ?>
        <?php foreach($feedbacks as $f): ?>
          <div class="job-card">
            <div class="job-header">
              <div class="job-icon">⭐</div>
              <span class="job-badge">RATING</span>
            </div>

            <h3 class="job-title"><?= htmlspecialchars($f['name']) ?></h3>

            <p class="job-company" style="font-size:18px;letter-spacing:2px;">
              <?php
                $r = (int)$f['rating'];
                echo str_repeat("★", $r) . str_repeat("☆", 5-$r);
              ?>
            </p>

            <div class="job-meta">
              <span class="job-type"><?= (int)$f['rating'] ?>/5</span>
            </div>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </div>
</section>





    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-brand">
                    <div class="logo">
                        <span class="logo-icon">📘</span>
                        <span class="logo-text">KPRO GROUP</span>
                    </div>
                    <p class="footer-tagline">
                        The global standard for career excellence.<br>
                        Helping thousands find their place in the<br>
                        future of work.
                    </p>
                </div>

                <div class="footer-links">
                    <h4>For Candidates</h4>
                    <ul>
                        <li><a href="companies.php">Browse Jobs</a></li>
                     
                        <li><a href="career_advice.php">Resume Tips</a></li>
                    </ul>
                </div>

      

                <div class="footer-links">
                    <h4>Support</h4>
                    <ul>
                        <li><a href="privacy-help.php">Help Center</a></li>
                        <li><a href="privacy-help.php">Privacy Policy</a></li>
                        <li><a href="contact.php">Contact Us</a></li>
                    </ul>
                </div>
            </div>

            <div class="footer-bottom">
                <p>© 2025 KPRO GROUP. All rights reserved.</p>
             
            </div>
        </div>
    </footer>
</body>
</html>