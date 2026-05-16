<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION["useremail"])) {
    // User is not logged in, handle as needed
    die("User not logged in");
}

// Database connection
include "db.php";

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get the user email from the session
$email = $_SESSION["useremail"];

// Get the hotel ID sent via AJAX
$hotelId = $_POST['hotelId'];

// Remove hotel from wishlist in the database
$sql = "DELETE FROM wishlistdata WHERE email = ? AND hotelId = ?";
$stmt = $conn->prepare($sql);

// Bind parameters
$stmt->bind_param("ss", $email, $hotelId);

// Execute statement
if ($stmt->execute()) {
    // Successful deletion
    echo "Hotel removed from wishlist successfully.";
} else {
    // Error occurred
    echo "Error: " . $conn->error;
}

// Close statement
$stmt->close();

// Close connection
$conn->close();
?>
