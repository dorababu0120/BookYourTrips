<?php
session_start();
include('../db.php');

if (!isset($_SESSION['agent_id'])) {
    echo "Not logged in.";
    exit;
}

$driverId = $_SESSION['agent_id'];
$sql = "SELECT Password FROM driver WHERE id='$driverId'";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);
$storedPassword = $row['Password'];

if (isset($_POST['changePassword'])) {
    $oldPassword = $_POST['currentpswd'];
    $newPassword = $_POST['newpassword'];
    $newConfirmPassword = $_POST['conpassword'];

    if (md5($oldPassword) === $storedPassword) {
        if ($newPassword === $newConfirmPassword) {
            $hashedPassword = md5($newPassword);
            $sqlUpdate = "UPDATE driver SET Password='$hashedPassword' WHERE id='$driverId'";

            if (mysqli_query($conn, $sqlUpdate)) {
                unset($_SESSION['agent_id']);
                echo "Password updated successfully!";
            } else {
                echo "Password change failed.";
            }
        } else {
            echo "New password and confirm password do not match.";
        }
    } else {
        echo "Incorrect current password.";
    }
}
exit();
?>
