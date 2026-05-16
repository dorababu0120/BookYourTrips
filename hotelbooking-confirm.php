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
        $lastname = $row['lastname'];
        $mobile = $row['mobile'];
        $_SESSION["useremail"]=$email;
        $displayName = $fname ? $fname : substr($email, 0, 4);
        $file_path = "assets/user/" . $image;
        $username = $fname . ' ' . $lastname;
    }

    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="en">


<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title> Hotels Bookings Conform| BookYourTrips</title>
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
    .hidden {
        display: none !important;
    }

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
            <!-- Main navbar END -->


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
<?php
include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize and assign POST data to variables
    $totalamnt = isset($_POST['newTotal']) ? $_POST['newTotal'] : $_POST['totalamnt'];
    $floorno = $_POST['floorno'];
    $hotelId = isset($_POST["hotelId"]) ? $_POST["hotelId"] : "";
    $hotelname = $_POST['hotelname'];
    $price = isset($_POST['price']) ? $_POST['price'] : "";
    $checkin = date('Y-m-d', strtotime($_POST['checkinlist']));
    $checkout = date('Y-m-d', strtotime($_POST['checkoutlist']));
    $children = isset($_POST["children"]) ? $_POST["children"] : "";
    $rooms = isset($_POST["rooms"]) ? $_POST["rooms"] : "";
    $nights = isset($_POST["nights"]) ? $_POST["nights"] : "";
    $adults = isset($_POST["adults"]) ? $_POST["adults"] : "";
    $roomno = $_POST['roomno'];
    $roomname = $_POST['roomname'];
    $roomPopularType = $_POST['roomPopularType'];
    $hotelcity = $_POST['city'];
    $agentid = $_POST['agentid'];
    $hotelDetailId = $_POST['hotelDetailId'];
    $guest = $children + $adults;
    $hotelimage = isset($_POST['hotelimage']) ? $_POST['hotelimage'] : "";
    $status = "Pending"; // Default status

    // Single-row multi-booking strategy (Comma-separated)
    $selectedRoomsStr = isset($_POST['selectedRooms']) ? $_POST['selectedRooms'] : "";
    
    if ($selectedRoomsStr != "" && strpos($selectedRoomsStr, ':') !== false) {
        $idsArr = [];
        $namesArr = [];
        $countsArr = [];
        $nosArr = [];
        $floorsArr = [];
        $popsArr = [];
        
        $pairs = explode(',', $selectedRoomsStr);
        foreach ($pairs as $pair) {
            $parts = explode(':', $pair);
            if (count($parts) == 2) {
                $rid = $conn->real_escape_string($parts[0]);
                $rcount = (int)$parts[1];
                $res_r = $conn->query("SELECT roomname, roomno, roomPopularType, floor FROM hoteldetails WHERE hotelDetailId = '$rid'");
                if ($res_r && $row_r = $res_r->fetch_assoc()) {
                    $idsArr[] = $rid;
                    $namesArr[] = $row_r['roomname'] . " (" . $rcount . ")";
                    $countsArr[] = $rcount;
                    $nosArr[] = $row_r['roomno'];
                    $floorsArr[] = $row_r['floor'];
                    $popsArr[] = $row_r['roomPopularType'];
                }
            }
        }
        
        $final_hotelDetailId = $idsArr[0]; // Save first ID in INT column for fallback
        $final_roomname = implode(", ", $namesArr);
        $final_roomscount = array_sum($countsArr); // Save TOTAL rooms in INT column
        $final_roomno = $nosArr[0]; // Save first room no in INT column
        $final_floorno = $floorsArr[0]; // Save first floor in INT column
        
        // Pack the raw ID:Count pairs into roomPopularType at the end so we can parse them for availability
        $rawBreakdown = "IDs:" . implode(",", $idsArr) . "|Counts:" . implode(",", $countsArr);
        $final_roomPop = implode(", ", $popsArr) . " [" . $rawBreakdown . "]";
        
    } else {
        // Fallback to single room
        $final_hotelDetailId = $hotelDetailId;
        $final_roomname = $roomname;
        $final_roomscount = $rooms;
        $final_roomno = $roomno;
        $final_floorno = $floorno;
        $final_roomPop = $roomPopularType;
    }

    $sql_insert_booking = "INSERT INTO bookings (userid, agentid, hotelDetailId, bookeddate, username, hotelname, hotelcity, hotelid, checkindate, checkoutdate, totalnightsstayed, adultscount, childrencount, roomscount, price, status, roomno, roomname, roomPopularType, floorno, hotelimg)
    VALUES ('$user_id', '$agentid', '$final_hotelDetailId', NOW(), '$username', '$hotelname', '$hotelcity', '$hotelId', '$checkin', '$checkout', '$nights', '$adults', '$children', '$final_roomscount', '$totalamnt', '$status', '$final_roomno', '$final_roomname', '$final_roomPop', '$final_floorno', '$hotelimage')";

    if ($conn->query($sql_insert_booking) === TRUE) {
        $bookingid = $conn->insert_id;
    } else {
        echo "Error: " . $sql_insert_booking . "<br>" . $conn->error;
        die();
    }

    $conn->close();
} else {
    echo "The hidden field 'checkinoutlist' is not set.";
    die();
}
?>

    <!-- =======================
