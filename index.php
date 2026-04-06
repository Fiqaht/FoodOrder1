<?php
require_once 'includes/auth.php';
startSecureSession();
header("Location: " . (isset($_SESSION['username']) ? 'menu.php' : 'login.php'));
exit();
?>
