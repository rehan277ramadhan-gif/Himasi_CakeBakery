<?php
$password = 'admin123'; // ganti sesuai keinginan
$hash = password_hash($password, PASSWORD_DEFAULT);
echo $hash;
?>