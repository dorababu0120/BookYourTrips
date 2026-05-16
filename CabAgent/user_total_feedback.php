<?php
session_start();
include('../db.php');

if (!isset($_SESSION['agent_id'])) {
    header("Location: ../agentssignin");
    exit();
}

if (isset($_SESSION['agent_id'])) {
    $agent_id = $_SESSION['agent_id'];

    $sql = "SELECT * FROM driver WHERE id = '$agent_id'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $fname = $row['FirstName'];
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <title>Booking -</title>

    <!-- Meta Tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="author" content="">
    <meta name="description" content="View all your feedback at a glance. Keep track of your total feedback, manage preferences, and stay organized for an improved service experience.">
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

        <!-- Logo Nav START -->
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
                <!--                <div class="row">
                    <div class="col-12">
                        <h1 class="fs-4 mb-0"><i class="bi bi-house-door fa-fw me-1"></i>Dashboard</h1>
                    </div>
                </div>-->
                <!-- Title END -->

                <!-- Counter START -->
                <div class="row g-4">
                    <!-- Counter item -->
                    <div class="col-sm-6 col-xl-3">
                        <!--                        <div class="card card-body border">
                            <div class="d-flex align-items-center">-->
                        <!-- Icon -->
                        <!--                                <div class="icon-xl bg-success rounded-3 text-white">
                                    <i class="bi bi-journals"></i>
                                </div>-->
                        <!-- =================================Php Start================================== -->
                        <!-- <php
                        include "../db.php";

                        if (isset($_GET['TotalBookinId'])) {

                            $historyid = $_GET['TotalBookinId'];

                            $sql = "SELECT bd.*, fb.*, cn.*FROM billing_details bd JOIN feedback fb ON bd.user_register_id = fb.RegisterId
        LEFT JOIN cancel cn ON bd.id = cn.bookingId WHERE bd.user_register_id  = '$historyid'";
                            $result = $conn->query($sql);

                            if ($result->num_rows > 0) {
                                $row = $result->fetch_assoc();
                            }

                            $conn->close();
                        }
                        ?> -->

                        <!-- =================================Php End================================== -->
                    </div>
                </div>

                <!-- Booking table START -->
                <div class="row">
                    <div class="col-12">
                        <div class="card border">
                            <!-- Card header START -->
                            <div class="card-header border-bottom">
                                <h5 class="card-header-title">User Feedback History</h5>
                            </div>
                            <!-- Card header END -->

                            <!-- Card body START -->
                            <div class="card-body">
                                <!-- Search and select START -->
                                <div class="row g-3 align-items-center justify-content-between mb-3">
                                    <!-- Search -->
                                    <div class="col-md-8">
                                        <form class="rounded position-relative">
                                            <input class="form-control pe-5" type="search" placeholder="Search" aria-label="Search" id="searchInput">
                                            <button class="btn border-0 px-3 py-0 position-absolute top-50 end-0 translate-middle-y" type="submit"><i class="fas fa-search fs-6"></i></button>
                                        </form>
                                    </div>

                                    <!-- Select option -->
                                    <div class="col-md-3">
                                        <!-- Short by filter -->
                                        <!-- <form>
                                            <select class="form-select js-choice" aria-label=".form-select-sm">
                                                <option value="">Sort by</option>
                                                <option>Full Paymeny</option>
                                                <option>Half payment</option>
                                                <option>Payment Status Unknown</option>
                                            </select>
                                        </form> -->
                                    </div>
                                </div>
                                <!-- Search and select END -->

                                <!-- Hotel room list START -->
                                <div class="table-responsive border-0">

                                    <?php

                                    include('../db.php');

                                   if (isset($_GET['booking_id'])) {
                                       $feedbackId = $_GET['booking_id'];

                                        $sql = "SELECT f.*, r.*, c.*, c.CarName AS models, c.company AS company,r.image AS uimage,r.userid AS registerId
        FROM feedback f
        JOIN cabs c ON f.CabId = c.cabid
        JOIN register r ON f.RegisterId = r.userid         
        WHERE f.BookingId = $feedbackId";

                                        $result = mysqli_query($conn, $sql);

                                        if (
                                            $result && mysqli_num_rows($result) > 0
                                        ) {
                                            while ($row = mysqli_fetch_assoc($result)) {
                                                $UserId = $row['registerId'];
                                                $fullName = $row['firstname'] . " " . $row['lastname'];
                                                $country = $row['country'];
                                                $rating = $row['Rating'];
                                                $camodel = $row['models'];
                                                $suggestion = $row['QuestionTen'];
                                                $avatar = isset($row['uimage']) ? '../assets/images/user/' . $row['uimage'] : '../assets/images/user/Profile.png';

                                                // --------secons display-------------
                                                $timestamp = strtotime($row['feedbackDate']);
                                                $datetime = new DateTime("@$timestamp");
                                                $now = new DateTime();
                                                $interval = $now->diff($datetime);
                                                // ---------secons display------------
                                                echo '<!-- Card body START -->
<div class="card-body">
    <div class="bg-light rounded p-3">
        <!-- Review item START -->
        <div class="d-sm-flex justify-content-between">
            <!-- Avatar image -->
            <div class="d-sm-flex align-items-center mb-3">
                <img class="avatar avatar-md rounded-circle float-start me-3" src="' . $avatar . '" alt="avatar">
                <!-- Title -->
                <div>
                    <h6 class="m-0">' . $fullName . '</h6>
                    <span class="me-3 small">' . $interval->format('%a days ago') . '</span>
                </div>
            </div>';
                                                echo '<!-- Review star -->
<ul class="list-inline mb-2 mb-sm-0">';
                                                for ($i = 0; $i < $rating; $i++) {
                                                    echo '<li class="list-inline-item me-0"><i class="fas fa-star text-warning"></i></li>';
                                                }
                                                for ($i = $rating; $i < 5; $i++) {
                                                    echo '<li class="list-inline-item me-0"><i class="far fa-star text-warning"></i></li>';
                                                }
                                                echo '</ul>

        </div>';

                                                echo ' <!-- Content -->
        <h6 class="fw-normal"><span class="text-body">Review on Vehicle:</span> ' . $row['company'] . " " . $camodel . '</h6>
        <p>' . $suggestion . ' </p>

        <!-- Image -->
        <div class="row g-4">
            <div class="col-4 col-sm-3 col-lg-2">
                <a href="assets/images/category/hotel/4by3/07.jpg" data-glightbox data-gallery="gallery">
                    <img src="assets/images/category/hotel/4by3/07.jpg" class="rounded" alt="">
                </a>
            </div>
            <div class="col-4 col-sm-3 col-lg-2">
                <a href="assets/images/category/hotel/4by3/08.jpg" data-glightbox data-gallery="gallery">
                    <img src="assets/images/category/hotel/4by3/08.jpg" class="rounded" alt="">
                </a>
            </div>
        </div>

        
    </div>

    <hr> <!-- Divider -->


    <!-- Review item END -->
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
                                            <li class="page-item active"><a class="page-link" href="#">1</a></li>
                                            <li class="page-item "><a class="page-link" href="#">2</a></li>
                                            <li class="page-item disabled"><a class="page-link" href="#">..</a></li>
                                            <li class="page-item"><a class="page-link" href="#">15</a></li>
                                            <li class="page-item">
                                                <a class="page-link" href="#">Next</a>
                                            </li>
                                        </ul>
                                    </nav>
                                </div>
                            </div>
                            <!-- Card footer END -->';
                                            }
                                        } else {
                                            echo "No Feedback.";
                                        }
                                        mysqli_close($conn);
                                    } else {
                                        echo "Driver ID not provided.";
                                    }
                                    ?>




                                </div>
                                <!-- Hotel room list END -->
                            </div>
                            <!-- Card body END -->

                            <!-- Card footer START -->
                            <div class="card-footer pt-0">
                                <!-- Pagination and content -->
                                <!-- <div class="d-sm-flex justify-content-sm-between align-items-sm-center">
                                   
                                    <p id="entry-info" class="mb-sm-0 text-center text-sm-start">Showing <?php echo min(($recordsPerPage * ($page - 1)) + 1, $totalRecords); ?> to <?php echo min($recordsPerPage * $page, $totalRecords); ?> of <?php echo $totalRecords; ?> entries</p>
                                    
                                    <nav class="mb-sm-0 d-flex justify-content-center" aria-label="navigation">
                                        <ul class="pagination pagination-sm pagination-primary-soft mb-0" id="pagination">
                                            <li class="page-item <?php echo ($page == 1) ? 'disabled' : ''; ?>" id="prev">
                                                <a class="page-link" href="<?php echo ($page > 1) ? '?page=' . ($page - 1) : '#'; ?>" tabindex="-1">Prev</a>
                                            </li>
                                            <?php for ($i = 1; $i <= $totalPages; $i++) : ?>
                                                <li class="page-item <?php echo ($page == $i) ? 'active' : ''; ?>">
                                                    <a class="page-link" href="?page=<?php echo $i; ?>" data-page="<?php echo $i; ?>"><?php echo $i; ?></a>
                                                </li>
                                            <?php endfor; ?>
                                            <li class="page-item <?php echo ($page == $totalPages) ? 'disabled' : ''; ?>" id="next">
                                                <a class="page-link" href="<?php echo ($page < $totalPages) ? '?page=' . ($page + 1) : '#'; ?>">Next</a>
                                            </li>
                                        </ul>
                                    </nav>
                                </div> -->
                            </div>
                            <!-- Card footer END -->
                        </div>
                    </div>
                </div>
                <!-- Booking table END -->


            </div>
        </section>


    </main>
    <!-- **************** MAIN CONTENT END **************** -->

    <!-- =======================
Footer START -->
    <?php include "agent_f.php" ?>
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

</body>


</html>