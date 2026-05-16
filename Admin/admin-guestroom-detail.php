<?php

session_start();
include('../db.php');
if (!isset($_SESSION['adminemail'])) {
    header("Location: admin-sign-in");
    exit();
}



$username = $_SESSION['adminemail'];
$result = mysqli_query($conn, "SELECT * FROM adminlogin WHERE adminemail = '$username'");
$userDetails = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html lang="en">


<head>
<meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Admin Guestroom-detail | BookYourTrips</title>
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
    <link rel="shortcut icon" href="../assets/images/image_bookyourtrips_tab.png">

    <!-- Google Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com/">
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&amp;family=Poppins:wght@400;500;700&amp;display=swap">

    <!-- Plugins CSS -->
    <link rel="stylesheet" type="text/css" href="../assets/vendor/font-awesome/css/all.min.css">
    <link rel="stylesheet" type="text/css" href="../assets/vendor/bootstrap-icons/bootstrap-icons.css">
    <link rel="stylesheet" type="text/css" href="../assets/vendor/overlay-scrollbar/css/overlayscrollbars.min.css">
    <link rel="stylesheet" type="text/css" href="../assets/vendor/apexcharts/css/apexcharts.css">

    <!-- Theme CSS -->
    <link rel="stylesheet" type="text/css" href="../assets/css/style.css">

</head>

<body>

<!-- **************** MAIN CONTENT START **************** -->
<main>

    <!-- Sidebar START -->

    <!-- Sidebar END -->

    <!-- Page content START -->
    <div class="page-content">

        <!-- Top bar START -->
        <?php include "admin-navbar.php" ?>
        <!-- Top bar END -->
        <?php include "admin-sidebar.php" ?>
        <!-- Page main content START -->
       
        <?php
include('../db.php');

