<?php
session_start();
include('../db.php');

if (!isset($_SESSION['admin_id'])) {
	header("Location: admin-sign-in");
	exit();
}

if (isset($_SESSION['admin_id'])) {
	$admin_id = $_SESSION['admin_id'];

	$sql = "SELECT * FROM adminlogin WHERE id = '$admin_id'";
	$result = $conn->query($sql);

	if ($result->num_rows > 0) {
		$row = $result->fetch_assoc();
		$uname = $row['username'];
	}
}
?>
<!DOCTYPE html>
<html lang="en">


<head>
	<title></title>

	<!-- Meta Tags -->
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<meta name="author" content="">
	<meta name="description" content="">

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
	<link rel="shortcut icon" href="../assets/images/image_bookyourtrips_logo.png">

	<!-- Google Font -->
	<link rel="preconnect" href="https://fonts.googleapis.com/">
	<link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
	<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&amp;family=Poppins:wght@400;500;700&amp;display=swap">

	<!-- Plugins CSS -->
	<link rel="stylesheet" type="text/css" href="../assets/vendor/font-awesome/css/all.min.css">
	<link rel="stylesheet" type="text/css" href="../assets/vendor/bootstrap-icons/bootstrap-icons.css">
	<link rel="stylesheet" type="text/css" href="../assets/vendor/overlay-scrollbar/css/overlayscrollbars.min.css">

	<!-- Theme CSS -->
	<link rel="stylesheet" type="text/css" href="../assets/css/style.css">

</head>

