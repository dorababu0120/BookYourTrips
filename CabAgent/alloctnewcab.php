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
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <title>Agent Alloct New Cab - bookYourTrips</title>

    <!-- Meta Tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="author" content="">
    <meta name="description" content="Allocate a new cab to your fleet. Manage your vehicles efficiently, update availability, and ensure smooth operations with our cab allocation system.">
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
Contact form and vector START -->
        <section class="pt-0 pt-lg-5">
            <div class="container">
                <div class="row g-4 g-lg-5 align-items-center">

                    <!-- Contact form START -->
                    <div class="col-lg-12">
                        <div class="card bg-light p-4">

                            <!-- Card header -->
                            <div class="card-header bg-light p-0 pb-3">
                                <h3 class="mb-0">Alloct New Cab</h3>
                            </div>
                            <!-- =============================PHP Start============================== -->


                            <?php
                            include "../db.php";

                            if (isset($_GET['AlloctedCab'])) {
                                // Sanitize the input to prevent SQL injection
                                $alloctId = $_GET['AlloctedCab'];

                                $sql = "SELECT bd.* 
        FROM billing_details bd
        JOIN cabs c ON bd.cab_booking_id = c.cabid
        WHERE bd.Status = 'Cancel'
        AND c.driver_id = $agent_id";

                                $result = mysqli_query($conn, $sql);

                                if ($result) {
                                    if (mysqli_num_rows($result) > 0) {
                                        $row = mysqli_fetch_assoc($result);
                                        $billing_name = $row['billing_name'];
                                        $email = $row['Email'];
                                        $phone = $row['phone'];
                                        $gender = $row['gender'];
                                        $address = $row['address'];
                                        $country = $row['country'];
                                        $city_state = $row['city_state'];
                                        $postal_code = $row['postal_code'];
                                        $special_notes = $row['special_notes'];
                                        $created_at = $row['created_at'];
                                        $TotalPrice = $row['TotalPrice'];
                                        $Status = $row['Status'];
                                        $FromLocation = $row['FromLocation'];
                                        $ToLocation = $row['ToLocation'];
                                        $cab_booking_id = $row['cab_booking_id'];
                                        $driver_booking_id = $row['driver_booking_id'];
                                        $user_register_id = $row['user_register_id'];
                                        $pickupadd = $row['pickupadd'];
                                        $dropadd = $row['dropadd'];
                                        $HalforFullPayment = $row['HalforFullPayment'];
                                        $pickupdate = $row['pickupdate'];
                                        $pickuptime = $row['pickuptime'];
                                        $ReturnDate = $row['ReturnDate'];
                                        $ReturnTime = $row['ReturnTime'];
                                        $RouteType = $row['RouteType'];
                                        $SelectedHours = $row['SelectedHours'];
                                        $CouponPrice = $row['CouponPrice'];
                                        $CouponTotalPrice = $row['CouponTotalPrice'];
                                        $CouponCab = $row['CouponCab'];
                                        $VerificationCode = $row['VerificationCode'];
                                        $cancelReason = $row['cancelReason'];
                                        $description = $row['description'];
                                        $AcceptTime = $row['AcceptTime'];
                                        $StartTime = $row['StartTime'];
                                        $cancellationTime = $row['cancellationTime'];
                                        $rejectTime = $row['rejectTime'];
                                        $rideEndTime = $row['rideEndTime'];
                                    } else {
                                        echo "<script>alert('No billing details found for AlloctedCab $alloctId');</script>";
                                    }
                                } else {
                                    error_log("Error in SQL query: " . mysqli_error($conn));
                                    echo "<script>alert('An error occurred while processing your request. Please try again later.');</script>";
                                }
                            } else {
                                echo "Please select a Cabid.";
                            }

                            if (isset($_POST['submit'])) {
                                $billing_name = $_POST['Bname'];
                                $email = $_POST['Email'];
                                $phone = $_POST['Phone'];
                                $gender = $_POST['Gender'];
                                $address = $_POST['Address'];
                                $country = $_POST['Country'];
                                $city_state = $_POST['City'];
                                $postal_code = $_POST['pcode'];
                                $special_notes = $_POST['snote'];
                                $TotalPrice = $_POST['tprice'];
                                $Status = $_POST['Status'];
                                $FromLocation = $_POST['FromLocation'];
                                $ToLocation = $_POST['ToLocation'];
                                $cab_booking_id = $_POST['cbid'];
                                $driver_booking_id = $_POST['dbid'];
                                $user_register_id = $_POST['urid'];
                                $pickupadd = $_POST['pickupadd'];
                                $dropadd = $_POST['dropadd'];
                                $HalforFullPayment = $_POST['HalforFullPayment'];
                                $pickupdate = $_POST['pickupdate'];
                                $pickuptime = $_POST['pickuptime'];
                                $ReturnDate = $_POST['ReturnDate'];
                                $ReturnTime = $_POST['ReturnTime'];
                                $RouteType = $_POST['RouteType'];
                                $SelectedHours = $_POST['SelectedHours'];
                                $CouponPrice = $_POST['CouponPrice'];
                                $CouponTotalPrice = $_POST['CouponTotalPrice'];
                                $CouponCab = $_POST['CouponCab'];
                                $VerificationCode = $_POST['VerificationCode'];
                                $cancelReason = $_POST['cancelReason'];
                                $description = $_POST['description'];
                                $AcceptTime = $_POST['AcceptTime'];
                                $StartTime = $_POST['StartTime'];
                                $cancellationTime = $_POST['cancellationTime'];
                                $rejectTime = $_POST['rejectTime'];
                                $rideEndTime = $_POST['rideEndTime'];

                                $insert_sql = "INSERT INTO billing_details (billing_name, Email, phone, gender, address, country, city_state, postal_code, special_notes, TotalPrice, Status, FromLocation, ToLocation, cab_booking_id, driver_booking_id, user_register_id, pickupadd, dropadd, HalforFullPayment, pickupdate, pickuptime, ReturnDate, ReturnTime, RouteType, SelectedHours, CouponPrice, CouponTotalPrice, CouponCab, VerificationCode,cancelReason,description,AcceptTime,StartTime,cancellationTime,rejectTime,rideEndTime) 
                   VALUES ('$billing_name', '$email', '$phone', '$gender', '$address', '$country', '$city_state', '$postal_code', '$special_notes', '$TotalPrice', '$Status', '$FromLocation', '$ToLocation', '$cab_booking_id', '$driver_booking_id', '$user_register_id', '$pickupadd', '$dropadd', '$HalforFullPayment', '$pickupdate', '$pickuptime', '$ReturnDate', '$ReturnTime', '$RouteType', '$SelectedHours', '$CouponPrice', '$CouponTotalPrice', '$CouponCab', '$VerificationCode','$cancelReason','$description','$AcceptTime','$StartTime','$cancellationTime','$rejectTime','$rideEndTime')";

                                if (mysqli_query($conn, $insert_sql)) {
                                    echo "<script>alert('New billing details inserted successfully');</script>";
                                } else {
                                    error_log("Error in SQL query: " . mysqli_error($conn));
                                    echo "<script>alert('An error occurred while inserting the billing details. Please try again later.');</script>";
                                }
                            }
                            ?>
                            <!-- ===========================Php End================================ -->
                            <!-- Card body START -->
                            <div class="card-body p-0">
                                <form class="row g-4" method="POST">

                                    <div class="col-md-6">
                                        <label class="form-label">Billing Name</label>
                                        <input type="text" class="form-control" value="<?php echo isset($row['billing_name']) ? $row['billing_name'] : '' ?>" name="Bname_display" disabled>
                                        <input type="hidden" name="Bname" value="<?php echo isset($row['billing_name']) ? $row['billing_name'] : '' ?>">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Email</label>
                                        <input type="text" class="form-control" value="<?php echo isset($row['Email']) ? $row['Email'] : '' ?>" name="Email_display" disabled>
                                        <input type="hidden" name="Email" value="<?php echo isset($row['Email']) ? $row['Email'] : '' ?>">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Phone</label>
                                        <input type="text" class="form-control" value="<?php echo isset($row['phone']) ? $row['phone'] : '' ?>" name="Phone_display" disabled>
                                        <input type="hidden" name="Phone" value="<?php echo isset($row['phone']) ? $row['phone'] : '' ?>">
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label">Gender</label>
                                        <input type="text" class="form-control" value="<?php echo isset($row['gender']) ? $row['gender'] : ''; ?>" name="Gender_display" disabled>
                                        <input type="hidden" name="Gender" value="<?php echo isset($row['gender']) ? $row['gender'] : ''; ?>">
                                    </div>
                                    <div class="col-6" style="display:none;">
                                        <label class="form-label">Address</label>
                                        <input type="text" class="form-control" value="<?php echo isset($row['address']) ? $row['address'] : '' ?>" name="Address_display" disabled>
                                        <input type="hidden" name="Address" value="<?php echo isset($row['address']) ? $row['address'] : '' ?>">
                                    </div>
                                    <div class="col-6" style="display:none;">
                                        <label class="form-label">Country</label>
                                        <input type="text" class="form-control" value="<?php echo isset($row['country']) ? $row['country'] : '' ?>" name="Country_display" disabled>
                                        <input type="hidden" name="Country" value="<?php echo isset($row['country']) ? $row['country'] : '' ?>">
                                    </div>
                                    <div class="col-6" style="display:none;">
                                        <label class="form-label">City</label>
                                        <input type="text" class="form-control" value="<?php echo isset($row['city_state']) ? $row['city_state'] : '' ?>" name="City_display" disabled>
                                        <input type="hidden" name="City" value="<?php echo isset($row['city_state']) ? $row['city_state'] : '' ?>">
                                    </div>
                                    <div class="col-6" style="display:none;">
                                        <label class="form-label">Postal code</label>
                                        <input type="text" class="form-control" value="<?php echo isset($row['postal_code']) ? $row['postal_code'] : '' ?>" name="pcode_display" disabled>
                                        <input type="hidden" name="pcode" value="<?php echo isset($row['postal_code']) ? $row['postal_code'] : '' ?>">
                                    </div>
                                    <div class="col-6" style="display:none;">
                                        <label class="form-label">Special Notes</label>
                                        <input type="text" class="form-control" value="<?php echo isset($row['special_notes']) ? $row['special_notes'] : '' ?>" name="snote_display" disabled>
                                        <input type="hidden" name="snote" value="<?php echo isset($row['special_notes']) ? $row['special_notes'] : '' ?>">
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label">Total Price</label>
                                        <input type="text" class="form-control" value="<?php echo isset($row['TotalPrice']) ? $row['TotalPrice'] : '' ?>" name="tprice_display" disabled>
                                        <input type="hidden" name="tprice" value="<?php echo isset($row['TotalPrice']) ? $row['TotalPrice'] : '' ?>">
                                    </div>
                                    <div class="col-6" style="display:none;">
                                        <label class="form-label">Status</label>
                                        <input type="text" class="form-control" value="Start" name="Status_display" disabled>
                                        <input type="hidden" name="Status" value="Start">
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label">FromLocation</label>
                                        <input type="text" class="form-control" value="<?php echo isset($row['FromLocation']) ? $row['FromLocation'] : '' ?>" name="FromLocation_display" disabled>
                                        <input type="hidden" name="FromLocation" value="<?php echo isset($row['FromLocation']) ? $row['FromLocation'] : '' ?>">
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label">ToLocation</label>
                                        <input type="text" class="form-control" value="<?php echo isset($row['ToLocation']) ? $row['ToLocation'] : '' ?>" name="ToLocation_display" disabled>
                                        <input type="hidden" name="ToLocation" value="<?php echo isset($row['ToLocation']) ? $row['ToLocation'] : '' ?>">
                                    </div>
                                    <?php
                                    include "../db.php";
                                    $cabs_sql = "SELECT cabid FROM cabs WHERE driver_id ='$agent_id'";
                                    $cabs_result = mysqli_query($conn, $cabs_sql);

                                    if (!$cabs_result) {
                                        error_log("Error in SQL query: " . mysqli_error($conn));
                                        echo "<script>alert('An error occurred while fetching cabs. Please try again later.');</script>";
                                    }
                                    ?>

                                    <div class="col-6">
                                        <label class="form-label">Cab Booking Id</label>
                                        <select class="form-select js-choice" data-search-enabled="true" name="cbid" required>
                                            <option value="">Select cab ID</option>
                                            <?php
                                            if (mysqli_num_rows($cabs_result) > 0) {
                                                while ($cab_row = mysqli_fetch_assoc($cabs_result)) {
                                                    $selected = isset($row['cab_booking_id']) && $row['cab_booking_id'] == $cab_row['cabid'] ? 'selected' : '';
                                                    echo "<option value='{$cab_row['cabid']}' $selected>{$cab_row['cabid']}</option>";
                                                }
                                            } else {
                                                echo "<option value=''>No cabs available</option>";
                                            }
                                            ?>
                                        </select>
                                    </div>
                                    <div class="col-6" style="display:none;">
                                        <label class="form-label">Driver Booking Id</label>
                                        <input type="text" class="form-control" value="<?php echo isset($row['driver_booking_id']) ? $row['driver_booking_id'] : '' ?>" name="dbid_display" disabled>
                                        <input type="hidden" name="dbid" value="<?php echo isset($row['driver_booking_id']) ? $row['driver_booking_id'] : '' ?>">
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label">User Register Id</label>
                                        <input type="text" class="form-control" value="<?php echo isset($row['user_register_id']) ? $row['user_register_id'] : '' ?>" name="urid_display" disabled>
                                        <input type="hidden" name="urid" value="<?php echo isset($row['user_register_id']) ? $row['user_register_id'] : '' ?>">
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label">pickupadd</label>
                                        <input type="text" class="form-control" value="<?php echo isset($row['pickupadd']) ? $row['pickupadd'] : '' ?>" name="pickupadd_display" disabled>
                                        <input type="hidden" name="pickupadd" value="<?php echo isset($row['pickupadd']) ? $row['pickupadd'] : '' ?>">
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label">dropadd</label>
                                        <input type="text" class="form-control" value="<?php echo isset($row['dropadd']) ? $row['dropadd'] : '' ?>" name="dropadd_display" disabled>
                                        <input type="hidden" name="dropadd" value="<?php echo isset($row['dropadd']) ? $row['dropadd'] : '' ?>">
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label">HalforFullPayment</label>
                                        <input type="text" class="form-control" value="<?php echo isset($row['HalforFullPayment']) ? $row['HalforFullPayment'] : '' ?>" name="HalforFullPayment_display" disabled>
                                        <input type="hidden" name="HalforFullPayment" value="<?php echo isset($row['HalforFullPayment']) ? $row['HalforFullPayment'] : '' ?>">
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label">pickupdate</label>
                                        <input type="text" class="form-control" value="<?php echo isset($row['pickupdate']) ? $row['pickupdate'] : '' ?>" name="pickupdate_display" disabled>
                                        <input type="hidden" name="pickupdate" value="<?php echo isset($row['pickupdate']) ? $row['pickupdate'] : '' ?>">
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label">pickuptime</label>
                                        <input type="text" class="form-control" value="<?php echo isset($row['pickuptime']) ? $row['pickuptime'] : '' ?>" name="pickuptime_display" disabled>
                                        <input type="hidden" name="pickuptime" value="<?php echo isset($row['pickuptime']) ? $row['pickuptime'] : '' ?>">
                                    </div>
                                    <div class="col-6" style="display:none;">
                                        <label class="form-label">ReturnDate</label>
                                        <input type="text" class="form-control" value="<?php echo isset($row['ReturnDate']) ? $row['ReturnDate'] : '' ?>" name="ReturnDate_display" disabled>
                                        <input type="hidden" name="ReturnDate" value="<?php echo isset($row['ReturnDate']) ? $row['ReturnDate'] : '' ?>">
                                    </div>
                                    <div class="col-6" style="display:none;">
                                        <label class="form-label">ReturnTime</label>
                                        <input type="text" class="form-control" value="<?php echo isset($row['ReturnTime']) ? $row['ReturnTime'] : '' ?>" name="ReturnTime_display" disabled>
                                        <input type="hidden" name="ReturnTime" value="<?php echo isset($row['ReturnTime']) ? $row['ReturnTime'] : '' ?>">
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label">RouteType</label>
                                        <input type="text" class="form-control" value="<?php echo isset($row['RouteType']) ? $row['RouteType'] : '' ?>" name="RouteType_display" disabled>
                                        <input type="hidden" name="RouteType" value="<?php echo isset($row['RouteType']) ? $row['RouteType'] : '' ?>">
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label">SelectedHours</label>
                                        <input type="text" class="form-control" value="<?php echo isset($row['SelectedHours']) ? $row['SelectedHours'] : '' ?>" name="SelectedHours_display" disabled>
                                        <input type="hidden" name="SelectedHours" value="<?php echo isset($row['SelectedHours']) ? $row['SelectedHours'] : '' ?>">
                                    </div>
                                    <div class="col-6" style="display:none;">
                                        <label class="form-label">CouponPrice</label>
                                        <input type="text" class="form-control" value="<?php echo isset($row['CouponPrice']) ? $row['CouponPrice'] : '' ?>" name="CouponPrice_display" disabled>
                                        <input type="hidden" name="CouponPrice" value="<?php echo isset($row['CouponPrice']) ? $row['CouponPrice'] : '' ?>">
                                    </div>
                                    <div class="col-6" style="display:none;">
                                        <label class="form-label">CouponTotalPrice</label>
                                        <input type="text" class="form-control" value="<?php echo isset($row['CouponTotalPrice']) ? $row['CouponTotalPrice'] : '' ?>" name="CouponTotalPrice_display" disabled>
                                        <input type="hidden" name="CouponTotalPrice" value="<?php echo isset($row['CouponTotalPrice']) ? $row['CouponTotalPrice'] : '' ?>">
                                    </div>
                                    <div class="col-6" style="display:none;">
                                        <label class="form-label">CouponCab</label>
                                        <input type="text" class="form-control" value="<?php echo isset($row['CouponCab']) ? $row['CouponCab'] : '' ?>" name="CouponCab_display" disabled>
                                        <input type="hidden" name="CouponCab" value="<?php echo isset($row['CouponCab']) ? $row['CouponCab'] : '' ?>">
                                    </div>
                                    <div class="col-6" style="display:none;">
                                        <label class="form-label">VerificationCode</label>
                                        <input type="text" class="form-control" value="<?php echo isset($row['VerificationCode']) ? $row['VerificationCode'] : '' ?>" name="VerificationCode_display" disabled>
                                        <input type="hidden" name="VerificationCode" value="<?php echo isset($row['VerificationCode']) ? $row['VerificationCode'] : '' ?>">
                                    </div>
                                    <div class="col-6" style="display:none;">
                                        <label class="form-label">Cancel Reason</label>
                                        <input type="text" class="form-control" value="<?php echo isset($row['cancelReason']) ? $row['cancelReason'] : '' ?>" name="cancelReason_display" disabled>
                                        <input type="hidden" name="cancelReason" value="<?php echo isset($row['cancelReason']) ? $row['cancelReason'] : '' ?>">
                                    </div>
                                    <div class="col-6" style="display:none;">
                                        <label class="form-label">Description</label>
                                        <input type="text" class="form-control" value="<?php echo isset($row['description']) ? $row['description'] : '' ?>" name="description_display" disabled>
                                        <input type="hidden" name="description" value="<?php echo isset($row['description']) ? $row['description'] : '' ?>">
                                    </div>
                                    <div class="col-6" style="display:none;">
                                        <label class="form-label">Accept Time</label>
                                        <input type="text" class="form-control" value="<?php echo isset($row['AcceptTime']) ? $row['AcceptTime'] : '' ?>" name="AcceptTime_display" disabled>
                                        <input type="hidden" name="AcceptTime" value="<?php echo isset($row['AcceptTime']) ? $row['AcceptTime'] : '' ?>">
                                    </div>
                                    <div class="col-6" style="display:none;">
                                        <label class="form-label">Start Time</label>
                                        <input type="text" class="form-control" value="<?php echo isset($row['StartTime']) ? $row['StartTime'] : '' ?>" name="StartTime_display" disabled>
                                        <input type="hidden" name="StartTime" value="<?php echo isset($row['StartTime']) ? $row['StartTime'] : '' ?>">
                                    </div>
                                    <div class="col-6" style="display:none;">
                                        <label class="form-label">Cancellation Time</label>
                                        <input type="text" class="form-control" value="<?php echo isset($row['cancellationTime']) ? $row['cancellationTime'] : '' ?>" name="cancellationTime_display" disabled>
                                        <input type="hidden" name="cancellationTime" value="<?php echo isset($row['cancellationTime']) ? $row['cancellationTime'] : '' ?>">
                                    </div>
                                    <div class="col-6" style="display:none;">
                                        <label class="form-label">Reject Time</label>
                                        <input type="text" class="form-control" value="<?php echo isset($row['rejectTime']) ? $row['rejectTime'] : '' ?>" name="rejectTime_display" disabled>
                                        <input type="hidden" name="rejectTime" value="<?php echo isset($row['rejectTime']) ? $row['rejectTime'] : '' ?>">
                                    </div>
                                    <div class="col-6" style="display:none;">
                                        <label class="form-label">Ride End Time</label>
                                        <input type="text" class="form-control" value="<?php echo isset($row['rideEndTime']) ? $row['rideEndTime'] : '' ?>" name="rideEndTime_display" disabled>
                                        <input type="hidden" name="rideEndTime" value="<?php echo isset($row['rideEndTime']) ? $row['rideEndTime'] : '' ?>">
                                    </div>




                                    <!-- Button -->
                                    <div class="col-12">
                                        <button class="btn btn-dark mb-0" name="submit" type="submit">Allocate new Cab</button>
                                        <a href='cancelcab' class="btn btn-primary mb-0">Back</a>
                                    </div>
                                </form>
                            </div>
                            <!-- Card body END -->
                        </div>
                    </div>
                    <!-- Contact form END -->
                </div>
            </div>
        </section>
        <!-- =======================
Contact form and vector END -->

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