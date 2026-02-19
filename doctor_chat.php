<?php
// --- (A) SECURE THIS PAGE ---
session_start();
include 'db_connect.php';

// If doctor is not logged in, redirect to login page
if (!isset($_SESSION['doctor_loggedin']) || $_SESSION['doctor_loggedin'] !== true) {
    header("Location: doctor_login.php");
    exit;
}

// Get doctor's info from session
$doctor_id = $_SESSION['doctor_id'];
$doctor_name = $_SESSION['doctor_name'];

// --- (B) FETCH ALL PATIENTS WHO HAVE MESSAGED THIS DOCTOR ---
$patients_stmt = $conn->prepare("
    SELECT DISTINCT p.id, p.full_name,
    (SELECT COUNT(id) FROM secure_messages sm WHERE sm.patient_id = p.id AND sm.doctor_id = ? AND sm.is_read = 0 AND sm.sender_role = 'patient') AS unread
    FROM patients p
    JOIN secure_messages m ON p.id = m.patient_id
    WHERE m.doctor_id = ?
    ORDER BY unread DESC, p.full_name ASC
");
$patients_stmt->bind_param("ii", $doctor_id, $doctor_id);
$patients_stmt->execute();
$patients_list = $patients_stmt->get_result();
$patients_stmt->close();
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Doctor Chat - Medicareplus</title>
    <link rel="stylesheet" href="style.css">
    <link rel="icon" href="images/logo.png" type="image/png">
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body { background-color: #f9f9f9; font-family: 'Poppins', sans-serif; }
        .dashboard-header { display: flex; justify-content: space-between; align-items: center; padding: 10px 40px; background: #fff; border-bottom: 2px solid #f0f0f0; }
        .user-area span { font-weight: bold; }
        .logout-button { text-decoration: none; background: #e53935; color: white; padding: 8px 15px; border-radius: 5px; }
        .chat-container {
            max-width: 1100px;
            margin: 30px auto;
            padding: 0 40px;
            display: flex;
            gap: 20px;
            height: 70vh; /* Set a fixed height for the chat app */
        }
        .patient-list {
            flex-basis: 300px;
            flex-shrink: 0;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
            overflow-y: auto;
            height: 100%;
        }
        .patient-list-item {
            padding: 15px 20px;
            cursor: pointer;
            border-bottom: 1px solid #f0f0f0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .patient-list-item:hover, .patient-list-item.active {
            background-color: #f4f7f6;
        }
        .unread-badge {
            background-color: #e53935;
            color: white;
            font-size: 0.8rem;
            font-weight: 600;
            padding: 3px 8px;
            border-radius: 10px;
        }
        .chat-window {
            flex-grow: 1;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.07);
            display: flex;
            flex-direction: column;
            height: 100%;
        }
        .chat-header {
            padding: 15px 20px;
            border-bottom: 1px solid #eee;
            font-size: 1.2rem;
            font-weight: 600;
            flex-shrink: 0;
        }
        .message-history {
            flex-grow: 1;
            padding: 20px;
            overflow-y: auto;
            background-color: #f9f9f9;
        }
        #new-message-form {
            display: flex;
            padding: 15px;
            border-top: 1px solid #eee;
            flex-shrink: 0;
        }
        #new-message-text {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-family: 'Poppins', sans-serif;
            resize: none;
        }
        #new-message-button {
            background-color: #0d47a1;
            color: white;
            padding: 0 20px;
            border-radius: 5px;
            border: none;
            cursor: pointer;
            margin-left: 10px;
            font-family: 'Poppins', sans-serif;
            font-weight: 500;
        }
        
        /* Message Bubble Styles */
        .message-bubble { padding: 10px 15px; border-radius: 15px; margin-bottom: 10px; max-width: 80%; line-height: 1.4; }
        .message-bubble.patient { background-color: #e0e0e0; color: #333; margin-right: auto; border-bottom-left-radius: 3px; }
        .message-bubble.doctor { background-color: #0d47a1; color: white; margin-left: auto; border-bottom-right-radius: 3px; }
        .message-bubble .timestamp { font-size: 0.8rem; color: #777; margin-top: 5px; }
        .message-bubble.doctor .timestamp { color: #ddd; }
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

    <div class="chat-container">
        
        <div class="patient-list">
            <?php
            if ($patients_list->num_rows > 0) {
                while ($patient = $patients_list->fetch_assoc()) {
                    echo '<div class="patient-list-item" data-patient-id="' . $patient['id'] . '" data-patient-name="' . htmlspecialchars($patient['full_name']) . '">';
                    echo '<span>' . htmlspecialchars($patient['full_name']) . '</span>';
                    if ($patient['unread'] > 0) {
                        echo '<span class="unread-badge">' . $patient['unread'] . '</span>';
                    }
                    echo '</div>';
                }
            } else {
                echo '<p style="padding: 15px; text-align: center; color: #777;">No patient conversations started yet.</p>';
            }
            ?>
        </div>

        <div class="chat-window">
            <div class="chat-header" id="chat-header">
                Select a patient to start
            </div>
            <div class="message-history" id="message-history-box">
                <p style="text-align:center; color: #777;">Please select a patient from the list on the left.</p>
            </div>
            <form id="new-message-form" style="display: none;">
                <input type="hidden" id="message-form-patient-id" name="patient_id" value="">
                <textarea name="message_text" id="new-message-text" class="form-control" rows="2" placeholder="Type your reply..."></textarea>
                <button type="submit" id="new-message-button" class="btn-primary">Send</button>
            </form>
        </div>

    </div>

    <script>
    document.addEventListener('DOMContentLoaded', () => {
        const messageHistoryBox = document.getElementById('message-history-box');
        const messageForm = document.getElementById('new-message-form');
        const messageFormPatientId = document.getElementById('message-form-patient-id');
        const messageText = document.getElementById('new-message-text');
        const chatHeader = document.getElementById('chat-header');
        let currentPatientId = null;

        // Function to load a conversation
        const loadConversation = async (patientId, patientName) => {
            if (!patientId) return;
            
            messageHistoryBox.innerHTML = '<p style="text-align:center; color: #777;">Loading messages...</p>';
            chatHeader.textContent = `Conversation with ${patientName}`;
            currentPatientId = patientId;
            messageFormPatientId.value = patientId;
            messageForm.style.display = 'flex';

            try {
                // This now points to the correct, clean file
                const response = await fetch(`get_messages.php?patient_id=${patientId}`);
                const data = await response.json();
                
                if (data.status === 'success') {
                    messageHistoryBox.innerHTML = ''; // Clear the box
                    if (data.messages.length === 0) {
                        messageHistoryBox.innerHTML = '<p style="text-align:center; color: #777;">No messages in this conversation yet.</p>';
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
            messageHistoryBox.scrollTop = messageHistoryBox.scrollHeight;
            
            // Remove unread badge from list
            const patientItem = document.querySelector(`.patient-list-item[data-patient-id='${patientId}']`);
            const badge = patientItem.querySelector('.unread-badge');
            if (badge) {
                badge.remove();
            }
        };

        // Add click listeners to all patient items
        document.querySelectorAll('.patient-list-item').forEach(item => {
            item.addEventListener('click', () => {
                // Remove active class from all
                document.querySelectorAll('.patient-list-item').forEach(i => i.classList.remove('active'));
                // Add active class to clicked
                item.classList.add('active');
                
                const patientId = item.getAttribute('data-patient-id');
                const patientName = item.getAttribute('data-patient-name');
                loadConversation(patientId, patientName);
            });
        });

        // Event listener for sending a new message
        messageForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const message = messageText.value;
            if (message.trim() === '' || !currentPatientId) return;

            const formData = new FormData(messageForm);

            try {
                // This now points to the correct, clean file
                const response = await fetch('send_message.php', {
                    method: 'POST',
                    body: formData
                });
                const data = await response.json();
                
                if (data.status === 'success') {
                    messageText.value = ''; // Clear text box
                    // Add the new message to the chat
                    const bubble = document.createElement('div');
                    bubble.className = `message-bubble doctor`;
                    bubble.innerHTML = `<p>${message}</p><span class="timestamp">Just now</span>`;
                    messageHistoryBox.appendChild(bubble);
                    messageHistoryBox.scrollTop = messageHistoryBox.scrollHeight;
                } else {
                    alert('Error: ' + data.message);
                }
            } catch (error) {
                alert('Connection error.');
            }
        });

    });
    </script>
</body>
</html>