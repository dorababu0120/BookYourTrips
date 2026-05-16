<section class="pt-4">
    <div class="container">
        <div class="card rounded-3 border p-3 pb-2">
            <!-- Avatar and info START -->
            <div class="d-sm-flex align-items-center">
                <div class="avatar avatar-xl mb-2 mb-sm-0">
                    <?php if ($userDetails['profile']) : ?>
                        <img class="avatar-img rounded-circle" src="../assets/images/Agent/<?php echo $userDetails['profile']; ?>" alt="">
                    <?php else : ?>
                        <img class="avatar-img rounded-circle shadow" src="../assets/images/user/Profile.png" alt="Profile">
                    <?php endif; ?>
                </div>
             <div class="d-flex align-items-center justify-content-between">
    <h4 class="mb-0">
        <span class="fw-light">Welcome! </span> <?php echo $userDetails['username']; ?>
    </h4>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
    <a href="agent-add-hotel-listing" class="btn btn-sm btn-primary">
        <i class="bi bi-plus-lg fa-fw me-2"></i>Add New Listing
    </a>
</div>
                <?php
                include('../db.php');
                if (isset($userDetails['agentid'])) {
                    $id = $userDetails['agentid'];
                } else {
                    header("Location: agent-dashboard");
                    exit();
                }
                $query1 = "SELECT * FROM hotelnew WHERE agentid = '$id' LIMIT 1";
                $query2 = "SELECT * FROM hoteldetails WHERE agentid = '$id' LIMIT 1";

                $result1 = $conn->query($query1);
                $result2 = $conn->query($query2);
                if (($result1 !== false && $result1->num_rows > 0) || ($result2 !== false && $result2->num_rows > 0)) {
                    echo " ";
                } else {
                    
                }
                ?>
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
                        <ul class="navbar-nav navbar-offcanvas-menu">

                            <li class="nav-item"> <a class="nav-link " href="agent-dashboard"><i class="bi bi-house-door fa-fw me-1"></i>Dashboard</a>	</li>

                            <li class="nav-item"> <a class="nav-link" href="agent-listings"><i class="bi bi-journals fa-fw me-1"></i>Listings</a> </li>

                            <li class="nav-item"> <a class="nav-link" href="agent-bookings"><i class="bi bi-bookmark-heart fa-fw me-1"></i>Bookings</a> </li>

                            <li class="nav-item"> <a class="nav-link" href="all_activity"><i class="bi bi-bell fa-fw me-1"></i>Activities</a> </li>

                            <li class="nav-item"> <a class="nav-link" href="agent-cancillations"><i class="bi bi-graph-up-arrow fa-fw me-1"></i>Cancellations</a>	</li>

                            <li class="nav-item"> <a class="nav-link" href="agent-reviews"><i class="bi bi-star fa-fw me-1"></i>Reviews</a></li>
                            <li class="nav-item"> <a class="nav-link" href="reports"><i class="bi bi-star fa-fw me-1"></i>Reports</a></li>
                            <li> <a class="nav-link" href="agent-settings"><i class="bi bi-gear fa-fw me-1"></i>Settings</a></li>
                        </ul>
                    </div>
                </div>
            </div>
            <!-- Nav links END -->
        </div>
    </div>
</section>

<!-- Nav links active script start-->
<script>
    var currentPath = window.location.pathname;
    var navLinks = document.querySelectorAll('.navbar-nav a.nav-link');
    navLinks.forEach(function(link) {
        if (link.href === window.location.href) {
            link.parentNode.classList.add('active');
            link.classList.add('underline');
            link.style.color = '#5143d9';
        }
    });
</script>
<!-- Nav links active script End-->