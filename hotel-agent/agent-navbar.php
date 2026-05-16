<?php
include('../db.php');

if (!isset($_SESSION['agentemail'])) {
    header("Location: hotel-agent-sign-in");
    exit();
}

$username = $_SESSION['agentemail'];

// Retrieve hotel-agent details including agentid
$result = mysqli_query($conn, "SELECT * FROM agentlogin WHERE agentemail = '$username'");
$userDetails = mysqli_fetch_assoc($result);

// Check if hotel-agent details were found
if (!$userDetails) {
    // Handle the case where hotel-agent details are not found
    echo "Agent details not found.";
    exit();
}

// Extract agentid from the user details
$agentid = $userDetails['agentid'];

// Set the agentid session variable
$_SESSION['agentid'] = $agentid;

?>
<nav class="navbar navbar-expand-xl">

    <div class="container">
        <!-- Logo START -->

        <a class="navbar-brand" href="agent-dashboard">
            <img class="light-mode-item navbar-brand-item" src="../assets/images/image_bookyourtrips_logo.png" alt="logo">
            <img class="dark-mode-item navbar-brand-item" src="../assets/images/image_bookyourtrips_logo.png" alt="logo">
        </a>
        <!-- Logo END -->

        <!-- Responsive navbar toggler -->
        <button class="navbar-toggler ms-auto mx-3 me-md-0 p-0 p-sm-2" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse" aria-controls="navbarCollapse" aria-expanded="false" aria-label="Toggle navigation">
				<span class="navbar-toggler-animation">
					<span></span>
					<span></span>
					<span></span>
				</span>
        </button>


        <!-- Main navbar START -->
        <!-- <div class="navbar-collapse collapse" id="navbarCollapse">
            <ul class="navbar-nav navbar-nav-scroll"> -->

        <!-- Nav item Listing -->
        <!-- <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" id="listingMenu" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Listings</a>
            <ul class="dropdown-menu" aria-labelledby="listingMenu"> -->
        <!-- Dropdown submenu -->
        <!-- <li class="dropdown-submenu dropend">
            <a class="dropdown-item dropdown-toggle" href="#">Hotel</a>
            <ul class="dropdown-menu" data-bs-popper="none">
                <li> <a class="dropdown-item" href="index">Hotel Home</a></li>
                <li> <a class="dropdown-item" href="index-hotel-chain">Hotel Chain</a></li>
                <li> <a class="dropdown-item" href="index-resort">Hotel Resort</a></li>
                <li> <a class="dropdown-item" href="hotel-grid">Hotel Grid</a></li>
                <li> <a class="dropdown-item" href="hotel-list">Hotel List</a></li>
                <li> <a class="dropdown-item" href="hotel-detail">Hotel Detail</a></li>
                <li> <a class="dropdown-item" href="room-detail">Room Detail</a></li>
                <li> <a class="dropdown-item" href="hotel-booking">Hotel Booking</a></li>
            </ul>
        </li> -->

        <!-- Dropdown submenu -->
        <!-- <li class="dropdown-submenu dropend">
            <a class="dropdown-item dropdown-toggle" href="#">Flight</a>
            <ul class="dropdown-menu" data-bs-popper="none">
                <li> <a class="dropdown-item" href="index-flight">Flight Home</a></li>
                <li> <a class="dropdown-item" href="flight-list">Flight List</a></li>
                <li> <a class="dropdown-item" href="flight-detail">Flight Detail</a></li>
                <li> <a class="dropdown-item" href="flight-booking">Flight Booking</a></li>
            </ul>
        </li> -->

        <!-- Dropdown submenu -->
        <!-- <li class="dropdown-submenu dropend">
            <a class="dropdown-item dropdown-toggle" href="#">Tour</a>
            <ul class="dropdown-menu" data-bs-popper="none">
                <li> <a class="dropdown-item" href="index-tour">Tour Home</a></li>
                <li> <a class="dropdown-item" href="tour-grid">Tour Grid</a></li>
                <li> <a class="dropdown-item" href="tour-detail">Tour Detail</a></li>
                <li> <a class="dropdown-item" href="tour-booking">Tour Booking</a></li>
            </ul>
        </li> -->

        <!-- Dropdown submenu -->
        <!-- <li class="dropdown-submenu dropend">
            <a class="dropdown-item dropdown-toggle" href="#">Cab</a>
            <ul class="dropdown-menu" data-bs-popper="none">
                <li> <a class="dropdown-item" href="index-cab">Cab Home</a></li>
                <li> <a class="dropdown-item" href="cab-list">Cab List</a></li>
                <li> <a class="dropdown-item" href="cab-detail">Cab Detail</a></li>
                <li> <a class="dropdown-item" href="cab-booking">Cab Booking</a></li>
            </ul>
        </li> -->

        <!-- Dropdown submenu -->
        <!-- <li class="dropdown-submenu dropend">
            <a class="dropdown-item dropdown-toggle" href="#">Directory</a>
            <ul class="dropdown-menu" data-bs-popper="none">
                <li> <a class="dropdown-item" href="index-directory">Directory Home</a></li>
                <li> <a class="dropdown-item" href="directory-detail">Directory Detail</a></li>
            </ul>
        </li> -->

        <!-- Dropdown submenu -->
        <!-- <li class="dropdown-submenu dropend">
            <a class="dropdown-item dropdown-toggle" href="#">Add Listing</a>
            <ul class="dropdown-menu" data-bs-popper="none">
                <li> <a class="dropdown-item" href="join-us">Join us</a></li>
                <li> <a class="dropdown-item" href="add-listing">Add Listing</a></li>
                <li> <a class="dropdown-item" href="add-listing-minimal">Add Listing Minimal</a></li>
                <li> <a class="dropdown-item" href="listing-added">Listing Added</a></li>
            </ul>
        </li> -->

        <!-- Dropdown submenu -->
        <!-- <li class="dropdown-submenu dropend">
            <a class="dropdown-item dropdown-toggle" href="#">Hero</a>
            <ul class="dropdown-menu" data-bs-popper="none">
                <li> <a class="dropdown-item" href="hero-inline-form">Hero Inline Form</a></li>
                <li> <a class="dropdown-item" href="hero-multiple-search">Hero Multiple Search</a></li>
                <li> <a class="dropdown-item" href="hero-image-gallery">Hero Image Gallery</a></li>
                <li> <a class="dropdown-item" href="hero-split">Hero Split</a></li>
            </ul>
        </li>

        <li> <a class="dropdown-item" href="booking-confirm">Booking Confirmed</a></li>
        <li> <a class="dropdown-item" href="compare-listing">Compare Listing</a></li>
        <li> <a class="dropdown-item" href="offer-detail">Offer Detail</a></li>
    </ul>