Main content START -->
    <section class="pt-4">
        <div class="container">
            <div class="row">
                <div class="col-md-10 col-xl-8 mx-auto">
                    <div class="downloadContent">

                        <div class="card shadow" id="content">
                            <!-- Image -->
                            <img src="assets/images/Hotelimages/<?php echo $hotelimage; ?>" class="rounded-top" alt="">

                            <!-- Card body -->
                            <div class="card-body text-center p-4">
                                <!-- Title -->
                                <h1 class="card-title fs-3">🎊 Congratulations! 🎊</h1>
                                <p class="lead mb-3">Your Hotel has been booked</p>

                                <!-- Second title -->
                                <h5 class="text-primary mb-2"><?php echo $hotelname ?></h5>
                                <h6 class="card-title mb-4"><?php echo $final_roomname; ?></h6>

                                <!-- List -->
                                <div class="row justify-content-between text-start mb-4">
                                    <div class="col-lg-6">
                                        <ul class="list-group list-group-borderless">
                                            <li class="list-group-item d-sm-flex justify-content-between align-items-center">
                                                <span class="mb-0"><i class="bi bi-vr fa-fw me-2"></i>Booking ID:</span>
                                                <span class="h6 fw-normal mb-0">BS-<?php echo $bookingid ?></span>
                                            </li>
                                            <li class="list-group-item d-sm-flex justify-content-between align-items-center">
                                                <span class="mb-0"><i
                                                            class="bi bi-person fa-fw me-2"></i>Booked by:</span>
                                                <span class="h6 fw-normal mb-0"><?php echo $fname . ' ' . $lastname ?></span>
                                            </li>
                                            <li class="list-group-item d-sm-flex justify-content-between align-items-center">
                                                <span class="mb-0"><i class="bi bi-wallet2 fa-fw me-2"></i>Payment Method:</span>
                                                <span class="h6 fw-normal mb-0">Credit card</span>
                                            </li>
                                            <li class="list-group-item d-sm-flex justify-content-between align-items-center">
                                                <span class="mb-0"><i class="bi bi-currency-rupee fa-fw me-2"></i>Total Price:</span>
                                                <span class="h6 fw-normal mb-0">₹<?php echo $totalamnt ?></span>
                                            </li>
                                            <li class="list-group-item d-sm-flex justify-content-between align-items-center">
                                                <span class="mb-0"><i class="bi bi-currency-rupee fa-fw me-2"></i>Email:</span>
                                                <span class="h6 fw-normal mb-0"><?php echo $email ?></span>
                                            </li>
                                        </ul>
                                    </div>

                                    <div class="col-lg-5">
                                        <ul class="list-group list-group-borderless">
                                            <li class="list-group-item d-sm-flex justify-content-between align-items-center">
                                                <span class="mb-0"><i class="bi bi-calendar fa-fw me-2"></i>Date:</span>
                                                <span class="h6 fw-normal mb-0"><?php echo date("d F Y"); ?></span>

                                            </li>
                                            <li class="list-group-item d-sm-flex justify-content-between align-items-center">
                                                <span class="mb-0"><i class="bi bi-calendar fa-fw me-2"></i> Check-In Date:</span>
                                                <span class="h6 fw-normal mb-0"><?php echo $checkin ?></span>
                                            </li>
                                            <li class="list-group-item d-sm-flex justify-content-between align-items-center">
                                                <span class="mb-0"><i class="bi bi-calendar fa-fw me-2"></i> Check-Out Date:</span>
                                                <span class="h6 fw-normal mb-0"><?php echo $checkout ?></span>
                                            </li>
                                            <li class="list-group-item d-sm-flex justify-content-between align-items-center">
                                                <span class="mb-0"><i class="bi bi-people fa-fw me-2"></i>Total Nights:</span>
                                                <span class="h6 fw-normal mb-0"><?php echo $nights ?></span>
                                            </li>
                                            <li class="list-group-item d-sm-flex justify-content-between align-items-center">
                                                <span class="mb-0"><i class="bi bi-people fa-fw me-2"></i>Guests:</span>
                                                <span class="h6 fw-normal mb-0"><?php echo $guest ?></span>
                                            </li>
                                        </ul>
                                    </div>
                                </div>

                                <!-- Button -->
                                <!-- Button -->
                                <div class="d-sm-flex justify-content-sm-between d-grid ">
                                    <!-- Share button with dropdown -->

                                    <div class="dropdown me-sm-2 mb-2 mb-sm-0">
                                        <a href="#" class="btn btn-light mb-0 w-100 m-2 " role="button"
                                           id="dropdownShare" data-bs-toggle="dropdown" aria-expanded="false">
                                            <i class="bi bi-share me-2"></i>Share
                                        </a>
                                        <!-- dropdown button -->
                                        <ul class="dropdown-menu dropdown-menu-end min-w-auto shadow rounded"
                                            aria-labelledby="dropdownShare">
                                            <li><a class="dropdown-item" href="#" onclick="shareOnWhatsApp()"><i
                                                            class="fa-brands fa-whatsapp"></i>
                                                    </i>Whatsapp</a></li>
                                        </ul>
                                    </div>
                                    <a href="index" class="btn btn-secondary mb-3 m-2" style="float:left;">Back to hotel</a>
                                    <!-- Download button -->
                                    <a href="#" id="downloadInvoice" class="btn btn-primary mb-3 m-2"><i
                                                class="bi bi-file-pdf me-2"></i>Download PDF</a>
                                </div>
                            </div>


                        </div>
                    </div>
                </div>
            </div>
    </section>
    <!-- =======================
