<?php
session_start();
include "db.php";
// Check if the user is logged in
if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];

    // Retrieve user details from the database
    $sql = "SELECT * FROM register WHERE userid = '$user_id'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $image = $row['image'];
        $email = $row['email'];
        $fname = $row['firstname'];
        $lastname = $row['lastname'];
        $email = $row['email'];
        $displayName = $fname ? $fname : substr($email, 0, 4);
        $dob = $row['dob'];
        $mobile = $row['mobile'];
        $location = $row['location'];
        $country = $row['country'];
        $gender = $row['gender'];
        // $aboutinfo = $row['aboutinfo'];
        $_SESSION["useremail"]=$email;
        $file_path = "assets/images/user/" . $image;
    }
}

// Check if the "remove_all" button was clicked and the form was submitted
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["remove_all"])) {
    // Get the user email from the session
    $email = $_SESSION["useremail"] ?? '';

    if ($email) {
        // SQL to delete all wishlist items for the logged-in user
        $sql = "DELETE FROM wishlistdata WHERE email = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $email);

        // Execute the statement
        if ($stmt->execute()) {
            // Wishlist items successfully removed
            $_SESSION['toast'] = "All wishlist items removed successfully!";
            $_SESSION['toast_type'] = "success";
        } else {
            // Error occurred
            $_SESSION['toast'] = "Error: Unable to remove wishlist items.";
            $_SESSION['toast_type'] = "danger";
        }
        $stmt->close();
    }
    header("Location: hotel-wishlist");
    exit();
}

$conn->close();



?>

<!DOCTYPE html>
<html lang="en">


<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Hotels Add Wish-list | BookYourTrips</title>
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
                    <li class="nav-item"> <a class="nav-link active" href="index"><i class="fa-solid fa-hotel me-2"></i>Hotel</a> </li>

                    <!-- Nav item Flight -->
                    <li class="nav-item"> <a class="nav-link" href="flight"><i class="fa-solid fa-plane me-2"></i>Flight</a> </li>

                    <!-- Nav item Tour -->
                    <li class="nav-item"> <a class="nav-link" href="tour"><i class="fa-solid fa-globe-americas me-2"></i>Tour</a> </li>

                    <!-- Nav item hotels -->
                    <li class="nav-item"> <a class="nav-link " href="cab"><i class="fa-solid fa-car me-2"></i>Cab</a></li>
                     <li class="nav-item"><a class="nav-link " href="about"><i class="fa-solid fa-circle-info me-2"></i>AboutUs</a>
                    </li>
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
                   <li class="nav-item"> <a class="nav-link" href="agentssignin">Listings</a></li>';
                    }
                    ?>
                    <li class="nav-item"> <a class="nav-link" href="contact">Contact us</a></li>
                </ul>


            </div>

            <!-- Nav category menu END -->
            <!-- Responsive navbar toggler -->
            <!-- <button class="navbar-toggler ms-auto ms-sm-0 p-0 p-sm-2" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse" aria-controls="navbarCollapse" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-animation">
                        <span></span>
                        <span></span>
                        <span></span>
                    </span>
                <span class="d-none d-sm-inline-block small">Menu</span>
            </button> -->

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


<!-- =======================
Content START -->
<section class="pt-3">
    <div class="container">
        <div class="row">

            <!-- Sidebar START -->
            <div class="col-lg-4 col-xl-3">
                <!-- Responsive offcanvas body START -->
                <div class="offcanvas-lg offcanvas-end" tabindex="-1" id="offcanvasSidebar">
                    <!-- Offcanvas header -->
                    <div class="offcanvas-header justify-content-end pb-2">
                        <button type="button" class="btn-close" data-bs-dismiss="offcanvas"
                                data-bs-target="#offcanvasSidebar" aria-label="Close"></button>
                    </div>

                    <!-- Offcanvas body -->
                    <div class="offcanvas-body p-3 p-lg-0">
                        <div class="card bg-light w-100">

                            <!-- Edit profile button -->
                            <!-- <div class="position-absolute top-0 end-0 p-3">
                                <a href="#" class="text-primary-hover" data-bs-toggle="tooltip" data-bs-title="Edit profile">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                            </div> -->

                            <!-- Card body START -->
                            <div class="card-body p-3">
                                <!-- Avatar and content -->
                                <div class="text-center mb-3">
                                    <div class="avatar avatar-xl" style="margin-right:27px;">
