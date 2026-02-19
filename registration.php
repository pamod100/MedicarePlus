<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Medicare Plus Patient Portal</title>
     <link rel="icon" href="images/logo.png" type="image/png">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        /* General Reset and Fonts */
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

        /* Background Pattern */
        .page-background {
            width: 100%;
            min-height: 100vh;
            padding: 40px 20px;
            background: linear-gradient(135deg, #f0f7fb 0%, #e6f0f5 100%);
            position: relative;
        }

        /* Main Container and Card Styling */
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

        /* --- Left Panel (Illustration and Welcome) --- */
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
            background-color: #e8f5e9;
            border-radius: 15px;
            position: relative;
            display: flex;
            justify-content: center;
            align-items: center;
            border: 1px solid #c5e1a5;
        }

        #illustration-img {
            width: 90%;
            height: 90%;
            object-fit: contain;
        }

        .illustration-note {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            color: #4db6ac;
            font-style: italic;
            font-size: 0.9rem;
            text-align: center;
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


        /* --- Right Panel (Forms and Login) --- */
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

        /* Styling for your actual logo image */
        .vida-logo {
            width: 400px;
            height: auto;
            max-height: 120px;
          

            display: block;
            margin: 0 auto 5px;
            object-fit: contain;
        }

        .logo-tagline {
            font-size: 0.6rem;
            color: #666;
            font-weight: 700;
            letter-spacing: 2px;
        }

        /* Form Styles */
        .auth-form {
            width: 100%;
            display: flex;
            flex-direction: column;
        }

        .hidden-form {
            display: none;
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
        }

        .input-group input:focus {
            border-bottom-color: #4db6ac;
        }

        /* --- ICON STYLING & POSITIONING --- */
        .input-group i {
            position: absolute;
            left: 8px;
            top: 50%;
            transform: translateY(-50%);
            color: #999;
            font-size: 1.1rem;
            /* Base size */
        }

        /* Smaller icons as requested */
        .input-group .smol-icon {
            font-size: 0.9rem;
        }

        /* Fallback/Placeholder Icons if icon library isn't linked */
        /* Login Icons */
        .icon-user-fallback::before {
            content: '👤';
        }

        .icon-lock-fallback::before {
            content: '🔒';
        }

        /* Registration Icons */
        .icon-heart-fallback::before {
            content: '❤️';
        }

        .icon-phone-fallback::before {
            content: '📞';
        }

        /* Button Group */
        .button-group {
            display: flex;
            gap: 10px;
            margin-top: 10px;
        }

        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            font-size: 1rem;
            cursor: pointer;
            transition: background-color 0.3s, opacity 0.3s;
            font-weight: 600;
            flex: 1;
        }

        .btn-sign-in {
            background-color: #4db6ac;
            color: white;
        }

        .btn-sign-in:hover {
            background-color: #388e83;
        }

        .btn-join-us {
            background-color: #0d47a1;
            color: white;
        }

        .btn-join-us:hover {
            background-color: #0b3a8a;
        }
        

        /* Form Message */
        .form-message-error {
            color: #e53935;
            font-size: 0.85rem;
            text-align: center;
            margin-top: 15px;
        }

        .form-message-success {
            color: #4db6ac;
            font-size: 0.85rem;
            text-align: center;
            margin-top: 15px;
        }

        .form-control-select {
            width: 100%;
            padding: 10px 10px 10px 35px;
            border: none;
            border-bottom: 1px solid #ccc;
            font-size: 1rem;
            outline: none;
            background-color: white;
            font-family: 'Poppins', sans-serif;
            color: #555;
            appearance: none;
            /* Removes default dropdown arrow */
            position: relative;
            z-index: 1;
        }

        /* --- Media Queries for Responsiveness --- */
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

        @media (max-width: 400px) {
            .button-group {
                flex-direction: column;
            }

            .page-background {
                padding: 20px 10px;
            }
        }
    </style>
</head>