<body>

	<!-- **************** MAIN CONTENT START **************** -->
	<main>

		<!-- Sidebar START -->
		<?php include "admin-sidebar.php" ?>

		<!-- Sidebar END -->

		<!-- Page content START -->
		<div class="page-content">

			<!-- Top bar START -->
			<?php include "admin-navbar.php" ?>

			<!-- Top bar END -->

			<!-- Page main content START -->
			<div class="page-content-wrapper p-xxl-4">

				<!-- Title -->
				<div class="row">
					<div class="col-12 mb-4 mb-sm-5">
						<h1 class="h3 mb-0">Earnings</h1>
					</div>
				</div>
				<?php
				include "../db.php";

				$currentMonth = date('m');
				$currentYear = date('Y');

				$numDays = cal_days_in_month(CAL_GREGORIAN, $currentMonth, $currentYear);

				$sql = "SELECT SUM(HalforFullPayment) AS totalPaidPrice FROM billing_details WHERE MONTH(created_at) = $currentMonth AND YEAR(created_at) = $currentYear";
				$result = mysqli_query($conn, $sql);
				$row = mysqli_fetch_assoc($result);
				$totalPaidPrice = $row['totalPaidPrice'];
				$averageDailyEarning = $totalPaidPrice / $numDays;

				$sql = "SELECT SUM(HalforFullPayment) AS totalPaidPrice FROM billing_details WHERE MONTH(created_at) = $currentMonth AND YEAR(created_at) = $currentYear";
				$result = mysqli_query($conn, $sql);
				$row = mysqli_fetch_assoc($result);
				$totalRevenueThisMonth = $row['totalPaidPrice'];

				$sql = "SELECT *FROM billing_details";
				$result = mysqli_query($conn, $sql);
				$row = mysqli_fetch_assoc($result);
				$totalPrice = $row['TotalPrice'];
				$hrfp = $row['HalforFullPayment'];

				$averagePrice = round($totalPrice - $totalRevenueThisMonth);

				mysqli_close($conn);
				?>





				<!-- Earning block START -->
				<div class="row g-4">
					<!-- Block item -->
					<div class="col-sm-6 col-xxl-3">
						<div class="card card-body bg-light p-4 h-100">
							<h6 class="mb-0">Average daily earning</h6>
							<h3 class="mb-2 mt-2">₹<?php echo number_format($averageDailyEarning, 2); ?></h3>
							<!-- <p class="mt-auto mb-0">Increase <span class="badge bg-success bg-opacity-10 text-success">10% <i class="bi bi-graph-up"></i></span></p> -->
						</div>
					</div>

					<!-- Block item -->
					<div class="col-sm-6 col-xxl-3">
						<div class="card card-body bg-light p-4 h-100">
							<h6 class="mb-0">Revenue this month</h6>
							<h3 class="mb-2 mt-2">₹<?php echo number_format($totalRevenueThisMonth, 2); ?></h3>
							<!-- <p class="mt-auto mb-0">Increase from last month <span class="badge bg-success bg-opacity-10 text-success">21% <i class="bi bi-graph-up"></i></span></p> -->
						</div>
					</div>

					<!-- Block item -->
					<div class="col-sm-6 col-xxl-3">
						<div class="card card-body bg-light p-4 h-100">
							<h6>On hold
								<a tabindex="0" class="h6 mb-0" role="button" data-bs-toggle="popover" data-bs-trigger="focus" data-bs-placement="top" data-bs-content="After US royalty withholding tax">
									<i class="bi bi-info-circle-fill small"></i>
								</a>
							</h6>
							<h3>₹ <?php echo $averagePrice; ?></h3>
							<!-- <p class="mb-0 mt-auto">Expected payout on 05/10/2022</p> -->
						</div>
					</div>

					<!-- Block item -->
					<div class="col-sm-6 col-xxl-3">
						<div class="card bg-primary p-4">
							<div class="d-flex justify-content-between align-items-start text-white">
								<img class="w-40px" src="../assets/images/element/visa.svg" alt="">
								<!-- Card action START -->
								<div class="dropdown">
									<a class="text-white" href="#" id="creditcardDropdown" role="button" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false">
										<!-- Dropdown Icon -->
										<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
											<circle fill="currentColor" cx="12.5" cy="3.5" r="2.5"></circle>
											<circle fill="currentColor" opacity="0.5" cx="12.5" cy="11.5" r="2.5"></circle>
											<circle fill="currentColor" opacity="0.3" cx="12.5" cy="19.5" r="2.5"></circle>
										</svg>
									</a>
									<ul class="dropdown-menu dropdown-menu-end" aria-labelledby="creditcardDropdown">
										<li><a class="dropdown-item" href="#"><i class="bi bi-credit-card-2-front-fill me-2 fw-icon"></i>Edit card</a></li>
										<li><a class="dropdown-item" href="#"><i class="bi bi-credit-card me-2 fw-icon"></i>Add new card</a></li>
										<li><a class="dropdown-item" href="#"><i class="bi bi-arrow-bar-down me-2 fw-icon"></i>Withdrawal money</a></li>
										<li><a class="dropdown-item" href="#"><i class="bi bi-calculator me-2 fw-icon"></i>Currency converter</a></li>
									</ul>
								</div>
								<!-- Card action END -->
							</div>
							<div class="mt-4 text-white">
								<span>Total Balance</span>
								<h3 class="text-white mb-0">₹<?php echo number_format($totalRevenueThisMonth, 2); ?></h3>
							</div>
							<h5 class="text-white mt-4">**** **** **** 1569</h5>
							<div class="d-flex justify-content-between text-white">
								<span>Valid thru: 12/26</span>
								<span>CVV: ***</span>
							</div>
						</div>
					</div>
				</div>
				<!-- Earning block END -->

				<!-- Payment history START -->
				<div class="card shadow mt-5">
					<!-- Card header -->
					<div class="card-header border-bottom">
						<h5 class="card-title mb-0">Payment History</h5>
					</div>

					<!-- Card body START -->
					<div class="card-body">
						<!-- Table head -->
						<div class="bg-light rounded p-3 d-none d-sm-block">
							<div class="row row-cols-7 g-4">
								<div class="col">
									<h6 class="mb-0">Invoice ID</h6>
								</div>
								<div class="col">
									<h6 class="mb-0">Date</h6>
								</div>
								<div class="col">
									<h6 class="mb-0">Amount</h6>
								</div>
								<div class="col">
									<h6 class="mb-0">Status</h6>
								</div>
								<div class="col">
									<h6 class="mb-0">Action</h6>
								</div>
							</div>
						</div>
						<?php
						include "../db.php";
						$sql = "SELECT * FROM billing_details";
						$result = mysqli_query($conn, $sql);
						if (mysqli_num_rows($result) > 0) {
							while ($row = mysqli_fetch_assoc($result)) {
								$formatdate = date('d F Y', strtotime($row['pickupdate']));
								$totalPrice = $row['TotalPrice'];
								$paidPrice = $row['HalforFullPayment'];
								$Price = $row['CouponTotalPrice'];
								$cPrice = $row['CouponPrice'];

								$ccPrice = $Price;

								if (
									$totalPrice - $paidPrice == 0
								) {

									$frhp = "Full Payment";
									$badgeClass = "bg-success text-success";
								} elseif (
									round($totalPrice / 2) == $paidPrice
								) {

									$frhp = "Half Payment";
									$badgeClass = "bg-warning text-danger";
								} elseif ($Price - ($paidPrice + $cPrice) == 0) {

									$frhp = "Full Payment";
									$badgeClass = "bg-success text-success";
								} else {

									$frhp = "Half Payment";
									$badgeClass = "bg-warning text-danger";
								}

								echo '<!-- Table data -->
						<div class="row row-cols-xl-7 g-4 align-items-sm-center border-bottom px-2 py-4">
							<!-- Data item -->
							<div class="col">
								<small class="d-block d-sm-none">Booked by:</small>
								<h6 class="fw-light mb-0">#0245896</h6>
							</div>

							<!-- Data item -->
							<div class="col">
								<small class="d-block d-sm-none">Date:</small>
								<h6 class="mb-0 fw-normal">' . $formatdate . '</h6>
							</div>

							<!-- Data item -->
							<div class="col position-relative">
								<small class="d-block d-sm-none">Amount:</small>

								<div class="d-flex">
									<h6 class="mb-0 me-1">₹' . $row['HalforFullPayment'] . '</h6>
									<!-- Dropdown icon -->
									<a href="#" class="h6 mb-0" role="button" id="dropdownShare1" data-bs-toggle="dropdown" aria-expanded="false">
										<i class="bi bi-info-circle-fill"></i>
									</a>
									<!-- Dropdown items -->
									<ul class="dropdown-menu dropdown-w-sm dropdown-menu-end min-w-auto shadow rounded" aria-labelledby="dropdownShare1">
										<li>
											<div class="d-flex justify-content-between">
												<span class="small">Commission</span>
												<span class="h6 mb-0 small ms-2">₹86</span>
											</div>
											<hr class="my-1"> <!-- Divider -->
										</li>

										<li>
											<div class="d-flex justify-content-between">
												<span class="me-4 small">Tax</span>
												<span class="text-danger small ms-2">-₹0.00</span>
											</div>
											<hr class="my-1"> <!-- Divider -->
										</li>

										<li>
											<div class="d-flex justify-content-between">
												<span class="small">Earning</span>
												<span class="h6 mb-0 small ms-2">₹86</span>
											</div>
										</li>
									</ul>
								</div>
							</div>

							<!-- Data item -->
							<div class="col">
								<small class="d-block d-sm-none">Status:</small>
								<div class="badge ' . $badgeClass . ' bg-opacity-10 text-success">' . $frhp . '</div>
							</div>

							<!-- Data item -->
							<div class="col"><a href="#" class="btn btn-light btn-round mb-0"><i class="bi bi-cloud-download"></i></a></div>
						</div>';
							}
						} else {
							echo "No data found";
						}

						$conn->close();

						?>
					</div>
					<!-- Card body END -->

					<!-- Card footer START -->
					<div class="card-footer pt-0">
						<!-- Pagination and content -->
						<div class="d-sm-flex justify-content-sm-between align-items-sm-center">
							<!-- Content -->
							<p class="mb-sm-0 text-center text-sm-start">Showing 1 to 8 of 20 entries</p>
							<!-- Pagination -->
							<nav class="mb-sm-0 d-flex justify-content-center" aria-label="navigation">
								<ul class="pagination pagination-sm pagination-primary-soft mb-0">
									<li class="page-item disabled">
										<a class="page-link" href="#" tabindex="-1">Prev</a>
									</li>
									<li class="page-item"><a class="page-link" href="#">1</a></li>
									<li class="page-item active"><a class="page-link" href="#">2</a></li>
									<li class="page-item disabled"><a class="page-link" href="#">..</a></li>
									<li class="page-item"><a class="page-link" href="#">15</a></li>
									<li class="page-item">
										<a class="page-link" href="#">Next</a>
									</li>
								</ul>
							</nav>
						</div>
					</div>
					<!-- Card footer END -->
				</div>
				<!-- Payment history END -->

			</div>
			<!-- Page main content END -->
		</div>
		<!-- Page content END -->

	</main>
	<!-- **************** MAIN CONTENT END **************** -->

	<!-- Bootstrap JS -->
	<script src="../assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js"></script>

	<!-- Vendor -->
	<script src="../assets/vendor/overlay-scrollbar/js/overlayscrollbars.min.js"></script>

	<!-- ThemeFunctions -->
	<script src="../assets/js/functions.js"></script>

</body>


</html>