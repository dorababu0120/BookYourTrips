<?php

session_start();

?>
<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Agent Settings | BookYourTrips</title>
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
    <link rel="stylesheet" type="text/css" href="../assets/vendor/flatpickr/css/flatpickr.min.css">
    <link rel="stylesheet" type="text/css" href="../assets/vendor/choices/css/choices.min.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Theme CSS -->
    <link rel="stylesheet" type="text/css" href="../assets/css/style.css">

</head>

<body>

<!-- Header START -->
<header class="navbar-light header-sticky">
    <?php include 'agent-navbar.php'; ?>
    <!-- Logo Nav END -->
</header>
<!-- Header END -->

<!-- **************** MAIN CONTENT START **************** -->
<main>

    <!-- =======================
Menu item START -->
    <?php include 'agent-header.php'; ?>
    <!-- =======================
Menu item END -->

    <!-- =======================
Content START -->
    <section class="pt-0">
        <div class="container vstack gap-4">
            <!-- Title START -->
            <div class="row">
                <div class="col-12">
                    <h1 class="fs-4 mb-0"><i class="bi bi-gear fa-fw me-1"></i>Settings</h1>
                </div>
            </div>
            <!-- Title END -->

            <!-- Tabs START -->
            <div class="row g-4">
                <div class="col-12">
                    <div class="bg-light pb-0 px-2 px-lg-0 rounded-top">
                        <ul class="nav nav-tabs nav-bottom-line nav-responsive border-0 nav-justified" role="tablist">
                            <li class="nav-item"> <a class="nav-link mb-0 active" data-bs-toggle="tab" href="#tab-1"><i class="fas fa-cog fa-fw me-2"></i>Edit Profile</a> </li>
                            <li class="nav-item"> <a class="nav-link mb-0" data-bs-toggle="tab" href="#tab-2"><i class="fas fa-bell fa-fw me-2"></i>Notification Settings</a> </li>
                            <li class="nav-item"> <a class="nav-link mb-0" data-bs-toggle="tab" href="#tab-3"><i class="fas fa-user-circle fa-fw me-2"></i>Account Settings</a> </li>
                        </ul>
                    </div>
                </div>
            </div>
            <!-- Tabs END -->
            <form id="agentDetailsForm" action="update_agent_details" method="post" enctype="multipart/form-data" onsubmit="return validateForm()">
                <!-- Tabs Content START -->
                <div class="row g-4">
                    <div class="col-12">
                        <div class="tab-content">
                            <!-- Tab content 1 START -->
                            <div class="tab-pane show active" id="tab-1">
                                <div class="row g-4">
                                    <!-- Edit profile START -->
                                    <div class="col-12">
                                        <div class="card border">
                                            <div class="card-header border-bottom">
                                                <h5 class="card-header-title">Edit Profile</h5>
                                            </div>
                                            <div class="card-body">
                                                <!-- Full name -->
                                                <div class="mb-3">
                                                    <label class="form-label">Name</label>
                                                    <input type="text" id="name" class="form-control" name="username" value="<?php echo $userDetails['username']; ?>" placeholder="Name" >
                                                </div>
                                                <!-- Profile picture -->
                                                <div class="mb-3">
                                                    <label class="form-label">Profile picture</label>
                                                    <!-- Avatar upload START -->
                                                    <div class="d-flex align-items-center">
                                                        <label class="position-relative me-4" for="uploadfile-1" title="Replace this pic">
                                                            <!-- Avatar place holder -->
                                                            <span class="avatar avatar-xl">
                                                    <img id="uploadfile-1-preview" class="avatar-img rounded-circle border border-white border-3 shadow" src="../assets/images/Agent/<?php echo $userDetails['profile']; ?>" alt="">
                                                </span>
                                                        </label>
                                                        <!-- Upload button -->
                                                        <label class="btn btn-sm btn-primary-soft mb-0" for="uploadfile-1">Change</label>
                                                        <input id="uploadfile-1" class="form-control d-none" type="file" name="profile">
                                                    </div>
                                                    <!-- Avatar upload END -->
                                                </div>
                                                <!-- Email id -->
                                                <div class="mb-3">
                                                    <label class="form-label">Email id</label>
                                                    <input type="email" class="form-control" value="<?php echo $userDetails['agentemail']; ?>" placeholder="Enter your email id" readonly>
                                                </div>
                                                <!-- Mobile number -->
                                                <div class="mb-3">
                                                    <label class="form-label">Mobile number</label>
                                                    <input type="text" id="mobile" class="form-control" name="mobile" value="<?php echo $userDetails['mobilenumber']; ?>" placeholder="Enter your mobile number" >
                                                    <div id="mobileError" class="invalid-feedback"></div>
                                                </div>
                                                <!-- Location -->
                                                <div class="mb-3">
                                                    <label class="form-label">Location</label>
                                                    <input class="form-control" id="location" name="location"  type="text" value="<?php echo $userDetails['Location']; ?>" placeholder="Location your Location" >
                                                </div>
                                                <!-- Birthday -->
                                                <div class="mb-3">
                                                    <label class="form-label">Gender</label>
                                                    <!-- <input type="text"  id="gender" class="form-control"   name="gender" value="<?php echo $userDetails['gender']; ?>" placeholder="Enter your Gender" >
                                                 -->
                                                    <select id="gender" name="gender" class="form-control">
    <option value="">Select Gender</option>
    <option value="Male" <?php if($userDetails['gender']=="Male") echo "selected"; ?>>Male</option>
    <option value="Female" <?php if($userDetails['gender']=="Female") echo "selected"; ?>>Female</option>
    <option value="Other" <?php if($userDetails['gender']=="Other") echo "selected"; ?>>Other</option>
