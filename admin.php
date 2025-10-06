<?php
// Alternative dashboard access - admin.php
// This provides a direct route to the dashboard that bypasses Laravel routing issues

header('Location: dashboard.php');
exit;
?>
