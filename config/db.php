<?php
$conn = new mysqli("localhost", "contactuser", "contact123", "contactdb");

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
?>
