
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
    <title>Agent Bookings | BookYourTrips</title>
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
			if(el != 'undefined' && el != null) {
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
	<link rel="stylesheet" type="text/css" href="../assets/vendor/apexcharts/css/apexcharts.css">
	<link rel="stylesheet" type="text/css" href="../assets/vendor/choices/css/choices.min.css">

	<!-- Theme CSS -->
	<link rel="stylesheet" type="text/css" href="../assets/css/style.css">

</head>

<body>

<!-- Header START -->
<header class="navbar-light header-sticky">
<?php include 'agent-navbar.php'; ?>
	<!-- Logo Nav END -->
</header>
<!-- Header END -->

<!-- **************** MAIN CONTENT START **************** -->
<main>

<!-- =======================
Menu item START -->
<?php include 'agent-header.php'; ?>
<!-- =======================
Menu item END -->
	
<!-- =======================
Content START -->
<section class="pt-0">
	<div class="container vstack gap-4">
		<!-- Title START -->
		<div class="row">
			<div class="col-12">
				<h1 class="fs-4 mb-0"><i class="bi bi-bookmark-heart fa-fw me-1"></i>Bookings</h1>
			</div>
		</div>
		<!-- Title END -->

        <!-- Booking table START -->
        <div class="row">
            <div class="col-12">
                <div class="card border rounded-3">
                    <!-- Card header START -->
                    <div class="card-header border-bottom">
                        <div class="d-sm-flex justify-content-between align-items-center">
                            <h5 class="mb-2 mb-sm-0">Bookings</h5>
                        </div>
                    </div>
                    <!-- Card header END -->
                    <div class="card-header border-bottom"> 
                    <script>
                    function filterGuests(select) {
                        var status = select.value;
                        // Construct the URL with the selected status
                        var url = 'agent-bookings.php';
                        if (status !== '') {
                            url += '?status=' + status;
                        }
                        // Redirect to the new URL
                        window.location.href = url;
                    }
                </script>
                <form>
                    <select class="form-select js-choice" aria-label=".form-select-sm" onchange="filterGuests(this)">
                        <option value="">All Guests</option>
                        <option value="Pending" <?php echo isset($_GET['status']) && $_GET['status'] == 'Pending' ? 'selected' : ''; ?>>Pending</option>
                        <option value="booked" <?php echo isset($_GET['status']) && $_GET['status'] == 'booked' ? 'selected' : ''; ?>>Booked</option>
                        <option value="Cancelled" <?php echo isset($_GET['status']) && $_GET['status'] == 'Cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                        <option value="Cancel" <?php echo isset($_GET['status']) && $_GET['status'] == 'Cancel' ? 'selected' : ''; ?>>Cancel</option>
                        <option value="Rejected" <?php echo isset($_GET['status']) && $_GET['status'] == 'Rejected' ? 'selected' : ''; ?>>Rejected</option>
                    </select>
                </form>	
                </div>
          
                </div>
                    <!-- Card body START -->
                  
                   
                   
                    <div class="card-body">


                        <!-- Hotel room list START -->
                        <div class="table-responsive border-0">
                            <table class="table align-middle p-4 mb-0 table-hover table-shrink">
                                <!-- Table head -->
                                <thead class="table-light">
                                <tr>
                                    <th scope="col" class="border-0 rounded-start">S.No</th>
                                    <th scope="col" class="border-0">Name</th>
                                    <th scope="col" class="border-0">Type</th>
                                    <th scope="col" class="border-0">Date</th>
                                    <th scope="col" class="border-0">status</th>
                                    <th scope="col" class="border-0 rounded-end">Action</th>
                                </tr>
                                </thead>
                        <?php
include('../db.php');

// Pagination variables
$itemsPerPage = 4;
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$startIndex = ($page - 1) * $itemsPerPage;

// Status filter
$statusFilter = isset($_GET['status']) ? $_GET['status'] : '';

// Fetch bookings with DESC order
$sql = "SELECT * FROM bookings WHERE agentid='$id'";
if (!empty($statusFilter)) {
    $sql .= " AND status='$statusFilter'";
}
$sql .= " ORDER BY bookingid DESC LIMIT $startIndex, $itemsPerPage";
$result = mysqli_query($conn, $sql);

// Count total rows
$totalRowsQuery = "SELECT COUNT(*) AS total FROM bookings WHERE agentid='$id'";
if (!empty($statusFilter)) {
    $totalRowsQuery .= " AND status='$statusFilter'";
}
$totalResult = mysqli_query($conn, $totalRowsQuery);
$row = mysqli_fetch_assoc($totalResult);
$totalRows = $row['total'];

// Total pages
$totalPages = ceil($totalRows / $itemsPerPage);

// Display bookings
if (mysqli_num_rows($result) > 0) {
    $counter = $startIndex + 1;
    while ($row = mysqli_fetch_assoc($result)) {
        $roomName = htmlspecialchars($row['roomname']);
        $roomType = htmlspecialchars($row['roomPopularType']);
        $bookedDate = $row['bookeddate'];
        $bookingStatus = $row['status']; // <-- separate variable
        $checkinDate = $row['checkindate'];
        $checkoutDate = $row['checkoutdate'];

        // Counter with leading zero
        $formattedCounter = sprintf('%02d', $counter);

        // Format dates
        $checkinDateTime = strtotime($checkinDate);
        $checkoutDateTime = strtotime($checkoutDate);
        $formattedCheckinDate = date('M j', $checkinDateTime);
        $formattedCheckoutDate = date('M j', $checkoutDateTime);

        if (date('M', $checkinDateTime) === date('M', $checkoutDateTime)) {
            $formattedCheckoutDate = date('j', $checkoutDateTime);
        }
        $dateRange = $formattedCheckinDate . ' - ' . $formattedCheckoutDate;

        // Badge class
        $badgeClass = 'text-bg-warning';
        if ($bookingStatus == 'Cancel' || $bookingStatus == 'Rejected') {
            $badgeClass = 'text-bg-danger';
        } elseif ($bookingStatus == 'Booked') {
            $badgeClass = 'text-bg-success';
        }
        ?>
        <!-- Table row -->
        <tr>
            <td><h6 class="mb-0"><?php echo $formattedCounter; ?></h6></td>
            <td><h6 class="mb-0"><a href="#"><?php echo $roomName; ?></a></h6></td>
            <td><?php echo $roomType; ?></td>
            <td><?php echo $dateRange; ?></td>
            <td><div class="badge <?php echo $badgeClass; ?>"><?php echo $bookingStatus; ?></div></td>
            <td><a href="agent-booking-detail?bookingid=<?php echo $row['bookingid']; ?>" class="btn btn-sm btn-light mb-0">View</a></td>
        </tr>
        <?php
        $counter++;
    }
} else {
    echo "<tr><td colspan='6'>No bookings found.</td></tr>";
}
?>



                                <!-- Table body END -->
                            </table>
                        </div>
                        <!-- Hotel room list END -->
                    </div>
                    <!-- Card body END -->

                    <!-- Card footer START -->
                    <div class="card-footer pt-0">
    <div class="d-sm-flex justify-content-sm-between align-items-sm-center">
        <?php if ($totalRows > 0) : ?>
            <p class="mb-sm-0 text-center text-sm-start">Showing <?php echo ($startIndex + 1); ?> to <?php echo min(($startIndex + $itemsPerPage), $totalRows); ?> of <?php echo $totalRows; ?> entries</p>
        <?php else : ?>
            <p class="mb-sm-0 text-center text-sm-start"></p>
        <?php endif; ?>
        <nav class="mb-sm-0 d-flex justify-content-center" aria-label="navigation">
    <ul class="pagination pagination-sm pagination-primary-soft mb-0" id="pagination">
        <?php
        $visiblePages = 2; // pages to show around current page

        // Optional query parameters
        $status = isset($_GET['status']) ? htmlspecialchars($_GET['status'], ENT_QUOTES, 'UTF-8') : '';
        $bookingid = isset($_GET['bookingid']) ? htmlspecialchars($_GET['bookingid'], ENT_QUOTES, 'UTF-8') : '';
        $queryParams = ($status || $bookingid) ? "&status=$status&bookingid=$bookingid" : "";
        ?>

        <!-- Prev button -->
        <li class="page-item <?php echo ($page == 1) ? 'disabled' : ''; ?>" id="prev">
            <a class="page-link" href="<?php echo ($page > 1) ? '?page=' . ($page - 1) . $queryParams : '#'; ?>" tabindex="-1">Prev</a>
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
        <li class="page-item <?php echo ($page == $totalPages) ? 'disabled' : ''; ?>" id="next">
            <a class="page-link" href="<?php echo ($page < $totalPages) ? '?page=' . ($page + 1) . $queryParams : '#'; ?>">Next</a>
        </li>
    </ul>
</nav>
    </div>
</div>
                    <!-- Card footer END -->
                </div>
            </div>
        </div>
        <!-- Booking table END -->
	</div>
</section>
<!-- =======================
Content END -->

</main>
<!-- **************** MAIN CONTENT END **************** -->

<!-- =======================
Footer START -->
<?php include 'f.php'; ?>
<!-- =======================
Footer END -->

<!-- Back to top -->
<div class="back-top"></div>

<!-- Bootstrap JS -->
<script src="../assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js"></script>

<!-- Vendors -->
<script src="../assets/vendor/apexcharts/js/apexcharts.min.js"></script>
<script src="../assets/vendor/choices/js/choices.min.js"></script>

<!-- ThemeFunctions -->
<script src="../assets/js/functions.js"></script>

</body>

</html>