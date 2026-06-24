<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Career Advice - KPR GROUP</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <style>
    /* Page-only polish (uses same theme) */
    .pill{
      display:inline-block;
      padding:6px 12px;
      border-radius:999px;
      font-size:12px;
      letter-spacing:.9px;
      text-transform:uppercase;
      background:rgba(22,119,255,.12);
      border:1px solid rgba(22,119,255,.35);
      color:#9fd0ff;
    }
    .subtle{opacity:.8}
    .advice-grid{
      display:grid;
      grid-template-columns: 1.2fr .8fr;
      gap:26px;
      padding: 10px 10% 60px;
    }
    .list{
      display:flex;
      flex-direction:column;
      gap:14px;
      margin-top:16px;
    }
    .item{
      padding:16px;
      border-radius:14px;
      background:rgba(255,255,255,.04);
      border:1px solid rgba(255,255,255,.06);
      backdrop-filter:blur(14px);
      display:flex;
      gap:14px;
      align-items:flex-start;
    }
    .iconbox{
      width:42px;height:42px;border-radius:12px;
      background:rgba(22,119,255,.12);
      border:1px solid rgba(22,119,255,.35);
      display:flex;align-items:center;justify-content:center;
      flex:0 0 42px;
      font-weight:700;
      color:#9fd0ff;
    }
    .tag{
      display:inline-block;
      padding:4px 10px;
      border-radius:999px;
      font-size:11px;
      background:rgba(255,255,255,.06);
      border:1px solid rgba(255,255,255,.08);
      opacity:.9;
      margin-right:8px;
    }
    .muted{opacity:.65;font-size:12px}
    .btn-secondary{
      background:rgba(255,255,255,.08) !important;
    }
    @media(max-width: 980px){
      .advice-grid{grid-template-columns:1fr;}
    }
  </style>
</head>

<body>

<!-- NAVBAR -->
<header class="nav">
  <div style="display:flex;align-items:center;gap:12px;">
      <img src="assets/img/logo.jpg" class="logo" alt="KPRO GROUP">
    <strong style="letter-spacing:.5px;">KPRO GROUP</strong>
  </div>

  <nav style="display:flex;gap:22px;align-items:center; padding:0 380px;">
     <a href="index.php">Find Jobs</a>
         <a href="companies.php">Companies</a>
                    <a href="career_advice.php">Career Advice</a>
    <a href="salaries.php" style="opacity:.75;">Salaries</a>
  </nav>

</header>

<!-- HERO -->
<section class="hero" style="padding:70px 10% 30px; text-align:left;">
  <span class="pill">CAREER GROWTH HUB</span>
  <h1 style="font-size:44px;line-height:1.15;margin-top:14px;">
    Practical <span>Career Advice</span> that gets you hired
  </h1>
  <p class="subtle" style="max-width:760px;margin-top:10px;">
    Interview strategy, resume tips, salary negotiation, and growth playbooks — written for candidates & professionals.
  </p>

  <!-- Search bar (UI only for now) -->
  <form action="#" onsubmit="return false;" style="margin-top:26px;display:flex;gap:12px;align-items:center;">
    <input id="adviceSearch" type="text" placeholder="Search articles (e.g., resume, interview, remote)" style="max-width:420px;">
    <button class="btn">Search</button>
    <button class="btn btn-secondary" type="button" onclick="document.getElementById('adviceSearch').value=''; filterAdvice('');">
      Clear
    </button>
  </form>

  <p class="muted" style="margin-top:10px;">
    Popular: <span class="tag">Resume</span><span class="tag">Interview</span><span class="tag">Negotiation</span><span class="tag">Remote</span>
  </p>
</section>

