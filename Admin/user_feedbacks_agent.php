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

            $dimage = ""; $dfname = ""; $demail = ""; $dmobile = "";
            $paramName = "";
            $feedbackId = "";

            if (isset($_GET['AgentBookinId'])) {
                $feedbackId = $_GET['AgentBookinId'];
                $paramName = 'AgentBookinId';
                $sql = "SELECT * FROM driver WHERE id = '$feedbackId'";
            } elseif (isset($_GET['TotalFeedbacksId'])) {
                $feedbackId = $_GET['TotalFeedbacksId'];
                $paramName = 'TotalFeedbacksId';
                $sql = "SELECT bd.*, d.* FROM billing_details bd JOIN driver d ON d.id = bd.driver_booking_id WHERE bd.id = '$feedbackId'";
            }

            if ($feedbackId != "") {
                $result = $conn->query($sql);
                if ($result && $result->num_rows > 0) {
                    $row = $result->fetch_assoc();
                    $dimage = $row['DriverImage'];
                    $dfname = $row['FirstName'];
                    $demail = $row['Email'];
                    $dmobile = $row['Mobile'];
                } else {
                    echo "No driver data found for the provided ID.";
                }
            } else {
                echo "Feedback ID or Agent ID not provided.";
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
                                <img class="avatar-img rounded-circle" src="<?php echo !empty($dimage) ? "../assets/images/CabAgent/" . $dimage : "../assets/images/user/Profile.png"; ?>" alt="avatar">
                            </div>

                            <!-- Info -->
                            <div class="ms-3">
                                <h5 class="mb-0"><?php echo $dfname ?></h5>
                            </div>
                        </div>

                        <div class="d-block d-lg-flex gap-lg-5 flex-wrap mt-3 mt-lg-0">
                            <!-- Email address -->
                            <h6 class="mb-2 mb-lg-0"><i class="bi bi-envelope-fill fa-fw me-1"></i><a href="" class="fw-normal"><?php echo $demail ?></a></h6>
                            <!-- Email address -->
                            <h6 class="mb-0"><i class="bi bi-headset fa-fw me-1"></i><a href="" class="fw-normal"> <?php echo $dmobile ?></a></h6>
                        </div>
                    </div>


                    <!-- Card body -->
                    <div class="card-body">

                        <!-- Title -->
                        <h5 class="mb-3">Feedback</h5>

                        <!-- Table head -->
                        <!-- <div class="bg-light rounded p-3 d-none d-lg-block">
                            <div class="row row-cols-6 justify-content-between g-4">
                                <div class="col">
                                    <h6 class="mb-0">Location</h6>
                                </div>
                                <div class="col">
                                    <h6 class="mb-0">Route Type</h6>
                                </div>
                                <div class="col">
                                    <h6 class="mb-0">Cab Model</h6>
                                </div>
                                <div class="col">
                                    <h6 class="mb-0">Pickup Date</h6>
                                </div>
                                <div class="col">
                                    <h6 class="mb-0">Pickup Time</h6>
                                </div> 
                                <div class="col">
                                    <h6 class="mb-0">Action</h6>
                                </div>
                            </div>
                        </div> -->

                        <?php
                        include('../db.php');

                        if ($feedbackId != "") {
                            $recordsPerPage = 10; // Set the number of records per page
                            $page = isset($_GET['page']) && is_numeric($_GET['page']) ? $_GET['page'] : 1;
                            $offset = ($page - 1) * $recordsPerPage;

                            $whereClause = ($paramName == 'AgentBookinId') ? "f.driverId = $feedbackId" : "f.BookingId = $feedbackId";
                            $sql = "SELECT f.*, r.*, c.*, c.CarName AS models, c.company AS company,r.image AS uimage,r.userid AS registerId
        FROM feedback f
        JOIN cabs c ON f.CabId = c.cabid
        JOIN register r ON f.RegisterId = r.userid         
        WHERE $whereClause";

                            $result = mysqli_query($conn, $sql);

                            if ($result && mysqli_num_rows($result) > 0) {
                                while ($row = mysqli_fetch_assoc($result)) {
                                    $UserId = $row['registerId'];
                                    $fullName = $row['firstname'] . " " . $row['lastname'];
                                    $country = $row['country'];
                                    $rating = $row['Rating'];
                                    $camodel = $row['models'];
                                    $suggestion = $row['QuestionTen'];
                                    $avatar = isset($row['uimage']) ? '../assets/images/user/' . $row['uimage'] : '../assets/images/user/Profile.png';

                                    // Calculate the time difference
                                    $timestamp = strtotime($row['feedbackDate']);
                                    $datetime = new DateTime("@$timestamp");
                                    $now = new DateTime();
                                    $interval = $now->diff($datetime);

                                    echo '<!-- Card body START -->
            <div class="card-body">
                <div class="bg-light rounded p-3">
                    <!-- Review item START -->
                    <div class="d-sm-flex justify-content-between">
                        <!-- Avatar image -->
                        <div class="d-sm-flex align-items-center mb-3">
                            <img class="avatar avatar-md rounded-circle float-start me-3" src="' . $avatar . '" alt="avatar">
                            <!-- Title -->
                            <div>
                                <a href="User_History?HistoryId=' . $feedbackId . '" class="m-0" style="font-weight:bold;color:black">' . $fullName . '</a>
                                <span class="me-3 small">' . $interval->format('%a days ago') . '</span>
                            </div>
                        </div>';

                                    echo '<!-- Review star -->
            <ul class="list-inline mb-2 mb-sm-0">';
                                    for ($i = 0; $i < $rating; $i++) {
                                        echo '<li class="list-inline-item me-0"><i class="fas fa-star text-warning"></i></li>';
                                    }
                                    for ($i = $rating; $i < 5; $i++) {
                                        echo '<li class="list-inline-item me-0"><i class="far fa-star text-warning"></i></li>';
                                    }
                                    echo '</ul>
                    </div>';

                                    echo '<!-- Content -->
            <h6 class="fw-normal"><span class="text-body">Review on Vehicle:</span> ' . $row['company'] . " " . $camodel . '</h6>
            <p>' . $suggestion . ' </p>

            <!-- Image -->
            <div class="row g-4">
                <div class="col-4 col-sm-3 col-lg-2">
                    <a href="assets/images/category/hotel/4by3/07.jpg" data-glightbox data-gallery="gallery">
                        <img src="assets/images/category/hotel/4by3/07.jpg" class="rounded" alt="">
                    </a>
                </div>
                <div class="col-4 col-sm-3 col-lg-2">
                    <a href="assets/images/category/hotel/4by3/08.jpg" data-glightbox data-gallery="gallery">
                        <img src="assets/images/category/hotel/4by3/08.jpg" class="rounded" alt="">
                    </a>
                </div>
            </div>
        </div>
        <hr> <!-- Divider -->
    </div>
    <!-- Card body END -->';
                                }
                            } else {
                                echo "No completed bookings found for this driver.";
                            }

                            // Count total number of records
                            $totalRecordsSql = "SELECT COUNT(*) AS totalRecords FROM feedback AS f WHERE $whereClause";
                            $totalRecordsResult = mysqli_query($conn, $totalRecordsSql);
                            if (!$totalRecordsResult) {
                                die("Query failed: " . mysqli_error($conn) . " Query: " . $totalRecordsSql);
                            }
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
                        <a class="page-link" href="?' . $paramName . '=' . $feedbackId . '&page=' . ($page - 1) . '#alingments" tabindex="-1">Prev</a>
                    </li>';
                            for ($i = 1; $i <= $totalPages; $i++) {
                                echo '<li class="page-item ' . ($page == $i ? 'active' : '') . '"><a class="page-link" href="?' . $paramName . '=' . $feedbackId . '&page=' . $i . '#alingments">' . $i . '</a></li>';
                            }
                            echo '<li class="page-item ' . ($page == $totalPages ? 'disabled' : '') . '">
                        <a class="page-link" href="?' . $paramName . '=' . $feedbackId . '&page=' . ($page + 1) . '#alingments">Next</a>
                    </li>
                </ul>
            </nav>
        </div>
    </div>';

                            mysqli_close($conn);
                        } else {
                            // Already handled above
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