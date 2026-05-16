<?php

session_start();

?>
<!DOCTYPE html>
<html lang="en">


<head>
<meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Agent Cancillation | BookYourTrips</title>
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
                    <h1 class="fs-4 mb-0"><i class="bi bi-house-door fa-fw me-1"></i>New Bookings</h1>
                </div>
            </div>
            <!-- Title END -->




            <!-- Booking table START -->
            <div class="row">
                <div class="col-12">
                    <div class="card border rounded-3">
                        <!-- Card header START -->
                        <!-- <div class="card-header border-bottom">
                            <div class="d-sm-flex justify-content-between align-items-center">
                                <h5 class="mb-2 mb-sm-0">Upcoming Bookings</h5>
                                <a href="#" class="btn btn-sm btn-primary mb-0">View All</a>
                            </div>
                        </div> -->
                        <!-- Card header END -->

                        <!-- Card body START -->
                        <?php
                        include('../db.php');

                        // Constants for pagination
                        $limit = 6; // Number of entries per page
                        $page = isset($_GET['page']) ? $_GET['page'] : 1; // Current page number

                        // Calculate offset for the SQL query
                        $offset = ($page - 1) * $limit;

                        // Assume $agentid is available from session or request
                        $agentid = $_SESSION['agentid']; // Or you can get it from a request parameter like $_GET['agentid']

                        // Query to fetch recent pending bookings with pagination and agentid filter
                        $sql = "SELECT bookingid, hotelname, checkindate, checkoutdate, hotelimg, status, cancellation_reason, refundStatus, cancellationstatus
        FROM bookings 
        WHERE status = 'cancel' AND agentid = ?
        ORDER BY bookeddate DESC
        LIMIT ? OFFSET ?";
                        $stmt = $conn->prepare($sql);
                        $stmt->bind_param("iii", $agentid, $limit, $offset);
                        $stmt->execute();
                        $result = $stmt->get_result();

                        // Query to count total pending bookings for the hotel-agent
                        $count_sql = "SELECT COUNT(*) AS total_cancel FROM bookings WHERE status = 'cancel' AND agentid = ?";
                        $count_stmt = $conn->prepare($count_sql);
                        $count_stmt->bind_param("i", $agentid);
                        $count_stmt->execute();
                        $count_result = $count_stmt->get_result();
                        $count_row = $count_result->fetch_assoc();
                        $total_cancel = $count_row['total_cancel'];

                        // Calculate total pages
                        $total_pages = ceil($total_cancel / $limit);

                        // Determine previous and next page numbers
                        $prev_page = ($page > 1) ? ($page - 1) : 1;
                        $next_page = ($page < $total_pages) ? ($page + 1) : $total_pages;
                        ?>

                        <div class="card-body">
                            <div class="table-responsive border-0">
                                <table class="table align-middle p-4 mb-0 table-hover table-shrink">
                                    <thead class="table-light">
                                    <tr>
                                        <th scope="col" class="border-0 rounded-start">B.No</th>
                                        <th scope="col" class="border-0">Hotel image</th>
                                        <th scope="col" class="border-0">Hotel Name</th>
                                        <th scope="col" class="border-0">Check-in Date</th>
                                        <th scope="col" class="border-0">Check-out Date</th>
                                        <th scope="col" class="border-0">Status</th>
                                        <th scope="col" class="border-0 rounded-end">Action</th>
                                    </tr>
                                    </thead>
                                    <tbody class="border-top-0">
                                    <?php
                                    if ($result->num_rows > 0) {
                                        while ($row = $result->fetch_assoc()) {
                                            // Escape HTML special characters for security
                                            $hotelName = htmlspecialchars($row["hotelname"]);
                                            // Truncate hotel name if too long
                                            $truncatedHotelName = strlen($hotelName) > 20 ? substr($hotelName, 0, 20) . '...' : $hotelName;
                                            echo '<tr>
                        <td><h6 class="mb-0">BS' . $row["bookingid"] . '</h6></td>
                        <td><img src="../assets/images/Hotelimages/' . htmlspecialchars($row["hotelimg"]) . '" alt="Hotel Image" style="max-width: 100px; max-height: 100px;"></td>
                        <td><h6 class="mb-0" style="max-width: 200px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">' . $truncatedHotelName . '</h6></td>
                        <td>' . htmlspecialchars($row["checkindate"]) . '</td>
                        <td>' . htmlspecialchars($row["checkoutdate"]) . '</td>
                       
                        
                       
                        <td>
                            <button class="btn btn-success btn-sm" onclick="updateStatus(' . $row["bookingid"] . ')">Approve</button>
                        </td>
                        <td>
                            <a href="room-discription?bookingid=' . $row['bookingid'] . '" class="btn btn-sm btn-primary-soft">View</a>
                        </td>
                    </tr>';
                                        }
                                    } else {
                                        echo '<tr><td colspan="9" class="text-center">No pending bookings found.</td></tr>';
                                    }
                                    ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- JavaScript to handle status update -->
                        <!-- JavaScript to handle status update -->
          <!-- Toast container -->
