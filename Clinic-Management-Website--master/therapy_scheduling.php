<?php
session_start();
include('db.php');


// Check if the user is logged in and is a doctor
if (!isset($_SESSION['usertype']) || $_SESSION['usertype'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Fetch available therapies
$therapy_query = "SELECT * FROM therapy";
$therapy_result = mysqli_query($con, $therapy_query);
$therapies = mysqli_fetch_all($therapy_result, MYSQLI_ASSOC);

// Fetch patient list for dropdown
$patient_query = "SELECT patient_id, patient_name FROM patient_registration";
$patient_result = mysqli_query($con, $patient_query);
$patients = mysqli_fetch_all($patient_result, MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Schedule Therapy</title>
   <style>
        /* Global Styles */
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Arial', sans-serif; }
        body { 
            background-color: #f9f7f1; 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            min-height: 100vh; 
        }

        /* Form Container */
        .form-container {
            background: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 500px;
            text-align: center;
            border-left: 6px solid #d94f0b;
        }

        h2 {
            font-size: 22px;
            margin-bottom: 20px;
            color: #55631e;
            font-weight: bold;
        }

        /* Form Elements */
        label {
            display: block;
            font-size: 16px;
            margin: 10px 0 5px;
            color: #2b1d1d;
            text-align: left;
        }

        select, input[type="text"], input[type="date"], input[type="time"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 16px;
            background: #f5e6d3;
            color: #2b1d1d;
        }

        input[type="submit"] {
            width: 100%;
            padding: 12px;
            background-color: #d94f0b;
            color: white;
            font-size: 16px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            transition: 0.3s;
        }

        input[type="submit"]:hover {
            background-color: #b74309;
        }


        .btn-secondary{
            background-color: #d94f0b;
            border-color: #d94f0b;
            width: 100%;
        }

        .btn-secondary:hover {
            background-color: #a33b08;
            border-color: #a33b08;
        }

        /* Responsive Design */
        @media (max-width: 600px) {
            .form-container {
                width: 90%;
            }
        }
    </style>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>

    <form method="POST" action="therapy_receipt.php">

        <h2>Schedule Therapy</h2>

        <!-- Patient ID Dropdown -->
        <label for="patient_id">Select Patient ID:</label>
        <select name="patient_id" id="patient_id" required>
            <option value="">Select Patient</option>
            <?php foreach ($patients as $patient): ?>
                <option value="<?= $patient['patient_id'] ?>"><?= $patient['patient_id'] ?> - <?= $patient['patient_name'] ?></option>
            <?php endforeach; ?>
        </select>

        <!-- Auto-filled Patient Name -->
        <label for="patient_name">Patient Name:</label>
        <input type="text" id="patient_name" name="patient_name" readonly required>

     <!-- Therapy Dropdown -->
<label for="therapy_id">Select Therapy:</label>
<select name="therapy_id" id="therapy_id" required>
    <option value="">Select Therapy</option>
    <?php foreach ($therapies as $therapy): ?>
        <option value=""><?= $therapy['name'] ?></option>
    <?php endforeach; ?>
</select>


        <!-- Schedule Date & Time -->
        <label for="scheduled_date">Scheduled Date:</label>
        <input type="date" name="scheduled_date" id="scheduled_date" required>

        <label for="scheduled_time">Scheduled Time:</label>
        <input type="time" name="scheduled_time" id="scheduled_time" required>

        <input type="submit" value="Schedule Therapy">
          <!-- Back Button -->
          <br>
          <br>
          <br>

            <button onclick="window.history.back()" class="btn btn-secondary">Back</button>
        
    </form>
<script>
        $(document).ready(function () {
            $('#patient_id').change(function () {
                var patient_id = $(this).val();
                if (patient_id !== '') {
                    $.ajax({
                        url: 'fetch_patient_details.php',
                        method: 'POST',
                        data: {patient_id: patient_id},
                        dataType: 'json',
                        success: function (data) {
                            $('#patient_name').val(data.patient_name);
                        },
                        error: function () {
                            alert('Error fetching patient details.');
                        }
                    });
                } else {
                    $('#patient_name').val('');
                }
            });
             // Get system date and time
        let now = new Date();
        let today = now.toISOString().split('T')[0];
        let currentHours = String(now.getHours()).padStart(2, '0');
        let currentMinutes = String(now.getMinutes()).padStart(2, '0');
        let currentTime = ${currentHours}:${currentMinutes};

        // Set minimum and default date
        $('#scheduled_date').attr('min', today).val(today);

        // Set default time
        $('#scheduled_time').val(currentTime);

        // On date change, validate time
        $('#scheduled_date').on('change', function () {
            let selectedDate = $(this).val();
            if (selectedDate === today) {
                $('#scheduled_time').attr('min', currentTime);
                if ($('#scheduled_time').val() < currentTime) {
                    $('#scheduled_time').val(currentTime);
                }
            } else {
                $('#scheduled_time').removeAttr('min');
            }
        });

            document.addEventListener("DOMContentLoaded", function () {
                let today = new Date().toISOString().split('T')[0];
                document.querySelector("#scheduled_date").min = today;
                document.querySelector("#scheduled_date").value = today;

                let now = new Date();
                let hours = String(now.getHours()).padStart(2, '0');
                let minutes = String(now.getMinutes()).padStart(2, '0');
                document.querySelector("#scheduled_time").value = ${hours}:${minutes};
            });
        });
    </script>
</body>
</html>