<?php

session_start();
include('../db.php');
if (!isset($_SESSION['adminemail'])) {
    header("Location: admin-sign-in");
    exit();
}



$username = $_SESSION['adminemail'];
$result = mysqli_query($conn, "SELECT * FROM adminlogin WHERE adminemail = '$username'");
$userDetails = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html lang="en">


<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Admin-Home | BookYourTrips</title>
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
    <link rel="shortcut icon" href="../assets/images/image_bookyourtrips_logo.png">

    <!-- Google Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com/">
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&amp;family=Poppins:wght@400;500;700&amp;display=swap">

    <!-- Plugins CSS -->
    <link rel="stylesheet" type="text/css" href="../assets/vendor/font-awesome/css/all.min.css">
    <link rel="stylesheet" type="text/css" href="../assets/vendor/bootstrap-icons/bootstrap-icons.css">
    <link rel="stylesheet" type="text/css" href="../assets/vendor/overlay-scrollbar/css/overlayscrollbars.min.css">
    <link rel="stylesheet" type="text/css" href="../assets/vendor/apexcharts/css/apexcharts.css">

    <!-- Theme CSS -->
    <link rel="stylesheet" type="text/css" href="../assets/css/style.css">

</head>

<body>

<!-- **************** MAIN CONTENT START **************** -->
<main>

    <!-- Sidebar START -->

    <!-- Sidebar END -->

    <!-- Page content START -->
    <div class="page-content">

        <!-- Top bar START -->
        <?php include "admin-navbar.php" ?>
        <!-- Top bar END -->
        <?php include "admin-sidebar.php" ?>
        <!-- Page main content START -->
        <div class="page-content-wrapper p-xxl-4">

            <!-- Title -->
            <div class="row">
                <div class="col-12 mb-4 mb-sm-5">
                    <!-- <div class="d-sm-flex justify-content-start align-items-center ">
                        
                        <div class="d-grid"><a href="admin-add-hotel-listing" class="btn btn-primary-soft mb-0 m-2"><i class="bi bi-plus-lg fa-fw"></i> Add New Hotel</a>
                        </div>
                        <div class="d-grid">
                            <a href="admin-add-cab-listing" class="btn btn-primary-soft mb-0 m-2"><i class="bi bi-plus-lg fa-fw"></i> Add New Cabs</a>
                        </div>
                    </div> -->
                </div>
            </div>
            <h1 class="h3 mb-2 mb-sm-0">Hotels</h1>
            <!-- Counter boxes START -->
            <?php
            // Include correct database connection file
            include '../db.php';

            // Fetching total hotels count
            $sqlHotelNew = "SELECT COUNT(*) AS hotelId  FROM hotelnew";
            $resultHotelNew = $conn->query($sqlHotelNew); // Use the actual database connection object
            $rowHotelNew = $resultHotelNew->fetch_assoc();
            $totalHotels = $rowHotelNew['hotelId']; // Corrected variable name

            // Fetching total rooms count
            $sqlHotelDetails = "SELECT COUNT(*) AS hotelDetailId FROM hoteldetails";
            $resultHotelDetails = $conn->query($sqlHotelDetails); // Use the actual database connection object
            $rowHotelDetails = $resultHotelDetails->fetch_assoc();
            $totalRooms = $rowHotelDetails['hotelDetailId']; // Corrected variable name

            // Fetching booked rooms count
            $sqlBooking = "SELECT COUNT(*) AS bookingid FROM bookings";
            $resultBooking = $conn->query($sqlBooking); // Use the actual database connection object
            $rowBooking = $resultBooking->fetch_assoc();
            $bookedRooms = $rowBooking['bookingid']; // Corrected variable name

            // Fetching total price of all bookings
            // $sqlTotalPrice = "SELECT SUM(price) AS price FROM bookings";
            // $resultTotalPrice = $conn->query($sqlTotalPrice); // Use the actual database connection object
            // $rowTotalPrice = $resultTotalPrice->fetch_assoc();
            // $totalPrice = $rowTotalPrice['price'];

            // Close database connections (there's only one connection object)
            $conn->close();
            ?>






            <!-- Displaying statistics -->
            <div class="row g-4 mb-5">
                <!-- Total Hotels -->
                <div class="col-md-6 col-xxl-3">
                    <div class="card card-body bg-warning bg-opacity-10 border border-warning border-opacity-25 p-4 h-100">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h4 class="mb-0"><?php echo $totalHotels; ?></h4>
                                <span class="h6 fw-light mb-0">Total Hotels</span>
                            </div>
                            <div class="icon-lg rounded-circle bg-warning text-white mb-0"><i class="fa-solid fa-hotel fa-fw"></i></div>
                        </div>
                    </div>
                </div>

                <!-- Total Incomes -->
           <div class="col-md-6 col-xxl-3">
    <div class="card card-body bg-success bg-opacity-10 border border-success border-opacity-25 p-4 h-100">
        <div class="d-flex justify-content-between align-items-center">
            <div>
