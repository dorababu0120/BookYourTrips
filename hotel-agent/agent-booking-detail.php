<?php

session_start();
include('../db.php');
if (!isset($_SESSION['agentemail'])) {
    header("Location:agent-sign-in");
    exit();
}


$username = $_SESSION['agentemail'];
$result = mysqli_query($conn, "SELECT * FROM agentlogin WHERE agentemail = '$username'");
$userDetails = mysqli_fetch_assoc($result);
$id = $userDetails['agentid'];

?>
<!DOCTYPE html>
<html lang="en">


<head>
<meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Agent-Booking Detailes | BookYourTrips</title>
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
	<link rel="stylesheet" type="text/css" href="../assets/vendor/choices/css/choices.min.css">
	<link rel="stylesheet" type="text/css" href="../assets/vendor/glightbox/css/glightbox.css">

	<!-- Theme CSS -->
	<link rel="stylesheet" type="text/css" href="../assets/css/style.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
</head>

<body>
<header class="navbar-light header-sticky">
<?php include 'agent-navbar.php'; ?>
	<!-- Logo Nav END -->
</header>
	<!-- **************** MAIN CONTENT START **************** -->
	<main>
    <?php include 'agent-header.php'; ?>  
		<!-- Sidebar START -->


		<!-- Sidebar END -->

		<!-- Page content START -->
		<div class="page">

			<!-- Top bar START -->
		

			<!-- Top bar END -->

			<!-- Page main content START -->
          
           
          
          <?php
            // Database connection
            include('../db.php'); // Make sure to replace this with your actual database connection file

            // Retrieve bookingid from URL
            $bookingid = isset($_GET['bookingid']) ? (int)$_GET['bookingid'] : 0;

            // Initialize variables
            $roomName = "Room details not found";
            $hotelName = "Hotel details not found";
            $city = "City details not found";
            $detailDesc = "Description not available";
            $images = []; // Initialize an array to store image filenames
            $price = 0.00; // Initialize price variable
            $checkinDate = "N/A"; // Initialize checkinDate variable
            $checkoutDate = "N/A"; // Initialize checkoutDate variable
            $email = "N/A"; // Initialize email variable
            $mobile = "N/A"; // Initialize mobile variable
            $userImage = "N/A"; // Initialize user image variable
            $userName = "N/A"; // Initialize userName variable

            // Fetch details using bookingid
            if ($bookingid > 0) {
                // Prepare SQL query to fetch room details including detaildesc and img
                $sqlRoom = "SELECT hd.roomname, hd.roomdiscription, hd.img 
                FROM hoteldetails hd
                JOIN bookings b ON hd.hotelDetailId = b.hotelDetailId
                WHERE b.bookingid = ?";

                // Prepare SQL query to fetch hotel details including city
                $sqlHotel = "SELECT hn.hotelname, hn.city 
                 FROM hotelnew hn
                 JOIN bookings b ON hn.hotelId = b.hotelId
                 WHERE b.bookingid = ?";

                // Prepare SQL query to fetch price, checkindate, checkoutdate, and username
                $sqlBooking = "SELECT b.price, b.checkindate, b.checkoutdate, b.username
                   FROM bookings b
                   WHERE b.bookingid = ?";

                // Prepare SQL query to fetch user details including email, mobile, and image
                $sqlUser = "SELECT r.email, r.mobile, r.image
                FROM register r
                JOIN bookings b ON r.userid = b.userid
                WHERE b.bookingid = ?";

                // Prepare and execute statement for room details
                if ($stmtRoom = $conn->prepare($sqlRoom)) {
                    $stmtRoom->bind_param("i", $bookingid);
                    $stmtRoom->execute();
                    $stmtRoom->bind_result($roomName, $detailDesc, $img);
                    $stmtRoom->fetch();
                    $stmtRoom->close();

                    // Explode the img column into an array of image filenames
                    $images = explode(',', $img);
                } else {
                    // Handle errors
                    echo "Error preparing statement: " . $conn->error;
                }

                // Prepare and execute statement for hotel details
                if ($stmtHotel = $conn->prepare($sqlHotel)) {
                    $stmtHotel->bind_param("i", $bookingid);
                    $stmtHotel->execute();
                    $stmtHotel->bind_result($hotelName, $city);
                    $stmtHotel->fetch();
                    $stmtHotel->close();
                } else {
                    // Handle errors
                    echo "Error preparing statement: " . $conn->error;
                }

                // Prepare and execute statement for booking details
                if ($stmtBooking = $conn->prepare($sqlBooking)) {
                    $stmtBooking->bind_param("i", $bookingid);
                    $stmtBooking->execute();
                    $stmtBooking->bind_result($price, $checkinDate, $checkoutDate, $userName);
                    $stmtBooking->fetch();
                    $stmtBooking->close();

                    // Format dates
                    $checkinDate = (new DateTime($checkinDate))->format('d M Y');
                    $checkoutDate = (new DateTime($checkoutDate))->format('d M Y');
                } else {
                    // Handle errors
                    echo "Error preparing statement: " . $conn->error;
                }

                // Prepare and execute statement for user details
                if ($stmtUser = $conn->prepare($sqlUser)) {
                    $stmtUser->bind_param("i", $bookingid);
                    $stmtUser->execute();
                    $stmtUser->bind_result($email, $mobile, $userImage);
                    $stmtUser->fetch();
                    $stmtUser->close();
                } else {
                    // Handle errors
                    echo "Error preparing statement: " . $conn->error;
                }
            }
            ?>






            <section class="pt-0">
                <div class="container vstack gap-4">
                    <!-- Title -->
                    <div class="row">
                        <div class="col-12 mb-4 mb-sm-5">
                            <div class="d-sm-flex justify-content-between align-items-center">
                                <h1 class="h3 mb-2 mb-sm-0"><?php echo htmlspecialchars($roomName); ?></h1>

                            </div>
                        </div>
                    </div>

                    <!-- Booking detail START -->
                    <div class="row g-4 g-xl-5">
                        <!-- Image -->
                        <div class="col-xxl-6">
    <div class="row g-2 g-sm-4">
        <?php foreach ($images as $image): ?>
            <?php
            $image = trim($image); // Trim any whitespace from the filename
            if (!empty($image)): // Check if the image filename is not empty
                ?>
                <div class="col-6">
                    <a data-glightbox data-gallery="gallery" href="../assets/images/Hotelimages/<?php echo htmlspecialchars($image); ?>">
                        <div class="card card-element-hover card-overlay-hover overflow-hidden">
                            <!-- Image -->
                            <img src="../assets/images/Hotelimages/<?php echo htmlspecialchars($image); ?>" class="rounded-3" alt="">
                            <!-- Full screen button -->
                            <div class="hover-element w-100 h-100">
                                <i class="bi bi-fullscreen fs-6 text-white position-absolute top-50 start-50 translate-middle bg-dark rounded-1 p-2 lh-1"></i>
                            </div>
                        </div>
                    </a>
                </div>
            <?php endif; ?>
        <?php endforeach; ?>
    </div>
