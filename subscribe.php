<?php
session_start();
require __DIR__ . "/config/db.php";

$success = "";
$error = "";

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $email = trim($_POST['email'] ?? '');

    if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $error = "Please enter a valid email address.";
    } else {
        // Check duplicate
        $stmt = $pdo->prepare("SELECT id FROM subscriptions WHERE email=?");
        $stmt->execute([$email]);

        if($stmt->fetch()){
            $error = "You are already subscribed.";
        } else {
            $stmt = $pdo->prepare("INSERT INTO subscriptions (email) VALUES (?)");
            if($stmt->execute([$email])){
                $success = "🎉 You have successfully subscribed!";
            } else {
                $error = "Something went wrong. Try again.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Subscribe - KPR GROUP</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link rel="stylesheet" href="assets/css/style.css">

<style>
body{
  background:radial-gradient(circle at top,#0f172a,#020617);
  color:#fff;
  font-family:Inter,system-ui;
}

.wrap{
  min-height:100vh;
  display:flex;
  align-items:center;
  justify-content:center;
  padding:20px;
}

.card{
  width:100%;
  max-width:460px;
  background:rgba(255,255,255,.05);
  backdrop-filter:blur(18px);
  border:1px solid rgba(255,255,255,.12);
  border-radius:20px;
  padding:30px;
  box-shadow:0 30px 60px rgba(0,0,0,.45);
}

.logo{
  display:flex;
  align-items:center;
  gap:12px;
  margin-bottom:20px;
}

.logo span{
  font-size:32px;
}

h1{
  font-size:28px;
  margin:0 0 6px;
}

p{
  opacity:.75;
  margin:0 0 22px;
}

.form{
  display:flex;
  flex-direction:column;
  gap:14px;
}

input{
  padding:14px 16px;
  border-radius:14px;
  border:1px solid rgba(255,255,255,.18);
  background:rgba(255,255,255,.06);
  color:#fff;
  font-size:15px;
}

input::placeholder{color:#aaa}

button{
  padding:14px;
  border-radius:14px;
  border:none;
  cursor:pointer;
  font-weight:800;
  font-size:15px;
  background:linear-gradient(135deg,#38bdf8,#14b8d4);
  color:#001018;
}

.msg{
  padding:12px 14px;
  border-radius:12px;
  font-size:14px;
}

.success{
  background:rgba(34,197,94,.15);
  border:1px solid rgba(34,197,94,.35);
  color:#86efac;
}

.error{
  background:rgba(239,68,68,.15);
  border:1px solid rgba(239,68,68,.35);
  color:#fca5a5;
}

.footer{
  margin-top:18px;
  text-align:center;
  opacity:.7;
  font-size:13px;
}
.footer a{color:#5ee0ff;text-decoration:none}
</style>
</head>

<body>

<div class="wrap">
  <div class="card">

    <div class="logo">
      <span>📘</span>
      <strong>KPR GROUP</strong>
    </div>

    <h1>Stay Updated</h1>
    <p>Subscribe to receive job alerts, updates, and career tips.</p>

    <?php if($success): ?>
      <div class="msg success"><?= htmlspecialchars($success) ?></div>
    <?php elseif($error): ?>
      <div class="msg error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="post" class="form">
      <input 
        type="email" 
        name="email" 
        placeholder="Enter your email address"
        required
      >
      <button type="submit">Subscribe Now</button>
    </form>

    <div class="footer">
      <a href="index.php">← Back to Home</a>
    </div>

  </div>
</div>

</body>
</html>
