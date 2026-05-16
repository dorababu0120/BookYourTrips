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
        $lname = $row['lastname'];
        $mobile = $row['mobile'];
        $email = $row['email'];
        $_SESSION["useremail"]=$email;
        $displayName = $fname ? $fname : substr($email, 0, 4);
        $file_path = "assets/user/" . $image;

    }

    $conn->close();
}
?>

<style>
    .modal-dialog-scrollable-right {
        max-height: 100vh; /* Set maximum height to full viewport height */
        width: 100vh; /* Set width to full viewport height */
        overflow-y: auto; /* Enable vertical scrolling */
        overflow-x: hidden; /* Hide horizontal scrollbar */
        margin-left: auto; /* Set margin-left to auto to align modal to the right */
        margin-right: 0; /* Set margin-right to 0 to align modal to the right */
    }


    .dobTgr {
        display: flex;
        flex-direction: column;
        background: #FFFFFF;
        border-width: 1px;
        border-style: solid;
        border-image: initial;
        border-color: #e2e2ee;
        box-shadow: rgba(0, 0, 66, 0.06) 0px 0px 12px;
        border-radius: 12px;
        margin-bottom: 20px;
    }

    .fUakrJ {
        display: flex;
        flex-direction: column;
        padding: 24px 24px 12px;
        border-radius: 12px 0 0;
        gap: 10px;
    }

    .lkuWhL {
        display: flex;
        flex-direction: row;
        -webkit-box-align: center;
        align-items: center;
        -webkit-box-pack: justify;
        justify-content: space-between;
    }

    .lgvkUJ {
        display: flex;
        flex-direction: row;
        gap: 5px;
    }

    .cGJwIm {
        display: flex;
        flex-direction: row;
        gap: 5px;
        font-style: normal;
        font-weight: 700;
        font-size: 12px;
        line-height: 16px;
        text-align: right;
        text-decoration-line: underline;
        color: #000042;
        pointer-events: auto;
        cursor: pointer;
    }

    .lkuWhL {
        display: flex;
        flex-direction: row;
        -webkit-box-align: center;
        align-items: center;
        -webkit-box-pack: justify;
        justify-content: space-between;
    }

    .kFcYFv {
        font-family: 'LKSans-Bold';
        font-style: normal;
        font-weight: 700;
        font-size: 18px;
        line-height: 20px;
        color: #000042;
    }

    .gegbyi {
        display: flex;
        flex-direction: column;
        gap: 10px;
        padding: 12px 24px 24px;
    }

    .idDwUS {
        font-style: normal;
        font-weight: 500;
        font-size: 14px;
        line-height: 16px;
        color: rgb(71, 71, 134);
    }

    .edDouG {
        font-style: normal;
        font-weight: 700;
        letter-spacing: -0.02em;
        font-size: 12px;
        line-height: 16px;
        text-decoration-line: underline;
        color: #000042;
    }

    #applyBtn {
        margin-right: 150px !important
    }
</style>
<!DOCTYPE html>
<html lang="en">


<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Hotel Bookings | BookYourTrips</title>
    <!-- Meta Tags -->
    <meta name="author" content="">
    <meta name="description" content="Discover affordable luxury with our unique stay options. Enjoy lavish resorts, spa retreats, exquisite culinary offerings, quick services, and high security. Experience seamless pampering and unmatched safety for an unforgettable holiday.">
    <meta name="keywords" content="Affordable Luxury Stay At Book Your Trips">
    <!-- Dark mode -->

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
                            <a aria-expanded="false" class="btn btn-sm btn-primary mb-0" data-bs-auto-close="outside" data-bs-toggle="dropdown" href="#" role="button">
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
                                            <a class="" href="sign-in">												
                                                <div class="bg-body d-flex rounded-0 p-0t">
                <h3 class="micon"><i class="fa-solid fa-user"></i></h3>
                <div class="ms-0">
                    <h1 class="heading">Customer Login</h1>
                    <p class="mb-0 para">Login & check bookings</p>
                </div>
            </div></a>	</div>
            <div class="options">
                                            <a class="" href="sign-in">												
                                                <div class="bg-body d-flex rounded-0 p-0t">
                <h3 class="micon"><i class="fa-solid fa-suitcase"></i></h3>
                <div class="ms-0">
                    <h1 class="heading">Corporate Travel</h1>
                    <p class="mb-0 para">Login & corporate account</p>
                </div>
            </div></a>	</div>
            <div class="options">
                                            <a class="" href="agentssignin">												
                                                <div class="bg-body d-flex rounded-0 p-0t">
                <h3 class="micon"><i class="fa-solid fa-headset"></i></h3>
                <div class="ms-0">
                    <h1 class="heading">Agent Login</h1>
                    <p class="mb-0 para">Login your hotel-agent account</p>
                </div>
            </div></a>	</div>
            <div class="options">
                                            <a class="" href="sign-up">												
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
    <?php


    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        $hotelId = isset($_POST["hotelId"]) ? $_POST["hotelId"] : "";
        $price = $_POST['price'];
        $checkin = $_POST['checkinlist'];
        $checkout = $_POST['checkinoutlist'];
        $children = isset($_POST["children"]) ? $_POST["children"] : "";
        $rooms = isset($_POST["rooms"]) ? $_POST["rooms"] : "";
        $nights = isset($_POST["nights"]) ? $_POST["nights"] : "";
        $adults = isset($_POST["adults"]) ? $_POST["adults"] : "";
        $tax = $_POST['tax'];
        $roomdiscprice = $_POST['roomdiscprice'];
        $lengthofstay = $_POST['lengthOfStay'];
        $totalamnt = $_POST['totalamnt'];
        $guest = $children + $adults;
        $roomno = isset($_POST['roomno']) ? $_POST['roomno'] : "";
        $roomname = isset($_POST['roomname']) ? $_POST['roomname'] : "";
        $roomPopularType = isset($_POST['roomPopularType']) ? $_POST['roomPopularType'] : "";
        $floorno = isset($_POST['floorno']) ? $_POST['floorno'] : "";
        $hotelcity = isset($_POST['city']) ? $_POST['city'] : "";
        $agentid = isset($_POST['agentid']) ? $_POST['agentid'] : "";
        $total = isset($_POST['total']) ? $_POST['total'] : 0; 
        $hotelDetailId = isset($_GET["hotelDetailId"]) ? $_GET["hotelDetailId"] : (isset($_POST["hotelDetailId"]) ? $_POST["hotelDetailId"] : "");
        $selectedRooms = isset($_POST['selectedRooms']) ? $_POST['selectedRooms'] : "";
        $priceafterdisc = $total - (float)$roomdiscprice;

        $selectedRoomsDetail = [];
        if ($selectedRooms != "") {
            include 'db.php';
            $pairs = explode(',', $selectedRooms);
            foreach ($pairs as $pair) {
                $parts = explode(':', $pair);
                if (count($parts) == 2) {
                    $rid = $conn->real_escape_string($parts[0]);
                    $rcount = (int)$parts[1];
                    $res = $conn->query("SELECT roomname, price FROM hoteldetails WHERE hotelDetailId = '$rid'");
                    if ($res && $row = $res->fetch_assoc()) {
                        $selectedRoomsDetail[] = [
                            'name' => $row['roomname'],
                            'price' => $row['price'],
                            'count' => $rcount,
                            'subtotal' => $row['price'] * $rcount
                        ];
                    }
                }
            }
            $conn->close();
        }

    } else {

        echo "The hidden field 'checkinoutlist' is not set.";
    }
    ?>
    <!-- =======================