<?php
include('../db.php');

// Total booked amount
$sqlTotalPrice = "SELECT SUM(price) AS total FROM bookings WHERE status='booked'";
$resultTotalPrice = mysqli_query($conn, $sqlTotalPrice);

$rowTotalPrice = mysqli_fetch_assoc($resultTotalPrice);
$totalPrice = $rowTotalPrice['total'] ?? 0;

// Correct format (matches reports)
function formatAmount($amount) {
    if ($amount >= 1000) {
        return round($amount / 1000, 1) . 'K';
    }
    return number_format($amount);
}
?>

<!-- Display -->
<h4 class="mb-0">₹<?= formatAmount($totalPrice) ?></h4>
                <span class="h6 fw-light mb-0">Total Income</span>
            </div>
            <div class="icon-lg rounded-circle bg-success text-white mb-0">
                <i class="fa-solid fa-hand-holding-dollar fa-fw"></i>
            </div>
        </div>
    </div>
</div>
                <!-- Total Rooms -->
                <div class="col-md-6 col-xxl-3">
                    <div class="card card-body bg-primary bg-opacity-10 border border-primary border-opacity-25 p-4 h-100">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h4 class="mb-0"><?php echo $totalRooms; ?></h4>
                                <span class="h6 fw-light mb-0">Total Rooms</span>
                            </div>
                            <div class="icon-lg rounded-circle bg-primary text-white mb-0"><i class="fa-solid fa-bed fa-fw"></i></div>
                        </div>
                    </div>
                </div>

                <!-- Booked Room -->
                <div class="col-md-6 col-xxl-3">
                    <div class="card card-body bg-info bg-opacity-10 border border-info border-opacity-25 p-4 h-100">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h4 class="mb-0"><?php echo $bookedRooms;?></h4>
                                <span class="h6 fw-light mb-0">Booked Room</span>
                            </div>
                            <div class="icon-lg rounded-circle bg-info text-white mb-0"><i class="fa-solid fa-building-circle-check fa-fw"></i></div>
                        </div>
                    </div>
                </div>
            </div>

