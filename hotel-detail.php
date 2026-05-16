<?php

session_start();
$imageUpdated = true;
if (isset($_SESSION['user_id'])) {
    include "db.php";

    $user_id = $_SESSION['user_id'];

    $sql = "SELECT * FROM register WHERE userid = '$user_id'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $image = $row['image'];
        $fname = $row['firstname'];
        $email = $row['email'];
        $_SESSION["useremail"]=$email;
        $displayName = $fname ? $fname : substr($email, 0, 4);
        $file_path = "assets/user/" . $image;
    }

    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Hotel -Details | BookYourTrips</title>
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
    <link rel="shortcut icon" href="assets/images/image_bookyourtrips_logo.png">

    <!-- Google Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com/">
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
    <link rel="stylesheet"
          href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&amp;family=Poppins:wght@400;500;700&amp;display=swap">

    <!-- Plugins CSS -->
    <link rel="stylesheet" type="text/css" href="assets/vendor/font-awesome/css/all.min.css">
    <link rel="stylesheet" type="text/css" href="assets/vendor/bootstrap-icons/bootstrap-icons.css">
    <link rel="stylesheet" type="text/css" href="assets/vendor/tiny-slider/tiny-slider.css">
    <link rel="stylesheet" type="text/css" href="assets/vendor/glightbox/css/glightbox.css">
    <link rel="stylesheet" type="text/css" href="assets/vendor/flatpickr/css/flatpickr.min.css">
    <link rel="stylesheet" type="text/css" href="assets/vendor/choices/css/choices.min.css">


    <!-- Theme CSS -->
    <link rel="stylesheet" type="text/css" href="assets/css/style.css">


