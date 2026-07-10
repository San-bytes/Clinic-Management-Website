<?php
session_start();
include('db.php');

// Redirect if not logged in
if (!isset($_SESSION['usertype']) || $_SESSION['usertype'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Handle Billing Form Submission
if (isset($_POST['submit'])) {
    $patient_id = $_POST['patient_id'];
    $amount = $_POST['amount'];
    $service_provided = $_POST['service_provided'];
    $bill_date = $_POST['bill_date'];

    $query = "INSERT INTO billing (patient_id, amount, service_provided, billing_date) 
              VALUES ('$patient_id', '$amount', '$service_provided', '$bill_date')";

    if ($con->query($query) === TRUE) {
        $last_id = $con->insert_id;
        echo "<script>window.location.href='billingreceipt.php?id=$last_id';</script>";
        exit();
    } else {
        echo "Error: " . $con->error;
    }
}


// Fetch patient list for dropdown
$patient_query = "SELECT patient_id, patient_name FROM patient_registration";
$patient_result = $con->query($patient_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Billing History</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        body {
            background-color: #f4f7fc;
            font-family: Arial, sans-serif;
        }

        .billing-card {
            max-width: 600px;
            margin: auto;
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            padding: 30px;
            margin-top: 50px;
        }

        h2 {
            text-align: center;
            color: #d94f0b;
            margin-bottom: 20px;
        }

        label {
            font-weight: bold;
            color: #333;
        }

        .form-control, .form-select {
            border-radius: 8px;
            margin-bottom: 15px;
        }

        .form-control:focus, .form-select:focus {
            border-color: #d94f0b;
            box-shadow: 0 0 5px rgba(217, 79, 11, 0.5);
        }

        .btn-primary {
            background-color: #d94f0b;
            border-color: #d94f0b;
            width: 100%;
        }

        .btn-primary:hover {
            background-color: #a33b08;
            border-color: #a33b08;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="billing-card">
            <h2>ADD BILLING HISTORY</h2>
            <form method="POST">
                <!-- Patient ID Dropdown -->
                <div class="mb-3">
                    <label for="patient_id" class="form-label">Select Patient ID:</label>
                    <select class="form-select" name="patient_id" id="patient_id" required>
                        <option value="">Select ID</option>
                        <?php while ($row = $patient_result->fetch_assoc()): ?>
                            <option value="<?php echo $row['patient_id']; ?>">
                                <?php echo $row['patient_id']; ?> - <?php echo $row['patient_name']; ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <!-- Auto-filled Patient Details -->
                <div class="mb-3">
                    <input type="text" class="form-control" id="patient_name" placeholder="Patient Name" readonly>
                </div>
                <div class="mb-3">
                    <input type="text" class="form-control" id="contact_number" placeholder="Contact Number" readonly>
                </div>
                <div class="mb-3">
                    <input type="email" class="form-control" id="email" placeholder="Email" readonly>
                </div>

                <!-- Billing Details -->
                <div class="mb-3">
                    <input type="text" class="form-control" name="amount" placeholder="Amount" required>
                </div>
                <div class="mb-3">
                    <input type="text" class="form-control" name="service_provided" placeholder="Service Provided" required>
                </div>
                <div class="mb-3">
                    <input type="date" class="form-control" name="bill_date" required>
                </div>
                <div class="mb-3">
                    <input type="time" class="form-control" name="bill_time" required>
                </div>

                <button type="submit" class="btn btn-primary" name="submit">Add Billing</button>
                 <!-- Back Button -->
               <a href="adminindex.php" class="btn btn-secondary w-100 mt-2">Back</a>
            </form>
        </div>
    </div>

    <!-- AJAX to Fetch Patient Details -->
    <script>
        $(document).ready(function () {
            $('#patient_id').change(function () {
                var patient_id = $(this).val();
                if (patient_id !== '') {
                    $.ajax({
                        url: 'fetch_patient_details.php',
                        method: 'POST',
                        data: { patient_id: patient_id },
                        dataType: 'json',
                        success: function (data) {
                            if (data.error) {
                                alert(data.error);  // Display backend error
                            } else {
                                $('#patient_name').val(data.patient_name);
                                $('#contact_number').val(data.contact_number);
                                $('#email').val(data.email);
                            }
                        },
                        error: function (xhr, status, error) {
                            console.log("XHR Response:", xhr.responseText);
                            alert('Failed to fetch patient details.');
                        }
                    });
                } else {
                    $('#patient_name').val('');
                    $('#contact_number').val('');
                    $('#email').val('');
                }
            });
        });
            document.addEventListener("DOMContentLoaded", function () {
        // Auto-fill current date
        let today = new Date().toISOString().split('T')[0];
        document.querySelector("input[name='bill_date']").value = today;

        // Auto-fill current time
        let now = new Date();
        let hours = String(now.getHours()).padStart(2, '0');
        let minutes = String(now.getMinutes()).padStart(2, '0');
        document.querySelector("input[name='bill_time']").value = `${hours}:${minutes}`;
    });
    </script>
</body>
</html>
<hr>
<h4 class="text-center mt-4 mb-3">Billing History</h4>
<div class="table-responsive">
    <table class="table table-striped table-bordered">
        <thead class="table-dark">
            <tr>
                <th>Billing ID</th>
                <th>Patient ID</th>
                <th>Patient Name</th>
                <th>Amount</th>
                <th>Service Provided</th>
                <th>Billing Date</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $billing_query = "SELECT b.bill_id, b.patient_id, p.patient_name, b.amount, b.service_provided, b.billing_date
                              FROM billing b
                              JOIN patient_registration p ON b.patient_id = p.patient_id
                              ORDER BY b.bill_id DESC";
            $billing_result = $con->query($billing_query);

            if ($billing_result && $billing_result->num_rows > 0):
                while ($bill = $billing_result->fetch_assoc()):
            ?>
                <tr>
                    <td><?php echo $bill['bill_id']; ?></td>
                    <td><?php echo $bill['patient_id']; ?></td>
                    <td><?php echo $bill['patient_name']; ?></td>
                    <td><?php echo $bill['amount']; ?></td>
                    <td><?php echo $bill['service_provided']; ?></td>
                    <td><?php echo $bill['billing_date']; ?></td>
                </tr>
            <?php
                endwhile;
            else:
            ?>
                <tr><td colspan="6" class="text-center">No billing records found.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
