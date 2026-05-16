<?php
include('../db.php');

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get the data from the POST request
$data = json_decode(file_get_contents('php://input'), true);
$bookingid = $data['bookingid'];
$status = $data['status'];

// Update the status in the database
if ($status === 'Rejected') {
    $sql = "UPDATE bookings SET status='Agent Rejected', refundStatus='Agent Rejected', cancellationstatus='1', cancellationdate=CURDATE() WHERE bookingid=$bookingid";
} else {
    $sql = "UPDATE bookings SET status='$status' WHERE bookingid=$bookingid";
}

$response = array();
if ($conn->query($sql) === TRUE) {
    $response['success'] = true;
} else {
    $response['success'] = false;
    $response['error'] = $conn->error;
}

$conn->close();

echo json_encode($response);
?>
