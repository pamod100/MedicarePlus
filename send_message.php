<?php
session_start();
include 'db_connect.php';

header('Content-Type: application/json');

$is_doctor = isset($_SESSION['doctor_id']);
$is_patient = isset($_SESSION['user_id']);

if (!$is_doctor && !$is_patient) {
    echo json_encode(['status' => 'error', 'message' => 'Not logged in.']);
    exit;
}

$message_text = trim($_POST['message_text'] ?? '');
if (empty($message_text)) {
    echo json_encode(['status' => 'error', 'message' => 'Message cannot be empty.']);
    exit;
}

$patient_id = null;
$doctor_id = null;
$sender_role = null;

if ($is_patient && isset($_POST['doctor_id'])) {
    $patient_id = $_SESSION['user_id'];
    $doctor_id = $_POST['doctor_id'] ?? 0; 
    $sender_role = 'patient';

} else if ($is_doctor && isset($_POST['patient_id'])) {
    $doctor_id = $_SESSION['doctor_id'];
    $patient_id = $_POST['patient_id'] ?? 0; 
    $sender_role = 'doctor';
}

if (!$patient_id || !$doctor_id) {
    echo json_encode(['status' => 'error', 'message' => 'Recipient not selected.']);
    exit;
}

try {
    $stmt = $conn->prepare("
        INSERT INTO secure_messages (patient_id, doctor_id, sender_role, message_text)
        VALUES (?, ?, ?, ?)
    ");
    $stmt->bind_param("iiss", $patient_id, $doctor_id, $sender_role, $message_text);
    
    if ($stmt->execute()) {
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Failed to send message.']);
    }
    
    $stmt->close();
    $conn->close();

} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
?>