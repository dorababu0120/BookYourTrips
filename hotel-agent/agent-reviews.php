<?php

session_start();
include('../db.php');

if (!isset($_SESSION['agentemail'])) {
    header("Location: agent-sign-in");
    exit();
}

$username = $_SESSION['agentemail'];

// Retrieve agent details including agentid
$result = mysqli_query($conn, "SELECT * FROM agentlogin WHERE agentemail = '$username'");
$userDetails = mysqli_fetch_assoc($result);

// Check if agent details were found
if (!$userDetails) {
    // Handle the case where agent details are not found
    echo "Agent details not found.";
    exit();
}

// Extract agentid from the user details
$agentid = $userDetails['agentid'];

// Set the agentid session variable
$_SESSION['agentid'] = $agentid;

?>

<!DOCTYPE html>
<html lang="en">


<head>
<meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Agent Reviews | BookYourTrips</title>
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

        const setTheme = function (theme) {
            if (theme === 'auto' && window.matchMedia('(prefers-color-scheme: dark)').matches) {
                document.documentElement.setAttribute('data-bs-theme', 'dark')
            } else {
                document.documentElement.setAttribute('data-bs-theme', theme)
            }
        }

        setTheme(getPreferredTheme())

        window.addEventListener('DOMContentLoaded', () => {
            var el = document.querySelector('.theme-icon-active');
            if(el != 'undefined' && el != null) {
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
    <link rel="stylesheet" type="text/css" href="../assets/vendor/choices/css/choices.min.css">
    <link rel="stylesheet" type="text/css" href="../assets/vendor/glightbox/css/glightbox.css">

    <!-- Theme CSS -->
    <link rel="stylesheet" type="text/css" href="../assets/css/style.css">

</head>

<body>

<!-- Header START -->
<header class="navbar-light header-sticky">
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
                    <h1 class="fs-4 mb-0"><i class="bi bi-star fa-fw me-1"></i>Reviews</h1>
                </div>
            </div>
            <!-- Title END -->
            <!-- Counter START -->
            <div class="row">
                <div class="col-12">
                    <div class="card border h-100">
                        <!-- Card header -->
                        <div class="card-header border-bottom">
                            <h5 class="card-header-title">Review Metrics</h5>
                        </div>

                        <!-- Card body START -->
                        <div class="card-body">
                            <div class="row g-4">
                                <?php
                                include('../db.php');

                                // Assuming the agent ID is available in the session
                                $agentid = $_SESSION['agentid'];

                                // Query to fetch average rating overall for the hotels associated with the logged-in agent
                                $avg_rating_query = "SELECT AVG(rating) AS avg_rating FROM review_table WHERE agentid = $agentid";
                                $avg_rating_result = $conn->query($avg_rating_query);

                                if ($avg_rating_result->num_rows > 0) {
                                    $avg_rating_row = $avg_rating_result->fetch_assoc();
                                    $avg_rating = $avg_rating_row['avg_rating'];
                                } else {
                                    $avg_rating = 0;
                                }

                                // Query to count total reviews for the hotels associated with the logged-in agent
                                $total_reviews_query = "SELECT COUNT(*) AS total_reviews FROM review_table WHERE agentid = $agentid";
                                $total_reviews_result = $conn->query($total_reviews_query);

                                if ($total_reviews_result->num_rows > 0) {
                                    $total_reviews_row = $total_reviews_result->fetch_assoc();
                                    $total_reviews = $total_reviews_row['total_reviews'];
                                } else {
                                    $total_reviews = 0;
                                }


                                // Query to count new reviews in the last 30 days for the hotels associated with the logged-in agent
                                $new_reviews_query = "SELECT COUNT(*) AS new_reviews FROM review_table WHERE agentid = $agentid AND datetime >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)";
                                $new_reviews_result = $conn->query($new_reviews_query);

                                if ($new_reviews_result->num_rows > 0) {
                                    $new_reviews_row = $new_reviews_result->fetch_assoc();
                                    $new_reviews = $new_reviews_row['new_reviews'];
                                } else {
                                    $new_reviews = 0;
                                }
                                ?>

                                <!-- Counter item 1: Average Rating -->
                                <div class="col-sm-6 col-xl-3">
                                    <div class="d-flex align-items-center">
                                        <!-- Icon -->
                                        <span class="display-6 text-primary"> <i class="bi bi-trophy"></i> </span>
                                        <!-- Content -->
                                        <div class="ms-3">
                                            <h4 class="mb-0"><?php echo number_format($avg_rating, 1); ?></h4>
                                            <span>Average Rating</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Counter item 2: Total Reviews -->
                                <div class="col-sm-6 col-xl-3">
                                    <div class="d-flex align-items-center">
                                        <!-- Icon -->
                                        <span class="display-6 text-warning"> <i class="bi bi-star"></i> </span>
                                        <!-- Content -->
                                        <div class="ms-3">
                                            <h4 class="mb-0"><?php echo $total_reviews; ?></h4>
                                            <span>Total Reviews</span>
                                        </div>
                                    </div>
                                </div>



                                <!-- Counter item 4: New Reviews in the Last 30 Days -->
                                <div class="col-sm-6 col-xl-3">
                                    <div class="d-flex align-items-center">
                                        <!-- Icon -->
                                        <span class="display-6 text-success"> <i class="bi bi-bookmark-star"></i> </span>
                                        <!-- Content -->
                                        <div class="ms-3">
                                            <h4 class="mb-0"><?php echo $new_reviews; ?></h4>
                                            <span>New Reviews in the Last 30 Days</span>
                                        </div>
                                    </div>
                                </div>



                                <!-- Review START -->
                                <div class="row">
                                    <div class="col-12">
                                        <div class="card border rounded-3">
                                            <!-- Card header START -->
                                            <div class="card-header border-bottom">
                                                <h5 class="card-header-title">User Reviews</h5>
                                            </div>
                                            <!-- Card header END -->




                                        </div>
                                    </div>
                                </div>
                                <!-- Review END -->

                                <!-- Booking table START -->
                                <div class="row">
                                    <div class="col-12">
                                        <div class="card border rounded-3">
                                            <!-- Card header START -->
                                            <!-- <div class="card-header border-bottom">
                                                <div class="d-sm-flex justify-content-between align-items-center">
                                                    <h5 class="mb-2 mb-sm-0">Upcoming Bookings</h5>
                                                    <a href="#" class="btn btn-sm btn-primary mb-0">View All</a>
                                                </div>
                                            </div> -->
                                            <!-- Card header END -->

                                            <?php
                                            include('../db.php');

                                            // Constants for pagination
                                            $limit = 6; // Number of entries per page
                                            $page = isset($_GET['page']) ? (int)$_GET['page'] : 1; // Current page number

                                            // Calculate offset for the SQL query
                                            $offset = ($page - 1) * $limit;

                                            // Ensure agent ID is set
                                            if (!isset($_SESSION['agentid'])) {
                                                die("Agent ID is required.");
                                            }

                                            // Get the agent ID from the session
                                            $agentid = $_SESSION['agentid'];

                                            // Query to count the total number of unique users who have given reviews for the specified agent
                                            $count_sql = "SELECT COUNT(DISTINCT userid) as total_users FROM review_table WHERE agentid = $agentid";
                                            $count_result = $conn->query($count_sql);
                                            $count_row = $count_result->fetch_assoc();
                                            $total_users = $count_row['total_users'];

                                            // Calculate the total number of pages
                                            $total_pages = ceil($total_users / $limit);

                                            // Query to fetch the reviews for the current page, grouped by user ID
                                            $sql = "SELECT r.userid, r.user_name, r.userimage, COUNT(r.review_id) as review_count
        FROM review_table r
        WHERE r.agentid = $agentid
        GROUP BY r.userid, r.user_name, r.userimage
        ORDER BY MAX(r.datetime) DESC
        LIMIT $limit OFFSET $offset";
                                            $result = $conn->query($sql);

                                            ?>
                                            <div class="card-body">
                                                <div class="table-responsive border-0">
                                                    <table class="table align-middle p-4 mb-0 table-hover table-shrink">
                                                        <thead class="table-light">
                                                        <tr>
                                                            <th scope="col" class="border-0 rounded-start">B.No</th>
                                                            <th scope="col" class="border-0">User Image</th>
                                                            <th scope="col" class="border-0">User Name</th>
                                                            <th scope="col" class="border-0">Reviews Count</th>
                                                            <th scope="col" class="border-0 rounded-end">Action</th>
                                                        </tr>
                                                        </thead>
                                                        <tbody class="border-top-0">
                                                        <?php
                                                        if ($result->num_rows > 0) {
                                                            $counter = $offset + 1;
                                                            while ($row = $result->fetch_assoc()) {
                                                                // Escape HTML special characters for security
                                                                $user_name = htmlspecialchars($row["user_name"]);
                                                                $user_image = htmlspecialchars($row["userimage"]);
                                                                $review_count = htmlspecialchars($row["review_count"]);
                                                                $userid = htmlspecialchars($row["userid"]);
                                                                echo '<tr>
                        <td><h6 class="mb-0">BS' . $counter++ . '</h6></td>
                        <td><img src="../assets/images/user/' . $user_image . '" alt="User Image" style="max-width: 100px; max-height: 100px;"></td>
                        <td><h6 class="mb-0">' . $user_name . '</h6></td>
                        <td>' . $review_count . '</td>
                    
                        <td>
                            <a href="agent-user-reviews?userid=' . $userid . '" class="btn btn-sm btn-primary-soft">View</a>
                        </td>
                      </tr>';
                                                            }
                                                        } else {
                                                            echo '<tr><td colspan="5" class="text-center">No reviews found.</td></tr>';
                                                        }
                                                        ?>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>

                                            <!-- Card footer START -->
                                            <div class="card-footer pt-0">
                                                <!-- Pagination and content -->
                                                <div class="d-sm-flex justify-content-sm-between align-items-sm-center">
                                                    <!-- Content -->
                                                    <p class="mb-sm-0 text-center text-sm-start">
                                                        Showing <?php echo (($page - 1) * $limit) + 1; ?> to <?php echo min($page * $limit, $total_users); ?> of <?php echo $total_users; ?> entries
                                                    </p>
                                                    <!-- Pagination -->
                                                <nav class="mb-sm-0 d-flex justify-content-center" aria-label="navigation">
    <ul class="pagination pagination-sm pagination-primary-soft mb-0">
        <?php
        $visiblePages = 2; // Number of pages to show around current page

        // Previous button
        ?>
        <li class="page-item <?php echo ($page <= 1) ? 'disabled' : ''; ?>">
            <a class="page-link" href="<?php echo ($page > 1) ? '?page=' . ($page - 1) : '#'; ?>" tabindex="-1">Prev</a>
        </li>

        <?php
        // Show first page
        if ($page > $visiblePages + 1) {
            echo '<li class="page-item"><a class="page-link" href="?page=1">1</a></li>';
            if ($page > $visiblePages + 2) {
                echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
            }
        }

        // Pages around current page
        $start = max(1, $page - $visiblePages);
        $end = min($total_pages, $page + $visiblePages);

        for ($i = $start; $i <= $end; $i++) {
            $active = ($i == $page) ? 'active' : '';
            echo '<li class="page-item ' . $active . '"><a class="page-link" href="?page=' . $i . '">' . $i . '</a></li>';
        }

        // Show last page
        if ($page < $total_pages - $visiblePages) {
            if ($page < $total_pages - $visiblePages - 1) {
                echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
            }
            echo '<li class="page-item"><a class="page-link" href="?page=' . $total_pages . '">' . $total_pages . '</a></li>';
        }
        ?>

        <!-- Next button -->
        <li class="page-item <?php echo ($page >= $total_pages) ? 'disabled' : ''; ?>">
            <a class="page-link" href="<?php echo ($page < $total_pages) ? '?page=' . ($page + 1) : '#'; ?>">Next</a>
        </li>
    </ul>
</nav>
                                                </div>
                                            </div>

                                            <?php
                                            $conn->close();
                                            ?>




                                        </div>
    </section>
    <!-- =======================
    Content END -->

</main>
<!-- **************** MAIN CONTENT END **************** -->

<!-- =======================
Footer START -->
<?php include "f.php" ?>
<!-- =======================
Footer END -->

<!-- Back to top -->
<div class="back-top"></div>

<!-- Bootstrap JS -->
<script src="../assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js"></script>

<!-- Vendors -->
<script src="../assets/vendor/choices/js/choices.min.js"></script>
<script src="../assets/vendor/glightbox/js/glightbox.js"></script>

<!-- ThemeFunctions -->
<script src="../assets/js/functions.js"></script>

</body>


</html>