<?php
include('../db.php');

// Get the JSON input
$data = json_decode(file_get_contents('php://input'), true);

// Extract the data
$bookingId = $data['bookingid'];
$status = $data['status'];
$refundStatus = $data['refundStatus'];
$cancellationStatus = $data['cancellationstatus'];
$cancellationDate = $data['cancellationdate'];

// Update the database
$sql = "UPDATE bookings 
        SET status = ?, refundStatus = ?, cancellationstatus = ?, cancellationdate = ?
        WHERE bookingid = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ssisi", $status, $refundStatus, $cancellationStatus, $cancellationDate, $bookingId);

$response = array();
if ($stmt->execute()) {
    $response['success'] = true;
} else {
    $response['success'] = false;
    $response['error'] = $stmt->error;
}

// Close the statement and connection
$stmt->close();
$conn->close();

// Send the response back to the client
header('Content-Type: application/json');
echo json_encode($response);
?>
