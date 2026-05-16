<?php
session_start();
include('../db.php');
if(isset($_POST['submit_review'])){

    $driverId = $_SESSION['agent_id'];
    $bookingId = $_POST['booking_id'];
    $cabId = $_POST['cab_id'];
    $registerId = $_POST['register_id'];
    $rating = $_POST['rating'];
    $review = $_POST['review'];

    $sql = "INSERT INTO feedback
    (driverId,CabId,RegisterId,BookingId,Rating,QuestionTen,feedbackDate)
    VALUES
    ('$driverId','$cabId','$registerId','$bookingId','$rating','$review',NOW())";

    mysqli_query($conn,$sql);

    echo "<script>
    alert('Review Submitted Successfully');
    window.location='agent_review.php';
    </script>";
}
if (!isset($_SESSION['agent_id'])) {
    header("Location: agent-sign-in");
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
    <title>Agent Reviews - BookYourTrips</title>

    <!-- Meta Tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="author" content="">
    <meta name="description" content="Read and leave reviews for agents. Share your experiences and help others make informed decisions. Explore agent ratings and feedback for a reliable booking experience.">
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
                            <?php
                            include "../db.php";

                            if (isset($_SESSION['agent_id'])) {
                                $agent_id = $_SESSION['agent_id'];

                                // Get total reviews and average rating
                                $sql = "SELECT 
AVG(Rating) AS avg_rating,
COUNT(id) AS total_reviews
FROM feedback
WHERE driverId = '$agent_id'";

                                $result = mysqli_query($conn, $sql);

                                if ($result && mysqli_num_rows($result) > 0) {
                                    $row = mysqli_fetch_assoc($result);
                                    $avg_rating = $row['avg_rating'];
                                    $total_reviews = $row['total_reviews'];
                                } else {
                                    $avg_rating = 0; // Default value if no reviews found
                                    $total_reviews = 0;
                                }
                                $last_30_days_sql = "SELECT COUNT(id) AS last_30_days_reviews
FROM feedback
WHERE driverId = '$agent_id'
AND feedbackDate >= DATE_SUB(NOW(), INTERVAL 30 DAY)";
                                $last_30_days_result = mysqli_query($conn, $last_30_days_sql);

                                if ($last_30_days_result && mysqli_num_rows($last_30_days_result) > 0) {
                                    $row = mysqli_fetch_assoc($last_30_days_result);
                                    $last_30_days_reviews = $row['last_30_days_reviews'];
                                } else {
                                    $last_30_days_reviews = 0;
                                }


                                // Get percentages for each rating level
                                $percentages = array();
                                for ($i = 5; $i >= 1; $i--) {
                                    $rating_level_sql = "SELECT COUNT(id) AS count
                             FROM feedback
                             WHERE driverId = $agent_id AND rating = $i";
                                    $rating_level_result = mysqli_query($conn, $rating_level_sql);
                                    if ($rating_level_result && mysqli_num_rows($rating_level_result) > 0) {
                                        $row = mysqli_fetch_assoc($rating_level_result);
                                        $count = $row['count'];
                                        $percentage = ($total_reviews > 0) ? ($count / $total_reviews) * 100 : 0;
                                        $percentages[$i] = round($percentage, 2);
                                    } else {
                                        $percentages[$i] = 0;
                                    }
                                }

                                // Close connection
                            
                            } else {
                                echo "Driver ID not set in session.";
                            }
                            ?>


                            <!-- Card body START -->
                            <div class="card-body">
                                <div class="row g-4">
                                    <!-- Counter item: Average Rating -->
                                    <div class="col-sm-6 col-xl-4">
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

                                    <!-- Counter item: Total Reviews -->
                                    <div class="col-sm-6 col-xl-4">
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

                                    <!-- Counter item: Unaddressed Reviews (Static Placeholder) -->
                                    <!-- <div class="col-sm-6 col-xl-3">
                                        <div class="d-flex align-items-center">
                                           
                                            <span class="display-6 text-danger"> <i class="bi bi-exclamation-octagon"></i> </span>
                                           
                                            <div class="ms-3">
                                                <h4 class="mb-0">56</h4> 
                                                <span>Unaddressed Reviews</span>
                                            </div>
                                        </div>
                                    </div> -->

                                    <!-- Counter item: New reviews in the last 30 days -->
                                    <div class="col-sm-6 col-xl-4">
                                        <div class="d-flex align-items-center">
                                            <!-- Icon -->
                                            <span class="display-6 text-success"> <i class="bi bi-bookmark-star"></i> </span>
                                            <!-- Content -->
                                            <div class="ms-3">
                                                <h4 class="mb-0"><?php echo $last_30_days_reviews; ?></h4>
                                                <span>New reviews in the last 30 days</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Card body END -->
                        </div>
                    </div>
                    <!-- Progress bar and rating START -->
                    <div class="card bg-ligh p-4 mb-4">
                        <div class="row g-4 align-items-center">
                            <!-- Rating info -->
                            <div class="col-md-4">
                                <div class="text-center">
                                    <!-- Info -->
                                    <h2 class="mb-0"><?php echo number_format($avg_rating, 1); ?></h2>
                                    <p class="mb-2">Based on <?php echo $total_reviews; ?> Reviews</p>
                                    <!-- Star -->
                                    <ul class="list-inline mb-0">
                                        <?php
                                        for ($i = 1; $i <= 5; $i++) {
                                            if ($i <= floor($avg_rating)) {
                                                echo '<li class="list-inline-item me-0"><i class="fa-solid fa-star text-warning"></i></li>';
                                            } else {
                                                if ($avg_rating - floor($avg_rating) >= 0.5) {
                                                    echo '<li class="list-inline-item me-0"><i class="fa-solid fa-star-half-alt text-warning"></i></li>';
                                                } else {
                                                    echo '<li class="list-inline-item me-0"><i class="far fa-star text-warning"></i></li>';
                                                }
                                            }
                                        }
                                        ?>
                                    </ul>
                                </div>
                            </div>

                            <!-- Progress-bar START -->
                            <div class="col-md-8">
                                <div class="card-body p-0">
                                    <div class="row gx-3 g-2 align-items-center">
                                        <?php
                                        for ($i = 5; $i >= 1; $i--) {
                                            echo '<!-- Progress bar and Rating -->
                    <div class="col-9 col-sm-10">
                        <!-- Progress item -->
                        <div class="progress progress-sm bg-warning bg-opacity-15">
                            <div class="progress-bar bg-warning" role="progressbar" style="width: ' . $percentages[$i] . '%" aria-valuenow="' . $percentages[$i] . '" aria-valuemin="0" aria-valuemax="100">
                            </div>
                        </div>
                    </div>
                    <!-- Percentage -->
                    <div class="col-3 col-sm-2 text-end">
                        <span class="h6 fw-light mb-0">' . $percentages[$i] . '%</span>
                    </div>';
                                        }
                                        ?>
                                    </div> <!-- Row END -->
                                </div>
                            </div>
                            <!-- Progress-bar END -->
                        </div>
                    </div>

                    <!-- Progress bar and rating END -->
                </div>
                <!-- Counter END -->

                <!-- Review START -->
                <div class="row">
                    <div class="col-12">
                        <div class="card border rounded-3">
                            <!-- Card header START -->
                            <div class="card-header border-bottom">
                                <h5 class="card-header-title">User Reviews</h5>
                            </div>
                            <!-- Card header END -->
                            <?php
                            include '../db.php';

                            //session_start(); // Start the session

                            if (isset($_SESSION['agent_id'])) {
                                $driverId = $_SESSION['agent_id'];

                                // Handle reply submission and feedback deletion
                                if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                                    // Handle reply submission
                                    if (isset($_POST['reply_content']) && isset($_POST['feedback_id'])) {
                                        $replyContent = mysqli_real_escape_string($conn, $_POST['reply_content']);
                                        $feedbackId = mysqli_real_escape_string($conn, $_POST['feedback_id']);

                                        $replySql = "UPDATE feedback SET agentReply = '$replyContent' WHERE id = '$feedbackId'";
                                        if (mysqli_query($conn, $replySql)) {
                                            //                echo "Reply submitted successfully.";
                                        } else {
                                            echo "Error submitting reply: " . mysqli_error($conn);
                                        }
                                    }
                                    // Handle feedback deletion
                                    elseif (isset($_POST['delete_feedback']) && isset($_POST['feedback_id'])) {
                                        $feedbackId = mysqli_real_escape_string($conn, $_POST['feedback_id']);

                                        $deleteSql = "DELETE FROM feedback WHERE id = '$feedbackId'";
                                        if (mysqli_query($conn, $deleteSql)) {
                                            //                echo "Feedback deleted successfully.";
                                        } else {
                                            echo "Error deleting feedback: " . mysqli_error($conn);
                                        }
                                    }
                                }

                                // Get the current page number from the URL, default is 1
                                $currentPage = isset($_GET['page']) ? (int)$_GET['page'] : 1;
                                $recordsPerPage = 6; // Number of records per page
                                $offset = ($currentPage - 1) * $recordsPerPage;

                                // Get the total number of records
                                $totalRecordsQuery = "SELECT COUNT(*) AS total FROM feedback WHERE driverId = $driverId";
                                $totalRecordsResult = mysqli_query($conn, $totalRecordsQuery);
                                $totalRecordsRow = mysqli_fetch_assoc($totalRecordsResult);
                                $totalRecords = $totalRecordsRow['total'];
                                $totalPages = ceil($totalRecords / $recordsPerPage);

                                $sql = "SELECT f.*, r.*, c.*, c.CarName AS model, c.company AS company, 
        r.image AS uimage, r.userid AS registerId
        FROM feedback f
LEFT JOIN cabs c ON f.CabId = c.cabid
LEFT JOIN register r ON f.RegisterId = r.userid
        WHERE f.driverId = $driverId
        ORDER BY f.id DESC
        LIMIT $recordsPerPage OFFSET $offset";
                                $result = mysqli_query($conn, $sql);

                                if ($result && mysqli_num_rows($result) > 0) {
                                    while ($row = mysqli_fetch_assoc($result)) {
                                        $UserId = $row['registerId'];
                                        $fullName = $row['firstname'] . " " . $row['lastname'];
                                        $country = $row['country'];
                                        $rating = $row['Rating'];
                                        $cmodel = $row['model'];
                                        $suggestion = $row['QuestionTen'];
                                       $avatar = (!empty($row['uimage'])) 
    ? '../assets/images/user/' . $row['uimage'] 
    : '../assets/images/user/Profile.png';

                                        // Calculate time difference
                                        $timestamp = strtotime($row['feedbackDate']);
                                        $datetime = new DateTime("@$timestamp");
                                        $now = new DateTime();
                                        $interval = $now->diff($datetime);

                                        echo '<div class="card-body">
                <div class="bg-light rounded p-3">
                    <div class="d-sm-flex justify-content-between">
                        <div class="d-sm-flex align-items-center mb-3">
                            <img class="avatar avatar-md rounded-circle float-start me-3" src="' . $avatar . '" alt="avatar">
                            <div>
                                <a href="userbooking_history?HistoryId=' . $driverId . '" class="m-0" style="font-weight:bold;color:black">' . $fullName . '</a>
                                <span class="me-3 small">' . $interval->format('%a days ago') . ' </span>
                            </div>
                        </div>
                        <ul class="list-inline mb-2 mb-sm-0">';
                                        for ($i = 0; $i < $rating; $i++) {
                                            echo '<li class="list-inline-item me-0"><i class="fas fa-star text-warning"></i></li>';
                                        }
                                        for ($i = $rating; $i < 5; $i++) {
                                            echo '<li class="list-inline-item me-0"><i class="far fa-star text-warning"></i></li>';
                                        }
                                        echo '</ul>
                    </div>
                    <h6 class="fw-normal"><span class="text-body">Review on Cab:</span> ' . $row['company'] . " " . $cmodel . '</h6>
                    <p>' . $suggestion . ' </p>
                    <div class="mt-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <a class="btn btn-sm btn-primary-soft mb-0" data-bs-toggle="collapse" href="#collapseComment' . $row['id'] . '" role="button" aria-expanded="false" aria-controls="collapseComment' . $row['id'] . '">
                                <i class="bi bi-reply me-1"></i>Reply
                            </a>
                            <!-- Form for feedback deletion -->
                            <form action="" method="post">
                                <input type="hidden" name="delete_feedback" value="1">
                                <input type="hidden" name="feedback_id" value="' . $row['id'] . '">
                                <button type="submit" class="btn btn-sm text-danger mb-0" style="font-size:18px;">
                                    <span class="delete-icon" title="Delete">
                                        <i class="bi bi-trash me-1" style="font-size:20px;"></i>
                                    </span>
                                </button>
                            </form>
                        </div>
                        <div class="collapse" id="collapseComment' . $row['id'] . '">
                            <form action="" method="post">
                                <div class="d-flex mt-3">
                                    <textarea class="form-control mb-0" name="reply_content" placeholder="Add a comment..." rows="2" spellcheck="false"></textarea>
                                    <input type="hidden" name="feedback_id" value="' . $row['id'] . '">
                                    <button type="submit" class="btn btn-sm btn-primary-soft ms-2 px-4 mb-0 flex-shrink-0"><i class="fas fa-paper-plane fs-5"></i></button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <hr>
            </div>';
                                    }

                                    // Pagination logic
                                    echo '<nav aria-label="Page navigation example">';
                                    echo '<ul class="pagination justify-content-center">';
                                    if ($currentPage > 1) {
                                        echo '<li class="page-item"><a class="page-link" href="?page=' . ($currentPage - 1) . '">Previous</a></li>';
                                    }
                                    for ($page = 1; $page <= $totalPages; $page++) {
                                        echo '<li class="page-item' . ($page == $currentPage ? ' active' : '') . '"><a class="page-link" href="?page=' . $page . '">' . $page . '</a></li>';
                                    }
                                    if ($currentPage < $totalPages) {
                                        echo '<li class="page-item"><a class="page-link" href="?page=' . ($currentPage + 1) . '">Next</a></li>';
                                    }
                                    echo '</ul>';
                                    echo '</nav>';
                                } else {
                                    echo "No reviews yet.";
                                }
                                mysqli_close($conn);
                            } else {
                                echo "Driver ID not provided.";
                            }
                            ?>


                        </div>
                    </div>
                </div>
                <!-- Review END -->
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

</body>


</html>