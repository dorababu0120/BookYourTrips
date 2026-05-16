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
    <title>Agent User-Reviews | BookYourTrips</title>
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


                                <?php
                                // Check if a session is already active
                                if (session_status() === PHP_SESSION_NONE) {
                                    // If not, start the session
                                    session_start();
                                }

                                // Assuming you have already connected to your database
                                include('../db.php');

                                // Ensure agent ID is set
                                if (!isset($_SESSION['agentid'])) {
                                    die("Agent ID is required.");
                                }

                                // Get the agent ID from the session
                                $agentid = $_SESSION['agentid'];

                                // Set the number of reviews per page
                                $reviews_per_page = 6;

                                // Get the current page from the URL parameter, default is 1
                                $current_page = isset($_GET['page']) ? (int)$_GET['page'] : 1;

                                // Calculate the offset for the SQL query
                                $offset = ($current_page - 1) * $reviews_per_page;

                                // Assuming you have userid available
                                $userid = isset($_GET['userid']) ? (int)$_GET['userid'] : null;

                                // Query to count the total number of reviews for the specified agent and user
                                $count_sql = "SELECT COUNT(*) as total_reviews FROM review_table WHERE agentid = $agentid";

                                // Include userid condition if available
                                if ($userid !== null) {
                                    $count_sql .= " AND userid = $userid";
                                }

                                $count_result = $conn->query($count_sql);
                                $count_row = $count_result->fetch_assoc();
                                $total_reviews = $count_row['total_reviews'];

                                // Calculate the total number of pages
                                $total_pages = ceil($total_reviews / $reviews_per_page);

                                // Query to fetch the reviews for the current page, filtered by agent ID and user ID if available
                                $sql = "SELECT * FROM review_table WHERE agentid = $agentid";

                                // Include userid condition if available
                                if ($userid !== null) {
                                    $sql .= " AND userid = $userid";
                                }

                                $sql .= " ORDER BY datetime DESC LIMIT $reviews_per_page OFFSET $offset";

                                $result = $conn->query($sql);

                                // Function to get initials from the user's name
                                function getInitials($name) {
                                    $name_parts = explode(' ', $name);
                                    $initials = '';
                                    foreach ($name_parts as $part) {
                                        $initials .= strtoupper($part[0]);
                                    }
                                    return $initials;
                                }

                                // Start of the echoed HTML block
                                echo <<<HTML
<!-- Review START -->
<div class="row">
    <div class="col-12">
        <div class="card border rounded-3">
            <!-- Card header START -->
            <div class="card-header border-bottom">
                <h5 class="card-header-title">User Reviews</h5>
            </div>
            <!-- Card header END -->

            <!-- Card body START -->
            <div class="card-body">
                <div class="bg-light rounded p-3">
