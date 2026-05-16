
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
    <title>BookYourTrips | Experience Luxury on a Budget | Unique Stay Options & Opulent Amenities</title>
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
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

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
    <!-- Include Flatpickr library -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>


    <!-- Theme CSS -->
    <link rel="stylesheet" type="text/css" href="assets/css/style.css">

</head>
<style>

    .col-lg-6 p{
    text-align: justify;
}
    .featimg{
        height:250px;
        width:350px;
        border-radius:9px;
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
    .accordion-body{
text-align: justify;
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
            <ul class="nav flex-row align-items-center list-unstyled ms-xl-auto">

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

    <!-- =======================
Main Banner START -->
    <section class="pt-3 pt-lg-5">
        <div class="container">
            <!-- Content and Image START -->
            <div class="row g-4 g-lg-5">
                <!-- Content -->
                <div class="col-lg-6 position-relative mb-4 mb-md-0">
                    <!-- Title -->
                    <h1 class="mb-4 mt-md-5 display-5">Find the top
                        <span class="position-relative z-index-9">Hotels nearby.
                            <!-- SVG START -->
                                <span class="position-absolute top-50 start-50 translate-middle z-index-n1 d-none d-md-block mt-4">
                                    <svg width="390.5px" height="21.5px" viewBox="0 0 445.5 21.5">
                                        <path class="fill-primary opacity-7"
                                              d="M409.9,2.6c-9.7-0.6-19.5-1-29.2-1.5c-3.2-0.2-6.4-0.2-9.7-0.3c-7-0.2-14-0.4-20.9-0.5 c-3.9-0.1-7.8-0.2-11.7-0.3c-1.1,0-2.3,0-3.4,0c-2.5,0-5.1,0-7.6,0c-11.5,0-23,0-34.5,0c-2.7,0-5.5,0.1-8.2,0.1 c-6.8,0.1-13.6,0.2-20.3,0.3c-7.7,0.1-15.3,0.1-23,0.3c-12.4,0.3-24.8,0.6-37.1,0.9c-7.2,0.2-14.3,0.3-21.5,0.6 c-12.3,0.5-24.7,1-37,1.5c-6.7,0.3-13.5,0.5-20.2,0.9C112.7,5.3,99.9,6,87.1,6.7C80.3,7.1,73.5,7.4,66.7,8 C54,9.1,41.3,10.1,28.5,11.2c-2.7,0.2-5.5,0.5-8.2,0.7c-5.5,0.5-11,1.2-16.4,1.8c-0.3,0-0.7,0.1-1,0.1c-0.7,0.2-1.2,0.5-1.7,1 C0.4,15.6,0,16.6,0,17.6c0,1,0.4,2,1.1,2.7c0.7,0.7,1.8,1.2,2.7,1.1c6.6-0.7,13.2-1.5,19.8-2.1c6.1-0.5,12.3-1,18.4-1.6 c6.7-0.6,13.4-1.1,20.1-1.7c2.7-0.2,5.4-0.5,8.1-0.7c10.4-0.6,20.9-1.1,31.3-1.7c6.5-0.4,13-0.7,19.5-1.1c2.7-0.1,5.4-0.3,8.1-0.4 c10.3-0.4,20.7-0.8,31-1.2c6.3-0.2,12.5-0.5,18.8-0.7c2.1-0.1,4.2-0.2,6.3-0.2c11.2-0.3,22.3-0.5,33.5-0.8 c6.2-0.1,12.5-0.3,18.7-0.4c2.2-0.1,4.4-0.1,6.7-0.1c11.5-0.1,23-0.2,34.6-0.4c7.2-0.1,14.4-0.1,21.6-0.1c12.2,0,24.5,0.1,36.7,0.1 c2.4,0,4.8,0.1,7.2,0.2c6.8,0.2,13.5,0.4,20.3,0.6c5.1,0.2,10.1,0.3,15.2,0.4c3.6,0.1,7.2,0.4,10.8,0.6c10.6,0.6,21.1,1.2,31.7,1.8 c2.7,0.2,5.4,0.4,8,0.6c2.9,0.2,5.8,0.4,8.6,0.7c0.4,0.1,0.9,0.2,1.3,0.3c1.1,0.2,2.2,0.2,3.2-0.4c0.9-0.5,1.6-1.5,1.9-2.5 c0.6-2.2-0.7-4.5-2.9-5.2c-1.9-0.5-3.9-0.7-5.9-0.9c-1.4-0.1-2.7-0.3-4.1-0.4c-2.6-0.3-5.2-0.4-7.9-0.6 C419.7,3.1,414.8,2.9,409.9,2.6z"/>
                                    </svg>
                                </span>
                            <!-- SVG END -->
                            </span>
                    </h1>
                    <!-- Info -->
                    <p class="mb-4">Experience luxury within your budget with our unique stay options.</p>

                    <!-- Buttons -->
                    <div class="hstack gap-4 flex-wrap align-items-center">
                        <!-- Button -->
                        <a href="#offerPage" class="btn btn-primary-soft mb-0">Discover Now</a>
                        <!-- Story button -->

                    </div>
                </div>

                <!-- Image -->
                <div class="col-lg-6 position-relative">

                    <img src="assets/images/bg/06.jpg" class="rounded" alt="">

                    <!-- Svg decoration -->
                    <figure class="position-absolute end-0 bottom-0">
                        <svg width="163px" height="163px" viewBox="0 0 163 163">
                            <path class="fill-warning"
                                  d="M145.6,66.2c-0.9-0.3-1.6,0.2-2.1-0.4c-0.5-0.7-1-1.5-1-2.4c0-3.1,0.1-6.2,0-9.3c0-0.7,0.3-1.3,0.5-1.9 c0.8-1.6,1.6-3.2,2.7-4.5c0.5-0.6,1.2-1.2,2-1.5c0.4-0.2,0.8,0.4,1.3-0.1c0.4-0.4,1,0.7,1.6,0.7c0.4,1-0.4,1.5-1,2.1 c0.7,0.3,1.4,0.3,2.1,0.7c0.6,0.4,1.2,0.7,1,1.5c-0.2,1,0.6,1.3,1,1.9c-0.2,0.3-0.6,0.4-0.5,0.8c1.2,3.2,0.3,5.4-0.7,8.1 c-0.3,0.7-0.7,1.6-0.7,2.2c-0.1,1.5-1.2,2.7-1.4,4.1c-0.2,1.1-0.9,1.7-2.1,1.6c-0.2,0-0.4,0.5-1,0.4c-0.2-0.2-0.7-0.5-0.7-0.8 c0-1-0.1-1.7-1.1-2.1C145.5,67.2,145.6,66.6,145.6,66.2"/>
                            <path class="fill-warning"
                                  d="M94.3,143.5c1.1,0.3,2.4-0.5,3.2,0.7c-0.4,0.7-0.7,1.4-1,2.1c0.5,0.5,0.7,0.2,1.2,0.1c1.6-0.6,2-0.4,2.5,1.2 c0.1,0.2,0,0.6,0.3,0.6c1.8,0.4,1.4,2.2,2.1,3.2c-0.8,0.9,0.5,1.8,0.1,2.6c-0.5,0.8-0.3,2-1.3,2.6c-0.3,0.2-0.1,0.5-0.2,0.7 c-0.3,2.1-1.2,3.7-3.4,4.4c-0.3,0.1-0.4,0.6-1,0.4c-0.3-0.6-0.6-1.3-1-1.9c-0.5-0.2-1.5,0.3-1.4-1h-3c-0.2-1.4,0-2.9-1.1-3.9 c-0.1-0.1-0.1-0.4,0-0.5c0.7-1.2,0.2-2.6,0.7-3.8c0.3-0.6,0.4-1,0.1-1.6c-0.9-1.3,0-2.4,0.7-3.3C92.5,145,93.4,144.3,94.3,143.5"/>
                            <path class="fill-warning"
                                  d="M119.6,77.3c-0.4,0.8-1.1,0.6-2,0.8c0.2,1.1-0.4,2.2,0.5,3.3c-0.8,0-0.8,0-1.2-0.3c-0.6,0.3-0.8,1-1.2,1.6 c0.1-1.9-0.6-3.2-2-4.1c-0.6-0.1-0.7,0.3-1,0.5c-1-1.9-1-2.8-0.2-7.7c0.4-2.5,1.7-4.6,3.6-6.8c0.6-0.1,1.5,1.5,2.3,0 c0.8,1.5-0.7,2.3-0.8,3.7c0.8-0.4,1.6-0.7,2.4-0.4c0.4,0.4-0.1,1,0.3,1.4c0.8,0.6,1.4,1.3,0.4,2.3c1.1,0.8-0.3,1.5-0.1,2.4 c0.2,0.8,0,1.7,0,2.5c-0.8-0.2-1-1.1-1.8-1C118.2,76.4,119.5,76.5,119.6,77.3"/>
                            <path class="fill-warning"
                                  d="M25,131c-0.3-0.6-1.2-0.3-1.7-0.5v-1.2c-0.1-0.1-0.1-0.2-0.2-0.2c-1.4,0.5-2.2-1-3.4-1.2 c-1.2-0.1-1.9-1-2.1-2.2c-0.1-0.5,0.1-0.8,0.5-1.1c-2-1.7-0.8-3.4-0.1-5.1c0.8-2.2,2.6-2.5,4.6-2.4c0.4,1.1,0.2,2-0.6,2.7 c1.5,1,2-0.5,3-0.8c0.3,0.6,0.6,1.2,0.9,1.6c0,0.6-0.8,0.8-0.4,1.4c0.7,0.8,0.9-0.5,1.7-0.3c1,0.9,0.9,2.2,0.8,3.4 c0.4,0.1,0.6,0.2,1,0.3c-0.1,0.6-1,0.8-1,1.5c0,0.8,0.8,0.2,1,0.7C27.7,128.8,26.9,130.3,25,131"/>
                            <path class="fill-warning"
                                  d="M84.9,95H87c0.4,0.4,0.3,1.6-0.3,2.8c1.2,1,1.7-0.5,2.4-0.8c0.8,0,0.8,0.6,1.2,0.7c0.2,0.8-0.7,0.9-0.4,1.7 c0.5,0.3,1.7,0,1.9,0.9c0.2,0.7,0.3,1.5-0.5,2.1c0.3,0.1,0.6,0.2,0.9,0.3c-0.1,0.7-1.1,1.3-0.5,2.2c-1.1,1.5-3,2.1-4.4,3.3 c-0.3,0.2-0.8,1-1.5,0.5c-0.3-0.4,0.4-0.4,0.3-0.8c-0.7-0.5-1.6,0.1-2.4-0.3c-0.2-0.6,0.1-1.4-0.8-1.8c-1.1,0.5-2.2,0.7-3.2-0.8 c1.3-0.8,3-1.1,3.2-3c-1,0-1.7,0.9-2.7,1c-0.2-0.2-0.5-0.4-0.8-0.7c-0.1-0.1,0.1-0.1,0.2-0.3c0.6-1.1,2.4-1,2.5-2.5 c1.2-0.5,1.1-1.7,1.3-2.5C83.8,96.3,84.3,95.7,84.9,95"/>
                            <path class="fill-warning"
                                  d="M41.2,153.9c0.3-0.7,0.9-0.8,0.4-1.6c-0.3-0.3-1.1,0.2-1.8-0.2c0-0.2-0.1-0.4-0.1-0.7c-0.1-0.1-0.2-0.2-0.3,0 c-0.3,0.4-0.7,0.4-1.1,0.4c-1.3,0-1.5-0.4-1.6-1.7c0-0.6,0.4-0.8,0.5-1.4c-0.4,0-0.8-0.1-1.4-0.1c-0.4-1.9,0.7-3.6,1.1-5.4 c0.2-0.9,1.6-1.3,2.7-1.3c0.4,0.2,0.3,0.6,0.3,0.7c0.2,0.4,0.3,0.3,0.4,0.1c0.6-0.5,1.3-0.6,1.7,0.1c0.5,0.7,1.1,0.6,1.8,0.7 c0.4,0.4,0.1,0.8,0.2,1.2c0.3,0.4,0.8,0.2,1.3,0.3c1,0.7,0.5,2.1,1.3,2.9C43.8,152.3,43.1,153.1,41.2,153.9"/>
                            <path class="fill-warning"
                                  d="M70.9,43.4c-0.3-1.4-1.2-1.8-2.6-1.5c-1.2-2.3-0.8-4.8-0.5-7.2c0.1-0.5,0.4-1.1,0.3-1.7 c-0.2-1.1,0.5-1.9,0.6-2.9c0.1-0.7,1.3-0.9,2-1.3c0.9,0.8,0.9,0.8,1.2,2c0.3,0,0.6,0,0.4,0c1.3,0,0.8,0.9,1.3,1.2 c0.3,0.1,0.8,0.5,0.7,1c-0.2,0.8,1,1.4,0.5,2.1c-0.5,0.7-0.2,1.5-0.5,2.1c-0.8,1.5-1,3.2-1.5,4.8C72.6,43.1,72,43.4,70.9,43.4"/>
                            <path class="fill-warning"
                                  d="M125.4,118.4c-0.4-0.3-0.6-0.7-1.3-0.8c-1.6-0.1-1.6-0.2-1.9-1.9c-1.1-0.4-2.2,0-3.2,0.4 c-0.5-0.5-0.2-0.9-0.4-1.4c0.4-0.1,0.7-0.2,1-0.4v-3c-0.5,0.2-1,0.3-1.7,0.5c-0.3,0-0.4-0.6-0.8-0.7c0.6-1.5,1.8-2.4,2.8-3.5 c1.3,0.3,2.6-1.1,3.8,0.4c0,0.1-0.1,1.8,0,2.1c-0.2,0-0.5,0.1-0.7,0.1c-0.2,0-0.3,0-0.5,0c-0.4,0.4-0.1,1.1-0.7,1.5 c1.3-0.5,2.4-1,3.3-2c0.4,0.4,0.7,0.8,1.4,0.6c-1.1,0.9,0.4,2.1-1,2.9c1,0,1.1-0.6,1.5-0.8c0.4-0.1,0.8-0.1,1.2-0.2 c0.5,1,1.1,1.8,0.6,3c-0.7,0.6-2.2,0.4-2.5,2.1c1.2-0.2,1.9-0.9,2.5-1.5c0.7,0.1,0.7,0.5,0.6,0.8c-1.3-0.1-1.2,1.5-2.3,1.9 c-0.9,0.3-1.6,1-2.7,1.8C124.7,119.5,125.1,119,125.4,118.4"/>
                            <path class="fill-warning"
                                  d="M101.7,41c-0.3,0.3-0.6,0.6-0.9,0.9c0.9,0.6-0.9,1.6,0.4,2.1c-2,2.3-2,2.4-2.1,4.8h-2.4c-0.2-0.1,0-0.5-0.2-0.8 c-2.4-0.3-2.9-0.8-3-3.3c0-0.6,0.2-1.4-0.5-1.8c0.5-0.7,0.2-1.6,0.7-2.4c1-1.5,2.3-2.7,3.5-3.9c0.5-0.2,1-0.1,1.4,0 c0.2,1-1.1,1.6-0.2,2.6c0.3-0.4,0.6-0.8,0.9-1.3C100.2,39.2,101.7,39.5,101.7,41"/>
                            <path class="fill-warning"
                                  d="M140.4,5.4c-0.4,0.6-1.2-0.1-1.5,0.6c0.7,0.4,1.5,0.1,2.3,0.2c0.3,1.1,0.9,2.1,1.3,3.2c0.9,2.4,0.3,4.4-0.6,6.6 c-0.4,0.9-0.9,1.2-1.9,1c-0.2-0.5-0.5-1.2-0.9-1.9c-0.6-0.2-1.5,0-1.9-1c0.1-1.7,0.1-3.6-1.1-5.2c0.4-0.7,0.7-1.3,1.1-1.9 c-0.3-0.1-0.6-0.2-1-0.4c0.2-0.8,0.5-1.6,1.3-2.3h2.2C140,4.6,140.5,4.8,140.4,5.4"/>
                            <path class="fill-warning"
                                  d="M65.7,68.8c-0.4,0.6-0.9,0.4-1.4,0.4c-1.2-1.1-0.4-2.9-1.4-4.1c1.5-3,1.5-3,4.1-4.2c0.5,0.1,0.8,0.5,1,1 c0.1,0.6-0.8,0.7-0.5,1.3c0.5,0.6,0.9,0.2,1.2-0.2c1.5,0.6,1.1,2.5,2.4,3.3c-0.1,1.1,0.2,2.2-0.2,3.2L69,72.2c-0.3,0-0.7,0-1,0 c-0.3-0.5-0.9-2.2-0.8-2.4C66.7,69.6,66.2,69.2,65.7,68.8"/>
                            <path class="fill-warning"
                                  d="M37.5,69.7c-0.5,0.2,0,0.9-0.4,1c-0.7,0.2-1-0.2-1.2-0.6c-0.4-0.7,0.1-1.6-0.2-2.2c-0.5-0.7-0.6-1.2-0.1-2 c0.5-0.6,0.2-1.5,0.6-2.3c0.9-2,0.9-2.1,3-2.1c0.1,0.1,0.2,0.1,0.2,0.2c0,0.3,0,0.7,0,1.1c0.7,0.4,1.7,0.1,2.1,1.3 c0.3,0.9,1.2,1.5,1,2.7c-0.2,0.9,0.1,1.8-0.8,2.5c-0.4,0.4-0.8,1.1-0.8,2c0,0.6-0.5,1-1.2,1.1c-0.6,0.1-1-0.3-1.2-0.7 C38,71,37.8,70.3,37.5,69.7"/>
                            <path class="fill-warning"
                                  d="M53.9,87.8c0.7,0,1.4,0,2.1,0c0.5,0.3,0.1,1,0.4,1.4c0.4,0.3,0.8,0.1,1.2,0.2c0.6,1.2,1.4,2.4,1.7,3.6 c0.4,1.4-0.2,2.7-0.7,4c-1,0.4-1.5-0.4-2.1-0.9c-0.7,0-1.4,0-2.1,0c-0.4-1-0.8-1.8-2.1-1.5c-0.6-0.7,0.2-1.8-0.7-2.3 c0.5-0.6,0.9-1.3,1-2.1C52.8,89.2,53.2,88.5,53.9,87.8"/>
                            <path class="fill-warning"
                                  d="M0.1,95.7c0.9-1.3,2.3-1.7,3.8-1.8c1,1.2-0.7,1.5-0.8,2.3c1.1,1,2-0.7,3.1,0c0.6,0.6-0.2,0.8-0.3,1.2 c0.4,0.5,1,0,1.4,0.3c0.4,1.1-0.3,2.3,0.6,3.3c-0.8,0.8-0.7,2.2-1.9,2.8c-1.1-0.2-1.8-1-2.6-1.7c-0.7-0.6-1.9-0.5-2.6-1.9 C1,98.9-0.4,97.4,0.1,95.7"/>
                            <path class="fill-warning"
                                  d="M155.5,91.5c-0.9-0.5-1.7-0.7-2.3-1.6c0.4-0.2,0.8-0.5,1.2-0.7c-1.2-0.4-2.1,0.7-3.1,0c0.6-1,1.8-1,2.5-1.7 c0.1-0.6-0.3-0.6-0.7-0.7c-0.7-0.2-0.9,0.9-1.6,0.5c-0.3-0.3-0.4-0.7-0.1-0.9c1.7-1,3-2.3,4.5-3.5c0.9-0.7,1.1-0.9,2.5-1.2 c-0.1,0.5-0.6,0.7-0.9,1.1c0.7,0.7,1.3,0.1,1.9-0.2c0.1,1.1,0.9,1.9,0.5,3.4C158.3,87.4,157.4,89.8,155.5,91.5"/>
                        </svg>
                    </figure>

                    <!-- Support guid -->
                    <div class="position-absolute top-0 end-0 z-index-1 mt-n4">
                        <div class="bg-blur border border-light rounded-3 text-center shadow-lg p-3">
                            <!-- Title -->
                            <i class="bi bi-headset text-danger fs-3"></i>
                            <h5 class="text-dark mb-1">24 / 7</h5>
                            <h6 class="text-dark fw-light small mb-0">Guide Supports</h6>
                        </div>
                    </div>

                    <!-- Round image group -->
                    <div class="vstack gap-5 align-items-center position-absolute top-0 start-0 d-none d-md-flex mt-4 ms-n3">
                        <img class="icon-lg shadow-lg border border-3 border-white rounded-circle"
                             src="assets/images/category/hotel/4by3/11.jpg" alt="avatar">
                        <img class="icon-xl shadow-lg border border-3 border-white rounded-circle"
                             src="assets/images/category/hotel/4by3/12.jpg" alt="avatar">
                    </div>
                </div>
            </div>
            <!-- Content and Image END -->
            <!-- =======================Validations Of Search Start======================================= -->
           <script>
function validateForm() {
    var form = document.forms["searchForm"];
    var destination = form["destination"].value.trim();
    var checkinout = form["checkinout"].value.trim();

    if (destination === "") {
        showToast("Please select a Location.", "danger");
        return false;
    }

    if (checkinout === "") {
        showToast("Please choose a date for check-in and check-out.", "danger");
        return false;
    }

    // You can add more validations here if needed

    return true; // form is valid
}

// Toast function
function showToast(message, type = "danger") {
    var toastEl = document.getElementById('liveToast');
    var toastBody = document.getElementById('toastMessage');

    // Remove previous type classes
    toastEl.classList.remove('text-bg-danger', 'text-bg-success');

    // Add type class
    if (type === "success") {
        toastEl.classList.add('text-bg-success');
    } else {
        toastEl.classList.add('text-bg-danger');
    }

    // Set message
    toastBody.innerText = message;

    // Show toast
    var toast = new bootstrap.Toast(toastEl, { delay: 3000 });
    toast.show();
}
</script>
<div class="position-fixed top-0 end-0 p-3" style="z-index: 11">
  <div id="liveToast" class="toast align-items-center text-white border-0">
    <div class="d-flex">
      <div class="toast-body" id="toastMessage"></div>
      <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
    </div>
  </div>
</div>
            <!-- Search START -->
            <div class="row mt-n5">
                <div class="col-xl-10 position-relative mt-n3 mt-xl-n9">
                    <!-- Title -->
                    <h6 class="d-none d-xl-block mb-3">Check Availability</h6>

                    <!-- Booking from START -->
                    <form class="card shadow rounded-3 position-relative p-4 pe-md-5 pb-5 pb-md-4" name="searchForm"
                          action="hotel-list" method="post" onsubmit="return validateForm()">

                        <div class="row g-4 align-items-center">
                            <!-- Location -->
                            <div class="col-lg-4">
                                <div class="form-control-border form-control-transparent form-fs-md d-flex">
                                    <!-- Icon -->
                                    <i class="bi bi-geo-alt fs-3 me-2 mt-2"></i>
                                    <!-- Select input -->
                                    <div class="flex-grow-1">
                                        <label class="form-label">Location</label>
                                        <!-- <select class="form-select js-choice" name="destination" id="froms"
                                                data-search-enabled="true">
                                            <option value="">Select location</option>
                                            <option value="Kerala">Kerala</option>
                                            <option value="Goa">Goa</option>
                                            <option value="Mumbai">Mumbai</option>
                                            <option value="Bengaluru">Bengaluru</option>
                                            <option value="Chennai">Chennai</option>
                                            <option value="Hyderabad" selected>Hyderabad</option>
                                            <option value="Visakhapatnam">Visakhapatnam</option>
                                            <option value="Thiruvananthapuram">Thiruvananthapuram</option>
                                        </select> -->
                                        <select class="form-select js-choice" name="destination" data-search-enabled="true">
    <option value="">Select location</option>

    <?php
    $getLocations = mysqli_query($conn, "SELECT DISTINCT LOWER(city) as city FROM hotelnew");

    if ($getLocations) {
        while($row = mysqli_fetch_assoc($getLocations)) {
            echo '<option value="'.$row['city'].'">'.ucfirst($row['city']).'</option>';
        }
    }
    ?>
</select>
                                    </div>
                                </div>
                            </div>

                            <!-- Check in -->
                            <div class="col-lg-4">
                                <div class="d-flex">
                                    <!-- Icon -->
                                    <i class="bi bi-calendar fs-3 me-2 mt-2"></i>
                                    <!-- Date input -->
                                    <div class="form-control-border form-control-transparent form-fs-md">
                                        <label class="form-label">Check in - out</label>
                                        <input name="checkinout" type="text" class="form-control flatpickr"
                                               data-min-date="today" data-max-date="today+30" data-mode="range"
                                               placeholder="Check-In & Check-Out" id="checkinout">
                                    </div>
                                </div>
                            </div>
                            <!-- Initialize Flatpickr -->


                            <!-- Guest -->
                            <div class="col-lg-4">
                                <div class="form-control-border form-control-transparent form-fs-md d-flex">
                                    <!-- Icon -->
                                    <i class="bi bi-person fs-3 me-2 mt-2"></i>
                                    <!-- Dropdown input -->
                                    <div class="w-100">
                                        <label class="form-label">Guests & rooms</label>
                                        <div class="dropdown guest-selector me-2" name="guests-btn"
                                             id="guests-input-btn">

                                            <input class="form-guest-selector form-control selection-result"
                                                   value="2 Guests" data-bs-auto-close="outside"
                                                   data-bs-toggle="dropdown">

                                            <!-- dropdown items -->
                                            <ul class="dropdown-menu guest-selector-dropdown">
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
                                                            id="guests-count-adults">2</h6>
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
                                                            id="guests-count-children">1</h6>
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
                                                        <!- - <small>Max room 8</small> - ->
                                                    </div>

                                                    <div class="hstack gap-1 align-items-center">
                                                        <button type="button" class="btn btn-link room-remove p-0 mb-0"
                                                                id="room-subs-btn"><i
                                                                    class="bi bi-dash-circle fs-5 fa-fw"></i></button>
                                                        <h6 class="guest-selector-count mb-0 rooms"
                                                            id="guests-count-room">1</h6>
                                                        <button type="button" class="btn btn-link room-add p-0 mb-0"
                                                                id="room-add-btn"><i
                                                                    class="bi bi-plus-circle fs-5 fa-fw"></i></button>
                                                    </div>
                                                </li> -->
                                                <input type="hidden" name="adults" id="hiddenAdults" value="1">
                                                <input type="hidden" name="children" id="hiddenChildren" value="0">
                                                <input type="hidden" name="rooms" id="hiddenRooms" value="1">

                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Button -->
                        <div class="btn-position-md-middle">
                            <button type="submit" class="icon-lg btn btn-round btn-primary mb-0"><i
                                        class="bi bi-search fa-fw"></i> Search
                            </button>
                        </div>

                    </form>
                    <!-- Booking from END -->
                </div>
            </div>
            <!-- Search END -->
        </div>
    </section>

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
Main Banner END -->

    <!-- =======================
Best deal START -->

    <section class="pb-2 pb-lg-1">
        <div class="container">
            <!-- Title -->
            <div class="row mb-4">
                <div class="col-12 text-center">
                    <h3 class="mb-0">Hotels Offers</h3>
                </div>
            </div>
            <!-- Slider START -->
            <div class="tiny-slider arrow-round arrow-blur arrow-hover">
                <div class="tiny-slider-inner" data-autoplay="true" data-arrow="true" data-edge="2" data-dots="false"
                     data-items-xl="3" data-items-lg="2" data-items-md="1">
                    <!-- Slider item -->
                    <?php
                    include 'db.php'; // Include database connection file
 
                    $sql = "SELECT * FROM offers WHERE category = 'Hotels'  AND OfferStatus = 'Active'";
                    $result = $conn->query($sql);

                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            $title = $row["title"];
                            $validTill = $row["validTill"];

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
                                echo '<p class="mb-0">Valid till: ' . $validTill . '</p>';
                            } else {
                                // Display only the date
                                echo '<p class="mb-0">' . $validTill . '</p>';
                            }

                            echo '</div>
                </div>
            </div>
        </div>
    </div>';
                        }
                    } else {
                        echo "<p style='color:red; text-align:center; font-weight:bold; font-size:20px; margin-top:20px;'>
            No offers available
          </p>";
                    }
                    $conn->close(); // Close the database connection
                    ?>


                </div>
            </div>
            <!-- Slider END -->
        </div>
    </section>

    <!-- =======================
