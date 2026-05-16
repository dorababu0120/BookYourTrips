<?php

session_start();

?>
<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Admin User_Reviews | BookYourTrips</title>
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

    <div class="toast-container position-fixed top-0 start-50 translate-middle-x p-3" style="z-index: 9999;">
        <div id="liveToast" class="toast align-items-center text-bg-danger border-0">
            <div class="d-flex">
                <div class="toast-body" id="toastMessage"></div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        </div>
    </div>

    <script>
        function showToast(message, type = "danger") {
            var toastEl = document.getElementById('liveToast');
            var toastBody = document.getElementById('toastMessage');

            toastEl.classList.remove('text-bg-danger', 'text-bg-success');

            if (type === "success") {
                toastEl.classList.add('text-bg-success');
            } else {
                toastEl.classList.add('text-bg-danger');
            }

            toastBody.innerHTML = message;

            var toast = new bootstrap.Toast(toastEl);
            toast.show();
        }
    </script>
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
                    <h1 class="h3 mb-0">Reviews</h1>
                </div>
            </div>

            <!-- Review box START -->
            <?php
            include('../db.php');

            // Total Reviews Count
            $totalReviewsQuery = "SELECT COUNT(*) AS total_reviews FROM review_table";
            $totalReviewsResult = $conn->query($totalReviewsQuery);
            $totalReviews = $totalReviewsResult->fetch_assoc()['total_reviews'];

            // Total Reviews Last Year (Assuming you have a column for the date of the review)
            $lastYear = date("Y") - 1;
            $lastYearReviewsQuery = "SELECT COUNT(*) AS total_reviews_last_year FROM review_table WHERE YEAR(datetime) = $lastYear";
            $lastYearReviewsResult = $conn->query($lastYearReviewsQuery);
            $totalReviewsLastYear = $lastYearReviewsResult->fetch_assoc()['total_reviews_last_year'];

            // Calculate Growth Percentage
            if ($totalReviewsLastYear > 0) {
                $growthPercentage = (($totalReviews - $totalReviewsLastYear) / $totalReviewsLastYear) * 100;
            } else {
                $growthPercentage = 0; // Handle case where there were no reviews last year
            }

            // Average Rating
            $averageRatingQuery = "SELECT AVG(rating) AS average_rating FROM review_table";
            $averageRatingResult = $conn->query($averageRatingQuery);
            $averageRating = number_format($averageRatingResult->fetch_assoc()['average_rating'], 1);

            // Count of Each Rating
            $ratingCountsQuery = "SELECT rating, COUNT(*) AS count FROM review_table GROUP BY rating";
            $ratingCountsResult = $conn->query($ratingCountsQuery);

            $ratingCounts = [];
            while ($row = $ratingCountsResult->fetch_assoc()) {
                $ratingCounts[$row['rating']] = $row['count'];
            }

            // Calculate Percentages
            $ratingPercentages = [];
            for ($i = 5; $i >= 1; $i--) {
                $ratingPercentages[$i] = isset($ratingCounts[$i]) ? ($ratingCounts[$i] / $totalReviews) * 100 : 0;
            }
            ?>

            <!-- HTML Section -->
            <div class="row g-4 g-xl-5 mb-5">
                <!-- Growth -->
                <div class="col-md-6 col-lg-4">
                    <div class="bg-light p-4 rounded text-center">
                        <h6 class="fw-normal">Total Reviews</h6>
                        <div class="d-flex align-items-center justify-content-center">
                            <h2 class="mb-0 me-2"><?php echo number_format($totalReviews); ?></h2>

                        </div>
                        <p class="mb-0">Growth in reviews this year</p>
                    </div>
                </div>

                <!-- Average rating -->
                <div class="col-md-6 col-lg-4">
                    <div class="bg-light p-4 rounded text-center">
                        <h6 class="fw-normal">Average Rating</h6>
                        <div class="d-flex align-items-center justify-content-center">
                            <h2 class="mb-0 me-2"><?php echo $averageRating; ?></h2>
                            <ul class="list-inline mb-0">
                                <?php
                                $fullStars = floor($averageRating);
                                $halfStars = ceil($averageRating - $fullStars);
                                $emptyStars = 5 - $fullStars - $halfStars;

                                for ($i = 0; $i < $fullStars; $i++) {
                                    echo '<li class="list-inline-item me-0"><i class="fa-solid fa-star text-warning"></i></li>';
                                }
                                for ($i = 0; $i < $halfStars; $i++) {
                                    echo '<li class="list-inline-item me-0"><i class="fa-solid fa-star-half-alt text-warning"></i></li>';
                                }
                                for ($i = 0; $i < $emptyStars; $i++) {
                                    echo '<li class="list-inline-item me-0"><i class="fa-solid fa-star text-secondary"></i></li>';
                                }
                                ?>
                            </ul>
                        </div>
                        <p class="mb-0">Average rating this year</p>
                    </div>
                </div>

                <!-- Progress bars -->
                <div class="col-lg-4">
                    <div class="bg-light p-4 rounded">
                        <div class="row gx-3 g-0 align-items-center">
                            <?php
                            $ratings = [5, 4, 3, 2, 1];
                            foreach ($ratings as $rating) {
                                $percentage = isset($ratingPercentages[$rating]) ? $ratingPercentages[$rating] : 0;
                                echo '
                    <div class="col-9 col-sm-10">
                        <div class="progress progress-xs bg-warning bg-opacity-15">
                            <div class="progress-bar bg-warning" role="progressbar" style="width: ' . $percentage . '%" aria-valuenow="' . $percentage . '" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                    </div>
                    <div class="col-3 col-sm-2 text-end">
                        <small class="h6 fw-light mb-0">' . number_format($percentage, 1) . '%</small>
                    </div>';
                            }
                            ?>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Review box END -->

            <!-- Tab and select -->
            <div class="row g-4 justify-content-between align-items-center">
                <div class="col-lg-5">
                    <!-- Tabs -->
                    <ul class="nav nav-pills-shadow nav-responsive" role="tablist">
                        <li class="nav-item" role="presentation">
                            <a class="nav-link mb-0 me-sm-2 active" href="admin-reviews" >All Reviews</a>
                        </li>
                        <!-- <li class="nav-item" role="presentation">
                            <a class="nav-link mb-0 me-sm-2" data-bs-toggle="tab" href="#tab-2" aria-selected="false" tabindex="-1" role="tab">Published</a>
                        </li>
                        <li class="nav-item" role="presentation">
                            <a class="nav-link mb-0" data-bs-toggle="tab" href="#tab-3" aria-selected="false" tabindex="-1" role="tab">Deleted</a>
                        </li> -->
                    </ul>
                </div>

                <!-- Select -->
                <div class="col-md-6 col-lg-3">
                    <!-- <form>
                        <select class="form-select js-choice" aria-label=".form-select-sm">
                            <option value="">Sort by hotels</option>
                            <option>Pride moon Village Resort & Spa</option>
                            <option>Courtyard by Marriott New York</option>
                            <option>Park Plaza Lodge Hotel</option>
                            <option>Royal Beach Resort</option>
                        </select>
                    </form> -->
                </div>
            </div>

            <!-- Reviews START -->
           <?php
