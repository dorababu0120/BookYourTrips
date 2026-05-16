<?php
include "db.php";

if (isset($_GET['carListId'])) {
	$cabId = $_GET['carListId'];

	$sql = "SELECT * FROM cabs WHERE cabid = '$cabId'";
	$result = mysqli_query($conn, $sql);

	if ($result && mysqli_num_rows($result) > 0) {
		while ($row = mysqli_fetch_assoc($result)) {
			$cabListId = $row['cabid'];
			$company = $row['company'];
			$cname = $row['carName'];
			$rating = $row['rating'];
			$cmodel = $row['carModel'];
			$ctype = $row['carType'];
			$seats = $row['seats'];
			$cspaceSmall = $row['carSpaceSmall'];
			$fuel = $row['fuel'];
			$cdes = $row['carDescrption'];
			$wtime = $row['waitingTime'];
			$cancelation = $row['cancelation'];
			$hourlymin = $row['hourlymin'];
			$hours = $row['hours'];
			$hourlykm = $row['hourlykm'];
			$hourlyrs = $row['hourlyRs'];
			$hourlykms = $row['hourlyKms'];
		}
	} else {
		echo "No Id Found or Error: " . mysqli_error($conn);
	}
}

?>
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
		$laname = $row['lastname'];
		$mobile = $row['mobile'];
		$gend = $row['gender'];
		$email = $row['email'];
		$_SESSION["useremail"] = $email;
		$displayName = $fname ? $fname : substr($email, 0, 4);
		$file_path = "assets/user/" . $image;
	}

	$conn->close();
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
		$laname = $row['lastname'];
		$mobile = $row['mobile'];
		$gend = $row['gender'];
		$email = $row['email'];
		$displayName = $fname ? $fname : substr($email, 0, 4);
		$file_path = "assets/user/" . $image;
	}

	$conn->close();
}
?>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit'])) {
	if (!isset($_SESSION['user_id'])) {
		header("Location: sign-in.php");
		exit();
	}
	$_SESSION['booking_data'] = $_POST;
	header("Location: cab-booking.php?cabBookingId=" . urlencode($_POST['bookingcabid']));
	exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<style>
	#messageBox {
		
		display: none;
	}

	.message-success {
		color: green;
	}

	.message-error {
		color: red;
	}

	.sticky-sidebar {
		position: sticky;
		display: flex;
		top: 80px;
		display: flex;
		flex-direction: column;
	}
</style>

<head>
	<title>Cab Detail - BookYourTrips</title>

	<!-- Meta Tags -->
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<meta name="author" content="">
	<meta name="Keyword" content="book your cab">
	<meta name="description" content="View detailed information about your cab bookings effortlessly. Access all your taxi reservation details in one place for a 
	smooth and convenient travel experience. Ride with confidence and comfort.">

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
							echo '<li class="nav-item"><a class="nav-link" href="agentssignin.php">Listing</a></li>';
						}
						?>
						<li class="nav-item"> <a class="nav-link" href="contact.php"></i>Contact us</a> </li>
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
										<li> <a class="dropdown-item" href="index.php">Hotel Home</a></li>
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
									<a class="dropdown-item" href="docs/index.php" target="_blank">
										<i class="text-danger fa-fw bi bi-card-text me-2"></i>Documentation
									</a>
								</li>
								<li>
									<hr class="dropdown-divider">
								</li>
								<li>
									<a class="dropdown-item" href="rtl/index.php" target="_blank">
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
				<!-- <li class="nav-item"> <a class="nav-link active" href="index.php"><i class="fa-solid fa-hotel me-2"></i>Hotel</a> </li> -->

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
					<li><a class="dropdown-item" href="profile.php"><i class="bi bi-person fa-fw me-2"></i>Profile</a></li>
                    <li><a class="dropdown-item" href="cab-bookings"><i class="bi bi-bookmark-check fa-fw me-2"></i>My Bookings</a></li>
                    <li><a class="dropdown-item" href="hotel-wishlist"><i class="bi bi-heart fa-fw me-2"></i>My Wishlist</a></li>
                    
                    <li><a class="dropdown-item bg-danger-soft-hover" href="logout.php"><i class="bi bi-power fa-fw me-2"></i>Sign Out</a></li>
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
												<a href="sign-in.php" class="">												
													<div class="bg-body d-flex rounded-0 p-0t">
					<h3 class="micon"><i class="fa-solid fa-user"></i></h3>
					<div class="ms-0">
						<h1 class="heading">Customer Login</h1>
						<p class="mb-0 para">Login & check bookings</p>
					</div>
				</div></a>	</div>
				<div class="options">
												<a href="sign-in.php" class="">												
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
												<a href="sign-in.php" class="">												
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
		<!-- ==========================Php Start======================== -->

		<?php
		include "db.php";

		if (isset($_GET['carListId'])) {
			$cabId = $_GET['carListId'];

			$sql = "SELECT * FROM cabs WHERE cabid = '$cabId'";
			$result = mysqli_query($conn, $sql);

			if ($result && mysqli_num_rows($result) > 0) {
				while ($row = mysqli_fetch_assoc($result)) {
					$cabListId = $row['cabid'];
					$company = $row['company'];
					$cname = $row['carName'];
					$rating = $row['rating'];
					$cmodel = $row['carModel'];
					$ctype = $row['carType'];
					$seats = $row['seats'];
					$cspaceSmall = $row['carSpaceSmall'];
					$fuel = $row['fuel'];
					$cdes = $row['carDescrption'];
					$wtime = $row['waitingTime'];
					$cancelation = $row['cancelation'];
					$cPrice = $row['cabPrice'];
					$driver_id = $row['driver_id'];
				}
			} else {
				echo "No Id Found or Error: " . mysqli_error($conn); // Display error message
			}
		}

		?>
		<!-- ==========================Php End======================== -->
		<!-- =======================
