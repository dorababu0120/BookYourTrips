<?php

session_start();

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Admin Social-Offers Details | BookYourTrips</title>
    <!-- Meta Tags -->
    <meta name="author" content="">
    <meta name="description" content="Discover affordable luxury with our unique stay options. Enjoy lavish resorts, spa retreats, exquisite culinary offerings, quick services, and high security. Experience seamless pampering and unmatched safety for an unforgettable holiday.">
    <meta name="keywords" content="Affordable Luxury Stay At Book Your Trips">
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
    <link rel="stylesheet" type="text/css" href="../assets/vendor/choices/css/choices.min.css">
    <link rel="stylesheet" type="text/css" href="../assets/vendor/flatpickr/css/flatpickr.min.css">
    <link rel="stylesheet" type="text/css" href="../assets/vendor/stepper/css/bs-stepper.min.css">
    <link rel="stylesheet" type="text/css" href="../assets/vendor/quill/css/quill.snow.css">
    <link rel="stylesheet" type="text/css" href="../assets/vendor/dropzone/css/dropzone.css">

    <!-- Theme CSS -->
    <link rel="stylesheet" type="text/css" href="../assets/css/style.css">

</head>

<body>

<!-- Header START -->
    <!-- Header START -->
    <header class="navbar-light header-sticky">
           <?php include "admin-sidebar.php" ?>
        <!-- Logo Nav START -->
        <?php include "admin-navbar.php" ?>
        <!-- Logo Nav END -->
    </header>
    <!-- Header END -->

    <!-- **************** MAIN CONTENT START **************** -->
    <main>

        <!-- =======================
Page Banner START -->
        <section class="pb-0">
            <div class="container">
                <div class="row">
                    <div class="col-12 text-center">
                         <h1 class="fs-2 mb-2">Special Offers Details</h1>
                        <!-- <p class="mb-0">Praise effects wish change way and any wanted. Lively use looked latter regard had.</p> -->
                    </div>
                </div>
            </div>
        </section>

    <!-- =======================
Page Banner START -->

    <!-- =======================
Page Banner END -->
    <?php
    include "../db.php";

    if (isset($_GET['specialId'])) {
        $specialid = $_GET['specialId'];

        $sql = "SELECT * FROM special WHERE specialId = '$specialid'";
        $result = mysqli_query($conn, $sql);
        $row = mysqli_fetch_assoc($result);
        $path = "../assets/images/offer/";
    }

    ?>
    <!-- =======================
Steps START -->
    <!-- Room options START -->
<div class="container mt-4" style="margin-left:160px; margin-top:160px;">
<div class="row justify-content-center">

<div class="col-lg-8">

<div class="card shadow">
        <form method="POST" enctype="multipart/form-data">
            <!-- Card body START -->
            <div class="card-body">
                <div class="row g-4">
                    <!-- Room name -->
                    <div class="col-md-6">
                        <label class="form-label">Offer Image</label>
                        <input class="form-control" type="file" name="specialimage" id="image" accept="image/gif, image/jpeg, image/png" disabled>
                        <img src="../assets/images/offer/<?php echo $row['image']; ?>" style="height: 100px; width: auto;" alt="Offer Image" disabled>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Title</label>
                        <input type="text" class="form-control" name="title" placeholder="Enter name" value="<?php echo $row['title']; ?>" disabled>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">About Offer </label>
                        <input type="text" class="form-control" placeholder="Enter name" name="small" value="<?php echo $row['small']; ?>" disabled>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Category</label>
                        <select class="form-select js-choice border-0 z-index-9 bg-transparent" name="category" disabled>
                            <option value="">Select Category</option>
                            <option value="Hotels" <?php if ($row['type'] == 'Hotels') echo 'selected'; ?>>Hotels</option>
                            <option value="car" <?php if ($row['type'] == 'car') echo 'selected'; ?>>Cabs</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Offer Status</label>
                        <select class="form-select js-choice border-0 z-index-9 bg-transparent" name="SpecialStatus" disabled>
                            <option value="">Select Status</option>
                            <option value="Active" <?php if ($row['SpecialStatus'] == 'Active') echo 'selected'; ?>>Active</option>
                            <option value="Inactive" <?php if ($row['SpecialStatus'] == 'Inactive') echo 'selected'; ?>>Inactive</option>
                        </select>
                    </div>

                    <div class="col-6">
                        <!-- <a href="#" class="btn btn-sm btn-primary-soft mb-0"><i class="bi bi-plus-circle me-2"></i>Add New Room</a> -->
                        <a href="hotel-special-offers" name="UpdateOffer" class="btn btn-md btn-primary mb-0">Back</a>
                        <a href="hotel-special-offer-update?specialId=<?php echo $specialid?>" name="UpdateOffer" class="btn btn-md btn-primary mb-0">Update</a>

                    </div>
                </div>
            </div>
            <!-- Card body END -->
        </form>

    </div>
    <!-- Room options END -->
    <!-- =======================
Steps END -->
    <style>
        .form-label {
            margin-bottom: 0.5rem;
            font-weight: 400;
            color: var(--bs-gray-500);
            padding-left: 5px;
        }
    </style>
</main>
<!-- **************** MAIN CONTENT END **************** -->

<!-- =======================
Footer START -->

<!-- =======================
Footer END -->

<!-- Back to top -->
<div class="back-top"></div>

<!-- Bootstrap JS -->
<script src="../assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js"></script>

<!-- Vendors -->
<script src="../assets/vendor/choices/js/choices.min.js"></script>
<script src="../assets/vendor/flatpickr/js/flatpickr.min.js"></script>
<script src="../assets/vendor/stepper/js/bs-stepper.min.js"></script>
<script src="../assets/vendor/quill/js/quill.min.js"></script>
<script src="../assets/vendor/dropzone/js/dropzone.js"></script>

<!-- ThemeFunctions -->
<script src="../assets/js/functions.js"></script>

</body>


</html>