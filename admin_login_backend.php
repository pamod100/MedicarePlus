<?php
session_start();
// We use the *same* database connection file
include 'db_connect.php';

$response = array('status' => 'error', 'message' => 'Invalid username or password.');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get username, not email
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if (!empty($username) && !empty($password)) {
        
        // --- Prepare to select from the 'admin' table ---
        $stmt = $conn->prepare("SELECT id, username, password_hash FROM admin WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows == 1) {
            $admin = $result->fetch_assoc();

            // Verify the hashed password
            if (password_verify($password, $admin['password_hash'])) {
                
                // --- Set ADMIN session variables ---
                $_SESSION['admin_loggedin'] = true;
                $_SESSION['admin_id'] = $admin['id'];
                $_SESSION['admin_username'] = $admin['username'];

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