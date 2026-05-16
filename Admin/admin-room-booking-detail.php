<?php

session_start();

?>
<!DOCTYPE html>
<html lang="en">


<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Admin Room-Bookings-Detailes | BookYourTrips</title>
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
    <link rel="stylesheet" type="text/css" href="../assets/vendor/glightbox/css/glightbox.css">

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
        include "../db.php";

        if (isset($_GET['agentid']) && isset($_GET['hotelid']) && isset($_GET['roomid'])) {
            // Sanitize input to prevent SQL injection
            $agentid = intval($_GET['agentid']);
            $hotelid = intval($_GET['hotelid']);
            $roomid = intval($_GET['roomid']);

            // Query to fetch hotel details and hotel name
            $sql = "SELECT hd.*, hn.* 
            FROM hoteldetails hd
            JOIN hotelnew hn ON hd.agentid = hn.agentid AND hd.hotelId = hn.hotelId
            WHERE hd.agentid = $agentid AND hd.hotelId = $hotelid AND hd.hotelDetailId = $roomid";

            $result = mysqli_query($conn, $sql);

            if ($result && mysqli_num_rows($result) > 0) {
                $row = mysqli_fetch_assoc($result);

                $street = htmlspecialchars($row['street']);
                $shrtdes = htmlspecialchars($row['shortdesc']);
                $city = htmlspecialchars($row['city']);
                $pin = htmlspecialchars($row['postalnumber']);
                $hotelname = htmlspecialchars($row['hotelname']);
                $roomName = htmlspecialchars($row['roomname']);
                $roomNo = htmlspecialchars($row['roomno']);

                $price = htmlspecialchars($row['price']);
                $floorno=htmlspecialchars($row['floor']);
                $imagesArray = explode(',', $row['img']);

                // Query to fetch reviews
                $sql1 = "SELECT * FROM review_table WHERE agentid = $agentid AND hotelId = $hotelid";
                $result1 = mysqli_query($conn, $sql1);

                if ($result1 && mysqli_num_rows($result1) > 0) {
                    $row1 = mysqli_fetch_assoc($result1);
                    $rating = htmlspecialchars($row1['rating']);
                } else {
                    $rating = "No rating available";
                }
            } else {
                // Handle case where no results are found
                echo "No results found for the specified criteria.";
                exit();
            }

            // Close the database connection
            mysqli_close($conn);
        } else {
            echo "Invalid request.";
            exit();
        }
        ?>

        <!-- Page main content START -->
        <div class="page-content-wrapper p-xxl-4">

            <!-- Title -->
            <div class="row">
                <div class="col-12 mb-4 mb-sm-5">
                    <div class="d-sm-flex justify-content-between align-items-center">
                        <h1 class="h3 mb-2 mb-sm-0"><?php echo $roomName;?></h1>

                    </div>
                </div>
            </div>

            <!-- Booking detail START -->
            <div class="row g-4 g-xl-5">
                <!-- Image -->
                <div class="col-xxl-6">
                    <div class="row g-2 g-sm-4">
                        <div class="col-6">
                            <a data-glightbox data-gallery="gallery" href="../assets/images/Hotelimages/<?php echo $imagesArray[0];?>">
                                <div class="card card-element-hover card-overlay-hover overflow-hidden">
                                    <!-- Image -->
                                    <img src="../assets/images/Hotelimages/<?php echo $imagesArray[0];?>" class="rounded-3" alt="">
                                    <!-- Full screen button -->
                                    <div class="hover-element w-100 h-100">
                                        <i class="bi bi-fullscreen fs-6 text-white position-absolute top-50 start-50 translate-middle bg-dark rounded-1 p-2 lh-1"></i>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="col-6">
                            <a data-glightbox data-gallery="gallery" href="../assets/images/Hotelimages/<?php echo $imagesArray[1];?>">
                                <div class="card card-element-hover card-overlay-hover overflow-hidden">
                                    <!-- Image -->
                                    <img src="../assets/images/Hotelimages/<?php echo $imagesArray[1];?>" class="rounded-3" alt="">
                                    <!-- Full screen button -->
                                    <div class="hover-element w-100 h-100">
                                        <i class="bi bi-fullscreen fs-6 text-white position-absolute top-50 start-50 translate-middle bg-dark rounded-1 p-2 lh-1"></i>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="col-6">
                            <a data-glightbox data-gallery="gallery" href="../assets/images/Hotelimages/<?php echo $imagesArray[2];?>">
                                <div class="card card-element-hover card-overlay-hover overflow-hidden">
                                    <!-- Image -->
                                    <img src="../assets/images/Hotelimages/<?php echo $imagesArray[2];?>" class="rounded-3" alt="">
                                    <!-- Full screen button -->
                                    <div class="hover-element w-100 h-100">
                                        <i class="bi bi-fullscreen fs-6 text-white position-absolute top-50 start-50 translate-middle bg-dark rounded-1 p-2 lh-1"></i>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="col-6">
                            <a data-glightbox data-gallery="gallery" href="../assets/images/Hotelimages/<?php echo $imagesArray[3];?>">
                                <div class="card card-element-hover card-overlay-hover overflow-hidden">
                                    <!-- Image -->
                                    <img src="../assets/images/Hotelimages/<?php echo $imagesArray[3];?>" class="rounded-3" alt="">
                                    <!-- Full screen button -->
                                    <div class="hover-element w-100 h-100">
                                        <i class="bi bi-fullscreen fs-6 text-white position-absolute top-50 start-50 translate-middle bg-dark rounded-1 p-2 lh-1"></i>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Content -->
                <div class="col-xxl-6">
                    <h4><span class="fw-light">Hotel: </span><?php echo $hotelname;?></h4>
                    <p class="fw-bold"><i class="bi bi-geo-alt me-2"></i><?php echo $street.','.$city.'-'.$pin ;?></p>

                    <p class="mb-4"><?php echo $shrtdes;?></p>

                    <!-- Feature -->
                    <div class="row g-4">
                        <div class="col-sm-6 col-md-4">
                            <div class="d-flex align-items-center">
                                <div class="icon-lg bg-primary bg-opacity-10 text-primary rounded-2"><i class="fa-solid fa-bed"></i></div>
                                <div class="ms-2">
                                    <small>Type</small>
                                    <h6 class="mb-0 mt-1">King Suit</h6>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6 col-md-4">
                            <div class="d-flex align-items-center">
                                <div class="icon-lg bg-primary bg-opacity-10 text-primary rounded-2"><i class="fa-solid fa-arrow-right-arrow-left"></i></div>
                                <div class="ms-2">
                                    <small>Side</small>
                                    <h6 class="mb-0 mt-1">Left Side</h6>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6 col-md-4">
                            <div class="d-flex align-items-center">
                                <div class="icon-lg bg-primary bg-opacity-10 text-primary rounded-2"><i class="fa-solid fa-stairs"></i></div>
                                <div class="ms-2">
                                    <small>Floor</small>
                                    <h6 class="mb-0 mt-1"><?php echo $floorno;?> Floor </h6>
                                </div>
                            </div>
                        </div>

                        <!-- <div class="col-sm-6 col-md-4">
                            <div class="d-flex align-items-center">
                                <div class="icon-lg bg-primary bg-opacity-10 text-primary rounded-2"><i class="fa-solid fa-mountain-sun"></i></div>
                                <div class="ms-2">
                                    <small>View</small>
                                    <h6 class="mb-0 mt-1">Sea View</h6>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6 col-md-4">
                            <div class="d-flex align-items-center">
                                <div class="icon-lg bg-primary bg-opacity-10 text-primary rounded-2"><i class="fa-regular fa-clone"></i></div>
                                <div class="ms-2">
                                    <small>Size</small>
                                    <h6 class="mb-0 mt-1">250 Sqft</h6>
                                </div>
                            </div>
                        </div> -->
                    </div>

                    <!-- Booking info -->

                </div>
            </div>
            <!-- Booking detail END -->

            <!-- Booking table START -->
            <div class="card shadow mt-5">
                <!-- Card header START -->
                <div class="card-header border-bottom">
                    <h5 class="card-header-title">Bookings</h5>
                </div>
                <!-- Card header END -->

                <!-- Card body START -->
                <div class="card-body">
                    <!-- Search and select START -->
                    <div class="row g-3 align-items-center justify-content-between mb-3">
                        <!-- Search -->
                        <!-- <div class="col-md-8">
                            <form class="rounded position-relative">
                                <input class="form-control pe-5" type="search" placeholder="Search" aria-label="Search">
                                <button class="btn border-0 px-3 py-0 position-absolute top-50 end-0 translate-middle-y" type="submit"><i class="fas fa-search fs-6"></i></button>
                            </form>
                        </div> -->

                        <!-- Select option -->
                        <div class="col-md-3">
                            <!-- Short by filter -->
                            <!-- <form>
                                <select class="form-select js-choice" aria-label=".form-select-sm">
                                    <option value="">Sort by</option>
                                    <option>Free</option>
                                    <option>Newest</option>
                                    <option>Oldest</option>
                                </select>
                            </form> -->
                        </div>
                    </div>
                    <!-- Search and select END -->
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
        var url = window.location.pathname + '?agentid=<?php echo $agentid; ?>&hotelid=<?php echo $hotelid; ?>&roomid=<?php echo $roomid; ?>';
        if (status !== '') {
            url += '&status=' + status;
        }
        window.location.href = url;
    }
