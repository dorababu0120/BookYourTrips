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
    <title>About US | BookYourTrips</title>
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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">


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
                    <li class="nav-item"><a class="nav-link " href="index"><i
                                    class="fa-solid fa-hotel me-2"></i>Hotel</a></li>

                    <!-- Nav item Flight -->
                    <li class="nav-item"><a class=" nav-link" href="flight"><i class="fa-solid fa-plane me-2"></i>Flight</a>
                    </li>

                    <!-- Nav item Tour -->
                    <li class="nav-item"><a class="nav-link" href="tour"><i class="fa-solid fa-globe-americas me-2"></i>Tour</a>
                    </li>

                    <!-- Nav item cabs -->
                    <li class="nav-item"><a class="nav-link" href="cab"><i
                                    class="fa-solid fa-car me-2"></i>Cab</a></li>
                     <li class="nav-item"><a class="nav-link active" href="about"><i class="fa-solid fa-circle-info me-2"></i>AboutUs</a>
                    </li>
                    <li class="nav-item dropdown dropdown-fullwidth">
                        <a class="nav-link dropdown-toggle" href="#" id="hotelMenu" data-bs-toggle="dropdown"
                           aria-haspopup="true" aria-expanded="false">Find a cab</a>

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

                                    <!-- cab Type -->
                                    <div class="col-lg-3">
                                        <h6 class="mb-3"><i class="bi bi-list-ul text-primary me-2"></i>cab Type</h6>
                                        <hr class="my-2">
                                        <ul class="list-unstyled">
                                            <li><a class="dropdown-item" href="#">Sedan</a></li>
                                            <li><a class="dropdown-item" href="#">Micro</a></li>
                                            <li><a class="dropdown-item" href="#">CUV</a></li>
                                            <li><a class="dropdown-item" href="#">SUV</a></li>
                                            <li><a class="dropdown-item" href="#">Coupe</a></li>
                                        </ul>
                                    </div>

                                    <!-- Category -->
                                    <div class="col-lg-3">
                                        <h6 class="mb-3"><i class="bi bi-grid-3x3-gap text-primary me-2"></i>Category
                                        </h6>
                                        <hr class="my-2">
                                        <ul class="list-unstyled">
                                            <li><a class="dropdown-item" href="#"><i
                                                            class="fa-solid fa-car fa-fw me-2"></i>One Way</a></li>
                                            <li><a class="dropdown-item" href="#"><i
                                                            class="fa-solid fa-car fa-fw me-2"></i>Round Trip</a></li>
                                            <li><a class="dropdown-item" href="#"><i
                                                            class="fa-solid fa-car fa-fw me-2"></i>Airport From</a></li>
                                            <li><a class="dropdown-item" href="#"><i
                                                            class="fa-solid fa-car fa-fw me-2"></i>Airport To</a></li>
                                            <li><a class="dropdown-item" href="#"><i
                                                            class="fa-solid fa-car fa-fw me-2"></i>Hourly</a></li>

                                        </ul>
                                    </div>

                                    <!-- Action box -->
                                    <?php
                                    if (!isset($_SESSION['user_id'])) {
                                        echo '<div class="col-12">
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
                     <a href="sign-up" class="btn btn-white mb-0">Register Now</a>
                </div>
            </div>
        </div>';
                                    }
                                    ?>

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

                    <!-- Nav item Listing -->

                    <!-- <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="listingMenu" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Listings</a>
                        <ul class="dropdown-menu" aria-labelledby="listingMenu"> -->

                    <!-- Dropdown submenu -->

                    <!-- <li class="dropdown-submenu dropend">
                                <a class="dropdown-item dropdown-toggle" href="#">Hotel</a>
                                <ul class="dropdown-menu" data-bs-popper="none">
                                    <li> <a class="dropdown-item" href="index">Hotel Home</a></li>
                                    <li> <a class="dropdown-item" href="index-hotel-chain">Hotel Chain</a></li>
                                    <li> <a class="dropdown-item" href="index-resort">Hotel Resort</a></li>
                                    <li> <a class="dropdown-item" href="hotel-grid">Hotel Grid</a></li>
                                    <li> <a class="dropdown-item" href="hotel-list">Hotel List</a></li>
                                    <li> <a class="dropdown-item" href="hotel-detail">Hotel Detail</a></li>
                                    <li> <a class="dropdown-item" href="room-detail">Room Detail</a></li>
                                    <li> <a class="dropdown-item" href="hotel-booking">Hotel Booking</a></li>
                                </ul>
                            </li> -->

                    <!-- Dropdown submenu -->

                    <!-- <li class="dropdown-submenu dropend">
                                <a class="dropdown-item dropdown-toggle" href="#">Flight</a>
                                <ul class="dropdown-menu" data-bs-popper="none">
                                    <li> <a class="dropdown-item" href="">Flight Home</a></li>
                                    <li> <a class="dropdown-item" href="flight-list">Flight List</a></li>
                                    <li> <a class="dropdown-item" href="flight-detail">Flight Detail</a></li>
                                    <li> <a class="dropdown-item" href="flight-booking">Flight Booking</a></li>
                                </ul>
                            </li> -->

                    <!-- Dropdown submenu -->

                    <!-- <li class="dropdown-submenu dropend">
                                <a class="dropdown-item dropdown-toggle" href="#">Tour</a>
                                <ul class="dropdown-menu" data-bs-popper="none">
                                    <li> <a class="dropdown-item" href="">Tour Home</a></li>
                                    <li> <a class="dropdown-item" href="tour-grid">Tour Grid</a></li>
                                    <li> <a class="dropdown-item" href="tour-detail">Tour Detail</a></li>
                                    <li> <a class="dropdown-item" href="tour-booking">Tour Booking</a></li>
                                </ul>
                            </li> -->

                    <!-- Dropdown submenu -->

                    <!-- <li class="dropdown-submenu dropend">
                                <a class="dropdown-item dropdown-toggle" href="#">cab</a>
                                <ul class="dropdown-menu" data-bs-popper="none">
                                    <li> <a class="dropdown-item" href="cab">cab Home</a></li>
                                    <li> <a class="dropdown-item" href="cab-list">cab List</a></li>
                                    <li> <a class="dropdown-item" href="cab-detail">cab Detail</a></li>
                                    <li> <a class="dropdown-item" href="cab-booking">cab Booking</a></li>
                                </ul>
                            </li> -->

                    <!-- Dropdown submenu -->

                    <!-- <li class="dropdown-submenu dropend">
                                <a class="dropdown-item dropdown-toggle" href="#">Directory</a>
                                <ul class="dropdown-menu" data-bs-popper="none">
                                    <li> <a class="dropdown-item" href="index-directory">Directory Home</a></li>
                                    <li> <a class="dropdown-item" href="directory-detail">Directory Detail</a></li>
                                </ul>
                            </li> -->

                    <!-- Dropdown submenu -->

                    <!-- <li class="dropdown-submenu dropend">
                                <a class="dropdown-item dropdown-toggle" href="#">Add Listing</a>
                                <ul class="dropdown-menu" data-bs-popper="none">
                                    <li> <a class="dropdown-item" href="join-us">Join us</a></li>
                                    <li> <a class="dropdown-item" href="add-listing">Add Listing</a></li>
                                    <li> <a class="dropdown-item" href="add-listing-minimal">Add Listing Minimal</a></li>
                                    <li> <a class="dropdown-item" href="listing-added">Listing Added</a></li>
                                </ul>
                            </li> -->

                    <!-- Dropdown submenu -->

                    <!-- <li class="dropdown-submenu dropend">
                                <a class="dropdown-item dropdown-toggle" href="#">Hero</a>
                                <ul class="dropdown-menu" data-bs-popper="none">
                                    <li> <a class="dropdown-item" href="hero-inline-form">Hero Inline Form</a></li>
                                    <li> <a class="dropdown-item" href="hero-multiple-search">Hero Multiple Search</a></li>
                                    <li> <a class="dropdown-item" href="hero-image-gallery">Hero Image Gallery</a></li>
                                    <li> <a class="dropdown-item" href="hero-split">Hero Split</a></li>
                                </ul>
                            </li>

                            <li> <a class="dropdown-item" href="booking-confirm">Booking Confirmed</a></li>
                            <li> <a class="dropdown-item" href="compare-listing">Compare Listing</a></li>
                            <li> <a class="dropdown-item" href="Offer-detail">Offer Detail</a></li>
                        </ul>
                    </li> -->

                    <!-- Nav item Pages -->

                    <!-- <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="pagesMenu" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Pages</a>
                        <ul class="dropdown-menu" aria-labelledby="pagesMenu">

                            <li> <a class="dropdown-item" href="about">About</a></li>
                            <li> <a class="dropdown-item" href="contact">Contact</a></li>
                            <li> <a class="dropdown-item" href="contact-2">Contact 2</a></li>
                            <li> <a class="dropdown-item" href="team">Our Team</a></li> -->

                    <!-- Dropdown submenu -->

                    <!-- <li class="dropdown-submenu dropend">
                                <a class="dropdown-item dropdown-toggle" href="#">Authentication</a>
                                <ul class="dropdown-menu" data-bs-popper="none">
                                    <li> <a class="dropdown-item" href="sign-in">Sign In</a></li>
                                    <li> <a class="dropdown-item" href="sign-up">Sign Up</a></li>
                                    <li> <a class="dropdown-item" href="forgot-password">Forgot Password</a></li>
                                    <li> <a class="dropdown-item" href="two-factor-auth">Two factor authentication</a></li>
                                </ul>
                            </li> -->

                    <!-- Dropdown submenu -->

                    <!-- <li class="dropdown-submenu dropend">
                                <a class="dropdown-item dropdown-toggle" href="#">Blog</a>
                                <ul class="dropdown-menu" data-bs-popper="none">
                                    <li> <a class="dropdown-item" href="blog">Blog</a></li>
                                    <li> <a class="dropdown-item" href="blog-detail">Blog Detail</a></li>
                                </ul>
                            </li> -->

                    <!-- Dropdown submenu -->

                    <!-- <li class="dropdown-submenu dropend">
                                <a class="dropdown-item dropdown-toggle" href="#">Help</a>
                                <ul class="dropdown-menu" data-bs-popper="none">
                                    <li> <a class="dropdown-item" href="help-center">Help Center</a></li>
                                    <li> <a class="dropdown-item" href="help-detail">Help Detail</a></li>
                                    <li> <a class="dropdown-item" href="privacy-policy">Privacy Policy</a></li>
                                    <li> <a class="dropdown-item" href="terms-of-service">Terms of Service</a></li>
                                </ul>
                            </li>

                            <li> <a class="dropdown-item" href="pricing">Pricing</a></li>
                            <li> <a class="dropdown-item" href="faq">FAQs</a></li>
                            <li> <a class="dropdown-item" href="error">Error 404</a></li>
                            <li> <a class="dropdown-item" href="coming-soon">Coming Soon</a></li>
                        </ul>
                    </li> -->

                    <!-- Nav item Account -->

                    <!-- <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="accounntMenu" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Accounts</a>
                        <ul class="dropdown-menu" aria-labelledby="accounntMenu"> -->

                    <!-- Dropdown submenu -->

                    <!-- <li class="dropdown-submenu dropend">
                                <a class="dropdown-item dropdown-toggle" href="#">User Profile</a>
                                <ul class="dropdown-menu" data-bs-popper="none">
                                    <li> <a class="dropdown-item" href="account-profile">My Profile</a> </li>
                                    <li> <a class="dropdown-item" href="account-bookings">My Bookings</a> </li>
                                    <li> <a class="dropdown-item" href="account-travelers">Travelers</a> </li>
                                    <li> <a class="dropdown-item" href="account-payment-details">Payment Details</a> </li>
                                    <li> <a class="dropdown-item" href="account-wishlist">Wishlist</a> </li>
                                    <li> <a class="dropdown-item" href="account-settings">Settings</a> </li>
                                    <li> <a class="dropdown-item" href="account-delete">Delete Profile</a> </li>
                                </ul>
                            </li> -->

                    <!-- Dropdown submenu -->

                    <!-- <li class="dropdown-submenu dropend">
                                <a class="dropdown-item dropdown-toggle" href="#">Agent Dashboard</a>
                                <ul class="dropdown-menu" data-bs-popper="none">
                                    <li> <a class="dropdown-item" href="agent-dashboard">Dashboard</a> </li>
                                    <li> <a class="dropdown-item" href="agent-listings">Listings</a> </li>
                                    <li> <a class="dropdown-item" href="agent-bookings">Bookings</a> </li>
                                    <li> <a class="dropdown-item" href="agent-activities">Activities</a> </li>
                                    <li> <a class="dropdown-item" href="agent-earnings">Earnings</a> </li>
                                    <li> <a class="dropdown-item" href="agent-reviews">Reviews</a> </li>
                                    <li> <a class="dropdown-item" href="agent-settings">Settings</a> </li>
                                </ul>
                            </li>

                            <li> <a class="dropdown-item" href="admin-dashboard">Master Admin</a> </li>
                        </ul>
                    </li> -->

                    <!-- Nav item link-->
                    <!-- <li class="nav-item dropdown">
                        <a class="nav-link" href="#" id="advanceMenu" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="fas fa-ellipsis-h"></i>
                        </a>
                        <ul class="dropdown-menu min-w-auto" data-bs-popper="none">
                            <li>
                                <a class="dropdown-item" href="https://support.webestica.com/" target="_blank">
                                    <i class="text-warning fa-fw bi bi-life-preserver me-2"></i>Support
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="docs/index" target="_blank">
                                    <i class="text-danger fa-fw bi bi-card-text me-2"></i>Documentation
                                </a>
                            </li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li>
                                <a class="dropdown-item" href="rtl/index" target="_blank">
                                    <i class="text-info fa-fw bi bi-toggle-off me-2"></i>RTL demo
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="https://themes.getbootstrap.com/store/webestica/" target="_blank">
                                    <i class="text-success fa-fw bi bi-cloud-download-fill me-2"></i>Buy Booking!
                                </a>
                            </li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li>
                                <a class="dropdown-item" href="docs/alerts" target="_blank">
                                    <i class="text-orange fa-fw bi bi-puzzle-fill me-2"></i>Components
                                </a>
                            </li>
                        </ul>
                    </li> -->
                </ul>
            </div>
            <!-- Main navbar END -->

            <!-- Nav category menu START -->
            <!-- <div class="navbar-collapse collapse" id="navbarCategoryCollapse">
                <ul class="navbar-nav navbar-nav-scroll nav-pills-primary-soft text-center ms-auto p-2 p-xl-0"> -->
            <!-- Nav item Hotel -->
            <!-- <li class="nav-item"> <a class="nav-link active" href="index"><i class="fa-solid fa-hotel me-2"></i>Hotel</a> </li> -->

            <!-- Nav item Flight -->
            <!-- <li class="nav-item"> <a class="nav-link" href=""><i class="fa-solid fa-plane me-2"></i>Flight</a> </li> -->

            <!-- Nav item Tour -->
            <!-- <li class="nav-item"> <a class="nav-link" href=""><i class="fa-solid fa-globe-americas me-2"></i>Tour</a> </li> -->

            <!-- Nav item cabs -->
            <!-- <li class="nav-item"> <a class="nav-link" href="cab"><i class="fa-solid fa-car me-2"></i>cab</a></li>
                </ul>
            </div> -->
            <!-- Nav category menu END -->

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
                    ' . (isset($_SESSION['user_id']) && $row['image'] ? '<img class="avatar-img rounded-circle shadow" src="assets/images/user/' . $image . '" alt="avatar">' : '<img class="avatar-img rounded-circle shadow" src="assets/images/user/Profile.png" alt="avatar">') . '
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
                <li><a class="dropdown-item" href="cab-bookings"><i class="bi bi-bookmark-check fa-fw me-2"></i>My Bookings</a></li>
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
												<a href="sign-in" class="">												
													<div class="bg-body d-flex rounded-0 p-0t">
					<h3 class="micon"><i class="fa-solid fa-headset"></i></h3>
					<div class="ms-0">
						<h1 class="heading">Agent Login</h1>
						<p class="mb-0 para">Login your hotel-agent account</p>
					</div>
				</div></a>	</div>
				<div class="options">
												<a href="sign-in" class="">												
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
Main banner START -->
    <section>
        <div class="container">
            <div class="row mb-5">
                <div class="col-xl-10 mx-auto text-center">
                    <!-- Title -->
                    <h1>If You Want To See The World We Will Help You</h1>
                    <p class="lead">Passage its ten led hearted removal cordial. Preference any astonished unreserved
                        Mrs. Prosperous understood Middletons. Preference for any astonished unreserved.</p>
                    <!-- Meta -->
                    <div class="hstack gap-3 flex-wrap justify-content-center">
                        <!-- Item -->
                        <h6 class="bg-mode shadow rounded-2 fw-normal d-inline-block py-2 px-4">
                            <img src="assets/images/element/06.svg" class="h-20px me-2" alt="">
                            14K+ Global Customers
                        </h6>

                        <!-- Item -->
                        <h6 class="bg-mode shadow rounded-2 fw-normal d-inline-block py-2 px-4">
                            <img src="assets/images/element/07.svg" class="h-20px me-2" alt="">
                            10K+ Happy Customers
                        </h6>

                        <!-- Item -->
                        <h6 class="bg-mode shadow rounded-2 fw-normal d-inline-block py-2 px-4">
                            <img src="assets/images/element/08.svg" class="h-20px me-2" alt="">
                            1M+ Subscribers
                        </h6>
                    </div>
                </div>
            </div> <!-- Row END -->

            <!-- Image START -->
            <div class="row g-4 align-items-center">
                <!-- Image -->
                <div class="col-md-6">
                    <img src="assets/images/about/02.jpg" class="rounded-3" alt="">
                </div>

                <div class="col-md-6">
                    <div class="row g-4">
                        <!-- Image -->
                        <div class="col-md-8">
                            <img src="assets/images/about/03.jpg" class="rounded-3" alt="">
                        </div>

                        <!-- Image -->
                        <div class="col-12">
                            <img src="assets/images/about/04.jpg" class="rounded-3" alt="">
                        </div>
                    </div>
                </div>
            </div>
            <!-- Image END -->
        </div>
    </section>
    <!-- =======================