Main Banner START -->
		<section class="pt-4">
			<div class="container position-relative">
				<!-- Title and button START -->
				<div class="row">
					<div class="col-12">
						<!-- Meta -->
						<div class="d-flex justify-content-between align-items-lg-center">
							<!-- Title -->

							<?php
							include 'db.php';

							$pickup = "";
							$town = "";
							$routetype = "";
							if (isset($_SESSION['user_id'])) {
								$_SESSION['user_id'] = $user_id;
							}
							// $user_id = $_SESSION['user_id'];
							$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : "";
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
								$pdate = $row['TripDate'];
								$ptime = $row['TripTime'];
								$rdate = $row['ReturnDate'];
								$rtime = $row['ReturnTime'];
								$rtype = $row['RouteType'];
								$srhrs = $row['SelectedHours'];
							}

							$conn->close();
							?>
							<ul class="nav nav-divider align-items-center mb-0">
								<li class="nav-item h4"><?php echo isset($pickup) ? $pickup : 'Hyderabad'; ?> - <?php echo isset($town) ? $town : 'Bengaluru'; ?></li>
								<li class="nav-item h5 fw-light"><?php echo isset($routetype) ? $routetype : 'Oneway'; ?></li>

							</ul>


							<!-- Buttons -->
							<!-- <div class="ms-3">
								
								<a href="#" class="btn btn-sm btn-light px-2 mb-0" role="button" id="dropdownShare" data-bs-toggle="dropdown" aria-expanded="false">
									<i class="fa-solid fa-fw fa-share-alt"></i>
								</a>
								
								<ul class="dropdown-menu dropdown-menu-end min-w-auto shadow rounded" aria-labelledby="dropdownShare">
									<li><a class="dropdown-item" href="#"><i class="fab fa-twitter-square me-2"></i>Twitter</a></li>
									<li><a class="dropdown-item" href="#"><i class="fab fa-facebook-square me-2"></i>Facebook</a></li>
									<li><a class="dropdown-item" href="#"><i class="fab fa-linkedin me-2"></i>LinkedIn</a></li>
									<li><a class="dropdown-item" href="#"><i class="fa-solid fa-copy me-2"></i>Copy link</a></li>
								</ul>
							</div> -->
						</div>
					</div>
				</div>
				<!-- Title and button END -->
			</div>
		</section>
		<!-- =======================
Main Banner END -->
		<?php
		include 'db.php';

		// Fetch distance from the database
		$sql = "SELECT * FROM location WHERE register_id = $user_id";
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



		include "db.php";
		$sql = "SELECT * FROM cabs where cabid=$cabId";

		$result = mysqli_query($conn, $sql);

		if (mysqli_num_rows($result) > 0) {
			$cabs = array();
			$row = mysqli_fetch_assoc($result);
			if ($row) {
				$cabs[] = $row;
				// $pickupDateTime= $row['pickupdate'];
				// $dropDateTime=$row['ReturnDate'];

				$hours = $row['hourlyRs'];
				$kms = $row['hourlyKms'];
				$isHourlyTrip = $tripType == 'Hourly';

				$isRoundTrip = $tripType == 'RoundTrip';

				$adjustedDistance = 0;
				$distancePrice = 0;
				$discountPrice = 0;
				$totalDiscountPrice = 0;
				$taxPrice = 0;
				$totalPrice = 0;
				$halfPrice = 0;

				if ($isHourlyTrip) {
					$adjustedDistance = ($hours * $kms) + intval($row['allowances']);
					$distancePrice = intval($adjustedDistance);
				} elseif ($isRoundTrip) {
					// 			$pickupDateTime = new DateTime($pickupdate);
					// $dropDateTime = new DateTime($dropDate);

					$intervals = ($tripdate->diff($returndate)->days) * 500;


					$interval = $intervals - 500;
					$adjustedDistance = $distance * 2;
					$distancePrice = intval($adjustedDistance) * intval($row['cabPrice']) + $interval;
				} else {
					$adjustedDistance = $distance;
					$distancePrice = intval($adjustedDistance) * intval($row['cabPrice']);
				}

				$discountPrice = round($distancePrice - ($distancePrice * $row['discount'] / 100));

				$totaldiscountPrice = $distancePrice - $discountPrice;
				// $taxprice = round(($discountPrice * $row['tax']) / 100);
				$taxprice = round(($distancePrice * $row['tax']) / 100);
				$totalprice = round(($distancePrice - $totaldiscountPrice) + $taxprice);
				$halfprice = round($totalprice / 2);

				// Additional calculation
				// $distances = $hours * $kms;
				// $distancePrice = $distance + intval($row['allowances']);
			}
		}
		?>
		<!-- =======================
