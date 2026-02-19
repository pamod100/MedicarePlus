<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['doctor_loggedin']) || $_SESSION['doctor_loggedin'] !== true) {
    header("Location: doctor_login.php");
    exit;
}

$doctor_name_session = $_SESSION['doctor_name'];
$message = ''; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $patient_id = $_POST['patient_id'] ?? 0;
    $doctor_name = $_POST['doctor_name'] ?? '';
    $visit_date = $_POST['visit_date'] ?? '';
    $summary_text = $_POST['summary_text'] ?? '';
    $pdf_path = $_POST['pdf_path'] ?? null; 

    if (empty($patient_id) || empty($doctor_name) || empty($visit_date) || empty($summary_text)) {
        $message = '<p class="form-message-error">All fields except PDF path are required.</p>';
    } else {
        $stmt = $conn->prepare("
            INSERT INTO visit_summaries (patient_id, visit_date, doctor_name, summary_text, pdf_download_path)
            VALUES (?, ?, ?, ?, ?)
        ");
        $stmt->bind_param("issss", $patient_id, $visit_date, $doctor_name, $summary_text, $pdf_path);

        try {
            if ($stmt->execute()) {
                $message = '<p class="form-message-success">Visit summary added successfully!</p>';
            }
        } catch (mysqli_sql_exception $e) {
            $message = '<p class="form-message-error">Database error. Could not add summary.</p>';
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
    <title>Doctor Portal - Add Summary</title>
     <link rel="icon" href="images/logo.png" type="image/png">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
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
        <h1>Add Patient Visit Summary</h1>
        <?php echo $message; ?>

        <form action="add_summary.php" method="POST">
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
                <label for="doctor-name">Select Doctor</label>
                <select id="doctor-name" name="doctor_name" class="form-control" readonly>
                    <option value="<?php echo htmlspecialchars($doctor_name_session); ?>">
                        <?php echo htmlspecialchars($doctor_name_session); ?> (Logged In)
                    </option>
                </select>
            </div>

            <div class="form-group">
                <label for="visit-date">Visit Date</label>
                <input type="date" id="visit-date" name="visit_date" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="summary-text">Visit Summary</label>
                <textarea id="summary-text" name="summary_text" class="form-control" rows="5" required></textarea>
            </div>

            <div class="form-group">
                <label for="pdf-path">PDF Download Path (Optional)</label>
                <input type="text" id="pdf-path" name="pdf_path" class="form-control"
                    placeholder="e.g., downloads/summary_123.pdf">
            </div>

            <button type="submit" class="btn-primary">Add Visit Summary</button>
        </form>
    </div>

</body>
</html>