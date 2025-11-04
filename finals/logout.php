<?php
session_start();

// Destroy all session data
session_unset();
session_destroy();

// Show message and redirect to login
echo "<script>
  alert('Logout successful!');
  window.location.href = 'login.php';
</script>";
exit();
?>