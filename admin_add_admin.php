<?php
session_start();

// Security: Ensure the user is a logged-in admin
if (!isset($_SESSION['admin_loggedin']) || $_SESSION['admin_loggedin'] !== true) {
    header("Location: admin_login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add New Admin</title>
    <link rel="icon" href="images/logo.png" type="image/png">
    <style>
        body { background: #fdffffff; font-family: Arial, sans-serif; }
        .dashboard-header {
            display: flex; justify-content: space-between; align-items: center;
            padding: 10px 40px; background: #ffffffff; border-bottom: 2px solid #9b9b9bff;
        }
        .admin-container { 
            max-width: 500px; 
            margin: 40px auto; background: #bebdbdff; padding: 30px; 
            border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); 
        }
        .admin-header { border-bottom: 2px solid #eee; padding-bottom: 15px; margin-bottom: 20px;}
        .logout-btn { background: #d32f2f; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px; }
        
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: bold; color: #333; }
        .form-group input { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box; }
        .btn-submit { 
            width: 100%; padding: 10px; background: #0d47a1; color: white; 
            border: none; border-radius: 5px; font-size: 16px; cursor: pointer; 
        }
        .btn-submit:hover { background: #082e66; }
        
        .message { padding: 10px; margin-bottom: 15px; border-radius: 5px; text-align: center; display: none;}
        .success { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .error { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
    </style>
</head>
<body>
    <header class="dashboard-header">
        <div class="logo-area">
            <img src="images/medicareLogo.png" alt="Logo" style="height: 50px;">
        </div>
        <a href="admin_dashboard.php" class="logout-btn" style="background-color: #555;">Back to Dashboard</a>
    </header>

    <div class="admin-container">
        <div class="admin-header">
            <h1>Create New Admin</h1>
        </div>

        <div id="response-message" class="message"></div>

        <form id="add-admin-form">
            <div class="form-group">
                <label for="username">New Username</label>
                <input type="text" id="username" name="username" required>
            </div>
            
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>

            <button type="submit" class="btn-submit">Create Admin</button>
        </form>
    </div>

    <script>
        document.getElementById('add-admin-form').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const messageBox = document.getElementById('response-message');
            messageBox.style.display = 'none'; // Hide initially
            
            try {
                const response = await fetch('admin_add_admin_backend.php', {
                    method: 'POST',
                    body: formData
                });
                
                // Get text first to debug if JSON fails
                const text = await response.text();
                
                let data;
                try {
                    data = JSON.parse(text);
                } catch (err) {
                    throw new Error("Server returned invalid JSON: " + text);
                }
                
                messageBox.style.display = 'block';
                messageBox.textContent = data.message;
                
                if (data.status === 'success') {
                    messageBox.className = 'message success';
                    this.reset(); // Clear form
                } else {
                    messageBox.className = 'message error';
                }

            } catch (error) {
                console.error('Full Error:', error);
                messageBox.style.display = 'block';
                // Show the actual error message on screen
                messageBox.textContent = error.message; 
                messageBox.className = 'message error';
            }
        });
    </script>
</body>
</html>