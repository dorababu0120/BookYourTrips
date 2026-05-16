<?php

session_start();

?>
<!DOCTYPE html>
<html lang="en">


<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Admin Guest-list | BookYourTrips</title>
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

// Set the number of records per page
$recordsPerPage = 10;

// Get the current page from the URL, or default to page 1 if not set
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? $_GET['page'] : 1;
$offset = ($page - 1) * $recordsPerPage;

// Initialize $searchQuery to an empty string if it's not set
$searchQuery = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';
$sort = isset($_GET['sort']) ? $_GET['sort'] : '';

$whereClause = "WHERE (username LIKE '%$searchQuery%' 
        OR hotelname LIKE '%$searchQuery%' 
        OR roomname LIKE '%$searchQuery%')";

$orderByClause = "ORDER BY bookeddate DESC";
if ($sort === 'az') {
    $orderByClause = "ORDER BY username ASC";
} elseif ($sort === 'za') {
    $orderByClause = "ORDER BY username DESC";
}

// Modify the SQL query to filter bookings based on the search query
$sql = "SELECT * FROM bookings 
        $whereClause 
        $orderByClause LIMIT $recordsPerPage OFFSET $offset";

$result = $conn->query($sql);

// Pagination logic: count total records for pagination
$totalRecordsSql = "SELECT COUNT(*) AS totalRecords FROM bookings $whereClause";
$totalRecordsResult = $conn->query($totalRecordsSql);
$totalRecordsRow = $totalRecordsResult->fetch_assoc();
$totalRecords = $totalRecordsRow['totalRecords'];
$totalPages = ceil($totalRecords / $recordsPerPage);

?>

