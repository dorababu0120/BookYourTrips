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
    <title>Contact US | BookYourTrips</title>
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
                        <li class="nav-item"> <a class="nav-link" href="index"><i class="fa-solid fa-hotel me-2"></i>Hotel</a> </li>

                        <!-- Nav item Flight -->
                        <li class="nav-item"> <a class="nav-link" href="flight"><i class="fa-solid fa-plane me-2"></i>Flight</a> </li>

                        <!-- Nav item Tour -->
                        <li class="nav-item"> <a class="nav-link" href="tour"><i class="fa-solid fa-globe-americas me-2"></i>Tour</a> </li>

                        <!-- Nav item hotels -->
                        <li class="nav-item"> <a class="nav-link " href="cab"><i class="fa-solid fa-car me-2"></i>Cab</a></li>
                        <li class="nav-item"><a class="nav-link " href="about"><i class="fa-solid fa-circle-info me-2"></i>AboutUs</a>
                    </li>
                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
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
                        <li class="nav-item"> <a class="nav-link active" href="contact">Contact us</a></li>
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
Main banner START -->
		<section class="pt-4 pt-md-5">
			<div class="container">
				<div class="row mb-4">
					<div class="col-xl-9">
						<!-- Title -->
						<h3>Get in touch with us to reach our customer support team.</h3>
						<p class="lead mb-0">For seamless travel arrangements and unforgettable experiences, reach out to BookYour Trips today.
Let us turn your wanderlust into wonderful memories with personalized service and expertise at your fingertips.</p>
					</div>
				</div>

				<!-- Contact info -->
				<div class="row g-4">

					<!-- Contact item START -->
					<div class="col-md-6 col-xl-4">
						<div class="card card-body shadow text-center align-items-center h-100">
							<!-- Icon -->
							<div class="icon-lg bg-info bg-opacity-10 text-info rounded-circle mb-2"><i class="bi bi-headset fs-5"></i></div>
							<!-- Title -->
							<h5>Call Us</h5>
							<p>Ready to connect? Reach out to us today!</p> <p> Let's turn your ideas into reality.</p>
							<!-- Buttons -->
							<div class="d-grid gap-3 d-sm-block">
								<a href="tel: 040-40174611" class="btn btn-sm btn-primary-soft"><i class="bi bi-phone me-2"></i>040-40174611</a>
								<a href="tel:+91-9985222841 " class="btn btn-sm btn-light"><i class="bi bi-telephone me-2"></i>+91-9985222841</a>
							</div>
						</div>
					</div>
					<!-- Contact item END -->

					<!-- Contact item START -->
					<div class="col-md-6 col-xl-4">
						<div class="card card-body shadow text-center align-items-center h-100">
							<!-- Icon -->
							<div class="icon-lg bg-danger bg-opacity-10 text-danger rounded-circle mb-2"><i class="bi bi-envelope-fill fs-5"></i></div>
							<!-- Title -->
							<h5>Email Us</h5>
							<p>Have something on your mind? Drop us a line! Let's collaborate and bring your vision to life </p>
							<!-- Buttons -->
							<a href="mailto:info@bsitsoftware.com" class="btn btn-link text-decoration-underline p-0 mb-0"><i class="bi bi-envelope me-1"></i>info@bsitsoftware.com</a>
						</div>
					</div>
					<!-- Contact item END -->

					<!-- Contact item START -->
					<div class="col-xl-4 position-relative">
						<!-- Svg decoration -->
						<figure class="position-absolute top-0 end-0 z-index-1 mt-n4 ms-n7">
							<svg class="fill-warning" width="77px" height="77px">
								<path d="M76.997,41.258 L45.173,41.258 L67.676,63.760 L63.763,67.673 L41.261,45.171 L41.261,76.994 L35.728,76.994 L35.728,45.171 L13.226,67.673 L9.313,63.760 L31.816,41.258 L-0.007,41.258 L-0.007,35.725 L31.816,35.725 L9.313,13.223 L13.226,9.311 L35.728,31.813 L35.728,-0.010 L41.261,-0.010 L41.261,31.813 L63.763,9.311 L67.676,13.223 L45.174,35.725 L76.997,35.725 L76.997,41.258 Z"></path>
							</svg>
						</figure>

						<div class="card card-body shadow text-center align-items-center h-100">
							<!-- Icon -->
							<div class="icon-lg bg-orange bg-opacity-10 text-orange rounded-circle mb-2"><i class="bi bi-globe2 fs-5"></i></div>
							<!-- Title -->
							<h5>Social Media</h5>
					<p>Stay connected with us and be part of something bigger.</p>
							<!-- Buttons -->
							<ul class="list-inline mb-0 mt-3">
								<li class="list-inline-item"> <a class="btn btn-sm px-2 bg-facebook mb-0" href="https://www.facebook.com/bsitsoftware" target="_blank"><i class="fab fa-fw fa-facebook-f"></i></a> </li>
								<li class="list-inline-item"> <a class="btn btn-sm shadow px-2 bg-instagram mb-0" target="_blank" href="https://www.instagram.com/bsitsoftwareservices/?hl=en"><i class=" fab fa-fw fa-instagram"></i></a> </li>
								<li class="list-inline-item"> <a class="btn btn-sm shadow px-2 bg-black mb-0" target="_blank" href="https://twitter.com/bsitsoftware
