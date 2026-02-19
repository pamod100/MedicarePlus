<?php
$password_to_hash = 'medicare#@123doctor@'; 
$hashed_password = password_hash($password_to_hash, PASSWORD_DEFAULT);

echo "Your hashed password is:<br><br>";
echo $hashed_password;
?>