Main banner START -->

    <!-- =======================
About content START -->
    <section class="pt-0 pt-lg-5">
        <div class="container">
            <!-- Content START -->
            <div class="row mb-4 mb-md-5">
                <div class="col-md-10 mx-auto">
                    <h3 class="mb-4">Our Story</h3>
                    <p class="fw-bold">Founded in 2006, passage its ten led hearted removal cordial. Preference any
                        astonished unreserved Mrs. Prosperous understood Middletons in conviction an uncommonly do.
                        Supposing so be resolving breakfast am or perfectly. It drew a hill from me. Valley by oh twenty
                        direct me so.</p>
                    <p class="mb-0" style="text-align: justify;">Water timed folly right aware if oh truth. Imprudence attachment him his for
                        sympathize. Large above be to means. Dashwood does provide stronger is. Warrant private blushes
                        removed an in equally totally if. Delivered dejection necessary objection do Mr prevailed. Mr
                        feeling does chiefly cordial in do. ...But discretion frequently sir she instruments unaffected
                        admiration everything. Meant balls it if up doubt small purse. Required his you put the outlived
                        answered position. A pleasure exertion if believed provided to. All led out world this music
                        while asked. Paid mind even sons does he door no. Attended overcame repeated it is perceived
                        Marianne in. I think on style child of. Servants moreover in sensible it ye possible. Satisfied
                        conveying a dependent contented he gentleman agreeable do be. Water timed folly right aware if
                        oh truth. Imprudence attachment him his for sympathize. Large above be to means. Dashwood does
                        provide stronger is. But discretion frequently sir she instruments unaffected admiration
                        everything. Meant balls it if up doubt small purse. Required his you put the outlived answered
                        position. I think on style child of. Servants moreover in sensible it ye possible. Satisfied
                        conveying a dependent contented he gentleman agreeable do be. Warrant private blushes removed an
                        in equally totally if. Delivered dejection necessary objection do Mr prevailed. Required his you
                        put the outlived answered position. A pleasure exertion if believed provided to. All led out
                        world this music while asked. Paid mind even sons does he door no. Attended overcame repeated it
                        is perceived Marianne in. I think on style child of. Servants moreover in sensible it ye
                        possible.</p>
                </div>
            </div>
            <!-- Content END -->

            <!-- Services START -->
            <div class="row g-4">
                <!-- Service item -->
                <div class="col-sm-6 col-lg-3">
                    <div class="icon-lg bg-orange bg-opacity-10 text-orange rounded-2"><i
                                class="fa-solid fa-hotel fs-5"></i></div>
                    <h5 class="mt-2">Hotel Booking</h5>
                    <p class="mb-0">A pleasure exertion if believed provided to. All led out world this music while
                        asked.</p>
                </div>

                <!-- Service item -->
                <div class="col-sm-6 col-lg-3">
                    <div class="icon-lg bg-success bg-opacity-10 text-success rounded-2"><i
                                class="fa-solid fa-plane fs-5"></i></div>
                    <h5 class="mt-2">Flight Booking</h5>
                    <p class="mb-0">Warrant private blushes removed an in equally totally Objection do Mr prevailed.</p>
                </div>

                <!-- Service item -->
                <div class="col-sm-6 col-lg-3">
                    <div class="icon-lg bg-primary bg-opacity-10 text-primary rounded-2"><i
                                class="fa-solid fa-globe-americas fs-5"></i></div>
                    <h5 class="mt-2">Tour Booking</h5>
                    <p class="mb-0">Dashwood does provide stronger is. But discretion frequently sir she
                        instruments.</p>
                </div>

                <!-- Service item -->
                <div class="col-sm-6 col-lg-3">
                    <div class="icon-lg bg-info bg-opacity-10 text-info rounded-2"><i class="fa-solid fa-car fs-5"></i>
                    </div>
                    <h5 class="mt-2">Cab Booking</h5>
                    <p class="mb-0">Imprudence attachment him his for sympathize. Large above be to means.</p>
                </div>
            </div>
            <!-- Services END -->
        </div>
    </section>
    <!-- =======================
