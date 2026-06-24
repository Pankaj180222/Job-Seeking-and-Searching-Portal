<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Salaries - KPRO GROUP</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <style>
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
    .muted{opacity:.65;font-size:12px}
    .subtle{opacity:.82}
    .salary-grid{
      display:grid;
      grid-template-columns: repeat(3, 1fr);
      gap:22px;
      padding: 18px 10% 70px;
    }
    .salary-card h3{margin-bottom:8px}
    .badge{
      display:inline-block;
      padding:4px 10px;
      border-radius:999px;
      font-size:11px;
      background:rgba(255,255,255,.06);
      border:1px solid rgba(255,255,255,.08);
      margin-right:8px;
      opacity:.95;
    }
    .big{
      font-size:28px;
      font-weight:800;
      margin-top:14px;
      letter-spacing:.2px;
    }
    .range{
      margin-top:8px;
      display:flex;
      justify-content:space-between;
      gap:10px;
      opacity:.85;
      font-size:13px;
    }
    .mini-bar{
      height:10px;
      border-radius:999px;
      background:rgba(255,255,255,.06);
      border:1px solid rgba(255,255,255,.08);
      overflow:hidden;
      margin-top:14px;
    }
    .mini-fill{
      height:100%;
      width:65%;
      background:rgba(22,119,255,.65);
    }
    .filters{
      display:flex;
      gap:12px;
      flex-wrap:wrap;
      margin-top:18px;
      align-items:center;
    }
    .filters input, .filters select{
      max-width:240px;
    }
    .btn-secondary{
      background:rgba(255,255,255,.08) !important;
    }
    @media(max-width: 980px){
      .salary-grid{grid-template-columns: 1fr;}
    }
  </style>
</head>

<body>

<!-- NAVBAR -->
<header class="nav">
  <div style="display:flex;align-items:center;gap:12px;">
    <img src="assets/img/logo.jpg" class="logo" alt="KPR GROUP">
    <strong style="letter-spacing:.5px;">KPRO GROUP</strong>
  </div>

  <nav style="display:flex;gap:22px;align-items:center; padding:0 380px;">
    <a href="index.php">Find Jobs</a>
    <a href="companies.php">Companies</a>
    <a href="career_advice.php">Career Advice</a>
    <a href="salaries.php" style="opacity:.95;font-weight:600;">Salaries</a>
  </nav>


</header>

<!-- HERO -->
<section class="hero" style="padding:70px 10% 20px; text-align:left;">
  <span class="pill">SALARY INSIGHTS</span>
  <h1 style="font-size:44px;line-height:1.15;margin-top:14px;">
    Average <span>Industry Salaries</span>
  </h1>
  <p class="subtle" style="max-width:820px;margin-top:10px;">
    Benchmark pay by role and experience. These values are static estimates for demo UI (you can connect it to DB later).
  </p>

  <!-- FILTERS -->
  <div class="filters">
    <input id="salarySearch" type="text" placeholder="Search role (e.g., Developer, Designer)">
    <select id="expFilter">
      <option value="">All Experience</option>
      <option value="fresher">Fresher (0–1)</option>
      <option value="mid">Mid (2–5)</option>
      <option value="senior">Senior (6+)</option>
    </select>
    <select id="locFilter">
      <option value="">All Locations</option>
      <option value="ahmedabad">Ahmedabad</option>
      <option value="surat">Surat</option>
      <option value="vadodara">Vadodara</option>
      <option value="remote">Remote</option>
    </select>

    <button class="btn" type="button" onclick="applySalaryFilters()">Search</button>
    <button class="btn btn-secondary" type="button" onclick="resetSalaryFilters()">Reset</button>
  </div>

  <p class="muted" style="margin-top:12px;">
    Tip: use filters to simulate real salary insights UI.
  </p>
</section>

