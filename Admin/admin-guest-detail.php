<?php

session_start();

?>
<!DOCTYPE html>
<html lang="en">


<head>
<meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Admin Guest-detail | BookYourTrips</title>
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
    <style>
        .email-address {
            /* Allow word wrapping */
            word-break: break-all !important;
            overflow-wrap: anywhere !important;
        }

    </style>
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
        <!-- Top bar END -->
        <?php
        include '../db.php';

        // Check if userid is set in the URL
        if(isset($_GET['userid'])) {
            $userid = $_GET['userid'];

            // Fetch guest details based on userid
            $sql = "SELECT * FROM register WHERE userid = $userid";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                $row = $result->fetch_assoc();
                $firstname = $row["firstname"];
                $lastname = $row["lastname"];
                $email = $row["email"];
                $mobile = $row["mobile"];
                $location = $row["location"];
                $country = $row["country"];
                // You can fetch other details as needed
            } else {
                // Guest not found
                echo "Guest not found";
                exit;
            }
        } else {
            // userid parameter not set in the URL
            echo "User ID not provided";
            exit;
        }
        ?>

        <!-- Page main content START -->
        <div class="page-content-wrapper p-xxl-4">



            <div class="row g-4 mb-5">
                <!-- Agent info START -->
                <div class="col-md-4 col-xxl-3">
                    <div class="card bg-light">
                        <!-- Dropdown button -->

                        <!-- Card body -->
                        <div class="card-body text-center">
                            <!-- Avatar Image -->
                            <div class="d-flex align-items-center mb-3">
    <!-- Avatar -->
    <?php if (!empty($row["image"])): ?>
        <img class="rounded-circle flex-shrink-0 me-2" 
             src="../assets/images/user/<?php echo $row["image"]; ?>" 
             alt="avatar" 
             style="width:50px; height:50px;">
    <?php else: ?>
        <?php $initials = strtoupper(substr($firstname, 0, 1) . substr($lastname, 0, 1)); ?>
        <div class="rounded-circle bg-secondary text-white d-flex align-items-center justify-content-center flex-shrink-0 me-2" 
             style="width:50px; height:50px;">
            <?php echo $initials; ?>
        </div>
    <?php endif; ?>

    <!-- Name -->
    <span class="fw-light text-truncate" style="white-space: nowrap;">
        <?php echo htmlspecialchars($row["firstname"]) . ' ' . htmlspecialchars($row["lastname"]); ?>
    </span>
</div>
                            <!-- Title -->
                            <h5 class="mb-2"></h5>

                        </div>
                        <!-- Card footer -->
                        <div class="card-footer bg-light border-top">
                            <h6 class="mb-3">Contact Details</h6>
                            <!-- Email id -->
                            <div class="d-flex align-items-center mb-3">
                                <div class="icon-md bg-mode h6 mb-0 rounded-circle flex-shrink-0"><i class="bi bi-envelope-fill"></i></div>
                                <div class="ms-2">
    <small>Email id:</small><br>
    <span class="fw-normal small email-address"><?php echo htmlspecialchars($email); ?></span>
