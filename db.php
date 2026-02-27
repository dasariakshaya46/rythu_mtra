<?php
$conn = new mysqli("localhost", "root", "", "rythu_mitra");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>