</div>

                        <!-- Content -->
                        <div class="col-xxl-6">
                            <h4><span class="fw-light">Hotel: </span><?php echo htmlspecialchars($hotelName); ?></h4>
                            <p class="fw-bold"><i class="bi bi-geo-alt me-2"></i><?php echo htmlspecialchars($city); ?></p>

                            <p class="mb-4"><?php echo htmlspecialchars($detailDesc); ?></p>

                            <!-- Feature -->
                            <div class="row g-4">
                                <div class="col-sm-6 col-md-4">
                                    <div class="d-flex align-items-center">
                                        <div class="icon-lg bg-primary bg-opacity-10 text-primary rounded-2"><i class="fa-solid fa-bed"></i></div>
                                        <div class="ms-2">
                                            <small>Type</small>
                                            <h6 class="mb-0 mt-1">King Suit</h6>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-sm-6 col-md-4">
                                    <div class="d-flex align-items-center">
                                        <div class="icon-lg bg-primary bg-opacity-10 text-primary rounded-2"><i class="fa-solid fa-arrow-right-arrow-left"></i></div>
                                        <div class="ms-2">
                                            <small>Side</small>
                                            <h6 class="mb-0 mt-1">Left Side</h6>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-sm-6 col-md-4">
                                    <div class="d-flex align-items-center">
                                        <div class="icon-lg bg-primary bg-opacity-10 text-primary rounded-2"><i class="fa-solid fa-stairs"></i></div>
                                        <div class="ms-2">
                                            <small>Floor</small>
                                            <h6 class="mb-0 mt-1">3rd Floor (T5)</h6>
                                        </div>
                                    </div>
                                </div>

