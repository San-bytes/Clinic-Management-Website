<?php
session_start();
include('db.php');

// Fetch all specialties from the database
$query = "SELECT special_id, special_name FROM  specialties"; 
$result = mysqli_query($con, $query);
$specialties = mysqli_fetch_all($result, MYSQLI_ASSOC);

if (!isset($_SESSION['usertype']) || $_SESSION['usertype'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$added_doctor = null; // Variable to hold doctor details after adding

if (isset($_POST['submit'])) {
    $doctor_name = $_POST['doctor_name'];
    $password = $_POST['password'];
    $doctor_contact = $_POST['doctor_contact'];
    $doctor_email = $_POST['doctor_email'];
    $avail_date = $_POST['avail_date'];
    $avail_time = $_POST['avail_time'];
    $specialty = $_POST['specialty'];

    // Check for missing fields
    if (empty($doctor_name) || empty($password) || empty($doctor_contact) || empty($doctor_email) || empty($avail_date) || empty($avail_time) || empty($specialty)) {
        echo "<script>alert('Please fill all the fields');</script>";
    } else {
        // Insert doctor details
        $query = "INSERT INTO doctor_details (doctor_name, doctor_password, doctor_phone, doctor_email, avail_date, avail_time, special_id) 
                  VALUES ('$doctor_name', '$password', '$doctor_contact', '$doctor_email', '$avail_date', '$avail_time', '$specialty')";

        if ($con->query($query) === TRUE) {
            echo "<script>alert('New doctor added successfully');</script>";

            // Fetch the newly added doctor's details
            $last_id = $con->insert_id;
            $doctor_query = "SELECT d.*, s.special_name 
                             FROM doctor_details d 
                             JOIN  specialties s ON d.special_id = s.special_id 
                             WHERE d.doctor_id = $last_id";
            $doctor_result = $con->query($doctor_query);
            $added_doctor = $doctor_result->fetch_assoc();
        } else {
            echo "Error: " . $con->error;
        }
    }
}

// Fetch all doctors to display
$doctor_query = "SELECT d.*, s.special_name 
                 FROM doctor_details d 
                 JOIN  specialties s ON d.special_id = s.special_id";
$doctor_result = $con->query($doctor_query);
$doctors = $doctor_result->fetch_all(MYSQLI_ASSOC);

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Doctor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            background-color: #f9f7f1;
            font-family: Arial, sans-serif;
        }
        .form-container {
            max-width: 500px;
            margin: auto;
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            margin-top: 50px;
        }
        h2 {
            text-align: center;
            color: #d94f0b;
        }
        .form-label {
            font-weight: bold;
            color: #2b1d1d;
        }
        .form-control, .form-select {
            border-radius: 8px;
            border: 1px solid #55631e;
        }
        .form-control:focus, .form-select:focus {
            border-color: #d94f0b;
            box-shadow: 0 0 5px rgba(217, 79, 11, 0.5);
        }
        .btn-primary {
            background-color: #d94f0b;
            border: none;
            border-radius: 8px;
            padding: 10px;
        }
        .btn-primary:hover {
            background-color: #a33c07;
        }
        .card {
            background: #fff;
            padding: 15px;
            border-radius: 10px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="form-container">
            <h2>Add Doctor</h2>
            <form method="POST">
                <div class="mb-3">
                    <label for="doctor_name" class="form-label">Doctor Name</label>
                    <input type="text" class="form-control" id="doctor_name" name="doctor_name" required>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" id="password" name="password" required>
                </div>
                <div class="mb-3">
                    <label for="doctor_contact" class="form-label">Contact</label>
                    <input type="text" class="form-control" id="doctor_contact" name="doctor_contact" required>
                </div>
                <div class="mb-3">
                    <label for="doctor_email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="doctor_email" name="doctor_email" required>
                </div>
                <div class="mb-3">
                    <label for="avail_date" class="form-label">Available Date</label>
                    <input type="date" class="form-control" id="avail_date" name="avail_date" required>
                </div>
                <div class="mb-3">
                    <label for="avail_time" class="form-label">Available Time</label>
                    <input type="time" class="form-control" id="avail_time" name="avail_time" required>
                </div>
                <div class="mb-3">
                    <label for="specialty" class="form-label">Specialty</label>
                    <select class="form-select" id="specialty" name="specialty" required>
                        <option value="">Select Specialty</option>
                        <?php foreach ($specialties as $specialty): ?>
                            <option value="<?= htmlspecialchars($specialty['special_id']); ?>">
                                <?= htmlspecialchars($specialty['special_name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <button type="submit" name="submit" class="btn btn-primary w-100">Add Doctor</button>
                <!-- Back Button -->
               <a href="adminindex.php" class="btn btn-secondary w-100 mt-2">Back</a>
            </form>
        </div>

        <div class="mt-5">
        <h3>Doctor List</h3>
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Contact</th>
                    <th>Email</th>
                    <th>Available Date</th>
                    <th>Available Time</th>
                    <th>Specialty</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($doctors as $doctor): ?>
                    <tr>
                        <td><?= htmlspecialchars($doctor['doctor_id']); ?></td>
                        <td><?= htmlspecialchars($doctor['doctor_name']); ?></td>
                        <td><?= htmlspecialchars($doctor['doctor_phone']); ?></td>
                        <td><?= htmlspecialchars($doctor['doctor_email']); ?></td>
                        <td><?= htmlspecialchars($doctor['avail_date']); ?></td>
                        <td><?= htmlspecialchars($doctor['avail_time']); ?></td>
                        <td><?= htmlspecialchars($doctor['special_name']); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
 <script>
        document.addEventListener("DOMContentLoaded", function () {
            // Email Validation (Only Gmail allowed)
            document.getElementById("doctor_email").addEventListener("input", function () {
                let emailPattern = /^[a-zA-Z0-9._%+-]+@gmail\.com$/;
                if (!emailPattern.test(this.value)) {
                    this.setCustomValidity("Please enter a valid Gmail address (example@gmail.com)");
                } else {
                    this.setCustomValidity("");
                }
            });

            // Contact Number Validation (Only Numbers)
            document.getElementById("doctor_contact").addEventListener("input", function () {
                this.value = this.value.replace(/\D/g, ""); // Remove non-numeric characters
            });

            // Available Date Validation (Future dates only)
            let dateField = document.getElementById("avail_date");
            let today = new Date().toISOString().split("T")[0];
            dateField.setAttribute("min", today); // Disable past dates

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
        });
            document.addEventListener("DOMContentLoaded", function () {
        // Doctor Name Validation (Only letters and spaces)
        document.getElementById("doctor_name").addEventListener("input", function () {
            this.value = this.value.replace(/[^a-zA-Z\s]/g, "");
        });

        // Password Validation (Only numbers, no letters)
        document.getElementById("password").addEventListener("input", function () {
            this.value = this.value.replace(/\D/g, ""); // Remove non-numeric characters
        });

        // Contact Number Validation (Only 10 digits)
        document.getElementById("doctor_contact").addEventListener("input", function () {
            this.value = this.value.replace(/\D/g, ""); // Remove non-numeric characters
            if (this.value.length > 10) {
                this.value = this.value.slice(0, 10); // Restrict to 10 digits
            }
        });
    });
    </script>

</body>
</body>
</html>