</li> -->

        <!-- Nav item Pages -->
        <!-- <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" id="pagesMenu" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Pages</a>
            <ul class="dropdown-menu" aria-labelledby="pagesMenu">

                <li> <a class="dropdown-item" href="about">About</a></li>
                <li> <a class="dropdown-item" href="contact">Contact</a></li>
                <li> <a class="dropdown-item" href="contact-2">Contact 2</a></li>
                <li> <a class="dropdown-item" href="team">Our Team</a></li> -->

        <!-- Dropdown submenu -->
        <!-- <li class="dropdown-submenu dropend">
            <a class="dropdown-item dropdown-toggle" href="#">Authentication</a>
            <ul class="dropdown-menu" data-bs-popper="none">
                <li> <a class="dropdown-item" href="sign-in">Sign In</a></li>
                <li> <a class="dropdown-item" href="sign-up">Sign Up</a></li>
                <li> <a class="dropdown-item" href="forgot-password">Forgot Password</a></li>
                <li> <a class="dropdown-item" href="two-factor-auth">Two factor authentication</a></li>
            </ul>
        </li> -->

        <!-- Dropdown submenu -->
        <!-- <li class="dropdown-submenu dropend">
            <a class="dropdown-item dropdown-toggle" href="#">Blog</a>
            <ul class="dropdown-menu" data-bs-popper="none">
                <li> <a class="dropdown-item" href="blog">Blog</a></li>
                <li> <a class="dropdown-item" href="blog-detail">Blog Detail</a></li>
            </ul>
        </li> -->

        <!-- Dropdown submenu -->
        <!-- <li class="dropdown-submenu dropend">
            <a class="dropdown-item dropdown-toggle" href="#">Help</a>
            <ul class="dropdown-menu" data-bs-popper="none">
                <li> <a class="dropdown-item" href="help-center">Help Center</a></li>
                <li> <a class="dropdown-item" href="help-detail">Help Detail</a></li>
                <li> <a class="dropdown-item" href="privacy-policy">Privacy Policy</a></li>
                <li> <a class="dropdown-item" href="terms-of-service">Terms of Service</a></li>
            </ul>
        </li>

        <li> <a class="dropdown-item" href="pricing">Pricing</a></li>
        <li> <a class="dropdown-item" href="faq">FAQs</a></li>
        <li> <a class="dropdown-item" href="error">Error 404</a></li>
        <li> <a class="dropdown-item" href="coming-soon">Coming Soon</a></li>
    </ul>
