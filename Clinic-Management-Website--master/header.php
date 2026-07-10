<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ayurveda Services</title>
    <link rel="stylesheet" href="style.css">
    <script>
        function toggleMenu() {
            document.getElementById("nav-menu").classList.toggle("active");
        }
    </script>
</head>
<body>
    <header>
        <nav class="navbar">
            <div class="logo">
                  <a href="home.php" class="logo-link">
                    <img src="images/loggo.png" alt="Ayurveda Logo">
                    Patil's Dhanavantri Ayurvedalaya
                </a>
            </div>
            <ul class="nav-links" id="nav-menu">
    <li><a href="home.php">Home</a></li>
   <li class="dropdown">
    <a href="home.php#specialities">Specialities</a>
    <ul class="dropdown-menu">
        <li><a href="speciality_details.php?speciality=Asthma">Asthma</a></li>
        <li><a href="speciality_details.php?speciality=Piles">Piles</a></li>
        <li><a href="speciality_details.php?speciality=Liver%20and%20Kidney%20Diseases">Liver & Kidney Diseases</a></li>
        <li><a href="speciality_details.php?speciality=Thyroid%20Problems">Thyroid Problems</a></li>
        <li><a href="speciality_details.php?speciality=Joint%20and%20Back%20Pain">Joint & Back Pain</a></li>
        <li><a href="speciality_details.php?speciality=Skin%20Diseases">Skin Diseases</a></li>
        <li><a href="speciality_details.php?speciality=PCOD%20and%20PCOS">PCOD & PCOS</a></li>
        <li><a href="speciality_details.php?speciality=Stroke%20Treatment">Stroke Treatment</a></li>
        <li><a href="speciality_details.php?speciality=Kidney%20Stone">Kidney Stone</a></li>
        <li><a href="speciality_details.php?speciality=Varicose%20Veins">Varicose Veins</a></li>
    </ul>
</li>
    <li class="dropdown">
    <a href="conditions.php">Conditions We Treat</a>
    <ul class="dropdown-menu">
        <li><a href="conditions.php#joint-pain">Joint Pain</a></li>
        <li><a href="conditions.php#digestive-issues">Digestive Issues</a></li>
        <li><a href="conditions.php#migraine">Migraine</a></li>
        <li><a href="conditions.php#skin-disorders">Skin Disorders</a></li>
        <li><a href="conditions.php#stress-anxiety">Stress & Anxiety</a></li>
        <li><a href="conditions.php#weight-management">Weight Management</a></li>
    </ul>
</li>

    <li><a href="book_appointment.php">Appointment</a></li>
    <li><a href="login.php" class="login-btn">Login</a></li>
</ul>

            <div class="menu-icon" onclick="toggleMenu()">☰</div>
        </nav>
    </header>

    <!-- Hero Section -->
    <section class="hero" style="background: url('images/Bgimg.jpg') center/cover no-repeat;">
        <div class="hero-content">
            <h1>Live Naturally, Heal Completely</h1>
            <a href="#" class="hero-btn">Learn More</a>

        </div>
    </section>
</body>
</html>