</select>
                                                </div>
                                                <!-- GST Number-->
                                                <!-- <div class="mb-3">
                                                    <label class="form-label">GST Number</label>
                                                    <input class="form-control" id="gst_number" name="gst_number"  type="text" value="<?php echo $userDetails['gst_number']; ?>" placeholder="Enter Your GST Num" >
                                                </div> -->
                                                <!-- Licence Number -->
                                                <div>
                                                    <label class="form-label">Licence Nuber</label>
                                                    <input class="form-control" id="license_number" name="license_number"  type="text" value="<?php echo $userDetails['license_number']; ?>" placeholder="Enter Your Licence Num" >
                                                </div>
                                                <!-- Save button -->
                                                <div class="d-flex justify-content-end mt-4">
                                                    <a href="#" class="btn text-secondary border-0 me-2">Discard</a>
                                                    <button type="submit" name="savechangesBtn" class="btn btn-primary">Save Change</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
            </form>
            <div class="toast-container position-fixed top-0 start-50 translate-middle-x p-3">
    <div id="liveToast" class="toast align-items-center text-bg-danger border-0">
        <div class="d-flex">
            <div class="toast-body" id="toastMessage"></div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    </div>
</div>
            <!-- Edit profile END -->
<script>
    // Toast function
    function showToast(message, type = "danger") {
        const toastEl = document.getElementById('liveToast');
        const toastBody = document.getElementById('toastMessage');

        toastEl.classList.remove('text-bg-danger', 'text-bg-success');
        toastEl.classList.add(type === "success" ? "text-bg-success" : "text-bg-danger");

        toastBody.innerText = message;

        const toast = new bootstrap.Toast(toastEl);
        toast.show();
    }

    // Handle form submit
    document.getElementById('agentDetailsForm').addEventListener('submit', function(e){
        // Run your existing validation
        if (!validateForm()) {
            e.preventDefault(); // prevent default submission if validation fails
            return;
        }
    });

    // Your existing validateForm() remains exactly the same
    function validateForm() {
        var form = document.getElementById('agentDetailsForm');

        var name = form.username.value.trim();
        var profile = form.profile.value.trim();
        var mobile = form.mobile.value.trim();
        var location = form.location.value.trim();
        var gender = form.gender.value;
        var licenseNumber = form.license_number.value.trim();

        // Regex patterns
        var namePattern = /^[A-Za-z][A-Za-z\s]{2,}$/; 
        var mobilePattern = /^[6-9]\d{9}$/; 
        var locationPattern = /^[A-Za-z0-9\s,\/\-]{3,}$/;
        var locationLetterPattern = /[A-Za-z]/; 
        var licensePattern = /^[A-Z]{2}[ -]?[0-9]{2}[ -]?[0-9]{4}[ -]?[0-9]{7}$/;

        if (name === "") { showToast("Name is required."); form.username.focus(); return false; }
        if (!namePattern.test(name)) { showToast("Name must start with a letter, be at least 3 characters, and contain only letters and spaces."); form.username.focus(); return false; }
        // if (profile === "") { showToast("Please select a profile picture."); form.profile.focus(); return false; }
        if (mobile === "") { showToast("Mobile number is required."); form.mobile.focus(); return false; }
        if (!mobilePattern.test(mobile)) { showToast("Mobile number must start with 6, 7, 8, 9 and contain exactly 10 digits."); form.mobile.focus(); return false; }
        if (location === "") { showToast("Location is required."); form.location.focus(); return false; }
        if (!locationPattern.test(location)) { showToast("Location must be at least 3 characters long and can contain letters, numbers, spaces, comma, /, - only."); form.location.focus(); return false; }
        if (!locationLetterPattern.test(location)) { showToast("Location must contain at least one letter."); form.location.focus(); return false; }
        if (gender === "") { showToast("Please select gender."); form.gender.focus(); return false; }
        if (licenseNumber === "") { showToast("Licence number is required."); form.license_number.focus(); return false; }
        if (!licensePattern.test(licenseNumber)) { showToast("Enter valid Driving License (Example: AP0520123456789) with 15 characters."); form.license_number.focus(); return false; }

        return true; // all validations passed
    }

    // Show messages from session if they exist
    window.addEventListener('DOMContentLoaded', () => {
        <?php if(isset($_SESSION['update_success'])): ?>
            showToast("<?php echo $_SESSION['update_success']; ?>", "success");
            <?php unset($_SESSION['update_success']); ?>
        <?php endif; ?>

        <?php if(isset($_SESSION['update_error'])): ?>
            showToast("<?php echo $_SESSION['update_error']; ?>", "danger");
            <?php unset($_SESSION['update_error']); ?>
        <?php endif; ?>
    });
