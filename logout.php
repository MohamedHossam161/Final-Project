<?php
require_once 'includes/header.php';


session_destroy();
$_SESSION['success'] = 'You have been logged out successfully';
echo '<script>window.location.href = "login.php";</script>';
exit;
?>