<div class="page-content-wrapper p-xxl-4">
    <div class="row">
        <div class="col-12 mb-4 mb-sm-5">
            <div class="d-sm-flex justify-content-between align-items-center">
                <h1 class="h3 mb-3 mb-sm-0">All Booking List</h1>
            </div>
        </div>
    </div>

    <div class="row g-4 align-items-center">
        <!-- Search Input -->
       <div class="col-md-6 col-lg-3">
                        <form class="rounded position-relative" method="GET">
                            <?php $search = isset($_GET['search']) ? $_GET['search'] : ''; ?>
                            <input class="form-control bg-transparent" type="search" name="search" placeholder="search by name , hotel and room name" aria-label="Search" id="searchInput" value="<?php echo htmlspecialchars($search); ?>">
                            <button class="bg-transparent p-2 position-absolute top-50 end-0 translate-middle-y border-0 text-primary-hover text-reset" id="searchButton" type="submit">
                                <i class="fas fa-search fs-6"></i>
                            </button>
                        </form>
                    </div>

        <!-- Sort Dropdown -->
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
                    <option value="" <?php echo $sort == '' ? 'selected' : ''; ?>>Sort by Name</option>
                    <option value="az" <?php echo $sort == 'az' ? 'selected' : ''; ?>>Sort A - Z</option>
                    <option value="za" <?php echo $sort == 'za' ? 'selected' : ''; ?>>Sort Z - A</option>
                </select>
            </form>
        </div>


        <div class="card shadow mt-5 tab-content">
            <div class="card-body tab-pane fade show active" id="tab-1">
                <div class="table-responsive">
                    <div style="min-width:1100px;">
                        <!-- Table Head -->
                        <div class="bg-light rounded p-3">
                            <div class="row g-4 flex-nowrap">
                                <div class="col text-start"><h6 class="mb-0">User</h6></div>
                                <div class="col"><h6 class="mb-0">Check-in</h6></div>
                                <div class="col"><h6 class="mb-0">Check-out</h6></div>
                                <div class="col"><h6 class="mb-0">Hotel</h6></div>
                                <div class="col"><h6 class="mb-0">Room</h6></div>
                                <div class="col"><h6 class="mb-0">Price</h6></div>
                                <div class="col"><h6 class="mb-0">Booking Status</h6></div>
                                <div class="col"><h6 class="mb-0">Action</h6></div>
                            </div>
                        </div>

                        <?php
                        // Check if there are any bookings
                        if ($result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                $checkin = date("d M Y", strtotime($row['checkindate']));
                                $checkout = date("d M Y", strtotime($row['checkoutdate']));
                                $price = number_format($row['price'], 2);

                                // Booking Status Badge
                                $status = $row['status'];
                                $badgeBooking = "bg-secondary text-white"; // default gray
                                if ($status == 'Booked') $badgeBooking = "bg-success text-white";
                                elseif ($status == 'Pending') $badgeBooking = "bg-warning text-dark";
                                elseif ($status == 'Reject' || $status == 'Cancelled') $badgeBooking = "bg-danger text-white";

                                echo '<div class="row align-items-lg-center border-bottom g-4 px-2 py-4 namesort flex-nowrap">
                                    <div class="col">
                                        <h6 class="mb-0 fw-light billingnames">' . htmlspecialchars($row['username']) . '</h6>
                                    </div>
                                    <div class="col"><h6 class="mb-0 fw-normal">' . $checkin . '</h6></div>
                                    <div class="col"><h6 class="mb-0 fw-normal">' . $checkout . '</h6></div>
                                    <div class="col"><h6 class="mb-0 fw-normal">' . htmlspecialchars($row['hotelname']) . '</h6></div>
                                    <div class="col"><h6 class="mb-0 fw-normal">' . htmlspecialchars($row['roomname']) . '</h6></div>
                                    <div class="col"><h6 class="mb-0 fw-normal">₹' . $price . '</h6></div>
                                    <div class="col">
                                        <div class="badge ' . $badgeBooking . ' ">' . $status . '</div>
                                    </div>
                                    <div class="col">
                                        <a href="view-hotel-detail.php?bookingid=' . $row['bookingid'] . '" class="btn btn-sm btn-light mb-0">View</a>
                                    </div>
                                </div>';
                            }
                        } else {
                            echo '<div class="p-4">No Bookings Found</div>';
                        }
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
            <!-- Previous -->
            <li class="page-item <?php echo ($page == 1) ? 'disabled' : ''; ?>">
                <a class="page-link" href="?page=<?php echo $page - 1; ?>&search=<?php echo urlencode($searchQuery); ?>&sort=<?php echo urlencode($sort); ?>&view=grid#grid-tab-pane" tabindex="-1">Prev</a>
            </li>

            <!-- Pagination Numbers -->
            <?php
            $maxVisiblePages = 3; // Number of page links to show at once
            $startPage = max(1, $page - 1); // start 1 before current
            $endPage = min($totalPages, $startPage + $maxVisiblePages - 1); // show max 3 pages

            // Adjust startPage if we're near the end
            $startPage = max(1, $endPage - $maxVisiblePages + 1);

            for ($i = $startPage; $i <= $endPage; $i++): ?>
                <li class="page-item <?php echo ($page == $i) ? 'active' : ''; ?>">
                    <a class="page-link" href="?page=<?php echo $i; ?>&search=<?php echo urlencode($searchQuery); ?>&sort=<?php echo urlencode($sort); ?>&view=grid#grid-tab-pane"><?php echo $i; ?></a>
                </li>
            <?php endfor; ?>

            <!-- Next -->
            <li class="page-item <?php echo ($page == $totalPages) ? 'disabled' : ''; ?>">
                <a class="page-link" href="?page=<?php echo $page + 1; ?>&search=<?php echo urlencode($searchQuery); ?>&sort=<?php echo urlencode($sort); ?>&view=grid#grid-tab-pane">Next</a>
            </li>
        </ul>
    </nav>
</div>
            </div>
        </div>
    </div>

    <!-- <script>
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('searchInput');
            const searchButton = document.getElementById('searchButton');
            const bookingRows = document.querySelectorAll('.namesort'); // Each booking row

            searchInput.addEventListener('input', function() {
                const searchText = this.value.toLowerCase();
                searchButton.style.display = searchText ? 'none' : 'block';

                bookingRows.forEach(function(row) {
                    const columns = row.querySelectorAll('.col h6');
                    let rowText = '';
                    columns.forEach(col => {
                        rowText += col.textContent.toLowerCase() + ' ';
                    });

                    row.style.display = rowText.includes(searchText) ? 'flex' : 'none';
                });
            });
        });
    </script> -->
</div>
</div>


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