<?php
session_start();
include("db.php");
include 'head.php';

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
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            background: url('images/Bgimg.jpg') no-repeat center center fixed;
            background-size: cover;
            font-family: Arial, sans-serif;
        }
        .password-container {
            position: relative;
        }
        .password-container input {
            width: 100%;
            padding-right: 40px; /* Space for the eye icon */
        }
        .toggle-password {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            font-size: 18px;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <h2>Login</h2>
        <form method="POST" action="">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" required>
            </div>
            <div class="form-group password-wrapper">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
                <i class="toggle-password" onclick="togglePassword('password')">👁</i>
            </div>
            <div class="form-group">
                <label for="usertype">Login As</label>
                <select id="usertype" name="usertype" required>
                    <option value="doctor">Doctor</option>
                    <option value="patient">Patient</option>
                    <option value="admin">Admin</option>
                </select>
            </div>
            <button type="submit" class="login-btn">Login</button>
            <p class="login-text">Don't have an account? <a href="patient_registration.php">Sign Up</a></p>
        </form>
    </div>

    <script>
        function togglePassword(id) {
            let field = document.getElementById(id);
            field.type = field.type === 'password' ? 'text' : 'password';
        }

        // Password validation (Only numbers allowed)
        document.getElementById("password").addEventListener("input", function () {
            this.value = this.value.replace(/\D/g, ""); // Remove any non-numeric characters
        });
    </script>
</body>
</html>

<?php
include 'footer.php';
?>