</div>
                            </div>

                            <!-- Phone -->
                            <div class="d-flex align-items-center mb-3">
                                <div class="icon-md bg-mode h6 mb-0 rounded-circle flex-shrink-0"><i class="bi bi-telephone-fill"></i></div>
                                <div class="ms-2">
                                    <small>Phone</small>
                                    <h6 class="fw-normal small mb-0"><?php echo $mobile; ?></h6>
                                </div>
                            </div>

                            <!-- Phone -->
                            <div class="d-flex align-items-center mb-3">
                                <div class="icon-md bg-mode h6 mb-0 rounded-circle flex-shrink-0"><i class="bi bi-geo-alt-fill"></i></div>
                                <div class="ms-2">
                                    <small>Location</small>
                                    <h6 class="fw-normal small mb-0"><?php echo $location; ?></h6>
                                </div>
                            </div>

                            <!-- Skype -->
                            <div class="d-flex align-items-center">
                                <div class="icon-md bg-mode h6 mb-0 rounded-circle flex-shrink-0"><i class="bi bi-globe"></i></div>
                                <div class="ms-2">
                                    <small>Country</small>
                                    <h6 class="fw-normal small mb-0"><?php echo $country; ?></h6>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
                <!-- Agent info END -->

                <div class="col-md-8 col-xxl-9">
                    <!-- Personal info START -->
                    <div class="card shadow">
                        <!-- Card header -->
                        <div class="card-header border-bottom">
                            <h5 class="mb-0">Personal Information</h5>
                        </div>
                        <!-- Card body -->
                        <div class="card-body">
                            <div class="row">
                                <!-- Information item -->
                                <div class="col-md-6">
                                    <ul class="list-group list-group-borderless">
                                        <li class="list-group-item mb-3">
                                            <span>User ID:</span>
                                            <span class="h6 fw-normal ms-1 mb-0"><?php echo $row['userid']; ?></span>
                                        </li>
                                        <li class="list-group-item mb-3">
                                            <span>First Name:</span>
                                            <span class="h6 fw-normal ms-1 mb-0"><?php echo $row['firstname']; ?></span>
                                        </li>
                                        <li class="list-group-item mb-3">
                                            <span>Last Name:</span>
                                            <span class="h6 fw-normal ms-1 mb-0"><?php echo $row['lastname']; ?></span>
                                        </li>
                                        <li class="list-group-item mb-3">
                                            <span>Mobile Number:</span>
                                            <span class="h6 fw-normal ms-1 mb-0"><?php echo $row['mobile']; ?></span>
                                        </li>
                                        <li class="list-group-item mb-3">
                                            <span>Date of Birth:</span>
                                            <span class="h6 fw-normal ms-1 mb-0"><?php echo $row['dob']; ?></span>
                                        </li>
                                    </ul>
                                </div>
                                <!-- Information item -->
                                <div class="col-md-6">
                                    <ul class="list-group list-group-borderless">
                                        <li class="list-group-item mb-3">
                                            <span>Email ID:</span>
                                            <span class="h6 fw-normal ms-1 mb-0 email-address"><?php echo $row['email']; ?></span>
                                        </li>
                                        <li class="list-group-item mb-3">
                                            <span>Gender:</span>
                                            <span class="h6 fw-normal ms-1 mb-0"><?php echo $row['gender']; ?></span>
                                        </li>
                                        <li class="list-group-item mb-3">
                                            <span>Location:</span>
                                            <span class="h6 fw-normal ms-1 mb-0"><?php echo $row['location']; ?></span>
                                        </li>
                                        <li class="list-group-item mb-3">
                                            <span>Created At:</span>
                                            <span class="h6 fw-normal ms-1 mb-0"><?php echo $row['created_at']; ?></span>
                                        </li>
                                    </ul>
                                </div>
                                <!-- Information item -->
                                <div class="col-12">
                                    <ul class="list-group list-group-borderless">
                                        <!-- <li class="list-group-item">
                                            <span>About Info:</span>
                                            <p class="h6 fw-normal mb-0"><?php echo $row['aboutinfo']; ?></p>
                                        </li> -->
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div> <!-- Row END -->

                    <!-- Hotel list START -->

                    <!-- Hotel list END -->
                </div>
                <!-- Page main content END -->
            </div>
            <!-- Page content END -->
            <div class="card shadow mt-5">
    <!-- Card header START -->
    <div class="card-header border-bottom">
        <h5 class="card-header-title">Bookings</h5>
    </div>
    <!-- Card header END -->

    <div class="card-body">
    <!-- Dropdown for status filter -->
    <form>
    <select class="form-select js-choice" aria-label=".form-select-sm" onchange="filterByStatus(this)">
        <option value="">All Guests</option>
        <option value="Pending" <?php echo isset($_GET['status']) && $_GET['status'] == 'Pending' ? 'selected' : ''; ?>>Pending</option>
        <option value="booked" <?php echo isset($_GET['status']) && $_GET['status'] == 'booked' ? 'selected' : ''; ?>>Booked</option>
        <option value="Cancelled" <?php echo isset($_GET['status']) && $_GET['status'] == 'Cancelled' ? 'selected' : ''; ?>>Cancelled</option>
        <option value="Cancel" <?php echo isset($_GET['status']) && $_GET['status'] == 'Cancel' ? 'selected' : ''?>>Cancel</option>
        <option value="Rejected" <?php echo isset($_GET['status']) && $_GET['status'] == 'Rejected' ? 'selected' : ''?>>Rejected</option>

                    </select>
    </form>
