<?php
require('./db.php');
$def = 'ррр';
$login = 'ad';
$pass = password_hash('123', PASSWORD_DEFAULT);
$role = 'admin';

$stmt = $conn->prepare("INSERT INTO users (fio, login, pass, phone, email, role) VALUES (?,?,?,?,?,?)");
$stmt->bind_param('ssssss', $def, $login, $pass, $def, $def, $role);
$stmt->execute();
$stmt->close();
?>