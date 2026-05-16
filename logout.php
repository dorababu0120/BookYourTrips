<?php
session_start();
if (isset($_SESSION['user_id'] )) {
    unset($_SESSION['user_id']);
    unset($_SESSION['useremail']);
}
header('Location: index');
exit;
?>