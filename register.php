<?php
session_start();
require_once 'config.php';

$message = "";
$fullname = $email = $phone = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname_raw = $_POST['fullname'] ?? '';
    $email_raw    = $_POST['email'] ?? '';
    $phone_raw    = $_POST['phone'] ?? '';
    $password     = $_POST['password'] ?? '';

    // Sanitize input
    $fullname = trim(strip_tags($fullname_raw));
    $email    = filter_var(trim($email_raw), FILTER_SANITIZE_EMAIL);
    $phone    = preg_replace('/\D/', '', $phone_raw);

    // Validate
    $errors = [];
    if ($fullname === '') $errors[] = "Full name is required.";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "A valid email address is required.";
    if (!preg_match('/^[0-9]{10}$/', $phone)) $errors[] = "Phone must be a 10-digit number.";
    if (strlen($password) < 6) $errors[] = "Password must be at least 6 characters.";

    if (empty($errors)) {
        // Check duplicate email
        $stmt = $conn->prepare("SELECT id FROM register WHERE email = ? LIMIT 1");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $message = "<div style='color:red;'>Email already registered. <a href=\"login.php\">Login here</a>.</div>";
        } else {
            $stmt->close();
            $password_hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO register (fullname, email, phone, password) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $fullname, $email, $phone, $password_hash);

            if ($stmt->execute()) {
                $message = "<div style='color:green;'>Registration successful! <a href='login.php'>Login here</a>.</div>";
                $fullname = $email = $phone = "";
            } else {
                $message = "<div style='color:red;'>Error during registration.</div>";
            }
            $stmt->close();
        }
    } else {
        $message = "<ul style='color:red;'>";
        foreach ($errors as $err) $message .= "<li>" . htmlspecialchars($err) . "</li>";
        $message .= "</ul>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>The Cozy Bistro — Register</title>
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

.registration-container {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
    border-radius: 20px;
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
    padding: 40px;
    width: 100%;
    max-width: 450px;
    border: 1px solid rgba(255, 255, 255, 0.2);
}

.registration-header {
    text-align: center;
    margin-bottom: 30px;
}

.registration-header h2 {
    color: #333;
    font-size: 2.2rem;
    margin-bottom: 10px;
    font-weight: 700;
}

.registration-header p {
    color: #666;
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
    margin-top: 25px; 
    width: 100%; 
    padding: 15px; 
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none; 
    color: white;
    font-size: 1.1rem; 
    font-weight: 600;
    border-radius: 10px; 
    cursor: pointer;
    transition: all 0.3s ease;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

button:hover { 
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3);
}

button:active {
    transform: translateY(0);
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

.error-message {
    background: #fee;
    color: #c33;
    padding: 12px;
    border-radius: 8px;
    margin-bottom: 20px;
    border-left: 4px solid #c33;
}

.success-message {
    background: #efe;
    color: #363;
    padding: 12px;
    border-radius: 8px;
    margin-bottom: 20px;
    border-left: 4px solid #363;
}

@media (max-width: 480px) {
    .registration-container {
        padding: 30px 20px;
        margin: 10px;
    }
    
    .registration-header h2 {
        font-size: 1.8rem;
    }
}
</style>
</head>
<body>
<div class="registration-container">
  <div class="registration-header">
    <h2>Join The Cozy Bistro</h2>
    <p>Create your account to get started</p>
  </div>
  
  <?php if ($message): ?>
    <div class="<?php echo (strpos($message, 'successful') !== false) ? 'success-message' : 'error-message'; ?>">
      <?php echo $message; ?>
    </div>
  <?php endif; ?>
  
  <form method="post">
    <div class="form-group">
      <label for="fullname">Full Name</label>
      <input type="text" name="fullname" required value="<?php echo htmlspecialchars($fullname); ?>" placeholder="Enter your full name">
    </div>

    <div class="form-group">
      <label for="email">Email Address</label>
      <input type="email" name="email" required value="<?php echo htmlspecialchars($email); ?>" placeholder="Enter your email">
    </div>

    <div class="form-group">
      <label for="phone">Contact Number</label>
      <input type="tel" name="phone" placeholder="10 digit number" required value="<?php echo htmlspecialchars($phone); ?>">
    </div>

    <div class="form-group">
      <label for="password">Password</label>
      <input type="password" name="password" minlength="6" required placeholder="Minimum 6 characters">
    </div>

    <button type="submit">Create Account</button>
  </form>

  <p class="note">Already have an account? <a href="login.php">Login here</a></p>
</div>
</body>
</html>
