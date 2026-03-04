<?php
session_start();

$conn = ftp_connect("ftp", 21);

if (!$conn) {
    die("Cannot connect to FTP server");
}

$username = $_POST['username'];
$password = $_POST['password'];

if (@ftp_login($conn, $username, $password)) {
    $_SESSION['user'] = $username;
    $_SESSION['pass'] = $password;
    header("Location: dashboard.php");
    exit();
} else {
    echo "Login Failed";
}
?>