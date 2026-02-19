<?php
// --- PHP FORM PROCESSING ---
session_start(); 
include 'db_connect.php'; 

$message = ""; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 1. Get Form Data
    $patient_name = htmlspecialchars($_POST['patient_name']);
    $patient_mobile = htmlspecialchars($_POST['patient_mobile']);
    
    // Force amount to be a decimal number for math (removes text issues)
    $amount = (float) $_POST['amount']; 
    
    // Payment details
    $cardholder_name = htmlspecialchars($_POST['cardholder_name']);
    $card_number = htmlspecialchars($_POST['card_number']);

    try {
        // 2. Find the patient_id using their mobile number
        $stmt_patient = $conn->prepare("SELECT id FROM patients WHERE mobile_number = ?");
        $stmt_patient->bind_param("s", $patient_mobile);
        $stmt_patient->execute();
        $patient_result = $stmt_patient->get_result();

        if ($patient_result->num_rows > 0) {
            $patient = $patient_result->fetch_assoc();
            $patient_id = $patient['id'];

            // --- CRITICAL SECURITY CHECK: CALCULATE TOTAL DEBT FIRST ---
            $stmt_total = $conn->prepare("SELECT SUM(amount) as total_due FROM invoices WHERE patient_id = ? AND status = 'Pending'");
            $stmt_total->bind_param("i", $patient_id);
            $stmt_total->execute();
            $total_result = $stmt_total->get_result();
            $total_row = $total_result->fetch_assoc();
            
            // If null, they owe 0
            $total_pending_amount = $total_row['total_due'] ? (float)$total_row['total_due'] : 0.00;
            $stmt_total->close();

            // --- VALIDATION LOGIC ---

            if ($total_pending_amount <= 0) {
                // ERROR: User has no debt
                $message = "<div class='message error'>Payment Rejected: You have no pending invoices to clear.</div>";
            
            } elseif ($amount > $total_pending_amount) {
                // ERROR: OVERPAYMENT ATTEMPT 
                // If they owe 2000 and try to pay 40000, this block runs.
                $formatted_total = number_format($total_pending_amount, 2);
                $message = "<div class='message error'>Payment Rejected: The amount entered (LKR $amount) is greater than your total pending balance (LKR $formatted_total). We cannot accept overpayments.</div>";

            } else {
                // SUCCESS: Amount is Equal to or Less than Debt. Proceed.
                
                $payment_date = date('Y-m-d H:i:s'); 

                // 3. Record the Payment
                $stmt_payment = $conn->prepare("
                    INSERT INTO payments (patient_name, patient_mobile, amount, payment_date) 
                    VALUES (?, ?, ?, ?)
                ");
                $stmt_payment->bind_param("ssds", $patient_name, $patient_mobile, $amount, $payment_date);

                if ($stmt_payment->execute()) {

                    // 4. Clear Invoices Logic
                    $money_available = $amount; 
                    $invoices_cleared_count = 0;
                    $partial_payment_made = false;

                    // Get pending invoices (Oldest first)
                    $stmt_get_inv = $conn->prepare("
                        SELECT id, amount 
                        FROM invoices 
                        WHERE patient_id = ? AND status = 'Pending' 
                        ORDER BY id ASC
                    ");
                    $stmt_get_inv->bind_param("i", $patient_id);
                    $stmt_get_inv->execute();
                    $result_invoices = $stmt_get_inv->get_result();

                    // Loop through bills
                    while ($invoice = $result_invoices->fetch_assoc()) {
                        $invoice_id = $invoice['id'];
                        $invoice_cost = (float) $invoice['amount']; 

                        if ($money_available <= 0.00) break; 

                        if ($money_available >= $invoice_cost) {
                            // Case A: Pay Full Invoice
                            $stmt_update = $conn->prepare("UPDATE invoices SET status = 'Paid', amount = 0 WHERE id = ?");
                            $stmt_update->bind_param("i", $invoice_id);
                            $stmt_update->execute();
                            $stmt_update->close();

                            $money_available -= $invoice_cost;
                            $invoices_cleared_count++;

                        } else {
                            // Case B: Partial Payment
                            $new_balance = $invoice_cost - $money_available;

                            $stmt_update = $conn->prepare("UPDATE invoices SET amount = ? WHERE id = ?");
                            $stmt_update->bind_param("di", $new_balance, $invoice_id);
                            $stmt_update->execute();
                            $stmt_update->close();

                            $money_available = 0; 
                            $partial_payment_made = true;
                        }
                    }
                    $stmt_get_inv->close();

                    // 5. Success Messages
                    if ($invoices_cleared_count > 0 && !$partial_payment_made) {
                        $message = "<div class='message success'>Success! Payment of LKR " . number_format($amount, 2) . " received. $invoices_cleared_count invoice(s) were fully cleared.</div>";
                    } elseif ($partial_payment_made) {
                        $message = "<div class='message success'>Partial Payment Accepted. LKR " . number_format($amount, 2) . " has been deducted from your balance.</div>";
                    } else {
                         $message = "<div class='message success'>Payment received successfully.</div>";
                    }

                } else {
                    $message = "<div class='message error'>Database Error: Could not log your payment.</div>";
                }
                $stmt_payment->close();
            }

        } else {
            // No patient found
            $message = "<div class='message error'>Error: No patient account found with the mobile number $patient_mobile.</div>";
        }
        $stmt_patient->close();

    } catch (mysqli_sql_exception $e) {
        $message = "<div class='message error'>A database error occurred: " . $e->getMessage() . "</div>";
    }

    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online Payments - Medicare Plus</title>
    <link rel="icon" href="images/logo.png" type="image/png">
    <script src="https://kit.fontawesome.com/c1df782baf.js"></script>
    <link rel='stylesheet' href='https://cdn-uicons.flaticon.com/2.1.0/uicons-thin-rounded/css/uicons-thin-rounded.css'>
    <link rel='stylesheet'
        href='https://cdn-uicons.flaticon.com/2.1.0/uicons-regular-rounded/css/uicons-regular-rounded.css'>
    <link rel="stylesheet" href="style.css">
    <style>

        .payment-section {
            padding: 60px 5%;
            background-color: #f9f9f9;
        }

        .payment-container {
            max-width: 800px;
            margin: 0 auto;
            background-color: #ffffff;
            border: 1px solid #ddd;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            overflow: hidden;
        }

        .payment-header {
            background-color: #2ec8a6;
            color: white;
            padding: 25px 30px;
            text-align: center;
        }

        .payment-header h2 {
            margin: 0;
            font-size: 28px;
        }

        .payment-form {
            padding: 30px;
        }

        /* Message Styles */
        .message {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
            font-size: 16px;
        }

        .success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-weight: 600;
            margin-bottom: 8px;
            color: #333;
        }

        .form-group input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 16px;
            box-sizing: border-box;
        }

        .form-row {
            display: flex;
            gap: 20px;
        }

        .form-row .form-group {
            flex: 1;
        }

        .form-group .card-icons {
            font-size: 24px;
            margin-left: 10px;
            color: #555;
        }

        .payment-submit-btn {
            background-color: #28a745;
            color: white;
            padding: 15px 25px;
            border: none;
            border-radius: 5px;
            font-size: 18px;
            font-weight: 600;
            cursor: pointer;
            width: 100%;
            transition: background-color 0.3s ease;
        }

        .payment-submit-btn:hover {
            background-color: #218838;
        }

        .secure-note {
            text-align: center;
            margin-top: 20px;
            color: #666;
            font-size: 14px;
        }

        .secure-note i {
            color: #28a745;
            margin-right: 5px;
        }
    </style>