<div id="toastBox" style="position: fixed; top: 20px; right: 20px; z-index: 9999;"></div>

<script>
function showToast(message, type) {
    const toastBox = document.getElementById("toastBox");

    const toast = document.createElement("div");
    toast.className = "alert alert-" + type + " alert-dismissible fade show";
    toast.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;

    toastBox.appendChild(toast);

    // Automatically remove toast after 3 seconds
    setTimeout(() => toast.remove(), 3000);
}

function updateStatus(bookingId) {
    const currentDate = new Date().toISOString().slice(0, 19).replace('T', ' '); // YYYY-MM-DD HH:MM:SS

    fetch('update_refund_status', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
            bookingid: bookingId,
            status: 'cancelled',
            refundStatus: 'Refunded',
            cancellationstatus: '0',
            cancellationdate: currentDate
        }),
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast('Status updated successfully', 'success');

            // Delay reload so user can see the toast
            setTimeout(() => location.reload(), 1500);

        } else {
            showToast('Error updating status: ' + (data.error || ''), 'danger');
        }
    })
    .catch((error) => {
        console.error('Error:', error);
        showToast('Something went wrong', 'danger');
    });
}
</script>

                        <!-- Card footer START -->
                        <div class="card-footer pt-0">
                            <!-- Pagination and content -->
                            <div class="d-sm-flex justify-content-sm-between align-items-sm-center">
                                <!-- Content -->
                                <p class="mb-sm-0 text-center text-sm-start">
                                    Showing <?php echo (($page - 1) * $limit) + 1; ?> to <?php echo min($page * $limit, $total_cancel); ?> of <?php echo $total_cancel; ?> entries
                                </p>
                                <!-- Pagination -->
                               <nav class="mb-sm-0 d-flex justify-content-center" aria-label="navigation">
    <ul class="pagination pagination-sm pagination-primary-soft mb-0">
        <?php
        $visiblePages = 2; // Number of pages to show around current page

        // Previous button
        ?>
        <li class="page-item <?php echo ($page <= 1) ? 'disabled' : ''; ?>">
            <a class="page-link" href="<?php echo ($page > 1) ? '?page=' . ($page - 1) : '#'; ?>" tabindex="-1">Prev</a>
        </li>

        <?php
        // Show first page
        if ($page > $visiblePages + 1) {
            echo '<li class="page-item"><a class="page-link" href="?page=1">1</a></li>';
            if ($page > $visiblePages + 2) {
                echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
            }
        }

        // Pages around current page
        $start = max(1, $page - $visiblePages);
        $end = min($total_pages, $page + $visiblePages);

        for ($i = $start; $i <= $end; $i++) {
            $active = ($i == $page) ? 'active' : '';
            echo '<li class="page-item ' . $active . '"><a class="page-link" href="?page=' . $i . '">' . $i . '</a></li>';
        }

        // Show last page
        if ($page < $total_pages - $visiblePages) {
            if ($page < $total_pages - $visiblePages - 1) {
                echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
            }
            echo '<li class="page-item"><a class="page-link" href="?page=' . $total_pages . '">' . $total_pages . '</a></li>';
        }
        ?>

        <!-- Next button -->
        <li class="page-item <?php echo ($page >= $total_pages) ? 'disabled' : ''; ?>">
            <a class="page-link" href="<?php echo ($page < $total_pages) ? '?page=' . ($page + 1) : '#'; ?>">Next</a>
        </li>
    </ul>
</nav>
                            </div>
                        </div>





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