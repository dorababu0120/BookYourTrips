<?php
session_start();
include "../db.php";
include "../mailer.php";   // common mailer file

if(isset($_POST['reset']))
{

$email = mysqli_real_escape_string($conn,$_POST['email']);

$query = "SELECT * FROM driver WHERE Email='$email' LIMIT 1";
$result = mysqli_query($conn,$query);

if(mysqli_num_rows($result) > 0)
{
    $otp = rand(100000,999999);
    mysqli_query($conn,"UPDATE driver SET otp='$otp' WHERE Email='$email'");
    $mailStatus = sendMail($email,"Cab Agent Password Reset OTP","Your OTP for cab agent password reset is: $otp");

    if($mailStatus){
        $_SESSION['cab_agent_reset_email']=$email;
        $_SESSION['toast'] = "OTP sent to your email";
        $_SESSION['toast_type'] = "success";
        header("Location: verify-otp.php");
        exit();
    }else{
        $_SESSION['toast'] = "Email sending failed. Please try again later.";
        $_SESSION['toast_type'] = "danger";
        header("Location: agent-forgot-password.php");
        exit();
    }
}
else
{
    $_SESSION['toast'] = "Email not registered";
    $_SESSION['toast_type'] = "danger";
    header("Location: agent-forgot-password.php");
    exit();
}

}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Cab Agent Forgot Password | BookYourTrips</title>

<link rel="shortcut icon" href="../assets/images/image_bookyourtrips_logo.png">

<!-- Google Font -->
<link rel="preconnect" href="https://fonts.googleapis.com/">
<link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
<link rel="stylesheet"
href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&family=Poppins:wght@400;500;700&display=swap">

<!-- Icons -->
<link rel="stylesheet" href="../assets/vendor/font-awesome/css/all.min.css">
<link rel="stylesheet" href="../assets/vendor/bootstrap-icons/bootstrap-icons.css">

<!-- Theme CSS -->
<link rel="stylesheet" href="../assets/css/style.css">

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

<img class="mb-4 h-50px"
src="../assets/images/image_bookyourtrips_logo.png" alt="logo">

</a>

<h1 class="mb-2 h3">Forgot password?</h1>

<p class="mb-sm-0">Enter the email address associated with your account.</p>

<form class="mt-sm-4 text-start" method="POST">

<div class="mb-3">

<label class="form-label">Enter email id</label>

<input type="email" class="form-control" name="email" required>

</div>

<div class="mb-3 text-center">

<p>Back to <a href="../agentssignin">Sign in</a></p>

</div>

<div class="d-grid">

<button type="submit" name="reset" class="btn btn-primary">

Send OTP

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