<!--                                <div class="col-sm-6 col-md-4">-->
<!--                                    <div class="d-flex align-items-center">-->
<!--                                        <div class="icon-lg bg-primary bg-opacity-10 text-primary rounded-2"><i class="fa-solid fa-mountain-sun"></i></div>-->
<!--                                        <div class="ms-2">-->
<!--                                            <small>View</small>-->
<!--                                            <h6 class="mb-0 mt-1">Sea View</h6>-->
<!--                                        </div>-->
<!--                                    </div>-->
<!--                                </div>-->
<!---->
<!--                                <div class="col-sm-6 col-md-4">-->
<!--                                    <div class="d-flex align-items-center">-->
<!--                                        <div class="icon-lg bg-primary bg-opacity-10 text-primary rounded-2"><i class="fa-regular fa-clone"></i></div>-->
<!--                                        <div class="ms-2">-->
<!--                                            <small>Size</small>-->
<!--                                            <h6 class="mb-0 mt-1">250 Sqft</h6>-->
<!--                                        </div>-->
<!--                                    </div>-->
<!--                                </div>-->
                            </div>

                            <!-- Booking info -->
                            <div class="bg-light border border-secondary border-opacity-25 p-3 rounded d-inline-block mt-4">
                                <h6 class="small">Current Reservation:</h6>
                                <!-- Avatar -->
                                <div class="d-sm-flex align-items-center">
                                    <!-- Avatar -->
                                    <div class="avatar avatar-xs flex-shrink-0">
                                        <img class="avatar-img rounded-circle" src="../assets/images/user/<?php echo htmlspecialchars($userImage); ?>" alt="avatar">
                                    </div>

                                    <!-- Info -->
                                    <h6 class="mb-0 ms-2"><?php echo htmlspecialchars($userName); ?></h6>
                                </div>
                                <!-- Info -->
                                <div class="hstack gap-4 gap-md-5 flex-wrap mt-2">
                                    <div>
                                        <small>Check-in:</small>
                                        <h6 class="fw-normal mb-0"><?php echo htmlspecialchars($checkinDate) . ' '; ?>10:00AM</h6>
                                    </div>
                                    <div>
                                        <small>Check-out:</small>
                                        <h6 class="fw-normal mb-0"><?php echo htmlspecialchars($checkoutDate). ' '; ?> 10:00AM</h6>
                                    </div>
                                    <div>
                                        <small>Total Amount:</small>
                                        <h6 class="text-success mb-0">₹<?php echo htmlspecialchars($price); ?></h6>
                                    </div>
                                </div>
                                <div class="hstack gap-lg-8    flex-wrap mt-3">
                                    <div>
                                        <small>Mobile Number :</small>
                                        <h6 class="fw-normal mb-0"><?php echo htmlspecialchars($mobile); ?></h6>
                                    </div>
                                    <div class="">
                                        <small>Email :</small>
                                        <h6 class="fw-normal mb-0"><?php echo htmlspecialchars($email); ?></h6>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Booking detail END -->

                    <!-- Booking table START -->
                    <div class="card shadow mt-5">
                        <!-- Card header START -->
                        <div class="card-header border-bottom">
                            <h5 class="card-header-title">Bookings</h5>
                        </div>
                        <!-- Card header END -->

                        <!-- Card body START -->
                        <div class="card-body">
                            <!-- Search and select START -->
                            <div class="row g-3 align-items-center justify-content-between mb-3">
                                <!-- Search -->
                                <!-- <div class="col-md-8">
                                    <form class="rounded position-relative">
                                        <input class="form-control pe-5" type="search" placeholder="Search" aria-label="Search">
                                        <button class="btn border-0 px-3 py-0 position-absolute top-50 end-0 translate-middle-y" type="submit"><i class="fas fa-search fs-6"></i></button>
                                    </form>
                                </div> -->

                                <!-- Select option -->
                                <div class="col-md-3">
                                    <!-- Short by filter -->
                                    <!-- <form>
                                        <select class="form-select js-choice" aria-label=".form-select-sm">
                                            <option value="">Sort by</option>
                                            <option>Free</option>
                                            <option>Newest</option>
                                            <option>Oldest</option>
                                        </select>
                                    </form> -->
                                </div>
                            </div>
                            <!-- Search and select END -->

                            <!-- Table head -->
                            <div class="bg-light rounded p-3 d-none d-lg-block">
                                <div class="row row-cols-7 g-4 ">
                                    <div class="col">
                                        <h6 class="mb-0">Booked by</h6>
                                    </div>
                                    <div class="col">
                                        <h6 class="mb-0">Check-in</h6>
                                    </div>
                                    <div class="col">
                                        <h6 class="mb-0">Check-out</h6>
                                    </div>
                                    <div class="col">
                                        <h6 class="mb-0">Guest</h6>
                                    </div>
                                    <div class="col">
                                        <h6 class="mb-0">Amount</h6>
                                    </div>

                                    <!-- <div class="col">
                                        <h6 class="mb-0">Action</h6>
                                    </div> -->
                                </div>
                            </div>
                            <?php