</li> -->

        <!-- Nav item Account -->
        <!-- <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" id="accounntMenu" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Accounts</a>
            <ul class="dropdown-menu" aria-labelledby="accounntMenu"> -->
        <!-- Dropdown submenu -->
        <!-- <li class="dropdown-submenu dropend">
            <a class="dropdown-item dropdown-toggle" href="#">User Profile</a>
            <ul class="dropdown-menu" data-bs-popper="none">
                <li> <a class="dropdown-item" href="account-profile">My Profile</a> </li>
                <li> <a class="dropdown-item" href="account-bookings">My Bookings</a> </li>
                <li> <a class="dropdown-item" href="account-travelers">Travelers</a> </li>
                <li> <a class="dropdown-item" href="account-payment-details">Payment Details</a> </li>
                <li> <a class="dropdown-item" href="account-wishlist">Wishlist</a> </li>
                <li> <a class="dropdown-item" href="account-settings">Settings</a> </li>
                <li> <a class="dropdown-item" href="account-delete">Delete Profile</a> </li>
            </ul>
        </li> -->

        <!-- Dropdown submenu -->
        <!-- <li class="dropdown-submenu dropend">
            <a class="dropdown-item dropdown-toggle" href="#">Agent Dashboard</a>
            <ul class="dropdown-menu" data-bs-popper="none">
                <li> <a class="dropdown-item" href="hotel-agent-dashboard">Dashboard</a> </li>
                <li> <a class="dropdown-item" href="hotel-agent-listings">Listings</a> </li>
                <li> <a class="dropdown-item" href="hotel-agent-bookings">Bookings</a> </li>
                <li> <a class="dropdown-item" href="hotel-agent-activities">Activities</a> </li>
                <li> <a class="dropdown-item" href="hotel-agent-earnings">Earnings</a> </li>
                <li> <a class="dropdown-item" href="hotel-agent-reviews">Reviews</a> </li>
                <li> <a class="dropdown-item" href="hotel-agent-settings">Settings</a> </li>
            </ul>
        </li>

        <li> <a class="dropdown-item" href="admin-dashboard">Master Admin</a> </li>
    </ul>
</li> -->

        <!-- Nav item Contact -->
        <!--<li class="nav-item"> <a class="nav-link" href="contact">Contact Us</a>	</li>
    </ul>
