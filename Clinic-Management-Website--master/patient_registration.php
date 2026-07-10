<?php
session_start();
include("db.php"); 
include 'head.php';
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    // Sanitize user inputs
    $PatientName = mysqli_real_escape_string($con, $_POST['patient_name']);
    $Gender = mysqli_real_escape_string($con, $_POST['gender']);
    $DOB = mysqli_real_escape_string($con, $_POST['date_of_birth']);
    $Contact = mysqli_real_escape_string($con, $_POST['contact_number']);
    $Email = mysqli_real_escape_string($con, $_POST['email']);
    $Password = mysqli_real_escape_string($con, $_POST['password']);
    $ConfirmPassword = mysqli_real_escape_string($con, $_POST['confirm_password']);

    // Validate inputs
    if (!empty($PatientName) && !empty($Gender) && !empty($DOB) && !empty($Contact) && !empty($Email) && !empty($Password)) {

        // Check if passwords match
       if ($Password === $ConfirmPassword) {
            // Hash the password before storing it
            $HashedPassword = password_hash($Password, PASSWORD_DEFAULT);

            // Insert query
            $query = "INSERT INTO patient_registration (patient_name, gender, date_of_birth, contact_number, email, password)
                      VALUES ('$PatientName', '$Gender', '$DOB', '$Contact', '$Email', '$Password')";

            if (mysqli_query($con, $query)) {
                echo "<script>alert('Successfully registered!'); window.location.href='login.php';</script>";
            } else {
                echo "<script>alert('Error: " . mysqli_error($con) . "');</script>";
            }
        } else {
            echo "<script>alert('Passwords do not match.');</script>";
        }
    } else {
        echo "<script>alert('Please fill out all fields.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Registration</title>
    <link rel="stylesheet" href="style.css"> <!-- Link to your CSS -->
     <style>
        body {
            background: url('images/Bgimg.jpg') no-repeat center center fixed;
            background-size: cover;
            font-family: Arial, sans-serif;
        }
</style>
</head>
<body>
    <div class="login-container">  <!-- Using the same class as login for consistency -->
        <h2>Patient Registration</h2>
        <form method="POST" action="">

            <div class="form-group">
                <label for="patient_name">Patient Name</label>
                <input type="text" id="patient_name" name="patient_name" required>
            </div>

            <div class="form-group">
                <label for="gender">Gender</label>
                <select id="gender" name="gender" required>
                    <option value="">Select Gender</option>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                    <option value="Other">Other</option>
                </select>
            </div>

            <div class="form-group">
            <label for="date_of_birth">Date of Birth</label>
            <input type="date" id="date_of_birth" name="date_of_birth" required>
            </div>

            <div class="form-group">
            <label for="contact_number">Contact Number</label>
            <input type="text" id="contact_number" name="contact_number" required>
            </div>

            <div class="form-group">
             <label for="email">Email Address</label>
             <input type="email" id="email" name="email" required>
             </div>

            <div class="form-group password-wrapper">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
                <i class="toggle-password" onclick="togglePassword('password')">👁</i>
            </div>

            <div class="form-group password-wrapper">
                <label for="confirm_password">Confirm Password</label>
                <input type="password" id="confirm_password" name="confirm_password" required>
                <i class="toggle-password" onclick="togglePassword('confirm_password')">👁</i>
            </div>

            <button type="submit" class="login-btn">Register</button>
            <p class="signup-text">Already registered? <a href="login.php">Login</a></p>

        </form>
         <!-- Back Button -->
        <div class="mb-3 mt-3">
            <button onclick="window.history.back()" class="btn btn-secondary">Back</button>
        </div>
    </div>

    <script>
            document.addEventListener("DOMContentLoaded", function () {
        // Email Validation (Only Gmail allowed)
        document.getElementById("email").addEventListener("input", function () {
            let emailPattern = /^[a-zA-Z0-9._%+-]+@gmail\.com$/;
            if (!emailPattern.test(this.value)) {
                this.setCustomValidity("Please enter a valid Gmail address (example@gmail.com)");
            } else {
                this.setCustomValidity("");
            }
        });

        // Contact Number Validation (Only Numbers)
        document.getElementById("contact_number").addEventListener("input", function () {
            this.value = this.value.replace(/\D/g, ""); // Remove non-numeric characters
        });

        // Date of Birth Validation (At least 5 years old)
        let dobField = document.getElementById("date_of_birth");
        let today = new Date();
        let minDate = new Date();
        minDate.setFullYear(today.getFullYear() - 5); // 5 years ago

        dobField.setAttribute("max", minDate.toISOString().split('T')[0]); // Set max allowed date
    });
                    // Password Confirmation Validation
        document.getElementById("confirm_password").addEventListener("input", function () {
            let password = document.getElementById("password").value;
            let confirmPassword = this.value;
            if (password !== confirmPassword) {
                this.setCustomValidity("Passwords do not match!");
            } else {
                this.setCustomValidity("");
            }
        });
                    function togglePassword(id) {
            let field = document.getElementById(id);
            field.type = field.type === 'password' ? 'text' : 'password';
        }
    </script>
</body>
</html>
<?php
include 'footer.php';
?>