include('../db.php');

$username = $_SESSION['agentemail'];
$result = mysqli_query($conn, "SELECT * FROM agentlogin WHERE agentemail = '$username'");
$userDetails = mysqli_fetch_assoc($result);
$id = $userDetails['agentid'];

// Pagination variables
$itemsPerPage = 4; // Number of items per page
$page = isset($_GET['page']) ? intval($_GET['page']) : 1; // Current page number
$startIndex = ($page - 1) * $itemsPerPage; // Starting index for fetching items

// Fetch total number of bookings for the agent
$sqlTotalRows = "SELECT COUNT(*) as total FROM bookings WHERE agentid = $id";
$resultTotalRows = mysqli_query($conn, $sqlTotalRows);
$rowTotalRows = mysqli_fetch_assoc($resultTotalRows);
$totalBookings = $rowTotalRows['total'];

// Calculate total pages
$totalPages = ceil($totalBookings / $itemsPerPage);

// Fetch bookings for the current agent with pagination
$sql = "SELECT * FROM bookings WHERE agentid = $id LIMIT $startIndex, $itemsPerPage";
$result = mysqli_query($conn, $sql);

// Display bookings
if (mysqli_num_rows($result) > 0) {
    $counter = 1;
    $currentMonth = '';

    while ($row = mysqli_fetch_assoc($result)) {
        $roomName = htmlspecialchars($row['username']);
        $totalCount = $row['adultscount'] + $row['childrencount'];
        $roomType = " (Total: " . $totalCount . ")";
        $bookedDate = htmlspecialchars($row['bookeddate']);
        $status = htmlspecialchars($row['price']);
        $checkinDate = htmlspecialchars($row['checkindate']);
        $checkoutDate = htmlspecialchars($row['checkoutdate']);

        $formattedCounter = sprintf('%02d', $counter);
        $checkinDateTime = strtotime($checkinDate);
        $checkoutDateTime = strtotime($checkoutDate);

        $isCompleted = strtotime($checkoutDate) < strtotime(date('Y-m-d'));

        if (!$isCompleted) {
            $checkinMonth = date('M', $checkinDateTime);

            if ($currentMonth != $checkinMonth) {
                if ($checkinMonth != date('M')) {
                    echo '<div class="row row-cols-xl-7 align-items-lg-center border-bottom g-4">
<div class="bg-light px-2 py-4 text-center">
<h6 class="mb-0">Booking Available (' . $checkinMonth . ')</h6>
</div>
</div>';
                }
                $currentMonth = $checkinMonth;
            }
        }

        ?> 
        <div class="row row-cols-xl-7 align-items-lg-center border-bottom g-4 px-2 py-4">
        <div class="col">
            <small class="d-block d-lg-none">Room Name:</small>
            <div class="d-flex align-items-center">
                <div class="avatar avatar-xs flex-shrink-0">
                         <!-- <img class="avatar-img rounded-circle"
src="../assets/images/user/<?php echo htmlspecialchars($userImage); ?>"
alt="avatar"> -->
                </div>
                <div class="ms-2">
                    <h6 class="mb-0 fw-light"><?php echo $roomName; ?></h6>
                </div>
            </div>
        </div>

        <div class="col">
            <small class="d-block d-lg-none">Check-in:</small>
            <h6 class="mb-0 fw-normal"><?php echo date('d M Y', $checkinDateTime); ?></h6>
        </div>

        <div class="col">
            <small class="d-block d-lg-none">Check-out:</small>
            <h6 class="mb-0 fw-normal"><?php echo date('d M Y', $checkoutDateTime); ?></h6>
        </div>

        <div class="col">
            <small class="d-block d-lg-none">Room Type:</small>
            <h6 class="mb-0 fw-normal"><?php echo sprintf('%02d', $totalCount); ?></h6>
        </div>

        <div class="col">
            <small class="d-block d-lg-none">Status:</small>
            <h6 class="text-success mb-0">&#8377; <?php echo number_format($status); ?></h6>
        </div>

        <!-- <div class="col">
            <a href="#" class="btn btn-sm btn-light mb-0" data-bs-toggle="modal" data-bs-target="#editModal"
               data-id="<?php echo $row['bookingid']; ?>" data-checkout="<?php echo $checkoutDate; ?>" data-status="<?php echo $status; ?>">Edit</a>
        </div> -->
    </div>
    <?php
    $counter++;
}
} else {
echo "<p>No bookings found for this hotel-agent.</p>";
}

