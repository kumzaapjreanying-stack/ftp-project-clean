<?php
session_start();
?>

<h2>FTP Login</h2>
<form action="check_login.php" method="post">
    Username: <input type="text" name="username" required><br><br>
    Password: <input type="password" name="password" required><br><br>
    <button type="submit">Login</button>
</form>