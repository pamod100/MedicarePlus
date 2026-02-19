<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['doctor_loggedin']) || $_SESSION['doctor_loggedin'] !== true) {
    header("Location: doctor_login.php");
    exit;
}

$message = ''; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $patient_id = $_POST['patient_id'] ?? 0;
    $test_name = $_POST['test_name'] ?? '';
    $test_date = $_POST['test_date'] ?? '';
    $doctor_notes = $_POST['doctor_notes'] ?? '';
    $pdf_path = $_POST['pdf_path'] ?? null; 

    if (empty($patient_id) || empty($test_name) || empty($test_date)) {
        $message = '<p class="form-message-error">Patient, Test Name, and Test Date are required.</p>';
    } else {
        $stmt = $conn->prepare("
            INSERT INTO lab_results (patient_id, test_date, test_name, doctor_notes, pdf_download_path)
            VALUES (?, ?, ?, ?, ?)
        ");
        $stmt->bind_param("issss", $patient_id, $test_date, $test_name, $doctor_notes, $pdf_path);

        try {
            if ($stmt->execute()) {
                $message = '<p class="form-message-success">Lab report added successfully!</p>';
            }
        } catch (mysqli_sql_exception $e) {
            $message = '<p class="form-message-error">Database error. Could not add lab report.</p>';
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
    <title>Doctor Portal - Add Lab Report</title>
     <link rel="icon" href="images/logo.png" type="image/png">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css"> 
    <style>
        body { background-color: #f4f7f6; font-family: 'Poppins', sans-serif; }
        .doctor-portal-container {
            width: 100%;
            max-width: 700px;
            margin: 40px auto;
            padding: 30px;
            background-color: #ffffff;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.07);
        }
        .doctor-portal-container h1 {
            font-size: 2rem;
            color: #0d47a1;
            margin-bottom: 20px;
            text-align: center;
        }
        .form-group { margin-bottom: 15px; }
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
        .btn-primary:hover { background-color: #0b3a8a; }
        .form-message-error { color: #e53935; font-size: 0.9rem; text-align: center; }
        .form-message-success { color: #4db6ac; font-size: 0.9rem; text-align: center; }
        
        .back-link {
            display: inline-block;
            margin-bottom: 20px;
            color: #4db6ac;
            text-decoration: none;
            font-weight: 500;
        }
        .back-link:hover { text-decoration: underline; }
    </style>
</head>
<body>

    <div class="doctor-portal-container">
        <a href="doctor_dashboard.php" class="back-link">← Back to Dashboard</a>
        
        <h1>Add Patient Lab Report</h1>
        
        <?php echo $message; ?>

        <form action="add_lab.php" method="POST">
            
            <div class="form-group">
                <label for="patient-select">Select Patient</label>
                <select id="patient-select" name="patient_id" class="form-control" required>
                    <option value="">-- Choose a Patient --</option>
                    <?php
                    if ($patients_result->num_rows > 0) {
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
                <label for="test-name">Test Name</label>
                <input type="text" id="test-name" name="test_name" class="form-control" required placeholder="e.g., Full Blood Count (FBC)">
            </div>

            <div class="form-group">
                <label for="test-date">Test Date</label>
                <input type="date" id="test-date" name="test_date" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="doctor-notes">Doctor Notes</label>
                <textarea id="doctor-notes" name="doctor_notes" class="form-control" rows="5"></textarea>
            </div>

            <div class="form-group">
                <label for="pdf-path">PDF Download Path (Optional)</label>
                <input type="text" id="pdf-path" name="pdf_path" class="form-control" placeholder="e.g., downloads/lab_fbc_123.pdf">
            </div>

            <button type="submit" class="btn-primary">Add Lab Report</button>
        </form>
    </div>

</body>
</html>