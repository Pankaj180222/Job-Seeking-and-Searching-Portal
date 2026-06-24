<?php
session_start();
require __DIR__ . "/config/db.php";
define("BASE_URL", "/kprgroup");

function h($v){ return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }

// Simple role-based back link (optional)
$role = $_SESSION['user']['role'] ?? '';
$backLink = BASE_URL . "/auth/login.php";
$backText = "← Back";

if(isset($_SESSION['user'])){
  if($role === 'admin')      { $backLink = BASE_URL . "/admin/dashboard.php";    $backText = "← Dashboard"; }
  elseif($role === 'employer'){ $backLink = BASE_URL . "/employer/jobs.php";      $backText = "← Employer"; }
  else                      { $backLink = BASE_URL . "/candidate/dashboard.php"; $backText = "← Candidate"; }
}

// Auto create contact table (safe)
$pdo->exec("
  CREATE TABLE IF NOT EXISTS contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(160) NOT NULL,
    phone VARCHAR(30) NULL,
    subject VARCHAR(180) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
  ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
");

$success = "";
$error = "";

$name = trim($_POST['name'] ?? "");
$email = trim($_POST['email'] ?? "");
$phone = trim($_POST['phone'] ?? "");
$subject = trim($_POST['subject'] ?? "");
$message = trim($_POST['message'] ?? "");

if($_SERVER['REQUEST_METHOD'] === 'POST'){
  if($name === "" || $email === "" || $subject === "" || $message === ""){
    $error = "Please fill all required fields.";
  } elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
    $error = "Please enter a valid email address.";
  } elseif(strlen($message) < 10){
    $error = "Message must be at least 10 characters.";
  } else {
    $stmt = $pdo->prepare("INSERT INTO contact_messages (name,email,phone,subject,message) VALUES (?,?,?,?,?)");
    $stmt->execute([$name,$email,$phone,$subject,$message]);
    $success = "✅ Thanks! Your message has been submitted. We will contact you soon.";
    // clear fields
    $name=$email=$phone=$subject=$message="";
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width,initial-scale=1.0"/>
  <title>Contact Us - KPRO GROUP</title>

  <!-- Use your existing global CSS -->
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">

  <style>
    /* ===== Same Level Glass Theme ===== */
    body{
      background: radial-gradient(1200px 600px at 10% 10%, rgba(22,119,255,.22), transparent 60%),
                  radial-gradient(1200px 600px at 90% 20%, rgba(20,184,212,.18), transparent 55%),
                  radial-gradient(900px 500px at 50% 90%, rgba(255,255,255,.08), transparent 65%),
                  #050b18;
      color:#fff;
      min-height:100vh;
    }

    .top{
      display:flex;
      align-items:center;
      justify-content:space-between;
      gap:14px;
      padding:14px 6%;
      background:rgba(255,255,255,.04);
      border-bottom:1px solid rgba(255,255,255,.08);
      backdrop-filter: blur(14px);
    }

    .brand{
      display:flex;
      align-items:center;
      gap:10px;
      min-width:0;
    }

    .logo{
      width:42px;height:42px;border-radius:12px;object-fit:cover;
      border:1px solid rgba(255,255,255,.12);
      background:rgba(255,255,255,.06);
    }

    .brand strong{
      font-size:16px;font-weight:900;letter-spacing:.2px;color:#fff;line-height:1.1;
      white-space:nowrap;
    }
    .brand .mini{
      opacity:.7;font-size:12px;margin-top:2px;
    }

    .btnSoft,.btnPrimary{
      padding:10px 14px;border-radius:12px;font-weight:900;text-decoration:none;
      display:inline-flex;gap:8px;align-items:center;justify-content:center;
      border:1px solid rgba(255,255,255,.12);
      background:rgba(255,255,255,.06);
      color:#fff;
      cursor:pointer;
      transition:transform .15s ease, background .15s ease, border-color .15s ease;
    }
    .btnSoft:hover{transform:translateY(-1px);background:rgba(255,255,255,.10);border-color:rgba(255,255,255,.18);}
    .btnSoft:active{transform:translateY(0);}

    .btnPrimary{
      background:#1677ff;
      border-color:rgba(22,119,255,.35);
    }
    .btnPrimary:hover{transform:translateY(-1px);background:#1a7dff;}
    .btnPrimary:active{transform:translateY(0);}

    .wrap{padding:22px 6% 70px;}
    .grid{display:grid;grid-template-columns:1.1fr .9fr;gap:18px;margin-top:18px;}
    .card{
      border-radius:18px;
      background:rgba(255,255,255,.04);
      border:1px solid rgba(255,255,255,.08);
      padding:18px;
      box-shadow:0 0 30px rgba(0,0,0,.25);
      backdrop-filter: blur(14px);
    }
    h1{margin:0;font-size:36px;}
    .sub{opacity:.75;margin:8px 0 0;line-height:1.6;}
    .divider{height:1px;background:rgba(255,255,255,.08);margin:16px 0;}
    .msg{margin-top:12px;padding:12px 14px;border-radius:14px;border:1px solid rgba(255,255,255,.12);background:rgba(255,255,255,.06);font-weight:900;}
    .msg.ok{background:rgba(0,255,140,.10);border-color:rgba(0,255,140,.25);color:#bfffe1;}
    .msg.err{background:rgba(255,80,80,.12);border-color:rgba(255,80,80,.25);color:#ffd0d0;}

    label{display:block;opacity:.85;font-size:13px;margin:0 0 6px;}
    input, textarea{
      width:100%;
      padding:12px 12px;
      border-radius:12px;
      background:rgba(255,255,255,.06);
      border:1px solid rgba(255,255,255,.10);
      color:#fff;
      outline:none;
    }
    textarea{min-height:140px;resize:vertical;}
    input:focus, textarea:focus{
      border-color: rgba(22,119,255,.55);
      box-shadow: 0 0 0 2px rgba(22,119,255,.25);
    }
    .row{display:grid;grid-template-columns:1fr 1fr;gap:12px;}
    .miniText{opacity:.78;font-size:13px;line-height:1.7;}
    .infoPill{
      display:inline-block;
      padding:7px 12px;border-radius:999px;
      background:rgba(22,119,255,.12);
      border:1px solid rgba(22,119,255,.35);
      color:#9fd0ff;font-size:12px;font-weight:900;
      margin-bottom:10px;
    }

    @media(max-width:1000px){.grid{grid-template-columns:1fr}.row{grid-template-columns:1fr}}
    @media(max-width:520px){.top{padding:12px 14px}.logo{width:38px;height:38px;border-radius:10px}h1{font-size:30px}}
  </style>
</head>
<body>

<header class="top">
  <div class="brand">
    <img src="<?= BASE_URL ?>/assets/img/logo.jpg" class="logo" alt="KPRO GROUP">
    <div>
      <strong>KPRO GROUP</strong>
      <div class="mini">Support & Enquiries</div>
    </div>
  </div>
  <a class="btnSoft" href="<?= h($backLink) ?>"><?= h($backText) ?></a>
</header>

<div class="wrap">
  <h1>Contact Us</h1>
  <p class="sub">Have a question about jobs, hiring, or support? Send us a message and our team will get back to you.</p>

  <?php if($success): ?><div class="msg ok"><?= h($success) ?></div><?php endif; ?>
  <?php if($error): ?><div class="msg err"><?= h($error) ?></div><?php endif; ?>

  <div class="grid">

    <!-- Contact Form -->
    <div class="card">
      <div class="infoPill">✉️ Send a Message</div>

      <form method="post" autocomplete="off">
        <div class="row">
          <div>
            <label>Full Name *</label>
            <input name="name" value="<?= h($name) ?>" required>
          </div>
          <div>
            <label>Email *</label>
            <input name="email" type="email" value="<?= h($email) ?>" required>
          </div>
        </div>

        <div style="height:12px"></div>

        <div class="row">
          <div>
            <label>Phone (optional)</label>
            <input name="phone" value="<?= h($phone) ?>" placeholder="+91 XXXXX XXXXX">
          </div>
          <div>
            <label>Subject *</label>
            <input name="subject" value="<?= h($subject) ?>" required>
          </div>
        </div>

        <div style="height:12px"></div>

        <label>Message *</label>
        <textarea name="message" required placeholder="Write your message..."><?= h($message) ?></textarea>

        <div style="height:14px"></div>

        <button class="btnPrimary" type="submit" style="width:100%;">🚀 Submit</button>

        <div class="divider"></div>

        <div class="miniText">
          By submitting, you agree that KPRO GROUP can contact you back on email/phone for support.
        </div>
      </form>
    </div>

    <!-- Contact Info -->
    <div class="card">
      <div class="infoPill">📍 Company Info</div>

      <div class="miniText">
        <strong style="opacity:.95;">KPRO GROUP</strong><br>
        Job Portal Support Desk<br><br>

        <strong style="opacity:.95;">Working Hours</strong><br>
        Mon–Sat: 10:00 AM – 7:00 PM<br><br>

        <strong style="opacity:.95;">Email</strong><br>
        support@kprogroup.com<br><br>

        <strong style="opacity:.95;">Phone</strong><br>
        +91  77780 31802<br><br>

        <div class="divider"></div>

        <strong style="opacity:.95;">Quick Links</strong><br>
        <a class="btnSoft" style="margin-top:10px;width:100%;" href="<?= BASE_URL ?>/candidate/jobs.php">🔍 Browse Jobs</a>
        <a class="btnSoft" style="margin-top:10px;width:100%;" href="<?= BASE_URL ?>/auth/login.php">🔐 Login</a>
      </div>
    </div>

  </div>
</div>

</body>
</html>
