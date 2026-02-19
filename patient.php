<?php
// --- (A) START SESSION AND INCLUDE DB ---
session_start();
include 'db_connect.php';

// --- (B) CHECK IF LOGGED IN ---
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: registration.php");
    exit;
}

// --- (C) GET LOGGED-IN USER'S DATA FROM SESSION ---
$patient_id = $_SESSION['user_id'];
$patient_name = $_SESSION['full_name'];

// --- (D) PREPARE TO FETCH PATIENT DETAILS ---
$details_stmt = $conn->prepare("
    SELECT full_name, mobile_number, registration_date, dob, gender 
    FROM patients 
    WHERE id = ?
");
$details_stmt->bind_param("i", $patient_id);
$details_stmt->execute();
$patient_details_result = $details_stmt->get_result();
$patient_details = $patient_details_result->fetch_assoc();
$details_stmt->close();

// --- (E) PREPARE TO FETCH VISIT SUMMARIES ---
$stmt = $conn->prepare("
    SELECT visit_date, doctor_name, summary_text, pdf_download_path 
    FROM visit_summaries 
    WHERE patient_id = ? 
    ORDER BY visit_date DESC
");
$stmt->bind_param("i", $patient_id);
$stmt->execute();
$result = $stmt->get_result();

// --- (F) PREPARE TO FETCH LAB RESULTS ---
$lab_stmt = $conn->prepare("
    SELECT test_date, test_name, doctor_notes, pdf_download_path 
    FROM lab_results 
    WHERE patient_id = ? 
    ORDER BY test_date DESC
");
$lab_stmt->bind_param("i", $patient_id);
$lab_stmt->execute();
$lab_result = $lab_stmt->get_result();

// --- (G) PREPARE TO FETCH PRESCRIPTIONS ---
$presc_stmt = $conn->prepare("
    SELECT date_prescribed, doctor_name, medication_name, dosage, notes
    FROM prescriptions 
    WHERE patient_id = ? 
    ORDER BY date_prescribed DESC
");
$presc_stmt->bind_param("i", $patient_id);
$presc_stmt->execute();
$presc_result = $presc_stmt->get_result();

// --- (H) PREPARE TO FETCH ALL APPOINTMENTS ---
$appt_stmt = $conn->prepare("
    SELECT doctor_name, appointment_date, status
    FROM appointments 
    WHERE patient_id = ?
    ORDER BY appointment_date DESC
");
$appt_stmt->bind_param("i", $patient_id);
$appt_stmt->execute();
$appt_result = $appt_stmt->get_result();

// --- (I) PREPARE TO FETCH INVOICE TOTALS ---
$invoice_stmt = $conn->prepare("
    SELECT COUNT(id) AS pending_count, SUM(amount) AS total_pending
    FROM invoices 
    WHERE patient_id = ? AND status = 'Pending'
");
$invoice_stmt->bind_param("i", $patient_id);
$invoice_stmt->execute();
$invoice_result = $invoice_stmt->get_result();
$invoice_data = $invoice_result->fetch_assoc();
$pending_count = $invoice_data['pending_count'] ?? 0;
$total_pending = $invoice_data['total_pending'] ?? 0;
$invoice_stmt->close();

// --- (J) FETCH ALL DOCTORS FOR DROPDOWNS (UPDATED) ---
// We fetch this once into an array so we can use it in 3 different forms below
$doctor_list = [];
// UPDATED: Changed 'doctor_name' to 'full_name' based on your database image
$doc_sql = "SELECT id, full_name FROM doctors ORDER BY full_name ASC";
$doc_result = $conn->query($doc_sql);

if ($doc_result->num_rows > 0) {
    while($row = $doc_result->fetch_assoc()) {
        $doctor_list[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Dashboard - Medicareplus</title>
    <link rel="icon" href="images/logo.png" type="image/png">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        /* --- Dashboard Header --- */
        .dashboard-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 40px;
            background-color: #ffffff;
            border-bottom: 2px solid #f0f0f0;
            width: 100%;
        }

        .dash-logo {
            height: 50px;
            width: auto;
        }

        .user-area {
            font-family: 'Poppins', sans-serif;
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .user-area span {
            font-size: 1rem;
            color: #333;
        }

        .logout-button {
            font-family: 'Poppins', sans-serif;
            text-decoration: none;
            background-color: #e53935;
            color: white;
            padding: 8px 15px;
            border-radius: 5px;
            font-weight: 500;
            transition: background-color 0.3s;
        }

        .logout-button:hover {
            background-color: #c62828;
        }

        /* --- Appointment Status Colors --- */
        .status-confirmed {
            font-weight: bold;
            color: #4db6ac;
        }

        .status-declined {
            font-weight: bold;
            color: #e53935;
        }

        /* --- Dashboard Body & Grid --- */
        .dashboard-container {
            width: 100%;
            max-width: 1400px;
            margin: 30px auto;
            padding: 0 40px;
            font-family: 'Poppins', sans-serif;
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
            background-color: #ffffff;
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

        /* --- Reusable Record Card Styles --- */
        .record-list {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .record-item {
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            padding: 15px;
        }

        .record-details {
            font-size: 0.95rem;
            margin-bottom: 10px;
        }

        .record-details strong {
            color: #0d47a1;
        }

        .record-summary p {
            font-size: 0.9rem;
            color: #555;
            line-height: 1.5;
            margin-bottom: 15px;
        }

        .btn-download {
            font-family: 'Poppins', sans-serif;
            text-decoration: none;
            background-color: #4db6ac;
            color: white;
            padding: 8px 12px;
            border-radius: 5px;
            font-weight: 500;
            font-size: 0.9rem;
            transition: background-color 0.3s;
        }

        .btn-download:hover {
            background-color: #388e83;
        }

        /* --- Form Styles --- */
        .btn-primary {
            font-family: 'Poppins', sans-serif;
            display: inline-block;
            margin-top: 10px;
            text-decoration: none;
            background-color: #2ec8a6;
            color: white;
            padding: 10px 15px;
            border-radius: 5px;
            font-weight: 500;
            transition: background-color 0.3s;
            border: none;
            cursor: pointer;
        }

        .btn-primary:hover {
            background-color: #0b3a8a;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
            font-size: 0.95rem;
        }

        .form-control {
            width: 100%;
            padding: 8px 12px;
            font-family: 'Poppins', sans-serif;
            font-size: 1rem;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        textarea.form-control {
            line-height: 1.5;
        }

        /* Star Rating */
        .star-rating-input {
            display: flex;
            flex-direction: row-reverse;
            justify-content: flex-end;
        }

        .star-rating-input input[type="radio"] {
            display: none;
        }

        .star-rating-input label {
            font-size: 1.8rem;
            color: #ddd;
            cursor: pointer;
            padding: 0 2px;
            transition: color 0.2s;
        }

        .star-rating-input input[type="radio"]:checked~label,
        .star-rating-input:not(:checked)>label:hover,
        .star-rating-input:not(:checked)>label:hover~label {
            color: #fbc02d;
        }

        /* Form Messages */
        .form-message {
            font-size: 0.9rem;
            margin-top: 15px;
        }

        .form-message-success {
            color: #4db6ac;
        }

        .form-message-error {
            color: #e53935;
        }

        /* Invoice Badge */
        .invoice-count-badge {
            display: inline-block;
            background-color: #e53935;
            /* Red */
            color: #ffffff;
            font-weight: 600;
            font-size: 0.9rem;
            padding: 3px 8px;
            border-radius: 20px;
            min-width: 25px;
            text-align: center;
        }

        /* --- Secure Message Card --- */
        .message-card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .message-card-header label {
            font-weight: 500;
            margin-bottom: 0;
        }

        .message-history {
            height: 300px;
            overflow-y: auto;
            border: 1px solid #eee;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 15px;
            background-color: #f9f9f9;
        }

        .message-bubble {
            padding: 10px 15px;
            border-radius: 15px;
            margin-bottom: 10px;
            max-width: 80%;
            line-height: 1.4;
        }

        .message-bubble.patient {
            background-color: #0d47a1;
            color: white;
            margin-left: auto;
            border-bottom-right-radius: 3px;
        }

        .message-bubble.doctor {
            background-color: #e0e0e0;
            color: #333;
            margin-right: auto;
            border-bottom-left-radius: 3px;
        }

        .message-bubble .timestamp {
            font-size: 0.8rem;
            color: #ddd;
            margin-top: 5px;
        }

        .message-bubble.doctor .timestamp {
            color: #777;
        }

        #new-message-form {
            display: flex;
            gap: 10px;
        }

        #new-message-form textarea {
            flex-grow: 1;
        }

        #new-message-form button {
            height: 50px;
            margin-top: 0;
        }
    </style>
</head>

<body>

    <header class="dashboard-header">
        <div class="logo-area">
            <img src="images/medicareLogo.png" alt="Medicare Plus Logo" class="dash-logo">
        </div>
        <div class="user-area">
            <span>Welcome, <strong><?php echo htmlspecialchars($patient_name); ?></strong>!</span>
            <a href="logout.php" class="logout-button">Logout</a>
        </div>
    </header>

    <div class="dashboard-container">
        <h1>Patient Dashboard</h1>

        <div class="dash-grid">

            <div class="dash-card">
                <h2>My Details</h2>
                <div class="details-list">
                    <div class="details-item">
                        <strong>Name:</strong>
                        <span><?php echo htmlspecialchars($patient_details['full_name']); ?></span>
                    </div>
                    <div class="details-item">
                        <strong>Mobile Number:</strong>
                        <span><?php echo htmlspecialchars($patient_details['mobile_number']); ?></span>
                    </div>
                    <div class="details-item">
                        <strong>Date of Birth:</strong>
                        <span><?php echo $patient_details['dob'] ? date('F j, Y', strtotime($patient_details['dob'])) : 'N/A'; ?></span>
                    </div>
                    <div class="details-item">
                        <strong>Gender:</strong>
                        <span><?php echo $patient_details['gender'] ? htmlspecialchars($patient_details['gender']) : 'N/A'; ?></span>
                    </div>
                    <div class="details-item">
                        <strong>Member Since:</strong>
                        <span><?php echo date('F j, Y', strtotime($patient_details['registration_date'])); ?></span>
                    </div>
                </div>
            </div>

            <div class="dash-card">
                <h2>My Visit Summaries</h2>
                <div class="record-list"> <?php
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo '<div class="record-item">';
                        echo '  <div class="record-details">';
                        echo '      <strong>Date:</strong> ' . htmlspecialchars($row['visit_date']) . '<br>';
                        echo '      <strong>Doctor:</strong> ' . htmlspecialchars($row['doctor_name']) . '';
                        echo '  </div>';
                        echo '  <div class="record-summary">';
                        echo '      <p>' . htmlspecialchars($row['summary_text']) . '</p>';
                        echo '  </div>';
                        echo '  <a href="' . htmlspecialchars($row['pdf_download_path']) . '" class="btn-download" download>Download PDF</a>';
                        echo '</div>';
                    }
                } else {
                    echo '<p>You have no visit summaries on file.</p>';
                }
                $stmt->close();
                ?>
                </div>
            </div>

            <div class="dash-card">
                <h2>My Lab Reports</h2>
                <div class="record-list"> <?php
                if ($lab_result->num_rows > 0) {
                    while ($row = $lab_result->fetch_assoc()) {
                        echo '<div class="record-item">';
                        echo '  <div class="record-details">';
                        echo '      <strong>Date:</strong> ' . htmlspecialchars($row['test_date']) . '<br>';
                        echo '      <strong>Test:</strong> ' . htmlspecialchars($row['test_name']) . '';
                        echo '  </div>';
                        echo '  <div class="record-summary">';
                        echo '      <p><strong>Notes:</strong> ' . htmlspecialchars($row['doctor_notes']) . '</p>';
                        echo '  </div>';
                        echo '  <a href="' . htmlspecialchars($row['pdf_download_path']) . '" class="btn-download" download>Download PDF</a>';
                        echo '</div>';
                    }
                } else {
                    echo '<p>You have no lab reports on file.</p>';
                }
                $lab_stmt->close();
                ?>
                </div>
            </div>

            <div class="dash-card" id="appointment-card">
                <h2>My Appointment Requests</h2>
                <div class="record-list">
                    <?php
                    if ($appt_result->num_rows > 0) {
                        while ($row = $appt_result->fetch_assoc()) {
                            $status_class = '';
                            if ($row['status'] == 'Confirmed') {
                                $status_class = 'status-confirmed';
                            } elseif ($row['status'] == 'Declined') {
                                $status_class = 'status-declined';
                            }
                            echo '<div class="record-item">';
                            echo '  <div class="record-details">';
                            echo '      <strong>Doctor:</strong> ' . htmlspecialchars($row['doctor_name']) . '<br>';
                            echo '      <strong>Date:</strong> ' . htmlspecialchars($row['appointment_date']);
                            echo '  </div>';
                            echo '  <div class="record-summary">';
                            echo '      <p><strong>Status:</strong> <span class="' . $status_class . '">' . htmlspecialchars($row['status']) . '</span></p>';
                            echo '  </div>';
                            echo '</div>';
                        }
                    } else {
                        echo '<p id="no-appt-msg">You have no appointment requests.</p>';
                    }
                    $appt_stmt->close();
                    ?>
                </div>
            </div>

            <div class="dash-card">
                <h2>My Prescriptions</h2>
                <div class="record-list">
                    <?php
                    if ($presc_result->num_rows > 0) {
                        while ($row = $presc_result->fetch_assoc()) {
                            echo '<div class="record-item">';
                            echo '  <div class="record-details">';
                            echo '      <strong>Date:</strong> ' . htmlspecialchars($row['date_prescribed']) . '<br>';
                            echo '      <strong>Doctor:</strong> ' . htmlspecialchars($row['doctor_name']) . '';
                            echo '  </div>';
                            echo '  <div class="record-summary">';
                            echo '      <p><strong>Medication:</strong> ' . htmlspecialchars($row['medication_name']) . ' (' . htmlspecialchars($row['dosage']) . ')</p>';
                            echo '      <p><strong>Notes:</strong> ' . htmlspecialchars($row['notes']) . '</p>';
                            echo '  </div>';
                            echo '</div>';
                        }
                    } else {
                        echo '<p>You have no active prescriptions on file.</p>';
                    }
                    $presc_stmt->close();
                    ?>
                </div>
            </div>

            <div class="dash-card">
                <h2>My Invoices</h2>
                <?php if ($pending_count > 0): ?>
                    <p>
                        You have
                        <span class="invoice-count-badge">
                            <?php echo $pending_count; ?>
                        </span>
                        pending bill<?php echo ($pending_count > 1) ? 's' : ''; ?>
                        totaling <strong>LKR <?php echo number_format($total_pending, 2); ?></strong>.
                    </p>
                <?php else: ?>
                    <p>You have no pending invoices.</p>
                <?php endif; ?>

                <a href="online_payments.php" class="btn-primary">View & Pay Invoices</a>
            </div>

            <div class="dash-card">
                <h2>Book an Appointment</h2>
                <form id="new-appointment-form">
                    <div class="form-group">
                        <label for="appt-doctor-select">Select Doctor</label>
                        <select id="appt-doctor-select" name="doctor_name" class="form-control" required>
                            <option value="">-- Select a Doctor --</option>
                            <?php foreach ($doctor_list as $doc): ?>
                                <option value="<?php echo htmlspecialchars($doc['full_name']); ?>">
                                    <?php echo htmlspecialchars($doc['full_name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="appt-date">Preferred Date</label>
                        <input type="date" id="appt-date" name="appointment_date" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="appt-message">Reason for Visit (Optional)</label>
                        <textarea id="appt-message" name="message" class="form-control" rows="3"></textarea>
                    </div>
                    <button type="submit" class="btn-primary">Request Appointment</button>
                    <p id="appointment-message" class="form-message"></p>
                </form>
            </div>

            <div class="dash-card">
                <div class="message-card-header">
                    <h2>Secure Messages</h2>
                    <select id="message-doctor-select" class="form-control" style="width: 200px;">
                        <option value="">-- Select a Doctor --</option>
                        <?php foreach ($doctor_list as $doc): ?>
                            <option value="<?php echo htmlspecialchars($doc['id']); ?>">
                                <?php echo htmlspecialchars($doc['full_name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="message-history" id="message-history-box">
                    <p style="text-align:center; color: #777;">Please select a doctor to view your conversation.</p>
                </div>

                <form id="new-message-form">
                    <input type="hidden" id="message-form-doctor-id" name="doctor_id" value="">

                    <div class="form-group" style="flex-grow: 1;">
                        <textarea name="message_text" id="new-message-text" class="form-control" rows="2"
                            placeholder="Type your message..." disabled></textarea>
                    </div>
                    <button type="submit" id="new-message-button" class="btn-primary" disabled>Send</button>
                </form>
                <p id="message-form-status" class="form-message"></p>
            </div>

            <div class="dash-card">
                <h2>Rate Your Visit</h2>
                <form id="rating-form">
                    <div class="form-group">
                        <label for="doctor-select">Which doctor did you see?</label>
                        <select id="doctor-select" name="doctor_name" class="form-control" required>
                            <option value="">-- Select a Doctor --</option>
                            <?php foreach ($doctor_list as $doc): ?>
                                <option value="<?php echo htmlspecialchars($doc['full_name']); ?>">
                                    <?php echo htmlspecialchars($doc['full_name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>What is your rating?</label>
                        <div class="star-rating-input">
                            <input type="radio" id="star5" name="rating" value="5" required><label for="star5">★</label>
                            <input type="radio" id="star4" name="rating" value="4"><label for="star4">★</label>
                            <input type="radio" id="star3" name="rating" value="3"><label for="star3">★</label>
                            <input type="radio" id="star2" name="rating" value="2"><label for="star2">★</label>
                            <input type="radio" id="star1" name="rating" value="1"><label for="star1">★</label>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="review-comment">Add a comment (optional):</label>
                        <textarea id="review-comment" name="review_comment" class="form-control" rows="3"
                            placeholder="Tell us about your experience..."></textarea>
                    </div>
                    <button type="submit" class="btn-primary">Submit Rating</button>
                    <p id="rating-message" class="form-message"></p>
                </form>
            </div>

        </div> </div> <?php
    $conn->close(); // Close the database connection at the end
    ?>

    <script>
        document.addEventListener('DOMContentLoaded', () => {

            // --- RATING FORM SCRIPT ---
            const ratingForm = document.getElementById('rating-form');
            const ratingMessage = document.getElementById('rating-message');

            ratingForm.addEventListener('submit', async (e) => {
                e.preventDefault();
                const formData = new FormData(ratingForm);
                ratingMessage.textContent = 'Submitting...';
                ratingMessage.className = 'form-message';

                try {
                    const response = await fetch('submit_rating.php', {
                        method: 'POST',
                        body: formData
                    });
                    const data = await response.json();
                    if (data.status === 'success') {
                        ratingMessage.textContent = data.message;
                        ratingMessage.className = 'form-message form-message-success';
                        ratingForm.reset();
                    } else {
                        ratingMessage.textContent = data.message;
                        ratingMessage.className = 'form-message form-message-error';
                    }
                } catch (error) {
                    ratingMessage.textContent = 'A connection error occurred.';
                    ratingMessage.className = 'form-message form-message-error';
                }
            });

            // --- APPOINTMENT FORM SCRIPT ---
            const apptForm = document.getElementById('new-appointment-form');
            const apptMessage = document.getElementById('appointment-message');

            apptForm.addEventListener('submit', async (e) => {
                e.preventDefault();
                const formData = new FormData(apptForm);
                apptMessage.textContent = 'Submitting...';
                apptMessage.className = 'form-message';

                try {
                    const response = await fetch('submit_dashboard_appointment.php', {
                        method: 'POST',
                        body: formData
                    });
                    const data = await response.json();

                    if (data.status === 'success') {
                        apptMessage.textContent = data.message;
                        apptMessage.className = 'form-message form-message-success';
                        apptForm.reset();

                        // Instant Update Logic
                        const apptList = document.querySelector('#appointment-card .record-list');
                        const noApptMsg = document.getElementById('no-appt-msg');

                        if (noApptMsg) {
                            noApptMsg.remove();
                        }

                        const newAppt = data.appointment;
                        const newApptHtml = `
                        <div class="record-item" style="background-color: #e8f5e9;">
                            <div class="record-details">
                                <strong>Doctor:</strong> ${newAppt.doctor_name}<br>
                                <strong>Date:</strong> ${newAppt.appointment_date}
                            </div>
                            <div class="record-summary">
                                <p><strong>Status:</strong> <span class="">${newAppt.status}</span></p>
                            </div>
                        </div>`;

                        apptList.insertAdjacentHTML('afterbegin', newApptHtml);

                    } else {
                        apptMessage.textContent = data.message;
                        apptMessage.className = 'form-message form-message-error';
                    }
                } catch (error) {
                    apptMessage.textContent = 'A connection error occurred.';
                    apptMessage.className = 'form-message form-message-error';
                }
            });

            // --- SECURE MESSAGING SCRIPT ---
            const doctorSelect = document.getElementById('message-doctor-select');
            const messageHistoryBox = document.getElementById('message-history-box');
            const messageForm = document.getElementById('new-message-form');
            const messageFormDoctorId = document.getElementById('message-form-doctor-id');
            const messageText = document.getElementById('new-message-text');
            const messageButton = document.getElementById('new-message-button');
            const messageFormStatus = document.getElementById('message-form-status');

            let currentDoctorId = null;

            // Function to load a conversation
            const loadConversation = async (doctorId) => {
                if (!doctorId) {
                    messageHistoryBox.innerHTML = '<p style="text-align:center; color: #777;">Please select a doctor to view your conversation.</p>';
                    messageText.disabled = true;
                    messageButton.disabled = true;
                    return;
                }

                messageHistoryBox.innerHTML = '<p style="text-align:center; color: #777;">Loading messages...</p>';
                currentDoctorId = doctorId;
                messageFormDoctorId.value = doctorId;
                messageText.disabled = false;
                messageButton.disabled = false;

                try {
                    const response = await fetch(`get_messages.php?doctor_id=${doctorId}`);
                    const data = await response.json();

                    if (data.status === 'success') {
                        messageHistoryBox.innerHTML = ''; // Clear the box
                        if (data.messages.length === 0) {
                            messageHistoryBox.innerHTML = '<p style="text-align:center; color: #777;">No messages yet. Send a message to start!</p>';
                        } else {
                            data.messages.forEach(msg => {
                                const bubble = document.createElement('div');
                                bubble.className = `message-bubble ${msg.sender_role}`;
                                bubble.innerHTML = `<p>${msg.message_text}</p><span class="timestamp">${msg.created_at}</span>`;
                                messageHistoryBox.appendChild(bubble);
                            });
                        }
                    } else {
                        messageHistoryBox.innerHTML = `<p style="text-align:center; color: #e53935;">Error: ${data.message}</p>`;
                    }
                } catch (error) {
                    messageHistoryBox.innerHTML = '<p style="text-align:center; color: #e53935;">Connection error.</p>';
                }
                // Scroll to the bottom
                messageHistoryBox.scrollTop = messageHistoryBox.scrollHeight;
            };

            // Event listener for the doctor dropdown
            doctorSelect.addEventListener('change', () => {
                loadConversation(doctorSelect.value);
            });

            // Event listener for sending a new message
            messageForm.addEventListener('submit', async (e) => {
                e.preventDefault();
                const message = messageText.value;
                if (message.trim() === '') return;

                messageFormStatus.textContent = 'Sending...';

                const formData = new FormData(messageForm);

                try {
                    const response = await fetch('send_message.php', {
                        method: 'POST',
                        body: formData
                    });
                    const data = await response.json();

                    if (data.status === 'success') {
                        messageFormStatus.textContent = '';
                        messageText.value = ''; // Clear text box
                        // Add the new message to the chat
                        const bubble = document.createElement('div');
                        bubble.className = `message-bubble patient`;
                        bubble.innerHTML = `<p>${message}</p><span class="timestamp">Just now</span>`;
                        messageHistoryBox.appendChild(bubble);
                        messageHistoryBox.scrollTop = messageHistoryBox.scrollHeight;
                    } else {
                        messageFormStatus.textContent = data.message;
                    }
                } catch (error) {
                    messageFormStatus.textContent = 'Connection error.';
                }
            });

        });
    </script>
</body>

</html>