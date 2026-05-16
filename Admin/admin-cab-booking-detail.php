<?php
session_start();
include('../db.php');

// if (!isset($_SESSION['admin_id'])) {
//     header("Location: admin-sign-in");
//     exit();
// }

// if (isset($_SESSION['admin_id'])) {
//     $admin_id = $_SESSION['admin_id'];

//     $sql = "SELECT * FROM adminlogin WHERE id = '$admin_id'";
//     $result = $conn->query($sql);

//     if ($result->num_rows > 0) {
//         $row = $result->fetch_assoc();
//         $uname = $row['username'];
//     }
// }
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
    <link rel="stylesheet" type="text/css" href="../assets/vendor/glightbox/css/glightbox.css">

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
            <?php
            include('../db.php');

            if (isset($_GET['CabBooking'])) {
                $cabBookingId = $_GET['CabBooking'];

                // Initialize variables to default values to prevent undefined variable warnings
                $cabId = ""; $rating = 0; $company = "N/A"; $carName = "N/A"; $carModel = "N/A"; $carType = "N/A"; 
                $price = 0; $seats = 0; $frloca = "N/A"; $toloca = "N/A"; $wtime = "N/A"; $cancelation = "N/A"; 
                $ctype = "N/A"; $cmodel = "N/A"; $fuel = "N/A"; $css = "N/A"; $image = ""; $fname = "N/A"; 
                $lname = "N/A"; $formattedDate = "N/A"; $pitime = "N/A"; $billingName = "N/A"; $vnum = "N/A";

                // Use LEFT JOIN to ensure the primary billing details record is fetched even if linked records are missing
                $sql = "SELECT * FROM billing_details
LEFT JOIN cabs ON cabs.cabid = billing_details.cab_booking_id
LEFT JOIN register ON register.userid = billing_details.user_register_id
WHERE billing_details.id = '$cabBookingId'";

                $result = $conn->query($sql);

                if ($result && $result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        $cabId = $row['cabid'];
                        $rating = $row['rating'];
                        $company = isset($row['company']) ? $row['company'] : "N/A";
                        $carName = isset($row['carName']) ? $row['carName'] : "N/A";
                        $carModel = isset($row['carModel']) ? $row['carModel'] : "N/A";
                        $carType = isset($row['carType']) ? $row['carType'] : "N/A";
                        $price = $row['HalforFullPayment'];
                        $seats = isset($row['seats']) ? $row['seats'] : "N/A";
                        $frloca = $row['FromLocation'];
                        $toloca = $row['ToLocation'];
                        $wtime = $row['waitingTime'];
                        $cancelation = $row['cancelation'];
                        $ctype = isset($row['carType']) ? $row['carType'] : "N/A";
                        $cmodel = isset($row['carModel']) ? $row['carModel'] : "N/A";
                        $fuel = isset($row['fuel']) ? $row['fuel'] : "N/A";
                        $css = isset($row['carSpaceSmall']) ? $row['carSpaceSmall'] : "N/A";
                        $image = $row['image'];
                        $fname = $row['firstname'];
                        $lname = $row['lastname'];
                        $formattedDate = !empty($row["pickupdate"]) ? date("d M Y", strtotime($row["pickupdate"])) : "N/A";
                        $pitime = $row['pickuptime'];
                        $billingName = $row['billing_name'];
                        $vnum = $row['VehicleNumber'];
                    }
                } else {
                    echo "No data found for this booking ID.";
                }
            }
            ?>
            <!-- Page main content START -->
            <div class="page-content-wrapper p-xxl-4">

                <!-- Title -->
                <div class="row">
                    <div class="col-12 mb-4 mb-sm-5">
                        <div class="d-sm-flex justify-content-between align-items-center">
                            <h1 class="h3 mb-2 mb-sm-0">Cab Booking Details</h1>
                            <!-- <a href="#" class="btn btn-primary-soft text-nowrap mb-0"><i class="bi bi-pencil-square fa-fw"></i> Edit Room</a> -->
                        </div>
                    </div>
                </div>

                <!-- Booking detail START -->
                <div class="row g-4 g-xl-5">
                    <!-- Image -->
                    <div class="col-xxl-6">
                        <div class="row g-2 g-sm-4">
                            <div class="col-6">
                                <a data-glightbox data-gallery="gallery" href="../assets/images/CabAgent/03.jpg">
                                    <div class="card card-element-hover card-overlay-hover overflow-hidden">
                                        <!-- Image -->
                                        <img src="../assets/images/CabAgent/03.jpg" class="rounded-3" alt="">
                                        <!-- Full screen button -->
                                        <div class="hover-element w-100 h-100">
                                            <i class="bi bi-fullscreen fs-6 text-white position-absolute top-50 start-50 translate-middle bg-dark rounded-1 p-2 lh-1"></i>
                                        </div>
                                    </div>
                                </a>
                            </div>
                            <div class="col-6">
                                <a data-glightbox data-gallery="gallery" href="../assets/images/CabAgent/01.jpg">
                                    <div class="card card-element-hover card-overlay-hover overflow-hidden">
                                        <!-- Image -->
                                        <img src="../assets/images/CabAgent/01.jpg" class="rounded-3" alt="">
                                        <!-- Full screen button -->
                                        <div class="hover-element w-100 h-100">
                                            <i class="bi bi-fullscreen fs-6 text-white position-absolute top-50 start-50 translate-middle bg-dark rounded-1 p-2 lh-1"></i>
                                        </div>
                                    </div>
                                </a>
                            </div>
                            <div class="col-6">
                                <a data-glightbox data-gallery="gallery" href="../assets/images/CabAgent/02.jpg">
                                    <div class="card card-element-hover card-overlay-hover overflow-hidden">
                                        <!-- Image -->
                                        <img src="../assets/images/CabAgent/02.jpg" class="rounded-3" alt="">
                                        <!-- Full screen button -->
                                        <div class="hover-element w-100 h-100">
                                            <i class="bi bi-fullscreen fs-6 text-white position-absolute top-50 start-50 translate-middle bg-dark rounded-1 p-2 lh-1"></i>
                                        </div>
                                    </div>
                                </a>
                            </div>
                            <div class="col-6">
                                <a data-glightbox data-gallery="gallery" href="../assets/images/CabAgent/04.jpg">
                                    <div class="card card-element-hover card-overlay-hover overflow-hidden">
                                        <!-- Image -->
                                        <img src="../assets/images/CabAgent/04.jpg" class="rounded-3" alt="">
                                        <!-- Full screen button -->
                                        <div class="hover-element w-100 h-100">
                                            <i class="bi bi-fullscreen fs-6 text-white position-absolute top-50 start-50 translate-middle bg-dark rounded-1 p-2 lh-1"></i>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Content -->
                    <div class="col-xxl-6">
                        <h4><span class="fw-light"><?php echo $company . " " . $carName ?></h4>
                        <p class="fw-bold"><i class="bi bi-geo-alt me-2"></i><?php echo $frloca . " - " . $toloca ?> </p>

                        <p class="mb-1"><?php echo $wtime ?></p>
                        <p class="mb-4"><?php echo $cancelation ?></p>

                        <!-- Feature -->
                        <div class="row g-4">
                            <div class="col-sm-6 col-md-4">
                                <div class="d-flex align-items-center">
                                    <div class="icon-lg bg-primary bg-opacity-10 text-primary rounded-2"><i class="bi bi-cast"></i></div>
                                    <div class="ms-2">
                                        <small>Cab Type</small>
                                        <h6 class="mb-0 mt-1"><?php echo $ctype ?></h6>
                                    </div>
                                </div>
                            </div>

                            <div class="col-sm-6 col-md-4">
                                <div class="d-flex align-items-center">
                                    <div class="icon-lg bg-primary bg-opacity-10 text-primary rounded-2"><i class="fa-solid fa-car-side"></i></div>
                                    <div class="ms-2">
                                        <small>Car Model</small>
                                        <h6 class="mb-0 mt-1"><?php echo $cmodel ?></h6>
                                    </div>
                                </div>
                            </div>

                            <div class="col-sm-6 col-md-4">
                                <div class="d-flex align-items-center">
                                    <div class="icon-lg bg-primary bg-opacity-10 text-primary rounded-2"><i class="fa-solid fa-chair"></i></div>
                                    <div class="ms-2">
                                        <small>Seats</small>
                                        <h6 class="mb-0 mt-1"><?php echo $seats ?></h6>
                                    </div>
                                </div>
                            </div>

                            <div class="col-sm-6 col-md-4">
                                <div class="d-flex align-items-center">
                                    <div class="icon-lg bg-primary bg-opacity-10 text-primary rounded-2"><i class="fa-solid fa-gas-pump"></i></div>
                                    <div class="ms-2">
                                        <small>Fuel</small>
                                        <h6 class="mb-0 mt-1"><?php echo $fuel ?></h6>
                                    </div>
                                </div>
                            </div>

                            <div class="col-sm-6 col-md-4">
                                <div class="d-flex align-items-center">
                                    <div class="icon-lg bg-primary bg-opacity-10 text-primary rounded-2"><i class="fa-solid fa-suitcase"></i></div>
                                    <div class="ms-2">
                                        <small>Car Space</small>
                                        <h6 class="mb-0 mt-1"><?php echo $css ?></h6>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6 col-md-4">
                                <div class="d-flex align-items-center">
                                    <div class="icon-lg bg-primary bg-opacity-10 text-primary rounded-2"><i class="fa-solid fa-car"></i></div>
                                    <div class="ms-2">
                                        <small>Car Number</small>
                                        <h6 class="mb-0 mt-1"><?php echo $vnum ?></h6>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Booking info -->
                        <div class="bg-light border border-secondary border-opacity-25 p-3 rounded d-inline-block mt-4">
                            <h6 class="small">Current Reservation:</h6>
                            <!-- Avatar -->
                            <div class="d-sm-flex align-items-center">
                                <!-- Avatar -->
                                <!-- <div class="avatar avatar-xs flex-shrink-0">
                                    <img class="avatar-img rounded-circle" src="../assets/images/user/<?php echo $image ?>" alt="avatar">
                                </div> -->
                                <div class="avatar avatar-xs flex-shrink-0">
                                    <?php if ($image) : ?>
                                        <img class="avatar-img rounded-circle" src="../assets/images/user/<?php echo $image; ?>" alt="avatar">
                                    <?php else : ?>
                                        <img class="avatar-img rounded-circle" src="../assets/images/user/Profile.png" alt="default avatar">
                                    <?php endif; ?>
                                </div>

                                <!-- Info -->
                                <h6 class="mb-0 ms-2"><?php echo $billingName ?></h6>
                            </div>
                            <!-- Info -->
                            <div class="hstack gap-4 gap-md-5 flex-wrap mt-2">
                                <div>
                                    <small>Pickup Date:</small>
                                    <h6 class="fw-normal mb-0"><?php echo $formattedDate ?></h6>
                                </div>
                                <div>
                                    <small>pickup Time:</small>
                                    <h6 class="fw-normal mb-0"><?php echo $pitime ?></h6>
                                </div>
                                <div>
                                    <small>Total Amount:</small>
                                    <h6 class="text-success mb-0">₹ <?php echo $price ?></h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Booking detail END -->

                <!-- Booking table START -->
                
                <!-- Booking table END -->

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
    <script src="../assets/vendor/glightbox/js/glightbox.js"></script>

    <!-- ThemeFunctions -->
    <script src="../assets/js/functions.js"></script>
    <!-- =================================Search Filter Start================================ -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('searchInput');
            const cabItems = document.querySelectorAll('.billingnames');

            console.log('cabItems:', cabItems);

            searchInput.addEventListener('input', function() {
                console.log('input event fired');
                const searchText = this.value.toLowerCase();

                cabItems.forEach(function(item) {
                    const company = item.textContent.toLowerCase();
                    const shouldShow = company.includes(searchText);
                    const row = item.closest('.row');
                    if (row) {
                        row.style.display = shouldShow ? 'flex' : 'none';
                    }
                });
            });
        });
    </script>
    <!-- =================================Search Filter End================================ -->
</body>


</html>