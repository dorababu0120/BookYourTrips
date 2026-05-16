<?php
session_start();
include('db.php');

if (isset($_POST['Login'])) {
	$usermail = mysqli_real_escape_string($conn, $_POST['usemail']);
	$userpass = mysqli_real_escape_string($conn, $_POST['password']);

	$select = mysqli_query($conn, "SELECT * FROM register WHERE email = '$usermail'");
	if (!$select) {
		die("Query failed: " . mysqli_error($conn));
	}

	$row = mysqli_fetch_array($select);

	if ($row) {
		// Verify the password using password_verify
		if (password_verify($userpass, $row['password'])) {
			$_SESSION["email"] = $row['email'];
			$_SESSION["user_id"] = $row['userid'];

			header("Location: index");
			exit();
		} else {
			echo '<script type="text/javascript">';
			echo 'alert("Invalid email or password")';
			echo '</script>';
		}
	} else {
		echo '<script type="text/javascript">';
		echo 'alert("Invalid email or password")';
		echo '</script>';
	}
}
?>
<?php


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
	<title>Book Your Cab Easily | Fast and Reliable Taxi Service</title>

	<!-- Meta Tags -->
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<meta name="author" content="">
	<meta name="Keyword" content="book your cab">
	<meta name="description" content="Discover our comprehensive cab index for all your travel needs. Find reliable and affordable Cabs services, view details, and manage your bookings effortlessly. Enjoy a seamless travel experience.">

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

	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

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

<body class="has-navbar-mobile">

	<!-- Header START -->
	<header class="navbar-light header-sticky">
		<!-- Logo Nav START -->
		<nav class="navbar navbar-expand-xl">
			<div class="container">
				<!-- Logo START -->
				<a class="navbar-brand" href="https://www.bookyourtrips.co.in/">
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
												<li> <a class="dropdown-item" href="#">HATCHBACK</a> </li>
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
												<!-- <li> <a class="dropdown-item" href="#"><i class="fa-solid fa-car fa-fw me-2"></i>Hourly</a> </li> -->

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
                     <a href="sign-in" class="btn btn-white mb-0">Register Now</a>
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
							echo '<li class="nav-item"> <a class="nav-link" href="agentssignin">Listings</a></li>';
						}
						?>

						<li class="nav-item"> <a class="nav-link" href="contact"></i>Contact us</a> </li>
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
				<!-- <li class="nav-item"> <a class="nav-link" href="Cab.php"><i class="fa-solid fa-car me-2"></i>Cab</a></li>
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

		<!-- =======================
Main Banner START -->
		<section class="pt-0 pt-lg-5">
			<div class="container">
				<div class="row">

					<div class="col-lg-10 ms-auto position-relative">
						<!--<img src="assets/images/bg/03.jpg" class="rounded-3" alt="">-->
						<div class="col-lg-11 mx-auto">
							<div class="tiny-slider">
								<div class="tiny-slider-inner" data-edge="2" data-items="1">

									<!-- Slide item START -->
									<div class="px-6 px-md-3">
										<div class="row justify-content-between align-items-center">
											<div class="col-md-12 col-lg-12 position-relative">
												<!-- Image -->
												<img src="assets/images/bg/03.jpg" class="rounded-3 position-relative" alt="">
											</div>
										</div>
									</div>
									<!-- Slide item END -->

									<!-- Slide item START -->
									<div class="px-6 px-md-3">
										<div class="row justify-content-between align-items-center">
											<div class="col-md-12 col-lg-12 position-relative">
												<!-- Image -->
												<img src="assets/images/bg/21.jpeg" class="rounded-3 position-relative" alt="">
											</div>
										</div>
									</div>
									<!-- Slide item END -->

									<!-- Slide item START -->
									<div class="px-4 px-md-3">
										<div class="row justify-content-between align-items-center">
											<div class="col-md-12 col-lg-12 position-relative">
												<!-- Image -->
												<img src="assets/images/bg/22.jpeg" class="rounded-3 position-relative" alt="">
											</div>
										</div>
									</div>
									<!-- Slide item END -->

								</div>
							</div>
						</div>
						<div class="col-11 col-sm-10 col-lg-8 col-xl-6 position-lg-middle ms-lg-8 ms-xl-7">
							<div class="card shadow pb-0 mt-n7 mt-sm-n8 mt-lg-0">

								<!-- Card header -->
								<div class="card-header border-bottom p-3 p-sm-4">
									<h4 class="card-title mb-0">Book Your Cabs</h4>
								</div>

								<!-- Card body START -->
								<form class="card-body form-control-border p-3 p-sm-4" action="cab-list" method="POST">
									<input type="hidden" name="pickup_city" id="pickup_city">
									<!-- Tabs START -->
									<div class="nav nav-pills mb-3 tabmain" id="pills-tab" role="tablist" >
										<div class="form-check form-check-inline active tabs" id="cab2-one-way-tab" data-bs-toggle="pill" data-bs-target="#cab2-one-way" role="tab" aria-controls="cab2-one-way" aria-selected="true">
											<input class="form-check-input" type="radio" name="inlineRadioOptions" id="cabRadio1" value="Oneway" checked onclick="showDiv('cab2-one-way')" onchange="showActiveRadioButtonName()">
											<label class="form-check-label" for="cabRadio1">One Way</label>
										</div>
										<div class="form-check form-check-inline tabs" id="cab2-round-way-tab" data-bs-toggle="pill" data-bs-target="#cab2-round-way" role="tab" aria-controls="cab2-round-way" aria-selected="false">
											<input class="form-check-input" type="radio" name="inlineRadioOptions" id="cabRadio2" value="RoundTrip" onclick="showDiv('cab2-round-way')" onchange="showActiveRadioButtonName()">
											<label class="form-check-label" for="cabRadio2">Round Trip</label>
										</div>
										<div class="form-check form-check-inline" id="cab2-airport-from-tab" data-bs-toggle="pill" data-bs-target="#cab2-airport-from" role="tab" aria-controls="cab2-airport-from" aria-selected="false">
											<input class="form-check-input" type="radio" name="inlineRadioOptions" id="cabRadio3" value="AirportFrom" onclick="showDiv('cab2-airport-from')">
											<label class="form-check-label" for="cabRadio3">Airport From</label>
										</div>
										<div class="form-check form-check-inline tabs2" id="cab2-airport-to-tab" data-bs-toggle="pill" data-bs-target="#cab2-airport-to" role="tab" aria-controls="cab2-airport-to" aria-selected="false">
											<input class="form-check-input" type="radio" name="inlineRadioOptions" id="cabRadio4" value="AirportTo" onclick="showDiv('cab2-airport-to')" onchange="showActiveRadioButtonName()">
											<label class="form-check-label" for="cabRadio4">Airport To</label>
										</div>
										<!-- <div class="form-check form-check-inline tabs2" id="cab2-hourly-tab" data-bs-toggle="pill" data-bs-target="#cab2-hourly" role="tab" aria-controls="cab2-hourly" aria-selected="false">
											<input class=" form-check-input" type="radio" name="inlineRadioOptions" id="cabRadio5" value="Hourly" onclick="showDiv('cab2-hourly')" onchange="showActiveRadioButtonName()">
											<label class="form-check-label" for="cabRadio5">Hourly</label>
										</div> -->
									</div>
									<!-- Tabs END -->


									<!-- Tabs content START -->
									<div class="tab-content my-4" id="pills-tabContent">
										<!-- One way START -->
										<div class="tab-pane fade show active" id="cab2-one-way" role="tabpanel" aria-labelledby="cab2-one-way-tab">
											<div class="row g-2 g-md-4">
												<!-- Pickup -->
												<div class="col-md-6 position-relative">
													<!-- <div class="form-fs-lg form-control-transparent"> -->
														<div class="form-fs-lg">
														<label class="form-label small">Pickup</label>
														<!--														<select class="form-select js-choice" data-search-enabled="true" name="onewaypickup" id="pickupSelect">
															<option value="">Select location</option>
															<option>New York</option>
															<option>Canada</option>
															<option>Paris</option>
														</select>-->
														<input type="text" class="form-select  pick " data-search-enabled="true" name="onewaypickup" id="onewaypick" style="font-weight: 500;font-size: 1.2rem;padding:16px 12px 12.8px">
														<!--<input type="text" class="form-control fw-bold" id="onewaypick" placeholder="Enter pickup location" name="onewaypickup">-->
													</div>
													<!-- Auto fill button -->
													<div class="btn-flip-icon z-index-9 mt-2 mt-md-1">
														<button type="button" class="btn btn-dark shadow btn-round mb-0" onclick="onewayswap()"><i class="fa-solid fa-right-left" id="arrowicon"></i></button>
													</div>
												</div>

												<!-- Drop -->
												<div class="col-md-6 text-md-end">
													<div class="form-fs-lg form-control-transparent">
														<label class="form-label small ms-3 ms-md-0 me-md-3">Drop</label>
														<!--														<select class="form-select js-choice" data-search-enabled="true" name="onewaydrop" id="dropSelect">
															<option value="">Select Location</option>
															<option>New York</option>
															<option>Canada</option>
															<option>Paris</option>
														</select>-->
														<input type="text" class="form-select drop " data-search-enabled="true" name="onewaydrop" id="onewaydrop" style="font-weight: 500;font-size: 1.2rem;padding:16px 12px 12.8px">
													</div>
												</div>

												<!-- Date -->
												<div class="col-md-6">
    <div class="form-fs-lg form-control-transparent">
        <label class="form-label small">Pickup Date</label>
        <input type="text" id="datePicker" class="form-control flatpickr choosedate" placeholder="Select date" name="onewaydate" data-min-date="<?php echo date('Y-m-d'); ?>">
    </div>
</div>

<!-- Time -->
<div class="col-md-6 text-md-end">
    <div class="form-fs-lg form-control-transparent">
        <label class="form-label small ms-3 ms-md-0 me-md-3">Pickup time</label>
        <input type="text" id="timePicker" class="form-control flatpickr text-md-end choosetime" data-enableTime="true" data-noCalendar="true" placeholder="Select time" name="onewaytime">
    </div>
