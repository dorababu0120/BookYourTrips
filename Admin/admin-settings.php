<?php

session_start();
include('../db.php');
$username = $_SESSION['adminemail'];
$result = mysqli_query($conn, "SELECT * FROM adminlogin WHERE adminemail = '$username'");
$userDetails = mysqli_fetch_assoc($result);
$prof=$userDetails['profile']?$userDetails['profile']:"Profile.JPG";

?>
<!DOCTYPE html>
<html lang="en">


<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Admin-Settings | BookYourTrips</title>
    <!-- Meta Tags -->
    <meta name="author" content="">
    <meta name="description" content="Discover affordable luxury with our unique stay options. Enjoy lavish resorts, spa retreats, exquisite culinary offerings, quick services, and high security. Experience seamless pampering and unmatched safety for an unforgettable holiday.">
    <meta name="keywords" content="Affordable Luxury Stay At Book Your Trips">
    <!-- Dark mode -->
    <script>
        const storedTheme = localStorage.getItem('theme')

        const getPreferredTheme = () => {
            if (storedTheme) {
                return storedTheme
            }
            return window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light'
        }

        const setTheme = function(theme) {
            if (theme === 'auto' && window.matchMedia('(prefers-color-scheme: dark)').matches) {
                document.documentElement.setAttribute('data-bs-theme', 'dark')
            } else {
                document.documentElement.setAttribute('data-bs-theme', theme)
            }
        }

        setTheme(getPreferredTheme())

        window.addEventListener('DOMContentLoaded', () => {
            var el = document.querySelector('.theme-icon-active');
            if (el != 'undefined' && el != null) {
                const showActiveTheme = theme => {
                    const activeThemeIcon = document.querySelector('.theme-icon-active use')
                    const btnToActive = document.querySelector(`[data-bs-theme-value="${theme}"]`)
                    const svgOfActiveBtn = btnToActive.querySelector('.mode-switch use').getAttribute('href')

                    document.querySelectorAll('[data-bs-theme-value]').forEach(element => {
                        element.classList.remove('active')
                    })

                    btnToActive.classList.add('active')
                    activeThemeIcon.setAttribute('href', svgOfActiveBtn)
                }

                window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', () => {
                    if (storedTheme !== 'light' || storedTheme !== 'dark') {
                        setTheme(getPreferredTheme())
                    }
                })

                showActiveTheme(getPreferredTheme())

                document.querySelectorAll('[data-bs-theme-value]')
                    .forEach(toggle => {
                        toggle.addEventListener('click', () => {
                            const theme = toggle.getAttribute('data-bs-theme-value')
                            localStorage.setItem('theme', theme)
                            setTheme(theme)
                            showActiveTheme(theme)
                        })
                    })

            }
        })
    </script>

    <!-- Favicon -->
    <link rel="shortcut icon" href="../assets/images/image_bookyourtrips_logo.png">

    <!-- Google Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com/">
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&amp;family=Poppins:wght@400;500;700&amp;display=swap">

    <!-- Plugins CSS -->
    <link rel="stylesheet" type="text/css" href="../assets/vendor/font-awesome/css/all.min.css">
    <link rel="stylesheet" type="text/css" href="../assets/vendor/bootstrap-icons/bootstrap-icons.css">
    <link rel="stylesheet" type="text/css" href="../assets/vendor/overlay-scrollbar/css/overlayscrollbars.min.css">
    <link rel="stylesheet" type="text/css" href="../assets/vendor/flatpickr/css/flatpickr.min.css">

    <!-- Theme CSS -->
    <link rel="stylesheet" type="text/css" href="../assets/css/style.css">

</head>

<body>

    <div class="toast-container position-fixed top-0 start-50 translate-middle-x p-3" style="z-index: 9999;">
        <div id="liveToast" class="toast align-items-center text-bg-danger border-0">
            <div class="d-flex">
                <div class="toast-body" id="toastMessage"></div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        </div>
    </div>

    <script>
        function showToast(message, type = "danger") {
            var toastEl = document.getElementById('liveToast');
            var toastBody = document.getElementById('toastMessage');

            toastEl.classList.remove('text-bg-danger', 'text-bg-success');

            if (type === "success") {
                toastEl.classList.add('text-bg-success');
            } else {
                toastEl.classList.add('text-bg-danger');
            }

            toastBody.innerHTML = message;

            var toast = new bootstrap.Toast(toastEl);
            toast.show();
        }
    </script>

