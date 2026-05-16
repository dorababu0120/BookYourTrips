 <?php
    session_start();
    if (isset($_SESSION['admin_id'])) {
        session_destroy();
    }
    header('Location: admin-sign-in');
    exit;
    ?>