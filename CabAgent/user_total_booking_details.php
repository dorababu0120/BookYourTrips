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
    <title>Booking -</title>

    <!-- Meta Tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="author" content="">
    <meta name="description" content="View all your booking details in one place. Keep track of your total bookings, manage preferences, and stay organized for a smooth travel experience.">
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
                <!--                <div class="row">
                    <div class="col-12">
                        <h1 class="fs-4 mb-0"><i class="bi bi-house-door fa-fw me-1"></i>Dashboard</h1>
                    </div>
                </div>-->
                <!-- Title END -->

                <!-- Counter START -->
                <div class="row g-4">
                    <!-- Counter item -->
                    <div class="col-sm-6 col-xl-3">
                        <!--                        <div class="card card-body border">
                            <div class="d-flex align-items-center">-->
                        <!-- Icon -->
                        <!--                                <div class="icon-xl bg-success rounded-3 text-white">
                                    <i class="bi bi-journals"></i>
                                </div>-->
                        <!-- =================================Php Start================================== -->
                        <?php
                        include "../db.php";


                        if (isset($_SESSION['agent_id'])) {
                            $agent_id = $_SESSION['agent_id'];
                            $sql = "SELECT * FROM billing_details WHERE driver_booking_id = '$agent_id'";
                            $result = mysqli_query($conn, $sql);


                            if ($result->num_rows > 0) {
                                $row = $result->fetch_assoc();
                                $createdAt = $row['created_at'];
                                $formattedCreatedAt = date('d/m/Y H:i', strtotime($createdAt));
                            }

                            // SQL query to count total billing details for the driver
                            $sql_total_count = "SELECT COUNT(*) as total_count FROM billing_details WHERE driver_booking_id = '$agent_id'";
                            $result_total_count = mysqli_query($conn, $sql_total_count);

                            if ($result_total_count->num_rows > 0) {
                                $row_total_count = $result_total_count->fetch_assoc();
                                $total_count = $row_total_count['total_count'];
                            } else {
                                $total_count = 0;
                            }

                            // SQL query to count new bookings for the driver
                            $sql_new_bookings = "SELECT COUNT(*) as new_bookings_count FROM billing_details WHERE driver_booking_id = '$agent_id' AND (Status = 'Start' OR Status = 'Started' OR Status ='Active')";
                            $result_new_bookings = mysqli_query($conn, $sql_new_bookings);

                            if ($result_new_bookings->num_rows > 0) {
                                $row_new_bookings = $result_new_bookings->fetch_assoc();
                                $newBookings = $row_new_bookings['new_bookings_count'];
                            } else {
                                $newBookings = 0;
                            }

                            // SQL query to count rejected bookings for the driver
                            $sql_reject_count = "SELECT COUNT(*) as reject_count FROM billing_details WHERE driver_booking_id = '$agent_id' AND (Status = 'Agent Reject' OR Status = 'Admin Reject' OR Status = 'User Reject')";

                            $result_reject_count = mysqli_query($conn, $sql_reject_count);

                            if ($result_reject_count->num_rows > 0) {
                                $row_reject_count = $result_reject_count->fetch_assoc();
                                $reject_count = $row_reject_count['reject_count'];
                            } else {
                                $reject_count = 0;
                            }

                            // SQL query to count reviewed bookings for the driver
                            $sql_review_count = "SELECT COUNT(*) as review_count FROM billing_details WHERE driver_booking_id = '$agent_id' AND Status = 'Updated'";
                            $result_review_count = mysqli_query($conn, $sql_review_count);

                            if ($result_review_count->num_rows > 0) {
                                $row_review_count = $result_review_count->fetch_assoc();
                                $review_count = $row_review_count['review_count'];
                            } else {
                                $review_count = 0;
                            }


                            // SQL query to count total number of cabs
                            $sql_total_cabs = "SELECT COUNT(*) as total_cabs FROM cabs WHERE driver_id= '$agent_id'";
                            $result_total_cabs = mysqli_query($conn, $sql_total_cabs);

                            if ($result_total_cabs && mysqli_num_rows($result_total_cabs) > 0) {
                                $row_total_cabs = mysqli_fetch_assoc($result_total_cabs);
                                $total_cabs = $row_total_cabs['total_cabs'];
                            } else {
                                $total_cabs = 0;
                            }

                            // SQL query to count total number of petrol cabs
                            $sql_petrol_cabs = "SELECT COUNT(*) as total_petrol_cabs FROM cabs WHERE driver_id= '$agent_id' AND fuel = 'Petrol'";
                            $result_petrol_cabs = mysqli_query($conn, $sql_petrol_cabs);

                            if ($result_petrol_cabs && mysqli_num_rows($result_petrol_cabs) > 0) {
                                $row_petrol_cabs = mysqli_fetch_assoc($result_petrol_cabs);
                                $total_petrol_cabs = $row_petrol_cabs['total_petrol_cabs'];
                            } else {
                                $total_petrol_cabs = 0;
                            }

                            // SQL query to count total number of diesel cabs
                            $sql_diesel_cabs = "SELECT COUNT(*) as total_disel_cabs FROM cabs WHERE driver_id= '$agent_id' AND fuel = 'Disel'";
                            $result_diesel_cabs = mysqli_query($conn, $sql_diesel_cabs);

                            if ($result_diesel_cabs && mysqli_num_rows($result_diesel_cabs) > 0) {
                                $row_diesel_cabs = mysqli_fetch_assoc($result_diesel_cabs);
                                $total_diesel_cabs = $row_diesel_cabs['total_disel_cabs'];
                            } else {
                                $total_diesel_cabs = 0;
                            }
                        } else {
                            // Handle the case where agent_id is not set in the session
                            echo "Driver ID is not set in the session.";
                        }

                        // Close the database connection
                        mysqli_close($conn);
                        ?>

                        <!-- =================================Php End================================== -->
                    </div>
                </div>
                <!-- ========================PHP Start===================== -->

                <?php
                include "../db.php";
                if (isset($_GET['BookingId'])) {
                    $manageid = $_GET['BookingId'];
                    $sql = "SELECT billing_details.*, cabs.*, driver.*, cabs.company AS carComp, cabs.carName AS carname, cabs.carModel AS carmodel, cabs.carType AS cartype, billing_details.StartTime AS starttime, billing_details.rideEndTime AS rideendtime
        FROM billing_details
        JOIN cabs ON billing_details.cab_booking_id = cabs.cabid
        JOIN driver ON billing_details.driver_booking_id = driver.id
        
        WHERE billing_details.id = '$manageid'";


                    $result = $conn->query($sql);
                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            $boId = $row['id'];
                            $bname = $row['billing_name'];
                            $Email = $row['Email'];
                            $phone = $row['phone'];
                            $gender = $row['gender'];
                            $from = $row['FromLocation'];
                            $to = $row['ToLocation'];
                            $description = $row['description'];
                            $cancellation_reason = $row['cancelReason'];

                            $company = $row['carComp'];
                            $car_name = $row['carname'];
                            $car_model = $row['carmodel'];
                            $car_type = $row['cartype'];
                            $starttime = $row['starttime'];
                            $rideendtime = $row['rideendtime'];
                            $car_num = $row['VehicleNumber'];
                        }
                    }
                }

                $conn->close();
                ?>

                <!-- ========================PHP End===================== -->
                <div class="row g-4 mb-5">
                    <!-- Agent info START -->
                    <div class="col-md-4 col-xxl-3">
                        <div class="card bg-light">

                            <!-- Card body -->
                            <div class="card-body text-center">
                                <!-- Avatar Image -->
                                <div class="avatar avatar-xl flex-shrink-0 mb-3">
                                    <?php if (!empty($row['image'])) : ?>
                                        <img class="avatar-img rounded-circle" src="../assets/images/user/<?php echo $row['image']; ?>" alt="avatar">
                                    <?php else : ?>
                                        <img class="avatar-img rounded-circle" src="../assets/images/user/Profile.png" alt="default avatar">
                                    <?php endif; ?>
                                </div>

                                <!-- Title -->
                                <h5 class="mb-2"><?php echo $bname; ?> </h5>
                            </div>
                            <!-- Card footer -->
                        </div>
                    </div>
                    <!-- Agent info END -->
                    <div class="col-md-8 col-xxl-9">
                        <!-- Personal info START -->
                        <div class="card shadow">
                            <!-- Card header -->
                            <div class="card-header border-bottom">
                                <h5 class="mb-0">Billing Information</h5>
                            </div>
                            <!-- Card body -->
                            <div class="card-body">
                                <div class="row">
                                    <!-- Information item -->
                                    <div class="col-md-6">
                                        <ul class="list-group list-group-borderless">
                                            <li class="list-group-item mb-3">
                                                <span style="display: inline-block; width: 120px;">Full Name:</span>
                                                <span class="h6 fw-normal ms-1 mb-0"><?php echo $bname; ?></span>
                                            </li>

                                            <li class="list-group-item mb-3">
                                                <span style="display: inline-block; width: 120px;">Mobile Number:</span>
                                                <span class="h6 fw-normal ms-1 mb-0"><?php echo $phone; ?></span>
                                            </li>

                                            <li class="list-group-item mb-3">
                                                <span style="display: inline-block; width: 120px;">From Location:</span>
                                                <span class="h6 fw-normal ms-1 mb-0"><?php echo $from; ?></span>
                                            </li>
                                            <li class="list-group-item mb-3">
                                                <span style="display: inline-block; width: 120px;">Reason:</span>
                                                <span class="h6 fw-normal ms-1 mb-0"><?php echo $cancellation_reason; ?></span>
                                            </li>

                                        </ul>

                                    </div>

                                    <!-- Information item -->
                                    <div class="col-md-6">
                                        <ul class="list-group list-group-borderless">
                                            <li class="list-group-item mb-3">
                                                <span style="display: inline-block; width: 120px;">Email ID:</span>
                                                <span class="h6 fw-normal ms-1 mb-0"><?php echo $Email; ?></span>
                                            </li>

                                            <li class="list-group-item mb-3">
                                                <span style="display: inline-block; width: 120px;">Gender:</span>
                                                <span class="h6 fw-normal ms-1 mb-0"><?php echo $gender; ?></span>
                                            </li>

                                            <li class="list-group-item mb-3">
                                                <span style="display: inline-block; width: 120px;">To Location:</span>
                                                <span class="h6 fw-normal ms-1 mb-0"><?php echo $to; ?></span>
                                            </li>
                                            <li class="list-group-item">
                                                <span style="display: inline-block; width: 120px;">Description: </span>
                                                <span class="h6 fw-normal mb-0"><?php echo $description; ?></span>
                                            </li>
                                        </ul>

                                    </div>


                                </div>
                            </div>
                        </div>
                        <!-- Personal info END -->
                        <!--<a href="Admin_Refund" class="btn btn-primary " style="margin-left:150px;margin-top:50px;">Back</a>-->
                    </div>


                    <div class="col-md-4 col-xxl-3">
                        <div class="card bg-ligh">

                            <!-- Card body -->
                            <div class="card-body text-center">
                                <!-- Avatar Image -->

                                <img class="" src="../assets/images/cab/seadan.png" alt="avatar" style="max-width: 100%; height: auto;">


                            </div>
                            <!-- Card footer -->
                            <div class="card-footer bg-ligh border-to">


                            </div>
                        </div>
                    </div>
                    <div class="col-md-8 col-xxl-9">
                        <!-- Personal info START -->
                        <div class="card shadow">
                            <!-- Card header -->
                            <div class="card-header border-bottom">
                                <h5 class="mb-0">Cab Information</h5>
                            </div>
                            <!-- Card body -->
                            <div class="card-body">
                                <div class="row">
                                    <!-- Information item -->
                                    <div class="col-md-6">
                                        <ul class="list-group list-group-borderless">
                                            <li class="list-group-item mb-3">
                                                <span style="display: inline-block; width: 120px;">Company:</span>
                                                <span class="h6 fw-normal ms-1 mb-0"><?php echo $company; ?></span>
                                            </li>

                                            <li class="list-group-item mb-3">
                                                <span style="display: inline-block; width: 120px;">Car Model:</span>
                                                <span class="h6 fw-normal ms-1 mb-0"><?php echo $car_model; ?></span>
                                            </li>

                                            <li class="list-group-item mb-3">
                                                <span style="display: inline-block; width: 120px;">From Location:</span>
                                                <span class="h6 fw-normal ms-1 mb-0"><?php echo $from; ?></span>
                                            </li>
                                            <li class="list-group-item mb-3">
                                                <span style="display: inline-block; width: 120px;">Ride Start Time:</span>
                                                <span class="h6 fw-normal ms-1 mb-0"><?php echo $starttime; ?></span>
                                            </li>

                                        </ul>

                                    </div>

                                    <!-- Information item -->
                                    <div class="col-md-6">
                                        <ul class="list-group list-group-borderless">
                                            <li class="list-group-item mb-3">
                                                <span style="display: inline-block; width: 120px;">Car Name:</span>
                                                <span class="h6 fw-normal ms-1 mb-0"><?php echo $car_name; ?></span>
                                            </li>

                                            <li class="list-group-item mb-3">
                                                <span style="display: inline-block; width: 120px;">Car Number:</span>
                                                <span class="h6 fw-normal ms-1 mb-0"><?php echo $car_num; ?></span>
                                            </li>

                                            <li class="list-group-item mb-3">
                                                <span style="display: inline-block; width: 120px;">To Location:</span>
                                                <span class="h6 fw-normal ms-1 mb-0"><?php echo $to; ?></span>
                                            </li>
                                            <!-- <li class="list-group-item">
                                                <span style="display: inline-block; width: 120px;">Ride End Time: </span>
                                                <span class="h6 fw-normal mb-0"><?php echo $rideendtime; ?></span>
                                            </li> -->
                                        </ul>

                                    </div>

                                </div>


                            </div>
                        </div>
                        <!-- Personal info END -->

                    </div>

                </div> <!-- Row END -->






                <!-- Hotel list START -->
                <!-- <div class=" row g-4">

                    <div class="col-12">
                        <h4 class="mb-0">Hotel list</h4>
                    </div>


                    <div class="col-lg-6">
                        <div class="card shadow p-3">
                            <div class="row g-4">

                                <div class="col-sm-3">
                                    <img src="../assets/images/category/hotel/4by3/10.jpg" class="rounded-2" alt="Card image">
                                </div>


                                <div class="col-sm-9">
                                    <div class="card-body position-relative d-flex flex-column p-0 h-100">


                                        <div class="list-inline-item dropdown position-absolute top-0 end-0">

                                            <a href="#" class="btn btn-sm btn-round btn-light" role="button" id="dropdownAction1" data-bs-toggle="dropdown" aria-expanded="false">
                                                <i class="bi bi-three-dots-vertical"></i>
                                            </a>

                                            <ul class="dropdown-menu dropdown-menu-end min-w-auto shadow rounded" aria-labelledby="dropdownAction1">
                                                <li><a class="dropdown-item" href="#"><i class="bi bi-info-circle me-1"></i>Report</a></li>
                                                <li><a class="dropdown-item" href="#"><i class="bi bi-slash-circle me-1"></i>Disable</a></li>
                                            </ul>
                                        </div>


                                        <h5 class="card-title mb-0 me-5"><a href="hotel-detail">Pride moon Village Resort & Spa</a></h5>
                                        <small><i class="bi bi-geo-alt me-2"></i>31J W Spark Street, California - 24578</small>


                                        <div class="d-flex justify-content-between align-items-center mt-3 mt-md-auto">

                                            <div class="d-flex align-items-center">
                                                <h5 class="fw-bold mb-0 me-1">$1586</h5>
                                                <span class="mb-0 me-2">/day</span>
                                            </div>

                                            <a href="#" class="btn btn-sm btn-primary px-2 mb-0"><i class="bi bi-eye fa-fw me-1"></i>View</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="col-lg-6">
                        <div class="card shadow p-3">
                            <div class="row g-4">

                                <div class="col-sm-3">
                                    <img src="../assets/images/category/hotel/4by3/08.jpg" class="rounded-2" alt="Card image">
                                </div>


                                <div class="col-sm-9">
                                    <div class="card-body position-relative d-flex flex-column p-0 h-100">


                                        <div class="list-inline-item dropdown position-absolute top-0 end-0">

                                            <a href="#" class="btn btn-sm btn-round btn-light" role="button" id="dropdownAction2" data-bs-toggle="dropdown" aria-expanded="false">
                                                <i class="bi bi-three-dots-vertical"></i>
                                            </a>

                                            <ul class="dropdown-menu dropdown-menu-end min-w-auto shadow rounded" aria-labelledby="dropdownAction2">
                                                <li><a class="dropdown-item" href="#"><i class="bi bi-info-circle me-1"></i>Report</a></li>
                                                <li><a class="dropdown-item" href="#"><i class="bi bi-slash-circle me-1"></i>Disable</a></li>
                                            </ul>
                                        </div>


                                        <h5 class="card-title mb-0 me-5"><a href="hotel-detail">Courtyard by Marriott New York</a></h5>
                                        <small><i class="bi bi-geo-alt me-2"></i>258 W jimmy Street, New york - 24578</small>


                                        <div class="d-flex justify-content-between align-items-center mt-3 mt-md-auto">

                                            <div class="d-flex align-items-center">
                                                <h5 class="fw-bold mb-0 me-1">$1025</h5>
                                                <span class="mb-0 me-2">/day</span>
                                            </div>

                                            <a href="#" class="btn btn-sm btn-primary px-2 mb-0"><i class="bi bi-eye fa-fw me-1"></i>View</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="col-lg-6">
                        <div class="card shadow p-3">
                            <div class="row g-4">

                                <div class="col-sm-3">
                                    <img src="../assets/images/category/hotel/4by3/09.jpg" class="rounded-2" alt="Card image">
                                </div>


                                <div class="col-sm-9">
                                    <div class="card-body position-relative d-flex flex-column p-0 h-100">


                                        <div class="list-inline-item dropdown position-absolute top-0 end-0">

                                            <a href="#" class="btn btn-sm btn-round btn-light" role="button" id="dropdownAction3" data-bs-toggle="dropdown" aria-expanded="false">
                                                <i class="bi bi-three-dots-vertical"></i>
                                            </a>

                                            <ul class="dropdown-menu dropdown-menu-end min-w-auto shadow rounded" aria-labelledby="dropdownAction3">
                                                <li><a class="dropdown-item" href="#"><i class="bi bi-info-circle me-1"></i>Report</a></li>
                                                <li><a class="dropdown-item" href="#"><i class="bi bi-slash-circle me-1"></i>Disable</a></li>
                                            </ul>
                                        </div>


                                        <h5 class="card-title mb-0 me-5"><a href="hotel-detail">Park Plaza Lodge Hotel</a></h5>
                                        <small><i class="bi bi-geo-alt me-2"></i>31J W Spark Street, California - 24578</small>


                                        <div class="d-flex justify-content-between align-items-center mt-3 mt-md-auto">

                                            <div class="d-flex align-items-center">
                                                <h5 class="fw-bold mb-0 me-1">$958</h5>
                                                <span class="mb-0 me-2">/day</span>
                                            </div>

                                            <a href="#" class="btn btn-sm btn-primary px-2 mb-0"><i class="bi bi-eye fa-fw me-1"></i>View</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="col-lg-6">
                        <div class="card shadow p-3">
                            <div class="row g-4">

                                <div class="col-sm-3">
                                    <img src="../assets/images/category/hotel/4by3/07.jpg" class="rounded-2" alt="Card image">
                                </div>


                                <div class="col-sm-9">
                                    <div class="card-body position-relative d-flex flex-column p-0 h-100">


                                        <div class="list-inline-item dropdown position-absolute top-0 end-0">

                                            <a href="#" class="btn btn-sm btn-round btn-light" role="button" id="dropdownAction4" data-bs-toggle="dropdown" aria-expanded="false">
                                                <i class="bi bi-three-dots-vertical"></i>
                                            </a>

                                            <ul class="dropdown-menu dropdown-menu-end min-w-auto shadow rounded" aria-labelledby="dropdownAction4">
                                                <li><a class="dropdown-item" href="#"><i class="bi bi-info-circle me-1"></i>Report</a></li>
                                                <li><a class="dropdown-item" href="#"><i class="bi bi-slash-circle me-1"></i>Disable</a></li>
                                            </ul>
                                        </div>


                                        <h5 class="card-title mb-0 me-5"><a href="hotel-detail">Royal Beach Resort</a></h5>
                                        <small><i class="bi bi-geo-alt me-2"></i>589 J Wall Street, London - 24578</small>


                                        <div class="d-flex justify-content-between align-items-center mt-3 mt-md-auto">

                                            <div class="d-flex align-items-center">
                                                <h5 class="fw-bold mb-0 me-1">$1005</h5>
                                                <span class="mb-0 me-2">/day</span>
                                            </div>

                                            <a href="#" class="btn btn-sm btn-primary px-2 mb-0"><i class="bi bi-eye fa-fw me-1"></i>View</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
            </div> -->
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
    <!-- ============================Chart Scrip Startt================================= -->
    <!-- Include ApexCharts library -->
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // Get the current month
            var currentMonth = new Date().getMonth();

            // Generate the categories array
            var categories = [];
            for (var i = currentMonth; i < 12; i++) {
                categories.push(new Date(0, i).toLocaleString('default', {
                    month: 'short'
                }));
            }
            for (var i = 0; i < currentMonth; i++) {
                categories.push(new Date(0, i).toLocaleString('default', {
                    month: 'short'
                }));
            }

            var trafficStatsChart = new ApexCharts(document.querySelector("#apexChartTrafficStat"), {
                series: [{
                    name: 'Total Bookings',
                    data: [<?php echo $total_count; ?>]
                }],
                chart: {
                    height: 320,
                    type: 'area',
                    toolbar: {
                        show: false
                    }
                },
                grid: {
                    strokeDashArray: 4,
                    position: 'back'
                },
                dataLabels: {
                    enabled: false
                },
                stroke: {
                    curve: 'smooth'
                },
                legend: {
                    show: true,
                    horizontalAlign: 'right',
                    position: 'top',
                    labels: {},
                    markers: {
                        width: 8,
                        height: 8
                    }
                },
                xaxis: {
                    labels: {
                        show: true
                    },
                    axisBorder: {
                        show: false
                    },
                    categories: categories,
                    overflowX: 'scroll'
                },
                tooltip: {
                    x: {
                        format: '<?php echo $formattedCreatedAt; ?>'
                    }
                }
            });

            trafficStatsChart.render();
            // Traffic views chart
            var trafficViewsChart = new ApexCharts(document.querySelector("#ChartTrafficView"), {
                series: [<?php echo $total_count; ?>, <?php echo $newBookings; ?>, <?php echo $reject_count; ?>, <?php echo $review_count; ?>],
                labels: ['Total Bookings', 'New Bookings',
                    'Total Rejected', 'Total Reviews'

                ],

                chart: {
                    height: 200,
                    width: 200,
                    type: 'donut',
                    sparkline: {
                        enabled: true
                    }
                },
                colors: [
                    '#28a745',
                    '#17A2B8',
                    '#ffc107',
                    '#2163e8'
                ],
                tooltip: {
                    theme: "dark"
                },
                responsive: [{
                    breakpoint: 480,
                    options: {
                        chart: {
                            width: 200,
                            height: 200,
                        },
                        legend: {
                            position: 'bottom'
                        }
                    }
                }]
            });
            trafficViewsChart.render();
        });
    </script>

    <!-- ======================================Chart Script End=========================================== -->
</body>


</html>