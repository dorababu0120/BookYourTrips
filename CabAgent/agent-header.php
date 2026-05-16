<section class="pt-4">
	<div class="container">
		<div class="card rounded-3 border p-3 pb-2">
			<!-- Avatar and info START -->
			<div class="d-sm-flex align-items-center">
				<!-- <div class="avatar avatar-xl mb-2 mb-sm-0">
					<img class="avatar-img rounded-circle" src="../assets/images/Driver/" alt="">
				</div> -->
				<?php
				$imageUpdated = false;
				$dimage = '';

				if (isset($_SESSION['agent_id'])) {
					include "../db.php";

					$driverId = $_SESSION['agent_id'];

					$sql = "SELECT * FROM driver WHERE id = '$driverId'";
					$result = $conn->query($sql);

					if ($result->num_rows > 0) {
						$row = $result->fetch_assoc();
						$dimage = $row['DriverImage'];
						$imageUpdated = true;
					}
				}


				?>
				<div class="avatar avatar-xl" style="cursor:pointer;">

<a href="agent_profile">

<?php $imageSrc = $dimage ? '../assets/images/CabAgent/' . $dimage : '../assets/images/CabAgent/Profile.png'; ?>

<img id="uploadfile-1-preview"
class="avatar-img rounded-circle border border-white border-3 shadow"
src="<?php echo $imageSrc; ?>"
style="width:80px;height:80px;object-fit:cover;"
alt="avatar">

</a>

</div>

				<script>
					function previewFile() {
						const preview = document.getElementById('uploadfile-1-preview');
						const file = document.getElementById('uploadfile-1').files[0];
						const reader = new FileReader();

						reader.onloadend = function() {
							preview.src = reader.result;
						};

						if (file) {
							reader.readAsDataURL(file);
						} else {
							preview.src = 'assets/images/user/Profile.png'; // Default image if no file is selected.
						}
					}
				</script>
				<h4 class="mb-2 mb-sm-0 ms-sm-3"><span class="fw-light">Hi</span> <?php echo $row['FirstName']; ?></h4>
				<a href="agent-add-listing" class="btn btn-sm btn-primary mb-0 ms-auto flex-shrink-0"><i class="bi bi-plus-lg fa-fw me-2"></i>Add New Listing</a>
			</div>
			<!-- Avatar and info START -->

			<!-- Responsive navbar toggler -->
			<button class="btn btn-primary w-100 d-block d-xl-none mt-2" type="button" data-bs-toggle="offcanvas" data-bs-target="#dashboardMenu" aria-controls="dashboardMenu">
				<i class="bi bi-list"></i> Dashboard Menu
			</button>

			<!-- Nav links START -->
			<div class="offcanvas-xl offcanvas-end mt-xl-3" tabindex="-1" id="dashboardMenu">
				<div class="offcanvas-header border-bottom p-3">
					<h5 class="offcanvas-title">Menu</h5>
					<button type="button" class="btn-close" data-bs-dismiss="offcanvas" data-bs-target="#dashboardMenu" aria-label="Close"></button>
				</div>
				<!-- Offcanvas body -->
				<div class="offcanvas-body p-3 p-xl-0">
					<!-- Nav item -->
					<div class="navbar navbar-expand-xl">
						<ul class="navbar-nav navbar-offcanvas-menu" id="navbar-offcanvas-menu">

							<li class="nav-item"> <a class="nav-link" href="agent-index"><i class="bi bi-house-door fa-fw me-1"></i>Dashboard</a> </li>

							<li class="nav-item"> <a class="nav-link" href="newbookings"><i class="bi bi-taxi-front fa-fw me-1"></i>New Bookings</a> </li>

							<li class="nav-item"> <a class="nav-link" href="completed"><i class="bi bi-check2-circle fa-fw me-1"></i>Completed</a> </li>

							<li class="nav-item"> <a class="nav-link" href="reject"><i class="bi bi-x-circle fa-fw me-1"></i>Rejected</a> </li>

							<li class="nav-item"> <a class="nav-link" href="cancel"><i class="fa-solid fa-xmark me-1"></i>Cancel</a> </li>

							<li class="nav-item"> <a class="nav-link" href="agent_cablist"><i class="bi bi-list-ul fa-fw me-1"></i>CabList</a></li>

							<li class="nav-item"> <a class="nav-link" href="agent_user_refund"><i class="bi bi-cash-coin fa-fw me-1"></i>Refund</a></li>

							<li class="nav-item"> <a class="nav-link" href="agent_profile"><i class="bi bi-person fa-fw me-1"></i>Profile</a></li>

							<li class="nav-item"> <a class="nav-link" href="agent_review"><i class="bi bi-star fa-fw me-1"></i>Reviews</a></li>

							<li class="nav-item"> <a class="nav-link" href="reports"><i class="bi bi-graph-up fa-fw me-1"></i>Reports</a></li>

						</ul>
						<script>
							document.addEventListener("DOMContentLoaded", function() {
								var navbarMenu = document.getElementById('navbar-offcanvas-menu');
								var navLinks = navbarMenu.getElementsByClassName('nav-link');
								var currentUrl = window.location.pathname.split("/").pop();

								for (var i = 0; i < navLinks.length; i++) {
									var link = navLinks[i];
									var linkUrl = link.getAttribute('href');

									if (linkUrl === currentUrl) {
										link.classList.add('active');
									}
								}
							});
						</script>
					</div>
				</div>
			</div>
			<!-- Nav links END -->
		</div>
	</div>
</section>