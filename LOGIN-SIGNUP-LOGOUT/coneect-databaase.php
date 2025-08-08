
<?php
$servername='localhost';
$username='root';
$pass='';
$database='login_register';
$conn=mysqli_connect ($servername,$username,$pass,$database);
if (!$conn) {
  echo"database is not connected";
}
?>