"><i class="fab fa-fw fa-x-twitter" style="font-weight:bold;"></i></a> </li>
								<li class="list-inline-item"> <a class="btn btn-sm shadow px-2 bg-linkedin mb-0" target="_blank" href="https://www.linkedin.com/company/bsit-software-services-private-limited/
"><i class="fab fa-fw fa-linkedin-in"></i></a> </li>
							</ul>
						</div>
					</div>
					<!-- Contact item END -->
				</div>
			</div>
		</section>
		<!-- =======================
Main banner START -->

		<!-- =======================
Contact form and vector START -->
		<section class="pt-0 pt-lg-5">
			<div class="container">
				<div class="row g-4 g-lg-5 align-items-center">
					<!-- Vector image START -->
					<div class="col-lg-6 text-center">
						<img src="assets/images/element/contact.svg" alt="">
					</div>
					<!-- Vector image END -->

					<!-- Contact form START -->
					<div class="col-lg-6">
						<div class="card bg-light p-4">
							<!-- Svg decoration -->
							<figure class="position-absolute end-0 bottom-0 mb-n4 me-n2">
								<svg class="fill-orange" width="104.2px" height="95.2px">
									<circle cx="2.6" cy="92.6" r="2.6" />
									<circle cx="2.6" cy="77.6" r="2.6" />
									<circle cx="2.6" cy="62.6" r="2.6" />
									<circle cx="2.6" cy="47.6" r="2.6" />
									<circle cx="2.6" cy="32.6" r="2.6" />
									<circle cx="2.6" cy="17.6" r="2.6" />
									<circle cx="2.6" cy="2.6" r="2.6" />
									<circle cx="22.4" cy="92.6" r="2.6" />
									<circle cx="22.4" cy="77.6" r="2.6" />
									<circle cx="22.4" cy="62.6" r="2.6" />
									<circle cx="22.4" cy="47.6" r="2.6" />
									<circle cx="22.4" cy="32.6" r="2.6" />
									<circle cx="22.4" cy="17.6" r="2.6" />
									<circle cx="22.4" cy="2.6" r="2.6" />
									<circle cx="42.2" cy="92.6" r="2.6" />
									<circle cx="42.2" cy="77.6" r="2.6" />
									<circle cx="42.2" cy="62.6" r="2.6" />
									<circle cx="42.2" cy="47.6" r="2.6" />
									<circle cx="42.2" cy="32.6" r="2.6" />
									<circle cx="42.2" cy="17.6" r="2.6" />
									<circle cx="42.2" cy="2.6" r="2.6" />
									<circle cx="62" cy="92.6" r="2.6" />
									<circle cx="62" cy="77.6" r="2.6" />
									<circle cx="62" cy="62.6" r="2.6" />
									<circle cx="62" cy="47.6" r="2.6" />
									<circle cx="62" cy="32.6" r="2.6" />
									<circle cx="62" cy="17.6" r="2.6" />
									<circle cx="62" cy="2.6" r="2.6" />
									<circle cx="81.8" cy="92.6" r="2.6" />
									<circle cx="81.8" cy="77.6" r="2.6" />
									<circle cx="81.8" cy="62.6" r="2.6" />
									<circle cx="81.8" cy="47.6" r="2.6" />
									<circle cx="81.8" cy="32.6" r="2.6" />
									<circle cx="81.8" cy="17.6" r="2.6" />
									<circle cx="81.8" cy="2.6" r="2.6" />
									<circle cx="101.7" cy="92.6" r="2.6" />
									<circle cx="101.7" cy="77.6" r="2.6" />
									<circle cx="101.7" cy="62.6" r="2.6" />
									<circle cx="101.7" cy="47.6" r="2.6" />
									<circle cx="101.7" cy="32.6" r="2.6" />
									<circle cx="101.7" cy="17.6" r="2.6" />
									<circle cx="101.7" cy="2.6" r="2.6" />
								</svg>
							</figure>

							<!-- Card header -->
							<div class="card-header bg-light p-0 pb-3">
								<h3 class="mb-0">Send us message</h3>
							</div>
