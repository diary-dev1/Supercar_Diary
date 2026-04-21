<?php
session_name('supercar_admin');
session_start();
session_destroy();
header('Location: login.php');
exit;
?>