Best deal END -->


    <section class="pb-0">
        <div class="container">
            <!-- Title -->
            <div class="row mb-4">
                <div class="col-12 text-center">
                    <h3 class="mb-0">Special Offers</h3>
                </div>
            </div>

            <!-- Slider START -->
            <div class="tiny-slider arrow-round arrow-blur arrow-hover">
                <div class="tiny-slider-inner mb-8" data-autoplay="true" data-arrow="true" data-edge="2"
                     data-dots="false" data-items-xl="3" data-items-lg="3" data-items-md="2" data-items-sm="1">

                    <!-- Dynamic offer cards will be appended here -->
                    <?php
                    // Include database connection file
                    include 'db.php';

                    // Fetch data from the Special table
                    $sql = "SELECT * FROM special WHERE SpecialStatus = 'Active'";
                    $result = $conn->query($sql);

                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            echo '<div>
                            <div class="card">
                                <img src="assets/images/offer/' . $row["image"] . '" class="card-img" alt="">
                                <div class="position-absolute top-100 start-50 translate-middle w-100">
                                    <div class="card-body text-center bg-mode shadow rounded mx-4 p-3">
                                        <h6 class="card-title mb-1">';

                            // Use conditional logic to determine the link destination
                            if ($row['type'] == 'flight') {
                                echo '<a href="flight">' . $row['title'] . '</a>';
                            } elseif ($row['type'] == 'hotel') {
                                echo '<a href="index" onclick="scrollToSpecialOffers()">' . $row['title'] . '</a>';
                            } elseif ($row['type'] == 'car') {
                                echo '<a href="cab">' . $row['title'] . '</a>';
                            } elseif ($row['type'] == 'Tour') {
                                echo '<a href="tour">' . $row['title'] . '</a>';
                            }

                            echo '</h6>
                                        <small>Valid through ' . $row['small'] . '</small>
                                        
                                        <div class="mt-2">';

                            // "View Offer" button with conditional onclick event
                            if ($row['type'] == 'flight') {
                                echo '<a href="flight" class="btn btn-sm btn-dark mb-0">Book Now</a>';
                            } elseif ($row['type'] == 'hotel') {
                                echo '<a href="index" class="btn btn-sm btn-dark mb-0" onclick="scrollToTop()">Book Now</a>';
                            } elseif ($row['type'] == 'car') {
                                echo '<a href="cab" class="btn btn-sm btn-dark mb-0">Book Now</a>';
                            } elseif ($row['type'] == 'Tour') {
                                echo '<a href="tour" class="btn btn-sm btn-dark mb-0">Book Now</a>';
                            }

                            echo '</div>
                                    </div>
                                </div>
                            </div>
                        </div>';
                        }
                    } else {
                        echo "<p style='color:red; text-align:center; font-weight:bold; font-size:20px; margin-top:20px;'>
            No special offers available.
          </p>";
                        
                    }
                    // Close the database connection
                    $conn->close();
                    ?>

                </div>
            </div>
            <!-- Slider END -->
        </div>
    </section>

    <script>
        // JavaScript function to scroll near the "Special Offers" section
        function scrollToSpecialOffers() {
            var specialOffersSection = document.getElementById('special-offers');
            if (specialOffersSection) {
                // Get the top position of the "Special Offers" section
                var topPosition = specialOffersSection.offsetTop - 700; // Adjust this value as needed

                // Scroll to the calculated position
                window.scrollTo({
                    top: topPosition,
                    behavior: 'smooth'
                });
            }
        }
    </script>
    <!-- =======================
  About START -->
    <section class="pb-0 pb-xl-5">
        <div class="container">
            <div class="row g-4 justify-content-between align-items-center">
                <!-- Left side START -->
                <div class="col-lg-5 position-relative">
                    <!-- Svg Decoration -->
                    <figure class="position-absolute top-0 start-0 translate-middle z-index-1 ms-4">
                        <svg class="fill-warning" width="77px" height="77px">
                            <path d="M76.997,41.258 L45.173,41.258 L67.676,63.760 L63.763,67.673 L41.261,45.171 L41.261,76.994 L35.728,76.994 L35.728,45.171 L13.226,67.673 L9.313,63.760 L31.816,41.258 L-0.007,41.258 L-0.007,35.725 L31.816,35.725 L9.313,13.223 L13.226,9.311 L35.728,31.813 L35.728,-0.010 L41.261,-0.010 L41.261,31.813 L63.763,9.311 L67.676,13.223 L45.174,35.725 L76.997,35.725 L76.997,41.258 Z"/>
                        </svg>
                    </figure>

                    <!-- Svg decoration -->
                    <figure class="position-absolute bottom-0 end-0 d-none d-md-block mb-n5 me-n4">
                        <svg height="400" class="fill-primary opacity-2" viewBox="0 0 340 340">
                            <circle cx="194.2" cy="2.2" r="2.2"></circle>
                            <circle cx="2.2" cy="2.2" r="2.2"></circle>
                            <circle cx="218.2" cy="2.2" r="2.2"></circle>
                            <circle cx="26.2" cy="2.2" r="2.2"></circle>
                            <circle cx="242.2" cy="2.2" r="2.2"></circle>
                            <circle cx="50.2" cy="2.2" r="2.2"></circle>
                            <circle cx="266.2" cy="2.2" r="2.2"></circle>
                            <circle cx="74.2" cy="2.2" r="2.2"></circle>
                            <circle cx="290.2" cy="2.2" r="2.2"></circle>
                            <circle cx="98.2" cy="2.2" r="2.2"></circle>
                            <circle cx="314.2" cy="2.2" r="2.2"></circle>
                            <circle cx="122.2" cy="2.2" r="2.2"></circle>
                            <circle cx="338.2" cy="2.2" r="2.2"></circle>
                            <circle cx="146.2" cy="2.2" r="2.2"></circle>
                            <circle cx="170.2" cy="2.2" r="2.2"></circle>
                            <circle cx="194.2" cy="26.2" r="2.2"></circle>
                            <circle cx="2.2" cy="26.2" r="2.2"></circle>
                            <circle cx="218.2" cy="26.2" r="2.2"></circle>
                            <circle cx="26.2" cy="26.2" r="2.2"></circle>
                            <circle cx="242.2" cy="26.2" r="2.2"></circle>
                            <circle cx="50.2" cy="26.2" r="2.2"></circle>
                            <circle cx="266.2" cy="26.2" r="2.2"></circle>
                            <circle cx="74.2" cy="26.2" r="2.2"></circle>
                            <circle cx="290.2" cy="26.2" r="2.2"></circle>
                            <circle cx="98.2" cy="26.2" r="2.2"></circle>
                            <circle cx="314.2" cy="26.2" r="2.2"></circle>
                            <circle cx="122.2" cy="26.2" r="2.2"></circle>
                            <circle cx="338.2" cy="26.2" r="2.2"></circle>
                            <circle cx="146.2" cy="26.2" r="2.2"></circle>
                            <circle cx="170.2" cy="26.2" r="2.2"></circle>
                            <circle cx="194.2" cy="50.2" r="2.2"></circle>
                            <circle cx="2.2" cy="50.2" r="2.2"></circle>
                            <circle cx="218.2" cy="50.2" r="2.2"></circle>
                            <circle cx="26.2" cy="50.2" r="2.2"></circle>
                            <circle cx="242.2" cy="50.2" r="2.2"></circle>
                            <circle cx="50.2" cy="50.2" r="2.2"></circle>
                            <circle cx="266.2" cy="50.2" r="2.2"></circle>
                            <circle cx="74.2" cy="50.2" r="2.2"></circle>
                            <circle cx="290.2" cy="50.2" r="2.2"></circle>
                            <circle cx="98.2" cy="50.2" r="2.2"></circle>
                            <circle cx="314.2" cy="50.2" r="2.2"></circle>
                            <circle cx="122.2" cy="50.2" r="2.2"></circle>
                            <circle cx="338.2" cy="50.2" r="2.2"></circle>
                            <circle cx="146.2" cy="50.2" r="2.2"></circle>
                            <circle cx="170.2" cy="50.2" r="2.2"></circle>
                            <circle cx="194.2" cy="74.2" r="2.2"></circle>
                            <circle cx="2.2" cy="74.2" r="2.2"></circle>
                            <circle cx="218.2" cy="74.2" r="2.2"></circle>
                            <circle cx="26.2" cy="74.2" r="2.2"></circle>
                            <circle cx="242.2" cy="74.2" r="2.2"></circle>
                            <circle cx="50.2" cy="74.2" r="2.2"></circle>
                            <circle cx="266.2" cy="74.2" r="2.2"></circle>
                            <circle cx="74.2" cy="74.2" r="2.2"></circle>
                            <circle cx="290.2" cy="74.2" r="2.2"></circle>
                            <circle cx="98.2" cy="74.2" r="2.2"></circle>
                            <circle cx="314.2" cy="74.2" r="2.2"></circle>
                            <circle cx="122.2" cy="74.2" r="2.2"></circle>
                            <circle cx="338.2" cy="74.2" r="2.2"></circle>
                            <circle cx="146.2" cy="74.2" r="2.2"></circle>
                            <circle cx="170.2" cy="74.2" r="2.2"></circle>
                            <circle cx="194.2" cy="98.2" r="2.2"></circle>
                            <circle cx="2.2" cy="98.2" r="2.2"></circle>
                            <circle cx="218.2" cy="98.2" r="2.2"></circle>
                            <circle cx="26.2" cy="98.2" r="2.2"></circle>
                            <circle cx="242.2" cy="98.2" r="2.2"></circle>
                            <circle cx="50.2" cy="98.2" r="2.2"></circle>
                            <circle cx="266.2" cy="98.2" r="2.2"></circle>
                            <circle cx="74.2" cy="98.2" r="2.2"></circle>
                            <circle cx="290.2" cy="98.2" r="2.2"></circle>
                            <circle cx="98.2" cy="98.2" r="2.2"></circle>
                            <circle cx="314.2" cy="98.2" r="2.2"></circle>
                            <circle cx="122.2" cy="98.2" r="2.2"></circle>
                            <circle cx="338.2" cy="98.2" r="2.2"></circle>
                            <circle cx="146.2" cy="98.2" r="2.2"></circle>
                            <circle cx="170.2" cy="98.2" r="2.2"></circle>
                            <circle cx="194.2" cy="122.2" r="2.2"></circle>
                            <circle cx="2.2" cy="122.2" r="2.2"></circle>
                            <circle cx="218.2" cy="122.2" r="2.2"></circle>
                            <circle cx="26.2" cy="122.2" r="2.2"></circle>
                            <circle cx="242.2" cy="122.2" r="2.2"></circle>
                            <circle cx="50.2" cy="122.2" r="2.2"></circle>
                            <circle cx="266.2" cy="122.2" r="2.2"></circle>
                            <circle cx="74.2" cy="122.2" r="2.2"></circle>
                            <circle cx="290.2" cy="122.2" r="2.2"></circle>
                            <circle cx="98.2" cy="122.2" r="2.2"></circle>
                            <circle cx="314.2" cy="122.2" r="2.2"></circle>
                            <circle cx="122.2" cy="122.2" r="2.2"></circle>
                            <circle cx="338.2" cy="122.2" r="2.2"></circle>
                            <circle cx="146.2" cy="122.2" r="2.2"></circle>
                            <circle cx="170.2" cy="122.2" r="2.2"></circle>
                            <circle cx="194.2" cy="146.2" r="2.2"></circle>
                            <circle cx="2.2" cy="146.2" r="2.2"></circle>
                            <circle cx="218.2" cy="146.2" r="2.2"></circle>
                            <circle cx="26.2" cy="146.2" r="2.2"></circle>
                            <circle cx="242.2" cy="146.2" r="2.2"></circle>
                            <circle cx="50.2" cy="146.2" r="2.2"></circle>
                            <circle cx="266.2" cy="146.2" r="2.2"></circle>
                            <circle cx="74.2" cy="146.2" r="2.2"></circle>
                            <circle cx="290.2" cy="146.2" r="2.2"></circle>
                            <circle cx="98.2" cy="146.2" r="2.2"></circle>
                            <circle cx="314.2" cy="146.2" r="2.2"></circle>
                            <circle cx="122.2" cy="146.2" r="2.2"></circle>
                            <circle cx="338.2" cy="146.2" r="2.2"></circle>
                            <circle cx="146.2" cy="146.2" r="2.2"></circle>
                            <circle cx="170.2" cy="146.2" r="2.2"></circle>
                            <circle cx="194.2" cy="170.2" r="2.2"></circle>
                            <circle cx="2.2" cy="170.2" r="2.2"></circle>
                            <circle cx="218.2" cy="170.2" r="2.2"></circle>
                            <circle cx="26.2" cy="170.2" r="2.2"></circle>
                            <circle cx="242.2" cy="170.2" r="2.2"></circle>
                            <circle cx="50.2" cy="170.2" r="2.2"></circle>
                            <circle cx="266.2" cy="170.2" r="2.2"></circle>
                            <circle cx="74.2" cy="170.2" r="2.2"></circle>
                            <circle cx="290.2" cy="170.2" r="2.2"></circle>
                            <circle cx="98.2" cy="170.2" r="2.2"></circle>
                            <circle cx="314.2" cy="170.2" r="2.2"></circle>
                            <circle cx="122.2" cy="170.2" r="2.2"></circle>
                            <circle cx="338.2" cy="170.2" r="2.2"></circle>
                            <circle cx="146.2" cy="170.2" r="2.2"></circle>
                            <circle cx="170.2" cy="170.2" r="2.2"></circle>
                            <circle cx="194.2" cy="194.2" r="2.2"></circle>
                            <circle cx="2.2" cy="194.2" r="2.2"></circle>
                            <circle cx="218.2" cy="194.2" r="2.2"></circle>
                            <circle cx="26.2" cy="194.2" r="2.2"></circle>
                            <circle cx="242.2" cy="194.2" r="2.2"></circle>
                            <circle cx="50.2" cy="194.2" r="2.2"></circle>
                            <circle cx="266.2" cy="194.2" r="2.2"></circle>
                            <circle cx="74.2" cy="194.2" r="2.2"></circle>
                            <circle cx="290.2" cy="194.2" r="2.2"></circle>
                            <circle cx="98.2" cy="194.2" r="2.2"></circle>
                            <circle cx="314.2" cy="194.2" r="2.2"></circle>
                            <circle cx="122.2" cy="194.2" r="2.2"></circle>
                            <circle cx="338.2" cy="194.2" r="2.2"></circle>
                            <circle cx="146.2" cy="194.2" r="2.2"></circle>
                            <circle cx="170.2" cy="194.2" r="2.2"></circle>
                            <circle cx="194.2" cy="218.2" r="2.2"></circle>
                            <circle cx="2.2" cy="218.2" r="2.2"></circle>
                            <circle cx="218.2" cy="218.2" r="2.2"></circle>
                            <circle cx="26.2" cy="218.2" r="2.2"></circle>
                            <circle cx="242.2" cy="218.2" r="2.2"></circle>
                            <circle cx="50.2" cy="218.2" r="2.2"></circle>
                            <circle cx="266.2" cy="218.2" r="2.2"></circle>
                            <circle cx="74.2" cy="218.2" r="2.2"></circle>
                            <circle cx="290.2" cy="218.2" r="2.2"></circle>
                            <circle cx="98.2" cy="218.2" r="2.2"></circle>
                            <circle cx="314.2" cy="218.2" r="2.2"></circle>
                            <circle cx="122.2" cy="218.2" r="2.2"></circle>
                            <circle cx="338.2" cy="218.2" r="2.2"></circle>
                            <circle cx="146.2" cy="218.2" r="2.2"></circle>
                            <circle cx="170.2" cy="218.2" r="2.2"></circle>
                            <circle cx="194.2" cy="242.2" r="2.2"></circle>
                            <circle cx="2.2" cy="242.2" r="2.2"></circle>
                            <circle cx="218.2" cy="242.2" r="2.2"></circle>
                            <circle cx="26.2" cy="242.2" r="2.2"></circle>
                            <circle cx="242.2" cy="242.2" r="2.2"></circle>
                            <circle cx="50.2" cy="242.2" r="2.2"></circle>
                            <circle cx="266.2" cy="242.2" r="2.2"></circle>
                            <circle cx="74.2" cy="242.2" r="2.2"></circle>
                            <circle cx="290.2" cy="242.2" r="2.2"></circle>
                            <circle cx="98.2" cy="242.2" r="2.2"></circle>
                            <circle cx="314.2" cy="242.2" r="2.2"></circle>
                            <circle cx="122.2" cy="242.2" r="2.2"></circle>
                            <circle cx="338.2" cy="242.2" r="2.2"></circle>
                            <circle cx="146.2" cy="242.2" r="2.2"></circle>
                            <circle cx="170.2" cy="242.2" r="2.2"></circle>
                            <circle cx="194.2" cy="266.2" r="2.2"></circle>
                            <circle cx="2.2" cy="266.2" r="2.2"></circle>
                            <circle cx="218.2" cy="266.2" r="2.2"></circle>
                            <circle cx="26.2" cy="266.2" r="2.2"></circle>
                            <circle cx="242.2" cy="266.2" r="2.2"></circle>
                            <circle cx="50.2" cy="266.2" r="2.2"></circle>
                            <circle cx="266.2" cy="266.2" r="2.2"></circle>
                            <circle cx="74.2" cy="266.2" r="2.2"></circle>
                            <circle cx="290.2" cy="266.2" r="2.2"></circle>
                            <circle cx="98.2" cy="266.2" r="2.2"></circle>
                            <circle cx="314.2" cy="266.2" r="2.2"></circle>
                            <circle cx="122.2" cy="266.2" r="2.2"></circle>
                            <circle cx="338.2" cy="266.2" r="2.2"></circle>
                            <circle cx="146.2" cy="266.2" r="2.2"></circle>
                            <circle cx="170.2" cy="266.2" r="2.2"></circle>
                            <circle cx="194.2" cy="290.2" r="2.2"></circle>
                            <circle cx="2.2" cy="290.2" r="2.2"></circle>
                            <circle cx="218.2" cy="290.2" r="2.2"></circle>
                            <circle cx="26.2" cy="290.2" r="2.2"></circle>
                            <circle cx="242.2" cy="290.2" r="2.2"></circle>
                            <circle cx="50.2" cy="290.2" r="2.2"></circle>
                            <circle cx="266.2" cy="290.2" r="2.2"></circle>
                            <circle cx="74.2" cy="290.2" r="2.2"></circle>
                            <circle cx="290.2" cy="290.2" r="2.2"></circle>
                            <circle cx="98.2" cy="290.2" r="2.2"></circle>
                            <circle cx="314.2" cy="290.2" r="2.2"></circle>
                            <circle cx="122.2" cy="290.2" r="2.2"></circle>
                            <circle cx="338.2" cy="290.2" r="2.2"></circle>
                            <circle cx="146.2" cy="290.2" r="2.2"></circle>
                            <circle cx="170.2" cy="290.2" r="2.2"></circle>
                            <circle cx="194.2" cy="314.2" r="2.2"></circle>
                            <circle cx="2.2" cy="314.2" r="2.2"></circle>
                            <circle cx="218.2" cy="314.2" r="2.2"></circle>
                            <circle cx="26.2" cy="314.2" r="2.2"></circle>
                            <circle cx="242.2" cy="314.2" r="2.2"></circle>
                            <circle cx="50.2" cy="314.2" r="2.2"></circle>
                            <circle cx="266.2" cy="314.2" r="2.2"></circle>
                            <circle cx="74.2" cy="314.2" r="2.2"></circle>
                            <circle cx="290.2" cy="314.2" r="2.2"></circle>
                            <circle cx="98.2" cy="314.2" r="2.2"></circle>
                            <circle cx="314.2" cy="314.2" r="2.2"></circle>
                            <circle cx="122.2" cy="314.2" r="2.2"></circle>
                            <circle cx="338.2" cy="314.2" r="2.2"></circle>
                            <circle cx="146.2" cy="314.2" r="2.2"></circle>
                            <circle cx="170.2" cy="314.2" r="2.2"></circle>
                            <circle cx="194.2" cy="338.2" r="2.2"></circle>
                            <circle cx="2.2" cy="338.2" r="2.2"></circle>
                            <circle cx="218.2" cy="338.2" r="2.2"></circle>
                            <circle cx="26.2" cy="338.2" r="2.2"></circle>
                            <circle cx="242.2" cy="338.2" r="2.2"></circle>
                            <circle cx="50.2" cy="338.2" r="2.2"></circle>
                            <circle cx="266.2" cy="338.2" r="2.2"></circle>
                            <circle cx="74.2" cy="338.2" r="2.2"></circle>
                            <circle cx="290.2" cy="338.2" r="2.2"></circle>
                            <circle cx="98.2" cy="338.2" r="2.2"></circle>
                            <circle cx="314.2" cy="338.2" r="2.2"></circle>
                            <circle cx="122.2" cy="338.2" r="2.2"></circle>
                            <circle cx="338.2" cy="338.2" r="2.2"></circle>
                            <circle cx="146.2" cy="338.2" r="2.2"></circle>
                            <circle cx="170.2" cy="338.2" r="2.2"></circle>
                        </svg>
                    </figure>

                    <!-- Image -->
                    <img src="assets/images/about/01.jpg" class="rounded-3 position-relative" alt="">

                </div>
                <!-- Left side END -->

                <!-- Right side START -->
                <div class="col-lg-6">
                    <h2 class="mb-3 mb-lg-5">The Best Holidays Start Here!</h2>
                    <p class="mb-3 mb-lg-5">Unwind in luxury at lavish resorts and spa retreats, where pampering
                        treatments and opulent amenities await.</p>

                    <!-- Features START -->
                    <div class="row g-4">
                        <!-- Item -->
                        <div class="col-sm-6">
                            <div class="icon-lg bg-success bg-opacity-10 text-success rounded-circle"><i
                                        class="fa-solid fa-utensils"></i></div>
                            <h5 class="mt-2">Quality Food</h5>
                            <p class="mb-0">Delight in our exquisite culinary offerings meticulously prepared with
                                premium ingredients, guaranteeing a taste sensation that exceeds your expectations.</p>
                        </div>
                        <!-- Item -->
                        <div class="col-sm-6">
                            <div class="icon-lg bg-danger bg-opacity-10 text-danger rounded-circle"><i
                                        class="bi bi-stopwatch-fill"></i></div>
                            <h5 class="mt-2">Quick Services</h5>
                            <p class="mb-0">Experience seamless and prompt service tailored to your needs, ensuring that
                                your dining experience is both efficient and satisfying.</p>
                        </div>
                        <!-- Item -->
                        <div class="col-sm-6">
                            <div class="icon-lg bg-orange bg-opacity-10 text-orange rounded-circle"><i
                                        class="bi bi-shield-fill-check"></i></div>
                            <h5 class="mt-2">High Security</h5>
                            <p class="mb-0"> Enjoy peace of mind with our robust security measures, providing a secure
                                environment for you to dine without worry.</p>
                        </div>
                        <!-- Item -->
                        <div class="col-sm-6">
                            <div class="icon-lg bg-info bg-opacity-10 text-info rounded-circle"><i
                                        class="bi bi-lightning-fill"></i></div>
                            <h5 class="mt-2">24 Hours Alert</h5>
                            <p class="mb-0">Rest assured with our 24-hour alert system, offering constant vigilance and
                                immediate response to any concerns or emergencies.</p>
                        </div>
                    </div>
                    <!-- Features END -->

                </div>
                <!-- Right side END -->
            </div>
        </div>
    </section>
    <!-- =======================
    About END -->
    <!-- =======================
