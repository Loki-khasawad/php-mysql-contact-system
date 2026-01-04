<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

include("../config/db.php");

$id = $_POST['id'];
$name = $_POST['name'];
$email = $_POST['email'];
$message = $_POST['message'];

$stmt = $conn->prepare(
  "UPDATE contacts SET name = ?, email = ?, message = ? WHERE id = ?"
);

$stmt->bind_param("sssi", $name, $email, $message, $id);
$stmt->execute();

$stmt->close();
$conn->close();

header("Location: admin.php");
exit();
