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

if ($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST['refund'])) {
    $billingid_post = null;
    if (isset($_GET['refundId'])) {
        $manageid_post = $_GET['refundId'];
        $sql_post = "SELECT id FROM billing_details WHERE id = '$manageid_post'";
        $result_post = $conn->query($sql_post);
        if ($result_post->num_rows > 0) {
            $row_post = $result_post->fetch_assoc();
            $billingId_to_update = $row_post['id'];
            
            $updateSql = "UPDATE billing_details SET status = 'Agent Accepted' WHERE id = '$billingId_to_update'";

            if ($conn->query($updateSql) === TRUE) {
                $_SESSION['toast'] = 'Refund processed successfully.';
                $_SESSION['toast_type'] = 'success';
                header("Location: agent_user_refund");
                exit();
            } else {
                $_SESSION['toast'] = "Error in processing refund: " . $conn->error;
                $_SESSION['toast_type'] = "danger";
                header("Location: refund-details.php?refundId=" . $billingId_to_update);
                exit();
            }
        }
    }
    
    $_SESSION['toast'] = "Error: Billing ID is not set.";
    $_SESSION['toast_type'] = "danger";
    header("Location: agent_user_refund");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <title>Agent Refund Details - BookYourTrips</title>

    <!-- Meta Tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="author" content="">
    <meta name="description" content="Access detailed information about refunds for agents. Manage refund requests, track processing status, and ensure timely reimbursements for clients with our transparent refund system.">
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

                if (isset($_GET['refundId'])) {
                    $manageid = $_GET['refundId'];
                    $sql = "SELECT billing_details.*, cabs.*, driver.*, cancel.*, register.*
            FROM billing_details
            JOIN cabs ON billing_details.cab_booking_id = cabs.cabid
            JOIN driver ON billing_details.driver_booking_id = driver.id
            JOIN cancel ON billing_details.id = cancel.bookingid
            JOIN register ON billing_details.user_register_id = register.userid
            WHERE billing_details.id = '$manageid'";

                    $result = $conn->query($sql);
                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            $boId = $row['id'];
                            $bname = $row['billing_name'];
                            $Email = $row['email'];
                            $phone = $row['phone'];
                            $gender = $row['gender'];
                            $from = $row['FromLocation'];
                            $to = $row['ToLocation'];
                            $description = $row['description'];
                            $cancellation_reason = $row['cancellation_reason'];
                            $company = $row['company'];
                            $car_name = $row['carName'];
                            $car_model = $row['carModel'];
                            $car_type = $row['carType'];
                            $car_num = $row['VehicleNumber'];
                            $refType = $row['RefundType'];
                            $status = $row['Status'];
                        }
                    }
                }
                ?>
                <!-- ========================PHP End===================== -->
                <div class="row g-4 mb-5">


                    <!--                    <div class="col-md-4 col-xxl-3">
                        <div class="card bg-light">
                             Dropdown button 
                             <div class="dropdown position-absolute top-0 end-0 m-3">
                                <a href="#" class="btn btn-sm btn-white btn-round lh-lg mb-0" role="button" id="dropdownShare1" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="bi bi-three-dots fa-fw"></i>
                                </a>
                                
                                <ul class="dropdown-menu dropdown-w-sm dropdown-menu-end min-w-auto shadow rounded" aria-labelledby="dropdownShare1">
                                    <li><a class="dropdown-item" href="#"><i class="bi bi-pencil-square fa-fw me-2"></i>Edit</a></li>
                                    <li><a class="dropdown-item" href="#"><i class="bi bi-trash fa-fw me-2"></i>Remove</a></li>
                                </ul>
                            </div> 
                             Card body 
                            <div class="card-body text-center">
                                 Avatar Image 
                                <div class="avatar avatar-xl flex-shrink-0 mb-3">
                                    <php if (!empty($row['image'])) : ?>
                                        <img class="avatar-img rounded-circle" src="../assets/images/user/<php echo $row['image']; ?>" alt="avatar">
                                    <php else : ?>
                                        <img class="avatar-img rounded-circle" src="../assets/images/user/Profile.png" alt="default avatar">
                                    <php endif; ?>
                                </div>

                                 Title 
                                <h5 class="mb-2"><php echo $bname; ?> </h5>
                                 <ul class="list-inline small mb-0">
                                    <li class="list-inline-item me-0"><i class="fa-solid fa-star text-warning"></i></li>
                                    <li class="list-inline-item me-0"><i class="fa-solid fa-star text-warning"></i></li>
                                    <li class="list-inline-item me-0"><i class="fa-solid fa-star text-warning"></i></li>
                                    <li class="list-inline-item me-0"><i class="fa-solid fa-star text-warning"></i></li>
                                    <li class="list-inline-item"><i class="fa-solid fa-star-half-alt text-warning"></i></li>
                                </ul> 
                            </div>
                             Card footer 
                            <div class="card-footer bg-light border-top">
                                 <h6 class="mb-3">Contact Details</h6>
                                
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
                                </div> 

                            </div>
                        </div>
                    </div>
                    
                    
                    <div class="col-md-8 col-xxl-9">
                         Personal info START 
                        <div class="card shadow">
                             Card header 
                            <div class="card-header border-bottom">
                                <h5 class="mb-0">User Information</h5>
                            </div>
                             Card body 
                            <div class="card-body">
                                <div class="row">
                                     Information item 
                                    <div class="col-md-6">
                                        <ul class="list-group list-group-borderless">
                                            <li class="list-group-item mb-3">
                                                <span style="display: inline-block; width: 120px;">First Name:</span>
                                                <span class="h6 fw-normal ms-1 mb-0"><php echo $bname; ?></span>
                                            </li>

                                            <li class="list-group-item mb-3">
                                                <span style="display: inline-block; width: 120px;">Email:</span>
                                                <span class="h6 fw-normal ms-1 mb-0"><php echo $phone; ?></span>
                                            </li>

                                            <li class="list-group-item mb-3">
                                                <span style="display: inline-block; width: 120px;">Gender:</span>
                                                <span class="h6 fw-normal ms-1 mb-0"><php echo $from; ?></span>
                                            </li>
                                            <li class="list-group-item mb-3">
                                                <span style="display: inline-block; width: 120px;">Reason:</span>
                                                <span class="h6 fw-normal ms-1 mb-0"><php echo $cancellation_reason; ?></span>
                                            </li>

                                        </ul>

                                    </div>

                                     Information item 
                                    <div class="col-md-6">
                                        <ul class="list-group list-group-borderless">
                                            <li class="list-group-item mb-3">
                                                <span style="display: inline-block; width: 120px;">Last Name:</span>
                                                <span class="h6 fw-normal ms-1 mb-0"><php echo $Email; ?></span>
                                            </li>

                                            <li class="list-group-item mb-3">
                                                <span style="display: inline-block; width: 120px;">Mobile:</span>
                                                <span class="h6 fw-normal ms-1 mb-0"><php echo $gender; ?></span>
                                            </li>

                                            <li class="list-group-item mb-3">
                                                <span style="display: inline-block; width: 120px;">about:</span>
                                                <span class="h6 fw-normal ms-1 mb-0"><php echo $aboutinfo; ?></span>
                                            </li>
                                            <li class="list-group-item">
                                                <span style="display: inline-block; width: 120px;">Description: </span>
                                                <span class="h6 fw-normal mb-0"><php echo $description; ?></span>
                                            </li>
                                        </ul>

                                    </div>

                                     Information item 
                                                                        <div class="col-12">
                                        <ul class="list-group list-group-borderless">
                                            <li class="list-group-item">
                                                <span style="display: inline-block; width: 120px;">Description: </span>
                                                <span class="h6 fw-normal mb-0"><php echo $description; ?></span>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                         Personal info END 
                        <a href="Admin_Refund" class="btn btn-primary " style="margin-left:150px;margin-top:50px;">Back</a>
                    </div>-->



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
                                    <?php if (!empty($row['image'])) : ?>
                                        <img class="avatar-img rounded-circle" src="../assets/images/user/<?php echo $row['image']; ?>" alt="avatar">
                                    <?php else : ?>
                                        <img class="avatar-img rounded-circle" src="../assets/images/user/Profile.png" alt="default avatar">
                                    <?php endif; ?>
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

                                    <!-- Information item -->
                                    <!--                                    <div class="col-12">
                                        <ul class="list-group list-group-borderless">
                                            <li class="list-group-item">
                                                <span style="display: inline-block; width: 120px;">Description: </span>
                                                <span class="h6 fw-normal mb-0"><?php echo $description; ?></span>
                                            </li>
                                        </ul>
                                    </div>-->
                                </div>
                            </div>
                        </div>
                        <!-- Personal info END -->
                        <!--<a href="Admin_Refund" class="btn btn-primary " style="margin-left:150px;margin-top:50px;">Back</a>-->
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
                                                <span class="h6 fw-normal ms-1 mb-0"><?php echo $cancellation_reason; ?></span>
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
                                                <span style="display: inline-block; width: 120px;">Car Number:</span>
                                                <span class="h6 fw-normal ms-1 mb-0"><?php echo $car_num; ?></span>
                                            </li>

                                            <li class="list-group-item mb-3">
                                                <span style="display: inline-block; width: 120px;">To Location:</span>
                                                <span class="h6 fw-normal ms-1 mb-0"><?php echo $to; ?></span>
                                            </li>
                                            <!--                                            <li class="list-group-item">
                                                <span style="display: inline-block; width: 120px;">Description: </span>
                                                <span class="h6 fw-normal mb-0"><?php echo $description; ?></span>
                                            </li>-->
                                        </ul>

                                    </div>

                                    <!-- Information item -->
                                    <!--                                    <div class="col-12">
                                        <ul class="list-group list-group-borderless">
                                            <li class="list-group-item">
                                                <span style="display: inline-block; width: 120px;">Description: </span>
                                                <span class="h6 fw-normal mb-0"><?php echo $description; ?></span>
                                            </li>
                                        </ul>
                                    </div>-->
                                </div>
                                <div style="display: flex; justify-content: center; align-items: center;">
                                    <form action="" method="post" enctype="multipart/form-data" style="display: flex; align-items: center; justify-content: center;">
                                        <a href="agent_user_refund" class="btn btn-primary" style="margin-right: 20px;">Back</a>
                                        <input type="hidden" name="refund_id" value="<?php echo isset($_GET['refundId']) ? $_GET['refundId'] : ''; ?>">
                                        <!-- <button type="submit" name="refund" class="btn btn-primary">Refund</button> -->
                                        <?php
                                        if ($refType !== "Non-Refundable") {
                                            // Display the Refund button
                                            if ($status === 'Agent Accepted') {
                                                echo '<button type="submit" name="refund" class="btn btn-primary" disabled>Refunded</button>';
                                            } else {
                                                echo '<button type="submit" name="refund" class="btn btn-primary">Refund</button>';
                                            }
                                        }
                                        ?>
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
    
    <div class="toast-container position-fixed top-0 start-50 translate-middle-x p-3" style="z-index: 9999;">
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

            toastBody.innerText = message;

            var toast = new bootstrap.Toast(toastEl);
            toast.show();
        }
    </script>

    <?php if (isset($_SESSION['toast'])): ?>
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                setTimeout(function() {
                    showToast(<?php echo json_encode($_SESSION['toast']); ?>, "<?php echo $_SESSION['toast_type']; ?>");
                }, 300);
            });
        </script>
    <?php unset($_SESSION['toast']);
    endif; ?>
</body>


</html>