HTML;

                                if ($result->num_rows > 0) {
                                    while ($row = $result->fetch_assoc()) {
                                        $avatar_img = $row['userimage'];
                                        $user_name = $row['user_name'];
                                        $initials = getInitials($user_name);
                                        $datetime = date('M d, Y \a\t h:i a', strtotime($row['datetime']));
                                        $rating = $row['rating'];
                                        $hotelname = $row['hotelname'];
                                        $roomname = $row['roomname'];
                                        $hotelimg = $row['hotelimg'];
                                        $review_id = $row['review_id'];
                                        $location = $row['location'];
                                        $user_review = $row['user_review'];
                                        $replay = !empty($row['replay']) ? $row['replay'] : '';

                                        // Start of individual review item
                                        echo <<<HTML
                    <div class="d-sm-flex justify-content-between">
                        <!-- Avatar image -->
                        <div class="d-sm-flex align-items-center mb-3">
HTML;
                                        if ($avatar_img) {
                                            echo <<<HTML
                            <img class="avatar avatar-md rounded-circle float-start me-3" src="../assets/images/user/{$avatar_img}" alt="avatar">
HTML;
                                        } else {
                                            echo <<<HTML
                            <div class="avatar-img rounded-circle bg-secondary text-white d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">{$initials}</div>
HTML;
                                        }
                                        echo <<<HTML
                            <!-- Title -->
                            <div>
                                <h6 class="m-0">{$user_name}</h6>
                                <span class="me-3 small">{$datetime}</span>
                            </div>
                        </div>
                        <!-- Review star -->
                        <ul class="list-inline mb-2 mb-sm-0">
HTML;

                                        for ($i = 1; $i <= 5; $i++) {
                                            if ($i <= $rating) {
                                                echo '<li class="list-inline-item me-0"><i class="fas fa-star text-warning"></i></li>';
                                            } else {
                                                echo '<li class="list-inline-item me-0"><i class="far fa-star text-warning"></i></li>';
                                            }
                                        }

                                        echo <<<HTML
                         </ul>
                    </div>
                    <!-- Content -->
                    <h6 class="fw-normal"><span class="text-body">Review on:</span> {$roomname}</h6>
                    <p>{$user_review}</p>

        <!-- Display hotel images -->
<div class="row g-4">
HTML;

// Explode the $hotelimg string into an array of image filenames
                                        $hotel_images = explode(',', $hotelimg);

// Loop through each image filename
                                        foreach ($hotel_images as $image) {
                                            // Trim any whitespace around the filename
                                            $image = trim($image);

                                            // Generate the HTML code for each image
                                            echo <<<HTML
    <div class="col-4 col-sm-3 col-lg-2">
        <img src="../assets/uploads/{$image}" class="rounded" alt="">
    </div>
HTML;
                                        }

                                        echo <<<HTML
</div>

                    
                    <!-- Buttons and collapse -->
                    <div class="mt-3">
                        <!-- Buttons -->
                        <div class="d-flex justify-content-between align-items-center">
HTML;
                                        if (!empty($replay)) {
                                            echo <<<HTML
                            <button class="btn btn-sm btn-primary-soft mb-0" data-bs-toggle="collapse" href="#collapseComment{$review_id}" role="button" aria-expanded="false" aria-controls="collapseComment{$review_id}">
                                <i class="bi bi-reply me-1"></i>Update Reply
                            </button>
HTML;
                                        } else {
                                            echo <<<HTML
                            <button class="btn btn-sm btn-primary-soft mb-0" data-bs-toggle="collapse" href="#collapseComment{$review_id}" role="button" aria-expanded="false" aria-controls="collapseComment{$review_id}">
                                <i class="bi bi-reply me-1"></i>Reply
                            </button>
HTML;
                                        }
                                        echo <<<HTML
                           <form method="post" action="delete_review">
    <input type="hidden" name="review_id" value="{$review_id}">
    <button type="submit" class="btn btn-sm btn-link text-primary-hover p-0"><i class="bi bi-trash3 me-1"></i>Delete</button>
</form>

                        </div>
                        <!-- collapse textarea -->
                        <form method="post" action="reply">
                            <div class="collapse" id="collapseComment{$review_id}">
                                <div class="d-flex mt-3">
                                    <input type="hidden" name="review_id" value="{$review_id}">
                                    <textarea class="form-control mb-0" name="reply" placeholder="Add a comment..." rows="2" spellcheck="false" required>{$replay}</textarea>
                                    <button type="submit" class="btn btn-sm btn-primary-soft ms-2 px-4 mb-0 flex-shrink-0"><i class="fas fa-paper-plane fs-5"></i></button>                              
                                </div>                           
                            </div>
                        </form>
                    </div>
HTML;

                                        if (!empty($replay)) {
                                            echo <<<HTML
                    <!-- Agent Reply -->
                    <div class="mt-3 border-top pt-3">
                        <h6 class="fw-normal"> Reply</h6>
                        <p>{$replay}</p>
                    </div>
HTML;
                                        }

                                        echo <<<HTML
                    <hr> <!-- Divider -->
HTML;
                                    }
                                } else {
                                    echo <<<HTML
                    <p>No reviews found.</p>
HTML;
                                }

                                echo <<<HTML
                </div>
            </div>
            <!-- Card body END -->
        </div>
    </div>
</div>
<!-- Review END -->
HTML;
                                ?>


                                <!-- Card footer START -->
                                <div class="card-footer pt-0">
                                    <!-- Pagination and content -->
                                    <div class="d-sm-flex justify-content-sm-between align-items-sm-center">
                                        <!-- Content -->
                                        <p class="mb-sm-0 text-center text-sm-start">Showing <?php echo ($offset + 1); ?> to <?php echo min(($offset + $reviews_per_page), $total_reviews); ?> of <?php echo $total_reviews; ?> entries</p>
                                        <!-- Pagination -->
                                     <nav class="mb-sm-0 d-flex justify-content-center" aria-label="navigation">
    <ul class="pagination pagination-sm pagination-primary-soft mb-0">
        <?php
        $visiblePages = 2; // number of pages to show around current page

        // Previous button
        ?>
        <li class="page-item <?php if ($current_page <= 1) echo 'disabled'; ?>">
            <a class="page-link" href="<?php echo ($current_page > 1) ? '?page=' . ($current_page - 1) : '#'; ?>" tabindex="-1">Prev</a>
        </li>

        <?php
        // Show first page
        if ($current_page > $visiblePages + 1) {
            echo '<li class="page-item"><a class="page-link" href="?page=1">1</a></li>';
            if ($current_page > $visiblePages + 2) {
                echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
            }
        }

        // Pages around current page
        $start = max(1, $current_page - $visiblePages);
        $end = min($total_pages, $current_page + $visiblePages);

        for ($i = $start; $i <= $end; $i++) {
            $active = ($i == $current_page) ? 'active' : '';
            echo '<li class="page-item ' . $active . '"><a class="page-link" href="?page=' . $i . '">' . $i . '</a></li>';
        }

        // Show last page
        if ($current_page < $total_pages - $visiblePages) {
            if ($current_page < $total_pages - $visiblePages - 1) {
                echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
            }
            echo '<li class="page-item"><a class="page-link" href="?page=' . $total_pages . '">' . $total_pages . '</a></li>';
        }
        ?>

        <!-- Next button -->
        <li class="page-item <?php if ($current_page >= $total_pages) echo 'disabled'; ?>">
            <a class="page-link" href="<?php echo ($current_page < $total_pages) ? '?page=' . ($current_page + 1) : '#'; ?>">Next</a>
        </li>
    </ul>
</nav>
                                    </div>
                                </div>
                                <!-- Card footer END -->
                            </div>
                        </div>
                    </div>
                    <!-- Review END -->

                    <?php
                    // Close the database connection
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