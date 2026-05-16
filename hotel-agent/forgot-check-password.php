<?php
session_start();
include "../db.php";

if(!isset($_SESSION['agent_reset_email'])) {
    exit;
}

$email = $_SESSION['agent_reset_email'];

if(isset($_POST['password'])) {

    $newPassword = $_POST['password'];

    $stmt = $conn->prepare("SELECT password FROM agentlogin WHERE agentemail=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    if($row) {

        $oldPassword = $row['password'];
        $isSame = false;

        // MD5 check
        if(strlen($oldPassword) == 32) {
            if(md5($newPassword) === $oldPassword) {
                $isSame = true;
            }
        } 
        // future safe (if upgraded)
        else {
            if(password_verify($newPassword, $oldPassword)) {
                $isSame = true;
            }
        }

        echo $isSame ? "exists" : "ok";
    }
}
?>