</div>-->
        <!-- Main navbar END -->

        <!-- Profile and Notification START -->
        <ul class="nav flex-row align-items-center list-unstyled ms-xl-auto">




            <!-- Notification dropdown START -->
            <li class="nav-item ms-0 ms-md-3 dropdown">

                <a class="nav-link p-0" href="" role="button" data-bs-toggle="dropdown" aria-expanded="false" data-bs-auto-close="outside">
                    <i class="bi bi-bell fa-fw fs-5"></i>
                </a>



                <span class="notif-badge animation-blink"></span>
                <?php
                include('../db.php');

                if (!isset($_SESSION['agentemail'])) {
                    header("Location: agent-sign-in");
                    exit();
                }

                // Check connection
                if ($conn->connect_error) {
                    die("Connection failed: " . $conn->connect_error);
                }

                // Assume $agentid is available from session or request
                $agentid = $_SESSION['agentid']; // Or you can get it from a request parameter like $_GET['agentid']

                // Query to fetch recent pending bookings for a particular hotel-agent
                $sql = "SELECT bookingid, userid, hotelid, username, hotelname, hotelcity, checkindate, checkoutdate, hotelimg, status 
        FROM bookings 
        WHERE status = 'pending' AND agentid = $agentid
        ORDER BY bookeddate DESC 
        LIMIT 1";
                $result = $conn->query($sql);

                // Query to count total pending bookings for a particular hotel-agent
                $count_sql = "SELECT COUNT(*) AS total_pending FROM bookings WHERE status = 'Pending' AND agentid = $agentid";
                $count_result = $conn->query($count_sql);
                $count_row = $count_result->fetch_assoc();
                $total_pending = $count_row['total_pending'];
                ?>

                <div class="dropdown-menu dropdown-animation dropdown-menu-end dropdown-menu-size-md p-0 shadow-lg">
                    <div class="card bg-transparent">
                        <div class="card-header bg-transparent d-flex justify-content-between align-items-center border-bottom">
                            <h6 class="m-0">Notifications <span class="badge bg-danger bg-opacity-10 text-danger ms-2">
                <?php echo $total_pending; ?> new</span></h6>
                            <!-- <a class="small" href="#">Clear all</a> -->
                        </div>
                        <div class="card-body p-0">
                            <ul class="list-group list-group-flush list-unstyled p-2">
                                <?php
                                if ($result->num_rows > 0) {
                                    while ($row = $result->fetch_assoc()) {
                                        // Prepare SQL query to fetch user details
                                        $bookingid = $row['bookingid'];
                                        $sqlUser = "SELECT  r.email, r.mobile, r.location AS userLocation, r.image
                                    FROM register r
                                    JOIN bookings b ON r.userid = b.userid
                                    WHERE b.bookingid = ?";
                                        $stmt = $conn->prepare($sqlUser);
                                        $stmt->bind_param("i", $bookingid);
                                        $stmt->execute();
                                        $userResult = $stmt->get_result();
                                        $user = $userResult->fetch_assoc();

                                        // Retrieve and calculate overall rating
                                        $hotelId = $row['hotelid'];
                                        $query = "SELECT AVG(rating) AS overall_rating FROM review_table WHERE hotelId = ?";
                                        $rating_stmt = $conn->prepare($query);
                                        $rating_stmt->bind_param("i", $hotelId);
                                        $rating_stmt->execute();
                                        $rating_result = $rating_stmt->get_result();
                                        $overall_rating = 0;

                                        if ($rating_result->num_rows > 0) {
                                            $rating_data = $rating_result->fetch_assoc();
                                            $overall_rating = $rating_data['overall_rating'];
                                        }

                                        echo '<li>
                            <div class="list-group-item list-group-item-action rounded border-0 mb-1 p-3">
                            <p><img src="../assets/images/Hotelimages/' . htmlspecialchars($row["hotelimg"]) . '" alt="Hotel Image" style="max-width: 100px; max-height: 100px;"></p>';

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

                                        echo '<h6 class="mb-2"> ' . htmlspecialchars($row["hotelname"]) . ' in ' . htmlspecialchars($row["hotelcity"]) . '</h6>
                                <p class="mb-0 small">Booked by: ' . htmlspecialchars($row["username"]) . ' (' . htmlspecialchars($user["email"]) . ')</p>
                                <p class="mb-0 small"><span class="text-warning">Check-in </span>: ' . htmlspecialchars($row["checkindate"]) . '</p>
                                <p class="mb-0 small"><span class="text-primary">Check-out </span>: ' . htmlspecialchars($row["checkoutdate"]) . '</p><br>
                                <button class="btn btn-success btn-sm mt-2" onclick="updateStatus(' . htmlspecialchars($row["bookingid"]) . ', \'Booked\')">Accept</button>
                                <button class="btn btn-danger btn-sm mt-2" onclick="updateStatus(' . htmlspecialchars($row["bookingid"]) . ', \'Rejected\')">Reject</button>
                            </div>
                        </li>';

                                        $stmt->close();
                                        $rating_stmt->close();
                                    }
                                } else {
                                    echo '<li class="list-group-item border-0 p-3">No new bookings.</li>';
                                }
                                $conn->close();
                                ?>
                            </ul>
                        </div>
                        <div class="card-footer bg-transparent text-center border-top">
                            <a href="all_activity" class="btn btn-sm btn-link mb-0 p-0">See all incoming activity</a>
                        </div>
                    </div>
                </div>

                <!-- JavaScript to handle accept/reject actions -->
          <!-- Toast container -->
