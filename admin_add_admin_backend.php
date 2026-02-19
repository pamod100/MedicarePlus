<?php
// 1. SUPPRESS HTML ERROR OUTPUT (Crucial for JSON APIs)
ini_set('display_errors', 0); 
error_reporting(E_ALL);

// 2. Set Header
header('Content-Type: application/json');

$response = ['status' => 'error', 'message' => 'An unknown error occurred.'];

try {
    session_start();

    // 3. Check for DB file existence
    if (!file_exists('db_connect.php')) {
        throw new Exception("File 'db_connect.php' is missing.");
    }
    include 'db_connect.php';

    // 4. Verify Database Connection
    if (!isset($conn) || $conn->connect_error) {
        throw new Exception("Database connection failed.");
    }

    // 5. Auth Check
    if (!isset($_SESSION['admin_loggedin']) || $_SESSION['admin_loggedin'] !== true) {
        throw new Exception("Unauthorized access. Please log in.");
    }

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $new_username = trim($_POST['username'] ?? '');
        $new_password = $_POST['password'] ?? '';

        if (empty($new_username) || empty($new_password)) {
            throw new Exception("Username and Password are required.");
        }

        // Check if username exists
        $checkStmt = $conn->prepare("SELECT id FROM admin WHERE username = ?");
        $checkStmt->bind_param("s", $new_username);
        $checkStmt->execute();
        $checkStmt->store_result();

        if ($checkStmt->num_rows > 0) {
            $checkStmt->close();
            throw new Exception("Username already exists.");
        }
        $checkStmt->close();

        // Hash and Insert
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        
        $stmt = $conn->prepare("INSERT INTO admin (username, password_hash, created_at) VALUES (?, ?, NOW())");
        $stmt->bind_param("ss", $new_username, $hashed_password);

        if ($stmt->execute()) {
            $response['status'] = 'success';
            $response['message'] = 'New admin created successfully!';
        } else {
            throw new Exception("Database Error: " . $stmt->error);
        }
        $stmt->close();
    } else {
        throw new Exception("Invalid request method.");
    }

} catch (Exception $e) {
    $response['message'] = $e->getMessage();
}

// 6. Output JSON
echo json_encode($response);

if (isset($conn)) {
    $conn->close();
}
?>