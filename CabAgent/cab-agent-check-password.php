<?php
session_start();
include "../db.php";

$email = $_SESSION['cab_agent_reset_email'];

if(isset($_POST['password']))
{
    $newPassword = $_POST['password'];

    $result = mysqli_query($conn, "SELECT password FROM driver WHERE Email='$email'");
    $row = mysqli_fetch_assoc($result);

    $oldPassword = $row['password'];

    if(md5($newPassword) == $oldPassword){
        echo "exists";
    } else {
        echo "ok";
    }
}
?>