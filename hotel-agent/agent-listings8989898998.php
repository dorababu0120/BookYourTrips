<?php

session_start();
include('../db.php');
$username = $_SESSION['agentemail'];
$result = mysqli_query($conn, "SELECT * FROM agentlogin WHERE agentemail = '$username'");
$userDetails = mysqli_fetch_assoc($result);
$id = $userDetails['agentid'];
?>
<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Agent Listings | BookYourTrips</title>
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
                    <h1 class="fs-4 mb-0"><i class="bi bi-journals fa-fw me-1"></i>Listings</h1>
                </div>
            </div>
            <!-- Title END -->
            <?php
            include('../db.php');
            $sql1 = "SELECT COUNT(*) AS count FROM hotelnew WHERE agentid = $id";
            $result1 = mysqli_query($conn, $sql1);
            $row1 = mysqli_fetch_assoc($result1);
            $count1 = $row1['count'];
            $sql2 = "SELECT COUNT(*) AS count FROM hoteldetails WHERE agentid = $id";
            $result2 = mysqli_query($conn, $sql2);
            $row2 = mysqli_fetch_assoc($result2);
            $count2 = $row2['count'];
            $sql3 = "SELECT COUNT(DISTINCT roomno) AS count FROM bookings WHERE agentid = $id";
            $result3 = mysqli_query($conn, $sql3);
            $row3 = mysqli_fetch_assoc($result3);
            $count3 = $row3['count'];
            $sql4 = "SELECT SUM(price) AS total_income FROM bookings WHERE agentid = $id";
            $result4 = mysqli_query($conn, $sql4);
            $row4 = mysqli_fetch_assoc($result4);
            $totalIncome = $row4['total_income'];
            $availablerooms=$count2-$count3;
            ?>
            <!-- Counter START -->
            <div class="row g-4">

                <!-- Earning item -->
  <div class="col-md-6 col-xl-4">
    <div class="card card-body border p-4 h-100">
        <h6>Earning
            <a tabindex="0" class="h6 mb-0" role="button" data-bs-toggle="popover" data-bs-trigger="focus" data-bs-placement="top" data-bs-content="Total earnings from bookings">
                <i class="bi bi-info-circle-fill small"></i>
            </a>
        </h6>
  <?php
include('../db.php');

// SESSION AGENT ID (replace $id with your session variable if needed)
$agentid = isset($id) ? intval($id) : 0;

// Fetch total earnings for the agent
$sql = "SELECT SUM(price) AS total_earning FROM bookings WHERE agentid = $agentid AND status='booked'";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);
$total_earning = $row['total_earning'] ?? 0;

// Function to format amounts like 11.4K
function formatAmount($amount) {
    if ($amount >= 1000) return number_format($amount / 1000, 1) . 'K';
    return number_format($amount);
}

$total_earning_formatted = formatAmount($total_earning);
?>

        <h2 class="text-success">₹<?php echo $total_earning_formatted; ?></h2>

        <!-- <div class="mt-auto text-primary-hover">
            <a href="reports.php" class="text-decoration-underline p-0 mb-0">View statement</a>
        </div> -->
    </div>
</div>

                <!-- Booked Rooms item -->
                <div class="col-md-6 col-xl-4">
                    <div class="card card-body border p-4 h-100">
                        <h6>Booked Rooms</h6>
                        <h2 class="text-info"><?php echo $count3?></h2>
                        <!-- <p class="mb-2"><span class="text-danger me-1"><?php echo $count2?></span>Total Rooms</p> -->
                        <!-- <div class="mt-auto text-primary-hover"><a href="#" class="text-decoration-underline p-0 mb-0">View Bookings</a></div> -->
                    </div>
                </div>

                <!-- Available Rooms item -->
                <div class="col-md-6 col-xl-4">
                    <div class="card card-body border p-4 h-100">
                        <h6>Available Rooms</h6>
                        <h2 class="text-warning"><?php echo $availablerooms?></h2>
                        <!-- <p class="mb-2"><span class="text-danger me-1"><?php echo $count2?></span>Total Rooms</p> -->
                        <!-- <div class="mt-auto text-primary-hover"><a href="#" class="text-decoration-underline p-0 mb-0">View Rooms</a></div> -->
                    </div>
                </div>

            </div>
            <!-- Counter END -->

            <!-- Listing table START -->
            <div class="row">
                <div class="col-12">

                    <div class="card border">
                        <!-- Card header -->
<?php
include('../db.php');
$id = intval($id); // Current agent ID