<!-- **************** MAIN CONTENT START **************** -->
<main>

    <!-- Sidebar START -->
    <?php include "admin-sidebar.php" ?>

    <!-- Sidebar END -->

    <!-- Page content START -->
    <div class="page-content">

        <!-- Top bar START -->
        <?php include "admin-navbar.php" ?>

        <!-- Top bar END -->

        <!-- Page main content START -->
        <div class="page-content-wrapper p-xxl-3 d-flex flex-column">
            <!-- Title -->
            <div class="row">
                <div class="col-12 mb-4 mb-sm-5">
                    <h1 class="h3 mb-0">Settings</h1>
                </div>
            </div>

            <div class="row g-4">
                <!-- Profile setting -->

                <div class="col-lg-6 mb-4">
                    <div class="card shadow mb-2">
                        <!-- Card header -->
                        <div class="card-header border-bottom p-3">
                            <h5 class="card-header-title mb-0">Dark - Light Mode Settings</h5>
                        </div>
                        <!-- Card body START -->
                        <div class="card-body">
                            <div class="hstack gap-2 flex-wrap">
                                <!-- Mode light -->
                                <div class="form-check form-check-inline align-items-center theme-icon-active">
                                    <input class="form-check-input mode-switch" type="radio" name="inlineRadioOptions" id="inlineRadio1" value="option1" data-bs-theme-value="light" checked>
                                    <label class="form-check-label" for="inlineRadio1">
                                        <img src="../assets/images/element/d-light.svg" class="rounded shadow w-80px" alt="">
                                    </label>
                                    <div class="text-center mt-1 small">Light</div>
                                </div>
                                <!-- Mode dark -->
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input mode-switch" type="radio" name="inlineRadioOptions" id="inlineRadio2" value="option2" data-bs-theme-value="dark">
                                    <label class="form-check-label" for="inlineRadio2">
                                        <img src="../assets/images/element/d-dark.svg" class="rounded shadow w-80px" alt="">
                                    </label>
                                    <div class="text-center mt-1 small">Dark</div>
                                </div>
                                <!-- Mode system -->
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input mode-switch" type="radio" name="inlineRadioOptions" id="inlineRadio3" value="option3" data-bs-theme-value="auto">
                                    <label class="form-check-label" for="inlineRadio3">
                                        <img src="../assets/images/element/d-default.svg" class="rounded shadow w-80px" alt="">
                                    </label>
                                    <div class="text-center mt-1 small">System Setting</div>
                                </div>
                            </div>
                            <!-- Content -->
                            <p class="mb-0 mt-3 small"><b>Note:</b> This is just UI of Theme mode setting. This is not working functionality.</p>
                        </div>
                        <!-- Card body END -->
                    </div>
                </div>
                <!-- Dark mode setting and Update Password side by side -->
                <div class="d-flex flex-wrap gap-7">
                    <!-- Dark mode setting -->

                    <div class="col-lg-5 col-md-6 mb-4">
                        <div class="card shadow">
                            <div class="card-header border-bottom">
                                <h5 class="card-header-title">Profile Settings</h5>
                            </div>
                            <div class="card-body">
                                <form action="admin_update_profile" method="POST" enctype="multipart/form-data" onsubmit="return validateForm()">
                                    <!-- Full name -->
                                    <div class="mb-3">
                                        <label class="form-label">Name</label>
                                        <input type="text" class="form-control" name="username" id="name" value="<?php echo $userDetails['username']; ?>" placeholder="Name">
                                    </div>
                                    <!-- Profile picture -->
                                    <div class="mb-3">
    <label class="form-label">Profile picture</label>
    <!-- Avatar upload START -->
    <div class="d-flex align-items-center">
        <!-- Avatar placeholder -->
        <label class="position-relative me-4" for="profile" title="Replace this pic">
            <span class="avatar avatar-xl">
                <img id="profile-preview" class="avatar-img rounded-circle border border-white border-3 shadow" 
                     src="../assets/images/Admin/<?php echo $userDetails['profile']; ?>" alt="Profile">
            </span>
        </label>

        <!-- Hidden file input -->
        <input type="file" id="profile" name="profile" accept=".jpg,.jpeg,.png" style="display:none;" onchange="previewProfile(this)">

        <!-- Upload button -->
        <label class="btn btn-sm btn-primary-soft mb-0" for="profile">Change</label>
    </div>


