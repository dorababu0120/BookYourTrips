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
            $_SESSION['toast'] = "Reply updated successfully.";
            $_SESSION['toast_type'] = "success";
            $stmt->close();
            $conn->close();
            header("Location: admin-reviews");
            exit();
        } else {
            // Database execute failed
            $_SESSION['toast'] = "Failed to submit reply.";
            $_SESSION['toast_type'] = "danger";
            $stmt->close();
            $conn->close();
            header("Location: admin-reviews");
            exit();
        }
    } else {
        // Missing data
        $_SESSION['toast'] = "Please fill in all required fields.";
        $_SESSION['toast_type'] = "danger";
        $conn->close();
        header("Location: admin-reviews");
        exit();
    }
} else {
    // Invalid request
    $_SESSION['toast'] = "Invalid request.";
    $_SESSION['toast_type'] = "danger";
    $conn->close();
    header("Location: admin-reviews");
    exit();
}
?>
