<?php
// db_connect.php
// These are the default XAMPP settings
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "medicare"; // The database you created in Step 1

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>