</div>





											</div>
										</div>
										<script>
											function onewayswap() {
												console.log("Swap button clicked!"); // Check if function is being called
												var pickupValue = document.getElementById('onewaypick').value;
												var dropValue = document.getElementById('onewaydrop').value;
												document.getElementById('onewaypick').value = dropValue;
												document.getElementById('onewaydrop').value = pickupValue;
											}
										</script>

										<!-- One way END -->



										<!-- Round trip START -->
										<div class="tab-pane fade" id="cab2-round-way" role="tabpanel" aria-labelledby="cab2-round-way-tab">
											<div class="row g-2 g-md-4">
												<!-- Pickup -->
												<div class="col-md-6 position-relative">
													<label class="form-label small">Pickup</label>
													<div class="form-fs-lg form-control-transparent">
														<!--                                                                                                            <select class="form-select js-choice" data-search-enabled="true" id="pickup" name="roundpickup">
															<option value="">Select Location</option>
                                                                                                                        <option value="new">New York</option>
                                                                                                                        <option value="can">Canada</option>
                                                                                                                        <option value="par">Paris</option>
														</select>-->
														<input type="text" class="form-select pick " data-search-enabled="true" name="roundpickup" id="roundpick" style="font-weight: 500;font-size: 1.2rem;padding:16px 12px 12.8px">
													</div>

													<!-- Auto fill button -->
													<div class="btn-flip-icon z-index-9 mt-2 mt-md-1">
														<button type="button" class="btn btn-dark shadow btn-round mb-0 " onclick="roundswap()"><i class="fa-solid fa-right-left"></i></button>
														<!--<button  class="p-0 m-0 text-primary" onclick="swapLocation()"><i class="fa-solid fa-right-left"></i></button>-->
													</div>
												</div>

												<!-- Drop -->
												<div class="col-sm-6 text-sm-end">
													<label class="form-label small ms-3 ms-md-0 me-md-3">Drop</label>
													<div class="form-fs-lg form-control-transparent">
														<!--                                                                                                            <select class="form-select js-choice" data-search-enabled="true" id="drop" name="rounddrop">
															<option value="">Select Location</option>
                                                                                                                        <option value="can">Canada</option>
                                                                                                                        <option value="new">New York</option>
                                                                                                                        <option value="par">Paris</option>
														</select>-->
														<input type="text" class="form-select drop " data-search-enabled="true" name="rounddrop" id="rounddrop" style="font-weight: 500;font-size: 1.2rem;padding:16px 12px 12.8px">
													</div>
												</div>

												<!-- Date -->
												<div class="col-sm-6">
													<div class="form-fs-lg form-control-transparent">
														<label class="form-label small">Pickup Date</label>
														<input id="datePicker" type="text" class="form-control flatpickr choosedateActive  " placeholder="Select date" name="rounddate" data-min-date="<?php echo date('Y-m-d'); ?>">
													</div>
												</div>

												<!-- Time -->
												<div class="col-sm-6 text-sm-end">
													<div class="form-fs-lg form-control-transparent">
														<label class="form-label small ms-3 ms-md-0 me-md-3">Pickup time</label>
														<input id="timePicker" type="text" class="form-control flatpickr text-sm-end choosetime" data-enableTime="true" data-noCalendar="true" placeholder="Select time" name="roundtime">
													</div>
												</div>

												<!-- Date -->
												<div class="col-sm-6">
													<div class="form-fs-lg form-control-transparent">
														<label class="form-label small">Return Date</label>
														<input type="text" class="form-control flatpickr choosereturndateActive" placeholder="Select date" name="roundreturndate" data-min-date="<?php echo date('Y-m-d'); ?>">
													</div>
												</div>

												<!-- Time -->
												<div class="col-sm-6 text-sm-end">
													<div class="form-fs-lg form-control-transparent">
														<label class="form-label small ms-3 ms-md-0 me-md-3">Return time</label>
														<input type="text" class="form-control flatpickr text-sm-end choosetime" data-enableTime="true" data-noCalendar="true" placeholder="Select time" name="roundreturntime">
													</div>
												</div>
											</div> <!-- Row END -->
										</div>
										
										<!-- Round trip END -->
										<script>
											function roundswap() {
												var roundpick = document.getElementById('roundpick').value;
												var rounddrop = document.getElementById('rounddrop').value;
												document.getElementById('roundpick').value = rounddrop;
												document.getElementById('rounddrop').value = roundpick;

											}
										</script>


										<!-- Airport From START -->
										<div class="tab-pane fade" id="cab2-airport-from" role="tabpanel" aria-labelledby="cab2-airport-from-tab">
											<div class="row g-2 g-md-4">
												<!-- Pickup -->
												<div class="col-md-6 position-relative">
													<label class="form-label small" for="frompickvalue">Airport</label>
													<div class="form-fs-lg form-control-transparent">

														<input type="text" class="form-select pick " data-search-enabled="true" name="frompickup" id="frompickvalue" style="font-weight: 500;font-size: 1.2rem;padding:16px 12px 12.8px">
													</div>

													<!-- Auto fill button -->
													<div class="btn-flip-icon z-index-9 mt-2 mt-md-1">
														<button type="button" class="btn btn-dark shadow btn-round mb-0 " onclick="fromswap()"><i class="fa-solid fa-right-left"></i></button>
													</div>
												</div>

												<!-- Drop -->
												<div class="col-sm-6 text-sm-end">
													<label class="form-label small ms-3 ms-md-0 me-md-3" for="fromdropvalue">To</label>
													<div class="form-fs-lg form-control-transparent">

														<input type="text" class="form-select drop " data-search-enabled="true" name="fromdrop" id="fromdropvalue" style="font-weight: 500;font-size: 1.2rem;padding:16px 12px 12.8px">
													</div>
												</div>

												<!-- Date -->
												<div class="col-sm-6">
													<div class="form-fs-lg form-control-transparent">
														<label class="form-label small">Departure</label>
														<input id="datePicker" type="text" class="form-control flatpickr choosedate  " placeholder="Select date" name="airportfromdate" data-min-date="<?php echo date('Y-m-d'); ?>">
													</div>
												</div>

												<!-- Time -->
												<div class="col-sm-6 text-sm-end">
													<div class="form-fs-lg form-control-transparent">
														<label class="form-label small ms-3 ms-md-0 me-md-3">Pickup time</label>
														<input id="timePicker" type="text" class="form-control flatpickr text-sm-end choosetime" data-enableTime="true" data-noCalendar="true" placeholder="Select time" name="airportfromtime">
													</div>
												</div>

												<!-- Date -->

											</div> <!-- Row END -->
										</div>
										<!-- Airport From END -->

										<!-- Airport To START -->
										<div class="tab-pane fade" id="cab2-airport-to" role="tabpanel" aria-labelledby="cab2-airport-to-tab">
											<div class="row g-2 g-md-4">
												<!-- Pickup -->
												<div class="col-md-6 position-relative">
													<label class="form-label small" for="topickvalue">From</label>
													<div class="form-fs-lg form-control-transparent">

														<input type="text" class="form-select pick " data-search-enabled="true" name="topickup" id="topickvalue" style="font-weight: 500;font-size: 1.2rem;padding:16px 12px 12.8px">
													</div>

													<!-- Auto fill button -->
													<div class="btn-flip-icon z-index-9 mt-2 mt-md-1">
														<button type="button" class="btn btn-dark shadow btn-round mb-0 " onclick="toswap()"><i class="fa-solid fa-right-left"></i></button>
													</div>
												</div>

												<!-- Drop -->
												<div class="col-sm-6 text-sm-end">
													<label class="form-label small ms-3 ms-md-0 me-md-3" for="todropvalue">Airport</label>
													<div class="form-fs-lg form-control-transparent">

														<input type="text" class="form-select drop " data-search-enabled="true" name="todrop" id="todropvalue" style="font-weight: 500;font-size: 1.2rem;padding:16px 12px 12.8px">
													</div>
												</div>

												<!-- Date -->
												<div class="col-sm-6">
													<div class="form-fs-lg form-control-transparent">
														<label class="form-label small">Departure</label>
														<input id="datePicker" type="text" class="form-control flatpickr choosedate  " placeholder="Select date" name="airporttodate" data-min-date="<?php echo date('Y-m-d'); ?>">
													</div>
												</div>

												<!-- Time -->
												<div class="col-sm-6 text-sm-end">
													<div class="form-fs-lg form-control-transparent">
														<label class="form-label small ms-3 ms-md-0 me-md-3">Pickup time</label>
														<input id="timePicker" type="text" class="form-control flatpickr text-sm-end choosetime" data-enableTime="true" data-noCalendar="true" placeholder="Select time" name="airporttotime">
													</div>
												</div>

												<!-- Date -->

											</div> <!-- Row END -->
										</div>
										<!-- Airport To END -->

										<!-- Hourly START -->
										<!-- <div class="tab-pane fade" id="cab2-hourly" role="tabpanel" aria-labelledby="cab2-hourly-tab">
											<div class="row g-2 g-md-4">
												
												<div class="col-md-6 position-relative">
													<label class="form-label small">Pickup Location</label>
													<div class="form-fs-lg form-control-transparent">
														
														<input type="text" class="form-select pick " data-search-enabled="true" name="hourlypickup" id="hourlypickup" style="font-weight: 500;font-size: 1.2rem;padding:16px 12px 12.8px">
														<input type="text" class="form-select pick " data-search-enabled="true" name="hourlydrop" id="hourlydrop" value="" style="display:none">
														
													</div>

													
												</div>

												

												
												<div class="col-sm-6">
													<div class="form-fs-lg form-control-transparent">
														<label class="form-label small">Pickup Date</label>
														<input id="datePicker" type="text" class="form-control flatpickr choosedate  " placeholder="Select date" name="hourlydate" data-min-date="<?php echo date('Y-m-d'); ?>">
													</div>
												</div>


												
												<div class="col-sm-6 text-sm-end">
													<div class="form-fs-lg form-control-transparent">
														<label class="form-label small ms-3 ms-md-0 me-md-3">Pickup time</label>
														<input id="timePicker" type="text" class="form-control flatpickr text-sm-end choosetime" data-enableTime="true" data-noCalendar="true" placeholder="Select time" name="hourlytime">
													</div>
												</div>

												<div class="col-sm-6 text-sm-end">
													<label class="form-label small ms-3 ms-md-0 me-md-3">Selected Hours</label>
													<div class="form-fs-lg form-control-transparent">
														<select class="form-select js-choice" data-search-enabled="true" name="hourlyhours">
															<option value="">Select Hours</option>
															<option value="1 hr 20 kms">1 hr 20 kms</option>
															<option value="2 hr 40 kms">2 hr 40 kms</option>
															<option value="3 hr 60 kms">3 hr 60 kms</option>
															<option value="4 hr 80 kms">4 hr 80 kms</option>
															<option value="5 hr 100 kms">5 hr 100 kms</option>
															<option value="6 hr 120 kms">6 hr 120 kms</option>
															<option value="7 hr 140 kms">7 hr 140 kms</option>
															<option value="8 hr 160 kms">8 hr 160 kms</option>
															<option value="9 hr 180 kms">9 hr 180 kms</option>
															<option value="10 hr 200 kms">10 hr 200 kms</option>
														</select>
													</div>
												</div>

												
											</div> 
										</div> -->
										<!-- Hourly END -->
									</div>
									<!-- Tabs content END -->

									<!-- Button -->
									<div class="d-grid">
										<!-- <button class="btn btn-dark mb-0">Search Cabs</button> -->
										<!-- <button type="submit" onclick="window.location.href='cab-list.php'" class="btn btn-dark mb-0">Search Cabs</button> -->
										<!-- <button type="submit" onclick="window.location.href='cab-list.php'" class="btn btn-dark mb-0">Search Cabs</button> -->
										<button type="submit" onclick="checkLocations(event, this)" class="btn btn-dark mb-0">Search Cabs</button>
									</div>

								</form>
								<!-- Card-body END -->
							</div>
						</div>
						<!-- Search END -->
					</div>
				</div> <!-- Row END -->
			</div>
		</section>
		<!-- =======================
Main Banner END -->
		<!---------------------dates hide start------------------------------->
		<script>
			flatpickr('.flatpickr', {
				minDate: document.querySelector('.flatpickr').getAttribute('data-min-date'),
				// Add other options as needed
			});
		</script>
		<!---------------------dates hide end------------------------------->
		<!---------------------dates hide start------------------------------->
		<script>
			flatpickr('.flatpickr', {
				minDate: document.querySelector('.flatpickr').getAttribute('data-min-date'),
				// Add other options as needed
			});
		</script>
		<!---------------------dates hide end------------------------------->

		<!-- =======================
Best deal START -->
		<section class="pb-2 pb-lg-5">
			<div class="container">
				<!-- Slider START -->
				<div class="tiny-slider arrow-round arrow-blur arrow-hover">
					<div class="tiny-slider-inner" data-autoplay="true" data-arrow="true" data-edge="2" data-dots="false" data-items-xl="3" data-items-lg="2" data-items-md="1">
						<!-- Slider item -->
						<?php
						include "db.php";
						$sql = "SELECT * FROM offers WHERE category='Cabs' AND OfferStatus ='Active'";
						$result = mysqli_query($conn, $sql);
						if (mysqli_num_rows($result) > 0) {
							while ($row = mysqli_fetch_assoc($result)) {
								$cauponId = $row['offerId'];

								echo '<div>
            <div class="card border rounded-3 overflow-hidden">
                <div class="row g-0 align-items-center">
                    <!-- Image -->
                    <div class="col-sm-6">
                       <img src="assets/images/offer/' . $row['image'] . '" class="card-img rounded-0" alt="">

                    </div>

                    <!-- Title and content -->
                    <div class="col-sm-6">
                        <div class="card-body px-3">
                            <h6 class="card-title"><a href="coupon-offer-detail?CouponId=' . $row['offerId'] . '" class="stretched-link">' . $row['title'] . '</a></h6>

                            <p class="mb-0">Valid till: ' . $row['Detail'] . '</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>';
							}
						}
						?>

						<!-- Slider item -->
						<!-- <div>
							<div class="card border rounded-3 overflow-hidden">
								<div class="row g-0 align-items-center">
									
									<div class="col-sm-6">
										<img src="assets/images/offer/04.jpg" class="card-img rounded-0" alt="">
									</div>

									
									<div class="col-sm-6">
										<div class="card-body px-3">
											<h6 class="card-title"><a href="offer-detail.php" class="stretched-link">Up to 60% OFF</a></h6>
											<p class="mb-0">On Hotel Bookings Online</p>
										</div>
									</div>
								</div>
							</div>
						</div>

						
						<div>
							<div class="card border rounded-3 overflow-hidden">
								<div class="row g-0 align-items-center">
									
									<div class="col-sm-6">
										<img src="assets/images/offer/03.jpg" class="card-img rounded-0" alt="">
									</div>

									
									<div class="col-sm-6">
										<div class="card-body px-3">
											<h6 class="card-title"><a href="offer-detail.php" class="stretched-link">Book & Enjoy</a></h6>
											<p class="mb-0">20% Off on the best available room rate</p>
										</div>
									</div>
								</div>
							</div>
						</div>

						
						<div>
							<div class="card border rounded-3 overflow-hidden">
								<div class="row g-0 align-items-center">
									
									<div class="col-sm-6">
										<img src="assets/images/offer/02.jpg" class="card-img rounded-0" alt="">
									</div>

									
									<div class="col-sm-6">
										<div class="card-body px-3">
											<h6 class="card-title"><a href="offer-detail.php" class="stretched-link">Hot Summer Nights</a></h6>
											<p class="mb-0">Up to 3 nights free!</p>
										</div>
									</div>
								</div>
							</div>
						</div> -->
					</div>
				</div>
				<!-- Slider END -->
			</div>
		</section>
		<!-- =======================
