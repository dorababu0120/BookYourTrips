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
    <title>Agent Dashboard | BookYourTrips</title>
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
    <link rel="shortcut icon" href="../assets/images/image_bookyourtrips_logo.png">

    <!-- Google Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com/">
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
    <link rel="stylesheet"
          href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&amp;family=Poppins:wght@400;500;700&amp;display=swap">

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

    <!-- Logo Nav START -->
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
                    <h1 class="fs-4 mb-0"><i class="bi bi-house-door fa-fw me-1"></i>Dashboard</h1>
                </div>
            </div>
            <!-- Title END -->

            <!-- Counter START -->
            <div class="row g-4">
                <!-- Counter item -->
                <div class="col-sm-6 col-xl-3">
                    <div class="card card-body border">
                        <div class="d-flex align-items-center">
                            <!-- Icon -->
                            <div class="icon-xl bg-success rounded-3 text-white">
                                <i class="bi bi-journals"></i>
                            </div>
                            <!-- Content -->
                            <div class="ms-3">
                                <?php
                                include('../db.php');
                                $sql = "SELECT COUNT(*) AS count FROM hotelnew WHERE agentid = $id"; // SQL query to count records
                                $result = mysqli_query($conn, $sql);
                                $row = mysqli_fetch_assoc($result);
                                $count = $row['count'];
                                ?>
                                <h4><?php echo $count ?></h4>
                                <span>Total Listings</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Counter item -->
  <?php
include('../db.php');

// SESSION AGENT ID (replace $id with your session variable if needed)
$agentid = isset($id) ? intval($id) : 0;

// Fetch total earnings for the agent
$sql = "SELECT SUM(price) AS total_earning FROM bookings WHERE agentid = $agentid AND status='booked'";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);
$total_earning = $row['total_earning'] ?? 0;

// Function to format amounts like 11.4K
function formatAmount($amount) {
    if ($amount >= 1000) return number_format($amount / 1000, 1) . 'K';
    return number_format($amount);
}

$total_earning_formatted = formatAmount($total_earning);
?>

<div class="col-sm-6 col-xl-3">
    <div class="card card-body border hover-card">
        <div class="d-flex align-items-center">
            <!-- Icon -->
            <div class="icon-xl bg-info rounded-3 text-white me-3">
                <i class="bi bi-graph-up-arrow"></i>
            </div>
            <!-- Content -->
            <div class="ms-3">
                <h4>₹<?php echo $total_earning_formatted; ?></h4>
                <span>Total Earnings</span>
            </div>
        </div>
    </div>
</div>

<style>
/* Hover effect for cards */
.hover-card {
    transition: transform 0.3s, box-shadow 0.3s;
    cursor: pointer;
}

.hover-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.15);
}