Featured Hotels START -->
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

    <section>
        <div class="container">
            <!-- Title -->
            <div class="row mb-4">
                <div class="col-12 text-center">
                    <h2 class="mb-0">Featured Hotels</h2>
                </div>
            </div>

            <div class="row g-4">
                <div class="row g-4">


                    <!-- Card item START -->
                    <?php
                    include 'db.php';

                    // SQL query to join hotelnew and review_table, calculate the average rating, and order by highest average rating
        //             $sql = "SELECT h.*, AVG(r.rating) AS overall_rating
        // FROM hotelnew h
        // LEFT JOIN review_table r ON h.hotelId = r.hotelId
        // GROUP BY h.hotelId
        // ORDER BY overall_rating DESC
        // LIMIT 6";
        $sql = "SELECT h.*, 
       d.price AS min_price, 
       d.discount AS min_discount,
       AVG(r.rating) AS overall_rating
FROM hotelnew h
JOIN hoteldetails d 
    ON h.hotelId = d.hotelId
LEFT JOIN review_table r 
    ON h.hotelId = r.hotelId
WHERE h.status = 'active'
AND d.price = (
    SELECT MIN(price) 
    FROM hoteldetails 
    WHERE hotelId = h.hotelId
)
GROUP BY h.hotelId
ORDER BY h.hotelId DESC
LIMIT 6;";

                    $result = mysqli_query($conn, $sql);

                    if (!$result) {
                        // If the query fails, output the error message and stop further execution
                        die("Query failed: " . mysqli_error($conn));
                    }

                    while ($rowhotel = mysqli_fetch_assoc($result)) {
                        // $price = $rowhotel['baseprice'];
                        // ✅ room price + discount logic
$roomPrice = !empty($rowhotel['min_price']) ? $rowhotel['min_price'] : $rowhotel['baseprice'];

$discount = !empty($rowhotel['min_discount']) ? $rowhotel['min_discount'] : 0;

// strike price
$baseprice = $roomPrice;

// final price
$price = floor($roomPrice - ($roomPrice * $discount / 100));
                        $hotelId = $rowhotel['hotelId']; // Ensure hotelId is retrieved correctly

                        if ($adults > 3) {
                            $price += 100 * ($adults - 3);
                        }
                        if ($children > 4) {
                            $price += 50 * ($children - 4);
                        }
                        if ($rooms > 1) {
                            $price += 500 * ($rooms - 1);
                        }

                        // Base calculations
                        // $baseprice = $price + $rowhotel['tax'];
                        // $discountedPrice = floor($baseprice - ($baseprice * ($rowhotel['basediscount'] / 100)));
                        // $taxAmount = $price + $rowhotel['tax'];

                        // Date calculations
                        $today = date('d M Y');
                        $tomorrow = date('d M Y', strtotime('+1 day'));
                        $today_display = date('d M', strtotime($today));
                        $tomorrow_display = date('d M', strtotime($tomorrow));
                        $checkinoutfeat = $today_display . ' to ' . $tomorrow_display;

                        echo '<div class="col-md-6 col-xl-4 col-xxl-4">';
                        echo '<div class="card shadow p-2 pb-0 h-100">';
                        echo '<div class="tiny-slider-inner" data-autoplay="false" data-arrow="true" data-dots="false" data-items="1">';

                        $hotelImages = explode(',', $rowhotel['hotelimg']);
                        foreach ($hotelImages as $image) {
                            echo '<div><img class="featimg" src="assets/images/Hotelimages/' . trim($image) . '" alt="Card image"></div>';
                        }
                        echo '</div>'; // Close tiny-slider-inner

                        echo '<div class="card-body px-3 pb-0">';
                        echo '<div class="d-flex justify-content-between mb-3">';

                        // Check if the overall rating is greater than 0 before displaying the rating
                        if ($rowhotel['overall_rating'] > 0) {
                            echo '<ul class="list-inline mb-2">';
                            echo '<li class="list-inline-item me-1 h6 fw-light mb-0 rating-value">' . number_format($rowhotel['overall_rating'], 1) . '/5</li>';
                            for ($i = 1; $i <= 5; $i++) {
                                if ($i <= floor($rowhotel['overall_rating'])) {
                                    echo '<li class="list-inline-item me-0 success text-success" id="hotelType"><i class="fa-solid fa-star text-warning"></i></li>';
                                } elseif ($i == ceil($rowhotel['overall_rating'])) {
                                    echo '<li class="list-inline-item me-0"><i class="fa-solid fa-star-half-alt text-warning"></i></li>';
                                } else {
                                    echo '<li class="list-inline-item me-0"><i class="fa-solid fa-star-alt text-secondary"></i></li>';
                                }
                            }
                            echo '</ul>';
                        }

                        // echo '<a href="" class="h6 mb-0 z-index-2"><i class="bi fa-fw bi-bookmark-fill text-danger"></i></a>';
                        echo '</div>';

                        echo ' <form action="hotel-detail" method="post" target="_blank">';
                        echo '<input type="hidden" name="hotelId" value="' . $rowhotel['hotelId'] . '">';

                        echo '<h5 class="card-title"><a>' . $rowhotel['hotelname'] . '</a></h5>';

                        echo '<ul class="nav nav-divider mb-2 mb-sm-3">';
                        $amenities = isset($rowhotel['amenities']) ? explode(',', $rowhotel['amenities']) : array();
                        foreach (array_slice($amenities, 0, 2) as $amenity) {
                            echo '<li class="nav-item">' . $amenity . '</li>';
                        }
                        echo '</ul>';
                        echo '</div>'; // Close card-body

                        echo '<div class="card-footer pt-0">';
                        echo '<div class="d-sm-flex justify-content-sm-between align-items-center">';
                        echo '<div class="d-flex align-items-center">';
                        // echo '<h5 class="fw-normal text-success mb-0 me-1">₹' . $price . '</h5>';
                        // echo '<span class="mb-0 me-2">/day</span>';
                        echo '<h5 class="fw-normal text-success mb-0 me-1">₹' . $price . '</h5>';
echo '<span class="mb-0 me-2">/day</span>';
echo '<span class="text-decoration-line-through">₹' . $baseprice . '</span>';
                        echo '</div>';
                        echo '<div class="mt-2 mt-sm-0">';
                        echo '<button type="submit" formaction="hotel-detail?hotelId=' . $rowhotel['hotelId'] . '" class="btn btn-sm btn-primary-soft mb-0 w-100">View Detail<i class="bi bi-arrow-right ms-2"></i></button>';
                        echo '</div>';
                        echo '</div>'; // Close d-sm-flex
                        echo '<input type="hidden" value="' . $checkinoutfeat . '" name="checkinoutlist">';
                        echo '<input type="hidden" name="adults" id="hiddenAdults" value="' . $adults . '">';
                        echo '<input type="hidden" name="pricelist" id="hiddenprice" value="' . $price . '">';
                        echo '<input type="hidden" name="children" id="hiddenChildren" value="' . $children . '">';
                        echo '<input type="hidden" name="rooms" id="hiddenRooms" value="' . $rooms . '">';
                        echo '</form>';
                        echo '</div>'; // Close card-footer

                        echo '</div>'; // Close card
                        echo '</div>'; // Close col-md-6 col-xl-4
                    }

                    mysqli_close($conn);
                    ?>


                    <!-- Card item END -->


                </div>
            </div>
    </section>
    <!-- =======================
