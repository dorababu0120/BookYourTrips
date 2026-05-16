<?php

session_start();

?>
<!DOCTYPE html>
<html lang="en">


<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Admin Guest-list | BookYourTrips</title>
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


	<div class="page">

			<!-- Top bar START -->
		

			<!-- Top bar END -->

			<!-- Page main content START -->
          
           
          
          <?php
            // Database connection
            include('../db.php'); // Make sure to replace this with your actual database connection file

            // Retrieve bookingid from URL
            $bookingid = isset($_GET['bookingid']) ? (int)$_GET['bookingid'] : 0;

            // Initialize variables
            $roomName = "Room details not found";
            $hotelName = "Hotel details not found";
            $city = "City details not found";
            $detailDesc = "Description not available";
            $images = []; // Initialize an array to store image filenames
            $price = 0.00; // Initialize price variable
            $checkinDate = "N/A"; // Initialize checkinDate variable
            $checkoutDate = "N/A"; // Initialize checkoutDate variable
            $email = "N/A"; // Initialize email variable
            $mobile = "N/A"; // Initialize mobile variable
            $userImage = "N/A"; // Initialize user image variable
            $userName = "N/A"; // Initialize userName variable

            // Fetch details using bookingid
            if ($bookingid > 0) {
                // Prepare SQL query to fetch room details including detaildesc and img
                $sqlRoom = "SELECT hd.roomname, hd.roomdiscription, hd.img 
                FROM hoteldetails hd
                JOIN bookings b ON hd.hotelDetailId = b.hotelDetailId
                WHERE b.bookingid = ?";

                // Prepare SQL query to fetch hotel details including city
                $sqlHotel = "SELECT hn.hotelname, hn.city 
                 FROM hotelnew hn
                 JOIN bookings b ON hn.hotelId = b.hotelId
                 WHERE b.bookingid = ?";

                // Prepare SQL query to fetch price, checkindate, checkoutdate, and username
                $sqlBooking = "SELECT b.price, b.checkindate, b.checkoutdate, b.username
                   FROM bookings b
                   WHERE b.bookingid = ?";

                // Prepare SQL query to fetch user details including email, mobile, and image
                $sqlUser = "SELECT r.email, r.mobile, r.image
                FROM register r
                JOIN bookings b ON r.userid = b.userid
                WHERE b.bookingid = ?";

                // Prepare and execute statement for room details
                if ($stmtRoom = $conn->prepare($sqlRoom)) {
                    $stmtRoom->bind_param("i", $bookingid);
                    $stmtRoom->execute();
                    $stmtRoom->bind_result($roomName, $detailDesc, $img);
                    $stmtRoom->fetch();
                    $stmtRoom->close();

                    // Explode the img column into an array of image filenames
                    $images = explode(',', $img);
                } else {
                    // Handle errors
                    echo "Error preparing statement: " . $conn->error;
                }

                // Prepare and execute statement for hotel details
                if ($stmtHotel = $conn->prepare($sqlHotel)) {
                    $stmtHotel->bind_param("i", $bookingid);
                    $stmtHotel->execute();
                    $stmtHotel->bind_result($hotelName, $city);
                    $stmtHotel->fetch();
                    $stmtHotel->close();
                } else {
                    // Handle errors
                    echo "Error preparing statement: " . $conn->error;
                }

                // Prepare and execute statement for booking details
                if ($stmtBooking = $conn->prepare($sqlBooking)) {
                    $stmtBooking->bind_param("i", $bookingid);
                    $stmtBooking->execute();
                    $stmtBooking->bind_result($price, $checkinDate, $checkoutDate, $userName);
                    $stmtBooking->fetch();
                    $stmtBooking->close();

                    // Format dates
                    $checkinDate = (new DateTime($checkinDate))->format('d M Y');
                    $checkoutDate = (new DateTime($checkoutDate))->format('d M Y');
                } else {
                    // Handle errors
                    echo "Error preparing statement: " . $conn->error;
                }

                // Prepare and execute statement for user details
                if ($stmtUser = $conn->prepare($sqlUser)) {
                    $stmtUser->bind_param("i", $bookingid);
                    $stmtUser->execute();
                    $stmtUser->bind_result($email, $mobile, $userImage);
                    $stmtUser->fetch();
                    $stmtUser->close();
                } else {
                    // Handle errors
                    echo "Error preparing statement: " . $conn->error;
                }
            }
            ?>






            <section class="pt-0">
                <div class="container vstack gap-4">
                    <!-- Title -->
                    <div class="row">
                        <div class="col-12 mb-4 mb-sm-5">
                            <div class="d-sm-flex justify-content-between align-items-center">
                                <h1 class="h3 mb-2 mb-sm-0"><?php echo htmlspecialchars($roomName); ?></h1>

                            </div>
                        </div>
                    </div>

                    <!-- Booking detail START -->
                    <div class="row g-4 g-xl-5">
                        <!-- Image -->
                        <div class="col-xxl-6">
