<?php
session_start();
include('../db.php');

// if (!isset($_SESSION['admin_id'])) {
//     header("Location: admin-sign-in");
//     exit();
// }

// if (isset($_SESSION['admin_id'])) {
//     $admin_id = $_SESSION['admin_id'];

//     $sql = "SELECT * FROM adminlog WHERE id = '$admin_id'";
//     $result = $conn->query($sql);

//     if ($result->num_rows > 0) {
//         $row = $result->fetch_assoc();
//         $uname = $row['username'];
//     }
// }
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

            <!-- Top bar END -->

            <!-- Page main content START -->
            <div class="page-content-wrapper p-xxl-4">
                <div class="row">
                    <div class="col-12 mb-4 mb-sm-5">
                        <div class="d-sm-flex justify-content-between align-items-center">
                            <h1 class="h3 mb-3 mb-sm-0">All Booking List</h1>
                        </div>
                    </div>
                </div>

                <div class="row g-4 align-items-center">
                    <div class="col-lg-6 ">
                        <!-- <ul class="nav nav-pills nav-pills-shadow nav-responsive" id="bookingTabs">
                            <li class="nav-item">
                                <a class="nav-link mb-0 active" data-bs-toggle="tab" href="#tab-1">All Bookings</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link mb-0" data-bs-toggle="tab" href="#tab-2">Upcoming</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link mb-0" data-bs-toggle="tab" href="#tab-3">Completed</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link mb-0" data-bs-toggle="tab" href="#tab-4">Reject</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link mb-0" data-bs-toggle="tab" href="#tab-5">Cancel</a>
                            </li>
                        </ul> -->
                    </div>

                    <div class="col-md-6 col-lg-3">
                        <form class="rounded position-relative" method="GET">
                            <?php $search = isset($_GET['search']) ? $_GET['search'] : ''; ?>
                            <input class="form-control bg-transparent" type="search" name="search" placeholder="search by name , route or location" aria-label="Search" id="searchInput" value="<?php echo htmlspecialchars($search); ?>">
                            <?php if (isset($_GET['sort'])): ?>
                                <input type="hidden" name="sort" value="<?php echo htmlspecialchars($_GET['sort']); ?>">
                            <?php endif; ?>
                            <button class="bg-transparent p-2 position-absolute top-50 end-0 translate-middle-y border-0 text-primary-hover text-reset" id="searchButton" type="submit">
                                <i class="fas fa-search fs-6"></i>
                            </button>
                        </form>
                    </div>

                    <div class="col-md-6 col-lg-3" style="float:right">
                        <form method="GET" id="sortForm">
                            <?php if (isset($_GET['search'])): ?>
                                <input type="hidden" name="search" value="<?php echo htmlspecialchars($_GET['search']); ?>">
                            <?php endif; ?>
                            <?php if (isset($_GET['page'])): ?>
                                <input type="hidden" name="page" value="1">
                            <?php endif; ?>
                            <?php $sort = isset($_GET['sort']) ? $_GET['sort'] : ''; ?>
                            <select id="tabSelector" name="sort" class="form-select js-choice" aria-label=".form-select-sm" onchange="document.getElementById('sortForm').submit();">
                                <option value="" <?php echo $sort == '' ? 'selected' : ''; ?>>Sort by Cabs</option>
                                <option value="az" <?php echo $sort == 'az' ? 'selected' : ''; ?>>Sort By A - Z</option>
                                <option value="za" <?php echo $sort == 'za' ? 'selected' : ''; ?>>Sort By Z - A</option>
                            </select>
                        </form>
                    </div>


                   <div class="card shadow mt-5 tab-content">
                <div class="card-body tab-pane fade show active" id="tab-1">

                   <div class="table-responsive">
                    <div style="min-width:1100px;">
                        <!-- Table head -->
                            <div class="bg-light rounded p-3">
                            <div class="row g-4 flex-nowrap">
                                    <div class="col text-start">
                                        <h6 class="mb-0">User</h6>
                                    </div>
                                    <div class="col">
                                        <h6 class="mb-0">Pickup Date</h6>
                                    </div>
                                    <div class="col">
                                        <h6 class="mb-0">Pickup Time</h6>
                                    </div>
                                    <div class="col">
                                        <h6 class="mb0">Location</h6>
                                    </div>
                                    <div class="col">
                                        <h6 class="mb-0">Route Type</h6>
                                    </div>
                                    <div class="col">
                                        <h6 class="mb-0">Payment Status</h6>
                                    </div>
                                    <div class="col">
                                        <h6 class="mb-0">Booking Status</h6>
                                    </div>
                                    <div class="col">
                                        <h6 class="mb-0">Action</h6>
                                    </div>
                                </div>
                            </div>

                            <?php
                            include "../db.php";
                            $recordsPerPage = 10;
                            $page = isset($_GET['page']) && is_numeric($_GET['page']) ? $_GET['page'] : 1;
                            $offset = ($page - 1) * $recordsPerPage;
                            
                            // $search = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';

                                $searchQuery = '';
                                    
                                    if (isset($_GET['search']) && isset($_SERVER['HTTP_REFERER'])) {
                                        $searchQuery = $_GET['search'];
                                    }

                            $sort = isset($_GET['sort']) ? $_GET['sort'] : '';
                            
                            $whereClause = "";
                            if ($search) {
                                $whereClause = " WHERE (billing_details.billing_name LIKE '%$search%' 
                                                OR billing_details.RouteType LIKE '%$search%' 
                                                OR billing_details.FromLocation LIKE '%$search%' 
                                                OR billing_details.ToLocation LIKE '%$search%')";
                            }

                            $orderByClause = "ORDER BY billing_details.created_at DESC";
                            if ($sort === 'az') {
                                $orderByClause = "ORDER BY billing_details.billing_name ASC";
                            } elseif ($sort === 'za') {
                                $orderByClause = "ORDER BY billing_details.billing_name DESC";
                            }

                            $sql = "SELECT * FROM billing_details
                JOIN register ON billing_details.user_register_id = register.userid
                $whereClause
                $orderByClause
                LIMIT $recordsPerPage OFFSET $offset";
                            $result = $conn->query($sql);

                            if ($result->num_rows > 0) {
                                while ($row = $result->fetch_assoc()) {
                                    $formattedDate = date("d M Y", strtotime($row["pickupdate"]));
                                    $fromLocationParts = explode(", ", $row["FromLocation"]);
                                    $toLocationParts = explode(", ", $row["ToLocation"]);
                                    $fromCity = $fromLocationParts[0];
                                    $toCity = $toLocationParts[0];
                                    $totalPrice = $row['TotalPrice'];
                                    $Bookingstatus = $row['Status'];
                                    $user_id = $row['user_register_id'];

                                    // Initialize badge class and booking status
                                    $badgeClas = '';
                                    $bSt = '';

                                    // Set values based on payment status
                                    if ($row['HalforFullPayment'] == 'Full Payment') {
                                        $badgeClas = 'badge-success';
                                    } elseif ($row['HalforFullPayment'] == 'Half Payment') {
                                        $badgeClas = 'badge-warning';
                                    }

                                    // Set values based on booking status
                                    $createdAt = strtotime($row['created_at']);
                                    $currentTime = time();
                                    $diffInHours = ($currentTime - $createdAt) / 3600;

                                    if ($Bookingstatus == 'Active' || $Bookingstatus == 'Started' || $Bookingstatus == 'Upcoming' || $Bookingstatus == 'Confirmed') {
                                        $bSt = 'Upcoming Ride';
                                        $badgeClas = 'bg-primary text-primary';
                                    } elseif ($Bookingstatus == 'Completed' || $Bookingstatus == 'Updated') {
                                        $bSt = 'Completed';
                                        $badgeClas = 'bg-success text-success';
                                    } elseif ($Bookingstatus == 'Agent Reject' || $Bookingstatus == 'Admin Reject' || $Bookingstatus == 'User Reject') {
                                        $bSt = 'Reject';
                                        $badgeClas = 'bg-warning text-danger';
                                    } elseif ($Bookingstatus == 'User Cancel' || $Bookingstatus == 'Agent Cancel' || $Bookingstatus == 'Cancel') {
                                        $bSt = 'Cancel';
                                        $badgeClas = 'bg-warning text-danger';
                                    } elseif ($Bookingstatus == 'Failed' || ($Bookingstatus == 'Pending' && $diffInHours > 1)) {
                                        $bSt = 'Failed';
                                        $badgeClas = 'bg-danger text-danger';
                                    } elseif ($Bookingstatus == 'Refund Paid') {
                                        $bSt = 'Refund Paid';
                                        $badgeClas = 'bg-info text-info';
                                    } else {
                                        $bSt = 'Pending';
                                        $badgeClas = 'bg-warning text-danger';
                                    }

                                    $totalPrice = floatval($row['TotalPrice']);
                                    $couponPrice = floatval($row['CouponPrice']);
                                    $paidPrice = floatval($row['HalforFullPayment']);

                                    $finalPrice = $totalPrice - $couponPrice;

                                    if ($paidPrice >= $finalPrice) {
                                        $frhp = "Full Payment";
                                        $badgeClass = "bg-success text-success";
                                    } else {
                                        $frhp = "Half Payment";
                                        $badgeClass = "bg-warning text-danger";
                                    }
                                    echo '<div class="row align-items-lg-center border-bottom g-4 px-2 py-4 namesort flex-nowrap">
                                <div class="col">
                                    <small class="d-block d-lg-none">Booked by:</small>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar avatar-xs flex-shrink-0">
                                            <img class="avatar-img rounded-circle" src="../assets/images/user/' . (!empty($row['image']) ? $row['image'] : 'Profile.png') . '" alt="avatar">
                                        </div>
                                        <div class="ms-2">
                                            <h6 class="mb-0 fw-light billingnames">' . $row['billing_name'] . '</h6>
                                        </div>
                                    </div>
                                </div>

                                <div class="col">
                                    <small class="d-block d-lg-none">Booking Date:</small>
                                    <h6 class="mb-0 fw-normal">' . $formattedDate . '</h6>
                                </div>

                                <div class="col">
                                    <small class="d-block d-lg-none">Pickup Time:</small>
                                    <h6 class="mb-0 fw-normal">' . $row['pickuptime'] . '</h6>
                                </div>

                                <div class="col">
                                    <small class="d-block d-lg-none">Trip Locations:</small>
                                    <h6 class="mb-0 fw-normal">' . $fromCity . '-' . $toCity . '</h6>
                                </div>

                                <div class="col">
                                    <small class="d-block d-lg-none">Route Type:</small>
                                    <h6 class="mb-0 fw-normal">' . $row['RouteType'] . '</h6>
                                </div>

                                <div class="col">
                                    <small class="d-block d-lg-none">Payment Status:</small>
                                    <div class="badge ' . $badgeClass . ' bg-opacity-10">' . $frhp . '</div>
                                </div>

                                <div class="col">
                                    <small class="d-block d-lg-none">Booking Status:</small>
                                    <div class="badge ' . $badgeClas . ' bg-opacity-10">' . $bSt . '</div>
                                </div>

                                <div class="col">
                                    <a href="cab-booking-details?CabBookingId=' . $user_id . '" class="btn btn-sm btn-light mb-0">View</a>
                                </div>

                            </div>';
                                }
                            } else {
                                echo 'No Data Found';
                            }

                            // Count total number of records
                            $totalRecordsSql = "SELECT COUNT(*) AS totalRecords FROM billing_details $whereClause";
                            $totalRecordsResult = $conn->query($totalRecordsSql);
                            $totalRecordsRow = $totalRecordsResult->fetch_assoc();
                            $totalRecords = $totalRecordsRow['totalRecords'];

                            // Calculate total number of pages
                            $totalPages = ceil($totalRecords / $recordsPerPage);
                            $conn->close();
                            ?>
                            </div>
                        </div>
                            <div class="d-sm-flex justify-content-sm-between align-items-sm-center mt-4" id="grid-tab">
                                <!-- Content -->
                                <p class="mb-sm-0 text-center text-sm-start">
                                    Showing <?php echo min(($recordsPerPage * ($page - 1)) + 1, $totalRecords); ?> to
                                    <?php echo min($recordsPerPage * $page, $totalRecords); ?> of <?php echo $totalRecords; ?> entries
                                </p>
                                <!-- Pagination -->
                                <nav class="mb-sm-0 d-flex justify-content-center" aria-label="navigation">
                                    <ul class="pagination pagination-sm pagination-primary-soft mb-0">
                                        <li class="page-item <?php echo ($page == 1) ? 'disabled' : ''; ?>">
                                            <a class="page-link" href="?page=<?php echo $page - 1; ?>&search=<?php echo urlencode($search); ?>&sort=<?php echo urlencode($sort); ?>&view=grid#grid-tab-pane" tabindex="-1">Prev</a>
                                        </li>
                                        <?php for ($i = 1; $i <= $totalPages; $i++) : ?>
                                            <li class="page-item <?php echo ($page == $i) ? 'active' : ''; ?>">
                                                <a class="page-link" href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>&sort=<?php echo urlencode($sort); ?>&view=grid#grid-tab-pane"><?php echo $i; ?></a>
                                            </li>
                                        <?php endfor; ?>
                                        <li class="page-item <?php echo ($page == $totalPages) ? 'disabled' : ''; ?>">
                                            <a class="page-link" href="?page=<?php echo $page + 1; ?>&search=<?php echo urlencode($search); ?>&sort=<?php echo urlencode($sort); ?>&view=grid#grid-tab-pane">Next</a>
                                        </li>
                                    </ul>
                                </nav>
                            </div>


                        </div>

                    </div>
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

    <script>
    if (window.history.replaceState) {
        const url = new URL(window.location.href);
        let isChanged = false;
        if (url.searchParams.has('sort')) {
            url.searchParams.delete('sort');
            isChanged = true;
        }
        if (url.searchParams.has('search')) {
            url.searchParams.delete('search');
            isChanged = true;
        }
        if (isChanged) {
            window.history.replaceState({}, document.title, url.pathname + url.search + url.hash);
        }
    }
    </script>
</body>

</html>