</head>
<style>
    .tabs {
        margin-right: 40px;
    }

    .tabs2 {
        margin-left: 50px;
        margin-top: 10px;
    }

    .tabmain {
        margin-left: 30px;
    }
    .rooms-disable button {
    pointer-events: none;
    opacity: 0.5;
}

    @media (max-width: 768px) {
        .form-check-inline {
            display: inline-block;
            margin-right: 1rem;
            margin-top: 10px;
        }

        .tabs,
        .tabs2 {
            margin: 10px;
        }

        .tabmain {
            margin-left: 10px;
        }
    }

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
        height: 40px;
        color: #888ef1
    }

    @media (max-width: 768px) {
        .micon {
            min-width: 40px;
            padding-left: 3px;
            padding-top: 6px;
            height: 40px;
            font-size: 30px;
            color: #888ef1
        }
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

    .tns-controls [data-controls=prev] {
        left: 0;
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
                <img class="light-mode-item navbar-brand-item" src="assets/images/image_bookyourtrips_logo.png"
                     alt="logo" style="margin-top:-10px;">
                <img class="dark-mode-item navbar-brand-item" src="assets/images/image_bookyourtrips_logo.png"
                     alt="logo">

            </a>
            <!-- Logo END -->
            <!-- Nav category menu START -->
            <div class="navbar-collapse collapse" id="navbarCategoryCollapse">
                <ul class="navbar-nav navbar-nav-scroll nav-pills-primary-soft text-center  p-2 p-xl-0">
                    <!-- Nav item Hotel -->
                    <li class="nav-item"><a class="nav-link active" href="index"><i
                                    class="fa-solid fa-hotel me-2"></i>Hotel</a></li>

                    <!-- Nav item Flight -->
                    <li class="nav-item"><a class="nav-link" href="flight"><i class="fa-solid fa-plane me-2"></i>Flight</a>
                    </li>

                    <!-- Nav item Tour -->
                    <li class="nav-item"><a class="nav-link" href="tour"><i
                                    class="fa-solid fa-globe-americas me-2"></i>Tour</a></li>

                    <!-- Nav item hotels -->
                    <li class="nav-item"><a class="nav-link " href="cab"><i class="fa-solid fa-car me-2"></i>Cab</a>
                    </li>
                                        <li class="nav-item"><a class="nav-link " href="about"><i class="fa-solid fa-circle-info me-2"></i>AboutUs</a>
                    </li>

                    <li class="nav-item dropdown dropdown-fullwidth">
                        <a class="nav-link dropdown-toggle" href="#" id="hotelMenu" data-bs-toggle="dropdown"
                           aria-haspopup="true" aria-expanded="false">Find a hotel</a>
                        <div class="dropdown-menu" aria-labelledby="hotelMenu">
                            <div class="container">
                                <div class="row g-4 justify-content-between p-lg-3">
                                    <!-- Destination -->
                                    <div class="col-lg-5">
                                        <h6 class="mb-3"><i class="bi bi-pin-map-fill text-primary me-2"></i>Destination
                                        </h6>
                                        <hr class="my-2">
                                        <div class="row">
                                            <div class="col-lg-6">
                                                <ul class="list-unstyled">
                                                    <li><a class="dropdown-item" href="#">New York</a></li>
                                                    <li><a class="dropdown-item" href="#">California</a></li>
                                                    <li><a class="dropdown-item" href="#">New Jersey</a></li>
                                                    <li><a class="dropdown-item" href="#">Canada</a></li>
                                                    <li><a class="dropdown-item" href="#">Las vegas</a></li>
                                                </ul>
                                            </div>

                                            <div class="col-lg-6">
                                                <ul class="list-unstyled">
                                                    <li><a class="dropdown-item" href="#">London</a></li>
                                                    <li><a class="dropdown-item" href="#">Singapore</a></li>
                                                    <li><a class="dropdown-item" href="#">Malaysia</a></li>
                                                    <li><a class="dropdown-item" href="#">manhattan</a></li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Hotel type -->
                                    <div class="col-lg-3">
                                        <h6 class="mb-3"><i class="bi bi-list-ul text-primary me-2"></i>Hotel type</h6>
                                        <hr class="my-2">
                                        <ul class="list-unstyled">
                                            <li><a class="dropdown-item" href="#">All</a></li>
                                            <li><a class="dropdown-item" href="#">Hotels</a></li>
                                            <li><a class="dropdown-item" href="#">Villas</a></li>
                                            <li><a class="dropdown-item" href="#">Palace</a></li>
                                            <li><a class="dropdown-item" href="#">Resorts</a></li>
                                            <li><a class="dropdown-item" href="#">Restaurants</a></li>
                                        </ul>
                                    </div>

                                    <!-- Category -->
                                    <div class="col-lg-3">
                                        <h6 class="mb-3"><i class="bi bi-grid-3x3-gap text-primary me-2"></i>Category
                                        </h6>
                                        <hr class="my-2">
                                        <ul class="list-unstyled">
                                            <li><a class="dropdown-item" href="#"><i
                                                            class="fa-solid fa-umbrella-beach fa-fw me-2"></i>Beach</a>
                                            </li>
                                            <li><a class="dropdown-item" href="#"><i
                                                            class="fa-solid fa-city fa-fw me-2"></i>City</a></li>
                                            <li><a class="dropdown-item" href="#"><i
                                                            class="fa-solid fa-spa fa-fw me-2"></i>Spa</a></li>
                                            <li><a class="dropdown-item" href="#"><i
                                                            class="fa-solid fa-mountain-sun fa-fw me-2"></i>Wildlife</a>
                                            </li>
                                            <li><a class="dropdown-item" href="#"><i
                                                            class="fa-solid fa-golf-ball-tee fa-fw me-2"></i>Golf</a>
                                            </li>
                                            <li><a class="dropdown-item" href="#"><i
                                                            class="fa-solid fa-gopuram fa-fw me-2"></i>Heritage</a></li>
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
                                        <div class="card overflow-hidden"
                                             style="background-image:url(assets/images/bg/05.jpg); background-position: center left; background-size: cover;">
                                            <div class="bg-overlay bg-dark opacity-5"></div>
                                            <div class="card-body d-lg-flex justify-content-between align-items-center position-relative z-index-9">
                                                <!-- Meta -->
                                                <div class="mb-3 mb-lg-0">
                                                    <h5 class="text-white">Enjoy Great Times with us</h5>
                                                    <ul class="list-inline">
                                                        <li class="list-inline-item text-white me-2"><i
                                                                    class="bi bi-patch-check-fill me-1"></i>Get 1000
                                                            bonus points on every stay
                                                        </li>
                                                        <li class="list-inline-item text-white me-2"><i
                                                                    class="bi bi-patch-check-fill me-1"></i>Earn through
                                                            Dec 15
                                                        </li>
                                                        <li class="list-inline-item text-white"><i
                                                                    class="bi bi-patch-check-fill me-1"></i>Redeem for
                                                            free night and more
                                                        </li>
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
                   <li class="nav-item"> <a class="nav-link" href="agentssignin">Listings</a></li>';
                    }
                    ?>
                    <li class="nav-item"><a class="nav-link" href="contact">Contact us</a></li>
                </ul>


            </div>

            <!-- Nav category menu END -->
            <!-- Responsive navbar toggler -->
            <!-- <button class="navbar-toggler ms-auto ms-sm-0 p-0 p-sm-2" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarCollapse" aria-controls="navbarCollapse" aria-expanded="false"
                    aria-label="Toggle navigation">
                    <span class="navbar-toggler-animation">
                        <span></span>
                        <span></span>
                        <span></span>
                    </span>
                <span class="d-none d-sm-inline-block small">Menu</span>
            </button> -->

            <!-- Responsive category toggler -->
            <button class="navbar-toggler ms-sm-auto mx-3 me-md-0 p-0 p-sm-2" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarCategoryCollapse" aria-controls="navbarCategoryCollapse"
                    aria-expanded="false" aria-label="Toggle navigation">
                <i class="bi bi-grid-3x3-gap-fill fa-fw"></i><span
                        class="d-none d-sm-inline-block small">Category</span>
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
                <a class="avatar avatar-sm p-0" href="#" id="profileDropdown" role="button" data-bs-auto-close="outside" data-bs-display="static" data-bs-toggle="dropdown" aria-expanded="false">
                    ' . (isset($_SESSION['user_id']) && $row['image'] ? '<img class="avatar-img rounded-circle shadow" src="assets/images/user/' . $image . '" alt="avatar">' : '<img class="avatar-img rounded-circle shadow" src="assets/images/user/Profile.png" alt="Profile">') . '
                </a>

                <ul class="dropdown-menu dropdown-animation dropdown-menu-end shadow pt-3" aria-labelledby="profileDropdown">
                    <!-- Profile info -->
                    <li class="px-3 mb-3">
                        <div class="d-flex align-items-center">
                            <!-- Avatar -->
                            <div class="avatar me-3">
                                ' . (isset($_SESSION['user_id']) && $row['image'] ? '<img class="avatar-img rounded-circle shadow" src="assets/images/user/' . $image . '" alt="avatar">' : '<img class="avatar-img rounded-circle shadow" src="assets/images/user/Profile.png" alt="avatar">') . '
                            </div>
                            <div>
                                <a class="h6 mt-2 mt-sm-0" href="#">' . $displayName . '</a>
                                <p class="small m-0">' . $email . '</p>
                            </div>
                        </div>
                    </li>

                    <!-- Links -->
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="profile"><i class="bi bi-person fa-fw me-2"></i>Profile</a></li>
                    <li><a class="dropdown-item" href="hotel-mybookings"><i class="bi bi-bookmark-check fa-fw me-2"></i>My Bookings</a></li>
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
    Search START -->
    <section class="py-3 py-sm-0">
        <div class="container">
            <!-- Offcanvas button for search -->
            <button class="btn btn-primary d-sm-none w-100 mb-0" type="button" data-bs-toggle="offcanvas"
                    data-bs-target="#offcanvasEditsearch" aria-controls="offcanvasEditsearch"><i
                        class="bi bi-pencil-square me-2"></i>Edit Search
            </button>

            <!-- Search with offcanvas START -->
            <div class="offcanvas-sm offcanvas-top" tabindex="-1" id="offcanvasEditsearch"
                 aria-labelledby="offcanvasEditsearchLabel">
                <div class="offcanvas-header">
                    <h5 class="offcanvas-title" id="offcanvasEditsearchLabel">Edit search</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="offcanvas"
                            data-bs-target="#offcanvasEditsearch" aria-label="Close"></button>
                </div>
                <?php
                $hotelId = isset($_GET['hotelId']) ? $_GET['hotelId'] : '';

                if ($_SERVER["REQUEST_METHOD"] == "POST") {
                    if (isset($_REQUEST['checkinoutlist'])) {
                        $checkinoutlist = isset($_REQUEST['checkinoutlist']) ? $_REQUEST['checkinoutlist'] : (isset($_GET['checkinout']) ? $_GET['checkinout'] : date('Y-m-d'));

                        $childrenlist = isset($_POST["children"]) ? $_POST["children"] : "";
                        $roomslist = isset($_POST["rooms"]) ? $_POST["rooms"] : "";

                        $adultslist = isset($_POST["adults"]) ? $_POST["adults"] : "";
                        $guestsno = $childrenlist + $adultslist;

                    } else {
                        echo "The hidden field 'checkinoutlist' is not set.";
                    }
                } else {
                    echo "The form has not been submitted.";
                }
                ?>

                <div class="offcanvas-body p-2">
                    <div class="bg-light p-4 rounded w-100">
                        <form action="" method="POST" class="row g-4">

                            <!-- Location -->


                            <!-- Check in -->
                            <div class="col-md-6 col-lg-5">
                                <!-- Date input -->
                                <div class="form-fs-md">
                                     <!-- Icon -->
                                     <i class="bi bi-calendar  me-2"></i>
                                    <label class="form-label">Check in - out</label>
                                    <input type="text" class="form-control form-control-lg flatpickr"
                                           data-min-date="today" data-mode="range" name="checkinoutlist"
                                           placeholder="Check-In & Check-Out"
                                           value="<?php echo isset($_POST['checkinoutlist']) ? $_POST['checkinoutlist'] : (isset($_GET['checkinout']) ? $_GET['checkinout'] : date('Y-m-d')); ?>"
                                           id="checkinout">
                                </div>
                            </div>
                            <!-- Guest -->
                            <div class="col-md-6 col-lg-5">
                                <div class="form-fs-md">
                                    <!-- Dropdown input -->
                                    <div class="w-100">
                                         <!-- Icon -->
                                    <i class="bi bi-person  me-2 mt-2"></i>
                                        <label class="form-label">Guests & rooms</label>
                                        <div class="dropdown guest-selector me-2">
                                            <input type="text"
                                                   class="form-guest-selector form-control form-control-lg selection-result"
                                                   value="<?php echo $guestsno . ' Guests'; ?>"
                                                   id="dropdownguest" data-bs-auto-close="outside"
                                                   data-bs-toggle="dropdown">

                                            <!-- dropdown items -->
                                            <ul class="dropdown-menu guest-selector-dropdown"
                                                aria-labelledby="dropdownguest">
                                                <!-- Adult -->
                                                <li class="d-flex justify-content-between" id="adults-input-options"
                                                    name="Adults">
                                                    <div>
                                                        <h6 class="mb-0">Adults</h6>
                                                        <small>Ages 13 or above</small>
                                                    </div>

                                                    <div class="hstack gap-1 align-items-center">
                                                        <button type="button" class="btn btn-link adult-remove p-0 mb-0"
                                                                id="adults-subs-btn"><i
                                                                    class="bi bi-dash-circle fs-5 fa-fw"></i></button>
                                                        <h6 class="guest-selector-count mb-0 adults"
                                                            id="guests-count-adults"><?php echo $adultslist; ?></h6>
                                                        <button type="button" class="btn btn-link adult-add p-0 mb-0"
                                                                id="adults-add-btn"><i
                                                                    class="bi bi-plus-circle fs-5 fa-fw"></i></button>
                                                    </div>
                                                </li>

                                                <!-- Divider -->
                     
                     
                     
                                                <li class="dropdown-divider"></li>

                                                <!-- Child -->
                                                <li class="d-flex justify-content-between">
                                                    <div>
                                                        <h6 class="mb-0">Child</h6>
                                                        <small>Ages 13 below</small>
                                                    </div>

                                                    <div class="hstack gap-1 align-items-center">
                                                        <button type="button" class="btn btn-link child-remove p-0 mb-0"
                                                                id="children-subs-btn"><i
                                                                    class="bi bi-dash-circle fs-5 fa-fw"></i></button>
                                                        <h6 class="guest-selector-count mb-0 child"
                                                                id="guests-count-children"><?php echo $childrenlist; ?></h6>
                                                        <button type="button" class="btn btn-link child-add p-0 mb-0"
                                                                id="children-add-btn"><i
                                                                    class="bi bi-plus-circle fs-5 fa-fw"></i></button>
                                                    </div>
                                                </li>

                                                <!-- Divider -->
                                                <li class="dropdown-divider"></li>

                                                <!-- Rooms -->
                                                <!-- <li class="d-flex justify-content-between rooms-disable">
                                                    <div>
                                                        <h6 class="mb-0">Rooms</h6>
                                                        <small>Max room 8</small>
                                                    </div>

                                                    <div class="hstack gap-1 align-items-center">
                                                        <button type="button" class="btn btn-link room-remove p-0 mb-0"
                                                                id="room-subs-btn"><i
                                                                    class="bi bi-dash-circle fs-5 fa-fw"></i></button>
                                                        <h6 class="guest-selector-count mb-0 rooms"
                                                            id="guests-count-room"><?php echo $roomslist; ?></h6>
                                                        <button type="button" class="btn btn-link room-add p-0 mb-0"
                                                                id="room-add-btn"><i
                                                                    class="bi bi-plus-circle fs-5 fa-fw"></i></button>
                                                    </div>
                                                </li> -->
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>


                            <input type="hidden" name="adults" id="hiddenAdults" value="1">
                            <input type="hidden" name="children" id="hiddenChildren" value="1">
                            <input type="hidden" name="rooms" id="hiddenRooms" value="1">

                            <!-- Button -->
                            <div class="col-md-6 col-lg-2 mt-md-auto">
                                <button type="submit" class="btn btn-lg btn-primary w-100 mb-0"><i
                                            class="bi bi-search fa-fw"></i>Search
                                </button>
                            </div>

                        </form>
                    </div>
                </div>
    </section>

    <!-- =======================
    Search END -->
    <script>
        function updateHiddenInputs() {
            var adultCountEl = document.getElementById('guests-count-adults');
            var childCountEl = document.getElementById('guests-count-children');
            var roomCountEl = document.getElementById('guests-count-room');

            var adults = adultCountEl ? parseInt(adultCountEl.textContent) : 0;
            var children = childCountEl ? parseInt(childCountEl.textContent) : 0;

            if (adultCountEl) document.getElementById('hiddenAdults').value = adults;
            if (childCountEl) document.getElementById('hiddenChildren').value = children;
            if (roomCountEl) document.getElementById('hiddenRooms').value = roomCountEl.textContent;

            // Update the visible display
            var selectionResult = document.querySelector('.selection-result');
            if (selectionResult) {
                var totalGuests = adults + children;
                selectionResult.value = totalGuests + (totalGuests === 1 ? " Guest" : " Guests");
            }
        }


        document.getElementById('adults-add-btn').addEventListener('click', function () {
            document.getElementById('guests-count-adults').textContent++;
            updateHiddenInputs();
        });
        document.getElementById('adults-subs-btn').addEventListener('click', function () {
            if (document.getElementById('guests-count-adults').textContent > 0) {
                document.getElementById('guests-count-adults').textContent--;
                updateHiddenInputs();
            }
        });
        document.getElementById('children-add-btn').addEventListener('click', function () {
            document.getElementById('guests-count-children').textContent++;
            updateHiddenInputs();
        });
        document.getElementById('children-subs-btn').addEventListener('click', function () {
            if (document.getElementById('guests-count-children').textContent > 0) {
                document.getElementById('guests-count-children').textContent--;
                updateHiddenInputs();
            }
        });
        if (document.getElementById('room-add-btn')) {
            document.getElementById('room-add-btn').addEventListener('click', function () {
                document.getElementById('guests-count-room').textContent++;
                updateHiddenInputs();
            });
        }
        if (document.getElementById('room-subs-btn')) {
            document.getElementById('room-subs-btn').addEventListener('click', function () {
                if (document.getElementById('guests-count-room').textContent > 0) {
                    document.getElementById('guests-count-room').textContent--;
                    updateHiddenInputs();
                }
            });
        }

        updateHiddenInputs();
    </script>
    <!-- =======================
Search END -->
    <?php

    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        if (isset($_REQUEST['checkinoutlist'])) {

            $checkinoutlist = $_REQUEST['checkinoutlist'];

            $childrenlist = isset($_POST["children"]) ? $_POST["children"] : "";
            $roomslist = isset($_POST["rooms"]) ? $_POST["rooms"] : "";
            $adultslist = isset($_POST["adults"]) ? $_POST["adults"] : "";


        } else {

            echo "The hidden field 'checkinoutlist' is not set.";
        }
    } else {

        echo "The form has not been submitted.";
    }
    ?>
    <!-- =======================
