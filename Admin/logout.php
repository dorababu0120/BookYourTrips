<?php
    session_start();
    if (isset($_SESSION['adminemail'])) {
        unset($_SESSION['adminemail']);
    }
    header('Location:admin-sign-in');
    exit;
    ?>
