<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['adminemail'])) {
    header("Location: admin-sign-in");
    exit();
}
?>
