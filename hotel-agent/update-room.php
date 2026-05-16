<?php
include '../db.php';

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $roomno   = $_POST['roomno'] ?? '';
    $roomname = $_POST['roomname'] ?? '';
    $price    = $_POST['price'] ?? '';
    $discount = $_POST['discount'] ?? '';
    $amenities = $_POST['amenities'] ?? '';
    $services  = $_POST['services'] ?? '';

    // Basic validation
    if(empty($roomno) || empty($roomname)){
        die("Invalid data");
    }

    $sql = "UPDATE hoteldetails SET 
                roomname = ?,
                price = ?,
                discount = ?,
                amenities = ?,
                Services = ?   -- ✅ capital S
            WHERE roomno = ?";

    $stmt = $conn->prepare($sql);

    if(!$stmt){
        die("Prepare failed: " . $conn->error);
    }

    $stmt->bind_param(
        "sdssss",
        $roomname,
        $price,
        $discount,
        $amenities,
        $services,
        $roomno
    );

    if($stmt->execute()){
        header("Location: agent-listings.php");
        exit();
    } else {
        echo "Update failed: " . $stmt->error;
    }

    $stmt->close();
}

$conn->close();
?>