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
        $_SESSION["useremail"] = $email;
        $displayName = $fname ? $fname : substr($email, 0, 4);
        $file_path = "assets/user/" . $image;
    }

    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">


<head>
    <title>Feedback - BookYourTrips</title>

    <!-- Meta Tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="author" content="">
    <meta name="Keyword" content="book your cab">
    <meta name="description" content="Share your feedback on our cab services. Your input helps us improve and provide the best taxi experience. Leave a review and let us know how we can serve you better.">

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
                        <li class="nav-item"> <a class="nav-link " href="index"><i class="fa-solid fa-hotel me-2"></i>Hotel</a> </li>

                        <!-- Nav item Flight -->
                        <li class="nav-item"><a class=" nav-link" href="flight"><i class="fa-solid fa-plane me-2"></i>Flight</a> </li>

                        <!-- Nav item Tour -->
                        <li class="nav-item"> <a class="nav-link" href="tour"><i class="fa-solid fa-globe-americas me-2"></i>Tour</a> </li>

                        <!-- Nav item Cabs -->
                        <li class="nav-item"> <a class="nav-link " href="cab"><i class="fa-solid fa-car me-2"></i>Cab</a></li>
                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                        <li class="nav-item dropdown dropdown-fullwidth">
                            <a class="nav-link dropdown-toggle" href="#" id="hotelMenu" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Find a Cab</a>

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

                                        <!-- Cab Type -->
                                        <div class="col-lg-3">
                                            <h6 class="mb-3"><i class="bi bi-list-ul text-primary me-2"></i>Cab Type</h6>
                                            <hr class="my-2">
                                            <ul class="list-unstyled">
                                                <li> <a class="dropdown-item" href="#">Sedan</a> </li>
                                                <li> <a class="dropdown-item" href="#">Micro</a> </li>
                                                <li> <a class="dropdown-item" href="#">CUV</a> </li>
                                                <li> <a class="dropdown-item" href="#">SUV</a> </li>
                                                <li> <a class="dropdown-item" href="#">Coupe</a> </li>
                                            </ul>
                                        </div>

                                        <!-- Category -->
                                        <div class="col-lg-3">
                                            <h6 class="mb-3"><i class="bi bi-grid-3x3-gap text-primary me-2"></i>Category</h6>
                                            <hr class="my-2">
                                            <ul class="list-unstyled">
                                                <li> <a class="dropdown-item" href="#"><i class="fa-solid fa-car fa-fw me-2"></i>One Way</a> </li>
                                                <li> <a class="dropdown-item" href="#"><i class="fa-solid fa-car fa-fw me-2"></i>Round Trip</a> </li>
                                                <li> <a class="dropdown-item" href="#"><i class="fa-solid fa-car fa-fw me-2"></i>Airport From</a> </li>
                                                <li> <a class="dropdown-item" href="#"><i class="fa-solid fa-car fa-fw me-2"></i>Airport To</a> </li>
                                                <li> <a class="dropdown-item" href="#"><i class="fa-solid fa-car fa-fw me-2"></i>Hourly</a> </li>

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
                        if (isset($_SESSION['user_id'])) {
                        } else {
                            echo '<li class="nav-item"><a class="nav-link" href="agentssignin">Listing</a></li>';
                        }
                        ?>
                        <li class="nav-item"> <a class="nav-link " href="contact"></i>Contact us</a> </li>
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
									<a class="dropdown-item dropdown-toggle" href="#">Cab</a>
									<ul class="dropdown-menu" data-bs-popper="none">
										<li> <a class="dropdown-item" href="Cab">Cab Home</a></li>
										<li> <a class="dropdown-item" href="cab-list">Cab List</a></li>
										<li> <a class="dropdown-item" href="cab-detail">Cab Detail</a></li>
										<li> <a class="dropdown-item" href="cab-booking">Cab Booking</a></li>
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

                <!-- Nav item Cabs -->
                <!-- <li class="nav-item"> <a class="nav-link" href="Cab"><i class="fa-solid fa-car me-2"></i>Cab</a></li>
					</ul>
				</div> -->
                <!-- Nav category menu END -->

                <!-- Profile and Notification START -->
                <ul class="nav flex-row align-items-center list-unstyled ms-xl-auto">

                    <!-- Notification dropdown START -->
                    <?php
                    if (isset($_SESSION['user_id'])) {
                        include "notification.php";
                    }
                    ?>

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
												<a href="agentssignin" class="">												
													<div class="bg-body d-flex rounded-0 p-0t">
					<h3 class="micon"><i class="fa-solid fa-headset"></i></h3>
					<div class="ms-0">
						<h1 class="heading">Agent Login</h1>
						<p class="mb-0 para">Login your agent account</p>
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
                    <!-- <php include "Notification.php" ?> -->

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
        <script>
            function validateform() {
                var q1 = document.myform.q1.value;
                var q2 = document.myform.q2.value;
                var q3 = document.myform.q3.value;
                var q4 = document.myform.q4.value;
                var q5 = document.myform.q5.value;
                var q6 = document.myform.q6.value;
                var q7 = document.myform.q7.value;
                var q8 = document.myform.q8.value;
                var q9 = document.myform.q9.value;
                var q10 = document.myform.q10.value;

                if (q1 == "") {
                    alert("Please answer question 1.");
                    return false;
                }
                if (q2 == "") {
                    alert("Please answer question 2.");
                    return false;
                }
                if (q3 == "") {
                    alert("Please answer question 3.");
                    return false;
                }
                if (q4 == "") {
                    alert("Please answer question 4.");
                    return false;
                }
                if (q5 == "") {
                    alert("Please answer question 5.");
                    return false;
                }
                if (q6 == "") {
                    alert("Please answer question 6.");
                    return false;
                }
                if (q7 == "") {
                    alert("Please answer question 7.");
                    return false;
                }
                if (q8 == "") {
                    alert("Please answer question 8.");
                    return false;
                }
                if (q9 == "") {
                    alert("Please answer question 9.");
                    return false;
                }
                if (q10.trim() == "") {
                    alert("Please provide feedback or suggestions in question 10.");
                    return false;

                }
                return true;
            }
        </script>
        <!-- ==========================================Php Start================================ -->
        <?php
        include "db.php";

        if (isset($_GET['BookedCab'])) {
            $cabId = $_GET['BookedCab'];

            $sql = "SELECT bd.*, c.*, d.*,bd.id AS billing_id
            FROM billing_details bd
            JOIN cabs c ON bd.cab_booking_id = c.cabid
            JOIN driver d ON c.driver_id = d.id
            WHERE (bd.Status = 'Completed' OR bd.Status = 'Updated') AND c.cabid = $cabId";

            $result = mysqli_query($conn, $sql);

            if ($result && mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    $CabId = $row['cabid'];
                    $bilId = $row['billing_id'];
                    $driver_id = $row['driver_id'];
                    $user_id = $row['user_register_id'];
                    $dname = $row['FirstName'];
                    $ctype = $row['carType'];
                    $dcar = $row['company'];
                    $dnum = $row['Mobile'];
                    $dcmodel = $row['carName'];
                    $vnum = $row['VehicleNumber'];
                    $fname = $row['billing_name'];
                    $utotalprice = $row['TotalPrice'];
                    $fromLocationParts = explode(',', $row['FromLocation']);
                    $toLocationParts = explode(',', $row['ToLocation']);
                    $floc = $fromLocationParts[0];
                    $toloc = $toLocationParts[0];
                    $imageDriver = $row['DriverImage'];
                    if ($imageDriver && file_exists("assets/images/CabAgent/" . $imageDriver)) {
                        $DriverFile_path = "assets/images/CabAgent/" . $imageDriver;
                    } else {
                        $DriverFile_path = "assets/images/CabAgent/Profile.png";
                    }
                }
            } else {
                echo "No completed bookings found for this driver.";
            }
            mysqli_close($conn);
        } else {
            echo "Driver ID not provided.";
        }
        ?>
        <!-- ==========================================Php End================================ -->
        <?php
        include "db.php";

        if (isset($_GET['BookedCab'])) {
            $cabId = $_GET['BookedCab'];

            $sql = "SELECT bd.*, c.*
            FROM billing_details bd
            join cabs c on bd.cab_booking_id=c.cabid
            
            WHERE (bd.Status = 'Completed' OR bd.Status = 'Updated') AND c.cabid = $cabId";

            $result = mysqli_query($conn, $sql);

            if ($result && mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    $billingid = $row['id'];
                }
            } else {
                echo "No completed bookings found for this driver.";
            }
            mysqli_close($conn);
        } else {
            echo "Driver ID not provided.";
        }
        ?>
        <!-- ==========================================Php Insert Start================================ -->
        <?php
        include "db.php";

        if (isset($_POST['submit'])) {
            $driverId = $_POST['DriverId'];
            $cabId = $_POST['cabId'];
            $booId = $_POST['bookedId'];
            $registerId = $_POST['RegisterId'];
            $dname = $_POST['dname'];

                        $dcmodel = $_POST['cmodel'];
            $dnum = $_POST['dnum'];
                        $ctype = $_POST['ctype'];
                        $vnum = $_POST['vnum'];
            $floc = $_POST['ploc'];
            $toloc = $_POST['dLoc'];
                        $utotalprice = $_POST['tPrice'];
            $rating = $_POST['rate'];
            $questionOne = $_POST['q1'];
            $questionTwo = $_POST['q2'];
            $questionThree = $_POST['q3'];
            $questionFour = $_POST['q4'];
            $questionFive = $_POST['q5'];
            $questionSix = $_POST['q6'];
            $questionSeven = $_POST['q7'];
            $questionEight = $_POST['q8'];
            $questionNine = $_POST['q9'];
            $questionTen = $_POST['q10'];

           $sql = "INSERT INTO feedback 
(driverId,cabId,BookingId,RegisterId,DriverName,CarModel,DriverNumber,CarType,VehicleNumber,PickupLocation,DropLocation,TotalPrice,Rating,QuestionOne,QuestionTwo,QuestionThree,QuestionFour,QuestionFive,QuestionSix,QuestionSeven,QuestionEight,QuestionNine,QuestionTen)

VALUES
('$driverId','$cabId','$booId','$registerId','$dname','$dcmodel','$dnum','$ctype','$vnum','$floc','$toloc','$utotalprice','$rating','$questionOne','$questionTwo','$questionThree','$questionFour','$questionFive','$questionSix','$questionSeven','$questionEight','$questionNine','$questionTen')";


            if (mysqli_query($conn, $sql)) {
                // $updateSql = "UPDATE billing_details SET Status = 'Updated' WHERE driver_booking_id = '$driverId' AND Cab_booking_id = '$cabId'";
                $updateSql = "UPDATE billing_details SET Status = 'Updated' WHERE  id = '$billingid'";
                if (mysqli_query($conn, $updateSql)) {
                    echo "<script>alert('Feedback submitted successfully'); window.location='cab-bookings';</script>";
                } else {
                    echo "Error updating billing details: " . mysqli_error($conn);
                }
            } else {
                echo "Error inserting feedback: " . mysqli_error($conn);
            }
        }

        mysqli_close($conn);
        ?>


        <!-- ==========================================Php Insert End================================ -->
        <!-- =======================
