<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['doctor_loggedin']) || $_SESSION['doctor_loggedin'] !== true) {
    header("Location: doctor_login.php");
    exit;
}

$doctor_name = $_SESSION['doctor_name'];
$message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $patient_id = $_POST['patient_id'] ?? 0;
    $service_description = $_POST['service_description'] ?? '';
    $amount = $_POST['amount'] ?? 0;
    $invoice_date = date('Y-m-d');

    if (empty($patient_id) || empty($service_description) || empty($amount) || $amount <= 0) {
        $message = '<p class="form-message form-message-error">All fields are required and amount must be positive.</p>';
    } else {
        $stmt = $conn->prepare("
            INSERT INTO invoices (patient_id, invoice_date, service_description, amount, doctor_name, status)
            VALUES (?, ?, ?, ?, ?, 'Pending')
        ");

        $stmt->bind_param("issds", $patient_id, $invoice_date, $service_description, $amount, $doctor_name);

        try {
            if ($stmt->execute()) {
                $message = '<p class="form-message form-message-success">Invoice created successfully! The patient will be notified.</p>';
            }
        } catch (mysqli_sql_exception $e) {
            $message = '<p class="form-message form-message-error">Database error. Could not create invoice.</p>';
        }
        $stmt->close();
    }
}

$patients_result = $conn->query("SELECT id, full_name, mobile_number FROM patients ORDER BY full_name");
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Portal - Create Invoice</title>
    <link rel="icon" href="images/logo.png" type="image/png">
    <style>
        body {
            background-color: #f4f7f6;
        }

        .doctor-portal-container {
            width: 100%;
            max-width: 700px;
            margin: 40px auto;
            padding: 30px;
            background-color: #ffffff;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.07);
            font-family: 'Poppins', sans-serif;
        }

        .doctor-portal-container h1 {
            font-size: 2rem;
            color: #0d47a1;
            margin-bottom: 20px;
            text-align: center;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
        }

        .form-control {
            width: 100%;
            padding: 10px 12px;
            font-family: 'Poppins', sans-serif;
            font-size: 1rem;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        .btn-primary {
            font-family: 'Poppins', sans-serif;
            display: inline-block;
            margin-top: 10px;
            text-decoration: none;
            background-color: #0d47a1;
            color: white;
            padding: 12px 20px;
            border-radius: 5px;
            font-weight: 500;
            border: none;
            cursor: pointer;
            width: 100%;
            transition: background-color 0.3s;
        }

        .btn-primary:hover {
            background-color: #0b3a8a;
        }

        .form-message-error {
            color: #e53935;
            font-size: 0.9rem;
            text-align: center;
        }

        .form-message-success {
            color: #4db6ac;
            font-size: 0.9rem;
            text-align: center;
        }
    </style>
</head>

<body>
    <div class="doctor-portal-container">
        <h1>Create New Patient Invoice</h1>
        <?php echo $message; ?>
        <form action="" method="POST">
            <div class="form-group">
                <label for="patient-select">Select Patient</label>
                <select id="patient-select" name="patient_id" class="form-control" required>
                    <option value="">-- Choose a Patient --</option>
                    <?php
                    if ($patients_result && $patients_result->num_rows > 0) {
                        while ($patient = $patients_result->fetch_assoc()) {
                            echo '<option value="' . $patient['id'] . '">';
                            echo htmlspecialchars($patient['full_name']) . ' (' . htmlspecialchars($patient['mobile_number']) . ')';
                            echo '</option>';
                        }
                    }
                    ?>
                </select>
            </div>
            <div class="form-group">
                <label for="service-description">Service / Bill Description</label>
                <input type="text" id="service-description" name="service_description" class="form-control"
                    placeholder="e.g., Consultation Fee" required>
            </div>
            <div class="form-group">
                <label for="amount">Amount (LKR)</label>
                <input type="number" id="amount" name="amount" class="form-control" placeholder="e.g., 3500.00"
                    step="0.01" min="0" required>
            </div>
            <button type="submit" class="btn-primary">Create Invoice</button>
        </form>
    </div>
</body>

</html>