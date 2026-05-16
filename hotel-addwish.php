<?php
session_start();
include "db.php";

// Check if the user is logged in
if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];

    // Retrieve user details from the database
    $sql = "SELECT * FROM register WHERE userid = '$user_id'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $email = $row['email'];
    }
} else {
    // User is not logged in
    $response = array("message" => "You must be logged in to add to the wishlist.");
    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
}

// Check if the hotel details are received via POST
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Read the incoming JSON data
    $json = file_get_contents('php://input');
    $data = json_decode($json, true);

    // Initialize variables
    $hotelId = isset($data["hotelId"]) ? $data["hotelId"] : '';
    $hotelname = isset($data["hotelname"]) ? $data["hotelname"] : '';
    $city = isset($data["city"]) ? $data["city"] : '';
    $state = isset($data["state"]) ? $data["state"] : '';
    $baseprice = isset($data["baseprice"]) ? $data["baseprice"] : '';
    $discountedprice = isset($data["discountedPrice"]) ? $data["discountedPrice"] : '';
    $hotelImages = isset($data["hotelImages"]) ? $data["hotelImages"] : '';

    // Check if the hotel is already in the wishlist
    $existing_sql = "SELECT hotelid FROM wishlistdata WHERE email = ? AND hotelid = ?";
    $existing_stmt = $conn->prepare($existing_sql);
    $existing_stmt->bind_param("ss", $email, $hotelId);
    $existing_stmt->execute();
    $existing_result = $existing_stmt->get_result();

    if ($existing_result->num_rows > 0) {
        $response = array("message" => "This hotel is already in your wishlist.");
    } else {
        // Insert the hotel details into the wishlist table
        $insert_sql = "INSERT INTO wishlistdata (email, image, hotelid, hotelname, city, state, baseprice, discountedprice) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $insert_stmt = $conn->prepare($insert_sql);
        if ($insert_stmt) {
            $insert_stmt->bind_param("ssssssdd", $email, $hotelImages, $hotelId, $hotelname, $city, $state, $baseprice, $discountedprice);

            if ($insert_stmt->execute()) {
                $response = array("message" => "Hotel added to wishlist successfully!");
            } else {
                $response = array("message" => "An error occurred. Please try again.");
            }
            $insert_stmt->close();
        } else {
            $response = array("message" => "SQL Error: " . mysqli_error($conn));
        }
    }
    $existing_stmt->close();

    $conn->close();

    // Send JSON response
    header('Content-Type: application/json');
    echo json_encode($response);
} else {
    $response = array("message" => "Invalid request method.");
    header('Content-Type: application/json');
    echo json_encode($response);
}
?>
