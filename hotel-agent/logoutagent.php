
 <?php
    session_start();
    if (isset($_SESSION['agentemail'])) {
        
        unset($_SESSION['agentemail']);
       
    }
    header('Location:../agentssignin');
    exit;
    ?>
