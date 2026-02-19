<?php
session_start();
include 'db_connect.php';

$response = array('status' => 'error', 'message' => 'Invalid email or password.');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    if (!empty($email) && !empty($password)) {
        $stmt = $conn->prepare("SELECT id, full_name, password_hash FROM doctors WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows == 1) {
            $doctor = $result->fetch_assoc();

            // Verify the hashed password
            if (password_verify($password, $doctor['password_hash'])) {
                // Password is correct!
                $_SESSION['doctor_loggedin'] = true;
                $_SESSION['doctor_id'] = $doctor['id'];
                $_SESSION['doctor_name'] = $doctor['full_name'];

                $response['status'] = 'success';
                $response['message'] = 'Login successful!';
            }
        }
        $stmt->close();
    }
}
$conn->close();
header('Content-Type: application/json');
echo json_encode($response);
?>