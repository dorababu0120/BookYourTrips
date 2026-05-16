<?php
session_start();
include "db.php";

if (isset($_POST['signme'])) {
    $user1 = mysqli_real_escape_string($conn, $_POST['email']);
    $pass = mysqli_real_escape_string($conn, $_POST['password']);

    // Hash the password before using it in the query
    $hashedPass = md5($pass);

    $select = mysqli_query($conn, "SELECT * FROM agentlogin WHERE agentemail = '$user1' AND password = '$hashedPass'");

    $row = mysqli_fetch_array($select);

    if ($row) {
        $_SESSION["agentemail"] = $row['agentemail'];
        header("Location: hotel-agent/agent-dashboard");
        exit();
    } else {
        $_SESSION['toast'] = "Invalid email or password";
        $_SESSION['toast_type'] = "danger";
        header("Location: agentssignin");
        exit();
    }
}
?>
<?php
if (isset($_POST['DriverLogin'])) {
    include "db.php";

    $email = $_POST['email'];
    $password = $_POST['password'];

    $register_check_sql = "SELECT * FROM register WHERE email = '$email'";
    $register_check_result = mysqli_query($conn, $register_check_sql);

    if ($register_check_result && mysqli_num_rows($register_check_result) > 0) {
        $_SESSION['toast'] = "This email is already Used.";
        $_SESSION['toast_type'] = "danger";
        header("Location: agentssignin");
        exit();
    }

    $sql = "SELECT * FROM driver WHERE Email = '$email'";
    $result = mysqli_query($conn, $sql);

    if ($result) {
        $num = mysqli_num_rows($result);

        if ($num > 0) {
            $row = mysqli_fetch_assoc($result);

            // Assuming passwords are stored using MD5 hashing
            if (md5($password) === $row['Password']) {
                // Check if agent status is active
                if ($row['AgentStatus'] == 'Active') {
                    $_SESSION['agent_id'] = $row['id'];
                    header('Location: CabAgent/agent-index');
                    exit();
                } else {
                    $_SESSION['toast'] = "Your account is inactive. Please contact admin";
                    $_SESSION['toast_type'] = "danger";
                    header("Location: agentssignin");
                    exit();
                }
            } else {
                $_SESSION['toast'] = "Invalid Email or Password";
                $_SESSION['toast_type'] = "danger";
                header("Location: agentssignin");
                exit();
            }
        } else {
            $_SESSION['toast'] = "Invalid Email or Password";
            $_SESSION['toast_type'] = "danger";
            header("Location: agentssignin");
            exit();
        }
    } else {
        $_SESSION['toast'] = "Invalid Details";
        $_SESSION['toast_type'] = "danger";
        header("Location: agentssignin");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">


<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Agent Sign In Hotels & Cabs | BookYourTrips</title>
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
    <link rel="stylesheet" type="text/css" href="assets/vendor/tiny-slider/tiny-slider.css">
    <link rel="stylesheet" type="text/css" href="assets/vendor/glightbox/css/glightbox.css">
    <link rel="stylesheet" type="text/css" href="assets/vendor/flatpickr/css/flatpickr.min.css">
    <link rel="stylesheet" type="text/css" href="assets/vendor/choices/css/choices.min.css">
    <link rel="stylesheet" type="text/css" href="assets/vendor/nouislider/nouislider.css">


    <!-- Theme CSS -->
    <link rel="stylesheet" type="text/css" href="assets/css/style.css">

</head>
<style>
    .options {
        margin-bottom: 3px;
        border-bottom: 1px solid grey;
        background-color: red;

    }

    .ms-0 {
        margin-left: 19px !important;
    }

    .micon {
        min-width: 40px;
        width: 40px;
        height: 40px;
        color: #888ef1
    }

    .heading {
        font-size: 13px;
        font-weight: 600;
    }

    .para {
        font-size: 11px;
        font-weight: 500;
    }

    .tns-nav [data-nav] {
        display: none;
    }

    .tns-controls [data-controls=next] {
        right: 0;
        display: none;
    }
</style>

<body class="has-navbar-mobile">
<!-- Header START -->
<header class="navbar-light header-sticky">
    <!-- Logo Nav START -->
    <nav class="navbar navbar-expand-xl">
        <div class="container">
            <!-- Logo START -->
            <a class="navbar-brand" href="index">
                <img class="light-mode-item navbar-brand-item" src="assets/images/image_bookyourtrips_logo.png" alt="logo" style="margin-top:-10px;">
                <img class="dark-mode-item navbar-brand-item" src="assets/images/image_bookyourtrips_logo.png" alt="logo">

            </a>
            <!-- Logo END -->
            <!-- Nav category menu START -->
            <div class="navbar-collapse collapse" id="navbarCategoryCollapse">
                <ul class="navbar-nav navbar-nav-scroll nav-pills-primary-soft text-center  p-2 p-xl-0">
                    <!-- Nav item Hotel -->
                    <li class="nav-item"> <a class="nav-link" href="index"><i class="fa-solid fa-hotel me-2"></i>Hotel</a> </li>

                    <!-- Nav item Flight -->
                    <li class="nav-item"> <a class="nav-link" href="flight"><i class="fa-solid fa-plane me-2"></i>Flight</a> </li>

                    <!-- Nav item Tour -->
                    <li class="nav-item"> <a class="nav-link" href="tour"><i class="fa-solid fa-globe-americas me-2"></i>Tour</a> </li>

                    <!-- Nav item hotels -->
                    <li class="nav-item"> <a class="nav-link " href="cab"><i class="fa-solid fa-car me-2"></i>Cab</a></li>
                    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                    <li class="nav-item dropdown dropdown-fullwidth">
                        <a class="nav-link dropdown-toggle" href="#" id="hotelMenu" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Find a hotel</a>
                        <div class="dropdown-menu" aria-labelledby="hotelMenu">
                            <div class="container">
                                <div class="row g-4 justify-content-between p-lg-3">
                                    <!-- Destination -->
                                    <div class="col-lg-5">
                                        <h6 class="mb-3"><i class="bi bi-pin-map-fill text-primary me-2"></i>Destination</h6>
                                        <hr class="my-2">
                                        <div class="row">
                                            <div class="col-lg-6">
                                                <ul class="list-unstyled">
                                                    <li> <a class="dropdown-item" href="#">New York</a> </li>
                                                    <li> <a class="dropdown-item" href="#">California</a> </li>
                                                    <li> <a class="dropdown-item" href="#">New Jersey</a> </li>
                                                    <li> <a class="dropdown-item" href="#">Canada</a> </li>
                                                    <li> <a class="dropdown-item" href="#">Las vegas</a> </li>
                                                </ul>
                                            </div>

                                            <div class="col-lg-6">
                                                <ul class="list-unstyled">
                                                    <li> <a class="dropdown-item" href="#">London</a> </li>
                                                    <li> <a class="dropdown-item" href="#">Singapore</a> </li>
                                                    <li> <a class="dropdown-item" href="#">Malaysia</a> </li>
                                                    <li> <a class="dropdown-item" href="#">manhattan</a> </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Hotel type -->
                                    <div class="col-lg-3">
                                        <h6 class="mb-3"><i class="bi bi-list-ul text-primary me-2"></i>Hotel type</h6>
                                        <hr class="my-2">
                                        <ul class="list-unstyled">
                                            <li> <a class="dropdown-item" href="#">All</a> </li>
                                            <li> <a class="dropdown-item" href="#">Hotels</a> </li>
                                            <li> <a class="dropdown-item" href="#">Villas</a> </li>
                                            <li> <a class="dropdown-item" href="#">Palace</a> </li>
                                            <li> <a class="dropdown-item" href="#">Resorts</a> </li>
                                            <li> <a class="dropdown-item" href="#">Restaurants</a> </li>
                                        </ul>
                                    </div>

                                    <!-- Category -->
                                    <div class="col-lg-3">
                                        <h6 class="mb-3"><i class="bi bi-grid-3x3-gap text-primary me-2"></i>Category</h6>
                                        <hr class="my-2">
                                        <ul class="list-unstyled">
                                            <li> <a class="dropdown-item" href="#"><i class="fa-solid fa-umbrella-beach fa-fw me-2"></i>Beach</a> </li>
                                            <li> <a class="dropdown-item" href="#"><i class="fa-solid fa-city fa-fw me-2"></i>City</a> </li>
                                            <li> <a class="dropdown-item" href="#"><i class="fa-solid fa-spa fa-fw me-2"></i>Spa</a> </li>
                                            <li> <a class="dropdown-item" href="#"><i class="fa-solid fa-mountain-sun fa-fw me-2"></i>Wildlife</a> </li>
                                            <li> <a class="dropdown-item" href="#"><i class="fa-solid fa-golf-ball-tee fa-fw me-2"></i>Golf</a> </li>
                                            <li> <a class="dropdown-item" href="#"><i class="fa-solid fa-gopuram fa-fw me-2"></i>Heritage</a> </li>
                                        </ul>
                                    </div>
                                    <?php
                                    // Check if the user is logged in
                                    $userLoggedIn = isset($_SESSION['user_id']);

                                    // Conditionally render based on the user's login status
                                    if ($userLoggedIn) {
                                        // User is logged in, do not display the promotional card
                                        $displayStyle = 'style="display: none;"'; // Hide the card
                                    } else {
                                        // User is not logged in, display the promotional card
                                        $displayStyle = ''; // Display the card
                                    }
                                    ?>
                                    <!-- Action box -->
                                    <div class="col-12" <?php echo $displayStyle; ?>>
                                        <div class="card overflow-hidden" style="background-image:url(assets/images/bg/05.jpg); background-position: center left; background-size: cover;">
                                            <div class="bg-overlay bg-dark opacity-5"></div>
                                            <div class="card-body d-lg-flex justify-content-between align-items-center position-relative z-index-9">
                                                <!-- Meta -->
                                                <div class="mb-3 mb-lg-0">
                                                    <h5 class="text-white">Enjoy Great Times with us</h5>
                                                    <ul class="list-inline">
                                                        <li class="list-inline-item text-white me-2"> <i class="bi bi-patch-check-fill me-1"></i>Get 1000 bonus points on every stay</li>
                                                        <li class="list-inline-item text-white me-2"> <i class="bi bi-patch-check-fill me-1"></i>Earn through Dec 15</li>
                                                        <li class="list-inline-item text-white"> <i class="bi bi-patch-check-fill me-1"></i>Redeem for free night and more</li>
                                                    </ul>
                                                </div>
                                                <!-- Button -->
                                                <a href="sign-in" class="btn btn-white mb-0">Register Now</a>
                                            </div>
                                        </div>
                                    </div>


                                </div>
                            </div>
                        </div>
                    </li>

                    <?php
                    if (!isset($_SESSION['user_id'])) {
                        echo '
                    <li class="nav-item"> <a class="nav-link active" href="agentssignin">Listings</a></li>';
                    }
                    ?>
                    <li class="nav-item"> <a class="nav-link" href="contact">Contact us</a></li>
                </ul>


            </div>

            <!-- Nav category menu END -->
            <!-- Responsive navbar toggler -->
            <button class="navbar-toggler ms-auto ms-sm-0 p-0 p-sm-2" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse" aria-controls="navbarCollapse" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-animation">
                        <span></span>
                        <span></span>
                        <span></span>
                    </span>
                <span class="d-none d-sm-inline-block small">Menu</span>
            </button>

            <!-- Responsive category toggler -->
            <button class="navbar-toggler ms-sm-auto mx-3 me-md-0 p-0 p-sm-2" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCategoryCollapse" aria-controls="navbarCategoryCollapse" aria-expanded="false" aria-label="Toggle navigation">
                <i class="bi bi-grid-3x3-gap-fill fa-fw"></i><span class="d-none d-sm-inline-block small">Category</span>
            </button>

            <!-- Main navbar START -->
            <div class="navbar-collapse collapse" id="navbarCollapse">
                <ul class="navbar-nav navbar-nav-scroll me-auto">

                </ul>
            </div>
            <!-- Main navbar END -->

            <!-- Nav category menu END -->

            <!-- Profile and Notification START -->
            <ul class="nav flex-row align-items-center list-unstyled ms-xl-auto">

                <!-- Notification dropdown START -->

                <!-- Profile and Notification START -->
                <ul class="nav flex-row align-items-center list-unstyled ms-xl-auto">




                    <!-- Notification dropdown START -->
                   

                    <!-- Notification dropdown END -->

                    <!-- Profile dropdown START -->
                    <?php
                    if (isset($_SESSION['user_id'])) {
                        echo '
        <li class="nav-item ms-3 dropdown">
             <!-- Avatar -->
              

                <ul class="dropdown-menu dropdown-animation dropdown-menu-end shadow pt-3" aria-labelledby="profileDropdown">
                    <!-- Profile info -->
                    <li class="px-3 mb-3">
                        <div class="d-flex align-items-center">
                            <!-- Avatar -->
                           
                          
                        </div>
                    </li>

                    <!-- Links -->
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="Profile"><i class="bi bi-person fa-fw me-2"></i>Profile</a></li>
                    <li><a class="dropdown-item" href="hotel-myBookings"><i class="bi bi-bookmark-check fa-fw me-2"></i>My Bookings</a></li>
                    <li><a class="dropdown-item" href="hotel-wishlist"><i class="bi bi-heart fa-fw me-2"></i>My Wishlist</a></li>
                    
                    <li><a class="dropdown-item bg-danger-soft-hover" href="logout"><i class="bi bi-power fa-fw me-2"></i>Sign Out</a></li>
                    <li><hr class="dropdown-divider"></li>
    
                    <!-- Dark mode options START -->
                   <li>
                            <div class="nav-pills-primary-soft theme-icon-active d-flex justify-content-between align-items-center p-2 pb-0">
                                <span>Mode:</span>
                                <button type="button" class="btn btn-link nav-link text-primary-hover mb-0 p-0" data-bs-theme-value="light" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Light">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-sun fa-fw mode-switch" viewBox="0 0 16 16">
                                        <path d="M8 11a3 3 0 1 1 0-6 3 3 0 0 1 0 6zm0 1a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM8 0a.5.5 0 0 1 .5.5v2a.5.5 0 0 1-1 0v-2A.5.5 0 0 1 8 0zm0 13a.5.5 0 0 1 .5.5v2a.5.5 0 0 1-1 0v-2A.5.5 0 0 1 8 13zm8-5a.5.5 0 0 1-.5.5h-2a.5.5 0 0 1 0-1h2a.5.5 0 0 1 .5.5zM3 8a.5.5 0 0 1-.5.5h-2a.5.5 0 0 1 0-1h2A.5.5 0 0 1 3 8zm10.657-5.657a.5.5 0 0 1 0 .707l-1.414 1.415a.5.5 0 1 1-.707-.708l1.414-1.414a.5.5 0 0 1 .707 0zm-9.193 9.193a.5.5 0 0 1 0 .707L3.05 13.657a.5.5 0 0 1-.707-.707l1.414-1.414a.5.5 0 0 1 .707 0zm9.193 2.121a.5.5 0 0 1-.707 0l-1.414-1.414a.5.5 0 0 1 .707-.707l1.414 1.414a.5.5 0 0 1 0 .707zM4.464 4.465a.5.5 0 0 1-.707 0L2.343 3.05a.5.5 0 1 1 .707-.707l1.414 1.414a.5.5 0 0 1 0 .708z"/>
                                        <use href="#"></use>
                                    </svg>
                                </button>
                                <button type="button" class="btn btn-link nav-link text-primary-hover mb-0 p-0" data-bs-theme-value="dark" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Dark">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-moon-stars fa-fw mode-switch" viewBox="0 0 16 16">
                                        <path d="M6 .278a.768.768 0 0 1 .08.858 7.208 7.208 0 0 0-.878 3.46c0 4.021 3.278 7.277 7.318 7.277.527 0 1.04-.055 1.533-.16a.787.787 0 0 1 .81.316.733.733 0 0 1-.031.893A8.349 8.349 0 0 1 8.344 16C3.734 16 0 12.286 0 7.71 0 4.266 2.114 1.312 5.124.06A.752.752 0 0 1 6 .278zM4.858 1.311A7.269 7.269 0 0 0 1.025 7.71c0 4.02 3.279 7.276 7.319 7.276a7.316 7.316 0 0 0 5.205-2.162c-.337.042-.68.063-1.029.063-4.61 0-8.343-3.714-8.343-8.29 0-1.167.242-2.278.681-3.286z"/>
                                        <path d="M10.794 3.148a.217.217 0 0 1 .412 0l.387 1.162c.173.518.579.924 1.097 1.097l1.162.387a.217.217 0 0 1 0 .412l-1.162.387a1.734 1.734 0 0 0-1.097 1.097l-.387 1.162a.217.217 0 0 1-.412 0l-.387-1.162A1.734 1.734 0 0 0 9.31 6.593l-1.162-.387a.217.217 0 0 1 0-.412l1.162-.387a1.734 1.734 0 0 0 1.097-1.097l.387-1.162zM13.863.099a.145.145 0 0 1 .274 0l.258.774c.115.346.386.617.732.732l.774.258a.145.145 0 0 1 0 .274l-.774.258a1.156 1.156 0 0 0-.732.732l-.258.774a.145.145 0 0 1-.274 0l-.258-.774a1.156 1.156 0 0 0-.732-.732l-.774-.258a.145.145 0 0 1 0-.274l.774-.258c.346-.115.617-.386.732-.732L13.863.1z"/>
                                        <use href="#"></use>
                                    </svg>
                                </button>
                                <button type="button" class="btn btn-link nav-link text-primary-hover mb-0 p-0 active" data-bs-theme-value="auto" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Auto">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-circle-half fa-fw mode-switch" viewBox="0 0 16 16">
                                        <path d="M8 15A7 7 0 1 0 8 1v14zm0 1A8 8 0 1 1 8 0a8 8 0 0 1 0 16z"/>
                                        <use href="#"></use>
                                    </svg>
                                </button>
                            </div>
                            </li>
                            <!-- Dark mode options END-->
                        </ul>
                    </li>';
                    } else {
                        echo '
        <!-- Booking form dropdown START -->
                            <div class="nav-item dropdown form-control-bg-light" >
                                <!-- Stay button -->
                                <a class="btn btn-sm btn-primary mb-0" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false" data-bs-auto-close="outside">
                                    Sign up/Login <i class="fa-solid fa-angle-down"></i>
                                </a>
    
                                <!-- Form START -->
                                <div class="dropdown-menu dropdown-animation dropdown-menu-end dropdown-menu-size-m p-0 mt-2" style="width:10px;">
                                    <!-- Card START -->
                                    <div class="card">
                                        <!-- Card header -->
                                        <div class="card-header border-bottom">
                                            <h6 class="mb-0">Select Your Login </h6>
                                        </div>
    
                                        <!-- Card body -->
                                        <div class="card-body">
                                            <div class="row g-3">
                                                <!-- Buttons -->
                                                <div class="col-12 text-start">
                                                <div class="options">
                                                <a href="sign-in" class="">												
                                                    <div class="bg-body d-flex rounded-0 p-0t">
                    <h3 class="micon"><i class="fa-solid fa-user"></i></h3>
                    <div class="ms-0">
                        <h1 class="heading">Customer Login</h1>
                        <p class="mb-0 para">Login & check bookings</p>
                    </div>
                </div></a>	</div>
                <div class="options">
                                                <a href="sign-in" class="">												
                                                    <div class="bg-body d-flex rounded-0 p-0t">
                    <h3 class="micon"><i class="fa-solid fa-suitcase"></i></h3>
                    <div class="ms-0">
                        <h1 class="heading">Corporate Travel</h1>
                        <p class="mb-0 para">Login & corporate account</p>
                    </div>
                </div></a>	</div>
                <div class="options">
                                                <a href="agentssignin" class="">												
                                                    <div class="bg-body d-flex rounded-0 p-0t">
                    <h3 class="micon"><i class="fa-solid fa-headset"></i></h3>
                    <div class="ms-0">
                        <h1 class="heading">Agent Login</h1>
                        <p class="mb-0 para">Login your hotel-agent account</p>
                    </div>
                </div></a>	</div>
                <div class="options">
                                                <a href="sign-up" class="">												
                                                    <div class="bg-body d-flex rounded-0 p-0t">
                    <h3 class="micon"><i class="fa-solid fa-ticket"></i></h3>
                    <div class="ms-0 ">
                        <h1 class="heading">My Booking</h1>
                        <p class="mb-0 para">Manage your booking here</p>
                    </div>
                </div></a>	</div>
                
                                                    
                                                    
                                                </div>
                    
                                            </div>	
                                        </div>
                                    </div>
                                    <!-- Card END -->
                                </div>
                                <!-- Form END -->
                            </div>
                            <!-- Booking form dropdown END -->';
                    }
                    ?>

                    <!-- Profile dropdown END -->
                </ul>
                <!-- Profile and Notification START -->

        </div>
    </nav>
    <!-- Logo Nav END -->
</header>
<!-- Header END -->
<!-- **************** MAIN CONTENT START **************** -->
<main>
    <!-- =======================
    Tabs START -->
    <section class="py-0">
        <div class="container">
            <!-- Tabs START -->
            <div class="row justify-content-center">
                <div class="col-12 col-md-6 col-lg-4">
                    <!-- Outer tabs START -->
                    <ul class="nav nav-pills nav-justified nav-responsive bg-primary bg-opacity-10 rounded p-2" id="tour-pills-tab" role="tablist">
                        <!-- Tab item -->
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active mb-0" id="tour-pills-tab-1" data-bs-toggle="pill" data-bs-target="#tour-pills-tab1" type="button" role="tab" aria-controls="tour-pills-tab1" aria-selected="true">Hotel Agent</button>
                        </li>
                        <!-- Tab item -->
                        <li class="nav-item" role="presentation">
                            <button class="nav-link mb-0" id="tour-pills-tab-2" data-bs-toggle="pill" data-bs-target="#tour-pills-tab2" type="button" role="tab" aria-controls="tour-pills-tab2" aria-selected="false">Cab Agent</button>
                        </li>
                        <!-- Commented out tab items -->
                        <!--
                        <li class="nav-item" role="presentation">
                            <button class="nav-link mb-0" id="tour-pills-tab-3" data-bs-toggle="pill" data-bs-target="#tour-pills-tab3" type="button" role="tab" aria-controls="tour-pills-tab3" aria-selected="false">Flight Agent</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link mb-0" id="tour-pills-tab-4" data-bs-toggle="pill" data-bs-target="#tour-pills-tab4" type="button" role="tab" aria-controls="tour-pills-tab4" aria-selected="false">Tour Agent</button>
                        </li>
                        -->
                    </ul>
                    <!-- Outer tabs END -->
                </div>
            </div>
            <!-- Tabs END -->
        </div>
    </section>

    <!-- =======================
    Tabs END -->
    <!-- =======================
Tabs-content START -->
    <section class="pt-4 pt-md-5">
        <div class="container">

            <div class="row g-4 g-md-5">
                <!-- Tabs Content START -->
                <div class="col-xl-12">
                    <!-- Outer tabs contents START -->
                    <div class="tab-content mb-0" id="tour-pills-tabContent">

                        <!-- Content item START -->
                        <div class="tab-pane fade show active" id="tour-pills-tab1" role="tabpanel" aria-labelledby="tour-pills-tab-1">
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
                                                        <a>
                                                            <img class="h-50px mb-4" src="assets/images/image_bookyourtrips_logo.png"
                                                                 alt="logo">
                                                        </a>
                                                        <!-- Title -->
                                                        <h1 class="mb-2 h3">Welcome back Hotel Agent</h1>
                                                        <p class="mb-0">New here?<a href="hotel-agent/agent-sign-up"> Create an account</a></p>

                                                        <!-- Form START -->

                                                        <!-- <form class="mt-4 text-start" action="" method="post"> -->
                                                            <form class="mt-4 text-start" action="" method="post" name="hotelAgentForm" onsubmit="return validateHotelAgent()">
                                                            <!-- Email -->
                                                            <div class="mb-3">
                                                                <label class="form-label">Enter email id</label>
                                                                <input type="email" class="form-control" name="email"
                                                                       placeholder="example@gmail.com">
                                                            </div>
                                                            <!-- Password -->
                                                            <div class="mb-3 position-relative">
                                                                <label class="form-label">Enter password</label>
                                                                <input class="form-control fakepassword" type="password" id="psw-input"
                                                                       name="password" placeholder="Pasword">
                                                                <span class="position-absolute top-50 end-0 translate-middle-y p-0 mt-3">
                                                <i class="fakepasswordicon fas fa-eye-slash cursor-pointer p-2"></i>
                                            </span>
                                                            </div>
                                                            <!-- Remember me -->
                                                            <div class="mb-3 d-sm-flex justify-content-between">
                                                                <div>
                                                                    <input type="checkbox" class="form-check-input" id="rememberCheck">
                                                                    <label class="form-check-label" for="rememberCheck">Remember me?</label>
                                                                </div>
                                                                <a href="hotel-agent/agent-forgot-password">Forgot password?</a>
                                                            </div>
                                                            <!-- Button -->
                                                            <div>
                                                                <button type="submit" class="btn btn-primary w-100 mb-0" name="signme">
                                                                    Login
                                                                </button>
                                                            </div>
                                                        </form>
                                                        <!-- Divider -->
                                                        <!-- <div class="position-relative my-4">
                                                            <hr>
                                                            <p class="small bg-mode position-absolute top-50 start-50 translate-middle px-2">
                                                                Or sign in with</p>
                                                        </div> -->

                                                        <!-- Google and facebook button -->
                                                        <!-- <div class="vstack gap-3">
                                                            <a href="#" class="btn btn-light mb-0"><i
                                                                        class="fab fa-fw fa-google text-google-icon me-2"></i>Sign in with
                                                                Google</a>
                                                            <a href="#" class="btn btn-light mb-0"><i
                                                                        class="fab fa-fw fa-facebook-f text-facebook me-2"></i>Sign in with
                                                                Facebook</a>
                                                        </div> -->

                                                        <!-- Copyright -->
                                                        <div class="text-primary-hover text-body mt-3 text-center">Copyrights ©2024
                                                            Bookyourtrips.com Build by <a style="color:#CD2C22;"
                                                                                          href="https://www.bsitsoftware.com/"
                                                                                          target="_blank">BSIT Software Services Pvt.
                                                                Ltd.</a> All Rights Reserved.
                                                        </div>

                                                        <!-- Form END -->
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Content item END -->
                         <script>
function validateHotelAgent(){

var email = document.forms["hotelAgentForm"]["email"].value.trim();
var password = document.forms["hotelAgentForm"]["password"].value.trim();

if(email == ""){
showToast("Email is required", "danger");
document.forms["hotelAgentForm"]["email"].focus();
return false;
}

if(password == ""){
showToast("Password is required", "danger");
document.forms["hotelAgentForm"]["password"].focus();
return false;
}

return true;

}

function validateCabAgent(){

var email = document.forms["cabAgentForm"]["email"].value.trim();
var password = document.forms["cabAgentForm"]["password"].value.trim();

if(email == ""){
showToast("Email is required", "danger");
document.forms["cabAgentForm"]["email"].focus();
return false;
}

if(password == ""){
showToast("Password is required", "danger");
document.forms["cabAgentForm"]["password"].focus();
return false;
}

return true;

}


</script>

                        <!-- Content item START -->
                        <div class="tab-pane fade" id="tour-pills-tab2" role="tabpanel" aria-labelledby="tour-pills-tab-2">
                            <div class="container h-100 d-flex px-0 px-sm-4">
                                <div class="row justify-content-center align-items-center m-auto">
                                    <div class="col-12">
                                        <div class="bg-mode shadow rounded-3 overflow-hidden">
                                            <div class="row g-0">
                                                <!-- Vector Image -->
                                                <div class="col-lg-6 d-flex align-items-center order-2 order-lg-1">
                                                    <div class="p-3 p-lg-5">
                                                        <!-- <img src="../assets/images/element/signin.svg" alt=""> -->
                                                        <img src="assets/images/CabDriver/Bookyoutrips_driver_signin.png" alt="Bookyoutrips_driver_signin">
                                                    </div>
                                                    <!-- Divider -->
                                                    <div class="vr opacity-1 d-none d-lg-block"></div>
                                                </div>

                                                <!-- Information -->
                                                <div class="col-lg-6 order-1">
                                                    <div class="p-4 p-sm-7">
                                                        <!-- Logo -->
                                                        <a href="">
                                                            <img class="h-50px mb-4" src="assets/images/image_bookyourtrips_logo.png" alt="logo">
                                                        </a>
                                                        <!-- Title -->
                                                        <h1 class="mb-2 h3">Welcome back Cab Agent</h1>
                                                        <p class="mb-0">New here?<a href="CabAgent/Agent-sign-up"> Create an account</a></p>

                                                        <!-- Form START -->

                                                         <form class="mt-4 text-start" action="" method="post" name="cabAgentForm" onsubmit="return validateCabAgent()">
                                                            <!-- Email -->
                                                            <div class="mb-3">
                                                                <label class="form-label">Enter email id</label>
                                                                <input type="email" class="form-control" name="email" placeholder="example@gmail.com">
                                                            </div>
                                                            <!-- Password -->
                                                            <div class="mb-3 position-relative">
                                                                <label class="form-label">Enter password</label>
                                                                <input class="form-control fakepassword" type="password" id="psw-input" name="password" placeholder="Pasword">
                                                                <span class="position-absolute top-50 end-0 translate-middle-y p-0 mt-3">
											<i class="fakepasswordicon  cursor-pointer p-2"></i>
										</span>
                                                            </div>
                                                            <!-- Remember me -->
                                                            <div class="mb-3 d-sm-flex justify-content-between">
                                                                <div>
                                                                    <input type="checkbox" class="form-check-input" id="rememberCheck">
                                                                    <label class="form-check-label" for="rememberCheck">Remember me?</label>
                                                                </div>
                                                                <a href="CabAgent/agent-forgot-password.php">Forgot password?</a>
                                                            </div>
                                                            <!-- Button -->
                                                            <div><button type="submit" class="btn btn-primary w-100 mb-0" name="DriverLogin">Login</button></div>
                                                        </form>
                                                        <!-- Divider -->
                                                      <!-- Copyright -->
                                                      <div class="text-primary-hover text-body mt-3 text-center">Copyrights ©2024
                                                            Bookyourtrips.com Build by <a style="color:#CD2C22;"
                                                                                          href="https://www.bsitsoftware.com/"
                                                                                          target="_blank">BSIT Software Services Pvt.
                                                                Ltd.</a> All Rights Reserved.
                                                        </div>
                                                        <!-- Form END -->
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Content item END -->

                        <!-- Content item START -->
                        <div class="tab-pane fade" id="tour-pills-tab3" role="tabpanel" aria-labelledby="tour-pills-tab-3">
                            <div class="container h-100 d-flex px-0 px-sm-4">
                                <div class="row justify-content-center align-items-center m-auto">
                                    <div class="col-12">
                                        <div class="bg-mode shadow rounded-3 overflow-hidden">
                                            <div class="row g-0">
                                                <!-- Vector Image -->
                                                <div class="col-lg-6 d-flex align-items-center order-2 order-lg-1">
                                                    <div class="p-3 p-lg-5">
                                                        <img src="../assets/images/element/signin.svg" alt="">
                                                    </div>
                                                    <!-- Divider -->
                                                    <div class="vr opacity-1 d-none d-lg-block"></div>
                                                </div>

                                                <!-- Information -->
                                                <div class="col-lg-6 order-1">
                                                    <div class="p-4 p-sm-7">
                                                        <!-- Logo -->
                                                        <a href="admin-admin-sign-in">
                                                            <img class="h-50px mb-4" src="../assets/images/image_bookyourtrips_logo.png"
                                                                 alt="logo">
                                                        </a>
                                                        <!-- Title -->
                                                        <h1 class="mb-2 h3">Welcome back Agent</h1>
                                                        <p class="mb-0">New here?<a href="agent-sign-up"> Create an account</a></p>

                                                        <!-- Form START -->

                                                        <form class="mt-4 text-start" action="" method="post">
                                                            <!-- Email -->
                                                            <div class="mb-3">
                                                                <label class="form-label">Enter email id</label>
                                                                <input type="email" class="form-control" name="email"
                                                                       placeholder="example@gmail.com">
                                                            </div>
                                                            <!-- Password -->
                                                            <div class="mb-3 position-relative">
                                                                <label class="form-label">Enter password</label>
                                                                <input class="form-control fakepassword" type="password" id="psw-input"
                                                                       name="password" placeholder="Pasword">
                                                                <span class="position-absolute top-50 end-0 translate-middle-y p-0 mt-3">
											<i class="fakepasswordicon  cursor-pointer p-2"></i>
										</span>
                                                            </div>
                                                            <!-- Remember me -->
                                                            <div class="mb-3 d-sm-flex justify-content-between">
                                                                <div>
                                                                    <input type="checkbox" class="form-check-input" id="rememberCheck">
                                                                    <label class="form-check-label" for="rememberCheck">Remember me?</label>
                                                                </div>
                                                                <a href="agent-forgot-password">Forgot password?</a>
                                                            </div>
                                                            <!-- Button -->
                                                            <div>
                                                                <button type="submit" class="btn btn-primary w-100 mb-0" name="signme">
                                                                    Login
                                                                </button>
                                                            </div>
                                                        </form>
                                                        <!-- Divider -->
                                                        <!-- <div class="position-relative my-4">
                                                            <hr>
                                                            <p class="small bg-mode position-absolute top-50 start-50 translate-middle px-2">
                                                                Or sign in with</p>
                                                        </div> -->

                                                        <!-- Google and facebook button -->
                                                        <!-- <div class="vstack gap-3">
                                                            <a href="#" class="btn btn-light mb-0"><i
                                                                        class="fab fa-fw fa-google text-google-icon me-2"></i>Sign in with
                                                                Google</a>
                                                            <a href="#" class="btn btn-light mb-0"><i
                                                                        class="fab fa-fw fa-facebook-f text-facebook me-2"></i>Sign in with
                                                                Facebook</a>
                                                        </div> -->

                                                        <!-- Copyright -->
                                                        <div class="text-primary-hover text-body mt-3 text-center">Copyrights ©2024
                                                            Bookyourtrips.com Build by <a style="color:#CD2C22;"
                                                                                          href="https://www.bsitsoftware.com/"
                                                                                          target="_blank">BSIT Software Services Pvt.
                                                                Ltd.</a> All Rights Reserved.
                                                        </div>

                                                        <!-- Form END -->
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Content item END -->

                        <!-- Content item START -->
                        <div class="tab-pane fade" id="tour-pills-tab4" role="tabpanel" aria-labelledby="tour-pills-tab-4">
                            <div class="container h-100 d-flex px-0 px-sm-4">
                                <div class="row justify-content-center align-items-center m-auto">
                                    <div class="col-12">
                                        <div class="bg-mode shadow rounded-3 overflow-hidden">
                                            <div class="row g-0">
                                                <!-- Vector Image -->
                                                <div class="col-lg-6 d-flex align-items-center order-2 order-lg-1">
                                                    <div class="p-3 p-lg-5">
                                                        <img src="../assets/images/element/signin.svg" alt="">
                                                    </div>
                                                    <!-- Divider -->
                                                    <div class="vr opacity-1 d-none d-lg-block"></div>
                                                </div>

                                                <!-- Information -->
                                                <div class="col-lg-6 order-1">
                                                    <div class="p-4 p-sm-7">
                                                        <!-- Logo -->
                                                        <a href="admin-admin-sign-in">
                                                            <img class="h-50px mb-4" src="../assets/images/image_bookyourtrips_logo.png"
                                                                 alt="logo">
                                                        </a>
                                                        <!-- Title -->
                                                        <h1 class="mb-2 h3">Welcome back Agent</h1>
                                                        <p class="mb-0">New here?<a href="agent-sign-up"> Create an account</a></p>

                                                        <!-- Form START -->

                                                        <form class="mt-4 text-start" action="" method="post">
                                                            <!-- Email -->
                                                            <div class="mb-3">
                                                                <label class="form-label">Enter email id</label>
                                                                <input type="email" class="form-control" name="email"
                                                                       placeholder="example@gmail.com">
                                                            </div>
                                                            <!-- Password -->
                                                            <div class="mb-3 position-relative">
                                                                <label class="form-label">Enter password</label>
                                                                <input class="form-control fakepassword" type="password" id="psw-input"
                                                                       name="password" placeholder="Pasword">
                                                                <span class="position-absolute top-50 end-0 translate-middle-y p-0 mt-3">
                                                <i class="fakepasswordicon fas fa-eye-slash cursor-pointer p-2"></i>
                                            </span>
                                                            </div>
                                                            <!-- Remember me -->
                                                            <div class="mb-3 d-sm-flex justify-content-between">
                                                                <div>
                                                                    <input type="checkbox" class="form-check-input" id="rememberCheck">
                                                                    <label class="form-check-label" for="rememberCheck">Remember me?</label>
                                                                </div>
                                                                <a href="agent-forgot-password">Forgot password?</a>
                                                            </div>
                                                            <!-- Button -->
                                                            <div>
                                                                <button type="submit" class="btn btn-primary w-100 mb-0" name="signme">
                                                                    Login
                                                                </button>
                                                            </div>
                                                        </form>
                                                        <!-- Divider -->
                                                        <!-- <div class="position-relative my-4">
                                                            <hr>
                                                            <p class="small bg-mode position-absolute top-50 start-50 translate-middle px-2">
                                                                Or sign in with</p>
                                                        </div> -->

                                                        <!-- Google and facebook button -->
                                                        <!-- <div class="vstack gap-3">
                                                            <a href="#" class="btn btn-light mb-0"><i
                                                                        class="fab fa-fw fa-google text-google-icon me-2"></i>Sign in with
                                                                Google</a>
                                                            <a href="#" class="btn btn-light mb-0"><i
                                                                        class="fab fa-fw fa-facebook-f text-facebook me-2"></i>Sign in with
                                                                Facebook</a>
                                                        </div> -->

                                                        <!-- Copyright -->
                                                        <div class="text-primary-hover text-body mt-3 text-center">Copyrights ©2024
                                                            Bookyourtrips.com Build by <a style="color:#CD2C22;"
                                                                                          href="https://www.bsitsoftware.com/"
                                                                                          target="_blank">BSIT Software Services Pvt.
                                                                Ltd.</a> All Rights Reserved.
                                                        </div>

                                                        <!-- Form END -->
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Content item END -->

                    </div>
                </div>
                <!-- Tabs Content END -->



            </div> <!-- Row END -->
        </div>
    </section>
    <!-- =======================
    Tabs-content END -->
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
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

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
        showToast(<?php echo json_encode($_SESSION['toast']); ?>, "<?php echo $_SESSION['toast_type']; ?>");
    }, 300);
});
</script>
<?php unset($_SESSION['toast']); endif; ?>

</body></html>