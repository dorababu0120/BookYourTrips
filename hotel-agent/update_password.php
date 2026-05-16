<?php
session_start();
include('../db.php');

if (!isset($_SESSION['agentemail'])) {
    echo "Not logged in.";
    exit;
}

$email = $_SESSION['agentemail'];

$result = mysqli_query($conn, "SELECT password FROM agentlogin WHERE agentemail='$email'");
$userDetails = mysqli_fetch_assoc($result);

if (!$userDetails) {
    echo "User not found.";
    exit;
}

/* ---------- AJAX CURRENT PASSWORD CHECK ---------- */

if (isset($_POST['check_current'])) {
    $currentPassword = md5($_POST['currentPassword']);
    echo ($currentPassword === $userDetails['password']) ? "Correct" : "Incorrect";
    exit;
}

/* ---------- CHANGE PASSWORD ---------- */

if (isset($_POST['changePassword'])) {

    $currentPassword = trim($_POST['currentPassword']);
    $newPassword = trim($_POST['newPassword']);
    $confirmPassword = trim($_POST['confirmPassword']);

    if (md5($currentPassword) !== $userDetails['password']) {
        echo "Incorrect current password.";
        exit;
    }

    if ($newPassword === "" || $confirmPassword === "") {
        echo "New password and confirm password are required.";
        exit;
    }

    if ($newPassword !== $confirmPassword) {
        echo "New password and confirm password do not match.";
        exit;
    }

    if ($currentPassword === $newPassword) {
        echo "New password must be different from current password.";
        exit;
    }

    $hashedPassword = md5($newPassword);

    $updateSql = "UPDATE agentlogin SET password='$hashedPassword' WHERE agentemail='$email'";

    if ($conn->query($updateSql) === TRUE) {

        session_unset();
        session_destroy();

        echo "Password updated successfully!";
    } else {
        echo "Error updating password: " . $conn->error;
    }

    exit;
}

echo "Invalid request.";
exit;
?>