<div class="row g-3">
    <?php 
    $count = 0;
    foreach ($images as $image): 
        $image = trim($image);
        if (!empty($image) && $count < 6):
            $count++;
    ?>
        <div class="col-12 col-md-4"> <!-- 3 per row on desktop -->
            <div class="card overflow-hidden">
                <div style="height: 200px; overflow: hidden;">
                    <img src="../assets/images/Hotelimages/<?php echo htmlspecialchars($image); ?>" 
                         class="w-100 h-100 object-fit-cover rounded-3"
                         alt="Hotel Image">
                </div>
            </div>
        </div>
    <?php 
        endif;
        if($count >= 6) break;
    endforeach; 
    ?>
</div>

                        <!-- Content -->
                        <div class="col-xxl-6">
                            <h4><span class="fw-light">Hotel: </span><?php echo htmlspecialchars($hotelName); ?></h4>
                            <p class="fw-bold"><i class="bi bi-geo-alt me-2"></i><?php echo htmlspecialchars($city); ?></p>

                            <p class="mb-4"><?php echo htmlspecialchars($detailDesc); ?></p>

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
                                            <h6 class="mb-0 mt-1">3rd Floor (T5)</h6>
                                        </div>
                                    </div>
                                </div>

<!--                                <div class="col-sm-6 col-md-4">-->
<!--                                    <div class="d-flex align-items-center">-->
<!--                                        <div class="icon-lg bg-primary bg-opacity-10 text-primary rounded-2"><i class="fa-solid fa-mountain-sun"></i></div>-->
<!--                                        <div class="ms-2">-->
<!--                                            <small>View</small>-->
<!--                                            <h6 class="mb-0 mt-1">Sea View</h6>-->
<!--                                        </div>-->
<!--                                    </div>-->
<!--                                </div>-->
<!---->
<!--                                <div class="col-sm-6 col-md-4">-->
<!--                                    <div class="d-flex align-items-center">-->
<!--                                        <div class="icon-lg bg-primary bg-opacity-10 text-primary rounded-2"><i class="fa-regular fa-clone"></i></div>-->
<!--                                        <div class="ms-2">-->
<!--                                            <small>Size</small>-->
<!--                                            <h6 class="mb-0 mt-1">250 Sqft</h6>-->
<!--                                        </div>-->
<!--                                    </div>-->
<!--                                </div>-->
                            </div>

                            <!-- Booking info -->
                            <div class="bg-light border border-secondary border-opacity-25 p-3 rounded d-inline-block mt-4">
                                <h6 class="small">Current Reservation:</h6>
                                <!-- Avatar -->
                                <div class="d-sm-flex align-items-center">
                                    <!-- Avatar -->
                                    <div class="avatar avatar-xs flex-shrink-0">
                                        <img class="avatar-img rounded-circle" src="../assets/images/user/<?php echo htmlspecialchars($userImage); ?>" alt="avatar">
                                    </div>

                                    <!-- Info -->
                                    <h6 class="mb-0 ms-2"><?php echo htmlspecialchars($userName); ?></h6>
                                </div>
                                <!-- Info -->
                                <div class="hstack gap-4 gap-md-5 flex-wrap mt-2">
                                    <div>
                                        <small>Check-in:</small>
                                        <h6 class="fw-normal mb-0"><?php echo htmlspecialchars($checkinDate) . ' '; ?>10:00AM</h6>
                                    </div>
                                    <div>
                                        <small>Check-out:</small>
                                        <h6 class="fw-normal mb-0"><?php echo htmlspecialchars($checkoutDate). ' '; ?> 10:00AM</h6>
                                    </div>
                                    <div>
                                        <small>Total Amount:</small>
                                        <h6 class="text-success mb-0">₹<?php echo htmlspecialchars($price); ?></h6>
                                    </div>
                                </div>
                                <div class="hstack gap-lg-8    flex-wrap mt-3">
                                    <div>
                                        <small>Mobile Number :</small>
                                        <h6 class="fw-normal mb-0"><?php echo htmlspecialchars($mobile); ?></h6>
                                    </div>
                                    <div class="">
                                        <small>Email :</small>
                                        <h6 class="fw-normal mb-0"><?php echo htmlspecialchars($email); ?></h6>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Booking detail END -->

                    <!-- Booking table START -->
                    
                        <!-- Card footer END -->
                    </div>
                    <!-- Booking table END -->
                </div>
            </section>



			<!-- Page main content END -->
		</div>
		<!-- Page content END -->

	</main>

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