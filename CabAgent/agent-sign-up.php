<?php
session_start();
include "../db.php";

if (isset($_POST['Agentsubmit'])) {
    $firstname = $_POST['first-name'];
    $lastname = $_POST['last-name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirmpass = $_POST['confirmpass'];

    // Fetching the driver's email for comparison
    $driver_email_query = "SELECT Email FROM driver";
    $driver_email_result = mysqli_query($conn, $driver_email_query);
    $driver_emails = array();
    while ($row = mysqli_fetch_assoc($driver_email_result)) {
        $driver_emails[] = $row['Email'];
    }

    // Check if the entered email matches any driver's email
    if (in_array($email, $driver_emails)) {
        $_SESSION['toast'] = "This email is already used.";
        $_SESSION['toast_type'] = "danger";
        header("Location: agent-sign-up.php");
        exit();
    } else {
        $check_query = "SELECT * FROM register WHERE email='$email'";
        $check_result = mysqli_query($conn, $check_query);

        if (mysqli_num_rows($check_result) > 0) {
            $_SESSION['toast'] = "Email already exists in general records.";
            $_SESSION['toast_type'] = "danger";
            header("Location: agent-sign-up.php");
            exit();
        } else {
            if ($password != $confirmpass) {
                $_SESSION['toast'] = "Passwords do not match.";
                $_SESSION['toast_type'] = "danger";
                header("Location: agent-sign-up.php");
                exit();
            } else {
                // Hashing the password using MD5
                $hashedPassword = md5($password);

                mysqli_begin_transaction($conn);

                $sql_register = "INSERT INTO driver (FirstName,LastName,Email, Password) VALUES ('$firstname','$lastname','$email', '$hashedPassword')";
                if (mysqli_query($conn, $sql_register)) {
                    mysqli_commit($conn);
                    $_SESSION['toast'] = "Agent Registration successful! Please log in.";
                    $_SESSION['toast_type'] = "success";
                    header("Location: ../agentssignin.php");
                    exit();
                } else {
                    mysqli_rollback($conn);
                    $_SESSION['toast'] = "Registration failed. Please try again.";
                    $_SESSION['toast_type'] = "danger";
                    header("Location: agent-sign-up.php");
                    exit();
                }
            }
        }
    }
}
?>


<!DOCTYPE html>
<html lang="en">


<head>
    <title>Agent Sign Up - BookYourTrips </title>

    <!-- Meta Tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="author" content="">
    <meta name="description" content="Join as an agent and start earning. Sign up to manage properties, attract customers, and grow your business. Start your journey with our simple agent sign-up process.">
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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">


    <!-- Google Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com/">
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&amp;family=Poppins:wght@400;500;700&amp;display=swap">

    <!-- Plugins CSS -->
    <link rel="stylesheet" type="text/css" href="../assets/vendor/font-awesome/css/all.min.css">
    <link rel="stylesheet" type="text/css" href="../assets/vendor/bootstrap-icons/bootstrap-icons.css">

    <!-- Theme CSS -->
    <link rel="stylesheet" type="text/css" href="../assets/css/style.css">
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

</head>

<body>

    <!-- **************** MAIN CONTENT START **************** -->
    <main>
        <script>
function validateform() {

    var firstName = document.myform["first-name"].value.trim();
    var lastName = document.myform["last-name"].value.trim();
    var email = document.myform.email.value.trim();
    var password = document.myform.password.value;
    var confirmpass = document.myform.confirmpass.value;

    var namePattern = /^[A-Za-z]{4,}$/;

    // First name required
    if (firstName === "") {
        showToast("First name is required", "danger");
        document.myform["first-name"].focus();
        return false;
    }

    // First name validation
    if (!namePattern.test(firstName)) {
        showToast("First name must contain only alphabetic characters and be at least 4 letters long", "danger");
        document.myform["first-name"].focus();
        return false;
    }

    // Last name required
    if (lastName === "") {
        showToast("Last name is required", "danger");
        document.myform["last-name"].focus();
        return false;
    }

    // Last name validation
    if (!namePattern.test(lastName)) {
        showToast("Last name must contain only alphabetic characters and be at least 4 letters long", "danger");
        document.myform["last-name"].focus();
        return false;
    }

    // Email required
    if (email === "") {
        showToast("Email is required", "danger");
        document.myform.email.focus();
        return false;
    }

    // Email validation
    if (!/^[A-Za-z][A-Za-z._\-0-9]*@[A-Za-z]+\.[a-z]{2,4}$/.test(email)) {
        showToast("Invalid Email Format", "danger");
        document.myform.email.focus();
        return false;
    }

    if (!email.endsWith("@gmail.com")) {
        showToast("Email must be a Gmail address", "danger");
        document.myform.email.focus();
        return false;
    }

    // Password required
    if (password === "") {
        showToast("Password is required", "danger");
        document.myform.password.focus();
        return false;
    }

    // Password validations
    if (password.length < 6) {
        showToast("Password must be at least 6 characters long", "danger");
        document.myform.password.focus();
        return false;
    }

    if (!/[!@#$%^&*(),.?":{}|<>]/.test(password)) {
        showToast("Password must contain at least one special character", "danger");
        document.myform.password.focus();
        return false;
    }

    if (!/[A-Z]/.test(password)) {
        showToast("Password must contain at least one uppercase letter", "danger");
        document.myform.password.focus();
        return false;
    }

    if (!/[a-z]/.test(password)) {
        showToast("Password must contain at least one lowercase letter", "danger");
        document.myform.password.focus();
        return false;
    }

    if (!/\d/.test(password)) {
        showToast("Password must contain at least one number", "danger");
        document.myform.password.focus();
        return false;
    }

    // Confirm password required
    if (confirmpass === "") {
        showToast("Confirm password is required", "danger");
        document.myform.confirmpass.focus();
        return false;
    }

    // Password match check
    if (password !== confirmpass) {
        showToast("Password does not match", "danger");
        document.myform.confirmpass.focus();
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
                                        <img src="../assets/images/element/signin.svg" alt="">
                                    </div>
                                    <!-- Divider -->
                                    <div class="vr opacity-1 d-none d-lg-block"></div>
                                </div>

                                <!-- Information -->
                                <div class="col-lg-6 order-1">
                                    <div class="p-4 p-sm-6">
                                        <!-- Logo -->
                                        <a href="">
                                            <img class="h-50px mb-4" src="../assets/images/image_bookyourtrips_logo.png" alt="logo">
                                        </a>
                                        <!-- Title -->
                                        <h1 class="mb-2 h3">Create Agent account</h1>
                                        <p class="mb-0">Already a member?<a href="../agentssignin"> Log in</a></p>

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
                                            </div>
                                            <!-- Confirm Password -->
                                            <div class="mb-3">
                                                <label class="form-label">Confirm Password</label>
                                                <input type="password" name="confirmpass" placeholder="Confirm Passwod" class="form-control">
                                            </div>
                                            <!-- Remember me -->
                                            <div class="mb-3">
                                                <input type="checkbox" class="form-check-input" id="rememberCheck">
                                                <label class="form-check-label" for="rememberCheck">Keep me signed in</label>
                                            </div>
                                            <!-- Button -->
                                            <div><button type="submit" name="Agentsubmit" class="btn btn-primary w-100 mb-0">Sign up</button></div>

                                            <!-- Divider -->
                                            <div class="position-relative my-4">
                                                <hr>
                                                <p class="small position-absolute top-50 start-50 translate-middle bg-mode px-1 px-sm-2">Or sign in with</p>
                                            </div>

                                            <!-- Google and facebook button -->
                                            <div class="vstack gap-3">
                                                <a href="#" class="btn btn-light mb-0"><i class="fab fa-fw fa-google text-google-icon me-2"></i>Sign in with Google</a>
                                                <a href="#" class="btn btn-light mb-0"><i class="fab fa-fw fa-facebook-f text-facebook me-2"></i>Sign in with Facebook</a>
                                            </div>

                                            <!-- Copyright -->
                                            <!-- <div class="text-primary-hover text-body mt-3 text-center"> Copyrights ©2023 Booking. Build by <a href="" class="text-body"></a>. </div> -->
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

    <!-- ThemeFunctions -->
    <script src="../assets/js/functions.js"></script>
    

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
</body>
</html>