</div>

<!-- Pagination and content -->
<!-- Your existing HTML code -->
<script>
// JavaScript function to handle status filter change
function filterByStatus(select) {
    var status = select.value;
    var url = window.location.pathname + '?userid=<?php echo $userid; ?>';
    if (status !== '') {
        url += '&status=' + encodeURIComponent(status); // Encoding the status parameter
    }
    window.location.href = url;
}
</script>
                    <!-- Card body START -->
 
<?php
include('../db.php');
$userid = isset($_GET['userid']) ? intval($_GET['userid']) : 0;
$limit = 4;
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;

// Initialize $status variable
$status = '';

// Check if status parameter is set
if (isset($_GET['status'])) {
    $status = $_GET['status'];
}

$offset = ($page - 1) * $limit;

// Build SQL query without the status filter
$sql = "SELECT * FROM bookings WHERE userid = $userid";

// Check if status is not empty and add status filter
if (!empty($status) && $status !== 'All Status') {
    $sql .= " AND status = '$status'";
}

$sql .= " LIMIT $limit OFFSET $offset";
$result = $conn->query($sql);
$count_sql = "SELECT COUNT(*) AS total_Booked FROM bookings WHERE userid = $userid";

// No need to add status filter if all status is selected
if (!empty($status) && $status !== 'All Status') {
    $count_sql .= " AND status = '$status'";
}

$count_result = $conn->query($count_sql);
$count_row = $count_result->fetch_assoc();
$total_Booked = $count_row['total_Booked'];

$total_pages = ceil($total_Booked / $limit);

$prev_page = ($page > 1) ? ($page - 1) : 1;
$next_page = ($page < $total_pages) ? ($page + 1) : $total_pages;
?>

