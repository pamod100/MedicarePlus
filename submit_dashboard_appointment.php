<?php
session_start();
include 'db_connect.php';

$response = array('status' => 'error', 'message' => 'An unknown error occurred.');

// 1. Check if patient is logged in
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    $response['message'] = 'You must be logged in to book an appointment.';
    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 2. Get data from the session and form
    $patient_id = $_SESSION['user_id'];
    $doctor_name = $_POST['doctor_name'] ?? '';
    $appointment_date = $_POST['appointment_date'] ?? '';
    $message_text = $_POST['message'] ?? '';

    // 3. Get patient's full name and mobile from DB
    $stmt = $conn->prepare("SELECT full_name, mobile_number FROM patients WHERE id = ?");
    $stmt->bind_param("i", $patient_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $patient = $result->fetch_assoc();
    $patient_name = $patient['full_name'];
    $mobile_number = $patient['mobile_number'];
    $stmt->close();

    // 4. Validation
    if (empty($doctor_name) || empty($appointment_date)) {
        $response['message'] = 'Please select a doctor and a date.';
    } else {
        // 5. Save the new appointment
        $stmt = $conn->prepare("
            INSERT INTO appointments (patient_id, patient_name, mobile_number, doctor_name, appointment_date, message)
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        $stmt->bind_param("isssss", $patient_id, $patient_name, $mobile_number, $doctor_name, $appointment_date, $message_text);

        try {
            if ($stmt->execute()) {
                $response['status'] = 'success';
                $response['message'] = 'Appointment request sent!';

                // Send the new appointment data back to the JavaScript
                $response['appointment'] = [
                    'doctor_name' => $doctor_name,
                    'appointment_date' => $appointment_date,
                    'status' => 'Pending'
                ];
            }
        } catch (mysqli_sql_exception $e) {
            $response['message'] = 'Database error. Could not submit request.';
            // error_log($e->getMessage()); // Uncomment this to log the real error
        }
        $stmt->close();
    }
} else {
    $response['message'] = 'Invalid request method.';
}

$conn->close();
header('Content-Type: application/json');
echo json_encode($response);
?>