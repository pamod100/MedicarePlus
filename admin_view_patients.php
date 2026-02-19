<?php
session_start();
include 'db_connect.php'; 


if (!isset($_SESSION['admin_loggedin']) || $_SESSION['admin_loggedin'] !== true) {
    header("Location: admin_login.php");
    exit;
}



$sql = "SELECT id, full_name, mobile_number, dob, gender, registration_date 
        FROM patients 
        ORDER BY registration_date DESC";
$result = $conn->query($sql);

$patients = [];
if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $patients[] = $row;
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Registered Patients</title>
    <link rel="icon" href="images/logo.png" type="image/png">
    <style>
        body { 
            font-family: Arial, sans-serif; 
            background: #2ec8a6; 
            margin: 0; 
            padding: 0; 
        }
        .admin-container { 
            max-width: 90%; 
            margin: 40px auto; 
            background: #fff; 
            padding: 30px; 
            border-radius: 10px; 
            box-shadow: 0 4px 15px rgba(0,0,0,0.05); 
        }
        .admin-header { 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            border-bottom: 2px solid #eee; 
            padding-bottom: 15px; 
            margin-bottom: 20px;
        }
        .admin-header h1 { margin: 0; color: #333; }
        
         .back-link { background: #6c757d; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px; font-weight: 500; }
        
        
        /* Table Styles */
        .patients-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        .patients-table th, .patients-table td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
            vertical-align: top;
        }
        .patients-table th {
            background-color: #f4f4f4;
            color: #333;
            font-weight: 600;
        }
        .patients-table tr:nth-child(even) { background-color: #f9f9f9; }
        .patients-table tr:hover { background-color: #f1f1f1; }
        
        .no-patients { 
            text-align: center; 
            color: #777; 
            font-size: 1.1rem; 
            padding: 30px; 
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <div class="admin-header">
            <h1>Registered Patients</h1>
            <a href="admin_dashboard.php" class="back-link">Back to Dashboard</a>
        </div>

      

        <?php if (empty($patients)): ?>
            <p class="no-patients">No registered patients found.</p>
        <?php else: ?>
            <table class="patients-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Full Name</th>
                        <th>Mobile Number</th>
                        <th>Date of Birth</th>
                        <th>Gender</th>
                        <th>Registered On</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($patients as $patient): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($patient['id']); ?></td>
                            <td><?php echo htmlspecialchars($patient['full_name']); ?></td>
                            <td><?php echo htmlspecialchars($patient['mobile_number']); ?></td>
                            <td><?php echo htmlspecialchars($patient['dob']); ?></td>
                            <td><?php echo htmlspecialchars($patient['gender']); ?></td>
                            <td><?php echo htmlspecialchars($patient['registration_date']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
        
    </div>
</body>
</html>