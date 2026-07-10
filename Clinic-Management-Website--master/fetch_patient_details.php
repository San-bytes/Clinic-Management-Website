<?php
include('db.php');

if (isset($_POST['patient_id'])) {
    $patient_id = mysqli_real_escape_string($con, $_POST['patient_id']);
    
    // Correct field names as per your table
    $query = "SELECT patient_name, contact_number, email FROM patient_registration WHERE patient_id = '$patient_id'";
    $result = mysqli_query($con, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $data = mysqli_fetch_assoc($result);
        echo json_encode($data); // Send data as JSON
    } else {
        echo json_encode(['error' => 'Patient not found']);
    }
} else {
    echo json_encode(['error' => 'Invalid request']);
}
?>
