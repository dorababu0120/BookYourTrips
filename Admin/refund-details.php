<?php
session_start();
include('../db.php');

if (isset($_GET['refundId'])) {
    $manageid = $_GET['refundId'];
    // Initialize variables to avoid warnings
    $bname = $phone = $from = $to = $cancellation_reason = $Email = $gender = $refType = $description = $company = $car_name = $car_model = $car_type = "";
    $refPercent = $refAmount = 0;
    $userImage = "Profile.png";

    $sql = "SELECT billing_details.*, cabs.*, driver.*, cancel.*, register.*
            FROM billing_details
            LEFT JOIN cabs ON billing_details.cab_booking_id = cabs.cabid
            LEFT JOIN driver ON billing_details.driver_booking_id = driver.id
            LEFT JOIN cancel ON billing_details.id = cancel.bookingid
            JOIN register ON billing_details.user_register_id = register.userid
            WHERE billing_details.id = '$manageid'";

    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $boId = $row['id'];
            $Bookingstatus = $row['Status'];
            $bname = $row['billing_name'];
            $Email = $row['email'];
            $phone = $row['phone'];
            $gender = $row['gender'];
            $from = $row['FromLocation'];
            $to = $row['ToLocation'];
            $description = !empty($row['description']) ? $row['description'] : "";
            $cancellation_reason = !empty($row['cancellation_reason']) ? $row['cancellation_reason'] : "";
            $company = !empty($row['company']) ? $row['company'] : "";
            $car_name = !empty($row['carName']) ? $row['carName'] : "";
            $car_model = !empty($row['carModel']) ? $row['carModel'] : "";
            $car_type = !empty($row['carType']) ? $row['carType'] : "";
            $refType = !empty($row['RefundType']) ? $row['RefundType'] : "";
            $refAmount = !empty($row['RefundAmount']) ? $row['RefundAmount'] : 0;
            $refPercent = !empty($row['RefundPercentage']) ? $row['RefundPercentage'] : 0;
            $userImage = !empty($row['image']) ? $row['image'] : "Profile.png";

            // Handle timeout description
            $createdAt = strtotime($row['created_at']);
            $currentTime = time();
            $diffInHours = ($currentTime - $createdAt) / 3600;

            if (empty($description) && ($Bookingstatus == 'Failed' || ($Bookingstatus == 'Pending' && $diffInHours > 1))) {
                $description = "Agent not accepted more than one hour";
            }
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST['refund'])) {
    $refundId = $_POST['refund_id'];
    $refundId = $conn->real_escape_string($refundId);

    // Update cancel table
    $updateCancelSql = "UPDATE cancel SET cancellationStatus = 'Accept', acceptStatus = 'Accept' WHERE bookingid = '$refundId'";
    
    // Update billing_details status to 'Refund Paid'
    $updateBillingSql = "UPDATE billing_details SET status = 'Refund Paid' WHERE id = '$refundId'";

    if ($conn->query($updateCancelSql) === TRUE && $conn->query($updateBillingSql) === TRUE) {
        $_SESSION['toast'] = "Refund processed successfully.";
        $_SESSION['toast_type'] = "success";
        header("Location: admin_refund");
        exit();
    } else {
        $_SESSION['toast'] = "Error in processing refund: " . $conn->error;
        $_SESSION['toast_type'] = "danger";
    }
}
?>
<!DOCTYPE html>
<html lang="en">


