<?php
include 'db_connect.php';
$message = ''; // Variable to hold the display message

// --- Handle Form Submission ---
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $patient_name = $_POST['patient_name'] ?? '';
    $mobile_number = $_POST['mobile_number'] ?? '';
    $doctor_name = $_POST['doctor_name'] ?? '';
    $appointment_date = $_POST['appointment_date'] ?? '';
    $message_text = $_POST['message'] ?? '';

    // 1. Validation: Check for empty fields
    if (empty($patient_name) || empty($mobile_number) || empty($doctor_name) || empty($appointment_date)) {
        $message = '
        <div class="message-box error">
            <i class="fas fa-exclamation-circle"></i>
            <span>Please fill in all required fields.</span>
        </div>';
    } else {

        // 2. Logic: Check if the mobile number exists in the 'patients' table
        $check_stmt = $conn->prepare("SELECT id FROM patients WHERE mobile_number = ?");
        $check_stmt->bind_param("s", $mobile_number);
        $check_stmt->execute();
        $result = $check_stmt->get_result();

        if ($result->num_rows > 0) {
            // --- SCENARIO A: PATIENT FOUND (REGISTERED) ---
            
            // Get the patient ID
            $patient_data = $result->fetch_assoc();
            $patient_id_to_save = $patient_data['id'];
            $check_stmt->close(); 

            // Insert the appointment
            $stmt = $conn->prepare("
                INSERT INTO appointments (patient_id, patient_name, mobile_number, doctor_name, appointment_date, message)
                VALUES (?, ?, ?, ?, ?, ?)
            ");
            
            $stmt->bind_param("isssss", $patient_id_to_save, $patient_name, $mobile_number, $doctor_name, $appointment_date, $message_text);

            try {
                if ($stmt->execute()) {
                    // SUCCESS MESSAGE
                    $message = '
                    <div class="message-box success">
                        <i class="fas fa-check-circle"></i>
                        <span>Appointment requested successfully!<br>We will contact you shortly to confirm.</span>
                    </div>';
                }
            } catch (mysqli_sql_exception $e) {
                // DATABASE ERROR MESSAGE
                $message = '
                <div class="message-box error">
                    <i class="fas fa-times-circle"></i>
                    <span>System Error: Could not save appointment. Please try again.</span>
                </div>';
            }
            $stmt->close();

        } else {
            // --- SCENARIO B: PATIENT NOT FOUND (NOT REGISTERED) ---
            $check_stmt->close();
            
            // NOT REGISTERED MESSAGE (With Link)
            $message = '
            <div class="message-box warning">
                <i class="fas fa-user-slash"></i>
                <div class="text-content">
                    <strong>Mobile Number Not Registered</strong>
                    <p>You must have a patient account to book an appointment.</p>
                    <a href="registration.php" class="register-link-btn">Go to Registration Portal</a>
                </div>
            </div>';
        }
    }
}
// Note: Connection is closed at the bottom of the page
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book an Appointment - Medicareplus</title>
     <link rel="icon" href="images/logo.png" type="image/png">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <script src="https://kit.fontawesome.com/c1df782baf.js"></script>
    <link rel="stylesheet" href="style.css">
    
    <style>
        /* --- Page Layout --- */
        .appointment-container {
            width: 100%;
            max-width: 700px;
            margin: 40px auto;
            padding: 30px;
            background-color: #ffffff;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.07);
            font-family: 'Poppins', sans-serif;
        }

        .appointment-container h1 {
            font-size: 2rem;
            color: #0d47a1;
            margin-bottom: 25px;
            text-align: center;
        }

        /* --- DISPLAY MESSAGE STYLES --- */
        .message-box {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 25px;
            display: flex;
            align-items: center; /* Vertically center icon and text */
            gap: 15px;
            font-size: 0.95rem;
            line-height: 1.5;
            animation: fadeIn 0.5s ease-in-out;
        }

        .message-box i {
            font-size: 1.5rem; /* Larger icon */
        }

        /* Success Style (Green) */
        .message-box.success {
            background-color: #e0f2f1;
            border: 1px solid #4db6ac;
            color: #00695c;
        }

        /* Error Style (Red) */
        .message-box.error {
            background-color: #ffebee;
            border: 1px solid #e57373;
            color: #c62828;
        }

        /* Warning / Not Registered Style (Orange/Red Mix) */
        .message-box.warning {
            background-color: #fff3e0;
            border: 1px solid #ffb74d;
            color: #ef6c00;
            flex-direction: column; /* Stack vertically for this one */
            text-align: center;
        }

        .message-box.warning .text-content {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        /* Special Button for Registration Link */
        .register-link-btn {
            display: inline-block;
            margin-top: 8px;
            background-color: #ef6c00;
            color: white;
            padding: 8px 15px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: 600;
            transition: background 0.3s;
        }
        .register-link-btn:hover {
            background-color: #e65100;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* --- Form Styles --- */
        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
            color: #333;
        }

        .form-control {
            width: 100%;
            padding: 10px 12px;
            font-family: 'Poppins', sans-serif;
            font-size: 1rem;
            border: 1px solid #ccc;
            border-radius: 5px;
            transition: border-color 0.3s;
        }

        .form-control:focus {
            border-color: #4db6ac;
            outline: none;
        }

        .btn-primary {
            font-family: 'Poppins', sans-serif;
            display: inline-block;
            margin-top: 15px;
            text-decoration: none;
            background-color: #2ec8a6;
            color: white;
            padding: 12px 20px;
            border-radius: 5px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            width: 100%;
            transition: background-color 0.3s;
        }

        .btn-primary:hover {
            background-color: #0b3a8a;
        }
    </style>
</head>

<body>

    <?php include 'header.php'; ?>

    <div class="appointment-container">
        <h1>Book an Appointment</h1>

        <?php echo $message; ?>

        <form action="appointment.php" method="POST">

            <div class="form-group">
                <label for="patient-name">Full Name</label>
                <input type="text" id="patient-name" name="patient_name" class="form-control" placeholder="Enter patient name" required>
            </div>

            <div class="form-group">
                <label for="mobile-number">Mobile Number</label>
                <input type="tel" id="mobile-number" name="mobile_number" class="form-control" placeholder="Must be a registered number" required>
            </div>

            <div class="form-group">
                <label for="doctor-name">Select Doctor</label>
                <select id="doctor-name" name="doctor_name" class="form-control" required>
                    <option value="">-- Choose a Doctor --</option>
                    <?php
                    // Dynamic Doctor List from Database
                    $doc_sql = "SELECT full_name FROM doctors";
                    $doc_result = $conn->query($doc_sql);

                    if ($doc_result && $doc_result->num_rows > 0) {
                        while($row = $doc_result->fetch_assoc()) {
                            echo '<option value="' . htmlspecialchars($row['full_name']) . '">' . htmlspecialchars($row['full_name']) . '</option>';
                        }
                    }
                    ?>
                </select>
            </div>

            <div class="form-group">
                <label for="appointment-date">Preferred Date</label>
                <input type="date" id="appointment-date" name="appointment_date" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="message">Reason for Visit (Optional)</label>
                <textarea id="message" name="message" class="form-control" rows="4" placeholder="Briefly describe your symptoms..."></textarea>
            </div>

            <button type="submit" class="btn-primary">Request Appointment</button>
        </form>
    </div>

    <?php 
    if(isset($conn)) { $conn->close(); }
    include 'footer.php'; 
    ?>

</body>

</html>