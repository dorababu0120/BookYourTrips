<?php
include "db.php";
session_start();

if (isset($_POST['submit'])) {
    $firstname = $_POST['first-name'];
    $lastname = $_POST['last-name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirmpass = $_POST['confirmpass'];

    // Ensure the inputs are sanitized
    $firstname = mysqli_real_escape_string($conn, $firstname);
    $lastname = mysqli_real_escape_string($conn, $lastname);
    $email = mysqli_real_escape_string($conn, $email);
    $password = mysqli_real_escape_string($conn, $password);
    $confirmpass = mysqli_real_escape_string($conn, $confirmpass);

    // Check if passwords match
    if ($password !== $confirmpass) {
    $_SESSION['toast'] = "Passwords do not match";
    $_SESSION['toast_type'] = "danger";
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
} else {
        // Hash the password using password_hash
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // Check if the email already exists
        $check_query = "SELECT * FROM register WHERE email='$email'";
        $check_result = mysqli_query($conn, $check_query);

        if (mysqli_num_rows($check_result) > 0) {
            $_SESSION['toast'] = "Email already exists";
$_SESSION['toast_type'] = "danger";
header("Location: " . $_SERVER['PHP_SELF']);
exit();
        } else {
            mysqli_begin_transaction($conn);

            // Insert into register table
            $sql_register = "INSERT INTO register (firstname, lastname, email, password) VALUES ('$firstname','$lastname','$email', '$hashedPassword')";

            if (mysqli_query($conn, $sql_register)) {
                // Get the last inserted ID for the user
                $user_id = mysqli_insert_id($conn);

                // Insert into location table
                $sql_location = "INSERT INTO location (register_id, origin, destination, distance, duration, TripDate, TripTime, Returndate, ReturnTime, RouteType, SelectedHours) 
                                 VALUES ('$user_id', 'HYDERABAD', 'DELHI', '573', '9 hours 32 mins', '1990-08-15', '12:00 PM', '1990-08-15', '12:00 PM', 'oneway','1 hr 20 km')";

                if (mysqli_query($conn, $sql_location)) {
                    mysqli_commit($conn);
                  $_SESSION['toast'] = "Registration successful";
$_SESSION['toast_type'] = "success";
header("Location: sign-in.php");
exit();
                } else {
                    mysqli_rollback($conn);
                 $_SESSION['toast'] = "Registration failed";
$_SESSION['toast_type'] = "danger";
header("Location: " . $_SERVER['PHP_SELF']);
exit();
                    error_log("Registration failed (location insert): " . mysqli_error($conn));
                }
            } else {
                mysqli_rollback($conn);
                 $_SESSION['toast'] = "Registration failed";
    $_SESSION['toast_type'] = "danger";

    error_log("Registration failed (register insert): " . mysqli_error($conn));

    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
            }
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
    <title>User Sign-Up | BookYourTrips</title>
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
    <link rel="shortcut icon" href="assets/images/image_bookyourtrips_logo.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">


    <!-- Google Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com/">
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&amp;family=Poppins:wght@400;500;700&amp;display=swap">

    <!-- Plugins CSS -->
    <link rel="stylesheet" type="text/css" href="assets/vendor/font-awesome/css/all.min.css">
    <link rel="stylesheet" type="text/css" href="assets/vendor/bootstrap-icons/bootstrap-icons.css">

    <!-- Theme CSS -->
    <link rel="stylesheet" type="text/css" href="assets/css/style.css">

</head>
<style>
    .new-col {
        display: flex;
        justify-content: space-between;
    }

    .form-group {
        flex: 1;
        margin-right: 10px;
    }

    .form-group:last-child {
        margin-right: 0;
    }

    .form-label {
        display: block;
        margin-bottom: 5px;
    }

    .form-control {
        width: 100%;
        box-sizing: border-box;
    }

</style>
<body>

<!-- **************** MAIN CONTENT START **************** -->
<main>
    <!-- <script>
        function validateform() {
            var firstName = document.myform["first-name"].value;
            var lastName = document.myform["last-name"].value;
            var email = document.myform.email.value;
            var password = document.myform.password.value;
            var confirmpass = document.myform.confirmpass.value;

            var namePattern = /^[A-Za-z]{4,}$/;

            // Validate first name
            if (!namePattern.test(firstName)) {
                alert("First name must contain only alphabetic characters and be at least 4 letters long");
                return false;
            }

            // Validate last name
            if (!namePattern.test(lastName)) {
                alert("Last name must contain only alphabetic characters and be at least 4 letters long");
                return false;
            }

            // Validate email
            if (email == null || email === "") {
                alert("This email value is required");
                return false;
            } else if (!/^[A-Za-z._\-0-9]*[@][A-Za-z]*[\.][a-z]{2,4}$/.test(email)) {
                alert("Invalid email format");
                return false;
            } else if (!/^([a-z0-9._-]+)@([a-z0-9-]+)\.([a-z]{2,4})(\.[a-z]{2,4})?$/.test(email)) {
                alert("Invalid email format");
                return false;
            } else if (!email.endsWith("@gmail.com")) {
                alert("Email must be a Gmail address");
                return false;
            }

            // Validate password
            if (password.length < 6) {
                alert("Password must be at least 6 characters long");
                return false;
            } else if (!/[!@#$%^&*()_+\-=[\]{};':"\\|,.<>/?A-Za-z]/.test(password)) {
                alert("Password must contain at least one special character");
                return false;
            } else if (!/[A-Z]/.test(password)) {
                alert("Password must contain at least one uppercase letter");
                return false;
            } else if (!/[a-z]/.test(password)) {
                alert("Password must contain at least one lowercase letter");
                return false;
            } else if (!/\d/.test(password)) {
                alert("Password must contain at least one number");
                return false;
            }

            // Validate confirm password
            if (confirmpass !== password) {
                alert("Passwords do not match");
                return false;
            }

            return true;
        }
    </script> -->
    <script>
function validateform() {

    var firstName = document.myform["first-name"].value.trim();
    var lastName = document.myform["last-name"].value.trim();
    var email = document.myform.email.value.trim();
    var password = document.myform.password.value.trim();
    var confirmpass = document.myform.confirmpass.value.trim();

    var namePattern = /^[A-Za-z\s]{4,}$/;
    var emailPattern = /^[a-zA-Z]{3}[a-zA-Z0-9._%+-]*@gmail\.com$/;
    var passwordPattern = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*#?&]).{6,}$/;

    // First name validation
    if (!namePattern.test(firstName)) {
         showToast("First name must contain only letters and minimum 4 characters", "danger");
        return false;
    }

    // Last name validation
    if (!namePattern.test(lastName)) {
         showToast("Last name must contain only letters and minimum 4 characters", "danger");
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
         showToast("Password must contain:\n- Minimum 6 characters\n- One uppercase letter\n- One lowercase letter\n- One number\n- One special character", "danger");
        return false;
    }

    // Confirm password empty
    if (confirmpass === "") {
         showToast("Please enter confirm password", "danger");
        return false;
    }

    // Password match
    if (password !== confirmpass) {
         showToast("Passwords do not match", "danger");
        return false;
    }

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
                                    <img src="assets/images/element/signin.svg" alt="">
                                </div>
                                <!-- Divider -->
                                <div class="vr opacity-1 d-none d-lg-block"></div>
                            </div>

                            <!-- Information -->
                            <div class="col-lg-6 order-1">
                                <div class="p-4 p-sm-6">
                                    <!-- Logo -->
                                    <a href="index">
                                        <img class="h-50px mb-4" src="assets/images/image_bookyourtrips_logo.png" alt="logo">
                                    </a>
                                    <!-- Title -->
                                    <h1 class="mb-2 h3">Create new account</h1>
                                    <p class="mb-0">Already a member?<a href="sign-in.php"> Log in</a></p>

                                    <!-- Form START -->
                                    <form class="mt-4 text-start" method="POST" name="myform" onsubmit="return validateform()">
                                        <div class="mb-3 new-col">
                                            <div class="form-group">
                                                <label class="form-label" for="first-name">First Name</label>
                                                <input type="text" name="first-name" id="first-name" placeholder="First Name" class="form-control">
                                            </div>
                                            <div class="form-group">
                                                <label class="form-label" for="last-name">Last Name</label>
                                                <input type="text" name="last-name" id="last-name" placeholder="Last Name" class="form-control">
                                            </div>
                                        </div>

                                        <!-- Email -->
                                        <div class="mb-3">
                                            <label class="form-label">Enter email id</label>
                                            <input type="email" name="email" placeholder="example@gmail.com" class="form-control">
                                        </div>
                                        <!-- Password -->
                                        <div class="mb-3 position-relative">
                                            <label class="form-label">Enter password</label>
                                            <input class="form-control fakepassword" type="password" placeholder="Passwod" name="password" id="psw-input">
                                            <span class="position-absolute top-50 end-0 translate-middle-y p-0 mt-3">
                                                <i class="fakepasswordicon fas fa-eye-slash cursor-pointer p-2"></i>
                                            </span>
                                        </div>
                                        <!-- Confirm Password -->
                                        <div class="mb-3">
                                            <label class="form-label">Confirm Password</label>
                                            <input type="password" name="confirmpass" placeholder="Confirm Passwod" class="form-control">
                                        </div>
                                        <!-- Remember me -->
                                        <div class="mb-3">
                                            <input type="checkbox" class="form-check-input" id="rememberCheck">
                                            <label class="form-check-label" for="rememberCheck" required>Keep me signed in</label>
                                        </div>
                                        <!-- Button -->
                                        <div><button type="submit" name="submit" class="btn btn-primary w-100 mb-0">Sign up</button></div>

                                        <!-- Divider -->
                                        <!-- <div class="position-relative my-4">
                                            <hr>
                                            <p class="small position-absolute top-50 start-50 translate-middle bg-mode px-1 px-sm-2">Or sign in with</p>
                                        </div> -->

                                        <!-- Google and facebook button -->
                                        <!-- <div class="vstack gap-3">
                                            <a href="#" class="btn btn-light mb-0"><i class="fab fa-fw fa-google text-google-icon me-2"></i>Sign in with Google</a>
                                            <a href="#" class="btn btn-light mb-0"><i class="fab fa-fw fa-facebook-f text-facebook me-2"></i>Sign in with Facebook</a>
                                        </div> -->

                                        <!-- Copyright -->
                                        <div class="text-primary-hover text-body mt-3 text-center">
                                            Copyrights ©2024 Bookyourtrips.com Build by  <a style="color:#CD2C22;" href="https://www.bsitsoftware.com/" target="_blank">BSIT Software Services Pvt. Ltd.</a> All Rights Reserved.  </div>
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
<script src="assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js"></script>

<!-- ThemeFunctions -->
<script src="assets/js/functions.js"></script>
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
        showToast("<?php echo $_SESSION['toast']; ?>", "<?php echo $_SESSION['toast_type']; ?>");
    }, 300);
});
</script>
<?php unset($_SESSION['toast']); endif; ?>

</body>


</html>