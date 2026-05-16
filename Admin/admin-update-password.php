<?php
session_start();
include('../db.php');

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin-sign-in");
    exit();
}

$admin_id = $_SESSION['admin_id'];

$sql = "SELECT * FROM adminlogin WHERE id='$admin_id'";
$result = mysqli_query($conn,$sql);

$row = mysqli_fetch_assoc($result);
$uname = $row['username'];
$storedPassword = $row['password'];

if(isset($_POST['changePassword']))
{

$oldPassword = $_POST['currentpswd'];
$newPassword = $_POST['newpassword'];
$confirmPassword = $_POST['conpassword'];

if(md5($oldPassword) != $storedPassword)
{
$_SESSION['toast'] = "Current password is not matched";
$_SESSION['toast_type'] = "danger";
header("Location: admin-update-password.php");
exit();
}
else
{

if($newPassword != $confirmPassword)
{
$_SESSION['toast'] = "New password and confirm password do not match";
$_SESSION['toast_type'] = "danger";
header("Location: admin-update-password.php");
exit();
}
else
{

$hashedPassword = md5($newPassword);

$update = "UPDATE adminlogin SET password='$hashedPassword' WHERE id='$admin_id'";

if(mysqli_query($conn,$update))
{
$_SESSION['toast'] = "Password changed successfully";
$_SESSION['toast_type'] = "success";
header("Location: admin_logout.php");
exit();
}
else
{
$_SESSION['toast'] = "Password change failed. Please try again.";
$_SESSION['toast_type'] = "danger";
header("Location: admin-update-password.php");
exit();
}

}

}

}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Change Password</title>

<link rel="shortcut icon" href="../assets/images/image_bookyourtrips_logo.png">

<link rel="stylesheet" href="../assets/vendor/font-awesome/css/all.min.css">
<link rel="stylesheet" href="../assets/vendor/bootstrap-icons/bootstrap-icons.css">
<link rel="stylesheet" href="../assets/vendor/choices/css/choices.min.css">
<link rel="stylesheet" href="../assets/vendor/overlay-scrollbar/css/overlayscrollbars.min.css">
<link rel="stylesheet" href="../assets/css/style.css">

<script src="https://cdnjs.cloudflare.com/ajax/libs/blueimp-md5/2.19.0/js/md5.min.js"></script>

</head>

<body>

<header class="navbar-light header-sticky"></header>

<main>

<?php include "admin-sidebar.php" ?>

<div class="page-content">

<?php include "admin-navbar.php" ?>

<div class="card">

<div class="card-header border-bottom text-center">
<h4>Update Password</h4>
</div>

<script>

var storedPassword = "<?php echo $storedPassword; ?>";

function validateForm(){

var currentPassword=document.getElementById("currentpswd").value.trim();
var newPassword=document.getElementById("newpassword").value.trim();
var confirmPassword=document.getElementById("conpassword").value.trim();

var passwordRegex=/^(?=.*[A-Z])(?=.*[0-9])(?=.*[!@#$%^&*]).{8,}$/;

/* Step 1: Current Password */
if(currentPassword=="")
{
showToast("Current password is required", "danger");
document.getElementById("currentpswd").focus();
return false;
}

/* Step 2: Check Current Password Match */
if(md5(currentPassword)!==storedPassword)
{
showToast("Current password is not matched", "danger");
document.getElementById("currentpswd").focus();
return false;
}

/* Step 3: New Password */
if(newPassword=="")
{
showToast("New password is required", "danger");
document.getElementById("newpassword").focus();
return false;
}

/* Step 4: Password Strength */
if(!passwordRegex.test(newPassword))
{
showToast("Password must contain minimum 8 characters, one capital letter, one number and one special character", "danger");
document.getElementById("newpassword").focus();
return false;
}

/* Step 5: Confirm Password */
if(confirmPassword=="")
{
showToast("Confirm password is required", "danger");
document.getElementById("conpassword").focus();
return false;
}

/* Step 6: Match Check */
if(newPassword!=confirmPassword)
{
showToast("New password and confirm password do not match", "danger");
document.getElementById("conpassword").focus();
return false;
}

return true;

}

/* Eye toggle only */
function togglePassword(id)
{
var field=document.getElementById(id);

if(field.type==="password")
{
field.type="text";
}
else
{
field.type="password";
}
}

</script>


<form class="card-body" method="POST" name="myform" onsubmit="return validateForm()">

<div class="row">

<div class="col-md-12 mb-3">

<label class="form-label">Current Password</label>

<div class="input-group">

<input type="password"
name="currentpswd"
id="currentpswd"
class="form-control"
placeholder="Enter current password">

<span class="input-group-text" onclick="togglePassword('currentpswd')" style="cursor:pointer;">
<i class="fas fa-eye"></i>
</span>

</div>

</div>



<div class="col-md-12 mb-3">

<label class="form-label">New Password</label>

<div class="input-group">

<input type="password"
name="newpassword"
id="newpassword"
class="form-control"
placeholder="Enter new password">

<span class="input-group-text" onclick="togglePassword('newpassword')" style="cursor:pointer;">
<i class="fas fa-eye"></i>
</span>

</div>

</div>



<div class="col-md-12 mb-4">

<label class="form-label">Confirm New Password</label>

<div class="input-group">

<input type="password"
name="conpassword"
id="conpassword"
class="form-control"
placeholder="Confirm new password">

<span class="input-group-text" onclick="togglePassword('conpassword')" style="cursor:pointer;">
<i class="fas fa-eye"></i>
</span>

</div>

</div>


<div class="text-center">

<button type="submit" name="changePassword" class="btn btn-primary">
Change Password
</button>

</div>

</div>

</form>

</div>

</div>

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

<div class="back-top"></div>

<script src="../assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js"></script>

<script src="../assets/vendor/choices/js/choices.min.js"></script>

<script src="../assets/vendor/overlay-scrollbar/js/overlayscrollbars.min.js"></script>

<script src="../assets/js/functions.js"></script>

</body>

</html>