Page banner START -->
    <section class="py-0">
        <div class="container">
            <!-- Card START -->
            <div class="card bg-light overflow-hidden px-sm-5">
                <div class="row align-items-center g-4">

                    <!-- Content -->
                    <div class="col-sm-9">
                        <div class="card-body">
                            <!-- Breadcrumb -->
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb breadcrumb-dots mb-0">
                                    <li class="breadcrumb-item"><a href="index"><i class="bi bi-house me-1"></i>
                                            Home</a></li>
                                    <li class="breadcrumb-item">Hotel detail</li>
                                    <li class="breadcrumb-item active">Booking</li>
                                </ol>
                            </nav>
                            <!-- Title -->
                            <h1 class="m-0 h2 card-title">Review your Booking</h1>
                        </div>
                    </div>

                    <!-- Image -->
                    <div class="col-sm-3 text-end d-none d-sm-block">
                        <img src="assets/images/element/17.svg" class="mb-n4" alt="">
                    </div>
                </div>
            </div>
            <!-- Card END -->
        </div>
    </section>
    <!-- =======================
Page banner END -->

    <!-- =======================
Page content START -->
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
                                <div class="card mb-4">
                                    <div class="row align-items-center">
                                        <?php
                                        include 'db.php';
                                        $sql = "SELECT * FROM hotelnew WHERE hotelId = '$hotelId'";
                                        $result = $conn->query($sql);

                                        if ($result->num_rows > 0) {
                                            while ($row = $result->fetch_assoc()) {
                                                $hotelimg = explode(',', $row['hotelimg']);

                                                echo '<!-- Image -->
											<div class="col-sm-6 col-md-3">
											<img src="assets/images/Hotelimages/' . $hotelimg[0] . '" class="card-img" alt="">
											</div>

											<!-- Card Body -->
											<div class="col-sm-6 col-md-9">
												<div class="card-body pt-3 pt-sm-0 p-0">
													<!-- Title -->';
                                                $hotelname = $row['hotelname'];
                                                $country = $row['country'];
                                                $state = $row['state'];
                                                $city = $row['city'];
                                                $street = $row['street'];
                                                $pinno = $row['postalnumber'];

                                                $agentid = $row['agentid'];
                                                echo '<h5 class="card-title"><a href="#">' . $row['hotelname'] . '</a></h5>
													<p class="small mb-2"><i class="bi bi-geo-alt me-2"></i>' . $street . ' - ' . $pinno . '</p>';


                                                // Retrieve and calculate overall rating
                                                $query = "SELECT AVG(rating) AS overall_rating FROM review_table WHERE hotelId = '$hotelId'";
                                                $rating_result = $conn->query($query);
                                                $overall_rating = 0;
// Ensure the minimum rating is 1

                                                if ($rating_result->num_rows > 0) {
                                                    $rating_data = $rating_result->fetch_assoc();
                                                    $overall_rating = $rating_data['overall_rating'];
                                                }
                                                if ($overall_rating < 1) {
                                                    $overall_rating = 1;
                                                }
                                                // Check if overall rating is available
                                                if ($overall_rating > 0) {
                                                    echo '<ul class="list-inline  mb-2">';
                                                    for ($i = 1; $i <= 5; $i++) {
                                                        if ($i <= floor($overall_rating)) {
                                                            echo '<li class="list-inline-item me-0"><i class="fa-solid fa-star text-warning"></i></li>';
                                                        } elseif ($i == ceil($overall_rating)) {
                                                            echo '<li class="list-inline-item me-0"><i class="fa-solid fa-star-half-alt text-warning"></i></li>';
                                                        } else {
                                                            echo '<li class="list-inline-item me-0"><i class="fa-solid fa-star-alt text-secondary"></i></li>';
                                                        }
                                                    }
                                                    echo '<li class="list-inline-item me-1 h6 fw-light ms-2 mb-0">' . number_format($overall_rating, 1) . '/5</li>';
                                                    echo '</ul>';
                                                }
                                                echo '</div>
											</div>';
                                            }
                                        } else {
                                            echo "No hotel details found with the provided ID";
                                        }


                                        $conn->close();
                                        ?>

                                    </div>
                                </div>
                                <!-- Card list END -->

                                <!-- Information START -->
                                <div class="row g-4">
                                    <!-- Item -->
                                    <div class="col-lg-4">
                                        <div class="bg-light py-3 px-4 rounded-3">
                                            <h6 class="fw-light small mb-1">Check-in</h6>
                                            <h5 class="mb-1"><?php echo $checkin ?></h5>
                                            <small><i class="bi bi-alarm me-1"></i>11:30 am</small>
                                        </div>
                                    </div>

                                    <!-- Item -->
                                    <div class="col-lg-4">
                                        <div class="bg-light py-3 px-4 rounded-3">
                                            <h6 class="fw-light small mb-1">Check out</h6>
                                            <h5 class="mb-1"><?php echo $checkout ?></h5>
                                            <small><i class="bi bi-alarm me-1"></i>11:30 am</small>
                                        </div>
                                    </div>

                                    <!-- Item -->
                                    <div class="col-lg-4">
                                        <div class="bg-light py-3 px-4 rounded-3">
                                            <h6 class="fw-light small mb-1">Rooms & Guests</h6>
                                            <h6 class="mb-1"><?php echo $rooms ?>rooms &nbsp;&
                                                &nbsp;<?php echo $guest ?>Guests</h6>
                                            <small><i class="bi bi-brightness-high me-1"></i><?php echo $nights ?>
                                                Nights </small>
                                        </div>
                                    </div>
                                </div>
                                <!-- Information END -->

                                 <!-- Card START -->
                               <?php