Best deal END -->
		<!-- =======================
		Special offer START -->
		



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
					<div class="tiny-slider-inner mb-8" data-autoplay="true" data-arrow="true" data-edge="2" data-dots="false" data-items-xl="3" data-items-lg="3" data-items-md="2" data-items-sm="1">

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
Special offer END -->

		<!-- ======================Vehicle type display php start=========================-->
		<?php
		include "db.php";
		$countSedan = 0;
		$countMicro = 0;
		$countHatchback = 0;
		$countSUV = 0;
		$countPickUp = 0;
		$countCoupe = 0;


		$sql = "SELECT * FROM cabs";
		$resultCabs = $conn->query($sql);


		if ($resultCabs->num_rows > 0) {

			while ($row = $resultCabs->fetch_assoc()) {

				switch ($row['carModel']) {
					case 'Sedan':
						$countSedan++;
						break;
					case 'Micro':
						$countMicro++;
						break;
					case 'HATCHBACK':
						$countHatchback++;
						break;
					case 'SUV':
						$countSUV++;
						break;
					case 'Pick up':
						$countPickUp++;
						break;
					case 'Coupe':
						$countCoupe++;
						break;
				}
			}
		} else {

			echo "0 results";
		}
		?>

		<!-- ======================Vehicle type display php start=========================-->
		<!-- =======================