Main Title START -->
    <section class="py-0 pt-sm-5">
        <div class="container position-relative">
            <!-- Title and button START -->
            <div class="row mb-3">
                <div class="col-12">
                    <!-- Meta -->
                    <?php
                    // Retrieve hotel ID from URL parameter
                    $hotelId = isset($_GET['hotelId']) ? $_GET['hotelId'] : '';
                    // Include database connection file
                    include 'db.php';
                    // Query to fetch hotel details based on hotelId
                    $sql = "SELECT * FROM hotelnew WHERE hotelId = '$hotelId'";
                    $result = $conn->query($sql);

                    if ($result->num_rows > 0) {
                        // Output data of each row
                        while ($row = $result->fetch_assoc()) {
                            // Assign retrieved data to variables
                            $hotelName = $row['hotelname'];
                            $city = $row['city'];
                            $state = $row['state'];
                            $country = $row['country'];
                            $hoteldetaildesc=$row['detaildesc'];
                            $amenitiesArray = isset($row['amenities']) ? explode(',', $row['amenities']) : array();
                            // Echo HTML with retrieved data
                            echo '<div class="d-lg-flex justify-content-lg-between mb-1">';

                            echo '<!-- Title -->';
                            echo '<div class="mb-2 mb-lg-0">';
                            echo '<h1 class="fs-2">' . $hotelName . '</h1>';
                            echo '<!-- Location -->';
                            echo '<div class="d-flex justify-content-start align-items-center">';
                            echo '<p class="fw-bold mb-0 mr-3">';
                            echo '<i class="bi bi-geo-alt me-2"></i>' . $city . '<span class="ms-2"></span>' . $state . '<span class="ms-2"></span>' . $country;
                            echo '</p>';
                            echo '<a href="#" class="text-decoration-underline ms-3" data-bs-toggle="modal" data-bs-target="#mapmodal">';
                            echo '<i class="bi bi-eye-fill me-1"></i>View On Map';
                            echo '</a>';
                            echo '</div>';
                            echo '</div>';
                            echo '<!-- Buttons -->';
                            echo '<ul class="list-inline text-end">';

                            echo '<!-- Share icon -->';
                            echo '<li class="list-inline-item dropdown">';
                            echo '<!-- Share button -->';
                            echo '<a href="#" class="btn btn-sm btn-light px-2" role="button" id="dropdownShare" data-bs-toggle="dropdown" aria-expanded="false">';

                            echo '</a>';
                            echo '<!-- dropdown button -->';
                            echo '<ul class="dropdown-menu dropdown-menu-end min-w-auto shadow rounded" aria-labelledby="dropdownShare">';
                            echo '<li><a class="dropdown-item" href="#"><i class="fab fa-whatsapp-square me-2"></i>Whatsapp</a></li>';

                            echo '</ul>';
                            echo '</li>';
                            echo '</ul>';
                            echo '</div>';
                        }
                    } else {
                        echo "No hotel found with the provided ID";
                    }
                    $conn->close();
                    ?>
                </div>
            </div>
            <!-- Title and button END -->
            <!-- Alert box START -->
            <div class="alert alert-danger alert-dismissible d-flex justify-content-between align-items-center fade show mb-4 rounded-3 pe-2"
                 role="alert">
                <div class="d-flex">
                    <span class="alert-heading h5 mb-0 me-2"><i class="bi bi-exclamation-octagon-fill"></i></span>
                    <span><strong class="alert-heading me-2">Covid Policy:</strong>You may require to present an RT-PCR negative test report at the hotel</span>
                </div>
                <button type="button" class="btn btn-link text-primary-hover pb-0 text-end" data-bs-dismiss="alert"
                        aria-label="Close"><i class="bi bi-x-lg"></i></button>
            </div>
            <!-- Alert box END -->
        </div>
    </section>
    <!-- =======================
Main Title END -->
    <!-- =======================
Image gallery START -->
    <?php
    include 'db.php'; 
    $sql = "SELECT * FROM hotelnew WHERE hotelId = '$hotelId'";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $imageUrls = array_filter(array_map('trim', explode(",", $row["hotelimg"])));
       
        echo '<section class="card-grid pt-0">
        <div class="container">';


        echo '<div class="row g-2">
            <!-- Image -->
            <div class="col-md-6">
                <a data-glightbox data-gallery="gallery" href="assets/images/Hotelimages/' . $imageUrls[0] . '">
                    <div class="card card-grid-lg card-element-hover card-overlay-hover overflow-hidden" style="background-image:url(assets/images/Hotelimages/' . $imageUrls[0] . '); background-position: center left; background-size: cover;">
                        <!-- Card hover element -->
                        <div class="hover-element position-absolute w-100 h-100">
                            <i class="bi bi-fullscreen fs-6 text-white position-absolute top-50 start-50 translate-middle bg-dark rounded-1 p-2 lh-1"></i>
                        </div>
                    </div>
                </a>
            </div>';
        if (isset($imageUrls[1])) {
            echo '<div class="col-md-6">
                <!-- Card item START -->
                <div class="row g-2">
                    <!-- Image -->
                    <div class="col-12">
                        <a data-glightbox data-gallery="gallery" href="assets/images/Hotelimages/' . $imageUrls[1] . '">
                            <div class="card card-grid-sm card-element-hover card-overlay-hover overflow-hidden" style="background-image:url(assets/images/Hotelimages/' . $imageUrls[1] . '); background-position: center left; background-size: cover;">
                                <!-- Card hover element -->
                                <div class="hover-element position-absolute w-100 h-100">
                                    <i class="bi bi-fullscreen fs-6 text-white position-absolute top-50 start-50 translate-middle bg-dark rounded-1 p-2 lh-1"></i>
                                </div>
                            </div>
                        </a>
                    </div>';
        }
        if (isset($imageUrls[2])) {
            echo '<div class="col-md-6">
                <a data-glightbox data-gallery="gallery" href="assets/images/Hotelimages/' . $imageUrls[2] . '">
                    <div class="card card-grid-sm card-element-hover card-overlay-hover overflow-hidden" style="background-image:url(assets/images/Hotelimages/' . $imageUrls[2] . '); background-position: center left; background-size: cover;">
                        <!-- Card hover element -->
                        <div class="hover-element position-absolute w-100 h-100">
                            <i class="bi bi-fullscreen fs-6 text-white position-absolute top-50 start-50 translate-middle bg-dark rounded-1 p-2 lh-1"></i>
                        </div>
                    </div>
                </a>
            </div>';
        }
        if (isset($imageUrls[3])) {
            echo '<div class="col-md-6">
                <div class="card card-grid-sm overflow-hidden" style="background-image:url(assets/images/Hotelimages/' . $imageUrls[3] . '); background-position: center left; background-size: cover;">
                    <!-- Background overlay -->
                    <div class="bg-overlay bg-dark opacity-7"></div>';
            if (isset($imageUrls[4])) {
                echo '<a data-glightbox="" data-gallery="gallery" href="assets/images/Hotelimages/' . $imageUrls[4] . '" class="stretched-link z-index-9"></a>';
            }
            if (isset($imageUrls[5])) {
                echo '<a data-glightbox="" data-gallery="gallery" href="assets/images/Hotelimages/' . $imageUrls[5] . '"></a>';
            }
            if (isset($imageUrls[6])) {
                echo '<a data-glightbox="" data-gallery="gallery" href="assets/images/Hotelimages/' . $imageUrls[6] . '"></a>';
            }
            echo '<!-- Overlay text -->
                    <div class="card-img-overlay d-flex h-100 w-100">
                        <h6 class="card-title m-auto fw-light text-decoration-underline"><a href="#" class="text-white">View all</a></h6>
                    </div>
                </div>
            </div>';
        }
        echo '</div>';

        echo '</div></section>';
    } else {
        echo "0 results";
    }
    $conn->close();
    ?>

    <!-- =======================
