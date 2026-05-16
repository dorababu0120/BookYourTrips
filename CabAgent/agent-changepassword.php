<?php
session_start();
include('../db.php');

if (!isset($_SESSION['agent_id'])) {
    header("Location: ../agentssignin");
    exit();
}

$agent_id = $_SESSION['agent_id'];
$driverId = $agent_id;

// Fetch current password
$sql = "SELECT * FROM driver WHERE id='$driverId'";
$result = mysqli_query($conn, $sql);

if (!$result) {
    $_SESSION['toast'] = "Error fetching user data";
    $_SESSION['toast_type'] = "danger";
    header("Location: ../agentssignin.php");
    exit();
}

$row = mysqli_fetch_assoc($result);
$storedPassword = $row['Password'];
mysqli_free_result($result);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <title>Agent Change Password - BookYourTrips</title>

    <!-- Meta Tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="author" content="">
    <meta name="description" content="Update your password securely as an agent. Ensure the security of your account and maintain control over your booking information with our easy password change process.">
    <meta name="Keyword" content="book your cab">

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
    <link rel="stylesheet" type="text/css" href="../assets/vendor/apexcharts/css/apexcharts.css">
    <link rel="stylesheet" type="text/css" href="../assets/vendor/choices/css/choices.min.css">

    <!-- Theme CSS -->
    <link rel="stylesheet" type="text/css" href="../assets/css/style.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/blueimp-md5/2.19.0/js/md5.min.js"></script>

</head>

<body>

    <!-- Header START -->
    <header class="navbar-light header-sticky">

        <!-- Logo Nav START -->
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
Contact form and vector START -->
        <section class="pt-0 pt-lg-5">
            <div class="container">
                <div class="row g-4 g-lg-5 align-items-center">

                    <!-- Contact form START -->
                    <div class="col-lg-12">
                        <div class="card bg-light p-4">

                            <!-- Card header -->
                            <div class="card-header bg-light p-0 pb-3">
                                <h3 class="mb-0">Change Password</h3>
                            </div>

<script>
var storedPassword = "<?php echo $storedPassword; ?>";
</script>

<!-- ===================================Script Start=========================== -->

<script>

    function checkImmediatePassword(val) {
        if (val.trim() === "") return;
        if (md5(val.trim()) !== storedPassword) {
            showToast("Incorrect current password", "danger");
            document.getElementById("currentpswd").value = "";
            document.getElementById("currentpswd").focus();
        }
    }

    async function validateForm(e) {
        e.preventDefault();

        var currentPassword = document.getElementById("currentpswd").value.trim();
        var newPassword = document.getElementById("newpassword").value.trim();
        var confirmPassword = document.getElementById("conpassword").value.trim();

        var passwordRegex = /^(?=.*[A-Z])(?=.*[0-9])(?=.*[!@#$%^&*]).{8,}$/;

        if (currentPassword == "") {
            showToast("Current password is required", "danger");
            return false;
        }

        if (md5(currentPassword) !== storedPassword) {
            showToast("Incorrect current password", "danger");
            return false;
        }

        if (newPassword == "") {
            showToast("New password is required", "danger");
            return false;
        }

        if (newPassword === currentPassword) {
            showToast("New password cannot be same as current password", "danger");
            return false;
        }

        if (!passwordRegex.test(newPassword)) {
            showToast("Password must contain minimum 8 characters, one capital letter, one number and one special character", "danger");
            return false;
        }

        if (confirmPassword == "") {
            showToast("Confirm password is required", "danger");
            return false;
        }

        if (newPassword != confirmPassword) {
            showToast("New password and confirm password do not match", "danger");
            return false;
        }

        // AJAX submission
        const formData = new FormData();
        formData.append('currentpswd', currentPassword);
        formData.append('newpassword', newPassword);
        formData.append('conpassword', confirmPassword);
        formData.append('changePassword', '1');

        try {
            const response = await fetch('agent_update_password.php', {
                method: 'POST',
                body: formData
            });
            const result = await response.text();

            if (result.trim() === "Password updated successfully!") {
                showToast(result.trim(), "success");
                setTimeout(function() {
                    window.location.href = '../agentssignin.php';
                }, 1500);
            } else {
                showToast(result.trim(), "danger");
            }
        } catch (error) {
            showToast("Error updating password", "danger");
        }

        return false;
    }
</script>
<!-- ===================================Script End=========================== -->

                            
                            <!-- Card body START -->
                            <div class="card-body p-0">
                                <form class="row g-4" method="POST" id="passwordForm" onsubmit="return validateForm(event)">

<div class="col-md-12">
<label class="form-label">Current password</label>
<input class="form-control" type="password" name="currentpswd" id="currentpswd" placeholder="Enter current password" onblur="checkImmediatePassword(this.value)">
</div>

<div class="col-md-12">
<label class="form-label">Enter new password</label>
<input class="form-control fakepassword" name="newpassword" type="password" id="newpassword" placeholder="Enter new password">
</div>

<div class="col-md-12">
<label class="form-label">Confirm new password</label>
<input class="form-control" type="password" name="conpassword" id="conpassword" placeholder="Confirm new password">
</div>

<div class="col-12">
<button class="btn btn-dark mb-0" name="changePassword" type="submit">Update Password</button>
</div>

</form>
                            </div>
                            <!-- Card body END -->
                        </div>
                    </div>
                    <!-- Contact form END -->
                </div>
            </div>
        </section>
        <!-- =======================
Contact form and vector END -->

    </main>
    <!-- **************** MAIN CONTENT END **************** -->

    <!-- =======================
Footer START -->
    <?php include "agent_f.php" ?>
    <!-- =======================
Footer END -->

    <!-- Back to top -->
    <div class="back-top"></div>

    <!-- Bootstrap JS -->
    <script src="../assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Vendors -->
    <script src="../assets/vendor/apexcharts/js/apexcharts.min.js"></script>
    <script src="../assets/vendor/choices/js/choices.min.js"></script>

    <!-- ThemeFunctions -->
    <script src="../assets/js/functions.js"></script>
    <div class="toast-container position-fixed top-0 start-50 translate-middle-x p-3">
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
 
    toastEl.classList.remove('text-bg-danger','text-bg-success');
 
    if (type === "success") {
        toastEl.classList.add('text-bg-success');
    } else {
        toastEl.classList.add('text-bg-danger');
    }
 
    toastBody.innerText = message;
 
    var toast = new bootstrap.Toast(toastEl);
    toast.show();
}
</script>
<?php if(isset($_SESSION['toast'])): ?>
<script>
document.addEventListener("DOMContentLoaded", function () {
    setTimeout(function () {
        showToast(<?php echo json_encode($_SESSION['toast']); ?>, "<?php echo $_SESSION['toast_type']; ?>");
    }, 300);
});
</script>
<?php unset($_SESSION['toast']); endif; ?>

</body>


</html>