</head>

<body>

    <?php include 'header.php'; ?>

    <section class="payment-section">
        <div class="payment-container">
            <div class="payment-header">
                <h2>Secure Online Payment</h2>
            </div>

            <form class="payment-form" id="paymentForm" action="" method="POST">

                <?php echo $message; ?>

                <h3>Patient & Bill Details</h3>

                <div class="form-row">
                    <div class="form-group">
                        <label for="patient_name">Patient Name</label>
                        <input type="text" id="patient_name" name="patient_name" required>
                    </div>

                    <div class="form-group">
                        <label for="patient_mobile">Patient Mobile Number</label>
                        <input type="tel" id="patient_mobile" name="patient_mobile" placeholder="e.g., 0771234567"
                            required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="amount">Amount (LKR)</label>
                    <input type="number" id="amount" name="amount" min="1" step="0.01" placeholder="e.g., 1500.00"
                        required>
                </div>

                <hr style="border:0; border-top: 1px solid #eee; margin: 25px 0;">

                <h3>Payment Details</h3>
                <div class="form-group">
                    <label for="cardholder_name">Name on Card</label>
                    <input type="text" id="cardholder_name" name="cardholder_name" required>
                </div>

                <div class="form-group">
                    <label for="card_number">Card Number
                        <span class="card-icons">
                            <i class="fab fa-cc-visa"></i>
                            <i class="fab fa-cc-mastercard"></i>
                        </span>
                    </label>
                    <input type="text" id="card_number" name="card_number" placeholder="0000 0000 0000 0000" required>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="expiry_date">Expiry Date</label>
                        <input type="text" id="expiry_date" name="expiry_date" placeholder="MM / YY" required>
                    </div>
                    <div class="form-group">
                        <label for="cvc">CVC / CVV</label>
                        <input type="text" id="cvc" name="cvc" placeholder="123" required>
                    </div>
                </div>

                <button type="submit" class="payment-submit-btn">Pay Now</button>

                <div class="secure-note">
                    <p><i class="fas fa-lock"></i> This is a secure, project-level payment simulation.</p>
                </div>
            </form>
        </div>
    </section>

    <?php include 'footer.php'; ?>
    <script src="script.js"></script>
</body>

</html>