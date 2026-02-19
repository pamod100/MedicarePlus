<?php
session_start();
include 'db_connect.php';

// Check Admin Login
if (!isset($_SESSION['admin_loggedin']) || $_SESSION['admin_loggedin'] !== true) {
    header("Location: admin_login.php");
    exit;
}

// Handle Delete Request
if (isset($_GET['delete_id'])) {
    $id = $_GET['delete_id'];
    $stmt = $conn->prepare("DELETE FROM doctors WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        $msg = "Doctor removed successfully.";
    } else {
        $error = "Error removing doctor.";
    }
    $stmt->close();
}

// Handle Add Doctor Form Submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['full_name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // Secure hashing
    $specialty = $_POST['specialty'];
    $quote = $_POST['quote'];
    $degrees = $_POST['degrees']; // Stored as text with newlines
    $expertise = $_POST['expertise']; // Stored as text with newlines
    
    // Handle Image Upload
    $target_dir = "images/";
    $image_name = basename($_FILES["doc_image"]["name"]);
    $target_file = $target_dir . $image_name;
    $uploadOk = 1;
    
    // If user didn't upload image, use default or simple logic
    if (!empty($image_name)) {
        if (move_uploaded_file($_FILES["doc_image"]["tmp_name"], $target_file)) {
            $image_path = $target_file;
        } else {
            $error = "Sorry, there was an error uploading your file.";
            $uploadOk = 0;
        }
    } else {
        $image_path = "images/default.jpg"; // Fallback
    }

    if (!isset($error)) {
        $stmt = $conn->prepare("INSERT INTO doctors (full_name, email, password_hash, specialty, quote, degrees, expertise, image_path) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssssss", $name, $email, $password, $specialty, $quote, $degrees, $expertise, $image_path);
        
        if ($stmt->execute()) {
            $msg = "New Doctor added successfully!";
        } else {
            $error = "Error: " . $conn->error;
        }
        $stmt->close();
    }
}

// Fetch All Doctors
$result = $conn->query("SELECT * FROM doctors");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Doctors</title>
    <link rel="icon" href="images/logo.png" type="image/png">
    <link rel="stylesheet" href="style.css">
    <style>
        body { background: #2ec8a6; font-family: Arial, sans-serif; padding-bottom: 50px;}
        .container { max-width: 1000px; margin: 30px auto; padding: 20px; }
        
        /* Form Styles */
        .add-doc-form { background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); margin-bottom: 40px; }
        .add-doc-form h2 { color: #0d47a1; margin-top: 0; border-bottom: 1px solid #eee; padding-bottom: 10px; }
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .full-width { grid-column: span 2; }
        label { display: block; margin-bottom: 5px; font-weight: bold; color: #555; }
        input, textarea { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px; margin-bottom: 10px; }
        button { background: #2ec8a6; color: white; border: none; padding: 12px 25px; border-radius: 5px; cursor: pointer; font-size: 1rem; }
        button:hover { background: #083275; }

        /* Table Styles */
        .doc-table { width: 100%; border-collapse: collapse; background: #fff; box-shadow: 0 4px 15px rgba(0,0,0,0.1); border-radius: 10px; overflow: hidden; }
        .doc-table th, .doc-table td { padding: 15px; text-align: left; border-bottom: 1px solid #eee; }
        .doc-table th { background-color: #0d47a1; color: white; }
        .doc-img-thumb { width: 50px; height: 50px; object-fit: cover; border-radius: 50%; }
        .btn-del { background: #e53935; color: white; padding: 5px 10px; text-decoration: none; border-radius: 3px; font-size: 0.9rem; }
        
        .alert { padding: 10px; border-radius: 5px; margin-bottom: 20px; text-align: center; }
        .alert-success { background: #d4edda; color: #155724; }
        .alert-danger { background: #f8d7da; color: #721c24; }

         .admin-header { 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            border-bottom: 2px solid #eee; 
            padding-bottom: 15px; 
            margin-bottom: 20px;
        }
        .admin-header h1 { margin: 0; color: #333; }
        
        .back-link {  background: #6c757d; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px; font-weight: 500; }
    </style>
</head>
<body>
    
   

    <div class="container">
          <div class="admin-header">
            <h1>Doctors Management</h1>
            <a href="admin_dashboard.php" class="back-link">Back to Dashboard</a>
        </div>
        <?php if(isset($msg)) echo "<div class='alert alert-success'>$msg</div>"; ?>
        <?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>

        <div class="add-doc-form">
            <h2>Add New Doctor</h2>
            <form method="POST" enctype="multipart/form-data">
                <div class="form-grid">
                    <div>
                        <label>Full Name</label>
                        <input type="text" name="full_name" required placeholder="e.g. Dr. Amila Siriwardana">
                    </div>
                    <div>
                        <label>Email (for Login)</label>
                        <input type="email" name="email" required>
                    </div>
                    <div>
                        <label>Password</label>
                        <input type="password" name="password" required>
                    </div>
                    <div>
                        <label>Specialty</label>
                        <input type="text" name="specialty" required placeholder="e.g. Plastic Surgeon">
                    </div>
                    <div class="full-width">
                        <label>Profile Image</label>
                        <input type="file" name="doc_image" accept="image/*" required>
                    </div>
                    <div class="full-width">
                        <label>Short Quote</label>
                        <input type="text" name="quote" placeholder="e.g. Lifting self esteem...">
                    </div>
                    <div class="full-width">
                        <label>Degrees (Enter each on a new line)</label>
                        <textarea name="degrees" rows="4" placeholder="MBBS&#10;MD (Surgery)"></textarea>
                    </div>
                    <div class="full-width">
                        <label>Areas of Expertise (Enter each on a new line)</label>
                        <textarea name="expertise" rows="4"></textarea>
                    </div>
                </div>
                <button type="submit">Add Doctor</button>
            </form>
        </div>

        <table class="doc-table">
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Specialty</th>
                    <th>Email</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><img src="<?php echo htmlspecialchars($row['image_path']); ?>" class="doc-img-thumb"></td>
                    <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                    <td><?php echo htmlspecialchars($row['specialty']); ?></td>
                    <td><?php echo htmlspecialchars($row['email']); ?></td>
                    <td>
                        <a href="admin_manage_doctors.php?delete_id=<?php echo $row['id']; ?>" class="btn-del" onclick="return confirm('Are you sure you want to delete this doctor?');">Delete</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>


</body>
</html>