<body>
    <div class="page-background">
        <div class="container">
            <div class="card">
                <div class="left-panel">
                    <h2 class="welcome-text">Welcome to Medicareplus Patient Portal</h2>
                    <div class="illustration-placeholder">
                        <img src="images/img-08.jpg" alt="Medical team illustration" id="illustration-img">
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
                        
                    

                    <form id="login-form" class="auth-form active-form" method="POST">

                        <form id="login-form" class="auth-form active-form" method="POST">
                            <div class="input-group">
                                <i class="icon-user-fallback"></i>
                                <input type="text" id="login-mobile" name="login_mobile"
                                    placeholder="Registered Mobile Number" required>
                            </div>
                            <div class="input-group">
                                <i class="icon-lock-fallback"></i>
                                <input type="password" id="login-password" name="login_password" placeholder="Password"
                                    required>
                            </div>
                            <br>
                            <br>
                            <br>
                            <div class="button-group">
                                <button type="submit" class="btn btn-sign-in">Sign In</button>
                                <button type="button" class="btn btn-join-us" id="switch-to-register">Join Us</button>
                                <br>
                                <br>
                                <a class="btn Logo-Out" href="Logout.php">Log Out</a>
                            </div>
                        </form>
                        
                        
                       

                        <form id="register-form" class="auth-form hidden-form" method="POST">
                            
                            <div class="input-group">
                                <i class="icon-user-fallback"></i>
                                <input type="text" id="reg-name" name="reg_name" placeholder="Full Name" required>
                            </div>
                            <div class="input-group">
                                <i class="fi fi-tr-hands-heart smol-icon icon-heart-fallback"></i>
                                <input type="text" onfocus="(this.type='date')" onblur="(this.type='text')" id="reg-dob"
                                    name="reg_dob" placeholder="Date of Birth">
                            </div>
                            <div class="input-group">
                                <i class="fi fi-tr-hands-heart smol-icon icon-heart-fallback"></i>
                                <select id="reg-gender" name="reg_gender" class="form-control-select">
                                    <option value="">-- Select Gender --</option>
                                    <option value="Male">Male</option>
                                    <option value="Female">Female</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>
                            <div class="input-group">
                                <i class="fi fi-tr-hands-heart smol-icon icon-phone-fallback"></i>
                                <input type="text" id="reg-mobile" name="reg_mobile" placeholder="Mobile Number"
                                    required>
                            </div>
                            <div class="input-group">
                                <i class="icon-lock-fallback"></i>
                                <input type="password" id="reg-password" name="reg_password"
                                    placeholder="Create Password" required>
                            </div>
                            <div class="input-group">
                               <i class="icon-lock-fallback"></i>
                                <input type="password" id="reg-confirm-password" name="reg_confirm_password"
                                    placeholder="Confirm Password" required>
                            </div>

                            <div class="button-group">
                                <button type="submit" class="btn btn-sign-in">Register</button>
                                <button type="button" class="btn btn-join-us" id="switch-to-login">Back to
                                    Login</button>
                            </div>
                        </form>

                        <p id="form-message" class="form-message-error"></p>

                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const loginForm = document.getElementById('login-form');
            const registerForm = document.getElementById('register-form');
            const switchToRegisterBtn = document.getElementById('switch-to-register');
            const switchToLoginBtn = document.getElementById('switch-to-login');
            const formMessage = document.getElementById('form-message');

            // --- Form Switching Logic ---
            switchToRegisterBtn.addEventListener('click', () => {
                loginForm.classList.remove('active-form');
                loginForm.classList.add('hidden-form');
                registerForm.classList.remove('hidden-form');
                registerForm.classList.add('active-form');
                formMessage.textContent = '';
                formMessage.className = ''; // Clear message class
            });

            switchToLoginBtn.addEventListener('click', () => {
                registerForm.classList.remove('active-form');
                registerForm.classList.add('hidden-form');
                loginForm.classList.remove('hidden-form');
                loginForm.classList.add('active-form');
                formMessage.textContent = '';
                formMessage.className = ''; // Clear message class
            });


            // --- NEW: Login Form Submission with fetch() ---
            loginForm.addEventListener('submit', async (e) => {
                e.preventDefault(); // Stop default form submission

                // Get form data
                const formData = new FormData(loginForm);

                try {
                    const response = await fetch('login.php', {
                        method: 'POST',
                        body: formData
                    });

                    const data = await response.json(); // Get JSON response from PHP

                    if (data.status === 'success') {
                        formMessage.textContent = data.message;
                        formMessage.className = 'form-message-success';

                        // Redirect to a dashboard after a short delay
                        setTimeout(() => {
                            window.location.href = 'patient.php'; // Or any page you want
                        }, 1500);

                    } else {
                        formMessage.textContent = data.message;
                        formMessage.className = 'form-message-error';
                    }

                } catch (error) {
                    console.error('Error:', error);
                    formMessage.textContent = 'A connection error occurred.';
                    formMessage.className = 'form-message-error';
                }
            });

            // --- NEW: Registration Form Submission with fetch() ---
            registerForm.addEventListener('submit', async (e) => {
                e.preventDefault(); // Stop default form submission

                // Client-side validation
                const password = document.getElementById('reg-password').value;
                const confirmPassword = document.getElementById('reg-confirm-password').value;

                if (password !== confirmPassword) {
                    formMessage.textContent = 'Passwords do not match.';
                    formMessage.className = 'form-message-error';
                    return; // Stop here
                }

                // Get form data
                const formData = new FormData(registerForm);

                try {
                    const response = await fetch('register_backend.php', { // <-- THIS IS THE FIX
                        method: 'POST',
                        body: formData
                    });

                    const data = await response.json(); // Get JSON response from PHP

                    if (data.status === 'success') {
                        formMessage.textContent = data.message;
                        formMessage.className = 'form-message-success';
                        registerForm.reset();

                        // Switch back to login form after a delay
                        setTimeout(() => {
                            switchToLoginBtn.click();
                        }, 2000);

                    } else {
                        formMessage.textContent = data.message;
                        formMessage.className = 'form-message-error';
                    }

                } catch (error) {
                    console.error('Error:', error);
                    formMessage.textContent = 'A connection error occurred.';
                    formMessage.className = 'form-message-error';
                }
            });

        });
    </script>
</body>

</html>