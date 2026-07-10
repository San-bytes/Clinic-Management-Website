<?php
include("db.php");
// Fetch appointments along with the specialty name
$query = "
    SELECT a.id, a.patient_name, a.appointment_date, a.appointment_time, a.status, a.gmail, s.special_name AS specialty
    FROM appointments a
    JOIN specialties s ON a.special_id = s.special_id
    ORDER BY a.appointment_date ASC, a.appointment_time ASC
";
$result = mysqli_query($con, $query);
$appointments = mysqli_fetch_all($result, MYSQLI_ASSOC);
// Handle status change of appointments
if (isset($_GET['status_id']) && isset($_GET['status'])) {
    $status_id = $_GET['status_id'];
    $new_status = $_GET['status'];
    
    // Update the appointment status
    $update_query = "UPDATE appointments SET status = '$new_status' WHERE id = $status_id";
    
    if (mysqli_query($con, $update_query)) {
        // Fetch the patient's email and name after the status update
        $fetch_email_query = "SELECT gmail, patient_name, appointment_date, appointment_time FROM appointments WHERE id = $status_id";
        $email_result = mysqli_query($con, $fetch_email_query);
        $appointment = mysqli_fetch_assoc($email_result);
        
        if ($appointment) {
            $gmail = $appointment['gmail'];
            $patient_name = $appointment['patient_name'];

            // Send email notification to the patient
            if ($gmail) {
                $subject = "Appointment Status Updated";
                $message = "Dear " . $patient_name . ",\n\nYour appointment scheduled for " . $appointment['appointment_date'] . " at " . $appointment['appointment_time'] . " has been updated to: $new_status.\n\nBest regards,\nPatil's Clinic";

                // Sending email logic here (example with basic PHP mail function)
                $sender_name = "Patil's Dhanavantri Ayurvedalaya";
                $sender_email = "sonuvaishu38@gmail.com";
                $recipient_email = $gmail; // Dynamically set the patient's email

                // Send the email
                if (mail($recipient_email, $subject, $message, "From: $sender_name <$sender_email>")) {
                    echo "<script>alert('Appointment status updated successfully and email sent to the patient.');</script>";
                } else {
                    echo "<script>alert('Appointment status updated, but error in sending email.');</script>";
                }
            } else {
                echo "<script>alert('Appointment status updated successfully, but no email found for the patient.');</script>";
            }
        } else {
            echo "<script>alert('Error: Unable to fetch the appointment details.');</script>";
        }
    } else {
        echo "<script>alert('Error: " . mysqli_error($con) . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Appointments</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Global Styling */
        body {
            background-color: #f9f7f1;
            font-family: 'Arial', sans-serif;
        }

        .container {
            background-color: #fff;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            border-left: 6px solid #d94f0b;
        }

        h2 {
            color: #55631e;
            font-weight: bold;
            margin-bottom: 20px;
        }

        table {
            margin-top: 20px;
        }

        thead {
            background-color: #d94f0b;
            color: white;
            font-weight: bold;
        }

        th, td {
            text-align: center;
            vertical-align: middle;
        }

        .pending {
            color: blue;
        }

        .confirmed {
            color: green;
        }

        .cancelled {
            color: red;
        }

        .form-select {
            width: 100%;
        }

        .action-button {
            padding: 6px 12px;
            border-radius: 6px;
            cursor: pointer;
            color: white;
            border: none;
            transition: 0.3s;
        }

        .confirm-btn {
            background-color: #28a745;
        }

        .cancel-btn {
            background-color: #dc3545;
        }

        .action-button:hover {
            opacity: 0.8;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .container {
                padding: 20px;
            }

            th, td {
                font-size: 14px;
            }
        }
    </style>
</head>
              <!-- Back Button -->
        <div class="mb-3 mt-3">
            <button onclick="window.history.back()" class="btn btn-secondary">Back</button>
        </div>
<body>
    <div class="container mt-5">
        <h2>All Appointments</h2>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Patient Name</th>
                    <th>Specialty</th>
                    <th>Appointment Date</th>
                    <th>Appointment Time</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($appointments) > 0): ?>
                    <?php foreach ($appointments as $appointment): ?>
                        <tr>
                            <td><?= $appointment['id']; ?></td>
                            <td><?= $appointment['patient_name']; ?></td>
                            <td><?= $appointment['specialty']; ?></td>
                            <td><?= $appointment['appointment_date']; ?></td>
                            <td><?= $appointment['appointment_time']; ?></td>
                            <td class="<?= strtolower($appointment['status']); ?>">
                                <!-- Display status with color class -->
                                <?= ucfirst($appointment['status']); ?>
                            </td>
                            <td>
                                <!-- Status dropdown for changing status -->
                                <select class="form-select form-select-sm" onchange="updateStatus(<?= $appointment['id']; ?>, this.value)">
                                    <option value="pending" <?= $appointment['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                    <option value="confirmed" <?= $appointment['status'] == 'confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                                    <option value="cancelled" <?= $appointment['status'] == 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                                </select>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="text-center">No appointments found</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <script>
        // Function to handle status change via dropdown
        function updateStatus(appointmentId, status) {
            // Make the GET request to update the status in the database
            window.location.href = "view_appointments.php?status_id=" + appointmentId + "&status=" + status;
        }
    </script>
</body>
</html>