<?php $imageSrc = $image ? 'assets/images/user/' . $image : 'assets/images/user/Profile.png'; ?>

<img class="avatar-img rounded-circle border border-white border-3 shadow"
src="<?php echo $imageSrc; ?>" alt="avatar">

</div>
                                    <!-- <label class="position-relative me-4" for="uploadfile-1"
                                           title="Replace this pic">
                                        <div class="avatar avatar-xl">
                                            
                                            <?php $imageSrc = $image ? 'assets/images/user/' . $image : 'assets/images/user/Profile.png'; ?>
                                            <img id="uploadfile-1-preview"
                                                 class="avatar-img rounded-circle border border-white border-3 shadow"
                                                 src="<?php echo $imageSrc; ?>" alt="avatar">
                                        </div>

                                        
                                        <input type="file" id="uploadfile-1" style="display: none;" accept="image/*"
                                               onchange="previewFile()">
                                    </label> -->

                                    <h6 class="mb-0" style="margin-right: 20px;"><?php echo $displayName ?></h6>
                                    <a href="#" class="text-reset text-primary-hover small"
                                       style="margin-right: 20px;"><?php echo $email ?></a>
                                    <hr>
                                </div>

                                <!-- Sidebar menu item START -->
                                <ul class="nav nav-pills-primary-soft flex-column">
                                    <li class="nav-item">
                                        <a class="nav-link " href="profile"><i class="bi bi-person fa-fw me-2"></i>My Profile</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" data-bs-toggle="collapse" href="#collapsebooking" role="button" aria-expanded="false" aria-controls="collapsebooking">
                                            <i class="bi bi-ticket-perforated fa-fw me-2"></i>My Bookings
                                        </a>
                                        <!-- Submenu -->
                                        <ul class="nav collapse flex-column ms-4" id="collapsebooking" data-bs-parent="#navbar-sidebar">
                                            <li class="nav-item"> <a class="nav-link" href="hotel-mybookings">Hotel Booking </a></li>
                                            <li class="nav-item"> <a class="nav-link" href="cab-bookings">Cab Booking </a></li>
                                        </ul>
                                    </li>

                                    <li class="nav-item">
                                        <a class="nav-link active" href="hotel-wishlist"><i
                                                    class="bi bi-heart fa-fw me-2"></i>Wishlist</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link " href="changepassword"><i class="bi bi-arrow-up-circle fa-fw me-2"></i> Update Password</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link text-danger bg-danger-soft-hover" href="logout"><i class="fas fa-sign-out-alt fa-fw me-2"></i>Sign Out</a>
                                    </li>
                                </ul>
                                <!-- Sidebar menu item END -->
                            </div>
                            <!-- Card body END -->
                        </div>
                    </div>
                </div>
                <!-- Responsive offcanvas body END -->
            </div>
            <!-- Sidebar END -->

            <!-- Main content START -->
            <div class="col-lg-8 col-xl-9">

                <!-- Offcanvas menu button -->
                <div class="d-grid mb-0 d-lg-none w-100">
                    <button class="btn btn-primary mb-4" type="button" data-bs-toggle="offcanvas"
                            data-bs-target="#offcanvasSidebar" aria-controls="offcanvasSidebar">
                        <i class="fas fa-sliders-h"></i> Menu
                    </button>
                </div>

                <!-- Wishlist START -->
                <div class="card border bg-transparent">
                    <!-- Card header -->
                    <div class="card-header bg-transparent border-bottom">
                        <h4 class="card-header-title">My Wishlist</h4>
                    </div>
                    <!-- Card body START -->
                    <div class="card-body vstack gap-4">
                        <!-- Select and button -->
                        <form class="d-flex justify-content-between" id="remove-all-form" method="post"
                              action="hotel-wishlist">
                            <div class="col-6 col-xl-3">
                                <!-- <select class="form-select form-select-sm js-choice border-0">
                                    <option value="">Sort by</option>
                                    <option>Recently search</option>
                                    <option>Most popular</option>
                                    <option>Top rated</option>
                                </select> -->
                            </div>
                            <!-- Button -->
                            <button type="submit" name="remove_all" class="btn btn-danger-soft mb-0"><i
                                        class="fas fa-trash me-2"></i>Remove all
                            </button>
                        </form>

                        <?php

                        // Handling POST method
                        if ($_SERVER["REQUEST_METHOD"] == "POST") {

                            $children = $_POST["children"];
                            $rooms = $_POST["rooms"];
                            $adults = $_POST["adults"];
                            $checkinout = isset($_POST["checkinout"]) ? $_POST["checkinout"] : "";
                        } else {
                            $adults = "1";
                            $rooms = "1";
                            $children = "1";
                        }

                        ?>


                        <?php
                        // Include database connection
                        include "db.php";

                        // Check if the user is logged in
                        if (!isset($_SESSION["useremail"])) {
                            // User is not logged in, handle as needed
                            die("User not logged in");
                        }

                        // Get the user email from the session
                        $email = $_SESSION["useremail"];

                        // Fetch hotel data from the database for the logged-in user
                        $sql = "SELECT * FROM wishlistdata WHERE email = ?";
                        $stmt = $conn->prepare($sql);
                        $stmt->bind_param("s", $email);
                        $stmt->execute();
                        $result = $stmt->get_result();

                        // Check if there are any rows returned
                        if ($result->num_rows > 0) {
                            // Loop through each row and display hotel data
                            while ($row = $result->fetch_assoc()) {
                                // Check if hotelId exists in the current row
                                if (isset($row['hotelid'])) {
                                    $hotelId = $row['hotelid'];
                                    $hotelImages = explode(',', $row["image"]); // Split images into an array
                                    $price = $row['baseprice'];
                                    if ($adults > 3) {
                                        $price += 100 * ($adults - 3);
                                    }
                                    if ($children > 4) {
                                        $price += 50 * ($children - 4);
                                    }
                                    if ($rooms > 1) {
                                        $price += 500 * ($rooms - 1);
                                    }
                                    // Extract hotel details from the row

                                    $hotelname = $row["hotelname"];
                                    $city = $row["city"];
                                    $state = $row["state"];
                                    $baseprice = $row["baseprice"];
                                    $discountedprice = $row["discountedprice"];

                                    $today = date('d M Y');
                                    $tomorrow = date('d M Y', strtotime('+1 day'));

                                    // Format dates for display
                                    $today_display = date('d M', strtotime($today));
                                    $tomorrow_display = date('d M', strtotime($tomorrow));

                                    // Concatenate the dates to form the check-in/out format
                                    $checkinoutfeat = $today_display . ' to ' . $tomorrow_display;

                                    // Display hotel card
                                    echo '<div class="card shadow p-2">';
                                    echo '<div class="row g-0">';

                                    // Carousel for hotel images
                                    echo '<div class="col-md-3">';
                                    echo '<div id="carouselExample" class="carousel slide" data-bs-ride="carousel">';
                                    echo '<div class="carousel-inner">';
                                    echo '<form action="hotel-detail" method="post" target="_blank">';
                                    echo '<input type="hidden" name="hotelid" value="' . $hotelId . '">';
                                    $firstImage = true;
                                    foreach ($hotelImages as $index => $image) {
                                        $activeClass = $firstImage ? "active" : "";
                                        echo '<div class="carousel-item ' . $activeClass . '">';
                                        echo '<img src="assets/images/Hotelimages/' . trim($image) . '" class="d-block w-100" alt="Hotel Image ' . ($index + 1) . '">';
                                        echo '</div>';
                                        $firstImage = false;
                                    }
                                    echo '</div>';
                                    echo '<button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">';
                                    echo '<span class="carousel-control-prev-icon" aria-hidden="true"></span>';
                                    echo '<span class="visually-hidden">Previous</span>';
                                    echo '</button>';
                                    echo '<button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">';
                                    echo '<span class="carousel-control-next-icon" aria-hidden="true"></span>';
                                    echo '<span class="visually-hidden">Next</span>';
                                    echo '</button>';
                                    echo '</div>';
                                    echo '</div>';

                                    // Hotel details in card body
                                    echo '<div class="col-md-9">';
                                    echo '<div class="card-body py-md-2 d-flex flex-column h-100">';
                                    echo '<div class="d-flex justify-content-between align-items-center">';

                                    // Retrieve and calculate overall rating
                                    $query = "SELECT AVG(rating) AS overall_rating FROM review_table WHERE hotelId = '$hotelId'";
                                    $rating_result = $conn->query($query);
                                    $overall_rating = 1;

                                    if ($rating_result->num_rows > 0) {
                                        $rating_data = $rating_result->fetch_assoc();
                                        $overall_rating = $rating_data['overall_rating']??1;
                                    }
                                    
                                    echo '<ul class="list-inline mb-2">
           
           <li class="list-inline-item me-1 h6 fw-light mb-0 rating-value"  style="background-color: green; color: white; padding: 5px; border-radius: 5px;">' . number_format($overall_rating, 1) . '/5</li>';
                                    for ($i = 1; $i <= 5; $i++) {
                                        if ($i <= floor($overall_rating)) {
                                         
                                            echo '<li class="list-inline-item me-0 success text-success" id="hotelType"><i class="fa-solid fa-star text-warning"></i></li>';
                                        } elseif ($i == ceil($overall_rating)) {
                                            echo '<li class="list-inline-item me-0"><i class="fa-solid fa-star-half-alt text-warning"></i></li>';
                                        } else {
                                            echo '<li class="list-inline-item me-0"><i class="fa-solid fa-star-alt text-secondary"></i></li>';
                                        }
                                    }
                                    echo '</ul>';

                                    // Heart icon and share button
                                    echo '<ul class="list-inline mb-0">';
                                    echo '<li class="list-inline-item">';

                                    echo '<input type="hidden" name="hotelname" value="' . htmlspecialchars($hotelname) . '">';
                                    echo '<input type="hidden" name="city" value="' . htmlspecialchars($city) . '">';
                                    echo '<input type="hidden" name="state" value="' . htmlspecialchars($state) . '">';
                                    echo '<input type="hidden" name="baseprice" value="' . $baseprice . '">';
                                    echo '<input type="hidden" name="discountedprice" value="' . $discountedprice . '">';
                                    echo '<div id="hotel_' . $hotelId . '">';
                                    echo '  <!-- Hotel content goes here -->';
                                    echo '  <button type="button" class="btn btn-sm btn-round btn-danger mb-0 remove-wishlist" data-hotelid="' . $hotelId . '" onclick="removeHotel(' . $hotelId . ')">';
                                    echo '    <i class="fa-solid fa-fw fa-heart"></i>';
                                    echo '  </button>';
                                    echo '</div>';
                                    echo '</li>';
                                    echo '</ul>';
                                    echo '</div>';

                                    // Hotel title and location
                                    echo '<h5 class="card-title mb-1"><a >' . htmlspecialchars($hotelname) . '</a></h5>';
                                    echo '<small><i class="bi bi-geo-alt me-2"></i>' . htmlspecialchars($city) . ', ' . htmlspecialchars($state) . '</small>';

                                    // Hotel prices and view button
                                    echo '<div class="d-sm-flex justify-content-sm-between align-items-center mt-3 mt-md-auto">';
                                    echo '<div class="d-flex align-items-center">';
                                    echo '<h5 class="fw-bold mb-0 me-1">&#8377;' . $discountedprice . '</h5>';
                                    echo '<span class="mb-0 me-2">/day</span>';
                                    echo '<span class="text-decoration-line-through mb-0">&#8377;' . $baseprice . '</span>';
                                    echo '</div>';
                                    echo '<div class="mt-3 mt-sm-0">';
                                    echo '<button type="submit" formaction="hotel-detail?hotelId=' . $hotelId . '" class="btn btn-sm btn-dark w-100 mb-0">View hotel</button>';
                                    echo '</div>';
                                    echo '</div>';
                                    echo '<input type="hidden" value="' . $checkinoutfeat . '" name="checkinoutlist">';
                                    echo '<input type="hidden" name="adults" id="hiddenAdults" value="' . $adults . '">
            <input type="hidden" name="pricelist" id="hiddenprice" value="' . $price . '">
            <input type="hidden" name="children" id="hiddenChildren"
                   value="' . $children . '">
            <input type="hidden" name="rooms" id="hiddenRooms" value="' . $rooms . '">';
                                    echo '</form>';
                                    echo '</div>';
                                    echo '</div>';
                                    echo '</div>';
                                    echo '</div>';
                                } else {
                                    // Handle case where hotelId is not set
                                    echo "Hotel ID not found for this row.";
                                }
                            }
                        } else {
                            // No hotels found for the user
                            echo "No hotels found in wishlist for this user.";
                        }

                        // Close the statement and database connection
                        $stmt->close();
                        $conn->close();


                        ?>
                        <script>
                            function removeHotel(hotelId) {
                                // Send AJAX request to remove the hotel from the wishlist
                                var xhr = new XMLHttpRequest();
                                xhr.open("POST", "remove_from_wishlist", true);
                                xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
                                xhr.onreadystatechange = function () {
                                    if (xhr.readyState === 4 && xhr.status === 200) {
                                        // Remove the hotel entry from the UI
                                        var hotelEntry = document.getElementById('hotel_' + hotelId);
                                        if (hotelEntry) {
                                            showToast("Hotel removed from wishlist successfully", "success");
                                            setTimeout(() => {
                                                window.location.reload();
                                            }, 1000);
                                        }
                                    }
                                };
                                xhr.send("hotelId=" + hotelId);
                            }
                        </script>







                        <!-- Wishlist item END -->

                    </div>
                    <!-- Card body END -->
                </div>
                <!-- Wishlist END -->

            </div>
            <!-- Main content END -->
        </div>
    </div>
