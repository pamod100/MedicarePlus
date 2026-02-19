<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['doctor_loggedin']) || $_SESSION['doctor_loggedin'] !== true) {
    header("Location: doctor_login.php");
    exit;
}

$doctor_id = $_SESSION['doctor_id'];
$doctor_name = $_SESSION['doctor_name'];

$stmt = $conn->prepare("
    SELECT id, patient_name, mobile_number, appointment_date, message
    FROM appointments
    WHERE doctor_name = ? AND status = 'Pending'
    ORDER BY appointment_date ASC
");
$stmt->bind_param("s", $doctor_name);
$stmt->execute();
$appointments = $stmt->get_result();
$stmt->close();

$msg_stmt = $conn->prepare("
    SELECT COUNT(DISTINCT patient_id) AS unread_count 
    FROM secure_messages 
    WHERE doctor_id = ? AND sender_role = 'patient' AND is_read = 0
");
$msg_stmt->bind_param("i", $doctor_id);
$msg_stmt->execute();
$msg_result = $msg_stmt->get_result();
$unread_count = $msg_result->fetch_assoc()['unread_count'] ?? 0;
$msg_stmt->close();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Doctor Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <link rel="icon" href="images/logo.png" type="image/png">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            background-color: #f9f9f9;
            font-family: 'Poppins', sans-serif;
        }

        .dashboard-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 40px;
            background: #fff;
            border-bottom: 2px solid #f0f0f0;
        }

        .user-area span {
            font-weight: bold;
        }

        .logout-button {
            text-decoration: none;
            background: #e53935;
            color: white;
            padding: 8px 15px;
            border-radius: 5px;
        }

        .dashboard-container {
            max-width: 1400px;
            margin: 30px auto;
            padding: 0 40px;
        }
        
        .dashboard-container h1 {
            font-size: 2rem;
            color: #0d47a1;
            margin-bottom: 20px;
        }

        .dash-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 25px;
        }

        .dash-card {
            background: #fff;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.07);
            padding: 25px;
        }

        .dash-card h2 {
            font-size: 1.4rem;
            color: #333;
            border-bottom: 1px solid #eee;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }

        .btn-primary {
            background-color: #2ec8a6;
            color: white;
            padding: 12px 20px;
            border-radius: 5px;
            text-decoration: none;
            font-family: 'Poppins', sans-serif;
            font-weight: 500;
            display: inline-block;
        }

        .appointment-list .record-item {
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .appointment-list .record-item:last-child {
            margin-bottom: 0;
        }

        .record-details {
            font-size: 0.95rem;
        }

        .appointment-actions a {
            text-decoration: none;
            padding: 8px 12px;
            border-radius: 5px;
            color: white;
            font-weight: 500;
            font-size: 0.9rem;
            margin-left: 10px;
        }

        .btn-accept {
            background-color: #4db6ac;
        }

        .btn-decline {
            background-color: #f44336;
        }

        .manage-buttons {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .invoice-count-badge {
            display: inline-block;
            background-color: #e53935;
            color: #ffffff;
            font-weight: 600;
            font-size: 0.9rem;
            padding: 3px 8px;
            border-radius: 20px;
            min-width: 25px;
            text-align: center;
        }
    </style>
</head>

<body>

    <header class="dashboard-header">
        <div class="logo-area">
            <img src="images/medicareLogo.png" alt="Logo" style="height: 50px;">
        </div>
        <div class="user-area">
            <span>Welcome, <strong><?php echo htmlspecialchars($doctor_name); ?></strong>!</span>
           <a href="logout.php" class="logout-button">Logout</a>
        </div>
    </header>

    <div class="dashboard-container">
        <h1>Doctor Dashboard</h1>

        <div class="dash-grid">

            <div class="dash-card">
                <h2>Manage Patient Records</h2>
                <p>You can add new records for patients here.</p>
                <div class="manage-buttons">
                    <a href="add_summary.php" class="btn-primary">Add New Visit Summary</a>
                    <a href="add_lab.php" class="btn-primary">Add New Lab Report</a>
                    <a href="add_invoice.php" class="btn-primary">Create Patient Invoice</a>
                </div>
            </div>

            <div class="dash-card">
                <h2>Secure Messages</h2>
                <?php if ($unread_count > 0): ?>
                    <p>You have new messages from
                        <span class="invoice-count-badge">
                            <?php echo $unread_count; ?>
                        </span>
                        patient<?php echo ($unread_count > 1) ? 's' : ''; ?>.
                    </p>
                <?php else: ?>
                    <p>You have no new messages.</p>
                <?php endif; ?>

                <a href="doctor_chat.php" class="btn-primary" style="margin-top: 10px;">View All Messages</a>
            </div>

            <div class="dash-card">
                <h2>Your Pending Appointments</h2>
                <div class="appointment-list">
                    <?php
                    if ($appointments->num_rows > 0) {
                        while ($row = $appointments->fetch_assoc()) {
                            echo '<div class="record-item">';
                            echo '  <div class="record-details">';
                            echo '      <strong>Date:</strong> ' . htmlspecialchars($row['appointment_date']) . '<br>';
                            echo '      <strong>Patient:</strong> ' . htmlspecialchars($row['patient_name']) . ' (' . htmlspecialchars($row['mobile_number']) . ')';
                            echo '      <p style="margin-top: 5px;"><strong>Reason:</strong> ' . htmlspecialchars($row['message']) . '</p>';
                            echo '  </div>';
                            echo '  <div class="appointment-actions">';
                            echo '      <a href="update_appointment.php?id=' . $row['id'] . '&status=Confirmed" class="btn-accept">Accept</a>';
                            echo '      <a href="update_appointment.php?id=' . $row['id'] . '&status=Declined" class="btn-decline">Decline</a>';
                            echo '  </div>';
                            echo '</div>';
                        }
                    } else {
                        echo '<p>You have no pending appointments.</p>';
                    }
                    ?>
                </div>
            </div>

        </div>
    </div>

</body>
</html>