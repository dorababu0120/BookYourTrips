<?php
session_start();
include '../db.php';
$data = json_decode(file_get_contents("php://input"), true);

$currentPassword = $data['currentPassword'];
$userId = $_SESSION['admin_id']; // adjust according to your session

$sql = "SELECT password FROM agents WHERE id='$userId'";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

// Assuming passwords are hashed with password_hash
if(password_verify($currentPassword, $row['password'])){
    echo json_encode(['valid' => true]);
} else {
    echo json_encode(['valid' => false]);
}
?>