Image gallery END -->
    <!-- =======================
About hotel START -->
    <section class="pt-0">
        <div class="container" data-sticky-container>

            <div class="row g-4 g-xl-5">
                <!-- Content START -->
                <div class="col-xl-7 order-1">
                    <div class="vstack gap-5">

                        <!-- About hotel START -->
                        <div class="card bg-transparent">
                            <!-- Card header -->
                            <div class="card-header border-bottom bg-transparent px-0 pt-0">
                                <h3 class="mb-0">About This Hotel</h3>
                            </div>

                            <!-- Card body START -->
                            <div class="card-body pt-4 p-0">
                                <h5 class="fw-light mb-4">Main Highlights</h5>

                                <!-- Highlights Icons -->
                                <?php
// Assuming $amenitiesArray contains the list of amenities
$amenitiesArray = isset($row['amenities']) ? explode(',', $row['amenities']) : array();

// Define an associative array for mapping icons to amenities
$iconMap = array(
    "Swimming pool" => "fa-swimming-pool",
    "Spa" => "fa-spa",
    "Gym" => "fa-dumbbell",
    "Kid's play area" => "fa-child",
    "Air Conditioning" => "fa-snowflake",
    "Bar" => "fa-glass-martini",
    "Bonfire" => "fa-campfire", 
    "Hair nets" => "fa-shower",
    "Masks" => "fa-mask", "Business Services" => "fa-business-time",
    "Caretaker" => "fa-user",
    "Dining" => "fa-utensils"
);
?>

<div class="hstack gap-3 mb-3">
    <?php foreach ($amenitiesArray as $amenity) : ?>
        <?php if (array_key_exists($amenity, $iconMap)) : ?>
            <div class="icon-lg bg-light h5 rounded-2" data-bs-toggle="tooltip" data-bs-placement="top" title="<?php echo $amenity; ?>">
                <i class="fa-solid <?php echo $iconMap[$amenity]; ?>"></i>
            </div>
        <?php endif; ?>
    <?php endforeach; ?>