if (isset($_GET['bookingid']) && isset($_GET['userid'])) {
    $bookingid = $_GET['bookingid'];
    $userid = $_GET['userid'];
    $hotelid = $_GET['hotelid'];
   
    $sqlBooking = "SELECT * FROM bookings WHERE bookingid = $bookingid";
    $resultBooking = mysqli_query($conn, $sqlBooking);
    
    
    if ($resultBooking) {
        $bookingData = mysqli_fetch_assoc($resultBooking);
       
    } else {
        echo "Error: " . mysqli_error($conn);
    }

    // Query to retrieve user details
    $sqlUser = "SELECT * FROM register WHERE userid = $userid";
    $resultUser = mysqli_query($conn, $sqlUser);
    
   
    if ($resultUser) {
        $userData = mysqli_fetch_assoc($resultUser);
       
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

            <!-- Page content START -->
            <section>
                <div class="container">
                    <div class="row g-4 g-lg-5">
                        <!-- Left side content START -->
                        <div class="col-xl-8">
                            <div class="vstack gap-5">
                                <!-- Hotel information START -->
                                <div class="card shadow">
                                    <!-- Card header -->
                                    <div class="card-header p-4 border-bottom">
                                        <!-- Title -->
                                        <h3 class="mb-0"><i class="fa-solid fa-hotel me-2"></i>Hotel Information</h3>
                                    </div>

                                    <!-- Card body START -->
                                    <div class="card-body p-4">
                                        <!-- Card list START -->
                                        <div class="card mb-4">
                                            <div class="row align-items-center">
                                                <!-- Image -->
                                                <div class="col-sm-6 col-md-3">
                                                    <img src="../assets/images/Hotelimages/<?php echo htmlspecialchars($bookingData['hotelimg']); ?>" class="card-img" alt="">
                                                </div>

                                                <!-- Card Body -->
                                                <div class="col-sm-6 col-md-9">
                                                    <div class="card-body pt-3 pt-sm-0 p-0">
                                                        <!-- Title -->
                                                        <h5 class="card-title"><a href="#"><?php echo htmlspecialchars($bookingData['hotelname']); ?></a></h5>
                                                        <h6 class="small mb-2"><a href="#"><?php echo htmlspecialchars($bookingData['roomname']); ?></a></h6>
                                                        <p class="small mb-2"><i class="bi bi-geo-alt me-2"></i><?php echo htmlspecialchars($bookingData['hotelcity']); ?></p>

                                                        <!-- Rating star -->
                                                        <?php
                                                       
                                                        $query = "SELECT AVG(rating) AS overall_rating FROM review_table WHERE hotelId = '$hotelid'";
                                                        $rating_result = $conn->query($query);
                                                        $overall_rating = 0;

                                                        if ($rating_result->num_rows > 0) {
                                                            $rating_data = $rating_result->fetch_assoc();
                                                            $overall_rating = $rating_data['overall_rating'];
                                                        }

                                                        // Check if overall rating is available
                                                        if ($overall_rating > 0) {
                                                            echo '<ul class="list-inline mb-2">';
                                                            for ($i = 1; $i <= 5; $i++) {
                                                                if ($i <= floor($overall_rating)) {
                                                                    echo '<li class="list-inline-item me-0"><i class="fa-solid fa-star text-warning"></i></li>';
                                                                } elseif ($i == ceil($overall_rating)) {
                                                                    echo '<li class="list-inline-item me-0"><i class="fa-solid fa-star-half-alt text-warning"></i></li>';
                                                                } else {
                                                                    echo '<li class="list-inline-item me-0"><i class="fa-solid fa-star-alt text-secondary"></i></li>';
                                                                }
                                                            }
                                                            echo '<li class="list-inline-item me-1 h6 fw-light ms-2 mb-0">' . number_format($overall_rating, 1) . '/5</li>';
                                                            echo '</ul>';
                                                        }
                                                        ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- Card list END -->
                                        <!-- Information START -->
                                        <div class="row g-4">
                                            <!-- Check-in -->
                                            <div class="col-lg-4">
                                                <div class="bg-light py-3 px-4 rounded-3">
                                                    <h6 class="fw-light small mb-1">Check-in</h6>
                                                    <h5 class="mb-1"><?php echo htmlspecialchars($bookingData['checkindate']); ?></h5>
                                                    <small><i class="bi bi-alarm me-1"></i>11:30 am</small>
                                                </div>
                                            </div>

                                            <!-- Check-out -->
                                            <div class="col-lg-4">
                                                <div class="bg-light py-3 px-4 rounded-3">
                                                    <h6 class="fw-light small mb-1">Check out</h6>
                                                    <h5 class="mb-1"><?php echo htmlspecialchars($bookingData['checkoutdate']); ?></h5>
                                                    <small><i class="bi bi-alarm me-1"></i>11:30 am</small>
                                                </div>
                                            </div>

                                            <!-- Rooms & Guests -->
                                            <div class="col-lg">
                                                <div class="bg-light py-3 px-4 rounded-3">
                                                    <h6 class="fw-light small mb-1">Rooms & Guests</h6>
                                                    <h6 class="mb-1"><?php echo htmlspecialchars($bookingData['roomscount']) . ' Rooms - ' . ($bookingData['adultscount'] + $bookingData['childrencount']) . ' Guests'; ?></h6>
                                                    <small><i class="bi bi-brightness-high me-1"></i><?php echo htmlspecialchars($bookingData['totalnightsstayed']) . ' Nights'; ?></small>
                                                </div>
                                            </div>

                                            <!-- Floor Number -->
                                            <div class="col-lg-4">
                                                <div class="bg-light py-3 px-4 rounded-3">
                                                    <h6 class="fw-light small mb-1">Floor Number</h6>
                                                    <h5 class="mb-1"><?php echo htmlspecialchars($bookingData['floorno']); ?> Floor</h5>
                                                </div>
                                            </div>

                                            <!-- Room Number -->
                                            <div class="col-lg-4">
                                                <div class="bg-light py-3 px-4 rounded-3">
                                                    <h6 class="fw-light small mb-1">Room Number</h6>
                                                    <h5 class="mb-1"><?php echo htmlspecialchars($bookingData['roomno']); ?> Room</h5>
                                                </div>
                                            </div>

                                            <!-- Price -->
                                            <div class="col-lg">
                                                <div class="bg-light py-3 px-4 rounded-3">
                                                    <h6 class="fw-light small mb-1">Total Amount:</h6>
                                                    <h5 class="text-success mb-0">₹<?php echo htmlspecialchars($bookingData['price']); ?></h5>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- Information END -->

                                       
                                    </div>
                                    <!-- Card body END -->
                                </div>
                                <!-- Hotel information END -->



                            </div>
                        </div>
                        <!-- Left side content END -->

                        <!-- Agent info START -->
                        <div class="col-md-4 col-xxl-4">
                            <div class="card bg-light">
                                <!-- Dropdown button -->
                                <div class="dropdown position-absolute top-0 end-0 m-3">

                                </div>
                                <!-- Card body -->
                                <?php
                                $image = $userData['image'];
                                
                                $username = htmlspecialchars($userData['firstname'].' '.$userData['lastname']);
                                $initials = '';

                                if (!empty($username)) {
                                    $nameParts = explode(' ', $username);
                                    foreach ($nameParts as $part) {
                                        $initials .= strtoupper($part[0]);
                                    }
                                }
                                ?>

                                <div class="card-body text-center">
                                    <!-- Avatar Image or Initials -->
                                    <div class="avatar avatar-xl flex-shrink-0 mb-3">
                                        <?php if (!empty($image)) { ?>
                                            <img class="avatar-img rounded-circle" src="../assets/images/user/<?php echo $image; ?>" alt="avatar">
                                        <?php } else { ?>
                                            <div class="avatar-img rounded-circle d-flex align-items-center justify-content-center bg-secondary text-white" style="width: 100px; height: 100px; font-size: 36px;">
                                                <?php echo $initials; ?>
                                            </div>
                                        <?php } ?>
                                    </div>
                                    <!-- Title -->
                                    <h5 class="mb-2"><?php echo $username; ?></h5>
                                </div>

                                <!-- Card footer -->
                                <div class="card-footer bg-light border-top">
                                    <h6 class="mb-3">Contact Details</h6>
                                    <!-- Email id -->
                                    <div class="d-flex align-items-center mb-3">
                                        <div class="icon-md bg-mode h6 mb-0 rounded-circle flex-shrink-0"><i class="bi bi-envelope-fill"></i></div>
                                        <div class="ms-2">
                                            <small>Email id</small>
                                            <h6 class="fw-normal small mb-0"><a href="#"><?php echo htmlspecialchars($userData['email']); ?></a></h6>
                                        </div>
                                    </div>

                                    <!-- Phone -->
                                    <div class="d-flex align-items-center mb-3">
                                        <div class="icon-md bg-mode h6 mb-0 rounded-circle flex-shrink-0"><i class="bi bi-telephone-fill"></i></div>
                                        <div class="ms-2">
                                            <small>Phone</small>
                                            <h6 class="fw-normal small mb-0"><a href=""><?php echo htmlspecialchars($userData['mobile']); ?></a></h6>
                                        </div>
                                    </div>

                                    <!-- Address -->
                                    <div class="d-flex align-items-center mb-3">
                                        <div class="icon-md bg-mode h6 mb-0 rounded-circle flex-shrink-0"><i class="bi bi-geo-alt-fill"></i></div>
                                        <div class="ms-2">
                                            <small>Address</small>
                                            <h6 class="fw-normal small mb-0"><?php echo htmlspecialchars($userData['location']); ?></h6>
                                        </div>
                                    </div>

                                    <!-- Booking Date -->
                                    <div class="d-flex align-items-center">
                                        <div class="icon-md bg-mode h6 mb-0 rounded-circle flex-shrink-0"><i class="bi bi-calendar-event"></i></div>
                                        <div class="ms-2">
                                            <small>Booking Date</small>
                                            <h6 class="fw-normal small mb-0"><?php echo htmlspecialchars($bookingData['bookeddate']); ?></h6>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Agent info END -->
                    </div> <!-- Row END -->
                </div>
            </section>

    <!-- Reviews START -->
    <?php
            include('../db.php');

           
          
           

            // Fetch guest details based on userid
            $reviewsQuery = "SELECT * FROM review_table WHERE userid = $userid and hotelid=$hotelid";
            $reviewsResult = $conn->query($reviewsQuery);

            // Calculate total number of pages
           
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
            <div class="vstack gap-4 p-6"">
                <?php while ($review = $reviewsResult->fetch_assoc()) { ?>
                    <!-- Review item -->
                    <div class="row g-2 g-lg-3 ms-10">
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

                        <div class="col-md-7 col-xxl-8 ms-10">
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
               
                <!-- Pagination END -->

    </div>
    <!-- Page content END -->
     

</main>
<!-- **************** MAIN CONTENT END **************** -->

<!-- Bootstrap JS -->
<script src="../assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js"></script>

<!-- Vendor -->
<script src="../assets/vendor/overlay-scrollbar/js/overlayscrollbars.min.js"></script>
<script src="../assets/vendor/apexcharts/js/apexcharts.min.js"></script>

<!-- ThemeFunctions -->
<script src="../assets/js/functions.js"></script>

</body>


</html>