</script>

            <!-- Update Email START -->

            <!-- Update Email END -->

            <!-- Update Password START -->
            <div class="col-md-6">
                <div class="card border">
                    <div class="card-header border-bottom">
                        <h5 class="card-header-title">Update Password</h5>
                        <p class="mb-0 small">Your current email address is <span class="text-primary">example@gmail.com</span></p>
                    </div>
                <form name="passwordForm" id="passwordForm" class="card-body" method="post" action="update_password.php" onsubmit="return validatePasswordForm(event)">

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
                </div>
            </div>
            <!-- Update Password END -->
        </div>
        </div>
        <!-- Tab content 1 END -->
  <script>
function showToast(message, type = "error") {
  const toast = document.createElement("div");
  toast.innerText = message;

  toast.style.position = "fixed";
  toast.style.top = "20px";
  toast.style.center = "20px";
  toast.style.padding = "12px 18px";
  toast.style.color = "#fff";
  toast.style.borderRadius = "6px";
  toast.style.zIndex = "9999";
  toast.style.fontSize = "14px";
  toast.style.boxShadow = "0 2px 6px rgba(0,0,0,0.2)";
  toast.style.backgroundColor = type === "success" ? "#28a745" : "#dc3545";

  document.body.appendChild(toast);

  setTimeout(() => {
    toast.remove();
  }, 3000);
}