Main Content START -->
		<section class="pt-0" style="padding-bottom: 9rem !important;">
			<div class="container" data-sticky-container>
				<div class="row g-4">

					<!-- Main content START -->
					<div class="col-xl-8">
						<div class="vstack gap-5">

							<!-- Main cab list START -->
							<div class="card border p-4">
								<!-- Card body START -->
								<div class="card-body p-0">
									<div class="row g-4 align-items-center">
										<!-- Image -->
										<div class="col-md-4">
											<div class="bg-light rounded-3 px-4 py-5">
												<img src="assets/images/category/cab/seadan.svg" alt="">
											</div>
										</div>

										<!-- card body -->
										<div class="col-md-8">
											<!-- Title and rating -->
											<div class="d-sm-flex justify-content-sm-between">
												<!-- Card title -->
												<div>
													<h4 class="card-title mb-2"><?php echo $company ?>, <?php echo $cname ?></h4>
													<ul class="nav nav-divider h6 fw-normal mb-2">
														<li class="nav-item"><?php echo $cmodel ?></li>
														<li class="nav-item"><?php echo $ctype ?></li>
														<li class="nav-item"><?php echo $seats ?></li>
														<li class="nav-item" style="color: <?php echo ($row['RefundType'] == 'Refundable' ? 'green' : 'red'); ?>;"><?php echo $row['RefundType']; ?></li>

													</ul>
												</div>
												<!-- Rating Star -->
												<ul class="list-inline mb-0">
													<?php for ($i = 1; $i <= 5; $i++) {
														if ($rating >= $i) {
															echo '<li class="list-inline-item me-0"><i class="bi bi-star-fill text-warning"></i></li>';
														} elseif ($rating >= $i - 0.5) {
															echo '<li class="list-inline-item me-0"><i class="bi bi-star-half text-warning"></i></li>';
														} else {
															echo '<li class="list-inline-item me-0"><i class="bi bi-star text-warning"></i></li>';
														}
													} ?>
												</ul>

											</div>
											<?php

											?>
											<!-- List -->
											<ul class="list-group list-group-borderless mt-2 mb-0">
												<?php
												// $routetype = '';
												if ($routetype !== 'Hourly') {
													echo '<li class="list-group-item d-flex pb-0 mb-0">
													<span class="h6 fw-normal mb-0"><i class="bi bi-check-circle me-2"></i>' . $adjustedDistance . ' Kms ' . $cdes . ' ' . $cPrice . ' ₹/Km' . '</span>
													</li>';
												} else {
													echo '
													<span class="h6 fw-normal mb-1"><i class="bi bi-check-circle me-2" ></i>₹' . $hourlyrs . ' ' . $hourlykm . ' ' . $hourlykms . ' Kms</span>
											<div class="" style="display:flex;margin-top: 7px;">
											<p class="h6 fw-normal mb-0"><i class="bi bi-check-circle me-2" ></i>₹ ' . $hourlymin . '</p>
											<p class="h6 fw-normal mb-0 " id="hourly" style="margin-left: 6px;"> ' . $hours . ' </p>
											</div>';
												}
												?>

												<li class="list-group-item d-flex pb-0 mb-0">
													<span class="h6 fw-normal mb-0"><i class="bi bi-check-circle me-2"></i><?php echo $cspaceSmall ?></span>
												</li>
												<li class="list-group-item d-flex pb-0 mb-0">
													<span class="h6 fw-normal mb-0"><i class="bi bi-check-circle me-2"></i><?php echo $fuel ?> Car</span>
												</li>
											</ul>
										</div>
									</div>
								</div>
								<!-- Card body END -->

								<!-- Card footer -->
								<div class="card-footer p-0 pt-4">
									<div class="hstack gap-3 flex-wrap">
										<!-- Item -->
										<h6 class="bg-success bg-opacity-10 text-success fw-light rounded-2 d-inline-block mb-0 py-2 px-4">
											<?php echo $cancelation ?>
										</h6>

										<!-- Item -->
										<?php
										if ($routetype !== 'Hourly') {
											echo '<h6 class="bg-success bg-opacity-10 text-success fw-light rounded-2 d-inline-block mb-0 py-2 px-4">';
											echo $wtime;
											echo '</h6>';
										}
										?>

									</div>
								</div>
							</div>
							<!-- Main cab list END -->

							<!-- Trip Details START -->
							<div class="card border">
								<!-- Card header -->
								<div class="card-header border-bottom bg-transparent">
									<h4 class="mb-0">Trip Details</h4>
								</div>

								<!-- Card body START -->
								<div class="card-body">
									<!-- Form START -->
									<form id="billingForm" class="row g-4" method="POST" name="billingForm" onsubmit="return validation()">
										<!-- <form class="row g-4" method="POST" name="billingForm" onsubmit="return validation()"> -->
										<!-- Input -->
										<div class="col-md-6">
											<div class="form-control-bg-light">
												<label class="form-label">Pickup Address</label>
												<input type="text" class="form-control form-control-lg" name='pickupadd' placeholder="Enter exact pick up address" value="<?php echo $pickup ?>" readonly>
												<!-- <div class="form-text">This will help our cab driver reach you on time.</div> -->
											</div>
										</div>

										<!-- Input -->
										<div class="col-md-6">
											<div class="form-control-bg-light">
												<label class="form-label">Drop Address</label>
												<input type="text" class="form-control form-control-lg" name='dropadd' placeholder="Enter drop address" value="<?php echo $town ?>" readonly>
											</div>
										</div>
										<div class="col-md-6">
											<div class="form-control-bg-light">
												<label class="form-label">Pickup Date</label>
												<input type="text" class="form-control form-control-lg" name='' placeholder="Enter your mobile number" value='<?php echo $pdate ?>' disabled>

											</div>
										</div>
										<div class="col-md-6">
											<div class="form-control-bg-light">
												<label class="form-label">Pickup Time</label>
												<input type="text" class="form-control form-control-lg" name='' placeholder="Enter your mobile number" value='<?php echo $ptime ?>' disabled>
											</div>
										</div>

										<h5 class="mb-0 mt-4">Traveler Information</h5>

										<!-- Radio button -->
										<div class="col-md-4">
											<label class="form-label">Gender</label>
											<div>
												<div class="btn-group" role="group" aria-label="Basic radio toggle button group">
													<input type="radio" class="btn-check" name="gender" value="Male" id="btnradio1" <?php if ($gend == 'Male' || $gend == 'male') echo 'checked'; ?>>
													<label class="btn btn-lg btn-light btn-dark-bg-check mb-0" for="btnradio1">Male</label>

													<input type="radio" class="btn-check" name="gender" value="Female" id="btnradio2" <?php if ($gend == 'Female' || $gend == 'female') echo 'checked'; ?>>
													<label class="btn btn-lg btn-light btn-dark-bg-check mb-0" for="btnradio2">Female</label>
												</div>

											</div>
										</div>

										<!-- Input -->
										<div class="col-md-8">
											<div class="form-control-bg-light">
												<label class="form-label">Name</label>
												<input type="text" class="form-control form-control-lg" name='billing_name' placeholder="Enter your name" value="<?php echo $fname ?>">
											</div>
										</div>

										<!-- Input -->
										<div class="col-md-6">
											<div class="form-control-bg-light">
												<label class="form-label">Email id</label>
												<input type="email" class="form-control form-control-lg" name='email' placeholder="Enter your email" value="<?php echo $email ?>" required>
											</div>
										</div>

										<!-- Input -->
										<div class="col-md-6">
											<div class="form-control-bg-light">
												<label class="form-label">Mobile number</label>
												<input type="text" class="form-control form-control-lg" name='phone' placeholder="Enter your mobile number" required value="<?php echo $mobile ?>">
											</div>
										</div>
										<input type="text" class="form-control form-control-lg" name='bookinguserid' placeholder="Enter your mobile number" value='<?php echo $user_id ?>' hidden>
										<input type="text" class="form-control form-control-lg" name='bookingcabid' placeholder="Enter your mobile number" value='<?php echo $cabId ?>' hidden>
										<input type="text" class="form-control form-control-lg" name='pickup' placeholder="Enter your mobile number" value='<?php echo $origin ?>' hidden>
										<input type="text" class="form-control form-control-lg" name='destination' placeholder="Enter your mobile number" value='<?php echo $dest ?>' hidden>
										<input type="text" class="form-control form-control-lg" name='totalprice' placeholder="Enter your mobile number" value='<?php echo $totalprice ?>' hidden>
										<input type="text" class="form-control form-control-lg" name='status' placeholder="Enter your mobile number" value='Active' hidden>
										<input type="text" class="form-control form-control-lg" name='bookingdriverid' placeholder="Enter your mobile number" value='<?php echo $driver_id ?>' hidden>
										<input type="text" class="form-control form-control-lg" name='pickupdate' placeholder="Enter your mobile number" value='<?php echo $pdate ?>' hidden>
										<input type="text" class="form-control form-control-lg" name='pickuptime' placeholder="Enter your mobile number" value='<?php echo $ptime ?>' hidden>
										<input type="text" class="form-control form-control-lg" name='returndate' placeholder="Enter your mobile number" value='<?php echo $rdate ?>' hidden>
										<input type="text" class="form-control form-control-lg" name='returntime' placeholder="Enter your mobile number" value='<?php echo $rtime ?>' hidden>
										<input type="text" class="form-control form-control-lg" name='routetype' placeholder="Enter your mobile number" value='<?php echo $rtype ?>' hidden>
										<input type="text" class="form-control form-control-lg" name='selectedhours' placeholder="Enter your mobile number" value='<?php echo $srhrs ?>' hidden>


										<!-- Form END -->
								</div>

								<!-- Card body END -->
							</div>
							<!-- Trip Details END -->

							<!-- Driver and cab detail START -->
							<div class="card bg-transparent">

								<!-- Card header -->
								<div class="card-header border-bottom bg-transparent px-0 pt-0 ">
									<h4 class="mb-0">Driver and Cab details</h4>
								</div>

								<!-- Card body -->
								<div class="card-body pt-4 p-0">
									<!-- List -->
									<ul>
										<li class="mb-2">Cab and driver details will be shared on your registered phone.</li>
										<li class="mb-2">Due to traffic or any other unavoidable reason, the pickup may be delayed for 30 minutes.</li>
										<li>For nighttime driving (between 11:00 pm to 7:00 am) on any of the nights, there will be a night driver charge of ₹100.</li>
									</ul>

									<!-- Cab images -->
									<h5>Cab Images</h5>

									<!-- Alert box -->
									<div class="alert alert-warning" role="alert">
										All pictures shown are for illustration purposes only. The actual product may vary due to product enhancement.
									</div>

									<!-- Images -->
									<div class="row">
										<!-- Slider START -->
										<div class="tiny-slider arrow-round arrow-xs arrow-dark">
											<div class="tiny-slider-inner rounded-2" data-autoplay="false" data-arrow="true" data-dots="false" data-items="3" data-items-sm="2">
												<?php
												// Base images (Defaults)
												$displayImages = [
													['path' => 'assets/images/CabAgent/', 'file' => '01.jpg'],
													['path' => 'assets/images/CabAgent/', 'file' => '02.jpg'],
													['path' => 'assets/images/CabAgent/', 'file' => '03.jpg'],
													['path' => 'assets/images/CabAgent/', 'file' => '04.jpg']
												];

												// Add custom images from DB
												$dbImages = explode(',', $row['image'] ?? '');
												if (!empty($row['img_1'])) $dbImages[] = $row['img_1'];
												if (!empty($row['img_2'])) $dbImages[] = $row['img_2'];
												if (!empty($row['img_3'])) $dbImages[] = $row['img_3'];

												foreach ($dbImages as $img) {
													$img = trim($img);
													if (!empty($img)) {
														// Check if it's already one of our defaults to avoid literal duplicates
														// But matching by filename is safest here.
														$isDefault = false;
														foreach ($displayImages as $def) {
															if ($def['file'] === $img) {
																$isDefault = true;
																break;
															}
														}
														if (!$isDefault) {
															$displayImages[] = ['path' => 'assets/images/cab/', 'file' => $img];
														}
													}
												}

												foreach ($displayImages as $imgData) {
													$imgPath = $imgData['path'] . $imgData['file'];
													echo '<div>
														<a class="w-100 h-100" data-glightbox data-gallery="gallery" href="' . $imgPath . '">
															<div class="card card-element-hover card-overlay-hover overflow-hidden">
																<!-- Image -->
																<img src="' . $imgPath . '" class="rounded-3" alt="" style="width: 100%; height: 200px; object-fit: cover;">
																<!-- Full screen button -->
																<div class="hover-element w-100 h-100">
																	<i class="bi bi-fullscreen fs-6 text-white position-absolute top-50 start-50 translate-middle bg-dark rounded-1 p-2 lh-1"></i>
																</div>
															</div>
														</a>
													</div>';
												}
												?>

											</div>

										</div>
										<!-- Slider END -->
									</div>
								</div>

							</div>
							<!-- Driver and cab detail END -->

							<!-- Inclusion & Exclusion START -->
							<div class="card bg-transparent">
								<!-- Card header -->
								<div class="card-header border-bottom bg-transparent px-0 pt-0 ">
									<h4 class="mb-0">Inclusion & Exclusion</h4>
								</div>

								<!-- Card body START -->
								<div class="card-body pt-4 p-0">
									<!-- Detail START -->
									<div class="row g-3">
										<!-- List -->
										<div class="col-sm-6">
											<h5>Included in your price</h5>
											<ul class="list-group list-group-borderless mb-0">
												<li class="list-group-item mb-0 pb-0"><i class="fa-solid fa-check text-success me-1"></i>
													State tax
												</li>
												<li class="list-group-item mb-0 pb-0"><i class="fa-solid fa-check text-success me-1"></i>
													Toll charge
												</li>
												<li class="list-group-item mb-0 pb-0"><i class="fa-solid fa-check text-success me-1"></i>
													Driver Allowance
												</li>
												<li class="list-group-item mb-0 pb-0"><i class="fa-solid fa-check text-success me-1"></i>
													Only one pickup and drop
												</li>
											</ul>
										</div>

										<!-- List -->
										<div class="col-sm-6">
											<h5>Extra charge</h5>
											<ul class="list-group list-group-borderless mb-0">
												<li class="list-group-item mb-0 pb-0"><i class="bi bi-x-lg text-danger me-1"></i>
													Fare beyond 600kms
												</li>
												<li class="list-group-item mb-0 pb-0"><i class="bi bi-x-lg text-danger me-1"></i>
													Airport entry charge
												</li>
											</ul>
										</div>
									</div>
									<!-- Detail END -->
								</div>
								<!-- Card body END -->
							</div>
							<!-- Inclusion & Exclusion END -->

							<!-- Safety Guidelines START -->
							<div class="card bg-transparent">
								<!-- Card header -->
								<div class="card-header border-bottom bg-transparent px-0 pt-0">
									<h4 class="mb-0">Safety Guidelines</h4>
								</div>

								<!-- Card body START -->
								<div class="card-body pt-4 p-0">
									<ul class="list-group list-group-borderless mb-0">
										<li class="list-group-item h6 fw-light d-flex mb-0" style="font-family: 'Dm Sans', sans-serif;">
											<i class="bi bi-arrow-right me-2"></i>All customers boarding the cab need to wear masks and should sanitize before and after every ride.
										</li>
										<li class="list-group-item h6 fw-light d-flex mb-0" style="font-family: 'Dm Sans', sans-serif;">
											<i class="bi bi-arrow-right me-2"></i>To avoid re-circulation of air, the AC will be switched off and windows will be kept open during all rides.
										</li>
										<li class="list-group-item h6 fw-light d-flex mb-0" style="font-family: 'Dm Sans', sans-serif;">
											<i class="bi bi-arrow-right me-2"></i>Only two passengers per ride will be allowed in the cab. They will also be urged to sit by the windows on the rear of the car.
										</li>
										<li class="list-group-item h6 fw-light d-flex mb-0" style="font-family: 'Dm Sans', sans-serif;">
											<i class="bi bi-arrow-right me-2"></i>To help maintain social distancing, customers are urged to load and unload luggage themselves.
										</li>
										<li class="list-group-item h6 fw-light d-flex mb-0" style="font-family: 'Dm Sans', sans-serif;">
											<i class="bi bi-arrow-right me-2"></i>Customers are encouraged to make cashless payments for the rides to avoid any unnecessary contact.
										</li>
									</ul>
								</div>
								<!-- Card body END -->
							</div>
							<!-- Safety Guidelines END -->
						</div>
					</div>
					<!-- Main content END -->

					<!-- Sidebar START -->
					<aside class="col-xl-4 sticky-sidebar">
						<div class="asidesticky" data-sticky data-margin-top="80" data-sticky-for="1199">
							<div class="card card-body bg-light p-4">
								<!-- Title -->
								<h6 class="text-danger fw-normal">Price Summary</h6>

								<!-- List -->
								<ul class="list-group list-group-borderless mb-0">
									<li class="list-group-item d-flex justify-content-between">
										<span class="h6 fw-light mb-0">Base Price</span>
										<span class="h6 fw-light mb-0">₹<?php echo $distancePrice ?></span>
									</li>
									<li class="list-group-item d-flex justify-content-between">
										<span class="h6 fw-light mb-0">Tax</span>
										<span class="h6 fw-light mb-0">+ ₹<?php echo $taxprice ?></span>
									</li>
									<li class="list-group-item d-flex justify-content-between">
										<span class="h6 fw-light mb-0">Offer Discount</span>
										<span id="totaldiscountPriceDisplay" class="h6 fw-light mb-0">- ₹<?php echo $totaldiscountPrice ?></span>
									</li>
									<li class="list-group-item d-flex justify-content-between align-items-center">
										<span class="h6 fw-light mb-0">Coupon Discount</span>
										<span class="h6 fw-light mb-0" id="couponDiscount">₹0</span>
									</li>
									<!-- <li class="list-group-item d-flex justify-content-between">
										<span class="h6 fw-light mb-0">Convenience Fee</span>
										<span class="h6 fw-light mb-0">₹25</span>
									</li> -->
									<li class="list-group-item py-0">
										<hr class="my-0">
									</li>
									<!-- Divider -->
									<li class="list-group-item d-flex justify-content-between pb-0">
										<span class="h5 fw-normal mb-0">Total</span>
										<input type="hidden" name="total" value="<?php echo $distancePrice ?>">
										<span id="totalPriceDispla" class="h5 fw-normal mb-0">₹<?php echo $totalprice ?></span>

									</li>
								</ul>

								<div class="d-grid mt-4 gap-2">
									<div class="form-check form-check-inline mb-0">
										<input class="form-check-input" type="radio" name="totalprices" id="discount1" value="<?php echo $halfprice ?>" requried>
										<label class="form-check-label h6 fw-normal mb-0" for="discount1">Pay <span id="halfPriceDisplay">₹<?php echo round($halfprice) ?></span> now (Half Payment)</label>
									</div>

									<div class="form-check form-check-inline mb-0">
										<input class="form-check-input" type="radio" name="totalprices" id="discount2" value="<?php echo $totalprice ?>" name="totalprices" required>
										<label class="form-check-label h6 fw-normal mb-0" for="discount2">Pay <span id="totalPriceDisplay">₹<?php echo $totalprice ?></span> now (Full payment)</label>
									</div>

									<input type="hidden" id="totalpriceInput" name="totalprices" value="<?php echo $totalprice; ?>" disabled>
									<input type="hidden" id="totalpricesInput" name="totalpricee" value="<?php echo $totalprice; ?>" disabled>
									<input type="hidden" id="halfpriceInput" name="totalprices" value="<?php echo $halfprice; ?>" disabled>
									<input type="hidden" id="totaldicountpriceInput" name="totaldiscountprice" value="<?php echo $totaldiscountPrice; ?>" disabled>
									<input type="hidden" id="couponCodeValue" name="couponcodevalue" value="<?php echo isset($couponcode) ? $couponcode : ''; ?>">
									<input type="hidden" id="couponPriceInput" name="couponPrice" value="<?php echo isset($couponPrice) ? $couponPrice : ''; ?>">

									<script>
										// Get the radio buttons
										var discount1 = document.getElementById('discount1');
										var discount2 = document.getElementById('discount2');

										// Get the input fields
										var totalpriceInput = document.getElementById('totalpriceInput');
										var halfpriceInput = document.getElementById('halfpriceInput');
										var totaldicountpriceInput = document.getElementById('totaldicountpriceInput');
										var couponCodeValue = document.getElementById('couponCodeValue');

										// Add event listeners to the radio buttons
	discount1.addEventListener('change', function() {
    // When Half Payment is selected
    document.getElementById('halfpriceInput').disabled = false;
    document.getElementById('totalpriceInput').disabled = true;
    document.getElementById('halfpriceInput').name = "totalprices"; // PHP looks for this
});