<script>
function previewProfile(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('profile-preview').src = e.target.result;
        }
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
                                        <!-- Avatar upload END -->
                                    </div>
                                    <!-- Email id -->
                                    <div class="mb-3">
                                        <label class="form-label">Email id</label>
                                        <input type="email" class="form-control" value="<?php echo $userDetails['adminemail']; ?>" placeholder="Enter your email id" disabled>
                                    </div>
                                    <!-- Save button -->
                                    <div class="d-flex justify-content-end mt-4">
                                        <button type="submit" class="btn btn-primary">Save change</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <!-- Update Password -->
                    <div class="col-lg-5 mb-4">
                        <div class="card shadow">
                            <!-- Card header -->
                            <div class="card-header border-bottom">
                                <h5 class="card-header-title">Update Password</h5>
                            </div>
                            <!-- Card body START -->
                            <div class="col-md-12">
                                <div class="card border">
                                    <div class="card-header border-bottom">
                                        <p class="mb-0 small">Your current email address is <span class="text-primary"><?php echo $userDetails['adminemail']; ?></span></p>
                                    </div>
                                    <form name="passwordForm" id="passwordForm" class="card-body" method="post" action="admin_update_password.php" onsubmit="return validatePasswordForm(event)">
    <div class="mb-3">
        <label class="form-label">Current password</label>
        <input class="form-control" type="password" name="currentPassword" id="currentPassword" placeholder="Enter current password">
    </div>
    <div class="mb-3">
        <label class="form-label">Enter new password</label>
        <input class="form-control fakepassword" type="password" name="newPassword" id="newPassword" placeholder="Enter new password">
    </div>
    <div class="mb-3">
        <label class="form-label">Confirm new password</label>
        <input class="form-control" type="password" name="confirmPassword" id="confirmPassword" placeholder="Confirm new password">
    </div>
    <div class="text-end mt-3">
        <button type="submit" name="changePassword" value="1" class="btn btn-primary mb-0">Change Password</button>
    </div>
</form>

<script>
async function validatePasswordForm(e) {
    e.preventDefault();

    const currentPassword = document.getElementById('currentPassword').value.trim();
    const newPassword = document.getElementById('newPassword').value.trim();
    const confirmPassword = document.getElementById('confirmPassword').value.trim();

    const passwordRegex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&]).{8,}$/;

    if (currentPassword === '') { showToast('Current password is required.'); return false; }

    // Check current password via AJAX
    const formData = new FormData();
    formData.append('currentPassword', currentPassword);
    formData.append('check_current', '1');

    try {
        const response = await fetch('admin_update_password.php', { method: 'POST', body: formData });
        const result = await response.text();
        if (result.trim() !== 'Correct') {
            showToast('Incorrect current password.');
            return false;
        }
    } catch (error) {
        showToast('Error checking current password.');
        return false;
    }

    // New password validation
    if (newPassword === '') { showToast('New password is required.'); return false; }
    if (!passwordRegex.test(newPassword)) {
        showToast('New password must be 8+ chars, include uppercase, lowercase, number & special char.');
        return false;
    }
    if (newPassword === currentPassword) { showToast('New password must differ from current password.'); return false; }
    if (confirmPassword === '') { showToast('Confirm password is required.'); return false; }
    if (newPassword !== confirmPassword) { showToast('New password and confirm password do not match.'); return false; }

    // All good → submit via AJAX
    const submitData = new FormData();
    submitData.append('currentPassword', currentPassword);
    submitData.append('newPassword', newPassword);
    submitData.append('confirmPassword', confirmPassword);
    submitData.append('changePassword', '1'); // MUST match PHP check

    try {
        const submitResponse = await fetch('admin_update_password.php', { method: 'POST', body: submitData });
        const submitResult = await submitResponse.text();
        
        if (submitResult.trim() === "Password updated successfully!") {
            showToast(submitResult.trim(), "success");
            setTimeout(function() {
                window.location.href = 'admin-sign-in.php';
            }, 1500);
        } else {
            showToast(submitResult.trim());
        }
    } catch (error) {
        showToast('Error updating password.');
        console.error(error);
    }
}
</script>
                                </div>
                            </div>
                            <!-- Card body END -->
                        </div>
                    </div>
                </div> <!-- d-flex END -->
            </div> <!-- Row END -->
        </div>

        <!-- Page main content END -->
    </div>
    <!-- Page content END -->