<div id="toastBox" style="position: fixed; top: 20px; right: 20px; z-index: 9999;"></div>

<script>
function showToast(message, type) {
    const toastBox = document.getElementById("toastBox");

    const toast = document.createElement("div");
    toast.className = "alert alert-" + type + " alert-dismissible fade show";
    toast.style.minWidth = "250px";
    toast.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;

    toastBox.appendChild(toast);

    // Automatically remove toast after 3 seconds
    setTimeout(() => toast.remove(), 3000);
}

function updateStatus(bookingId, status) {
    fetch('update_status', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ bookingid: bookingId, status: status }),
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast('Status updated successfully', 'success');

            // Delay reload so user can see the toast
            setTimeout(() => {
                location.reload();
            }, 1500);

        } else {
            showToast('Error updating status', 'danger');
        }
    })
    .catch((error) => {
        console.error('Error:', error);
        showToast('Something went wrong', 'danger');
    });
}
</script>




                <!-- Notification dropdown menu END -->
            </li>
            <!-- Notification dropdown END -->





            <!-- Profile dropdown START -->
            <li class="nav-item ms-3 dropdown">
                <!-- Avatar -->
                <a class="avatar avatar-xs p-0" href="#" id="profileDropdown" role="button" data-bs-auto-close="outside" data-bs-display="static" data-bs-toggle="dropdown" aria-expanded="false">
                    <?php if ($userDetails['profile']) : ?>
                        <img class="avatar-img rounded-circle shadow" src="../assets/images/Agent/<?php echo $userDetails['profile']; ?>" alt="avatar">
                    <?php else : ?>
                        <img class="avatar-img rounded-circle shadow" src="../assets/images/user/Profile.png" alt="Profile">
                    <?php endif; ?>
                </a>

                <!-- Profile dropdown START -->
                <ul class="dropdown-menu dropdown-animation dropdown-menu-end shadow pt-3" aria-labelledby="profileDropdown">
                    <!-- Profile info -->
                    <li class="px-3 mb-3">
                        <div class="d-flex align-items-center">
                            <!-- Avatar -->
                            <div class="avatar me-3">
                                <?php if ($userDetails['profile']) : ?>
                                    <img class="avatar-img rounded-circle shadow" src="../assets/images/Agent/<?php echo $userDetails['profile']; ?>" alt="avatar">
                                <?php else : ?>
                                    <img class="avatar-img rounded-circle shadow" src="../assets/images/user/Profile.png" alt="Profile">
                                <?php endif; ?>
                            </div>
                            <div>
                                <a class="h6 mt-2 mt-sm-0" href="#"><?php echo $userDetails['username']; ?></a>
                                <p class="small m-0"><?php echo $userDetails['agentemail']; ?></p>
                            </div>
                        </div>
                    </li>

                    <!-- Links -->
                    <li> <hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="agent-bookings"><i class="bi bi-bookmark-check fa-fw me-2"></i>My Bookings</a></li>
                    <li><a class="dropdown-item" href="agent-settings"><i class="bi bi-gear fa-fw me-2"></i>Settings</a></li>
                    <li><a class="dropdown-item bg-danger-soft-hover" href="logoutagent"><i class="bi bi-power fa-fw me-2"></i>Sign Out</a></li>
                    <li> <hr class="dropdown-divider"></li>

                    <!-- Dark mode options START -->
                    <li>
                        <div class="nav-pills-primary-soft theme-icon-active d-flex justify-content-between align-items-center p-2 pb-0">
                            <span>Mode:</span>
                            <button type="button" class="btn btn-link nav-link text-primary-hover mb-0 p-0" data-bs-theme-value="light" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Light">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-sun fa-fw mode-switch" viewBox="0 0 16 16">
                                    <path d="M8 11a3 3 0 1 1 0-6 3 3 0 0 1 0 6zm0 1a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM8 0a.5.5 0 0 1 .5.5v2a.5.5 0 0 1-1 0v-2A.5.5 0 0 1 8 0zm0 13a.5.5 0 0 1 .5.5v2a.5.5 0 0 1-1 0v-2A.5.5 0 0 1 8 13zm8-5a.5.5 0 0 1-.5.5h-2a.5.5 0 0 1 0-1h2a.5.5 0 0 1 .5.5zM3 8a.5.5 0 0 1-.5.5h-2a.5.5 0 0 1 0-1h2A.5.5 0 0 1 3 8zm10.657-5.657a.5.5 0 0 1 0 .707l-1.414 1.415a.5.5 0 1 1-.707-.708l1.414-1.414a.5.5 0 0 1 .707 0zm-9.193 9.193a.5.5 0 0 1 0 .707L3.05 13.657a.5.5 0 0 1-.707-.707l1.414-1.414a.5.5 0 0 1 .707 0zm9.193 2.121a.5.5 0 0 1-.707 0l-1.414-1.414a.5.5 0 0 1 .707-.707l1.414 1.414a.5.5 0 0 1 0 .707zM4.464 4.465a.5.5 0 0 1-.707 0L2.343 3.05a.5.5 0 1 1 .707-.707l1.414 1.414a.5.5 0 0 1 0 .708z"/>
                                    <use href="#"></use>
                                </svg>
                            </button>
                            <button type="button" class="btn btn-link nav-link text-primary-hover mb-0 p-0" data-bs-theme-value="dark" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Dark">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-moon-stars fa-fw mode-switch" viewBox="0 0 16 16">
                                    <path d="M6 .278a.768.768 0 0 1 .08.858 7.208 7.208 0 0 0-.878 3.46c0 4.021 3.278 7.277 7.318 7.277.527 0 1.04-.055 1.533-.16a.787.787 0 0 1 .81.316.733.733 0 0 1-.031.893A8.349 8.349 0 0 1 8.344 16C3.734 16 0 12.286 0 7.71 0 4.266 2.114 1.312 5.124.06A.752.752 0 0 1 6 .278zM4.858 1.311A7.269 7.269 0 0 0 1.025 7.71c0 4.02 3.279 7.276 7.319 7.276a7.316 7.316 0 0 0 5.205-2.162c-.337.042-.68.063-1.029.063-4.61 0-8.343-3.714-8.343-8.29 0-1.167.242-2.278.681-3.286z"/>
                                    <path d="M10.794 3.148a.217.217 0 0 1 .412 0l.387 1.162c.173.518.579.924 1.097 1.097l1.162.387a.217.217 0 0 1 0 .412l-1.162.387a1.734 1.734 0 0 0-1.097 1.097l-.387 1.162a.217.217 0 0 1-.412 0l-.387-1.162A1.734 1.734 0 0 0 9.31 6.593l-1.162-.387a.217.217 0 0 1 0-.412l1.162-.387a1.734 1.734 0 0 0 1.097-1.097l.387-1.162zM13.863.099a.145.145 0 0 1 .274 0l.258.774c.115.346.386.617.732.732l.774.258a.145.145 0 0 1 0 .274l-.774.258a1.156 1.156 0 0 0-.732.732l-.258.774a.145.145 0 0 1-.274 0l-.258-.774a1.156 1.156 0 0 0-.732-.732l-.774-.258a.145.145 0 0 1 0-.274l.774-.258c.346-.115.617-.386.732-.732L13.863.1z"/>
                                    <use href="#"></use>
                                </svg>
                            </button>
                            <button type="button" class="btn btn-link nav-link text-primary-hover mb-0 p-0 active" data-bs-theme-value="auto" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Auto">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-circle-half fa-fw mode-switch" viewBox="0 0 16 16">
                                    <path d="M8 15A7 7 0 1 0 8 1v14zm0 1A8 8 0 1 1 8 0a8 8 0 0 1 0 16z"/>
                                    <use href="#"></use>
                                </svg>
                            </button>
                        </div>
                    </li>
                    <!-- Dark mode options END-->
                </ul>
                <!-- Profile dropdown END -->
            </li>
            <!-- Profile dropdown END -->

            <!-- Button -->

        </ul>
        <!-- Profile and Notification START -->

    </div>
</nav>