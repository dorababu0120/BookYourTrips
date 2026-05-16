<?php
session_start();
include('db.php');

// if (isset($_POST['Login'])) {
//     $usermail = mysqli_real_escape_string($conn, $_POST['usemail']);
//     $userpass = mysqli_real_escape_string($conn, $_POST['password']);

//     $select = mysqli_query($conn, "SELECT * FROM register WHERE email = '$usermail'");
//     if (!$select) {
//         die("Query failed: " . mysqli_error($conn));
//     }

//     $row = mysqli_fetch_array($select);

//     if ($row) {
//         // Verify the password using password_verify
//         if (password_verify($userpass, $row['password'])) {
//             $_SESSION["email"] = $row['email'];
//             $_SESSION["user_id"] = $row['userid'];

//             //  header("Location: index");
//             header("Location: Profile.php");
            
//             exit();
//         } else {
//             echo '<script type="text/javascript">';
//             echo 'alert("Invalid email or password")';
//             echo '</script>';
//         }
//     } else {
//         echo '<script type="text/javascript">';
//         echo 'alert("Invalid email or password")';
//         echo '</script>';
//     }
// }
if (isset($_POST['Login'])) {

    $usermail = trim($_POST['usemail']);
    $userpass = trim($_POST['password']);

    // Empty validation
    if ($usermail == "" || $userpass == "") {
   $_SESSION['toast'] = "Email and Password are required";
$_SESSION['toast_type'] = "danger";
header("Location: " . $_SERVER['PHP_SELF']);
exit();
}
    else {

        $usermail = mysqli_real_escape_string($conn, $usermail);
        $userpass = mysqli_real_escape_string($conn, $userpass);

        $select = mysqli_query($conn, "SELECT * FROM register WHERE email='$usermail'");

       if(mysqli_num_rows($select) > 0){

    $row = mysqli_fetch_assoc($select);

    if(password_verify($userpass, $row['password'])){

        //  UserStatus check add cheyyandi
        if($row['UserStatus'] == 'Active'){

            $_SESSION["email"] = $row['email'];
            $_SESSION["user_id"] = $row['userid'];

          $_SESSION['toast'] = "Login successful";
$_SESSION['toast_type'] = "success";

header("Location: profile");
exit();
        } 
       else {
    $_SESSION['toast'] = "Your account is inactive. Please contact admin";
    $_SESSION['toast_type'] = "danger";
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

}else{
    $_SESSION['toast'] = "Incorrect password";
    $_SESSION['toast_type'] = "danger";
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

}else{
    $_SESSION['toast'] = "Email not registered";
    $_SESSION['toast_type'] = "danger";
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}
    }
}
?>



<!DOCTYPE html>
<html lang="en">


<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>User Sign-In | BookYourTrips</title>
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

<body>

<!-- **************** MAIN CONTENT START **************** -->
<main>

    <!-- =======================
Main Content START -->
    <section class="vh-xxl-100">
        <div class="container h-100 d-flex px-0 px-sm-4">
            <div class="row justify-content-center align-items-center m-auto">
                <div class="col-12">
                    <div class="bg-mode shadow rounded-3 overflow-hidden">
                        <div class="row g-0">
                            <!-- Vector Image -->
                            <div class="col-lg-6 d-flex align-items-center order-2 order-lg-1">
                                <div class="p-3 p-lg-5">
                                    <img src="assets/images/element/signin.svg" alt="">
                                </div>
                                <!-- Divider -->
                                <div class="vr opacity-1 d-none d-lg-block"></div>
                            </div>

                            <!-- Information -->
                            <div class="col-lg-6 order-1">
                                <div class="p-4 p-sm-7">
                                    <!-- Logo -->
                                    <a href="index">
                                        <img class="h-50px mb-4" src="assets/images/image_bookyourtrips_logo.png" alt="logo">
                                    </a>
                                    <!-- Title -->
                                    <h1 class="mb-2 h3">Welcome back</h1>
                                    <p class="mb-0">New here?<a href="sign-up.php"> Create an account</a></p>

                                    <!-- Form START -->
                                    <form class="mt-4 text-start" method="POST" name="loginForm" onsubmit="return validateLogin()">
                                        <!-- Email -->
                                        <div class="mb-3">
                                            <label class="form-label">Enter email id</label>
                                            <input type="email" name="usemail" placeholder="example@gmail.com" class="form-control">
                                        </div>
                                        <!-- Password -->
                                        <div class="mb-3 position-relative">
                                            <label class="form-label">Enter password</label>
                                            <input class="form-control fakepassword" name="password" placeholder="Password" type="password" id="psw-input">
                                            <span class="position-absolute top-50 end-0 translate-middle-y p-0 mt-3">
                                                <i class="fakepasswordicon fas fa-eye-slash cursor-pointer p-2"></i>
                                            </span>
                                        </div>
                                        <!-- Remember me -->
                                        <div class="mb-3 d-sm-flex justify-content-between">
                                            <div>
                                                <input type="checkbox" class="form-check-input" id="rememberCheck">
                                                <label class="form-check-label" for="rememberCheck" required >Remember me?</label>
                                            </div>
                                            <a href="forgot-password.php">Forgot password?</a>
                                        </div>
                                        <!-- Button -->
                                        <div><button type="submit" name="Login" class="btn btn-primary w-100 mb-0">Login</button></div>

                                        <!-- Divider -->
                                        <!-- <div class="position-relative my-4">
                                            <hr>
                                            <p class="small bg-mode position-absolute top-50 start-50 translate-middle px-2">Or sign in with</p>
                                        </div> -->

                                        <!-- Google and facebook button -->
                                        <!-- <div class="vstack gap-3">
                                            <a href="#" class="btn btn-light mb-0"><i class="fab fa-fw fa-google text-google-icon me-2"></i>Sign in with Google</a>
                                            <a href="#" class="btn btn-light mb-0"><i class="fab fa-fw fa-facebook-f text-facebook me-2"></i>Sign in with Facebook</a>
                                        </div> -->

                                        <!-- Copyright -->
                                        <div class="text-primary-hover text-body mt-3 text-center">
                                            Copyrights ©2024 Bookyourtrips.com Build by  <a style="color:#CD2C22;" href="https://www.bsitsoftware.com/" target="_blank">BSIT Software Services Pvt. Ltd.</a> All Rights Reserved.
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
<script>
function validateLogin(){

var email=document.forms["loginForm"]["usemail"].value.trim();
var password=document.forms["loginForm"]["password"].value.trim();

if(email==""){
 showToast("Email is required", "danger");
return false;
}

if(password==""){
 showToast("Password is required", "danger");
return false;
}

return true;
}
</script>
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