</main>
<script>
document.getElementById("uploadfile-1").addEventListener("change", function() {
    var file = this.files[0];
    if(file) {
        var allowedExtensions = /(\.jpg|\.jpeg|\.png)$/i;
        if(!allowedExtensions.exec(file.name)) {
            showToast("Only JPG, JPEG, and PNG images are allowed.");
            this.value = ""; // Clear invalid file
            document.getElementById("uploadfile-1-preview").src = "../assets/images/Admin/<?php echo $prof; ?>"; // Reset preview
            return false;
        } else {
            // Optional: Preview the image
            var reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById("uploadfile-1-preview").src = e.target.result;
            }
            reader.readAsDataURL(file);
        }
    }
});
</script>
<!-- **************** MAIN CONTENT END **************** -->

<!-- Bootstrap JS -->
<script src="../assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js"></script>

<!-- Vendor -->
<script src="../assets/vendor/overlay-scrollbar/js/overlayscrollbars.min.js"></script>
<script src="../assets/vendor/flatpickr/js/flatpickr.min.js"></script>

<!-- ThemeFunctions -->
<script src="../assets/js/functions.js"></script>
<!-- <script>
function validatePasswordForm() {
    const form = document.forms["passwordForm"];
    const currentPassword = form["currentPassword"].value.trim();
    const newPassword = form["newPassword"].value.trim();
    const confirmPassword = form["confirmPassword"].value.trim();

    // Current password validation
    if (currentPassword === '') {
        alert('Current password is required.');
        return false;
    }

    // New password validation: min 8 chars, uppercase, lowercase, number, special char
    const passwordRegex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*#?&])[A-Za-z\d@$!%*#?&]{8,}$/;
    if (!passwordRegex.test(newPassword)) {
        alert('New password must be at least 8 characters long, contain at least one uppercase letter, one lowercase letter, one number, and one special character.');
        return false;
    }

    // Confirm password validation
    if (newPassword !== confirmPassword) {
        alert('New password and confirm password do not match.');
        return false;
    }

    return true; // All validations passed
}
</script> -->
<script>
    function validateForm() {
        var nameElem = document.getElementById('name');
        var mobileElem = document.getElementById('mobile');
        var locationElem = document.getElementById('location');
        var genderElem = document.getElementById('gender');
        var gstNumberElem = document.getElementById('gst_number');
        var licenseNumberElem = document.getElementById('license_number');

        if (!nameElem) return true;

        var name = nameElem.value;
        var nameRegex = /^[A-Za-z]{3,}[A-Za-z\s]*$/;

        // Validate name
        if (name.trim() == '') {
            showToast('Name field is required.');
            return false;
        }

        if (name.startsWith(' ')) {
            showToast('Name cannot start with a space.');
            return false;
        }

        if (!nameRegex.test(name)) {
            if (name.replace(/\s/g, '').length < 3) {
                showToast('Name must contain at least 3 letters.');
            } else if (name.indexOf(' ') >= 0 && name.indexOf(' ') < 3) {
                showToast('Name must have at least 3 letters before any space.');
            } else {
                showToast('Name must contain only letters and spaces.');
            }
            return false;
        }

        // Validate others only if they exist in the DOM
        if (mobileElem) {
            var mobile = mobileElem.value;
            var mobilePattern = /^[6-9]\d{9}$/;
            if (!mobilePattern.test(mobile)) {
                showToast('Mobile number must start with 6, 7, 8, or 9 and contain exactly 10 digits.');
                return false;
            }
        }

        if (locationElem) {
            var location = locationElem.value;
            if (location.trim() == '') {
                showToast('Location field is required.');
                return false;
            }
        }

        if (genderElem) {
            var gender = genderElem.value;
            if (gender.trim() == '') {
                showToast('Gender field is required.');
                return false;
            }
        }

        if (gstNumberElem) {
            var gstNumber = gstNumberElem.value;
            var gstRegex = /^\d{2}[A-Z]{5}\d{4}[A-Z]{1}\d[Z]{1}[A-Z\d]{1}$/;
            if (gstNumber.trim() !== '' && !gstRegex.test(gstNumber)) {
                showToast('Invalid GST number format.');
                return false;
            }
        }

        if (licenseNumberElem) {
            var licenseNumber = licenseNumberElem.value;
            var licenseRegex = /^[A-Za-z\d]{5,}$/;
            if (licenseNumber.trim() !== '' && !licenseRegex.test(licenseNumber)) {
                showToast('Invalid license number format.');
                return false;
            }
        }

        return true;
    }
</script>

    <?php if (isset($_SESSION['toast'])): ?>
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                setTimeout(function() {
                    showToast("<?php echo $_SESSION['toast']; ?>", "<?php echo $_SESSION['toast_type']; ?>");
                }, 100);
            });
        </script>
    <?php unset($_SESSION['toast']);
    endif; ?>
</body>


</html>