Fleet START -->
		<section class="pt-0 pt-md-5">
			<div class="container">

				<!-- Title -->
				<div class="row mb-4">
					<div class="col-12 text-center">
						<h2 class="mb-0">Our Awesome Vehicles</h2>
					</div>
				</div>

				<div class="row g-4">
					<!-- Fleet item -->
					<div class="col-sm-4 col-xl-2">
						<div class="card shadow text-center align-items-center  p-4">
							<!-- Image -->
							<div class="icon-xxl bg-light rounded-circle">
								<img src="assets/images/category/cab/seadan.svg" class="w-90px" alt="">
							</div>
							<!-- Card body -->

							<div class="card-body px-0 pb-0" style="margin-top: -40px;">
								<form class="card-body form-control-border p-3 p-sm-4" action="cab-list?vehicleType=Sedan" method="POST" >
									
									<h5 class="card-title card-title1">


										<!-- Tabs START -->
										<div class="nav nav-pills mb-3 tabmain" id="pills-tab" role="tablist" style="display:none;">
											<div class="form-check form-check-inline active tabs" id="cab2-one-way-tab" data-bs-toggle="pill" data-bs-target="#cab2-one-way" role="tab" aria-controls="cab2-one-way" aria-selected="true">
												<input class="form-check-input" type="radio" name="inlineRadioOptions" id="cabRadio1" value="Oneway" checked onclick="showDiv('cab2-one-way')" onchange="showActiveRadioButtonName()">
												<label class="form-check-label" for="cabRadio1">One Way</label>
											</div>
											<div class="form-check form-check-inline tabs" id="cab2-round-way-tab" data-bs-toggle="pill" data-bs-target="#cab2-round-way" role="tab" aria-controls="cab2-round-way" aria-selected="false">
												<input class="form-check-input" type="radio" name="inlineRadioOptions" id="cabRadio2" value="RoundTrip" onclick="showDiv('cab2-round-way')" onchange="showActiveRadioButtonName()">
												<label class="form-check-label" for="cabRadio2">Round Trip</label>
											</div>
											<div class="form-check form-check-inline" id="cab2-airport-from-tab" data-bs-toggle="pill" data-bs-target="#cab2-airport-from" role="tab" aria-controls="cab2-airport-from" aria-selected="false">
												<input class="form-check-input" type="radio" name="inlineRadioOptions" id="cabRadio3" value="AirportFrom" onclick="showDiv('cab2-airport-from')" onchange="showActiveRadioButtonName()">
												<label class="form-check-label" for="cabRadio3">Airport From</label>
											</div>
											<div class="form-check form-check-inline tabs2" id="cab2-airport-to-tab" data-bs-toggle="pill" data-bs-target="#cab2-airport-to" role="tab" aria-controls="cab2-airport-to" aria-selected="false">
												<input class="form-check-input" type="radio" name="inlineRadioOptions" id="cabRadio4" value="AirportTo" onclick="showDiv('cab2-airport-to')" onchange="showActiveRadioButtonName()">
												<label class="form-check-label" for="cabRadio4">Airport To</label>
											</div>
											<div class="form-check form-check-inline tabs2" id="cab2-hourly-tab" data-bs-toggle="pill" data-bs-target="#cab2-hourly" role="tab" aria-controls="cab2-hourly" aria-selected="false">
												<input class=" form-check-input" type="radio" name="inlineRadioOptions" id="cabRadio5" value="Hourly" onclick="showDiv('cab2-hourly')" onchange="showActiveRadioButtonName()">
												<label class="form-check-label" for="cabRadio5">Hourly</label>
											</div>
										</div>
										<!-- Tabs END -->


										<!-- Tabs content START -->
										<div class="tab-content my-4" id="pills-tabContent">
											<!-- One way START -->
											<div class="tab-pane fade show active" id="cab2-one-way" role="tabpanel" aria-labelledby="cab2-one-way-tab" style="display:none">
												<div class="row g-2 g-md-4">
													<!-- Pickup -->
													<div class="col-md-6 position-relative">
														<div class="form-fs-lg form-control-transparent">
															<label class="form-label small">Pickup</label>
															<!--														<select class="form-select js-choice" data-search-enabled="true" name="onewaypickup" id="pickupSelect">
															<option value="">Select location</option>
															<option>New York</option>
															<option>Canada</option>
															<option>Paris</option>
														</select>-->
															<input type="text" class="form-select pick" data-search-enabled="true" value="Hyderabad, Telangana, India"  name="onewaypickup" id="onewaypick" placeholder="Hyderabad, Telangana, India">
															<!--<input type="text" class="form-control fw-bold" id="onewaypick" placeholder="Enter pickup location" name="onewaypickup">-->
															
														</div>
														<!-- Auto fill button -->
														<div class="btn-flip-icon z-index-9 mt-2 mt-md-1">
															<button type="button" class="btn btn-dark shadow btn-round mb-0"  onclick="onewayswap()"><i class="fa-solid fa-right-left" id="arrowicon"></i></button>
														</div>
													</div>

													<!-- Drop -->
													<div class="col-md-6 text-md-end">
														<div class="form-fs-lg form-control-transparent">
															<label class="form-label small ms-3 ms-md-0 me-md-3">Drop</label>
															<!--														<select class="form-select js-choice" data-search-enabled="true" name="onewaydrop" id="dropSelect">
															<option value="">Select Location</option>
															<option>New York</option>
															<option>Canada</option>
															<option>Paris</option>
														</select>-->
															<input type="text" class="form-select drop " data-search-enabled="true" value="Bengaluru, Karnataka, India" name="onewaydrop" id="onewaydrop" placeholder="Bengaluru, Karnataka, India">
														</div>
													</div>

													<!-- Date -->
													<div class="col-md-6">
														<div class="form-fs-lg form-control-transparent">
															<label class="form-label small">Pickup Date</label>
															<input type="text" class="form-control flatpickr choosedate  " placeholder="Select date" name="onewaydate" data-min-date="<?php echo date('Y-m-d'); ?>">
														</div>
													</div>

													<!-- Time -->
													<div class="col-md-6 text-md-end">
														<div class="form-fs-lg form-control-transparent">
															<label class="form-label small ms-3 ms-md-0 me-md-3">Pickup time</label>
															<input type="text" class="form-control flatpickr text-md-end choosetime" data-enableTime="true" data-noCalendar="true" placeholder="Select time" name="onewaytime">
														</div>
													</div>
												</div>
											</div>


											<!-- One way END -->

										</div>
										<!-- Tabs content END -->

										<!-- Button -->
										<div class="d-grid">
											<!-- <button class="btn btn-dark mb-0">Search Cabs</button> -->
											<!-- <button type="submit" onclick="window.location.href='cab-list.php'" class="btn btn-dark mb-0">Search Cabs</button> -->
											<button type="submit" id="sedanButton" class="btn  mb-0 stretched-link form-control-border1" onclick="checkLocations(event, this)">Sedan</button>



										</div>

                                      

									</h5>
								</form>
								<!-- <span>(6 Cars)</span> -->
								<span>(<?php echo $countSedan ?> Cars)</span>
							</div>
						</div>
					</div>

					<!-- Fleet item -->
					<div class="col-sm-4 col-xl-2">
						<div class="card shadow text-center align-items-center h-100 p-4">
							<!-- Image -->
							<div class="icon-xxl bg-light rounded-circle">
								<img src="assets/images/cab/micro.png" class="w-90px" alt="">
							</div>
							<!-- Card body -->
							<div class="card-body px-0 pb-0" style="margin-top: -40px;">
								<form class="card-body form-control-border p-3 p-sm-4" action="cab-list?vehicleType=Micro" method="POST">
									<h5 class="card-title card-title1">

										<!-- Tabs START -->
										<div class="nav nav-pills mb-3 tabmain" id="pills-tab" role="tablist" style="display:none;">
											<div class="form-check form-check-inline active tabs" id="cab2-one-way-tab" data-bs-toggle="pill" data-bs-target="#cab2-one-way" role="tab" aria-controls="cab2-one-way" aria-selected="true">
												<input class="form-check-input" type="radio" name="inlineRadioOptions" id="cabRadio1" value="Oneway" checked onclick="showDiv('cab2-one-way')" onchange="showActiveRadioButtonName()">
												<label class="form-check-label" for="cabRadio1">One Way</label>
											</div>
											<div class="form-check form-check-inline tabs" id="cab2-round-way-tab" data-bs-toggle="pill" data-bs-target="#cab2-round-way" role="tab" aria-controls="cab2-round-way" aria-selected="false">
												<input class="form-check-input" type="radio" name="inlineRadioOptions" id="cabRadio2" value="RoundTrip" onclick="showDiv('cab2-round-way')" onchange="showActiveRadioButtonName()">
												<label class="form-check-label" for="cabRadio2">Round Trip</label>
											</div>
											<div class="form-check form-check-inline" id="cab2-airport-from-tab" data-bs-toggle="pill" data-bs-target="#cab2-airport-from" role="tab" aria-controls="cab2-airport-from" aria-selected="false">
												<input class="form-check-input" type="radio" name="inlineRadioOptions" id="cabRadio3" value="AirportFrom" onclick="showDiv('cab2-airport-from')" onchange="showActiveRadioButtonName()">
												<label class="form-check-label" for="cabRadio3">Airport From</label>
											</div>
											<div class="form-check form-check-inline tabs2" id="cab2-airport-to-tab" data-bs-toggle="pill" data-bs-target="#cab2-airport-to" role="tab" aria-controls="cab2-airport-to" aria-selected="false">
												<input class="form-check-input" type="radio" name="inlineRadioOptions" id="cabRadio4" value="AirportTo" onclick="showDiv('cab2-airport-to')" onchange="showActiveRadioButtonName()">
												<label class="form-check-label" for="cabRadio4">Airport To</label>
											</div>
											<div class="form-check form-check-inline tabs2" id="cab2-hourly-tab" data-bs-toggle="pill" data-bs-target="#cab2-hourly" role="tab" aria-controls="cab2-hourly" aria-selected="false">
												<input class=" form-check-input" type="radio" name="inlineRadioOptions" id="cabRadio5" value="Hourly" onclick="showDiv('cab2-hourly')" onchange="showActiveRadioButtonName()">
												<label class="form-check-label" for="cabRadio5">Hourly</label>
											</div>
										</div>
										<!-- Tabs END -->


										<!-- Tabs content START -->
										<div class="tab-content my-4" id="pills-tabContent">
											<!-- One way START -->
											<div class="tab-pane fade show active" id="cab2-one-way" role="tabpanel" aria-labelledby="cab2-one-way-tab" style="display:none">
												<div class="row g-2 g-md-4">
													<!-- Pickup -->
													<div class="col-md-6 position-relative">
														<div class="form-fs-lg form-control-transparent">
															<label class="form-label small">Pickup</label>
															<!--														<select class="form-select js-choice" data-search-enabled="true" name="onewaypickup" id="pickupSelect">
															<option value="">Select location</option>
															<option>New York</option>
															<option>Canada</option>
															<option>Paris</option>
														</select>-->
															<input type="text" class="form-select pick " data-search-enabled="true" value="Hyderabad, Telangana, India" name="onewaypickup" id="onewaypick" placeholder="Hyderabad, Telangana, India">
															<!--<input type="text" class="form-control fw-bold" id="onewaypick" placeholder="Enter pickup location" name="onewaypickup">-->
														</div>
														<!-- Auto fill button -->
														<div class="btn-flip-icon z-index-9 mt-2 mt-md-1">
															<button type="button" class="btn btn-dark shadow btn-round mb-0" onclick="onewayswap()"><i class="fa-solid fa-right-left" id="arrowicon"></i></button>
														</div>
													</div>

													<!-- Drop -->
													<div class="col-md-6 text-md-end">
														<div class="form-fs-lg form-control-transparent">
															<label class="form-label small ms-3 ms-md-0 me-md-3">Drop</label>
															<!--														<select class="form-select js-choice" data-search-enabled="true" name="onewaydrop" id="dropSelect">
															<option value="">Select Location</option>
															<option>New York</option>
															<option>Canada</option>
															<option>Paris</option>
														</select>-->
															<input type="text" class="form-select drop " data-search-enabled="true" value="Bengaluru, Karnataka, India" name="onewaydrop" id="onewaydrop" placeholder="Bengaluru, Karnataka, India">
														</div>
													</div>

													<!-- Date -->
													<div class="col-md-6">
														<div class="form-fs-lg form-control-transparent">
															<label class="form-label small">Pickup Date</label>
															<input type="text" class="form-control flatpickr choosedate  " placeholder="Select date" name="onewaydate" data-min-date="<?php echo date('Y-m-d'); ?>">
														</div>
													</div>

													<!-- Time -->
													<div class="col-md-6 text-md-end">
														<div class="form-fs-lg form-control-transparent">
															<label class="form-label small ms-3 ms-md-0 me-md-3">Pickup time</label>
															<input type="text" class="form-control flatpickr text-md-end choosetime" data-enableTime="true" data-noCalendar="true" placeholder="Select time" name="onewaytime">
														</div>
													</div>
												</div>
											</div>


											<!-- One way END -->

										</div>
										<!-- Tabs content END -->

										<!-- Button -->
										<div class="d-grid">
											<!-- <button class="btn btn-dark mb-0">Search Cabs</button> -->
											<!-- <button type="submit" onclick="window.location.href='cab-list.php'" class="btn btn-dark mb-0">Search Cabs</button> -->
											<button type="submit" id="microButton" class="btn  mb-0 stretched-link form-control-border1" onclick="checkLocations(event, this)">Micro</button>



										</div>

									</h5>
								</form>
								<!-- <span>(8 Cars)</span> -->
								<span>(<?php echo $countMicro ?> Cars)</span>
							</div>
						</div>
					</div>

					<!-- Fleet item -->
					<div class="col-sm-4 col-xl-2">
						<div class="card shadow text-center align-items-center h-100 p-4">
							<!-- Image -->
							<div class="icon-xxl bg-light rounded-circle">
								<img src="assets/images/cab/hatchback.png" class="w-90px" alt="">
							</div>
							<!-- Card body -->
							<div class="card-body px-0 pb-0" style="margin-top: -40px;">
								<h5 class="card-title card-title1">
									<form class="card-body form-control-border p-3 p-sm-4" action="cab-list?vehicleType=HATCHBACK" method="POST">
										<!-- Tabs START -->
										<div class="nav nav-pills mb-3 tabmain" id="pills-tab" role="tablist" style="display:none;">
											<div class="form-check form-check-inline active tabs" id="cab2-one-way-tab" data-bs-toggle="pill" data-bs-target="#cab2-one-way" role="tab" aria-controls="cab2-one-way" aria-selected="true">
												<input class="form-check-input" type="radio" name="inlineRadioOptions" id="cabRadio1" value="Oneway" checked onclick="showDiv('cab2-one-way')" onchange="showActiveRadioButtonName()">
												<label class="form-check-label" for="cabRadio1">One Way</label>
											</div>
											<div class="form-check form-check-inline tabs" id="cab2-round-way-tab" data-bs-toggle="pill" data-bs-target="#cab2-round-way" role="tab" aria-controls="cab2-round-way" aria-selected="false">
												<input class="form-check-input" type="radio" name="inlineRadioOptions" id="cabRadio2" value="RoundTrip" onclick="showDiv('cab2-round-way')" onchange="showActiveRadioButtonName()">
												<label class="form-check-label" for="cabRadio2">Round Trip</label>
											</div>
											<div class="form-check form-check-inline" id="cab2-airport-from-tab" data-bs-toggle="pill" data-bs-target="#cab2-airport-from" role="tab" aria-controls="cab2-airport-from" aria-selected="false">
												<input class="form-check-input" type="radio" name="inlineRadioOptions" id="cabRadio3" value="AirportFrom" onclick="showDiv('cab2-airport-from')" onchange="showActiveRadioButtonName()">
												<label class="form-check-label" for="cabRadio3">Airport From</label>
											</div>
											<div class="form-check form-check-inline tabs2" id="cab2-airport-to-tab" data-bs-toggle="pill" data-bs-target="#cab2-airport-to" role="tab" aria-controls="cab2-airport-to" aria-selected="false">
												<input class="form-check-input" type="radio" name="inlineRadioOptions" id="cabRadio4" value="AirportTo" onclick="showDiv('cab2-airport-to')" onchange="showActiveRadioButtonName()">
												<label class="form-check-label" for="cabRadio4">Airport To</label>
											</div>
											<div class="form-check form-check-inline tabs2" id="cab2-hourly-tab" data-bs-toggle="pill" data-bs-target="#cab2-hourly" role="tab" aria-controls="cab2-hourly" aria-selected="false">
												<input class=" form-check-input" type="radio" name="inlineRadioOptions" id="cabRadio5" value="Hourly" onclick="showDiv('cab2-hourly')" onchange="showActiveRadioButtonName()">
												<label class="form-check-label" for="cabRadio5">Hourly</label>
											</div>
										</div>
										<!-- Tabs END -->


										<!-- Tabs content START -->
										<div class="tab-content my-4" id="pills-tabContent">
											<!-- One way START -->
											<div class="tab-pane fade show active" id="cab2-one-way" role="tabpanel" aria-labelledby="cab2-one-way-tab" style="display:none">
												<div class="row g-2 g-md-4">
													<!-- Pickup -->
													<div class="col-md-6 position-relative">
														<div class="form-fs-lg form-control-transparent">
															<label class="form-label small">Pickup</label>
															<!--														<select class="form-select js-choice" data-search-enabled="true" name="onewaypickup" id="pickupSelect">
															<option value="">Select location</option>
															<option>New York</option>
															<option>Canada</option>
															<option>Paris</option>
														</select>-->
															<input type="text" class="form-select pick " data-search-enabled="true" value="Hyderabad, Telangana, India" name="onewaypickup" id="onewaypick" placeholder="Hyderabad, Telangana, India">
															<!--<input type="text" class="form-control fw-bold" id="onewaypick" placeholder="Enter pickup location" name="onewaypickup">-->
														</div>
														<!-- Auto fill button -->
														<div class="btn-flip-icon z-index-9 mt-2 mt-md-1">
															<button type="button" class="btn btn-dark shadow btn-round mb-0" onclick="onewayswap()"><i class="fa-solid fa-right-left" id="arrowicon"></i></button>
														</div>
													</div>

													<!-- Drop -->
													<div class="col-md-6 text-md-end">
														<div class="form-fs-lg form-control-transparent">
															<label class="form-label small ms-3 ms-md-0 me-md-3">Drop</label>
															<!--														<select class="form-select js-choice" data-search-enabled="true" name="onewaydrop" id="dropSelect">
															<option value="">Select Location</option>
															<option>New York</option>
															<option>Canada</option>
															<option>Paris</option>
														</select>-->
															<input type="text" class="form-select drop " value="Bengaluru, Karnataka, India" data-search-enabled="true" name="onewaydrop" id="onewaydrop" placeholder="Bengaluru, Karnataka, India">
														</div>
													</div>

													<!-- Date -->
													<div class="col-md-6">
														<div class="form-fs-lg form-control-transparent">
															<label class="form-label small">Pickup Date</label>
															<input type="text" class="form-control flatpickr choosedate  " placeholder="Select date" name="onewaydate" data-min-date="<?php echo date('Y-m-d'); ?>">
														</div>
													</div>

													<!-- Time -->
													<div class="col-md-6 text-md-end">
														<div class="form-fs-lg form-control-transparent">
															<label class="form-label small ms-3 ms-md-0 me-md-3">Pickup time</label>
															<input type="text" class="form-control flatpickr text-md-end choosetime" data-enableTime="true" data-noCalendar="true" placeholder="Select time" name="onewaytime">
														</div>
													</div>
												</div>
											</div>


											<!-- One way END -->

										</div>
										<!-- Tabs content END -->

										<!-- Button -->
										<div class="d-grid">
											<!-- <button class="btn btn-dark mb-0">Search Cabs</button> -->
											<!-- <button type="submit" onclick="window.location.href='cab-list.php'" class="btn btn-dark mb-0">Search Cabs</button> -->
											<button type="submit" id="sedanButton" class="btn  mb-0 stretched-link form-control-border1" onclick="checkLocations(event, this)">Hatchback</button>



										</div>

									</form>
								</h5>
								<!-- <span>(4 Cars)</span> -->
								<span>(<?php echo $countHatchback ?> Cars)</span>
							</div>
						</div>
					</div>

					<!-- Fleet item -->
					<div class="col-sm-4 col-xl-2">
						<div class="card shadow text-center align-items-center h-100 p-4">
							<!-- Image -->
							<div class="icon-xxl bg-light rounded-circle">
								<img src="assets/images/cab/suv.png" class="w-90px" alt="">
							</div>
							<!-- Card body -->
							<div class="card-body px-0 pb-0" style="margin-top: -40px;">
								<h5 class="card-title card-title1">
									<form class="card-body form-control-border p-3 p-sm-4" action="cab-list?vehicleType=SUV" method="POST">
										<!-- Tabs START -->
										<div class="nav nav-pills mb-3 tabmain" id="pills-tab" role="tablist" style="display:none;">
											<div class="form-check form-check-inline active tabs" id="cab2-one-way-tab" data-bs-toggle="pill" data-bs-target="#cab2-one-way" role="tab" aria-controls="cab2-one-way" aria-selected="true">
												<input class="form-check-input" type="radio" name="inlineRadioOptions" id="cabRadio1" value="Oneway" checked onclick="showDiv('cab2-one-way')" onchange="showActiveRadioButtonName()">
												<label class="form-check-label" for="cabRadio1">One Way</label>
											</div>
											<div class="form-check form-check-inline tabs" id="cab2-round-way-tab" data-bs-toggle="pill" data-bs-target="#cab2-round-way" role="tab" aria-controls="cab2-round-way" aria-selected="false">
												<input class="form-check-input" type="radio" name="inlineRadioOptions" id="cabRadio2" value="RoundTrip" onclick="showDiv('cab2-round-way')" onchange="showActiveRadioButtonName()">
												<label class="form-check-label" for="cabRadio2">Round Trip</label>
											</div>
											<div class="form-check form-check-inline" id="cab2-airport-from-tab" data-bs-toggle="pill" data-bs-target="#cab2-airport-from" role="tab" aria-controls="cab2-airport-from" aria-selected="false">
												<input class="form-check-input" type="radio" name="inlineRadioOptions" id="cabRadio3" value="AirportFrom" onclick="showDiv('cab2-airport-from')" onchange="showActiveRadioButtonName()">
												<label class="form-check-label" for="cabRadio3">Airport From</label>
											</div>
											<div class="form-check form-check-inline tabs2" id="cab2-airport-to-tab" data-bs-toggle="pill" data-bs-target="#cab2-airport-to" role="tab" aria-controls="cab2-airport-to" aria-selected="false">
												<input class="form-check-input" type="radio" name="inlineRadioOptions" id="cabRadio4" value="AirportTo" onclick="showDiv('cab2-airport-to')" onchange="showActiveRadioButtonName()">
												<label class="form-check-label" for="cabRadio4">Airport To</label>
											</div>
											<div class="form-check form-check-inline tabs2" id="cab2-hourly-tab" data-bs-toggle="pill" data-bs-target="#cab2-hourly" role="tab" aria-controls="cab2-hourly" aria-selected="false">
												<input class=" form-check-input" type="radio" name="inlineRadioOptions" id="cabRadio5" value="Hourly" onclick="showDiv('cab2-hourly')" onchange="showActiveRadioButtonName()">
												<label class="form-check-label" for="cabRadio5">Hourly</label>
											</div>
										</div>
										<!-- Tabs END -->


										<!-- Tabs content START -->
										<div class="tab-content my-4" id="pills-tabContent">
											<!-- One way START -->
											<div class="tab-pane fade show active" id="cab2-one-way" role="tabpanel" aria-labelledby="cab2-one-way-tab" style="display:none">
												<div class="row g-2 g-md-4">
													<!-- Pickup -->
													<div class="col-md-6 position-relative">
														<div class="form-fs-lg form-control-transparent">
															<label class="form-label small">Pickup</label>
															<!--														<select class="form-select js-choice" data-search-enabled="true" name="onewaypickup" id="pickupSelect">
															<option value="">Select location</option>
															<option>New York</option>
															<option>Canada</option>
															<option>Paris</option>
														</select>-->
															<input type="text" class="form-select pick " data-search-enabled="true" value="Hyderabad, Telangana, India" name="onewaypickup" id="onewaypick" placeholder="Hyderabad, Telangana, India">
															<!--<input type="text" class="form-control fw-bold" id="onewaypick" placeholder="Enter pickup location" name="onewaypickup">-->
														</div>
														<!-- Auto fill button -->
														<div class="btn-flip-icon z-index-9 mt-2 mt-md-1">
															<button type="button" class="btn btn-dark shadow btn-round mb-0" onclick="onewayswap()"><i class="fa-solid fa-right-left" id="arrowicon"></i></button>
														</div>
													</div>

													<!-- Drop -->
													<div class="col-md-6 text-md-end">
														<div class="form-fs-lg form-control-transparent">
															<label class="form-label small ms-3 ms-md-0 me-md-3">Drop</label>
															<!--														<select class="form-select js-choice" data-search-enabled="true" name="onewaydrop" id="dropSelect">
															<option value="">Select Location</option>
															<option>New York</option>
															<option>Canada</option>
															<option>Paris</option>
														</select>-->
															<input type="text" class="form-select drop " value="Bengaluru, Karnataka, India" data-search-enabled="true" name="onewaydrop" id="onewaydrop" placeholder="Bengaluru, Karnataka, India">
														</div>
													</div>

													<!-- Date -->
													<div class="col-md-6">
														<div class="form-fs-lg form-control-transparent">
															<label class="form-label small">Pickup Date</label>
															<input type="text" class="form-control flatpickr choosedate  " placeholder="Select date" name="onewaydate" data-min-date="<?php echo date('Y-m-d'); ?>">
														</div>
													</div>

													<!-- Time -->
													<div class="col-md-6 text-md-end">
														<div class="form-fs-lg form-control-transparent">
															<label class="form-label small ms-3 ms-md-0 me-md-3">Pickup time</label>
															<input type="text" class="form-control flatpickr text-md-end choosetime" data-enableTime="true" data-noCalendar="true" placeholder="Select time" name="onewaytime">
														</div>
													</div>
												</div>
											</div>


											<!-- One way END -->

										</div>
										<!-- Tabs content END -->

										<!-- Button -->
										<div class="d-grid">
											<!-- <button class="btn btn-dark mb-0">Search Cabs</button> -->
											<!-- <button type="submit" onclick="window.location.href='cab-list.php'" class="btn btn-dark mb-0">Search Cabs</button> -->
											<button type="submit" id="suvButton" class="btn  mb-0 stretched-link form-control-border1" onclick="checkLocations(event, this)">SUV</button>



										</div>

									</form>
								</h5>
								<!-- <span>(5 Cars)</span> -->
								<span>(<?php echo $countSUV ?> Cars)</span>
							</div>
						</div>
					</div>

					<!-- Fleet item -->
					<div class="col-sm-4 col-xl-2">
						<div class="card shadow text-center align-items-center h-100 p-4">
							<!-- Image -->
							<div class="icon-xxl bg-light rounded-circle">
								<img src="assets/images/cab/pickup.png" class="w-90px" alt="">
							</div>
							<!-- Card body -->
							<div class="card-body px-0 pb-0" style="margin-top: -40px;">
								<h5 class="card-title card-title1">
									<form class="card-body form-control-border p-3 p-sm-4" action="cab-list?vehicleType=Pickup" method="POST">
										<!-- Tabs START -->
										<div class="nav nav-pills mb-3 tabmain" id="pills-tab" role="tablist" style="display:none;">
											<div class="form-check form-check-inline active tabs" id="cab2-one-way-tab" data-bs-toggle="pill" data-bs-target="#cab2-one-way" role="tab" aria-controls="cab2-one-way" aria-selected="true">
												<input class="form-check-input" type="radio" name="inlineRadioOptions" id="cabRadio1" value="Oneway" checked onclick="showDiv('cab2-one-way')" onchange="showActiveRadioButtonName()">
												<label class="form-check-label" for="cabRadio1">One Way</label>
											</div>
											<div class="form-check form-check-inline tabs" id="cab2-round-way-tab" data-bs-toggle="pill" data-bs-target="#cab2-round-way" role="tab" aria-controls="cab2-round-way" aria-selected="false">
												<input class="form-check-input" type="radio" name="inlineRadioOptions" id="cabRadio2" value="RoundTrip" onclick="showDiv('cab2-round-way')" onchange="showActiveRadioButtonName()">
												<label class="form-check-label" for="cabRadio2">Round Trip</label>
											</div>
											<div class="form-check form-check-inline" id="cab2-airport-from-tab" data-bs-toggle="pill" data-bs-target="#cab2-airport-from" role="tab" aria-controls="cab2-airport-from" aria-selected="false">
												<input class="form-check-input" type="radio" name="inlineRadioOptions" id="cabRadio3" value="AirportFrom" onclick="showDiv('cab2-airport-from')" onchange="showActiveRadioButtonName()">
												<label class="form-check-label" for="cabRadio3">Airport From</label>
											</div>
											<div class="form-check form-check-inline tabs2" id="cab2-airport-to-tab" data-bs-toggle="pill" data-bs-target="#cab2-airport-to" role="tab" aria-controls="cab2-airport-to" aria-selected="false">
												<input class="form-check-input" type="radio" name="inlineRadioOptions" id="cabRadio4" value="AirportTo" onclick="showDiv('cab2-airport-to')" onchange="showActiveRadioButtonName()">
												<label class="form-check-label" for="cabRadio4">Airport To</label>
											</div>
											<div class="form-check form-check-inline tabs2" id="cab2-hourly-tab" data-bs-toggle="pill" data-bs-target="#cab2-hourly" role="tab" aria-controls="cab2-hourly" aria-selected="false">
												<input class=" form-check-input" type="radio" name="inlineRadioOptions" id="cabRadio5" value="Hourly" onclick="showDiv('cab2-hourly')" onchange="showActiveRadioButtonName()">
												<label class="form-check-label" for="cabRadio5">Hourly</label>
											</div>
										</div>
										<!-- Tabs END -->


										<!-- Tabs content START -->
										<div class="tab-content my-4" id="pills-tabContent">
											<!-- One way START -->
											<div class="tab-pane fade show active" id="cab2-one-way" role="tabpanel" aria-labelledby="cab2-one-way-tab" style="display:none">
												<div class="row g-2 g-md-4">
													<!-- Pickup -->
													<div class="col-md-6 position-relative">
														<div class="form-fs-lg form-control-transparent">
															<label class="form-label small">Pickup</label>
															<!--														<select class="form-select js-choice" data-search-enabled="true" name="onewaypickup" id="pickupSelect">
															<option value="">Select location</option>
															<option>New York</option>
															<option>Canada</option>
															<option>Paris</option>
														</select>-->
															<input type="text" class="form-select pick " data-search-enabled="true" value="Hyderabad, Telangana, India" name="onewaypickup" id="onewaypick" placeholder="Hyderabad, Telangana, India">
															<!--<input type="text" class="form-control fw-bold" id="onewaypick" placeholder="Enter pickup location" name="onewaypickup">-->
														</div>
														<!-- Auto fill button -->
														<div class="btn-flip-icon z-index-9 mt-2 mt-md-1">
															<button type="button" class="btn btn-dark shadow btn-round mb-0" onclick="onewayswap()"><i class="fa-solid fa-right-left" id="arrowicon"></i></button>
														</div>
													</div>

													<!-- Drop -->
													<div class="col-md-6 text-md-end">
														<div class="form-fs-lg form-control-transparent">
															<label class="form-label small ms-3 ms-md-0 me-md-3">Drop</label>
															<!--														<select class="form-select js-choice" data-search-enabled="true" name="onewaydrop" id="dropSelect">
															<option value="">Select Location</option>
															<option>New York</option>
															<option>Canada</option>
															<option>Paris</option>
														</select>-->
															<input type="text" class="form-select drop " value="Bengaluru, Karnataka, India" data-search-enabled="true" name="onewaydrop" id="onewaydrop" placeholder="Bengaluru, Karnataka, India">
														</div>
													</div>

													<!-- Date -->
													<div class="col-md-6">
														<div class="form-fs-lg form-control-transparent">
															<label class="form-label small">Pickup Date</label>
															<input type="text" class="form-control flatpickr choosedate  " placeholder="Select date" name="onewaydate" data-min-date="<?php echo date('Y-m-d'); ?>">
														</div>
													</div>

													<!-- Time -->
													<div class="col-md-6 text-md-end">
														<div class="form-fs-lg form-control-transparent">
															<label class="form-label small ms-3 ms-md-0 me-md-3">Pickup time</label>
															<input type="text" class="form-control flatpickr text-md-end choosetime" data-enableTime="true" data-noCalendar="true" placeholder="Select time" name="onewaytime">
														</div>
													</div>
												</div>
											</div>


											<!-- One way END -->

										</div>
										<!-- Tabs content END -->

										<!-- Button -->
										<div class="d-grid">
											<!-- <button class="btn btn-dark mb-0">Search Cabs</button> -->
											<!-- <button type="submit" onclick="window.location.href='cab-list.php'" class="btn btn-dark mb-0">Search Cabs</button> -->
											<button type="submit" id="pickupButton" class="btn  mb-0 stretched-link form-control-border1" onclick="checkLocations(event, this)">Pick Up</button>



										</div>

									</form>
								</h5>
								<!-- <span>(3 Pickup Truck)</span> -->
								<span>(<?php echo $countPickUp ?> Pickup Truck)</span>
							</div>
						</div>
					</div>

					<!-- Fleet item -->
					<div class="col-sm-4 col-xl-2">
						<div class="card shadow text-center align-items-center h-100 p-4">
							<!-- Image -->
							<div class="icon-xxl bg-light rounded-circle">
								<img src="assets/images/cab/coupe.png" class="w-90px" alt="">
							</div>
							<!-- Card body -->
							<div class="card-body px-0 pb-0" style="margin-top: -40px;">
								<h5 class="card-title card-title1">
									<form class="card-body form-control-border p-3 p-sm-4" action="cab-list?vehicleType=Coupe" method="POST">
										<!-- Tabs START -->
										<div class="nav nav-pills mb-3 tabmain" id="pills-tab" role="tablist" style="display:none;">
											<div class="form-check form-check-inline active tabs" id="cab2-one-way-tab" data-bs-toggle="pill" data-bs-target="#cab2-one-way" role="tab" aria-controls="cab2-one-way" aria-selected="true">
												<input class="form-check-input" type="radio" name="inlineRadioOptions" id="cabRadio1" value="Oneway" checked onclick="showDiv('cab2-one-way')" onchange="showActiveRadioButtonName()">
												<label class="form-check-label" for="cabRadio1">One Way</label>
											</div>
											<div class="form-check form-check-inline tabs" id="cab2-round-way-tab" data-bs-toggle="pill" data-bs-target="#cab2-round-way" role="tab" aria-controls="cab2-round-way" aria-selected="false">
												<input class="form-check-input" type="radio" name="inlineRadioOptions" id="cabRadio2" value="RoundTrip" onclick="showDiv('cab2-round-way')" onchange="showActiveRadioButtonName()">
												<label class="form-check-label" for="cabRadio2">Round Trip</label>
											</div>
											<div class="form-check form-check-inline" id="cab2-airport-from-tab" data-bs-toggle="pill" data-bs-target="#cab2-airport-from" role="tab" aria-controls="cab2-airport-from" aria-selected="false">
												<input class="form-check-input" type="radio" name="inlineRadioOptions" id="cabRadio3" value="AirportFrom" onclick="showDiv('cab2-airport-from')">
												<label class="form-check-label" for="cabRadio3">Airport From</label>
											</div>
											<div class="form-check form-check-inline tabs2" id="cab2-airport-to-tab" data-bs-toggle="pill" data-bs-target="#cab2-airport-to" role="tab" aria-controls="cab2-airport-to" aria-selected="false">
												<input class="form-check-input" type="radio" name="inlineRadioOptions" id="cabRadio4" value="AirportTo" onclick="showDiv('cab2-airport-to')" onchange="showActiveRadioButtonName()">
												<label class="form-check-label" for="cabRadio4">Airport To</label>
											</div>
											<div class="form-check form-check-inline tabs2" id="cab2-hourly-tab" data-bs-toggle="pill" data-bs-target="#cab2-hourly" role="tab" aria-controls="cab2-hourly" aria-selected="false">
												<input class=" form-check-input" type="radio" name="inlineRadioOptions" id="cabRadio5" value="Hourly" onclick="showDiv('cab2-hourly')" onchange="showActiveRadioButtonName()">
												<label class="form-check-label" for="cabRadio5">Hourly</label>
											</div>
										</div>
										<!-- Tabs END -->


										<!-- Tabs content START -->
										<div class="tab-content my-4" id="pills-tabContent">
											<!-- One way START -->
											<div class="tab-pane fade show active" id="cab2-one-way" role="tabpanel" aria-labelledby="cab2-one-way-tab" style="display:none">
												<div class="row g-2 g-md-4">
													<!-- Pickup -->
													<div class="col-md-6 position-relative">
														<div class="form-fs-lg form-control-transparent">
															<label class="form-label small">Pickup</label>
															<!--														<select class="form-select js-choice" data-search-enabled="true" name="onewaypickup" id="pickupSelect">
															<option value="">Select location</option>
															<option>New York</option>
															<option>Canada</option>
															<option>Paris</option>
														</select>-->
															<input type="text" class="form-select pick " data-search-enabled="true" value="Hyderabad, Telangana, India" name="onewaypickup" id="onewaypick" placeholder="Hyderabad, Telangana, India">
															<!--<input type="text" class="form-control fw-bold" id="onewaypick" placeholder="Enter pickup location" name="onewaypickup">-->
														</div>
														<!-- Auto fill button -->
														<div class="btn-flip-icon z-index-9 mt-2 mt-md-1">
															<button type="button" class="btn btn-dark shadow btn-round mb-0" onclick="onewayswap()"><i class="fa-solid fa-right-left" id="arrowicon"></i></button>
														</div>
													</div>

													<!-- Drop -->
													<div class="col-md-6 text-md-end">
														<div class="form-fs-lg form-control-transparent">
															<label class="form-label small ms-3 ms-md-0 me-md-3">Drop</label>
															<!--														<select class="form-select js-choice" data-search-enabled="true" name="onewaydrop" id="dropSelect">
															<option value="">Select Location</option>
															<option>New York</option>
															<option>Canada</option>
															<option>Paris</option>
														</select>-->
															<input type="text" class="form-select drop " value="Bengaluru, Karnataka, India" data-search-enabled="true" name="onewaydrop" id="onewaydrop" placeholder="Bengaluru, Karnataka, India">
														</div>
													</div>

													<!-- Date -->
													<div class="col-md-6">
														<div class="form-fs-lg form-control-transparent">
															<label class="form-label small">Pickup Date</label>
															<input type="text" class="form-control flatpickr choosedate  " placeholder="Select date" name="onewaydate" data-min-date="<?php echo date('Y-m-d'); ?>">
														</div>
													</div>

													<!-- Time -->
													<div class="col-md-6 text-md-end">
														<div class="form-fs-lg form-control-transparent">
															<label class="form-label small ms-3 ms-md-0 me-md-3">Pickup time</label>
															<input type="text" class="form-control flatpickr text-md-end choosetime" data-enableTime="true" data-noCalendar="true" placeholder="Select time" name="onewaytime">
														</div>
													</div>
												</div>
											</div>

											<!-- One way END -->

										</div>
										<!-- Tabs content END -->

										<!-- Button -->
										<div class="d-grid">
											<!-- <button class="btn btn-dark mb-0">Search Cabs</button> -->
											<!-- <button type="submit" onclick="window.location.href='cab-list.php'" class="btn btn-dark mb-0">Search Cabs</button> -->
											<button type="submit" id="coupeButton" class="btn  mb-0 stretched-link form-control-border1" onclick="checkLocations(event, this)">Coupe</button>
										</div>
									</form>
								</h5>
								<!-- <span>(9 Cars)</span> -->
								<span>(<?php echo $countCoupe ?> Cars)</span>
							</div>
						</div>
					</div>

				</div>
			</div>
		</section>

		<!-- =======================
