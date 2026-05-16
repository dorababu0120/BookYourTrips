<?php
include('../db.php');
if (!isset($_SESSION['agent_id'])) {
	header("Location: ../agentssignin");
	exit();
}



$agent_id = $_SESSION['agent_id'];
$result = mysqli_query($conn, "SELECT * FROM driver WHERE id = '$agent_id'");
$userDetails = mysqli_fetch_assoc($result) ?? [];
?>
<nav class="navbar navbar-expand-xl">

	<div class="container">
		<!-- Logo START -->

		<a class="navbar-brand" href="agent-index">
			<img class="light-mode-item navbar-brand-item" src="../assets/images/image_bookyourtrips_logo.png" alt="logo">
			<img class="dark-mode-item navbar-brand-item" src="../assets/images/image_bookyourtrips_logo.png" alt="logo">
		</a>
		<!-- Logo END -->

	     <?php include "agent_notification_incd.php" ?>


		<!-- Main navbar START -->
		<!-- <div class="navbar-collapse collapse" id="navbarCollapse">
				<ul class="navbar-nav navbar-nav-scroll"> -->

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
									<li> <a class="dropdown-item" href="index-flight">Flight Home</a></li>
									<li> <a class="dropdown-item" href="flight-list">Flight List</a></li>
									<li> <a class="dropdown-item" href="flight-detail">Flight Detail</a></li>
									<li> <a class="dropdown-item" href="flight-booking">Flight Booking</a></li>
								</ul>
							</li> -->

		<!-- Dropdown submenu -->
		<!-- <li class="dropdown-submenu dropend">
								<a class="dropdown-item dropdown-toggle" href="#">Tour</a>
								<ul class="dropdown-menu" data-bs-popper="none">
									<li> <a class="dropdown-item" href="index-tour">Tour Home</a></li>
									<li> <a class="dropdown-item" href="tour-grid">Tour Grid</a></li>
									<li> <a class="dropdown-item" href="tour-detail">Tour Detail</a></li>
									<li> <a class="dropdown-item" href="tour-booking">Tour Booking</a></li>
								</ul>
							</li> -->

		<!-- Dropdown submenu -->
		<!-- <li class="dropdown-submenu dropend">
								<a class="dropdown-item dropdown-toggle" href="#">Cab</a>
								<ul class="dropdown-menu" data-bs-popper="none">
									<li> <a class="dropdown-item" href="index-cab">Cab Home</a></li>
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
							<li> <a class="dropdown-item" href="offer-detail">Offer Detail</a></li>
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

		<!-- Nav item Contact -->
		<!--<li class="nav-item"> <a class="nav-link" href="contact">Contact Us</a>	</li>
				</ul>
			</div>-->
		<!-- Main navbar END -->

		<?php
		$imageUpdated = false;
		$dimage = '';

		if (isset($_SESSION['agent_id'])) {
			include "../db.php";

			$driverId = $_SESSION['agent_id'];

			$sql = "SELECT * FROM driver WHERE id = '$driverId'";
			$result = $conn->query($sql);

			if ($result->num_rows > 0) {
				$row = $result->fetch_assoc();
				$dimage = $row['DriverImage'];
				$imageUpdated = true;
			}
		}


		?>
		<!-- Profile dropdown START -->
		<li class="nav-item ms-3 dropdown" style="list-style:none">
			<!-- Avatar -->
			<a class="avatar avatar-xs p-0" href="#" id="profileDropdown" role="button" data-bs-auto-close="outside" data-bs-display="static" data-bs-toggle="dropdown" aria-expanded="false">
				<?php $imageSrc = $dimage ? '../assets/images/CabAgent/' . $dimage : '../assets/images/CabAgent/Profile.png'; ?>
				<img id="uploadfile-1-preview" class="avatar-img rounded-circle border border-white border-3 shadow" src="<?php echo $imageSrc; ?>" alt="avatar">
			</a>

			<!-- Profile dropdown START -->
			<ul class="dropdown-menu dropdown-animation dropdown-menu-end shadow pt-3" aria-labelledby="profileDropdown">
				<!-- Profile info -->
				<li class="px-3 mb-3">
					<div class="d-flex align-items-center">
						<!-- Avatar -->
						<div class="avatar me-3">
							<?php $imageSrc = $dimage ? '../assets/images/CabAgent/' . $dimage : '../assets/images/CabAgent/Profile.png'; ?>
							<img id="uploadfile-1-preview" class="avatar-img rounded-circle border border-white border-3 shadow" src="<?php echo $imageSrc; ?>" alt="avatar">
						</div>
						<div>
							<a class="h6 mt-2 mt-sm-0" href="#">
<?php echo isset($userDetails['FirstName']) ? $userDetails['FirstName'] : ''; ?>
</a>

<p class="small m-0">
<?php echo isset($userDetails['Email']) ? $userDetails['Email'] : ''; ?>
</p>
						</div>
					</div>
				</li>

				<!-- Links -->
				<!-- <li> <hr class="dropdown-divider"></li>
						<li><a class="dropdown-item" href=""><i class="bi bi-bookmark-check fa-fw me-2"></i>My Bookings</a></li>
						<li><a class="dropdown-item" href="#"><i class="bi bi-heart fa-fw me-2"></i>My Wishlist</a></li>
						<li><a class="dropdown-item" href=""><i class="bi bi-gear fa-fw me-2"></i>Settings</a></li>
						<li><a class="dropdown-item" href="#"><i class="bi bi-info-circle fa-fw me-2"></i>Help Center</a></li> -->
				<li><a class="dropdown-item" href="agent-changepassword"><i class="bi bi-info-circle fa-fw me-2"></i>Change Password</a></li>
				<li><a class="dropdown-item bg-danger-soft-hover" href="agent_logout"><i class="bi bi-power fa-fw me-2"></i>Sign Out</a></li>
				<li>
					<hr class="dropdown-divider">
				</li>

				<!-- Dark mode options START -->

				<!-- Dark mode options END-->
			</ul>
			<!-- Profile dropdown END -->
		</li>
		<!-- Profile dropdown END -->

		<!-- Button -->
		<!-- <li class="nav-item ms-3 d-none d-sm-block">
					<a class="btn btn-sm btn-primary-soft mb-0" href="#"><i class="bi bi-lightning-charge"></i> Upgrade now</a>
				</li>  -->
		<!-- Profile and Notification START -->

	</div>
</nav>