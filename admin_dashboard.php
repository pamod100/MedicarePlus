<?php
session_start();

// Check if admin is logged in
if (!isset($_SESSION['admin_loggedin']) || $_SESSION['admin_loggedin'] !== true) {
    header("Location: admin_login.php"); // Send to login page if not logged in
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
      <link rel="icon" href="images/logo.png" type="image/png">
    <link rel="stylesheet" href="style.css"> <style>
        body { background: #fdffffff; font-family: Arial, sans-serif; } /* Added font-family */
         .dashboard-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 40px;
            background: #ffffffff;
            border-bottom: 2px solid #9b9b9bff;
        }
        .admin-container { max-width: 700px; margin: 40px auto; background: #bebdbdff; padding: 30px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        .admin-header { display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #eee; padding-bottom: 15px; }
        .admin-header h1 { margin: 0; color: #333; }
        .logout-btn { background: #d32f2f; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px; font-weight: 500; }
        
        .admin-nav { margin-top: 30px; }
        .nav-card { 
            background: #f9f9f9; 
            border: 1px solid #e0e0e0; 
            padding: 25px; 
            border-radius: 8px; 
            text-align: center; 
            text-decoration: none; 
            color: #333; 
            transition: all 0.3s; 
            display: block;
            margin-bottom: 20px;
            border-left: 5px solid #0d47a1; /* <-- ADDED for spacing */
        }
        .nav-card:last-child {
            margin-bottom: 0; /* <-- ADDED to remove margin from last card */
        }
        .nav-card:hover { box-shadow: 0 4px 10px rgba(0,0,0,0.1); transform: translateY(-5px); }
        .nav-card h2 { margin-top: 0; color: #0d47a1; }
    </style>
</head>
<body>
    <header class="dashboard-header">
        <div class="logo-area">
            <img src="images/medicareLogo.png" alt="Logo" style="height: 50px;">
        </div>
          <p style="margin-top: 20px; margin-left: 1000px;  font-size: 2.1rem;">Welcome, <strong><?php echo htmlspecialchars($_SESSION['admin_username']); ?></strong>!</p>
         <a href="admin_login.php" class="logout-btn">Logout</a>
        </header>

    <div class="admin-container">
        <div class="admin-header">
            <h1>Admin Dashboard</h1>
        </div>
        
       
        
        <div class="admin-nav">
            <a href="admin_view_payments.php" class="nav-card">
                <h2>View Payments</h2>
                <p>View all patient payment records.</p>
            </a>
            
            <a href="admin_view_patients.php" class="nav-card">
                <h2>View Patients</h2>
                <p>View all registered patient details.</p>
            </a>

            <a href="admin_manage_doctors.php" class="nav-card">
                <h2>Manage Doctors</h2>
                <p>Add new doctors, remove doctors, and view profiles.</p>
            </a>

           <a href="admin_add_admin.php" class="nav-card">
                <h2>Add New Admin</h2>
                <p>Register a new system administrator.</p>
            </a>


            </div>
    </div>
    <?php include 'footer.php'; ?>
</body>
</html>