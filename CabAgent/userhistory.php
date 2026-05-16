<?php
session_start();
include('../db.php');

if (!isset($_SESSION['agent_id'])) {
    header("Location: ../agentssignin");
    exit();
}

if (isset($_SESSION['agent_id'])) {
    $agent_id = $_SESSION['agent_id'];

    $sql = "SELECT * FROM driver WHERE id = '$agent_id'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $fname = $row['FirstName'];
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <title>Booking -</title>

    <!-- Meta Tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="author" content="">
    <meta name="description" content="View your complete user history. Access past bookings, manage preferences, and stay organized for a seamless travel experience."">
    <meta name=" Keyword" content="book your cab">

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
                <!--                <div class="row">
                    <div class="col-12">
                        <h1 class="fs-4 mb-0"><i class="bi bi-house-door fa-fw me-1"></i>Dashboard</h1>
                    </div>
                </div>-->
                <!-- Title END -->

                <!-- Counter START -->
                <div class="row g-4">
                    <!-- Counter item -->
                    <div class="col-sm-6 col-xl-3">
                        <!--                        <div class="card card-body border">
                            <div class="d-flex align-items-center">-->
                        <!-- Icon -->
                        <!--                                <div class="icon-xl bg-success rounded-3 text-white">
                                    <i class="bi bi-journals"></i>
                                </div>-->
                        <!-- =================================Php Start================================== -->
                        <?php
                        include "../db.php";

                        if (isset($_GET['UserTotalBookinId'])) {
                            $historyid = $_GET['UserTotalBookinId'];

                            $sql = "SELECT bd.*,  r.firstname, r.lastname, r.email, r.mobile
            FROM billing_details bd 
            JOIN register r ON bd.user_register_id = r.userid
            WHERE bd.user_register_id = '$historyid'";

                            $result = $conn->query($sql);

                            if ($result && mysqli_num_rows($result) > 0) {
                                while ($row = mysqli_fetch_assoc($result)) {
                                    $ufname = $row['firstname'];
                                    $ulname = $row['lastname'];
                                    $uemail = $row['email'];
                                    $umobile = $row['mobile'];
                                }
                            } else {
                                echo "No records found.";
                            }

                            $conn->close();
                        } else {
                            echo "Id not set.";
                        }
                        ?>


                        <!-- =================================Php End================================== -->
                    </div>
                </div>

                <!-- Booking table START -->
                <div class="row">
                    <div class="col-12">
                        <div class="card border">
                            <!-- Card header START -->
                            <div class="card-header border-bottom d-sm-flex justify-content-between align-items-center">
                                <!-- Avatar and content -->
                                <div class="d-flex align-items-center flex-shrink-0">
                                    <!-- Avatar -->
                                    <div class="fw-normal">
                                        <h5 class="card-header-title"><?php echo $ufname . " " . $ulname ?></h5>
                                    </div>
                                    <!-- Info -->
                                </div>

                                <div class="d-block d-lg-flex gap-lg-5 flex-wrap mt-3 mt-lg-0">
                                    <!-- Email address -->
                                    <h6 class="mb-2 mb-lg-0"><i class="bi bi-envelope-fill fa-fw me-1"></i><a href="#" class="fw-normal"><?php echo $uemail ?></a></h6>
                                    <!-- Email address -->
                                    <h6 class="mb-0"><i class="bi bi-headset fa-fw me-1"></i><a href="#" class="fw-normal"> <?php echo $umobile ?></a></h6>
                                </div>
                            </div>
                            <!-- Card header END -->

                            <!-- Card body START -->
                            <div class="card-body">
                                <!-- Search and select START -->
                                <div class="row g-3 align-items-center justify-content-between mb-3">
                                    <!-- Search -->
                                    <div class="col-md-8">
                                        <form class="rounded position-relative">
                                            <input class="form-control pe-5" type="search" placeholder="Search" aria-label="Search" id="searchInput">
                                            <button class="btn border-0 px-3 py-0 position-absolute top-50 end-0 translate-middle-y" type="submit"><i class="fas fa-search fs-6"></i></button>
                                        </form>
                                    </div>

                                    <!-- Select option -->
                                    <div class="col-md-3">
                                        <!-- Short by filter -->
                                        <!-- <form>
                                            <select class="form-select js-choice" aria-label=".form-select-sm">
                                                <option value="">Sort by</option>
                                                <option>Full Paymeny</option>
                                                <option>Half payment</option>
                                                <option>Payment Status Unknown</option>
                                            </select>
                                        </form> -->
                                    </div>
                                </div>
                                <!-- Search and select END -->

                                <!-- Hotel room list START -->
                                <div class="table-responsive border-0">
                                    <table class="table align-middle p-4 mb-0 text-center">
                                        <!-- Table head -->
                                        <thead class="table-light">
                                            <tr>
                                                <th scope="col" class="border-0 rounded-start">Booking Id</th>
                                                <th scope="col" class="border-0">Vehicle Name</th>
                                                <th scope="col" class="border-0">Vehicle Number</th>
                                                <th scope="col" class="border-0">Location</th>
                                                <th scope="col" class="border-0">Route Type</th>
                                                <th scope="col" class="border-0">Total Booking</th>
                                                <th scope="col" class="border-0">Total Feedback </th>

                                            </tr>
                                        </thead>
                                        <?php
                                        include "../db.php";

                                        if (isset($_GET['UserTotalBookinId'])) {
                                            $historyid = $_GET['UserTotalBookinId'];

                                            $recordsPerPage = 10;
                                            $page = isset($_GET['page']) && is_numeric($_GET['page']) ? $_GET['page'] : 1;
                                            $offset = ($page - 1) * $recordsPerPage;

                                            $sql = "SELECT bd.*, bd.id AS billing_id, c.*, c.cabid AS cabId,
                                                (SELECT COUNT(cab_booking_id) FROM billing_details WHERE cab_booking_id = bd.cab_booking_id AND user_register_id = bd.user_register_id) AS cab_booking_count,
                                                (SELECT COUNT(*) FROM feedback WHERE RegisterId = bd.user_register_id AND driverId = bd.driver_booking_id AND cabId = bd.cab_booking_id AND Status = 'Updated' ) AS feedback_count
                                                FROM billing_details bd
                                                
                                                JOIN cabs c ON c.cabid = bd.cab_booking_id
                                                WHERE bd.user_register_id = '$historyid' GROUP BY 
                                            bd.cab_booking_id

                                                LIMIT $offset, $recordsPerPage";
                                            //                                         $sql = "SELECT bd.*,c.*, r.*,bd.id AS billing_id,c.cabid AS cabId, (SELECT COUNT(cab_booking_id) FROM billing_details WHERE cab_booking_id = bd.cab_booking_id ) AS cab_booking_count,
                                            //                                              (SELECT COUNT(*) FROM feedback WHERE RegisterId = bd.user_register_id AND driverId = bd.driver_booking_id AND cabId = bd.cab_booking_id AND Status = 'Updated') AS feedback_count FROM billing_details bd
                                            //                                              JOIN cabs c ON c.cabid = bd.cab_booking_id
                                            //                                              JOIN 
                                            // register r ON bd.user_register_id = r.id WHERE bd.user_register_id ='$historyid' GROUP BY  bd.user_register_id,bd.user_register_id LIMIT $offset, $recordsPerPage";


                                            $result = mysqli_query($conn, $sql);

                                            if ($result && mysqli_num_rows($result) > 0) {
                                                while ($row = mysqli_fetch_assoc($result)) {
                                                    $uid = $row['user_register_id'];
                                                    $bid = $row['billing_id'];
                                                    $cid = $row['cabId'];
                                                    $fromLocation = $row['FromLocation'];
                                                    $toLocation = $row['ToLocation'];
                                                    $fromParts = explode(', ', $fromLocation);
                                                    $fromCity = $fromParts[0];
                                                    $toParts = explode(', ', $toLocation);
                                                    $toCity = $toParts[0];

                                                    echo '<tr>
                <td>
                    <h6 class="mb-0">' . $bid . '</h6>
                </td>
                
                <td>
                    <small class="d-block d-lg-none">User Name:</small>
                    <h6 class="mb-0 names">' . $row['company'] . " " . $row['carName'] . '</h6>
                </td>
                 <td>
                    <small class="d-block d-lg-none">Email:</small>
                    <h6 class="mb-0 fw-light">' . $row['VehicleNumber'] . '</h6>
                </td>
                <td>
                    <small class="d-block d-lg-none">Email:</small>
                    <h6 class="mb-0 fw-light">' . $fromCity . " - " . $toCity . '</h6>
                </td>
                <td>
                    <small class="d-block d-lg-none">User Name:</small>
                    <p class="mb-0">' . $row['RouteType'] . '</p>
                </td>
                <td>
                    <small class="d-block d-lg-none">Email:</small>
                    <a href="user_total_bookings?TotalBookinId=' . $cid . '" class="mb-0 fw-light"><i class="fa-solid fa-car-side"></i> ' . $row['cab_booking_count'] . '</a>
                </td>
                <td>
                    <small class="d-block d-lg-none">Email:</small>
                    <a href="user_total_bookings?TotalBookinId=' . $cid . '" class="mb-0 fw-light"><i class="fa-regular fa-comment"></i> ' . $row['feedback_count'] . '</a>
                </td>
            </tr>';
                                                }
                                            } else {
                                                echo '<tr><td colspan="6">No records found</td></tr>';
                                            }

                                            // Count total number of records
                                            $totalRecordsSql = "SELECT COUNT(*) AS totalRecords FROM billing_details WHERE user_register_id = '$historyid'";
                                            $totalRecordsResult = mysqli_query($conn, $totalRecordsSql);
                                            $totalRecordsRow = mysqli_fetch_assoc($totalRecordsResult);
                                            $totalRecords = $totalRecordsRow['totalRecords'];
                                            $totalPages = ceil($totalRecords / $recordsPerPage);

                                            mysqli_close($conn);
                                        }
                                        ?>






                                        </tbody>
                                        <!-- Table body END -->
                                    </table>
                                </div>
                                <!-- Hotel room list END -->
                            </div>
                            <!-- Card body END -->

                            <!-- Card footer START -->
                            <div class="card-footer pt-0">
                                <div class="d-sm-flex justify-content-sm-between align-items-sm-center">
                                    <p class="mb-sm-0 text-center text-sm-start">
                                        Showing <?php echo $offset + 1; ?> to <?php echo min(($offset + mysqli_num_rows($result)), $totalRecords); ?> of <?php echo $totalRecords; ?> entries
                                    </p>
                                    <nav class="mb-sm-0 d-flex justify-content-center" aria-label="navigation">
                                        <ul class="pagination pagination-sm pagination-primary-soft mb-0">
                                            <li class="page-item <?php echo ($page == 1 ? 'disabled' : ''); ?>">
                                                <a class="page-link" href="?page=<?php echo ($page - 1); ?>&UserTotalBookinId=<?php echo $historyid; ?>#alingments" tabindex="-1">Prev</a>
                                            </li>
                                            <?php
                                            for ($i = 1; $i <= $totalPages; $i++) {
                                                echo '<li class="page-item ' . ($page == $i ? 'active' : '') . '"><a class="page-link" href="?page=' . $i . '&UserTotalBookinId=' . $historyid . '#alingments">' . $i . '</a></li>';
                                            }
                                            ?>
                                            <li class="page-item <?php echo ($page == $totalPages ? 'disabled' : ''); ?>">
                                                <a class="page-link" href="?page=<?php echo ($page + 1); ?>&UserTotalBookinId=<?php echo $historyid; ?>#alingments">Next</a>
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


    </main>
    <!-- **************** MAIN CONTENT END **************** -->

    <!-- =======================
Footer START -->
    <?php include "agent_f.php" ?>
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
    <!-- =================================Search Script Start================================ -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('searchInput');
            const cabItems = document.querySelectorAll('.names');

            searchInput.addEventListener('input', function() {
                const searchText = this.value.toLowerCase();

                cabItems.forEach(function(item) {
                    const company = item.textContent.toLowerCase();
                    const row = item.closest('tr');

                    if (row) {
                        row.style.display = company.includes(searchText) ? 'table-row' : 'none';
                    }
                });
            });
        });
    </script>

    <!-- =================================Search Script Start================================ -->
</body>


</html>