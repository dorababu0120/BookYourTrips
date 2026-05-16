<?php

session_start();
include('../db.php');
$username = $_SESSION['adminemail'];
$result = mysqli_query($conn, "SELECT * FROM adminlogin WHERE adminemail = '$username'");
$userDetails = mysqli_fetch_assoc($result);
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
   
   
    $username = $_POST['username'];

    // Handle file upload
    $profile = $_FILES['profile'];
    $profileName = $profile['name'];
    $profileTmpName = $profile['tmp_name'];
    $profileError = $profile['error'];
    $profileSize = $profile['size'];

    if ($profileError === 0) {
        $profileExt = pathinfo($profileName, PATHINFO_EXTENSION);
        $profileNewName = uniqid('', true) . "." . $profileExt;
        $profileDestination = '../assets/images/Admin/' . $profileNewName;
        
       
        move_uploaded_file($profileTmpName, $profileDestination);
    } else {
       
        $profileNewName = $userDetails['profile'];
    }

    // Update the database
    $sql = "UPDATE adminlogin SET username = ?, profile = ? WHERE adminemail = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('sss', $username, $profileNewName, $userDetails['adminemail']);

    if ($stmt->execute()) {
        $_SESSION['toast'] = "Profile updated successfully!";
        $_SESSION['toast_type'] = "success";
    } else {
        $_SESSION['toast'] = "Error updating profile: " . $conn->error;
        $_SESSION['toast_type'] = "danger";
    }
    
    // Close the connection before redirecting
    $stmt->close();
    $conn->close();

    header("Location: admin-settings");
    exit();
}
?>
