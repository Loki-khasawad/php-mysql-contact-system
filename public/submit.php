
<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include("../config/db.php");

$stmt = $conn->prepare(
  "INSERT INTO contacts (name, email, message) VALUES (?, ?, ?)"

include("../config/mail.php");
sendMail($name, $email, $message);



);

$stmt->bind_param("sss", $name, $email, $message);

$name = $_POST['name'];
$email = $_POST['email'];
$message = $_POST['message'];

$stmt->execute();

$stmt->close();
$conn->close();

// Redirect after POST (IMPORTANT)
header("Location: success.php");
exit();
?>





