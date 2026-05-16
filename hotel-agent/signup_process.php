<?php
// Include your database connection file
include('../db.php');

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['signup'])) {
    // Retrieve form data
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirm_password'];
    $rememberMe = isset($_POST['remember_me']) ? 1 : 0;

    // Validate input fields
    if (empty($email) || empty($password) || empty($confirmPassword)) {
        echo "<script>alert('All fields are required.'); window.location.href = 'signup';</script>";
        exit;
    }

    if ($password !== $confirmPassword) {
        echo "<script>alert('Password and confirm password do not match.'); window.location.href = 'signup';</script>";
        exit;
    }

    // Insert data into agentlogin table
    $sql = "INSERT INTO agentlogin (email, password) VALUES ('$email', '$password')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Account created successfully.'); window.location.href = 'agent-sign-up';</script>";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    // Close database connection
    $conn->close();
}
?>
