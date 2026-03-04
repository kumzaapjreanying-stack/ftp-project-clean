<?php
session_start();

$conn = ftp_connect("ftp", 21);
ftp_login($conn, $_SESSION['user'], $_SESSION['pass']);

$file = $_FILES['file']['tmp_name'];
$name = $_FILES['file']['name'];

ftp_put($conn, $name, $file, FTP_BINARY);

header("Location: dashboard.php");
?>