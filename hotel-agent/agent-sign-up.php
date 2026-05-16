<?php
include "../db.php";

function toast($message, $type = 'danger', $redirect = null, $delay = 1500) {
    echo "<script>
        function showToastPHP() {
            const toastEl = document.getElementById('liveToast');
            const toastBody = document.getElementById('toastMessage');
            toastEl.classList.remove('text-bg-success','text-bg-danger');
            toastEl.classList.add('".($type === 'success' ? 'text-bg-success' : 'text-bg-danger')."');
            toastBody.innerText = '".addslashes($message)."';
            const toast = new bootstrap.Toast(toastEl);
            toast.show();
            ".($redirect ? "setTimeout(()=>{ window.location.href='$redirect'; }, $delay);" : "")."
        }
        window.addEventListener('DOMContentLoaded', showToastPHP);
    </script>";
}

if (isset($_POST['submit'])) {
    $firstname = mysqli_real_escape_string($conn, $_POST['full-name']);
    $agentemail = mysqli_real_escape_string($conn, $_POST['email']);
    $agentpassword = mysqli_real_escape_string($conn, $_POST['password']);
    $agentconfirmpass = mysqli_real_escape_string($conn, $_POST['confirmpass']);
    $hashedPassword = md5($agentpassword);

    $check_query = "SELECT * FROM agentlogin WHERE agentemail='$agentemail'";
    $check_result = mysqli_query($conn, $check_query);

    if (mysqli_num_rows($check_result) > 0) {
        toast("Email already exists", "danger");
    } else if ($agentpassword != $agentconfirmpass) {
        toast("Passwords do not match", "danger");
    } else {
        mysqli_begin_transaction($conn);
        $sql_register = "INSERT INTO agentlogin (username, agentemail, password) VALUES ('$firstname', '$agentemail', '$hashedPassword')";
        if (mysqli_query($conn, $sql_register)) {
            mysqli_commit($conn);
            toast("Successfully Registered", "success", "../agentssignin", 2000);
        } else {
            mysqli_rollback($conn);
            toast("Registration failed", "danger");
            error_log("Registration failed: " . mysqli_error($conn));
        }
    }
    mysqli_close($conn);
}
?>
<!DOCTYPE html>
<html lang="en">


<head>
<meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Agent-Sign-Up | BookYourTrips</title>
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
<script>
function showToast(message, type = "danger") {
    const toastEl = document.getElementById('liveToast');
    const toastBody = document.getElementById('toastMessage');

    toastEl.classList.remove('text-bg-success', 'text-bg-danger');
    toastEl.classList.add(type === 'success' ? 'text-bg-success' : 'text-bg-danger');
    toastBody.innerText = message;

    const toast = new bootstrap.Toast(toastEl);
    toast.show();
}

function validateform() {
    var firstName = document.myform["first-name"].value.trim();
    var email = document.myform.email.value.trim();
    var password = document.myform.password.value.trim();
    var confirmpass = document.myform.confirmpass.value.trim();

    // Patterns
    var namePattern = /^[A-Za-z]{4,}$/;
    var emailPattern = /^[A-Za-z]{3,}[A-Za-z0-9._-]*@gmail\.com$/;
    var passwordPattern = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{6,}$/;

    // First Name validation
    if (firstName === "") {
        showToast("First name is required", "danger");
        return false;
    }
    if (!namePattern.test(firstName)) {
        showToast("First name must contain only alphabets and minimum 4 letters", "danger");
        return false;
    }

    // Email validation
    if (email === "") {
        showToast("Email is required", "danger");
        return false;
    }
    if (!emailPattern.test(email)) {
        showToast("Email must start with at least 3 letters and end with @gmail.com", "danger");
        return false;
    }

    // Password validation
    if (password === "") {
        showToast("Password is required", "danger");
        return false;
    }
    if (!passwordPattern.test(password)) {
        showToast(
            "Password must contain:\n" +
            "- Minimum 6 characters\n" +
            "- One uppercase letter\n" +
            "- One lowercase letter\n" +
            "- One number\n" +
            "- One special character (@$!%*?&)", 
            "danger"
        );
        return false;
    }

    // Confirm password validation
    if (confirmpass === "") {
        showToast("Please enter confirm password", "danger");
        return false;
    }
    if (password !== confirmpass) {
        showToast("Passwords do not match", "danger");
        return false;
    }

    // If all validations pass
    showToast("Form validated successfully!", "success");
    return true;
}
</script>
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
                                    <img src="../assets/images/element/signin.svg" alt="">
                                </div>
                                <!-- Divider -->
                                <div class="vr opacity-1 d-none d-lg-block"></div>
                            </div>
<div class="toast-container position-fixed top-0 start-50 translate-middle-x p-3">
    <div id="liveToast" class="toast align-items-center text-bg-danger border-0">
        <div class="d-flex">
            <div class="toast-body" id="toastMessage"></div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    </div>
</div>
                            <!-- Information -->
                            <div class="col-lg-6 order-1">
                                <div class="p-4 p-sm-6">
                                    <!-- Logo -->
                                    <a>
                                        <img class="h-50px mb-4" src="../assets/images/image_bookyourtrips_logo.png"
                                             alt="logo">
                                    </a>
                                    <!-- Title -->
                                    <h1 class="mb-2 h3">Create New Hotel Agent</h1>
                                    <p class="mb-0">Already a member?<a href="../agentssignin"> Log in</a></p>

                                    <!-- Form START -->
                                    <form class="mt-4 text-start" method="POST" name="myform"
                                          onsubmit="return validateform()">
                                        <div class="mb-3">
                                            <label class="form-label" for="first-name">Full Name</label>
                                            <input type="text" name="full-name" id="first-name" placeholder="Full Name" class="form-control">
                                        </div>
                                        <!-- Email -->
                                        <div class="mb-3">
                                            <label class="form-label">Enter email id</label>
                                            <input type="email" class="form-control" name="email"
                                                   placeholder="example@gmail.com">
                                        </div>
                                        <!-- Password -->
                                        <div class="mb-3 position-relative">
                                            <label class="form-label">Enter password</label>
                                            <input class="form-control fakepassword" type="password"
                                                   placeholder="Passwod" name="password" id="psw-input">
                                            <span class="position-absolute top-50 end-0 translate-middle-y p-0 mt-3">
											<i class="fakepasswordicon fas fa-eye-slash cursor-pointer p-2"></i>
										</span>
                                        </div>
                                        <!-- Confirm Password -->
                                        <div class="mb-3">
                                            <label class="form-label">Confirm Password</label>
                                            <input type="password" name="confirmpass" placeholder="Confirm Passwod"
                                                   class="form-control">
                                        </div>
                                        <!-- Remember me -->
                                        <div class="mb-3">
                                            <input type="checkbox" class="form-check-input" id="rememberCheck">
                                            <label class="form-check-label" for="rememberCheck">Keep me signed
                                                in</label>
                                        </div>
                                        <!-- Button -->
                                        <div>
                                            <button type="submit" name="submit" class="btn btn-primary w-100 mb-0">Sign
                                                up
                                            </button>
                                        </div>

                                        <!-- Divider -->
                                        <!-- <div class="position-relative my-4">
                                            <hr>
                                            <p class="small position-absolute top-50 start-50 translate-middle bg-mode px-1 px-sm-2">
                                                Or sign in with</p>
                                        </div> -->

                                        <!-- Google and facebook button -->
                                        <!-- <div class="vstack gap-3">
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