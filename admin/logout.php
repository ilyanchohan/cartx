<?php
session_start();
session_destroy();
header('Location: /cartx/admin/login.php');
exit;
?>