include('../db.php');

// Define the number of reviews per page
$reviewsPerPage = 6;

// Get the current page from the URL, default to 1 if not set
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$page = max(1, $page); // Ensure the page is at least 1

// Calculate the starting review for the current page
$start = ($page - 1) * $reviewsPerPage;

// Fetch total reviews count
$totalReviewsQuery = "SELECT COUNT(*) AS total_reviews FROM review_table";
$totalReviewsResult = $conn->query($totalReviewsQuery);
$totalReviews = $totalReviewsResult->fetch_assoc()['total_reviews'];

// Fetch reviews for the current page (latest first)
$reviewsQuery = "SELECT * FROM review_table ORDER BY datetime DESC LIMIT $start, $reviewsPerPage";
$reviewsResult = $conn->query($reviewsQuery);

// Calculate total number of pages
$totalPages = ceil($totalReviews / $reviewsPerPage);

// Function to get user initials
function getUserInitials($name) {
    $nameParts = explode(' ', trim($name));
    $initials = '';
    foreach ($nameParts as $part) {
        $initials .= strtoupper($part[0]);
    }
    return $initials;
}
?>

            <!-- HTML Section -->
            <div class="vstack gap-4 mt-5">
                <?php while ($review = $reviewsResult->fetch_assoc()) { ?>
                    <!-- Review item -->
                    <div class="row g-3 g-lg-4">
                        <div class="col-md-4 col-xxl-3">
                            <!-- Avatar and info -->
                            <div class="d-flex align-items-center">
                                <!-- Avatar -->
                                <div class="avatar avatar-xl me-2 flex-shrink-0">
                                    <?php if (!empty($review['userimage']) && file_exists("../assets/images/user/" . htmlspecialchars($review['userimage']))) { ?>
                                        <img class="avatar-img rounded-circle" src="../assets/images/user/<?php echo htmlspecialchars($review['userimage']); ?>" alt="avatar">
                                    <?php } else { ?>
                                        <div class="avatar-img rounded-circle bg-secondary text-white d-flex align-items-center justify-content-center me-2">
                                            <?php echo getUserInitials($review['user_name']); ?>
                                        </div>
                                    <?php } ?>
                                </div>
                                <!-- Info -->
                                <div class="ms-2">
                                    <h5 class="mb-1"><?php echo htmlspecialchars($review['user_name']); ?></h5>
                                    <p class="mb-0">Stayed <?php echo date('d M Y', strtotime($review['datetime'])); ?></p>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-8 col-xxl-9">
                            <!-- Rating -->
                            <ul class="list-inline mb-2">
                                <?php
                                $rating = (int)$review['rating'];
                                for ($i = 1; $i <= 5; $i++) {
                                    if ($i <= $rating) {
                                        echo '<li class="list-inline-item me-0"><i class="fas fa-star text-warning"></i></li>';
                                    } else {
                                        echo '<li class="list-inline-item me-0"><i class="far fa-star text-warning"></i></li>';
                                    }
                                }
                                ?>
                            </ul>
                            <h6><span class="text-body fw-light">Review on:</span> <?php echo htmlspecialchars($review['hotelname']); ?></h6>
                            <p><?php echo htmlspecialchars($review['user_review']); ?></p>

                            <!-- Button -->
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <?php if (!empty($review['replay'])) { ?>
                                        <button class="btn btn-sm btn-primary-soft mb-0" data-bs-toggle="collapse" href="#collapseComment<?php echo $review['review_id']; ?>" role="button" aria-expanded="false" aria-controls="collapseComment<?php echo $review['review_id']; ?>">
                                            <i class="bi bi-pencil me-1"></i>Update Reply
                                        </button>
                                    <?php } else { ?>
                                        <button class="btn btn-sm btn-primary-soft mb-0" data-bs-toggle="collapse" href="#collapseComment<?php echo $review['review_id']; ?>" role="button" aria-expanded="false" aria-controls="collapseComment<?php echo $review['review_id']; ?>">
                                            <i class="bi bi-reply me-1"></i>Reply
                                        </button>
                                    <?php } ?>
                                </div>
                                <form method="post" action="delete_review">
                                    <input type="hidden" name="review_id" value="<?php echo $review['review_id']; ?>">
                                    <button type="submit" class="btn btn-sm btn-link text-primary-hover p-0"><i class="bi bi-trash3 me-1"></i>Delete</button>
                                </form>
                            </div>
                            <!-- collapse textarea -->
                            <form method="post" action="reply">
                                <div class="collapse" id="collapseComment<?php echo $review['review_id']; ?>">
                                    <div class="d-flex mt-3">
                                        <textarea class="form-control mb-0" name="reply" placeholder="Add a comment..." rows="2" spellcheck="false"><?php echo $review['replay']; ?></textarea>
                                        <input type="hidden" name="review_id" value="<?php echo $review['review_id']; ?>">
                                        <button type="submit" class="btn btn-sm btn-primary ms-2 px-4 mb-0 flex-shrink-0"><i class="fas fa-paper-plane fs-5"></i></button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <hr class="m-0"> <!-- Divider -->
                <?php } ?>
                <!-- Pagination START -->
 <div class="d-sm-flex justify-content-sm-between align-items-sm-center">