include 'db.php';

if (!empty($selectedRoomsDetail)) {

    foreach ($selectedRoomsDetail as $room) {

        $roomName = $room['name'];

        // amenities fetch
        $res = $conn->query("SELECT amenities FROM hoteldetails 
                             WHERE hotelId = '$hotelId' 
                             AND roomname = '$roomName'");

        $amenities = [];

        if ($res && $rowA = $res->fetch_assoc()) {
            $amenities = explode(',', $rowA['amenities']);
        }
?>

        <div class="card border mt-4">

            <!-- Header -->
            <div class="card-header border-bottom d-md-flex justify-content-md-between">
                <h5 class="card-title mb-0">
                    <?php echo $room['name']; ?> (<?php echo $room['count']; ?>)
                </h5>
                <span>₹<?php echo $room['subtotal']; ?></span>
            </div>

            <!-- Body -->
            <div class="card-body">
                <h6>Amenities</h6>

                <ul class="list-group list-group-borderless mb-0">
                    <?php foreach ($amenities as $amenity): ?>
                        <li class="list-group-item h6 fw-light d-flex mb-0">
                            <i class="bi bi-patch-check-fill text-success me-2"></i>
                            <?php echo $amenity; ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>

        </div>

<?php
    }
}
$conn->close();
?>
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

                        <!-- Title -->
                        <div class="col-12">
                            <div class="bg-light rounded-2 px-4 py-3">
                                <h6 class="mb-0">Main Guest</h6>
                            </div>
                        </div>
                        <form class="row g-4" id="mainForm">
                            <!-- Guest Section Start -->
                            <div class="guest-section row g-4">
                                <!-- Select -->
                                <!-- <div class="col-md-2">
                                    <div class="form-size-lg">
                                        <label class="form-label">Title</label>
                                        <select class="form-select js-choice">
                                            <option>Mr</option>
                                            <option>Mrs</option>
                                        </select>
                                    </div>
                                </div> -->

                                <!-- Input -->
                                <div class="col-md-5">
                                    <label class="form-label">First Name</label>
                                    <input class="form-control form-control-lg" placeholder="Enter your name"
                                           type="text" value="<?php echo $fname ?>"readonly>
                                </div>

                                <!-- Input -->
                                <div class="col-md-5">
                                    <label class="form-label">Last Name</label>
                                    <input class="form-control form-control-lg" placeholder="Enter your name"
                                           type="text" value="<?php echo $lname ?>"readonly>
                                </div>

                                <!-- Delete Button -->
                                <!-- <div class="col-md-12 text-end">
                                    <button class="btn btn-danger btn-sm delete-btn" type="button"><i
                                                class="fa-solid fa-trash"></i> Delete
                                    </button>
                                </div> -->
                            </div>
                            <!-- Guest Section End -->

                            <!-- Button -->
                            <!-- <div class="col-12">
                                <a class="btn btn-link mb-0 p-0" href="#" id="addGuestBtn"><i
                                            class="fa-solid fa-plus me-2"></i>Add New Guest</a>
                            </div> -->

                            <div class="col-md-6">
                                <label class="form-label">Email id</label>
                                <input class="form-control form-control-lg" placeholder="Enter your email" value="<?php echo $email ?>" type="email"readonly>
                                <div class="form-text" id="emailHelp">(Booking voucher will be sent to this email ID)
                                </div>
                            </div>

                            <!-- Input -->
                            <div class="col-md-6">
                                <label class="form-label">Mobile number</label>
                                <input class="form-control form-control-lg" value="<?php echo $mobile ?>" placeholder="Enter your mobile number"
                                       type="text"readonly >
                            </div>
                        </form>
                        <!-- Form END -->

                    </div>

                    <!-- <script>
                        document.addEventListener('DOMContentLoaded', function () {
                            function addDeleteFunctionality(section) {
                                var deleteBtn = section.querySelector('.delete-btn');
                                deleteBtn.addEventListener('click', function () {
                                    section.remove();
                                });
                            }

                            document.getElementById('addGuestBtn').addEventListener('click', function (event) {
                                event.preventDefault();

                                // Check the number of existing guest sections
                                var guestSections = document.querySelectorAll('.guest-section');
                                if (guestSections.length >= 7) {
                                    alert('You can only add up to 7 guests.');
                                    return;
                                }

                                // Clone the guest section
                                var guestSection = guestSections[0];
                                var newGuestSection = guestSection.cloneNode(true);

                                // Clear the input fields in the cloned section
                                var inputs = newGuestSection.querySelectorAll('input');
                                inputs.forEach(input => input.value = '');

                                // Add delete button to the cloned section
                                // Check if the cloned section already has a delete button to avoid duplication
                                if (!newGuestSection.querySelector('.delete-btn')) {
                                    var deleteBtnDiv = document.createElement('div');
                                    deleteBtnDiv.className = 'col-md-12 text-end';
                                    deleteBtnDiv.innerHTML = '<button class="btn btn-danger btn-sm delete-btn" type="button"><i class="fa-solid fa-trash"></i> Delete</button>';
                                    newGuestSection.appendChild(deleteBtnDiv);
                                }

                                // Add delete functionality to the cloned section
                                addDeleteFunctionality(newGuestSection);

                                // Insert the cloned section before the "Add New Guest" button
                                var addGuestBtnDiv = document.getElementById('addGuestBtn').parentElement;
                                addGuestBtnDiv.before(newGuestSection);
                            });

                            // Initial guest section does not need delete functionality
                            var initialGuestSection = document.querySelector('.guest-section');
                            if (initialGuestSection.querySelector('.delete-btn')) {
                                initialGuestSection.querySelector('.delete-btn').remove();
                            }
                        });

                    </script> -->


                    <!-- Card body END -->
                </div>
                <!-- Guest detail END -->

                <!-- Payment Options START -->
                <div class="card shadow">
                    <!-- Card header -->
                    <div class="card-header border-bottom p-4">
                        <!-- Title -->
                        <h4 class="card-title mb-0"><i class="bi bi-wallet-fill me-2"></i>Payment Options</h4>
                    </div>

                    <!-- Card body START -->
                    <div class="card-body p-4 pb-0">
                        <!-- Action box START -->
                        <div class="bg-primary bg-opacity-10 rounded-3 mb-4 p-3">
                            <div class="d-md-flex justify-content-md-between align-items-center">
                                <!-- Image and title -->
                                <div class="d-sm-flex align-items-center mb-2 mb-md-0">
                                    <!-- Image -->
                                    <img src="assets/images/element/16.svg" class="h-50px" alt="">
                                    <!-- Title -->
                                    <div class="ms-sm-3 mt-2 mt-sm-0">
                                        <h5 class="card-title mb-0">Get Additional Discount</h5>
                                        <p class="mb-0">Use cards to access saved payments and discounts!</p>
                                    </div>
                                </div>

                                <!-- Button -->

                            </div>
                        </div>
                        <!-- Action box END -->

                        <!-- Accordion START -->
                        <div class="accordion accordion-icon accordion-bg-light" id="accordioncircle">
                            <!-- Credit or debit card START -->
                            <div class="accordion-item mb-3">
                                <h6 class="accordion-header" id="heading-1">
                                    <button class="accordion-button rounded collapsed" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#collapse-1" aria-expanded="true"
                                            aria-controls="collapse-1">
                                        <i class="bi bi-credit-card text-primary me-2"></i> <span class="me-5">Credit or Debit Card</span>
                                    </button>
                                </h6>
                                <div id="collapse-1" class="accordion-collapse collapse show"
                                     aria-labelledby="heading-1" data-bs-parent="#accordioncircle">
                                    <!-- Accordion body -->
                                    <div class="accordion-body">

                                        <!-- Card list -->
                                        <div class="d-sm-flex justify-content-sm-between my-3">
                                            <h6 class="mb-2 mb-sm-0">We Accept:</h6>
                                            <ul class="list-inline my-0">
                                                <li class="list-inline-item"><a href="#"><img
                                                                src="assets/images/element/visa.svg" class="h-30px"
                                                                alt=""></a></li>
                                                <li class="list-inline-item"><a href="#"><img
                                                                src="assets/images/element/mastercard.svg"
                                                                class="h-30px" alt=""></a></li>
                                                <li class="list-inline-item"><a href="#"><img
                                                                src="assets/images/element/expresscard.svg"
                                                                class="h-30px" alt=""></a></li>
                                            </ul>
                                        </div>

                                        <!-- Form START -->
                                        <form class="row g-3" action="hotelbooking-confirm" method="post"
                                              id="paymentForm" onsubmit="checkCouponStatus()">
                                            <!-- Card number -->
                                            <div class="col-12">
                                                <label class="form-label"><span
                                                            class="h6 fw-normal">Card Number *</span></label>
                                                <div class="position-relative">
                                                    <input type="text" class="form-control" maxlength="14"
                                                           placeholder="XXXX XXXX XXXX XXXX">
                                                    <img src="assets/images/element/visa.svg"
                                                         class="w-30px position-absolute top-50 end-0 translate-middle-y me-2 d-none d-sm-block"
                                                         alt="">
                                                </div>
                                            </div>
                                            <!-- Expiration Date -->
                                            <div class="col-md-6">
                                                <label class="form-label"><span
                                                            class="h6 fw-normal">Expiration date *</span></label>
                                                <div class="input-group">
                                                    <input type="text" class="form-control" maxlength="2"
                                                           placeholder="Month">
                                                    <input type="text" class="form-control" maxlength="4"
                                                           placeholder="Year">
                                                </div>
                                            </div>
                                            <!--Cvv code  -->
                                            <div class="col-md-6">
                                                <label class="form-label"><span class="h6 fw-normal">CVV / CVC *</span></label>
                                                <input type="text" class="form-control" maxlength="3" placeholder="xxx">
                                            </div>
                                            <!-- Card name -->
                                            <div class="col-12">
                                                <label class="form-label"><span
                                                            class="h6 fw-normal">Name on Card *</span></label>
                                                <input type="text" class="form-control" aria-label="name of card holder"
                                                       placeholder="Enter card holder name">
                                            </div>

                                            <!-- Alert box START -->
                                            <div class="col-12">
                                                <div class="alert alert-success alert-dismissible fade show my-3"
                                                     role="alert">

                                                    <!-- Title -->
                                                    <div class="d-sm-flex align-items-center mb-3">
                                                        <img src="assets/images/element/12.svg"
                                                             class="w-40px me-3 mb-2 mb-sm-0" alt="">
                                                        <h5 class="alert-heading mb-0">₹50,000 Covid Cover & More</h5>
                                                    </div>

                                                    <!-- Content -->
                                                    <p class="mb-2">Aww yeah, you successfully read this important alert
                                                        message. This example text is going to run a bit longer so that
                                                        you can see how spacing within an alert works with this kind of
                                                        content.</p>

                                                    <!-- Button and price -->
                                                    <div class="d-sm-flex align-items-center">
                                                        <a href="#" class="btn btn-sm btn-success mb-2 mb-sm-0 me-3"><i
                                                                    class="fa-regular fa-plus me-2"></i>Add</a>
                                                        <h6 class="mb-0">₹69 per person</h6>
                                                    </div>

                                                    <!-- Close button -->
                                                    <button type="button" class="btn-close" data-bs-dismiss="alert"
                                                            aria-label="Close"></button>
                                                </div>
                                            </div>
                                            <!-- Alert box END -->

                                            <!-- Buttons -->
                                            <div class="col-12">
                                                <div class="d-sm-flex justify-content-sm-between align-items-center">
                                                    <h4 id="totalAmountDisplay">₹<?php echo $totalamnt ?></h4>
                                                    <button type="submit" name="submit" id="payNowButton"
                                                            class="btn btn-primary mb-0">Pay Now
                                                        ₹<?= $totalamnt ?></button>
                                                </div>
                                            </div>
                                            <input type="hidden" value="<?php echo $checkin; ?>" name="checkinlist">
                                            <input type="hidden" name="checkoutlist" value="<?php echo $checkout; ?>">
                                            <input type="hidden" name="adults" id="hiddenadults"
                                                   value="<?php echo $adults; ?>">
                                            <input type="hidden" name="children" id="hiddenChildren"
                                                   value="<?php echo $children; ?>">
                                            <input type="hidden" name="hotelname" id="hotelname"
                                                   value="<?php echo $hotelname; ?>">
                                            <input type="hidden" name="rooms" id="hiddenRooms"
                                                   value="<?php echo $rooms; ?>">
                                            <input type="hidden" name="nights" id="hiddennights"
                                                   value="<?php echo $nights; ?>">
                                            <input type="hidden" name="lengthOfStay" id="lengthOfStay"
                                                   value="<?php echo $lengthofstay; ?>">
                                            <input type="hidden" name="totalamnt" id="totalamnt"
                                                   value="<?php echo $totalamnt; ?>">
                                            <input type="hidden" name="tax" id="tax" value="<?php echo $tax; ?>">
                                            <input type="hidden" name="price" id="price" value="<?php echo $price; ?>">
                                            <input type="hidden" name="hotelId" id="hotelId"
                                                   value="<?php echo $hotelId; ?>">
                                            <input type="hidden" name="roomdiscprice" id="roomdiscprice"
                                                   value="<?php echo $roomdiscprice; ?>">

                                            <input type="hidden" name="hotelimage" id="hotelimage"
                                                   value="<?php echo $hotelimg[0]; ?>">
                                            <input type="hidden" name="roomname" id="roomname"
                                                   value="<?php echo $roomname ?>">
                                            <input type="hidden" name="roomPopularType" id="roomPopularType"
                                                   value="<?php echo $roomPopularType ?>">
                                            <input type="hidden" name="floorno" id="floorno"
                                                   value="<?php echo $floorno ?>">
                                            <input type="hidden" name="roomno" id="roomno"
                                                   value="<?php echo $roomno ?>">
                                            <input type="hidden" name="city" id="city" value="<?php echo $hotelcity ?>">
                                            <input type="hidden" name="agentid" id="agentid"
                                                   value="<?php echo $agentid ?>">
                                            <input type="hidden" name="selectedRooms" value="<?php echo $selectedRooms; ?>"><input type="hidden" name="hotelDetailId" id="hotelDetailId"
                                                   value="<?php echo $hotelDetailId ?>">

                                        </form>
                                        <!-- Form END -->
                                    </div>
                                </div>
                            </div>
                            <!-- Credit or debit card END -->

                            <!-- Net banking START -->
                            <div class="accordion-item mb-3">
                                <h6 class="accordion-header" id="heading-2">
                                    <button class="accordion-button collapsed rounded" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#collapse-2" aria-expanded="false"
                                            aria-controls="collapse-2">
                                        <i class="bi bi-globe2 text-primary me-2"></i> <span class="me-5">Pay with Net Banking</span>
                                    </button>
                                </h6>
                                <div id="collapse-2" class="accordion-collapse collapse" aria-labelledby="heading-2"
                                     data-bs-parent="#accordioncircle">
                                    <!-- Accordion body -->
                                    <div class="accordion-body">

                                        <!-- Form START -->
                                        <form class="row g-3 mt-1" action="hotelbooking-confirm" method="post"
                                        >

                                            <!-- Popular bank -->
                                            <ul class="list-inline mb-0">

                                                <li class="list-inline-item">
                                                    <h6 class="mb-0">Popular Bank:</h6>
                                                </li>
                                                <!-- Rent -->
                                                <li class="list-inline-item">
                                                    <input type="radio" class="btn-check" name="options" id="option1">
                                                    <label class="btn btn-light btn-primary-soft-check" for="option1">
                                                        <img src="assets/images/element/13.svg" class="h-20px me-2"
                                                             alt="">Bank of America
                                                    </label>
                                                </li>
                                                <!-- Sale -->
                                                <li class="list-inline-item">
                                                    <input type="radio" class="btn-check" name="options" id="option2">
                                                    <label class="btn btn-light btn-primary-soft-check" for="option2">
                                                        <img src="assets/images/element/15.svg" class="h-20px me-2"
                                                             alt="">Bank of Japan
                                                    </label>
                                                </li>
                                                <!-- Buy -->
                                                <li class="list-inline-item">
                                                    <input type="radio" class="btn-check" name="options" id="option3">
                                                    <label class="btn btn-light btn-primary-soft-check" for="option3">
                                                        <img src="assets/images/element/14.svg" class="h-20px me-2"
                                                             alt="">VIVIV Bank
                                                    </label>
                                                </li>
                                            </ul>

                                            <p class="mb-1">In order to complete your transaction, we will transfer you
                                                over to Booking secure servers.</p>
                                            <p class="my-0">Select your bank from the drop-down list and click proceed
                                                to continue with your payment.</p>
                                            <!-- Select bank -->
                                            <div class="col-md-6">
                                                <select class="form-select form-select-sm js-choice border-0">
                                                    <option value="">Please choose one</option>
                                                    <option>Bank of America</option>
                                                    <option>Bank of India</option>
                                                    <option>Bank of London</option>
                                                </select>
                                            </div>

                                            <input type="hidden" value="<?php echo $checkin; ?>" name="checkinlist">
                                            <input type="hidden" name="checkoutlist" value="<?php echo $checkout; ?>">
                                            <input type="hidden" name="adults" id="hiddenadults"
                                                   value="<?php echo $adults; ?>">
                                            <input type="hidden" name="children" id="hiddenChildren"
                                                   value="<?php echo $children; ?>">
                                            <input type="hidden" name="hotelname" id="hotelname"
                                                   value="<?php echo $hotelname; ?>">
                                            <input type="hidden" name="rooms" id="hiddenRooms"
                                                   value="<?php echo $rooms; ?>">
                                            <input type="hidden" name="nights" id="hiddennights"
                                                   value="<?php echo $nights; ?>">
                                            <input type="hidden" name="lengthOfStay" id="lengthOfStay"
                                                   value="<?php echo $lengthofstay; ?>">
                                            <input type="hidden" name="totalamnt" id="totalamnt"
                                                   value="<?php echo $totalamnt; ?>">
                                            <input type="hidden" name="tax" id="tax" value="<?php echo $tax; ?>">
                                            <input type="hidden" name="price" id="price" value="<?php echo $price; ?>">
                                            <input type="hidden" name="hotelId" id="hotelId"
                                                   value="<?php echo $hotelId; ?>">
                                            <input type="hidden" name="roomdiscprice" id="roomdiscprice"
                                                   value="<?php echo $roomdiscprice; ?>">
                                            <input type="hidden" name="hotelimage" id="hotelimage"
                                                   value="<?php echo $hotelimg[0]; ?>">
                                            <input type="hidden" name="floorno" id="floorno"
                                                   value="<?php echo $floorno ?>">
                                            <input type="hidden" name="roomno" id="roomno"
                                                   value="<?php echo $roomno ?>">
                                            <input type="hidden" name="city" id="city" value="<?php echo $hotelcity ?>">
                                            <input type="hidden" name="agentid" id="agentid"
                                                   value="<?php echo $agentid ?>">
                                            <input type="hidden" name="selectedRooms" value="<?php echo $selectedRooms; ?>"><input type="hidden" name="hotelDetailId" id="hotelDetailId"
                                                   value="<?php echo $hotelDetailId ?>">

                                            <input type="hidden" name="roomname" id="roomname"
                                                   value="<?php echo $roomname ?>">
                                            <input type="hidden" name="roomPopularType" id="roomPopularType"
                                                   value="<?php echo $roomPopularType ?>">
                                            <!-- Button -->
                                            <div class="d-grid">
                                                <button type="submit" name="submit" class="btn btn-primary mb-0">
                                                    Pay₹<?= $totalamnt ?> </button>
                                            </div>

                                        </form>
                                        <!-- Form END -->
                                    </div>
                                </div>
                            </div>
                            <!-- Net banking END -->

                            <!-- Paypal START -->

                            <div class="accordion-item mb-3">
                                <h6 class="accordion-header" id="heading-3">
                                    <button class="accordion-button collapsed rounded" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#collapse-3" aria-expanded="false"
                                            aria-controls="collapse-3">
                                        <i class="bi bi-paypal text-primary me-2"></i><span
                                                class="me-5">Pay with Paypal</span>
                                    </button>
                                </h6>
                                <div id="collapse-3" class="accordion-collapse collapse" aria-labelledby="heading-3"
                                     data-bs-parent="#accordioncircle">
                                    <!-- Accordion body -->
                                    <div class="accordion-body">
                                        <div class="card card-body border align-items-center text-center mt-4">
                                            <!-- Image -->
                                            <img src="assets/images/element/paypal.svg" class="h-70px mb-3" alt="">
                                            <p class="mb-3"><strong>Tips:</strong> Simply click on the payment button
                                                below to proceed to the PayPal payment page.</p>
                                            <a href="#" class="btn btn-sm btn-outline-primary mb-0">Pay with paypal</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Paypal END -->
                        </div>
                        <!-- Accordion END -->
                    </div>
                    <!-- Card body END -->

                    <div class="card-footer p-4 pt-0">
                        <!-- Condition link -->
                        <p class="mb-0">By processing, You accept Booking <a href="#">Terms of Services</a> and <a
                                    href="#">Policy</a></p>
                    </div>
                </div>
                <!-- Payment Options END -->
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

                        <div class="card-body">
                            <ul class="list-group list-group-borderless">
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <span class="h6 fw-light mb-0">Room Charges</span>
                                    <span id="orgprice" class="fs-5">₹<?php echo $total ?></span>
                                </li>
                                <?php if (!empty($selectedRoomsDetail)): ?>
                                    <?php foreach ($selectedRoomsDetail as $room): ?>
                                    <li class="list-group-item d-flex justify-content-between align-items-center bg-light">
                                        <span class="small fw-light mb-0 ms-3"><?php echo $room['name']; ?> (<?php echo $room['count']; ?>)</span>
                                        <span class="small">₹<?php echo $room['subtotal']; ?></span>
                                    </li>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <span class="h6 fw-light mb-0">Total Discount
                                        
                                            </span>
                                    <span id="couponDiscount"
                                          class="fs-5 text-success">-₹<?php echo $roomdiscprice ?></span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <span class="h6 fw-light mb-0">Price after discount</span>
                                    <span id="finalPrice" class="fs-5">₹<?php echo $priceafterdisc ?></span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <span class="h6 fw-light mb-0">Taxes & Fees</span>
                                    <span id="taxesAndFees" class="fs-5">+₹<?php echo $tax ?></span>
                                </li>


                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <span class="h6 fw-light mb-0">Coupon Discount</span>
                                    <span class="fw-semibold text-md" id="couponDiscountnew">₹0</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <span class="h5 mb-0">Payable Now</span>
                                    <span class="fw-semibold text-success text-md" id="totalPrice"
                                          data-original-price="<?= $totalamnt ?>">₹<?= $totalamnt ?></span>
                                </li>
                            </ul>
                        </div>


                        <!-- Coupon form -->

                        <!-- Offer and discount START -->
                        <div class="col-md-6 col-xl-12">
                            <div class="card shadow">
                                <!-- Card header -->
                                <div class="card-header border-bottom d-md-flex justify-content-md-between">
                                    <h5 class="card-title mb-0">Offer &amp; Discount</h5>
                                    <!-- <a href="offer-detail" class="btn btn-link p-0 mb-0">View </a> -->
                                    <a href="#" class="fw-semibold text-md text-primary"
                                       data-bs-toggle="modal" id="viewBtn" data-bs-target="#couponModal">View</a>
                                </div>

                                <!-- Card body -->
                                <div class="card-body">


                                    <div class="modal fade" id="couponModal" tabindex="-1" role="dialog"
                                         aria-labelledby="couponModalLabel" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-scrollable modal-lg" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="couponModalLabel">Coupon Details</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                            aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <!-- Your coupon content goes here -->
                                                    <?php
                                                    include 'db.php';

                                                    $todayDate = date("Y-m-d");
                                                    // $sql = "SELECT * FROM offers WHERE status = 1 AND STR_TO_DATE(Validity, '%d %b %Y') >= '$todayDate' AND category = 'Hotels'";
                                                       $sql = "SELECT * FROM offers 
WHERE status = 1 
AND OfferStatus = 'Active' 
AND COALESCE(STR_TO_DATE(Validity, '%d %b %Y'), STR_TO_DATE(Validity, '%Y-%m-%d')) >= '$todayDate' 
AND category = 'Hotels'";
                                                    $result = $conn->query($sql);

                                                    if ($result === false) {
                                                        echo "Error executing query: " . mysqli_error($conn);
                                                    } else {
                                                        if ($result->num_rows > 0) {
                                                            while ($rowhotel = mysqli_fetch_assoc($result)) {
                                                                $applyCouponBtnId = 'applyCouponBtn_' . $rowhotel['offerId'];

                                                                echo '<div class="Container--fvy9t9 dobTgr" data-cy="coupon-wrapper-desktop">
                                                                        <div class="TopSection--1wuhtck fUakrJ">
                                                                            <div class="Row--1xjnr4e lkuWhL">
                                                                                <div class="SubItems--1cfqjfh lgvkUJ">
                                                                                    <div>' . $rowhotel['CouponCode'] . '</div>
                                                                                </div>
                                                                                <div class="ApplyCoupon--zmaib cGJwIm apply-coupon-btn" id="' . $applyCouponBtnId . '" data-coupon-code="' . $rowhotel['CouponCode'] . '">Apply Coupon</div>
                                                                            </div>
                                                                            <div class="Row--1xjnr4e lkuWhL">
                                                                                <div class="Heading--1vhzia6 kFcYFv">Extra ' . $rowhotel['discountPrice'] . ' Off</div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="BottomSection--6uyudz gegbyi">
                                                                            <div class="DescriptionText--1lhrqy6 idDwUS">Use Coupon ' . $rowhotel['CouponCode'] . '</div>' . ($rowhotel['Maximum booking value'] > 0 ? '<div class="DescriptionText--1lhrqy6 idDwUS" style="font-size: 13px; margin-top: 5px; color: #3f3f73;">Min. booking required: ₹' . $rowhotel['Maximum booking value'] . ' to apply this coupon</div>' : '') . '
                                                                            
                                                                        </div>
                                                                    </div>';
                                                            }
                                                        } else {
                                                            echo "No results found";
                                                        }
                                                    }

                                                    mysqli_close($conn);
                                                    ?>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary"
                                                            data-bs-dismiss="modal">Close
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="newsletter-forms mt-md-0 mt-4">
                                        <div class="col-xl-12 col-lg-12 col-md-12">
                                            <div class="newsletter-forms mt-md-0 mt-4">
                                                <div class="col-xl-12 col-lg-12 col-md-12">
                                                    <div class="newsletter-forms mt-md-0 mt-4">
                                                        <form id="couponForm">
                                                            <div class="row align-items-center justify-content-between bg-white rounded-3 p-2 gx-0">
                                                                <div class="col-xl-8 col-lg-6 col-md-6">
                                                                    <div class="form-group m-0">
                                                                        <input type="text" id="couponInput"
                                                                               class="form-control bold ps-1 border-0"
                                                                               placeholder="Enter Your Coupon!">
                                                                    </div>
                                                                </div>
                                                                <div class="col-xl-3 col-lg-3 col-md-3">
                                                                    <div class="form-group m-0">
                                                                        <button type="button" id="applyBtn"
                                                                                class="btn btn-dark fw-medium full-width">
                                                                            Apply
                                                                        </button>
                                                                    </div>
                                                                </div>
                                                                <div class="col-12 ms-1">
                                                                    <span id="alertMessage" class="h6 fw-light mb-0"
                                                                          style="display: none;">Coupon Discount</span>
                                                                </div>
                                                            </div>
                                                            <div class="autopay-block-block">
                                                                <div class="d-flex align-items-center justify-content-between">
                                                                    <div class="fluy-autpay">
                                                                        <div class="form-check form-switch"></div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <!-- Offer and discount END -->
                        <script>
                            document.addEventListener("DOMContentLoaded", function () {
                                const applyBtn = document.getElementById("applyBtn");
                                const viewBtn = document.getElementById("viewBtn");

                                applyBtn.addEventListener("click", function () {
                                    if (applyBtn.innerText === "Apply") {
                                        applyBtn.innerText = "Cancel";
                                        // Add logic here to apply the coupon
                                        console.log("Coupon Applied");
                                    } else {
                                        applyBtn.innerText = "Apply";
                                        // Add logic here to cancel the coupon and refresh the page
                                        console.log("Coupon Cancelled");
                                        location.reload();  // Refresh the page
                                    }
                                });

                                viewBtn.addEventListener("click", function () {
                                    // Add your view logic here
                                    console.log("View button clicked");

                                    // Ensure the apply button is reset to "Apply" if it's currently "Cancel"
                                    if (applyBtn.innerText === "Cancel") {
                                        applyBtn.innerText = "Apply";
                                        console.log("Reset Apply button to Apply");
                                    }
                                });
                            });
                        </script>              <!-- Information START -->
                        <div class="col-md-6 col-xl-12">
                            <div class="card shadow">
                                <!-- Card header -->
                                <div class="card-header border-bottom">
                                    <h5 class="card-title mb-0">Why Sign up or Log in</h5>
                                </div>

                                <!-- Card body -->
                                <div class="card-body">
                                    <!-- List -->
                                    <ul class="list-group list-group-borderless">
                                        <li class="list-group-item d-flex mb-0"><i
                                                    class="fa-solid fa-check text-success me-2"></i>
                                            <span class="h6 fw-normal">Get Access to Secret Deal</span>
                                        </li>

                                        <li class="list-group-item d-flex mb-0"><i
                                                    class="fa-solid fa-check text-success me-2"></i>
                                            <span class="h6 fw-normal">Book Faster</span>
                                        </li>

                                        <li class="list-group-item d-flex mb-0"><i
                                                    class="fa-solid fa-check text-success me-2"></i>
                                            <span class="h6 fw-normal">Manage Your Booking</span>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <!-- Information END -->

                    </div>
                </div>
            </div>
        </aside>
        <!-- Right side content END -->
    </section>
    <!-- =======================
Page content START -->
    <!-- Coupon Code START  -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>

    <script>
        $(document).ready(function () {
            $('#applyBtn').on('click', function () {
                var couponCode = $('#couponInput').val().trim();
                if (couponCode !== '') {
                    var currentTotalForCoupon = parseFloat($('#totalPrice').data('original-price'));
                    


                    $.ajax({
                        type: 'POST',
                        url: 'hotel-handle_coupon',
                        data: {
                            couponInput: couponCode,
                            totalPrice: currentTotalForCoupon
                        },
                        dataType: 'json',
                        success: function (response) {
                            var alertMessage = $('#alertMessage');
                            if (response.success) {
                                alertMessage.text('Coupon Code Applied ').css('color', 'green').show();

                                // var orgprice = parseInt($('#orgprice').text().replace(/[^0-9]/g, ''));
                                // console.log(orgprice);
                                // var taxprice = parseInt($('#taxesAndFees').text().replace(/[^0-9]/g, ''));
                                var orgText = $('#orgprice').text().replace(/[^0-9.]/g, '');
                                var orgprice = parseFloat(orgText) || 0;
                                console.log("Room Price:", orgprice);

                                var discText = $('#couponDiscount').text().replace(/[^0-9.]/g, '');
                                var roomDiscount = parseFloat(discText) || 0;
                                console.log("Room Discount:", roomDiscount);

                                var taxText = $('#taxesAndFees').text().replace(/[^0-9.]/g, '');
                                var taxprice = parseFloat(taxText) || 0;
                                console.log("Tax:", taxprice);

                                // The current total (before coupon) is stored in the data attribute
                                var originalTotal = parseFloat($('#totalPrice').data('original-price')) || 0;
                                var couponDiscount = parseFloat(response.discountPrice) || 0;

                                // apply coupon
                                // We subtract the coupon discount from the currently shown total
                                var newTotal = originalTotal - couponDiscount;
                                console.log("Final Total:", newTotal);

                                // update UI
                                // finalPrice usually means "Total price including tax" in this context
                                $('#couponDiscountnew').text('-₹' + couponDiscount);

                                $('#totalPrice').text('₹' + newTotal.toFixed(2));
                                // Update the total price in the button
                                var buttonHtml = 'Pay Now ₹' + newTotal.toFixed(2);
                                $('button[name="submit"]').html(buttonHtml);
                                // Update the total amount display
                                $('#totalAmountDisplay').text('₹' + newTotal.toFixed(2));
                                $('#totalamnt').val(newTotal);
                                
                                // Update the data-original-price to prevent double-discounting if they click multiple times?
                                // Actually, it's better to keep the true original price.
                                
                                // Remove old hidden total and applied coupon inputs if they exist
                                $('input[name="newTotal"]').remove();
                                $('input[name="appliedCouponCode"]').remove();

                                // Add a hidden input field to store the new total in the form
                                $('<input>').attr({
                                    type: 'hidden',
                                    name: 'newTotal',
                                    value: newTotal
                                }).appendTo('form');
                                // Add a hidden input field to store the coupon code in the form
                                $('<input>').attr({
                                    type: 'hidden',
                                    name: 'appliedCouponCode',
                                    value: couponCode
                                }).appendTo('form');
                            } else {
                                alertMessage.text(response.message || 'Failed to apply coupon.').css('color', 'red').show();
                            }
                        },
                        error: function (xhr, status, error) {
                            console.error(xhr.responseText);
                            $('#alertMessage').text('An error occurred while applying the coupon.').css('color', 'red').show();
                        }
                    });
                } else {
                    $('#alertMessage').text('Please Enter a Coupon Code.').css('color', 'red').show();
                }
            });

            // Hide the alert message span initially
            $('#alertMessage').hide();
        });

        function checkCouponStatus() {
            var couponCode = $("input[name='appliedCouponCode']").val(); // Retrieve the coupon code from the form

            if (couponCode) {
                $.ajax({
                    url: 'hotel-handle_coupon', // Path to the script that updates coupon status
                    type: 'POST',
                    data: {couponInput: couponCode},
                    success: function (response) {
                        var responseData = JSON.parse(response);

                        if (responseData.success) {
                            document.getElementById('paymentForm').submit();
                        } else {
                            console.error(responseData.message);
                        }
                    },
                    error: function (xhr, status, error) {
                        console.error(error);
                    }
                });
            } else {
                document.getElementById('paymentForm').submit();
            }
        }

        document.addEventListener("DOMContentLoaded", function () {
            // Get all elements with class ApplyCoupon
            var applyCouponButtons = document.querySelectorAll('.ApplyCoupon--zmaib');

            // Loop through each ApplyCoupon button
            applyCouponButtons.forEach(function (button) {
                button.addEventListener('click', function () {
                    // Get the coupon code from the data-coupon-code attribute
                    var couponCode = this.getAttribute('data-coupon-code');

                    // Set the value of couponInput to the coupon code
                    document.getElementById('couponInput').value = couponCode;

                    // Close the modal
                    var modal = document.getElementById('couponModal');
                    var modalInstance = bootstrap.Modal.getInstance(modal);
                    modalInstance.hide();
                });
            });
        });

        $(document).ready(function () {
            // Function to update coupon status to 0
            function updateCouponStatus(couponCode) {
                $.ajax({
                    type: 'POST',
                    url: 'hotel-handle_coupon',
                    data: {updateCouponStatus: true, couponCode: couponCode},
                    dataType: 'json',
                    success: function (response) {
                        if (response.success) {
                            console.log('Coupon status updated successfully.');
                        } else {
                            console.error(response.message || 'Failed to update coupon status.');
                        }
                    },
                    error: function (xhr, status, error) {
                        console.error('An error occurred while updating coupon status.');
                    }
                });
            }

            // Click event handler for the "Pay Now ₹" button
            $('button[name="submit"]').on('click', function () {
                var appliedCouponCode = $("input[name='appliedCouponCode']").val();
                if (appliedCouponCode) {
                    updateCouponStatus(appliedCouponCode); // Update coupon status to 0
                }
            });
        });
    </script>

    <!-- Coupon Code END -->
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

<!-- Vendors -->
<script src="assets/vendor/choices/js/choices.min.js"></script>

<!-- ThemeFunctions -->
<script src="assets/js/functions.js"></script>

</body>


</html>
