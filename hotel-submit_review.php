<?php
include "db.php";

$hotelId = isset($_GET['Bookedhotel']) ? $_GET['Bookedhotel'] : 'default_value';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Sanitize and validate inputs
    $hotelId = htmlspecialchars($_POST['hotelId']);
    $hotelname = htmlspecialchars($_POST['hotelname']);
    $roomname = htmlspecialchars($_POST['roomname']);
    $userName = htmlspecialchars($_POST['user_name']);
    $userImage = htmlspecialchars($_POST['userimage']);
    $user_id = htmlspecialchars($_POST['userid']);
    $location = htmlspecialchars($_POST['location']);
    $agentid = htmlspecialchars($_POST['agentid']);
    $rating = intval($_POST['rating']);
    $userReview = htmlspecialchars($_POST['user_review']);
    $currentDateTime = date('Y-m-d H:i:s'); // Get current date and time


    // Handle file upload
    if (isset($_FILES['userimage']) && $_FILES['userimage']['error'] == 0) {
        $targetDir = "uploads/";
        $targetFile = $targetDir . basename($_FILES["userimage"]["name"]);
        move_uploaded_file($_FILES["userimage"]["tmp_name"], $targetFile);
        $userImage = $targetFile;
    }


    // Target directory for image uploads
    $targetDir = "assets/hotel-uploadReviews/";

    // Initialize array to store file paths for hotel images
    $hotelImgNames = array();

    // Loop through hotel images
    foreach ($_FILES['hotelimg']['tmp_name'] as $key => $tmp_name) {
        $hotelImg = basename($_FILES['hotelimg']['name'][$key]);
        $hotelImgPath = $targetDir . $hotelImg;
        if (move_uploaded_file($tmp_name, $hotelImgPath)) {
            $hotelImgNames[] = $hotelImg;
        } else {
            throw new Exception("Failed to upload hotel image: $hotelImg");
        }
    }

    // Comma-separated string of hotel image names
    $hotelImages = implode(", ", $hotelImgNames);



    // Insert data into database
    $stmt = $conn->prepare("INSERT INTO review_table (hotelId, hotelname, roomname, agentid, user_name, userimage, rating, userid, location, hotelimg,  user_review, datetime) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssssdsssss", $hotelId, $hotelname, $roomname, $agentid, $userName, $userImage, $rating, $user_id, $location,  $hotelImages,  $userReview, $currentDateTime);

    if ($stmt->execute()) {
        echo "<script>
                alert('Thank you for submitting your review and rating!');
                window.location.href = 'hotel-mybookings';
              </script>";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
}

$conn->close();
?>

