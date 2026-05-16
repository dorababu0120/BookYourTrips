<?php
session_start();
include "../db.php";

if(!isset($_SESSION['cab_agent_reset_email']) || !isset($_SESSION['otp_verified']))
{
header("Location: agent-forgot-password.php");
exit();
}

$email = $_SESSION['cab_agent_reset_email'];

// if(isset($_POST['update']))
// {

// $password = md5($_POST['password']);

// mysqli_query($conn,"UPDATE driver SET password='$password', otp=NULL WHERE Email='$email'");

// session_destroy();

// echo "<script>alert('Password Updated Successfully');window.location='../agentssignin';</script>";

// }
if(isset($_POST['update']))
{
    $newPassword = $_POST['password'];

    // get old password
    $result = mysqli_query($conn, "SELECT password FROM driver WHERE Email='$email'");
    $row = mysqli_fetch_assoc($result);
    $oldPassword = $row['password'];

    // check same password
    if(md5($newPassword) == $oldPassword){
        $_SESSION['toast'] = "Already existing password. Please use another one";
        $_SESSION['toast_type'] = "danger";
        header("Location: new-password.php");
        exit();
    }
    else{
        $hashedPassword = md5($newPassword);
        mysqli_query($conn,"UPDATE driver SET password='$hashedPassword', otp=NULL WHERE Email='$email'");
        
        // Don't destroy session yet, we need it for the toast
        // session_destroy(); 
        
        $_SESSION['toast'] = "Password Updated Successfully";
        $_SESSION['toast_type'] = "success";
        // unset sensitive session variables but keep the toast
        unset($_SESSION['cab_agent_reset_email']);
        unset($_SESSION['otp_verified']);
        
        header("Location: ../agentssignin.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Agent New Password | BookYourTrips</title>

<link rel="shortcut icon" href="../assets/images/image_bookyourtrips_logo.png">

<link rel="stylesheet" href="../assets/css/style.css">
<link rel="stylesheet" href="../assets/vendor/bootstrap-icons/bootstrap-icons.css">
<link rel="stylesheet" href="../assets/vendor/font-awesome/css/all.min.css">

</head>

<body>

<main>

<section class="vh-xxl-100">

<div class="container h-100 d-flex px-0 px-sm-4">

<div class="row justify-content-center align-items-center m-auto">

<div class="col-12">

<div class="bg-mode shadow rounded-3 overflow-hidden">

<div class="row g-0">

<!-- Left Image -->

<div class="col-lg-6 d-md-flex align-items-center order-2 order-lg-1">

<div class="p-3 p-lg-5">

<img src="../assets/images/element/forgot-pass.svg" alt="">

</div>

<div class="vr opacity-1 d-none d-lg-block"></div>

</div>

<!-- Right Form -->

<div class="col-lg-6 order-1">

<div class="p-4 p-sm-7">

<a href="../agentssignin">

<img class="mb-4 h-50px" src="../assets/images/image_bookyourtrips_logo.png">

</a>

<h1 class="mb-2 h3">Set New Password</h1>

<p>Enter your new password</p>

<form method="POST" onsubmit="return validatePassword()">

<div class="mb-3">

<label class="form-label">New Password</label>

<input type="password" name="password" class="form-control" placeholder="Enter new password">

</div>

<div class="mb-3">

<label class="form-label">Re-enter Password</label>

<input type="password" name="confirm_password" class="form-control" placeholder="Re-enter password">

</div>

<div class="d-grid">

<button type="submit" name="update" class="btn btn-primary">

Update Password

</button>

</div>

<div class="text-primary-hover text-body mt-3 text-center">

Copyrights ©2024 Bookyourtrips.com Build by
<a style="color:#CD2C22;" href="https://www.bsitsoftware.com/" target="_blank">
BSIT Software Services Pvt. Ltd.
</a>
All Rights Reserved.

</div>

</form>

</div>

</div>

</div>

</div>

</div>

</div>

</div>

</section>

</main>

<script src="../assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
<script src="../assets/js/functions.js"></script>

<script>

function validatePassword(){

var newPassword = document.getElementsByName("password")[0].value;
var confirmPassword = document.getElementsByName("confirm_password")[0].value;

var passwordRegex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*#?&]).{6,}$/;

    if(newPassword === ""){
        showToast("New password is required.", "danger");
        return false;
    }

    if(!passwordRegex.test(newPassword)){
        showToast("Password must contain: Minimum 6 characters, One uppercase letter, One lowercase letter, One number, One special character", "danger");
        return false;
    }

    /* Existing password check (Synchronous) */
    var xhr = new XMLHttpRequest();
    xhr.open("POST", "cab-agent-check-password.php", false);
    xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
    xhr.send("password=" + encodeURIComponent(newPassword));

    if (xhr.responseText.trim() == "exists") {
        showToast("Already existing password. Please use another one", "danger");
        return false;
    }

    if(confirmPassword === ""){
        showToast("Confirm password is required.", "danger");
        return false;
    }

    if(newPassword !== confirmPassword){
        showToast("Passwords do not match.", "danger");
        return false;
    }

return true;

}

</script>

    <div class="toast-container position-fixed top-0 start-50 translate-middle-x p-3">
        <div id="liveToast" class="toast align-items-center text-bg-danger border-0" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body" id="toastMessage"></div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>
    </div>

    <script>
    function showToast(message, type = "danger") {
        var toastEl = document.getElementById('liveToast');
        var toastBody = document.getElementById('toastMessage');
        
        toastEl.classList.remove('text-bg-success', 'text-bg-danger', 'text-bg-warning', 'text-bg-info');
        toastEl.classList.add('text-bg-' + type);
        toastBody.textContent = message;
        
        var toast = new bootstrap.Toast(toastEl);
        toast.show();
    }
    </script>

    <?php
    if (isset($_SESSION['toast'])) {
        $message = $_SESSION['toast'];
        $type = isset($_SESSION['toast_type']) ? $_SESSION['toast_type'] : "danger";
        echo "<script>
            document.addEventListener('DOMContentLoaded', function() {
                showToast('$message', '$type');
            });
        </script>";
        unset($_SESSION['toast']);
        unset($_SESSION['toast_type']);
    }
    ?>
</body>
</html>