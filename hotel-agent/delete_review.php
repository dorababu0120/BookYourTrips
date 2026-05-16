<?php
// Check if a session is already active
if (session_status() === PHP_SESSION_NONE) {
    // If not, start the session
    session_start();
}

// Assuming you have already connected to your database
include('../db.php');

// Check if review_id is set and not empty
if (isset($_POST['review_id']) && !empty($_POST['review_id'])) {
    // Sanitize the review_id
    $review_id = $_POST['review_id'];

    // Prepare and execute the DELETE statement
    $delete_sql = "DELETE FROM review_table WHERE review_id = ?";
    $stmt = $conn->prepare($delete_sql);
    $stmt->bind_param("i", $review_id);

    if ($stmt->execute()) {
        // Success message or redirect to a success page
        echo "Review deleted successfully.";
        // Redirect to the page where the user came from
        header("Location: {$_SERVER['HTTP_REFERER']}");
        exit();
    } else {
        // Error message
        echo "Error deleting review: " . $conn->error;
    }

    // Close the statement
    $stmt->close();
} else {
    // Handle the case when review_id is not set or empty
    echo "Review ID is missing or empty.";
}

// Close the database connection
$conn->close();
?>