</div>


                               
                            
                                <div class="collapse" id="collapseContent">
                                <p class="mb-3"><?php echo $hoteldetaildesc; ?></b></p>
                                </div>
                                <a class="p-0 mb-4 mt-2 btn-more d-flex align-items-center collapsed"
                                   data-bs-toggle="collapse" href="#collapseContent" role="button" aria-expanded="false"
                                   aria-controls="collapseContent">
                                    See <span class="see-more ms-1">more</span><span class="see-less ms-1">less</span><i
                                            class="fa-solid fa-angle-down ms-2"></i>
                                </a>

                                <!-- List -->
                                <h5 class="fw-light mb-2">Advantages</h5>
                                <?php
                               
                                include 'db.php';

                               
                                $sql = "SELECT * FROM hotelnew WHERE hotelId = '$hotelId'";
                                $result = $conn->query($sql);

                                if ($result->num_rows > 0) {
                                   
                                    $row = $result->fetch_assoc();

                                   
                                    $advArray = isset($row['advantages']) ? explode(',', $row['advantages']) : array();

                                  
                                    echo '<ul class="list-group list-group-borderless mb-0">';

                                  
                                    for ($i = 0; $i < min(4, count($advArray)); $i++) {
                                        echo '<li class="list-group-item h6 fw-light d-flex mb-0">';
                                        echo '<i class="bi bi-patch-check-fill text-success me-2"></i>' . $advArray[$i];
                                        echo '</li>';
                                    }

                                  
                                    echo '</ul>';
                                } else {
                                    echo "No hotel found with the provided ID";
                                }

                                // Close database connection
                                $conn->close();
                                ?>
                            </div>
                            <!-- Card body END -->
                        </div>
                        <!-- About hotel START -->

                        <!-- Amenities START -->
                        <div class="card bg-transparent">
                            <!-- Card header -->
                            <div class="card-header border-bottom bg-transparent px-0 pt-0">
                                <h3 class="card-title mb-0">Amenities</h3>
                            </div>

                            <!-- Card body START -->
                            <div class="card-body pt-4 p-0">
                                <div class="row g-4">
                                    <!-- Activities -->
                                    <div class="col-sm-6">
                                        <h6><i class="fa-solid fa-biking me-2"></i>Amenities</h6>
                                        <!-- List -->
                                        <?php
                                        // Include database connection file
                                        include 'db.php';

                                        // Retrieve hotel details from the database
                                        $sql = "SELECT * FROM hotelnew WHERE hotelId = '$hotelId'";
                                        $result = $conn->query($sql);

                                        if ($result->num_rows > 0) {
                                            // Fetching the data
                                            $row = $result->fetch_assoc();

                                            // Explode amenities string into an array
                                            $amenitiesArray = isset($row['amenities']) ? explode(',', $row['amenities']) : array();

                                            // Opening tag for amenities list
                                            echo '<ul class="list-group list-group-borderless mt-2 mb-0">';

                                            // Loop through the first 4 amenities and output them as list items
                                            for ($i = 0; $i < count($amenitiesArray); $i++) {
                                                echo '<li class="list-group-item pb-0">';
                                                echo '<i class="fa-solid fa-check-circle text-success me-2"></i>' . $amenitiesArray[$i];
                                                echo '</li>';
                                            }

                                            // Closing tag for amenities list
                                            echo '</ul>';
                                        } else {
                                            echo "No hotel found with the provided ID";
                                        }

                                        // Close database connection
                                        $conn->close();
                                        ?>


                                    </div>
                                    <div class="col-sm-6">
                                        <h6><i class="fa-solid fa-concierge-bell me-2"></i>Services</h6>
                                        <!-- List -->
                                        <?php
                                        // Include database connection file
                                        include 'db.php';

                                        // Retrieve hotel details from the database
                                        $sql = "SELECT * FROM hotelnew WHERE hotelId = '$hotelId'";
                                        $result = $conn->query($sql);

                                        if ($result->num_rows > 0) {
                                            // Fetching the data
                                            $row = $result->fetch_assoc();

                                            // Explode amenities string into an array
                                            $ServicesArray = isset($row['Services']) ? explode(',', $row['Services']) : array();

                                            // Opening tag for amenities list
                                            echo '<ul class="list-group list-group-borderless mt-2 mb-0">';

                                            // Loop through the first 4 amenities and output them as list items
                                            for ($i = 0; $i < count($ServicesArray); $i++) {
                                                echo '<li class="list-group-item pb-0">';
                                                echo '<i class="fa-solid fa-check-circle text-success me-2"></i>' . $ServicesArray[$i];
                                                echo '</li>';
                                            }

                                            // Closing tag for amenities list
                                            echo '</ul>';
                                        } else {
                                            echo "No hotel found with the provided ID";
                                        }

                                        // Close database connection
                                        $conn->close();
                                        ?>
                                    </div>

                                    <!-- Payment Method -->
                                    <!-- <div class="col-sm-6">
                                        <h6><i class="fa-solid fa-credit-card me-2"></i>Payment Method</h6>
                                        <ul class="list-group list-group-borderless mt-2 mb-sm-5">
                                        <?php 
                                        include 'db.php';
                                        $sql = "SELECT paymentmethod FROM hotelnew WHERE hotelId = '$hotelId'";
                                        $resu = $conn->query($sql);

                                        if ($resu->num_rows > 0) {
                                            $row = $resu->fetch_assoc();
                                            $paymentarray = isset($row['paymentmethod']) ? explode('|', $row['paymentmethod']) : array();
                                            
                                    
                                            for ($i = 0; $i < count($paymentarray); $i++) {
                                                echo '<li class="list-group-item pb-0">
                                                        <i class="fa-solid fa-check-circle text-success me-2"></i>' . $paymentarray[$i] . 
                                                        ($paymentarray[$i] === 'Credit card' ? ' (Visa, Master card)' : '') . 
                                                    '</li>';
                                            }
                                        
                                        } else {
                                            echo 'No hotel with this id';
                                        }
                                        ?>

                                            
                                        </ul>

                        

                                    </div> -->

                                    <!-- Services -->


                                </div>
                            </div>
                            <!-- Card body END -->
                        </div>
                        <!-- Amenities END -->

                        <!-- Room START -->
                        <div class="card bg-transparent" id="room-options">
                            <!-- Card header -->
                            <div class="card-header border-bottom bg-transparent px-0 pt-0">
                                <div class="d-sm-flex justify-content-sm-between align-items-center">
                                    <h3 class="mb-2 mb-sm-0">Room Options</h3>

                                    <!-- <div class="col-sm-4">
                                        <form class="form-control-bg-light">
                                            <select class="form-select form-select-sm js-choice border-0">
                                                <option value="">Select Option</option>
                                                <option>Recently search</option>
                                                <option>Most popular</option>
                                                <option>Top rated</option>
                                            </select>
                                        </form>
                                    </div> -->
                                </div>
                            </div>
                            <!-- Card body START -->
                            <div class="card-body pt-4 p-0">
                                <div class="vstack gap-4">

                                    <!-- Room item START -->

                                    <?php
                                    // Include database connection file
                                    include 'db.php';

                                    // Retrieve hotel details from the database
                                    $sql = "SELECT * FROM hoteldetails WHERE hotelId = '$hotelId'";
                                    $result = $conn->query($sql);

                                    if ($result->num_rows > 0) {
                                        while ($row = $result->fetch_assoc()) {
                                            // Assign retrieved data to variables
                                            $roomName = $row['roomname'];
                                            $roomno = $row['roomno'];
                                            $amenities = $row['amenities'];
                                            $agentid = $row['agentid'];
                                            $hotelDetailId = $row['hotelDetailId'];


                                            $price = $row['price'];


                                            if ($adultslist > 3) {
                                                $price += 100 * ($adultslist - 3);
                                            }
                                            if ($childrenlist > 4) {
                                                $price += 50 * ($childrenlist - 4);
                                            }
                                            if ($roomslist > 1) {
                                                $price += 500 * ($roomslist - 1);
                                            }
                                            $discounted = $row['discount'];
                                            $cancellationDate = $row['cancellationoption'];


                                            $baseprice = $price; // Calculate base price as price + tax
                                            $discountedPrice = floor($baseprice - ($baseprice * ($discounted / 100))); // Calculate discounted price
//                                                $taxAmount = $price + $tax;

                                            // Echo HTML with retrieved data
                                            echo '<div class="card shadow p-3">';
                                            echo ' <form action="hotel-room-detail" method="post" target="_blank">';
                                            echo '<div class="row g-4">';
                                            echo '<div class="col-md-5 position-relative">';

                                            // Overlay item
                                            echo '<div class="position-absolute top-0 start-0 z-index-1 mt-3 ms-4">';
                                            echo '<div class="badge text-bg-danger">' . $discounted . '% Off</div>';
                                            echo '</div>';

                                            // Slider START
                                            echo '<div class="tiny-slider arrow-round arrow-xs arrow-dark overflow-hidden rounded-2">';
                                            echo '<div class="tiny-slider-inner" data-autoplay="true" data-arrow="true" data-dots="false" data-items="1">';
                                            $imgData = $row['img'];
                                            $roomimageUrls = array_filter(array_map('trim', explode(",", $imgData)));
                                            if (empty($roomimageUrls)) {
                                                $roomimageUrls[] = 'default.jpg';
                                            }
                                            foreach ($roomimageUrls as $imageUrl) {
                                                echo '<div><img style="width:600px ; height:180px;" src="assets/images/Hotelimages/' . $imageUrl . '" alt="Card image" ></div>';
                                            }
                                            echo '</div>';
                                            echo '</div>';
                                            // Slider END
                                            // Button
//                                                echo '<a href="hotel-room-detail?hotelDetailId=' . $hotelDetailId . '" class="btn btn-link text-decoration-underline p-0 mb-0 mt-1" data-bs-toggle="modal" data-bs-target="#roomDetail"><i class="bi bi-eye-fill me-1"></i>View more details</a>';
                                            echo '</div>';
                                            // Card body
                                            echo '<div class="col-md-7">';
                                            echo '<div class="card-body d-flex flex-column h-100 p-0">';
                                            // Title
                                            echo '<h5 class="card-title"><a href="#">' . $roomName . '</a></h5>';


                                            // Amenities
                                            echo '<ul class="nav nav-divider mt-2">';
                                            $amenities = isset($amenities) ? explode(',', $amenities) : array();
                                            $maxAmenitiesToShow = min(3, count($amenities)); // Ensure we don't exceed the number of available amenities

                                            for ($i = 0; $i < $maxAmenitiesToShow; $i++) {
                                                // Output each amenity as a list item
                                                echo '<li class="nav-item">' . $amenities[$i] . '</li>';
                                                // Add dot if it's not the last amenity
                                                if ($i < $maxAmenitiesToShow - 1) {
                                                    // Add a dot between amenities
                                                    echo '<li class="nav-divider" style="margin: 0 5px;">•</li>';
                                                }
                                            }
                                            echo '</ul>';

                                            // Cancellation date
                                            $cancellationOption = $row['cancellationoption'];
                                            $icon = '';
                                            $cancellationDate = '';
                                            if ($cancellationOption === "Non Refundable") {
                                                $icon = '<i class="bi bi-exclamation-triangle-fill text-danger me-2"></i>';
                                                $cancellationOption = '<span class="text-danger">' . $cancellationOption . '</span>';
                                                $cancellationDate = '<span class="text-danger">' . $cancellationDate . '</span>';
                                            } else {
                                                $icon = '<i class="bi bi-check-circle-fill text-success me-2"></i>';
                                                $cancellationOption = '<span class="text-success">' . $cancellationOption . '</span>';
                                            }
                                            echo '<div class="d-flex align-items-center mt-3 ">' . $icon . $cancellationOption . '</div>';
                                            echo '<p class="mb-0 mt-3">' . $cancellationDate . '</p>';

                                            // Price and Button
                                            echo '<div class="d-sm-flex justify-content-sm-between align-items-center mt-auto">';
                                            // Button
                                            echo '<div class="d-flex align-items-center">';
                                            echo '<h5 class="fw-bold mb-0 me-1">₹' . $discountedPrice . '</h5>';
                                            echo '<span class="mb-0 me-2">/day</span>';
                                            echo '<span class="text-decoration-line-through mb-0">₹' . $price . '</span>';

                                            echo '</div>';
                                            // Price
                                            echo '<div class="mt-3 mt-sm-0">';


                                            echo '<div class="mt-3 mt-sm-0">';
                                            

                                           
                                             // Initialize variables
                                             $checkinoutlist = isset($_REQUEST['checkinoutlist']) ? $_REQUEST['checkinoutlist'] : "";

                                            // Check if all necessary variables are set
                                            
                                            $checkout = isset($_POST['checkoutlist']) ? date('Y-m-d', strtotime($_POST['checkoutlist'])) : null;

                                            // Split checkinoutlist into checkin and checkout
                                            $dates = explode(' to ', $checkinoutlist);

                                            // Check if the exploded array has exactly two elements
                                            if (count($dates) == 2) {
                                                // Extract checkin and checkout dates
                                                $checkin = date('Y-m-d', strtotime($dates[0]));
                                                $checkout = date('Y-m-d', strtotime($dates[1]));
                                              

                                                if ($checkin != "" && $checkout != "") {
                                                    // Prepare the SQL query to check room availability
                                                    // $sql_check_availability = "SELECT COUNT(*) AS count 
                                                    //                             FROM bookings 
                                                    //                             WHERE hotelid = '$hotelId' 
                                                    //                             AND roomno = '$roomno' 
                                                    //                             AND (status = 'pending' OR status = 'Booked')
                                                    //                             AND (
                                                                                     
                                                    //                                 (checkindate <= '$checkout' AND checkoutdate >= '$checkout') 
                                                    //                                 OR (checkindate >= '$checkin' AND checkoutdate <= '$checkout')
                                                    //                             )";
                                                    // Query all bookings for this hotel and date range
                                                    $sql_all_bookings = "SELECT hotelDetailId, roomscount, roomPopularType FROM bookings 
                                                                        WHERE hotelid = '$hotelId' 
                                                                        AND (status='Booked' OR status='pending')
                                                                        AND (checkindate < '$checkout' AND checkoutdate > '$checkin')";
                                                    
                                                    $result_all = $conn->query($sql_all_bookings);
                                                    $alreadyBooked = 0;
                                                    
                                                    if ($result_all) {
                                                        while ($rowB = $result_all->fetch_assoc()) {
                                                            $idsRow = [];
                                                            $countsRow = [];
                                                            
                                                            // Try to parse packed data from roomPopularType first
                                                            if (preg_match('/\[IDs:(.*?)\|Counts:(.*?)\]/', $rowB['roomPopularType'], $matches)) {
                                                                $idsRow = explode(',', $matches[1]);
                                                                $countsRow = explode(',', $matches[2]);
                                                            } else {
                                                                // Fallback to INT columns (legacy or single-room)
                                                                $idsRow = [$rowB['hotelDetailId']];
                                                                $countsRow = [$rowB['roomscount']];
                                                            }
                                                            
                                                            foreach ($idsRow as $index => $idInRow) {
                                                                if (intval(trim($idInRow)) == intval($hotelDetailId)) {
                                                                    $alreadyBooked += (isset($countsRow[$index]) && trim($countsRow[$index]) !== "") ? (int)trim($countsRow[$index]) : 0;
                                                                }
                                                            }
                                                        }
                                                    }

                                                    $totalRooms = $row['total_rooms'];
                                                    $availableRooms = $totalRooms - $alreadyBooked;

                                                    if ($availableRooms <= 0) {
                                                        echo '<div class="mt-3">
                                                            <button type="button" class="btn btn-sm btn-danger">Not Available</button>
                                                        </div>';
                                                    } else {
                                                        echo '<div class="room-box mt-2" data-available="'.$availableRooms.'" data-id="'.$hotelDetailId.'">
                                                            <button type="button" class="btn btn-primary btn-sm select-btn" onclick="showCounter(this)">
                                                                Select Room
                                                            </button>
                                                            <div class="room-counter align-items-center gap-2 mt-2" style="display:none;">
                                                                <button type="button" class="btn btn-light btn-sm" onclick="decreaseRoom(this)">-</button>
                                                                <span class="room-count">1</span>
                                                                <button type="button" class="btn btn-light btn-sm" onclick="increaseRoom(this)">+</button>
                                                            </div>
                                                        </div>';
                                                    }
                                                } // End if ($checkin != "" && $checkout != "")
                                            } // End if (count($dates) == 2)
                                            
                                            echo '</div>'; // mt-3 mt-sm-0 (1389)
                                            echo '</div>'; // mt-3 mt-sm-0 (1386)
                                            echo '</div>'; // d-sm-flex justify-content-sm-between align-items-center mt-auto
                                            echo '</div>'; // card-body d-flex flex-column h-100 p-0
                                            echo '</div>'; // col-md-7
                                            echo '</div>'; // row g-4
                                            
                                            echo '<input type="hidden" value="' . $checkinoutlist . '" name="checkinoutlist">';
                                            echo '<input type="hidden" name="adults" id="hiddenAdults" value="' . $adultslist . '">';
                                            echo '<input type="hidden" name="children" id="hiddenChildren" value="' . $childrenlist . '">';
                                            echo '<input type="hidden" name="hotelId" id="hotelId" value="' . $hotelId . '">';
                                            echo '<input type="hidden" name="rooms" id="hiddenRooms" value="' . $roomslist . '">';
                                            echo '<input type="hidden" name="agentid" id="agentid" value="' . $agentid . '">';
                                            echo '<input type="hidden" name="hotelDetailId" id="hotelDetailId" value="' . $hotelDetailId . '">';
                                            
                                            echo '</form>';
                                            echo '</div>'; // card shadow p-3
                                        } // End while ($row = $result->fetch_assoc())
                                    } else {
                                        echo "No hotel details found with the provided ID";
                                    }

                                    // Close database connection
                                    $conn->close();
                                    ?>

                                    <!-- Room item END -->
                                </div>
                            </div>
                            <!-- Card body END -->
                        </div>
                        <!-- Room END -->
                            <div class="text-center my-4">
    <button class="btn btn-success px-5" onclick="proceedBooking()">
        Proceed to Book
    </button>
