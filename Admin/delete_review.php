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
        // Success message and redirect
        $_SESSION['toast'] = "Review deleted successfully.";
        $_SESSION['toast_type'] = "success";
        $stmt->close();
        $conn->close();
        header("Location: admin-reviews");
        exit();
    } else {
        // Error message
        $_SESSION['toast'] = "Error deleting review: " . $conn->error;
        $_SESSION['toast_type'] = "danger";
        $stmt->close();
        $conn->close();
        header("Location: admin-reviews");
        exit();
    }
} else {
    // Handle the case when review_id is not set or empty
    $_SESSION['toast'] = "Review ID is missing or empty.";
    $_SESSION['toast_type'] = "danger";
    $conn->close(); // Close before exit
    header("Location: admin-reviews");
    exit();
}
?>
