<?php
require "config/db.php";
$id=$_GET['id'];
$job=$pdo->query("SELECT * FROM jobs WHERE id=$id")->fetch();
?>

<link rel="stylesheet" href="assets/css/style.css">

<div class="card" style="margin:80px">
<h1><?= $job['title'] ?></h1>
<p><?= $job['company'] ?> – <?= $job['location'] ?></p>
<p><?= $job['description'] ?></p>

<a class="btn" href="candidate/apply.php?job=<?= $job['id'] ?>">Apply</a>
</div>
