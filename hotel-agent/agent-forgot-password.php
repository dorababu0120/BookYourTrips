<?php
session_start();
include "../db.php";
include "../mailer.php";

$toastMessage = "";
$toastType = "danger";
$redirect = false;

if(isset($_POST['reset']))
{
    if(empty($_POST['email'])){
        $toastMessage = "Email is required";
    } else {

        $email = mysqli_real_escape_string($conn, $_POST['email']);

        $query = "SELECT * FROM agentlogin WHERE agentemail='$email' LIMIT 1";
        $result = mysqli_query($conn, $query);

        if(mysqli_num_rows($result) > 0)
        {
            $otp = rand(100000,999999);

            $update = mysqli_query($conn, "UPDATE agentlogin SET otp='$otp' WHERE agentemail='$email'");

            if($update){

                $mailStatus = sendMail($email, "Hotel Agent Password Reset OTP", "Your OTP is: $otp");

                if($mailStatus){
                    $_SESSION['agent_reset_email'] = $email;

                    $toastMessage = "OTP sent successfully";
                    $toastType = "success";
                    $redirect = true; // 👈 important

                } else {
                    $toastMessage = "Failed to send email";
                }

            } else {
                $toastMessage = "Database update failed";
            }

        } else {
            $toastMessage = "Email not registered";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">


<head>
<meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Agent-Forgot Password | BookYourTrips</title>
    <!-- Meta Tags -->
    <meta name="author" content="">
    <meta name="description" content="Discover affordable luxury with our unique stay options. Enjoy lavish resorts, spa retreats, exquisite culinary offerings, quick services, and high security. Experience seamless pampering and unmatched safety for an unforgettable holiday.">
    <meta name="keywords" content="Affordable Luxury Stay At Book Your Trips">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Dark mode -->
    <script>
        const storedTheme = localStorage.getItem('theme')

        const getPreferredTheme = () => {
            if (storedTheme) {
                return storedTheme
            }
            return window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light'
        }

        const setTheme = function (theme) {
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
    <link rel="stylesheet"
          href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&amp;family=Poppins:wght@400;500;700&amp;display=swap">

    <!-- Plugins CSS -->
    <link rel="stylesheet" type="text/css" href="../assets/vendor/font-awesome/css/all.min.css">
    <link rel="stylesheet" type="text/css" href="../assets/vendor/bootstrap-icons/bootstrap-icons.css">

    <!-- Theme CSS -->
    <link rel="stylesheet" type="text/css" href="../assets/css/style.css">

</head>

<body>

<!-- **************** MAIN CONTENT START **************** -->
<main>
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
            window.location.href = "verify-otp.php";
        }, 2500); // wait for toast
    <?php } ?>

});

</script>
<?php } ?>
    <!-- =======================
    Main Content START -->
    <section class="vh-xxl-100">
        <div class="container h-100 d-flex px-0 px-sm-4">
            <div class="row justify-content-center align-items-center m-auto">
                <div class="col-12">
                    <div class="bg-mode shadow rounded-3 overflow-hidden">
                        <div class="row g-0">
                            <!-- Vector Image -->
                            <div class="col-lg-6 d-md-flex align-items-center order-2 order-lg-1">
                                <div class="p-3 p-lg-5">
                                    <img src="../assets/images/element/forgot-pass.svg" alt="">
                                </div>
                                <!-- Divider -->
                                <div class="vr opacity-1 d-none d-lg-block"></div>
                            </div>

                            <!-- Information -->
                            <div class="col-lg-6 order-1">
                                <div class="p-4 p-sm-7">
                                    <!-- Logo -->
                                    <a href="../agentssignin">
                                        <img class="mb-4 h-50px" src="../assets/images/image_bookyourtrips_logo.png"
                                             alt="logo">
                                    </a>
                                    <!-- Title -->
                                    <h1 class="mb-2 h3">Forgot password?</h1>
                                    <p class="mb-sm-0">Enter the email address associated with an account.</p>

                                    <!-- Form START -->
                            
                                        <form class="mt-sm-4 text-start" method="POST" onsubmit="return validateEmail()">
                                        <!-- Email -->
                                        <div class="mb-3">
                                            <label class="form-label">Enter email id</label>
                               <input type="email" class="form-control" name="email" id="email">
                                        </div>

                                        <div class="mb-3 text-center">
                                            <p>Back to <a href="../agentssignin">Sign in</a></p>
                                        </div>

                                        <!-- Button -->
                                        <div class="d-grid">
<button type="submit" name="reset" class="btn btn-primary">
Send OTP
</button>
</div>

                                        <!-- Divider -->
                                        <!-- <div class="position-relative my-4">
                                            <hr>
                                            <p class="small position-absolute top-50 start-50 translate-middle bg-mode px-2">
                                                Or sign in with</p>
                                        </div>

                                        
                                        <div class="vstack gap-3">
                                            <a href="#" class="btn btn-light mb-0"><i
                                                        class="fab fa-fw fa-google text-google-icon me-2"></i>Sign in
                                                with Google</a>
                                            <a href="#" class="btn btn-light mb-0"><i
                                                        class="fab fa-fw fa-facebook-f text-facebook me-2"></i>Sign in
                                                with Facebook</a>
                                        </div> -->

                                        <!-- Copyright -->
                                        <div class="text-primary-hover text-body mt-3 text-center">Copyrights ©2024
                                            Bookyourtrips.com Build by <a style="color:#CD2C22;"
                                                                          href="https://www.bsitsoftware.com/"
                                                                          target="_blank">BSIT Software Services Pvt.
                                                Ltd.</a> All Rights Reserved.
                                        </div>
                                    </form>
<script>
document.querySelector("form").addEventListener("submit", function(e) {

    let emailInput = document.getElementById("email");
    let email = emailInput.value.trim();

    let regex = /^[A-Za-z]{3,}[A-Za-z0-9]*@gail\.com$/;

    if (email === "") {
        showToast("Email is required", "danger");
        e.preventDefault();
        return;
    }

  

    // optional success message before submit
    // showToast("Valid email", "success");
});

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
        delay: 3000   // auto hide after 3 sec
    });

    toast.show();
}
</script>
                                    <!-- Form END -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- =======================
    Main Content END -->

</main>
<!-- **************** MAIN CONTENT END **************** -->

<!-- Back to top -->
<div class="back-top"></div>

<!-- Bootstrap JS -->
<script src="../assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- ThemeFunctions -->
<script src="../assets/js/functions.js"></script>

</body>


</html>