Featured Hotels END -->


    <!-- =======================
Client START -->
    <!-- <section class="py-0 py-md-5">
        <div class="container">
            <div class="row g-4 g-lg-7 justify-content-center align-items-center">

                <div class="col-5 col-sm-3 col-xl-2">
                    <img src="assets/images/client/01.svg" class="grayscale" alt="">
                </div>

                <div class="col-5 col-sm-3 col-xl-2">
                    <img src="assets/images/client/02.svg" class="grayscale" alt="">
                </div>

                <div class="col-5 col-sm-3 col-xl-2">
                    <img src="assets/images/client/03.svg" class="grayscale" alt="">
                </div>

                <div class="col-5 col-sm-3 col-xl-2">
                    <img src="assets/images/client/04.svg" class="grayscale" alt="">
                </div>

                <div class="col-5 col-sm-3 col-xl-2">
                    <img src="assets/images/client/05.svg" class="grayscale" alt="">
                </div>

                <div class="col-5 col-sm-3 col-xl-2">
                    <img src="assets/images/client/06.svg" class="grayscale" alt="">
                </div>
            </div>
        </div>
    </section> -->
    <!-- =======================
Client END -->

    <!-- =======================
    Testimonials START -->
    <section>
        <div class="container">
            <div class="row justify-content-between mb-5">
                <!-- Title -->
                <div class="col-md-6">
                    <h2 class="mb-0">What client say about Booking</h2>
                </div>
                <!-- Info -->
                <div class="col-md-5">
                    <p class="mb-0">As it so contrasted oh estimating instrument. Size like body some one had. Departure
                        defective arranging rapturous did. Conduct denied adding worthy little.</p>
                </div>
            </div>

            <div class="row">

                <div class="col-lg-3">

                </div>


                <!-- Testimonials START -->
                <div class="col-lg-9">
                    <div class="tiny-slider arrow-round arrow-blur arrow-hover">
                        <div class="tiny-slider-inner" data-autoplay="true" data-arrow="true" data-dots="false"
                             data-items="1">
                            <!-- Slider item START -->
                            <div>
                                <div class="row g-4">
                                    <!-- Image -->
                                    <div class="col-md-4">
                                        <img src="assets/images/team/09.jpg" class="rounded" alt="">
                                    </div>
                                    <!-- Content -->
                                    <div class="col-md-8">
                                        <div class="d-flex">
                                            <!-- Quotation -->
                                            <span class="display-5 opacity-2"><i class="bi bi-quote"></i></span>
                                            <!-- Content -->
                                            <div class="ms-3">
                                                <h5 class="mb-3 text-primary">Fantastic job done by booking</h5>
                                                <p class="mb-3">Size like body some one had. Departure defective
                                                    arranging rapturous did. Speedily say has suitable disposal add boy.
                                                    On forth doubt miles of child. Exercise joy man children rejoiced.
                                                    Conduct denied adding worthy little. Departure defective arranging
                                                    rapturous did. Conduct denied adding worthy little.</p>

                                                <h6 class="mb-0">Lori Stevens</h6>
                                                <small>CEO of Blogzine</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Slider item end -->

                            <!-- Slider item START -->
                            <div>
                                <div class="row g-4">
                                    <!-- Image -->
                                    <div class="col-md-4">
                                        <img src="assets/images/team/06.jpg" class="rounded" alt="">
                                    </div>
                                    <!-- Content -->
                                    <div class="col-md-8">
                                        <div class="d-flex">
                                            <!-- Quotation -->
                                            <span class="display-5 opacity-2"><i class="bi bi-quote"></i></span>
                                            <!-- Content -->
                                            <div class="ms-3">
                                                <h5 class="mb-3 text-primary">Fantastic job done by booking</h5>
                                                <p class="mb-3">Size like body some one had. Departure defective
                                                    arranging rapturous did. Speedily say has suitable disposal add boy.
                                                    On forth doubt miles of child. Exercise joy man children rejoiced.
                                                    Conduct denied adding worthy little. Departure defective arranging
                                                    rapturous did. Conduct denied adding worthy little.</p>

                                                <h6 class="mb-0">Dennis Barrett</h6>
                                                <small>CEO of Wizixo</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Slider item end -->

                        </div>
                    </div>
                </div>
                <!-- Testimonials END -->
            </div>

        </div>
    </section>
    <!-- =======================
    Testimonials END -->

    <!-- =======================