Fleet END -->
		<?php include "whychooseus_incd.php" ?>
		<!-- =======================
Why Choose Us START -->

		<!-- =======================
Why Choose Us END -->

		<?php include "explorenearby_incd.php" ?>
		<?php include "testimonial_incd.php" ?>

		<?php include "downloadapp_incd.php" ?>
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
									<button class="accordion-button fw-bold rounded collapsed pe-5" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-1" aria-expanded="true" aria-controls="collapse-1">
										How Does it Work?
									</button>
								</h6>
								<!-- Body -->
								<div id="collapse-1" class="accordion-collapse collapse show" aria-labelledby="heading-1" data-bs-parent="#accordionFaq">
									<div class="accordion-body mt-3 pb-0">
										Simply book your trip through our user-friendly website, where you'll receive an instant confirmation email detailing your reservation. Upon arrival at the hotel, present your booking confirmation, and your check-in process is complete—effortless and hassle-free.
									</div>
								</div>
							</div>
							<!-- Item -->
							<div class="accordion-item mb-3">
								<h6 class="accordion-header font-base" id="heading-1">
									<button class="accordion-button fw-bold rounded collapsed pe-5" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-1" aria-expanded="true" aria-controls="collapse-1">
										How do I book a cab?
									</button>
								</h6>
								<!-- Body -->
								<div id="collapse-1" class="accordion-collapse collapse" aria-labelledby="heading-1" data-bs-parent="#accordionFaq">
									<div class="accordion-body mt-3 pb-0">
										To book a cab, you can use our mobile app, website, or call our customer service. Simply provide your location, destination, and preferred time.
									</div>
								</div>
							</div>

							<!-- Item -->
							<div class="accordion-item mb-3">
								<h6 class="accordion-header font-base" id="heading-2">
									<button class="accordion-button fw-bold rounded collapsed pe-5" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-2" aria-expanded="false" aria-controls="collapse-2">
										What are monthly tracked users?
									</button>
								</h6>
								<!-- Body -->
								<div id="collapse-2" class="accordion-collapse collapse" aria-labelledby="heading-2" data-bs-parent="#accordionFaq">
									<div class="accordion-body mt-3 pb-0">
										Monthly tracked users refer to the number of unique individuals or devices that are actively monitored or tracked within a specific month. In the context of our cab service, this metric represents the count of distinct users who utilize our cab booking platform or app during a given calendar month. </div>
								</div>
							</div>

							<!-- Item -->
							<div class="accordion-item mb-3">
								<h6 class="accordion-header font-base" id="heading-3">
									<button class="accordion-button fw-bold collapsed rounded pe-5" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-3" aria-expanded="false" aria-controls="collapse-3">
										What if I go with my prepaid monthly?
									</button>
								</h6>
								<!-- Body -->
								<div id="collapse-3" class="accordion-collapse collapse" aria-labelledby="heading-3" data-bs-parent="#accordionFaq">
									<div class="accordion-body mt-3 pb-0">
										If you have a prepaid monthly plan with us, you can enjoy the convenience of unlimited rides within your subscription period.
										Simply book your rides as usual through our app or website, and the fare will be covered by your prepaid plan
										. This is a cost-effective option for frequent travelers or commuters.
										Feel free to contact our customer support for more details on our prepaid monthly plans and how to sign up.
									</div>
								</div>
							</div>

							<!-- Item -->
							<div class="accordion-item mb-3">
								<h6 class="accordion-header font-base" id="heading-4">
									<button class="accordion-button fw-bold collapsed rounded pe-5" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-4" aria-expanded="false" aria-controls="collapse-4">
										What's the difference between cabs and taxi?
									</button>
								</h6>
								<!-- Body -->
								<div id="collapse-4" class="accordion-collapse collapse" aria-labelledby="heading-4" data-bs-parent="#accordionFaq">
									<div class="accordion-body mt-3 pb-0">
										<b>Cab</b> : Cab is more informal and can refer to any vehicle used for transportation, including taxis. However, it can also include rideshare vehicles like those operated by companies such as Uber or Lyft, as well as private cars used for hire through services like car rental agencies.<br /><br />

										<b>Taxi</b> : A taxi refers specifically to a licensed vehicle for hire, typically operated by a professional driver. Taxis are usually hailed on the street or booked through a centralized dispatch system. They are regulated by local authorities and often equipped with meters to calculate fares based on distance traveled.

									</div>
								</div>
							</div>

							<!-- Item -->
							<div class="accordion-item mb-3">
								<h6 class="accordion-header font-base" id="heading-5">
									<button class="accordion-button fw-bold collapsed rounded pe-5" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-5" aria-expanded="false" aria-controls="collapse-5">
										How can I check the fare for my Booking ride?
									</button>
								</h6>
								<!-- Body -->
								<div id="collapse-5" class="accordion-collapse collapse" aria-labelledby="heading-5" data-bs-parent="#accordionFaq">
									<div class="accordion-body mt-3 pb-0">
										To check the fare for your booking ride, simply input the details such as the distance of your journey and the number of passengers traveling directly into our booking portal. Our system will then provide you with a comprehensive pricing breakdown, including any additional charges or discounts applicable to your trip. This transparent process ensures that you have full visibility of the fare before confirming your booking, allowing you to make informed decisions about your travel arrangements.
									</div>
								</div>
							</div>

							<!-- Item -->
							<div class="accordion-item">
								<h6 class="accordion-header font-base" id="heading-6">
									<button class="accordion-button fw-bold collapsed rounded pe-5" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-6" aria-expanded="false" aria-controls="collapse-6">
										Do and Don'ts - Tips for a Safe Travel?
									</button>
								</h6>
								<!-- Body -->
								<div id="collapse-6" class="accordion-collapse collapse" aria-labelledby="heading-6" data-bs-parent="#accordionFaq">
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


	<!-- ============SignIn Modal============== -->
	<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
	<script>
		$(document).ready(function() {
			setInterval(function() {
				$('#modalLink').trigger('click');
			}, 300000);
		});
	</script>

	<?php
	if (!isset($_SESSION['user_id'])) {
		echo '<button type="button" class="nav-link" data-bs-toggle="modal" data-bs-target="#signinModal" id="modalLink" style="display:none">ModalPopup</button>';
	}
	?>

	<div class="modal fade" id="signinModal" tabindex="-1" role="dialog" aria-labelledby="loginmodal" aria-hidden="true">
		<!-- <div class="modal" id="selectSeats" tabindex="-1" role="dialog" aria-labelledby="loginmodal" aria-hidden="true" style="display: block; "> -->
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
												<a href="">
													<img class="h-0px mb-0" src="assets/images/image_bookyourtrips_logo.png" alt="logo">
												</a>
												<!-- Form START -->
												<form class="mt-4 text-start" method="POST">
													<!-- Email -->
													<div class="mb-3">
														<label class="form-label">Email</label>
														<input type="email" name="email" placeholder="example@gmail.com" class="form-control">
													</div>
													<!-- Password -->
													<div class="mb-3 position-relative">
														<label class="form-label">password</label>
														<input class="form-control fakepassword" name="password" placeholder="Password" type="password" id="psw-input">
													</div>
													<!-- Submit button -->
													<div><button type="submit" name="Submit" class="btn btn-primary w-100 mb-0 loginBtn">Login</button></div>
												</form>
												<!-- Form END -->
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


	<style>
		/* Calendar background */
