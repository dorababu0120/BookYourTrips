<?php

session_start();

?>
<!DOCTYPE html>
<html lang="en">


<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Admin Room-List | BookYourTrips</title>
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

        <!-- Page main content START -->
        <div class="page-content-wrapper p-xxl-4">

            <!-- Title -->
            <div class="row">
                <div class="col-12 mb-4 mb-sm-5">
                    <div class="d-sm-flex justify-content-between align-items-center">
                        <h1 class="h3 mb-3 mb-sm-0">Hotel Room List</h1>
                        <!-- <div class="d-grid"><a href="#" class="btn btn-primary mb-0"><i class="bi bi-filetype-pdf me-2"></i>Generate Report</a> </div> -->
                    </div>
                </div>
            </div>

            <!-- Search and select START -->
            <div class="row g-3 align-items-center justify-content-between mb-5">
                <!-- Search -->
                <div class="col-md-8">
                    <!-- <form class="rounded position-relative">
                        <input class="form-control pe-5" type="search" placeholder="Search" aria-label="Search">
                        <button class="btn border-0 px-3 py-0 position-absolute top-50 end-0 translate-middle-y" type="submit"><i class="fas fa-search fs-6"></i></button>
                    </form> -->
                </div>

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

            <!-- agent list START -->
            <div class="row g-4">
                <!-- Card item -->
               <?php
include "../db.php";

if (isset($_GET['agentid']) && isset($_GET['hotelid'])) {

    $agentid = mysqli_real_escape_string($conn, $_GET['agentid']);
    $hotelid = mysqli_real_escape_string($conn, $_GET['hotelid']);

    $records_per_page = 8;
    $current_page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    $offset = ($current_page - 1) * $records_per_page;

    // Total records
    $total_sql = "SELECT COUNT(*) as total FROM hoteldetails 
                  WHERE agentid='$agentid' AND hotelId='$hotelid'";

    $total_result = mysqli_query($conn, $total_sql);
    $total_row = mysqli_fetch_assoc($total_result);
    $total_records = $total_row['total'];
    $total_pages = ceil($total_records / $records_per_page);

    // Get average rating
    $rating_sql = "SELECT AVG(rating) as rating 
                   FROM review_table 
                   WHERE agentid='$agentid' AND hotelId='$hotelid'";

    $rating_result = mysqli_query($conn, $rating_sql);

    if ($rating_result && mysqli_num_rows($rating_result) > 0) {
        $rating_row = mysqli_fetch_assoc($rating_result);
        $rating = round($rating_row['rating'],1) ?? 0;
    } else {
        $rating = 0;
    }

    // Fetch room list
    $sql = "SELECT * FROM hoteldetails 
            WHERE agentid='$agentid' AND hotelId='$hotelid'
            LIMIT $offset, $records_per_page";

    $result = mysqli_query($conn, $sql);

    if ($result) {

        while ($row = mysqli_fetch_assoc($result)) {

            $roomid = htmlspecialchars($row['hotelDetailId']);
            $roomName = htmlspecialchars($row['roomname']);
            $roomNo = htmlspecialchars($row['roomno']);
            $floorno = htmlspecialchars($row['floor']);
            $price = htmlspecialchars($row['price']);

            $imagesArray = explode(',', $row['img']);
            $firstImage = $imagesArray[0] ?? "default.jpg";

            echo '
            <div class="col-md-6 col-lg-4 col-xxl-3">
                <div class="card border h-100">

                    <div class="card-body text-center pb-0">

                        <div class="avatar avatar-xl flex-shrink-0 mb-3">
                            <img class="avatar-img rounded-circle" 
                            src="../assets/images/Hotelimages/'.$firstImage.'" 
                            alt="room image">
                        </div>

                        <h5 class="mb-1">'.$roomName.'</h5>

                        <small>
                        <i class="bi bi-geo-alt me-1"></i>
                        '.$roomNo.' - '.$floorno.' Floor
                        </small>

                        <div class="d-flex justify-content-between mt-3">

                            <h6 class="mb-0 small">
                            <span style="color:#FFD700;font-weight:bold;">Price :</span>
                            ₹'.$price.'
                            </h6>

                            <h6 class="mb-0 small">
                            '.$rating.'
                            <i class="fa-solid fa-star text-warning ms-1"></i>
                            </h6>

                        </div>
                    </div>

                    <div class="card-footer d-flex gap-3 align-items-center">

                        <a href="admin-room-booking-detail?agentid='.$agentid.'&hotelid='.$hotelid.'&roomid='.$roomid.'" 
                        class="btn btn-sm btn-primary-soft mb-0 w-100">
                        View detail
                        </a>

                    </div>
                </div>
            </div>';
        }

    } else {
        echo "Error: " . mysqli_error($conn);
    }

} else {
    echo "Agent ID or Hotel ID missing.";
}

mysqli_close($conn);
?>
                <!-- Card item -->

            </div>
            <!-- agent list END -->

            <!-- Pagination START -->
            <div class="d-sm-flex justify-content-sm-between align-items-sm-center mt-4">
                <!-- Content -->
                <p class="mb-sm-0 text-center text-sm-start">
                    Showing <?php echo ($offset + 1); ?> to <?php echo min($offset + $records_per_page, $total_records); ?> of <?php echo $total_records; ?> entries
                </p>
                <!-- Pagination -->
                <nav class="mb-sm-0 d-flex justify-content-center" aria-label="navigation">
                    <ul class="pagination pagination-sm pagination-primary-soft mb-0">
                        <?php if ($current_page > 1): ?>
                            <li class="page-item">
                                <a class="page-link" href="?page=<?php echo ($current_page - 1); ?>" tabindex="-1">Prev</a>
                            </li>
                        <?php else: ?>
                            <li class="page-item disabled">
                                <a class="page-link" href="#" tabindex="-1">Prev</a>
                            </li>
                        <?php endif; ?>

                        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                            <li class="page-item <?php echo ($i == $current_page) ? 'active' : ''; ?>">
                                <a class="page-link" href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                            </li>
                        <?php endfor; ?>

                        <?php if ($current_page < $total_pages): ?>
                            <li class="page-item">
                                <a class="page-link" href="?page=<?php echo ($current_page + 1); ?>">Next</a>
                            </li>
                        <?php else: ?>
                            <li class="page-item disabled">
                                <a class="page-link" href="#">Next</a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </nav>
            </div>
            <!-- Pagination END -->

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

</body>


</html>