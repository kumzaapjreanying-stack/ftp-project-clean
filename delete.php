<?php
session_start();

$conn = ftp_connect("ftp", 21);
ftp_login($conn, $_SESSION['user'], $_SESSION['pass']);

ftp_delete($conn, $_GET['file']);

header("Location: dashboard.php");
?>