mysqli_close($conn);
?>

                            <!-- Edit Modal -->
                            <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="editModalLabel">Edit Booking</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <form id="editForm">
                                                <input type="hidden" id="bookingId" name="bookingId">
                                                <div class="mb-3">
                                                    <label for="checkoutDate" class="form-label">Check-out Date</label>
                                                    <input type="date" class="form-control" id="checkoutDate" name="checkoutDate" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="status" class="form-label">Status (Price)</label>
                                                    <input type="text" class="form-control" id="status" name="status" required>
                                                </div>
                                                <button type="submit" class="btn btn-primary">Save changes</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Add this at the bottom of your HTML -->
                           
                            <script>
                                $(document).ready(function() {
                                    var originalCheckoutDate, originalStatus;

                                    // Triggered when the modal is shown
                                    $('#editModal').on('show.bs.modal', function (event) {
                                        var button = $(event.relatedTarget);
                                        var id = button.data('id');
                                        var checkout = button.data('checkout');
                                        var status = button.data('status');

                                        var modal = $(this);
                                        originalCheckoutDate = new Date(checkout);
                                        originalStatus = parseFloat(status);
                                        modal.find('#bookingId').val(id);
                                        modal.find('#checkoutDate').val(checkout);
                                        modal.find('#status').val(status);
                                    });

                                    $('#checkoutDate').change(function() {
                                        var newCheckoutDate = new Date($(this).val());
                                        var timeDiff = newCheckoutDate.getTime() - originalCheckoutDate.getTime();
                                        var dayDiff = Math.ceil(timeDiff / (1000 * 3600 * 24)); // Calculate the difference in days

                                        if (dayDiff > 0) {
                                            var newPrice = originalStatus * (1 + dayDiff); // Increase price by the number of days
                                            $('#status').val(newPrice.toFixed(2));
                                        } else {
                                            $('#status').val(originalStatus.toFixed(2)); // Reset to original price if date is not extended
                                        }
                                    });

                                    // AJAX form submission
                                    $('#editForm').submit(function (event) {
                                        event.preventDefault();
                                        $.ajax({
                                            type: 'POST',
                                            url: '', // Set this to your actual PHP handling URL
                                            data: $(this).serialize(),
                                            success: function (response) {
                                                // Handle success response
                                                alert('Booking updated successfully!');
                                                location.reload();
                                            },
                                            error: function () {
                                                // Handle error response
                                                alert('Error updating booking.');
                                            }
                                        });
                                    });
                                });
                            </script>



                            <?php
                            include('../db.php');

                            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                                $bookingId = $_POST['bookingId'];
                                $checkoutDate = $_POST['checkoutDate'];
                                $status = $_POST['status'];

                                // Update query
                                $sql = "UPDATE bookings SET checkoutdate = '$checkoutDate', price = '$status' WHERE bookingid = $bookingId";

                                if (mysqli_query($conn, $sql)) {
                                    echo "Booking updated successfully";
                                } else {
                                    echo "Error updating booking: " . mysqli_error($conn);
                                }

                                mysqli_close($conn);
                            }
                            ?>



                        </div>
                        <!-- Card body END -->

                        <!-- Card footer START -->
                        <div class="card-footer pt-0">
    <!-- Pagination and content -->
    <div class="d-sm-flex justify-content-sm-between align-items-sm-center">
        <!-- Content -->
        <p class="mb-sm-0 text-center text-sm-start">
            Showing <?php echo ($startIndex + 1) . " to " . min($startIndex + $itemsPerPage, $totalBookings) . " of $totalBookings entries"; ?>
        </p>
        <!-- Pagination -->
        <nav class="mb-sm-0 d-flex justify-content-center" aria-label="navigation">
    <ul class="pagination pagination-sm pagination-primary-soft mb-0">
        <?php
        $visiblePages = 2; // Number of pages to show around current page
        $status = isset($_GET['status']) ? htmlspecialchars($_GET['status'], ENT_QUOTES, 'UTF-8') : '';
        $bookingid = isset($_GET['bookingid']) ? htmlspecialchars($_GET['bookingid'], ENT_QUOTES, 'UTF-8') : '';
        $queryParams = "&status=$status&bookingid=$bookingid";
        ?>

        <!-- Prev button -->
        <li class="page-item <?php if ($page == 1) echo 'disabled'; ?>">
            <a class="page-link" href="?page=<?php echo max(1, $page - 1) . $queryParams; ?>" tabindex="-1">Prev</a>
        </li>

        <?php
        // Show first page
        if ($page > $visiblePages + 1) {
            echo '<li class="page-item"><a class="page-link" href="?page=1' . $queryParams . '">1</a></li>';
            if ($page > $visiblePages + 2) {
                echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
            }
        }

        // Pages around current page
        $start = max(1, $page - $visiblePages);
        $end = min($totalPages, $page + $visiblePages);

        for ($i = $start; $i <= $end; $i++) {
            $active = ($i == $page) ? 'active' : '';
            echo '<li class="page-item ' . $active . '"><a class="page-link" href="?page=' . $i . $queryParams . '">' . $i . '</a></li>';
        }

        // Show last page
        if ($page < $totalPages - $visiblePages) {
            if ($page < $totalPages - $visiblePages - 1) {
                echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
            }
            echo '<li class="page-item"><a class="page-link" href="?page=' . $totalPages . $queryParams . '">' . $totalPages . '</a></li>';
        }
        ?>

        <!-- Next button -->
        <li class="page-item <?php if ($page == $totalPages) echo 'disabled'; ?>">
            <a class="page-link" href="?page=<?php echo min($totalPages, $page + 1) . $queryParams; ?>">Next</a>
        </li>
    </ul>
</nav>

    </div>
</div>
                        <!-- Card footer END -->
                    </div>
                    <!-- Booking table END -->
                </div>
            </section>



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
	<script src="../assets/vendor/glightbox/js/glightbox.js"></script>

	<!-- ThemeFunctions -->
	<script src="../assets/js/functions.js"></script>

</body>


</html>