async function validatePasswordForm(e){
  e.preventDefault();

  const currentPassword = document.getElementById('currentPassword').value.trim();
  const newPassword = document.getElementById('newPassword').value.trim();
  const confirmPassword = document.getElementById('confirmPassword').value.trim();

  const passwordRegex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&]).{8,}$/;

  if(currentPassword === ''){
    showToast('Current password is required');
    return false;
  }

  const formData = new FormData();
  formData.append('currentPassword',currentPassword);
  formData.append('check_current','1');

  try{
    const response = await fetch('update_password.php',{
      method:'POST',
      body:formData
    });

    const result = await response.text();

    if(result.trim() !== 'Correct'){
      showToast('Incorrect current password');
      return false;
    }

  }catch(error){
    showToast('Error checking password');
    return false;
  }

  if(newPassword === ''){
    showToast('New password is required');
    return false;
  }

  if(!passwordRegex.test(newPassword)){
    showToast('Password must contain: Minimum 8 characters, Uppercase, Lowercase, Number, Special character');
    return false;
  }

  if(newPassword === currentPassword){
    showToast('New password must be different from current password');
    return false;
  }

  if(confirmPassword === ''){
    showToast('Confirm password is required');
    return false;
  }

  if(newPassword !== confirmPassword){
    showToast('New password and confirm password do not match');
    return false;
  }

  const submitData = new FormData();
  submitData.append('currentPassword',currentPassword);
  submitData.append('newPassword',newPassword);
  submitData.append('confirmPassword',confirmPassword);
  submitData.append('changePassword','1');

  try{
    const submitResponse = await fetch('update_password.php',{
      method:'POST',
      body:submitData
    });

    const submitResult = await submitResponse.text();

    if(submitResult.trim() === "Password updated successfully!"){
      showToast(submitResult.trim(), "success");

      setTimeout(() => {
        window.location.href='agent-sign-up.php';
      }, 1500);
    } else {
      showToast(submitResult.trim());
    }

  }catch(error){
    showToast('Error updating password');
  }
}
</script>
        <!-- Tab content 2 START -->
        <div class="tab-pane" id="tab-2">
            <div class="card border mb-4">
                <!-- Card header -->
                <div class="card-header bg-transparent border-bottom">
                    <h5 class="card-header-title">Notification Settings</h5>
                    <p class="mb-0">Figure what you want to be notified about, and unsubscribe from what you don't.</p>
                </div>

                <!-- Form START -->
                <form class="card-body">
                    <!-- Radio -->
                    <div class="mb-4">
                        <label class="form-label">Newsletter *</label>
                        <div class="d-flex gap-4 flex-wrap">
                            <div class="form-check radio-bg-light">
                                <input class="form-check-input" type="radio" name="flexRadioDefault" id="flexRadioDaily" checked="">
                                <label class="form-check-label" for="flexRadioDaily">
                                    Daily
                                </label>
                            </div>
                            <div class="form-check radio-bg-light">
                                <input class="form-check-input" type="radio" name="flexRadioDefault" id="flexRadioDefault2">
                                <label class="form-check-label" for="flexRadioDefault2">
                                    Twice a week
                                </label>
                            </div>
                            <div class="form-check radio-bg-light">
                                <input class="form-check-input" type="radio" name="flexRadioDefault" id="flexRadioDefault3">
                                <label class="form-check-label" for="flexRadioDefault3">
                                    Weekly
                                </label>
                            </div>
                            <div class="form-check radio-bg-light">
                                <input class="form-check-input" type="radio" name="flexRadioDefault" id="flexRadioDefault4">
                                <label class="form-check-label" for="flexRadioDefault4">
                                    Never
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Switch -->
                    <div class="form-check form-switch form-check-md d-flex justify-content-between mb-4">
                        <label class="form-check-label ps-0 pe-4" for="checkPrivacy1">Notify me via email when logging in</label>
                        <input class="form-check-input flex-shrink-0" type="checkbox" id="checkPrivacy1" checked="">
                    </div>

                    <!-- Switch -->
                    <div class="form-check form-switch form-check-md d-flex justify-content-between mb-4">
                        <label class="form-check-label ps-0 pe-4" for="checkPrivacy2">I would like to receive booking assist reminders</label>
                        <input class="form-check-input flex-shrink-0" type="checkbox" id="checkPrivacy2" checked="">
                    </div>

                    <!-- Switch -->
                    <div class="form-check form-switch form-check-md d-flex justify-content-between mb-4">
                        <label class="form-check-label ps-0 pe-4" for="checkPrivacy3">I would like to receive emails about Booking promotions</label>
                        <input class="form-check-input flex-shrink-0" type="checkbox" id="checkPrivacy3" checked="">
                    </div>

                    <!-- Switch -->
                    <div class="form-check form-switch form-check-md d-flex justify-content-between mb-4">
                        <label class="form-check-label ps-0 pe-4" for="checkPrivacy7">I would like to know about information and offers related to my upcoming trip</label>
                        <input class="form-check-input flex-shrink-0" type="checkbox" id="checkPrivacy7" checked="">
                    </div>

                    <!-- Switch -->
                    <div class="form-check form-switch form-check-md d-flex justify-content-between mb-4">
                        <label class="form-check-label ps-0 pe-4" for="checkPrivacy4">Show your profile publicly</label>
                        <input class="form-check-input flex-shrink-0" type="checkbox" id="checkPrivacy4">
                    </div>

                    <!-- Switch -->
                    <div class="form-check form-switch form-check-md d-flex justify-content-between mb-4">
                        <label class="form-check-label ps-0 pe-4" for="checkPrivacy6">Send SMS confirmation for all online payments</label>
                        <input class="form-check-input flex-shrink-0" type="checkbox" id="checkPrivacy6">
                    </div>

                    <!-- Switch -->
                    <div class="form-check form-switch form-check-md d-flex justify-content-between mb-4">
                        <label class="form-check-label ps-0 pe-4" for="checkPrivacy5">Check which device(s) access your account</label>
                        <input class="form-check-input flex-shrink-0" type="checkbox" id="checkPrivacy5" checked="">
                    </div>

                    <!-- Button -->
                    <div class="d-sm-flex justify-content-end">
                        <button type="button" class="btn btn-sm btn-primary me-2 mb-0">Save changes</button>
                        <a href="#" class="btn btn-sm btn-outline-secondary mb-0">Cancel</a>
                    </div>
                </form>
                <!-- Form END -->
            </div>
        </div>
        <!-- Tab content 2 END -->

        <!-- Tab content 3 START -->
        <div class="tab-pane" id="tab-3">
            <div class="row g-4">
                <!-- Security settings START -->
                <div class="col-12">
                    <div class="card border">
                        <div class="card-header border-bottom">
                            <h5 class="card-header-title">Security settings</h5>
                        </div>
                        <div class="card-body">
                            <!-- Two step -->
                            <form class="mb-3">
                                <h6>Two-factor authentication</h6>
                                <label class="form-label">Add a phone number to set up two-factor authentication</label>
                                <input type="text" class="form-control mb-2" placeholder="Enter your mobile number">
                                <button class="btn btn-sm btn-primary mb-0">Send Code</button>
                            </form>
                        </div>
                    </div>
                </div>
                <!-- Security settings END -->

                <!-- Linked account START -->
                <div class="col-lg-6">
                    <div class="card border rounded-3">
                        <!-- Card header -->
                        <div class="card-header border-bottom">
                            <h5 class="card-header-title">Linked account</h5>
                        </div>
                        <!-- Card body START -->
                        <div class="card-body pb-0">
                            <!-- Google -->
                            <div class="position-relative mb-4 d-sm-flex bg-success bg-opacity-10 border border-success p-3 rounded">
                                <!-- Title and content -->
                                <h2 class="fs-1 mb-0 me-3"><i class="fab fa-google text-google-icon"></i></h2>
                                <div>
                                    <div class="position-absolute top-0 start-100 translate-middle bg-white rounded-circle lh-1 h-20px">
                                        <i class="bi bi-check-circle-fill text-success fs-5"></i>
                                    </div>
                                    <h6 class="mb-1">Google</h6>
                                    <p class="mb-1 small">You are successfully connected to your Google account</p>
                                    <!-- Button -->
                                    <button type="button" class="btn btn-sm btn-danger mb-0">Invoke</button>
                                    <a href="#" class="btn btn-sm btn-link text-body mb-0">Learn more</a>
                                </div>
                            </div>

                            <!-- Linkedin -->
                            <div class="mb-4 d-sm-flex border p-3 rounded">
                                <!-- Title and content -->
                                <h2 class="fs-1 mb-0 me-3"><i class="fab fa-linkedin-in text-linkedin"></i></h2>
                                <div>
                                    <h6 class="mb-1">Linkedin</h6>
                                    <p class="mb-1 small">Connect with Linkedin account for a personalized experience</p>
                                    <!-- Button -->
                                    <button type="button" class="btn btn-sm btn-primary mb-0">Connect Linkedin</button>
                                    <a href="#" class="btn btn-sm btn-link text-body mb-0">Learn more</a>
                                </div>
                            </div>

                            <!-- Facebook -->
                            <div class="mb-4 d-sm-flex border p-3 rounded">
                                <!-- Title and content -->
                                <h2 class="fs-1 mb-0 me-3"><i class="fab fa-facebook text-facebook"></i></h2>
                                <div>
                                    <h6 class="mb-1">Facebook</h6>
                                    <p class="mb-1 small">Connect with Facebook account for a personalized experience</p>
                                    <!-- Button -->
                                    <button type="button" class="btn btn-sm btn-primary mb-0">Connect Facebook</button>
                                    <a href="#" class="btn btn-sm btn-link text-body mb-0">Learn more</a>
                                </div>
                            </div>
                        </div>
                        <!-- Card body END -->
                    </div>
                </div>
                <!-- Linked account END -->

                <!-- Social account END -->
                <div class="col-lg-6">
                    <div class="card border rounded-3">
                        <!-- Card header -->
                        <div class="card-header border-bottom">
                            <h5 class="card-header-title">Social media profile</h5>
                        </div>
                        <!-- Card body START -->
                        <div class="card-body">
                            <!-- Facebook username -->
                            <div class="mb-3">
                                <label class="form-label"><i class="fab fa-facebook text-facebook me-2"></i>Enter facebook username</label>
                                <input class="form-control" type="text" value="loristev" placeholder="Enter username">
                            </div>

                            <!-- Twitter username -->
                            <div class="mb-3">
                                <label class="form-label"><i class="bi bi-twitter text-twitter me-2"></i>Enter twitter username</label>
                                <input class="form-control" type="text" value="loristev" placeholder="Enter username">
                            </div>

                            <!-- Instagram username -->
                            <div class="mb-3">
                                <label class="form-label"><i class="fab fa-instagram text-instagram-gradient me-2"></i>Enter instagram username</label>
                                <input class="form-control" type="text" value="loristev" placeholder="Enter username">
                            </div>

                            <!-- Youtube -->
                            <div class="mb-3">
                                <label class="form-label"><i class="fab fa-youtube text-youtube me-2"></i>Add your youtube profile URL</label>
                                <input class="form-control" type="text" value="https://www.youtube.com/in/Booking-05620abc" placeholder="Enter username">
                            </div>

                            <!-- Button -->
                            <div class="d-flex justify-content-end mt-4">
                                <button type="button" class="btn btn-primary mb-0">Save change</button>
                            </div>
                        </div>
                        <!-- Card body END -->
                    </div>
                </div>
                <!-- Social account END -->

                <!-- Active logs START -->
                <div class="col-12">
                    <div class="card border">

                        <!-- Card header -->
                        <div class="card-header border-bottom">
                            <h5 class="card-header-title">Active Logs</h5>
                        </div>

                        <!-- Card body START -->
                        <div class="card-body">
                            <!-- Table START -->
                            <div class="table-responsive border-0">
                                <table class="table align-middle p-4 mb-0 table-hover">

                                    <!-- Table head -->
                                    <thead class="table-light">
                                    <tr>
                                        <th scope="col" class="border-0 rounded-start">Browser</th>
                                        <th scope="col" class="border-0">IP</th>
                                        <th scope="col" class="border-0">Time</th>
                                        <th scope="col" class="border-0 rounded-end">Action</th>
                                    </tr>
                                    </thead>

                                    <!-- Table body START -->
                                    <tbody>
                                    <!-- Table row -->
                                    <tr>
                                        <td> Chrome On Window </td>
                                        <td> 173.238.198.108 </td>
                                        <td> 12 Nov 2021 </td>
                                        <td> <button class="btn btn-sm btn-danger-soft me-1 mb-1 mb-md-0">Sign out</button> </td>
                                    </tr>

                                    <!-- Table row -->
                                    <tr>
                                        <td> Mozilla On Window </td>
                                        <td> 107.222.146.90 </td>
                                        <td> 08 Nov 2021 </td>
                                        <td> <button class="btn btn-sm btn-danger-soft me-1 mb-1 mb-md-0">Sign out</button> </td>
                                    </tr>

                                    <!-- Table row -->
                                    <tr>
                                        <td> Chrome On iMac </td>
                                        <td> 231.213.125.55 </td>
                                        <td> 06 Nov 2021 </td>
                                        <td> <button class="btn btn-sm btn-danger-soft me-1 mb-1 mb-md-0">Sign out</button> </td>
                                    </tr>

                                    <!-- Table row -->
                                    <tr>
                                        <td>Mozilla On Window </td>
                                        <td> 37.242.105.138 </td>
                                        <td> 02 Nov 2021 </td>
                                        <td> <button class="btn btn-sm btn-danger-soft me-1 mb-1 mb-md-0">Sign out</button> </td>
                                    </tr>
                                    </tbody>
                                    <!-- Table body END -->
                                </table>
                            </div>
                            <!-- Table END -->

                            <!-- Active session -->
                            <form class="mt-4">
                                <h6 class="mb-0">Active sessions</h6>
                                <p class="mb-2">Selecting "Sign out" will sign you out from all devices except this one. This can take up to 10 minutes.</p>
                                <button class="btn btn-sm btn-danger mb-0">Sign Out of all devices</button>
                            </form>
                        </div>
                        <!-- Card body END -->
                    </div>
                </div>
                <!-- Active logs END -->
            </div>
        </div>
        <!-- Tab content 3 END -->
        </div>
        </div>
        </div>
        <!-- Tabs Content END -->
        </div>
    </section>
    <!-- =======================
Content END -->

</main>
<!-- **************** MAIN CONTENT END **************** -->

<!-- =======================
Footer START -->
<?php include "f.php" ?>
<!-- =======================
Footer END -->

<!-- Back to top -->
<div class="back-top"></div>

<!-- Bootstrap JS -->
<script src="../assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js"></script>

<!-- Vendors -->
<script src="../assets/vendor/flatpickr/js/flatpickr.min.js"></script>
<script src="../assets/vendor/choices/js/choices.min.js"></script>

<!-- ThemeFunctions -->
<script src="../assets/js/functions.js"></script>

</body>


</html>