<head>
    <title></title>

    <!-- Meta Tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="author" content="">
    <meta name="description" content="">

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
            <!-- Top bar END -->

            <!-- Page main content START -->
            <div class="page-content-wrapper p-xxl-4">

                <!-- Counter START -->
                <!-- <div class="row g-4 mb-4">
                   
                    <div class="col-lg-4">
                        <div class="card card-body border border-primary bg-primary bg-opacity-10 border-opacity-25 p-4 h-100">
                            <div class="d-flex justify-content-between align-items-center">
                               
                                <div>
                                    <h3 class="mb-0 fw-bold">04</h3>
                                    <span class="mb-0 h6 fw-light">Total Hotels</span>
                                </div>
                               
                                <div class="icon-lg rounded-circle flex-shrink-0 bg-primary text-white mb-0"><i class="fa-solid fa-hotel fa-fw"></i></div>
                            </div>
                        </div>
                    </div>

                    
                    <div class="col-lg-4">
                        <div class="card card-body border border-warning bg-warning bg-opacity-10 border-opacity-25 p-4 h-100">
                            <div class="d-flex justify-content-between align-items-center">
                               
                                <div>
                                    <h3 class="mb-0 fw-bold">56</h3>
                                    <span class="mb-0 h6 fw-light">Booking this month</span>
                                </div>
                               
                                <div class="icon-lg rounded-circle flex-shrink-0 bg-warning text-white mb-0"><i class="fa-regular fa-calendar-days fa-fw"></i></div>
                            </div>
                        </div>
                    </div>

                   
                    <div class="col-lg-4">
                        <div class="card card-body border border-success bg-success bg-opacity-10 border-opacity-25 p-4 h-100">
                            <div class="d-flex justify-content-between align-items-center">
                               
                                <div>
                                    <h3 class="mb-0 fw-bold">$2486.95</h3>
                                    <span class="mb-0 h6 fw-light">Earning this month</span>
                                </div>
                                
                                <div class="icon-lg rounded-circle flex-shrink-0 bg-success text-white mb-0"><i class="fa-solid fa-money-bill-trend-up fa-fw"></i></div>
                            </div>
                        </div>
                    </div>
                </div> -->
                <!-- Counter END -->
                <!-- ========================PHP Start===================== -->





                <!-- ========================PHP End===================== -->
                <div class="row g-4 mb-5">
                    <!-- Agent info START -->
                    <div class="col-md-4 col-xxl-3">
                        <div class="card bg-light">
                            <!-- Dropdown button -->
                            <!-- <div class="dropdown position-absolute top-0 end-0 m-3">
                                <a href="#" class="btn btn-sm btn-white btn-round lh-lg mb-0" role="button" id="dropdownShare1" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="bi bi-three-dots fa-fw"></i>
                                </a>
                                
                                <ul class="dropdown-menu dropdown-w-sm dropdown-menu-end min-w-auto shadow rounded" aria-labelledby="dropdownShare1">
                                    <li><a class="dropdown-item" href="#"><i class="bi bi-pencil-square fa-fw me-2"></i>Edit</a></li>
                                    <li><a class="dropdown-item" href="#"><i class="bi bi-trash fa-fw me-2"></i>Remove</a></li>
                                </ul>
                            </div> -->
                            <!-- Card body -->
                            <div class="card-body text-center">
                                <!-- Avatar Image -->
                                <div class="avatar avatar-xl flex-shrink-0 mb-3">
                                    <img class="avatar-img rounded-circle" src="../assets/images/user/<?php echo $userImage; ?>" alt="avatar">
                                </div>

                                <!-- Title -->
                                <h5 class="mb-2"><?php echo $bname; ?> </h5>
                                <!-- <ul class="list-inline small mb-0">
                                    <li class="list-inline-item me-0"><i class="fa-solid fa-star text-warning"></i></li>
                                    <li class="list-inline-item me-0"><i class="fa-solid fa-star text-warning"></i></li>
                                    <li class="list-inline-item me-0"><i class="fa-solid fa-star text-warning"></i></li>
                                    <li class="list-inline-item me-0"><i class="fa-solid fa-star text-warning"></i></li>
                                    <li class="list-inline-item"><i class="fa-solid fa-star-half-alt text-warning"></i></li>
                                </ul> -->
                            </div>
                            <!-- Card footer -->
                            <div class="card-footer bg-light border-top">
                                <!-- <h6 class="mb-3">Contact Details</h6>
                                
                                <div class="d-flex align-items-center mb-3">
                                    <div class="icon-md bg-mode h6 mb-0 rounded-circle flex-shrink-0"><i class="bi bi-envelope-fill"></i></div>
                                    <div class="ms-2">
                                        
                                        <h6 class="fw-normal small mb-0"><a href="#"><php echo $row['email'] ?></a></h6>
                                    </div>
                                </div>

                              
                                 <div class="d-flex align-items-center mb-3">
                                    <div class="icon-md bg-mode h6 mb-0 rounded-circle flex-shrink-0"><i class="bi bi-telephone-fill"></i></div>
                                    <div class="ms-2">
                                       
                                        <h6 class="fw-normal small mb-0"><a href="#"><php echo $row['mobile'] ?></a></h6>
                                    </div>
                                </div>

                               
                                <div class="d-flex align-items-center mb-3">
                                    <div class="icon-md bg-mode h6 mb-0 rounded-circle flex-shrink-0"><i class="bi bi-geo-alt-fill"></i></div>
                                    <div class="ms-2">
                                        <small>Address</small>
                                        <h6 class="fw-normal small mb-0">225 Cherry Street #56, New York</h6>
                                    </div>
                                </div>

                                
                                <div class="d-flex align-items-center">
                                    <div class="icon-md bg-mode h6 mb-0 rounded-circle flex-shrink-0"><i class="bi bi-skype"></i></div>
                                    <div class="ms-2">
                                        <small>Skype</small>
                                        <h6 class="fw-normal small mb-0">@Jacqueline56</h6>
                                    </div>
                                </div> -->

                            </div>
                        </div>
                    </div>
                    <!-- Agent info END -->

                    <div class="col-md-8 col-xxl-9">
                        <!-- Personal info START -->
                        <div class="card shadow">
                            <!-- Card header -->
                            <div class="card-header border-bottom">
                                <h5 class="mb-0">Personal Information</h5>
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
                                            <li class="list-group-item mb-3">
                                                <span style="display: inline-block; width: 120px;">Refund Type:</span>
                                                <span class="h6 fw-normal ms-1 mb-0 text-primary"><?php echo $refType; ?></span>
                                            </li>
                                            <li class="list-group-item mb-3">
                                                <span style="display: inline-block; width: 120px;">Refund %:</span>
                                                <span class="h6 fw-normal ms-1 mb-0"><?php echo $refPercent; ?>%</span>
                                            </li>
                                            <li class="list-group-item mb-3">
                                                <span style="display: inline-block; width: 120px;">Refund Amount:</span>
                                                <span class="h6 fw-normal ms-1 mb-0 text-success">₹<?php echo $refAmount; ?></span>
                                            </li>
                                            <li class="list-group-item">
                                                <span style="display: inline-block; width: 120px;">Description: </span>
                                                <span class="h6 fw-normal mb-0"><?php echo $description; ?></span>
                                            </li>
                                        </ul>

                                    </div>

                                    <!-- Information item -->
                                    <!--                                    <div class="col-12">
                                        <ul class="list-group list-group-borderless">
                                            <li class="list-group-item">
                                                <span style="display: inline-block; width: 120px;">Description: </span>
                                                <span class="h6 fw-normal mb-0"><php echo $description; ?></span>
                                            </li>
                                        </ul>
                                    </div>-->
                                </div>
                            </div>
                        </div>
                        <!-- Personal info END -->
                        <!--<a href="admin_refund" class="btn btn-primary " style="margin-left:150px;margin-top:50px;">Back</a>-->
                    </div>


                    <div class="col-md-4 col-xxl-3">
                        <div class="card bg-ligh">
                            <!-- Dropdown button -->
                            <!-- <div class="dropdown position-absolute top-0 end-0 m-3">
                                <a href="#" class="btn btn-sm btn-white btn-round lh-lg mb-0" role="button" id="dropdownShare1" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="bi bi-three-dots fa-fw"></i>
                                </a>
                                
                                <ul class="dropdown-menu dropdown-w-sm dropdown-menu-end min-w-auto shadow rounded" aria-labelledby="dropdownShare1">
                                    <li><a class="dropdown-item" href="#"><i class="bi bi-pencil-square fa-fw me-2"></i>Edit</a></li>
                                    <li><a class="dropdown-item" href="#"><i class="bi bi-trash fa-fw me-2"></i>Remove</a></li>
                                </ul>
                            </div> -->
                            <!-- Card body -->
                            <div class="card-body text-center">
                                <!-- Avatar Image -->

                                <img class="" src="../assets/images/cab/seadan.png" alt="avatar" style="max-width: 100%; height: auto;">


                            </div>
                            <!-- Card footer -->
                            <div class="card-footer bg-ligh border-to">
                                <!-- <h6 class="mb-3">Contact Details</h6>
                                
                                <div class="d-flex align-items-center mb-3">
                                    <div class="icon-md bg-mode h6 mb-0 rounded-circle flex-shrink-0"><i class="bi bi-envelope-fill"></i></div>
                                    <div class="ms-2">
                                        
                                        <h6 class="fw-normal small mb-0"><a href="#"><php echo $row['email'] ?></a></h6>
                                    </div>
                                </div>

                              
                                 <div class="d-flex align-items-center mb-3">
                                    <div class="icon-md bg-mode h6 mb-0 rounded-circle flex-shrink-0"><i class="bi bi-telephone-fill"></i></div>
                                    <div class="ms-2">
                                       
                                        <h6 class="fw-normal small mb-0"><a href="#"><php echo $row['mobile'] ?></a></h6>
                                    </div>
                                </div>

                               
                                <div class="d-flex align-items-center mb-3">
                                    <div class="icon-md bg-mode h6 mb-0 rounded-circle flex-shrink-0"><i class="bi bi-geo-alt-fill"></i></div>
                                    <div class="ms-2">
                                        <small>Address</small>
                                        <h6 class="fw-normal small mb-0">225 Cherry Street #56, New York</h6>
                                    </div>
                                </div>

                                
                                <div class="d-flex align-items-center">
                                    <div class="icon-md bg-mode h6 mb-0 rounded-circle flex-shrink-0"><i class="bi bi-skype"></i></div>
                                    <div class="ms-2">
                                        <small>Skype</small>
                                        <h6 class="fw-normal small mb-0">@Jacqueline56</h6>
                                    </div>
                                </div> -->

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
                                            <!--<li class="list-group-item mb-3">
                                                <span style="display: inline-block; width: 120px;">Cancellation Reason:</span>
                                                <span class="h6 fw-normal ms-1 mb-0"><php echo $cancellation_reason; ?></span>
                                            </li>-->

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
                                                <span style="display: inline-block; width: 120px;">Car Type:</span>
                                                <span class="h6 fw-normal ms-1 mb-0"><?php echo $car_type; ?></span>
                                            </li>

                                            <li class="list-group-item mb-3">
                                                <span style="display: inline-block; width: 120px;">To Location:</span>
                                                <span class="h6 fw-normal ms-1 mb-0"><?php echo $to; ?></span>
                                            </li>
                                            <!--                                            <li class="list-group-item">
                                                <span style="display: inline-block; width: 120px;">Description: </span>
                                                <span class="h6 fw-normal mb-0"><php echo $description; ?></span>
                                            </li>-->
                                        </ul>

                                    </div>

                                    <!-- Information item -->
                                    <!--                                    <div class="col-12">
                                        <ul class="list-group list-group-borderless">
                                            <li class="list-group-item">
                                                <span style="display: inline-block; width: 120px;">Description: </span>
                                                <span class="h6 fw-normal mb-0"><php echo $description; ?></span>
                                            </li>
                                        </ul>
                                    </div>-->
                                </div>
                                <div style="display: flex; justify-content: center; align-items: center;">
                                    <form action="" method="post" enctype="multipart/form-data" style="display: flex; align-items: center; justify-content: center;">
                                        <a href="admin_refund" class="btn btn-primary" style="margin-right: 20px;">Back</a>
                                        <input type="hidden" name="refund_id" value="<?php echo isset($_GET['refundId']) ? $_GET['refundId'] : ''; ?>">
                                        <button type="submit" name="refund" class="btn <?php echo ($Bookingstatus == 'Refund Paid') ? 'btn-secondary' : 'btn-primary'; ?>" <?php echo ($Bookingstatus == 'Refund Paid') ? 'disabled' : ''; ?>>
                                            <?php echo ($Bookingstatus == 'Refund Paid') ? 'Refunded' : 'Refund'; ?>
                                        </button>
                                    </form>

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
                <!-- Hotel list END -->
            </div>
            <!-- Page main content END -->
        </div>
        <!-- Page content END -->

    </main>
    <!-- **************** MAIN CONTENT END **************** -->

    <!-- Bootstrap JS -->
    <script src="../assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Vendor -->
    <script src="../assets/vendor/overlay-scrollbar/js/overlayscrollbars.min.js"></script>
    <script src="../assets/vendor/choices/js/choices.min.js"></script>

    <!-- ThemeFunctions -->
    <script src="../assets/js/functions.js"></script>

    <div class="toast-container position-fixed top-0 start-50 translate-middle-x p-3">
        <div id="liveToast" class="toast align-items-center text-bg-danger border-0">
            <div class="d-flex">
                <div class="toast-body" id="toastMessage"></div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        </div>
    </div>

    <script>
        function showToast(message, type = "danger") {
            var toastEl = document.getElementById('liveToast');
            var toastBody = document.getElementById('toastMessage');

            toastEl.classList.remove('text-bg-danger', 'text-bg-success');

            if (type === "success") {
                toastEl.classList.add('text-bg-success');
            } else {
                toastEl.classList.add('text-bg-danger');
            }

            toastBody.innerHTML = message;

            var toast = new bootstrap.Toast(toastEl);
            toast.show();
        }
    </script>

    <?php if (isset($_SESSION['toast'])): ?>
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                setTimeout(function() {
                    showToast("<?php echo $_SESSION['toast']; ?>", "<?php echo $_SESSION['toast_type']; ?>");
                }, 100);
            });
        </script>
    <?php unset($_SESSION['toast']);
    endif; ?>
</body>


</html>