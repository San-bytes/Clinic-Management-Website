<?php
session_start();
include("db.php");

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $Username = mysqli_real_escape_string($con, $_POST['username']);
    $Password = mysqli_real_escape_string($con, $_POST['password']);
    $Usertype = mysqli_real_escape_string($con, $_POST['usertype']);

    if ($Usertype === 'doctor') {
        $query = "SELECT * FROM doctor_details WHERE doctor_name='$Username'";
        $result = mysqli_query($con, $query);
        $row = mysqli_fetch_assoc($result);

        if ($row && $Password === $row['doctor_password']) {
            $_SESSION['username'] = $row['doctor_name'];
            $_SESSION['doctor_id'] = $row['doctor_id'];
            $_SESSION['usertype'] = 'doctor';
            header("Location: view_appointments.php");
            exit();
        } else {
            echo "<script>alert('Invalid Doctor Credentials');</script>";
        }

    } elseif ($Usertype === 'patient') {
        $query = "SELECT * FROM patient_registration WHERE patient_name='$Username'";
        $result = mysqli_query($con, $query);
        $row = mysqli_fetch_assoc($result);

        if ($row && $Password === $row['password']) {
            $_SESSION['username'] = $row['patient_name'];
            $_SESSION['patient_id'] = $row['patient_id'];
            $_SESSION['usertype'] = 'patient';
            header("Location: book_appointment.php");
            exit();
        } else {
            echo "<script>alert('Invalid Patient Credentials');</script>";
        }

    } elseif ($Usertype === 'admin') {
        $query = "SELECT * FROM admin WHERE username='$Username'";
        $result = mysqli_query($con, $query);

        if (!$result) {
            die("Query Failed: " . mysqli_error($con));
        }

        $row = mysqli_fetch_assoc($result);

        if ($row) {
            if ($Password === $row['password']) {
                $_SESSION['username'] = $row['username'];
                $_SESSION['admin_id'] = $row['admin_id'];
                $_SESSION['usertype'] = 'admin';
                header("Location: adminindex.php");
                exit();
            } else {
                echo "<script>alert('Password does not match');</script>";
            }
        } else {
            echo "<script>alert('Admin Username not found');</script>";
        }
    }
} 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Login</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f9f7f1;
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }
        .form-card {
            width: 100%;
            max-width: 400px;
            background-color: #fff;
            border-radius: 12px;
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
            padding: 30px;
            text-align: center;
            animation: fadeIn 0.3s ease-in-out;
        }
        .form-card h2 {
            color: #d94f0b;
            font-size: 24px;
            margin-bottom: 20px;
        }
        .form-group {
            text-align: left;
            margin-bottom: 15px;
            position: relative;
        }
        .form-group label {
            font-weight: bold;
            color: #333;
            display: block;
            margin-bottom: 5px;
        }
        .form-control {
            width: 100%;
            padding: 10px;
            border-radius: 6px;
            border: 1px solid #55631e;
            font-size: 16px;
            transition: 0.3s;
            box-sizing: border-box;
        }
        .form-control:focus {
            border-color: #d94f0b;
            box-shadow: 0 0 5px rgba(217, 79, 11, 0.5);
            outline: none;
        }
        .password-container {
            position: relative;
        }
        .password-container input {
             width: 100%;
            padding-right: 40px; /* Space for the eye icon */
        }
        .password-container i {
            position: absolute;
            top: 50%;
            right: 12px;
            transform: translateY(-50%);
            cursor: pointer;
            color: #666;
            font-size: 18px;
        }
        .btn-primary {
            background-color: #d94f0b;
            border: none;
            color: #fff;
            font-size: 18px;
            padding: 10px;
            border-radius: 6px;
            cursor: pointer;
            width: 100%;
            transition: 0.3s;
        }
        .btn-primary:hover {
            background-color: #a33c07;
        }
        .form-card p {
            margin-top: 15px;
            font-size: 14px;
        }
        .form-card a {
            color: #d94f0b;
            text-decoration: none;
            font-weight: bold;
        }
        .form-card a:hover {
            text-decoration: underline;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
    <div class="form-card">
        <h2>Patient Login</h2>
        <form method="POST">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" class="form-control" id="username" name="username" placeholder="Enter your username" required>
            </div>

            <div class="form-group password-container">
                <label for="password">Password</label>
                <input type="password" class="form-control" id="password" name="password" placeholder="Enter your password" required>
                <i class="fas fa-eye" id="togglePassword"></i>
            </div>

            <input type="hidden" name="usertype" value="patient">

            <button type="submit" class="btn-primary">Login</button>

            <p>Don't have an account? <a href="patient_registration.php">Register</a></p>
        </form>
    </div>

    <script>
        document.getElementById('togglePassword').addEventListener('click', function () {
            let password = document.getElementById('password');
            let type = password.type === 'password' ? 'text' : 'password';
            password.type = type;
            this.classList.toggle('fa-eye-slash');
        });
    </script>
</body>
</html>