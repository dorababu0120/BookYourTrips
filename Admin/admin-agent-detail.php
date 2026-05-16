<?php

session_start();

?>
<!DOCTYPE html>
<html lang="en">


<head>
	<meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Admin-Agent Detailes | BookYourTrips</title>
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
	<link rel="shortcut icon" href="../assets/images/image_bookyourtrips_tab.png">

    <!-- Google Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com/">
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&amp;family=Poppins:wght@400;500;700&amp;display=swap">

    <!-- Plugins CSS -->
    <link rel="stylesheet" type="text/css" href="../assets/vendor/font-awesome/css/all.min.css">
    <link rel="stylesheet" type="text/css" href="../assets/vendor/bootstrap-icons/bootstrap-icons.css">
    <link rel="stylesheet" type="text/css" href="../assets/vendor/overlay-scrollbar/css/overlayscrollbars.min.css">
    <link rel="stylesheet" type="text/css" href="../assets/vendor/choices/css/choices.min.css">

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

			<?php
include "../db.php";

// Check if 'agentid' is set in the URL
if (isset($_GET['agentid'])) {

    $agentid = $_GET['agentid'];

    // Sanitize input
    $agentid = mysqli_real_escape_string($conn, $agentid);

    // Queries
    $sql  = "SELECT COUNT(*) as total FROM hotelnew WHERE agentid='$agentid'";
    $sql1 = "SELECT COUNT(*) as total FROM bookings WHERE agentid='$agentid'";
    $sql2 = "SELECT SUM(price) as total_price FROM bookings WHERE agentid='$agentid' AND status='Booked'";
    $sql3 = "SELECT * FROM agentlogin WHERE agentid='$agentid'";
    $sql4 = "SELECT AVG(rating) as rating FROM review_table WHERE agentid='$agentid'";

    // Execute Queries
    $result  = mysqli_query($conn, $sql);
    $result1 = mysqli_query($conn, $sql1);
    $result2 = mysqli_query($conn, $sql2);
    $result3 = mysqli_query($conn, $sql3);
    $result4 = mysqli_query($conn, $sql4);

    // Total Listings
    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $totalListings = $row['total'];
    } else {
        $totalListings = 0;
    }

    // Total Bookings
    if ($result1 && mysqli_num_rows($result1) > 0) {
        $row1 = mysqli_fetch_assoc($result1);
        $totalBookings = $row1['total'];
    } else {
        $totalBookings = 0;
    }

    // Total Earnings
    if ($result2 && mysqli_num_rows($result2) > 0) {
        $row2 = mysqli_fetch_assoc($result2);
        $totalEarnings = $row2['total_price'] ?? 0;
    } else {
        $totalEarnings = 0;
    }

    // Agent Details
    if ($result3 && mysqli_num_rows($result3) > 0) {
        $row3 = mysqli_fetch_assoc($result3);

        $agentname       = $row3['username'];
        $agentemail      = $row3['agentemail'];
        $agentmbno       = $row3['mobilenumber'];
        $agentlocation   = $row3['Location'];
        $license         = $row3['license_number'];
        $gst             = $row3['gst_number'];
        $agntcreatedat   = $row3['agent_created_at'];
        $agentgender     = $row3['gender'];

    } else {

        $agentname = "";
        $agentemail = "";
        $agentmbno = "";
        $agentlocation = "";
        $license = "";
        $gst = "";
        $agntcreatedat = "";
        $agentgender = "";
    }

    // Agent Rating (Average)
    if ($result4 && mysqli_num_rows($result4) > 0) {

        $row4 = mysqli_fetch_assoc($result4);
        $rating = $row4['rating'] ?? 0;

    } else {

        $rating = 0;
    }

} else {

    echo "Agent ID not provided.";
}
?>
			<!-- Top bar END -->
			<div class="page-content-wrapper p-xxl-4">

				<!-- Title -->
				<div class="row">
					<div class="col-12 mb-5">
						<div class="d-sm-flex justify-content-between align-items-center">
							<h1 class="h3 mb-2 mb-sm-0">Hotel Bookings Info</h1>
							<!-- <div class="d-grid"><a href="admin-add-listing" class="btn btn-primary-soft mb-0"><i class="bi bi-plus-lg fa-fw"></i> Add New Room</a></div> -->
						</div>
					</div>
				</div>

				<!-- Counter START -->
                <?php
                include '../db.php';

                // Current date
                $current_date = date("Y-m-d");

                // Query to fetch counts for all bookings and today's bookings
                $sql_counts = "SELECT 
        SUM(CASE WHEN bookingid IS NOT NULL THEN 1 ELSE 0 END) AS bookingid ,
        SUM(CASE WHEN cancellationstatus = 0 THEN 1 ELSE 0 END) AS total_cancelled_rooms,
        SUM(CASE WHEN DATE(checkindate) <= '$current_date' THEN 1 ELSE 0 END) AS total_checkindate,
        SUM(CASE WHEN DATE(checkoutdate) <='$current_date' THEN 1 ELSE 0 END) AS total_checkoutdate,
        SUM(CASE WHEN DATE(bookeddate) = '$current_date' THEN 1 ELSE 0 END) AS todayDate,
        SUM(CASE WHEN cancellationstatus = 0 AND DATE(bookeddate) = '$current_date' THEN 1 ELSE 0 END) AS today_cancelled_rooms,
        SUM(CASE WHEN DATE(checkindate) = '$current_date' THEN 1 ELSE 0 END) AS today_checkindate,
        SUM(CASE WHEN DATE(checkoutdate) = '$current_date' THEN 1 ELSE 0 END) AS today_checkoutdate
    FROM bookings WHERE agentid = $agentid";

                // Execute query
                $result_counts = $conn->query($sql_counts);

                // Initialize counts to 0
                $total_booked_rooms = 0;
                $total_cancelled_rooms = 0;
                $total_check_in = 0;
                $total_check_out = 0;
                $today_booked_rooms = 0;
                $today_cancelled_rooms = 0;
                $today_check_in = 0;
                $today_check_out = 0;

                // Fetch counts
                if ($result_counts->num_rows > 0) {
                    $row = $result_counts->fetch_assoc();
                    $total_booked_rooms = $row["bookingid"];
                    $total_cancelled_rooms = $row["total_cancelled_rooms"];
                    $total_check_in = $row["total_checkindate"];
                    $total_check_out = $row["total_checkoutdate"];
                    $today_booked_rooms = $row["todayDate"];
                    $today_cancelled_rooms = $row["today_cancelled_rooms"];
                    $today_check_in = $row["today_checkindate"];
                    $today_check_out = $row["today_checkoutdate"];
                }

                // Close connection
                $conn->close();
                ?>

                <div class="row g-4 mb-5">
                    <!-- Counter item for New Booked Rooms -->
                    <div class="col-md-6 col-xxl-3">
                        <div class="card card-body shadow p-4">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div class="me-2">
                                    <span> Booked Rooms</span>
                                    <h3 class="mb-0 mt-2"><?php echo $total_booked_rooms; ?></h3>
                                </div>
                                <div class="icon-lg rounded-circle flex-shrink-0 bg-primary bg-opacity-10 text-primary mb-0">
                                    <i class="bi bi-door-open fa-fw"></i>
                                </div>
                            </div>
                            <div class="progress progress-xs bg-primary bg-opacity-10 mb-2">
                                <div class="progress-bar bg-primary" role="progressbar" style="width: <?php echo ($today_booked_rooms / $total_booked_rooms) * 100; ?>%" aria-valuenow="<?php echo ($today_booked_rooms / $total_booked_rooms) * 100; ?>" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <span><span class="text-primary"><?php echo $today_booked_rooms; ?> new rooms booked</span> today</span>
                        </div>
                    </div>

                    <!-- Counter item for Cancelled Rooms -->
                    <div class="col-md-6 col-xxl-3">
                        <div class="card card-body shadow p-4">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div class="me-2">
                                    <span>Cancelled Rooms</span>
                                    <h3 class="mb-0 mt-2"><?php echo $total_cancelled_rooms; ?></h3>
                                </div>
                                <div class="icon-lg rounded-circle flex-shrink-0 bg-danger bg-opacity-10 text-danger mb-0">
                                    <i class="bi bi-x-circle fa-fw"></i>
                                </div>
                            </div>
                            <div class="progress progress-xs bg-danger bg-opacity-10 mb-2">
                                <div class="progress-bar bg-danger" role="progressbar" style="width: <?php echo ($today_cancelled_rooms / $total_cancelled_rooms) * 100; ?>%" aria-valuenow="<?php echo ($today_cancelled_rooms / $total_cancelled_rooms) * 100; ?>" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <span><span class="text-danger"><?php echo $today_cancelled_rooms; ?> canceled rooms</span> today</span>
                        </div>
                    </div>

                    <!-- Counter item for Check-in -->
                    <div class="col-md-6 col-xxl-3">
                        <div class="card card-body shadow p-4">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div class="me-2">
                                    <span>Check-in</span>
                                    <h3 class="mb-0 mt-2"><?php echo $total_check_in; ?></h3>
                                </div>
                                <div class="icon-lg rounded-circle flex-shrink-0 bg-success bg-opacity-10 text-success mb-0">
                                    <i class="bi bi-box-arrow-in-right fa-fw"></i>
                                </div>
                            </div>
                            <div class="progress progress-xs bg-success bg-opacity-10 mb-2">
                                <div class="progress-bar bg-success" role="progressbar" style="width: <?php echo ($today_check_in / $total_check_in) * 100; ?>%" aria-valuenow="<?php echo ($today_check_in / $total_check_in) * 100; ?>" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <span><span class="text-success"><?php echo $today_check_in; ?> reservations</span> incoming</span>
                        </div>
                    </div>

                    <!-- Counter item for Check-out -->
                    <div class="col-md-6 col-xxl-3">
                        <div class="card card-body shadow p-4">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div class="me-2">
                                    <span>Check-out</span>
                                    <h3 class="mb-0 mt-2"><?php echo $total_check_out; ?></h3>
                                </div>
                                <div class="icon-lg rounded-circle flex-shrink-0 bg-orange bg-opacity-10 text-orange mb-0">
                                    <i class="bi bi-box-arrow-right fa-fw"></i>
                                </div>
                            </div>
                            <div class="progress progress-xs bg-orange bg-opacity-10 mb-2">
                                <div class="progress-bar bg-orange" role="progressbar" style="width: <?php echo ($today_check_out / $total_check_out) * 100; ?>%" aria-valuenow="<?php echo ($today_check_out / $total_check_out) * 100; ?>" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <span><span class="text-orange"><?php echo $today_check_out; ?> reservations</span> outgoing</span>
                        </div>
                    </div>
                </div>

			<!-- Page main content START -->
			<div class="page-content-wrapper p-xxl-4">

				<!-- Counter START -->
				
				
				<!-- Counter END -->

				<div class="row g-4 mb-5">
					<!-- Agent info START -->
					<div class="d-sm-flex justify-content-between align-items-center">
							<h1 class="h3 mb-2 mb-sm-0">Agent Info</h1>
							<!-- <div class="d-grid"><a href="admin-add-listing" class="btn btn-primary-soft mb-0"><i class="bi bi-plus-lg fa-fw"></i> Add New Room</a></div> -->
						</div>
					<div class="col-md-5 col-xxl-4">
						<div class="card bg-light">
							<!-- Dropdown button -->
							
							<!-- Card body -->
							<div class="card-body text-center">
								<!-- Avatar Image -->
								<div class="avatar avatar-xl flex-shrink-0 mb-3">
									<img class="avatar-img rounded-circle" src="../assets/images/Admin/profile.jpg" alt="avatar">
								</div>
								<!-- Title -->
								<h5 class="mb-2"><?php echo  $agentname ;?></h5>
								<ul class="list-inline small mb-0">
								<?php 

								  
								
    

    $fullStars = floor($rating);
    $halfStars = ceil($rating - $fullStars);
    $emptyStars = 5 - $fullStars - $halfStars;

   
    for ($i = 0; $i < $fullStars; $i++) {
        echo '<li class="list-inline-item me-0"><i class="fa-solid fa-star text-warning"></i></li>';
    }

   
    if ($halfStars) {
        echo '<li class="list-inline-item me-0"><i class="fa-solid fa-star-half-alt text-warning"></i></li>';
    }

    
    for ($i = 0; $i < $emptyStars; $i++) {
        echo '<li class="list-inline-item me-0"><i class="fa-solid fa-star text-secondary"></i></li>';
    }
    ?>
								</ul>
							</div>
							<!-- Card footer -->
							<div class="card-footer bg-light border-top">
								<h6 class="mb-3">Contact Details</h6>
								<!-- Email id -->
								<div class="d-flex align-items-center mb-3">
									<div class="icon-md bg-mode h6 mb-0 rounded-circle flex-shrink-0"><i class="bi bi-envelope-fill"></i></div>
									<div class="ms-2">
										<small>Email id</small>
										<h6 class="fw-normal small mb-0"><a href="#"><?php echo $agentemail; ?></a></h6>
									</div>
								</div>

								<!-- Phone -->
								<div class="d-flex align-items-center mb-3">
									<div class="icon-md bg-mode h6 mb-0 rounded-circle flex-shrink-0"><i class="bi bi-telephone-fill"></i></div>
									<div class="ms-2">
										<small>Phone</small>
										<h6 class="fw-normal small mb-0"><a href="#"><?php echo $agentmbno; ?></a></h6>
									</div>
								</div>

								<!-- Phone -->
								<div class="d-flex align-items-center mb-3">
									<div class="icon-md bg-mode h6 mb-0 rounded-circle flex-shrink-0"><i class="bi bi-geo-alt-fill"></i></div>
									<div class="ms-2">
										<small>Address</small>
										<h6 class="fw-normal small mb-0"><?php echo $agentlocation; ?></h6>
									</div>
								</div>

								<!-- Skype -->
								<!-- <div class="d-flex align-items-center">
									<div class="icon-md bg-mode h6 mb-0 rounded-circle flex-shrink-0"><i class="bi bi-skype"></i></div>
									<div class="ms-2">
										<small>Skype</small>
										<h6 class="fw-normal small mb-0">@Jacqueline56</h6>
									</div>
								</div> -->

							</div>
						</div>
					</div>
					<!-- Agent info END -->

					<div class="col-md-7 col-xxl-8">
						<!-- Personal info START -->
						<div class="card shadow">
							<!-- Card header -->
							<div class="card-header border-bottom">
								<h5 class="mb-0">Personal Information</h5>
							</div>
							<!-- Card body -->
							<div class="card-body">
								<div class="row">
									<!-- Information item -->
									<div class="col-md-6">
										<ul class="list-group list-group-borderless">
											<li class="list-group-item mb-3">
												<span>Full Name:</span>
												<span class="h6 fw-normal ms-1 mb-0"><?php echo  $agentname ;?></span>
											</li>

											<!-- <li class="list-group-item mb-3">
												<span>User Name:</span>
												<span class="h6 fw-normal ms-1 mb-0">Lucifer</span>
											</li> -->

											<li class="list-group-item mb-3">
												<span>Mobile Number:</span>
												<span class="h6 fw-normal ms-1 mb-0"><?php echo  $agentmbno ;?></span>
											</li>

											<li class="list-group-item mb-3">
												<span>Agent License:</span>
												<span class="h6 fw-normal ms-1 mb-0"><?php echo $license;?></span>
											</li>

											<li class="list-group-item mb-3">
												<span>GST Number:</span>
												<span class="h6 fw-normal ms-1 mb-0"><?php echo $gst;?></span>
											</li>
										</ul>
									</div>

									<!-- Information item -->
									<div class="col-md-6">
										<ul class="list-group list-group-borderless">
											<li class="list-group-item mb-3">
												<span>Email ID:</span>
												<span class="h6 fw-normal ms-1 mb-0"><?php echo  $agentemail ;?></span>
											</li>

											<li class="list-group-item mb-3">
												<span>Gender:</span>
												<span class="h6 fw-normal ms-1 mb-0"><?php echo  $agentgender ;?></span>
											</li>

											<li class="list-group-item mb-3">
												<span>Location:</span>
												<span class="h6 fw-normal ms-1 mb-0"><?php echo  $agentlocation ;?></span>
											</li>

											<li class="list-group-item mb-3">
												<span>Joining Date:</span>
												<span class="h6 fw-normal ms-1 mb-0"><?php echo  $agntcreatedat ;?></span>
											</li>
										</ul>
									</div>

									<!-- Information item -->
									<div class="col-12">
										<ul class="list-group list-group-borderless">
											
										</ul>
									</div>
								</div>
							</div>
						</div>
						<!-- Personal info END -->
					</div>
				</div> <!-- Row END -->

				<!-- Hotel list START -->
				<div class="row g-4">
					<!-- Title -->
					<div class="col-12">
						<h4 class="mb-0">Hotel list</h4>
					</div>

					<!-- Hotel item -->
					<div class="col-lg-6">
						<?php 
						include "../db.php";

						// Check if 'agentid' is set in the URL
						if (isset($_GET['agentid'])) {
							$agentid = $_GET['agentid'];
						
							// Sanitize the agentid to prevent SQL injection
							$agentid = mysqli_real_escape_string($conn, $agentid);
						
							$sql = "SELECT * FROM hotelnew WHERE agentid = '$agentid'";
							
													
							$result = mysqli_query($conn, $sql);
							
							if ($result) {
								$row = mysqli_fetch_assoc($result);
								$hotelname = $row['hotelname'];
								$street=$row['street'];
								$city=$row['city'];
								$pin=$row['postalnumber'];
								$baseprice=$row['baseprice'];
								$hotelid=$row['hotelId'];
							} else {
								echo "Error: " . mysqli_error($conn);
								$totalListings = "Error fetching data";
							} 
						echo '<div class="card shadow p-3">
							<div class="row g-4">
								<!-- Card img -->
								<div class="col-sm-3">
									<img src="../assets/images/category/hotel/4by3/10.jpg" class="rounded-2" alt="Card image">
								</div>

								<!-- Card body -->
								<div class="col-sm-9">
									<div class="card-body position-relative d-flex flex-column p-0 h-100">

										<!-- Buttons -->
										

										<!-- Title -->
										<h5 class="card-title mb-0 me-5"><a href="hotel-detail">'.$hotelname.'</a></h5>
										<small><i class="bi bi-geo-alt me-2"></i>'.$city.' '.$street.' '.$pin.'</small>

										<!-- Price and Button -->
										<div class="d-flex justify-content-between align-items-center mt-3 mt-md-auto">
											<!-- Price -->
											<div class="d-flex align-items-center">
												<h5 class="fw-bold mb-0 me-1">'.$baseprice.'</h5>
												<span class="mb-0 me-2">/day</span>
											</div>
											<!-- Button -->
											<a href="admin-room-list?agentid=' . $agentid . '&hotelid='.$hotelid.'" class="btn btn-sm btn-primary px-2 mb-0"><i class="bi bi-eye fa-fw me-1"></i>View</a>
										</div>
									</div>
								</div>
							</div>
						</div>';
						}?>
					</div>

					<!-- Hotel item -->
					
				</div>
				<!-- Hotel list END -->
				 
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
<script src="../assets/vendor/choices/js/choices.min.js"></script>

<!-- ThemeFunctions -->
<script src="../assets/js/functions.js"></script>

</body>


</html>