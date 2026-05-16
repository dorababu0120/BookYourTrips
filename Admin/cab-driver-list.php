<?php
session_start();
include('../db.php');

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin-sign-in");
    exit();
}

if (isset($_SESSION['admin_id'])) {
    $admin_id = $_SESSION['admin_id'];

    $sql = "SELECT * FROM adminlogin WHERE id = '$admin_id'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $uname = $row['username'];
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

                <!-- Title -->
                <div class="row">
                    <div class="col-12 mb-4 mb-sm-5">
                        <div class="d-sm-flex justify-content-between align-items-center">
                            <h1 class="h3 mb-3 mb-sm-0">Agent List</h1>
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
                            <div class="row row-cols-7 g-4 text-center">
                                <div class="col">
                                    <h6 class="mb-0">ID</h6>
                                </div>
                                <div class="col">
                                    <h6 class="mb-0">Full Name</h6>
                                </div>
                                <div class="col">
                                    <h6 class="mb-0">Email</h6>
                                </div>
                                <div class="col">
                                    <h6 class="mb-0">Contact</h6>
                                </div>
                                <div class="col">
                                    <h6 class="mb-0">Date Of Birth</h6>
                                </div>
                                <!-- <div class="col">
                                    <h6 class="mb-0">Gender</h6>
                                </div> -->
                                <div class="col">
                                    <h6 class="mb-0">Listing Cabs</h6>
                                </div>
                                <div class="col">
                                    <h6 class="mb-0">Action</h6>
                                </div>
                            </div>
                        </div>
                        <!-- ==================================Fetching PHP Start  ========================================= -->
                        <?php
                        include('../db.php');
                        // $sql = "SELECT * FROM driver";
                        $sql = 'SELECT driver.id, driver.FirstName, driver.LastName, driver.Email, driver.Mobile, driver.Birthday, driver.Gender, driver.AgentStatus, COUNT(cabs.driver_id) AS cab_count
FROM driver
JOIN cabs ON driver.id = cabs.driver_id
GROUP BY driver.id, driver.FirstName, driver.LastName, driver.Email, driver.Mobile, driver.Birthday, driver.Gender, driver.AgentStatus';



                        $result = $conn->query($sql);

                        if ($result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                $agentId = $row['id'];
                                $AgentStatus = $row['AgentStatus'];

                                if (isset($_POST['toggle_status' . $agentId])) {
                                    $newStatus = ($AgentStatus == 'Active') ? 'Inactive' : 'Active';
                                    $updateQuery = "UPDATE driver SET AgentStatus = '$newStatus' WHERE id = $agentId";
                                    $updateResult = $conn->query($updateQuery);

                                    if ($updateResult) {
                                        $AgentStatus = $newStatus;
                                    } else {
                                        echo "Failed to update status.";
                                    }
                                }

                                if (isset($_POST['delete_agent'])) {
                                    $agentId = $_POST['delete_agent'];

                                    $deleteCabsQuery = "DELETE FROM cabs WHERE driver_id = $agentId";
                                    $deleteCabsResult = $conn->query($deleteCabsQuery);

                                    if (!$deleteCabsResult) {
                                        echo "Failed to delete associated cabs.";
                                        exit;
                                    }

                                    $deleteDriverQuery = "DELETE FROM driver WHERE id = $agentId";
                                    $deleteDriverResult = $conn->query($deleteDriverQuery);

                                    if ($deleteDriverResult) {
                                        header("Location: index");
                                        exit;
                                    } else {
                                        echo "Failed to delete driver.";
                                    }
                                }
                                echo '
        <!-- Table data -->
        <div class="row row-cols-xl-7 align-items-lg-center border-bottom g-4 px-2 py-4 text-center">
            <!-- Data item -->
            <div class="col">
                <small class="d-block d-lg-none">ID:</small>
                <div class="d-flex align-items-center justify-content-center">                    
                    <div class="ms-2">
                        <h6 class="mb-0 fw-light ">' . $row['id'] . '</h6>
                    </div>
                </div>
            </div>
 <div class="col">
                <small class="d-block d-lg-none">Full Name:</small>
                <h6 class="mb-0 fw-normal agentnames">' . $row['FirstName'] . ' ' . $row['LastName'] . '</h6>
            </div>
            
            <div class="col">
                <small class="d-block d-lg-none">Email:</small>
                <h6 class="mb-0 fw-normal">' . $row['Email'] . '</h6>
            </div>

           
            <div class="col">
                <small class="d-block d-lg-none">Contact:</small>
                <h6 class="mb-0 fw-normal">' . $row['Mobile'] . '</h6>
            </div>

           
            <div class="col">
                <small class="d-block d-lg-none">Date Of Birth:</small>
                <h6 class="mb-0 fw-normal">' . $row['Birthday'] . '</h6>
            </div>

            
            
            
            <div class="col">
    <small class="d-block d-lg-none">Listing Cabs:</small>        
    <a href="listed_cabs?listingid=' . $row['id'] . '" class="mb-0">
    <div style="display:flex;justify-content:center;aling-items:center;">
        <span style="padding-right:10px;"><i class="fas fa-car"></i> </span> 
         <h6 class="mb-0 fw-normal" style="padding-top:3px">' . $row['cab_count'] . '</h6>    
        </div> 
    </a>
    
</div>


            
            <div class="col" style="display:flex;">
            <a href="Cab-driver-details?DriverId=' . $row['id'] . '" class="btn btn-sm btn-light mb-0"><i class="fa-solid fa-eye"></i></a>
            <div class="col" >
                <form method="POST" style="display:flex;">
                    <button type="submit" name="toggle_status' . $agentId . '" class="btn btn-sm btn-' . ($AgentStatus == 'Active' ? 'success' : 'danger') . ' mb-0" style="margin-left:5px">' . $AgentStatus . '</button>
                    <button type="submit" name="delete_agent" value="' . $agentId . '" class="btn btn-sm btn-danger mb-0" style="margin-left:5px"><i class="fa-solid fa-trash"></i></button>

                </form>
            </div>
            </div>
        </div>';
                            }
                        } else {
                            echo "No data found";
                        }

                        $conn->close();
                        ?>

                        <!-- ==================================Fetching PHP End  ========================================= -->

                    </div>
                    <!-- Card body END -->

                    <!-- Card footer START -->
                    <div class="card-footer pt-0">
                        <!-- Pagination and content -->
                        <div class="d-sm-flex justify-content-sm-between align-items-sm-center">
                            <!-- Content -->
                            <p class="mb-sm-0 text-center text-sm-start">Showing 1 to 8 of 20 entries</p>
                            <!-- Pagination -->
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
                    </div>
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
    <!-- =================================Search Filter Start================================ -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('searchInput');
            const cabItems = document.querySelectorAll('.agentnames');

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