<?php
// about.php
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>About Us - KPRO GROUP</title>
  <link rel="stylesheet" href="assets/css/d.css">
  <style>
    .logo{height:40px}
    .page-hero{padding:70px 0 30px}
    .about-wrap{padding:30px 0 70px}
    .glass{
      background:rgba(255,255,255,.06);
      border:1px solid rgba(255,255,255,.10);
      border-radius:18px;
      padding:22px;
      backdrop-filter: blur(14px);
      box-shadow:0 30px 60px rgba(0,0,0,.25);
    }
    .about-grid{
      display:grid;
      grid-template-columns:1.2fr .8fr;
      gap:22px;
      margin-top:18px;
    }
    .muted{opacity:.78;line-height:1.7}
    .kpi-grid{
      display:grid;
      grid-template-columns:repeat(2,1fr);
      gap:14px;
      margin-top:14px;
    }
    .kpi{
      padding:16px;
      border-radius:16px;
      background:rgba(255,255,255,.05);
      border:1px solid rgba(255,255,255,.10);
    }
    .kpi h3{margin:0;font-size:22px}
    .kpi p{margin:6px 0 0;opacity:.75;font-size:13px}
    .pill{
      display:inline-flex;gap:8px;align-items:center;
      padding:8px 12px;border-radius:999px;
      background:rgba(22,119,255,.12);
      border:1px solid rgba(22,119,255,.28);
      font-weight:800;
      margin:6px 10px 0 0;
    }
    .card-list{display:grid;gap:14px;margin-top:14px}
    .mini-card{
      padding:16px;border-radius:16px;
      background:rgba(255,255,255,.05);
      border:1px solid rgba(255,255,255,.10);
    }
    .mini-card h4{margin:0 0 6px}
    .mini-card p{margin:0;opacity:.78;line-height:1.6}
    @media(max-width:980px){
      .about-grid{grid-template-columns:1fr}
      .kpi-grid{grid-template-columns:1fr}
    }
  </style>
</head>
<body>

<!-- Navigation (same as your index) -->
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
        <a href="about.php" class="active">About Us</a>
      </nav>

    
    </div>
  </div>
</header>

<!-- Hero -->
<section class="hero page-hero">
  <div class="container">
    <div class="hero-content">
      <span class="hero-badge">ABOUT KPRO GROUP</span>
      <h1 class="hero-title">
        Building Careers.<br>
        <span class="highlight">Connecting Talent.</span>
      </h1>
      <p class="hero-subtitle">
        KPRO GROUP is a modern job portal that helps candidates discover the right opportunities
        and helps employers hire faster — with a clean experience and powerful tools.
      </p>
    </div>
  </div>
</section>

<!-- About Content -->
<section class="about-wrap">
  <div class="container">
    <div class="glass">
      <h2 style="margin:0 0 10px;">Who we are</h2>
      <p class="muted" style="margin:0;">
        KPRO GROUP is designed for real hiring workflows: browse jobs, save jobs, upload resumes,
        apply in one click, and track application status. On the employer side, recruiters can post jobs,
        review applicants, view resumes, and shortlist candidates — all in one place.
      </p>

      <div style="margin-top:14px;">
        <span class="pill">⚡ Fast Applications</span>
        <span class="pill">🧾 Resume-first Hiring</span>
        <span class="pill">✅ Shortlisting</span>
        <span class="pill">🔍 Smart Search</span>
      </div>

      <div class="about-grid">
        <!-- Left -->
        <div>
          <div class="card-list">
            <div class="mini-card">
              <h4>Our mission</h4>
              <p>Make job discovery simple and hiring efficient — with premium UI and a reliable backend.</p>
            </div>

            <div class="mini-card">
              <h4>What makes us different</h4>
              <p>
                We focus on clean UX and real features that matter: quick apply, saved jobs,
                employer job CRUD, applicant tracking, and shortlist status visible to candidates.
              </p>
            </div>

            <div class="mini-card">
              <h4>Trusted experience</h4>
              <p>
                Our system is built using HTML/CSS/JS + PHP (PDO) + MySQL to keep it fast, portable,
                and easy to deploy on any hosting.
              </p>
            </div>
          </div>
        </div>

        <!-- Right -->
        <div>
          <div class="mini-card">
            <h4>Platform highlights</h4>
            <div class="kpi-grid">
              <div class="kpi">
                <h3>1 Click</h3>
                <p>Apply flow (resume check → submit)</p>
              </div>
              <div class="kpi">
                <h3>Secure</h3>
                <p>PDO + prepared statements</p>
              </div>
              <div class="kpi">
                <h3>Employer</h3>
                <p>Job CRUD + Applicant review</p>
              </div>
              <div class="kpi">
                <h3>Shortlist</h3>
                <p>Status updates shown to candidates</p>
              </div>
            </div>
          </div>

          <div class="mini-card" style="margin-top:14px;">
            <h4>Contact</h4>
            <p class="muted" style="margin:0;">
              Email: support@kprogroup.com<br>
              Hours: Mon–Sat, 10am–7pm
            </p>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- Footer (same structure as your index) -->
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
          <li><a href="job.php">Browse Jobs</a></li>
          <li><a href="career_advice.php">Career Advice</a></li>
          <li><a href="salaries.php">Salaries</a></li>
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
      <div class="social-links">
        <a href="#" aria-label="Web">🌐</a>
        <a href="#" aria-label="Share">🔗</a>
        <a href="#" aria-label="Email">✉️</a>
      </div>
    </div>
  </div>
</footer>

</body>
</html>
