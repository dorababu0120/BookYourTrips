<?php
session_start();
include('../db.php');

if (!isset($_SESSION['agent_id'])) {
    header("Location: Driver-sign-in");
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
    <title>Agent User Refund - BookYourTrips</title>

    <!-- Meta Tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="author" content="">
    <meta name="description" content="Learn about our agent user refund policy. Find out how refunds are processed and manage your refund requests efficiently. Ensure a seamless booking experience for your clients.">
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


                        if (isset($_SESSION['agent_id'])) {
                            $agent_id = $_SESSION['agent_id'];
                            $sql = "SELECT * FROM billing_details WHERE driver_booking_id = '$agent_id'";
                            $result = mysqli_query($conn, $sql);


                            if ($result->num_rows > 0) {
                                $row = $result->fetch_assoc();
                                $createdAt = $row['created_at'];
                                $formattedCreatedAt = date('d/m/Y H:i', strtotime($createdAt));
                            }

                            // SQL query to count total billing details for the driver
                            $sql_total_count = "SELECT COUNT(*) as total_count FROM billing_details WHERE driver_booking_id = '$agent_id'";
                            $result_total_count = mysqli_query($conn, $sql_total_count);

                            if ($result_total_count->num_rows > 0) {
                                $row_total_count = $result_total_count->fetch_assoc();
                                $total_count = $row_total_count['total_count'];
                            } else {
                                $total_count = 0;
                            }

                            // SQL query to count new bookings for the driver
                            $sql_new_bookings = "SELECT COUNT(*) as new_bookings_count FROM billing_details WHERE driver_booking_id = '$agent_id' AND (Status = 'Start' OR Status = 'Started' OR Status ='Active')";
                            $result_new_bookings = mysqli_query($conn, $sql_new_bookings);

                            if ($result_new_bookings->num_rows > 0) {
                                $row_new_bookings = $result_new_bookings->fetch_assoc();
                                $newBookings = $row_new_bookings['new_bookings_count'];
                            } else {
                                $newBookings = 0;
                            }

                            // SQL query to count rejected bookings for the driver
                            $sql_reject_count = "SELECT COUNT(*) as reject_count FROM billing_details WHERE driver_booking_id = '$agent_id' AND (Status = 'Agent Reject' OR Status = 'Admin Reject' OR Status = 'User Reject')";

                            $result_reject_count = mysqli_query($conn, $sql_reject_count);

                            if ($result_reject_count->num_rows > 0) {
                                $row_reject_count = $result_reject_count->fetch_assoc();
                                $reject_count = $row_reject_count['reject_count'];
                            } else {
                                $reject_count = 0;
                            }

                            // SQL query to count reviewed bookings for the driver
                            $sql_review_count = "SELECT COUNT(*) as review_count FROM billing_details WHERE driver_booking_id = '$agent_id' AND Status = 'Updated'";
                            $result_review_count = mysqli_query($conn, $sql_review_count);

                            if ($result_review_count->num_rows > 0) {
                                $row_review_count = $result_review_count->fetch_assoc();
                                $review_count = $row_review_count['review_count'];
                            } else {
                                $review_count = 0;
                            }


                            // SQL query to count total number of cabs
                            $sql_total_cabs = "SELECT COUNT(*) as total_cabs FROM cabs WHERE driver_id= '$agent_id'";
                            $result_total_cabs = mysqli_query($conn, $sql_total_cabs);

                            if ($result_total_cabs && mysqli_num_rows($result_total_cabs) > 0) {
                                $row_total_cabs = mysqli_fetch_assoc($result_total_cabs);
                                $total_cabs = $row_total_cabs['total_cabs'];
                            } else {
                                $total_cabs = 0;
                            }

                            // SQL query to count total number of petrol cabs
                            $sql_petrol_cabs = "SELECT COUNT(*) as total_petrol_cabs FROM cabs WHERE driver_id= '$agent_id' AND fuel = 'Petrol'";
                            $result_petrol_cabs = mysqli_query($conn, $sql_petrol_cabs);

                            if ($result_petrol_cabs && mysqli_num_rows($result_petrol_cabs) > 0) {
                                $row_petrol_cabs = mysqli_fetch_assoc($result_petrol_cabs);
                                $total_petrol_cabs = $row_petrol_cabs['total_petrol_cabs'];
                            } else {
                                $total_petrol_cabs = 0;
                            }

                            // SQL query to count total number of diesel cabs
                            $sql_diesel_cabs = "SELECT COUNT(*) as total_disel_cabs FROM cabs WHERE driver_id= '$agent_id' AND fuel = 'Disel'";
                            $result_diesel_cabs = mysqli_query($conn, $sql_diesel_cabs);

                            if ($result_diesel_cabs && mysqli_num_rows($result_diesel_cabs) > 0) {
                                $row_diesel_cabs = mysqli_fetch_assoc($result_diesel_cabs);
                                $total_diesel_cabs = $row_diesel_cabs['total_disel_cabs'];
                            } else {
                                $total_diesel_cabs = 0;
                            }
                        } else {
                            // Handle the case where agent_id is not set in the session
                            echo "Driver ID is not set in the session.";
                        }

                        // Close the database connection
                        mysqli_close($conn);
                        ?>

                        <!-- =================================Php End================================== -->
                    </div>
                </div>

                <!-- Booking table START -->
                <div class="row">
                    <div class="col-12">
                        <div class="card border">
                            <!-- Card header START -->
                            <div class="card-header border-bottom">
                                <h5 class="card-header-title">User Refunds</h5>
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
                                              id="searchInput" 
                                              placeholder="Search User Name"
                                              value="<?php echo isset($_GET['search']) ? $_GET['search'] : ''; ?>">
                                            <button class="btn border-0 px-3 py-0 position-absolute top-50 end-0 translate-middle-y" type="submit">
                                                <i class="fas fa-search fs-6"></i>
                                            </button>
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
                                        <thead class="table-light text-center">
                                            <tr>
                                                <th scope="col" class="border-0 rounded-start">Booking Id</th>
                                                <th scope="col" class="border-0">User Name</th>
                                                <th scope="col" class="border-0">Email</th>
                                                <th scope="col" class="border-0">Description</th>
                                                <th scope="col" class="border-0">cancellation Reason</th>
                                                <th scope="col" class="border-0">Check Details</th>

                                            </tr>
                                        
                                        </thead>

<tbody id="refundTable">
                                        <?php
                                        include "../db.php";

                                        // Define the number of records per page
                                        $recordsPerPage = 10; // Display 10 entries per page

                                        // Retrieve the page number from the URL or set it to 1 if not present
                                        $page = isset($_GET['page']) && is_numeric($_GET['page']) ? intval($_GET['page']) : 1;

                                        // Calculate the offset for the SQL query
                                        $offset = ($page - 1) * $recordsPerPage;

                                        // Correct SQL query with LIMIT and OFFSET for pagination
                                        $search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
                                        $searchFilter = "";
                                        if (!empty($search)) {
                                            $searchFilter = " AND c.username LIKE '%$search%'";
                                        }

                                        $agent_id = $_SESSION['agent_id'];

$sql = "SELECT c.bookingid,
               c.username,
               c.email,
               c.description,
               c.cancellation_reason
        FROM cancel c
        JOIN billing_details b ON c.bookingid = b.id
        WHERE b.driver_booking_id = '$agent_id'
        $searchFilter
        ORDER BY c.bookingid DESC
        LIMIT $offset, $recordsPerPage";
                                        $result = mysqli_query($conn, $sql);

                                        if ($result && mysqli_num_rows($result) > 0) {
                                            while ($row = mysqli_fetch_assoc($result)) {
                                                $bookingid = $row['bookingid'];
                                                $username = $row['username'];
                                                $email = $row['email'];
                                                $description = $row['description'];
                                                $cancellationReason = $row['cancellation_reason'];

                                                echo '<tr class="text-center">
            <td>
                <h6 class="mb-0">' . $bookingid . '</h6>
            </td>
            <td>
                <small class="d-block d-lg-none">User Name:</small>
                <h6 class="mb-0">' . $username . '</h6>
            </td>
            <td>
                <small class="d-block d-lg-none">Email:</small>
                <h6 class="mb-0 fw-light">' . $email . '</h6>
            </td>
            <td>
                <small class="d-block d-lg-none">Description:</small>
                <div class="mb-0 fw-light">' . $description . '</div>
            </td>
            <td>
                <small class="d-block d-lg-none">Cancellation Reason:</small>
                <div class="mb-0 fw-light">' . $cancellationReason . '</div>
            </td>
            <td>
                <a href="refund-details?refundId=' . $bookingid . '" class="btn btn-sm btn-light mb-0">View</a>
            </td>
        </tr>';
                                            }
                                        } else {
                                            echo '<tr><td colspan="6">No records found</td></tr>';
                                        }

                                        // Count total number of records
                                        // $totalRecordsSql = "SELECT COUNT(*) AS totalRecords FROM cancel WHERE username LIKE '%$search%'";
                                        $totalRecordsSql = "SELECT COUNT(*) AS totalRecords
                    FROM cancel c
                    JOIN billing_details b ON c.bookingid = b.id
                    WHERE b.driver_booking_id = '$agent_id'
                    $searchFilter";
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
                                    <p class="mb-sm-0 text-center text-sm-start">
                                        Showing <?php echo $offset + 1; ?> to <?php echo min(($offset + mysqli_num_rows($result)), $totalRecords); ?> of <?php echo $totalRecords; ?> entries
                                    </p>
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

</body>


</html>