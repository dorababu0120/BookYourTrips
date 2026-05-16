<?php
session_start();
include "../db.php";

if(!isset($_SESSION['hotel_admin_reset_email']))
{
header("Location: admin-forgot-password.php");
exit();
}

$email = $_SESSION['hotel_admin_reset_email'];

if(isset($_POST['verify']))
{

$otp = $_POST['otp'];

$query = "SELECT * FROM adminlogin WHERE adminemail='$email' AND otp='$otp'";
$result = mysqli_query($conn,$query);

if(mysqli_num_rows($result) > 0)
{
     $_SESSION['otp_verified'] = true; 
     $_SESSION['toast'] = "OTP verified successfully";
     $_SESSION['toast_type'] = "success";
header("Location: new-password.php");
exit();
}
else
{

$_SESSION['toast'] = "Invalid OTP. Please check and try again.";
$_SESSION['toast_type'] = "danger";
header("Location: verify-otp.php");
exit();

}

}
?>
<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Verify OTP | Hotel Admin</title>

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

<div class="col-lg-6 d-md-flex align-items-center order-2 order-lg-1">

<div class="p-3 p-lg-5">

<img src="../assets/images/element/forgot-pass.svg">

</div>

<div class="vr opacity-1 d-none d-lg-block"></div>

</div>

<div class="col-lg-6 order-1">

<div class="p-4 p-sm-7">

<a href="admin-sign-in">

<img class="mb-4 h-50px" src="../assets/images/image_bookyourtrips_logo.png">

</a>

<h1 class="mb-2 h3">Verify OTP</h1>

<p>Enter OTP sent to your email</p>

<form method="POST">

<div class="mb-3">

<label class="form-label">Enter OTP</label>

<input type="text" name="otp" class="form-control" required>

</div>

<div class="d-grid">

<button type="submit" name="verify" class="btn btn-primary">

Verify OTP

</button>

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

<script src="../assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
<script src="../assets/js/functions.js"></script>

</body>
</html>