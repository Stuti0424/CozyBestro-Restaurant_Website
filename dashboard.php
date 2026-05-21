<?php
session_start();

// If user is not logged in, redirect
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$fullname = htmlspecialchars($_SESSION['fullname']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Dashboard</title>
  <style>
    body { font-family:sans-serif; background:#f6f8fa; padding:30px; }
    .card { background:#fff; padding:25px; border-radius:10px; max-width:500px; margin:auto; box-shadow:0 4px 10px rgba(0,0,0,.1);}
    a { color:#205674; }
  </style>
</head>
<body>
  <div class="card">
    <h2>Welcome, <?= $fullname ?> 🎉</h2>
    <p>You are now logged in to Cozy Bestro.</p>
    <p><a href="logout.php">Logout</a></p>
  </div>
</body>
</html>