Main banner START -->

        <!-- =======================
Main banner START -->

        <!-- =======================
Contact form and vector START -->
        <section class="gray-simple">
            <div class="container">

                <div class="row">


                    <div class="col-lg-7 col-md-4 col-sm-12 text-center ">
                        <form class="rating" method="POST" action="" name="myform" onsubmit="return validateform()">
                            <div class="comp-property with-label">

                                <div class="main_container">

                                    <div class="clp-img">
                                        <label class="" for="uploadfile-1" title="Replace this pic">
                                            <div class="main_cont">
                                                <div class="star-widget">
                                                    <div class="star-widget">
                                                        <input type="radio" id="rate-5" value="5" name="rate" class="star-input">
                                                        <label for="rate-5" class="fas fa-star star-label"></label>
                                                        <input type="radio" id="rate-4" value="4" name="rate" class="star-input">
                                                        <label for="rate-4" class="fas fa-star star-label"></label>
                                                        <input type="radio" id="rate-3" value="3" name="rate" class="star-input">
                                                        <label for="rate-3" class="fas fa-star star-label"></label>
                                                        <input type="radio" id="rate-2" value="2" name="rate" class="star-input">
                                                        <label for="rate-2" class="fas fa-star star-label"></label>
                                                        <input type="radio" id="rate-1" value="1" name="rate" class="star-input">
                                                        <label for="rate-1" class="fas fa-star star-label"></label>
                                                    </div>
                                                    <div id="rating-text" class="ratingText"></div>
                                                </div>
                                            </div>

                                            <!-- <span class="avatar avatar-xl">
                                                <img id="uploadfile-1-preview" class="driver_img rounded-circle border border-white border-3 shadow" src="<php echo $DriverFile_path ?>" alt="user-profile1">
                                            </span> -->
                                            <span class="avatar avatar-xl">
                                                <img id="uploadfile-1-preview" class="driver_img rounded-circle border border-white border-3 shadow" src="<?php echo $DriverFile_path; ?>" alt="">
                                            </span>
                                        </label>

                                        <div class="row align-items-center justify-content-start ddetails" style="display:none;">
                                            <div class="col-xl-12 col-lg-12 col-md-12 mb-4">
                                                <ul class="row align-items-center justify-content-between p-0 gx-3 gy-2">
                                                    <li class="col-md-3 col-6" style="display:none">
                                                        <label class="btn-m   fw-medium px-4 dcolor " for="">DriverId</label>
                                                        <input type="text" class="input-disabled" id="" value="<?php echo $driver_id ?>" name="DriverId">

                                                    </li>
                                                    <li class="col-md-3 col-6" style="display:none">
                                                        <label class="btn-m   fw-medium px-4 dcolor " for="">CabId</label>
                                                        <input type="text" class="input-disabled" id="" value="<?php echo $CabId ?>" name="cabId">
                                                    </li>
                                                    <li class="col-md-3 col-6" style="display:none">
                                                        <label class="btn-m   fw-medium px-4 dcolor " for="">BookedId</label>
                                                        <input type="text" class="input-disabled" id="" value="<?php echo $bilId ?>" name="bookedId">
                                                    </li>
                                                    <li class="col-md-3 col-6" style="display:none">
                                                        <label class="btn-m   fw-medium px-4 dcolor " for="">RegisterId</label>
                                                        <input type="text" class="input-disabled" id="" value="<?php echo $user_id ?>" name="RegisterId">
                                                    </li>
                                                    <li class="col-md-3 col-6">
                                                        <label class="btn-m   fw-medium px-4 dcolor " for="">Agent Name</label>
                                                        <input type="text" class="input-disabled" id="" value="<?php echo $dname ?>" name="dname" style="display:none">
                                                        <input type="text" class="input-disabled" id="" value="<?php echo $dname ?>" name="" disabled>

                                                    </li>
                                                                                                        <li class="col-md-3 col-6">
                                                        <label class="btn-m   fw-medium px-4 dcolor " for="">Car Model</label>
                                                        <input type="text" class="input-disabled" id="" value="<?php echo $dcar . " " . $dcmodel; ?>" name="cmodel" style="display:none">
                                                        <input type="text" class="input-disabled" id="" value="<?php echo $dcar . " " . $dcmodel; ?>" name="" disabled>
                                                    </li>
                                                    <li class="col-md-3 col-6">
                                                        <label class="btn-m   fw-medium px-4 dcolor " for="">Driver Number</label>
                                                        <input type="text" class="input-disabled" id="" value="<?php echo $dnum; ?>" name="dnum" style="display:none">
                                                        <input type="text" class="input-disabled" id="" value="<?php echo $dnum; ?>" name="" disabled>
                                                    </li>
                                                                                                        <li class="col-md-3 col-6">
                                                        <label class="btn-m   fw-medium px-4 dcolor " for="">Car Type</label>
                                                        <input type="text" class="input-disabled" id="" value="<?php echo $ctype ?>" name="ctype" style="display:none">
                                                        <input type="text" class="input-disabled" id="" value="<?php echo $ctype ?>" name="" disabled>
                                                    </li>
                                                                                                       <li class="col-md-3 col-6">
                                                        <label class="btn-m   fw-medium px-4 dcolor " for="">Vehicle Number</label>
                                                        <!-- <input type="text" class="input-disabled" id="" value="Ap27 Ap 2588" name="vnum" style="display:none">
                                                        <input type="text" class="input-disabled" id="" value="Ap27 Ap 2588" name="" disabled> -->
                                                        <input type="text" value="<?php echo $vnum; ?>" disabled>
                                                        <input type="hidden" name="vnum" value="<?php echo $vnum; ?>">
                                                    </li>
                                                    <li class="col-md-3 col-6">
                                                        <label class="btn-m   fw-medium px-4 dcolor " for="">Pickup Location</label>
                                                        <input type="text" class="input-disabled" id="" value="<?php echo $floc ?>" name="ploc" style="display:none">
                                                        <input type="text" class="input-disabled" id="" value="<?php echo $floc ?>" name="" disabled>


                                                    </li>
                                                    <li class="col-md-3 col-6">
                                                        <label class="btn-m   fw-medium px-4 dcolor " for="">Drop Location</label>
                                                        <input type="text" class="input-disabled" id="" value="<?php echo $toloc ?>" name="dLoc" style="display:none">
                                                        <input type="text" class="input-disabled" id="" value="<?php echo $toloc ?>" name="" disabled>
                                                    </li>
                                                                                                        <li class="col-md-3 col-6">
                                                        <label class="btn-m   fw-medium px-4 dcolor " for="">Total Price</label>
                                                        <input type="text" class="input-disabled" id="" value="<?php echo $utotalprice ?>" name="tPrice" style="display:none">
                                                        <input type="text" class="input-disabled" id="" value="<?php echo $utotalprice ?>" name="" disabled>
                                                    </li>

                                                </ul>
                                            </div>
                                        </div>
                                        <hr style="color:white;" />
                                        <div class="form-container" style="display:none;">

                                            <table>
                                                <tr>

                                                    <h5 class="question">1. How often do you use cab/ride services?</h5>

                                                </tr>
                                                <tr>
                                                    <td class="radio-options">
                                                        <input type="radio" class="circle" id="q1" name="q1" value="daily">
                                                        <label for="q1">Daily</label><br>
                                                        <input type="radio" class="circle" id="q2" name="q1" value="few_times_week">
                                                        <label for="q2">A few times a week</label><br>
                                                        <input type="radio" class="circle" id="q3" name="q1" value="few_times_month">
                                                        <label for="q3">A few times a month</label><br>
                                                        <input type="radio" class="circle" id="q4" name="q1" value="rarely">
                                                        <label for="q4">Rarely</label>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>
                                                        <h5 class="question">2. What is the primary purpose for using a cab/ride service?</h5>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="radio-options">
                                                        <input type="radio" class="circle" id="q2_1" name="q2" value="commuting">
                                                        <label for="q2_1">Commuting to work</label><br>
                                                        <input type="radio" class="circle" id="q2_2" name="q2" value="running_errands">
                                                        <label for="q2_2">Running errands/appointments</label><br>
                                                        <input type="radio" class="circle" id="q2_3" name="q2" value="social_leisure">
                                                        <label for="q2_3">Social/leisure activities</label><br>
                                                        <input type="radio" class="circle" id="q2_4" name="q2" value="airport">
                                                        <label for="q2_4">Airport/travel transportation</label>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>
                                                        <h5 class="question">3. How satisfied are you with the availability of cabs in your area?</h5>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="radio-options">
                                                        <input type="radio" class="circle" id="q3_1" name="q3" value="very_satisfied">
                                                        <label for="q3_1">Very satisfied</label><br>
                                                        <input type="radio" class="circle" id="q3_2" name="q3" value="somewhat_satisfied">
                                                        <label for="q3_2">Somewhat satisfied</label><br>
                                                        <input type="radio" class="circle" id="q3_3" name="q3" value="neutral">
                                                        <label for="q3_3">Neutral</label><br>
                                                        <input type="radio" class="circle" id="q3_4" name="q3" value="somewhat_dissatisfied">
                                                        <label for="q3_4">Somewhat dissatisfied</label><br>
                                                        <input type="radio" class="circle" id="q3_5" name="q3" value="very_dissatisfied">
                                                        <label for="q3_5">Very dissatisfied</label>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>
                                                        <h5 class="question">4. Rate the following factors in order of importance when choosing a cab service:</h5>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="radio-options">
                                                        <input type="radio" class="circle" id="q4_1" name="q4" value="cost">
                                                        <label for="q4_1">Cost</label><br>
                                                        <input type="radio" class="circle" id="q4_2" name="q4" value="convenience">
                                                        <label for="q4_2">Convenience</label><br>
                                                        <input type="radio" class="circle" id="q4_3" name="q4" value="cleanliness">
                                                        <label for="q4_3">Cleanliness of vehicle</label><br>
                                                        <input type="radio" class="circle" id="q4_4" name="q4" value="professionalism">
                                                        <label for="q4_4">Professionalism of driver</label><br>
                                                        <input type="radio" class="circle" id="q4_5" name="q4" value="safety">
                                                        <label for="q4_5">Ride safety</label>
                                                    </td>
                                                </tr>

                                                <tr>
                                                    <td>
                                                        <h5 class="question">5. How do you typically book a cab?</h5>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="radio-options">
                                                        <input type="radio" class="circle" id="q5_1" name="q5" value="mobile_app">
                                                        <label for="q5_1">Mobile app</label><br>
                                                        <input type="radio" class="circle" id="q5_2" name="q5" value="website">
                                                        <label for="q5_2">Website</label><br>
                                                        <input type="radio" class="circle" id="q5_3" name="q5" value="call_dispatcher">
                                                        <label for="q5_3">Call dispatcher</label><br>
                                                        <input type="radio" class="circle" id="q5_4" name="q5" value="hail_on_street">
                                                        <label for="q5_4">Hail on street</label>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>
                                                        <h5 class="question">6. What is your preferred method of payment?</h5>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="radio-options">
                                                        <input type="radio" class="circle" id="q6_1" name="q6" value="cash">
                                                        <label for="q6_1">Cash</label><br>
                                                        <input type="radio" class="circle" id="q6_2" name="q6" value="card">
                                                        <label for="q6_2">Credit/debit card</label><br>
                                                        <input type="radio" class="circle" id="q6_3" name="q6" value="mobile_wallet">
                                                        <label for="q6_3">Mobile wallet (Apple Pay, Google Pay etc)</label>
                                                    </td>
                                                </tr>

                                                <tr>
                                                    <td>
                                                        <h5 class="question">7. How satisfied are you with the pricing of cab services?</h5>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="radio-options">
                                                        <input type="radio" class="circle" id="q7_1" name="q7" value="very_satisfied">
                                                        <label for="q7_1">Very satisfied</label><br>
                                                        <input type="radio" class="circle" id="q7_2" name="q7" value="somewhat_satisfied">
                                                        <label for="q7_2">Somewhat satisfied</label><br>
                                                        <input type="radio" class="circle" id="q7_3" name="q7" value="neutral">
                                                        <label for="q7_3">Neutral</label><br>
                                                        <input type="radio" class="circle" id="q7_4" name="q7" value="somewhat_dissatisfied">
                                                        <label for="q7_4">Somewhat dissatisfied</label><br>
                                                        <input type="radio" class="circle" id="q7_5" name="q7" value="very_dissatisfied">
                                                        <label for="q7_5">Very dissatisfied</label>
                                                    </td>
                                                </tr>

                                                <tr>
                                                    <td>
                                                        <h5 class="question">8. Have you experienced any issues with cab drivers in the past year? If so, what issues?</h5>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="radio-options   ">
                                                        <input type="radio" class="circle" id="q8_1" name="q8" value="long_wait_times">
                                                        <label for="q8_1">Long wait times</label><br>
                                                        <input type="radio" class="circle" id="q8_2" name="q8" value="unprofessional_behavior">
                                                        <label for="q8_2">Unprofessional driver behavior</label><br>
                                                        <input type="radio" class="circle" id="q8_3" name="q8" value="vehicle_cleanliness_issues">
                                                        <label for="q8_3">Vehicle cleanliness issues</label><br>
                                                        <input type="radio" class="circle" id="q8_4" name="q8" value="safety_concerns">
                                                        <label for="q8_4">Safety concerns</label><br>
                                                        <input type="radio" class="circle" id="q8_5" name="q8" value="incorrect_route">
                                                        <label for="q8_5">Incorrect route/long distances</label><br>
                                                        <input type="radio" class="circle" id="q8_6" name="q8" value="none">
                                                        <label for="q8_6">None</label>
                                                    </td>
                                                </tr>

                                                <tr>
                                                    <td>
                                                        <h5 class="question">9. How likely are you to recommend the cab service to others?</h5>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="radio-options">
                                                        <input type="radio" class="circle" id="q9_1" name="q9" value="very_likely">
                                                        <label for="q9_1">Very likely</label><br>
                                                        <input type="radio" class="circle" id="q9_2" name="q9" value="somewhat_likely">
                                                        <label for="q9_2">Somewhat likely</label><br>
                                                        <input type="radio" class="circle" id="q9_3" name="q9" value="neutral">
                                                        <label for="q9_3">Neutral</label><br>
                                                        <input type="radio" class="circle" id="q9_4" name="q9" value="somewhat_unlikely">
                                                        <label for="q9_4">Somewhat unlikely</label><br>
                                                        <input type="radio" class="circle" id="q9_5" name="q9" value="very_unlikely">
                                                        <label for="q9_5">Very unlikely</label>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>
                                                        <h5 class="question">10. Please provide any other feedback or suggestions to improve the cab rental service.</h5>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>
                                                        <textarea id="q10" name="q10" placeholder="Any Suggestions" rows="4" class="suggestion"></textarea>
                                                    </td>
                                                </tr>

                                            </table>
                                            <button type="submit" name="submit" class="submit_btn btn btn-outline-primary">Submit</button>
                                        </div>


                        </form>
                    </div>

                </div>
            </div>

        </section>
        <style>
            .row {
                --bs-gutter-x: 1.5rem;
                --bs-gutter-y: 0;
                display: flex;
                flex-wrap: wrap;
                margin-top: calc(-1* var(--bs-gutter-y));
                margin-right: calc(-0.5* var(--bs-gutter-x));
                margin-left: calc(-0.5* var(--bs-gutter-x));
                justify-content: center;
            }

            .comp-property {
                background-color: #025CA9;
            }

            .radio-options {
                text-align: left;
                padding-left: 15px;
                color: white;
                font-size: 16px;
            }

            .radio-options label {
                display: inline-block;

            }

            .question {
                color: white;
                margin: 10px;
                /* font-size: 20px; */
                text-align: start;
            }

            .circle {
                display: none;
            }

            .circle+label {
                position: relative;
                padding-left: 35px;
                cursor: pointer;
                line-height: 24px;
            }

            .circle+label::before {
                content: "";
                display: inline-block;
                height: 24px;
                border-radius: 50%;
                border: 2px solid #ffffff;
                position: absolute;
                left: 0;
                top: 0;
                width: 20px;
                height: 20px;
                vertical-align: middle;
                cursor: pointer;
            }


            .circle:checked+label::before {
                background-color: #ffffff;
            }

            .text-center {
                text-align: Start !important;
            }

            .submit_btn {
                height: 40px;
                text-align: center;
                margin-left: 0px;
                background-color: white;
                color: black;
            }

            .suggestion {
                width: 100%;

            }

            @media (max-width:768px) {
                .submit_btn {
                    height: 40px;
                    text-align: center;
                    margin-left: 0px;
                    background-color: white;
                    color: black;
                }


            }

            .driver_img {
                width: 50%;
                height: 50%;
                -o-object-fit: cover;
                object-fit: cover;
                position: relative;
                margin-top: 10px;
                left: 0px;

            }

            @media (min-width:768px) {
                .driver_img {
                    width: 50%;
                    height: 50%;
                    -o-object-fit: cover;
                    object-fit: cover;
                    position: relative;
                    margin-top: 20px;
                    left: -10px;

                }
            }

            .avatar-xl {
                height: 8rem;
                width: 8rem;
                margin-bottom: -60px;
            }

            .comp-property ul li {
                font-size: 13px;
                font-weight: 500;
                list-style: none;
                padding: 12px 0;
                border: none;
            }

            .dcolor {
                color: white;
                text-align: center;
            }

            button,
            input,
            optgroup,
            select,
            textarea {
                margin: 0;
                font-family: inherit;
                font-size: inherit;
                line-height: inherit;
                text-align: center;

            }

            .main_container {
                text-align: center;

            }

            /* -----------------Rating--------------- */
            .main_cont {
                padding: 0px;
                text-align: center;
            }

            .star-widget input {
                display: none;
            }

            .star-widget .star-label {
                font-size: 28px;
                color: #ffffff;
                padding-right: 33px;
                float: right;
                transition: all 0.2s ease;
            }

            .star-widget .star-input:not(:checked)~.star-label:hover,
            .star-widget .star-input:not(:checked)~.star-label:hover~.star-label {
                color: #fd4;
                cursor: pointer;
            }

            .star-widget .star-input:checked~.star-label {
                color: #fd4;
                cursor: pointer;
            }

            .star-widget .star-input#rate-5:checked~.star-label {
                color: #fe7;
                cursor: pointer;
                text-shadow: 0 0 20px #952;
            }

            .ratingText {
                width: 100%;
                font-size: 25px;
                color: #fe7;
                font-weight: 500;
                margin: 5px 0 20px 0;
                text-align: center;
                transition: all 0.2s ease;
            }
        </style>
        <!-- =======================
Contact form and vector END -->

        <!-- =======================
Map START -->

        <!-- =======================
Map END -->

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
    <!-- ===========================Rating Script Start=================================== -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const starInputs = document.querySelectorAll('.star-widget input[type="radio"]');
            const textarea = document.querySelector('.form-container');
            const ddetail = document.querySelector('.ddetails');
            const btn = document.querySelector('.btn');

            starInputs.forEach(input => {
                input.addEventListener('change', function() {
                    if (this.checked) {
                        textarea.style.display = 'block';
                        ddetail.style.display = 'block';
                        btn.style.display = 'block';
                    }
                });
            });
        });
    </script>
    <!-- ===============================Rating Script End=============================== -->
</body>


</html>