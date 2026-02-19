<?php
session_start();
include 'db_connect.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_loggedin']) || $_SESSION['admin_loggedin'] !== true) {
    header("Location: admin_login.php");
    exit;
}

// --- THIS IS THE NEW QUERY ---
// We SELECT from 'invoices' and JOIN 'patients' to get the patient's name
$payment_result = $conn->query("
    SELECT 
        i.invoice_date, 
        i.amount, 
        i.status, 
        i.doctor_name, 
        p.full_name AS patient_name 
    FROM 
        invoices i
    JOIN 
        patients p ON i.patient_id = p.id 
    ORDER BY 
        i.invoice_date DESC
");
// --- END OF NEW QUERY ---
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Payments</title>
    <link rel="icon" href="images/logo.png" type="image/png">
    <style>
        body { font-family: 'Poppins', sans-serif; background: #2ec8a6; margin: 0; padding: 20px; }
        .admin-container { max-width: 900px; margin: 20px auto; background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        .admin-header { display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #eee; padding-bottom: 15px; }
        .admin-header h1 { margin: 0; color: #333; }
        .back-link { background: #6c757d; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px; font-weight: 500; }
        .payment-table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .payment-table th, .payment-table td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        .payment-table th { background-color: #f2f2f2; }
        
        /* Status Styles */
        .status-paid { color: #28a745; font-weight: 600; }
        .status-pending { color: #ffc107; font-weight: 600; }
    </style>
</head>
<body>
    <div class="admin-container">
        <div class="admin-header">
            <h1>View Payments</h1>
            <a href="admin_dashboard.php" class="back-link">Back to Dashboard</a>
        </div>
        
        <div class="list-section">
            <h2>Patient Payment Records</h2>
            
            <table class="payment-table">
                <thead>
                    <tr>
                        <th>Patient Name</th>
                        <th>Doctor Name</th>
                        <th>Amount (LKR)</th>
                        <th>Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // --- THIS IS THE NEW LOOP ---
                    if ($payment_result && $payment_result->num_rows > 0) {
                        while($row = $payment_result->fetch_assoc()) {
                            // Determine status class for styling
                            $status_class = $row['status'] == 'Paid' ? 'status-paid' : 'status-pending';
                            
                            echo "<tr>";
                            echo "<td>" . htmlspecialchars($row['patient_name']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['doctor_name']) . "</td>";
                            echo "<td>" . number_format($row['amount'], 2) . "</td>";
                            echo "<td>" . date("Y-m-d", strtotime($row['invoice_date'])) . "</td>";
                            echo "<td class='" . $status_class . "'>" . htmlspecialchars($row['status']) . "</td>";
                            echo "</tr>";
                        }
                    } else {
                        // This will now show if the 'invoices' table is empty
                        echo "<tr><td colspan='5'>No payment records found.</td></tr>";
                    }
                    // --- END OF NEW LOOP ---
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>