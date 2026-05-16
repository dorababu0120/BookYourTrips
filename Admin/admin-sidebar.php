
<!-- Sidebar START -->
<nav class="navbar sidebar navbar-expand-xl navbar-light">
    <!-- Navbar brand for xl START -->
    <div class="d-flex align-items-center">
        <a class="navbar-brand" href="admin-index">
            <img class="light-mode-item navbar-brand-item" src="../assets/images/image_bookyourtrips_logo.png" alt="logo">
            <img class="dark-mode-item navbar-brand-item" src="../assets/images/image_bookyourtrips_logo.png" alt="logo">
        </a>
    </div>
    <!-- Navbar brand for xl END -->

    <div class="offcanvas offcanvas-start flex-row custom-scrollbar h-100" data-bs-backdrop="true" tabindex="-1" id="offcanvasSidebar">
        <div class="offcanvas-body sidebar-content d-flex flex-column pt-4">

            <!-- Sidebar menu START -->
            <ul class="navbar-nav flex-column" id="navbar-sidebar">
                <!-- Menu item -->
                <li class="nav-item"><a href="admin-index" class="nav-link active">Dashboard</a></li>

                <!-- Title -->
                <li class="nav-item ms-2 my-2">Pages</li>



                <!-- Menu item -->
<li class="nav-item">
    <a class="nav-link" data-bs-toggle="collapse" href="#collapsehotels" role="button">
        Hotels
    </a>

    <ul class="nav collapse flex-column" id="collapsehotels" data-bs-parent="#navbar-sidebar">

        <!-- Guests -->
        <li class="nav-item">
            <a class="nav-link" data-bs-toggle="collapse" href="#collapseguest" role="button">
                Guests
            </a>
            <ul class="nav collapse flex-column ms-3" id="collapseguest">
                <li class="nav-item">
                    <a class="nav-link" href="admin-guest-list">Guest List</a>
                </li>
            </ul>
        </li>

        <!-- Agents -->
        <li class="nav-item">
            <a class="nav-link" data-bs-toggle="collapse" href="#collapseagent" role="button">
                Agents
            </a>
            <ul class="nav collapse flex-column ms-3" id="collapseagent">
                <li class="nav-item">
                    <a class="nav-link" href="admin-agent-list">Agent List</a>
                </li>
            </ul>
        </li>
 <li class="nav-item">
            <a class="nav-link" data-bs-toggle="collapse" href="#collapsecabbookings" role="button">
                Hotel Bookings
            </a>

            <ul class="nav collapse flex-column ms-3" id="collapsecabbookings">
                <li class="nav-item">
                    <a class="nav-link" href="hotel_all">All Bookings</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="hotel_newbooking">Hotel New Bookings</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="hotel_completed">Hotel Completed Bookings</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="hotel_reject">Hotel Reject Bookings</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="hotel_cancel">Hotel Cancel Bookings</a>
                </li>
            </ul>
        </li>
        <!-- Add New -->
        <li class="nav-item">
            <a class="nav-link" data-bs-toggle="collapse" href="#collapsebooking" role="button">
                Add New
            </a>
            <ul class="nav collapse flex-column ms-3" id="collapsebooking">
                <li class="nav-item">
                    <a class="nav-link" href="offer-add">Add Offer</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="special-offersadd">Special Offer Add</a>
                </li>
            </ul>
        </li>

        
        <!-- Direct Links -->
        <li class="nav-item">
            <a class="nav-link" href="admin-reviews">Reviews</a>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="hoteloffers">Offers</a>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="hotel-special-offers">Special Offers</a>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="hotel-reports">Reports</a>
        </li>

    </ul>
</li>

<li class="nav-item">
    <a class="nav-link" data-bs-toggle="collapse" href="#collapsecabs" role="button">
        Cabs
    </a>

    <ul class="nav collapse flex-column" id="collapsecabs" data-bs-parent="#navbar-sidebar">

        <li class="nav-item">
            <a class="nav-link" href="register-users">Register Users</a>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="cab-agent-list">Agent List</a>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="cab-list">Cabs List</a>
        </li>

        <!-- Cab Bookings -->
        <li class="nav-item">
            <a class="nav-link" data-bs-toggle="collapse" href="#collapsecabbookings" role="button">
                Cab Bookings
            </a>

            <ul class="nav collapse flex-column ms-3" id="collapsecabbookings">
                <li class="nav-item">
                    <a class="nav-link" href="allcabs">All Bookings</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="newbooking_cabs">Cab New Bookings</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="completed_cabs">Cab Completed Rides</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="reject_cabs">Cab Reject Rides</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="cancel_cabs">Cab Cancel Rides</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="admin_refund">Refunds</a>
                </li>
            </ul>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="offers-list">Offers</a>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="special-offers">Special Offers</a>
        </li>

        <!-- Add New -->
        <li class="nav-item">
            <a class="nav-link" data-bs-toggle="collapse" href="#collapsecabadd" role="button">
                Add New
            </a>

            <ul class="nav collapse flex-column ms-3" id="collapsecabadd">
                <li class="nav-item">
                    <a class="nav-link" href="cab-insert">Add Cab Listing</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="offer-add">Add Offer</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="special-offersadd">Add Special Offer</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="agent-form">Add Agent</a>
                </li>
            </ul>
        </li>
          <li class="nav-item">
            <a class="nav-link" href="cab-reports">Reports</a>
        </li>
<!-- 
        <li class="nav-item">
            <a class="nav-link" href="admin-update-password">Update Password</a>
        </li> -->

    </ul>
</li>

                <!-- Menu item -->
               
                <!-- Menu item -->
                <!-- <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="collapse" href="#collapseauthentication" role="button" aria-expanded="false" aria-controls="collapseauthentication">
                        Authentication
                    </a>
                   
                    <ul class="nav collapse flex-column" id="collapseauthentication" data-bs-parent="#navbar-sidebar">
                        <li class="nav-item"> <a class="nav-link" href="sign-up">Sign Up</a></li>
                        <li class="nav-item"> <a class="nav-link" href="admin-sign-in">Sign In</a></li>
                        <li class="nav-item"> <a class="nav-link" href="admin-forgot-password">Forgot Password</a></li>
                        <li class="nav-item"> <a class="nav-link" href="error">Error 404</a></li>
                    </ul>
                </li> -->

                <!-- Title -->
                <!-- <li class="nav-item ms-2 my-2">Documentation</li>

               
                <li class="nav-item"> <a class="nav-link" href="docs/index">Documentation</a></li>

               
                <li class="nav-item"> <a class="nav-link" href="docs/changelog">Changelog</a></li> -->
            </ul>
            <!-- Sidebar menu end -->

            <!-- Sidebar footer START -->
            <div class="d-flex align-items-center justify-content-between text-primary-hover mt-auto p-3">
                <a class="h6 fw-light mb-0 text-body" href="logout" data-bs-toggle="tooltip" data-bs-placement="top" aria-label="Sign out">
                    <i class="fa-solid fa-arrow-right-from-bracket"></i> Log out
                </a>
                <a class="h6 mb-0 text-body" href="admin-settings" data-bs-toggle="tooltip" data-bs-placement="top" aria-label="Settings">
                    <i class="bi bi-gear-fill"></i>
                </a>
            </div>
            <!-- Sidebar footer END -->

        </div>
    </div>
</nav>
<!-- Sidebar END -->