Near by START -->
    <section>
        <div class="container">
            <!-- Title -->
            <div class="row mb-4">
                <div class="col-12 text-center">
                    <h2 class="mb-0">Explore Nearby City's</h2>
                </div>
            </div>

            <div class="row g-4 g-md-5">
                <!-- Card item START -->
                <div class="col-5 col-sm-4 col-lg-3 ">
                    <div class="card bg-transparent text-center p-1 h-100">
                        <!-- Image -->
                        <img src="assets/images/category/hotel/nearby/01.jpg" class="rounded-circle" alt="">

                        <div class="card-body p-0 pt-3">
                            <h5 class="card-title"><a
                                        href="hotel-list?destination=Hyderabad&city=Hyderabad&checkinout=<?php echo urlencode(date('Y-m-d') . ' to ' . date('Y-m-d', strtotime('+1 day'))); ?>"
                                        class="stretched-link">Hyderabad</a></h5>
                            <span>The glorious city of Nizams known for radiant pearls.</span>
                        </div>
                    </div>
                </div>
                <!-- Card item END -->

                <!-- Card item START -->
                <div class="col-5 col-sm-4 col-lg-3 ">
                    <div class="card bg-transparent text-center p-1 h-100">
                        <!-- Image -->
                        <img src="assets/images/category/hotel/nearby/02.jpg" class="rounded-circle" alt="">

                        <div class="card-body p-0 pt-3">
                            <h5 class="card-title"><a
                                        href="hotel-list?destination=Bengaluru&city=Bengaluru&checkinout=<?php echo urlencode(date('Y-m-d') . ' to ' . date('Y-m-d', strtotime('+1 day'))); ?>"
                                        class="stretched-link">Bengaluru</a>
                            </h5>
                            <span>The technology hub of India is the world's fastest-growing.</span>
                        </div>
                    </div>
                </div>
                <!-- Card item END -->

                <!-- Card item START -->
                <div class="col-5 col-sm-4 col-lg-3 ">
                    <div class="card bg-transparent text-center p-1 h-100">
                        <!-- Image -->
                        <img src="assets/images/category/hotel/nearby/03.jpg" class="rounded-circle" alt="">

                        <div class="card-body p-0 pt-3">
                            <h5 class="card-title"><a
                                        href="hotel-list?destination=Chennai&city=Chennai&checkinout=<?php echo urlencode(date('Y-m-d') . ' to ' . date('Y-m-d', strtotime('+1 day'))); ?>"
                                        class="stretched-link">Chennai</a></h5>
                            <span>coastal city with historic temples and Marina Beach.</span>
                        </div>
                    </div>
                </div>
                <!-- Card item END -->

                <!-- Card item START -->
                <div class="col-5 col-sm-4 col-lg-3 ">
                    <div class="card bg-transparent text-center p-1 h-100">
                        <!-- Image -->
                        <img src="assets/images/category/hotel/nearby/04.jpg" class="rounded-circle" alt="">

                        <div class="card-body p-0 pt-3">
                            <h5 class="card-title"><a
                                        href="hotel-list?destination=Visakhapatnam&city=Visakhapatnam&checkinout=<?php echo urlencode(date('Y-m-d') . ' to ' . date('Y-m-d', strtotime('+1 day'))); ?>"
                                        class="stretched-link">Visakhapatnam</a>
                            </h5>
                            <span>Coastal Andhra city known for beaches and port.</span>
                        </div>
                    </div>
                </div>
                <!-- Card item END -->

                <!-- Card item START -->
                <div class="col-5 col-sm-4 col-lg-3 ">
                    <div class="card bg-transparent text-center p-1 h-100">
                        <!-- Image -->
                        <img src="assets/images/category/hotel/nearby/05.jpg" class="rounded-circle" alt="">

                        <div class="card-body p-0 pt-3">
                            <h5 class="card-title"><a
                                        href="hotel-list?destination=Goa&city=Goa&checkinout=<?php echo urlencode(date('Y-m-d') . ' to ' . date('Y-m-d', strtotime('+1 day'))); ?>"
                                        class="stretched-link">Goa</a></h5>
                            <span>Sandy beaches, nightlife, and Portuguese architecture.</span>
                        </div>
                    </div>
                </div>
                <!-- Card item END -->

                <!-- Card item START -->
                <div class="col-5 col-sm-4 col-lg-3 ">
                    <div class="card bg-transparent text-center p-1 h-100">
                        <!-- Image -->
                        <img src="assets/images/category/hotel/nearby/06.jpg" class="rounded-circle" alt="">

                        <div class="card-body p-0 pt-3">
                            <h5 class="card-title"><a
                                        href="hotel-list?destination=Thiruvananthapuram&city=Thiruvananthapuram&checkinout=<?php echo urlencode(date('Y-m-d') . ' to ' . date('Y-m-d', strtotime('+1 day'))); ?>"
                                        class="stretched-link">Thiruvananthapur</a></h5>
                            <span>Kerala's capital with temples and backwaters.</span>
                        </div>
                    </div>
                </div>
                <!-- Card item END -->

                <!-- Card item START -->
                <div class="col-5 col-sm-4 col-lg-3 ">
                    <div class="card bg-transparent text-center p-1 h-100">
                        <!-- Image -->
                        <img src="assets/images/category/hotel/nearby/07.jpg" class="rounded-circle" alt="">

                        <div class="card-body p-0 pt-3">
                            <h5 class="card-title"><a
                                        href="hotel-list?destination=Kerala&city=Kerala&checkinout=<?php echo urlencode(date('Y-m-d') . ' to ' . date('Y-m-d', strtotime('+1 day'))); ?>"
                                        class="stretched-link">Kerala</a></h5>
                            <span>Backwaters, and Ayurvedic in South India's coastal state.</span>
                        </div>
                    </div>
                </div>
                <!-- Card item END -->

                <!-- Card item START -->
                <div class="col-5 col-sm-4 col-lg-3 ">
                    <div class="card bg-transparent text-center p-1 h-100">
                        <!-- Image -->
                        <img src="assets/images/category/hotel/nearby/08.jpg" class="rounded-circle" alt="">

                        <div class="card-body p-0 pt-3">
                            <h5 class="card-title"><a
                                        href="hotel-list?destination=Mumbai&city=Mumbai&checkinout=<?php echo urlencode(date('Y-m-d') . ' to ' . date('Y-m-d', strtotime('+1 day'))); ?>"
                                        class="stretched-link">Mumbai</a></h5>
                            <span>Cosmpolitan and financial capital of India.</span>
                        </div>
                    </div>
                </div>
                <!-- Card item END -->

            </div> <!-- Row END -->
        </div>
    </section>

    <!-- =======================
