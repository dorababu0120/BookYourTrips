<?php
session_start();
include('../db.php');

// Handle AJAX status update
if (isset($_POST['ajax_status_update'])) {
    if (isset($_POST['userid']) && isset($_POST['current_status'])) {
        $userid = intval($_POST['userid']);
        $currentStatus = $_POST['current_status'];
        $newStatus = ($currentStatus == 'Active') ? 'Inactive' : 'Active';

        $updateQuery = "UPDATE register SET UserStatus = '$newStatus' WHERE userid = $userid";
        if ($conn->query($updateQuery)) {
            echo json_encode(['success' => true, 'newStatus' => $newStatus]);
        } else {
            echo json_encode(['success' => false, 'error' => $conn->error]);
        }
    } else {
        echo json_encode(['success' => false, 'error' => 'Invalid parameters']);
    }
    $conn->close();
    exit();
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
                    <div class="col-12 mb-5">
                        <div class="d-sm-flex justify-content-between align-items-center">
                            <h1 class="h3 mb-2 mb-sm-0">User List</h1>
                            <!-- <div class="d-grid"><a href="admin-add-listing" class="btn btn-primary-soft mb-0"><i class="bi bi-plus-lg fa-fw"></i> Add New Room</a></div> -->
                        </div>
                    </div>
                </div>


                <!-- Tabs and search START -->
                <div class="row g-4 justify-content-end align-items-center">

                    <div class="col-lg-6 col-xxl-5">
                        <div class="d-sm-flex gap-4 justify-content-end justify-content-lg-end">
                            <!-- Search -->
                            <div class="col-md-8">
                                <form class="rounded position-relative">
                                    <input class="form-control bg-transparent" type="search" placeholder="Search" aria-label="Search" id="searchInput">
                                    <button class="bg-transparent p-2 position-absolute top-50 end-0 translate-middle-y border-0 text-primary-hover text-reset" id="searchButton" type="submit">
                                        <i class="fas fa-search fs-6"></i>
                                    </button>
                                </form>
                            </div>
                            <!-- Tabs -->
                            <div class="d-flex justify-content-end mt-2 mt-sm-0">
                                <ul class="nav nav-pills nav-pills-dark" id="room-pills-tab" role="tablist">
                                    <!-- Tab item -->
                                    <li class="nav-item">
                                        <button class="nav-link rounded-start rounded-0 active" id="grid-tab" data-bs-toggle="tab" data-bs-target="#grid-tab-pane" type="button" role="tab" aria-controls="grid-tab-pane" aria-selected="true"><i class="bi fa-fw bi-grid-fill"></i></button>
                                    </li>
                                    <!-- Tab item -->
                                    <li class="nav-item">
                                        <button class="nav-link rounded-end rounded-0" id="list-tab" data-bs-toggle="tab" data-bs-target="#list-tab-pane" type="button" role="tab" aria-controls="list-tab-pane" aria-selected="false"><i class="bi fa-fw bi-list-ul"></i></button>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Tabs and search END -->

                <!-- Tab content START -->
                <div class="tab-content mt-5" id="myTabContent">
                    <!-- Content item START -->
                    <div class="tab-pane fade show active" id="grid-tab-pane">
                        <!-- agent list START -->
                        <div class="row g-4">
                            <?php
                            include('../db.php');

                            // Define the number of records per page
                            $recordsPerPage = 10;

                            // Retrieve the current page number from the URL or set it to 1 if not present
                            $page = isset($_GET['page']) && is_numeric($_GET['page']) ? $_GET['page'] : 1;

                            // Calculate the offset for the SQL query
                            $offset = ($page - 1) * $recordsPerPage;

                            // Fetch records from the database for the current page
                            $sql = "SELECT * FROM register ORDER BY created_at DESC LIMIT $offset, $recordsPerPage";
                            $result = $conn->query($sql);

                            if ($result->num_rows > 0) {
                                while ($row = $result->fetch_assoc()) {
                                    $user_Id = $row['userid'];
                                    $UserStatus = $row['UserStatus']; // Assuming you have this column in your table

                                    //                                    if (isset($_POST['toggle_status']) && $_POST['toggle_status'] == $user_Id) {
                                    //                                        $newStatus = ($UserStatus == 'Active') ? 'Inactive' : 'Active';
                                    //                                        $updateQuery = "UPDATE register SET UserStatus = '$newStatus' WHERE id = $user_Id";
                                    //                                        $updateResult = $conn->query($updateQuery);
                                    //
                                    //                                        if ($updateResult) {
                                    //                                            $UserStatus = $newStatus;
                                    //                                        } else {
                                    //                                            echo "Failed to update status: " . $conn->error;
                                    //                                        }
                                    //                                    }


                                    echo '<!-- Card item -->
        <div class="col-md-6 col-lg-4 col-xxl-3">
            <div class="card border h-100">
                <!-- Card body -->
                <div class="card-body text-center pb-0">
                    <!-- Avatar Image -->
                    <div class="avatar avatar-xl flex-shrink-0 mb-3">';
                                    if (!empty($row['image']) && file_exists('../assets/images/user/' . $row['image'])) {
                                        echo '<img class="avatar-img rounded-circle" src="../assets/images/user/' . $row['image'] . '" alt="avatar">';
                                    } else {
                                        echo '<img class="avatar-img rounded-circle" src="../assets/images/user/profile.png" alt="avatar">';
                                    }
                                    echo '</div>
                    <!-- Title -->
                    <h5 class="mb-1 agentnames usernames">' . $row['firstname'] . ' ' . $row['lastname'] . '</h5>
                    <small><i class="bi bi-envelope me-1"></i>' . $row['email'] . '</small>
                    <!-- Info and rating -->
                    <div class="d-flex justify-content-between mt-3">
                        <h6 class="mb-0 small"><span class="fw-light"><i class="bi bi-telephone me-1"></i></span> ' . $row['mobile'] . '</h6>
                        <h6 class="mb-0 small"><i class="fa-solid fa-user text-primary ms-1"></i> ' . $row['gender'] . '</h6>
                    </div>
                </div>
                <!-- card footer -->
                <div class="card-footer d-flex gap-3 align-items-center">
                    <a href="register-details?UserId=' . $row['userid'] . '" class="btn btn-sm btn-primary-soft mb-0 w-100">View detail</a>  
                       
                    <button type="button" class="btn btn-sm toggle-status-btn ' . ($UserStatus == 'Active' ? 'btn-success' : 'btn-danger') . ' w-100" data-userid="' . $user_Id . '" data-status="' . $UserStatus . '">' . $UserStatus . '</button>
                </div>				
            </div>
        </div>';
                                }
                            } else {
                                echo "No data found";
                            }

                            // Count total number of records
                            $totalRecordsSql = "SELECT COUNT(*) AS totalRecords FROM register";
                            $totalRecordsResult = $conn->query($totalRecordsSql);
                            $totalRecordsRow = $totalRecordsResult->fetch_assoc();
                            $totalRecords = $totalRecordsRow['totalRecords'];

                            // Calculate total number of pages
                            $totalPages = ceil($totalRecords / $recordsPerPage);

                            $conn->close();
                            ?>
                        </div>
                        <!-- agent list END -->

                        <!-- Pagination START -->
                        <div class="d-sm-flex justify-content-sm-between align-items-sm-center mt-4">
                            <!-- Content -->
                            <p class="mb-sm-0 text-center text-sm-start">
                                Showing <?php echo min(($recordsPerPage * ($page - 1)) + 1, $totalRecords); ?> to
                                <?php echo min($recordsPerPage * $page, $totalRecords); ?> of <?php echo $totalRecords; ?> entries
                            </p>
                            <!-- Pagination -->
                            <nav class="mb-sm-0 d-flex justify-content-center" aria-label="navigation">
                                <ul class="pagination pagination-sm pagination-primary-soft mb-0">
                                    <li class="page-item <?php echo ($page == 1) ? 'disabled' : ''; ?>">
                                        <a class="page-link" href="?page=<?php echo $page - 1; ?>#grid-tab-pane" tabindex="-1">Prev</a>
                                    </li>
                                    <?php for ($i = 1; $i <= $totalPages; $i++) : ?>
                                        <li class="page-item <?php echo ($page == $i) ? 'active' : ''; ?>">
                                            <a class="page-link" href="?page=<?php echo $i; ?>#grid-tab-pane"><?php echo $i; ?></a>
                                        </li>
                                    <?php endfor; ?>
                                    <li class="page-item <?php echo ($page == $totalPages) ? 'disabled' : ''; ?>">
                                        <a class="page-link" href="?page=<?php echo $page + 1; ?>#grid-tab-pane">Next</a>
                                    </li>
                                </ul>
                            </nav>
                        </div>
                        <!-- Pagination END -->
                    </div>
                    <!-- Content item END -->

                    <!-- Content item START -->
                    <div class="tab-pane fade" id="list-tab-pane">
                        <div class="card shadow">

                            <!-- Card body START -->
                            <div class="card-body">
                                <!-- Table head -->
                                <div class="bg-light rounded p-3 d-none d-lg-block" >
                                    <div class="row row-cols-7 g-4 ">
                                        <div class="col">
                                            <h6 class="mb-0">User</h6>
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
                                        <div class="col">
                                            <h6 class="mb-0">Gender</h6>
                                        </div>
                                        <div class="col">
                                            <h6 class="mb-0">Bookings</h6>
                                        </div>
                                        <div class="col">
                                            <h6 class="mb-0">Action</h6>
                                        </div>
                                    </div>
                                </div>
                                <!-- ==================================Fetching PHP Start  ========================================= -->
                                <?php
                                include('../db.php');

                                // Fetch all results from the database without limit
                                $sql = "SELECT * FROM register ORDER BY created_at DESC";
                                $result = $conn->query($sql);

                                if ($result->num_rows > 0) {
                                    while ($row = $result->fetch_assoc()) {

                                        $user_Id = $row['userid'];
                                        $UserStatus = $row['UserStatus']; // Assuming you have this column in your table

                                        // Get total bookings for this user
                                        $bookingSql = "SELECT COUNT(*) AS totalBookings FROM billing_details WHERE user_register_id = '$user_Id'";
                                        $bookingResult = $conn->query($bookingSql);
                                        $totalBookings = 0;
                                        if ($bookingResult && $bookingResult->num_rows > 0) {
                                            $bookingRow = $bookingResult->fetch_assoc();
                                            $totalBookings = (int)$bookingRow['totalBookings'];
                                        }


                                        echo '
            <!-- Table data -->
            <div class="row row-cols-xl-7 align-items-lg-center border-bottom g-4 px-2 py-4 text-center" id="alingment">
                <!-- Data item -->
                <div class="col">
                    <small class="d-block d-lg-none">Booked by:</small>
                    <div class="d-flex align-items-center justify-content:center">
                        <!-- Avatar -->
                        <div class="avatar avatar-xs flex-shrink-0 ">';
                                        if (!empty($row['image'])) {
                                            echo '<img class="avatar-img rounded-circle" src="../assets/images/user/' . $row['image'] . '" alt="avatar">';
                                        } else {
                                            echo '<img class="avatar-img rounded-circle" src="../assets/images/user/Profile.png" alt="default avatar">';
                                        }
                                        echo '</div>
                        <!-- Info -->
                        <div class="ms-2">
                            <h6 class="mb-0 fw-light"></h6>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <small class="d-block d-lg-none">Full Name:</small>
                    <h6 class="mb-0 fw-normal usernames">' . $row['firstname'] . ' ' . $row['lastname'] . '</h6>
                </div>
                <div class="col">
                    <small class="d-block d-lg-none">Email:</small>
                    <h6 class="mb-0 fw-normal">' . $row['email'] . '</h6>
                </div>
                <div class="col">
                    <small class="d-block d-lg-none">Contact:</small>
                    <h6 class="mb-0 fw-normal">' . $row['mobile'] . '</h6>
                </div>
                <div class="col">
                    <small class="d-block d-lg-none">Date Of Birth:</small>
                    <h6 class="mb-0 fw-normal">' . $row['dob'] . '</h6>
                </div>
                <div class="col">
                    <small class="d-block d-lg-none">Gender:</small>
                    <h6 class="mb-0 fw-normal">' . $row['gender'] . '</h6>
                </div>
                <div class="col">
                    <small class="d-block d-lg-none">Bookings:</small>
                    <a href="agent_bookings.php?AgentId='. $row['userid']. '" class="mb-0 fw-normal"><i class="fa-solid fa-taxi"></i> ' . $totalBookings . '</a>
                </div>
                <div class="col" style="display:flex">
                    <a href="register-details?UserId=' . $row['userid'] . '" class="btn btn-sm btn-light mb-0 " style="margin-right:10px">View</a>
                     
                    <button type="button" class="btn btn-sm toggle-status-btn ' . ($UserStatus == 'Active' ? 'btn-success' : 'btn-danger') . ' mb-0" data-userid="' . $user_Id . '" data-status="' . $UserStatus . '">' . $UserStatus . '</button>
                </div>
            </div>';
                                    }
                                } else {
                                    echo "No data found";
                                }

                                $conn->close();
                                ?> <!--==================================Fetching PHP End=========================================-->

                            </div>
                            <!-- Card body END -->

                            <!-- Card footer START -->
                            <div class="d-sm-flex justify-content-sm-between align-items-sm-center mt-4">
                                <!-- Content -->
                                <p class="mb-sm-0 text-center text-sm-start">
                                    Showing all <?php echo $result->num_rows; ?> entries
                                </p>
                            </div>
                            <!-- Card footer END -->
                        </div>
                    </div>
                    <!-- Content item END -->
                </div>
                <!-- Tab content END -->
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

    <!-- ThemeFunctions -->
    <script src="../assets/js/functions.js"></script>
    <!-- =================================Search Filter Start================================ -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('searchInput');
            const searchButton = document.getElementById('searchButton');
            const gridButton = document.getElementById('grid-tab');
            const listButton = document.getElementById('list-tab');
            const cabItems = document.querySelectorAll('.usernames');
            const searchForm = searchInput.closest('form');

            gridButton.addEventListener('click', function() {
                searchInput.value = '';
                searchButton.style.display = 'block';
                cabItems.forEach(function(item) {
                    const card = item.closest('.col-md-6.col-lg-4.col-xxl-3');
                    if (card) {
                        card.style.display = 'block';
                    }
                });
            });

            listButton.addEventListener('click', function() {
                searchInput.value = '';
                searchButton.style.display = 'block';
                cabItems.forEach(function(item) {
                    const row = item.closest('.row');
                    if (row) {
                        row.style.display = 'flex';
                    }
                });
            });

            searchForm.addEventListener('submit', function(e) {
                e.preventDefault();
                const searchText = searchInput.value.toLowerCase();
                
                cabItems.forEach(function(item) {
                    const name = item.textContent.toLowerCase();
                    const card = item.closest('.col-md-6.col-lg-4.col-xxl-3');
                    const row = item.closest('.row');
                    if (gridButton.classList.contains('active')) {
                        if (card) {
                            card.style.display = name.includes(searchText) ? 'block' : 'none';
                        }
                    } else if (listButton.classList.contains('active')) {
                        if (row) {
                            row.style.display = name.includes(searchText) ? 'flex' : 'none';
                        }
                    }
                });
            });

            // AJAX status toggle
            document.querySelectorAll('.toggle-status-btn').forEach(button => {
                button.addEventListener('click', function() {
                    const userid = this.getAttribute('data-userid');
                    const currentStatus = this.getAttribute('data-status');
                    const btn = this;

                    const formData = new FormData();
                    formData.append('ajax_status_update', '1');
                    formData.append('userid', userid);
                    formData.append('current_status', currentStatus);

                    fetch('register-users.php', {
                        method: 'POST',
                        body: formData
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            const newStatus = data.newStatus;
                            // Update all buttons for this user (both grid and list if present)
                            document.querySelectorAll(`.toggle-status-btn[data-userid="${userid}"]`).forEach(b => {
                                b.setAttribute('data-status', newStatus);
                                b.textContent = newStatus;
                                if (newStatus === 'Active') {
                                    b.classList.remove('btn-danger');
                                    b.classList.add('btn-success');
                                } else {
                                    b.classList.remove('btn-success');
                                    b.classList.add('btn-danger');
                                }
                            });
                        } else {
                            alert('Failed to update status: ' + data.error);
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('An error occurred while updating status.');
                    });
                });
            });
        });
    </script>


    <!-- =================================Search Filter End================================ -->
</body>


</html>