</section>
<!-- =======================
Content END -->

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
<script src="assets/vendor/aos/aos.js"></script>
<script src="assets/vendor/flatpickr/js/flatpickr.min.js"></script>
<script src="assets/vendor/choices/js/choices.min.js"></script>

<!-- ThemeFunctions -->
<script src="assets/js/functions.js"></script>
<div id="toastContainer" class="toast-container position-fixed top-0 start-50 translate-middle-x p-3" style="z-index: 9999;"></div>

<script>
    function showToast(message, type = 'success') {
        console.log("showToast called:", message, type);
        const toastContainer = document.getElementById('toastContainer');
        if (!toastContainer) {
            console.error("toastContainer not found!");
            return;
        }
        
        const toastId = 'toast-' + Date.now();
        const toastHTML = `
            <div id="${toastId}" class="toast align-items-center bg-${type} text-white border-0 mb-2" role="alert" aria-live="assertive" aria-atomic="true">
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
        
        try {
            const toast = new bootstrap.Toast(toastElement, {
                autohide: true,
                delay: 5000
            });
            toast.show();
        } catch (e) {
            console.error("Bootstrap toast error:", e);
        }

        toastElement.addEventListener('hidden.bs.toast', () => {
            toastElement.remove();
        });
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

</body>

</html>