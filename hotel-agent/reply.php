<?php
// Assuming you have already connected to your database
include('../db.php');

// Check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Check if all required fields are filled
    if (isset($_POST['review_id']) && isset($_POST['reply'])) {
        $review_id = $_POST['review_id'];
        $reply = $_POST['reply'];

        // Prepare and execute the SQL statement to update the review with the reply
        $stmt = $conn->prepare("UPDATE review_table SET replay = ? WHERE review_id = ?");
        $stmt->bind_param("si", $reply, $review_id);

        if ($stmt->execute()) {
            // Reply submitted successfully
            echo '<script>alert("Reply submitted successfully.");</script>';
            echo '<script>window.location.replace("agent-reviews");</script>';
            exit();
        } else {
            // Database execute failed
            echo '<script>alert("Failed to submit reply.");</script>';
            echo '<script>window.location.replace("agent-reviews");</script>';
            exit();
        }
    } else {
        // Missing data
        echo '<script>alert("Please fill in all required fields.");</script>';
        echo '<script>window.location.replace("agent-reviews");</script>';
        exit();
    }
} else {
    // Invalid request
    echo '<script>alert("Invalid request.");</script>';
    echo '<script>window.location.replace("agent-reviews");</script>';
    exit();
}
?>