.flatpickr-calendar {
    background: #ffffff;
    border: 1px solid #ddd;
}

/* Available days (clickable dates) */
.flatpickr-day {
    color: #000 !important;
    font-weight: 500;
}

/* Selected date */
.flatpickr-day.selected,
.flatpickr-day.startRange,
.flatpickr-day.endRange {
    background: #5143d9 !important;
    color: #fff !important;
}

/* Today highlight */
.flatpickr-day.today {
    border: 1px solid #5143d9;
}

/* Disabled / past dates */
.flatpickr-day.flatpickr-disabled,
.flatpickr-day.prevMonthDay,
.flatpickr-day.nextMonthDay {
    color: #ccc !important;
}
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
	<!-- ============SignIn Modal============== -->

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
	<script src="assets/vendor/flatpickr/js/flatpickr.min.js"></script>
	<script src="assets/vendor/tiny-slider/tiny-slider.js"></script>
	<script src="assets/vendor/glightbox/js/glightbox.js"></script>
	<!-- ThemeFunctions -->
	<script src="assets/js/functions.js"></script>

	<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCz0QKP5dW8_G7GOgN7vH8EwelZer8vb_M&libraries=places"></script>
     
<!-- Toast container for Google Places notifications -->
<div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 1055;">
    <div id="placesToast" class="toast align-items-center text-bg-danger border-0">
        <div class="d-flex">
            <div class="toast-body" id="placesToastMessage"></div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    </div>
</div>

