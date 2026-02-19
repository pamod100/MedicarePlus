<?php
// login.php (Corrected)
session_start(); // Start the session
include 'db_connect.php';

$response = array('status' => 'error', 'message' => 'Invalid mobile number or password.');

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $mobile_number = $_POST['login_mobile'] ?? '';
    $password = $_POST['login_password'] ?? '';

    if (empty($mobile_number) || empty($password)) {
        $response['message'] = 'Please enter mobile number and password.';
    } else {
        // --- Use Prepared Statements ---
        $stmt = $conn->prepare("SELECT id, full_name, password_hash FROM patients WHERE mobile_number = ?");
        $stmt->bind_param("s", $mobile_number);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows == 1) {
            $user = $result->fetch_assoc();

            if (password_verify($password, $user['password_hash'])) {
                // Password is correct!

                // --- THIS IS THE CRITICAL FIX ---
                // We must save all three keys to the session
                $_SESSION['loggedin'] = true;
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['full_name'] = $user['full_name'];
                // --- END OF FIX ---

                $response['status'] = 'success';
                $response['message'] = 'Login successful! Redirecting...';
            }
        }
        $stmt->close();
    }
}

$conn->close();

// --- Send JSON response back to JavaScript ---
header('Content-Type: application/json');
echo json_encode($response);
?>