<div class="table-responsive border-0">
    <div class="card-body">
        <div class="table-responsive border-0">
            <table class="table align-middle p-4 mb-0 table-hover table-shrink">
                <thead class="table-light">
                    <tr>
                        <th scope="col" class="border-0 rounded-start">B.No</th>
                        <th scope="col" class="border-0">Hotel image</th>
                        <th scope="col" class="border-0">Room Name</th>
                        <th scope="col" class="border-0">Check-in Date</th>
                        <th scope="col" class="border-0">Check-out Date</th>
                        <th scope="col" class="border-0">status</th>
                        <th scope="col" class="border-0 rounded-end">Action</th>
                    </tr>
                </thead>
                <tbody class="border-top-0">
                <?php
                                if ($result->num_rows > 0) {
                                    while ($row = $result->fetch_assoc()) {

                                        $roomname = htmlspecialchars($row["roomname"]);

                                        $truncatedroomname = strlen($roomname) > 20 ? substr($roomname, 0, 20) . '...' : $roomname;
                                        echo '<tr>
                            <td><h6 class="mb-0">BS' . $row["bookingid"] . '</h6></td>
                            <td><img src="../assets/images/Hotelimages/' . htmlspecialchars($row["hotelimg"]) . '" alt="Hotel Image" style="max-width: 100px; max-height: 100px;"></td>
                            <td><h6 class="mb-0" style="max-width: 200px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">' . $truncatedroomname . '</h6></td>
                            <td>' . htmlspecialchars($row["checkindate"]) . '</td>
                            <td>' . htmlspecialchars($row["checkoutdate"]) . '</td> ';
                                        if(htmlspecialchars($row["status"]=="Booked")){
                                            echo '<td><h5 class="badge bg-success bg-opacity-10 text-success">' . htmlspecialchars($row["status"]) . '</h5></td>';
                                        }             else if(htmlspecialchars($row["status"]=="Cancelled")||htmlspecialchars($row["status"]=="Rejected")){
                                            echo '<td><h5 class="badge bg-danger bg-opacity-10 text-danger">' . htmlspecialchars($row["status"]) . '</h5></td>';
                                        }
                                        else {
                                            echo '<td><h5 class="badge bg-warning bg-opacity-10 text-warning">' . htmlspecialchars($row["status"]) . '</h5></td>';
                                        }
                                        echo '<td>
                                        <a href="admin-guestroom-detail.php?bookingid=' . htmlspecialchars($row['bookingid']) . '&userid=' . htmlspecialchars($row['userid']) .  '&hotelid=' . htmlspecialchars($row['hotelid']) . '" class="btn btn-sm btn-primary-soft">View</a>
                                    </td>
                        </tr>';
                                    }
                                } else {
                                    echo '<tr><td colspan="7" class="text-center">No pending bookings found.</td></tr>';
                                }
                                ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Card footer START -->
                    <div class="card-footer pt-0">
    <!-- Pagination and content -->
    <div class="card-footer pt-0">
        <!-- Pagination and content -->
        <div class="d-sm-flex justify-content-sm-between align-items-sm-center">
            <!-- Content -->
            <p class="mb-sm-0 text-center text-sm-start">
                Showing <?php echo (($page - 1) * $limit) + 1; ?> to <?php echo min($page * $limit, $total_Booked); ?> of <?php echo $total_Booked; ?> entries
            </p>
            <!-- Pagination -->
            <nav class="mb-sm-0 d-flex justify-content-center" aria-label="navigation">
    <ul class="pagination pagination-sm pagination-primary-soft mb-0">
        <?php
        $visiblePages = 2; // Number of pages to show around current page
        $status = isset($_GET['status']) ? htmlspecialchars($_GET['status'], ENT_QUOTES, 'UTF-8') : '';
        $queryParams = "&userid=$userid" . ($status ? "&status=$status" : "");
        ?>

        <!-- Prev button -->
        <?php if ($page > 1) : ?>
            <li class="page-item">
                <a class="page-link" href="?page=<?php echo $page - 1 . $queryParams; ?>" tabindex="-1">Prev</a>
            </li>
        <?php else : ?>
            <li class="page-item disabled">
                <a class="page-link" href="#" tabindex="-1">Prev</a>
            </li>
        <?php endif; ?>

        <?php
        // Show first page
        if ($page > $visiblePages + 1) {
            echo '<li class="page-item"><a class="page-link" href="?page=1' . $queryParams . '">1</a></li>';
            if ($page > $visiblePages + 2) {
                echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
            }
        }

        // Pages around current page
        $start = max(1, $page - $visiblePages);
        $end = min($total_pages, $page + $visiblePages);

        for ($i = $start; $i <= $end; $i++) {
            $active = ($i == $page) ? 'active' : '';
            echo '<li class="page-item ' . $active . '"><a class="page-link" href="?page=' . $i . $queryParams . '">' . $i . '</a></li>';
        }

        // Show last page
        if ($page < $total_pages - $visiblePages) {
            if ($page < $total_pages - $visiblePages - 1) {
                echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
            }
            echo '<li class="page-item"><a class="page-link" href="?page=' . $total_pages . $queryParams . '">' . $total_pages . '</a></li>';
        }
        ?>

        <!-- Next button -->
        <?php if ($page < $total_pages) : ?>
            <li class="page-item">
                <a class="page-link" href="?page=<?php echo $page + 1 . $queryParams; ?>">Next</a>
            </li>
        <?php else : ?>
            <li class="page-item disabled">
                <a class="page-link" href="#">Next</a>
            </li>
        <?php endif; ?>
    </ul>
</nav>
        </div>
    </div>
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

</body>


</html>