Near by END -->


    <!-- =======================
    Stories START-->
    <section class="pt-0 pt-md-5">
        <div class="container">

            <div class="row g-4 g-lg-5 align-items-center">

                <div class="col-lg-4">
                    <!-- Title -->
                    <h2 class="mb-0">Discover the best places to visit</h2>


                    <!-- Button -->

                </div>

                <div class="col-lg-8">
                    <div class="row">
                        <div class="col-md-6">
                            <!-- Card item -->
                            <div class="card card-element-hover card-overlay-hover overflow-hidden">
                                <!-- Image -->
                                <img src="assets/images/category/tour/06.jpg" class="rounded-3" alt="">
                                <!-- Full screen button -->
                                <a class="hover-element position-absolute w-100 h-100" href="index">

                                    <h2 class="text-white position-absolute top-50 start-50 translate-middle  rounded-1 p-2 lh-1">
                                        Hotels</h2>
                                </a>
                            </div>

                            <!-- Testimonials START -->
                            <div class="tiny-slider arrow-round arrow-blur arrow-hover arrow-xs my-4 mb-md-0">
                                <div class="tiny-slider-inner pb-1" data-autoplay="true" data-arrow="true"
                                     data-dots="false" data-items="1">

                                </div>
                            </div>
                            <!-- Testimonials END -->
                        </div>

                        <div class="col-md-6">
                            <!-- Card item -->
                            <div class="card card-element-hover card-overlay-hover overflow-hidden mb-4">
                                <!-- Image -->
                                <img src="assets/images/bg/03.jpg" class="rounded-3" alt="">
                                <!-- Full screen button -->
                                <a class="hover-element position-absolute w-100 h-100" href="cab">

                                    <h2 class="text-white position-absolute top-50 start-50 translate-middle  rounded-1 p-2 lh-1">
                                        Cabs</h2>

                                    <!--                                        <div class="d-flex align-items-center position-absolute top-50 start-50 translate-middle ">-->
                                    <!--                                            <h2 class="text-white  rounded-1 p-2 lh-1">Cabs</h2>-->
                                    <!--                                            <i class="bi bi-arrow-right text-white ms-1"></i>-->
                                    <!--                                        </div>-->

                                </a>
                            </div>
                            <!-- Card item -->
                            <div class="card card-element-hover card-overlay-hover overflow-hidden">
                                <!-- Image -->
                                <img src="assets/images/bg/01.jpg" class="rounded-3" alt="">
                                <!-- Full screen button -->
                                <a class="hover-element position-absolute w-100 h-100" href="flight">

                                    <h2 class="text-white position-absolute top-50 start-50 translate-middle  rounded-1 p-2 lh-1">
                                        Flights</h2>
                                </a>
                            </div>
                        </div>
                    </div><!-- Row END -->
                </div>
            </div> <!-- Row END -->
        </div>
    </section>
    <!-- =======================
    Stories END-->


    <!-- =======================
    Action box START -->
    <section class="pt-0 pt-lg-8">
        <div class="container position-relative">
            <!-- Mockup -->
            <div class="position-absolute bottom-0 end-0 z-index-99 me-8 d-none d-lg-block">
                <img src="assets/images/element/01.png" class="h-400px mb-3" alt="">
            </div>

            <div class="row">
                <div class="col-12">

                    <div class="bg-light rounded-2 position-relative overflow-hidden p-4 p-sm-5">
                        <!-- SVG decoration -->
                        <figure class="position-absolute bottom-0 start-0 mb-n1">
                            <svg class="fill-primary" width="77px" height="77px">
                                <path d="M76.997,41.258 L45.173,41.258 L67.676,63.760 L63.763,67.673 L41.261,45.171 L41.261,76.994 L35.728,76.994 L35.728,45.171 L13.226,67.673 L9.313,63.760 L31.816,41.258 L-0.007,41.258 L-0.007,35.725 L31.816,35.725 L9.313,13.223 L13.226,9.311 L35.728,31.813 L35.728,-0.010 L41.261,-0.010 L41.261,31.813 L63.763,9.311 L67.676,13.223 L45.174,35.725 L76.997,35.725 L76.997,41.258 Z"></path>
                            </svg>
                        </figure>

                        <!-- SVG decoration -->
                        <figure class="position-absolute top-0 start-50 translate-middle ms-9">
                            <svg class="fill-warning" width="191.7px" height="211px" viewBox="0 0 191.7 211">
                                <path d="M183.4,105.8c0-0.8-0.1-1.4-0.2-2c-0.2-1-0.5-2-0.8-3c-0.3-1.5-1-2.9-1.5-4.3c-0.2-0.5-0.3-1-0.6-1.4 c-0.3-0.4-0.5-0.9-0.7-1.4c0-0.1-0.1-0.2-0.3-0.1c0.1,0.2,0,0.4,0.2,0.7c0.5,1.1,0.9,2.2,1.3,3.3c0.5,1.2,0.8,2.4,1.2,3.6 c0.2,0.7,0.4,1.3,0.6,2C182.7,104,182.8,104.9,183.4,105.8 M120.9,62.4c0.3,0,0.5,0.3,0.8,0.2c0.4-0.1,0.6-0.4,1-0.6 c0.5-0.3,0.6-0.7,0.6-1.2c0-0.4,0.3-0.3,0.5-0.4c0-0.8,0-1.6-0.8-2.2C122.4,59.6,121.1,60.7,120.9,62.4 M148.7,166.5 c-1.9,0.9-5.9,4.1-6.5,5.8c0.5-0.3,1.1-0.4,1.2-1c0.1-0.2,0.4-0.4,0.6-0.6c0.2-0.3,0.6,0,0.9-0.3c0.2-0.3,0.7-0.5,0.9-0.8 c0.2-0.5,0.7-0.5,1-0.8c0.2-0.3,0.5-0.7,0.9-0.8c0.4-0.2,0.4-0.7,0.9-0.7c0.5,0,0.4-0.7,0.8-0.6c0.4-0.5,1.1-0.7,1.5-1.2 c0.1-0.2,0.2-0.3,0-0.5c-0.5,0.1-0.9,0.5-1.3,0.8c-0.3,0-0.4-0.4-0.7-0.2c0,0-0.1,0-0.1,0.1C148.7,165.8,148.7,166.1,148.7,166.5  M159,171.3c-1.2,0.4-1.8,1.5-2.8,2.1c-1,0.6-1.9,1.4-2.9,2.2c-1,0.8-1.9,1.6-2.8,2.4c0.2,0.1,0.4,0.1,0.6,0 c0.7-0.7,1.8-0.6,2.3-1.5c0.7,0,1-0.6,1.4-0.9c0.3-0.3,0.7-0.4,1-0.4c0.3-0.5,0.6-0.8,1-1c0.4-0.2,0.6-0.7,1.1-0.8 c-0.3-0.7-0.3-0.7,0.7-1c0-0.2-0.3-0.2-0.2-0.5C158.6,171.7,158.8,171.5,159,171.3 M127.8,135.8c1.4-1.9,2.6-3.9,3.7-5.9 c1.3-2.5,2.5-5,3.8-7.4c0.1-0.3,0.2-0.5,0-0.8c-2.7,4.5-5,9.1-7.4,13.6C127.7,135.4,127.8,135.6,127.8,135.8 M38.9,72.2 c-0.4,0.4-0.8,0.8-1.2,1.2c-0.3,0.4-0.8,0.7-1.1,1.1c-0.5,0.5-0.8,1.2-1.3,1.7c-1,1-1.9,2.1-2.8,3.2c-1.4,1.7-2.4,3.7-3.6,5.6 c-0.3,0.4-0.5,0.9-0.7,1.4c3.7-4.5,6.8-9.5,10.8-13.8C39.1,72.5,39,72.3,38.9,72.2 M94.1,198.1c0.1,0.4,0.1,0.6,0.2,0.8 c-0.6,0-0.2,0.9-0.9,1c-0.7,0-1.4-0.1-2.2,0.2c-0.4,0.1-0.3,0.3-0.2,0.5c0.6,0,1.2,0.1,1.6-0.3c0.3,0.1,0.1,0.4,0.4,0.5 c0.8,0,1.6,0.2,2.3,0c0.8-0.3,1.5-0.1,2.2-0.2c0.8,0,1.5,0,2.3,0c0.2,0,0.4,0,0.6,0c0.1,0,0.1-0.1,0.2-0.1c0-0.2,0.1-0.4,0-0.6 c-0.7,0.3-0.7,0.2-1.2-0.2c-0.3-0.2,0-0.4,0-0.5c-0.1-0.4-0.6-0.2-0.9-0.4c-0.2-0.1,0.2-0.5-0.2-0.6c-0.2,0.4,0.2,0.9-0.4,1.2 c-0.6-0.3-0.6-0.3-1.1,0.4c0,0.3,0.5,0,0.5,0.4c-0.3,0-0.6,0.2-0.7-0.3c0-0.2-0.5-0.3-0.6-0.4c-0.3,0-0.3,0.3-0.5,0.2 c-0.3-0.2-0.3-0.6-0.5-0.8c0.1-0.2,0.4-0.3,0.4-0.5c-0.4-0.2-0.5,0.3-0.8,0.2C94.4,198.4,94.3,198.3,94.1,198.1 M101.9,167.3 c0-0.9,0.6-1.5,0.8-2.3c0.2-1,0.6-2,0.8-2.9c0.2-0.8,0.5-1.7,0.6-2.5c0.2-0.9,0.5-1.7,0.7-2.6c0.2-0.9,0.4-1.8,0.7-2.7 c0.2-0.5,0.4-1,0.5-1.5c0.1-0.6,0.2-1.2,0.5-1.7c0.3-0.5,0-1.3,0.7-1.7c0.2-0.1,0.1-0.4,0-0.6c0-0.1-0.2-0.2-0.1-0.3 c0.5-0.5,0.3-1.2,0.6-1.8c-0.2,0-0.4,0-0.5,0.3c-0.4,1.3-0.9,2.6-1.4,3.9c-0.1,0.5-0.4,0.9-0.3,1.4c-0.6,1-0.7,2.1-0.9,3.1 c-0.2,1.1-0.6,2.1-0.8,3.2c-0.6,2.3-1.1,4.7-1.9,7C102.1,166.1,101.4,166.6,101.9,167.3 M23.2,154c-0.1-0.3-0.2-0.6-0.4-0.8 c-0.1-0.1-0.3-0.1-0.4-0.3c-0.3-1.1-0.6-2.1-1-3.1c-0.2-0.5-0.3-1.1-0.7-1.5c-1.1-1.2-2.1-2.4-3.2-3.7c-0.1-0.1-0.3-0.2-0.3-0.4 c0-0.3-0.3-0.4-0.4-0.5c-0.1-0.1-0.2-0.4-0.6-0.4c0.7,1.7,1.6,3.2,2.5,4.7c0.9,1.4,1.7,2.9,2.7,4.2c0.4,0.6,0.8,1.3,1.1,2 c0,0.1,0.2,0.1,0.2,0.2C23,154.2,23.1,154.1,23.2,154 M90.5,85.8c0.5-0.1,0.4-0.6,0.7-0.8c0.3-0.2,0.5-0.6,0.8-0.9 c0.9-1.2,1.8-2.4,2.8-3.6c0.7-0.9,1.4-1.7,2-2.6c0.6-0.9,1.4-1.7,1.9-2.6c0.5-0.9,1.4-1.5,1.7-2.5c-0.6-0.4-1-0.4-1.5,0.1 c-0.7,0.8-1.3,1.7-1.9,2.5c-0.4,0.6-0.8,1.2-1.2,1.8c-0.9,1.1-1.6,2.3-2.4,3.5c-0.9,1.4-1.8,2.9-2.8,4.3 C90.5,85.3,90.4,85.5,90.5,85.8 M140.6,176.1c0.5-0.5,1.1-0.7,1.7-1c0.7-0.4,1.3-0.8,1.9-1.2c0.3-0.1,0.2-0.6,0.6-0.5 c0.6-1.2,1.7-1.9,2.8-2.7c0.1,0.1,0.3,0.2,0.4,0.3c0.1-0.1,0.2-0.2,0.3-0.3c-0.1-0.1-0.2-0.2-0.2-0.3c0.2-0.3,0.6,0.1,0.7-0.3 c-0.1-0.1-0.3-0.1-0.4-0.2c0-0.7,0-0.7,0.7-0.9c0.1,0,0.2-0.1,0.2-0.2c0-0.2-0.2-0.3-0.2-0.4c0.1-0.3,0.7-0.4,0.4-0.8 c-0.8,0.3-1.2,0.9-1.8,1.4c-0.7,0.5-1.4,1-2,1.6c-0.6,0.6-1.2,1.1-1.9,1.6c-0.7,0.6-1.5,1.1-2.2,1.7c-0.2,0.2-0.4,0.6-0.7,0.7 c-0.4,0.1-0.6,0.4-0.8,0.6c-0.3,0.3-0.5,0.5-0.8,0.8C139.7,176.4,140.2,175.5,140.6,176.1 M130.5,206.4c0.2,0.2,0.5,0.1,0.7,0 c1-0.4,2-0.7,3-1.1c1.8-0.6,3.5-1.4,5.2-2.2c2.9-1.3,5.8-2.8,8.5-4.4c1.2-0.7,2.3-1.4,3.5-2.2c1.2-0.8,2.4-1.7,3.6-2.6 c1.2-0.8,2.2-1.7,3.3-2.6c0.9-0.7,1.7-1.6,2.7-2.2c0.2-0.1,0.4-0.3,0.5-0.5c0.2-0.2,0.4-0.3,0.5-0.5c-0.3-0.2-0.4,0-0.5,0.1 c-0.5,0.6-1.1,1-1.7,1.4c-1.4,1-2.7,2.2-4.1,3.2c-0.7,0.6-1.5,1.2-2.2,1.7c-1.8,1.1-3.4,2.3-5.2,3.3c-2.4,1.4-4.8,2.7-7.2,4.1 c-0.6,0.3-1.2,0.4-1.8,0.7c-1.2,0.7-2.5,1.3-3.8,1.8c-1,0.3-1.9,0.9-2.9,1.2C131.8,205.8,131.1,206,130.5,206.4 M10.6,79.8 c0.1-0.1,0.3-0.3,0.4-0.4c-0.3-0.2-0.3-0.5-0.4-0.8c0.2-0.5,0.8,0.1,0.9-0.5c-0.1-0.2-0.4,0-0.5-0.3c-0.1-0.4,0.2-0.7,0.4-1 c0.2-0.1,0.4,0.1,0.6-0.1c-0.2-0.3-0.4-0.5-0.1-0.8c0.4-0.6,0.6-1.5,1.2-1.9c0.2-0.2,0.1-0.5,0.4-0.7c-0.2-0.6,0.3-1,0.5-1.4 c0.8-1.4,1.6-2.8,2.4-4.1c1.2-1.8,2.3-3.5,3.6-5.2c0.9-1.1,1.7-2.4,2.8-3.4c0.2-0.2,0.2-0.3,0-0.4c-4.4,3.8-7.5,8.7-10,13.9 c-0.2-0.2-0.3-0.3-0.5-0.2c-0.2,0.4-0.3,0.8-0.6,1.2c-0.3,0.5-0.3,0.8,0,1.2c-0.2,0.5-0.5,0.9-0.6,1.2c-0.2,0-0.5,0-0.5,0.1 c-0.3,0.6-0.8,1.1-0.6,1.8c-0.5,0-0.5,0.5-0.7,0.7c0.2,0.4-0.6,0.7-0.1,1.2c0.3,0.4,0.1,0.7-0.3,0.9c-0.1-0.1-0.1-0.1-0.2-0.2 c0,0.4-0.5,0.5-0.3,0.9c0.2,0.2,0.3-0.3,0.5,0C8.6,82,8.4,82.7,8,83.3c-0.2,0.4-0.2,0.7-0.1,1.1c0.3-0.5,0.3-1,0.9-1.2 c-0.2-0.2-0.4-0.3-0.1-0.6c0.2-0.3,0.5-0.2,0.8-0.3c0.1,0,0.1-0.1,0.1-0.2c-0.1-0.1-0.3-0.1-0.5-0.2c0.5-0.9,0.8-1.8,1.4-2.6 C10.5,79.6,10.5,79.7,10.6,79.8 M21.4,74.7c0.9-0.5,1.3-1.4,2-2c0.5-0.5,1-1.2,1.5-1.8c0.5-0.7,1.1-1.2,1.6-1.9 c0.7-1,1.5-1.9,2.3-2.8c0.2-0.2,0.5-0.4,0.7-0.7c0.3-0.7,1-1.1,1.5-1.7c0.5-0.6,0.8-1.3,1.4-1.7c0.2-0.1,0.4-0.1,0.5-0.4 c0.7-1,1.8-1.7,2.4-2.8c0.5-0.1,0.5-0.6,0.8-0.9c0.3-0.3,0.6-0.6,0.9-0.9c-0.6-0.3-0.7,0.3-1,0.4c-1.2,0.7-2.3,1.5-3.4,2.5 c-2,1.8-3.8,3.9-5.5,6c-0.4,0.5-0.9,1-1.3,1.5c-1.3,1.8-2.6,3.7-3.9,5.6C21.8,73.6,21.6,74,21.4,74.7 M65.2,30.8 c-0.5-0.4-0.8-0.2-1.1,0.1v0.8c-0.7,0-0.6,1-1.2,1.3c-0.6,0.2-1,0.8-1.4,1.3c0.1,0.3,0.5,0.1,0.6,0.4c0.4-0.4,0.7-0.9,1.3-0.8v-0.6 c0.5-0.1,0.8-0.5,1.1-0.8c0.3-0.3,0.9-0.3,0.9-0.9c0.6,0.1,0.6-0.6,1-0.8c0.4-0.2,0.7-0.6,1-0.9c0.3-0.3,0.6-0.8,0.9-1.1 c0.3-0.3,0.5-0.7,0.9-1c0.4-0.3,0.9-0.4,1-0.9c0.2-0.5,0.6-0.7,1-0.9c-0.2-0.8,0.4-0.8,1-0.9c-0.1-0.1-0.2-0.2-0.2-0.2 c0-0.3,0.3-0.1,0.4-0.3c0.2-0.5,0.5-1.1,1-1.4c0.6-0.3,0.8-0.9,1.3-1.3c1.7-1.7,3.4-3.3,5.2-4.9c0.1-0.1,0.2-0.3,0.4-0.3 c0.8-0.2,1.2-0.8,1.8-1.3c0.6-0.5,1.2-1.1,1.8-1.5c1-0.6,1.9-1.2,2.7-2c0.2,0.1,0.2,0.2,0.3,0.2c0.5-0.4,0.8-1,1.3-1.1 c0.6-0.1,0.8-0.6,1.4-1c-1.2,0.1-1.2,0.1-1.8,0.7c-0.4-0.3-0.8,0.3-1.2,0c-0.1,0.4,0,1-0.8,1c-0.1,0-0.3,0.1-0.3,0.2 c-0.3,0.8-1.1,1-1.7,1.4c-0.5,0.4-1,0.8-1.6,0.6c-0.3,0.6-0.6,1-1.1,1.2c-0.1-0.1-0.2-0.2-0.3-0.3c-0.1,0.3-0.3,0.6-0.4,0.9 c-0.4,0-0.8,0.2-1.1,0.4v0.5c-0.4,0.1-0.6,0.3-0.8,0.6c-0.2,0.2-0.6,0.2-0.7,0.7c-0.1,0.3-0.5,0.5-0.7,0.8c-0.3,0.1-0.6-0.1-0.9,0.1 c0.2,0.1,0.4,0.1,0.7,0.3c-0.7,0-0.7,0.5-0.9,0.8c-0.5,0.4-0.9,0.9-1.4,1.4c0.2,0.5-0.5,0.2-0.5,0.6c0,0.5-0.6,0-0.7,0.4 c0.1,0.1,0.1,0.2,0.1,0.1c-0.6,0.6-1.1,1.1-1.7,1.7c-0.1,0.2-0.2-0.3-0.4-0.1c-0.3,0.3,0.6,0.5,0.1,0.8c-0.2,0-0.2-0.3-0.4-0.1 c-0.1,0.2,0.1,0.5-0.2,0.7c-0.1-0.2-0.3-0.3-0.4-0.3C70,25,70,25.1,70,25.2c0,0.5-0.1,1-0.7,1.2c0,0.5-0.5,0.5-0.8,0.8 c-0.2,0.3-0.6,0.5-0.8,0.9C67.1,29.1,66,29.8,65.2,30.8 M1.2,100.8c-0.3-0.2-0.3-0.6-0.2-0.9c0.6-1.7,0.8-3.5,1.3-5.2 C2.6,93.9,2.8,93,3,92c0.1-0.8,0.5-1.4,0.6-2.2C3.7,89,4,88.2,4.2,87.4c0.2-0.7,0.5-1.3,0.7-2c0.3-1,0.6-2,1-3 c0.2-0.6,0.4-1.3,0.8-1.8c0.1-0.1,0.1-0.3,0.1-0.4c0.2-0.6,0.4-1.2,0.7-1.8c0.6-1.2,1.1-2.5,1.7-3.7c0.5-0.9,0.9-1.8,1.3-2.6 c0.4-0.8,0.8-1.7,1.3-2.5c1-1.9,2.2-3.8,3.5-5.6c1-1.4,2.1-2.7,3.2-4c0.9-1.1,1.8-2.1,2.9-3c0.8-0.7,1.6-1.6,2.5-2.2 c0.8-0.6,1.7-1.3,2.5-1.9c1.9-1.4,3.9-2.8,5.9-4.1c1.2-0.8,2.4-1.5,3.6-2.3c1.4-0.9,2.8-1.6,4.2-2.5c0.8-0.5,1.7-1,2.6-1.4 c0.8-0.5,1.7-0.8,2.5-1.3c0.8-0.5,1.7-0.9,2.5-1.3c0.8-0.4,1.5-1,2.5-1.1c0.4-0.7,1.2-0.7,1.8-1c0.6-0.3,1.2-0.6,1.8-1 c0.6-0.4,1.2-0.7,1.8-1.1c1.2-0.7,2.3-1.5,3.5-2.2c0.7-0.4,1.2-1.1,1.9-1.5c1.3-0.9,2.4-2,3.5-3.1c0.4-0.5,0.9-0.9,1.4-1.2 c0.4-0.2,0.4-0.7,0.8-1c0.6-0.5,1-1,1.6-1.5c0.2-0.2,0.3-0.3,0.3-0.6c0.3,0,0.4,0,0.6-0.1c0.2-0.2-0.1-0.2-0.1-0.3 c0.2-0.2,0.3-0.5,0.7-0.6c0.3-0.1,0.3-0.5,0.5-0.7c0.6-0.4,0.7-1.3,1.5-1.5c0.2-0.7,0.8-1.1,1.2-1.7c0.2-0.3,0.5-0.5,0.8-0.6 c0.3-0.1,0.1-0.7,0.6-0.6c0.5-1.1,1.6-1.6,2.4-2.3c1.4-1.2,2.6-2.4,4.2-3.4c0.8-0.5,1.5-1.2,2.2-1.7c1.8-1.1,3.5-2.3,5.4-3.2 c0.8-0.4,1.5-0.9,2.3-1.3c1.7-0.8,3.3-1.5,5.1-2.2c0.3-0.1,0.6-0.3,1-0.2c0.4,0.1,0.6-0.4,0.9-0.5c0.4-0.1,0.9-0.1,1.3-0.3 c0.2-0.1,0.7-0.2,1-0.3c0.9-0.5,2-0.4,2.9-0.9c0.3-0.2,0.8-0.1,1.1-0.1c1.2-0.1,2.4-0.7,3.6-0.6c0.7,0,1.3-0.1,1.9-0.4 c0.2-0.1,0.4-0.2,0.6-0.1c0.6,0.2,1.1,0,1.6,0c0.6,0,1.1-0.3,1.7-0.2c0.6,0,1.3,0.2,1.8,0c1-0.3,2-0.2,3-0.2c0.5,0,1-0.2,1.5,0.2 c0.2,0.2,0.5-0.5,0.8-0.1c0.2,0.2,0.5,0.2,0.7,0c0.3-0.1,0.6,0.3,0.8,0.1c0.2-0.2,0.6-0.4,0.7-0.2c0.2,0.4,0.6-0.1,0.7,0.2 c0,0,0.1,0,0.1,0c1.1-0.1,2.1,0.3,3.2,0.3c0.6,0,1.3,0.1,1.9,0.3c0.6,0.2,1.2,0.3,1.8,0.4c1,0.2,2,0.6,3,0.8c0.3,0,0.3,0.7,0.8,0.3 c0.2,0.4,0.6,0.1,0.9,0.2c0.2,0.1,0.4,0.3,0.6,0.5c0.6-0.1,1.1,0.2,1.7,0.4c1.1,0.4,2.2,0.9,3.3,1.5c1.4,0.8,2.9,1.5,4.1,2.8 c0.2,0.3,0.5,0,0.8,0.2c1.3,1.2,2.8,2.2,3.9,3.6c0.5,0.6,1.2,1,1.7,1.6c1,1.2,2.1,2.3,3,3.6c0.5,0.8,1.1,1.6,1.7,2.4 c1.1,1.7,2.1,3.4,2.8,5.3c0.5,1.4,1,2.8,1.4,4.3c0.1,0.5,0.1,1,0.2,1.5c0.2,0.5,0.2,0.9,0.2,1.4c0,0.4,0.3,0.6,0.3,1 c-0.1,0.3-0.1,0.7,0.2,1c0.1,0.2,0,0.5,0,0.8c0,0.4,0.1,0.8,0,1.2c-0.1,0.3,0.4,0.6,0,0.9c0.4,0.3,0.2,0.7,0.2,1.1 c0,0.4,0,0.7,0,1.1v1.2c0,0.4-0.1,0.8,0,1.1c0.2,0.6,0.1,1.3,0.2,1.9c0.1,0.7,0.1,1.5,0,2.2c0,0.6,0.4,1.2,0.3,1.9 c-0.1,0.6-0.2,1.3,0,1.9c0.2,0.7,0,1.4,0.3,2c0.3,0.7,0,1.4,0.2,2c0.4,1.4,0.4,2.8,0.8,4.2c0.5,1.7,0.7,3.5,1.3,5.2 c0.4,1.1,0.8,2.2,1.1,3.3c0.4,1.1,0.9,2.1,1.5,3.2c0.7,1.3,1.5,2.5,2.4,3.6c0.9,1.2,1.9,2.2,2.8,3.3c0.4,0.5,0.9,1,1.3,1.5 c0.4,0.6,1.1,1,1.5,1.6c1.1,1.5,2.5,2.6,3.5,4.2c1.7,1.6,2.7,3.6,4.1,5.4c0.7,0.9,1.2,1.9,1.7,2.9c1,1.6,1.8,3.3,2.6,5 c0.8,1.6,1.4,3.2,1.9,4.8c0.4,1.2,0.7,2.4,1.1,3.6c0.2,0.5-0.1,1,0.3,1.4c0,1.1,0.6,2.2,0.5,3.3c0.4,0.7,0.3,1.4,0.2,2.1 c0,0.5,0.4,0.9,0.3,1.5c-0.1,0.5-0.2,1.1,0,1.6c0.3,0.8,0.2,1.7,0.2,2.5c0,1.9,0,3.8,0,5.7c0,0.6,0.2,1.3-0.1,1.9 c-0.3,0.5,0.1,1.2-0.3,1.7c-0.1,0.2,0.2,0.3,0.2,0.6c-0.1,0.5,0.2,1.1-0.2,1.6c-0.3,0.4,0.1,1-0.3,1.5c-0.2,0.3,0.6,0.7,0,1 c0.1,0.7-0.1,1.3-0.2,2c-0.1,0.5,0.2,1.1-0.2,1.6c-0.3,0.5,0.2,1.1-0.3,1.6c0.2,0.8-0.3,1.5-0.3,2.3c0,0.6-0.2,1.2-0.3,1.8 c-0.2,0.9-0.4,1.9-0.6,2.8c-0.1,0.3-0.2,0.7-0.3,1c-0.1,0.2-0.3,0.3-0.3,0.5c0,1.5-0.5,2.9-1,4.3c-0.3,0.8-0.5,1.7-0.9,2.6 c-0.1,0.2-0.1,0.6-0.3,0.8c-0.5,0.6-0.7,1.4-0.9,2.2c-0.1,0.4-0.3,0.8-0.5,1.1c0,0.1-0.2,0.1-0.2,0.2c0,1.1-0.7,1.9-1.1,2.8 c-0.4,0.9-1,1.7-1.3,2.6c-0.8,1.8-1.9,3.4-2.7,5.2c-0.3,0.6-0.7,1.1-0.9,1.5c-0.1,0.4,0.2,0.4,0.2,0.8c-0.1,0.3-0.3,0.4-0.7,0.5 c0.2,0.9-0.5,1.5-0.9,2.1c-0.9,1.6-1.9,3.1-3,4.6c-0.7,1-1.4,2-2.2,2.9c-2.6,2.9-5.3,5.6-8.1,8.3c-1.1,1-2.1,2.1-3.3,3 c-1,0.8-1.9,1.7-2.9,2.4c-2.3,1.8-4.7,3.5-7.1,5.1c-1.9,1.2-3.8,2.3-5.8,3.4c-1.2,0.7-2.5,1.4-3.8,1.9c-2.1,1-4.2,1.9-6.3,2.7 c-2,0.8-4.1,1.2-6.1,2.1c-1.3,0-2.5,0.8-3.8,0.8c-0.6,0.4-1.3,0.3-1.9,0.4c-0.6,0.1-1.3,0.4-2,0.3c-0.3,0-0.6,0.3-1,0.2 c-0.3-0.1-0.7-0.1-1,0.2c-0.3-0.4-0.5,0.2-0.8,0.1c-0.3-0.1-0.8-0.1-1.1,0c-0.8,0.3-1.6,0-2.3,0.3c-0.8,0.3-1.5,0-2.2,0.2 c-0.9,0.3-1.7-0.2-2.5,0c-0.1,0-0.2-0.1-0.3-0.2c-0.2,0.1-0.1,0.3-0.2,0.4c-0.3-0.2-0.5-0.4-0.8-0.4c-0.3-0.1-0.7,0-1.2,0 c-0.2,0.2-0.4,0.5-0.6,0.8c-0.5-0.1-0.9,0.1-1.3-0.2c-0.2-0.1-0.6,0.1-0.9,0.1c-0.4,0.1-0.8-0.4-1.1-0.2c-0.4,0.3-0.8,0.2-1.2,0.2 c-3.5,0-7.1,0-10.6,0c-0.4,0-0.8,0.2-1.1-0.2c-0.4,0.6-0.7-0.1-1.1,0c-0.4,0.1-0.7-0.1-1.1-0.2c-0.6-0.2-1.4,0-2.1-0.1 c-0.5,0-0.9,0.1-1.4-0.2c-0.4-0.2-0.9-0.1-1.4-0.2c-0.6-0.1-1.2-0.3-1.8-0.3c-0.4,0-0.8,0-1.3-0.2c-0.3-0.2-0.8,0.1-1.1-0.3 c-0.8,0-1.6-0.3-2.4-0.5c-1.9-0.4-3.7-1-5.6-1.6c-1.5-0.5-3.1-1-4.6-1.6c-0.5-0.2-1-0.4-1.5-0.6c-1.7-0.8-3.5-1.5-5.1-2.4 c-1.4-0.8-2.9-1.6-4.3-2.5c-0.7-0.5-1.6-0.8-2.4-1.3c-1.8-1.1-3.7-2.2-5.4-3.4c-1.5-1.1-3.1-2.1-4.4-3.4c-0.3-0.4-0.8-0.6-1.2-0.9 c-0.4-0.4-0.8-0.9-1.2-1.2c-0.6-0.4-1.1-1-1.6-1.4c-0.4-0.3-0.4-1-1.1-1.2c-0.5-0.1-0.5-0.9-1.1-1.1c-0.2-0.8-1-0.9-1.4-1.6 c-0.4-0.7-1-1.1-1.6-1.7c-0.5-0.5-1.2-1-1.6-1.7c-0.9-1.1-2-2-2.8-3.1c-0.8-1-1.9-1.9-2.5-3.1c-0.1-0.3-0.4-0.2-0.6-0.3 c-0.2-0.2-0.1-0.4-0.3-0.6c-0.7-0.7-1.3-1.4-2-2.2c-0.9-1.1-1.7-2.2-2.6-3.3c-1.4-1.7-2.6-3.5-3.8-5.3c-0.8-1.2-1.5-2.4-2.3-3.6 c-0.9-1.4-1.7-2.8-2.6-4.2c-0.6-1.1-1.2-2.2-1.8-3.3c-0.5-0.9-1-1.7-1.5-2.5c-0.7-1.2-1.4-2.3-2.1-3.5c-1-1.6-1.9-3.3-2.8-5.1 c-0.4-0.9-0.8-1.8-1.2-2.7c-0.2-0.6-0.4-1.2-0.7-1.8c-0.6-1.1-0.8-2.4-1.2-3.5c-0.1-0.4-0.2-0.8-0.3-1.2c-0.1-0.4-0.2-0.7-0.2-1.1 c-0.2-1.1-0.2-2.3-0.7-3.4c0-0.1,0-0.2,0-0.2c0.1-1.3-0.4-2.5-0.3-3.8c0.1-1.1-0.4-2.3-0.2-3.4c-0.4-0.7-0.1-1.4-0.3-2.1 c-0.4-1.8-0.2-3.7-0.2-5.5c0-1.8,0-3.7,0-5.5c0-1.3,0.3-2.5,0.5-3.8c0-0.3,0.2-0.6,0.2-0.9C0.7,101.7,0.9,101.2,1.2,100.8"/>
                            </svg>
                        </figure>

                        <!-- SVG decoration -->
                        <figure class="position-absolute bottom-0 end-0 me-6 mb-n6 d-none d-sm-block">
                            <svg class="fill-info" width="189.7px" height="182.4px" viewBox="0 0 189.7 182.4">
                                <path d="M27.2,37.9c-1.9,1.4-3.2,2.6-4,4.4c-0.2,0.5-0.5,1,0.1,1.4c0.3,0.2,1.1,0,1.1,0C24.5,41.4,28.1,41.2,27.2,37.9 M159.4,152.4c0.3,0.2,0.5,0.4,0.8,0.7c3.5-2.6,6.5-5.7,8.8-9.4c-1.7,1.2-3,2.8-4.5,4.2C162.8,149.5,161.1,150.9,159.4,152.4 M58.2,69.6c3.4-5.2,7.7-9.9,9.5-15.9C62.7,57.9,60.6,63.8,58.2,69.6 M133.9,106.2c-3.2,4-7.8,7.2-8.4,13 C129.3,115.5,132.8,111.6,133.9,106.2 M31.5,33.9c7.9-6.7,17-11.9,24.2-19.6C46.5,19.6,37.9,25.4,31.5,33.9 M154.5,109.5 c-7.4,9.6-14.7,18.9-21.9,28.2C146.6,125.7,153.4,116.8,154.5,109.5 M34.4,70.2c0.4-0.2,0.9-0.4,1-0.7C39,59,46.4,51.4,54.4,44 c4-3.6,6.6-8.5,10.1-13.8C53.4,33.8,34.8,59,34.4,70.2 M86.4,182.4c-42.1-0.7-70.8-24.4-82.7-62.1c-6.8-21.6-3.9-42.6,6-62.4 c9.9-20,24.7-36,44.9-46.3C62.9,7.3,72,4.2,80.8,0.8c3.5-1.3,7.1-1,10.8,0.3c4.6,1.6,9.5,2.3,14.4,2.2c10.8-0.4,20.4,3.1,29.3,8.6 c6,3.7,12.5,6.7,17.9,11.4c16.7,14.6,28.3,32.5,34.9,53.6c2.5,8,1.6,16.1,0.8,24.2c-0.4,4.6-2.3,9.2-3,13.7c-0.6,3.5-3.4,6-3.2,8.3 c0.3,3.5-1.1,5.7-2.5,8.1c-13.2,22.9-34,35.9-58.4,44c-8.7,2.9-17.4,5.3-26.4,6.6C91.9,182.3,88.3,182.3,86.4,182.4"/>
                            </svg>
                        </figure>

                        <div class="row position-relative p-sm-3">
                            <!-- Content START -->
                            <div class="col-lg-7">
                                <!-- Title -->
                                <h3 class="mb-4">Download our app and access exclusive features</h3>
                                <!-- List -->
                                <ul class="list-inline position-relative mb-4">
                                    <li class="list-inline-item me-3"><i
                                                class="bi bi-patch-check-fill text-success me-1"></i>24/7 Customer
                                        Support
                                    </li>
                                    <li class="list-inline-item me-3"><i
                                                class="bi bi-patch-check-fill text-success me-1"></i>Ride Safely
                                    </li>
                                    <li class="list-inline-item"><i
                                                class="bi bi-patch-check-fill text-success me-1"></i>Top Rated Driver -
                                        Partner
                                    </li>
                                </ul>
                                <!-- Button -->
                                <div class="hstack gap-3">
                                    <!-- Google play store button -->
                                     <img src="assets/images/element/google-play.svg" class="h-50px" alt="">
                                    
                                    <!-- App store button -->
                                     <img src="assets/images/element/app-store.svg" class="h-50px" alt="">
                                    
                                </div>
                            </div>
                            <!-- Content START -->
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>
    <!-- =======================
    Action box END -->

    <!-- =======================
    Faqs START-->
    <section class="pt-0 pt-lg-5">
        <div class="container">

            <!-- Title -->
            <div class="row">
                <div class="col-lg-10 col-xl-8 mx-auto">
                    <h2 class="mb-4 text-center">Frequently Asked Questions</h2>

                    <!-- FAQ START -->
                    <div class="accordion accordion-icon accordion-bg-light" id="accordionFaq">
                        <!-- Item -->
                        <div class="accordion-item mb-3">
                            <h6 class="accordion-header font-base" id="heading-1">
                                <button class="accordion-button fw-bold rounded collapsed pe-5" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#collapse-1" aria-expanded="true"
                                        aria-controls="collapse-1">
                                    How Does it Work?
                                </button>
                            </h6>
                            <!-- Body -->
                            <div id="collapse-1" class="accordion-collapse collapse show" aria-labelledby="heading-1"
                                 data-bs-parent="#accordionFaq">
                                <div class="accordion-body mt-3 pb-0">
                                    Simply book your trip through our user-friendly website, where you'll receive an
                                    instant confirmation email detailing your reservation. Upon arrival at the hotel,
                                    present your booking confirmation, and your check-in process is complete—effortless
                                    and hassle-free.
                                </div>
                            </div>
                        </div>

                        <!-- Item -->
                        <!-- <div class="accordion-item mb-3">
                            <h6 class="accordion-header font-base" id="heading-2">
                                <button class="accordion-button fw-bold rounded collapsed pe-5" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-2" aria-expanded="false" aria-controls="collapse-2">
                                    What are monthly tracked users?
                                </button>
                            </h6>

                            <div id="collapse-2" class="accordion-collapse collapse" aria-labelledby="heading-2" data-bs-parent="#accordionFaq">
                                <div class="accordion-body mt-3 pb-0">
                                    What deal evil rent by real in. But her ready least set lived spite solid. September how men saw tolerably two behavior arranging. She offices for highest and replied one venture pasture. Applauded no discovery in newspaper allowance am northward. Frequently partiality possession resolution at or appearance unaffected me. Engaged its was the evident pleased husband. Ye goodness felicity do disposal dwelling no. First am plate jokes to began to cause a scale. Subjects he prospect elegance followed no overcame possible it on. Improved own provided blessing may peculiar domestic. Sight house has sex never. No visited raising gravity outward subject my cottage Mr be.
                                </div>
                            </div>
                        </div> -->

                        <!-- Item -->
                        <div class="accordion-item mb-3">
                            <h6 class="accordion-header font-base" id="heading-3">
                                <button class="accordion-button fw-bold collapsed rounded pe-5" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#collapse-3" aria-expanded="false"
                                        aria-controls="collapse-3">
                                    What if I go with my prepaid monthly?
                                </button>
                            </h6>
                            <!-- Body -->
                            <div id="collapse-3" class="accordion-collapse collapse" aria-labelledby="heading-3"
                                 data-bs-parent="#accordionFaq">
                                <div class="accordion-body mt-3 pb-0">
                                    If you opt for our prepaid monthly plan, you'll unlock a range of exclusive perks
                                    and discounts designed to enhance your experience. Enjoy benefits such as discounted
                                    rates, priority booking, complimentary upgrades, and more, ensuring that you get the
                                    most value out of your subscription. With our prepaid monthly option, you not only
                                    save money but also gain access to additional incentives that add extra value to
                                    your membership.
                                </div>
                            </div>
                        </div>

                        <!-- Item -->
                        <div class="accordion-item mb-3">
                            <h6 class="accordion-header font-base" id="heading-4">
                                <button class="accordion-button fw-bold collapsed rounded pe-5" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#collapse-4" aria-expanded="false"
                                        aria-controls="collapse-4">
                                    What's the difference between cabs and taxi?
                                </button>
                            </h6>
                            <!-- Body -->
                            <div id="collapse-4" class="accordion-collapse collapse" aria-labelledby="heading-4"
                                 data-bs-parent="#accordionFaq">
                                <div class="accordion-body mt-3 pb-0">
                                    <p>Taxi : A taxi refers specifically to a licensed vehicle for hire, typically
                                        operated by a professional driver. Taxis are usually hailed on the street or
                                        booked through a centralized dispatch system. They are regulated by local
                                        authorities and often equipped with meters to calculate fares based on distance
                                        traveled.</p>
                                    <p class="mb-0">Cab: Cab is more informal and can refer to any vehicle used for
                                        transportation, including taxis. However, it can also include rideshare vehicles
                                        like those operated by companies such as Uber or Lyft, as well as private cars
                                        used for hire through services like car rental agencies.</p>
                                </div>
                            </div>
                        </div>

                        <!-- Item -->
                        <div class="accordion-item mb-3">
                            <h6 class="accordion-header font-base" id="heading-5">
                                <button class="accordion-button fw-bold collapsed rounded pe-5" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#collapse-5" aria-expanded="false"
                                        aria-controls="collapse-5">
                                    How can I check the fare for my Booking ride?
                                </button>
                            </h6>
                            <!-- Body -->
                            <div id="collapse-5" class="accordion-collapse collapse" aria-labelledby="heading-5"
                                 data-bs-parent="#accordionFaq">
                                <div class="accordion-body mt-3 pb-0">
                                    To check the fare for your booking ride, simply input the details such as the
                                    distance of your journey and the number of passengers traveling directly into our
                                    booking portal. Our system will then provide you with a comprehensive pricing
                                    breakdown, including any additional charges or discounts applicable to your trip.
                                    This transparent process ensures that you have full visibility of the fare before
                                    confirming your booking, allowing you to make informed decisions about your travel
                                    arrangements.
                                </div>
                            </div>
                        </div>

                        <!-- Item -->
                        <div class="accordion-item">
                            <h6 class="accordion-header font-base" id="heading-6">
                                <button class="accordion-button fw-bold collapsed rounded pe-5" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#collapse-6" aria-expanded="false"
                                        aria-controls="collapse-6">
                                    Dos And Donts For Safe Travel
                                </button>
                            </h6>
                            <!-- Body -->
                            <div id="collapse-6" class="accordion-collapse collapse" aria-labelledby="heading-6"
                                 data-bs-parent="#accordionFaq">
                                <div class="accordion-body mt-3 pb-0">
                                       <b> Do's: </b></br>
