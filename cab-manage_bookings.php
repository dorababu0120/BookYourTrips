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

// Consolidated Cancellation Logic (Must be handled before any HTML output for redirection)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['userbillingId']) && isset($_POST['description'])) {
    include 'db.php';
    
    $manageid = mysqli_real_escape_string($conn, $_POST['userbillingId']);
    $cancelReason = mysqli_real_escape_string($conn, $_POST['booking_cancel_reason']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $useremail = mysqli_real_escape_string($conn, $_POST['useremail']);

    // Fetch booking details for calculation and notification
    $fetchStatusSql = "SELECT bd.*, c.*, bd.Status as billing_status FROM billing_details bd JOIN cabs c ON bd.cab_booking_id = c.cabid WHERE bd.id = '$manageid'";
    $statusResult = mysqli_query($conn, $fetchStatusSql);
    
    if ($statusResult && mysqli_num_rows($statusResult) > 0) {
        $statusRow = mysqli_fetch_assoc($statusResult);
        $currentStatus = $statusRow['billing_status'];
        $pdate = $statusRow['pickupdate'];
        $paidPrice = floatval($statusRow['HalforFullPayment']);
        $refundtype = $statusRow['RefundType'];

        $pickupDate = new DateTime($pdate);
        $currentDate = new DateTime();
        $interval = $currentDate->diff($pickupDate);
        $daysUntilPickup = $interval->invert ? -1 : $interval->days;

        $isRefundable = ($refundtype == 'Refundable');
        if ($isRefundable) {
            if ($currentStatus == 'Start') {
                if ($daysUntilPickup >= 7) { $refundAmount = $paidPrice * 0.90; $refundPercentage = 90; }
                elseif ($daysUntilPickup >= 3) { $refundAmount = $paidPrice * 0.50; $refundPercentage = 50; }
                elseif ($daysUntilPickup >= 1) { $refundAmount = $paidPrice * 0.25; $refundPercentage = 25; }
                else { $refundAmount = 0; $refundPercentage = 0; }
            } else {
                $refundAmount = $paidPrice; $refundPercentage = 100;
            }
        } else {
            $refundAmount = 0; $refundPercentage = 0;
        }

        $sqlUpdate = "UPDATE billing_details SET status='User Cancel', userCancellationTime=NOW(), RefundAmount='$refundAmount', RefundPercentage='$refundPercentage', cancelReason='$cancelReason', description='$description' WHERE id='$manageid'";
        
        if (mysqli_query($conn, $sqlUpdate)) {
            // Insert into cancel table
            $sqlCancel = "INSERT INTO cancel (bookingid, description, username, email, cancellation_reason)
                        VALUES ('$manageid', '$description', '$username', '$useremail', '$cancelReason')
                        ON DUPLICATE KEY UPDATE description = '$description', cancellation_reason = '$cancelReason'";
            mysqli_query($conn, $sqlCancel);

            // Agent Notification Logic
            $driverid = $statusRow['driver_booking_id'];
            $billingname = $statusRow['billing_name'];
            $fromloc = $statusRow['FromLocation'];
            $ToLoc = $statusRow['ToLocation'];
            
            $fetchNotificationCheck = "SELECT id FROM agentnotification WHERE billingid = '$manageid'";
            $notifCheckRes = mysqli_query($conn, $fetchNotificationCheck);
            if (mysqli_num_rows($notifCheckRes) == 0) {
                $insertNotif = "INSERT INTO agentnotification (driver_booking_id, billing_name, FromLocation, ToLocation, cancelReason, Status, seen, billingid) 
                                VALUES ('$driverid', '$billingname', '$fromloc', '$ToLoc', '$cancelReason', 'Cancel', FALSE, '$manageid')";
                mysqli_query($conn, $insertNotif);
            }

            $_SESSION['toast'] = "Cancellation successful. Refund Amount: ₹" . number_format($refundAmount, 2);
            $_SESSION['toast_type'] = "success";
            header("Location: cab-bookings.php");
            exit;
        } else {
            $_SESSION['toast'] = "Error updating booking: " . mysqli_error($conn);
            $_SESSION['toast_type'] = "danger";
            header("Location: cab-bookings.php");
            exit;
        }
    } else {
        $_SESSION['toast'] = "Booking not found.";
        $_SESSION['toast_type'] = "danger";
        header("Location: cab-bookings.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">


<head>
    <title>Cab Manage Bookings - BookYourTrips</title>

    <!-- Meta Tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="author" content="">
    <meta name="Keyword" content="book your cab">
    <meta name="description" content="Effortlessly manage your cab bookings online. Our platform allows you to book, view, and update your cab reservations with ease. Experience reliable and convenient travel management.">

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

    /* .tabmain {
		margin-left: 30px;
	} */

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

    @media(max-width:768px) {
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

    .pick {
        padding: 15px;
        margin-top: -20px;
    }

    .drop {
        padding: 15px;
        margin-top: -20px;
    }

    .form-select {
        --bs-form-select-bg-img: ;
    }

    @media (min-width: 576px) {
        .p-sm-4 {
            /* padding: 1.6rem !important; */
            padding: 0px;
        }
    }

    .form-control-border1 {
        width: 150px;
        margin-top: -30px;
        border: none;
    }

    .form-control-border2 {
        width: 120px;
        margin-top: -50px;
        border: none;
        background-color: none;
    }

    .card-body {
        -webkit-box-flex: 1;
        -ms-flex: 1 1 auto;
        flex: 1 1 auto;
        /*padding: var(--bs-card-spacer-y) var(--bs-card-spacer-x);*/
        color: var(--bs-card-color);
    }

    .card-title1 {
        margin-bottom: -20px;

    }
</style>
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

    .progress-step .step.current~.step {
        color: #666;
    }

    .progress-step .step.current~.step::before {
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

    .dark .progress-step .step.current~.step {
        color: #666;
    }

    .dark .progress-step .step.current~.step::before {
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

    .step+.step {
        margin-top: 1.5em;
    }

    .step>div:first-child {
        position: static;
        height: 0;
    }

    .step>div:not(:first-child) {
        margin-left: 1.5em;
        padding-left: 1em;
    }

    .step.step-active {
        color: green;
    }

    .step.step-active .circle {
        background-color: green;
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
                        <li class="nav-item"> <a class="nav-link active" href="cab"><i class="fa-solid fa-car me-2"></i>Cab</a></li>
                        <li class="nav-item"><a class="nav-link " href="about"><i class="fa-solid fa-circle-info me-2"></i>AboutUs</a>
                    </li>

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
                                                <li> <a class="dropdown-item" href="cab-list?vehicleType=Sedan">Sedan</a> </li>
                                                <li> <a class="dropdown-item" href="cab-list?vehicleType=Micro">Micro</a> </li>
                                                <li> <a class="dropdown-item" href="cab-list?vehicleType=HATCHBACK">HATCHBACK</a> </li>
                                                <li> <a class="dropdown-item" href="cab-list?vehicleType=SUV">SUV</a> </li>
                                                <li> <a class="dropdown-item" href="cab-list?vehicleType=Coupe">Coupe</a> </li>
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
                        <li class="nav-item"> <a class="nav-link" href="contact"></i>Contact us</a> </li>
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
										<li> <a class="dropdown-item" href="index-hotel-chain.php">Hotel Chain</a></li>
										<li> <a class="dropdown-item" href="index-resort.php">Hotel Resort</a></li>
										<li> <a class="dropdown-item" href="hotel-grid.php">Hotel Grid</a></li>
										<li> <a class="dropdown-item" href="hotel-list.php">Hotel List</a></li>
										<li> <a class="dropdown-item" href="hotel-detail.php">Hotel Detail</a></li>
										<li> <a class="dropdown-item" href="room-detail.php">Room Detail</a></li>
										<li> <a class="dropdown-item" href="hotel-booking.php">Hotel Booking</a></li>
									</ul>
								</li> -->

                        <!-- Dropdown submenu -->

                        <!-- <li class="dropdown-submenu dropend">
									<a class="dropdown-item dropdown-toggle" href="#">Flight</a>
									<ul class="dropdown-menu" data-bs-popper="none">
										<li> <a class="dropdown-item" href="">Flight Home</a></li>
										<li> <a class="dropdown-item" href="flight-list.php">Flight List</a></li>
										<li> <a class="dropdown-item" href="flight-detail.php">Flight Detail</a></li>
										<li> <a class="dropdown-item" href="flight-booking.php">Flight Booking</a></li>
									</ul>
								</li> -->

                        <!-- Dropdown submenu -->

                        <!-- <li class="dropdown-submenu dropend">
									<a class="dropdown-item dropdown-toggle" href="#">Tour</a>
									<ul class="dropdown-menu" data-bs-popper="none">
										<li> <a class="dropdown-item" href="">Tour Home</a></li>
										<li> <a class="dropdown-item" href="tour-grid.php">Tour Grid</a></li>
										<li> <a class="dropdown-item" href="tour-detail.php">Tour Detail</a></li>
										<li> <a class="dropdown-item" href="tour-booking.php">Tour Booking</a></li>
									</ul>
								</li> -->

                        <!-- Dropdown submenu -->

                        <!-- <li class="dropdown-submenu dropend">
									<a class="dropdown-item dropdown-toggle" href="#">Cab</a>
									<ul class="dropdown-menu" data-bs-popper="none">
										<li> <a class="dropdown-item" href="Cab.php">Cab Home</a></li>
										<li> <a class="dropdown-item" href="cab-list.php">Cab List</a></li>
										<li> <a class="dropdown-item" href="cab-detail.php">Cab Detail</a></li>
										<li> <a class="dropdown-item" href="cab-booking.php">Cab Booking</a></li>
									</ul>
								</li> -->

                        <!-- Dropdown submenu -->

                        <!-- <li class="dropdown-submenu dropend">
									<a class="dropdown-item dropdown-toggle" href="#">Directory</a>
									<ul class="dropdown-menu" data-bs-popper="none">
										<li> <a class="dropdown-item" href="index-directory.php">Directory Home</a></li>
										<li> <a class="dropdown-item" href="directory-detail.php">Directory Detail</a></li>
									</ul>
								</li> -->

                        <!-- Dropdown submenu -->

                        <!-- <li class="dropdown-submenu dropend">
									<a class="dropdown-item dropdown-toggle" href="#">Add Listing</a>
									<ul class="dropdown-menu" data-bs-popper="none">
										<li> <a class="dropdown-item" href="join-us.php">Join us</a></li>
										<li> <a class="dropdown-item" href="add-listing.php">Add Listing</a></li>
										<li> <a class="dropdown-item" href="add-listing-minimal.php">Add Listing Minimal</a></li>
										<li> <a class="dropdown-item" href="listing-added.php">Listing Added</a></li>
									</ul>
								</li> -->

                        <!-- Dropdown submenu -->

                        <!-- <li class="dropdown-submenu dropend">
									<a class="dropdown-item dropdown-toggle" href="#">Hero</a>
									<ul class="dropdown-menu" data-bs-popper="none">
										<li> <a class="dropdown-item" href="hero-inline-form.php">Hero Inline Form</a></li>
										<li> <a class="dropdown-item" href="hero-multiple-search.php">Hero Multiple Search</a></li>
										<li> <a class="dropdown-item" href="hero-image-gallery.php">Hero Image Gallery</a></li>
										<li> <a class="dropdown-item" href="hero-split.php">Hero Split</a></li>
									</ul>
								</li>

								<li> <a class="dropdown-item" href="booking-confirm.php">Booking Confirmed</a></li>
								<li> <a class="dropdown-item" href="compare-listing.php">Compare Listing</a></li>
								<li> <a class="dropdown-item" href="Offer-detail.php">Offer Detail</a></li>
							</ul>
						</li> -->

                        <!-- Nav item Pages -->

                        <!-- <li class="nav-item dropdown">
							<a class="nav-link dropdown-toggle" href="#" id="pagesMenu" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Pages</a>
							<ul class="dropdown-menu" aria-labelledby="pagesMenu">

								<li> <a class="dropdown-item" href="about.php">About</a></li>
								<li> <a class="dropdown-item" href="contact.php">Contact</a></li>
								<li> <a class="dropdown-item" href="contact-2.php">Contact 2</a></li>
								<li> <a class="dropdown-item" href="team.php">Our Team</a></li> -->

                        <!-- Dropdown submenu -->

                        <!-- <li class="dropdown-submenu dropend">
									<a class="dropdown-item dropdown-toggle" href="#">Authentication</a>
									<ul class="dropdown-menu" data-bs-popper="none">
										<li> <a class="dropdown-item" href="sign-in.php">Sign In</a></li>
										<li> <a class="dropdown-item" href="sign-up.php">Sign Up</a></li>
										<li> <a class="dropdown-item" href="forgot-password.php">Forgot Password</a></li>
										<li> <a class="dropdown-item" href="two-factor-auth.php">Two factor authentication</a></li>
									</ul>
								</li> -->

                        <!-- Dropdown submenu -->

                        <!-- <li class="dropdown-submenu dropend">
									<a class="dropdown-item dropdown-toggle" href="#">Blog</a>
									<ul class="dropdown-menu" data-bs-popper="none">
										<li> <a class="dropdown-item" href="blog.php">Blog</a></li>
										<li> <a class="dropdown-item" href="blog-detail.php">Blog Detail</a></li>
									</ul>
								</li> -->

                        <!-- Dropdown submenu -->

                        <!-- <li class="dropdown-submenu dropend">
									<a class="dropdown-item dropdown-toggle" href="#">Help</a>
									<ul class="dropdown-menu" data-bs-popper="none">
										<li> <a class="dropdown-item" href="help-center.php">Help Center</a></li>
										<li> <a class="dropdown-item" href="help-detail.php">Help Detail</a></li>
										<li> <a class="dropdown-item" href="privacy-policy.php">Privacy Policy</a></li>
										<li> <a class="dropdown-item" href="terms-of-service.php">Terms of Service</a></li>
									</ul>
								</li>

								<li> <a class="dropdown-item" href="pricing.php">Pricing</a></li>
								<li> <a class="dropdown-item" href="faq.php">FAQs</a></li>
								<li> <a class="dropdown-item" href="error.php">Error 404</a></li>
								<li> <a class="dropdown-item" href="coming-soon.php">Coming Soon</a></li>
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
										<li> <a class="dropdown-item" href="account-profile.php">My Profile</a> </li>
										<li> <a class="dropdown-item" href="account-bookings.php">My Bookings</a> </li>
										<li> <a class="dropdown-item" href="account-travelers.php">Travelers</a> </li>
										<li> <a class="dropdown-item" href="account-payment-details.php">Payment Details</a> </li>
										<li> <a class="dropdown-item" href="account-wishlist.php">Wishlist</a> </li>
										<li> <a class="dropdown-item" href="account-settings.php">Settings</a> </li>
										<li> <a class="dropdown-item" href="account-delete.php">Delete Profile</a> </li>
									</ul>
								</li> -->

                        <!-- Dropdown submenu -->

                        <!-- <li class="dropdown-submenu dropend">
									<a class="dropdown-item dropdown-toggle" href="#">Agent Dashboard</a>
									<ul class="dropdown-menu" data-bs-popper="none">
										<li> <a class="dropdown-item" href="agent-dashboard.php">Dashboard</a> </li>
										<li> <a class="dropdown-item" href="agent-listings.php">Listings</a> </li>
										<li> <a class="dropdown-item" href="agent-bookings.php">Bookings</a> </li>
										<li> <a class="dropdown-item" href="agent-activities.php">Activities</a> </li>
										<li> <a class="dropdown-item" href="agent-earnings.php">Earnings</a> </li>
										<li> <a class="dropdown-item" href="agent-reviews.php">Reviews</a> </li>
										<li> <a class="dropdown-item" href="agent-settings.php">Settings</a> </li>
									</ul>
								</li>

								<li> <a class="dropdown-item" href="admin-dashboard.php">Master Admin</a> </li>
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
									<a class="dropdown-item" href="docs/alerts.php" target="_blank">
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
                                    <h3 class="mb-0"><i class="fa-solid fa-cab me-2"></i>Cab Information</h3>
                                </div>

                                <?php
                                include 'db.php';
                                $user_id = $_SESSION['user_id'];
                                $sql = "SELECT * FROM location WHERE register_id = '$user_id'";

                                $result = $conn->query($sql);

                                if ($result->num_rows > 0) {
                                    $row = $result->fetch_assoc();
                                    $from = $row['origin'];
                                    $part = explode(", ", $from);
                                    $pickup = $part[0];
                                    $to = $row['destination'];
                                    $parts = explode(", ", $to);
                                    $town = $parts[0];
                                    $routetype = $row['RouteType'];
                                    $distance = $row['distance'];
                                    $duration = $row['duration'];
                                    $tripdate = date('d M Y', strtotime($row['TripDate']));
                                    $routetype = $row['RouteType'];
                                }

                                $conn->close();
                                ?>
                                <?php
                                include "db.php";

                                if (isset($_GET['ManageBookingId'])) {

                                    $manageid = $_GET['ManageBookingId'];

                                    // $sql = "SELECT * FROM billing_details WHERE id = '$manageid'";
                                    $sql = "SELECT billing_details.*, cabs.*, driver.*, billing_details.Status as billing_status
FROM billing_details
JOIN cabs ON billing_details.cab_booking_id = cabs.cabid
LEFT JOIN driver ON billing_details.driver_booking_id = driver.id
WHERE billing_details.id = '$manageid'";
                                    $result = mysqli_query($conn, $sql);
                                    if ($result && mysqli_num_rows($result) > 0) {
                                        while ($row = mysqli_fetch_assoc($result)) {

                                            $company = $row['company'];
                                            $cname = $row['carName'];
                                            $rating = $row['rating'];
                                            $flocation = $row['FromLocation'];
                                            $part = explode(", ", $flocation);
                                            $fmlocation = $part[0];
                                            $tolocation = $row['ToLocation'];
                                            $part = explode(", ", $tolocation);
                                            $toolocation = $part[0];
                                            $pdate = $row['pickupdate'];
                                            $dateObj = new DateTime($pdate);
                                            $formattedDate = $dateObj->format('d M Y');
                                            $ptime = $row['pickuptime'];
                                            $rtype = $row['RouteType'];
                                            $carModel = $row['carModel'];
                                            $uname = $row['billing_name'];
                                            $uemail = $row['Email'];
                                            $drop = $row['dropadd'];
                                            $gender = $row['gender'];
                                             $refund_amt = $row['RefundAmount'];
                                             $refund_per = $row['RefundPercentage'];
                                            $bname = $row['billing_name'];
                                            $refundtype = $row['RefundType'];
                                            $status = $row['billing_status'];
                                            $vehinum = $row['VehicleNumber'];
                                            $taxs =  $row['tax'];
                                        }
                                    } else {
                                        echo "No Id Found or Error: " . mysqli_error($conn);
                                    }
                                }
                                $currentDate = new DateTime();
                                $currentDateFormatted = $currentDate->format('d M Y');

                                ?>
                                <?php
                                include 'db.php';

                                // Fetch distance from the database
                                $sql = "SELECT * FROM location where register_id=$user_id";
                                $result = $conn->query($sql);

                                if ($result->num_rows > 0) {
                                    $row = $result->fetch_assoc();
                                    $distance = $row['distance'];
                                    $duration = $row['duration'];
                                    $origin = $row['origin'];
                                    $dest = $row['destination'];
                                    $tripType = $row['RouteType'];

                                    $tripdate = new DateTime($row['TripDate']);
                                    $returndate = new DateTime($row['ReturnDate']);
                                }


                                //
                                //     include "db.php";
                                //     $sql = "SELECT * FROM cabs where cabid=$cabId";
                                //     $result = mysqli_query($conn, $sql);

                                //     if (mysqli_num_rows($result) > 0) {
                                //         $cabs = array();
                                //         $row = mysqli_fetch_assoc($result);
                                //         if ($row) {
                                //             $cabs[] = $row;
                                //             // $pickupDateTime= $row['pickupdate'];
                                //             // $dropDateTime=$row['ReturnDate'];

                                //             $hours = $row['hourlyRs'];
                                //             $kms = $row['hourlyKms'];
                                //             $isHourlyTrip = $tripType == 'Hourly';
                                //             $isRoundTrip = $tripType == 'RoundTrip';

                                //             $adjustedDistance = 0;
                                //             $distancePrice = 0;
                                //             $discountPrice = 0;
                                //             $totalDiscountPrice = 0;
                                //             $taxPrice = 0;
                                //             $totalPrice = 0;
                                //             $halfPrice = 0;

                                //             if ($isHourlyTrip) {
                                //                 $adjustedDistance = ($hours * $kms) + intval($row['allowances']);
                                //                 $distancePrice = intval($adjustedDistance);
                                //             } elseif ($isRoundTrip) {
                                //                 // 			$pickupDateTime = new DateTime($pickupdate);
                                //                 // $dropDateTime = new DateTime($dropDate);

                                //                 $intervals = ($tripdate->diff($returndate)->days) * 500;


                                //                 $interval = $intervals - 500;
                                //                 $adjustedDistance = $distance * 2;
                                //                 // echo$adjustedDistance;
                                //                 $distancePrice = intval($adjustedDistance) * intval($row['cabPrice']) + $interval;
                                //                 // echo$distancePrice;

                                //             } else {
                                //                 $adjustedDistance = $distance;
                                //                 $distancePrice = intval($adjustedDistance) * intval($row['cabPrice']);
                                //             }

                                //             $discountPrice = round($distancePrice - ($distancePrice * $row['discount'] / 100));
                                //             $totaldiscountPrice = $distancePrice - $discountPrice;
                                //             // $taxprice = round(($discountPrice * $row['tax']) / 100);
                                //             $taxprice = round(($distancePrice * $row['tax']) / 100);
                                //             echo$taxprice;

                                //             $totalprice = round(($distancePrice - $totaldiscountPrice) + $taxprice);
                                //             $halfprice = round($totalprice / 2);
                                // //echo $adjustedDistance;
                                //             // Additional calculation
                                //             // $distances = $hours * $kms;
                                //             // $distancePrice = $distance + intval($row['allowances']);
                                //         }
                                //     }
                                include "db.php";

                                if (isset($_GET['ManageBookingId'])) {
                                    $manageid = $_GET['ManageBookingId'];
                                    $sql = "SELECT bd.*, c.*
            FROM billing_details bd
            JOIN cabs c ON bd.cab_booking_id = c.cabid
            WHERE bd.id = '$manageid'";

                                    $result = $conn->query($sql);

                                    if ($result && mysqli_num_rows($result) > 0) {
                                        $row = mysqli_fetch_assoc($result);
                                        $tprice = $row['TotalPrice'];
                                        $ctprice = floatval($row['CouponTotalPrice']);
                                        $percentage = round($row['discount']);


                                        $discountAmount = $ctprice * $percentage / 100;

                                        $roundedDiscountedPrice = round($discountAmount);
                                        // echo$roundedDiscountedPrice;
                                        $tax = $ctprice * $taxs / 100;


                                        $totalTax = round($tax);


                                        $coupon = $row['CouponCab'];
                                        $CouponPrice = floatval($row['CouponPrice']);

                                        $hrfp = $row['HalforFullPayment'];
                                        // $totaldiscountPrice = $distancePrice - $discountPrice;

                                        if (!empty($coupon)) {
                                            $roundedDiscountedPrice = 0;
                                            $couponDiscount = $CouponPrice;
                                        } else {
                                            $couponDiscount = 0;
                                        }

                                        if (!empty($coupon)) {
                                            $totalPrice = ($ctprice + $totalTax - $roundedDiscountedPrice - $couponDiscount);
                                        } else {
                                            $totalPrice = ($ctprice + $totalTax - $roundedDiscountedPrice);
                                        }
                                    } else {
                                        echo "No records found.";
                                        exit();
                                    }

                                    $conn->close();
                                } else {
                                    echo "Id not set.";
                                    exit();
                                }
                                ?>
                                <?php

                                include 'db.php';

                                $sql = "SELECT * FROM billing_details 
        WHERE id='$manageid'";

                                $result = $conn->query($sql);

                                if ($result->num_rows > 0) {

                                    $row = $result->fetch_assoc();
                                    $billing_name = $row["billing_name"];
                                    $gender = $row["gender"];
                                    $phone = $row["phone"];
                                    $Email = $row["Email"];
                                    $date = $row["created_at"];
                                    $pickupadd = $row["pickupadd"];
                                    $dropadd = $row["dropadd"];
                                    $totalPrice = floatval($row['TotalPrice']);
		$paidPrices = floatval($row['HalforFullPayment']);
		$cPrice = floatval($row['CouponPrice']);

		$expectedFullPayment = round($totalPrice - $cPrice);
		$actualPaid = round($paidPrices);

		if ($actualPaid >= $expectedFullPayment) {
			$frhp = "Full Payment";
		} else {
			// If it’s not full (after coupon), treat as half/partial
			$frhp = "Half Payment";
		}
                                } else {
                                    echo "0 results";
                                }

                                $conn->close();
                                ?>

                                <!-- Card body START -->
                                <div class="card-body p-4">
                                    <!-- Card list START -->
                                    <div class="card mb-4">
                                        <div class="row align-items-center">
                                            <!-- Image -->
                                            <div class="col-sm-6 col-md-3">
                                                <?php
                                                switch (ucfirst(strtolower(trim($carModel)))) {
                                                    case 'Sedan':
                                                        echo '<img src="assets/images/cab/seadan.png" alt="">';
                                                        break;
                                                    case 'Suv':
                                                        echo '<img src="assets/images/cab/suv.png" alt="">';
                                                        break;
                                                    case 'Hatchback':
                                                        echo '<img src="assets/images/cab/hatchback.png" alt="">';
                                                        break;
                                                    case 'Coupe':
                                                        echo '<img src="assets/images/cab/coupe.png" alt="">';
                                                        break;
                                                    case 'Convertible':
                                                        echo '<img src="assets/images/cab/convertible.png" alt="">';
                                                        break;
                                                    case 'Lux':
                                                        echo '<img src="assets/images/cab/lux.png" alt="">';
                                                        break;
                                                    case 'Micro':
                                                        echo '<img src="assets/images/cab/micro.png" alt="">';
                                                        break;
                                                    default:
                                                        echo '<img src="assets/images/cab/seadan.png" alt="">';
                                                        break;
                                                }
                                                ?>

                                            </div>

                                            <!-- Card Body -->
                                            <div class="col-sm-6 col-md-9">
                                                <div class="card-body pt-3 pt-sm-0 p-0">
                                                    <!-- Title -->
                                                    <h5 class="card-title"><a href=""><?php echo $company . " " . $cname ?></a>
                                                    </h5>
                                                    <p class="small mb-2"><i class="bi bi-geo-alt me-2"></i><?php echo $flocation . " - " . $tolocation ?></p>

                                                    <!-- Rating star -->
                                                    <?php


                                                    $fullStars = floor($rating);
                                                    $halfStar = $rating - $fullStars;
                                                    $emptyStars = 5 - ceil($rating);

                                                    for ($i = 0; $i < $fullStars; $i++) {
                                                        echo '<i class="fa-solid fa-star text-warning"></i>';
                                                    }
                                                    if ($halfStar >= 0.5) {
                                                        echo '<i class="fa-solid fa-star-half-alt text-warning"></i>';
                                                    }


                                                    for ($i = 0; $i < $emptyStars; $i++) {
                                                        echo '<i class="fa-solid fa-star text-muted"></i>';
                                                    }
                                                    echo '<span class="ms-2 h6 small fw-bold mb-0">' . number_format($rating, 1) . '/5.0</span>';
                                                    ?>

                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                    <!-- Card list END -->

                                    <!-- Information START -->
                                    <div class="row g-4">
                                        <!-- Item -->
                                        <div class="col-lg-4">
                                            <div class="bg-light py-3 px-4 rounded-3">
                                                <h6 class="fw-light small mb-1">Pickup date</h6>
                                                <h5 class="mb-1"><?php echo $formattedDate ?></h5>
                                                <!-- <small><i class="bi bi-alarm me-1"></i>12:30 pm</small> -->
                                            </div>
                                        </div>

                                        <!-- Item -->
                                        <div class="col-lg-4">
                                            <div class="bg-light py-3 px-4 rounded-3">
                                                <h6 class="fw-light small mb-1">Pickup Time</h6>
                                                <h5 class="mb-1"><?php echo $ptime ?></h5>
                                                <!-- <small><i class="bi bi-alarm me-1"></i>4:30 pm</small> -->
                                            </div>
                                        </div>

                                        <!-- Item -->
                                        <div class="col-lg-4">
                                            <div class="bg-light py-3 px-4 rounded-3">
                                                <h6 class="fw-light small mb-1">Route Type</h6>
                                                <h5 class="mb-1"><?php echo $rtype ?></h5>
                                                <!-- <small><i class="bi bi-brightness-high me-1"></i>3 Nights - 4 Days</small> -->
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Information END -->

                                    <!-- Card START -->
                                    <div class="card border mt-4">
                                        <!-- Card header -->
                                        <div class="card-header border-bottom d-md-flex justify-content-md-between">
                                            <h5 class="card-title mb-0"><?php echo $company . " " . $cname ?></h5>
                                            <a class="btn btn-link p-0 mb-0" href="">View Cancellation Policy</a>
                                        </div>

                                        <!-- Card body -->
                                        <div class="card-body">
                                            <ul class="list-group list-group-borderless mb-0">
                                                <li class="list-group-item h6 fw-light d-flex mb-0"><i class="bi bi-patch-check-fill text-success me-2"></i>24/7 Availability
                                                    - Our cabs are available round the clock.
                                                </li>
                                                <li class="list-group-item h6 fw-light d-flex mb-0"><i class="bi bi-patch-check-fill text-success me-2"></i>Flexible Routes
                                                    - We offer flexible routes based on your needs.
                                                </li>
                                                <li class="list-group-item h6 fw-light d-flex mb-0"><i class="bi bi-patch-check-fill text-success me-2"></i>Comfortable Rides
                                                    - Enjoy comfortable rides with our well-maintained vehicles.
                                                </li>
                                                <li class="list-group-item h6 fw-light d-flex mb-0"><i class="bi bi-patch-check-fill text-success me-2"></i>No Hidden Charges
                                                    - Transparent pricing with no hidden charges.
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                    <!-- Card END -->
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

                                    <div class="row justify-content-between text-start mb-4">
                                        <div class="col-md-6" style="padding-left: 50px;">
                                            <ul class="list-group list-group-borderless">

                                                <li class="list-group-item d-flex">
                                                    <span style="display: inline-block; width: 150px;">Payment ID:</span>
                                                    <span class="h6 fw-normal mb-0 ms-1">19960701<?php echo $manageid ?></span>
                                                </li>
                                                <li class="list-group-item d-flex">
                                                    <span style="display: inline-block; width: 150px;">From:</span>
                                                    <span class="h6 fw-normal mb-0 ms-1"><?php echo $fmlocation ?></span>
                                                </li>

                                                <li class="list-group-item d-flex">
                                                    <span style="display: inline-block; width: 150px;">Payment Method:</span>
                                                    <span class="h6 fw-normal mb-0 ms-1">Credit card</span>
                                                </li>
                                                <li class="list-group-item d-flex">
                                                    <span style="display: inline-block; width: 150px;">Car Name:</span>
                                                    <span class="h6 fw-normal mb-0 ms-1"><?php echo $company ?></span>
                                                </li>
                                                <li class="list-group-item d-flex">
                                                    <span style="display: inline-block; width: 150px;">Vehicle Number:</span>
                                                    <span class="h6 fw-normal mb-0 ms-1"><?php echo $vehinum ?></span>
                                                </li>
                                                <li class="list-group-item d-flex">
                                                    <span style="display: inline-block; width: 150px;">Total Price:</span>
                                                    <span class="h6 fw-normal mb-0 ms-1">₹<?php echo $hrfp ?></span>
                                                </li>
                                            </ul>
                                        </div>

                                        <div class="col-md-6" style="width: 43%;">
                                            <ul class="list-group list-group-borderless">
                                                <li class="list-group-item d-flex">
                                                    <span style="display: inline-block; width: 150px;">User Name:</span>
                                                    <span class="h6 fw-normal mb-0 ms-1"><?php echo $fname ?></span>
                                                </li>
                                                <li class="list-group-item d-flex">
                                                    <span style="display: inline-block; width: 150px;">To:</span>
                                                    <span class="h6 fw-normal mb-0 ms-1"><?php echo $toolocation ?></span>
                                                </li>
                                                <li class="list-group-item d-flex">
                                                    <span style="display: inline-block; width: 150px;">Passenger Name:</span>
                                                    <span class="h6 fw-normal mb-0 ms-1"><?php echo $bname ?></span>
                                                </li>
                                                <li class="list-group-item d-flex">
                                                    <span style="display: inline-block; width: 150px;">Trip Type:</span>
                                                    <span class="h6 fw-normal mb-0 ms-1"><?php echo $rtype ?></span>
                                                </li>
                                                <li class="list-group-item d-flex">
                                                    <span style="display: inline-block; width: 150px;">Gender:</span>
                                                    <span class="h6 fw-normal mb-0 ms-1"><?php echo $gender ?></span>
                                                </li>
                                                <li class="list-group-item d-flex">
                                                    <span style="display: inline-block; width: 150px;">Full/Half Payment:</span>
                                                    <span class="h6 fw-normal mb-0 ms-1"><?php echo $frhp ?></span>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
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
                            <!-- Price summary START -->
                            <div class="col-md-6 col-xl-12">
                                <div class="card shadow rounded-2">
                                    <!-- card header -->
                                    <div class="card-header border-bottom">
                                        <h5 class="card-title mb-0">Price Summary</h5>
                                    </div>
                                    <?php
                                    include "db.php";

                                    if (isset($_GET['ManageBookingId'])) {
                                        $manageid = $_GET['ManageBookingId'];
                                        $sql = "SELECT bd.*, c.*
            FROM billing_details bd
            JOIN cabs c ON bd.cab_booking_id = c.cabid
            WHERE bd.id = '$manageid'";

                                        $result = $conn->query($sql);

                                        if ($result && $result->num_rows > 0) {
                                            $row = $result->fetch_assoc();
                                            $tprice = $row['TotalPrice'];
                                            $ctprice = $row['CouponTotalPrice'];
                                            $percentage = round($row['discount']);
                                            $taxs = $row['tax']; // Tax percentage
                                            
                                            // Reverse calculate the original Actual Price (Base Price)
                                            // TotalPrice = ActualPrice * (1 - discount/100 + tax/100)
                                            // ActualPrice = TotalPrice / (1 - (discount - tax)/100)
                                            $divisor = 1 - ($percentage - $taxs) / 100;
                                            if ($divisor != 0) {
                                                $originalBasePrice = $tprice / $divisor;
                                            } else {
                                                $originalBasePrice = $tprice; // Fallback
                                            }

                                            $offerDiscount = round($originalBasePrice * $percentage / 100);
                                            $totalTax = round($originalBasePrice * $taxs / 100);
                                            
                                            $picdate = $row['pickupdate'];
                                            $currentDate = date('j F');
                                            $coupon = $row['CouponCab'];
                                            $CouponPrice = $row['CouponPrice'];
                                            $hrfp = $row['HalforFullPayment'];

                                            $couponDiscount = !empty($coupon) ? $CouponPrice : 0;
                                            
                                            // The final total price is the already calculated CouponTotalPrice
                                            $totalPrice = $ctprice;
                                            
                                            // Sanitizing the values for the user's report (rounded for display)
                                            $originalBasePrice = round($originalBasePrice);
                                            $roundedDiscountedPrice = $offerDiscount;
                                        } else {
                                            echo "No records found.";
                                            exit();
                                        }

                                        $conn->close();
                                    } else {
                                        echo "Id not set.";
                                        exit();
                                    }
                                    ?>

                                    <!-- Card body -->
                                    <div class="card-body">
                                        <ul class="list-group list-group-borderless">
                                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                                <span class="h6 fw-light mb-0">Base Price</span>
                                                <span class="fs-5">₹<?php echo $originalBasePrice ?></span>

                                            </li>
                                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                                <span class="h6 fw-light mb-0">Tax</span>
                                                <span class="fs-5 text-success">+ ₹<?php echo $totalTax ?></span>
                                            </li>
                                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                                <span class="h6 fw-light mb-0">Offer Discount<span class="badge text-bg-danger smaller mb-0 ms-2"><?php echo $percentage ?>% off</span></span>
                                                <span class="fs-5">- ₹<?php echo $roundedDiscountedPrice ?></span>
                                            </li>
                                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                                <span class="h6 fw-light mb-0">Coupon Discount</span>
                                                <span class="fs-5">- ₹<?php echo $couponDiscount ?></span>
                                            </li>
                                        </ul>
                                    </div>

                                    <!-- Card footer -->
                                    <div class="card-footer border-top">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <span class="h5 mb-0">Total Price</span>
                                            <span class="h5 mb-0">₹<?php echo $totalPrice ?></span>
                                        </div>
                                        <div class="d-flex justify-content-between align-items-center border-top pt-2">
                                            <span class="h5 mb-0 ">Paid Price</span>
                                            <span class="h5 mb-0 text-success">₹<?php echo $hrfp ?></span>
                                        </div>
                                        <hr />
                                        <!-- <div class="d-flex justify-content-between align-items-center">
                                            <span class="h5 mb-0">Pending</span>
                                            <span class="h5 mb-0">₹<php echo $hrfp ?></span>
                                        </div> -->
                                    </div>

                                </div>
                            </div>
                            <!-- Price summary END -->


                            <!-- Information START -->
                            <div class="col-md-6 col-xl-12">
                                <div class="card card-body border p-4">
                                    <div class="card-title mb-3">
                                        <h5 class="mb-0">Cancellation & Date Change Charges</h5>
                                    </div>

                                    <h6 class="<?php echo ($refundtype == 'Refundable') ? 'text-success' : 'text-danger'; ?>">
                                        <?php echo htmlspecialchars($refundtype); ?>
                                    </h6>
                                    <p class="mb-2" style="text-align:justify;">
                                        The cancellation policy for this cab booking varies depending on how close to the pick-up time you cancel your reservation. Please refer to the cab company's fare rules for more details.
                                    </p>
                                    <!-- <div>
                                        <php if ($status !== 'User Cancel' and $status !== 'Agent Cancel' and $status !== 'Started' and $status !== 'Updated' and $status !== 'Completed' and $status !== 'Agent Reject') : ?>
                                            <a id="cancelBookingLink" href="#" class="btn btn-link p-0 mb-0 text-danger text-decoration-underline">
                                                <i class="bi bi-x-circle text-danger me-1"></i>
                                                Cancel Your Booking
                                            </a>

                                        <php endif; ?>
                                    </div> -->
                                    <!-- =============================Before 30min Auto Hide Start========================== -->
                                    <?php
                                    include "db.php";

                                    $hide_cancel_link = false;


                                    date_default_timezone_set('Asia/Kolkata');

                                    if (isset($_SESSION['user_id'])) {
                                        $user_id = (int)$_SESSION['user_id'];
                                        $sql = "SELECT pickupdate, pickuptime FROM billing_details WHERE id = ? ";
                                        $stmt_date = $conn->prepare($sql);
                                        $stmt_date->bind_param("i", $manageid);
                                        $stmt_date->execute();
                                        $result = $stmt_date->get_result();

                                        if ($row = $result->fetch_assoc()) {
                                            try {
                                                // Combine date and time for robust parsing
                                                $pickup_str = $row['pickupdate'] . ' ' . $row['pickuptime'];
                                                $pickup_datetime_obj = new DateTime($pickup_str);
                                                $current_datetime = new DateTime();

                                                // Calculate difference in minutes
                                                $difference_in_minutes = ($pickup_datetime_obj->getTimestamp() - $current_datetime->getTimestamp()) / 60;

                                                // If the booking is in the past OR within the next 30 minutes, hide the cancel link
                                                if ($difference_in_minutes <= 30) {
                                                    $hide_cancel_link = true;
                                                }
                                            } catch (Exception $e) {
                                                // Fallback if date parsing fails entirely
                                                error_log("Date parsing failed in cab-manage_bookings: " . $e->getMessage());
                                            }
                                        }

                                        $result->free();
                                    }

                                    $conn->close();
                                    ?>

                                    <!-- =================================Before 30min Auto Hide End================================ -->
                                     <div>
                                        <?php if (!$hide_cancel_link && $status !== 'User Cancel' && $status !== 'Agent Accepted' && $status !== 'Agent Cancel' && $status !== 'Started' && $status !== 'Updated' && $status !== 'Completed' && $status !== 'Agent Reject' && $status !== 'Refund Paid' && $status !== 'Admin Cancel' && $status !== 'Admin Reject' && $status !== 'Failed') : ?>
                                            <a id="cancelBookingLink" href="#" class="btn btn-link p-0 mb-0 text-danger text-decoration-underline">
                                                <i class="bi bi-x-circle text-danger me-1"></i>
                                                Cancel Your Booking
                                            </a>
                                        <?php else : ?>
                                            <p class="text-danger mb-1" style="cursor:pointer"><?php echo ($status == 'Failed') ? 'Unable to cancel (Trip Failed)' : 'Unable to cancel'; ?></p>
                                            
                                            <?php if (($status == 'Failed' || $status == 'Refund Paid' || $status == 'User Cancel' || $status == 'Agent Cancel' || $status == 'Admin Cancel') && $refund_amt > 0) : ?>
                                                <div class="bg-success bg-opacity-10 p-2 rounded mt-2">
                                                    <h6 class="text-success mb-1 small">Refund Information:</h6>
                                                    <p class="mb-0 small text-dark"><strong>Refund Amount:</strong> ₹<?php echo htmlspecialchars($refund_amt); ?></p>
                                                    <p class="mb-0 small text-dark"><strong>Refund Percentage:</strong> <?php echo htmlspecialchars($refund_per); ?>%</p>
                                                </div>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                    </div>

                                </div>
                            </div>
                            <script>
                                document.addEventListener("DOMContentLoaded", function() {
                                    const cancelBookingLink = document.getElementById("cancelBookingLink");

                                    if (cancelBookingLink) {
                                        cancelBookingLink.addEventListener("click", function(event) {
                                            event.preventDefault();
                                            // Trigger the modal when the link is clicked
                                            const cancellationModal = new bootstrap.Modal(document.getElementById('cancellation'));
                                            cancellationModal.show();
                                        });
                                    }
                                });
                            </script>


                            <!-- Information END -->

                            <!-- Cancellation modal START -->
                            <div class="modal fade" id="cancellation" aria-hidden="true">
                                <div class="modal-dialog modal-md">
                                    <div class="modal-content">
                                        <!-- Title -->
                                        <div class="modal-header">
                                            <h5 class="modal-title mb-2" id="cancellationlabel">Reason for Cancellation Charges</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <!-- Body -->
                                        <div class="modal-body p-3 mt-3">
                                            <form id="cancellationForm" method="POST" action="" onsubmit="return handleCancellationSubmission(this);">
                                                <div class="col-12 mt-2 mb-1">
                                                    <label class="form-label">Choose Cancellation Reason *</label>
                                                    <select class="form-select js-choice" name="booking_cancel_reason" required>
                                                        <option value="">Select reason</option>
                                                        <option value="Personal Issue">Personal Issue</option>
                                                        <option value="Change of Plan">Change of Plan</option>
                                                        <option value="Flight Delay or Cancellation">Flight Delay or Cancellation</option>
                                                        <option value="Found a Better Offer">Found a Better Offer</option>
                                                        <option value="Dissatisfaction with Cab Service">Dissatisfaction with Cab Service</option>
                                                        <option value="No Response">No Response</option>
                                                        <option value="Event Not Held">Event Not Held</option>
                                                    </select>
                                                </div>
                                                <input type="hidden" name="userbillingId" value="<?php echo htmlspecialchars($manageid); ?>" />
                                                <input type="hidden" name="username" value="<?php echo htmlspecialchars($billing_name); ?>" />
                                                <input type="hidden" name="useremail" value="<?php echo htmlspecialchars($Email); ?>" />
                                                <div class="col-12 mt-2 mb-3">
                                                    <label class="form-label">Short description *</label>
                                                    <textarea class="form-control" rows="4" placeholder="Enter keywords" name="description" required></textarea>
                                                </div>
                                                <div class="text-end">
                                                    <button type="submit" name="cancel" class="btn btn-primary next-btn mb-0">Confirm</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Cancellation modal END -->



                            <?php
                            include 'db.php';

                            if (isset($_GET["ManageBookingId"])) {
                                $bookingid = $conn->real_escape_string($_GET["ManageBookingId"]);
                                $sql = "SELECT c.*, cb.RefundType, bd.status as billingStatus, bd.RefundAmount  
            FROM cancel c 
            JOIN billing_details bd ON c.bookingid = bd.id 
            JOIN cabs cb ON bd.cab_booking_id = cb.cabid
            WHERE c.bookingid = '$bookingid'";
                                $result = $conn->query($sql);

                                if ($result->num_rows > 0) {
                                    $row = $result->fetch_assoc();

                                    $acceptStatus = $row['acceptStatus'];
                                    $cancellationStatus = $row['cancellationStatus'];
                                    $refundStatus = $row['refundStatus'];
                                    $refundType = $row['RefundType'];
                                    $billingStatus = $row['billingStatus'];
                                    $refundAmount = $row['RefundAmount'];

                                    $step1_class = '';
                                    $step2_class = '';
                                    $step3_class = '';

                                    if ($billingStatus == 'User Cancel' || $billingStatus == 'Agent Cancel' || $billingStatus == 'Agent Reject') {
                                        $step1_class = 'step-active';
                                    }
                                    if ($billingStatus == 'Agent Accepted') {
                                        $step1_class = 'step-active';
                                        $step2_class = 'step-active';
                                    }
                                    if ($billingStatus == 'Refund Paid') {
                                        $step1_class = 'step-active';
                                        $step2_class = 'step-active';
                                        $step3_class = 'step-active';
                                    }

                                    // Add class for non-refundable second step
                                    if ($refundType == 'Non-Refundable') {
                                        $step2_class .= ' step-non-refundable ';
                                    }

                                    $isAgentAction = ($billingStatus == 'Agent Cancel' || $billingStatus == 'Agent Reject' || $billingStatus == 'Admin Cancel' || $billingStatus == 'Admin Reject' || 
                                                     strpos($row['cancellation_reason'], 'Agent') !== false || strpos($row['cancellation_reason'], 'Rejected') !== false || strpos($row['cancellation_reason'], 'Admin') !== false || strpos($row['cancellation_reason'], 'admin') !== false ||
                                                     strpos($row['description'], 'Agent') !== false || strpos($row['description'], 'Admin') !== false);

                                    if ($isAgentAction || $refundAmount > 0) {
                                        echo '
                                            <div class="caption1 text-success">Refund Amount: ₹' . number_format($refundAmount, 2) . '</div>
                                        ';
                                    } else if ($refundType == 'Refundable') {
                                        echo '
                                            <div class="caption1 text-success">Refund Amount: ₹' . number_format($refundAmount, 2) . '</div>
                                        ';
                                    } else if ($refundType == 'Non-Refundable') {
                                        echo '<div class="caption1 text-danger">Refund Amount: ₹ 0.00 </div>';
                                    }

                                    echo '<div class="">
            <div class="card-header border-bottom mt-0">
                <h5 class="card-title mb-0 ms-3">Cancellation Status</h5>
            </div>
            <div class="row justify-content-center">
                <div class="col-12">';

                                    if ($refundType == 'Refundable' || $isAgentAction || $refundAmount > 0) {
                                        echo '<div class="step ' . $step1_class . '">
                    <div class="d-flex align-items-center">
                        <div class="circle">' . ($step1_class ? '<i class="fa fa-check"></i>' : '1') . '</div>
                        <div class="ml-3">
                            <div class="title">' . ($isAgentAction ? 'Agent/Admin Action' : 'Cancellation Request') . '</div>
                            <div class="caption">' . ($isAgentAction ? 'Agent/Admin initiated the cancellation/rejection.' : 'User initiated cancellation.') . '</div>
                        </div>
                    </div>
                </div>';
                                    }

                                    echo '<div class="step ' . $step2_class . '">
                <div class="d-flex align-items-center">
                    <div class="circle ' . ($refundType == 'Non-Refundable' && !$isAgentAction ? 'bg-danger' : '') . '">' . ($step2_class ? '<i class="fa ' . ($refundType == 'Non-Refundable' && !$isAgentAction ? 'fa-xmark' : 'fa-check') . ' text-white"></i>' : ($refundType == 'Refundable' ? '2' : '1')) . '</div>
                    <div class="ml-3">
                        <div class="title">Booking Canceled</div>
                        <div class="caption">Successfully cancellation done.</div>
                    </div>
                </div>
            </div>';

                                    if ($refundType == 'Refundable' || $isAgentAction || $refundAmount > 0) {
                                        echo '<div class="step ' . $step3_class . '">
                    <div class="d-flex align-items-center">
                        <div class="circle">' . ($step3_class ? '<i class="fa fa-check"></i>' : '3') . '</div>
                        <div class="ml-3">
                            <div class="title">Refund</div>
                            <div class="caption">Refund has been processed.</div>
                        </div>
                    </div>
                </div>';
                                    }

                                    echo '      </div>
            </div>
          </div>';
                                }

                                // Close the result set
                                $result->close();
                            }

                            // Close database connection
                            $conn->close();
                            ?>


                            <style>
                                .refund-container {
                                    display: flex;
                                    justify-content: center;
                                    align-items: center;
                                    background-color: #f0f8ff;
                                    padding: 20px;
                                    border-radius: 10px;
                                    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
                                    margin: 20px auto;
                                    max-width: 400px;
                                    text-align: center;
                                }

                                .caption1 {
                                    font-size: 1.5em;
                                    font-weight: bold;
                                    color: #2c3e50;
                                    margin-left: 10px;
                                }
                            </style>

                            <style>
                                .step-non-refundable {
                                    color: #D6293E;
                                }

                                .circle-non-refundable {
                                    color: #D6293E;

                                }
                            </style>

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

    <!-- Toast Container -->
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

            const reason = form.querySelector('select[name="booking_cancel_reason"]').value;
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
                // Disable button and show spinner
                setTimeout(() => {
                    submitBtn.disabled = true;
                    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Processing...';
                }, 10);
            }
            
            form.setAttribute('data-submitting', 'true');
            return true;
        }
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

    <!-- ThemeFunctions -->
    <script src="assets/js/functions.js"></script>
</body>


</html>