<?php
session_start();
include('db.php');

if (!isset($_SESSION['usertype']) || $_SESSION['usertype'] !== 'admin') {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['id'])) {
    echo "Invalid access.";
    exit();
}

$bill_id = $_GET['id'];

$query = "SELECT b.bill_id, b.patient_id, b.service_provided, b.amount, b.billing_date, 
                 p.patient_name, p.contact_number, p.email 
          FROM billing b
          JOIN patient_registration p ON b.patient_id = p.patient_id
          WHERE b.bill_id = '$bill_id'";

$result = $con->query($query);

if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();
} else {
    echo "No billing record found.";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Billing Receipt</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f7fc;
            font-family: Arial, sans-serif;
        }

        .receipt-card {
            max-width: 600px;
            margin: 30px auto 10px auto;
            background-color: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        h2 {
            color: #d94f0b;
            text-align: center;
            margin-bottom: 20px;
        }

        .receipt-info {
            margin-bottom: 15px;
        }

        .receipt-info strong {
            color: #333;
        }

        .btn-container {
            text-align: center;
            margin: 20px auto;
        }

        .btn-back, .btn-print {
            margin: 5px;
            background-color: #d94f0b;
            border: none;
            padding: 10px 20px;
            color: #fff;
            border-radius: 8px;
            text-decoration: none;
            display: inline-block;
        }

        .btn-back:hover, .btn-print:hover {
            background-color: #a33b08;
        }
    </style>
</head>
<body>

<div class="receipt-card" id="receipt-content">
    <h2>Billing Receipt</h2>

    <div class="receipt-info"><strong>Patient ID:</strong> <?php echo $row['patient_id']; ?></div>
    <div class="receipt-info"><strong>Patient Name:</strong> <?php echo $row['patient_name']; ?></div>
    <div class="receipt-info"><strong>Contact:</strong> <?php echo $row['contact_number']; ?></div>
    <div class="receipt-info"><strong>Email:</strong> <?php echo $row['email']; ?></div>
    <div class="receipt-info"><strong>Service Provided:</strong> <?php echo $row['service_provided']; ?></div>
    <div class="receipt-info"><strong>Amount:</strong> ₹<?php echo $row['amount']; ?></div>
    <div class="receipt-info"><strong>Billing Date & Time:</strong> <?php echo $row['billing_date']; ?></div>
</div>

<!-- Buttons Outside Form -->
<div class="btn-container">
    <a href="billing.php" class="btn-back">← Back to Billing</a>
    <button onclick="window.print()" class="btn-print">🖨️ Print Receipt</button>
</div>

</body>
</html>
