<?php
session_start();

$conn = ftp_connect("ftp", 21);
ftp_login($conn, $_SESSION['user'], $_SESSION['pass']);

$file = $_GET['file'];
$temp = tempnam(sys_get_temp_dir(), 'ftp');

ftp_get($conn, $temp, $file, FTP_BINARY);

header('Content-Type: application/octet-stream');
header("Content-Disposition: attachment; filename=$file");
readfile($temp);
unlink($temp);
?>