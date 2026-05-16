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
    <title>Agent Cancel Cab - BookYourTrips</title>

    <!-- Meta Tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="author" content="">
    <meta name="description" content="Cancel a cab booking as an agent. Manage bookings effectively, provide timely updates to clients, and maintain customer satisfaction with our easy cancellation process.">
    <meta name="Keyword" content="book your cab">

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
                <div class="row">
                    <div class="col-12">
                        <h1 class="fs-4 mb-0"><i class="bi bi-taxi-front fa-fw me-1"></i>Cab</h1>
                    </div>
                </div>
                <!-- Title END -->

                <!-- Booking table START -->
                <div class="row">
                    <div class="col-12">
                        <div class="card border">
                            <!-- Card header START -->
                            <div class="card-header border-bottom">
                                <h5 class="card-header-title">Cancelled Cabs</h5>
                            </div>
                            <!-- Card header END -->

                            <!-- Card body START -->
                            <div class="card-body">
                                <!-- Search and select START -->
                                <div class="row g-3 align-items-center justify-content-between mb-3">
                                    <!-- Search -->
                                    <div class="col-md-8">
                                        <form method="GET" class="rounded position-relative">
                                           <input class="form-control pe-5" 
                                             type="search" 
                                             name="search"
                                             placeholder="Search by User Name or Vehicle Number" 
                                             value="<?php echo isset($_GET['search']) ? $_GET['search'] : ''; ?>">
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
                                    <table class="table align-middle p-4 mb-0 ">
                                        <!-- Table head -->
                                        <thead class="table-light">
                                            <tr style="text-align:center">
                                                <th scope="col" class="border-0 rounded-start">Booking Id</th>
                                                <th scope="col" class="border-0">User Name</th>
                                                <th scope="col" class="border-0">Vehicle</th>
                                                <th scope="col" class="border-0">Vehicle Number</th>
                                                <th scope="col" class="border-0">From Location</th>
                                                <th scope="col" class="border-0">To Location</th>
                                                <th scope="col" class="border-0">Date</th>
                                                <!-- <th scope="col" class="border-0">Route Type</th> -->
                                                <th scope="col" class="border-0">Reason</th>
                                                <th scope="col" class="border-0">Description</th>
                                                <th scope="col" class="border-0 rounded-end">Action</th>
                                            </tr>
                                        </thead>
                                        <?php
                                        include "../db.php";
                                        if (isset($_SESSION['agent_id'])) {
                                            $agent_id = $_SESSION['agent_id'];
                                        } else {
                                            exit("Driver ID not found in session.");
                                        }


                                        $recordsPerPage = 10;


                                        $page = isset($_GET['page']) && is_numeric($_GET['page']) ? $_GET['page'] : 1;
                                        $offset = ($page - 1) * $recordsPerPage;

                                        $search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
                                        $searchFilter = "";
                                        if (!empty($search)) {
                                            $searchFilter = " AND (LOWER(bd.billing_name) LIKE LOWER('%$search%') OR LOWER(c.VehicleNumber) LIKE LOWER('%$search%') OR LOWER(CONCAT(TRIM(c.company), ' ', TRIM(c.carName))) LIKE LOWER('%$search%'))";
                                        }

                                        $sql = "SELECT bd.*, c.*, bd.id AS bd_id 
        FROM billing_details bd
        JOIN cabs c ON bd.cab_booking_id = c.cabid
        WHERE (bd.Status = 'User Cancel' OR bd.Status = 'Agent Cancel')
        AND c.driver_id = $agent_id AND c.CabStatus = 'Active' 
        $searchFilter
        ORDER BY bd.created_at DESC
        LIMIT $offset, $recordsPerPage";


                                        $result = mysqli_query($conn, $sql);

                                        if ($result && mysqli_num_rows($result) > 0) {
                                            while ($row = mysqli_fetch_assoc($result)) {
                                                $id = $row['bd_id'];
                                                $bname = $row['billing_name'];

                                                $fromLocationParts = explode(
                                                    ',',
                                                    $row['FromLocation']
                                                );
                                                $toLocationParts = explode(',', $row['ToLocation']);

                                                $floc = $fromLocationParts[0];
                                                $toloc = $toLocationParts[0];

                                                $totalPrice = intval($row['TotalPrice']);
                                                $paidPrice = intval($row['HalforFullPayment']);
                                                $couponPrice = floatval($row['CouponPrice']);
                                                $expectedFullPayment = round($totalPrice - $couponPrice);

                                                if ($paidPrice >= $expectedFullPayment) {
                                                    $frhp = "Full Payment";
                                                } elseif ($expectedFullPayment > 0 && ($paidPrice >= ($expectedFullPayment / 2))) {
                                                    $frhp = "Half Payment";
                                                } else {
                                                    $frhp = "Pending Payment";
                                                }
                                                $date = $row['created_at'];
                                                $formattedDate = date("d F Y", strtotime($date));
                                                $rtype = $row['RouteType'];

                                                $vehcom = $row['company'];
                                                $cname = $row['carName'];
                                                $reason = $row['cancelReason'];
                                                $description = $row['description'];
                                                $status = $row['Status'];
                                                echo '<tr class="text-center">
            <td>
                <h6 class="mb-0">' . $id . '</h6>
            </td>
             <td>
                <div class="mb-0 fw-light names">' . $bname . '</div>
            </td>
           <td class="vehicle">' . $vehcom . " " . $cname . '</td>
           <td class="vehiclenumber">
                <h6 class="mb-0 fw-light">' . $row['VehicleNumber'] . '</h6>
            </td>
            <td >' . $floc . '</td>
            <td>
                <h6 class="mb-0 fw-light">' . $toloc . '</h6>
            </td>
            <td>
                <div class="mb-0 fw-light">' . $formattedDate . '</div>
            </td>             
            <td>
                <div class="mb-0 fw-light">' . $reason . '</div>
            </td>
            <td>
                <div class="mb-0 fw-light">' . $description . '</div>
            </td>
            <td> 
                <div class="mb-0 badge bg-danger bg-opacity-10 text-danger">Cancel</div>
            </td>
        </tr>';
                                            }
                                        }

                                        // Count total number of records
                                        $totalRecordsSql = "SELECT COUNT(*) AS totalRecords FROM billing_details bd JOIN cabs c ON bd.cab_booking_id = c.cabid WHERE bd.Status IN ('Cancel', 'Agent Cancel', 'User Cancel')  AND c.driver_id = $agent_id $searchFilter";
                                        $totalRecordsResult = mysqli_query($conn, $totalRecordsSql);
                                        $totalRecordsRow = mysqli_fetch_assoc($totalRecordsResult);
                                        $totalRecords = $totalRecordsRow['totalRecords'];

                                        // Calculate total number of pages
                                        $totalPages = ceil($totalRecords / $recordsPerPage);

                                        mysqli_close($conn);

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
                                <!-- Pagination and content -->
                                <div class="d-sm-flex justify-content-sm-between align-items-sm-center">
                                    <!-- Content -->
                                    <p id="entry-info" class="mb-sm-0 text-center text-sm-start">Showing <?php echo min(($recordsPerPage * ($page - 1)) + 1, $totalRecords); ?> to <?php echo min($recordsPerPage * $page, $totalRecords); ?> of <?php echo $totalRecords; ?> entries</p>
                                    <!-- Pagination -->
                                    <nav class="mb-sm-0 d-flex justify-content-center" aria-label="navigation">
                                        <?php $searchParam = !empty($search) ? "&search=" . urlencode($search) : ""; ?>
                                        <ul class="pagination pagination-sm pagination-primary-soft mb-0" id="pagination">
                                            <li class="page-item <?php echo ($page == 1) ? 'disabled' : ''; ?>" id="prev">
                                                <a class="page-link" href="<?php echo ($page > 1) ? '?page=' . ($page - 1) . $searchParam : '#'; ?>" tabindex="-1">Prev</a>
                                            </li>
                                            <?php for ($i = 1; $i <= $totalPages; $i++) : ?>
                                                <li class="page-item <?php echo ($page == $i) ? 'active' : ''; ?>">
                                                    <a class="page-link" href="?page=<?php echo $i . $searchParam; ?>" data-page="<?php echo $i; ?>"><?php echo $i; ?></a>
                                                </li>
                                            <?php endfor; ?>
                                            <li class="page-item <?php echo ($page == $totalPages) ? 'disabled' : ''; ?>" id="next">
                                                <a class="page-link" href="<?php echo ($page < $totalPages) ? '?page=' . ($page + 1) . $searchParam : '#'; ?>">Next</a>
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
    document.addEventListener("DOMContentLoaded", function () {
        if (performance.navigation.type === 1) { // page refresh
            const url = new URL(window.location.href);

            if (url.searchParams.has("search")) {
                url.searchParams.delete("search");
                window.location.href = url.pathname;
            }
        }
    });
    </script>
    <!-- =================================Search Script Start================================ -->

</body>


</html>