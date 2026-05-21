<?php
session_start();
require_once 'config.php';

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim(filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL));
    $password = trim($_POST['password'] ?? '');

    if ($email === '' || $password === '') {
        $message = "Email and password are required.";
    } else {
        $stmt = $conn->prepare("SELECT id, password FROM register WHERE email = ? LIMIT 1");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows === 1) {
            $stmt->bind_result($id, $hash);
            $stmt->fetch();

            if (password_verify($password, $hash)) {
                session_regenerate_id(true);
                $_SESSION['user_id'] = $id;
                $_SESSION['user_email'] = $email;
                header("Location: Home1.php");
                exit;
            } else {
                $message = "Invalid credentials. Please try again.";
            }
        } else {
            $message = "No account found with this email. Please <a href='register.php' style='color: #007bff;'>register first</a>.";
        }
        $stmt->close();
    }
}
?>

<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>The Cozy Bistro — Login</title>
<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body { 
    font-family: 'Arial', sans-serif; 
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
}

.container { 
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
    border-radius: 20px;
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
    padding: 40px;
    width: 100%;
    max-width: 400px;
    border: 1px solid rgba(255, 255, 255, 0.2);
}

h2 { 
    text-align: center; 
    color: #333; 
    font-size: 2.2rem;
    margin-bottom: 10px;
    font-weight: 700;
}

.subtitle {
    text-align: center;
    color: #666;
    margin-bottom: 30px;
    font-size: 1rem;
}

.form-group {
    margin-bottom: 20px;
}

label { 
    display: block; 
    margin-bottom: 8px; 
    font-weight: 600;
    color: #333;
    font-size: 0.95rem;
}

input { 
    width: 100%; 
    padding: 12px 16px; 
    border: 2px solid #e1e5e9; 
    border-radius: 10px;
    font-size: 1rem;
    transition: all 0.3s ease;
    background: #f8f9fa;
}

input:focus {
    outline: none;
    border-color: #667eea;
    background: white;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
}

button { 
    width: 100%; 
    padding: 15px; 
    background: #333;
    color: white;
    border: none; 
    border-radius: 10px; 
    cursor: pointer;
    font-size: 1.1rem;
    font-weight: 600;
    transition: all 0.3s ease;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-top: 10px;
}

button:hover { 
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3);
}

button:active {
    transform: translateY(0);
}

.msg { 
    text-align: center; 
    margin-bottom: 20px;
    padding: 12px;
    border-radius: 8px;
}

.error-msg {
    background: #fee;
    color: #c33;
    border-left: 4px solid #c33;
}

.note { 
    margin-top: 20px; 
    font-size: 0.95rem;
    text-align: center;
    color: #666;
}

.note a {
    color: #667eea;
    text-decoration: none;
    font-weight: 600;
}

.note a:hover {
    text-decoration: underline;
}

@media (max-width: 480px) {
    .container {
        padding: 30px 20px;
        margin: 10px;
    }
    
    h2 {
        font-size: 1.8rem;
    }
}
</style>
</head>
<body>
<div class="container">
  <h2>Welcome to Cozy Bistro</h2>
  <p class="subtitle">Sign in to your account</p>
  
  <?php if ($message): ?>
    <div class="msg error-msg"><?= $message ?></div>
  <?php endif; ?>

  <form method="post">
    <div class="form-group">
      <label for="email">Email Address</label>
      <input type="email" name="email" required placeholder="Enter your email">
    </div>
    
    <div class="form-group">
      <label for="password">Password</label>
      <input type="password" name="password" required placeholder="Enter your password">
    </div>
    
    <button type="submit">Sign In</button>
  </form>

  <p class="note">
    Don't have an account? <a href="register.php">Register here</a>
  </p>
</div>
</body>
</html>
