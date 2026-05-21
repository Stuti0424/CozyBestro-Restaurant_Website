<?php
$servername = "localhost";  
$username   = "root";        
$password   = "";            
$dbname     = "cozy_bistro"; 

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = trim($_POST['fullname']);
    $email    = trim($_POST['email']);
    $phone    = trim($_POST['phone']);
    $password = $_POST['password'];

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (fullname, email, phone, password) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssss", $fullname, $email, $phone, $hashed_password);

    if ($stmt->execute()) {
        $message = "<p style='color:green;'>✅ Registration successful! <a href='login.php'>Login here</a></p>";
    } else {
        $message = "<p style='color:red;'>❌ Error: " . $stmt->error . "</p>";
    }
    $stmt->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Restaurant Registration</title>
  <style>
    body { font-family: Arial, sans-serif; background: #f8f9fa; }
    .registration-form {
      width: 350px; margin: 50px auto; padding: 20px;
      background: #fff; border-radius: 8px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
    label { display: block; margin-top: 10px; font-weight: bold; }
    input { width: 100%; padding: 8px; margin-top: 5px; border: 1px solid #ccc; border-radius: 4px; }
    button {
      margin-top: 15px; width: 100%; padding: 10px;
      background: #28a745; border: none; color: white;
      font-size: 16px; border-radius: 4px; cursor: pointer;
    }
    button:hover { background: #218838; }
    .note { margin-top: 15px; font-size: 14px; }
  </style>
  <script>
    function validateForm() {
      let fullname = document.getElementById("fullname").value.trim();
      let email = document.getElementById("email").value.trim();
      let phone = document.getElementById("phone").value.trim();
      let password = document.getElementById("password").value;

      if (fullname === "" || email === "" || phone === "" || password === "") {
        alert("All fields are required!");
        return false;
      }
      let emailPattern = /^[^ ]+@[^ ]+\.[a-z]{2,3}$/;
      if (!email.match(emailPattern)) {
        alert("Please enter a valid email address!");
        return false;
      }
      let phonePattern = /^[0-9]{10}$/;
      if (!phone.match(phonePattern)) {
        alert("Please enter a valid 10-digit phone number!");
        return false;
      }
      if (password.length < 6) {
        alert("Password must be at least 6 characters long!");
        return false;
      }
      return true;
    }
  </script>
</head>
<body>
  <div class="registration-form">
    <h2>Register at Cozy Bistro</h2>
    <!-- Show PHP success/error message -->
    <?php if ($message != "") echo $message; ?>

    <form method="post" onsubmit="return validateForm()">
      <label for="fullname">Full Name</label>
      <input type="text" id="fullname" name="fullname" placeholder="Full Name" required />

      <label for="email">Email Address</label>
      <input type="email" id="email" name="email" placeholder="Email Address" required />

      <label for="phone">Contact Number</label>
      <input type="tel" id="phone" name="phone" placeholder="10 digit number" required />

      <label for="password">Password</label>
      <input type="password" id="password" name="password" minlength="6" placeholder="At least 6 characters required" required />

      <button type="submit">Register</button>
    </form>

    <p class="note">Already have an account? <a href="login.php">Login here</a></p>
  </div>
</body>
</html>