</div>

                        <!-- Customer Review START -->
                        <div class="card bg-transparent">
                            <!-- Card header -->
                            <div class="card-header border-bottom bg-transparent px-0 pt-0">
                                <h3 class="card-title mb-0">Customer Review</h3>
                            </div>

                            <!-- Card body START -->
                            <?php
                            // Include database connection file
                            include "db.php";

                            $hotelId = $_GET['hotelId']; // Assuming hotelId is passed as a query parameter

                            // Fetch all ratings for the given hotelId
                            $query = "SELECT rating FROM review_table WHERE hotelId = $hotelId";
                            $result = mysqli_query($conn, $query);

                            $ratings = array();
                            while ($row = mysqli_fetch_assoc($result)) {
                                $ratings[] = $row['rating'];
                            }

                            $total_reviews = count($ratings);
                            if ($total_reviews > 0) {
                                // Calculate the overall rating
                                $overall_rating = array_sum($ratings) / $total_reviews;

                                // Calculate the percentage for each star rating
                                $star_counts = array_count_values($ratings);
                                $star_percentages = array(
                                    5 => isset($star_counts[5]) ? ($star_counts[5] / $total_reviews) * 100 : 0,
                                    4 => isset($star_counts[4]) ? ($star_counts[4] / $total_reviews) * 100 : 0,
                                    3 => isset($star_counts[3]) ? ($star_counts[3] / $total_reviews) * 100 : 0,
                                    2 => isset($star_counts[2]) ? ($star_counts[2] / $total_reviews) * 100 : 0,
                                    1 => isset($star_counts[1]) ? ($star_counts[1] / $total_reviews) * 100 : 0,
                                );
                            } else {
                                $overall_rating = 0;
                                $star_percentages = array(5 => 0, 4 => 0, 3 => 0, 2 => 0, 1 => 0);
                            }

                            $formatted_overall_rating = number_format($overall_rating, 1);
                            ?>

                            <div class="card-body pt-4 p-0">
                                <div class="card bg-light p-4 mb-4">
                                    <div class="row g-4 align-items-center">
                                        <div class="col-md-4">
                                            <div class="text-center">
                                                <?php
                                                // Retrieve and calculate overall rating
                                                $query = "SELECT AVG(rating) AS overall_rating, COUNT(*) AS total_reviews FROM review_table WHERE hotelId = '$hotelId'";
                                                $rating_result = $conn->query($query);
                                                $overall_rating = 0;
                                                $total_reviews = 0;

                                                if ($rating_result->num_rows > 0) {
                                                    $rating_data = $rating_result->fetch_assoc();
                                                    $overall_rating = $rating_data['overall_rating'];
                                                    $total_reviews = $rating_data['total_reviews'];
                                                }

                                                // Ensure the minimum rating is 1 if there are no reviews or if the rating is less than 1
                                                if ($overall_rating < 1) {
                                                    $overall_rating = 1;
                                                }

                                                $formatted_overall_rating = number_format($overall_rating, 1);
                                                ?>
                                                <h2 class="mb-0"><?php echo $formatted_overall_rating; ?></h2>
                                                <p class="mb-2">Based on <?php echo $total_reviews; ?> Reviews</p>
                                                <ul class="list-inline mb-0">
                                                    <?php
                                                    for ($i = 1; $i <= 5; $i++) {
                                                        if ($i <= floor($overall_rating)) {
                                                            echo '<li class="list-inline-item me-0"><i class="fa-solid fa-star text-warning"></i></li>';
                                                        } elseif ($i == ceil($overall_rating)) {
                                                            echo '<li class="list-inline-item me-0"><i class="fa-solid fa-star-half-alt text-warning"></i></li>';
                                                        } else {
                                                            echo '<li class="list-inline-item me-0"><i class="fa-solid fa-star-alt text-secondary"></i></li>';
                                                        }
                                                    }
                                                    ?>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="col-md-8">
                                            <div class="card-body p-0">
                                                <div class="row gx-3 g-2 align-items-center">
                                                    <?php foreach ($star_percentages as $stars => $percentage): ?>
                                                        <div class="col-9 col-sm-10">
                                                            <div class="progress progress-sm bg-warning bg-opacity-15">
                                                                <div class="progress-bar bg-warning" role="progressbar"
                                                                     style="width: <?php echo $percentage; ?>%"
                                                                     aria-valuenow="<?php echo $percentage; ?>"
                                                                     aria-valuemin="0" aria-valuemax="100"></div>
                                                            </div>
                                                        </div>
                                                        <div class="col-3 col-sm-2 text-end">
                                                            <span class="h6 fw-light mb-0"><?php echo number_format($percentage, 0); ?>%</span>
                                                        </div>
                                                    <?php endforeach; ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>


                                <!-- Progress bar and rating END -->


                                <!-- Leave review START -->
                                <!-- <form class="mb-5">

                                    <div class="form-control-bg-light mb-3">
                                        <select class="form-select js-choice">
                                            <option selected="">★★★★★ (5/5)</option>
                                            <option>★★★★☆ (4/5)</option>
                                            <option>★★★☆☆ (3/5)</option>
                                            <option>★★☆☆☆ (2/5)</option>
                                            <option>★☆☆☆☆ (1/5)</option>
                                        </select>
                                    </div>

                                    <div class="form-control-bg-light mb-3">
                                        <textarea class="form-control" id="exampleFormControlTextarea1" placeholder="Your review" rows="3"></textarea>
                                    </div>

                                    <button type="submit" class="btn btn-lg btn-primary mb-0">Post review <i class="bi fa-fw bi-arrow-right ms-2"></i></button>
                                </form> -->
                                <!-- Leave review END -->


                                <?php
                                // Include database connection file
                                include "db.php";

                                // Function to extract initials from a given name
                                if (!function_exists('getInitials')) {
                                    function getInitials($name)
                                    {
                                        $words = explode(" ", $name);
                                        $initials = "";
                                        foreach ($words as $word) {
                                            $initials .= strtoupper($word[0]);
                                        }
                                        return $initials;
                                    }
                                }

                                // Assuming $conn is your MySQLi connection object
                                $result = mysqli_query($conn, "SELECT * FROM review_table WHERE hotelId = $hotelId ORDER BY datetime DESC LIMIT 4");

                                if (mysqli_num_rows($result) > 0) {
                                    while ($row = mysqli_fetch_assoc($result)) {
                                        $user_name = $row['user_name'];
                                        $datetime = date('j M Y', strtotime($row['datetime'])); // Format date as 'day Month Year'
                                        $rating = $row['rating'];
                                        $user_review = $row['user_review'];
                                        $user_image = $row['userimage']; // Assuming this is the column name for user avatar/image
                                        $hotelimg = $row['hotelimg'];
                                        $replay = $row['replay'];

                                        // Check if the user image exists
                                        $avatar_img = !empty($user_image) ? 'assets/images/user/' . $user_image : '';

                                        echo '<div class="d-md-flex my-4">';
                                        echo '<div class="avatar avatar-lg me-3 flex-shrink-0">';

                                        // Display user image or initials
                                        if ($avatar_img) {
                                            echo '<img class="avatar-img rounded-circle" src="' . $avatar_img . '" alt="avatar">';
                                        } else {
                                            $initials = getInitials($user_name);
                                            echo '<div class="avatar-img rounded-circle bg-secondary text-white d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">' . $initials . '</div>';
                                        }

                                        echo '</div>';
                                        echo '<div>';
                                        echo '<div class="d-flex justify-content-between mt-1 mt-md-0">';
                                        echo '<div>';
                                        echo '<h6 class="me-3 mb-0">' . $user_name . '</h6>';
                                        echo '<ul class="nav nav-divider small mb-2">';
                                        echo '<li class="nav-item">Stayed ' . $datetime . '</li>';
                                        // echo '<li class="nav-item">4 Reviews written</li>';
                                        echo '</ul>';
                                        echo '</div>';
                                        echo '<div class="icon-md rounded text-bg-warning fs-6">' . $rating . '/5</div>';
                                        echo '</div>';
                                        echo '<p class="mb-2">' . $user_review . '</p>';
                                        echo '<div class="row g-4">';

                                        // Display hotel images
                                        $hotelImages = explode(',', $hotelimg);
                                        foreach ($hotelImages as $image) {
                                            echo '<div class="col-4 col-sm-3 col-lg-2">';
                                            echo '<img src="assets/hotel-uploadReviews/' . trim($image) . '" class="rounded" alt="">';
                                            echo '</div>';
                                        }

                                        echo '</div>';
                                        echo '</div>';
                                        echo '</div>';


                                        if (!empty($replay)) {
                                            echo '<!-- Child review START -->
                <div class="my-4 ps-2 ps-md-3">
                    <div class="d-md-flex p-3 bg-light rounded-3">
                        <div class="mt-2 mt-md-0">
                            <h6 class="mb-1">Manager replied</h6>
                            <p class="mb-0">' . $replay . ' </p>
                        </div>
                    </div>
                </div>
                <!-- Child review END -->';
                                        }
                                    }
                                } else {
                                    echo "No reviews found.";
                                }
                                ?>


                                <!-- Child review START -->
                                <!-- // <div class="my-4 ps-2 ps-md-3">
                                 <div class="d-md-flex p-3 bg-light rounded-3">
                                         <img class="avatar avatar-sm rounded-circle me-3" src="assets/images/avatar/02.jpg" alt="avatar">
                                        <div class="mt-2 mt-md-0">
                                            <h6 class="mb-1">Manager</h6>
                                            <p class="mb-0">But discretion frequently sir she instruments unaffected admiration everything. </p>
                                         </div>
                                     </div>
                                 </div> -->
                                <!-- Child review END -->

                                <!-- Divider -->
                                <hr>
                                <!-- Review item END -->

                                <!-- Button -->
                                <!-- <div class="text-center">
                                    <a href="#" class="btn btn-primary-soft mb-0">View more</a>
                                </div> -->
                            </div>
                            <!-- Card body END -->
                        </div>
                        <!-- Customer Review END -->


                        <!-- Hotel Policies START -->
                        <div class="card bg-transparent">
                            <!-- Card header -->
                            <div class="card-header border-bottom bg-transparent px-0 pt-0">
                                <h3 class="mb-0">Hotel Policies</h3>
                            </div>

                            <!-- Card body START -->
                            <div class="card-body pt-4 p-0">
                                <!-- List -->
                                <ul class="list-group list-group-borderless mb-2">
                                    <?php
                                    include 'db.php';
                                    $sql="select hotelpolicies from hotelnew where hotelId='$hotelId'";
                                    $res=$conn->query($sql);
                                    if($res->num_rows>0){
                                        $pol=$res->fetch_assoc();
                                    $policyarr=isset($pol['hotelpolicies'])?explode('|',$pol['hotelpolicies']):array();
                                    for($i=0;$i<count($policyarr);$i++)
                                        {

                                           echo ' <li class="list-group-item d-flex">
                                            <i class="bi bi-check-circle-fill me-2"></i>'.$policyarr[$i].'
                                        </li>';
                                        }
                                    }else{
                                        echo 'No policies found with this id';
                                    }
                                    ?>
                                    <!-- <li class="list-group-item d-flex">
                                        <i class="bi bi-check-circle-fill me-2"></i>This is a family farmhouse, hence we
                                        request you to not indulge.
                                    </li>
                                    <li class="list-group-item d-flex">
                                        <i class="bi bi-check-circle-fill me-2"></i>Drinking and smoking within
                                        controlled limits are permitted at the farmhouse but please do not create a mess
                                        or ruckus at the house.
                                    </li>
                                    <li class="list-group-item d-flex">
                                        <i class="bi bi-check-circle-fill me-2"></i>Drugs and intoxicating illegal
                                        products are banned and not to be brought to the house or consumed.
                                    </li>
                                    <li class="list-group-item d-flex">
                                        <i class="bi bi-x-circle-fill me-2"></i>For any update, the customer shall pay
                                        applicable cancellation/modification charges.
                                    </li> -->
                                </ul>

                                <!-- List -->
                                <ul class="list-group list-group-borderless mb-2">
                                    <li class="list-group-item h6 fw-light d-flex mb-0">
                                        <i class="bi bi-arrow-right me-2"></i>Check-in: 11:00 am
                                    </li>
                                    <li class="list-group-item h6 fw-light d-flex mb-0">
                                        <i class="bi bi-arrow-right me-2"></i>Check out: 11:00 am
                                    </li>
                                    <!-- <li class="list-group-item h6 fw-light d-flex mb-0">
                                        <i class="bi bi-arrow-right me-2"></i>Self-check-in with building staff
                                    </li>
                                    <li class="list-group-item h6 fw-light d-flex mb-0">
                                        <i class="bi bi-arrow-right me-2"></i>No pets
                                    </li>
                                    <li class="list-group-item h6 fw-light d-flex mb-0">
                                        <i class="bi bi-arrow-right me-2"></i>No parties or events
                                    </li>
                                    <li class="list-group-item h6 fw-light d-flex mb-0">
                                        <i class="bi bi-arrow-right me-2"></i>Smoking is allowed
                                    </li> -->
                                </ul>

                                <!-- Important note -->
                                <div class="bg-danger bg-opacity-10 rounded-2 p-3 mb-3">
                                    <p class="mb-0 text-danger">During the COVID-19 pandemic, all hosts and guests must
                                        review and follow Booking social distancing and other COVID-19-related
                                        guidelines.</p>
                                </div>
                                <div class="bg-danger bg-opacity-10 rounded-2 p-3">
                                    <p class="mb-0 text-danger">Smoke alarm not reported — The host hasn't reported a
                                        smoke alarm on the property. We suggest bringing a portable detector for your
                                        trip.</p>
                                </div>
                            </div>
                            <!-- Card body END -->
                        </div>
                        <!-- Hotel Policies START -->
                    </div>
                </div>
                <!-- Content END -->

                <!-- Right side content START -->
                <aside class="col-xl-5 order-xl-2">
                    <div data-sticky data-margin-top="100" data-sticky-for="1199">
                        <!-- Book now START -->
                        <?php
                        // Include database connection file
                        include 'db.php';

                        // Retrieve hotel details from the database
                        $sql = "SELECT h.*, d.price AS min_price, d.discount AS min_discount
                                FROM hotelnew h
                                LEFT JOIN hoteldetails d ON h.hotelId = d.hotelId
                                WHERE h.hotelId = '$hotelId'
                                AND (d.price = (SELECT MIN(price) FROM hoteldetails WHERE hotelId = h.hotelId) OR d.price IS NULL)
                                ORDER BY d.price ASC LIMIT 1";
                        $result = $conn->query($sql);

                        if ($result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {

                                $roomPrice = !empty($row['min_price']) ? $row['min_price'] : $row['baseprice'];
                                $discount = !empty($row['min_discount']) ? $row['min_discount'] : 0;

                                $tax = $roomPrice * $row['tax'] / 100;
                                $baseprice = $roomPrice;
                                $discountedPrice = floor($baseprice - ($baseprice * ($discount / 100))); // Calculate discounted price


                                echo '<div class="card card-body border">';
                                echo '<div class="d-sm-flex justify-content-sm-between align-items-center mb-3">';
                                echo '<div>';
                                echo '<span>Price Start at</span>';
                                echo '<h4 class="card-title mb-0">₹' . $discountedPrice . '</h4>';
                                echo '</div>';
                                echo '<div>';
                                echo '<h6 class="fw-normal mb-0">1 room per night</h6>';
                                // echo '<small>+ ₹' . $tax . ' taxes & fees</small>';
                                echo '</div>';
                                echo '</div>';


                                // Retrieve and calculate overall rating
                                $query = "SELECT AVG(rating) AS overall_rating FROM review_table WHERE hotelId = '$hotelId'";
                                $rating_result = $conn->query($query);
                                $overall_rating = 0;

                                if ($rating_result->num_rows > 0) {
                                    $rating_data = $rating_result->fetch_assoc();
                                    $overall_rating = $rating_data['overall_rating'];
                                }
// Ensure the minimum rating is 1
                                if ($overall_rating < 1) {
                                    $overall_rating = 1;
                                }
// Check if overall rating is available before displaying
                                if ($overall_rating > 0) {
                                    echo '<ul class="list-inline mb-2">';
                                    echo '<li class="list-inline-item me-1 h6 fw-light mb-0"><i class="bi bi-arrow-right me-2"></i>' . number_format($overall_rating, 1) . '</li>';
                                    for ($i = 1; $i <= 5; $i++) {
                                        if ($i <= floor($overall_rating)) {
                                            echo '<li class="list-inline-item me-0"><i class="fa-solid fa-star text-warning"></i></li>';
                                        } elseif ($i == ceil($overall_rating)) {
                                            echo '<li class="list-inline-item me-0"><i class="fa-solid fa-star-half-alt text-warning"></i></li>';
                                        } else {
                                            echo '<li class="list-inline-item me-0"><i class="fa-solid fa-star-alt text-secondary"></i></li>';
                                        }
                                    }
                                    echo '</ul>';
                                }
                                $populartype = explode(',', $row['PopularType']);
                                for ($i = 0; $i < count($populartype); $i++) {
                                    echo '<p class="h6 fw-light mb-2"><i class="bi bi-arrow-right me-2"></i>' . $populartype[$i] . '</p>';
                                }
                                echo '<div class="d-grid">';
                                echo '<a href="#room-options" class="btn btn-lg btn-primary-soft mb-0">View  Rooms Options</a>';
                                echo '</div>';
                                echo '</div>';
                            }
                        } else {
                            echo "No hotel found with the provided ID";
                        }

                        // Close database connection
                        $conn->close();
                        ?>
                        <!-- Book now END -->
                        <!-- Best deal START -->
                        <div class="mt-4 d-none d-xl-block">
                            <h4>Today's Best Deal</h4>

                            <div class="card shadow rounded-3 overflow-hidden">
                                <?php
                                include 'db.php'; // Include database connection file

                                $sql = "SELECT * FROM offers WHERE category = 'Hotels' ORDER BY discountPrice DESC, STR_TO_DATE(validTill, '%d %b %Y') ASC LIMIT 1";
                                $result = $conn->query($sql);

                                if ($result->num_rows > 0) {
                                    while ($row = $result->fetch_assoc()) {
                                        $title = $row["title"];
                                        $Detail = $row["Detail"];

                                        $validTill = date('d M Y', strtotime($row["validTill"])); // Format the date as "29 Sep 2023"

                                        // Check if the title is "Up to 60% OFF" or "Book & Enjoy"
                                        $hideValidTillLabel = false;
                                        if ($title === "Up to 60% OFF" || $title === "Book & Enjoy" || $title === "Hot Summer Nights") {
                                            $hideValidTillLabel = true;
                                        }
                                        echo '<div class="offer-card" data-offer-id="' . $row['offerId'] . '" id="offerPage">
                <div class="card border rounded-3 overflow-hidden">
                    <div class="row g-0 align-items-center">
                        <!-- Image -->
                        <div class="col-sm-6">
                            <img src="assets/images/offer/' . $row["image"] . '" class="card-img rounded-0" alt="">
                        </div>

                        <!-- Title and content -->
                        <div class="col-sm-6">
                            <div class="card-body px-3">
                                <h6 class="card-title">
                                    <a href="coupon-offer-detail?CouponId=' . $row["offerId"] . '" class="stretched-link">' . $title . '</a>
                                </h6>';

                                        // Display "Valid till" only if $hideValidTillLabel is false
                                        if (!$hideValidTillLabel) {
                                            echo '<p class="mb-0">Valid till: ' . $Detail . '</p>';
                                        } else {
                                            // Display only the date
                                            echo '<p class="mb-0">' . $Detail . '</p>';
                                        }

                                        echo '</div>
                </div>
            </div>
        </div>
    </div>';
                                    }
                                } else {
                                    echo "0 results";
                                }
                                $conn->close(); // Close the database connection
                                ?>


                            </div>
                        </div>
                        <!-- Best deal END -->
                    </div>
                </aside>
                <!-- Right side content END -->
            </div> <!-- Row END -->
        </div>
    </section>
    <!-- =======================
