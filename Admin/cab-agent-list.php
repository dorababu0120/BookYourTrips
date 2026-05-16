<?php
include "auth_check.php";
include('../db.php');

// Determine active view
$view = 'grid'; // Default
if (isset($_POST['view'])) {
    $view = $_POST['view'];
} elseif (isset($_GET['view'])) {
    $view = $_GET['view'];
}

// Determine current page
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;

// Handle status toggle
if ($_SERVER['REQUEST_METHOD'] === 'POST' && (isset($_POST['agent_id']) || isset($_POST['toggle_status_id']))) {
    $agentId = isset($_POST['agent_id']) ? intval($_POST['agent_id']) : intval($_POST['toggle_status_id']);
    $currentStatus = isset($_POST['current_status']) ? $_POST['current_status'] : '';

    if ($agentId && $currentStatus) {
        $newStatus = ($currentStatus == 'Active') ? 'Inactive' : 'Active';
        $updateQuery = "UPDATE driver SET AgentStatus = '$newStatus' WHERE id = $agentId";
        if ($conn->query($updateQuery)) {
            // Redirect to avoid form resubmission and ensure view/page are preserved
            header("Location: " . $_SERVER['PHP_SELF'] . "?page=" . $page . "&view=" . $view);
            exit;
        }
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
							<h1 class="h3 mb-2 mb-sm-0">Agents</h1>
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
						<!-- agent list START -->
						<div class="row g-4">
							<?php
							include('../db.php');

							$recordsPerPage = 10;
							$offset = ($page - 1) * $recordsPerPage;

							$sql = "SELECT driver.id, driver.FirstName, driver.LastName, driver.Email, driver.Mobile, driver.Birthday, driver.Gender, driver.AboutInfo, driver.DriverImage, driver.AgentStatus, driver.City, driver.Country, 
                                    (SELECT COUNT(*) FROM cabs WHERE driver_id = driver.id) AS cab_count,
                                    (SELECT AVG(Rating) FROM feedback WHERE driverId = driver.id) AS avg_rating
        FROM driver
        LIMIT $offset, $recordsPerPage";

							$result = $conn->query($sql);

							if ($result->num_rows > 0) {
								while ($row = $result->fetch_assoc()) {
									$agentId = $row['id'];
									$AgentStatus = $row['AgentStatus'];
									$statusClass = $AgentStatus == 'Active' ? 'btn-success' : 'btn-danger';
                                    $avgRating = $row['avg_rating'] ? number_format($row['avg_rating'], 1) : '0.0';

									echo '<!-- Card item -->
        <div class="col-md-6 col-lg-4 col-xxl-3">
            <div class="card border h-100">
                <!-- Card body -->
                <div class="card-body text-center pb-0">
                    <!-- Avatar Image -->
                    <div class="avatar avatar-xl flex-shrink-0 mb-3">';
									// Show agent photo uploaded in Update-agent (stored in DriverImage under CabDriver folder)
									if (!empty($row['DriverImage']) && file_exists('../assets/images/CabDriver/' . $row['DriverImage'])) {
										echo '<img class="avatar-img rounded-circle" src="../assets/images/CabDriver/' . $row['DriverImage'] . '" alt="avatar">';
									} else {
										$firstName = ucfirst(substr($row['FirstName'], 0, 1));
										$lastName = ucfirst(substr($row['LastName'], 0, 1));
										echo '<div class="avatar-img rounded-circle" style="background-color:#21aef5;"><h3 style="padding-top:18px;color:white;">' . $firstName . $lastName . '</h3></div>';
									}
									echo '</div>
                    <!-- Title -->
                    <h5 class="mb-1 agentname">' . $row['FirstName'] . ' ' . $row['LastName'] . '</h5>
                    <small><i class="bi bi-geo-alt me-1"></i>' . $row['City'] . ', ' . $row['Country'] . '</small>
                    <!-- Info and rating -->
                    <div class="d-flex justify-content-between mt-3">
                        <h6 class="mb-0 small"><span class="fw-light">Total listings:</span> ' . $row['cab_count'] . '</h6>
                        <h6 class="mb-0 small">' . $avgRating . '<i class="fa-solid fa-star text-warning ms-1"></i></h6>
                    </div>
                </div>
                <!-- card footer -->
                <div class="card-footer d-flex gap-1 align-items-center">
                    <a href="cab-driver-details?DriverId=' . $row['id'] . '" class="btn btn-sm btn-primary-soft mb-0 w-100">View detail</a>
                    <form method="post" class="w-100">
                        <input type="hidden" name="view" value="grid">
                        <input type="hidden" name="agent_id" value="' . $row['id'] . '">
                        <input type="hidden" name="current_status" value="' . $row['AgentStatus'] . '">
                        <button type="submit" class="btn btn-sm ' . $statusClass . ' mb-0 w-100">' . $row['AgentStatus'] . '</button>
                    </form>
                </div>
            </div>
        </div>';
								}
							} else {
								echo "No data found";
							}

							// Count total number of records
							$totalRecordsSql = "SELECT COUNT(*) AS totalRecords FROM driver";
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

							<!-- Card body START -->
							<div class="card-body">
								<!-- Table head -->
								<div class="bg-light rounded p-3 d-none d-lg-block">
									<div class="row row-cols-8 g-4 text-center">
										<div class="col">
											<h6 class="mb-0">ID</h6>
										</div>
										<div class="col">
											<h6 class="mb-0">Image</h6>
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
											<h6 class="mb-0">Feedback</h6>
										</div>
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

								// Fetch all drivers without pagination for List View
								$sql = "SELECT driver.id, driver.FirstName, driver.LastName, driver.Email, driver.Mobile, driver.Birthday, driver.Gender, driver.AgentStatus, driver.City, driver.Country, 
        (SELECT COUNT(*) FROM cabs WHERE driver_id = driver.id) AS cab_count,
        (SELECT COUNT(*) FROM feedback WHERE driverId = driver.id) AS feedback_count,
        (SELECT AVG(Rating) FROM feedback WHERE driverId = driver.id) AS avg_rating
        FROM driver";

								$result = $conn->query($sql);

								if ($result->num_rows > 0) {
									while ($row = $result->fetch_assoc()) {
										echo '
        <!-- Table data -->
        <div class="row row-cols-xl-8 align-items-lg-center border-bottom g-4 px-2 py-4 text-center">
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
                <small class="d-block d-lg-none">Image:</small>
                <div class="avatar avatar-xs justify-content-center">';
										if (!empty($row['DriverImage']) && file_exists('../assets/images/CabDriver/' . $row['DriverImage'])) {
											echo '<img class="avatar-img rounded-circle" src="../assets/images/CabDriver/' . $row['DriverImage'] . '" alt="avatar">';
										} else {
											$firstName = ucfirst(substr($row['FirstName'], 0, 1));
											$lastName = ucfirst(substr($row['LastName'], 0, 1));
											echo '<div class="avatar-img rounded-circle" style="background-color:#21aef5;"><h6 style="padding-top:7px;color:white;font-size:10px;">' . $firstName . $lastName . '</h6></div>';
										}
										echo '</div>
            </div>
            <div class="col">
                <small class="d-block d-lg-none">Full Name:</small>
                <h6 class="mb-0 fw-normal agentname">' . $row['FirstName'] . ' ' . $row['LastName'] . '</h6>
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
                <small class="d-block d-lg-none">Feedback:</small>        
                <a href="agent_feedback_list?FeedbackId=' . $row['id'] . '" class="mb-0">
                    <div style="display:flex;justify-content:center;align-items:center;">
                        <span style="padding-right:10px;"><i class="fa-solid fa-comment"></i> </span> 
                        <h6 class="mb-0 fw-normal" style="padding-top:3px">' . $row['feedback_count'] . ' (' . ($row['avg_rating'] ? number_format($row['avg_rating'], 1) : '0.0') . ')</h6>    
                    </div> 
                </a>
            </div>
            <div class="col">
                <small class="d-block d-lg-none">Listing Cabs:</small>        
                <a href="listed_cabs?listingid=' . $row['id'] . '" class="mb-0">
                    <div style="display:flex;justify-content:center;align-items:center;">
                        <span style="padding-right:10px;"><i class="fas fa-car"></i> </span> 
                        <h6 class="mb-0 fw-normal" style="padding-top:3px">' . $row['cab_count'] . '</h6>    
                    </div> 
                </a>
            </div>
            <div class="col" style="display:flex;">
                <a href="cab-driver-details?DriverId=' . $row['id'] . '" class="btn btn-sm btn-light mb-0"><i class="fa-solid fa-eye"></i></a>
                <div class="col">
                    <form method="POST" style="display:flex;">
                        <input type="hidden" name="view" value="list">
                        <input type="hidden" name="toggle_status_id" value="' . $row['id'] . '">
                        <input type="hidden" name="current_status" value="' . $row['AgentStatus'] . '">
                        <button type="submit" class="btn btn-sm btn-' . ($row['AgentStatus'] == 'Active' ? 'success' : 'danger') . ' mb-0" style="margin-left:5px">' . $row['AgentStatus'] . '</button>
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
			const cabItems = document.querySelectorAll('.agentname');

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

			const searchForm = searchInput.closest('form');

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
		});
	</script>

	<!-- =================================Search Filter End================================ -->
</body>


</html>