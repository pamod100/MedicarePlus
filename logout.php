<?php
session_start(); // Access the existing session
session_unset(); // Clear all session variables
session_destroy(); // Destroy the session

// Redirect back to the login page
header("Location: index.php");
exit;
?>