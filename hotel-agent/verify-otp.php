<?php
session_start();
include "../db.php";

// redirect if email not set
if(!isset($_SESSION['agent_reset_email'])) {
    header("Location: agent-forgot-password.php");
    exit();
}

$email = $_SESSION['agent_reset_email'];

// Toast variables
$toastMessage = "";
$toastType = "danger"; // default
$redirect = false;

if(isset($_POST['verify'])) {

    $otp = trim($_POST['otp']);

    $query = "SELECT * FROM agentlogin WHERE agentemail='$email' AND otp='$otp'";
    $result = mysqli_query($conn,$query);

    if(mysqli_num_rows($result) > 0) {
        $_SESSION['otp_verified'] = true; 
        $toastMessage = "OTP verified successfully";
        $toastType = "success";
        $redirect = true; // redirect after toast
    } else {
        $toastMessage = "Invalid OTP";
        $toastType = "danger";
    }

}
?>
<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Verify OTP | BookYourTrips</title>

<link rel="shortcut icon" href="../assets/images/image_bookyourtrips_logo.png">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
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

<div class="position-fixed top-0 end-0 p-3" style="z-index: 11">
  <div id="liveToast" class="toast align-items-center text-white border-0">
    <div class="d-flex">
      <div class="toast-body" id="toastMessage"></div>
      <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
    </div>
  </div>
</div>

<?php if(!empty($toastMessage)) { ?>
<script>
document.addEventListener("DOMContentLoaded", function() {
    showToast("<?= $toastMessage ?>", "<?= $toastType ?>");

    <?php if($redirect) { ?>
    setTimeout(function(){
        window.location.href = "new-password.php";
    }, 2500); // redirect after toast
    <?php } ?>
});
</script>
<?php } ?>
<!-- Right Side Form -->

<div class="col-lg-6 order-1">

<div class="p-4 p-sm-7">

<a href="index">

<img class="mb-4 h-50px" src="../assets/images/image_bookyourtrips_logo.png" alt="logo">
</a>

<h1 class="mb-2 h3">Verify OTP</h1>

<p class="mb-sm-0">Enter the OTP sent to your email.</p>

<form class="mt-sm-4 text-start" method="POST" onsubmit="return validateOTP()">

<div class="mb-3">

<label class="form-label">Enter OTP</label>

<input type="text" name="otp" id="otp" class="form-control" placeholder="Enter OTP">

</div>

<div class="mb-3 text-center">

<p>Back to <a href="Sign-in">Sign in</a></p>

</div>

<div class="d-grid">

<button type="submit" name="verify" class="btn btn-primary">

Verify OTP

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
<script>
function validateOTP() {

    let otp = document.getElementById("otp").value.trim();

    // only 6 digits
    let regex = /^[0-9]{6}$/;

    if (otp === "") {
        showToast("OTP is required", "danger");
        return false;
    }

    if (!regex.test(otp)) {
        showToast("OTP must be exactly 6 digits", "danger");
        return false;
    }

    return true; // submit form
}


// your existing toast function
function showToast(message, type = "danger") {

    let toastEl = document.getElementById('liveToast');
    let toastBody = document.getElementById('toastMessage');

    toastEl.classList.remove('text-bg-danger','text-bg-success');

    if (type === "success") {
        toastEl.classList.add('text-bg-success');
    } else {
        toastEl.classList.add('text-bg-danger');
    }

    toastBody.innerText = message;

    let toast = new bootstrap.Toast(toastEl, {
        delay: 3000
    });

    toast.show();
}
</script>
</div>

</div>

</div>

</div>

</div>

</div>

</div>

</section>

</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="../assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
<script src="../assets/js/functions.js"></script>

</body>
</html>