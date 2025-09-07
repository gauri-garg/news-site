<?php
include "config.php";

// Check user role (redirect if needed)
if ($_SESSION["user_role"] == '0') {
  header("Location: {$hostname}/admin/post.php");
  exit;
}
$userid = $_GET['id'];

// Add JavaScript confirmation
echo "
<script>
  var confirmDelete = confirm('Are you sure you want to delete this user?');
  if (confirmDelete) {
    window.location.href = 'delete-user.php?id={$userid}';
  } else {
    window.location.href = '{$hostname}/admin/users.php';
  }
</script>
";
?>
