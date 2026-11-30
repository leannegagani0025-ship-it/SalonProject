<?php
if(session_status()!==PHP_SESSION_ACTIVE)session_start();
unset($_SESSION['sp_admin']);
session_regenerate_id(true);
header('Location: login.php');
exit;
?>