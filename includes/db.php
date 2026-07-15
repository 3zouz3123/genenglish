    <?php
$host = 'localhost';
$dbname = 'aceenglish';
$username = 'root';
$password = '';

$conn = mysqli_connect($host, $username, $password, $dbname);

if (!$conn) {
    die("Connetion failed: " . mysqli_connect_error());
}
?>
