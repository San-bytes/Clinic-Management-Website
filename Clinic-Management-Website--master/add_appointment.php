<?php
session_start();
include('db.php');

if (!isset($_SESSION['usertype']) || $_SESSION['usertype'] !== 'admin') {
    header("Location: login.php");
    exit();
}


// specialties from the database
$query = "SELECT special_id, special_name FROM specialties";
$result = mysqli_query($con, $query);
$specialties = mysqli_fetch_all($result, MYSQLI_ASSOC);

if (isset($_POST['submit'])) {
    // Sanitize form inputs to avoid SQL Injection
    $patient_name = mysqli_real_escape_string($con, $_POST['patient_name']);
    $gmail = mysqli_real_escape_string($con, $_POST['gmail']);
    $age = mysqli_real_escape_string($con, $_POST['age']);
    $gender = mysqli_real_escape_string($con, $_POST['gender']);
    $address = mysqli_real_escape_string($con, $_POST['address']);
    $contact_number = mysqli_real_escape_string($con, $_POST['contact_number']);
    $special_id = mysqli_real_escape_string($con, $_POST['special_id']);
    $appointment_date = mysqli_real_escape_string($con, $_POST['appointment_date']);
    $appointment_time = mysqli_real_escape_string($con, $_POST['appointment_time']);
    $status = 'pending'; // Default status for new appointments

   // fileds should not be empty and to make sure it is not empty
    if (empty($patient_name) || empty($gmail) || empty($age) || empty($gender) || empty($address) || empty($contact_number) || empty($speciality_id) || empty($appointment_date) || empty($appointment_time)) {
        echo "<script>alert('Please fill all the fields');</script>";
    } else {
        // Insert the appointment into the database(same column names that i used in table)
      $query = "INSERT INTO appointments (patient_name, gmail, age, gender, address, contact_number, special_id, appointment_date, appointment_time, status) 
          VALUES ('$patient_name', '$gmail', '$age', '$gender', '$address', '$contact_number', '$special_id', '$appointment_date', '$appointment_time', '$status')";


        if (mysqli_query($con, $query)) {
            echo "<script>alert('Appointment added successfully!');</script>";
        } else {
            echo "<script>alert('Error: " . mysqli_error($con) . "');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Appointment</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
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
            max-width: 600px;
            background-color: #fff;
            border-radius: 12px;
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
            padding: 35px;
            animation: fadeIn 0.3s ease-in-out;
        }
        .form-card h4 {
            color: #2b1d1d;
            text-align: center;
            font-weight: bold;
            margin-bottom: 5px;
        }
        .form-card h2 {
            color: #d94f0b;
            text-align: center;
            font-size: 22px;
            margin-bottom: 25px;
        }
        .form-control, .form-select, textarea {
            border-radius: 8px;
            border: 1px solid #55631e;
            transition: 0.3s;
        }
        .form-control:focus, .form-select:focus, textarea:focus {
            border-color: #d94f0b;
            box-shadow: 0 0 5px rgba(217, 79, 11, 0.5);
        }
        .btn-primary {
            background-color: #d94f0b;
            border-color: #d94f0b;
            font-weight: bold;
            border-radius: 8px;
            transition: 0.3s;
        }
        .btn-primary:hover {
            background-color: #a33c07;
            border-color: #a33c07;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @media (max-width: 768px) {
            .form-card {
                padding: 25px;
            }
        }
    </style>
    <script>
        function setCurrentTime() {
            let now = new Date();
            let hours = now.getHours().toString().padStart(2, '0');
            let minutes = now.getMinutes().toString().padStart(2, '0');
            document.getElementById("appointment_time").value = hours + ":" + minutes;
        }

        function validateForm() {
            let name = document.getElementById("patient_name").value.trim();
            let email = document.getElementById("gmail").value.trim();
            let age = document.getElementById("age").value;
            let phone = document.getElementById("contact_number").value.trim();
            let address = document.getElementById("address").value.trim();
            let date = document.getElementById("appointment_date").value;

            let nameRegex = /^[A-Za-z\s]+$/;
            let emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            let phoneRegex = /^[0-9]{10}$/;

            if (!nameRegex.test(name)) {
                alert("Please enter a valid name (only letters and spaces allowed).");
                return false;
            }
            if (!emailRegex.test(email)) {
                alert("Please enter a valid email.");
                return false;
            }
            if (age < 1 || age > 120) {
                alert("Please enter a valid age between 1 and 120.");
                return false;
            }
            if (!phoneRegex.test(phone)) {
                alert("Please enter a valid 10-digit phone number.");
                return false;
            }
            if (address.length < 5) {
                alert("Address should be at least 5 characters long.");
                return false;
            }
            let today = new Date().toISOString().split("T")[0];
            if (date < today) {
                alert("Appointment date cannot be in the past.");
                return false;
            }
            return true;
        }

        document.addEventListener("DOMContentLoaded", function () {
            let today = new Date().toISOString().split('T')[0]; 
            document.getElementById("appointment_date").value = today; 

            let now = new Date();
            let hours = String(now.getHours()).padStart(2, '0'); 
            let minutes = String(now.getMinutes()).padStart(2, '0'); 
            document.getElementById("appointment_time").value = `${hours}:${minutes}`;
        });
    </script>
</head>
<body>
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="form-card">
                    <h4>ADMIN PANEL</h4>
                    <h2>ADD APPOINTMENT</h2>
                    <form method="POST" onsubmit="return validateForm()">
                        <div class="mb-3">
                            <label for="patient_name" class="form-label">Name</label>
                            <input type="text" class="form-control" id="patient_name" name="patient_name" placeholder="Enter Patient's Name" required>
                        </div>

                        <div class="mb-3">
                            <label for="gmail" class="form-label">Gmail</label>
                            <input type="email" class="form-control" id="gmail" name="gmail" placeholder="Enter Patient's Email" required>
                        </div>

                        <div class="mb-3">
                            <label for="age" class="form-label">Age</label>
                            <input type="number" class="form-control" id="age" name="age" placeholder="Enter Patient's Age" required>
                        </div>

                        <div class="mb-3">
                            <label for="gender" class="form-label">Gender</label>
                            <select class="form-select" id="gender" name="gender" required>
                                <option value="">--Select Gender--</option>
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="address" class="form-label">Address</label>
                            <textarea class="form-control" id="address" name="address" placeholder="Enter Patient's Address" required></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="contact_number" class="form-label">Phone</label>
                            <input type="number" class="form-control" id="contact_number" name="contact_number" placeholder="Enter Patient's Phone Number" required>
                        </div>

                        <div class="mb-3">
                            <label for="appointment_date" class="form-label">Appointment Date</label>
                            <input type="date" class="form-control" id="appointment_date" name="appointment_date" readonly required>
                        </div>

                        <div class="mb-3">
                            <label for="appointment_time" class="form-label">Appointment Time</label>
                            <input type="time" class="form-control" id="appointment_time" name="appointment_time" readonly required>
                        </div>

                        <button type="submit" class="btn btn-primary w-100" name="submit">Add Appointment</button>
                    </form>
                </div>
            </div>
        </div>
                       <!-- Back Button -->
        <div class="mb-3 mt-3">
            <button onclick="window.history.back()" class="btn btn-secondary">Back</button>
        </div>
    </div>
</body>
</html>
