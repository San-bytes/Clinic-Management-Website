<?php
session_start();
// if (!isset($_SESSION['admin'])) {
//     header("Location:login.php");
//     exit();
// }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>
    <link rel="stylesheet" href="style.css">
</head>
<style type="text/css">
    /* General Reset */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Poppins', sans-serif;
}

/* Body Styling */
body {
    display: flex;
    background: #f9f7f1;
    color: #2b1d1d;
}

/* Sidebar Styling */
.sidebar {
    width: 270px;
    height: 100vh;
    background: linear-gradient(135deg, rgba(17, 24, 39, 0.9), rgba(55, 65, 81, 0.9));
    padding: 20px;
    position: fixed;
    left: 0;
    top: 0;
    display: flex;
    flex-direction: column;
    transition: all 0.3s ease-in-out;
    box-shadow: 4px 0 10px rgba(0, 0, 0, 0.2);
    backdrop-filter: blur(8px);
}

.sidebar h2 {
    color: #f5e6d3;
    text-align: center;
    margin-bottom: 25px;
    font-size: 24px;
    font-weight: bold;
    letter-spacing: 1px;
}

/* Sidebar Links */
.sidebar ul {
    list-style: none;
    padding: 0;
}

.sidebar ul li {
    margin: 15px 0;
}

.sidebar ul li a {
    text-decoration: none;
    color: #f9f7f1;
    display: flex;
    align-items: center;
    padding: 12px 15px;
    border-radius: 8px;
    transition: 0.3s ease-in-out;
    font-size: 16px;
    font-weight: 500;
}

.sidebar ul li a:hover {
    background: rgba(217, 79, 11, 0.8);
    transform: scale(1.05);
}

/* Sidebar Icons */
.sidebar ul li a i {
    margin-right: 12px;
    font-size: 18px;
}

/* Main Content */
.main-content {
    margin-left: 290px;
    padding: 40px;
    width: calc(100% - 290px);
    transition: margin-left 0.3s ease-in-out;
}

.main-content h2 {
    color: #0d0000;
    font-size: 26px;
    font-weight: bold;
    margin-bottom: 20px;
}

.main-content p {
    font-size: 16px;
    line-height: 1.6;
}

/* Dashboard Cards */
.dashboard-cards {
    display: flex;
    gap: 25px;
    margin-top: 20px;
}

.card {
    background: rgba(255, 255, 255, 0.1);
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 6px 15px rgba(0, 0, 0, 0.15);
    text-align: center;
    flex: 1;
    transition: transform 0.3s ease-in-out;
    backdrop-filter: blur(10px);
}

.card:hover {
    transform: translateY(-5px);
}

.card h3 {
    color: #d94f0b;
    font-size: 20px;
    margin-bottom: 10px;
}

.card p {
    font-size: 18px;
    font-weight: bold;
}

/* Responsive Design */
@media (max-width: 992px) {
    .sidebar {
        width: 220px;
    }

    .main-content {
        margin-left: 230px;
    }

    .dashboard-cards {
        flex-direction: column;
    }
}

@media (max-width: 768px) {
    .sidebar {
        width: 80px;
    }

    .sidebar h2 {
        display: none;
    }

    .sidebar ul li a {
        justify-content: center;
        padding: 12px;
    }

    .sidebar ul li a i {
        margin-right: 0;
    }

    .main-content {
        margin-left: 90px;
        width: calc(100% - 90px);
    }
}
/* Admin Banner Styling */
.admin-banner {
    margin-top: 20px;
    text-align: center;
}

.admin-banner img {
    width: 80%;
    max-width: 900px;
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
    transition: transform 0.3s ease-in-out;
}

.admin-banner img:hover {
    transform: scale(1.02);
}

</style>
<body>
    <!-- Admin Panel Wrapper -->
    <div class="admin-panel">
        <!-- Sidebar (Left Navigation) -->
        <div class="sidebar">
            <h2>Admin Panel</h2>
            <ul>
                <li><a href="doctor.php">Doctor Details</a></li>
                <li><a href="billing.php">Billing History</a></li>
                <li><a href="therapy_scheduling.php">Therapy</a></li>
                 <li><a href="appointments.pdf">Appointment Report</a></li>
                  <li><a href="adminlogout.php">Logout</a></li>
            </ul>
        </div>

    <!-- Main Content Area -->
    <div class="main-content">
        <h2>Welcome to the Admin Panel</h2>
        <p>This is the place where you can manage doctors, appointments, billing, and patients.</p>

    <!-- Admin Dashboard Image -->
    <div class="admin-banner">
        <img src="images/conditionswetreat.jpg" alt="Admin Dashboard">
    </div>
    </div>

    </div>
</body>
</html>