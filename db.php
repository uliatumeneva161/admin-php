<?php
$conn = new mysqli('MySQL-8.0', 'root', '', 'podg');

if ($conn->connect_error) {
    die($conn->connect_error);
}
?>