<script>
function showToast(message, type = "danger") {
    var toastEl = document.getElementById('placesToast');
    var toastBody = document.getElementById('placesToastMessage');

    toastEl.classList.remove('text-bg-danger', 'text-bg-success');
    toastEl.classList.add(type === 'success' ? 'text-bg-success' : 'text-bg-danger');

    toastBody.innerText = message;

    var toast = new bootstrap.Toast(toastEl, { delay: 3000 });
    toast.show();
}

var lastSelectedDrop = null;
var pickupPlace = null;
var dropPlace = false;

var pickupInput = document.getElementById("onewaypick");
var pickupAutocomplete = new google.maps.places.Autocomplete(pickupInput, {
    types: ['(regions)'],
    componentRestrictions: { country: 'in' }
});

function filterNames(inputId) {
    var input, filter, options, option, txtValue;
    input = document.getElementById(inputId);
    filter = input.value.toUpperCase();
    options = input.getElementsByTagName('option');
    for (var i = 0; i < options.length; i++) {
        option = options[i];
        txtValue = option.textContent || option.innerText;
        option.style.display = txtValue.toUpperCase().indexOf(filter) > -1 ? "" : "none";
    }
}

var dropInput = document.getElementById("onewaydrop");
var dropAutocomplete = new google.maps.places.Autocomplete(dropInput, {
    types: ['(regions)'],
    componentRestrictions: { country: 'in' }
});

dropAutocomplete.addListener('place_changed', function() {
    dropPlace = dropAutocomplete.getPlace();

    if (!dropPlace.geometry) {
        showToast("No details available for input: '" + (dropPlace.name || "") + "'", "danger");
        return;
    }

    if (pickupPlace && arePlacesEqual(dropPlace, pickupPlace)) {
        document.getElementById('onewaydrop').value = '';
        showToast("Drop location cannot be the same as pickup location.", "danger");
    } else {
        lastSelectedDrop = dropPlace;
    }
});

pickupAutocomplete.addListener('place_changed', function() {
    pickupPlace = pickupAutocomplete.getPlace();

    if (!pickupPlace.geometry) {
        showToast("No details available for input: '" + (pickupPlace.name || "") + "'", "danger");
        return;
    }

    // Extract city/locality
    var addressComponents = pickupPlace.address_components;
    var city = "";
    if (addressComponents) {
        for (var i = 0; i < addressComponents.length; i++) {
            var types = addressComponents[i].types;
            if (types.includes("locality")) {
                city = addressComponents[i].long_name;
                break;
            } else if (types.includes("administrative_area_level_2")) {
                city = addressComponents[i].long_name;
            }
        }
    }
    document.getElementById('pickup_city').value = city;

    if (dropPlace && arePlacesEqual(pickupPlace, dropPlace)) {
        document.getElementById('onewaypick').value = '';
        showToast("Pickup location cannot be the same as the drop location.", "danger");
    } else if (pickupPlace.name === dropPlace.name) {
        document.getElementById('onewaypick').value = '';
        document.getElementById('onewaydrop').value = '';
        showToast("Pickup and drop locations cannot be the same.", "danger");
    }
});

function arePlacesEqual(place1, place2) {
    return place1.place_id === place2.place_id;
}
</script>


	<!-- ===============================Outstation Oneway API Script End====================== -->
	<!-- ===============================Oneway & Roundtrip button alert API Script Start====================== -->
<!-- Toast container for notifications -->
<div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 1055;">
    <div id="locationToast" class="toast align-items-center text-bg-danger border-0">
        <div class="d-flex">
            <div class="toast-body" id="locationToastMessage"></div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    </div>
</div>

<script>
function showToast(message, type = "danger") {
    var toastEl = document.getElementById('locationToast');
    var toastBody = document.getElementById('locationToastMessage');

    toastEl.classList.remove('text-bg-danger', 'text-bg-success');
    toastEl.classList.add(type === 'success' ? 'text-bg-success' : 'text-bg-danger');

    toastBody.innerText = message;

    var toast = new bootstrap.Toast(toastEl, { delay: 3000 });
    toast.show();
}

