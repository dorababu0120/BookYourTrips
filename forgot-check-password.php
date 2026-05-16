<?php
session_start();
include "db.php";

$email = $_SESSION['reset_email'];

if(isset($_POST['password']))
{
    $newPassword = $_POST['password'];

    $result = mysqli_query($conn, "SELECT password FROM register WHERE email='$email'");
    $row = mysqli_fetch_assoc($result);
    $oldHashedPassword = $row['password'];

    if(password_verify($newPassword, $oldHashedPassword)) {
        echo "exists";
    } else {
        echo "ok";
    }
}
?>