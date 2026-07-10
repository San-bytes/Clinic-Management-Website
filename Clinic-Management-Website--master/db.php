<?php
$con = mysqli_connect("localhost", "root", "", "ayurveda");

if (mysqli_connect_errno()) {
    // If there is an error, display it
    die("Connection failed: " . mysqli_connect_error());
}
?>