<div class="toast-container position-fixed top-0 start-50 translate-middle-x p-3">
    <div id="liveToast" class="toast align-items-center text-bg-danger border-0">
        <div class="d-flex">
            <div class="toast-body" id="toastMessage"></div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    </div>
</div>
<script>
function showToast(message, type = "danger") {
    var toastEl = document.getElementById('liveToast');
    var toastBody = document.getElementById('toastMessage');

    toastEl.classList.remove('text-bg-danger','text-bg-success');

    if (type === "success") {
        toastEl.classList.add('text-bg-success');
    } else {
        toastEl.classList.add('text-bg-danger');
    }

    toastBody.innerText = message;

    var toast = new bootstrap.Toast(toastEl);
    toast.show();
}
</script>
							<!-- Card body START -->
							<div class="card-body p-0">
								<form class="row g-4" action="send_email" method="POST" id="contactForm" onsubmit="return validateForm()">
									<!-- Name -->
									<div class="col-md-6">
										<label class="form-label">Your name *</label>
										<input  class="form-control" value="" type="text" name="name" id="name"  />
									</div>
									<!-- Email -->
									<div class="col-md-6">
										<label class="form-label">Email address *</label>
										<input class="form-control"  type="text" name="email" id="email" />
									
									</div>
									<!-- Mobile number -->
									<div class="col-12">
										<label class="form-label">Mobile number *</label>
										<input  class="form-control"  value="" type="tel" name="phone_number" id="phone_number" />
									</div>
									<!-- Subject -->
									<div class="col-12">
										<label class="form-label">Subject *</label>
										<input  class="form-control" value="" type="text" name="msg_subject" id="msg_subject"  />
									</div>
									<!-- Message -->
									<div class="col-12">
										<label class="form-label">Message *</label>
										<textarea class="form-control" id="message" name="message" ></textarea>
									</div>
									<!-- Checkbox -->
									<div class="col-12 form-check ms-2">
										<input type="checkbox" class="form-check-input" id="chb2" name="checkbox">
										<label class="form-check-label" for="exampleCheck1">
											By submitting this form you agree to our terms and conditions.
										</label>
									</div>
									<!-- Button -->
									<div class="col-12">
										<button class="btn btn-dark mb-0" type="submit" value="submit">Send Message</button>
									</div>
								</form>
							</div>
							<!-- Card body END -->
						</div>
					</div>
					<!-- Contact form END -->
				</div>
			</div>
		</section>
		<!-- =======================