About hotel END -->

</main>
<!-- **************** MAIN CONTENT END **************** -->

<!-- Initialize Flatpickr -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        flatpickr("#checkinout", {
            minDate: "today",
            maxDate: new Date().fp_incr(30), // 30 days from now
            mode: "range",
            dateFormat: "Y-m-d",
        });
    });
</script>
<!-- =======================
Footer START -->
<?php include "f.php" ?>
<!-- =======================
Footer END -->

<!-- Map modal START -->
<div class="modal fade" id="mapmodal" tabindex="-1" aria-labelledby="mapmodalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <!-- Title -->
            <div class="modal-header">
                <h5 class="modal-title" id="mapmodalLabel">View Our Hotel Location</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <!-- Map -->
            <div class="modal-body p-0">
                <iframe class="w-100" height="400"
                          src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d30434.869110094586!2d78.40364430000001!3d17.385044!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bcb9781c9384573%3A0xaddb563e1b939750!2sHyderabad%2C%20Telangana%2C%20India!5e0!3m2!1sen!2sin!4v1586000412513!5m2!1sen!2sin"
                        style="border:0;" aria-hidden="false" tabindex="0"></iframe>
            </div>
            <!-- Button -->
            <div class="modal-footer">
                <button type="button" class="btn btn-sm btn-primary mb-0"><i class="bi fa-fw bi-pin-map-fill me-2"></i>View
                    In Google Map
                </button>
            </div>
        </div>
    </div>
