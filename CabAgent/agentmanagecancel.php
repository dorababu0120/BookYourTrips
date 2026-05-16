<?php
session_start();
include('../db.php');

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


// --- POST PROCESSING START ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['Agentcancel'])) {
        $userbillingId = mysqli_real_escape_string($conn, $_POST['userbillingId']);
        $description = mysqli_real_escape_string($conn, $_POST['description']);
        $username = mysqli_real_escape_string($conn, $_POST['username']);
        $useremail = mysqli_real_escape_string($conn, $_POST['useremail']);
        $booking_cancel_reason = mysqli_real_escape_string($conn, $_POST['driver_cancel_reason']);

        $full_description = "Agent Cancel: " . $booking_cancel_reason . " - " . $description;
        $sql = "INSERT INTO cancel (bookingid, description, username, email, cancellation_reason)
                VALUES ('$userbillingId', '$full_description', '$username', '$useremail', '$booking_cancel_reason')
                ON DUPLICATE KEY UPDATE description = '$full_description', cancellation_reason = '$booking_cancel_reason'";

        if (mysqli_query($conn, $sql)) {
            $updatesql = "UPDATE billing_details 
                          SET cancelReason = '$booking_cancel_reason', 
                              description = '$description', 
                              Status = 'Agent Cancel', 
                              cancellationTime = NOW() 
                          WHERE id = '$userbillingId'";

            if (mysqli_query($conn, $updatesql)) {
                $selectSql = "SELECT bd.HalforFullPayment, c.RefundType
                              FROM billing_details bd
                              JOIN cabs c ON bd.cab_booking_id = c.cabid
                              WHERE bd.id = '$userbillingId'";
                $result = mysqli_query($conn, $selectSql);

                $refundAmount = 0;
                if ($result && mysqli_num_rows($result) > 0) {
                    $row = mysqli_fetch_assoc($result);
                    $refundAmount = $row['HalforFullPayment'];
                    
                    $updateRefundSql = "UPDATE billing_details 
                                        SET RefundAmount = '$refundAmount', RefundPercentage = '100' 
                                        WHERE id = '$userbillingId'";
                    mysqli_query($conn, $updateRefundSql);
                }

                mysqli_query($conn, "UPDATE cabs 
                                    JOIN billing_details ON cabs.cabid = billing_details.cab_booking_id
                                    SET cabstatus = 'Active'
                                    WHERE billing_details.id = '$userbillingId'");

                $fetchDetailsSql = "SELECT * FROM billing_details WHERE id = '$userbillingId'";
                $detailsResult = mysqli_query($conn, $fetchDetailsSql);
                if ($detailsResult && mysqli_num_rows($detailsResult) > 0) {
                    while ($row = mysqli_fetch_assoc($detailsResult)) {
                        $Id = $row['id'];
                        $driverid = $row['driver_booking_id'];
                        $billingname = $row['billing_name'];
                        $fromloc = $row['FromLocation'];
                        $ToLoc = $row['ToLocation'];
                        $cReason = $row['cancelReason'];
                        $userId = $row['user_register_id'];

                        $insertNotifSql = "INSERT INTO notification (driver_booking_id, billing_name, FromLocation, ToLocation, cancelReason, Status, seen, billingid, userid) 
                                           VALUES ('$driverid', '$billingname', '$fromloc', '$ToLoc', '$cReason', 'Cancel', FALSE, '$Id', '$userId')";
                        mysqli_query($conn, $insertNotifSql);
                    }
                }

                $_SESSION['toast'] = "Cancellation successful. Refund Amount: ₹$refundAmount";
                $_SESSION['toast_type'] = "success";
                header("Location: cancel.php?AgentCancelId=$userbillingId");
                exit();
            } else {
                $_SESSION['toast'] = "Error updating billing details: " . mysqli_error($conn);
                $_SESSION['toast_type'] = "danger";
                header("Location: agentmanagecancel.php?AgentCancelId=$userbillingId");
                exit();
            }
        } else {
            $_SESSION['toast'] = "Error adding cancellation request: " . mysqli_error($conn);
            $_SESSION['toast_type'] = "danger";
            header("Location: agentmanagecancel.php?AgentCancelId=$userbillingId");
            exit();
        }
    }
}
// --- POST PROCESSING END ---
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <title>Agent Manage bookings - BookYourTrips</title>

    <!-- Meta Tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="author" content="">
    <meta name="description" content="Efficiently manage your bookings as an agent. View, update, and track bookings for a seamless experience. Stay organized and provide the best service to your clients.">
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
        <section>
            <div class="container">
                <div class="row g-4 g-lg-5">

                    <!-- Left side content START -->
                    <div class="col-xl-12">
                        <div class="vstack gap-5">
                            <!-- Hotel information START -->
                            <div class="card shadow">
                                <!-- Card header -->
                                <div class="card-header p-4 border-bottom">
                                    <!-- Title -->
                                    <h3 class="mb-0"><i class="fa-solid fa-cab me-2"></i>Cab Information</h3>
                                </div>
                                <?php
                                include "../db.php";

                                if (isset($_GET['AgentCancelId'])) {
                                    $manageid = mysqli_real_escape_string($conn, $_GET['AgentCancelId']);

                                    $sql = "SELECT bd.*, c.*, d.*, bd.id AS billingId, bd.user_register_id AS uId
                                            FROM billing_details bd
                                            JOIN cabs c ON bd.cab_booking_id = c.cabid
                                            JOIN driver d ON bd.driver_booking_id = d.id
                                            WHERE bd.id = '$manageid'";

                                    $result = mysqli_query($conn, $sql);

                                    if ($result && mysqli_num_rows($result) > 0) {
                                        $row = mysqli_fetch_assoc($result);

                                        $boId = $row['billingId'];
                                        $user_id = $row['uId'];
                                        $from = $row['FromLocation'];
                                        $to = $row['ToLocation'];
                                        
                                        $floc_parts = explode(",", $from);
                                        $pickup = $floc_parts[0];
                                        
                                        $totalprice = $row['TotalPrice'];
                                        $bookeddate = $row['created_at'];
                                        $date = new DateTime($bookeddate);
                                        $formattedDate = $date->format('d F Y');
                                        
                                        $totalPrice = $row['TotalPrice'];
                                        $paidPrice = $row['HalforFullPayment'];
                                        $Price = isset($row['CouponTotalPrice']) ? $row['CouponTotalPrice'] : 0;
                                        $cPrice = isset($row['CouponPrice']) ? $row['CouponPrice'] : 0;

                                        $company = $row['company'];
                                        $cname = $row['carName'];
                                        $rating = $row['rating'];
                                        $flocation = $row['FromLocation'];
                                        $tolocation = $row['ToLocation'];
                                        
                                        $pdate = $row['pickupdate'];
                                        $dateObj = new DateTime($pdate);
                                        $formattedDate = $dateObj->format('d M Y'); 
                                        
                                        $ptime = $row['pickuptime'];
                                        $rtype = $row['RouteType'];
                                        $routetype = $row['RouteType'];
                                        $carModel = $row['carModel'];
                                        $uname = $row['billing_name'];
                                        $uemail = $row['Email'];
                                        $drop = $row['dropadd'];
                                        $gender = $row['gender'];
                                        $bname = $row['billing_name'];

                                        $totalPrice = floatval($totalPrice);
                                        $cPrice = floatval($row['CouponPrice']);
                                        $expectedFullPayment = round($totalPrice - $cPrice);
                                        if ($paidPrice >= $expectedFullPayment) {
                                            $frhp = "Full Payment";
                                        } elseif ($expectedFullPayment > 0 && ($paidPrice >= ($expectedFullPayment / 2))) {
                                            $frhp = "Half Payment";
                                        } else {
                                            $frhp = "Pending Payment";
                                        }
                                    } else {
                                        echo "No Booking Found or Error: " . mysqli_error($conn);
                                    }
                                    $conn->close();
                                }
                                ?>

                                <!-- Card body START -->
                                <div class="card-body p-4">
                                    <!-- Card list START -->
                                    <div class="card mb-4">
                                        <div class="row align-items-center">
                                            <!-- Image -->
                                            <div class="col-sm-6 col-md-3">
                                                <?php
                                                switch ($carModel) {
                                                    case 'Sedan':
                                                        echo '<img src="../assets/images/cab/seadan.png" alt="">';
                                                        break;
                                                    case 'SUV':
                                                        echo '<img src="../assets/images/cab/suv.png" alt="">';
                                                        break;
                                                    case 'HATCHBACK':
                                                        echo '<img src="../assets/images/cab/hatchback.png" alt="">';
                                                        break;
                                                    case 'Coupe':
                                                        echo '<img src="../assets/images/cab/coupe.png" alt="">';
                                                        break;
                                                    case 'Convertible':
                                                        echo '<img src="../assets/images/cab/convertible.png" alt="">';
                                                        break;
                                                    default:
                                                        echo '<img src="../assets/images/category/cab/seadan.png" alt="">';
                                                        break;
                                                }
                                                ?>

                                            </div>

                                            <!-- Card Body -->
                                            <div class="col-sm-6 col-md-9">
                                                <div class="card-body pt-3 pt-sm-0 p-0">
                                                    <!-- Title -->
                                                    <h5 class="card-title"><a href=""><?php echo $company . " " . $cname ?></a>
                                                    </h5>
                                                    <p class="small mb-2"><i class="bi bi-geo-alt me-2"></i><?php echo $flocation . " - " . $tolocation ?></p>

                                                    <!-- Rating star -->
                                                    <?php


                                                    $fullStars = floor($rating);
                                                    $halfStar = $rating - $fullStars;
                                                    $emptyStars = 5 - ceil($rating);

                                                    for ($i = 0; $i < $fullStars; $i++) {
                                                        echo '<i class="fa-solid fa-star text-warning"></i>';
                                                    }
                                                    if ($halfStar >= 0.5) {
                                                        echo '<i class="fa-solid fa-star-half-alt text-warning"></i>';
                                                    }


                                                    for ($i = 0; $i < $emptyStars; $i++) {
                                                        echo '<i class="fa-solid fa-star text-muted"></i>';
                                                    }
                                                    echo '<span class="ms-2 h6 small fw-bold mb-0">' . number_format($rating, 1) . '/5.0</span>';
                                                    ?>

                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                    <!-- Card list END -->

                                    <!-- Information START -->
                                    <div class="row g-4">
                                        <!-- Item -->
                                        <div class="col-lg-4">
                                            <div class="bg-light py-3 px-4 rounded-3">
                                                <h6 class="fw-light small mb-1">Pickup date</h6>
                                                <h5 class="mb-1"><?php echo $formattedDate ?></h5>
                                                <!-- <small><i class="bi bi-alarm me-1"></i>12:30 pm</small> -->
                                            </div>
                                        </div>

                                        <!-- Item -->
                                        <div class="col-lg-4">
                                            <div class="bg-light py-3 px-4 rounded-3">
                                                <h6 class="fw-light small mb-1">Pickup Time</h6>
                                                <h5 class="mb-1"><?php echo $ptime ?></h5>
                                                <!-- <small><i class="bi bi-alarm me-1"></i>4:30 pm</small> -->
                                            </div>
                                        </div>

                                        <!-- Item -->
                                        <div class="col-lg-4">
                                            <div class="bg-light py-3 px-4 rounded-3">
                                                <h6 class="fw-light small mb-1">Route Type</h6>
                                                <h5 class="mb-1"><?php echo $rtype ?></h5>
                                                <!-- <small><i class="bi bi-brightness-high me-1"></i>3 Nights - 4 Days</small> -->
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Information END -->


                                </div>
                                <!-- Card body END -->
                            </div>
                            <!-- Hotel information END -->

                            <!-- Guest detail START -->
                            <div class="card shadow">
                                <!-- Card header -->
                                <div class="card-header border-bottom p-4" style="display:flex;justify-content:space-between;align-items:center;">
                                    <h4 class="card-title mb-0"><i class="bi bi-people-fill me-2"></i>Guest Details</h4>
                                    <button type="button" class="btn btn-danger  text-white" data-bs-toggle="modal" data-bs-target="#cancellation">
                                        Cancel Your Ride
                                    </button>
                                </div>

                                <!-- Card body START -->


                                <div class="card-body p-4">
                                    <!-- Form START -->

                                    <div class="row justify-content-between text-start mb-4">
                                        <div class="col-md-6" style="padding-left: 50px;">
                                            <ul class="list-group list-group-borderless">
                                                <li class="list-group-item d-flex">
                                                    <span style="display: inline-block; width: 150px;">User id:</span>
                                                    <span class="h6 fw-normal mb-0 ms-1"><?php echo $user_id ?></span>
                                                </li>
                                                <li class="list-group-item d-flex">
                                                    <span style="display: inline-block; width: 150px;">Payment ID:</span>
                                                    <span class="h6 fw-normal mb-0 ms-1">19960701<?php echo $boId ?></span>
                                                </li>
                                                <li class="list-group-item d-flex">
                                                    <span style="display: inline-block; width: 150px;">From:</span>
                                                    <span class="h6 fw-normal mb-0 ms-1"><?php echo $pickup ?></span>
                                                </li>
                                                <li class="list-group-item d-flex">
                                                    <span style="display: inline-block; width: 150px;">Payment Method:</span>
                                                    <span class="h6 fw-normal mb-0 ms-1">Credit card</span>
                                                </li>
                                                <li class="list-group-item d-flex">
                                                    <span style="display: inline-block; width: 150px;">Car Name:</span>
                                                    <span class="h6 fw-normal mb-0 ms-1"><?php echo $company ?></span>
                                                </li>
                                                <li class="list-group-item d-flex">
                                                    <span style="display: inline-block; width: 150px;">Total Price:</span>
                                                    <span class="h6 fw-normal mb-0 ms-1">₹<?php echo $paidPrice ?></span>
                                                </li>
                                            </ul>
                                        </div>

                                        <div class="col-md-6" style="width: 43%;">
                                            <ul class="list-group list-group-borderless">
                                                <li class="list-group-item d-flex">
                                                    <span style="display: inline-block; width: 150px;">User Name:</span>
                                                    <span class="h6 fw-normal mb-0 ms-1"><?php echo $fname ?></span>
                                                </li>
                                                <li class="list-group-item d-flex">
                                                    <span style="display: inline-block; width: 150px;">Passenger Name:</span>
                                                    <span class="h6 fw-normal mb-0 ms-1"><?php echo $bname ?></span>
                                                </li>
                                                <li class="list-group-item d-flex">
                                                    <span style="display: inline-block; width: 150px;">To:</span>
                                                    <span class="h6 fw-normal mb-0 ms-1"><?php echo $drop ?></span>
                                                </li>
                                                <li class="list-group-item d-flex">
                                                    <span style="display: inline-block; width: 150px;">Trip Type:</span>
                                                    <span class="h6 fw-normal mb-0 ms-1"><?php echo $routetype ?></span>
                                                </li>
                                                <li class="list-group-item d-flex">
                                                    <span style="display: inline-block; width: 150px;">Gender:</span>
                                                    <span class="h6 fw-normal mb-0 ms-1"><?php echo $gender ?></span>
                                                </li>
                                                <li class="list-group-item d-flex">
                                                    <span style="display: inline-block; width: 150px;">Full/Half Payment:</span>
                                                    <span class="h6 fw-normal mb-0 ms-1"><?php echo $frhp ?></span>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>


                                <!-- Card body END -->
                            </div>
                            <!-- Guest detail END -->

                        </div>
                    </div>
                    <!-- Left side content END -->


                    <!-- Right side content START -->
                    <aside class="col-xl-4">
                        <div class="row g-4">

                            <!-- Cancellation modal START -->
                            <div class="modal fade" id="cancellation" aria-hidden="true">
                                <div class="modal-dialog modal-md">
                                    <div class="modal-content">
                                        <!-- Title -->
                                        <div class="modal-header">
                                            <h5 class="modal-title mb-2" id="cancellationlabel">Reason for Cab Cancellation</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <!-- Body -->
                                        <div class="modal-body p-3 mt-3">
                                            <form method="POST" action="">
                                                <!-- Choose type -->
                                                <div class="col-12 mt-2 mb-1">
                                                    <label class="form-label">Choose Cancellation Reason *</label>
                                                    <select class="form-select js-choice" id="cancel_reason" name="driver_cancel_reason">
                                                        <option value="">Select reason</option>
                                                        <option value="Vehicle Breakdown">Vehicle Breakdown</option>
                                                        <option value="Personal Emergency">Personal Emergency</option>
                                                        <option value="Health Issues">Health Issues</option>
                                                        <option value="Bad Weather">Bad Weather</option>
                                                        <option value="Traffic Conditions">Traffic Conditions</option>
                                                        <option value="No Response">No Response</option>
                                                        <option value="Other">Other</option>
                                                    </select>
                                                </div>
                                                <input type="hidden" name="userbillingId" value="<?php echo htmlspecialchars($manageid); ?>" />
                                                <input type="hidden" name="username" value="<?php echo htmlspecialchars($uname); ?>" />
                                                <input type="hidden" name="useremail" value="<?php echo htmlspecialchars($uemail); ?>" />
                                                <!-- Hidden input for cab_booking_id -->
                                                <!--<input type="hidden" name="cab_booking_id" value="<php echo htmlspecialchars($_GET['cab_booking_id']); ?>" />-->
                                                <!-- Short description -->
                                                <div class="col-12 mt-2 mb-3">
                                                    <label class="form-label">Short description *</label>
                                                   <textarea class="form-control" id="description" rows="4" placeholder="Enter keywords" name="description"></textarea>
                                                </div>
                                                <div class="text-end">
                                                    <button type="submit" name="Agentcancel" onclick="return validateCancel()" class="btn btn-primary next-btn mb-0">Confirm</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </aside>
                    <!-- Right side content END -->
                </div> <!-- Row END -->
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
    <script>
function validateCancel(){

    var reason = document.getElementById("cancel_reason").value;
    var desc = document.getElementById("description").value.trim();

    if(reason == ""){
        showToast("Please select cancellation reason", "danger");
        return false;
    }

    if(desc == ""){
        showToast("Description cannot be empty", "danger");
        return false;
    }

    var letters = /^[A-Za-z ]{3,}$/;

    if(!letters.test(desc)){
        showToast("Description must contain only alphabets and minimum 3 characters", "danger");
        return false;
    }

    return true;
}
</script>

</body>


</html>