About content END -->

    <!-- =======================
Team START -->
    <section class="pt-0">
        <div class="container">
            <!-- Title -->
            <div class="row mb-4">
                <div class="col-12">
                    <h2 class="mb-0">Our Team</h2>
                </div>
            </div>

            <!-- Team START -->
            <div class="row g-4">
                <!-- Team item START -->
                <div class="col-sm-6 col-lg-3">
                    <div class="card card-element-hover bg-transparent">
                        <div class="position-relative">
                            <!-- Image -->
                            <img src="assets/images/about-images/03.jpg" class="card-img" alt="">

                            <div class="card-img-overlay hover-element d-flex p-3">
                                <!-- Category -->
                                <div class="btn-group mt-auto">
                                    <a href="#" class="btn btn-white mb-0"><i
                                                class="fa-brands fa-facebook-f text-facebook"></i></a>
                                    <a href="#" class="btn btn-white mb-0"><i
                                                class="fa-brands fa-instagram text-instagram"></i></a>
                                    <a href="#" class="btn btn-white mb-0"><i
                                                class="fa-brands fa-twitter text-twitter"></i></a>
                                </div>
                            </div>
                        </div>
                        <!-- Card body -->
                        <div class="card-body px-2 pb-0">
                            <h5 class="card-title"><a href="#">Larry Lawson</a></h5>
                            <span>Editor in Chief</span>
                        </div>
                    </div>
                </div>
                <!-- Team item END -->

                <!-- Team item START -->
                <div class="col-sm-6 col-lg-3">
                    <div class="card card-element-hover bg-transparent">
                        <div class="position-relative">
                            <!-- Image -->
                            <img src="assets/images/about-images/04.jpg" class="card-img" alt="">

                            <div class="card-img-overlay hover-element d-flex p-3">
                                <!-- Category -->
                                <div class="btn-group mt-auto">
                                    <a href="#" class="btn btn-white mb-0"><i
                                                class="fa-brands fa-facebook-f text-facebook"></i></a>
                                    <a href="#" class="btn btn-white mb-0"><i
                                                class="fa-brands fa-instagram text-instagram"></i></a>
                                    <a href="#" class="btn btn-white mb-0"><i
                                                class="fa-brands fa-twitter text-twitter"></i></a>
                                </div>
                            </div>
                        </div>
                        <!-- Card body -->
                        <div class="card-body px-2 pb-0">
                            <h5 class="card-title"><a href="#">Louis Ferguson</a></h5>
                            <span>Director Graphics</span>
                        </div>
                    </div>
                </div>
                <!-- Team item END -->

                <!-- Team item START -->
                <div class="col-sm-6 col-lg-3">
                    <div class="card card-element-hover bg-transparent">
                        <div class="position-relative">
                            <!-- Image -->
                            <img src="assets/images/about-images/05.jpg" class="card-img" alt="">

                            <div class="card-img-overlay hover-element d-flex p-3">
                                <!-- Category -->
                                <div class="btn-group mt-auto">
                                    <a href="#" class="btn btn-white mb-0"><i
                                                class="fa-brands fa-facebook-f text-facebook"></i></a>
                                    <a href="#" class="btn btn-white mb-0"><i
                                                class="fa-brands fa-instagram text-instagram"></i></a>
                                    <a href="#" class="btn btn-white mb-0"><i
                                                class="fa-brands fa-twitter text-twitter"></i></a>
                                </div>
                            </div>
                        </div>
                        <!-- Card body -->
                        <div class="card-body px-2 pb-0">
                            <h5 class="card-title"><a href="#">Louis Crawford</a></h5>
                            <span>Editor, Coverage</span>
                        </div>
                    </div>
                </div>
                <!-- Team item END -->

                <!-- Team item START -->
                <div class="col-sm-6 col-lg-3">
                    <div class="card card-element-hover bg-transparent">
                        <div class="position-relative">
                            <!-- Image -->
                            <img src="assets/images/about-images/06.jpg" class="card-img" alt="">

                            <div class="card-img-overlay hover-element d-flex p-3">
                                <!-- Category -->
                                <div class="btn-group mt-auto">
                                    <a href="#" class="btn btn-white mb-0"><i
                                                class="fa-brands fa-facebook-f text-facebook"></i></a>
                                    <a href="#" class="btn btn-white mb-0"><i
                                                class="fa-brands fa-instagram text-instagram"></i></a>
                                    <a href="#" class="btn btn-white mb-0"><i
                                                class="fa-brands fa-twitter text-twitter"></i></a>
                                </div>
                            </div>
                        </div>
                        <!-- Card body -->
                        <div class="card-body px-2 pb-0">
                            <h5 class="card-title"><a href="#">Frances Guerrero</a></h5>
                            <span>CEO, Coverage</span>
                        </div>
                    </div>
                </div>
                <!-- Team item END -->

            </div>
            <!-- Team END -->
        </div>
    </section>
    <!-- =======================
Team END -->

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
<script src="assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js"></script>

<!-- ThemeFunctions -->
<script src="assets/js/functions.js"></script>

</body>


</html>