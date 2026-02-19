<?php
include 'db_connect.php';

$response = array('status' => 'error', 'message' => 'An unknown error occurred.');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $full_name = $_POST['reg_name'] ?? '';
    $mobile_number = $_POST['reg_mobile'] ?? '';
    $dob = $_POST['reg_dob'] ?? null;
    $gender = $_POST['reg_gender'] ?? '';
    $password = $_POST['reg_password'] ?? '';
    $confirm_password = $_POST['reg_confirm_password'] ?? '';

    if (empty($full_name) || empty($mobile_number) || empty($password)) {
        $response['message'] = 'Please fill in all fields.';
    } elseif ($password !== $confirm_password) {
        $response['message'] = 'Passwords do not match!';
    } elseif (strlen($password) < 6) {
        $response['message'] = 'Password must be at least 6 characters long.';
    } else {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $conn->prepare("INSERT INTO patients (full_name, mobile_number, dob, gender, password_hash) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $full_name, $mobile_number, $dob, $gender, $hashed_password);

        try {
            if ($stmt->execute()) {
                $response['status'] = 'success';
                $response['message'] = 'Registration successful! You can now log in.';
            }
        } catch (mysqli_sql_exception $e) {
            if ($e->getCode() == 1062) {
                $response['message'] = 'This mobile number is already registered.';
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

header('Content-Type: application/json');
echo json_encode($response);
?>