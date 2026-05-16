<?php
session_start();
include('../db.php');

// Handle status updates (PRG Pattern)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && (isset($_POST['toggle_offer_id']) || isset($_POST['toggle_status']))) {
    $OfferId = isset($_POST['toggle_offer_id']) ? (int)$_POST['toggle_offer_id'] : (int)$_POST['toggle_status'];
    
    $getStatus = $conn->query("SELECT OfferStatus FROM offers WHERE offerId = $OfferId");
    if ($getStatus && $getStatus->num_rows > 0) {
        $rowStatus = $getStatus->fetch_assoc();
        $newStatus = ($rowStatus['OfferStatus'] == 'Active') ? 'Inactive' : 'Active';
        if ($conn->query("UPDATE offers SET OfferStatus = '$newStatus' WHERE offerId = $OfferId")) {
            $_SESSION['toast'] = "Offer status updated successfully!";
            $_SESSION['toast_type'] = "success";
        }
    }
    
    $page = isset($_GET['page']) ? $_GET['page'] : 1;
    $view = isset($_POST['view']) ? $_POST['view'] : (isset($_GET['view']) ? $_GET['view'] : 'grid');
    header("Location: offers-list.php?page=$page&view=$view");
    exit();
}

// Determine active view
$view = 'grid'; // Default
if (isset($_POST['view'])) {
    $view = $_POST['view'];
} elseif (isset($_GET['view'])) {
    $view = $_GET['view'];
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
                            <h1 class="h3 mb-2 mb-sm-0">Offers</h1>
                            <!-- <div class="d-grid"><a href="admin-add-listing" class="btn btn-primary-soft mb-0"><i class="bi bi-plus-lg fa-fw"></i> Add New Room</a></div> -->
                        </div>
                    </div>
                </div>


                <!-- Tabs and search START -->
                <div class="row g-4 justify-content-end align-items-center">


                    <div class="col-lg-6 col-xxl-5">
                        <div class="d-sm-flex gap-4 justify-content-between justify-content-lg-end">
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
                                        <button class="nav-link rounded-start rounded-0 <?php echo ($view == 'grid') ? 'active' : ''; ?>" id="grid-tab" data-bs-toggle="tab" data-bs-target="#grid-tab-pane" type="button" role="tab" aria-controls="grid-tab-pane" aria-selected="<?php echo ($view == 'grid') ? 'true' : 'false'; ?>"><i class="bi fa-fw bi-grid-fill"></i></button>
                                    </li>
                                    <!-- Tab item -->
                                    <li class="nav-item">
                                        <button class="nav-link rounded-end rounded-0 <?php echo ($view == 'list') ? 'active' : ''; ?>" id="list-tab" data-bs-toggle="tab" data-bs-target="#list-tab-pane" type="button" role="tab" aria-controls="list-tab-pane" aria-selected="<?php echo ($view == 'list') ? 'true' : 'false'; ?>"><i class="bi fa-fw bi-list-ul"></i></button>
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
                    <div class="tab-pane fade <?php echo ($view == 'grid') ? 'show active' : ''; ?>" id="grid-tab-pane">
                        <!-- Rooms START -->
                        <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-xxl-5 g-4">
                            <?php
                            include('../db.php');

                            // Define the number of records per page
                            $recordsPerPage = 10;

                            // Retrieve the current page number from the URL or set it to 1 if not present
                            $page = isset($_GET['page']) && is_numeric($_GET['page']) ? $_GET['page'] : 1;

                            // Calculate the offset for the SQL query
                            $offset = ($page - 1) * $recordsPerPage;

                            // Status update logic moved to the top of the file

                            // Initialize the search variable
                            $search = '';

                            // Check if the search form was submitted
                            if (isset($_POST['searchInput'])) {
                                $search = $_POST['searchInput'];
                            }

                            // Modify the SQL query to filter based on the search input (Cab related)
                            $sql = "SELECT * FROM offers WHERE Category IN ('Cab', 'Cabs', 'car') LIMIT $offset, $recordsPerPage";
                            $result = $conn->query($sql);

                            if ($result->num_rows > 0) {
                                while ($row = $result->fetch_assoc()) {
                                    $OfferId = $row['offerId'];
                                    $offerStatus = $row['OfferStatus'];
                                    $image = $row['image'];


                                    echo '
            <!-- Room item -->
            <div class="col">
                <div class="card shadow h-100">
                    <!-- Overlay item -->
                    <div class="position-relative">
                        <!-- Image -->
                        <img src="../assets/images/offer/' . $image . '" class="card-img-top" alt="Card image">
                        <!-- Overlay -->
                        <div class="card-img-overlay d-flex flex-column p-3">
                            <!-- Card overlay top -->
                        </div>
                    </div>

                    <!-- Card body START -->
                    <div class="card-body px-3">
                        <!-- Title -->
                        <h5 class="card-title mb-1 offer"><a>' . $row['title'] . '</a></h5>
                        <ul class="list-group list-group-borderless small mt-2 mb-0">
                            <li class="list-group-item pb-0">
                                <i class="fa-solid fa-tag  fa-fw me-2"></i> ' . $row['discountPrice'] . '
                            </li>
                            <li class="list-group-item pb-0">
                                <i class="fa-solid fa-ticket fa-fw me-2"></i>' . $row['CouponCode'] . '
                            </li>
                        </ul>
                    </div>
                    <!-- Card body END -->

                    <!-- Card footer START-->
                    <div class="card-footer pt-0">
                        <!-- Price -->
                        <div class="hstack gap-2 mb-2">
                            <h6 class="fw-normal mb-0"><i class="fa-regular fa-calendar-days fa-fw me-2"></i> ' . $row['validTill'] . '</h6>
                        </div>                    
                        <a href="offer-details?OfferId=' . $OfferId . '" class="btn btn-sm btn-primary-soft mb-2 w-100">View detail</a>
                        
                        <form method="POST">
                            <input type="hidden" name="view" value="grid">
                            <input type="hidden" name="toggle_offer_id" value="' . $OfferId . '">
                            <button type="submit" class="btn btn-sm ' . ($offerStatus == 'Active' ? 'btn-success' : 'btn-danger') . ' w-100">' . $offerStatus . '</button>
                        </form>
                    </div>
                          
                    <!-- Card footer END-->
                </div>             
            </div>';
                                }
                            } else {
                                echo "No data found";
                            }

                            // Count total number of records (Cab related)
                            $totalRecordsSql = "SELECT COUNT(*) AS totalRecords FROM offers WHERE Category IN ('Cab', 'Cabs', 'car')";
                            $totalRecordsResult = $conn->query($totalRecordsSql);
                            $totalRecordsRow = $totalRecordsResult->fetch_assoc();
                            $totalRecords = $totalRecordsRow['totalRecords'];

                            // Calculate total number of pages
                            $totalPages = ceil($totalRecords / $recordsPerPage);

                            $conn->close();
                            ?>


                        </div>
                        <!-- Rooms END -->

                        <!-- Pagination START -->
                        <div class="d-sm-flex justify-content-sm-between align-items-sm-center mt-4" id="grid-tab">
                            <!-- Content -->
                            <p class="mb-sm-0 text-center text-sm-start">
                                Showing <?php echo min(($recordsPerPage * ($page - 1)) + 1, $totalRecords); ?> to
                                <?php echo min($recordsPerPage * $page, $totalRecords); ?> of <?php echo $totalRecords; ?> entries
                            </p>
                            <!-- Pagination -->
                            <nav class="mb-sm-0 d-flex justify-content-center" aria-label="navigation">
                                <ul class="pagination pagination-sm pagination-primary-soft mb-0">
                                    <li class="page-item <?php echo ($page == 1) ? 'disabled' : ''; ?>">
                                        <a class="page-link" href="?page=<?php echo $page - 1; ?>&view=grid#grid-tab-pane" tabindex="-1">Prev</a>
                                    </li>
                                    <?php for ($i = 1; $i <= $totalPages; $i++) : ?>
                                        <li class="page-item <?php echo ($page == $i) ? 'active' : ''; ?>">
                                            <a class="page-link" href="?page=<?php echo $i; ?>&view=grid#grid-tab-pane"><?php echo $i; ?></a>
                                        </li>
                                    <?php endfor; ?>
                                    <li class="page-item <?php echo ($page == $totalPages) ? 'disabled' : ''; ?>">
                                        <a class="page-link" href="?page=<?php echo $page + 1; ?>&view=grid#grid-tab-pane">Next</a>
                                    </li>
                                </ul>
                            </nav>
                        </div>
                        <!-- Pagination END -->
                    </div>
                    <!-- Content item END -->

                    <!-- Content item START -->
                    <div class="tab-pane fade <?php echo ($view == 'list') ? 'show active' : ''; ?>" id="list-tab-pane">
                        <div class="card shadow">

                            <div class="card-body">
                                <!-- Table head -->
                                <div class="bg-light rounded p-3 d-none d-lg-block">
                                    <div class="row row-cols-7 g-4">
                                        <div class="col">
                                            <h6 class="mb-0">Offer</h6>
                                        </div>
                                        <div class="col">
                                            <h6 class="mb-0">Title</h6>
                                        </div>
                                        <div class="col">
                                            <h6 class="mb-0">Discount Price</h6>
                                        </div>
                                        <div class="col">
                                            <h6 class="mb-0">Coupon Code</h6>
                                        </div>
                                        <div class="col">
                                            <h6 class="mb-0">Validity</h6>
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

                                // Define the number of records per page
                                $recordsPerPage = 10;

                                // Retrieve the current page number from the URL or set it to 1 if not present
                                $page = isset($_GET['page']) && is_numeric($_GET['page']) ? $_GET['page'] : 1;

                                // Calculate the offset for the SQL query
                                $offset = ($page - 1) * $recordsPerPage;

                                $sql = "SELECT * FROM offers where Category IN ('Cab', 'Cabs', 'car') LIMIT $offset, $recordsPerPage";
                                $result = $conn->query($sql);

                                if ($result->num_rows > 0) {
                                    while ($row = $result->fetch_assoc()) {
                                        $OfferId = $row['offerId'];
                                        $offerStatus = $row['OfferStatus'];
                                        $image = $row['image'];


                                        echo '
            <!-- Table data -->
            <div class="row row-cols-xl-7 align-items-lg-center border-bottom g-4 px-2 py-4" id="alingments">
                <!-- Data item -->
                <div class="col">
                    <img src="../assets/images/offer/' . $image . '" alt="">
                </div>
                <div class="col">
                    <small class="d-block d-lg-none">Company:</small>
                    <h6 class="mb-0 fw-normal offer">' . $row['title'] . '</h6>
                </div>
                <div class="col">
                    <small class="d-block d-lg-none">Type:</small>
                    <h6 class="mb-0 fw-normal">' . $row['discountPrice'] . '</h6>
                </div>
                <div class="col">
                    <small class="d-block d-lg-none">Fuel:</small>
                    <h6 class="mb-0 fw-normal">' . $row['CouponCode'] . '</h6>
                </div>
                <div class="col">
                    <small class="d-block d-lg-none">Manufacture Year:</small>
                    <h6 class="mb-0 fw-normal">' . $row['validTill'] . '</h6>
                </div>
                <div class="col">
                    <a href="offer-details?OfferId=' . $OfferId . '" class="btn btn-sm btn-light mb-0">View</a>
                </div>
                <div class="col" style="display:flex;">
                    <form method="POST">
                        <input type="hidden" name="view" value="list">
                        <input type="hidden" name="toggle_offer_id" value="' . $OfferId . '">
                        <button type="submit" class="btn btn-sm btn-' . ($offerStatus == 'Active' ? 'success' : 'danger') . ' mb-0">' . $offerStatus . '</button>
                    </form>
                    <a href="offer-details-update?OfferId=' . $OfferId . '" class="btn btn-sm btn-primary mb-0" style="margin-left:10px">Edit</a>
                </div>
            </div>';
                                    }
                                } else {
                                    echo "No data found";
                                }

                                // Count total number of records (Cab related)
                                $totalRecordsSql = "SELECT COUNT(*) AS totalRecords FROM offers WHERE Category IN ('Cab', 'Cabs', 'car')";
                                $totalRecordsResult = $conn->query($totalRecordsSql);
                                $totalRecordsRow = $totalRecordsResult->fetch_assoc();
                                $totalRecords = $totalRecordsRow['totalRecords'];

                                // Calculate total number of pages
                                $totalPages = ceil($totalRecords / $recordsPerPage);

                                $conn->close();
                                ?>

                                <!-- ==================================Fetching PHP End  ========================================= -->

                            </div>
                            <!-- Card body END -->

                            <!-- Card footer START -->
                            <div class="card-footer pt-0">
                                <!-- Pagination and content -->
                                <div class="d-sm-flex justify-content-sm-between align-items-sm-center mt-4" id="list-tab" style="display: none;">
                                    <!-- Content -->
                                    <p class="mb-sm-0 text-center text-sm-start">
                                        Showing <?php echo ($offset + 1); ?> to
                                        <?php echo min(($offset + $result->num_rows), $totalRecords); ?> of <?php echo $totalRecords; ?> entries
                                    </p>
                                    <!-- Pagination -->
                                    <nav class="mb-sm-0 d-flex justify-content-center" aria-label="navigation">
                                        <ul class="pagination pagination-sm pagination-primary-soft mb-0">
                                            <li class="page-item <?php echo ($page == 1) ? 'disabled' : ''; ?>">
                                                <a class="page-link" href="?page=<?php echo $page - 1; ?>&view=list#list-tab-pane" tabindex="-1">Prev</a>
                                            </li>
                                            <?php for ($i = 1; $i <= $totalPages; $i++) : ?>
                                                <li class="page-item <?php echo ($page == $i) ? 'active' : ''; ?>">
                                                    <a class="page-link" href="?page=<?php echo $i; ?>&view=list#list-tab-pane"><?php echo $i; ?></a>
                                                </li>
                                            <?php endfor; ?>
                                            <li class="page-item <?php echo ($page == $totalPages) ? 'disabled' : ''; ?>">
                                                <a class="page-link" href="?page=<?php echo $page + 1; ?>&view=list#list-tab-pane">Next</a>
                                            </li>
                                        </ul>
                                    </nav>
                                </div>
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
            const cabItems = document.querySelectorAll('.offer'); // Ensure to update the class name as per your requirement

            gridButton.addEventListener('click', function() {
                searchInput.value = '';
                searchButton.style.display = 'block';
                cabItems.forEach(function(item) {
                    const card = item.closest('.col');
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

            const searchForm = searchInput.closest('form');
            if (searchForm) {
                searchForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    const searchText = searchInput.value.toLowerCase();

                    cabItems.forEach(function(item) {
                        const name = item.textContent.toLowerCase();
                        const card = item.closest('.col');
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
            }

        });
    </script>



    <!-- =================================Search Filter End================================ -->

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

            toastEl.classList.remove('text-bg-danger','text-bg-success');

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

    <?php if(isset($_SESSION['toast'])): ?>
    <script>
    document.addEventListener("DOMContentLoaded", function () {
        setTimeout(function () {
            showToast("<?php echo $_SESSION['toast']; ?>", "<?php echo $_SESSION['toast_type']; ?>");
        }, 300);
    });
    </script>
    <?php unset($_SESSION['toast']); endif; ?>
</body>



</html>