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

// Consolidated Cancellation Logic (Must be handled before any HTML output for redirection)
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['bookingid']) && isset($_POST['cancellation_reason'])) {
    include 'db.php';
    
    // Get the POST variables
    $bookingid = mysqli_real_escape_string($conn, $_POST['bookingid']);
    $cancellation_reason = mysqli_real_escape_string($conn, $_POST['cancellation_reason']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);

    // Check if the required fields are filled
    if (empty($bookingid) || empty($cancellation_reason) || empty($description)) {
        $_SESSION['toast'] = "Please fill in all required fields.";
        $_SESSION['toast_type'] = "danger";
        $conn->close();
        header("Location: hotel-booking_details?bookingid=$bookingid");
        exit;
    }

    $check_sql = "SELECT * FROM bookings WHERE bookingid = '$bookingid' AND status NOT IN ('cancel', 'cancelled', 'Rejected')";
    $result = $conn->query($check_sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $checkin_date = $row['checkindate'];
        $current_date = date("Y-m-d");

        if ($checkin_date <= $current_date) {
            $_SESSION['toast'] = "Cancellation is not possible for past or current check-in dates.";
            $_SESSION['toast_type'] = "danger";
            $conn->close();
            header("Location: index");
            exit;
        }

        $stmt = $conn->prepare("UPDATE bookings SET status = 'cancel', cancellation_reason = ?, description = ? WHERE bookingid = ?");
        $stmt->bind_param("sss", $cancellation_reason, $description, $bookingid);

        if ($stmt->execute() === TRUE) {
            $_SESSION['toast'] = "Booking Canceled successfully.";
            $_SESSION['toast_type'] = "success";
            $stmt->close();
            $conn->close();
            header("Location: hotel-booking_details?bookingid=$bookingid");
            exit;
        } else {
            $_SESSION['toast'] = "Error: " . $stmt->error;
            $_SESSION['toast_type'] = "danger";
            $stmt->close();
            $conn->close();
            header("Location: hotel-booking_details?bookingid=$bookingid");
            exit;
        }
    } else {
        $_SESSION['toast'] = "Booking already canceled or not found.";
        $_SESSION['toast_type'] = "danger";
        $conn->close();
        header("Location: hotel-mybookings");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Cancellation - Processe | BookYourTrips</title>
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
<style>
    .outer {
        height: 100vh;
        min-width: 70vw;
        display: flex;
        box-sizing: border-box;
    }

    .progress-container {
        display: flex;
        height: 100%;
        padding: 5vh 10%;
        flex: 1;
    }

    .progress-step {
        display: flex;
        flex-direction: column;
        position: relative;
        padding: 0 20px;
    }

    .progress-step .step {
        line-height: 20px;
        cursor: default;
        min-height: 30px;
        position: relative;
    }

    .progress-step .step::before {
        content: "";
        background: #333;
        border-radius: 50%;
        position: absolute;
        left: -20px;
        top: 50%;
        transform: translateX(-50%) translateY(-50%);
        width: 10px;
        height: 10px;
    }

    .progress-step .step::after {
        content: "";
        background: #333;
        position: absolute;
        left: -20px;
        top: 50%;
        height: 100%;
        width: 2px;
        transform: translateX(-50%);
    }

    .progress-step .step.current {
        color: #333;
        font-weight: bold;
    }

    .progress-step .step.current::before {
        background: #333;
        width: 20px;
        height: 20px;
    }

    .progress-step .step.current ~ .step {
        color: #666;
    }

    .progress-step .step.current ~ .step::before {
        background: #666;
        width: 5px;
        height: 5px;
    }

    .progress-step .step:last-of-type::after {
        display: none;
    }

    .done.current {
        color: #62af0b !important;
    }

    .done.current::before {
        background: #62af0b !important;
    }

    .dark .done.current {
        color: lightgreen !important;
    }

    .dark .done.current::before {
        background: lightgreen !important;
    }

    .dark .progress-step .step::before,
    .dark .progress-step .step::after {
        background: lightgray;
    }

    .dark .progress-step .step.current {
        color: white;
    }

    .dark .progress-step .step.current::before {
        background: white;
    }

    .dark .progress-step .step.current ~ .step {
        color: #666;
    }

    .dark .progress-step .step.current ~ .step::before {
        background: #666;
    }


</style>
<style>
    .step {
        position: relative;
        min-height: 80px;
        color: rgb(128, 128, 128);
        margin-top: 50px;
        margin-left: 50px;
    }

    .step + .step {
        margin-top: 1.5em;
    }

    .step > div:first-child {
        position: static;
        height: 0;
    }

    .step > div:not(:first-child) {
        margin-left: 1.5em;
        padding-left: 1em;
    }

    .step.step-active {
        color: green;
    }

    .step.step-active .circle {
        background-color:green;
    }

    /* Circle */
    .circle {
        background: rgb(128, 128, 128);
        position: relative;
        width: 1.5em;
        height: 1.5em;
        line-height: 1.5em;
        border-radius: 50%;
        color: #fff;
        text-align: center;
        box-shadow: 0 0 0 3px #fff;
    }

    /* Vertical Line */
    .circle:after {
        content: ' ';
        position: absolute;
        display: block;
        top: 1px;
        right: 50%;
        bottom: 1px;
        left: 50%;
        height: 100%;
        width: 1px;
        transform: scale(1, 2);
        transform-origin: 50% -100%;
        background-color: rgba(0, 0, 0, 0.25);
        z-index: -1;
    }

    .step:last-child .circle:after {
        display: none;
    }

    /* Stepper Titles */
    .title {
        line-height: 1.5em;
        font-weight: bold;
        margin-left: 10px;
    }

    .caption {
        font-size: 0.8em;
        margin-left: 10px;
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
            <button class="navbar-toggler ms-auto ms-sm-0 p-0 p-sm-2" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarCollapse" aria-controls="navbarCollapse" aria-expanded="false"
                    aria-label="Toggle navigation">
                <span class="navbar-toggler-animation">
                    <span></span>
                    <span></span>
                    <span></span>
                </span>
                <span class="d-none d-sm-inline-block small">Menu</span>
            </button>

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
<main>
    <section>
        <div class="container">
            <div class="row g-4 g-lg-5">

                <!-- Left side content START -->
                <div class="col-xl-8">
                    <div class="vstack gap-5">
                        <!-- Hotel information START -->
                        <div class="card shadow">
                            <!-- Card header -->
                            <div class="card-header p-4 border-bottom">
                                <!-- Title -->
                                <h3 class="mb-0"><i class="fa-solid fa-hotel me-2"></i>Hotel Information</h3>
                            </div>

                            <!-- Card body START -->
                            <div class="card-body p-4">
                                <!-- Card list START -->
                                <?php
                                // Include database connection file
                                include 'db.php';

                                // Check if 'bookingid' is set in the URL parameters
                                if (isset($_GET["bookingid"])) {
                                    // Sanitize the input to prevent SQL injection
                                    $bookingid = $conn->real_escape_string($_GET["bookingid"]);

                                    // Prepare and execute SQL query to retrieve booking details
                                    $sql = "SELECT * FROM bookings WHERE bookingid = '$bookingid'";
                                    $result = $conn->query($sql);

                                    // Check if any rows are returned
                                    if ($result->num_rows > 0) {
                                        // Loop through each row
                                        while ($row = $result->fetch_assoc()) {
                                            // Output the HTML structure for each booking
                                            echo '<div class="card mb-4">
                            <div class="row align-items-center">
                                <!-- Image -->
                                <div class="col-sm-6 col-md-3">
                                    <img alt="" class="card-img" src="assets/images/Hotelimages/' . $row['hotelimg'] . '">
                                </div>

                                <!-- Card Body -->
                                <div class="col-sm-6 col-md-9">
                                    <div class="card-body pt-3 pt-sm-0 p-0">
                                        <!-- Title -->
                                        <h5 class="card-title"><a href="#">' . $row['hotelname'] . '</a></h5>
                                        <p class="small mb-2"><i class="bi bi-geo-alt me-2"></i>' . $row['hotelcity'] . '</p>

                                        <!-- Rating star -->
                                        <!-- You can add rating stars here if needed -->
                                    </div>
                                </div>
                            </div>
                        </div>';
                                            // Output additional information
                                            echo '<div class="row g-4">
                            <!-- Item -->
                            <div class="col-lg-4">
                                <div class="bg-light py-3 px-4 rounded-3">
                                    <h6 class="fw-light small mb-1">Check-in</h6>
                                    <h5 class="mb-1">' . $row['checkindate'] . '</h5>
                                    <small><i class="bi bi-alarm me-1"></i>11:00 am</small>
                                </div>
                            </div>

                            <!-- Item -->
                            <div class="col-lg-4">
                                <div class="bg-light py-3 px-4 rounded-3">
                                    <h6 class="fw-light small mb-1">Check out</h6>
                                    <h5 class="mb-1">' . $row['checkoutdate'] . '</h5>
                                    <small><i class="bi bi-alarm me-1"></i>11:00 am</small>
                                </div>
                            </div>

                            <!-- Item -->
                            <div class="col-lg-4">
                                <div class="bg-light py-3 px-4 rounded-3">
                                    <h6 class="fw-light small mb-1">Rooms & Guests</h6>
                                    <h5 class="mb-1">' . ($row['childrencount'] + $row['adultscount']) . ' G - ' . $row['roomscount'] . ' R</h5>
                                    <small><i class="bi bi-brightness-high me-1"></i>' . $row['totalnightsstayed'] . 'Nights</small>
                                </div>
                            </div>
                        </div>';
                                        }
                                    } else {
                                        // If no bookings found, display a message
                                        echo "No bookings found with the provided ID.";
                                    }

                                    // Close the result set
                                    $result->close();
                                } else {
                                    // If 'bookingid' is not set in the URL parameters, display a message
                                    echo "No booking ID provided.";
                                }

                                // Close database connection
                                $conn->close();
                                ?>

                                <!-- Card list END -->


                            </div>

                            <!-- Card body END -->
                        </div>
                        <!-- Hotel information END -->

                        <!-- Guest detail START -->
                        <div class="card shadow">
                            <!-- Card header -->
                            <div class="card-header border-bottom p-4">
                                <h4 class="card-title mb-0"><i class="bi bi-people-fill me-2"></i>Guest Details</h4>
                            </div>

                            <!-- Card body START -->


                            <div class="card-body p-4">
                                <!-- Form START -->
                                <?php
                                // Include database connection file
                                include 'db.php';

                                // Check if 'bookingid' is set in the URL parameters
                                if (isset($_GET["bookingid"])) {
                                    // Sanitize the input to prevent SQL injection
                                    $bookingid = $conn->real_escape_string($_GET["bookingid"]);

                                    // Prepare and execute SQL query to retrieve booking details
                                    $sql = "SELECT * FROM bookings WHERE bookingid = '$bookingid'";
                                    $result = $conn->query($sql);

                                    // Check if any rows are returned
                                    if ($result->num_rows > 0) {
                                        // Loop through each row
                                        while ($row = $result->fetch_assoc()) {
                                            echo '<div class="row justify-content-between text-start mb-4">
                                    <div class="col-lg-5">
                                        <ul class="list-group list-group-borderless">
                                            <li class="list-group-item d-sm-flex justify-content-between align-items-center">
                                                <span class="mb-0"><i class="bi bi-vr fa-fw me-2"></i>Booking ID:</span>
                                                <span class="h6 fw-normal mb-0">BS-58678</span>
                                            </li>
                                            <li class="list-group-item d-sm-flex justify-content-between align-items-center">
                                                <span class="mb-0"><i class="bi bi-person fa-fw me-2"></i>Booked by:</span>
                                                <span class="h6 fw-normal mb-0">' . $row['username'] . '</span>
                                            </li>
                                            <li class="list-group-item d-sm-flex justify-content-between align-items-center">
                                                <span class="mb-0"><i class="bi bi-wallet2 fa-fw me-2"></i>Payment Method:</span>
                                                <span class="h6 fw-normal mb-0">Credit card</span>
                                            </li>

                                            <li class="list-group-item d-sm-flex justify-content-between align-items-center">
                                                <span class="mb-0"><i class="fa fa-hotel me-2"></i>Floor No.:</span>
                                                <span class="h6 fw-normal mb-0">' . $row['floorno'] . '</span>
                                            </li>
                                        </ul>
                                    </div>

                                    <div class="col-lg-5">
                                        <ul class="list-group list-group-borderless">
                                            <li class="list-group-item d-sm-flex justify-content-between align-items-center">
                                                <span class="mb-0"><i class="bi bi-calendar fa-fw me-2"></i>Booking Date:</span>
                                                <span class="h6 fw-normal mb-0">' . $row['bookeddate'] . '</span>
                                            </li>
                                           
                                            <li class="list-group-item d-sm-flex justify-content-between align-items-center">
                                                <span class="mb-0"><i class="fa fa-hotel me-2"></i>Room No.:</span>
                                                <span class="h6 fw-normal mb-0">' . $row['roomno'] . '</span>
                                            </li>
                                            <li class="list-group-item d-sm-flex justify-content-between align-items-center">
                                                <span class="mb-0"><i class="bi bi-wallet me-2"></i>Total Price:</span>
                                                <span class="h6 fw-normal mb-0">' . $row['price'] . '</span>
                                            </li>
                                        </ul>
                                    </div>
                                </div>';


                                        }
                                    } else {
                                        // If no bookings found, display a message
                                        echo "No bookings found with the provided ID.";
                                    }

                                    // Close the result set
                                    $result->close();
                                } else {
                                    // If 'bookingid' is not set in the URL parameters, display a message
                                    echo "No booking ID provided.";
                                }

                                // Close database connection
                                $conn->close();
                                ?>


                            </div>


                            <!-- Card body END -->
                        </div>
                        <!-- Guest detail END -->

                    </div>
                </div>
                <!-- Left side content END -->

                <!-- Right side content START -->
                <aside class="col-xl-4">
                    <div class="row g-4">


                        <!-- Information START -->
                        <div class="col-md-6 col-xl-12">
                            <div class="card card-body border p-4">
                                <div class="cardt-title mb-3">
                                    <h5 class="mb-0">Cancellation & Date Change Charges</h5>
                                </div>

                                <h6 class="text-danger">Non Refundable</h6>
                                <p class="mb-2">
                                    The cancellation policy for this booking will vary depending on how close to the
                                    check-in date you cancel your reservation. Please refer to the hotel's fare rules
                                    for more details.</p>
                                <!-- <div><a href="#" class="btn btn-link p-0 mb-0 text-danger text-decoration-underline"
                                        data-bs-toggle="modal" data-bs-target="#cancellation">
                                        <i class="bi bi-x-circle text-danger me-1"></i>
                                        Cancel Your Booking
                                    </a></div> -->
                                    <?php
include 'db.php';

$bookingid = $_GET['bookingid'];

// $sql = "SELECT status FROM bookings WHERE bookingid='$bookingid'";
// $result = mysqli_query($conn,$sql);
// $row = mysqli_fetch_assoc($result);

// $status = $row['status'];
$sql = "SELECT status, checkindate, price, refundStatus FROM bookings WHERE bookingid='$bookingid'";
$result = mysqli_query($conn,$sql);
$row = mysqli_fetch_assoc($result);

$status = $row['status'];
$refundStatus = $row['refundStatus'];
$checkin = $row['checkindate']; //  THIS WAS MISSING
//  REFUND LOGIC DISPLAY PURPOSE
if($status == 'Rejected' || $status == 'Agent Rejected' || $refundStatus == 'Rejected' || $refundStatus == 'Agent Rejected'){
    $refundAmount = $row['price']; // full refund
}
?>

<div>

<!-- <?php if($status != 'cancel' && $status != 'cancelled'){ ?>

<a href="#" class="btn btn-link p-0 mb-0 text-danger text-decoration-underline"
data-bs-toggle="modal" data-bs-target="#cancellation">
<i class="bi bi-x-circle text-danger me-1"></i>
Cancel Your Booking
</a>

<?php } else { ?>

<span class="text-success fw-bold">
<i class="bi bi-check-circle me-1"></i>Booking Cancelled
</span>

<?php } ?> -->
<!-- <?php if($status != 'cancel' && $status != 'cancelled'){ ?>

<a href="#" 
class="btn btn-link p-0 mb-0 text-danger text-decoration-underline cancel-btn"
data-checkin="<?php echo $checkin; ?>">
<i class="bi bi-x-circle text-danger me-1"></i>
Cancel Your Booking
</a>

<?php } else { ?>

<span class="text-success fw-bold">
<i class="bi bi-check-circle me-1"></i>Booking Cancelled
</span>

<?php } ?> -->
<?php if($status != 'cancel' && $status != 'cancelled' && $status != 'Rejected' && $status != 'Agent Rejected' && $refundStatus != 'Rejected' && $refundStatus != 'Agent Rejected'){ ?>

<a href="#" 
class="btn btn-link p-0 mb-0 text-danger text-decoration-underline cancel-btn"
data-checkin="<?php echo $checkin; ?>">
<i class="bi bi-x-circle text-danger me-1"></i>
Cancel Your Booking
</a>

<?php } else if($status == 'Rejected' || $status == 'Agent Rejected' || $refundStatus == 'Rejected' || $refundStatus == 'Agent Rejected'){ ?>

<span class="text-warning fw-bold">
<i class="bi bi-x-circle me-1"></i>Booking Rejected by Agent
</span>

<?php } else { ?>

<span class="text-success fw-bold">
<i class="bi bi-check-circle me-1"></i>Booking Cancelled
</span>

<?php } ?>

</div>
                            </div>
                        </div>
                        <?php if($status == 'Rejected' || $status == 'Agent Rejected' || $refundStatus == 'Rejected' || $refundStatus == 'Agent Rejected'): ?>
    <div class="alert alert-success mt-2">
        <strong>Full Refund Applicable</strong><br>
        Amount: ₹<?php echo $refundAmount; ?>
    </div>
<?php endif; ?>
                        <!-- Information END -->
                        <!-- Cancellation modal START -->
                        <div class="modal fade" id="cancellation" aria-hidden="true">
                            <div class="modal-dialog modal-md">
                                <div class="modal-content">
                                    <!-- Title -->
                                    <div class="modal-header">
                                        <h5 class="modal-title mb-2" id="cancellationlabel">Reason for Cancellation
                                            Charges</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                aria-label="Close"></button>
                                    </div>
                                    <!-- Body -->
                                    <div class="modal-body p-3 mt-3">
                                        <?php
                                        // Include database connection file
                                        include 'db.php';

                                        // Check if 'bookingid' is set in the URL parameters
                                        if (isset($_GET["bookingid"])) {
                                            // Sanitize the input to prevent SQL injection
                                            $bookingid = $conn->real_escape_string($_GET["bookingid"]);

                                            // Prepare and execute SQL query to retrieve booking details
                                            $sql = "SELECT * FROM bookings WHERE bookingid = '$bookingid'";
                                            $result = $conn->query($sql);

                                            // Check if any rows are returned
                                            if ($result->num_rows > 0) {
                                                // Loop through each row
                                                while ($row = $result->fetch_assoc()) {

                                                    echo '<form method="POST" action="" onsubmit="return handleCancellationSubmission(this);">
                <!-- Choose type -->
                <div class="col-12 mt-2 mb-1">
                    <label class="form-label">Choose Cancellation Reason *</label>
                    <select class="form-select js-choice" name="cancellation_reason" >
                        <option value="">Select reason</option>
                        <option value="Personal Illness or Health Issues">Personal Illness or Health Issues</option>
                        <option value="Change of Plans">Change of Plans</option>
                        <option value="Flight Cancellations or Delays">Flight Cancellations or Delays</option>
                        <option value="Found a Better Deal">Found a Better Deal</option>
                        <option value="Dissatisfaction with Hotel">Dissatisfaction with Hotel</option>
                        <option value="Event Cancellation">Event Cancellation</option>
                    </select>
                </div>

                <!-- Short description -->
                <div class="col-12 mt-2 mb-3">
                    <label class="form-label">Short description *</label>
                    <textarea class="form-control" rows="4" placeholder="Enter keywords" name="description" ></textarea>
                </div>
                <input type="hidden" name="bookingid" value="' . $row['bookingid'] . '">
                <input type="hidden" name="username" value="' . $row['username'] . '">

                <div class="text-end">
                    <button type="submit" class="btn btn-primary next-btn mb-0">Confirm</button>
                </div>
            </form>';

                                                }
                                            } else {
                                                // If no bookings found, display a message
                                                echo "No bookings found with the provided ID.";
                                            }

                                            // Close the result set
                                            $result->close();
                                        } else {
                                            // If 'bookingid' is not set in the URL parameters, display a message
                                            echo "If 'bookingid' is not set in the URL parameters, display a message";
                                        }
                                        

                                        // Close database connection
                                        $conn->close();
                                        ?>


                                    </div>
                                </div>
                            </div>
                        </div>





                        <!-- Display Cancellation Status -->
                        <?php
                        include 'db.php';

                        // Check if 'bookingid' is set in the URL parameters
                        if (isset($_GET["bookingid"])) {
                            $bookingid = $conn->real_escape_string($_GET["bookingid"]);

                            // Prepare and execute SQL query to retrieve booking details
                            $sql = "SELECT * FROM bookings WHERE bookingid = '$bookingid'";
                            $result = $conn->query($sql);

                            // Check if any rows are returned
                            if ($result->num_rows > 0) {
                                // Fetch booking details from the first row
                                $row = $result->fetch_assoc();

                                // Check if the booking status is 'cancel' or 'cancelled'
                                if (in_array($row['status'], ['cancel', 'cancelled'])) {
                                    // Fetch status values from the database
                                    $status = $row['status'];
                                    $cancellationstatus = $row['cancellationstatus'];
                                    $refundStatus = $row['refundStatus'];
                                    $approvedDate = $row['cancellationdate']; // Assuming you have a column 'approved_date' in your 'bookings' table

                                    // Calculate the date 2 days after the approved date
                                    $approvedDateTime = new DateTime($approvedDate);
                                    $approvedDateTime->modify('+2 days');
                                    $refundEligibleDate = $approvedDateTime->format('Y-m-d');

                                    // Get the current date
                                    $currentDate = new DateTime();
                                    $currentDateFormatted = $currentDate->format('Y-m-d');

                                    // Determine the active steps based on status values and date comparison
                                    $step1_class = ($status == 'cancel' && $cancellationstatus == 1) || ($status == 'cancelled' && $cancellationstatus == 0 ) || ($status == 'cancel' && $cancellationstatus == 0 ) ? 'step-active' : '';
                                    $step2_class = ($status == 'cancelled' && $cancellationstatus == 0 ) || ($status == 'cancel' && $cancellationstatus == 0 ) ? 'step-active' : '';
                                    $step3_class = ($status == 'cancelled' && $cancellationstatus == 0 && $refundStatus == 'Refunded' && $currentDateFormatted >= $refundEligibleDate) ? 'step-active' : '';

                                    ?>
                                    <div class="container shadow mt-5 border rounded-3">
                                        <div class="card-header border-bottom mt-5">
                                            <h5 class="card-title mb-0 ms-3">Cancellation Status</h5>
                                        </div>
                                        <div class="row justify-content-center">
                                            <div class="col-12">
                                                <div class="step <?php echo $step1_class; ?>">
                                                    <div class="d-flex align-items-center">
                                                        <div class="circle"><?php echo $step1_class ? '<i class="fa fa-check"></i>' : '1'; ?></div>
                                                        <div class="ml-3">
                                                            <div class="title">Booking Cancelled</div>
                                                            <div class="caption"></div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="step <?php echo $step2_class; ?>">
                                                    <div class="d-flex align-items-center">
                                                        <div class="circle"><?php echo $step2_class ? '<i class="fa fa-check"></i>' : '2'; ?></div>
                                                        <div class="ml-3">
                                                            <div class="title">Agent Initiated Refund</div>
                                                            <div class="caption">This is description of second step.</div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <?php if ($step3_class) { ?>
                                                    <div class="step step-active">
                                                        <div class="d-flex align-items-center">
                                                            <div class="circle"><i class="fa fa-check"></i></div>
                                                            <div class="ml-3">
                                                                <div class="title">Refunded</div>
                                                                <div class="caption">Refund has been processed.</div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                <?php } ?>
                                            </div>
                                        </div>
                                    </div>
                                    <?php
                                }
                            }

                            // Close the result set
                            $result->close();
                        }

                        // Close database connection
                        $conn->close();
                        ?>




                    </div>
                </aside>
                <!-- Right side content END -->
                 
            </div> <!-- Row END -->
        </div>
    </section>

</main>
<!-- **************** MAIN CONTENT START **************** -->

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

<!-- Vendors -->
<script src="assets/vendor/glightbox/js/glightbox.js"></script>
<script src="assets/vendor/flatpickr/js/flatpickr.min.js"></script>
<script src="assets/vendor/choices/js/choices.min.js"></script>
<script src="assets/vendor/tiny-slider/tiny-slider.js"></script>
<script src="assets/vendor/sticky-js/sticky.min.js"></script>

<!-- ThemeFunctions -->
<script src="assets/js/functions.js"></script>
<div id="toastContainer" class="toast-container position-fixed top-0 start-50 translate-middle-x p-3"></div>

<script>
    function showToast(message, type = 'success') {
        const toastContainer = document.getElementById('toastContainer');
        if (!toastContainer) return;
        
        const toastId = 'toast-' + Date.now();
        const toastHTML = `
            <div id="${toastId}" class="toast align-items-center text-bg-${type} border-0 mb-2" role="alert" aria-live="assertive" aria-atomic="true">
                <div class="d-flex">
                    <div class="toast-body">
                        ${message}
                    </div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
            </div>
        `;
        toastContainer.insertAdjacentHTML('beforeend', toastHTML);
        const toastElement = document.getElementById(toastId);
        const toast = new bootstrap.Toast(toastElement, {
            autohide: true,
            delay: 5000
        });
        toast.show();
        toastElement.addEventListener('hidden.bs.toast', () => {
            toastElement.remove();
        });
    }

    // Handle cancellation form submission
    function handleCancellationSubmission(form) {
        if (form.getAttribute('data-submitting') === 'true') {
            return false;
        }

        const reason = form.querySelector('select[name="cancellation_reason"]').value;
        const description = form.querySelector('textarea[name="description"]').value;

        if (!reason) {
            showToast("Please select a cancellation reason.", "danger");
            return false;
        }

        // Validate description: minimum 3 letters and letters only
        const letterOnlyRegex = /^[A-Za-z\s]+$/;
        const letterCount = (description.match(/[A-Za-z]/g) || []).length;

        if (letterCount < 3 || !letterOnlyRegex.test(description)) {
            showToast("Description must be at least 3 letters long and contain only letters.", "danger");
            return false;
        }
        
        const submitBtn = form.querySelector('button[type="submit"]');
        if (submitBtn) {
            setTimeout(() => {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Processing...';
            }, 10);
        }
        
        form.setAttribute('data-submitting', 'true');
        return true;
    }

    document.querySelectorAll('.cancel-btn').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();

            let checkinDate = this.getAttribute('data-checkin');
            let today = new Date().toISOString().split('T')[0];

            if (checkinDate <= today) {
                showToast("Cancellation is not possible for today or past dates.", "danger");
            } else {
                var modal = new bootstrap.Modal(document.getElementById('cancellation'));
                modal.show();
            }
        });
    });
</script>

<?php
if (isset($_SESSION['toast'])) {
    $message = $_SESSION['toast'];
    $type = $_SESSION['toast_type'] ?? 'success';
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