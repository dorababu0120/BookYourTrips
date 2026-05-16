<?php
session_start();
include('../db.php');

if (!isset($_SESSION['agent_id'])) {
    header("Location: ../agentssignin");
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
    // 1. Reject Booking
    if (isset($_POST['Reject'])) {
        $id = mysqli_real_escape_string($conn, $_POST['id']);
        
        $selectUserDetailsSql = "SELECT id AS userbillingId, billing_name AS username, email, driver_booking_id, FromLocation, ToLocation, user_register_id FROM billing_details WHERE id = '$id'";
        $userDetailsResult = mysqli_query($conn, $selectUserDetailsSql);

        if ($userDetailsResult && mysqli_num_rows($userDetailsResult) > 0) {
            $userDetailsRow = mysqli_fetch_assoc($userDetailsResult);
            $userbillingId = $userDetailsRow['userbillingId'];
            $username = $userDetailsRow['username'];
            $useremail = $userDetailsRow['email'];
            $driverid = $userDetailsRow['driver_booking_id'];
            $fromloc = $userDetailsRow['FromLocation'];
            $ToLoc = $userDetailsRow['ToLocation'];
            $userId = $userDetailsRow['user_register_id'];

            $updateSql = "UPDATE billing_details SET Status = 'Agent Reject', rejectTime = NOW() WHERE id = '$id'";
            if (mysqli_query($conn, $updateSql)) {
                $selectSql = "SELECT HalforFullPayment FROM billing_details WHERE id = '$id'";
                $result = mysqli_query($conn, $selectSql);

                if ($result && mysqli_num_rows($result) > 0) {
                    $row = mysqli_fetch_assoc($result);
                    $totalAmount = $row['HalforFullPayment'];
                    $refundPercentage = 100;
                    $refundAmount = $totalAmount * ($refundPercentage / 100);

                    $updateRefundSql = "UPDATE billing_details SET refundAmount = '$refundAmount', refundPercentage = '$refundPercentage' WHERE id = '$id'";
                    mysqli_query($conn, $updateRefundSql);

                    $insertCancelSql = "INSERT INTO cancel (bookingid, description, username, email) 
                                        VALUES ('$userbillingId', 'Agent Reject', '$username', '$useremail')
                                        ON DUPLICATE KEY UPDATE description = 'Agent Reject'";
                    mysqli_query($conn, $insertCancelSql);

                    // Insert Notification
                    $insertNotifSql = "INSERT INTO notification (driver_booking_id, billing_name, FromLocation, ToLocation, Status, seen, billingid, userid) 
                                       VALUES ('$driverid', '$username', '$fromloc', '$ToLoc', 'Reject', FALSE, '$id', '$userId')";
                    mysqli_query($conn, $insertNotifSql);

                    $_SESSION['toast'] = "Rejection successfully.";
                    $_SESSION['toast_type'] = "success";
                    header("Location: newbookings.php");
                    exit();
                }
            }
        }
    }

    // 2. Accept Booking
    if (isset($_POST['Accept'])) {
        $id = mysqli_real_escape_string($conn, $_POST['id']);
        $newVCode = rand(1000, 9999);
        $updateSql = "UPDATE billing_details SET Status = 'Start', VerificationCode = '$newVCode', AcceptTime = NOW() WHERE id = '$id'";
        if (mysqli_query($conn, $updateSql)) {
            $fetchDetailsSql = "SELECT * FROM billing_details WHERE id = '$id'";
            $detailsResult = mysqli_query($conn, $fetchDetailsSql);
            if ($detailsResult && mysqli_num_rows($detailsResult) > 0) {
                $row = mysqli_fetch_assoc($detailsResult);
                $driverid = $row['driver_booking_id'];
                $billingname = $row['billing_name'];
                $fromloc = $row['FromLocation'];
                $ToLoc = $row['ToLocation'];
                $ver = $row['VerificationCode'];
                $userid = $row['user_register_id'];

                $insertNotifSql = "INSERT INTO notification (driver_booking_id, billing_name, FromLocation, ToLocation, VerificationCode, Status, seen, billingid, userid) 
                                   VALUES ('$driverid', '$billingname', '$fromloc', '$ToLoc', '$ver', 'Start', FALSE, '$id', '$userid')";
                mysqli_query($conn, $insertNotifSql);

                $_SESSION['toast'] = "Booking accepted successfully!";
                $_SESSION['toast_type'] = "success";
                header("Location: newbookings.php");
                exit();
            }
        }
    }

    // 3. Start Ride (Direct - if applicable)
    if (isset($_POST['startedRide'])) {
        $id = mysqli_real_escape_string($conn, $_POST['id']);
        $updateSql = "UPDATE billing_details SET Status = 'Started', StartTime = NOW() WHERE id = '$id'";
        if (mysqli_query($conn, $updateSql)) {
            $fetchCabSql = "SELECT cab_booking_id FROM billing_details WHERE id = '$id'";
            $cabResult = mysqli_query($conn, $fetchCabSql);
            if ($cabResult && mysqli_num_rows($cabResult) > 0) {
                $row = mysqli_fetch_assoc($cabResult);
                $cabBookingId = $row['cab_booking_id'];
                mysqli_query($conn, "UPDATE cabs SET CabStatus = 'Inactive' WHERE cabid = '$cabBookingId'");
                
                $_SESSION['toast'] = "Ride started successfully!";
                $_SESSION['toast_type'] = "success";
                header("Location: newbookings.php");
                exit();
            }
        }
    }

    // 4. End Ride
    if (isset($_POST['endRide'])) {
        $id = mysqli_real_escape_string($conn, $_POST['id']);
        $updateSql = "UPDATE billing_details SET Status = 'Completed', rideEndTime = NOW() WHERE id = '$id'";
        if (mysqli_query($conn, $updateSql)) {
            $fetchDetailsSql = "SELECT * FROM billing_details WHERE id = '$id'";
            $detailsResult = mysqli_query($conn, $fetchDetailsSql);
            if ($detailsResult && mysqli_num_rows($detailsResult) > 0) {
                $row = mysqli_fetch_assoc($detailsResult);
                $cabBookingId = $row['cab_booking_id'];
                $driverid = $row['driver_booking_id'];
                $billingname = $row['billing_name'];
                $fromloc = $row['FromLocation'];
                $ToLoc = $row['ToLocation'];
                $userId = $row['user_register_id'];

                mysqli_query($conn, "UPDATE cabs SET CabStatus = 'Active' WHERE cabid = '$cabBookingId'");
                
                $insertNotifSql = "INSERT INTO notification (driver_booking_id, billing_name, FromLocation, ToLocation, Status, seen, billingid, userid) 
                                   VALUES ('$driverid', '$billingname', '$fromloc', '$ToLoc', 'Completed', FALSE, '$id', '$userId')";
                mysqli_query($conn, $insertNotifSql);
                
                $_SESSION['toast'] = "Ride completed successfully!";
                $_SESSION['toast_type'] = "success";
                header("Location: agent_review.php?booking_id=".$id);
                exit();
            }
        }
    }

    // 5. Verify OTP
    if (isset($_POST['verifyOtp'])) {
        $id = mysqli_real_escape_string($conn, $_POST['id']);
        $vCode = implode('', [$_POST['otp1'], $_POST['otp2'], $_POST['otp3'], $_POST['otp4']]);
        $fetchSql = "SELECT VerificationCode, cab_booking_id FROM billing_details WHERE id = '$id'";
        $result = mysqli_query($conn, $fetchSql);
        if ($result && mysqli_num_rows($result) > 0) {
            $row = mysqli_fetch_assoc($result);
            if ($vCode === $row['VerificationCode']) {
                $cabId = $row['cab_booking_id'];
                if (mysqli_query($conn, "UPDATE billing_details SET Status = 'Started', StartTime = NOW() WHERE id = '$id'")) {
                    mysqli_query($conn, "UPDATE cabs SET CabStatus = 'Inactive' WHERE cabid = '$cabId'");
                    
                    // Insert Notification
                    $fetchDetailsSql = "SELECT * FROM billing_details WHERE id = '$id'";
                    $detailsResult = mysqli_query($conn, $fetchDetailsSql);
                    if ($detailsResult && mysqli_num_rows($detailsResult) > 0) {
                        $rowD = mysqli_fetch_assoc($detailsResult);
                        $driverid = $rowD['driver_booking_id'];
                        $billingname = $rowD['billing_name'];
                        $fromloc = $rowD['FromLocation'];
                        $ToLoc = $rowD['ToLocation'];
                        $userId = $rowD['user_register_id'];

                        $insertNotifSql = "INSERT INTO notification (driver_booking_id, billing_name, FromLocation, ToLocation, Status, seen, billingid, userid) 
                                           VALUES ('$driverid', '$billingname', '$fromloc', '$ToLoc', 'Started', FALSE, '$id', '$userId')";
                        mysqli_query($conn, $insertNotifSql);
                    }

                    $_SESSION['toast'] = "Successfully Verified.";
                    $_SESSION['toast_type'] = "success";
                    header("Location: newbookings.php");
                    exit();
                }
            } else {
                $_SESSION['toast'] = "Verification code did not match!";
                $_SESSION['toast_type'] = "danger";
                header("Location: newbookings.php");
                exit();
            }
        }
    }

    // 6. Resend OTP
    if (isset($_POST['resendOtp'])) {
        $id = mysqli_real_escape_string($conn, $_POST['id']);
        $newVCode = rand(1000, 9999);
        if (mysqli_query($conn, "UPDATE billing_details SET VerificationCode = '$newVCode' WHERE id = '$id'")) {
            $_SESSION['toast'] = "New verification code sent!";
            $_SESSION['toast_type'] = "success";
            header("Location: newbookings.php");
            exit();
        }
    }
}
// --- POST PROCESSING END ---
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <title>Agent New Bookings - BookYourTrips</title>

    <!-- Meta Tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="author" content="">
    <meta name="description" content="View and manage new bookings as an agent. Stay updated on new requests, manage availability, and provide timely responses to clients for a seamless booking experience.">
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
                        <h1 class="fs-4 mb-0"><i class="bi bi-taxi-front fa-fw me-1"></i>Cab</h1>
                    </div>
                </div>
                <!-- Title END -->

                <!-- Booking table START -->
                <div class="row">
                    <div class="col-12">
                        <div class="card border">
                            <!-- Card header START -->
                            <div class="card-header border-bottom">
                                <h5 class="card-header-title">New Bookings</h5>
                            </div>
                            <!-- Card header END -->

                            <!-- Card body START -->
                            <div class="card-body">
                                <!-- Search and select START -->
                                <div class="row g-3 align-items-center justify-content-between mb-3">
                                    <!-- Search -->
                                    <div class="col-md-8">
                                        <form method="GET" class="rounded position-relative">
                                            <input class="form-control pe-5" 
                                              type="search" 
                                              name="search"
                                              placeholder="Search by User Name or Vehicle Name" 
                                              value="<?php echo isset($_GET['search']) ? $_GET['search'] : ''; ?>">
                                            <button class="btn border-0 px-3 py-0 position-absolute top-50 end-0 translate-middle-y" type="submit"><i class="fas fa-search fs-6"></i></button>
                                        </form>
                                    </div>

                                    <!-- Select option -->
                                    <div class="col-md-3">
                                        <!-- Short by filter -->
                                        <!-- <form>
                                            <select class="form-select js-choice" aria-label=".form-select-sm">
                                                <option value="">Sort by</option>
                                                <option>Full Paymeny</option>
                                                <option>Half payment</option>
                                                <option>Payment Status Unknown</option>
                                            </select>
                                        </form> -->
                                    </div>
                                </div>
                                <!-- Search and select END -->

                                <!-- Hotel room list START -->
                                <div class="table-responsive border-0">
                                    <table class="table align-middle p-4 mb-0 table-striped">
                                        <!-- Table head -->
                                        <thead class="table-light" style="text-align:center;">
                                            <tr>
                                                <th scope="col" class="border-0 rounded-start">Booking Id</th>
                                                <th scope="col" class="border-0">User Name</th>
                                                <th scope="col" class="border-0">Vehicle</th>
                                                <th scope="col" class="border-0">From Location</th>
                                                <th scope="col" class="border-0">To Location</th>
                                                <th scope="col" class="border-0">Date</th>
                                                <th scope="col" class="border-0">Route Type</th>
                                                <th scope="colspan=2" class="border-0">User Details</th>
                                                <th scope="col" class="border-0 rounded-end">Action</th>
                                            </tr>
                                        </thead>
                                        <?php
                                        include "../db.php";
                                        
                                        if (isset($_SESSION['agent_id'])) {
                                            $agent_id = $_SESSION['agent_id'];
                                        } else {
                                            exit("Driver ID not found in session.");
                                        }

                                        $recordsPerPage = 10;
                                        $page = isset($_GET['page']) && is_numeric($_GET['page']) ? $_GET['page'] : 1;
                                        $offset = ($page - 1) * $recordsPerPage;

                                        $search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
                                        $searchFilter = "";
                                        if (!empty($search)) {
                                            $searchFilter = " AND (LOWER(bd.billing_name) LIKE LOWER('%$search%') OR LOWER(CONCAT(TRIM(c.company), ' ', TRIM(c.carName))) LIKE LOWER('%$search%'))";
                                        }

                                        $sql = "SELECT bd.*, c.*, bd.id AS bd_id 
    FROM billing_details bd
    INNER JOIN cabs c ON bd.cab_booking_id = c.cabid
    WHERE (bd.Status IN ('Active', 'Start', 'Started'))
    AND c.driver_id = $agent_id 
    $searchFilter
    ORDER BY bd.created_at DESC
    LIMIT $offset, $recordsPerPage";

                                        $result = mysqli_query($conn, $sql);

                                        if (!$result) {
                                            echo "Error: " . mysqli_error($conn);
                                        } else {
                                            while ($row = mysqli_fetch_assoc($result)) {
                                                $id = $row['bd_id'];
                                                $billing_name = $row['billing_name'];
                                                $floc = explode(',', $row['FromLocation'])[0];
                                                $toloc = explode(',', $row['ToLocation'])[0];
                                                $totalPrice = intval($row['TotalPrice']);
                                                $paidPrice = intval($row['HalforFullPayment']);
                                                $couponPrice = intval($row['CouponPrice']);
                                                $frhp = calculatePaymentStatus($totalPrice, $paidPrice, $couponPrice);
                                                $date = $row['pickupdate'];
                                                $formattedDate = date("d F Y", strtotime($date));
                                                $rtype = $row['RouteType'];
                                                $status = $row['Status'];
                                                $vehcom = $row['company'];
                                                $cname = $row['carName'];

                                                echo '<tr style="text-align:center;">
            <td><h6 class="mb-0">' . $id . '</h6></td>
            <td><div class="mb-0 fw-light names">' . $billing_name . '</h6></td>
            <td class="vehicle">' . $vehcom . " " . $cname . '</td>
            <td >' . $floc . '</td>
            <td><h6 class="mb-0 fw-light">' . $toloc . '</h6></td>
            <td><div class="mb-0 fw-light">' . $formattedDate . '</div></td>
            <td><div class="mb-0 fw-light">' . $rtype . '</div></td>
            <td>
    <a href="user_booking_details.php?BookingId=' . $id . '" 
    class="btn btn-sm btn-primary-soft mb-0 w-100">
        <i class="fa-solid fa-eye"></i>
    </a>
            </td>
            <td>
                <div class="booking-wrapes d-flex justify-content-between align-items-center mt-1">
                    <form action="" method="post">
                        <input type="hidden" name="id" value="' . $id . '">';
                                                if ($status == 'Active') {
                                                    echo '<button type="submit" class="btn btn-primary accept-btn" name="Accept" style="margin-right:10px; width:116px;">Accept</button>';
                                                    echo '<button type="submit" class="btn btn-danger reject-btn" name="Reject">Reject</button>';
                                                } elseif ($status == 'Start') {
                                                    echo '<button type="button" class="btn btn-info start-ride-btn" name="startedRide" style="margin-right:10px;" data-booking-id="' . $id . '" onclick="showModal()">Ride Start</button>';
                                                    echo '<a href="agentmanagecancel?AgentCancelId=' . $id . '" class="btn btn-warning cancel-btn">Cancel</a>';
                                                } elseif ($status == 'Started') {
                                                    echo '<button type="submit" class="btn btn-outline-primary end-ride-btn" name="endRide" style="width:116px;">Ride End</button>';
                                                }
                                                echo '</form>
                </div>
            </td>
        </tr>';
                                            }
                                        }

                                        $totalRecordsSql = "SELECT COUNT(*) AS totalRecords FROM billing_details bd INNER JOIN cabs c ON bd.cab_booking_id = c.cabid WHERE (bd.Status IN ('Active', 'Start', 'Started')) AND c.driver_id = $agent_id $searchFilter";
                                        $totalRecordsResult = mysqli_query($conn, $totalRecordsSql);
                                        $totalRecordsRow = mysqli_fetch_assoc($totalRecordsResult);
                                        $totalRecords = $totalRecordsRow['totalRecords'];

                                        $totalPages = ceil($totalRecords / $recordsPerPage);

                                        mysqli_close($conn);

                                        function calculatePaymentStatus($totalPrice, $paidPrice, $couponPrice)
{
    $totalPrice = (float)$totalPrice;
    $paidPrice = (float)$paidPrice;
    $couponPrice = (float)$couponPrice;
    
    $expectedFullPayment = round($totalPrice - $couponPrice);
    if ($paidPrice >= $expectedFullPayment) {
        return "Full Payment";
    } 
    elseif ($paidPrice >= ($expectedFullPayment / 2)) {
        return "Half Payment";
    } 
    else {
        return "Pending Payment";
    }
}
                                        ?>



                                        <!------------------------- ride start popup start---------------------->
                                        <div class="modal" id="rideModal" style="display:none;">
                                            <div class="modal-container">
                                                <span class="close-icon" onclick="closeModal()">&times;</span>
                                                <h4 class="modal-title">Enter Verification Code</h4>
                                                <form action="" method="POST">
                                                    <input type="hidden" name="id" id="modalBookingId">
                                                    <div class="input-field">
                                                        <input type="text" maxlength="1" class="otp-input" id="otp1" name="otp1" inputmode="numeric" pattern="[0-9]" oninput="moveToNext(this, 'otp2')" onkeydown="moveToPrev(event, this, 'otp1')" />
                                                        <input type="text" maxlength="1" class="otp-input" id="otp2" name="otp2" inputmode="numeric" pattern="[0-9]" oninput="moveToNext(this, 'otp3')" onkeydown="moveToPrev(event, this, 'otp1')" />
                                                        <input type="text" maxlength="1" class="otp-input" id="otp3" name="otp3" inputmode="numeric" pattern="[0-9]" oninput="moveToNext(this, 'otp4')" onkeydown="moveToPrev(event, this, 'otp2')" />
                                                        <input type="text" maxlength="1" class="otp-input" id="otp4" name="otp4" inputmode="numeric" pattern="[0-9]" onkeydown="moveToPrev(event, this, 'otp3')" />
                                                    </div>
                                                    <div style="display:flex">
                                                        <button type="submit" name="verifyOtp" class="verify-button">Verify OTP</button>
                                                        <button type="submit" name="resendOtp" class="resend-button">Resend</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>


                                        <style>
                                            .modal {
                                                display: flex;
                                                justify-content: center;
                                                align-items: center;
                                                position: fixed;
                                                top: 0;
                                                left: 0;
                                                width: 100%;
                                                height: 100%;
                                                background-color: rgba(0, 0, 0, 0.5);
                                                z-index: 1000;
                                            }

                                            .modal-container {
                                                position: relative;
                                                top: 300px;
                                                margin: auto;
                                                padding: 20px;
                                                width: 400px;
                                                background-color: white;
                                                border-radius: 10px;
                                                box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
                                            }

                                            .close-icon {
                                                position: absolute;
                                                top: -7px;
                                                right: 9px;
                                                font-size: 33px;
                                                cursor: pointer;
                                            }

                                            .modal-title {
                                                text-align: center;
                                                margin-bottom: 20px;
                                            }

                                            .input-field {
                                                display: flex;
                                                justify-content: center;
                                                gap: 10px;
                                            }

                                            .otp-input {
                                                height: 45px;
                                                width: 42px;
                                                border-radius: 6px;
                                                outline: none;
                                                font-size: 1.125rem;
                                                text-align: center;
                                                border: 1px solid #ddd;
                                            }

                                            .otp-input::-webkit-inner-spin-button,
                                            .otp-input::-webkit-outer-spin-button {
                                                display: none;
                                            }

                                            .verify-button,
                                            .resend-button {
                                                display: block;
                                                margin: 20px auto;
                                                padding: 12px 24px;
                                                font-size: 1.125rem;
                                                font-weight: bold;
                                                color: #fff;
                                                background-color: #007bff;
                                                border: none;
                                                border-radius: 6px;
                                                cursor: pointer;
                                                transition: background-color 0.3s ease, transform 0.3s ease;
                                            }

                                            .verify-button:hover,
                                            .resend-button:hover {
                                                background-color: #0056b3;
                                            }

                                            .verify-button:active,
                                            .resend-button:active {
                                                background-color: #004494;
                                                transform: scale(0.98);
                                            }
                                        </style>
                                        <!----------------------------------- ridestart popup end---------------->


                                        </tbody>
                                        <!-- Table body END -->
                                    </table>
                                </div>
                                <!-- Hotel room list END -->
                            </div>
                            <!-- Card body END -->

                            <!-- Card footer START -->
                            <div class="card-footer pt-0">
                                <!-- Pagination and content -->
                                <div class="d-sm-flex justify-content-sm-between align-items-sm-center">
                                    <!-- Content -->
                                    <p id="entry-info" class="mb-sm-0 text-center text-sm-start">Showing <?php echo min(($recordsPerPage * ($page - 1)) + 1, $totalRecords); ?> to <?php echo min($recordsPerPage * $page, $totalRecords); ?> of <?php echo $totalRecords; ?> entries</p>
                                    <!-- Pagination -->
                                    <nav class="mb-sm-0 d-flex justify-content-center" aria-label="navigation">
                                        <?php $searchParam = !empty($search) ? "&search=" . urlencode($search) : ""; ?>
                                        <ul class="pagination pagination-sm pagination-primary-soft mb-0" id="pagination">
                                            <li class="page-item <?php echo ($page == 1) ? 'disabled' : ''; ?>" id="prev">
                                                <a class="page-link" href="<?php echo ($page > 1) ? '?page=' . ($page - 1) . $searchParam : '#'; ?>" tabindex="-1">Prev</a>
                                            </li>
                                            <?php for ($i = 1; $i <= $totalPages; $i++) : ?>
                                                <li class="page-item <?php echo ($page == $i) ? 'active' : ''; ?>">
                                                    <a class="page-link" href="?page=<?php echo $i . $searchParam; ?>" data-page="<?php echo $i; ?>"><?php echo $i; ?></a>
                                                </li>
                                            <?php endfor; ?>
                                            <li class="page-item <?php echo ($page == $totalPages) ? 'disabled' : ''; ?>" id="next">
                                                <a class="page-link" href="<?php echo ($page < $totalPages) ? '?page=' . ($page + 1) . $searchParam : '#'; ?>">Next</a>
                                            </li>
                                        </ul>
                                    </nav>
                                </div>
                            </div>





                        </div>
                    </div>
                    <!-- Booking table END -->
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
    <!-- =================================Search Script Start================================ -->
    <script>
    document.addEventListener("DOMContentLoaded", function () {
        if (performance.navigation.type === 1) { // page refresh
            const url = new URL(window.location.href);

            if (url.searchParams.has("search")) {
                url.searchParams.delete("search");
                window.location.href = url.pathname;
            }
        }
    });
    </script>