function checkLocations(event, button) {
    event.preventDefault();

    var form = button ? button.closest('form') : document.querySelector('form');
    if (!form) return;
    
    var activeTab = form.querySelector('.tabmain .form-check-inline.active');
    var type = activeTab ? activeTab.getAttribute('id').replace('-tab', '') : (form.id === 'searchForm' ? 'cab2-one-way' : 'cab2-one-way');

    var pickupName = '';
    var dropName = '';

    // Try to find inputs within the form first
    var pickupInput = form.querySelector('#onewaypick') || form.querySelector('#roundpick') || form.querySelector('#frompickvalue') || form.querySelector('#topickvalue') || form.querySelector('#hourlypickup');
    var dropInput = form.querySelector('#onewaydrop') || form.querySelector('#rounddrop') || form.querySelector('#fromdropvalue') || form.querySelector('#todropvalue') || form.querySelector('#hourlydrop');

    if (type === 'cab2-one-way') {
        pickupName = (form.querySelector('#onewaypick') || {value:''}).value;
        dropName = (form.querySelector('#onewaydrop') || {value:''}).value;
    } else if (type === 'cab2-round-way') {
        pickupName = (form.querySelector('#roundpick') || {value:''}).value;
        dropName = (form.querySelector('#rounddrop') || {value:''}).value;
    } else if (type === 'cab2-airport-from') {
        pickupName = (form.querySelector('#frompickvalue') || {value:''}).value;
        dropName = (form.querySelector('#fromdropvalue') || {value:''}).value;
    } else if (type === 'cab2-airport-to') {
        pickupName = (form.querySelector('#topickvalue') || {value:''}).value;
        dropName = (form.querySelector('#todropvalue') || {value:''}).value;
    } else if (type === 'cab2-hourly') {
        pickupName = (form.querySelector('#hourlypickup') || {value:''}).value;
        dropName = (form.querySelector('#hourlydrop') || {value:''}).value;
    }

    if (pickupName.trim() === '') {
        showToast("Pickup location cannot be empty.", "danger");
    } else if (type !== 'cab2-hourly' && (dropName === null || dropName.trim() === '')) {
        showToast("Drop location cannot be empty.", "danger");
    } else if (type !== 'cab2-hourly' && pickupName.trim().toLowerCase() === dropName.trim().toLowerCase()) {
        showToast("Pickup and drop locations cannot be the same.", "danger");
        var dInput = form.querySelector('#onewaydrop') || form.querySelector('#rounddrop');
        if (dInput) dInput.value = '';
    } else {
        form.submit();
    }
}
</script>

	<!-- ===============================Outstation Oneway & Roundtrip button alert API Script End====================== -->
	<!-- ===============================Outstation roundway API Script start====================== -->
	<script>
		document.addEventListener('DOMContentLoaded', function() {
			var pickupInput = document.getElementById("roundpick");
			var pickupAutocomplete = new google.maps.places.Autocomplete(pickupInput, {
				types: ['(regions)'],
				componentRestrictions: {
					country: 'in'
				}
			});

			var dropInput = document.getElementById("rounddrop");
			var dropAutocomplete = new google.maps.places.Autocomplete(dropInput, {
				types: ['(regions)'],
				componentRestrictions: {
					country: 'in'
				}
			});

			function checkLocations() {
				var pickupPlace = pickupAutocomplete.getPlace();
				var dropPlace = dropAutocomplete.getPlace();

				// Extract city/locality if pickupPlace changed
				if (pickupPlace && pickupPlace.address_components) {
					var city = "";
					for (var i = 0; i < pickupPlace.address_components.length; i++) {
						var types = pickupPlace.address_components[i].types;
						if (types.includes("locality")) {
							city = pickupPlace.address_components[i].long_name;
							break;
						} else if (types.includes("administrative_area_level_2")) {
							city = pickupPlace.address_components[i].long_name;
						}
					}
					document.getElementById('pickup_city').value = city;
				}

				if (pickupPlace && dropPlace && pickupPlace.place_id && dropPlace.place_id) {
					if (pickupPlace.place_id === dropPlace.place_id) {
						alert("Pickup and drop-off locations cannot be the same.");
						dropInput.value = "";
						dropAutocomplete.set('place', null);
					}
				}
			}

			pickupAutocomplete.addListener('place_changed', checkLocations);
			dropAutocomplete.addListener('place_changed', checkLocations);
		});
	</script>

	<!-- ===============================Outstation roundway API Script end====================== -->
	<!-- ===============================Airport to Transport API Script Start====================== -->

	<script>
		var input = document.getElementById("topickvalue");
		var autocomplete = new google.maps.places.Autocomplete(input, {
			types: ['(regions)'],
			componentRestrictions: {
				country: 'in'
			}
		});

		autocomplete.addListener('place_changed', function() {
			var place = autocomplete.getPlace();
			if (place && place.address_components) {
				var city = "";
				for (var i = 0; i < place.address_components.length; i++) {
					var types = place.address_components[i].types;
					if (types.includes("locality")) {
						city = place.address_components[i].long_name;
						break;
					} else if (types.includes("administrative_area_level_2")) {
						city = place.address_components[i].long_name;
					}
				}
				document.getElementById('pickup_city').value = city;
			}
		});

		function filterNames() {
			var input, filter, select, options, option, txtValue;
			input = document.getElementById("topickvalue");
			filter = input.value.toUpperCase();
			for (var i = 0; i < options.length; i++) {
				option = options[i];
				txtValue = option.textContent || option.innerText;
				if (txtValue.toUpperCase().indexOf(filter) > -1) {
					option.style.display = "";
				} else {
					option.style.display = "none";
				}
			}
		}

		var input = document.getElementById("todropvalue");
		var autocomplete = new google.maps.places.Autocomplete(input, {
			types: ["airport"],
			fields: ["name", "geometry"],
			 componentRestrictions: {
        country: "in"
    }
		});

		function filterNames() {
			var input, filter, select, options, option, txtValue;
			input = document.getElementById("todropvalue");
			filter = input.value.toUpperCase();
			for (var i = 0; i < options.length; i++) {
				option = options[i];
				txtValue = option.textContent || option.innerText;
				if (txtValue.toUpperCase().indexOf(filter) > -1) {
					option.style.display = "";
				} else {
					option.style.display = "none";
				}
			}
		}
	</script>
	<!-- ===============================Airport to Transport API Script End====================== -->
	<!-- ===============================Airport from Transport API Script start====================== -->
	<script>
		var input = document.getElementById("fromdropvalue");
		var autocomplete = new google.maps.places.Autocomplete(input, {
			types: ['(regions)'],
			componentRestrictions: {
				country: 'in'
			}
		});

		function filterNames() {
			var input, filter, select, options, option, txtValue;
			input = document.getElementById("fromdropvalue");
			filter = input.value.toUpperCase();
			for (var i = 0; i < options.length; i++) {
				option = options[i];
				txtValue = option.textContent || option.innerText;
				if (txtValue.toUpperCase().indexOf(filter) > -1) {
					option.style.display = "";
				} else {
					option.style.display = "none";
				}
			}
		}

		var input = document.getElementById("frompickvalue");
		var autocomplete = new google.maps.places.Autocomplete(input, {
			types: ["airport"],
			fields: ["name", "geometry", "address_components"],
			 componentRestrictions: {
        country: "in"
    }
			
		});

		autocomplete.addListener('place_changed', function() {
			var place = autocomplete.getPlace();
			if (place && place.address_components) {
				var city = "";
				for (var i = 0; i < place.address_components.length; i++) {
					var types = place.address_components[i].types;
					if (types.includes("locality")) {
						city = place.address_components[i].long_name;
						break;
					} else if (types.includes("administrative_area_level_2")) {
						city = place.address_components[i].long_name;
					}
				}
				document.getElementById('pickup_city').value = city;
			}
		});

		function filterNames() {
			var input, filter, select, options, option, txtValue;
			input = document.getElementById("frompickvalue");
			filter = input.value.toUpperCase();
			for (var i = 0; i < options.length; i++) {
				option = options[i];
				txtValue = option.textContent || option.innerText;
				if (txtValue.toUpperCase().indexOf(filter) > -1) {
					option.style.display = "";
				} else {
					option.style.display = "none";
				}
			}
		}
	</script>
	<!-- ===============================Airport from Transport API Script End====================== -->
	<!-- ===============================Hourly Rental API Script Start====================== -->

	<script>
		var input = document.getElementById("hourlypickup");
		var autocomplete = new google.maps.places.Autocomplete(input, {
			types: ['(regions)'],
			componentRestrictions: {
				country: 'in'
			}
		});

		autocomplete.addListener('place_changed', function() {
			var place = autocomplete.getPlace();
			if (place && place.address_components) {
				var city = "";
				for (var i = 0; i < place.address_components.length; i++) {
					var types = place.address_components[i].types;
					if (types.includes("locality")) {
						city = place.address_components[i].long_name;
						break;
					} else if (types.includes("administrative_area_level_2")) {
						city = place.address_components[i].long_name;
					}
				}
				document.getElementById('pickup_city').value = city;
			}
		});

		function filterNames() {
			var input, filter, select, options, option, txtValue;
			input = document.getElementById("hourlypickup");
			filter = input.value.toUpperCase();
			for (var i = 0; i < options.length; i++) {
				option = options[i];
				txtValue = option.textContent || option.innerText;
				if (txtValue.toUpperCase().indexOf(filter) > -1) {
					option.style.display = "";
				} else {
					option.style.display = "none";
				}
			}
		}
	</script>
	<!-- ===============================Hourly Rental API Script End====================== -->
	<!-- =============================Airport swap button start========================================= -->
	<script>
		const FROM_PICKUP_LABEL = "To";
		const FROM_DROP_LABEL = "Airport";
		const TO_PICKUP_LABEL = "From";
		const TO_DROP_LABEL = "Airport";

		function swapValuesAndLabels(input1Id, input2Id, radioId, label1Text, label2Text, name1, name2) {
			var input1 = document.getElementById(input1Id);
			var input2 = document.getElementById(input2Id);
			var radio = document.getElementById(radioId);

			if (input1.value !== input2.value) {
				var tempValue = input1.value;
				input1.value = input2.value;
				input2.value = tempValue;
			}

			radio.checked = true;

			document.querySelector('label[for="' + input1Id + '"]').innerText = label1Text;
			document.querySelector('label[for="' + input2Id + '"]').innerText = label2Text;

			input1.setAttribute('name', name1);
			input2.setAttribute('name', name2);
		}
	</script>
	<!-- =============================Airport swap button end========================================= -->

	<!-- =============================Airport From Script Start===================================== -->
	<script>
		function fromswap() {
			var activeRadio = document.querySelector('input[name="inlineRadioOptions"]:checked').id;

			if (activeRadio !== 'cabRadio4') {
				swapValuesAndLabels('frompickvalue', 'fromdropvalue', 'cabRadio4', TO_PICKUP_LABEL, TO_DROP_LABEL, 'frompickup', 'fromdrop');
				showDiv('cab2-airport-to', document.getElementById('cabRadio4'));

			} else {
				swapValuesAndLabels('frompickvalue', 'fromdropvalue', 'cabRadio3', FROM_DROP_LABEL, FROM_PICKUP_LABEL, 'topickup', 'todrop');
				showDiv('cab2-airport-from', document.getElementById('cabRadio3'));
			}
		}
	</script>


	<!-- =============================Airport From Script End===================================== -->
	<!-- =============================Airport To Script Start========================================= -->
	<script>
		function toswap() {
			var activeRadio = document.querySelector('input[name="inlineRadioOptions"]:checked').id;

			if (activeRadio !== 'cabRadio3') {
				swapValuesAndLabels('topickvalue', 'todropvalue', 'cabRadio3', FROM_PICKUP_LABEL, FROM_DROP_LABEL, 'topickup', 'todrop');
				showDiv('cab2-airport-from', document.getElementById('cabRadio3'));
			} else {
				swapValuesAndLabels('topickvalue', 'todropvalue', 'cabRadio4', TO_DROP_LABEL, TO_PICKUP_LABEL, 'frompickup', 'fromdrop');
				showDiv('cab2-airport-to', document.getElementById('cabRadio4'));
			}
		}
	</script>
	<!-- =============================Airport To Script End========================================= -->
	<!-- ===============================Active Location Name Script Start====================== -->
	<script>
		var pickup = "Hyderabad, Telangana, India";
		var drop = "Bengaluru, Karnataka, India";
		var airportPickup = "Rajiv Gandhi International Airport, Hyderabad, India";
        var airportDrop = "Kempegowda International Airport, Bengaluru, India";

		function setValues() {
			document.getElementById("onewaypick").value = pickup;
			document.getElementById("onewaydrop").value = drop;
			document.getElementById("roundpick").value = pickup;
			document.getElementById("rounddrop").value = drop;
			document.getElementById("frompickvalue").value = airportPickup;
			document.getElementById("fromdropvalue").value = drop;
			document.getElementById("topickvalue").value = pickup;
			document.getElementById("todropvalue").value = airportDrop;
			document.getElementById("hourlypickup").value = pickup;
			// document.getElementById("hourlydrop").value = drop;
		}

		window.onload = function() {
			setValues();
		};
	</script>

	<!-- ===============================Active Location Name Script End====================== -->

	<!-- ===============================Active Location Name Script End====================== -->
	<!-- <script>
		const timePickers = document.querySelectorAll('.choosetime');
		const defaultTime = '12:00 PM';
		timePickers.forEach(timePicker => {
			timePicker.value = defaultTime;
		});
	</script> -->
	<script>
		const timePickers = document.querySelectorAll('.choosetime');
		const defaultTime = new Date().toLocaleTimeString([], {
			hour: '2-digit',
			minute: '2-digit',
			hour12: true
		}).toUpperCase();
		timePickers.forEach(timePicker => {
			timePicker.value = defaultTime;
		});
	</script>
	<!-- ===================================Time Display Script End================================ -->
	<!-- ===================================Date Display Script start================================ -->
	<script>
		document.addEventListener("DOMContentLoaded", function() {
			const currentDate = new Date();
			const currentHour = currentDate.getHours();

			const currentYear = currentDate.getFullYear();

			const currentDay = currentDate.getDate();
			const currentMonth = currentDate.getMonth() + 1;

			const monthAbbreviations = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];

			const formattedCurrentDate = `${currentDay.toString().padStart(2, '0')} ${monthAbbreviations[currentMonth - 1]}`;

			const tomorrowDate = new Date(currentDate);
			tomorrowDate.setDate(currentDate.getDate() + 1);

			const tomorrowYear = tomorrowDate.getFullYear();
			const tomorrowMonth = tomorrowDate.getMonth() + 1;
			const tomorrowDay = tomorrowDate.getDate();

			const formattedTomorrowDate = `${tomorrowDay.toString().padStart(2, '0')} ${monthAbbreviations[tomorrowMonth - 1]}`;

			const departureInputs = document.querySelectorAll('.choosedate');
			const returnInputs = document.querySelectorAll('.choosereturndate');

			departureInputs.forEach(function(input) {
				input.value = formattedCurrentDate;
			});

			returnInputs.forEach(function(input) {
				input.value = formattedTomorrowDate;
				input.addEventListener('change', function() {
					const returnDate = new Date(input.value);
					const formattedReturnDate = `${returnDate.getDate().toString().padStart(2, '0')} ${monthAbbreviations[returnDate.getMonth()]}`;
					input.value = formattedReturnDate;
				});
			});

			departureInputs.forEach(function(input) {
				input.addEventListener('change', function() {
					const departureDate = new Date(input.value);
					let returnDate = new Date(departureDate);


					if (currentHour < 18) {
						returnDate.setDate(departureDate.getDate() + 1);
					}

					const formattedReturnDate = `${returnDate.getDate().toString().padStart(2, '0')} ${monthAbbreviations[returnDate.getMonth()]}`;
					returnInputs.forEach(function(returnInput) {
						returnInput.min = formattedReturnDate;
						returnInput.value = formattedReturnDate;

						const returnInputDate = new Date(returnInput.value);
						if (returnInputDate < departureDate) {
							returnInput.disabled = true;
						} else {
							returnInput.disabled = false;
						}
					});
				});
			});
		});
	</script>

	<script>
		document.addEventListener("DOMContentLoaded", function() {
			// Function to format date as DD Mon
			function formatDate(date) {
				const day = date.getDate().toString().padStart(2, '0');
				const monthAbbreviation = date.toLocaleString('default', {
					month: 'short'
				});
				return `${day} ${monthAbbreviation}`;
			}

			// Get current date
			const currentDate = new Date();
			const currentDay = currentDate.getDate();
			const currentMonth = currentDate.getMonth();
			const currentYear = currentDate.getFullYear();

			// Format current date as DD Mon
			const formattedCurrentDate = formatDate(currentDate);

			// Set current date to departure inputs
			const departureInputs = document.querySelectorAll('.choosedateActive');
			departureInputs.forEach(function(input) {
				input.value = formattedCurrentDate;
			});

			// Calculate and set tomorrow's date to return inputs
			const tomorrowDate = new Date(currentDate);
			tomorrowDate.setDate(currentDay + 1);
			const formattedTomorrowDate = formatDate(tomorrowDate);

			const returnInputs = document.querySelectorAll('.choosereturndateActive');
			returnInputs.forEach(function(input) {
				input.value = formattedTomorrowDate;
			});

			// Add event listeners for departure inputs
			departureInputs.forEach(function(input) {
				input.addEventListener('change', function() {
					const departureDate = new Date(this.value);
					const returnDate = new Date(departureDate);
					returnDate.setDate(departureDate.getDate() + 1);

					const formattedReturnDate = formatDate(returnDate);

					returnInputs.forEach(function(returnInput) {
						if (returnInput.value !== '' && new Date(returnInput.value) <= departureDate) {
							returnInput.value = formattedReturnDate;
						} else {
							returnInput.value = formattedReturnDate;
						}
					});
				});
			});

			// Add event listeners for return inputs
			returnInputs.forEach(function(returnInput) {
				returnInput.addEventListener('change', function() {
					const returnDate = new Date(this.value);
					const departureDate = new Date(departureInputs[0].value);

					if (returnDate <= departureDate) {
						alert("Return date should be after the pickup date.");
						this.value = ''; // Clear return date input
						this.focus(); // Set focus back to return date input
					}
				});
			});
		});
	</script>
    
	<!-- ===================================Date Display Script End================================ -->
      <script>   
	document.addEventListener("DOMContentLoaded", function () {

    const datePicker = flatpickr("#datePicker", {
        dateFormat: "d M",
        minDate: new Date(),
        maxDate: new Date().fp_incr(30), // ✅ only 1 month
        defaultDate: new Date(),

        onChange: function(selectedDates) {
            initializeTimePicker(selectedDates[0]);
        }
    });

    function initializeTimePicker(selectedDate) {

        const today = new Date();
        today.setHours(0,0,0,0);

        flatpickr("#timePicker", {
            enableTime:true,
            noCalendar:true,
            dateFormat:"h:i K",
            time_24hr:false,

            onOpen:function(selectedTimes,timeStr,timeInstance){

                const now = new Date();
                const hours24 = now.getHours();
                const minutes = String(now.getMinutes()).padStart(2,'0');

                const currentTime24 = `${hours24}:${minutes}`;

                if(selectedDate.setHours(0,0,0,0) === today.getTime()){
                    timeInstance.set('minTime', currentTime24);
                }else{
                    timeInstance.set('minTime',"00:00");
                }

            }

        });

    }

    initializeTimePicker(new Date());

});
					</script>
					
	<!-- <script>
    document.addEventListener("DOMContentLoaded", function () {
        // Initialize the date picker
        const datePicker = flatpickr("#datePicker", {
            dateFormat: "d M", // Format to "02 Oct"
            minDate: new Date(), // Disable past dates
            defaultDate: new Date(), // Optional: set default date to today (if needed)
            onChange: function(selectedDates) {
                initializeTimePicker(selectedDates[0]); // Reinitialize time picker on date change
            }
        });

        // Function to initialize time picker with time restriction logic
        function initializeTimePicker(selectedDate) {
            const today = new Date(); // Get current date
            today.setHours(0, 0, 0, 0); // Reset time to compare only date parts

            // Create time picker
            flatpickr("#timePicker", {
                enableTime: true,
                noCalendar: true,
                dateFormat: "h:i K", // 12-hour format with AM/PM
                time_24hr: false, // Use 12-hour format
                onOpen: function(selectedTimes, timeStr, timeInstance) {
                    const now = new Date();
                    const hours24 = now.getHours(); // Get hours in 24-hour format
                    const minutes = String(now.getMinutes()).padStart(2, '0');
                    const currentTime24 = `${hours24}:${minutes}`; // 24-hour format time

                    // If selected date is today, apply the time restriction logic
                    if (selectedDate.setHours(0, 0, 0, 0) === today.getTime()) {
                        timeInstance.set('minTime', currentTime24); // Restrict minTime to current time
                    } else {
                        timeInstance.set('minTime', "00:00"); // No restriction for future dates
                    }
                }
            });
        }

        // Initialize time picker on page load with the default selected date (today)
        initializeTimePicker(new Date());
    });
</script> -->
<script>
	document.addEventListener("DOMContentLoaded", function(){

const pickup = document.querySelector("input[name='rounddate']");
const returndate = document.querySelector("input[name='roundreturndate']");

returndate.addEventListener("change", function(){

let start = new Date(pickup.value);
let end = new Date(returndate.value);

let diff = (end - start) / (1000 * 60 * 60 * 24);

if(diff > 30){
alert("Round Trip maximum 30 days only allowed");
returndate.value="";
}

});

});
	</script>
</body>

</html>