<h1 class="h3 mb-2 mb-sm-0">Cabs</h1>
				<!-- Counter boxes START -->
				<div class="row g-4 mb-5">
					<!-- Counter item -->
					<div class="col-md-6 col-xxl-3">
						<div class="card card-body bg-warning bg-opacity-10 border border-warning border-opacity-25 p-4 h-100">
							<div class="d-flex justify-content-between align-items-center">

								<!-- =================================Php Start================================== -->
								<?php
								include "../db.php";

								$sql = "SELECT COUNT(*) as cab_count FROM cabs";
								$result = $conn->query($sql);

								if ($result->num_rows > 0) {
									$row = $result->fetch_assoc();
									$cab_count = $row['cab_count'];
								} else {
									echo "No cabs found.";
								}

								$conn->close();
								?>

								<?php
								include "../db.php";

								$sql = "SELECT COUNT(*) as totalBooked_count FROM billing_details  ";
								$result = $conn->query($sql);

								if ($result->num_rows > 0) {
									$row = $result->fetch_assoc();
									$totalBooked_count = $row['totalBooked_count'];
								} else {
									echo "No cabs found.";
								}

								$conn->close();
								?>

								<?php
								include "../db.php";

								$sql = "SELECT COUNT(*) as status_count FROM billing_details WHERE status = 'Start' OR status = 'Started' OR Status = 'Active'";
								$result = $conn->query($sql);

								if ($result->num_rows > 0) {
									$row = $result->fetch_assoc();
									$status_count = $row['status_count'];
								} else {
									echo "No billing details found with status Start or Started.";
								}

								$conn->close();
								?>
								<?php
								include "../db.php";

								$sql = "SELECT COUNT(*) as completed_count FROM billing_details WHERE status = 'Completed' OR status = 'Updated'";
								$result = $conn->query($sql);

								if ($result->num_rows > 0) {
									$row = $result->fetch_assoc();
									$completed_count = $row['completed_count'];
								} else {
									echo "No billing details found with status Completed or Updated.";
								}

								$conn->close();
								?>
								<?php
								include "../db.php";

								$sql =
									"SELECT COUNT(*) as active_count FROM billing_details WHERE (Status = 'Agent Reject' OR Status = 'Admin Reject' OR Status = 'User Reject')";
								$result = $conn->query($sql);

								if ($result->num_rows > 0) {
									$row = $result->fetch_assoc();
									$Active_count = $row['active_count'];
								} else {
									echo "No  Active or Activated.";
								}

								$conn->close();
								?>

								<?php
								include "../db.php";

								$sql =
									"SELECT COUNT(*) as cancel_count FROM billing_details WHERE (Status = 'User Cancel' OR Status = 'Agent Cancel')";
								$result = $conn->query($sql);

								if ($result->num_rows > 0) {
									$row = $result->fetch_assoc();
									$Cancel_count = $row['cancel_count'];
								} else {
									echo "No  Cancel Cabs.";
								}

								$conn->close();
								?>

								<?php
								include "../db.php";

								$sql =
									"SELECT COUNT(*) as agent_count FROM driver ";
								$result = $conn->query($sql);

								if ($result->num_rows > 0) {
									$row = $result->fetch_assoc();
									$Agent_count = $row['agent_count'];
								} else {
									echo "No  Agents.";
								}

								$conn->close();
								?>

								<?php
								include "../db.php";

								$sql =
									"SELECT COUNT(*) as users_count FROM register ";
								$result = $conn->query($sql);

								if ($result->num_rows > 0) {
									$row = $result->fetch_assoc();
									$user_count = $row['users_count'];
								} else {
									echo "No  Users.";
								}

								$conn->close();
								?>

								<?php
								include "../db.php";

								$sql =
									"SELECT COUNT(*) as reviews_count FROM feedback ";
								$result = $conn->query($sql);

								if ($result->num_rows > 0) {
									$row = $result->fetch_assoc();
									$reviews_count = $row['reviews_count'];
								} else {
									echo "No  Reviews.";
								}

								$conn->close();
								?>





								<!-- =================================Php End================================== -->
								<!-- Digit -->
								<div>
									<h4 class="mb-0"><?php echo $Agent_count ?></h4>
									<span class="h6 fw-light mb-0">Total Agents</span>
								</div>
								<!-- Icon -->
								<div class="icon-lg rounded-circle bg-warning text-white mb-0"><i class="fa-solid fa-user fa-fw"></i></div>
							</div>
						</div>
					</div>

					<!-- Counter item -->
					<div class="col-md-6 col-xxl-3">
						<div class="card card-body bg-dark bg-opacity-10 border border-success border-opacity-25 p-4 h-100">
							<div class="d-flex justify-content-between align-items-center">
								<!-- Digit -->
								<div>
									<h4 class="mb-0"><?php echo $user_count ?></h4>
									<span class="h6 fw-light mb-0">Total Users</span>
								</div>
								<!-- Icon -->
								<div class="icon-lg rounded-circle bg-secondary text-white mb-0"><i class="fa-solid fa-users"></i></div>
							</div>
						</div>
					</div>

					<!-- Counter item -->
					<div class="col-md-6 col-xxl-3">
						<div class="card card-body bg-success bg-opacity-10 border border-success border-opacity-25 p-4 h-100">
							<div class="d-flex justify-content-between align-items-center">
								<!-- Digit -->
								<div>
									<h4 class="mb-0"><?php echo $reviews_count ?></h4>
									<span class="h6 fw-light mb-0">Total Reviews</span>
								</div>
								<!-- Icon -->
								<div class="icon-lg rounded-circle bg-success text-white mb-0"><i class="fa-solid fa-comment"></i></div>
							</div>
						</div>
					</div>

					<!-- Counter item -->
					<div class="col-md-6 col-xxl-3">
						<div class="card card-body bg-primary bg-opacity-10 border border-primary border-opacity-25 p-4 h-100">
							<div class="d-flex justify-content-between align-items-center">
								<!-- Digit -->
								<div>
									<h4 class="mb-0"><?php echo $cab_count ?></h4>
									<span class="h6 fw-light mb-0">Total Cabs</span>
								</div>
								<!-- Icon -->
								<div class="icon-lg rounded-circle bg-primary text-white mb-0"><i class="fa-solid fa-car"></i></div>
							</div>
						</div>
					</div>

					<!-- Counter item -->
					<div class="col-md-6 col-xxl-3">
						<div class="card card-body bg-info bg-opacity-10 border border-info border-opacity-25 p-4 h-100">
							<div class="d-flex justify-content-between align-items-center">
								<!-- Digit -->
								<div>
									<h4 class="mb-0"><?php echo $totalBooked_count ?></h4>
									<span class="h6 fw-light mb-0">Total Bookings</span>
								</div>
								<!-- Icon -->
								<div class="icon-lg rounded-circle bg-info text-white mb-0"><i class="fa-solid fa-car-side"></i></div>
							</div>
						</div>
					</div>
					<!-- Counter item -->
					<div class="col-md-6 col-xxl-3">
						<div class="card card-body bg-warning bg-opacity-35 border border-info border-opacity-25 p-4 h-100">
							<div class="d-flex justify-content-between align-items-center">
								<!-- Digit -->
								<div>
									<h4 class="mb-0"><?php echo $completed_count ?></h4>
									<span class="h6 fw-light mb-0">Total Completed </span>
								</div>
								<!-- Icon -->
								<div class="icon-lg rounded-circle bg-black text-white mb-0"><i class="fa-solid fa-check"></i></div>
							</div>
						</div>
					</div>
            <!-- Counter boxes END -->
            <!-- <h1 class="h3 mb-2 mb-sm-0">Cabs</h1> -->
           
            <!-- <div class="row g-4 mb-5">
               
                <div class="col-md-6 col-xxl-3">
                    <div class="card card-body bg-warning bg-opacity-10 border border-warning border-opacity-25 p-4 h-100">
                        <div class="d-flex justify-content-between align-items-center">
                           
                            <div>
                                <h4 class="mb-0">56</h4>
                                <span class="h6 fw-light mb-0">Total Cabs</span>
                            </div>
                           
                            <div class="icon-lg rounded-circle bg-warning text-white mb-0"><i class="fa-solid fa-hotel fa-fw"></i></div>
                        </div>
                    </div>
                </div>

                
                <div class="col-md-6 col-xxl-3">
                    <div class="card card-body bg-success bg-opacity-10 border border-success border-opacity-25 p-4 h-100">
                        <div class="d-flex justify-content-between align-items-center">
                            
                            <div>
                                <h4 class="mb-0">$836,789</h4>
                                <span class="h6 fw-light mb-0">Pending Cabs</span>
                            </div>
                           
                            <div class="icon-lg rounded-circle bg-success text-white mb-0"><i class="fa-solid fa-hand-holding-dollar fa-fw"></i></div>
                        </div>
                    </div>
                </div>

                
                <div class="col-md-6 col-xxl-3">
                    <div class="card card-body bg-primary bg-opacity-10 border border-primary border-opacity-25 p-4 h-100">
                        <div class="d-flex justify-content-between align-items-center">
                            
                            <div>
                                <h4 class="mb-0">245</h4>
                                <span class="h6 fw-light mb-0">Total Rider</span>
                            </div>
                        
                            <div class="icon-lg rounded-circle bg-primary text-white mb-0"><i class="fa-solid fa-bed fa-fw"></i></div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-xxl-3">
                    <div class="card card-body bg-info bg-opacity-10 border border-info border-opacity-25 p-4 h-100">
                        <div class="d-flex justify-content-between align-items-center">
                          
                            <div>
                                <h4 class="mb-0">147</h4>
                                <span class="h6 fw-light mb-0">Booked Cabs</span>
                            </div>
                          
                            <div class="icon-lg rounded-circle bg-info text-white mb-0"><i class="fa-solid fa-building-circle-check fa-fw"></i></div>
                        </div>
                    </div>
                </div>
            </div> -->
         
        </div>
        
    </div>
    <!-- Page content END -->

</main>
<!-- **************** MAIN CONTENT END **************** -->

<!-- Bootstrap JS -->
<script src="../assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js"></script>

<!-- Vendor -->
<script src="../assets/vendor/overlay-scrollbar/js/overlayscrollbars.min.js"></script>
<script src="../assets/vendor/apexcharts/js/apexcharts.min.js"></script>

<!-- ThemeFunctions -->
<script src="../assets/js/functions.js"></script>

</body>


</html>