</script>
                    <!-- Card body START -->
 
<?php
include('../db.php');

$limit = 4;
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$agentid = intval($_GET['agentid']);
$hotelid = intval($_GET['hotelid']);
$roomid = intval($_GET['roomid']);

// Initialize $status variable
$status = '';

// Check if status parameter is set
if (isset($_GET['status'])) {
    $status = $_GET['status'];
}

$offset = ($page - 1) * $limit;

// Build SQL query without the status filter
$sql = "SELECT * FROM bookings 
        WHERE agentid = $agentid AND hotelid = $hotelid AND hotelDetailId = $roomid ";

// Check if status is not empty and add status filter
if (!empty($status) && $status !== 'All Status') {
    $sql .= " AND status = '$status'";
}

$sql .= " LIMIT $limit OFFSET $offset";
$result = $conn->query($sql);

$count_sql = "SELECT COUNT(*) AS total_Booked FROM bookings WHERE agentid = $agentid AND hotelid = $hotelid AND hotelDetailId = $roomid";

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
                                <a href="admin-room-user-detail.php?bookingid=' . $row['bookingid'] . '&userid='.$row['userid'].'" class="btn btn-sm btn-primary-soft">View</a>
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
                    <?php if ($page > 1) : ?>
                        <li class="page-item">
                            <a class="page-link" href="?page=<?php echo $page - 1; ?>&agentid=<?php echo $agentid; ?>&hotelid=<?php echo $hotelid; ?>&roomid=<?php echo $roomid; ?>&status=<?php echo htmlspecialchars($status, ENT_QUOTES, 'UTF-8'); ?>" tabindex="-1">Prev</a>
                        </li>
                    <?php endif; ?>
                    <?php for ($i = 1; $i <= $total_pages; $i++) : ?>
                        <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
                            <a class="page-link" href="?page=<?php echo $i; ?>&agentid=<?php echo $agentid; ?>&hotelid=<?php echo $hotelid; ?>&roomid=<?php echo $roomid; ?>&status=<?php echo htmlspecialchars($status, ENT_QUOTES, 'UTF-8'); ?>"><?php echo $i; ?></a>
                        </li>
                    <?php endfor; ?>
                    <?php if ($page < $total_pages) : ?>
                        <li class="page-item">
                            <a class="page-link" href="?page=<?php echo $page + 1; ?>&agentid=<?php echo $agentid; ?>&hotelid=<?php echo $hotelid; ?>&roomid=<?php echo $roomid; ?>&status=<?php echo htmlspecialchars($status, ENT_QUOTES, 'UTF-8'); ?>">Next</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </div>
</div>









                </div>
                <!-- Booking table END -->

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
<script src="../assets/vendor/glightbox/js/glightbox.js"></script>

<!-- ThemeFunctions -->
<script src="../assets/js/functions.js"></script>

</body>


</html>