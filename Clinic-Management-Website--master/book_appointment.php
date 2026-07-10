<?php
// Include database connection
include("db.php");
include 'head.php';

// Start session to get logged-in user details
session_start();

if (!isset($_SESSION['patient_id'])) {
    echo "<script>alert('Please log in to book an appointment.'); window.location.href='login.php';</script>";
    exit();
}

// Get logged-in user's details
$patient_id = $_SESSION['patient_id'];
$query = "SELECT email FROM patient_registration WHERE patient_id = '$patient_id'";
$result = mysqli_query($con, $query);
$user = mysqli_fetch_assoc($result);
$loggedInEmail = $user['email'] ?? '';

// Fetch all specialties from the database
$query = "SELECT special_id, special_name FROM specialties";
$result = mysqli_query($con, $query);
$specialties = mysqli_fetch_all($result, MYSQLI_ASSOC);

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $patient_name = mysqli_real_escape_string($con, $_POST['patient_name']);
    $special_id = mysqli_real_escape_string($con, $_POST['special_id']);
    $appointment_date = mysqli_real_escape_string($con, $_POST['appointment_date']);
    $appointment_time = mysqli_real_escape_string($con, $_POST['appointment_time']);
    $age = mysqli_real_escape_string($con, $_POST['age']);
    $gender = mysqli_real_escape_string($con, $_POST['gender']);
    $address = mysqli_real_escape_string($con, $_POST['address']);
    $contact_number = mysqli_real_escape_string($con, $_POST['contact_number']);
    $gmail = $loggedInEmail; // Fetch email automatically
    $status = 'pending';

    if (empty($patient_name) || empty($special_id) || empty($appointment_date) || empty($appointment_time) || empty($age) || empty($gender) || empty($address) || empty($contact_number)) {
        echo "<script>alert('Please fill all the fields');</script>";
    } else {
        $query = "INSERT INTO appointments (patient_name, gmail, age, gender, address, contact_number, special_id, appointment_date, appointment_time, status) 
                  VALUES ('$patient_name', '$gmail', '$age', '$gender', '$address', '$contact_number', '$special_id', '$appointment_date', '$appointment_time', '$status')";

        if (mysqli_query($con, $query)) {
            echo "<script>alert('Appointment booked successfully!');</script>";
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
    <title>Book Appointment</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: url('images/Bgimg.jpg') no-repeat center center fixed;
            background-size: cover;
            font-family: Arial, sans-serif;
        }
        
        .appointment-container {
            width: 90%;
            max-width: 400px;
            margin: 50px auto;
            padding: 20px;
            background: white;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            text-align: center;
        }

        .appointment-container h2 {
            margin-bottom: 20px;
            color: #0d0000;
            font-size: 24px;
        }

        .form-group {
            margin-bottom: 15px;
            text-align: left;
        }

        .form-group label {
            display: block;
            font-weight: bold;
            margin-bottom: 5px;
            font-size: 14px;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 14px;
            box-sizing: border-box;
        }

        .error-message {
            color: red;
            font-size: 0.9rem;
        }

        .btn-primary {
            background-color: #d94f0b;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            width: 100%;
            font-size: 16px;
        }

        .btn-primary:hover {
            background-color: #a63d09;
        }

        @media (max-width: 480px) {
            .appointment-container {
                width: 95%;
                padding: 15px;
            }

            .appointment-container h2 {
                font-size: 20px;
            }

            .form-group label {
                font-size: 13px;
            }

            .form-group input,
            .form-group select {
                font-size: 13px;
                padding: 8px;
            }

            .btn-primary {
                font-size: 14px;
                padding: 10px;
            }
        }
    </style>
<script>
    // Block past dates and auto-fill today's date and time
    window.onload = function () {
        const dateInput = document.getElementById("appointment_date");
        const timeInput = document.getElementById("appointment_time");

        const now = new Date();
        const today = now.toISOString().split('T')[0]; // YYYY-MM-DD
        const time = now.toTimeString().split(' ')[0].slice(0, 5); // HH:MM

        dateInput.min = today;
        dateInput.value = today;

        timeInput.value = time;
    };
</script>
</head>
<body>
    <div class="container">
        <div class="appointment-container">
            <h2>Book Your Appointment</h2>
            <form method="POST">
                <div class="form-group">
                    <label for="patient_name">Name</label>
                    <input type="text" id="patient_name" name="patient_name" placeholder="Enter Your Name" required pattern="^[A-Za-z\s]+$" title="Only letters allowed">
                </div>
                <div class="form-group">
                    <label for="gmail">Gmail</label>
                    <input type="email" id="gmail" name="gmail" value="<?= htmlspecialchars($loggedInEmail); ?>" readonly pattern="^[a-zA-Z0-9._%+-]+@gmail\.com$" title="Enter a valid Gmail address">
                </div>
                <div class="form-group">
                    <label for="age">Age</label>
                    <input type="number" id="age" name="age" placeholder="Enter Your Age" required min="5" max="120">
                </div>
                <div class="form-group">
                    <label for="gender">Gender</label>
                    <select id="gender" name="gender" required>
                        <option value="">--Select Gender--</option>
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                        <option value="Other">Other</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="address">Address</label>
                    <textarea id="address" name="address" placeholder="Enter Your Address" required></textarea>
                </div>
                <div class="form-group">
                    <label for="contact_number">Phone</label>
                    <input type="text" id="contact_number" name="contact_number" placeholder="Phone Number" required pattern="^\d{10}$" title="Enter a 10-digit phone number">
                </div>
                <div class="form-group">
                    <label for="special_id">Select Treatment</label>
                    <select id="special_id" name="special_id" required>
                        <option value="">--Select Specialty--</option>
                        <?php foreach ($specialties as $specialty): ?>
                            <option value="<?= htmlspecialchars($specialty['special_id']); ?>">
                                <?= htmlspecialchars($specialty['special_name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="appointment_date">Appointment Date</label>
                    <input type="date" id="appointment_date" name="appointment_date" required>
                </div>
                <div class="form-group">
                    <label for="appointment_time">Appointment Time</label>
                    <input type="time" id="appointment_time" name="appointment_time" required>
                </div>
                <button type="submit" class="btn-primary">Book Appointment</button>
            </form>
        </div>
    </div>
</body>
</html>

 <?php include_once 'footer.php'; ?>