<!-- Content -->
<p class="mb-sm-0 text-center text-sm-start">
    Showing <?php echo $start + 1; ?> to <?php echo min($start + $reviewsPerPage, $totalReviews); ?> of <?php echo $totalReviews; ?> entries
</p>

<!-- Pagination -->
<nav class="mb-sm-0 d-flex justify-content-center" aria-label="navigation">
    <ul class="pagination pagination-sm pagination-primary-soft mb-0">

        <!-- Prev Button -->
        <li class="page-item <?php if ($page <= 1) echo 'disabled'; ?>">
            <a class="page-link" href="?page=<?php echo max(1, $page - 1); ?>" tabindex="-1">Prev</a>
        </li>

        <?php
        $range = 2; // current page mundu & taruvata pages chupinche range

        // Start and end page for numbers
        $startPage = max(1, $page - $range);
        $endPage = min($totalPages, $page + $range);

        // First page + dots if needed
        if ($startPage > 1) {
            echo '<li class="page-item"><a class="page-link" href="?page=1">1</a></li>';
            if ($startPage > 2) {
                echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
            }
        }

        // Page numbers in range
        for ($i = $startPage; $i <= $endPage; $i++) {
            echo '<li class="page-item ' . ($page == $i ? 'active' : '') . '">';
            echo '<a class="page-link" href="?page=' . $i . '">' . $i . '</a>';
            echo '</li>';
        }

        // Last page + dots if needed
        if ($endPage < $totalPages) {
            if ($endPage < $totalPages - 1) {
                echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
            }
            echo '<li class="page-item"><a class="page-link" href="?page=' . $totalPages . '">' . $totalPages . '</a></li>';
        }
        ?>

        <!-- Next Button -->
        <li class="page-item <?php if ($page >= $totalPages) echo 'disabled'; ?>">
            <a class="page-link" href="?page=<?php echo min($totalPages, $page + 1); ?>">Next</a>
        </li>

    </ul>
</nav>
</div>
                <!-- Pagination END -->



                <!-- Reviews END -->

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

    <?php if (isset($_SESSION['toast'])): ?>
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                setTimeout(function() {
                    showToast("<?php echo $_SESSION['toast']; ?>", "<?php echo $_SESSION['toast_type']; ?>");
                }, 100);
            });
        </script>
    <?php unset($_SESSION['toast']);
    endif; ?>
</body>


</html>