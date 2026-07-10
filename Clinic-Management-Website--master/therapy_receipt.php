<?php
session_start();
include('db.php');

if (!isset($_SESSION['usertype']) || $_SESSION['usertype'] !== 'admin') {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $patient_id = $_POST['patient_id'];
    $therapy_id = $_POST['therapy_id'];
    $scheduled_date = $_POST['scheduled_date'];
    $scheduled_time = $_POST['scheduled_time'];

    // Insert into therapy_schedule table
    $insert_query = "INSERT INTO therapy_scheduling (patient_id, therapy_id, scheduled_date, scheduled_time) 
                     VALUES ('$patient_id', '$therapy_id', '$scheduled_date', '$scheduled_time')";

    if (mysqli_query($con, $insert_query)) {
        // Fetch details for receipt
        $receipt_query = "SELECT pr.patient_name, t.name AS therapy_name, ts.scheduled_date, ts.scheduled_time
                          FROM therapy_scheduling ts
                          JOIN patient_registration pr ON ts.patient_id = pr.patient_id
                          JOIN therapy t ON ts.therapy_id = t.name
                          WHERE ts.schedule_id = LAST_INSERT_ID()";

        $receipt_result = mysqli_query($con, $receipt_query);
        $receipt = mysqli_fetch_assoc($receipt_result);
    } else {
        die("Error scheduling therapy: " . mysqli_error($con));
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Therapy Receipt</title>
    <style>
        /* Global Styles */
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Arial', sans-serif; }
        body { background-color: #f9f7f1; display: flex; justify-content: center; align-items: center; height: 100vh; }

        /* Receipt Container */
        .receipt {
            background: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.15);
            width: 420px;
            text-align: center;
            position: relative;
            border-top: 5px solid #d94f0b;
        }
        
        /* Logo & Clinic Info */
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        .header img {
            width: 80px;
            margin-bottom: 10px;
        }
        .header h1 {
            font-size: 20px;
            color: #0d0000;
            font-weight: bold;
        }

        /* Receipt Details */
        .receipt h2 {
            font-size: 18px;
            margin-bottom: 15px;
            color: #d94f0b;
        }
        .details {
            text-align: left;
            font-size: 16px;
            margin-top: 10px;
            color: #2b1d1d;
        }
        .details p {
            padding: 6px 0;
            border-bottom: 1px solid #ddd;
        }
        .details strong {
            color: #0d0000;
        }

        /* QR Code (Optional) */
        .qr-container {
            margin-top: 15px;
        }
        .qr-container img {
            width: 100px;
            height: 100px;
        }

        /* Button Styling */
        .btn {
            display: block;
            margin: 20px auto 0;
            padding: 10px 20px;
            background-color: #d94f0b;
            color: white;
            font-size: 16px;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            cursor: pointer;
            transition: 0.3s;
        }
        .btn:hover { background-color: #9b3406; }
        
        .back-btn {
            display: block;
            margin: 0 auto;
            margin-bottom: 20px;
            background-color: #6c757d;
            border: none;
            border-radius: 8px;
            padding: 10px 20px;
            color: #fff;
            text-align: center;
            text-decoration: none;
        }

        /* Print Media Query */
        @media print {
            .btn { display: none; }
            .receipt { box-shadow: none; border: 1px solid #ddd; }
        }
    </style>
</head>
<body>
<?php if (isset($receipt)): ?>
    <div class="receipt">
        <!-- Clinic Logo & Title -->
        <div class="header">
            <img src="images/loggo.png" alt="Clinic Logo">
            <h1>Patil's Dhanavantri Ayurvedalaya</h1>
        </div>

        <h2>Therapy Schedule Receipt</h2>

        <!-- Receipt Details -->
        <div class="details">
            <p><strong>Patient Name:</strong> <?= htmlspecialchars($receipt['patient_name']) ?></p>
            <p><strong>Therapy:</strong> <?= htmlspecialchars($receipt['therapy_name']) ?></p>
            <p><strong>Scheduled Date:</strong> <?= htmlspecialchars($receipt['scheduled_date']) ?></p>
            <p><strong>Scheduled Time:</strong> <?= htmlspecialchars($receipt['scheduled_time']) ?></p>
        </div>


        <!-- Print Button -->
        <button class="btn" onclick="window.print()">Print Receipt</button>
        <br>
            <br>
            <a href="adminindex.php" class="back-btn">← Back</a>
    </div>
<?php else: ?>
    <p style="text-align: center; color: red;">Error generating receipt. Please try again.</p>
<?php endif; ?>

</body>
</html>