discount2.addEventListener('change', function() {
    // When Full Payment is selected
    document.getElementById('totalpriceInput').disabled = false;
    document.getElementById('halfpriceInput').disabled = true;
    document.getElementById('totalpriceInput').name = "totalprices"; // PHP looks for this
});
									</script>





									<!-- Button -->
									<!-- <a href="Cab-booking.php?cabBookingId=<php echo $cabListId ?>" class="btn btn-dark mb-0 mt-2">Pay Now</a> -->
									<input type="hidden" name="couponCode" id="appliedCouponCode" form="billingForm">
<button class="btn fw-medium btn-dark full-width" type="submit" name="submit" form="billingForm">Proceed to Confirm</button>


								</div>
							</div>
							<style>
								.offerDiv {
									max-height: 110px;
									overflow: auto;
									display: none;
								}
								#messageBox {
									margin-top: 5px;
									padding: 2px;
									display: none;
									font-weight: 500;
									font-size: 10px;
								}
								.message-success {
									color: #155724;
								}
								.message-error {
									color: red;
								}
							</style>

							<!-- Offer and discount START -->
							<div class="col-md-6 col-xl-12">
								<div class="card shadow mt-2">
									<!-- Card header -->
									<div class="card-header border-bottom" style="display:flex;justify-content:space-between;align-items:center;">
										<div class="card-title">
											<h5 class="mb-0">Offer &amp; Discount</h5>
										</div>
										<div class="card-title" style="cursor:pointer">
											<button type="button" class="mb-0 btn btn-primary" style="font-size:12px;cursor:pointer;" id="buttonToggle" onclick="toggleMenu()">View More</button>

										</div>
									</div>

									<!-- Card body -->

									<div class="card-body">
										<div class="offerDiv" id="couponMenu">
											<?php
											include "db.php";
											$currentDate = date("d-m-Y");
											//        $currentDate = date("d-m-Y");
											//        echo "<p>Current Date: $currentDate</p>";
											$today = date('Y-m-d');
