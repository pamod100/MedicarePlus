<?php
// submit_rating.php
session_start();
include 'db_connect.php';

$response = array('status' => 'error', 'message' => 'An unknown error occurred.');

// Check if user is logged in
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    $response['message'] = 'You must be logged in to leave a rating.';
    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $patient_id = $_SESSION['user_id'];
    $doctor_name = $_POST['doctor_name'] ?? '';
    $rating = $_POST['rating'] ?? 0;

    // --- THIS WAS THE MISSING LINE ---
    $comment = $_POST['review_comment'] ?? '';
    // --- END OF FIX ---

    // Validation
    if (empty($doctor_name)) {
        $response['message'] = 'Please select a doctor.';
    } elseif ($rating < 1 || $rating > 5) {
        $response['message'] = 'Please select a valid rating (1-5).';
    } else {
        // Use Prepared Statements to save the rating
        $stmt = $conn->prepare("
    INSERT INTO doctor_ratings (patient_id, doctor_name, rating, review_comment) 
    VALUES (?, ?, ?, ?)
");
        // Now the $comment variable exists and can be saved
        $stmt->bind_param("isis", $patient_id, $doctor_name, $rating, $comment);

        try {
            if ($stmt->execute()) {
                $response['status'] = 'success';
                $response['message'] = 'Thank you! Your rating has been submitted.';
            }
        } catch (mysqli_sql_exception $e) {
            // Check for duplicate key error just in case
            if ($e->getCode() == 1062) {
                $response['message'] = 'You have already reviewed this doctor recently.';
            } else {
                $response['message'] = 'Database error. Please try again.';
            }
        }
        $stmt->close();
    }
} else {
    $response['message'] = 'Invalid request method.';
}

$conn->close();

// Send JSON response back to JavaScript
header('Content-Type: application/json');
echo json_encode($response);
?>