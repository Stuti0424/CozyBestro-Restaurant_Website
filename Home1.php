<?php
session_start();

// If user is not logged in, redirect to login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The Cozy Bistro</title>
    <link rel="stylesheet" href="Home1.css">

</head>
<body>

    <header>
        <div class="header-container">
            <img src="the cozy bestro.jpg" 
                 alt="Restaurant Logo" 
                 class="logo">

            <div class="nav-links">
                <a href="Home1.php">Home</a>
                <a href="Dishes.html">Dishes</a>
                <a href="Aboutus.html">About Us</a>
                <a href="ContactUs.html">Contact Us</a>
                <a href="FeedbackForm.html">Feedback Form</a>
                <a href="FAQ.html">FAQ</a>
                <a href="AdminPortal.html">Admin Portal</a>
                <a href="logout.php" class="logout-btn">Logout</a>
            </div> 
        </div>
    </header>

    <div class="hero-section">
        <div class="hero-background"></div>

        <div class="hero-content">
            
            <h2>Welcome to <br><b>The Cozy Bistro</b></h2>
            <p>
                Enjoy the warmth of home-cooked meals and cozy ambiance. 
                Where the taste meets Health, Happiness and Hospitality!
            </p>
        </div>
    </div>

    <footer>
        <div class="footer-contact">
            <p>201- 1st Floor, Trident Plaza, Satellite Road, Ahmedabad</p>
            <p>Email: <a href="mailto:thecosybistro24@gmail.com">thecosybistro24@gmail.com</a></p>
            <p>Call: <a href="tel:9595959595">9595959595</a></p>
        </div>
        <div class="footer-copy">
            &copy; 2025 The Cozy Bistro | All rights reserved
        </div>
    </footer>

</body>
</html>