1. Research your destination beforehand and familiarize yourself with local customs, laws, and emergency contact information.</br>
2. Pack essential items such as medications, travel documents, and emergency contacts in your carry-on bag.</br>
3. Keep your belongings secure by using locks on luggage, carrying a money belt, and being mindful of your surroundings.</br>
4. Stay hydrated and eat nutritious meals to maintain your energy levels during your travels.</br>
5. Use reputable transportation services and only get into licensed taxis or rideshare vehicles through our portal.</br>
6. Stay connected with friends or family back home and share your itinerary with them.</br>
7. Keep a copy of important documents such as your passport, ID, and travel insurance in a separate location.</br>
8. Trust your instincts and avoid situations or people that make you feel uncomfortable.</br>
9. Stay aware of your surroundings, especially in crowded or unfamiliar areas.</br>
10. Have a backup plan in case of emergencies, such as alternative accommodation or transportation options.</br>

<b>Don'ts:</b></br>
1. Don't carry large amounts of cash or valuables with you, and avoid displaying expensive items in public.</br>
2. Don't leave your belongings unattended, especially in crowded areas such as airports or train stations.</br>
3. Don't share personal information with strangers, especially your accommodation details or travel plans.</br>
4. Don't accept drinks or food from strangers, as they may be spiked with drugs.</br>
5. Don't wander off alone, especially at night or in unsafe areas.</br>
6. Don't ignore local laws or customs, as this can lead to legal trouble or misunderstandings.</br>
7. Don't engage in risky activities such as excessive drinking or drug use, which can impair your judgment and put you at risk.</br>
8. Don't rely solely on technology for navigation; carry a map or guidebook in case of GPS failure.</br>
9. Don't ignore any signs of illness or injury; seek medical attention if needed.</br>
10. Don't hesitate to ask for help or advice from locals or authorities if you feel lost or unsafe.</br>

