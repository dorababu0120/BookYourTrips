<?php

session_start();
include('../db.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['toggle_cab_id'])) {
    $cabIdToToggle = intval($_POST['toggle_cab_id']);
    $statusSql = "SELECT CabStatus FROM cabs WHERE cabid = $cabIdToToggle";
    $statusRes = $conn->query($statusSql);
    if ($statusRes && $row = $statusRes->fetch_assoc()) {
        $newStatus = ($row['CabStatus'] == 'Active') ? 'Inactive' : 'Active';
        $updateSql = "UPDATE cabs SET CabStatus = '$newStatus' WHERE cabid = $cabIdToToggle";
        if ($conn->query($updateSql)) {
            $_SESSION['toast'] = "Cab status updated successfully!";
            $_SESSION['toast_type'] = "success";
        } else {
            $_SESSION['toast'] = "Error updating status.";
            $_SESSION['toast_type'] = "danger";
        }
    }
    
    $page = isset($_GET['page']) ? $_GET['page'] : 1;
    $search = isset($_GET['search']) ? $_GET['search'] : '';
    $fuel = isset($_GET['fuel']) ? $_GET['fuel'] : '';
    header("Location: agent_cablist.php?page=$page&search=" . urlencode($search) . "&fuel=" . urlencode($fuel));
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">


<head>
    <title>Agent Cab List - BookYourTrips</title>

    <!-- Meta Tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="author" content="">
    <meta name="description" content="Access the complete list of available cabs for agents. Manage bookings, view details, and ensure seamless travel arrangements for clients with our efficient cab listing platform.">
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
                        <h1 class="fs-4 mb-0"><i class="bi bi-taxi-front fa-fw me-1"></i>Cabs List</h1>
                    </div>
                </div>
                <!-- Title END -->

                <!-- Booking table START -->
                <div class="row">
                    <div class="col-12">
                        <div class="card border">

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
                                              placeholder="Search by Cab Company"
                                              value="<?php echo isset($_GET['search']) ? $_GET['search'] : ''; ?>">
                                            <button class="btn border-0 px-3 py-0 position-absolute top-50 end-0 translate-middle-y" type="submit"><i class="fas fa-search fs-6"></i></button>
                                        </form>
                                    </div>


                                    <!-- Select option -->
                                    <div class="col-md-3">
                                        <!-- Short by filter -->
                                        <!-- <form>
                                            <select class="form-select js-choice" aria-label=".form-select-sm" onchange="filterCars(this.value)">
                                                <option value="">Sort by</option>
                                                <option value="Sedan">Sedan</option>
                                                <option value="SUV">SUV</option>
                                                <option value="HATCHBACK">HATCHBACK</option>
                                            </select>
                                        </form> -->
                                    </div>
                                </div>
                                <!-- Search and select END -->

                                <!-- Hotel room list START -->
                                <div class="table-responsive border-0">
                                    <table class="table align-middle p-4 mb-0 table-hover table-shrink">
                                        <!-- Table head -->
                                        <thead class="table-light">
                                            <tr>
                                                <th scope="col" class="border-0 rounded-start">Cab id</th>
                                                <th scope="col" class="border-0">Cab Company</th>
                                                <th scope="col" class="border-0">Cab Model</th>
                                                <th scope="col" class="border-0">Vehicle Number</th>
                                                <th scope="col" class="border-0">Fuel</th>
                                                <th scope="col" class="border-0">Cab Year</th>
                                                <th scope="col" class="border-0" style="padding-left:0px">Action</th>
                                                <th scope="col" class="border-0">Status</th>
                                            </tr>
                                        </thead>

                                        <!-- Table body START -->
                                        <tbody class="border-top-0">
                                            <!-- =========================Fetching PHP Start  ================================= -->
                                            <?php
                                            include('../db.php');
                                            // Define the number of records per page
                                            $recordsPerPage = 10; // Display single entry per page

                                            // Retrieve the page number from the URL or set it to 1 if not present
                                            $page = isset($_GET['page']) && is_numeric($_GET['page']) ? $_GET['page'] : 1;

                                            // Calculate the offset for the SQL query
                                            $offset = ($page - 1) * $recordsPerPage;

                                            $agentId = $_SESSION['agent_id'];
                                            
                                            $fuelFilter = "";
                                            $fuelUrlParam = "";
                                            if (isset($_GET['fuel']) && !empty($_GET['fuel'])) {
                                                $fuel = mysqli_real_escape_string($conn, $_GET['fuel']);
                                                $fuelFilter = " AND fuel = '$fuel'";
                                                $fuelUrlParam = "&fuel=" . urlencode($_GET['fuel']);
                                            }

                                           $search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';

if (!empty($search)) {
    $sql = "SELECT * FROM cabs 
            WHERE driver_id = '$agentId'
            AND LOWER(CONCAT(TRIM(company), ' ', TRIM(carName))) 
            LIKE LOWER('%$search%')
            $fuelFilter
            LIMIT $offset, $recordsPerPage";
} else {
    $sql = "SELECT * FROM cabs 
            WHERE driver_id = '$agentId' 
            $fuelFilter
            LIMIT $offset, $recordsPerPage";
}
                                            $result = $conn->query($sql);

                                            if ($result->num_rows > 0) {
                                                echo '<tbody id="cabTable">';
                                                while ($row = $result->fetch_assoc()) {
                                                    $cabId = $row['cabid'];
                                                    $cabStatus = $row['CabStatus'];

                                                    // Status update logic moved to the top of the file

                                                    echo '
        <!-- Table item -->
        <tr class="car-model">
            <td>
                <h6 class="mb-0">' . $cabId . '</h6>
            </td>
            <td>
                <h6 class="mb-0 cabmodels"><a href="">' . $row['company'] . ' ' . $row['carName'] . '</a></h6>
            </td>
            <td class="model"> ' . $row['carModel'] . ' </td>
            <td>
                <h6 class="mb-0 fw-light">' . $row['VehicleNumber'] . '</h6>
            </td>
            <td>
                <h6 class="mb-0 fw-light ">' . $row['fuel'] . '</h6>
            </td>
            <td>
                <div class="badge bg-success bg-opacity-10 text-success">' . $row['carmanufactureyear'] . '</div>
            </td>
            <td> 
            <a href="agent-cab-details?RegisterCabid=' . $cabId . '"  class="btn btn-sm btn-light mb-0" >View</a> 
           
           
           
            </td>

            <td>        
                <form method="POST">
                    <input type="hidden" name="toggle_cab_id" value="' . $cabId . '">
                    <button type="submit" class="btn btn-sm btn-' . ($cabStatus == 'Active' ? 'success' : 'danger') . ' mb-0">' . $cabStatus . '</button>
                </form>   
            </td>
        </tr>';
                                                }
                                                echo '</tbody>';
                                            } else {
                                                echo "No data found";
                                            }
                                            // Count total number of records
                                            // $totalRecordsSql = "SELECT COUNT(*) AS totalRecords FROM cabs WHERE driver_id = '$agentId' $fuelFilter";
                                            // $totalRecordsResult = $conn->query($totalRecordsSql);
                                            // $totalRecordsRow = $totalRecordsResult->fetch_assoc();
                                            // $totalRecords = $totalRecordsRow['totalRecords'];
                                          if (!empty($search)) {
    $totalRecordsSql = "SELECT COUNT(*) AS totalRecords FROM cabs 
        WHERE driver_id = '$agentId'
        AND LOWER(CONCAT(TRIM(company), ' ', TRIM(carName))) 
        LIKE LOWER('%$search%')
        $fuelFilter";
} else {
    $totalRecordsSql = "SELECT COUNT(*) AS totalRecords FROM cabs 
        WHERE driver_id = '$agentId' 
        $fuelFilter";
}

$totalRecordsResult = $conn->query($totalRecordsSql);
$totalRecordsRow = $totalRecordsResult->fetch_assoc();
$totalRecords = $totalRecordsRow['totalRecords'];

$totalPages = ceil($totalRecords / $recordsPerPage);
                                            ?>

                                            <!-- =========================Fetching PHP End  =============================== -->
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
                                    <?php $searchParam = isset($search) ? "&search=" . urlencode($search) : ""; ?>

<nav class="mb-sm-0 d-flex justify-content-center" aria-label="navigation">
    <ul class="pagination pagination-sm pagination-primary-soft mb-0" id="pagination">

        <!-- Prev -->
        <li class="page-item <?php echo ($page == 1) ? 'disabled' : ''; ?>" id="prev">
            <a class="page-link" 
               href="<?php echo ($page > 1) ? '?page=' . ($page - 1) . $searchParam . $fuelUrlParam : '#'; ?>" 
               tabindex="-1">Prev</a>
        </li>

        <!-- Page Numbers -->
        <?php for ($i = 1; $i <= $totalPages; $i++) : ?>
            <li class="page-item <?php echo ($page == $i) ? 'active' : ''; ?>">
                <a class="page-link" 
                   href="?page=<?php echo $i . $searchParam . $fuelUrlParam; ?>" 
                   data-page="<?php echo $i; ?>">
                   <?php echo $i; ?>
                </a>
            </li>
        <?php endfor; ?>

        <!-- Next -->
        <li class="page-item <?php echo ($page == $totalPages) ? 'disabled' : ''; ?>" id="next">
            <a class="page-link" 
               href="<?php echo ($page < $totalPages) ? '?page=' . ($page + 1) . $searchParam . $fuelUrlParam : '#'; ?>">
               Next
            </a>
        </li>

    </ul>
</nav>
                                </div>
                            </div>
                            <!-- Card footer END -->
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
    <?php include 'agent_f.php'; ?>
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
    <!-- =================================Search Filter Start================================ -->
    <!-- <script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    const rows = document.querySelectorAll('#cabTable tr');

    searchInput.addEventListener('input', function() {
        const searchText = this.value.toLowerCase();

        rows.forEach(function(row) {
            const company = row.querySelector('.cabmodels')?.textContent.toLowerCase() || "";
            const model = row.querySelector('.model')?.textContent.toLowerCase() || "";

            if (company.includes(searchText) || model.includes(searchText)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    });
});
</script> -->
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
    <!-- =================================Search Filter End================================ -->
    <div class="toast-container position-fixed top-0 start-50 translate-middle-x p-3">
    <div id="liveToast" class="toast align-items-center text-bg-danger border-0">
        <div class="d-flex">
            <div class="toast-body" id="toastMessage"></div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    </div>
</div>
 
<!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script> -->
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