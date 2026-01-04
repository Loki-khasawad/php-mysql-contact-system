<td>
  <a href="edit.php?id=<?php echo $row['id']; ?>"
     class="btn btn-warning btn-sm">Edit</a>

  <a href="delete.php?id=<?php echo $row['id']; ?>"
     class="btn btn-danger btn-sm"
     onclick="return confirm('Delete this message?');">
     Delete
  </a>
</td>
