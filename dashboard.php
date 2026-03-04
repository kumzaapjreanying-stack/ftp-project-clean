<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$conn = ftp_connect("ftp", 21);
ftp_login($conn, $_SESSION['user'], $_SESSION['pass']);

$files = ftp_nlist($conn, ".");
?>

<h2>Welcome <?php echo $_SESSION['user']; ?></h2>
<a href="logout.php">Logout</a>

<h3>Upload</h3>
<form action="upload.php" method="post" enctype="multipart/form-data">
    <input type="file" name="file">
    <button type="submit">Upload</button>
</form>

<h3>Files</h3>
<ul>
<?php
foreach ($files as $file) {
    echo "<li>$file 
    <a href='download.php?file=$file'>Download</a> 
    <a href='delete.php?file=$file'>Delete</a></li>";
}
?>
</ul>