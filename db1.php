<?php
$host = 'localhost:3306';
$user = 'admin_bookyourtrips';
$pass = 'BSIT_Product#$7!@';
$dbname = 'bookyourtrips';
$conn = mysqli_connect($host, $user, $pass, $dbname);
if (!$conn) {
    die('Could not connect: ' . mysqli_connect_error());
}
?>
  
  
   