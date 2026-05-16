<?php
session_start();
include('db.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['usemail']) && isset($_POST['password'])) {
        $usermail = mysqli_real_escape_string($conn, $_POST['usemail']);
        $userpass = mysqli_real_escape_string($conn, $_POST['password']);

        $select = mysqli_query($conn, "SELECT * FROM register WHERE email = '$usermail'");
        if (!$select) {
            $response = ['success' => false, 'message' => "Query failed: " . mysqli_error($conn)];
            echo json_encode($response);
            exit();
        }

        $row = mysqli_fetch_array($select);

        if ($row) {
            if (password_verify($userpass, $row['password'])) {
                $_SESSION["email"] = $row['email'];
                $_SESSION["user_id"] = $row['userid'];

                // Fetch additional user data
                $image = $row['image'];
                $fname = $row['firstname'];
                $email = $row['email'];
                $_SESSION["useremail"] = $email;
                $displayName = $fname ? $fname : substr($email, 0, 5);
                $file_path = "assets/user/" . $image;

                // Check if it's an AJAX request
                if (isset($_POST['ajax']) && $_POST['ajax'] == 'true') {
                    $response = ['success' => true];
                    echo json_encode($response);
                    exit();
                } else {
                    header("Location: index");
                    exit();
                }
            } else {
                $response = ['success' => false, 'message' => "Invalid email or password"];
                if (isset($_POST['ajax']) && $_POST['ajax'] == 'true') {
                    echo json_encode($response);
                    exit();
                } else {
                    echo '<script type="text/javascript">';
                    echo 'alert("Invalid email or password");';
                    echo '</script>';
                }
            }
        } else {
            $response = ['success' => false, 'message' => "Invalid email or password"];
            if (isset($_POST['ajax']) && $_POST['ajax'] == 'true') {
                echo json_encode($response);
                exit();
            } else {
                echo '<script type="text/javascript">';
                echo 'alert("Invalid email or password");';
                echo '</script>';
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Hotel Room Detailes | BookYourTrips</title>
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
   .room-scroll {
    max-height: 180px;
    overflow-y: auto;
    scrollbar-width: thin;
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
    .arrow-xs .tns-controls [data-controls] {
        display: none
    }

    .formDiv {
        object-fit: cover;
        object-position: center;
        width: 245px;
        margin: auto;

    }

    .scrollImage {
        height: 450px;
        width: 600px;
    }

    /* .modal {
			display: flex;
			align-items: center;
			justify-content: center;
			position: fixed;
			top: 0;
			left: 0;
			width: 100%;
			height: 100%;

			z-index: 1050;

		} */

    .modal-dialog {
        max-width: 700px;

    }

    .modal-content {
        background-color: #fff;
        border-radius: 10px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.3);

    }

    .modal-header {
        background-color: #f8f9fa;
        border-bottom: 1px solid #dee2e6;
        border-top-left-radius: 10px;
        border-top-right-radius: 10px;
        padding: 0px;
        border-radius: 10px;
    }

    /* .card {
			border-radius: 10px;
			overflow: hidden;
			width: 580px;
		} */

    .form-control {
        border-radius: 5px;
        border: 1px solid #ced4da;
        padding: 0.375rem 0.75rem;
    }

    .loginBtn {
        border-radius: 5px;
        padding: 0.375rem 0.75rem;
        font-size: 1rem;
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

                <!-- Notification dropdown START -->

                <!-- Profile and Notification START -->
                <ul class="nav flex-row align-items-center list-unstyled ms-xl-auto">


                    <!-- Notification dropdown START -->
                    


                    <!-- Notification dropdown END -->

                    <!-- Profile dropdown START -->
                    <?php
                    if (isset($_SESSION['user_id'])) {
                        // Fetch user data from the database
                        $userId = $_SESSION['user_id'];
                        $query = "SELECT * FROM register WHERE userid = '$userId'";
                        $result = mysqli_query($conn, $query);

                        if ($result && mysqli_num_rows($result) > 0) {
                            $row = mysqli_fetch_assoc($result);
                            $image = $row['image'];
                            $fname = $row['firstname'];
                            $email = $row['email'];
                            $_SESSION["useremail"] = $email;
                            $displayName = $fname ? $fname : substr($email, 0, 5);
                            $file_path = "assets/user/" . $image;

                            echo '
        <li class="nav-item ms-3 dropdown">
            <!-- Avatar -->
            <a class="avatar avatar-sm p-0" href="#" id="profileDropdown" role="button" data-bs-auto-close="outside" data-bs-display="static" data-bs-toggle="dropdown" aria-expanded="false">
                ' . (!empty($image) ? '<img class="avatar-img rounded-circle shadow" src="assets/images/user/' . $image . '" alt="avatar">' : '<img class="avatar-img rounded-circle shadow" src="assets/images/user/Profile.png" alt="Profile">') . '
            </a>

            <ul class="dropdown-menu dropdown-animation dropdown-menu-end shadow pt-3" aria-labelledby="profileDropdown">
                <!-- Profile info -->
                <li class="px-3 mb-3">
                    <div class="d-flex align-items-center">
                        <!-- Avatar -->
                        <div class="avatar me-3">
                            ' . (!empty($image) ? '<img class="avatar-img rounded-circle shadow" src="assets/images/user/' . $image . '" alt="avatar">' : '<img class="avatar-img rounded-circle shadow" src="assets/images/user/Profile.png" alt="avatar">') . '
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
                            </svg>
                        </button>
                        <button type="button" class="btn btn-link nav-link text-primary-hover mb-0 p-0" data-bs-theme-value="dark" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Dark">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-moon-stars fa-fw mode-switch" viewBox="0 0 16 16">
                                <path d="M6 .278a.768.768 0 0 1 .08.858 7.208 7.208 0 0 0-.878 3.46c0 4.021 3.278 7.277 7.318 7.277.527 0 1.04-.055 1.533-.16a.787.787 0 0 1 .81.316.733.733 0 0 1-.031.893A8.349 8.349 0 0 1 8.344 16C3.734 16 0 12.286 0 7.71 0 4.266 2.114 1.312 5.124.06A.752.752 0 0 1 6 .278zM4.858 1.311A7.269 7.269 0 0 0 1.025 7.71c0 4.02 3.279 7.276 7.319 7.276a7.316 7.316 0 0 0 5.205-2.162c-.337.042-.68.063-1.029.063-4.61 0-8.343-3.714-8.343-8.29 0-1.167.242-2.278.681-3.286z"/>
                                <path d="M10.794 3.148a.217.217 0 0 1 .412 0l.387 1.162c.173.518.579.924 1.097 1.097l1.162.387a.217.217 0 0 1 0 .412l-1.162.387a1.734 1.734 0 0 0-1.097 1.097l-.387 1.162a.217.217 0 0 1-.412 0l-.387-1.162A1.734 1.734 0 0 0 9.31 6.593l-1.162-.387a.217.217 0 0 1 0-.412l1.162-.387a1.734 1.734 0 0 0 1.097-1.097l.387-1.162zM13.863.099a.145.145 0 0 1 .274 0l.258.774c.115.346.386.617.732.732l.774.258a.145.145 0 0 1 0 .274l-.774.258a1.156 1.156 0 0 0-.732.732l-.258.774a.145.145 0 0 1-.274 0l-.258-.774a1.156 1.156 0 0 0-.732-.732l-.774-.258a.145.145 0 0 1 0-.274l.774-.258c.346-.115.617-.386.732-.732L13.863.1z"/>
                            </svg>
                        </button>
                        <button type="button" class="btn btn-link nav-link text-primary-hover mb-0 p-0 active" data-bs-theme-value="auto" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Auto">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-circle-half fa-fw mode-switch" viewBox="0 0 16 16">
                                <path d="M8 15A7 7 0 1 0 8 1v14zm0 1A8 8 0 1 1 8 0a8 8 0 0 1 0 16z"/>
                            </svg>
                        </button>
                    </div>
                </li>
                <!-- Dark mode options END-->
            </ul>
        </li>';
                        }
                    } else {
                        echo '
    <!-- Booking form dropdown START -->
    <div class="nav-item dropdown form-control-bg-light">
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
                                    </div>
                                </a>
                            </div>
                            <div class="options">
                                <a class="" href="sign-in">                                                
                                    <div class="bg-body d-flex rounded-0 p-0t">
                                        <h3 class="micon"><i class="fa-solid fa-suitcase"></i></h3>
                                        <div class="ms-0">
                                            <h1 class="heading">Corporate Travel</h1>
                                            <p class="mb-0 para">Login & corporate account</p>
                                        </div>
                                    </div>
                                </a>
                            </div>
                            <div class="options">
                                <a class="" href="agentssignin">                                                
                                    <div class="bg-body d-flex rounded-0 p-0t">
                                        <h3 class="micon"><i class="fa-solid fa-headset"></i></h3>
                                        <div class="ms-0">
                                            <h1 class="heading">Agent Login</h1>
                                            <p class="mb-0 para">Login your hotel-agent account</p>
                                        </div>
                                    </div>
                                </a>
                            </div>
                            <div class="options">
                                <a class="" href="sign-up">                                                
                                    <div class="bg-body d-flex rounded-0 p-0t">
                                        <h3 class="micon"><i class="fa-solid fa-ticket"></i></h3>
                                        <div class="ms-0 ">
                                            <h1 class="heading">My Booking</h1>
                                            <p class="mb-0 para">Manage your booking here</p>
                                        </div>
                                    </div>
                                </a>
                            </div>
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

    // Get values from POST or GET
    $checkinoutlist = isset($_REQUEST['checkinoutlist']) ? $_REQUEST['checkinoutlist'] : "";
    $hotelId = isset($_REQUEST["hotelId"]) ? $_REQUEST["hotelId"] : "";
    $childrenlist = isset($_REQUEST["children"]) ? $_REQUEST["children"] : "0";
    $roomslist = isset($_REQUEST["rooms"]) ? $_REQUEST["rooms"] : "1";
    $adults = isset($_REQUEST["adults"]) ? $_REQUEST["adults"] : "1";
    $selectedRoomsStr = isset($_REQUEST["selectedRooms"]) ? $_REQUEST["selectedRooms"] : "";
    $hotelDetailId = isset($_REQUEST["hotelDetailId"]) ? $_REQUEST["hotelDetailId"] : "";
    
    $checkInDate = "";
    $checkOutDate = "";
    $nights = 1;
    $lengthOfStay = "1 Night";
    $total = 0;
    $totalamnt = 0;
    $tax = 0;
    $roomdiscprice = 0;
    $price = 0;
    $roomdisc = 0;
    $roomname = "";
    $roomPopularType = "";
    $floorno = "";
    $roomno = "";
    $city = "";
    $state = "";
    $country = "";
    $agentid = "";

    if ($checkinoutlist != "") {
        if (strpos($checkinoutlist, ' to ') !== false) {
            $dateRange = explode(' to ', $checkinoutlist);
        } else {
            $dateRange = explode('to', $checkinoutlist);
        }

        if (count($dateRange) == 2) {
            $checkInDate = date('d M Y', strtotime(trim($dateRange[0])));
            $checkOutDate = date('d M Y', strtotime(trim($dateRange[1])));
            $checkInTimestamp = strtotime(trim($dateRange[0]));
            $checkOutTimestamp = strtotime(trim($dateRange[1]));

            $difference = $checkOutTimestamp - $checkInTimestamp;
            $nights = max(1, ceil($difference / (60 * 60 * 24)));
            $lengthOfStay = $nights . ' Night' . ($nights > 1 ? 's' : '');
        }
    }

    // Process multiple room types
    $selectedRoomsDetail = [];
    $totalBasePricePerNight = 0;
    $totalTaxPerNight = 0;
    $totalDiscountPerNight = 0;

    include 'db.php';
    if ($selectedRoomsStr != "") {
        $pairs = explode(',', $selectedRoomsStr);
        foreach ($pairs as $pair) {
            $parts = explode(':', $pair);
            if (count($parts) == 2) {
                $rid = $conn->real_escape_string($parts[0]);
                $rcount = (int)$parts[1];
                $res = $conn->query("SELECT * FROM hoteldetails WHERE hotelDetailId = '$rid'");
                if ($res && $row = $res->fetch_assoc()) {
                    $itemPrice = $row['price'];
                    $subtotal = $itemPrice * $rcount;
                    
                    $itemTax = ($itemPrice * $row['tax'] / 100) * $rcount;
                    $itemDisc = ($itemPrice * $row['discount'] / 100) * $rcount;

                    $selectedRoomsDetail[] = [
                        'id' => $rid,
                        'name' => $row['roomname'],
                        'price' => $itemPrice,
                        'count' => $rcount,
                        'subtotal' => $subtotal,
                        'tax_rate' => $row['tax'],
                        'disc_rate' => $row['discount'],
                        'tax_amount' => $itemTax,
                        'disc_amount' => $itemDisc
                    ];
                    $totalBasePricePerNight += $subtotal;
                    $totalTaxPerNight += $itemTax;
                    $totalDiscountPerNight += $itemDisc;
                }
            }
        }
    } elseif ($hotelDetailId != "") {
        // Fallback for single room type
        $rid = $conn->real_escape_string($hotelDetailId);
        $res = $conn->query("SELECT * FROM hoteldetails WHERE hotelDetailId = '$rid'");
        if ($res && $row = $res->fetch_assoc()) {
            $itemPrice = $row['price'];
            $totalBasePricePerNight = $itemPrice * $roomslist;
            $totalTaxPerNight = ($itemPrice * $row['tax'] / 100) * $roomslist;
            $totalDiscountPerNight = ($itemPrice * $row['discount'] / 100) * $roomslist;
            
            $selectedRoomsDetail[] = [
                'id' => $rid,
                'name' => $row['roomname'],
                'price' => $itemPrice,
                'count' => $roomslist,
                'subtotal' => $totalBasePricePerNight,
                'tax_rate' => $row['tax'],
                'disc_rate' => $row['discount'],
                'tax_amount' => $totalTaxPerNight,
                'disc_amount' => $totalDiscountPerNight
            ];
        }
    }

    // Adjust for guests surcharges (using simple logic from original)
    $guestSurcharge = 0;
    if ($adults > 3) {
        $guestSurcharge += 100 * ($adults - 3);
    }
    if ($childrenlist > 4) {
        $guestSurcharge += 50 * ($childrenlist - 4);
    }
    
    $price = $totalBasePricePerNight + $guestSurcharge; // Combined price per night
    $tax = ceil($totalTaxPerNight * $nights);
    $roomdiscprice = ceil($totalDiscountPerNight * $nights);
    $total = ceil($price * $nights);
    $totalamnt = $total + $tax - $roomdiscprice;
    $roomdisc = ($totalBasePricePerNight > 0) ? round(($totalDiscountPerNight / $totalBasePricePerNight) * 100) : 0;
    ?>
    <!-- =======================
Main Banner START -->
    <section class="pt-4">
        <div class="container">

            <!-- Title -->
            <div class="row">
                <?php
                // Include database connection file
                include 'db.php';

                // Check if hotelDetailId is set in the URL parameters
                if (isset($_GET['hotelDetailId'])) {
                    // Sanitize the input to prevent SQL injection
                    $hotelDetailId = $conn->real_escape_string($_GET['hotelDetailId']);

                    // Query to fetch hotel details based on hotelDetailId
                    $sql = "SELECT * FROM hoteldetails WHERE hotelDetailId = '$hotelDetailId'";
                    $result = $conn->query($sql);

                    // Check if there are any rows returned
                    if ($result->num_rows > 0) {
                        // Output data of each row
                        while ($row = $result->fetch_assoc()) {
                            // Retrieve relevant data
                            $roomName = $row['roomname'];
                            $hotelId = $row['hotelId'];
                            $roomno = $row['roomno'];
                            $roomname=$row['roomname'];
                            $roomPopularType=$row['roomPopularType'];
                            $floorno = $row['floor'];
                            // Query to fetch location from hotelnew table based on hotelId
                            $location_sql = "SELECT * FROM hotelnew WHERE hotelId = '$hotelId'";
                            $location_result = $conn->query($location_sql);

                            // Check if there are any rows returned
                            if ($location_result->num_rows > 0) {
                                // Output the location
                                while ($location_row = $location_result->fetch_assoc()) {
                                    $city = $location_row['city'];
                                    $state = $location_row['state'];
                                    $country = $location_row['country'];
                                    echo '<div class="col-12 mb-4">';
                                    echo '<h1 class="fs-3">' . $roomName . '</h1>';
                                    echo '<p class="fw-bold mb-0"><i class="bi bi-geo-alt me-2"></i>' . $city . '<span class="ms-2">' . $state . '</span><span class="ms-2">' . $country . '</span></p>';
                                    echo '</div>';

                                }
                            } else {
                                // If no location is found in the hotelnew table, display a message
                                echo "Location not found for the provided hotelId.";
                            }

                        }
                    } else {
                        // If no rows are returned for the hoteldetails table, display a message
                        echo "No hotel details found for the provided hotelDetailId.";
                    }
                } else {
                    // If hotelDetailId is not provided in the URL parameters, display a message
                    echo "No hotelDetailId provided in the URL parameters.";
                }

                // Close the database connection
                $conn->close();
                ?>
            </div>


            <!-- Slider START -->
            <?php
            include 'db.php';
            if (isset($_GET['hotelDetailId'])) {
                // Sanitize the input to prevent SQL injection
                $hotelDetailId = $conn->real_escape_string($_GET['hotelDetailId']);

                // Query to fetch hotel details based on hotelDetailId
                $sql = "SELECT * FROM hoteldetails WHERE hotelDetailId = '$hotelDetailId'";
                $result = $conn->query($sql);
                if ($result->num_rows > 0) {
                    $row = $result->fetch_assoc();
                    $roomdisc_val = $row["discount"];
                    $imageUrls = array_filter(array_map('trim', explode(",", $row["img"])));
                    if (empty($imageUrls)) {
                        $imageUrls[] = 'default.jpg';
                    }
                    // The $price is now pre-calculated at the top of the file
                    echo '<div class="tiny-slider arrow-round arrow-blur">
                <div class="tiny-slider-inner" data-autoplay="true" data-arrow="true" data-edge="0" data-dots="false" data-items="2" data-items-sm="1">';
                    // Loop through image URLs and generate slider items
                    foreach ($imageUrls as $imageUrl) {
                        echo '<div>
                    <a class="w-100 h-100" data-glightbox data-gallery="gallery" href="assets/images/Hotelimages/' . $imageUrl . '">
                        <div class="card card-element-hover card-overlay-hover overflow-hidden">
                            <!-- Image -->
                            <img style="width:580px; height: 370px;" src="assets/images/Hotelimages/' . $imageUrl . '" class="rounded-3" alt="Room Image">
                            <!-- Full screen button -->
                            <div class="hover-element w-100 h-100">
                                <i class="bi bi-fullscreen fs-6 text-white position-absolute top-50 start-50 translate-middle bg-dark rounded-1 p-2 lh-1"></i>
                            </div>
                        </div>
                    </a>
                </div>';
                    }
                    echo '</div>
            </div>';
                } else {
                    echo "0 results";
                }
            } else {
                // If hotelDetailId is not provided in the URL parameters, display a message
                echo "No hotelDetailId provided in the URL parameters.";
            }

            // Close the database connection
            $conn->close();
            ?>

            <!-- Slider START -->
        </div>
    </section>
    <!-- =======================
Main Banner END -->

    <!-- =======================
Room detail START -->
    <section class="pt-0">
        <div class="container">
            <div class="row">

                <!-- Detail START -->
                <div class="col-xl-7">
                    <div class="card bg-transparent p-0">
                        <!-- Card body START -->
                        <div class="card-body p-0 pt-3">
                            <div class="vstack gap-5">
                                <!-- Card header -->
                                <!-- Card body START -->
                                <?php
                                // Include database connection file
                                include 'db.php';

                                // Check if hotelDetailId is set in the URL parameters
                                if (isset($_GET['hotelDetailId'])) {
                                    // Sanitize the input to prevent SQL injection
                                    $hotelDetailId = $conn->real_escape_string($_GET['hotelDetailId']);

                                    // Query to fetch amenities and room description from hoteldetails table based on hotelDetailId
                                    $sql = "SELECT * FROM hoteldetails WHERE hotelDetailId = '$hotelDetailId'";
                                    $result = $conn->query($sql);

                                    // Check if there are any rows returned
                                    if ($result->num_rows > 0) {
                                        // Output data of each row
                                        while ($row = $result->fetch_assoc()) {
                                            // Retrieve relevant data

                                            // The $price is now pre-calculated at the top of the file
                                            $roomDescription = $row['roomdiscription'];
                                            $amenities = $row['amenities'];
                                            $agentid = $row['agentid'];
                                            $hotelDetailId = $row['hotelDetailId'];
                                            $services = $row['Services'];
                                            $roomdiscprice_curr = ceil(($row['discount'] * $price / 100) * $nights);

                                            $tax_curr = ceil(($price * $row['tax'] / 100) * $nights);

                                            // Output the card body and content
                                            echo '<div class="card-body">';
                                            echo '<p>' . $roomDescription . '</p>';
                                            echo '<div class="row">';
                                            echo '<h5 class="mb-0">Amenities</h5>';

                                            // Convert comma-separated amenities to an array
                                            $amenitiesArray = explode(',', $amenities);

                                            // Iterate over amenities and output them
                                            foreach ($amenitiesArray as $amenity) {
                                                echo '<div class="col-md-6">';
                                                echo '<ul class="list-group list-group-borderless mt-2 mb-0">';
                                                echo '<li class="list-group-item d-flex mb-0">';
                                                echo '<i class="fa-solid fa-check-circle text-success me-2"></i><span class="h6 fw-light mb-0">' . $amenity . '</span>';
                                                echo '</li>';
                                                echo '</ul>';
                                                echo '</div>';
                                            }

                                            echo '</div>'; // Row END


                                            echo '<div class="row">';
                                            echo '<h5 class="mb-0 mt-3">Services</h5>';

                                            // Convert comma-separated amenities to an array
                                            $amenitiesArray = explode(',', $services);

                                            // Iterate over amenities and output them
                                            foreach ($amenitiesArray as $services) {
                                                echo '<div class="col-md-6">';
                                                echo '<ul class="list-group list-group-borderless mt-2 mb-0">';
                                                echo '<li class="list-group-item d-flex mb-0">';
                                                echo '<i class="fa-solid fa-check-circle text-success me-2"></i><span class="h6 fw-light mb-0">' . $services . '</span>';
                                                echo '</li>';
                                                echo '</ul>';
                                                echo '</div>';
                                            }

                                            echo '</div>'; // Row END
                                            echo '</div>'; // Card-body END
                                        }
                                    } else {
                                        // If no rows are returned for the hoteldetails table, display a message
                                        echo "No hotel details found for the provided hotelDetailId.";
                                    }
                                } else {
                                    // If hotelDetailId is not provided in the URL parameters, display a message
                                    echo "No hotelDetailId provided in the URL parameters.";
                                }

                                // Close the database connection
                                $conn->close();
                                ?>


                                <!-- Card body END -->
                            </div>
                        </div>
                        <!-- Card body END -->
                    </div>
                </div>
                <!-- Detail END -->

                <!-- Right side content START -->
                <aside class="col-xl-5 d-xl-block">
                    <div class="card bg-transparent border">
                        <!-- Card header START -->
                        <div class="card-header bg-transparent border-bottom">
                            <!-- Title -->
                            <h4 class="card-title mb-0">Price Summary</h4>
                        </div>
                        <!-- Card header END -->

                        <!-- Card body START -->
                        <form action="hotel-booking" method="post">
                            <div class="card-body">

                                <div class="row g-4 mb-3">
                                    <!-- Item -->
                                    <div class="col-md-6">
                                        <div class="bg-light py-3 px-4 rounded-3">
                                            <h6 class="fw-light small mb-1">Check-in</h6>
                                            <h6 class="mb-0"><?php echo $checkInDate ?></h6>
                                        </div>
                                    </div>

                                    <!-- Item -->
                                    <div class="col-md-6">
                                        <div class="bg-light py-3 px-4 rounded-3">
                                            <h6 class="fw-light small mb-1">Check out</h6>
                                            <h6 class="mb-0"><?php echo $checkOutDate ?></h6>
                                        </div>
                                    </div>
                                </div>

                                <!-- List -->
                                 <div class="room-scroll">
                                <ul class="list-group list-group-borderless mb-3">
                                    <?php foreach ($selectedRoomsDetail as $room): ?>
                                    <li class="list-group-item px-2 border-bottom pb-2 mb-2">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <span class="h6 fw-light mb-0"><?php echo $room['name']; ?> (<?php echo $room['count']; ?>)</span>
                                            <span class="h6 fw-light mb-0">₹<?php echo $room['subtotal']; ?></span>
                                        </div>
                                        <div class="d-flex justify-content-between align-items-center">
                                            <small class="text-success"><?php echo $room['disc_rate']; ?>% Discount</small>
                                            <small class="text-success">-₹<?php echo $room['disc_amount']; ?></small>
                                        </div>
                                        <div class="d-flex justify-content-between align-items-center">
                                            <small class="text-muted"><?php echo $room['tax_rate']; ?>% Tax applied</small>
                                            <small class="text-muted">₹<?php echo $room['tax_amount']; ?></small>
                                        </div>
                                    </li>

                                    <?php endforeach; ?>
                                    </div>

                                    <?php if ($guestSurcharge > 0): ?>
                                    <li class="list-group-item px-2 d-flex justify-content-between">
                                        <span class="h6 fw-light mb-0">Extra Guest Surcharge</span>
                                        <span class="h6 fw-light mb-0">₹<?php echo $guestSurcharge; ?></span>
                                    </li>
                                    <?php endif; ?>

                                    <li class="list-group-item px-2 d-flex justify-content-between border-top mt-2 pt-2">
                                        <span class="h6 fw-light mb-0">Price per night</span>
                                        <span class="h6 fw-light mb-0">₹<?php echo $price; ?></span>
                                    </li>

                                    <li class="list-group-item px-2 d-flex justify-content-between">
                                        <span class="h6 fw-light mb-0">Duration</span>
                                        <span class="h6 fw-light mb-0"><?php echo $lengthOfStay; ?></span>
                                    </li>

                                    <li class="list-group-item px-2 d-flex justify-content-between">
                                        <span class="h6 fw-light mb-0"><?php echo (count($selectedRoomsDetail) > 1) ? "Combined" : $roomdisc . "%" ?> campaign discount</span>
                                        <span class="h6 fw-light mb-0">-₹<?php echo $roomdiscprice ?></span>
                                    </li>
                                    <li class="list-group-item px-2 d-flex justify-content-between">
                                        <span class="h6 fw-light mb-0">Taxes & Fees</span>
                                        <span class="h6 fw-light mb-0">₹<?php echo $tax ?></span>
                                    </li>
                                    <li class="list-group-item bg-light d-flex justify-content-between rounded-2 px-2 mt-2">
                                        <span class="h5 fw-normal mb-0 ps-1">Total Payment</span>
                                        <span class="h5 fw-normal mb-0">₹<?php echo $totalamnt; ?></span>
                                    </li>
                                </ul>

                                <!-- Button -->
                                <div class="d-grid gap-2">
                                    <?php
                                    // Check if the hotelDetailId is set
                                    if (isset($hotelDetailId)) {
                                        if (!isset($_SESSION['user_id'])) {
                                            // User is not logged in
                                            echo '<button type="button" class="btn btn-dark mb-0" data-bs-toggle="modal" data-bs-target="#signinModal">Login to Proceed Booking</button>';
                                        } else {
                                            // User is logged in
                                            echo '<button type="submit" formaction="hotel-booking?hotelDetailId=' . $hotelDetailId . '" class="btn btn-dark mb-0"> Book Now</button>';
                                        }
                                    } else {
                                        // Handle case where $hotelDetailId is not set
                                        echo 'Error: Hotel ID not provided.';
                                    }
                                    ?>
                                </div>
                            </div>
                            <?php
                            echo '<input type="hidden" value="' . $checkInDate . '" name="checkinlist">';
                            echo '<input type="hidden" name="checkinoutlist"  value="' . $checkOutDate . '">
    <input type="hidden" name="adults" id="hiddenadults" value="' . $adults . '">
                                                    <input type="hidden" name="children" id="hiddenChildren" value="' . $childrenlist . '">
                                                    <input type="hidden" name="total" id="hiddenTotal" value="' . $total . '">
                                                    <input type="hidden" name="rooms" id="hiddenRooms" value="' . $roomslist . '">
                                                    <input type="hidden" name="nights" id="hiddennights" value="' . $nights . '">
                                                    <input type="hidden" name="lengthOfStay" id="lengthOfStay" value="' . $lengthOfStay . '">
                                                    <input type="hidden" name="totalamnt" id="totalamnt" value="' . $totalamnt . '">
                                                    <input type="hidden" name="tax" id="tax" value="' . $tax . '">
                                                    <input type="hidden" name="price" id="price" value="' . $price . '">
                                                    <input type="hidden" name="hotelId" id="hotelId" value="' . $hotelId . '">
                                                    <input type="hidden" name="roomdiscprice" id="roomdiscprice" value="' . $roomdiscprice . '">
                                                     <input type="hidden" name="roomname" id="roomname" value="'.$roomname.'">
                                                    <input type="hidden" name="roomPopularType" id="roomPopularType" value="'.$roomPopularType.'">
                                                    <input type="hidden" name="floorno" id="floorno" value="' . $floorno . '">
                                                    <input type="hidden" name="roomno" id="roomno" value="' . $roomno . '">
                                                    <input type="hidden" name="city" id="city" value="' . $city . '">
                                                    <input type="hidden" name="agentid" id="agentid" value="' . $agentid . '">
                                                    <input type="hidden" name="selectedRooms" value="' . $selectedRoomsStr . '">
                                                    <input type="hidden"  name="hotelDetailId" id="hotelDetailId" value="' . $hotelDetailId . '">';


                            ?>
                        </form>

                        <!-- Modal HTML -->
                       <!-- Include the modal and login form -->
<div class="modal fade" id="signinModal" tabindex="-1" role="dialog" aria-labelledby="loginmodal" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered login-pop-form" role="document">
        <div class="modal-content" id="loginmodal">
            <div class="modal-header">
                <div class="dropdown">
                    <div class="card-body pt-0 p-0">
                        <div class="vstack gap-0">
                            <div class="card shadow p-0 flexDiv">
                                <div class="row g-0">
                                    <div class="col-md-6 position-relative">
                                        <div class="tiny-slider arrow-round arrow-xs arrow-dark overflow-hidden rounded-2">
                                            <div class="tiny-slider-inner" data-autoplay="true" data-arrow="true" data-dots="false" data-items="1">
                                                <div><img class="scrollImage" src="assets/images/LandingModal/14.jpg" alt="Card image"></div>
                                                <div><img class="scrollImage" src="assets/images/LandingModal/05.jpg" alt="Card image"></div>
                                                <div><img class="scrollImage" src="assets/images/LandingModal/01.jpg" alt="Card image"></div>
                                                <div><img class="scrollImage" src="assets/images/LandingModal/09.jpg" alt="Card image"></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 order-1 formDiv">
                                        <div class="p-0 p-sm-1">
                                            <a>
                                                <img class="h-0px mb-0" src="assets/images/image_bookyourtrips_logo.png" alt="logo">
                                            </a>
                                            <form id="loginForm" class="mt-4 text-start">
                                                <div class="mb-3">
                                                    <label class="form-label">Enter email id</label>
                                                    <input type="email" id="usemail" name="usemail" placeholder="example@gmail.com" class="form-control">
                                                    <span class="inValidUser"></span>
                                                </div>
                                                <div class="mb-3 position-relative">
                                                    <label class="form-label">Enter password</label>
                                                    <input class="form-control fakepassword" id="password" name="password" placeholder="Password" type="password">
                                                    <span class="position-absolute top-50 end-0 translate-middle-y p-0 mt-3">
                                                        <i class="fakepasswordicon fas fa-eye-slash cursor-pointer p-2"></i>
                                                    </span>
                                                </div>
                                                <div id="loginError" style="color: red;"></div>
                                                <div><button type="submit" class="btn btn-primary w-100 mb-0">Login</button></div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Room item END -->
                        </div>
                    </div>
                    <!-- Card body END -->
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById("loginForm").addEventListener("submit", function (event) {
    event.preventDefault();
    var usemail = document.getElementById("usemail").value;
    var password = document.getElementById("password").value;

    var xhr = new XMLHttpRequest();
    xhr.open("POST", "hotel-room-detail", true);
    xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");

    xhr.onreadystatechange = function () {
        if (xhr.readyState == 4 && xhr.status == 200) {
            var response = JSON.parse(xhr.responseText);
            if (response.success) {
                window.location.reload();
            } else {
                document.getElementById("loginError").innerText = response.message;
            }
        }
    };
    xhr.send("ajax=true&usemail=" + encodeURIComponent(usemail) + "&password=" + encodeURIComponent(password));
});
</script>




                        <!-- jQuery Script to trigger modal after 5 minutes -->
                        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
                        <script>
                            $(document).ready(function() {
                                setInterval(function() {
                                    $('#modalLink').trigger('click');
                                }, 300000); // 5 minutes in milliseconds
                            });
                        </script>


                        <!-- Hidden button to trigger modal -->
                        <?php
                        if (!isset($_SESSION['user_id'])) {
                            echo '<button type="button" class="nav-link" data-bs-toggle="modal" data-bs-target="#signinModal" id="modalLink" style="display:none">ModalPopup</button>';
                        }
                        ?>

                        <!-- Card body END -->
                    </div>
                </aside>
                <!-- Right side content END -->
            </div>
        </div>
    </section>
    <!-- =======================
Room detail END -->
               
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
<script src="assets/vendor/flatpickr/js/flatpickr.min.js"></script>
<script src="assets/vendor/choices/js/choices.min.js"></script>
<script src="assets/vendor/tiny-slider/tiny-slider.js"></script>
<script src="assets/vendor/sticky-js/sticky.min.js"></script>

<!-- ThemeFunctions -->
<script src="assets/js/functions.js"></script>

</body>


</html>
