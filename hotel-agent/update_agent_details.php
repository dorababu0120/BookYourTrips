<?php
session_start();

// Include your database connection file
include('../db.php');

// Check if the user is logged in
if (!isset($_SESSION['agentemail'])) {
    header("Location: agent-sign-in");
    exit;
}

$email = $_SESSION['agentemail'];

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['username'])) {
    // Retrieve form data
    $username = $_POST['username'];
    $mobile = $_POST['mobile'];
    $location = $_POST['location'];
    $gender = $_POST['gender'];
    $licenseNumber = $_POST['license_number'];

    // Handle file upload for profile picture if file is uploaded
    $profileUploaded = false;
    $profileFileName = "";

    if (!empty($_FILES["profile"]["name"])) {
        $targetDirectory = "../assets/images/Agent/";
        $profileFileName = time() . "_" . basename($_FILES["profile"]["name"]); // Add timestamp to avoid collisions
        $targetFilePath = $targetDirectory . $profileFileName;
        $fileType = strtolower(pathinfo($targetFilePath, PATHINFO_EXTENSION));
        $allowedExtensions = array('jpg', 'jpeg', 'png');

        $check = getimagesize($_FILES["profile"]["tmp_name"]);
        if($check !== false && in_array($fileType, $allowedExtensions)) {
            if (move_uploaded_file($_FILES["profile"]["tmp_name"], $targetFilePath)) {
                $profileUploaded = true;
            } else {
                $_SESSION['update_error'] = "Profile photo not uploaded due to server error.";
                header("Location: agent-settings");
                exit;
            }
        } else {
            $_SESSION['update_error'] = "Invalid file type. Only JPG, JPEG, and PNG files are allowed.";
            header("Location: agent-settings");
            exit;
        }
    }

    // Build the query using prepared statements
    if ($profileUploaded) {
        $sql = "UPDATE agentlogin SET username=?, mobilenumber=?, Location=?, gender=?, license_number=?, profile=? WHERE agentemail=?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "sssssss", $username, $mobile, $location, $gender, $licenseNumber, $profileFileName, $email);
    } else {
        $sql = "UPDATE agentlogin SET username=?, mobilenumber=?, Location=?, gender=?, license_number=? WHERE agentemail=?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "ssssss", $username, $mobile, $location, $gender, $licenseNumber, $email);
    }

    // Execute the query
    if (mysqli_stmt_execute($stmt)) {
        $_SESSION['update_success'] = "Profile updated successfully!";
    } else {
        $_SESSION['update_error'] = "Error updating profile: " . mysqli_error($conn);
    }

    mysqli_stmt_close($stmt);
    $conn->close();

    header("Location: agent-settings");
    exit;
} else {
    header("Location: agent-settings");
    exit;
}
?>
