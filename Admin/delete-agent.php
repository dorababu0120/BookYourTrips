<?php
include "../db.php";

if (isset($_GET['agentid'])) {

    $agentid = (int)$_GET['agentid']; // prevent SQL injection

    // Delete from register table
    $deleteRegister = "DELETE FROM register WHERE userid = $agentid";
    $resultRegister = mysqli_query($conn, $deleteRegister);

    // Delete from agentlogin
    $deleteAgentLogin = "DELETE FROM agentlogin WHERE agentid = $agentid";
    $resultAgentLogin = mysqli_query($conn, $deleteAgentLogin);

    // Delete from hoteldetails
    $deleteHotelDetails = "DELETE FROM hoteldetails WHERE agentid = $agentid";
    $resultHotelDetails = mysqli_query($conn, $deleteHotelDetails);

    // Delete from hotelnew
    $deleteHotelNew = "DELETE FROM hotelnew WHERE agentid = $agentid";
    $resultHotelNew = mysqli_query($conn, $deleteHotelNew);

    if ($resultRegister && $resultAgentLogin && $resultHotelDetails && $resultHotelNew) {

        echo "<script>
        alert('Agent and related details deleted successfully.');
        window.location.href='admin-agent-list';
        </script>";

    } else {

        echo "<script>
        alert('Error deleting agent details: " . mysqli_error($conn) . "');
        window.location.href='admin-agent-list';
        </script>";

    }

    mysqli_close($conn);

} else {

    echo "<script>
    alert('Invalid request.');
    window.location.href='admin-agent-list';
    </script>";

}
?>