/* Icon size and alignment */
.icon-xl {
    width: 50px;
    height: 50px;
    display: flex;
    justify-content: center;
    align-items: center;
    font-size: 24px;
}
</style>

                <!-- Counter item -->
                <?php
                include('../db.php');
                $sql = "SELECT COUNT(DISTINCT userid) AS total_visitors FROM bookings WHERE agentid = $id"; // Counting distinct userid values
                $result = mysqli_query($conn, $sql);
                $row = mysqli_fetch_assoc($result);
                $total_visitors = $row['total_visitors'];
                ?>
                <div class="col-sm-6 col-xl-3">
                    <div class="card card-body border">
                        <div class="d-flex align-items-center">
                            <!-- Icon -->
                            <div class="icon-xl bg-warning rounded-3 text-white">
                                <i class="bi bi-bar-chart-line-fill"></i>
                            </div>
                            <!-- Content -->
                            <div class="ms-3">
                                <h4><?php echo $total_visitors ?></h4>
                                <span>Visitors</span>
                            </div>
                        </div>
                    </div>
                </div>


                <!-- Counter item -->
                <?php
                include('../db.php');
                $sql = "SELECT COUNT(*) AS review_id FROM review_table WHERE agentid = $id"; // SQL query to count records
                $result = mysqli_query($conn, $sql);
                $row = mysqli_fetch_assoc($result);
                $reviewCount = $row['review_id'];
                ?>
                <div class="col-sm-6 col-xl-3">
                    <div class="card card-body border">
                        <div class="d-flex align-items-center">
                            <!-- Icon -->
                            <div class="icon-xl bg-primary rounded-3 text-white">
                                <i class="bi bi-star"></i>
                            </div>
                            <!-- Content -->
                            <div class="ms-3">
                                <h4><?php echo $reviewCount; ?></h4> <!-- Display the count of reviews dynamically -->
                                <span>Total Reviews</span>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
            <!-- Counter END -->

            <!-- Booking table START -->
            <div class="row">
                <div class="col-12">
                    <div class="card border rounded-3">
                        <!-- Card header START -->
                        <div class="card-header border-bottom">
                            <div class="d-sm-flex justify-content-between align-items-center">
                                <h5 class="mb-2 mb-sm-0">Upcoming Bookings</h5>
                                <!-- <a href="#" class="btn btn-sm btn-primary mb-0">View All</a> -->
                            </div>
                        </div>
                        <!-- Card header END -->

                        <!-- Card body START -->
                        <div class="card-body">
                            <!-- Hotel room list START -->
                            <div class="table-responsive border-0">
                                <table class="table align-middle p-4 mb-0 table-hover table-shrink">
                                    <!-- Table head -->
                                    <thead class="table-light">
                                    <tr>
                                        <th scope="col" class="border-0 rounded-start">#</th>
                                        <th scope="col" class="border-0">Name</th>
                                        <th scope="col" class="border-0">Type</th>
                                        <th scope="col" class="border-0">Date</th>
                                        <th scope="col" class="border-0">Status</th>
                                        <th scope="col" class="border-0 rounded-end">Action</th>
                                    </tr>
                                    </thead>
                                    <?php
                                    include('../db.php');

                                    // Get today's date
                                    $todayDate = date('Y-m-d');

                                    // Pagination variables
                                    $itemsPerPage = 9;
                                    $currentPage = isset($_GET['page']) ? (int)$_GET['page'] : 1;
                                    $offset = ($currentPage - 1) * $itemsPerPage;

                                    // Get total number of bookings
                                    $totalResult = mysqli_query($conn, "SELECT COUNT(*) as total FROM bookings WHERE agentid = $id AND checkindate >= '$todayDate'");
                                    $totalRow = mysqli_fetch_assoc($totalResult);
                                    $totalBookings = $totalRow['total'];
                                    $totalPages = ceil($totalBookings / $itemsPerPage);

                                    // Retrieve bookings with pagination
                                    $sql = "SELECT * FROM bookings WHERE agentid = $id AND checkindate >= '$todayDate' LIMIT $offset, $itemsPerPage";
                                    $result = mysqli_query($conn, $sql);

                                    // Check if there are any bookings
                                    if (mysqli_num_rows($result) > 0) {
                                        // Initialize counter variable
                                        $counter = $offset + 1;
                                        // Loop through each booking
                                        while ($row = mysqli_fetch_assoc($result)) {
                                            $roomName = $row['roomname'];
                                            $roomType = $row['roomPopularType']; // Assuming this is correct
                                            $checkinDate = $row['checkindate'];
                                            $checkoutDate = $row['checkoutdate'];
                                            $status = $row['status'];

                                            // Format counter with leading zero if less than 10
                                            $formattedCounter = sprintf('%02d', $counter);

                                            // Format check-in and check-out dates
                                            $formattedCheckinDate = date('M j', strtotime($checkinDate));
                                            $formattedCheckoutDate = date('M j', strtotime($checkoutDate));

                                            // Check if the months are the same
                                            if (date('M', strtotime($checkinDate)) === date('M', strtotime($checkoutDate))) {
                                                $formattedCheckoutDate = date('j', strtotime($checkoutDate)); // Only show day if months are the same
                                            }

                                            $dateRange = $formattedCheckinDate . ' - ' . $formattedCheckoutDate;

                                            // Determine badge class based on status
                                            $badgeClass = 'text-bg-warning'; // Default class
                                            if ($status == 'Cancel' || $status == 'Rejected') {
                                                $badgeClass = 'text-bg-danger';
                                            } elseif ($status == 'Booked') {
                                                $badgeClass = 'text-bg-success';
                                            }

                                            // Output each booking as a table row with formatted counter
                                            ?>
                                            <!-- Table item -->
                                            <tr>
                                                <td><h6 class="mb-0"><?php echo $formattedCounter; ?></h6></td>
                                                <td><h6 class="mb-0"><a href="#"><?php echo $roomName ?></a></h6></td>
                                                <td><?php echo $roomType; ?></td>
                                                <td><?php echo $dateRange; ?></td>
                                                <td>
                                                    <div class="badge <?php echo $badgeClass; ?>"><?php echo $status ?></div>
                                                </td>
                                                <td>
                                                    <a href="agent-booking-detail?bookingid=<?php echo $row["bookingid"]; ?>" class="btn btn-sm btn-light mb-0">View</a>
                                                </td>
                                            </tr>
                                            <!-- Table item -->
                                            <?php
                                            // Increment counter
                                            $counter++;
                                        }
                                    } else {
                                        // No bookings found
                                        echo "<tr><td colspan='6'>No bookings found.</td></tr>";
                                    }
                                    ?>
                                </table>
                            </div>
                            <!-- Hotel room list END -->
                        </div>
                        <!-- Card body END -->

                        <!-- Card footer START -->
                        <div class="card-footer pt-0">
                            <!-- Pagination and content -->
                            <div class="d-sm-flex justify-content-sm-between align-items-sm-center">
                                <!-- Content -->
                                <p class="mb-sm-0 text-center text-sm-start">
                                    Showing <?php echo ($offset + 1) . " to " . min($offset + $itemsPerPage, $totalBookings) . " of $totalBookings entries"; ?>
                                </p>
                                <!-- Pagination -->
                            <!-- Pagination -->
<?php if ($totalBookings > $itemsPerPage): // Show pagination only if needed ?>
<nav class="mb-sm-0 d-flex justify-content-center" aria-label="navigation">
    <ul class="pagination pagination-sm pagination-primary-soft mb-0">
        <!-- Prev button -->
        <li class="page-item <?php if ($currentPage == 1) echo 'disabled'; ?>">
            <a class="page-link" href="?page=<?php echo max(1, $currentPage - 1); ?>" tabindex="-1">Prev</a>
        </li>

        <!-- Page numbers -->
        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
            <li class="page-item <?php if ($i == $currentPage) echo 'active'; ?>">
                <a class="page-link" href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
            </li>
        <?php endfor; ?>

        <!-- Next button -->
        <li class="page-item <?php if ($currentPage == $totalPages) echo 'disabled'; ?>">
            <a class="page-link" href="?page=<?php echo min($totalPages, $currentPage + 1); ?>">Next</a>
        </li>
    </ul>
</nav>
<?php endif; ?>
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
<?php include "f.php" ?>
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