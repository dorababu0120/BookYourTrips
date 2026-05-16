<?php
session_start();
include('../db.php');

if (!isset($_SESSION['agentemail'])) {
    header("Location: agent-sign-in");
    exit();
}

// Retrieve the hotel-agent's email from the session
$agentEmail = $_SESSION['agentemail'];

// Fetch hotel-agent details using the hotel-agent's email
$result = mysqli_query($conn, "SELECT * FROM agentlogin WHERE agentemail = '$agentEmail'");

if ($result) {
    $userDetails = mysqli_fetch_assoc($result);

    if ($userDetails) {
        $id = $userDetails['agentid'];
    } else {
        echo "Agent not found.";
        exit();
    }
} else {
    echo "Error executing query: " . mysqli_error($conn);
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Agent User-room Detailes | BookYourTrips</title>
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
    <link rel="stylesheet" type="text/css" href="../assets/vendor/apexcharts/css/apexcharts.css">
    <link rel="stylesheet" type="text/css" href="../assets/vendor/choices/css/choices.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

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


    <?php
    include('../db.php');

    // Check if bookingid is set in the URL
    if (isset($_GET['bookingid'])) {
        $bookingid = $_GET['bookingid'];

        // Query to fetch booking details
        $sqlBooking = "SELECT bookingid, userid, agentid, username, hotelDetailId, bookeddate, hotelname, roomname, hotelcity, hotelid, checkindate, checkoutdate, totalnightsstayed, adultscount, childrencount, roomscount, price, status, roomno, floorno, hotelimg, cancellationstatus
                   FROM bookings
                   WHERE bookingid = ?";

        // Prepare SQL query to fetch user details
        $sqlUser = "SELECT r.email, r.mobile, r.location AS userLocation, r.image
                FROM register r
                JOIN bookings b ON r.userid = b.userid
                WHERE b.bookingid = ?";

        // Fetch booking details
        $stmtBooking = $conn->prepare($sqlBooking);
        $stmtBooking->bind_param("i", $bookingid);
        $stmtBooking->execute();
        $resultBooking = $stmtBooking->get_result();
        $bookingDetails = $resultBooking->fetch_assoc();
        $stmtBooking->close();

        // Fetch user details
        $stmtUser = $conn->prepare($sqlUser);
        $stmtUser->bind_param("i", $bookingid);
        $stmtUser->execute();
        $resultUser = $stmtUser->get_result();
        $userDetails = $resultUser->fetch_assoc();
        $stmtUser->close();

        // Merge user details into booking details
        if ($userDetails) {
            $bookingDetails = array_merge($bookingDetails, $userDetails);
        }

        // Display the details
        if ($bookingDetails) {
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
                                                    <img src="../assets/images/Hotelimages/<?php echo htmlspecialchars($bookingDetails['hotelimg']); ?>" class="card-img" alt="">
                                                </div>

                                                <!-- Card Body -->
                                                <div class="col-sm-6 col-md-9">
                                                    <div class="card-body pt-3 pt-sm-0 p-0">
                                                        <!-- Title -->
                                                        <h5 class="card-title"><a href="#"><?php echo htmlspecialchars($bookingDetails['hotelname']); ?></a></h5>
                                                        <h6 class="small mb-2"><a href="#"><?php echo htmlspecialchars($bookingDetails['roomname']); ?></a></h6>
                                                        <p class="small mb-2"><i class="bi bi-geo-alt me-2"></i><?php echo htmlspecialchars($bookingDetails['hotelcity']); ?></p>

                                                        <!-- Rating star -->
                                                        <?php
                                                        // Retrieve and calculate overall rating
                                                        $hotelId = $bookingDetails['hotelid'];
                                                        $query = "SELECT AVG(rating) AS overall_rating FROM review_table WHERE hotelId = '$hotelId'";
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
                                                    <h5 class="mb-1"><?php echo htmlspecialchars($bookingDetails['checkindate']); ?></h5>
                                                    <small><i class="bi bi-alarm me-1"></i>11:30 am</small>
                                                </div>
                                            </div>
<div class="toast-container position-fixed top-0 start-50 translate-middle-x p-3">
    <div id="liveToast" class="toast align-items-center text-bg-danger border-0">
        <div class="d-flex">
            <div class="toast-body" id="toastMessage"></div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    </div>
</div>

                                            <!-- Check-out -->
                                            <div class="col-lg-4">
                                                <div class="bg-light py-3 px-4 rounded-3">
                                                    <h6 class="fw-light small mb-1">Check out</h6>
                                                    <h5 class="mb-1"><?php echo htmlspecialchars($bookingDetails['checkoutdate']); ?></h5>
                                                    <small><i class="bi bi-alarm me-1"></i>11:30 am</small>
                                                </div>
                                            </div>

                                            <!-- Rooms & Guests -->
                                            <div class="col-lg">
                                                <div class="bg-light py-3 px-4 rounded-3">
                                                    <h6 class="fw-light small mb-1">Rooms & Guests</h6>
                                                    <h6 class="mb-1"><?php echo htmlspecialchars($bookingDetails['roomscount']) . ' Rooms - ' . ($bookingDetails['adultscount'] + $bookingDetails['childrencount']) . ' Guests'; ?></h6>
                                                    <small><i class="bi bi-brightness-high me-1"></i><?php echo htmlspecialchars($bookingDetails['totalnightsstayed']) . ' Nights'; ?></small>
                                                </div>
                                            </div>

                                            <!-- Floor Number -->
                                            <div class="col-lg-4">
                                                <div class="bg-light py-3 px-4 rounded-3">
                                                    <h6 class="fw-light small mb-1">Floor Number</h6>
                                                    <h5 class="mb-1"><?php echo htmlspecialchars($bookingDetails['floorno']); ?> Floor</h5>
                                                </div>
                                            </div>

                                            <!-- Room Number -->
                                            <div class="col-lg-4">
                                                <div class="bg-light py-3 px-4 rounded-3">
                                                    <h6 class="fw-light small mb-1">Room Number</h6>
                                                    <h5 class="mb-1"><?php echo htmlspecialchars($bookingDetails['roomno']); ?> Room</h5>
                                                </div>
                                            </div>

                                            <!-- Price -->
                                            <div class="col-lg">
                                                <div class="bg-light py-3 px-4 rounded-3">
                                                    <h6 class="fw-light small mb-1">Total Amount:</h6>
                                                    <h5 class="text-success mb-0">₹<?php echo htmlspecialchars($bookingDetails['price']); ?></h5>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- Information END -->

                                        <!-- Accept/Reject buttons -->
                                        <div class="mt-4">
                                            <button class="btn btn-success btn-sm" onclick="updateStatus(<?php echo $bookingDetails['bookingid']; ?>, 'Booked')">Accept</button>
                                            <button class="btn btn-danger btn-sm" onclick="updateStatus(<?php echo $bookingDetails['bookingid']; ?>, 'Rejected')">Reject</button>
                                        </div>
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
                                $image = htmlspecialchars($bookingDetails['image']);
                                $username = htmlspecialchars($bookingDetails['username']);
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
                                            <h6 class="fw-normal small mb-0"><a href="#"><?php echo htmlspecialchars($bookingDetails['email']); ?></a></h6>
                                        </div>
                                    </div>

                                    <!-- Phone -->
                                    <div class="d-flex align-items-center mb-3">
                                        <div class="icon-md bg-mode h6 mb-0 rounded-circle flex-shrink-0"><i class="bi bi-telephone-fill"></i></div>
                                        <div class="ms-2">
                                            <small>Phone</small>
                                            <h6 class="fw-normal small mb-0"><a href=""><?php echo htmlspecialchars($bookingDetails['mobile']); ?></a></h6>
                                        </div>
                                    </div>

                                    <!-- Address -->
                                    <div class="d-flex align-items-center mb-3">
                                        <div class="icon-md bg-mode h6 mb-0 rounded-circle flex-shrink-0"><i class="bi bi-geo-alt-fill"></i></div>
                                        <div class="ms-2">
                                            <small>Address</small>
                                            <h6 class="fw-normal small mb-0"><?php echo htmlspecialchars($bookingDetails['userLocation']); ?></h6>
                                        </div>
                                    </div>

                                    <!-- Booking Date -->
                                    <div class="d-flex align-items-center">
                                        <div class="icon-md bg-mode h6 mb-0 rounded-circle flex-shrink-0"><i class="bi bi-calendar-event"></i></div>
                                        <div class="ms-2">
                                            <small>Booking Date</small>
                                            <h6 class="fw-normal small mb-0"><?php echo htmlspecialchars($bookingDetails['bookeddate']); ?></h6>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Agent info END -->
                    </div> <!-- Row END -->
                </div>
            </section>

            <?php
        }
    }
    ?>

    <?php mysqli_close($conn); ?>
    <!-- JavaScript to handle accept/reject actions -->
<script>
function showToast(message, type){

    let toastBox = document.getElementById("toastBox");

    let toast = document.createElement("div");
    toast.className = "alert alert-" + type + " alert-dismissible fade show";
    toast.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;

    toastBox.appendChild(toast);

    setTimeout(() => {
        toast.remove();
    }, 3000);
}
</script>
<!-- Toast container -->
<div id="toastBox" style="position: fixed; top: 20px; right: 20px; z-index: 9999;"></div>

<script>
function showToast(message, type) {
    const toastBox = document.getElementById("toastBox");

    const toast = document.createElement("div");
    toast.className = "alert alert-" + type + " alert-dismissible fade show";
    toast.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;

    toastBox.appendChild(toast);

    // Remove after 3 seconds
    setTimeout(() => toast.remove(), 3000);
}

function updateStatus(bookingId, status) {
    fetch('update_status', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({ bookingid: bookingId, status: status }),
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast('Status updated successfully', 'success');

            // Delay redirect so toast is visible
            setTimeout(() => {
                window.location.href = 'all_activity';
            }, 1500);

        } else {
            showToast(data.message || 'Error updating status', 'danger');
        }
    })
    .catch((error) => {
        console.error('Error:', error);
        showToast('Something went wrong', 'danger');
    });
}
</script>



    <!-- =======================
    Page content START -->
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
<script src="../assets/vendor/apexcharts/js/apexcharts.min.js"></script>
<script src="../assets/vendor/choices/js/choices.min.js"></script>

<!-- ThemeFunctions -->
<script src="../assets/js/functions.js"></script>

</body>


</html>