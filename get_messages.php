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

$patient_id = null;
$doctor_id = null;

try {
    if ($is_patient && isset($_GET['doctor_id'])) {
        $patient_id = $_SESSION['user_id'];
        $doctor_id = $_GET['doctor_id'] ?? 0;

        $stmt_mark_read = $conn->prepare("UPDATE secure_messages SET is_read = 1 WHERE patient_id = ? AND doctor_id = ? AND sender_role = 'doctor'");
        $stmt_mark_read->bind_param("ii", $patient_id, $doctor_id);
        $stmt_mark_read->execute();
        $stmt_mark_read->close();
    
    } else if ($is_doctor && isset($_GET['patient_id'])) {
        $doctor_id = $_SESSION['doctor_id'];
        $patient_id = $_GET['patient_id'] ?? 0;
        
        $stmt_mark_read = $conn->prepare("UPDATE secure_messages SET is_read = 1 WHERE patient_id = ? AND doctor_id = ? AND sender_role = 'patient'");
        $stmt_mark_read->bind_param("ii", $patient_id, $doctor_id);
        $stmt_mark_read->execute();
        $stmt_mark_read->close();
    }

    if (!$patient_id || !$doctor_id) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid chat session.']);
        exit;
    }

    $messages = [];
    $stmt_get = $conn->prepare("
        SELECT sender_role, message_text, created_at 
        FROM secure_messages
        WHERE patient_id = ? AND doctor_id = ?
        ORDER BY created_at ASC
    ");
    $stmt_get->bind_param("ii", $patient_id, $doctor_id);
    $stmt_get->execute();
    $result = $stmt_get->get_result();

    while ($row = $result->fetch_assoc()) {
        $row['created_at'] = date('M d, Y h:i A', strtotime($row['created_at']));
        $messages[] = $row;
    }

    $stmt_get->close();
    $conn->close();

    echo json_encode(['status' => 'success', 'messages' => $messages]);

} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
?>