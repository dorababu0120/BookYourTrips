<?php
session_start();
include "../db.php";

// Check session
if (!isset($_SESSION['agent_reset_email']) || !isset($_SESSION['otp_verified'])) {
    header("Location: agent-forgot-password.php");
    exit();
}

$email = $_SESSION['agent_reset_email'];

// Toast variables
$toastMessage = "";
$toastType = "danger"; // default
$redirect = false;

if (isset($_POST['update'])) {

    $newPassword = $_POST['password'];

    // Get old password
    $result = mysqli_query($conn, "SELECT password FROM agentlogin WHERE agentemail='$email'");
    $row = mysqli_fetch_assoc($result);
    $oldPassword = $row['password'];

    // Check if password is same
    if (md5($newPassword) == $oldPassword) {
        $toastMessage = "Already existing password. Please use another one";
        $toastType = "danger";
    } else {
        // Hash new password
        $hashedPassword = md5($newPassword);

        // Update password and remove OTP
        mysqli_query($conn, "UPDATE agentlogin SET password='$hashedPassword', otp=NULL WHERE agentemail='$email'");

        // Destroy session
        session_destroy();

        $toastMessage = "Password Updated Successfully";
        $toastType = "success";
        $redirect = true; // redirect to login after toast
    }
}
?>
<script>
let timeout = null;

function checkPassword() {
    const password = document.getElementsByName("password")[0].value;

    if (password.length === 0) return;

    clearTimeout(timeout);

    timeout = setTimeout(() => {

        const xhr = new XMLHttpRequest();
        xhr.open("POST", "forgot-check-password.php", true);
        xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");

        xhr.onload = function () {
            if (this.responseText.trim() === "exists") {
                document.getElementById("passwordMsg").innerHTML =
                    " Already used password. Try another.";
            } else {
                document.getElementById("passwordMsg").innerHTML = "";
            }
        };

        xhr.send("password=" + encodeURIComponent(password));

    }, 500);
}
</script>
<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>New Password | BookYourTrips</title>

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
        window.location.href = "../agentssignin";
    }, 2500); // wait for toast before redirect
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

<h1 class="mb-2 h3">Set New Password</h1>

<p class="mb-sm-0">Enter your new password below.</p>

<form class="mt-sm-4 text-start" method="POST" onsubmit="return validatePassword()">

<div class="mb-3">

<label class="form-label">New Password</label>
<input type="password" name="password" class="form-control"
       placeholder="Enter new password" onkeyup="checkPassword()">

<div id="passwordMsg" style="color:red; margin-top:5px;"></div>
<!-- <input type="password" name="password" class="form-control" placeholder="Enter new password"> -->

</div>
<div class="mb-3">
<label class="form-label">Re-enter Password</label>
<input type="password" name="confirm_password" class="form-control" placeholder="Re-enter password" >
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
function validatePassword() {

    var newPassword = document.getElementsByName("password")[0].value;
    var confirmPassword = document.getElementsByName("confirm_password")[0].value;

    var passwordRegex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*#?&]).{6,}$/;

    /* New password empty */
    if (newPassword === "") {
        showToast("New password is required.", "danger");
        return false;
    }

    /* Password strength validation */
    if (!passwordRegex.test(newPassword)) {
        showToast("Password must contain:\n- Minimum 6 characters\n- One uppercase letter\n- One lowercase letter\n- One number\n- One special character", "danger");
        return false;
    }

    /* Existing password check (Synchronous AJAX) */
    var xhr = new XMLHttpRequest();
    xhr.open("POST", "forgot-check-password.php", false);
    xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
    xhr.send("password=" + encodeURIComponent(newPassword));

    if (xhr.responseText.trim() === "exists") {
        showToast("Already used password. Try another.", "danger");
        return false;
    }

    /* Confirm password empty */
    if (confirmPassword === "") {
        showToast("Confirm password is required.", "danger");
        return false;
    }

    /* Password match check */
    if (newPassword !== confirmPassword) {
        showToast("Passwords do not match.", "danger");
        return false;
    }

    // Optional: success toast (before submit)
    // showToast("Password is valid", "success");

    return true;
}

/* ShowToast function (Bootstrap 5) */
function showToast(message, type = "danger") {
    let toastEl = document.getElementById('liveToast');
    let toastBody = document.getElementById('toastMessage');

    toastEl.classList.remove('text-bg-danger', 'text-bg-success');

    if (type === "success") {
        toastEl.classList.add('text-bg-success');
    } else {
        toastEl.classList.add('text-bg-danger');
    }

    toastBody.innerText = message;

    let toast = new bootstrap.Toast(toastEl, { delay: 3000 });
    toast.show();
}
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>