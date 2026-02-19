<?php
session_start();
include 'db_connect.php';

// Check if doctor is logged in
if (!isset($_SESSION['doctor_loggedin']) || $_SESSION['doctor_loggedin'] !== true) {
    header("Location: doctor_login.php");
    exit;
}

// Get info from URL
$appointment_id = $_GET['id'] ?? 0;
$new_status = $_GET['status'] ?? '';
$doctor_name = $_SESSION['doctor_name'];

if ($appointment_id > 0 && ($new_status == 'Confirmed' || $new_status == 'Declined')) {

    // Security Check: Make sure this doctor is allowed to change this appointment
    $stmt = $conn->prepare("
        UPDATE appointments 
        SET status = ? 
        WHERE id = ? AND doctor_name = ?
    ");
    $stmt->bind_param("sis", $new_status, $appointment_id, $doctor_name);
    $stmt->execute();
    $stmt->close();
}

// Send the doctor back to their dashboard
header("Location: doctor.php");
exit;
?>