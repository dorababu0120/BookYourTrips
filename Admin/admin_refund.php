<?php
session_start();
include('../db.php');

// if (!isset($_SESSION['admin_id'])) {
//     header("Location: admin-sign-in");
//     exit();
// }

// if (isset($_SESSION['admin_id'])) {
//     $admin_id = $_SESSION['admin_id'];

//     $sql = "SELECT * FROM Adminlog WHERE id = '$admin_id'";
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

    <style>
        .text-break-all {
            word-break: break-all !important;
            overflow-wrap: anywhere !important;
        }
    </style>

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
                        <div class="d-sm-flex justify-content-between align-items-center">
                            <h1 class="h3 mb-3 mb-sm-0">User Refunds List</h1>
                            <!-- <div class="d-grid"><a href="#" class="btn btn-primary mb-0"><i class="bi bi-filetype-pdf me-2"></i>Generate Report</a> </div> -->
                        </div>
                    </div>
                </div>

                <!-- Filters START -->
                <div class="row g-4 align-items-center">
                    <!-- Tabs -->
                    <!-- <div class="col-lg-6">
                        <ul class="nav nav-pills-shadow nav-responsive">
                            <li class="nav-item">
                                <a class="nav-link mb-0 active" data-bs-toggle="tab" href="#tab-1">All Guests</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link mb-0" data-bs-toggle="tab" href="#tab-2">Booked</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link mb-0" data-bs-toggle="tab" href="#tab-3">Canceled</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link mb-0" data-bs-toggle="tab" href="#tab-4">Pending</a>
                            </li>
                        </ul>
                    </div> -->

                    <!-- Search -->
                    <div class="col-md-12 col-lg-3">
                        <form class="rounded position-relative" method="GET">
                            <?php $search = isset($_GET['search']) ? $_GET['search'] : ''; ?>
                            <input class="form-control bg-transparent" type="search" name="search" placeholder="search by name" aria-label="Search" id="searchInput" value="<?php echo htmlspecialchars($search); ?>">
                            <button class="bg-transparent p-2 position-absolute top-50 end-0 translate-middle-y border-0 text-primary-hover text-reset" id="searchButton" type="submit">
                                <i class="fas fa-search fs-6"></i>
                            </button>
                        </form>
                    </div>


                    <!-- Select -->
                    <!-- <div class="col-md-6 col-lg-3">
                        <form>
                            <select class="form-select js-choice" aria-label=".form-select-sm">
                                <option value="">Sort by hotels</option>
                                <option>Pride moon Village Resort & Spa</option>
                                <option>Courtyard by Marriott New York</option>
                                <option>Park Plaza Lodge Hotel</option>
                                <option>Royal Beach Resort</option>
                            </select>
                        </form>
                    </div> -->
                </div>
                <!-- Filters END -->

                <!-- Guest list START -->
                <div class="card shadow mt-5">
                    <!-- Card body START -->
                    <div class="card-body">
                        <!-- Table head -->
                        <div class="bg-light rounded p-3 d-none d-lg-block">
                            <div class="row row-cols-7 g-4">
                                <div class="col text-center">
                                    <h6 class="mb-0">Booking Id</h6>
                                </div>
                                <div class="col text-center">
                                    <h6 class="mb-0">User Name</h6>
                                </div>
                                <div class="col text-center">
                                    <h6 class="mb-0">Email</h6>
                                </div>
                                <div class="col text-center">
                                    <h6 class="mb-0">Description</h6>
                                </div>
                                <div class="col text-center">
                                    <h6 class="mb-0">cancellation Reason</h6>
                                </div>
                                <div class="col text-center">
                                    <h6 class="mb-0">Refund Amount</h6>
                                </div>
                                <div class="col text-center">
                                    <h6 class="mb-0">Check Details</h6>
                                </div>
                                <!--                                <div class="col">
                                    <h6 class="mb-0">Status</h6>
                                </div>-->
                            </div>
                        </div>
                        <!-- ==================================Fetching PHP Start  ========================================= -->

                        <?php
                        include('../db.php');

                        // Define the number of records per page
                        $recordsPerPage = 10;

                        // Retrieve the current page number from the URL or set it to 1 if not present
                        $page = isset($_GET['page']) && is_numeric($_GET['page']) ? $_GET['page'] : 1;

                        // Calculate the offset for the SQL query
                        $offset = ($page - 1) * $recordsPerPage;

                        $search = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';
                        $whereClause = "";
                        $searchClause = "";
                        if ($search) {
                            $searchClause = " AND (cancel.username LIKE '%$search%' 
                                            OR cancel.email LIKE '%$search%' 
                                            OR billing_details.billing_name LIKE '%$search%'
                                            OR cancel.bookingid LIKE '%$search%' 
                                            OR cancel.description LIKE '%$search%' 
                                            OR cancel.cancellation_reason LIKE '%$search%' 
                                            OR billing_details.FromLocation LIKE '%$search%' 
                                            OR billing_details.ToLocation LIKE '%$search%' 
                                            OR billing_details.RouteType LIKE '%$search%')";
                        }

                        $sql = "SELECT cancel.*, billing_details.RefundAmount, billing_details.Status, billing_details.created_at, billing_details.id as billing_id, billing_details.billing_name, register.email as reg_email
        FROM billing_details
        LEFT JOIN cancel ON billing_details.id = cancel.bookingid
        JOIN register ON billing_details.user_register_id = register.userid
        WHERE (billing_details.Status IN ('Failed', 'Refund Paid') 
           OR (billing_details.Status = 'Pending' AND billing_details.created_at < DATE_SUB(NOW(), INTERVAL 1 HOUR))
           OR cancel.bookingid IS NOT NULL)
        $searchClause
        ORDER BY billing_details.created_at DESC
        LIMIT $offset, $recordsPerPage";
                        $result = $conn->query($sql);

                        if ($result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                $bookingid = !empty($row['bookingid']) ? $row['bookingid'] : $row['billing_id'];

                                $username = !empty($row['username']) ? $row['username'] : $row['billing_name'];
                                $email = !empty($row['email']) ? $row['email'] : $row['reg_email'];
                                //$cancelled = $row['cancelld'];
                                $createdAt = strtotime($row['created_at']);
                                $currentTime = time();
                                $diffInHours = ($currentTime - $createdAt) / 3600;

                                if ($row['Status'] == 'Failed' || ($row['Status'] == 'Pending' && $diffInHours > 1)) {
                                    $description = "Agent not accepted more than one hour";
                                } else {
                                    $description = $row['description'];
                                }
                                $cancelationreason = $row['cancellation_reason'];
                                echo '
        <!-- Table data -->
        <div class="row row-cols-xl-7 align-items-lg-center border-bottom g-4 px-2 py-4 text-center" id="alingments">
            <!-- Data item -->
            <div class="col">
                 <h6 class="mb-0 fw-normal">' . $row['bookingid'] . ' </h6>
            </div>
            <div class="col">
                <small class="d-block d-lg-none">User Name:</small>
                <h6 class="mb-0 fw-normal cabcompany">' . $row['username'] . '</h6>
            </div>
           
            <div class="col">
                <small class="d-block d-lg-none">Email:</small>
                <h6 class="mb-0 fw-normal text-break-all">' . $row['email'] . '</h6>
            </div>
            <div class="col">
                <small class="d-block d-lg-none">Description:</small>
                <h6 class="mb-0 fw-normal text-break-all">' . $description . '</h6>
            </div>
            <div class="col">
                <small class="d-block d-lg-none">Cancellation Reason:</small>
                <h6 class="mb-0 fw-normal text-break-all">' . $row['cancellation_reason'] . '</h6>
            </div>
            <div class="col">
                <small class="d-block d-lg-none">Refund Amount:</small>
                <h6 class="mb-0 fw-normal text-success">₹' . $row['RefundAmount'] . '</h6>
            </div>
            <div class="col">
                <a href="refund-details?refundId=' . $row['bookingid'] . '" class="btn btn-sm btn-light mb-0">View</a>
            </div>
           
        </div>';
                            }
                        } else {
                            echo "No data found";
                        }

                                // Count total number of records
                        $totalRecordsSql = "SELECT COUNT(*) AS totalRecords 
                                            FROM billing_details 
                                            LEFT JOIN cancel ON billing_details.id = cancel.bookingid
                                            JOIN register ON billing_details.user_register_id = register.userid
                                            WHERE (billing_details.Status IN ('Failed', 'Refund Paid') 
                                               OR (billing_details.Status = 'Pending' AND billing_details.created_at < DATE_SUB(NOW(), INTERVAL 1 HOUR))
                                               OR cancel.bookingid IS NOT NULL)
                                            $searchClause";
                        $totalRecordsResult = $conn->query($totalRecordsSql);
                        $totalRecordsRow = $totalRecordsResult->fetch_assoc();
                        $totalRecords = $totalRecordsRow['totalRecords'];

                        // Calculate total number of pages
                        $totalPages = ceil($totalRecords / $recordsPerPage);

                        $conn->close();
                        ?>

                        <!-- ==================================Fetching PHP End  ========================================= -->



                    </div>
                    <!-- Card body END -->

                    <!-- Card footer START -->
                    <div class="card-footer pt-0">
                        <!-- Pagination and content -->
                        <div class="d-sm-flex justify-content-sm-between align-items-sm-center">
                            <!-- Content -->
                             <p class="mb-sm-0 text-center text-sm-start">
                                 Showing <?php echo $totalRecords > 0 ? ($offset + 1) : 0; ?> to <?php echo min(($offset + ($result ? $result->num_rows : 0)), $totalRecords); ?> of <?php echo $totalRecords; ?> entries
                             </p>
                            <!-- Pagination -->                                <nav class="mb-sm-0 d-flex justify-content-center" aria-label="navigation">
                                    <ul class="pagination pagination-sm pagination-primary-soft mb-0">
                                        <li class="page-item <?php echo ($page == 1) ? 'disabled' : ''; ?>">
                                            <a class="page-link" href="?page=<?php echo $page - 1; ?>&search=<?php echo urlencode($search); ?>#alingments" tabindex="-1">Prev</a>
                                        </li>
                                        <?php for ($i = 1; $i <= $totalPages; $i++) : ?>
                                            <li class="page-item <?php echo ($page == $i) ? 'active' : ''; ?>">
                                                <a class="page-link" href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>#alingments"><?php echo $i; ?></a>
                                            </li>
                                        <?php endfor; ?>
                                        <li class="page-item <?php echo ($page == $totalPages) ? 'disabled' : ''; ?>">
                                            <a class="page-link" href="?page=<?php echo $page + 1; ?>&search=<?php echo urlencode($search); ?>#alingments">Next</a>
                                        </li>
                                    </ul>
                                </nav>

                        </div>
                    </div>

                    <!-- Card footer END -->
                </div>
                <!-- Guest list END -->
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
            if (url.searchParams.has('search')) {
                url.searchParams.delete('search');
                isChanged = true;
            }
            if (isChanged) {
                window.history.replaceState({}, document.title, url.pathname + url.search + url.hash);
            }
        }
    </script>

    <div class="toast-container position-fixed top-0 start-50 translate-middle-x p-3">
        <div id="liveToast" class="toast align-items-center text-bg-danger border-0">
            <div class="d-flex">
                <div class="toast-body" id="toastMessage"></div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        </div>
    </div>

    <script>
        function showToast(message, type = "danger") {
            var toastEl = document.getElementById('liveToast');
            var toastBody = document.getElementById('toastMessage');

            toastEl.classList.remove('text-bg-danger', 'text-bg-success');

            if (type === "success") {
                toastEl.classList.add('text-bg-success');
            } else {
                toastEl.classList.add('text-bg-danger');
            }

            toastBody.innerHTML = message;

            var toast = new bootstrap.Toast(toastEl);
            toast.show();
        }
    </script>

    <?php if (isset($_SESSION['toast'])): ?>
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                setTimeout(function() {
                    showToast("<?php echo $_SESSION['toast']; ?>", "<?php echo $_SESSION['toast_type']; ?>");
                }, 100);
            });
        </script>
    <?php unset($_SESSION['toast']);
    endif; ?>
</body>

</html>