// Count hotels for this agent
$countQuery = mysqli_query($conn, "
    SELECT COUNT(*) AS total 
    FROM hotelnew 
    WHERE agentid=$id
");
$countData = mysqli_fetch_assoc($countQuery);
$count1 = $countData['total'] ?? 0;

// Fetch hotels for this agent
$sql = "SELECT * FROM hotelnew WHERE agentid=$id ORDER BY hotelId DESC";
$result = mysqli_query($conn, $sql);
?>

<div class="card border">

    <!-- Card Header -->
    <div class="card-header border-bottom d-flex align-items-center">
        <h5 class="card-header-title mb-0">
            My Hotels
            <span class="badge bg-primary bg-opacity-10 text-primary ms-2">
                <?php echo $count1; ?> <?php echo ($count1 == 1) ? 'Hotel' : 'Hotels'; ?>
            </span>
        </h5>

        <!-- Add Button -->
        <!-- <a href="agent-add-hotel-listing" class="btn btn-sm btn-primary ms-auto">
            <i class="bi bi-plus-lg me-1"></i>Add New Listing
        </a> -->
    </div>

    <style>
        .disabled-card {
            opacity: 0.5;
            pointer-events: none;
        }
    </style>

    <!-- Card Body -->
    <div class="card-body vstack gap-3">

        <?php
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {

                $hotelId = $row['hotelId'];
                $hotelName = $row['hotelname'];
                $hotelImgArr = array_filter(array_map('trim', explode(",", $row['hotelimg'])));
                $firstImg = !empty($hotelImgArr) ? $hotelImgArr[0] : 'default.jpg';
                $status = $row['status'];
                $location = $row['city'] . ", " . $row['state'] . ", " . $row['country'];
                // $basePrice = $row['baseprice'];
                $hotelId = $row['hotelId'];

$priceQuery = mysqli_query($conn, "
    SELECT price, discount 
    FROM hoteldetails 
    WHERE hotelid = $hotelId 
    AND price = (SELECT MIN(price) FROM hoteldetails WHERE hotelid = $hotelId)
    LIMIT 1
");

$priceData = mysqli_fetch_assoc($priceQuery);
$basePrice = $priceData['price'] ?? 0;
$discount = $priceData['discount'] ?? 0;
$finalPrice = floor($basePrice - ($basePrice * $discount / 100));
        ?>

        <!-- Hotel Card -->
        <div class="card border p-2 <?php echo ($status === 'disabled') ? 'disabled-card' : ''; ?>">
            <div class="row g-4">

                <!-- Hotel Image -->
                <div class="col-md-3 col-lg-2">
                    <img src="../assets/images/Hotelimages/<?php echo $firstImg; ?>" 
                         class="card-img rounded-2" alt="Hotel Image">
                </div>

                <!-- Hotel Details -->
                <div class="col-md-9 col-lg-10">
                    <div class="card-body d-flex flex-column p-0 h-100">

                        <!-- Hotel Name -->
                        <h5 class="card-title mb-1"><?php echo htmlspecialchars($hotelName); ?></h5>

                        <!-- Location -->
                        <p class="mb-1"><i class="bi bi-geo-alt"></i> <?php echo htmlspecialchars($location); ?></p>

                        <!-- Price -->
                        <div class="d-flex align-items-center mb-1">
                            <h5 class="fw-bold mb-0 me-1">Starting at ₹<?php echo $finalPrice; ?></h5>
                            <span class="mb-0 me-2">/day</span>
                            <?php if ($discount > 0): ?>
                                <span class="text-decoration-line-through text-muted small">₹<?php echo $basePrice; ?></span>
                            <?php endif; ?>
                        </div>

                        <!-- Buttons -->
                        <div class="d-sm-flex justify-content-sm-between align-items-center mt-3 mt-md-auto">
                            <div></div>
                            <div class="hstack gap-2 mt-3 mt-sm-0">
                                <!-- View -->
                                <a href="view-hotel.php?hotelId=<?php echo $hotelId; ?>" 
                                   class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-eye me-1"></i>View
                                </a>

                                <!-- Edit -->
                                <a href="edit-hotel.php?hotelId=<?php echo $hotelId; ?>" 
                                   class="btn btn-sm btn-primary">
                                    <i class="bi bi-pencil-square me-1"></i>Edit
                                </a>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>

        <?php
            }
        } else {
            echo "<p class='text-muted'>No hotels found for your account.</p>";
        }
        ?>

    </div>
</div>
<style>
.disabled-card {
    opacity: 0.5;
    pointer-events: none; /* disables clicks on card */
}
</style>


                        <!-- Card body END -->
                    </div>
                </div>
            </div>
            <!-- Listing table END -->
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
<script src="../assets/vendor/apexcharts/js/apexcharts.min.js"></script>
<script src="../assets/vendor/choices/js/choices.min.js"></script>

<!-- ThemeFunctions -->
<script src="../assets/js/functions.js"></script>

</body>


</html>