$sql = "SELECT * FROM offers 
        WHERE OfferStatus = 'Active'
        AND Category = 'Cabs'
        AND COALESCE(STR_TO_DATE(Validity, '%d %b %Y'), STR_TO_DATE(Validity, '%Y-%m-%d')) >= '$today'";


											$result = mysqli_query($conn, $sql);

											if ($result && mysqli_num_rows($result) > 0) {
												while ($row = mysqli_fetch_assoc($result)) {
													$ctype = $row['title'];
													$cdetail = $row['Detail'];
													$ccode = htmlspecialchars($row['CouponCode']);
													$mbookingValue = $row['Maximum booking value'];
													$validity = $row['Validity']; // This should be in 'Y-m-d' format
													$edate = date("j F", strtotime($validity));
													$aplicableCard = $row['Applicable Card'];
													$couponPrice = $row['discountPrice'];
													$couponDetail = $row['Detail'];

													// Debugging info
													//                error_log("Current date: $currentDate");
													//                error_log("Coupon validity: $validity");

													// Check if the coupon is still valid
													if (strtotime($validity) >= strtotime($currentDate)) {
														echo '
                    <!-- Radio -->
                    <div class="bg-light rounded-2 p-3 m-1">
                        <div class="form-check form-check-inline mb-0">
                            <input class="form-check-input" type="radio" name="discountOptions" id="discount' . $ccode . '" value="' . $ccode . '" onclick="
                                 document.getElementById(\'messageBox\').style.display = \'none\';
                                var halfRadio = document.getElementById(\'discount1\');
                                var fullRadio = document.getElementById(\'discount2\');
                                if (!halfRadio.checked && !fullRadio.checked) {
                                    showToast(\'Please select a Payment Option (Half or Full Payment) before applying a coupon.\', \'danger\');
                                    this.checked = false;
                                    return;
                                }
                                var basePrice = ' . $distancePrice . ';
                                var discount = ' . $totaldiscountPrice . ';
                                var tax = ' . $taxprice . ';
                                var maxBookingValue = ' . $mbookingValue . ';
                                var currentTotal = (basePrice - discount) + tax;
                                if (currentTotal < 1000) {
                                    showMessage(\'Minimum booking price of ₹1000 is required to apply a coupon.\', \'error\');
                                    this.checked = false;
                                } else if (currentTotal < maxBookingValue && maxBookingValue > 0) {
                                    var needed = maxBookingValue - currentTotal;
                                    showMessage(\'To apply this coupon, please add ₹\' + needed + \' more to your booking.\', \'error\');
                                    this.checked = false;
                                } else {
                                    document.getElementById(\'couponCodeInput\').value = \'' . $ccode . '\'; 
                                    document.getElementById(\'couponCodeValue\').value = \'' . $ccode . '\'; 
                                                                         document.getElementById(\'couponPriceInput\').value = \'' . $couponPrice . '\';
                                     showMessage(\'Click to apply coupon!\', \'success\');
                                }
                            ">

                            <label class="form-check-label h5 mb-0" for="discount' . $ccode . '">' . $ccode . '</label>

                            ' . ($mbookingValue > 0 ? '<p class="mb-1" style="font-size: 13px; color: #3f3f73;">Min. booking required: ₹' . $mbookingValue . ' to apply this coupon</p>' : '') . '
                            <h6 class="mb-0 text-success">-₹' . $couponPrice . '</h6>
                        </div>
                    </div>
                    ';
													} else {
														// Debugging info for past dates
														error_log("Coupon with code $ccode is expired. Validity date: $validity");
													}
												}
											} else {
												echo "No offers found or error " . mysqli_error($conn);
											}

											// Fetch previously used coupons by the user
											$userId = $_SESSION['user_id']; // Assuming user ID is stored in session
											$usedCouponsSql = "SELECT CouponCab FROM billing_details WHERE user_register_id = '$userId'";
											$usedCouponsResult = mysqli_query($conn, $usedCouponsSql);
											$usedCoupons = [];

											if ($usedCouponsResult && mysqli_num_rows($usedCouponsResult) > 0) {
												while ($usedCouponRow = mysqli_fetch_assoc($usedCouponsResult)) {
													$usedCoupons[] = $usedCouponRow['CouponCab'];
												}
											}

											?>
										</div>
										<!--</div>-->


										<!-- Input group -->
										<div id="messageBox"></div>

										<input type="hidden" id="totalpriceInput" value="0">
										<input type="hidden" id="halfpriceInput" value="0">
										<input type="hidden" id="totaldiscountpriceInput" value="0">

										<script src="script.js"></script>
										<div class="input-group mt-3">
											<input class="form-control form-control" id="couponCodeInput" name="couponvalue" placeholder="Coupon code">

											<button type="button" name="appluCoupn" class="btn btn-primary" onclick="applyCoupon()">Apply</button>
										</div>



									</div>
								</div>
							</div>
							<!-- Offer and discount END -->
						</div>

					</aside>
					<!-- Sidebar END -->

				</div>
			</div>
		</section>
		<!-- =======================
Main Content END -->
	</main>
	<!-- **************** MAIN CONTENT END **************** -->
	<script>

	</script>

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
	<script src="assets/vendor/sticky-js/sticky.min.js"></script>
	<script src="assets/vendor/glightbox/js/glightbox.js"></script>
	<script src="assets/vendor/flatpickr/js/flatpickr.min.js"></script>
	<script src="assets/vendor/tiny-slider/tiny-slider.js"></script>

	<!-- ThemeFunctions -->
	<script src="assets/js/functions.js"></script>
	<!-- ================================Available Coupen Script Start=============================== -->
	<!-- <script>
		document.addEventListener('DOMContentLoaded', function() {
			const couponRadios = document.querySelectorAll('input[name="discountOptions"]');
			couponRadios.forEach(function(radio) {
				radio.addEventListener('click', function() {
					const sideMenu = document.getElementById('couponMenu');
					sideMenu.style.display = 'none';
				});
			});
		});

		function toggleMenu() {
			const sideMenu = document.getElementById('couponMenu');
			sideMenu.style.display = sideMenu.style.display === 'none' ? 'block' : 'none';
		}
	</script> -->
	<!-- ================================Available Coupon Script Start=============================== -->
	<!-- <script>
		document.addEventListener('DOMContentLoaded', function() {
			const menuToggle = document.getElementById('buttonToggle');
			const sideMenu = document.getElementById('couponMenu');

			menuToggle.addEventListener('click', function() {
				sideMenu.style.display = sideMenu.style.display === 'none' ? 'block' : 'none';
			});

			const couponRadios = document.querySelectorAll('input[name="discountOptions"]');
			couponRadios.forEach(function(radio) {
				radio.addEventListener('click', function() {
					sideMenu.style.display = 'none';
				});
			});
		});

		function applyCoupon() {
			var couponCodeInput = document.getElementById('couponCodeInput').value;
			var couponDiscount = document.getElementById('couponDiscount');
			var couponApplied = false;
			var totalprice = <php echo $totalprice; ?>;
			var couponPrice = 0;

			<php
			$result = mysqli_query($conn, $sql);
			if ($result && mysqli_num_rows($result) > 0) {
				while ($row = mysqli_fetch_assoc($result)) {
					$ccode = $row['Coupon Code'];
					$couponPrice = $row['discountPrice'];

					echo 'if (couponCodeInput === "' . $ccode . '") {
                    couponDiscount.textContent = "-₹' . $couponPrice . '";
                    couponApplied = true;
                    totalprice -= ' . $couponPrice . '; 
                }';
				}
			}
			?>

			if (couponApplied) {
				document.getElementById('couponCodeInput').value = couponCodeInput;
				showToast("Coupon code applied successfully! Total price: ₹" + totalprice, "success");
			} else {
				showToast("Invalid coupon code. Please try again.", "danger");
			}
		}
	</script> -->
	<!-- ================================Available Coupon Script End=============================== -->

	<script>
		document.addEventListener('DOMContentLoaded', function() {
			const menuToggle = document.getElementById('buttonToggle');
			const sideMenu = document.getElementById('couponMenu');
			const couponRadios = document.querySelectorAll('input[name="discountOptions"]');

			// Initially hide the side menu
			sideMenu.style.display = 'none';

			menuToggle.addEventListener('click', function() {
				if (sideMenu.style.display === 'none' || sideMenu.style.display === '') {
					sideMenu.style.display = 'block';
				} else {
					sideMenu.style.display = 'none';
				}
			});

			couponRadios.forEach(function(radio) {
				radio.addEventListener('click', function() {
					sideMenu.style.display = 'none';
				});
			});
		});


		function applyCoupon() {
			var halfRadio = document.getElementById('discount1');
    var fullRadio = document.getElementById('discount2');

    // If neither radio button is selected, show toast and stop the function
    if (!halfRadio.checked && !fullRadio.checked) {
        showToast("Please select a Payment Option (Half or Full Payment) before applying a coupon.", "danger");
        return; 
    }

			var couponCodeInput = document.getElementById('couponCodeInput').value;
			var couponCodeValue = document.getElementById('couponCodeValue').value;
			var usedCoupons = <?php echo json_encode($usedCoupons); ?>;

			var messageBox = document.getElementById('messageBox');
			messageBox.style.display = 'none'; // Hide the message box initially

			if (usedCoupons.includes(couponCodeInput)) {
				showToast("This coupon code already used.", "danger");
				return;
			}

			var couponDiscount = document.getElementById('couponDiscount');
			var couponApplied = false;
			var totalprice = <?php echo $distancePrice; ?>;
			var couponPrice = 0;
			var totaldiscountPrice = <?php echo $totaldiscountPrice; ?>;
			var halfprice = 0;
			var tax = <?php echo $taxprice; ?>


			// Check for minimum booking price of 1000 rupees
			var currentTotalPrice = (totalprice - totaldiscountPrice) + tax;
			if (currentTotalPrice < 1000) {
				showToast("Minimum booking price of ₹1000 is required to apply a coupon.", "danger");
				return;
			}


			<?php
			$result = mysqli_query($conn, $sql);
			if ($result && mysqli_num_rows($result) > 0) {
				while ($row = mysqli_fetch_assoc($result)) {
					$ccode = $row['CouponCode'];
					$couponPrice = $row['discountPrice'];
					$maxBookingValue = $row['Maximum booking value'];
					//  NEW: expiry convert
        $validDate = date('Y-m-d', strtotime($row['Validity']));

        //  SKIP inactive
        if ($row['status'] != 1) continue;

        //  SKIP expired
        if ($validDate < $today) continue;

					echo 'if (couponCodeInput === "' . $ccode . '" || couponCodeValue === "' . $ccode . '") {
						var maxBookingValue = ' . $maxBookingValue . ';
						if (currentTotalPrice < maxBookingValue && maxBookingValue > 0) {
							var needed = maxBookingValue - currentTotalPrice;
							showMessage("To apply this coupon, please add ₹" + needed + " more to your booking.", "error");
							return;
						}
    couponDiscount.textContent = "-₹' . $couponPrice . '";
    couponApplied = true;
    couponPrice = ' . $couponPrice . ';

    totalprice = (totalprice - totaldiscountPrice) + tax - ' . $couponPrice . ';

    halfprice = totalprice / 2;
}';
				}
			}
			?>
			if (couponApplied) {
    // Update the text the user sees
    document.getElementById('totalPriceDisplay').textContent = "₹" + totalprice;
    document.getElementById('totalPriceDispla').textContent = "₹" + totalprice;
    document.getElementById('halfPriceDisplay').textContent = "₹" + halfprice;
    
    // Update the values of the radio buttons
    const radHalf = document.getElementById("discount1");
    const radFull = document.getElementById("discount2");
    radHalf.value = halfprice;
    radFull.value = totalprice;

	// UPDATE HIDDEN INPUTS FOR FORM SUBMISSION
    document.getElementById('totalpriceInput').value = totalprice; 
    document.getElementById('halfpriceInput').value = halfprice;
    
    // Ensure the coupon price is passed to the database
    document.getElementById('couponPriceInput').value = couponPrice;
    document.getElementById('couponCodeValue').value = couponCodeInput;

    if (radHalf.checked) {
        radHalf.dispatchEvent(new Event('change'));
    } else if (radFull.checked) {
        radFull.dispatchEvent(new Event('change'));
    }

    showMessage("Coupon code applied successfully!", 'success');
    showToast("Coupon code applied successfully!", "success");
}
			else {
    totalprice = (<?php echo $distancePrice; ?> - totaldiscountPrice) + tax;
    document.getElementById('totalPriceDisplay').textContent = "₹" + totalprice;
    showToast("Invalid coupon code. Please try again.", "danger");
}
		}

		function showMessage(message, type) {
			var messageBox = document.getElementById('messageBox');
			messageBox.textContent = message;
			messageBox.className = ''; // Reset any existing class
			if (type === 'success') {
				messageBox.classList.add('message-success');
			} else if (type === 'error') {
				messageBox.classList.add('message-error');
			}
			messageBox.style.display = 'block'; // Show the message box
		}
	</script>
	<!-- ================================Available Coupon Script End=============================== -->


	<script>
		function validation() {
			const pickupadd = document.forms["billingForm"]["pickupadd"].value;
			const dropadd = document.forms["billingForm"]["dropadd"].value;
			const gender = document.forms["billingForm"]["gender"].value;
			const username = document.forms["billingForm"]["billing_name"].value;
			const email = document.forms["billingForm"]["email"].value;
			const phone = document.forms["billingForm"]["phone"].value;
			const paymentOption = document.querySelector('input[name="totalprices"]:checked');

			if (!pickupadd) {
				showToast("Please fill in the Pickup Address", "danger");
				return false;
			}
			if (!paymentOption) {
				showToast("Please select a  Half Payment Or Full payment option", "danger");
				return false;
			}
			if (!dropadd) {
				showToast("Please fill in the Drop Address", "danger");
				return false;
			}
			if (!gender) {
				showToast("Please select your Gender", "danger");
				return false;
			}

			if (!username) {
				showToast("Please fill in the User Name", "danger");
				return false;
			} else if (/\d/.test(username)) {
				showToast("User name should not contain numbers", "danger");
				return false;
			} else if (!/^[a-zA-Z\s]*$/.test(username)) {
				showToast("User name must contain only alphabets", "danger");
				return false;
			} else if (username.length < 3 || username.length > 50) {
				showToast("User name must be between 3 and 50 characters", "danger");
				return false;
			}

			if (!email) {
				showToast("Email is required", "danger");
				return false;
			} else if (!/^[A-Za-z][\w.-]*@\w+([\.-]?\w+)*(\.\w{2,3})+$/.test(email)) {
				showToast("Invalid Email Format", "danger");
				return false;
			} else if (!email.endsWith("@gmail.com")) {
				showToast("Email must be a Gmail address", "danger");
				return false;
			}

			if (!phone) {
				showToast("Enter a valid mobile number", "danger");
				return false;
			} else if (!/^[6-9]\d{2}[-\s]?\d{3}[-\s]?\d{4}$/.test(phone)) {
				showToast("Phone number must start with a digit from 6 to 9 and must be 10 digits", "danger");
				return false;
			}

			// Coupon validation (minimum ₹1000)
			const couponCode = document.getElementById('couponCodeInput').value;
			const couponCodeValue = document.getElementById('couponCodeValue').value;
			if (couponCode || couponCodeValue) {
				const basePrice = <?php echo $distancePrice; ?>;
				const discount = <?php echo $totaldiscountPrice; ?>;
				const tax = <?php echo $taxprice; ?>;
				const currentTotal = (basePrice - discount) + tax;
				if (currentTotal < 1000) {
					showToast("Minimum booking price of ₹1000 is required to apply a coupon.", "danger");
					return false;
				}
			}

			// Validation successful
			return true;
		}
	</script>
	<!-- Toast Container -->
	<div class="toast-container position-fixed top-0 start-50 translate-middle-x p-3">
		<div id="liveToast" class="toast align-items-center text-bg-danger border-0" role="alert" aria-live="assertive" aria-atomic="true">
			<div class="d-flex">
				<div class="toast-body" id="toastMessage"></div>
				<button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
			</div>
		</div>
	</div>

	<!-- Toast Script -->
	<script>
		function showToast(message, type = "danger") {
			var toastEl = document.getElementById('liveToast');
			var toastBody = document.getElementById('toastMessage');

			toastEl.classList.remove('text-bg-danger', 'text-bg-success');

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

	<?php if (isset($_SESSION['toast'])): ?>
		<script>
			document.addEventListener("DOMContentLoaded", function() {
				setTimeout(function() {
					showToast("<?php echo $_SESSION['toast']; ?>", "<?php echo $_SESSION['toast_type'] ?? 'danger'; ?>");
				}, 300);
			});
		</script>
	<?php unset($_SESSION['toast'], $_SESSION['toast_type']);
	endif; ?>
</body>


</html>