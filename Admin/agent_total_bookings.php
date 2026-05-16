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

            if (isset($_GET['AgentBookinId'])) {
                $driverBookingId = $_GET['AgentBookinId'];

                // Define the correct variable for history ID
                $historyid = $driverBookingId;

                // Corrected SQL query syntax and structure
                $sql = "SELECT bd.*, r.*,d.* FROM billing_details bd
JOIN register r ON bd.user_register_id = r.userid
JOIN driver d ON bd.driver_booking_id = d.id

WHERE bd.driver_booking_id = $driverBookingId ";

                $result = $conn->query($sql);

                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        $image = $row['DriverImage'];
                        $fname = $row['FirstName'];
                        $lname = $row['LastName'];
                        $email = $row['Email'];
                        $mobile = $row['Mobile'];
                        $imagePath = !empty($row['DriverImage']) ? '../assets/images/Agent/' . $row['DriverImage'] : '../assets/images/Agent/Profile.png';
                    }
                } else {
                    echo "No data found";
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
                    <!-- Card body -->
                    <div class="card-body">
                        <!-- Title -->
                        <h5 class="mb-3">Agent History</h5>
                        <!-- Table head -->
                        <div class="bg-light rounded p-3 d-none d-lg-block">
                            <div class="row row-cols-6 justify-content-between g-4 text-center">
                                <div class="col">
                                    <h6 class="mb-0">Agent Id</h6>
                                </div>
                                <div class="col">
                                    <h6 class="mb-0">Billing Name</h6>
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
                                    <h6 class="mb-0">Trip Date</h6>
                                </div> -->
                                <!-- <div class="col">
                                    <h6 class="mb-0">Route Type</h6>
                                </div> -->
                                <!-- <div class="col">
                                    <h6 class="mb-0">Feedback</h6>
                                </div> -->
                                <div class="col">
                                    <h6 class="mb-0">Status</h6>
                                </div>
                            </div>
                        </div>

                        <?php
                        include "../db.php"; // Ensure database connection is included

                        if (isset($_GET['AgentBookinId'])) {
                            $driverBookingId = $_GET['AgentBookinId'];

                            $recordsPerPage = 10; // Set the number of records per page
                            $page = isset($_GET['page']) && is_numeric($_GET['page']) ? $_GET['page'] : 1;
                            $offset = ($page - 1) * $recordsPerPage;

                            // Corrected SQL query with LIMIT and OFFSET
                            //     $sql = "SELECT bd.*, c.*, 
                            //        (SELECT COUNT(*) FROM feedback WHERE RegisterId = bd.user_register_id AND driverId = bd.driver_booking_id 
                            //        AND cabId = bd.cab_booking_id AND Status = 'Updated' ) AS feedback_count 
                            // FROM billing_details bd 
                            // JOIN cabs c ON c.cabid = bd.cab_booking_id 
                            // WHERE bd.driver_booking_id = '$driverBookingId' ";
                            
                            //     $sql = "SELECT bd.*,d.*, 
                            //        (SELECT COUNT(*) FROM feedback WHERE RegisterId = bd.user_register_id AND driverId = bd.driver_booking_id 
                            //        AND cabId = bd.cab_booking_id AND Status = 'Updated' ) AS feedback_count 
                            // FROM billing_details bd                         
                            // JOIN driver d ON d.id = bd.driver_booking_id
                            // WHERE bd.driver_booking_id = '$driverBookingId'";
                            $sql = "SELECT bd.*,bd.id ,d.*,c.*,bd.id AS billing_id,
                                          (SELECT COUNT(*) FROM feedback WHERE RegisterId = bd.user_register_id AND driverId = bd.driver_booking_id 
                             AND cabId = bd.cab_booking_id AND Status = 'Updated' ) AS feedback_count FROM billing_details AS bd                                           
                                    JOIN driver d ON bd.driver_booking_id = d.id                                     
                                    JOIN cabs c ON d.id = c.driver_id
                                    WHERE bd.driver_booking_id = '$driverBookingId'  GROUP BY billing_name LIMIT $offset, $recordsPerPage";

                            $result = mysqli_query($conn, $sql);

                            if ($result && mysqli_num_rows($result) > 0) {
                                while ($row = mysqli_fetch_assoc($result)) {
                                    $bid = $row['billing_id'];
                                    $cid = $row['cab_booking_id'];
                                    $fromLocation = $row['FromLocation'];
                                    $toLocation = $row['ToLocation'];
                                    $fromParts = explode(', ', $fromLocation);
                                    $fromCity = $fromParts[0];
                                    $toParts = explode(', ', $toLocation);
                                    $toCity = $toParts[0];
                                    $pickupdate = $row['pickupdate'];
                                    $formattedDate = date('d-M-Y', strtotime($pickupdate));
                                    

                                    echo '<!-- Table data -->
            <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-6 g-2 g-sm-4 align-items-md-center justify-content-between border-bottom px-2 py-4 text-center">
                <!-- Data item -->
                <div class="col">
                    <small class="d-block d-lg-none">Billing Id:</small>
                    <h6 class="mb-0 fw-normal">' . $bid . '</h6>
                </div>
                <div class="col">
                    <small class="d-block d-lg-none">Billing Name:</small>
                    <h6 class="mb-0 fw-normal">' . $row['billing_name'] . '</h6>
                </div>
                <div class="col">
                    <small class="d-block d-lg-none">Vehicle Name:</small>
                    <h6 class="mb-0 fw-normal">' . $row['company'] . " " . $row['carName'] . '</h6>
                </div>
                <div class="col">
                    <small class="d-block d-lg-none">Route type:</small>
                    <h6 class="mb-0 fw-normal">' . $row['VehicleNumber'] . '</h6>
                </div>
                <div class="col">
                    <small class="d-block d-lg-none">Cab Model:</small>
                    <h6 class="mb-0 fw-normal">' . $fromCity . " - " . $toCity . '</h6>
                </div>
                <div class="col">
                    <a href="user_feedbacks_agent?TotalFeedbacksId=' . $bid . '" class="mb-0 fw-light">' . $row['feedback_count'] . ' <i class="fa-regular fa-comment"></i></a>
                    <a href="admin-cab-booking-detail?CabBooking=' . $bid . '" class="btn btn-sm btn-light mb-0"><i class="fa-solid fa-eye"></i></a>
                </div>
            </div>';
                                }
                            } else {
                                echo "No data found";
                            }

                            // Count total number of records
                            $totalRecordsSql = "SELECT COUNT(*) AS totalRecords FROM billing_details WHERE cab_booking_id = '$driverBookingId'";
                            $totalRecordsResult = mysqli_query($conn, $totalRecordsSql);
                            $totalRecordsRow = mysqli_fetch_assoc($totalRecordsResult);
                            $totalRecords = $totalRecordsRow['totalRecords'];

                            // Calculate total number of pages
                            $totalPages = ceil($totalRecords / $recordsPerPage);

                            // Output pagination
                            echo '
    <div class="card-footer pt-0">
        <!-- Pagination and content -->
        <div class="d-sm-flex justify-content-sm-between align-items-sm-center">
            <!-- Content -->
            <p class="mb-sm-0 text-center text-sm-start">
                Showing ' . ($offset + 1) . ' to ' . min(($offset + mysqli_num_rows($result)), $totalRecords) . ' of ' . $totalRecords . ' entries
            </p>
            <!-- Pagination -->
            <nav class="mb-sm-0 d-flex justify-content-center" aria-label="navigation">
                <ul class="pagination pagination-sm pagination-primary-soft mb-0">
                    <li class="page-item ' . ($page == 1 ? 'disabled' : '') . '">
                        <a class="page-link" href="?TotalBookinId=' . $driverBookingId . '&page=' . ($page - 1) . '#alingments" tabindex="-1">Prev</a>
                    </li>';
                            for ($i = 1; $i <= $totalPages; $i++) {
                                echo '<li class="page-item ' . ($page == $i ? 'active' : '') . '"><a class="page-link" href="?TotalBookinId=' . $driverBookingId . '&page=' . $i . '#alingments">' . $i . '</a></li>';
                            }
                            echo '<li class="page-item ' . ($page == $totalPages ? 'disabled' : '') . '">
                        <a class="page-link" href="?TotalBookinId=' . $driverBookingId . '&page=' . ($page + 1) . '#alingments">Next</a>
                    </li>
                </ul>
            </nav>
        </div>
    </div>';
                        }
                        ?>
                    </div>
                </div>
            </div>

            <!-- Page main content END -->

    </main>
    <!-- **************** MAIN CONTENT END **************** -->

    <!-- Bootstrap JS -->
    <script src="../assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Vendor -->
    <script src="../assets/vendor/overlay-scrollbar/js/overlayscrollbars.min.js"></script>
    <script src="../assets/vendor/choices/js/choices.min.js"></script>

    <!-- ThemeFunctions -->
    <script src="../assets/js/functions.js"></script>
    <!-- =================================Search Filter Start================================ -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('searchInput');
            const cabItems = document.querySelectorAll('.billingnames');

            console.log('cabItems:', cabItems);

            searchInput.addEventListener('input', function() {
                console.log('input event fired');
                const searchText = this.value.toLowerCase();

                cabItems.forEach(function(item) {
                    const company = item.textContent.toLowerCase();
                    const shouldShow = company.includes(searchText);
                    const row = item.closest('.row');
                    if (row) {
                        row.style.display = shouldShow ? 'flex' : 'none';
                    }
                });
            });
        });
    </script>
    <!-- =================================Search Filter End================================ -->
</body>

</html>