<!-- SALARY CARDS -->
<section class="salary-grid" id="salaryGrid">

  <!-- 1 -->
  <div class="card salary-card salary-item" data-role="software engineer developer" data-exp="mid" data-loc="ahmedabad remote">
    <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:12px;">
      <div>
        <h3>Software Engineer</h3>
        <div>
          <span class="badge">Tech</span>
          <span class="badge">Mid (2–5 yrs)</span>
          <span class="badge">Ahmedabad / Remote</span>
        </div>
      </div>
      <span class="pill">INR</span>
    </div>
    <div class="big">₹ 10.5 LPA</div>
    <div class="range">
      <span>Low: ₹ 6.8</span>
      <span>High: ₹ 18.0</span>
    </div>
    <div class="mini-bar"><div class="mini-fill" style="width:62%"></div></div>
    <p class="muted" style="margin-top:10px;">Avg base salary • excludes bonus</p>
  </div>

  <!-- 2 -->
  <div class="card salary-card salary-item" data-role="ui ux designer product designer" data-exp="mid" data-loc="vadodara remote">
    <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:12px;">
      <div>
        <h3>UI/UX Designer</h3>
        <div>
          <span class="badge">Design</span>
          <span class="badge">Mid (2–5 yrs)</span>
          <span class="badge">Vadodara / Remote</span>
        </div>
      </div>
      <span class="pill">INR</span>
    </div>
    <div class="big">₹ 8.2 LPA</div>
    <div class="range">
      <span>Low: ₹ 5.0</span>
      <span>High: ₹ 14.0</span>
    </div>
    <div class="mini-bar"><div class="mini-fill" style="width:55%"></div></div>
    <p class="muted" style="margin-top:10px;">Avg base salary • static estimate</p>
  </div>

  <!-- 3 -->
  <div class="card salary-card salary-item" data-role="marketing manager digital marketing" data-exp="senior" data-loc="surat ahmedabad">
    <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:12px;">
      <div>
        <h3>Marketing Manager</h3>
        <div>
          <span class="badge">Marketing</span>
          <span class="badge">Senior (6+ yrs)</span>
          <span class="badge">Surat / Ahmedabad</span>
        </div>
      </div>
      <span class="pill">INR</span>
    </div>
    <div class="big">₹ 12.0 LPA</div>
    <div class="range">
      <span>Low: ₹ 7.5</span>
      <span>High: ₹ 22.0</span>
    </div>
    <div class="mini-bar"><div class="mini-fill" style="width:68%"></div></div>
    <p class="muted" style="margin-top:10px;">Avg base salary • industry range</p>
  </div>

  <!-- 4 -->
  <div class="card salary-card salary-item" data-role="flutter developer mobile app developer" data-exp="mid" data-loc="ahmedabad surat remote">
    <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:12px;">
      <div>
        <h3>Flutter Developer</h3>
        <div>
          <span class="badge">Mobile</span>
          <span class="badge">Mid (2–5 yrs)</span>
          <span class="badge">Ahmedabad / Surat / Remote</span>
        </div>
      </div>
      <span class="pill">INR</span>
    </div>
    <div class="big">₹ 9.0 LPA</div>
    <div class="range">
      <span>Low: ₹ 5.5</span>
      <span>High: ₹ 16.0</span>
    </div>
    <div class="mini-bar"><div class="mini-fill" style="width:58%"></div></div>
    <p class="muted" style="margin-top:10px;">Avg base salary • static demo</p>
  </div>

  <!-- 5 -->
  <div class="card salary-card salary-item" data-role="php developer backend developer" data-exp="fresher" data-loc="ahmedabad vadodara">
    <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:12px;">
      <div>
        <h3>PHP Backend Developer</h3>
        <div>
          <span class="badge">Backend</span>
          <span class="badge">Fresher (0–1)</span>
          <span class="badge">Ahmedabad / Vadodara</span>
        </div>
      </div>
      <span class="pill">INR</span>
    </div>
    <div class="big">₹ 4.2 LPA</div>
    <div class="range">
      <span>Low: ₹ 2.8</span>
      <span>High: ₹ 7.5</span>
    </div>
    <div class="mini-bar"><div class="mini-fill" style="width:40%"></div></div>
    <p class="muted" style="margin-top:10px;">Entry-level benchmark</p>
  </div>

  <!-- 6 -->
  <div class="card salary-card salary-item" data-role="data analyst business analyst excel sql" data-exp="mid" data-loc="remote ahmedabad surat">
    <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:12px;">
      <div>
        <h3>Data Analyst</h3>
        <div>
          <span class="badge">Analytics</span>
          <span class="badge">Mid (2–5 yrs)</span>
          <span class="badge">Remote / Ahmedabad / Surat</span>
        </div>
      </div>
      <span class="pill">INR</span>
    </div>
    <div class="big">₹ 7.6 LPA</div>
    <div class="range">
      <span>Low: ₹ 4.8</span>
      <span>High: ₹ 13.5</span>
    </div>
    <div class="mini-bar"><div class="mini-fill" style="width:52%"></div></div>
    <p class="muted" style="margin-top:10px;">Avg base salary • varies by skills</p>
  </div>

</section>

<script src="assets/js/app.js"></script>

<script>
  function applySalaryFilters(){
    const q = (document.getElementById("salarySearch").value || "").toLowerCase().trim();
    const exp = document.getElementById("expFilter").value;
    const loc = document.getElementById("locFilter").value;

    document.querySelectorAll(".salary-item").forEach(card=>{
      const role = (card.getAttribute("data-role") || "").toLowerCase();
      const cexp = (card.getAttribute("data-exp") || "").toLowerCase();
      const cloc = (card.getAttribute("data-loc") || "").toLowerCase();

      const roleOk = !q || role.includes(q);
      const expOk = !exp || cexp === exp;
      const locOk = !loc || cloc.includes(loc);

      card.style.display = (roleOk && expOk && locOk) ? "block" : "none";
    });
  }

  function resetSalaryFilters(){
    document.getElementById("salarySearch").value = "";
    document.getElementById("expFilter").value = "";
    document.getElementById("locFilter").value = "";
    applySalaryFilters();
  }

  // Live search
  const salarySearch = document.getElementById("salarySearch");
  if(salarySearch){
    salarySearch.addEventListener("keyup", applySalaryFilters);
  }
  document.getElementById("expFilter").addEventListener("change", applySalaryFilters);
  document.getElementById("locFilter").addEventListener("change", applySalaryFilters);
</script>

</body>
</html>