<script>

        document.querySelectorAll('.start-ride-btn').forEach(button => {
    button.addEventListener('click', function () {
        var bookingId = this.getAttribute('data-booking-id');
        document.getElementById('modalBookingId').value = bookingId;
        document.getElementById('rideModal').style.display = "block";
    });
});

        document.querySelector('.close-icon').addEventListener('click', () => {
            document.getElementById('rideModal').style.display = "none";
        });
    </script>
    <!-- =================================Ride start modal Script End================================ -->
    <!-- =================================OTP modal Script Start================================ -->

    <!-- <script>
        function moveToNext(current, nextFieldID) {
            if (current.value.length >= 1) {
                const nextField = document.getElementById(nextFieldID);
                if (nextField) {
                    nextField.focus();
                }
            }
        }

        function moveToPrev(event, current, prevFieldID) {
            if (event.key === "Backspace" && current.value.length === 0) {
                const prevField = document.getElementById(prevFieldID);
                if (prevField) {
                    prevField.focus();
                }
            }
        }

        function closeModal() {
            document.getElementById('rideModal').style.display = 'none';
        }
    </script> -->
    <script>
        function moveToNext(current, nextFieldID) {
            if (current.value.length >= 1) {
                const nextField = document.getElementById(nextFieldID);
                if (nextField) {
                    nextField.focus();
                }
            }
        }

        function moveToPrev(event, current, prevFieldID) {
            if (event.key === "Backspace" && current.value.length === 0) {
                const prevField = document.getElementById(prevFieldID);
                if (prevField) {
                    prevField.focus();
                }
            }
        }

        function showModal() {
            document.getElementById('rideModal').style.display = 'block';
        }

        function closeModal() {
            document.getElementById('rideModal').style.display = 'none';
        }
    </script>
    <!-- =================================OTP modal Script End================================ -->
</body>


</html>