Main content START -->


    </script>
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
<script src="assets/vendor/glightbox/js/glightbox.js"></script>

<!-- ThemeFunctions -->
<script src="assets/js/functions.js"></script>
<!-- ===========================Download Invoice Script Start=========================== -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.9.2/html2pdf.bundle.min.js"></script>

<script>
    document.getElementById('downloadInvoice').addEventListener('click', function () {

        var buttonsContainer = document.querySelector('.d-sm-flex.justify-content-sm-between.d-grid');
        buttonsContainer.classList.add('hidden');


        var opt = {
            margin: 0.1,
            filename: 'invoice.pdf',
            image: {
                type: 'jpeg',
                quality: 0.98
            },
            html2canvas: {
                scale: 1
            },
            jsPDF: {
                unit: 'in',
                format: 'a4',
                orientation: 'portrait'
            }
        };


        html2pdf().set(opt).from(document.getElementById('content')).save().then(function () {

            buttonsContainer.classList.remove('hidden');
        });
    });
</script>

<!-- ===========================Download Invoice Script End=========================== -->
<!-- ===========================Share Whatsapp Script Start=========================== -->
<script>
function shareOnWhatsApp() {
    var message = "Congratulations! Your Hotel has been booked.\n" +
        "Booking ID: BS-<?php echo $bookingid; ?>\n" +
        "Booked by: <?php echo $fname . ' ' . $lastname; ?>\n" +
        "Hotel: <?php echo $hotelname; ?>\n" +
        "Room: <?php echo $roomname; ?>\n" +
        "Check-in: <?php echo $checkin; ?>\n" +
        "Check-out: <?php echo $checkout; ?>\n" +
        "Guests: <?php echo $guest; ?>\n" +
        "Total Price: ₹<?php echo $totalamnt; ?>";

    var url = "https://api.whatsapp.com/send?text=" + encodeURIComponent(message);
    window.open(url, '_blank');
}
</script>
<!-- ===========================Share Whatsapp Script End=========================== -->

</body>


</html>