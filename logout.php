<?php
session_start();
session_unset();
session_destroy();

session_start();
$_SESSION['pesan'] = array('Kamu sudah logout.', 'info');
header('Location: index.php');
exit;
?>
