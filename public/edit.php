<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

include("../config/db.php");

if (!isset($_GET['id'])) {
    header("Location: admin.php");
    exit();
}

$id = $_GET['id'];

$stmt = $conn->prepare("SELECT * FROM contacts WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();

$stmt->close();
?>

<?php include("../includes/header.php"); ?>

<h3>Edit Message</h3>

<form method="post" action="update.php">
  <input type="hidden" name="id" value="<?php echo $data['id']; ?>">

  <div class="mb-3">
    <label class="form-label">Name</label>
    <input type="text" name="name" class="form-control"
           value="<?php echo htmlspecialchars($data['name']); ?>" required>
  </div>

  <div class="mb-3">
    <label class="form-label">Email</label>
    <input type="email" name="email" class="form-control"
           value="<?php echo htmlspecialchars($data['email']); ?>" required>
  </div>

  <div class="mb-3">
    <label class="form-label">Message</label>
    <textarea name="message" class="form-control" rows="4" required><?php
      echo htmlspecialchars($data['message']);
    ?></textarea>
  </div>

  <button class="btn btn-primary">Update</button>
  <a href="admin.php" class="btn btn-secondary">Cancel</a>
</form>

<?php
include("../includes/footer.php");
$conn->close();
?>
