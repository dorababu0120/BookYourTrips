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

                <!-- Title -->
                <div class="row">
                    <div class="col-12 mb-4 mb-sm-5">
                        <div class="d-sm-flex justify-content-between align-items-center">
                            <h1 class="h3 mb-3 mb-sm-0">Listed List</h1>
                            <!-- <div class="d-grid"><a href="#" class="btn btn-primary mb-0"><i class="bi bi-filetype-pdf me-2"></i>Generate Report</a> </div> -->
                        </div>
                    </div>
                </div>

                <!-- Filters START -->
                <div class="row g-4 align-items-center">
                    <!-- Tabs -->
                    <!-- <div class="col-lg-6">
                        <ul class="nav nav-pills-shadow nav-responsive">
                            <li class="nav-item">
                                <a class="nav-link mb-0 active" data-bs-toggle="tab" href="#tab-1">All Guests</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link mb-0" data-bs-toggle="tab" href="#tab-2">Booked</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link mb-0" data-bs-toggle="tab" href="#tab-3">Canceled</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link mb-0" data-bs-toggle="tab" href="#tab-4">Pending</a>
                            </li>
                        </ul>
                    </div> -->

                    <!-- Search -->
                    <!-- <div class="col-md-12 col-lg-3">
                        <form class="rounded position-relative">
                            <input class="form-control bg-transparent" type="search" placeholder="Search" aria-label="Search" id="searchInput">
                            <button class="bg-transparent p-2 position-absolute top-50 end-0 translate-middle-y border-0 text-primary-hover text-reset" type="submit">
                                <i class="fas fa-search fs-6"></i>
                            </button>
                        </form>
                    </div> -->

                    <!-- Select -->
                    <!-- <div class="col-md-6 col-lg-3">
                        <form>
                            <select class="form-select js-choice" aria-label=".form-select-sm">
                                <option value="">Sort by hotels</option>
                                <option>Pride moon Village Resort & Spa</option>
                                <option>Courtyard by Marriott New York</option>
                                <option>Park Plaza Lodge Hotel</option>
                                <option>Royal Beach Resort</option>
                            </select>
                        </form>
                    </div> -->
                </div>
                <!-- Filters END -->

                <!-- Guest list START -->
                <div class="card shadow mt-5">
                    <!-- Card body START -->
                    <div class="card-body">
                        <!-- Table head -->
                        <div class="bg-light rounded p-3 d-none d-lg-block">
                            <div class="row row-cols-7 g-4">
                                <div class="col">
                                    <h6 class="mb-0">S.No</h6>
                                </div>
                                <div class="col">
                                    <h6 class="mb-0">Cab Company</h6>
                                </div>
                                <div class="col">
                                    <h6 class="mb-0">Cab Model</h6>
                                </div>
                                <div class="col">
                                    <h6 class="mb-0">Cab Type</h6>
                                </div>
                                <div class="col">
                                    <h6 class="mb-0">Fuel</h6>
                                </div>
                                <div class="col">
                                    <h6 class="mb-0">Action</h6>
                                </div>
                                <div class="col">
                                    <h6 class="mb-0">Status</h6>
                                </div>
                            </div>
                        </div>
                        <!-- ==================================Fetching PHP Start  ========================================= -->
                        <?php
                        include('../db.php');

                        $recordsPerPage = 10; // Set the number of records per page
                        $page = isset($_GET['page']) && is_numeric($_GET['page']) ? $_GET['page'] : 1;
                        $offset = ($page - 1) * $recordsPerPage;

                        if (isset($_GET['listingid'])) {
                            $listingId = $_GET['listingid'];

                            $totalRecordsQuery = "SELECT COUNT(*) AS totalRecords FROM cabs WHERE driver_id = '$listingId'";
                            $totalRecordsResult = $conn->query($totalRecordsQuery);
                            $totalRecordsRow = $totalRecordsResult->fetch_assoc();
                            $totalRecords = $totalRecordsRow['totalRecords'];
                            $totalPages = ceil($totalRecords / $recordsPerPage);

                            $sql = "SELECT * FROM cabs WHERE driver_id = '$listingId' LIMIT $offset, $recordsPerPage";
                            $result = $conn->query($sql);

                            if ($result->num_rows > 0) {
                                while ($row = $result->fetch_assoc()) {
                                    $cabId = $row['cabid'];
                                    $cabStatus = $row['CabStatus'];

                                    if (isset($_POST['toggle_status' . $cabId])) {
                                        $newStatus = ($cabStatus == 'Active') ? 'Inactive' : 'Active';
                                        $updateQuery = "UPDATE cabs SET CabStatus = '$newStatus' WHERE cabid = $cabId";
                                        $updateResult = $conn->query($updateQuery);

                                        if ($updateResult) {
                                            $cabStatus = $newStatus;
                                        } else {
                                            echo "Failed to update status.";
                                        }
                                    }

                                    echo '
            <!-- Table data -->
            <div class="row row-cols-xl-7 align-items-lg-center border-bottom g-4 px-2 py-4" id="alingments">
                <!-- Data item -->
                <div class="col">
                    <h6 class="mb-0 fw-normal">' . $row['cabid'] . ' </h6>
                </div>
                <div class="col">
                    <small class="d-block d-lg-none">Company:</small>
                    <h6 class="mb-0 fw-normal cabcompany">' . $row['company'] . ' ' . $row['carName'] . '</h6>
                </div>
                <div class="col">
                    <small class="d-block d-lg-none">Type:</small>
                    <h6 class="mb-0 fw-normal">' . $row['carType'] . '</h6>
                </div>
                <div class="col">
                    <small class="d-block d-lg-none">Fuel:</small>
                    <h6 class="mb-0 fw-normal">' . $row['fuel'] . '</h6>
                </div>
                <div class="col">
                    <small class="d-block d-lg-none">Manufacture Year:</small>
                    <h6 class="mb-0 fw-normal">' . $row['carmanufactureyear'] . '</h6>
                </div>
                <div class="col">
                    <a href="cab-details?RegisterCabid=' . $row['cabid'] . '" class="btn btn-sm btn-light mb-0">View</a>
                </div>
                <div class="col">
                    <form method="POST">
                        <button type="submit" name="toggle_status' . $cabId . '" class="btn btn-sm btn-' . ($cabStatus == 'Active' ? 'success' : 'danger') . ' mb-0">' . $cabStatus . '</button>
                    </form>
                </div>
            </div>';
                                }
                            } else {
                                echo "No data found";
                            }

                            // Pagination links
                            echo '<div class="card-footer pt-0">
            <!-- Pagination and content -->
            <div class="d-sm-flex justify-content-sm-between align-items-sm-center">
                <!-- Content -->
                <p class="mb-sm-0 text-center text-sm-start">Showing ' . ($offset + 1) . ' to ' . min(($offset + $result->num_rows), $totalRecords) . ' of ' . $totalRecords . ' entries</p>
                <!-- Pagination -->
                <nav class="mb-sm-0 d-flex justify-content-center" aria-label="navigation">
                    <ul class="pagination pagination-sm pagination-primary-soft mb-0">';

                            if ($page > 1) {
                                echo '<li class="page-item">
                <a class="page-link" href="?listingid=' . $listingId . '&page=' . ($page - 1) . '" tabindex="-1">Prev</a>
              </li>';
                            } else {
                                echo '<li class="page-item disabled">
                <a class="page-link" href="#" tabindex="-1">Prev</a>
              </li>';
                            }

                            for ($i = 1; $i <= $totalPages; $i++) {
                                if ($i == $page) {
                                    echo '<li class="page-item active"><a class="page-link" href="#">' . $i . '</a></li>';
                                } else {
                                    echo '<li class="page-item"><a class="page-link" href="?listingid=' . $listingId . '&page=' . $i . '">' . $i . '</a></li>';
                                }
                            }

                            if ($page < $totalPages) {
                                echo '<li class="page-item">
                <a class="page-link" href="?listingid=' . $listingId . '&page=' . ($page + 1) . '">Next</a>
              </li>';
                            } else {
                                echo '<li class="page-item disabled">
                <a class="page-link" href="#">Next</a>
              </li>';
                            }

                            echo '        </ul>
                </nav>
            </div>
        </div>';

                            $conn->close();
                        }
                        ?>


                        <!-- ==================================Fetching PHP End  ========================================= -->
                        <!-- Table data -->
                        <!-- <div class="row row-cols-xl-7 align-items-lg-center border-bottom g-4 px-2 py-4">
                            
                            <div class="col">
                                <small class="d-block d-lg-none">Booked by:</small>
                                <div class="d-flex align-items-center">
                                    
                                    <div class="avatar avatar-xs flex-shrink-0">
                                        <img class="avatar-img rounded-circle" src="../assets/images/avatar/01.jpg" alt="avatar">
                                    </div>
                                    
                                    <div class="ms-2">
                                        <h6 class="mb-0 fw-light">Carolyn Ortiz</h6>
                                    </div>
                                </div>
                            </div>

                            <div class="col">
                                <small class="d-block d-lg-none">Booking date:</small>
                                <h6 class="mb-0 fw-normal">01 Dec 2022</h6>
                            </div>

                            
                            <div class="col">
                                <small class="d-block d-lg-none">Check-in:</small>
                                <h6 class="mb-0 fw-normal">16 Dec 2022</h6>
                            </div>

                           
                            <div class="col">
                                <small class="d-block d-lg-none">Check-out:</small>
                                <h6 class="mb-0 fw-normal">18 Dec 2022</h6>
                            </div>

                            
                            <div class="col">
                                <small class="d-block d-lg-none">Room no:</small>
                                <h6 class="mb-0 fw-normal">G103</h6>
                            </div>

                            
                            <div class="col">
                                <small class="d-block d-lg-none">Payment:</small>
                                <div class="badge bg-success bg-opacity-10 text-success">Booked</div>
                            </div>

                            
                            <div class="col"><a href="admin-guest-detail" class="btn btn-sm btn-light mb-0">View</a></div>
                        </div>

                      
                        <div class="row row-cols-xl-7 align-items-lg-center border-bottom g-4 px-2 py-4">
                            
                            <div class="col">
                                <small class="d-block d-lg-none">Booked by:</small>
                                <div class="d-flex align-items-center">
                                   
                                    <div class="avatar avatar-xs flex-shrink-0">
                                        <img class="avatar-img rounded-circle" src="../assets/images/avatar/03.jpg" alt="avatar">
                                    </div>
                                    
                                    <div class="ms-2">
                                        <h6 class="mb-0 fw-light">Billy Vasquez</h6>
                                    </div>
                                </div>
                            </div>

                           
                            <div class="col">
                                <small class="d-block d-lg-none">Booking date:</small>
                                <h6 class="mb-0 fw-normal">29 Nov 2022</h6>
                            </div>

                            
                            <div class="col">
                                <small class="d-block d-lg-none">Check-in:</small>
                                <h6 class="mb-0 fw-normal">10 Dec 2022</h6>
                            </div>

                            
                            <div class="col">
                                <small class="d-block d-lg-none">Check-out:</small>
                                <h6 class="mb-0 fw-normal">14 Dec 2022</h6>
                            </div>

                            
                            <div class="col">
                                <small class="d-block d-lg-none">Room no:</small>
                                <h6 class="mb-0 fw-normal">G105</h6>
                            </div>

                            
                            <div class="col">
                                <small class="d-block d-lg-none">Payment:</small>
                                <div class="badge bg-orange bg-opacity-10 text-orange">Pending</div>
                            </div>

                            
                            <div class="col"><a href="admin-guest-detail" class="btn btn-sm btn-light mb-0">View</a></div>
                        </div>

                        
                        <div class="row row-cols-xl-7 align-items-lg-center border-bottom g-4 px-2 py-4">
                           
                            <div class="col">
                                <small class="d-block d-lg-none">Booked by:</small>
                                <div class="d-flex align-items-center">
                                    
                                    <div class="avatar avatar-xs flex-shrink-0">
                                        <img class="avatar-img rounded-circle" src="../assets/images/avatar/04.jpg" alt="avatar">
                                    </div>

                                    <div class="ms-2">
                                        <h6 class="mb-0 fw-light">Samuel Bishop</h6>
                                    </div>
                                </div>
                            </div>

                           
                            <div class="col">
                                <small class="d-block d-lg-none">Booking date:</small>
                                <h6 class="mb-0 fw-normal">14 Nov 2022</h6>
                            </div>

                            
                            <div class="col">
                                <small class="d-block d-lg-none">Check-in:</small>
                                <h6 class="mb-0 fw-normal">07 Dec 2022</h6>
                            </div>

                            
                            <div class="col">
                                <small class="d-block d-lg-none">Check-out:</small>
                                <h6 class="mb-0 fw-normal">09 Dec 2022</h6>
                            </div>

                            
                            <div class="col">
                                <small class="d-block d-lg-none">Room no:</small>
                                <h6 class="mb-0 fw-normal">G102</h6>
                            </div>

                          
                            <div class="col">
                                <small class="d-block d-lg-none">Payment:</small>
                                <div class="badge bg-orange bg-opacity-10 text-orange">Pending</div>
                            </div>

                           
                            <div class="col"><a href="admin-guest-detail" class="btn btn-sm btn-light mb-0">View</a></div>
                        </div>

                        
                        <div class="row row-cols-xl-7 align-items-lg-center border-bottom g-4 px-2 py-4">
                           
                            <div class="col">
                                <small class="d-block d-lg-none">Booked by:</small>
                                <div class="d-flex align-items-center">
                                    
                                    <div class="avatar avatar-xs flex-shrink-0">
                                        <img class="avatar-img rounded-circle" src="../assets/images/avatar/05.jpg" alt="avatar">
                                    </div>
                                    
                                    <div class="ms-2">
                                        <h6 class="mb-0 fw-light">Amanda Reed</h6>
                                    </div>
                                </div>
                            </div>

                            
                            <div class="col">
                                <small class="d-block d-lg-none">Booking date:</small>
                                <h6 class="mb-0 fw-normal">10 Nov 2022</h6>
                            </div>

                            
                            <div class="col">
                                <small class="d-block d-lg-none">Check-in:</small>
                                <h6 class="mb-0 fw-normal">02 Dec 2022</h6>
                            </div>

                           
                            <div class="col">
                                <small class="d-block d-lg-none">Check-out:</small>
                                <h6 class="mb-0 fw-normal">05 Dec 2022</h6>
                            </div>

                           
                            <div class="col">
                                <small class="d-block d-lg-none">Room no:</small>
                                <h6 class="mb-0 fw-normal">G102</h6>
                            </div>

                           
                            <div class="col">
                                <small class="d-block d-lg-none">Payment:</small>
                                <div class="badge bg-success bg-opacity-10 text-success">Booked</div>
                            </div>

                           
                            <div class="col"><a href="admin-guest-detail" class="btn btn-sm btn-light mb-0">View</a></div>
                        </div>

                        
                        <div class="row row-cols-xl-7 align-items-lg-center border-bottom g-4 px-2 py-4">
                           
                            <div class="col">
                                <small class="d-block d-lg-none">Booked by:</small>
                                <div class="d-flex align-items-center">
                                   
                                    <div class="avatar avatar-xs flex-shrink-0">
                                        <img class="avatar-img rounded-circle" src="../assets/images/avatar/06.jpg" alt="avatar">
                                    </div>
                                    
                                    <div class="ms-2">
                                        <h6 class="mb-0 fw-light">Jacqueline Miller</h6>
                                    </div>
                                </div>
                            </div>

                           
                            <div class="col">
                                <small class="d-block d-lg-none">Booking date:</small>
                                <h6 class="mb-0 fw-normal">05 Nov 2022</h6>
                            </div>

                            
                            <div class="col">
                                <small class="d-block d-lg-none">Check-in:</small>
                                <h6 class="mb-0 fw-normal">27 Nov 2022</h6>
                            </div>

                           
                            <div class="col">
                                <small class="d-block d-lg-none">Check-out:</small>
                                <h6 class="mb-0 fw-normal">01 Dec 2022</h6>
                            </div>

                           
                            <div class="col">
                                <small class="d-block d-lg-none">Room no:</small>
                                <h6 class="mb-0 fw-normal">G105</h6>
                            </div>

                           
                            <div class="col">
                                <small class="d-block d-lg-none">Payment:</small>
                                <div class="badge bg-success bg-opacity-10 text-success">Booked</div>
                            </div>

                           
                            <div class="col"><a href="admin-guest-detail" class="btn btn-sm btn-light mb-0">View</a></div>
                        </div>-->
                    </div>
                    <!-- Card body END -->

                    <!-- Card footer START -->
                    <!-- <div class="card-footer pt-0">                       
                        <div class="d-sm-flex justify-content-sm-between align-items-sm-center">
                           
                            <p class="mb-sm-0 text-center text-sm-start">Showing 1 to 8 of 20 entries</p>
                            
                            <nav class="mb-sm-0 d-flex justify-content-center" aria-label="navigation">
                                <ul class="pagination pagination-sm pagination-primary-soft mb-0">
                                    <li class="page-item disabled">
                                        <a class="page-link" href="#" tabindex="-1">Prev</a>
                                    </li>
                                    <li class="page-item"><a class="page-link" href="#">1</a></li>
                                    <li class="page-item active"><a class="page-link" href="#">2</a></li>
                                    <li class="page-item disabled"><a class="page-link" href="#">..</a></li>
                                    <li class="page-item"><a class="page-link" href="#">15</a></li>
                                    <li class="page-item">
                                        <a class="page-link" href="#">Next</a>
                                    </li>
                                </ul>
                            </nav>
                        </div>
                    </div> -->
                    <!-- Card footer END -->
                </div>
                <!-- Guest list END -->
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
    <!-- =================================Search Script Start================================ -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('searchInput');
            const cabItems = document.querySelectorAll('.cabcompany');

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
    <!-- =================================Search Script Start================================ -->
</body>

</html>