Contact form and vector END -->


<script>
function validateForm() {

let name    = document.getElementById('name').value.trim();
let email   = document.getElementById('email').value.trim();
let phone   = document.getElementById('phone_number').value.trim();
let subject = document.getElementById('msg_subject').value.trim();
let message = document.getElementById('message').value.trim();
let checkbox = document.getElementById('chb2').checked;

/* Name */
if (name === '') {
    showToast('Please enter your name', 'danger');
    document.getElementById('name').focus();
    return false;
}

if (!/^[A-Za-z ]{3,}$/.test(name)) {
    showToast('Name must contain only alphabets and minimum 3 characters', 'danger');
    document.getElementById('name').focus();
    return false;
}

/* Email */
if (email === '') {
    showToast('Please enter your email', 'danger');
    document.getElementById('email').focus();
    return false;
}

if (!/^[A-Za-z]{3}/.test(email)) {
    showToast('Email must start with minimum 3 letters', 'danger');
    document.getElementById('email').focus();
    return false;
}

if (!email.endsWith('@gmail.com')) {
    showToast('Email must end with @gmail.com', 'danger');
    document.getElementById('email').focus();
    return false;
}

/* Phone */
if (phone === '') {
    showToast('Please enter your phone number', 'danger');
    document.getElementById('phone_number').focus();
    return false;
}

if (!/^[6-9]\d{9}$/.test(phone)) {
    showToast('Phone must be valid 10 digit (6-9 start)', 'danger');
    document.getElementById('phone_number').focus();
    return false;
}

if (/^(\d)\1{9}$/.test(phone)) {
    showToast('Phone number cannot contain same digits', 'danger');
    document.getElementById('phone_number').focus();
    return false;
}

/* Subject */
if (subject === '') {
    showToast('Please enter subject', 'danger');
    document.getElementById('msg_subject').focus();
    return false;
}

if (!/^[A-Za-z]/.test(subject)) {
    showToast('Subject must start with alphabet', 'danger');
    document.getElementById('msg_subject').focus();
    return false;
}

if (subject.length < 5) {
    showToast('Subject must be minimum 5 characters', 'danger');
    document.getElementById('msg_subject').focus();
    return false;
}

/* Message */
if (message === '') {
    showToast('Please enter your message', 'danger');
    document.getElementById('message').focus();
    return false;
}

if (!/^[A-Za-z]/.test(message)) {
    showToast('Message must start with alphabet', 'danger');
    document.getElementById('message').focus();
    return false;
}

if (message.length < 10) {
    showToast('Message must contain minimum 10 characters', 'danger');
    document.getElementById('message').focus();
    return false;
}

/* Checkbox */
if (!checkbox) {
    showToast('Please accept Terms & Conditions', 'danger');
    document.getElementById('chb2').focus();
    return false;
}

/* Success */
showToast('Contact form submitted successfully', 'success');
return true;

}
</script>
<!-- <script>
        function validateForm() {
            var message = document.getElementById("message").value.trim();
            var checkBox = document.getElementById("chb2").checked;

            if (message.length < 8) {
                alert("Please enter at least 8 characters for your message.");
                return false;
            }

            if (!checkBox) {
                alert("Please check Terms & Conditions.");
                return false;
            }

            return true;
        }
    </script> -->
		<!-- =======================
Map START -->
		<section class="pt-0 pt-lg-5">
			<div class="container">
				<div class="row">
					<div class="col-12">
						<iframe class="w-100 h-300px grayscale rounded" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3806.481102432161!2d78.36437387462803!3d17.436672501384542!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bcb93ec20b2e87d%3A0xb4d6ba915f20fe4a!2sVaishnavi&#39;s%20Cynosure!5e0!3m2!1sen!2sin!4v1714038784684!5m2!1sen!2sin" width="600" height="500" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
					</div>
				</div>
			</div>
		</section>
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

</body>


</html>