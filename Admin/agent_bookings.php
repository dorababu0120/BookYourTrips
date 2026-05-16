<?php
session_start();
include('../db.php');

// if (!isset($_SESSION['admin_id'])) {
//     header("Location: admin-sign-in");
//     exit();
// }

// if (isset($_SESSION['admin_id'])) {
//     $admin_id = $_SESSION['admin_id'];

//     $sql = "SELECT * FROM adminlogin WHERE id = '$admin_id'";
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
            <?php
            include('../db.php');

            // Initialize variables with default values to prevent undefined variable warnings
            $fname = $lname = $email = $mobile = "";
            $imagePath = '../assets/images/user/Profile.png';

            if (isset($_GET['AgentId'])) {
                $cabBookingId = mysqli_real_escape_string($conn, $_GET['AgentId']);

                // Define the correct variable for history ID
                $historyid = $cabBookingId;

                // Corrected SQL query syntax and structure
                $sql = "SELECT bd.*, r.* FROM billing_details bd
JOIN register r ON bd.user_register_id = r.userid

WHERE bd.user_register_id = '$cabBookingId' LIMIT 1";

                $result = $conn->query($sql);

                if ($result && $result->num_rows > 0) {
                    $row = $result->fetch_assoc();
                    $fname = $row['firstname'];
                    $lname = $row['lastname'];
                    $email = $row['email'];
                    $mobile = $row['mobile'];
                    $imagePath = !empty($row['image']) ? '../assets/images/user/' . $row['image'] : '../assets/images/user/Profile.png';
                }
            }
            ?>
            <!-- Page main content START -->
            <div class="page-content-wrapper p-xxl-4">
                <div class="card shadow">
                    <!-- Card header -->
                    <div class="card-header border-bottom d-sm-flex justify-content-between align-items-center">
                        <!-- Avatar and content -->
                        <div class="d-flex align-items-center flex-shrink-0">
                            <!-- Avatar -->
                            <div class="avatar avatar-lg">
                                <img class="avatar-img rounded-circle" src="<?php echo $imagePath; ?>" alt="avatar">

                            </div>
                            <!-- Info -->
                            <div class="ms-3">
                                <h5 class="mb-0"><?php echo $fname . " " . $lname ?></h5>
                            </div>
                        </div>
                        <div class="d-block d-lg-flex gap-lg-5 flex-wrap mt-3 mt-lg-0">
                            <!-- Email address -->
                            <h6 class="mb-2 mb-lg-0"><i class="bi bi-envelope-fill fa-fw me-1"></i><a href="#" class="fw-normal"><?php echo $email ?></a></h6>
                            <!-- Mobile -->
                            <h6 class="mb-0"><i class="bi bi-headset fa-fw me-1"></i><a href="#" class="fw-normal"> <?php echo $mobile ?></a></h6>
                        </div>
                    </div>
                    <!-- Page main content START -->
                    <div class="page-content-wrapper p-xxl-4">

                        <!-- Title -->
                        <div class="row">
                            <div class="col-12 mb-4 mb-sm-5">
                                <div class="d-sm-flex justify-content-between align-items-center">
                                    <h1 class="h3 mb-3 mb-sm-0">Agent History</h1>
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
                            <div class="col-md-8">
                                <form class="rounded position-relative">
                                    <input class="form-control bg-transparent" type="search" placeholder="Search" aria-label="Search" id="searchInput">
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
                                    <div class="row row-cols-7 g-4 text-center">
                                        <div class="col">
                                            <h6 class="mb-0">Driver Id</h6>
                                        </div>
                                        <div class="col">
                                            <h6 class="mb-0">Vehicle Name</h6>
                                        </div>
                                        <div class="col">
                                            <h6 class="mb-0">Vehicle Number</h6>
                                        </div>
                                        <div class="col">
                                            <h6 class="mb-0">Location</h6>
                                        </div>
                                        <!-- <div class="col">
                                            <h6 class="mb-0">Route Type</h6>
                                        </div> -->
                                        <div class="col">
                                            <h6 class="mb-0">Total Booking</h6>
                                        </div>
                                        <div class="col">
                                            <h6 class="mb-0">Total Feedback</h6>
                                        </div>

                                        <!-- <div class="col">
                                    <h6 class="mb-0">Status</h6>
                                </div> -->
                                    </div>
                                </div>
                                <!-- ==================================Fetching PHP Start  ========================================= -->

                                <?php
                                include "../db.php";

                                if (isset($_GET['AgentId'])) {
                                    $historyid = $_GET['AgentId'];

                                    $recordsPerPage = 10;
                                    $page = isset($_GET['page']) && is_numeric($_GET['page']) ? $_GET['page'] : 1;
                                    $offset = ($page - 1) * $recordsPerPage;

                                    // $sql = "SELECT bd.*, bd.id AS billing_id, c.*, c.cabid AS cabId,
                                    //             (SELECT COUNT(*) FROM billing_details WHERE driver_booking_id = bd.driver_booking_id  AND user_register_id = bd.user_register_id) AS driver_booking_count,
                                    //             (SELECT COUNT(*) FROM feedback WHERE RegisterId = bd.user_register_id AND driverId = bd.driver_booking_id AND cabId = bd.cab_booking_id AND  Status = 'Updated') AS feedback_count
                                    //             FROM billing_details bd

                                    //             JOIN cabs c ON c.cabid = bd.cab_booking_id
                                    //             WHERE bd.user_register_id = '$historyid' GROUP BY 
                                    //         bd.cab_booking_id,bd.driver_booking_id,bd.user_register_id

                                    //             LIMIT $offset, $recordsPerPage";

                                    $sql = "SELECT bd.*,bd.id AS billing_id,d.*,c.*,(SELECT COUNT(*) FROM billing_details WHERE driver_booking_id = bd.driver_booking_id  AND user_register_id = bd.user_register_id) AS driver_booking_count,
                                          (SELECT COUNT(driverId) FROM feedback WHERE driverId = bd.driver_booking_id) AS feedback_count FROM billing_details AS bd                                           
                                    JOIN driver d ON bd.driver_booking_id = d.id                                     
                                    JOIN cabs c ON d.id = c.driver_id
                                    WHERE bd.user_register_id = '$historyid' GROUP BY bd.driver_booking_id LIMIT $offset, $recordsPerPage";

                                    $result = mysqli_query($conn, $sql);

                                    if ($result && mysqli_num_rows($result) > 0) {
                                        while ($row = mysqli_fetch_assoc($result)) {
                                            $bid = $row['billing_id'];
                                            $cid = $row['cab_booking_id'];
                                            $did = $row['driver_booking_id'];
                                            $fromLocation = $row['FromLocation'];
                                            $toLocation = $row['ToLocation'];
                                            $fromParts = explode(', ', $fromLocation);
                                            $fromCity = $fromParts[0];
                                            $toParts = explode(', ', $toLocation);
                                            $toCity = $toParts[0];

                                            echo '
            <!-- Table data -->
            <div class="row row-cols-xl-7 align-items-lg-center border-bottom g-4 px-2 py-4 text-center" id="alingments">
                <!-- Data item -->
                <div class="col">
                     <h6 class="mb-0">' . $row['driver_booking_id'] . '</h6>
                </div>
                <div class="col">
                    <small class="d-block d-lg-none">Vehicle Name:</small>
                    <h6 class="mb-0 cabcompany">' . $row['company'] . " " . $row['carName'] . '</h6>
                </div>
                <div class="col">
                    <small class="d-block d-lg-none">Vehicle Number:</small>
                    <h6 class="mb-0 fw-light">' . $row['VehicleNumber'] . '</h6>
                </div>
                <div class="col">
                    <small class="d-block d-lg-none">Location:</small>
                    <h6 class="mb-0 fw-light">' . $fromCity . " - " . $toCity . '</h6>
                </div>
               
                <div class="col">
                    <small class="d-block d-lg-none">Total Bookings:</small>
                    <a href="agent_total_bookings?AgentBookinId=' . $did . '" class="mb-0 fw-light"><i class="fa-solid fa-car-side"></i> ' . $row['driver_booking_count'] . '</a>
                </div>
                <div class="col">
                    <small class="d-block d-lg-none">Total Feedback:</small>
                    <a href="user_feedbacks_agent?AgentBookinId=' . $did . '" class="mb-0 fw-light"><i class="fa-regular fa-comment"></i> ' . $row['feedback_count'] . '</a>
                </div>
            </div>';
                                        }
                                    } else {
                                        echo "No data found";
                                    }

                                    // Count total number of records
                                    $totalRecordsSql = "SELECT COUNT(DISTINCT bd.cab_booking_id) AS totalRecords 
                        FROM billing_details bd 
                        WHERE bd.user_register_id = '$historyid'";
                                    $totalRecordsResult = $conn->query($totalRecordsSql);
                                    $totalRecordsRow = $totalRecordsResult->fetch_assoc();
                                    $totalRecords = $totalRecordsRow['totalRecords'];

                                    // Calculate total number of pages
                                    $totalPages = ceil($totalRecords / $recordsPerPage);

                                    $conn->close();

                                    // Output pagination
                                    echo '
    <div class="card-footer pt-0">
        <!-- Pagination and content -->
        <div class="d-sm-flex justify-content-sm-between align-items-sm-center">
            <!-- Content -->
            <p class="mb-sm-0 text-center text-sm-start">
                Showing ' . ($offset + 1) . ' to ' . min(($offset + $result->num_rows), $totalRecords) . ' of ' . $totalRecords . ' entries
            </p>
            <!-- Pagination -->
            <nav class="mb-sm-0 d-flex justify-content-center" aria-label="navigation">
                <ul class="pagination pagination-sm pagination-primary-soft mb-0">
                    <li class="page-item ' . ($page == 1 ? 'disabled' : '') . '">
                        <a class="page-link" href="?UserTotalBookinId=' . $historyid . '&page=' . ($page - 1) . '#alingments" tabindex="-1">Prev</a>
                    </li>';
                                    for ($i = 1; $i <= $totalPages; $i++) {
                                        echo '<li class="page-item ' . ($page == $i ? 'active' : '') . '"><a class="page-link" href="?UserTotalBookinId=' . $historyid . '&page=' . $i . '#alingments">' . $i . '</a></li>';
                                    }
                                    echo '<li class="page-item ' . ($page == $totalPages ? 'disabled' : '') . '">
                        <a class="page-link" href="?UserTotalBookinId=' . $historyid . '&page=' . ($page + 1) . '#alingments">Next</a>
                    </li>
                </ul>
            </nav>
        </div>
    </div>';
                                }
                                ?>

                                <!-- ==================================Fetching PHP End  ========================================= -->

                            </div>
                            <!-- Card body END -->

                            <!-- Card footer START -->
                            <!-- <div class="card-footer pt-0">
                        
                        <div class="d-sm-flex justify-content-sm-between align-items-sm-center">
                          
                            <p class="mb-sm-0 text-center text-sm-start">
                                Showing <?php echo ($offset + 1); ?> to <?php echo min(($offset + $result->num_rows), $totalRecords); ?> of <?php echo $totalRecords; ?> entries
                            </p>
                            
                            <nav class="mb-sm-0 d-flex justify-content-center" aria-label="navigation">
                                <ul class="pagination pagination-sm pagination-primary-soft mb-0">
                                    <li class="page-item <?php echo ($page == 1) ? 'disabled' : ''; ?>">
                                        <a class="page-link" href="?page=<?php echo $page - 1; ?>#alingments" tabindex="-1">Prev</a>
                                    </li>
                                    <?php for ($i = 1; $i <= $totalPages; $i++) : ?>
                                        <li class="page-item <?php echo ($page == $i) ? 'active' : ''; ?>">
                                            <a class="page-link" href="?page=<?php echo $i; ?>#alingments"><?php echo $i; ?></a>
                                        </li>
                                    <?php endfor; ?>
                                    <li class="page-item <?php echo ($page == $totalPages) ? 'disabled' : ''; ?>">
                                        <a class="page-link" href="?page=<?php echo $page + 1; ?>#alingments">Next</a>
                                    </li>
                                </ul>
                            </nav>
                        </div>
                    </div> -->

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
    <!-- =================================Search Script Start================================ -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('searchInput');
            const searchButton = document.getElementById('searchButton');
            const cabItems = document.querySelectorAll('.cabcompany');

            searchInput.addEventListener('input', function() {
                const searchText = this.value.trim().toLowerCase();
                searchButton.style.display = searchText ? 'none' : 'block';

                cabItems.forEach(function(item) {
                    const company = item.textContent.trim().toLowerCase();
                    const row = item.closest('.row');
                    if (row) {
                        row.style.display = company.includes(searchText) ? 'flex' : 'none';
                    }
                });
            });
        });
    </script>
    <!-- =================================Search Script Start================================ -->

</body>

</html>