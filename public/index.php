<h3 class="mb-3">📩 Contact Messages</h3>

<div class="table-responsive">
<table class="table table-bordered table-striped table-hover">
  <thead class="table-dark">
    <tr>
      <th>ID</th>
      <th>Name</th>
      <th>Email</th>
      <th>Message</th>
      <th>Action</th>
    </tr>
  </thead>
  <tbody>

<?php while ($row = $result->fetch_assoc()) { ?>
  <tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['name']; ?></td>
    <td><?php echo $row['email']; ?></td>
    <td><?php echo $row['message']; ?></td>
    <td>
      <a href="delete.php?id=<?php echo $row['id']; ?>"
         class="btn btn-danger btn-sm"
         onclick="return confirm('Delete this message?');">
         Delete
      </a>
    </td>
  </tr>
<?php } ?>

  </tbody>
</table>
</div>

<a href="logout.php" class="btn btn-secondary">Logout</a>