<!-- CONTENT -->
<section class="advice-grid">

  <!-- LEFT: Featured Articles -->
  <div class="card">
    <div style="display:flex;justify-content:space-between;align-items:center;gap:14px;">
      <div>
        <h2 style="margin-bottom:6px;">Featured Guides</h2>
        <p class="muted">High-impact reads to upgrade your job search in 7 days.</p>
      </div>
      <a class="btn btn-secondary" href="jobs.php" style="white-space:nowrap;">Browse Jobs</a>
    </div>

    <div class="list" id="adviceList">

      <div class="item advice-item" data-text="resume ats keyword projects impact metrics fresher experienced">
        <div class="iconbox">CV</div>
        <div>
          <div style="margin-bottom:6px;">
            <span class="tag">Resume</span><span class="tag">ATS</span>
          </div>
          <h3 style="margin-bottom:6px;">Make an ATS-Friendly Resume (That Still Looks Premium)</h3>
          <p class="subtle">Structure, keywords, and measurable impact — plus a clean template approach.</p>
          <p class="muted" style="margin-top:8px;">Read time: 6 min • Updated weekly</p>
        </div>
      </div>

      <div class="item advice-item" data-text="interview tell me about yourself projects star method behavioral">
        <div class="iconbox">IQ</div>
        <div>
          <div style="margin-bottom:6px;">
            <span class="tag">Interview</span><span class="tag">Behavioral</span>
          </div>
          <h3 style="margin-bottom:6px;">“Tell Me About Yourself” — Perfect 60-Second Answer</h3>
          <p class="subtle">A simple 3-part script that works for freshers, mid-level, and seniors.</p>
          <p class="muted" style="margin-top:8px;">Read time: 4 min</p>
        </div>
      </div>

      <div class="item advice-item" data-text="technical interview dsa projects portfolio github system design">
        <div class="iconbox">DS</div>
        <div>
          <div style="margin-bottom:6px;">
            <span class="tag">Tech</span><span class="tag">Portfolio</span>
          </div>
          <h3 style="margin-bottom:6px;">Build a Portfolio Recruiters Actually Open</h3>
          <p class="subtle">3 projects, 1 README format, and how to prove real-world value fast.</p>
          <p class="muted" style="margin-top:8px;">Read time: 7 min</p>
        </div>
      </div>

      <div class="item advice-item" data-text="salary negotiation offer letter counter offer email confidence">
        <div class="iconbox">$$</div>
        <div>
          <div style="margin-bottom:6px;">
            <span class="tag">Negotiation</span><span class="tag">Offers</span>
          </div>
          <h3 style="margin-bottom:6px;">Salary Negotiation Script (Copy-Paste Ready)</h3>
          <p class="subtle">Exact phrases to negotiate without sounding risky — even for freshers.</p>
          <p class="muted" style="margin-top:8px;">Read time: 5 min</p>
        </div>
      </div>

      <div class="item advice-item" data-text="remote job linkedin profile networking message recruiter email">
        <div class="iconbox">RM</div>
        <div>
          <div style="margin-bottom:6px;">
            <span class="tag">Remote</span><span class="tag">Networking</span>
          </div>
          <h3 style="margin-bottom:6px;">How to Get Remote Jobs Without “Applying Everywhere”</h3>
          <p class="subtle">Targeted outreach + a profile setup that pulls recruiters toward you.</p>
          <p class="muted" style="margin-top:8px;">Read time: 6 min</p>
        </div>
      </div>

      <div class="item advice-item" data-text="freshers first job internship roadmap skills learning plan">
        <div class="iconbox">JR</div>
        <div>
          <div style="margin-bottom:6px;">
            <span class="tag">Freshers</span><span class="tag">Roadmap</span>
          </div>
          <h3 style="margin-bottom:6px;">7-Day Job Readiness Plan (Freshers)</h3>
          <p class="subtle">Daily checklist: resume, projects, interview prep, and recruiter reach-outs.</p>
          <p class="muted" style="margin-top:8px;">Read time: 8 min</p>
        </div>
      </div>

    </div>
  </div>

  <!-- RIGHT: Categories + Newsletter -->
  <div style="display:flex;flex-direction:column;gap:18px;">

    <div class="card">
      <h2 style="margin-bottom:6px;">Categories</h2>
      <p class="muted">Jump to what you need right now.</p>

      <div style="display:flex;flex-wrap:wrap;gap:10px;margin-top:14px;">
        <button class="btn btn-secondary" type="button" onclick="filterAdvice('resume')">Resume</button>
        <button class="btn btn-secondary" type="button" onclick="filterAdvice('interview')">Interview</button>
        <button class="btn btn-secondary" type="button" onclick="filterAdvice('negotiation')">Negotiation</button>
        <button class="btn btn-secondary" type="button" onclick="filterAdvice('portfolio')">Portfolio</button>
        <button class="btn btn-secondary" type="button" onclick="filterAdvice('remote')">Remote</button>
        <button class="btn btn-secondary" type="button" onclick="filterAdvice('freshers')">Freshers</button>
      </div>
    </div>

    <div class="card">
      <h2 style="margin-bottom:6px;">Never miss an opportunity</h2>
      <p class="muted">Get weekly career tips and job alerts straight to your inbox.</p>

      <form onsubmit="return false;" style="display:flex;gap:10px;margin-top:14px;">
        <input type="email" placeholder="Enter your email" required>
        <button class="btn">Subscribe</button>
      </form>

      <p class="muted" style="margin-top:10px;">No spam. Unsubscribe anytime.</p>
    </div>

    <div class="card">
      <h2 style="margin-bottom:6px;">Quick Tools</h2>
      <div class="list" style="gap:10px;">
        <div class="item" style="padding:14px;">
          <div class="iconbox">✓</div>
          <div>
            <h3 style="margin-bottom:4px;">Interview Checklist</h3>
            <p class="muted">Preparation steps for any role.</p>
          </div>
        </div>
        <div class="item" style="padding:14px;">
          <div class="iconbox">✎</div>
          <div>
            <h3 style="margin-bottom:4px;">Resume Bullet Formula</h3>
            <p class="muted">Impact → Metric → Tech → Result.</p>
          </div>
        </div>
        <div class="item" style="padding:14px;">
          <div class="iconbox">⚡</div>
          <div>
            <h3 style="margin-bottom:4px;">Recruiter Message</h3>
            <p class="muted">Clean outreach template.</p>
          </div>
        </div>
      </div>
    </div>

  </div>

</section>

<script src="assets/js/app.js"></script>

<script>
  function filterAdvice(keyword){
    const items = document.querySelectorAll(".advice-item");
    const k = (keyword || "").toLowerCase().trim();
    items.forEach(item=>{
      const text = item.getAttribute("data-text") || "";
      item.style.display = (!k || text.includes(k)) ? "flex" : "none";
    });
  }

  // Search bar filters items in real-time
  const adviceSearch = document.getElementById("adviceSearch");
  if(adviceSearch){
    adviceSearch.addEventListener("keyup", (e)=>{
      filterAdvice(e.target.value);
    });
  }
</script>

</body>
</html>