By following these Do's and Don'ts, you can help ensure a safe and enjoyable trip wherever you go.</br>


                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- FAQ END -->
                </div>
            </div>
        </div>
    </section>
    <!-- =======================
    Faqs END-->


</main>
<!-- **************** MAIN CONTENT END **************** -->
<<!--============SignIn Modal==============-->
<!-- Modal HTML -->
<div class="modal fade" id="signinModal" tabindex="-1" role="dialog" aria-labelledby="loginmodal" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered login-pop-form" role="document">
        <div class="modal-content" id="loginmodal">
            <div class="modal-header">
                <div class="dropdown">
                    <div class="card-body pt-0 p-0">
                        <div class="vstack gap-0">
                            <!-- Room item START -->
                            <div class="card shadow p-0 flexDiv">
                                <div class="row g-0">
                                    <!-- Card img -->
                                    <div class="col-md-6 position-relative">
                                        <!-- Slider START -->
                                        <div class="tiny-slider arrow-round arrow-xs arrow-dark overflow-hidden rounded-2">
                                            <div class="tiny-slider-inner" data-autoplay="true" data-arrow="true" data-dots="false" data-items="1">
                                                <!-- Image items -->
                                                <div><img class="scrollImage" src="assets/images/LandingModal/14.jpg" alt="Card image"></div>
                                                <div><img class="scrollImage" src="assets/images/LandingModal/05.jpg" alt="Card image"></div>
                                                <div><img class="scrollImage" src="assets/images/LandingModal/01.jpg" alt="Card image"></div>
                                                <div><img class="scrollImage" src="assets/images/LandingModal/09.jpg" alt="Card image"></div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Card body -->
                                    <div class="col-lg-6 order-1 formDiv">
                                        <div class="p-0 p-sm-1">
                                            <!-- Logo -->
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
    xhr.open("POST", "index", true);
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
        }, 50000); // 5 minutes in milliseconds
    });
</script>


<!-- Hidden button to trigger modal -->
<?php
if (!isset($_SESSION['user_id'])) {
    echo '<button type="button" class="nav-link" data-bs-toggle="modal" data-bs-target="#signinModal" id="modalLink" style="display:none">ModalPopup</button>';
}
?>
<!-- ============SignIn Modal============== -->
<!-- =======================
Footer START -->
<?php include "f.php" ?>
<!-- =======================
Footer END -->
<!-- Back to top -->
<div class="back-top"></div>
<!-- Navbar mobile START -->
<div class="navbar navbar-mobile">
    <ul class="navbar-nav">
        <!-- Nav item Home -->
        <li class="nav-item">
            <a class="nav-link active" href="index"><i class="bi bi-house-door fa-fw"></i>
                <span class="mb-0 nav-text">Home</span>
            </a>
        </li>

        <!-- Nav item My Trips -->
        <li class="nav-item">
            <a class="nav-link" href="account-bookings"><i class="bi bi-briefcase fa-fw"></i>
                <span class="mb-0 nav-text">My Trips</span>
            </a>
        </li>

        <!-- Nav item Offer -->
        <li class="nav-item">
            <a class="nav-link" href="coupon-offer-detail"><i class="bi bi-percent fa-fw"></i>
                <span class="mb-0 nav-text">Offer</span>
            </a>
        </li>

        <!-- Nav item Account -->
        <li class="nav-item">
            <a class="nav-link" href="#"><i class="bi bi-person-circle fa-fw"></i>
                <span class="mb-0 nav-text">Account</span>
            </a>
        </li>
    </ul>
</div>
<!-- Navbar mobile END -->
<script>
    // Initialize Flatpickr for date range selection
    flatpickr("#checkinout", {
        mode: "range",
        minDate: "today",
        dateFormat: "d M",
        defaultDate: [new Date(), new Date(new Date().setDate(new Date().getDate() + 1))],
        onClose: function (selectedDates, dateStr, instance) {
            if (selectedDates.length > 0) {
                // Calculate and set the check-out date (one day after check-in)
                const checkOutDate = new Date(selectedDates[0]);
                checkOutDate.setDate(checkOutDate.getDate() + 2);
                // Format the check-out date as "d M"
                const formattedCheckOutDate = instance.formatDate(checkOutDate, "d M");
                // Update the input value with the selected range
                instance.input.value = `${dateStr} to ${formattedCheckOutDate}`;
            }
        }
    });
</script>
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
<!-- Bootstrap JS -->
<script src="assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js"></script>

<!-- Vendors -->
<script src="assets/vendor/tiny-slider/tiny-slider.js"></script>
<script src="assets/vendor/glightbox/js/glightbox.js"></script>
<script src="assets/vendor/flatpickr/js/flatpickr.min.js"></script>
<script src="assets/vendor/choices/js/choices.min.js"></script>

<!-- ThemeFunctions -->
<script src="assets/js/functions.js"></script>
<script src="assets/vendor/purecounterjs/dist/purecounter_vanilla.js"></script>


</body>

</html>