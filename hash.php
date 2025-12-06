<?php
$password = 'password123'; // ganti dengan password yang ingin dibuat
$hash = password_hash($password, PASSWORD_DEFAULT);
echo $hash;
?>