</div>
<!-- Map modal END -->

<!-- Room modal START -->
<div class="modal fade" id="roomDetail" tabindex="-1" aria-labelledby="roomDetailLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content p-0">

            <!-- Title -->
            <div class="modal-header p-3">
                <h5 class="modal-title mb-0" id="roomDetailLabel">Room detail</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

        </div>
    </div>
</div>
<!-- Room modal END -->

<!-- Back to top -->
<div class="back-top"></div>

<!-- Bootstrap JS -->
<script src="assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js"></script>

<!-- Vendors -->
<script src="assets/vendor/glightbox/js/glightbox.js"></script>
<script src="assets/vendor/flatpickr/js/flatpickr.min.js"></script>
<script src="assets/vendor/choices/js/choices.min.js"></script>
<script src="assets/vendor/tiny-slider/tiny-slider.js"></script>
<script src="assets/vendor/sticky-js/sticky.min.js"></script>

<!-- ThemeFunctions -->
<script src="assets/js/functions.js"></script>
<!-- Toast container -->
<div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 1055;">
    <div id="roomToast" class="toast align-items-center text-bg-danger border-0">
        <div class="d-flex">
            <div class="toast-body" id="roomToastMessage"></div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    </div>
</div>

<script>
// --- Toast function ---
function showToast(message, type = "danger") {
    var toastEl = document.getElementById('roomToast');
    var toastBody = document.getElementById('roomToastMessage');

    toastEl.classList.remove('text-bg-danger', 'text-bg-success');
    toastEl.classList.add(type === 'success' ? 'text-bg-success' : 'text-bg-danger');

    toastBody.innerText = message;

    var toast = new bootstrap.Toast(toastEl, { delay: 3000 });
    toast.show();
}

// --- TOTAL rooms count function ---
function getTotalRooms() {
    let total = 0;

    document.querySelectorAll(".room-box").forEach(box => {
        let counter = box.querySelector(".room-counter");

        if (counter.style.display !== "none") {
            total += parseInt(box.querySelector(".room-count").innerText);
        }
    });

    return total;
}

// --- SHOW COUNTER (Select Room click) ---
function showCounter(btn) {
    let box = btn.closest('.room-box');

    box.querySelector('.select-btn').style.display = "none";
    box.querySelector('.room-counter').style.display = "flex";
}

// --- INCREASE ROOM ---
function increaseRoom(btn) {
    let totalRooms = getTotalRooms();

    // TOTAL limit check
    if (totalRooms >= 4) {
        showToast("Maximum 4 bookings allowed", "danger");
        return;
    }

    let box = btn.closest('.room-box');
    let countEl = box.querySelector('.room-count');

    let count = parseInt(countEl.innerText);
    let maxAvailable = parseInt(box.getAttribute("data-available"));

    // DB availability check
    if (count >= maxAvailable) {
        showToast("Only " + maxAvailable + " rooms available", "danger");
        return;
    }

    count++;
    countEl.innerText = count;
}

// --- DECREASE ROOM ---
function decreaseRoom(btn) {
    let box = btn.closest('.room-box');
    let countEl = box.querySelector('.room-count');

    let count = parseInt(countEl.innerText);

    if (count > 1) {
        count--;
        countEl.innerText = count;
    } else {
        // Reset to initial state
        box.querySelector('.select-btn').style.display = "inline-block";
        box.querySelector('.room-counter').style.display = "none";
    }
}
</script>
<!-- Toast container for notifications -->
<div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 1055;">
    <div id="roomToast" class="toast align-items-center text-bg-danger border-0">
        <div class="d-flex">
            <div class="toast-body" id="roomToastMessage"></div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    </div>
</div>

<script>
// Toast function to show alerts
function showToast(message, type = "danger") {
    var toastEl = document.getElementById('roomToast');
    var toastBody = document.getElementById('roomToastMessage');

    toastEl.classList.remove('text-bg-danger', 'text-bg-success');
    toastEl.classList.add(type === 'success' ? 'text-bg-success' : 'text-bg-danger');

    toastBody.innerText = message;

    var toast = new bootstrap.Toast(toastEl, { delay: 3000 });
    toast.show();
}

// Proceed with booking function
function proceedBooking() {
    let roomBoxes = document.querySelectorAll(".room-box");
    let totalRooms = 0;
    let selectedRoomId = null;
    let selectedRooms = [];

    roomBoxes.forEach(box => {
        let counter = box.querySelector(".room-counter");

        if (counter.style.display !== "none") {
            let count = parseInt(box.querySelector(".room-count").innerText);
            if (count > 0) {
                totalRooms += count;
                let roomId = box.getAttribute("data-id");
                selectedRooms.push(roomId + ":" + count);

                // Capture first selected room id for compatibility
                if (!selectedRoomId) {
                    selectedRoomId = roomId;
                }
            }
        }
    });

    // Check if no rooms are selected
    if (totalRooms === 0) {
        showToast("Please select at least one room", "danger");
        return;
    }

    // Check for max room limit (4)
    if (totalRooms > 4) {
        showToast("Maximum 4 bookings allowed", "danger");
        return;
    }

    // Get search parameters
    let checkinout = document.getElementById('checkinout').value;
    let adults = document.getElementById('guests-count-adults').innerText;
    let children = document.getElementById('guests-count-children').innerText;
    let hotelId = new URLSearchParams(window.location.search).get('hotelId');
    let selectedRoomsStr = selectedRooms.join(",");

    // Redirect with required parameters
    window.location.href = "hotel-room-detail?hotelDetailId=" + selectedRoomId + "&rooms=" + totalRooms + "&checkinoutlist=" + encodeURIComponent(checkinout) + "&adults=" + adults + "&children=" + children + "&hotelId=" + hotelId + "&selectedRooms=" + selectedRoomsStr;
}
</script>

</body>


</html>