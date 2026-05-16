 <?php
    session_start();
    if (isset($_SESSION['agent_id'])) {
        session_destroy();
    }
    header('Location: ../agentssignin');
    exit;
    ?>