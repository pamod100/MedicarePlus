<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Portal Login</title>
      <link rel="icon" href="images/logo.png" type="image/png">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <style>
       
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Poppins', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background-color: #e6f0f5;
        }

        
        .page-background {
            width: 100%;
            min-height: 100vh;
            padding: 40px 20px;
            background: linear-gradient(135deg, #f0f7fb 0%, #e6f0f5 100%);
            position: relative;
        }

        
        .container {
            max-width: 1000px;
            margin: 0 auto;
            width: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        
        .card {
            background-color: #ffffff;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            display: flex;
            overflow: hidden;
            width: 100%;
        }

    
        .left-panel {
            flex: 1.5;
            padding: 40px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            align-items: center;
            min-height: 550px;
        }

        .welcome-text {
            color: #0d47a1;
            font-weight: 600;
            font-size: 1.8rem;
            margin-bottom: 20px;
            align-self: flex-start;
        }

        .illustration-placeholder {
            width: 100%;
            max-width: 450px;
            height: 300px;
            border-radius: 15px;
            position: relative;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        #illustration-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 15px;
        }

        .footer-links {
            width: 100%;
            display: flex;
            justify-content: space-between;
            margin-top: 30px;
            padding: 0 20px;
        }

        .link-item {
            color: #4db6ac;
            font-weight: 600;
            font-size: 0.95rem;
        }
           
           
        .right-panel {
            flex: 1;
            padding: 40px;
            display: flex;
            flex-direction: column;
            align-items: center;
            border-left: 1px solid #f0f0f0;
        }

        .logo-area {
            text-align: center;
            margin-bottom: 30px;
        
        
        }

        .vida-logo {
            width: 100%;
            max-width: 200px;
            height: auto;
            display: block;
            margin: 0 auto 5px;
            object-fit: contain;
        }

        .auth-form {
            width: 100%;
            display: flex;
            flex-direction: column;
        }

        
        .input-group {
            position: relative;
            margin-bottom: 20px;
        }

        .input-group input {
            width: 100%;
            padding: 10px 10px 10px 35px;
            border: none;
            border-bottom: 1px solid #ccc;
            font-size: 1rem;
            outline: none;
            transition: border-bottom-color 0.3s;
            font-family: 'Poppins', sans-serif;
        }

        .input-group input:focus {
            border-bottom-color: #4db6ac;
        }

    
        .input-group i {
            position: absolute;
            left: 8px;
            top: 50%;
            transform: translateY(-50%);
            color: #999;
            font-size: 1.1rem;
            font-style: normal; 
        }

        
        .icon-user-fallback::before {
            content: '👤';
        }

        .icon-lock-fallback::before {
            content: '🔒';
        }


        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            font-size: 1rem;
            cursor: pointer;
            transition: background-color 0.3s, opacity 0.3s;
            font-weight: 600;
        }

        .btn-sign-in {
            background-color: #4db6ac;
            color: white;
        }

        .btn-sign-in:hover {
            background-color: #388e83;
        }

        .btn-full-width {
            width: 100%;
            margin-top: 20px; 
        }

        
        .form-message {
            text-align: center;
            margin-top: 15px;
            font-size: 0.85rem;
            font-weight: 500;
            min-height: 20px; 
        }

        .form-message-error {
            color: #e53935;
        }

        .form-message-success {
            color: #4db6ac;
        }

        .back-to-home-link:hover {
            color: #388e83;
        }

        @media (max-width: 850px) {
            .card {
                flex-direction: column;
                max-width: 450px;
            }

            .left-panel {
                min-height: auto;
                padding-bottom: 20px;
                border-bottom: 1px solid #f0f0f0;
            }

            .right-panel {
                border-left: none;
                padding-top: 20px;
            }

            .footer-links {
                display: none;
            }

            .welcome-text {
                text-align: center;
                align-self: center;
                font-size: 1.5rem;
            }
        }
    </style>
</head>
<body>

    <div class="page-background">
        <div class="container">
            <div class="card">
                
                <div class="left-panel">
                    <h2 class="welcome-text">Welcome to Medicareplus Admin Portal</h2>
                    <div class="illustration-placeholder">
                        <img src="images/Adminlogo.jpg" alt="Medical team illustration" id="illustration-img">
                    </div>
                    <div class="footer-links">
                        <span class="link-item">Trust</span>
                        <span class="link-item">Quality</span>
                        <span class="link-item">Timeliness</span>
                    </div>
                </div>

                <div class="right-panel">
                    <div class="logo-area">
                        <img src="images/medicareLogo.png" alt="Medicare Plus Logo" class="vida-logo">
                    </div>

                    <form id="admin-login-form" class="auth-form" method="POST">
                        <div class="input-group">
                            <i class="icon-user-fallback"></i>
                            <input type="text" id="username" name="username" placeholder="Username" required>
                        </div>
                        <div class="input-group">
                            <i class="icon-lock-fallback"></i>
                            <input type="password" id="password" name="password" placeholder="Password" required>
                        </div>
                        
                        <button type="submit" class="btn btn-sign-in btn-full-width">Sign In</button>
                        
                        <p id="form-message" class="form-message"></p>
                    </form>

                    
                </div>

            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const loginForm = document.getElementById('admin-login-form');
            const formMessage = document.getElementById('form-message');

            // --- Admin Login Form Submission ---
            loginForm.addEventListener('submit', async (e) => {
                e.preventDefault(); 
                
                // Clear previous messages
                formMessage.textContent = 'Logging in...';
                formMessage.className = 'form-message';
                
                const formData = new FormData(loginForm);

                try {
                    // Points to your admin backend
                    const response = await fetch('admin_login_backend.php', {
                        method: 'POST',
                        body: formData
                    });

                    // Check if the response is valid JSON
                    const data = await response.json(); 

                    if (data.status === 'success') {
                        formMessage.textContent = data.message;
                        formMessage.className = 'form-message form-message-success';

                        // Redirect to admin dashboard after 1.5 seconds
                        setTimeout(() => {
                            window.location.href = 'admin_dashboard.php';
                        }, 1500);

                    } else {
                        formMessage.textContent = data.message;
                        formMessage.className = 'form-message form-message-error';
                    }

                } catch (error) {
                    console.error('Error:', error);
                    formMessage.textContent = 'A connection error occurred. Please try again.';
                    formMessage.className = 'form-message form-message-error';
                }
            });
        });
    </script>
</body>
</html>