<?php

session_start();
$imageUpdated = true;
if (isset($_SESSION['user_id'])) {
    include "db.php";

    $user_id = $_SESSION['user_id'];

    $sql = "SELECT * FROM register WHERE userid = '$user_id'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $image = $row['image'];
        $fname = $row['firstname'];
        $lastname = $row['lastname'];
        $email = $row['email'];
        $displayName = $fname ? $fname : substr($email, 0, 4);
        $dob = $row['dob'];
        $mobile = $row['mobile'];
        $location = $row['location'];
        $country = $row['country'];
        $state = $row['state']; 
        $gender = $row['gender'];
        // $aboutinfo = $row['aboutinfo'];
        $_SESSION["useremail"]=$email;
        $displayName = $fname ? $fname : substr($email, 0, 4);
        $file_path = "assets/images/user/" . $image;
    }

    $conn->close();
}
?>
<!-- <php

include "db.php";

function isValidDOB($dob) {
    $dateOfBirth = new DateTime($dob);
    $today = new DateTime();
    $age = $today->diff($dateOfBirth)->y;
    return $age >= 15;
}

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login');  // Redirect to login page
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch user data
$query = "SELECT * FROM register WHERE id = '$user_id'";
$result = mysqli_query($conn, $query);

if (!$result) {
    echo "<script>alert('Error fetching user data.');</script>";
    exit();
}

$row = mysqli_fetch_assoc($result);
mysqli_free_result($result);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fname = mysqli_real_escape_string($conn, $_POST['firstname']);
    $lastname = mysqli_real_escape_string($conn, $_POST['lastname']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $mobile = mysqli_real_escape_string($conn, $_POST['mobile']);
    $dob = $_POST['dob'];
    $gender = $_POST['gender'];
    $aboutinfo = mysqli_real_escape_string($conn, $_POST['aboutinfo']);
    $location = mysqli_real_escape_string($conn, $_POST['location']);
    $country = mysqli_real_escape_string($conn, $_POST['country']);

    if (!isValidDOB($dob)) {
        echo "<script>alert('You must be at least 15 years old to register.'); window.location.href = 'profile';</script>";
        exit();
    }

    $UploadedFileName = $row['image']; // Default to existing image

    if (isset($_FILES['userImage']) && $_FILES['userImage']['error'] === UPLOAD_ERR_OK) {
        $upload_directory = "assets/images/user/";
        $UploadedFileName = $_FILES['userImage']['name'];
        $UploadedFileName = basename($UploadedFileName);
        $TargetPath = $upload_directory . $UploadedFileName;

        if (!file_exists($upload_directory)) {
            mkdir($upload_directory, 0777, true);
        }

        if (move_uploaded_file($_FILES['userImage']['tmp_name'], $TargetPath)) {
            // File uploaded successfully
        } else {
            $UploadedFileName = $row['image']; // If upload fails, use old image
        }
    }

    $updateQuery = "UPDATE register SET image='$UploadedFileName', firstname='$fname', lastname='$lastname', email='$email', mobile='$mobile', dob='$dob', gender='$gender', aboutinfo='$aboutinfo', location='$location', country='$country' WHERE id='$user_id'";

    if (mysqli_query($conn, $updateQuery)) {
        echo "<script>alert('Updated successfully.'); window.location.href='profile';</script>";
    } else {
        echo "Error updating record: " . mysqli_error($conn);
    }
}

mysqli_close($conn);
?> -->

<?php

include "db.php";

function isValidDOB($dob)
{
    $dateOfBirth = new DateTime($dob);
    $today = new DateTime();
    $age = $today->diff($dateOfBirth)->y;
    return $age >= 15;
}

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login');
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch user data
$query = "SELECT * FROM register WHERE userid = '$user_id'";
$result = mysqli_query($conn, $query);

if (!$result) {
    $_SESSION['toast'] = "Error fetching user data.";
    $_SESSION['toast_type'] = "error";
    header("Location: profile");
    exit();
}

$row = mysqli_fetch_assoc($result);
mysqli_free_result($result);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $fname = mysqli_real_escape_string($conn, $_POST['firstname']);
    $lastname = mysqli_real_escape_string($conn, $_POST['lastname']);
    $mobile = mysqli_real_escape_string($conn, $_POST['mobile']);
    $dob = $_POST['dob'];
    $gender = $_POST['gender'];
    $location = mysqli_real_escape_string($conn, $_POST['location']);
    $country = mysqli_real_escape_string($conn, $_POST['country']);
    $state = mysqli_real_escape_string($conn, $_POST['state']);

    // DOB Validation
    if (!isValidDOB($dob)) {
        $_SESSION['toast'] = "You must be at least 15 years old to register.";
        $_SESSION['toast_type'] = "error";
        header("Location: profile");
        exit();
    }

    // Mobile check
    $mobileCheckQuery = "SELECT * FROM register WHERE mobile = '$mobile' AND userid != '$user_id'";
    $mobileCheckResult = mysqli_query($conn, $mobileCheckQuery);

    if (mysqli_num_rows($mobileCheckResult) > 0) {
        $_SESSION['toast'] = "This mobile number is already registered.";
        $_SESSION['toast_type'] = "error";
        header("Location: profile");
        exit();
    }

    mysqli_free_result($mobileCheckResult);

    $UploadedFileName = $row['image'];

    // Image Upload
    if (isset($_FILES['userImage']) && $_FILES['userImage']['error'] === UPLOAD_ERR_OK) {

        $upload_directory = "assets/images/user/";

        $fileName = $_FILES['userImage']['name'];
        $fileTmp = $_FILES['userImage']['tmp_name'];
        $fileSize = $_FILES['userImage']['size'];

        $allowedTypes = ['jpg','jpeg','png','webp'];
        $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        // Format check
        if(!in_array($fileExt,$allowedTypes)){
            $_SESSION['toast'] = "Only JPG, JPEG, PNG, WEBP images allowed";
            $_SESSION['toast_type'] = "error";
            header("Location: profile");
            exit();
        }

        // Size check
        if($fileSize > 2*1024*1024){
            $_SESSION['toast'] = "Image size must be less than 2MB";
            $_SESSION['toast_type'] = "error";
            header("Location: profile");
            exit();
        }

        $UploadedFileName = time() . "_" . basename($fileName);
        $TargetPath = $upload_directory . $UploadedFileName;

        if (!file_exists($upload_directory)) {
            mkdir($upload_directory, 0777, true);
        }

        if (!move_uploaded_file($fileTmp, $TargetPath)) {
            $UploadedFileName = $row['image'];
        }
    }

    // Update Query
    $updateQuery = "UPDATE register SET 
        image='$UploadedFileName',
        firstname='$fname',
        lastname='$lastname',
        mobile='$mobile',
        dob='$dob',
        gender='$gender',
        location='$location',
        country='$country',
        state='$state'
        WHERE userid='$user_id'";

    if (mysqli_query($conn, $updateQuery)) {

      $_SESSION['toast'] = "Profile updated successfully";
$_SESSION['toast_type'] = "success";
header("Location: profile");
exit();

    } else {
        $_SESSION['toast'] = "Error updating record";
        $_SESSION['toast_type'] = "";
        header("Location: profile");
        exit();
    }
}

mysqli_close($conn);
?>


<!DOCTYPE html>
<html lang="en">


<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Profile | BookYourTrips</title>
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
    <link rel="shortcut icon" href="assets/images/image_bookyourtrips_logo.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">


    <!-- Google Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com/">
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&amp;family=Poppins:wght@400;500;700&amp;display=swap">

    <!-- Plugins CSS -->
    <link rel="stylesheet" type="text/css" href="assets/vendor/font-awesome/css/all.min.css">
    <link rel="stylesheet" type="text/css" href="assets/vendor/bootstrap-icons/bootstrap-icons.css">
    <link rel="stylesheet" type="text/css" href="assets/vendor/tiny-slider/tiny-slider.css">
    <link rel="stylesheet" type="text/css" href="assets/vendor/glightbox/css/glightbox.css">
    <link rel="stylesheet" type="text/css" href="assets/vendor/flatpickr/css/flatpickr.min.css">
    <link rel="stylesheet" type="text/css" href="assets/vendor/choices/css/choices.min.css">
    <link rel="stylesheet" type="text/css" href="assets/vendor/nouislider/nouislider.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">


    <!-- Theme CSS -->
    <link rel="stylesheet" type="text/css" href="assets/css/style.css">

</head>
<style>
   
    .options {
        margin-bottom: 3px;
        border-bottom: 1px solid grey;
        background-color: red;

    }

    .ms-0 {
        margin-left: 19px !important;
    }

    .micon {
        min-width: 40px;
        width: 40px;
        height: 40px;
        color: #888ef1
    }

    .heading {
        font-size: 13px;
        font-weight: 600;
    }

    .para {
        font-size: 11px;
        font-weight: 500;
    }

    .tns-nav [data-nav] {
        display: none;
    }

    .tns-controls [data-controls=next] {
        right: 0;
        display: none;
    }
    /* .choices__list--dropdown {
    max-height: 540px !important;
    overflow-y: auto;
} */
    .choices__list--dropdown .choices__item {
    color: #000 !important;
    font-weight: 500;
}

.choices__inner {
    color: #000 !important;
}
   
</style>

<body class="has-navbar-mobile">
    <!-- Header START -->
    <header class="navbar-light header-sticky">
        <!-- Logo Nav START -->
        <nav class="navbar navbar-expand-xl">
            <div class="container">
                <!-- Logo START -->
                <a class="navbar-brand" href="index">
                    <img class="light-mode-item navbar-brand-item" src="assets/images/image_bookyourtrips_logo.png" alt="logo" style="margin-top:-10px;">
                    <img class="dark-mode-item navbar-brand-item" src="assets/images/image_bookyourtrips_logo.png" alt="logo">

                </a>
                <!-- Logo END -->
                <!-- Nav category menu START -->
                <div class="navbar-collapse collapse" id="navbarCategoryCollapse">
                    <ul class="navbar-nav navbar-nav-scroll nav-pills-primary-soft text-center  p-2 p-xl-0">
                        <!-- Nav item Hotel -->
                        <li class="nav-item"> <a class="nav-link " href="index"><i class="fa-solid fa-hotel me-2"></i>Hotel</a> </li>

                        <!-- Nav item Flight -->
                        <li class="nav-item"><a class=" nav-link" href="flight"><i class="fa-solid fa-plane me-2"></i>Flight</a> </li>

                        <!-- Nav item Tour -->
                        <li class="nav-item"> <a class="nav-link" href="tour"><i class="fa-solid fa-globe-americas me-2"></i>Tour</a> </li>

                        <!-- Nav item Cabs -->
                        <li class="nav-item"> <a class="nav-link" href="cab"><i class="fa-solid fa-car me-2"></i>Cab</a></li>
                         <li class="nav-item"><a class="nav-link " href="about"><i class="fa-solid fa-circle-info me-2"></i>AboutUs</a>
                    </li>
                        <li class="nav-item dropdown dropdown-fullwidth">
                            <a class="nav-link dropdown-toggle" href="#" id="hotelMenu" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Find a Cab</a>

                            <div class="dropdown-menu" aria-labelledby="hotelMenu">
                                <div class="container">
                                    <div class="row g-4 justify-content-between p-lg-3">
                                        <!-- Destination -->
                                        <div class="col-lg-5">
                                            <h6 class="mb-3"><i class="bi bi-pin-map-fill text-primary me-2"></i>Destination</h6>
                                            <hr class="my-2">
                                            <div class="row">
                                                <div class="col-lg-6">
                                                    <ul class="list-unstyled">
                                                        <li> <a class="dropdown-item" href="#">New York</a> </li>
                                                        <li> <a class="dropdown-item" href="#">California</a> </li>
                                                        <li> <a class="dropdown-item" href="#">New Jersey</a> </li>
                                                        <li> <a class="dropdown-item" href="#">Canada</a> </li>
                                                        <li> <a class="dropdown-item" href="#">Las vegas</a> </li>
                                                    </ul>
                                                </div>

                                                <div class="col-lg-6">
                                                    <ul class="list-unstyled">
                                                        <li> <a class="dropdown-item" href="#">London</a> </li>
                                                        <li> <a class="dropdown-item" href="#">Singapore</a> </li>
                                                        <li> <a class="dropdown-item" href="#">Malaysia</a> </li>
                                                        <li> <a class="dropdown-item" href="#">manhattan</a> </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Cab Type -->
                                        <div class="col-lg-3">
                                            <h6 class="mb-3"><i class="bi bi-list-ul text-primary me-2"></i>Cab Type</h6>
                                            <hr class="my-2">
                                            <ul class="list-unstyled">
                                                <li> <a class="dropdown-item" href="#">Sedan</a> </li>
                                                <li> <a class="dropdown-item" href="#">Micro</a> </li>
                                                <li> <a class="dropdown-item" href="#">CUV</a> </li>
                                                <li> <a class="dropdown-item" href="#">SUV</a> </li>
                                                <li> <a class="dropdown-item" href="#">Coupe</a> </li>
                                            </ul>
                                        </div>

                                        <!-- Category -->
                                        <div class="col-lg-3">
                                            <h6 class="mb-3"><i class="bi bi-grid-3x3-gap text-primary me-2"></i>Category</h6>
                                            <hr class="my-2">
                                            <ul class="list-unstyled">
                                                <li> <a class="dropdown-item" href="#"><i class="fa-solid fa-car fa-fw me-2"></i>One Way</a> </li>
                                                <li> <a class="dropdown-item" href="#"><i class="fa-solid fa-car fa-fw me-2"></i>Round Trip</a> </li>
                                                <li> <a class="dropdown-item" href="#"><i class="fa-solid fa-car fa-fw me-2"></i>Airport From</a> </li>
                                                <li> <a class="dropdown-item" href="#"><i class="fa-solid fa-car fa-fw me-2"></i>Airport To</a> </li>
                                                <li> <a class="dropdown-item" href="#"><i class="fa-solid fa-car fa-fw me-2"></i>Hourly</a> </li>

                                            </ul>
                                        </div>

                                        <!-- Action box -->
                                        <?php
                                        if (!isset($_SESSION['user_id'])) {
                                            echo '<div class="col-12">
            <div class="card overflow-hidden" style="background-image:url(assets/images/bg/05.jpg); background-position: center left; background-size: cover;">
                <div class="bg-overlay bg-dark opacity-5"></div>
                <div class="card-body d-lg-flex justify-content-between align-items-center position-relative z-index-9">
                    <!-- Meta -->
                    <div class="mb-3 mb-lg-0">
                        <h5 class="text-white">Enjoy Great Times with us</h5>
                        <ul class="list-inline">
                            <li class="list-inline-item text-white me-2"> <i class="bi bi-patch-check-fill me-1"></i>Get 1000 bonus points on every stay</li>
                            <li class="list-inline-item text-white me-2"> <i class="bi bi-patch-check-fill me-1"></i>Earn through Dec 15</li>
                            <li class="list-inline-item text-white"> <i class="bi bi-patch-check-fill me-1"></i>Redeem for free night and more</li>
                        </ul>
                    </div>
                    <!-- Button -->
                     <a href="sign-up" class="btn btn-white mb-0">Register Now</a>
                </div>
            </div>
        </div>';
                                        }
                                        ?>
                                    </div>
                                </div>
                            </div>
                        </li>

                        <?php
                        if (isset($_SESSION['user_id'])) {
                        } else {
                            echo '
                            <li class="nav-item"> <a class="nav-link" href="agentssignin">Listings</a></li>';
                            }
                            ?>
                        <li class="nav-item"> <a class="nav-link" href="contact"></i>Contact us</a> </li>
                    </ul>


                </div>

                <!-- Nav category menu END -->
                <!-- Responsive navbar toggler -->
                <!-- <button class="navbar-toggler ms-auto ms-sm-0 p-0 p-sm-2" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse" aria-controls="navbarCollapse" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-animation">
                        <span></span>
                        <span></span>
                        <span></span>
                    </span>
                    <span class="d-none d-sm-inline-block small">Menu</span>
                </button> -->

                <!-- Responsive category toggler -->
                <button class="navbar-toggler ms-sm-auto mx-3 me-md-0 p-0 p-sm-2" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCategoryCollapse" aria-controls="navbarCategoryCollapse" aria-expanded="false" aria-label="Toggle navigation">
                    <i class="bi bi-grid-3x3-gap-fill fa-fw"></i><span class="d-none d-sm-inline-block small">Category</span>
                </button>

                <!-- Main navbar START -->
                <div class="navbar-collapse collapse" id="navbarCollapse">
                    <ul class="navbar-nav navbar-nav-scroll me-auto">

                        <!-- Nav item Listing -->

                        <!-- <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="listingMenu" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Listings</a>
                        <ul class="dropdown-menu" aria-labelledby="listingMenu"> -->

                        <!-- Dropdown submenu -->

                        <!-- <li class="dropdown-submenu dropend">
                                <a class="dropdown-item dropdown-toggle" href="#">Hotel</a>
                                <ul class="dropdown-menu" data-bs-popper="none">
                                    <li> <a class="dropdown-item" href="index">Hotel Home</a></li>
                                    <li> <a class="dropdown-item" href="index-hotel-chain">Hotel Chain</a></li>
                                    <li> <a class="dropdown-item" href="index-resort">Hotel Resort</a></li>
                                    <li> <a class="dropdown-item" href="hotel-grid">Hotel Grid</a></li>
                                    <li> <a class="dropdown-item" href="hotel-list">Hotel List</a></li>
                                    <li> <a class="dropdown-item" href="hotel-detail">Hotel Detail</a></li>
                                    <li> <a class="dropdown-item" href="room-detail">Room Detail</a></li>
                                    <li> <a class="dropdown-item" href="hotel-booking">Hotel Booking</a></li>
                                </ul>
                            </li> -->

                        <!-- Dropdown submenu -->

                        <!-- <li class="dropdown-submenu dropend">
                                <a class="dropdown-item dropdown-toggle" href="#">Flight</a>
                                <ul class="dropdown-menu" data-bs-popper="none">
                                    <li> <a class="dropdown-item" href="">Flight Home</a></li>
                                    <li> <a class="dropdown-item" href="flight-list">Flight List</a></li>
                                    <li> <a class="dropdown-item" href="flight-detail">Flight Detail</a></li>
                                    <li> <a class="dropdown-item" href="flight-booking">Flight Booking</a></li>
                                </ul>
                            </li> -->

                        <!-- Dropdown submenu -->

                        <!-- <li class="dropdown-submenu dropend">
                                <a class="dropdown-item dropdown-toggle" href="#">Tour</a>
                                <ul class="dropdown-menu" data-bs-popper="none">
                                    <li> <a class="dropdown-item" href="">Tour Home</a></li>
                                    <li> <a class="dropdown-item" href="tour-grid">Tour Grid</a></li>
                                    <li> <a class="dropdown-item" href="tour-detail">Tour Detail</a></li>
                                    <li> <a class="dropdown-item" href="tour-booking">Tour Booking</a></li>
                                </ul>
                            </li> -->

                        <!-- Dropdown submenu -->

                        <!-- <li class="dropdown-submenu dropend">
                                <a class="dropdown-item dropdown-toggle" href="#">Cab</a>
                                <ul class="dropdown-menu" data-bs-popper="none">
                                    <li> <a class="dropdown-item" href="Cab">Cab Home</a></li>
                                    <li> <a class="dropdown-item" href="cab-list">Cab List</a></li>
                                    <li> <a class="dropdown-item" href="cab-detail">Cab Detail</a></li>
                                    <li> <a class="dropdown-item" href="cab-booking">Cab Booking</a></li>
                                </ul>
                            </li> -->

                        <!-- Dropdown submenu -->

                        <!-- <li class="dropdown-submenu dropend">
                                <a class="dropdown-item dropdown-toggle" href="#">Directory</a>
                                <ul class="dropdown-menu" data-bs-popper="none">
                                    <li> <a class="dropdown-item" href="index-directory">Directory Home</a></li>
                                    <li> <a class="dropdown-item" href="directory-detail">Directory Detail</a></li>
                                </ul>
                            </li> -->

                        <!-- Dropdown submenu -->

                        <!-- <li class="dropdown-submenu dropend">
                                <a class="dropdown-item dropdown-toggle" href="#">Add Listing</a>
                                <ul class="dropdown-menu" data-bs-popper="none">
                                    <li> <a class="dropdown-item" href="join-us">Join us</a></li>
                                    <li> <a class="dropdown-item" href="add-listing">Add Listing</a></li>
                                    <li> <a class="dropdown-item" href="add-listing-minimal">Add Listing Minimal</a></li>
                                    <li> <a class="dropdown-item" href="listing-added">Listing Added</a></li>
                                </ul>
                            </li> -->

                        <!-- Dropdown submenu -->

                        <!-- <li class="dropdown-submenu dropend">
                                <a class="dropdown-item dropdown-toggle" href="#">Hero</a>
                                <ul class="dropdown-menu" data-bs-popper="none">
                                    <li> <a class="dropdown-item" href="hero-inline-form">Hero Inline Form</a></li>
                                    <li> <a class="dropdown-item" href="hero-multiple-search">Hero Multiple Search</a></li>
                                    <li> <a class="dropdown-item" href="hero-image-gallery">Hero Image Gallery</a></li>
                                    <li> <a class="dropdown-item" href="hero-split">Hero Split</a></li>
                                </ul>
                            </li>

                            <li> <a class="dropdown-item" href="booking-confirm">Booking Confirmed</a></li>
                            <li> <a class="dropdown-item" href="compare-listing">Compare Listing</a></li>
                            <li> <a class="dropdown-item" href="Offer-detail">Offer Detail</a></li>
                        </ul>
                    </li> -->

                        <!-- Nav item Pages -->

                        <!-- <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="pagesMenu" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Pages</a>
                        <ul class="dropdown-menu" aria-labelledby="pagesMenu">

                            <li> <a class="dropdown-item" href="about">About</a></li>
                            <li> <a class="dropdown-item" href="contact">Contact</a></li>
                            <li> <a class="dropdown-item" href="contact-2">Contact 2</a></li>
                            <li> <a class="dropdown-item" href="team">Our Team</a></li> -->

                        <!-- Dropdown submenu -->

                        <!-- <li class="dropdown-submenu dropend">
                                <a class="dropdown-item dropdown-toggle" href="#">Authentication</a>
                                <ul class="dropdown-menu" data-bs-popper="none">
                                    <li> <a class="dropdown-item" href="sign-in">Sign In</a></li>
                                    <li> <a class="dropdown-item" href="sign-up">Sign Up</a></li>
                                    <li> <a class="dropdown-item" href="forgot-password">Forgot Password</a></li>
                                    <li> <a class="dropdown-item" href="two-factor-auth">Two factor authentication</a></li>
                                </ul>
                            </li> -->

                        <!-- Dropdown submenu -->

                        <!-- <li class="dropdown-submenu dropend">
                                <a class="dropdown-item dropdown-toggle" href="#">Blog</a>
                                <ul class="dropdown-menu" data-bs-popper="none">
                                    <li> <a class="dropdown-item" href="blog">Blog</a></li>
                                    <li> <a class="dropdown-item" href="blog-detail">Blog Detail</a></li>
                                </ul>
                            </li> -->

                        <!-- Dropdown submenu -->

                        <!-- <li class="dropdown-submenu dropend">
                                <a class="dropdown-item dropdown-toggle" href="#">Help</a>
                                <ul class="dropdown-menu" data-bs-popper="none">
                                    <li> <a class="dropdown-item" href="help-center">Help Center</a></li>
                                    <li> <a class="dropdown-item" href="help-detail">Help Detail</a></li>
                                    <li> <a class="dropdown-item" href="privacy-policy">Privacy Policy</a></li>
                                    <li> <a class="dropdown-item" href="terms-of-service">Terms of Service</a></li>
                                </ul>
                            </li>

                            <li> <a class="dropdown-item" href="pricing">Pricing</a></li>
                            <li> <a class="dropdown-item" href="faq">FAQs</a></li>
                            <li> <a class="dropdown-item" href="error">Error 404</a></li>
                            <li> <a class="dropdown-item" href="coming-soon">Coming Soon</a></li>
                        </ul>
                    </li> -->

                        <!-- Nav item Account -->

                        <!-- <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="accounntMenu" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Accounts</a>
                        <ul class="dropdown-menu" aria-labelledby="accounntMenu"> -->

                        <!-- Dropdown submenu -->

                        <!-- <li class="dropdown-submenu dropend">
                                <a class="dropdown-item dropdown-toggle" href="#">User Profile</a>
                                <ul class="dropdown-menu" data-bs-popper="none">
                                    <li> <a class="dropdown-item" href="account-profile">My Profile</a> </li>
                                    <li> <a class="dropdown-item" href="account-bookings">My Bookings</a> </li>
                                    <li> <a class="dropdown-item" href="account-travelers">Travelers</a> </li>
                                    <li> <a class="dropdown-item" href="account-payment-details">Payment Details</a> </li>
                                    <li> <a class="dropdown-item" href="account-wishlist">Wishlist</a> </li>
                                    <li> <a class="dropdown-item" href="account-settings">Settings</a> </li>
                                    <li> <a class="dropdown-item" href="account-delete">Delete Profile</a> </li>
                                </ul>
                            </li> -->

                        <!-- Dropdown submenu -->

                        <!-- <li class="dropdown-submenu dropend">
                                <a class="dropdown-item dropdown-toggle" href="#">Agent Dashboard</a>
                                <ul class="dropdown-menu" data-bs-popper="none">
                                    <li> <a class="dropdown-item" href="agent-dashboard">Dashboard</a> </li>
                                    <li> <a class="dropdown-item" href="agent-listings">Listings</a> </li>
                                    <li> <a class="dropdown-item" href="agent-bookings">Bookings</a> </li>
                                    <li> <a class="dropdown-item" href="agent-activities">Activities</a> </li>
                                    <li> <a class="dropdown-item" href="agent-earnings">Earnings</a> </li>
                                    <li> <a class="dropdown-item" href="agent-reviews">Reviews</a> </li>
                                    <li> <a class="dropdown-item" href="agent-settings">Settings</a> </li>
                                </ul>
                            </li>

                            <li> <a class="dropdown-item" href="admin-dashboard">Master Admin</a> </li>
                        </ul>
                    </li> -->

                        <!-- Nav item link-->
                        <!-- <li class="nav-item dropdown">
                        <a class="nav-link" href="#" id="advanceMenu" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="fas fa-ellipsis-h"></i>
                        </a>
                        <ul class="dropdown-menu min-w-auto" data-bs-popper="none">
                            <li>
                                <a class="dropdown-item" href="https://support.webestica.com/" target="_blank">
                                    <i class="text-warning fa-fw bi bi-life-preserver me-2"></i>Support
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="docs/index" target="_blank">
                                    <i class="text-danger fa-fw bi bi-card-text me-2"></i>Documentation
                                </a>
                            </li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li>
                                <a class="dropdown-item" href="rtl/index" target="_blank">
                                    <i class="text-info fa-fw bi bi-toggle-off me-2"></i>RTL demo
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="https://themes.getbootstrap.com/store/webestica/" target="_blank">
                                    <i class="text-success fa-fw bi bi-cloud-download-fill me-2"></i>Buy Booking!
                                </a>
                            </li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li>
                                <a class="dropdown-item" href="docs/alerts" target="_blank">
                                    <i class="text-orange fa-fw bi bi-puzzle-fill me-2"></i>Components
                                </a>
                            </li>
                        </ul>
                    </li> -->
                    </ul>
                </div>
                <!-- Main navbar END -->

                <!-- Nav category menu START -->
                <!-- <div class="navbar-collapse collapse" id="navbarCategoryCollapse">
                <ul class="navbar-nav navbar-nav-scroll nav-pills-primary-soft text-center ms-auto p-2 p-xl-0"> -->
                <!-- Nav item Hotel -->
                <!-- <li class="nav-item"> <a class="nav-link active" href="index"><i class="fa-solid fa-hotel me-2"></i>Hotel</a> </li> -->

                <!-- Nav item Flight -->
                <!-- <li class="nav-item"> <a class="nav-link" href=""><i class="fa-solid fa-plane me-2"></i>Flight</a> </li> -->

                <!-- Nav item Tour -->
                <!-- <li class="nav-item"> <a class="nav-link" href=""><i class="fa-solid fa-globe-americas me-2"></i>Tour</a> </li> -->

                <!-- Nav item Cabs -->
                <!-- <li class="nav-item"> <a class="nav-link" href="Cab"><i class="fa-solid fa-car me-2"></i>Cab</a></li>
                </ul>
            </div> -->
                <!-- Nav category menu END -->

                <!-- Profile and Notification START -->
                <ul class="nav flex-row align-items-center list-unstyled ms-xl-auto">

                    <!-- Notification dropdown START -->

                    
                    <!-- Notification dropdown END -->

                    <!-- Profile dropdown START -->
                    <?php
                    if (isset($_SESSION['user_id'])) {

                        echo '
            <li class="nav-item ms-3 dropdown">
                <!-- Avatar -->
                <a class="avatar avatar-sm p-0" href="#" id="profileDropdown" role="button" data-bs-auto-close="outside" data-bs-display="static" data-bs-toggle="dropdown" aria-expanded="false">
                    ' . (isset($_SESSION['user_id']) && $row['image'] ? '<img class="avatar-img rounded-circle shadow" src="assets/images/user/' . $image . '" alt="user">' : '<img class="avatar-img rounded-circle shadow" src="assets/images/user/Profile.png" alt="user">') . '
                </a>

                <ul class="dropdown-menu dropdown-animation dropdown-menu-end shadow pt-3" aria-labelledby="profileDropdown">
                    <!-- Profile info -->
                    <li class="px-3 mb-3">
                        <div class="d-flex align-items-center">
                            <!-- Avatar -->
                            <div class="avatar me-3" >
                                ' . (isset($_SESSION['user_id']) && $row['image'] ? '<img class="avatar-img rounded-circle shadow" src="assets/images/user/' . $image . '" alt="avatar">' : '<img class="avatar-img rounded-circle shadow" src="assets/images/user/Profile.png" alt="user">') . '
                            </div>
                            <div>
                                <a class="h6 mt-2 mt-sm-0" href="#">' . $displayName . '</a>
                                <p class="small m-0">' . $email . '</p>
                            </div>
                        </div>
                    </li>

                    <!-- Links -->
                    <li><hr class="dropdown-divider"></li>
					<li><a class="dropdown-item" href="profile"><i class="bi bi-person fa-fw me-2"></i>Profile</a></li>
                    <li><a class="dropdown-item" href="hotel-mybookings"><i class="bi bi-bookmark-check fa-fw me-2"></i>My Bookings</a></li>
                    <li><a class="dropdown-item" href="hotel-wishlist"><i class="bi bi-heart fa-fw me-2"></i>My Wishlist</a></li>
                    
                    <li><a class="dropdown-item bg-danger-soft-hover" href="logout"><i class="bi bi-power fa-fw me-2"></i>Sign Out</a></li>
                    <li><hr class="dropdown-divider"></li>

                    <!-- Dark mode options START -->
                   <li>
							<div class="nav-pills-primary-soft theme-icon-active d-flex justify-content-between align-items-center p-2 pb-0">
								<span>Mode:</span>
								<button type="button" class="btn btn-link nav-link text-primary-hover mb-0 p-0" data-bs-theme-value="light" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Light">
									<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-sun fa-fw mode-switch" viewBox="0 0 16 16">
										<path d="M8 11a3 3 0 1 1 0-6 3 3 0 0 1 0 6zm0 1a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM8 0a.5.5 0 0 1 .5.5v2a.5.5 0 0 1-1 0v-2A.5.5 0 0 1 8 0zm0 13a.5.5 0 0 1 .5.5v2a.5.5 0 0 1-1 0v-2A.5.5 0 0 1 8 13zm8-5a.5.5 0 0 1-.5.5h-2a.5.5 0 0 1 0-1h2a.5.5 0 0 1 .5.5zM3 8a.5.5 0 0 1-.5.5h-2a.5.5 0 0 1 0-1h2A.5.5 0 0 1 3 8zm10.657-5.657a.5.5 0 0 1 0 .707l-1.414 1.415a.5.5 0 1 1-.707-.708l1.414-1.414a.5.5 0 0 1 .707 0zm-9.193 9.193a.5.5 0 0 1 0 .707L3.05 13.657a.5.5 0 0 1-.707-.707l1.414-1.414a.5.5 0 0 1 .707 0zm9.193 2.121a.5.5 0 0 1-.707 0l-1.414-1.414a.5.5 0 0 1 .707-.707l1.414 1.414a.5.5 0 0 1 0 .707zM4.464 4.465a.5.5 0 0 1-.707 0L2.343 3.05a.5.5 0 1 1 .707-.707l1.414 1.414a.5.5 0 0 1 0 .708z"/>
										<use href="#"></use>
									</svg>
								</button>
								<button type="button" class="btn btn-link nav-link text-primary-hover mb-0 p-0" data-bs-theme-value="dark" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Dark">
									<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-moon-stars fa-fw mode-switch" viewBox="0 0 16 16">
										<path d="M6 .278a.768.768 0 0 1 .08.858 7.208 7.208 0 0 0-.878 3.46c0 4.021 3.278 7.277 7.318 7.277.527 0 1.04-.055 1.533-.16a.787.787 0 0 1 .81.316.733.733 0 0 1-.031.893A8.349 8.349 0 0 1 8.344 16C3.734 16 0 12.286 0 7.71 0 4.266 2.114 1.312 5.124.06A.752.752 0 0 1 6 .278zM4.858 1.311A7.269 7.269 0 0 0 1.025 7.71c0 4.02 3.279 7.276 7.319 7.276a7.316 7.316 0 0 0 5.205-2.162c-.337.042-.68.063-1.029.063-4.61 0-8.343-3.714-8.343-8.29 0-1.167.242-2.278.681-3.286z"/>
										<path d="M10.794 3.148a.217.217 0 0 1 .412 0l.387 1.162c.173.518.579.924 1.097 1.097l1.162.387a.217.217 0 0 1 0 .412l-1.162.387a1.734 1.734 0 0 0-1.097 1.097l-.387 1.162a.217.217 0 0 1-.412 0l-.387-1.162A1.734 1.734 0 0 0 9.31 6.593l-1.162-.387a.217.217 0 0 1 0-.412l1.162-.387a1.734 1.734 0 0 0 1.097-1.097l.387-1.162zM13.863.099a.145.145 0 0 1 .274 0l.258.774c.115.346.386.617.732.732l.774.258a.145.145 0 0 1 0 .274l-.774.258a1.156 1.156 0 0 0-.732.732l-.258.774a.145.145 0 0 1-.274 0l-.258-.774a1.156 1.156 0 0 0-.732-.732l-.774-.258a.145.145 0 0 1 0-.274l.774-.258c.346-.115.617-.386.732-.732L13.863.1z"/>
										<use href="#"></use>
									</svg>
								</button>
								<button type="button" class="btn btn-link nav-link text-primary-hover mb-0 p-0 active" data-bs-theme-value="auto" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Auto">
									<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-circle-half fa-fw mode-switch" viewBox="0 0 16 16">
										<path d="M8 15A7 7 0 1 0 8 1v14zm0 1A8 8 0 1 1 8 0a8 8 0 0 1 0 16z"/>
										<use href="#"></use>
									</svg>
								</button>
							</div>
							</li>
							<!-- Dark mode options END-->
						</ul>
					</li>';
                    } else {
                        echo '
        <!-- Booking form dropdown START -->
							<div class="nav-item dropdown form-control-bg-light" >
								<!-- Stay button -->
								<a class="btn btn-sm btn-primary mb-0" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false" data-bs-auto-close="outside">
									Sign up/Login <i class="fa-solid fa-angle-down"></i>
								</a>

								<!-- Form START -->
								<div class="dropdown-menu dropdown-animation dropdown-menu-end dropdown-menu-size-m p-0 mt-2" style="width:10px;">
									<!-- Card START -->
									<div class="card">
										<!-- Card header -->
										<div class="card-header border-bottom">
											<h6 class="mb-0">Select Your Login </h6>
										</div>

										<!-- Card body -->
										<div class="card-body">
											<div class="row g-3">
												<!-- Buttons -->
												<div class="col-12 text-start">
												<div class="options">
												<a href="sign-up" class="">												
													<div class="bg-body d-flex rounded-0 p-0t">
					<h3 class="micon"><i class="fa-solid fa-user"></i></h3>
					<div class="ms-0">
						<h1 class="heading">Customer Login</h1>
						<p class="mb-0 para">Login & check bookings</p>
					</div>
				</div></a>	</div>
				<div class="options">
												<a href="sign-up" class="">												
													<div class="bg-body d-flex rounded-0 p-0t">
					<h3 class="micon"><i class="fa-solid fa-suitcase"></i></h3>
					<div class="ms-0">
						<h1 class="heading">Corporate Travel</h1>
						<p class="mb-0 para">Login & corporate account</p>
					</div>
				</div></a>	</div>
				<div class="options">
												<a href="agentssignin" class="">												
													<div class="bg-body d-flex rounded-0 p-0t">
					<h3 class="micon"><i class="fa-solid fa-headset"></i></h3>
					<div class="ms-0">
						<h1 class="heading">Agent Login</h1>
						<p class="mb-0 para">Login your agent account</p>
					</div>
				</div></a>	</div>
				<div class="options">
												<a href="sign-up" class="">												
													<div class="bg-body d-flex rounded-0 p-0t">
					<h3 class="micon"><i class="fa-solid fa-ticket"></i></h3>
					<div class="ms-0 ">
						<h1 class="heading">My Booking</h1>
						<p class="mb-0 para">Manage your booking here</p>
					</div>
				</div></a>	</div>
				
													
													
												</div>
					
											</div>	
										</div>
									</div>
									<!-- Card END -->
								</div>
								<!-- Form END -->
							</div>
							<!-- Booking form dropdown END -->';
                    }
                    ?>
                    <!-- <php include "Notification.php" ?> -->
                    <!-- Profile dropdown END -->
                </ul>
                <!-- Profile and Notification START -->

            </div>
        </nav>
        <!-- Logo Nav END -->
    </header>
    <!-- Header END -->


    <!-- **************** MAIN CONTENT START **************** -->
    <main>

        <!-- =======================
Content START -->
        <section class="pt-3">
            <div class="container">
                <div class="row">

                    <!-- Sidebar START -->
                    <div class="col-lg-4 col-xl-3">
                        <!-- Responsive offcanvas body START -->
                        <div class="offcanvas-lg offcanvas-end" tabindex="-1" id="offcanvasSidebar">
                            <!-- Offcanvas header -->
                            <div class="offcanvas-header justify-content-end pb-2">
                                <button type="button" class="btn-close" data-bs-dismiss="offcanvas" data-bs-target="#offcanvasSidebar" aria-label="Close"></button>
                            </div>

                            <!-- Offcanvas body -->
                            <div class="offcanvas-body p-3 p-lg-0">
                                <div class="card bg-light w-100">

                                    <!-- Edit profile button -->
                                    <!-- <div class="position-absolute top-0 end-0 p-3">
                                    <a href="#" class="text-primary-hover" data-bs-toggle="tooltip" data-bs-title="Edit profile">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                </div> -->

                                    <!-- Card body START -->
                                    <div class="card-body p-3">
                                        <!-- Avatar and content -->
                                        <div class="text-center mb-3">
                                           <label class="position-relative me-4" for="uploadfile-1" style="cursor:pointer;" title="Replace this pic">

<div class="avatar avatar-xl">
<?php $imageSrc = $image ? 'assets/images/user/' . $image : 'assets/images/user/Profile.png'; ?>
<img id="uploadfile-1-preview" class="avatar-img rounded-circle border border-white border-3 shadow" src="<?php echo $imageSrc; ?>" alt="avatar">
</div>

</label>

<!-- <input type="file" id="uploadfile-1" name="userImage" style="display:none;" accept="image/*" onchange="previewFile()"> -->

                                            <h6 class="mb-0" style="margin-right: 20px;"><?php echo $displayName ?></h6>
                                            <a href="" class="text-reset text-primary-hover small" style="margin-right: 20px;"><?php echo $email ?></a>
                                            <hr>
                                        </div>

                                        <!-- Sidebar menu item START -->
                                        <ul class="nav nav-pills-primary-soft flex-column">
                                            <li class="nav-item">
                                                <a class="nav-link active" href="profile"><i class="bi bi-person fa-fw me-2"></i>My Profile</a>
                                            </li>
                                            <li class="nav-item">
												<a class="nav-link" data-bs-toggle="collapse" href="#collapsebooking" role="button" aria-expanded="false" aria-controls="collapsebooking">
													<i class="bi bi-ticket-perforated fa-fw me-2"></i>My Bookings
												</a>
												<!-- Submenu -->
												<ul class="nav collapse flex-column ms-4" id="collapsebooking" data-bs-parent="#navbar-sidebar">
													<li class="nav-item"> <a class="nav-link" href="hotel-mybookings">Hotel Booking </a></li>
													<li class="nav-item"> <a class="nav-link" href="cab-bookings">Cab Booking </a></li>
												</ul>
											</li>
                                            
                                            <!-- <li class="nav-item">
                                            <a class="nav-link" href="account-travelers"><i class="bi bi-people fa-fw me-2"></i>Travelers</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" href="account-payment-details"><i class="bi bi-wallet fa-fw me-2"></i>Payment Details</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" href="account-wishlist"><i class="bi bi-heart fa-fw me-2"></i>Wishlist</a>
                                        </li> -->
                                            <!-- <li class="nav-item">
                                            <a class="nav-link" href="account-settings"><i class="bi bi-gear fa-fw me-2"></i>Settings</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" href="account-delete"><i class="bi bi-trash fa-fw me-2"></i>Delete Profile</a>
                                        </li> -->
                                        <li class="nav-item">
                                            <a class="nav-link " href="hotel-wishlist"><i
                                                        class="bi bi-heart fa-fw me-2"></i>Wishlist</a>
                                        </li>
                                            <li class="nav-item">
                                                <a class="nav-link" href="changepassword"><i class="bi bi-arrow-up-circle fa-fw me-2"></i> Update Password</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link text-danger bg-danger-soft-hover" href="logout"><i class="fas fa-sign-out-alt fa-fw me-2"></i>Sign Out</a>
                                            </li>
                                        </ul>
                                        <!-- Sidebar menu item END -->
                                    </div>
                                    <!-- Card body END -->
                                </div>
                            </div>
                        </div>
                        <!-- Responsive offcanvas body END -->
                    </div>
                    <!-- Sidebar END -->
                    <script>
                       function previewFile() {

    const preview = document.getElementById('uploadfile-1-preview');
    const fileInput = document.getElementById('uploadfile-1');
    const file = fileInput.files[0];
    const reader = new FileReader();

    reader.onloadend = function () {
        preview.src = reader.result;
    };

    if (file) {
        reader.readAsDataURL(file);

        // auto submit form after selecting image
        fileInput.closest("form").submit();
    }

}
                    </script>
                    <!-- Main content START -->
                    <div class="col-lg-8 col-xl-9">

                        <!-- Offcanvas menu button -->
                        <div class="d-grid mb-0 d-lg-none w-100">
                            <button class="btn btn-primary mb-4" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasSidebar" aria-controls="offcanvasSidebar">
                                <i class="fas fa-sliders-h"></i> Menu
                            </button>
                        </div>

                        <div class="vstack gap-4">
                            <!-- Verified message -->
                            <!-- <div class="bg-light rounded p-3"> -->
                            <!-- Progress bar -->
                            <!-- <div class="overflow-hidden">
                                <h6>Complete Your Profile</h6>
                                <div class="progress progress-sm bg-success bg-opacity-10">
                                    <div class="progress-bar bg-success aos" role="progressbar" data-aos="slide-right" data-aos-delay="200" data-aos-duration="1000" data-aos-easing="ease-in-out" style="width: 85%" aria-valuenow="85" aria-valuemin="0" aria-valuemax="100">
                                        <span class="progress-percent-simple h6 fw-light ms-auto">85%</span>
                                    </div>
                                </div>
                                <p class="mb-0">Get the best out of booking by adding the remaining details!</p>
                            </div> -->
                            <!-- Content -->
                            <!-- <div class="bg-body rounded p-3 mt-3">
                                <ul class="list-inline hstack flex-wrap gap-2 justify-content-between mb-0">
                                    <li class="list-inline-item h6 fw-normal mb-0"><a href="#"><i class="bi bi-check-circle-fill text-success me-2"></i>Verified Email</a></li>
                                    <li class="list-inline-item h6 fw-normal mb-0"><a href="#"><i class="bi bi-check-circle-fill text-success me-2"></i>Verified Mobile Number</a></li>
                                    <li class="list-inline-item h6 fw-normal mb-0"><a href="#" class="text-primary"><i class="bi bi-plus-circle-fill me-2"></i>Complete Basic Info</a></li>
                                </ul>
                            </div> -->
                        </div>

                        <!-- Personal info START -->
                        <div class="card border">
                            <!-- Card header -->
                            <div class="card-header border-bottom">
                                <h4 class="card-header-title">Personal Information</h4>
                            </div>

<div class="toast-container position-fixed top-0 start-50 translate-middle-x p-3">
    <div id="liveToast" class="toast align-items-center text-bg-danger border-0">
        <div class="d-flex">
            <div class="toast-body" id="toastMessage"></div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    </div>
</div>
        <script>
function showToast(message, type = "success") {
    var toastEl = document.getElementById('liveToast');
    var toastMsg = document.getElementById('toastMessage');

    toastMsg.innerText = message;

    // 🔥 Remove both first
    toastEl.classList.remove("text-bg-success");
    toastEl.classList.remove("text-bg-danger");

    // ✅ Apply correct color
    if (type === "success") {
        toastEl.classList.add("text-bg-success");
    } else {
        toastEl.classList.add("text-bg-danger");
    }

    var toast = new bootstrap.Toast(toastEl);
    toast.show();

    // 🔁 reload after success
    if (type === "success") {
        setTimeout(() => {
            location.reload();
        }, 2000);
    }
}
</script>
<?php if(isset($_SESSION['toast'])): ?>
<script>
document.addEventListener("DOMContentLoaded", function() {
    showToast("<?= $_SESSION['toast']; ?>", "<?= $_SESSION['toast_type']; ?>");
});
</script>
<?php 
unset($_SESSION['toast']);
unset($_SESSION['toast_type']);
endif; 
?>
<!-- Card body START -->
                            <div class="card-body">
                                <!-- Form START -->
                                <form class="row g-3" name="myform" method="post" onsubmit="return personaldetails()" enctype="multipart/form-data">
                                    <input type="file" id="uploadfile-1" name="userImage" style="display:none;" accept="image/*" onchange="previewFile()">
                                    <!-- Profile photo -->
                                    <div class="col-12">
                                        <!--<label class="form-label">Upload your profile photo<span class="text-danger">*</span></label>-->
                                        <div class="d-flex align-items-center">
                                            <!--												<label class="position-relative me-4" for="uploadfile-1" title="Replace this pic">
<div class="avatar avatar-xl">
     Set the default image initially
    <img id="uploadfile-1-preview" class="avatar-img rounded-circle border border-white border-3 shadow"
         src="assets/images/user/Profile.png" alt="">
</div>
 Hidden file input to trigger the file dialog
<input type="file" id="uploadfile-1" style="display: none;" accept="image/*" onchange="previewFile()">
</label>-->
                                            <!-- Upload button -->
                                            <!--												<label class="btn btn-sm btn-primary-soft mb-0" for="uploadfile-1">Change</label>
                                            <input id="uploadfile-1" class="form-control d-none" type="file">-->
                                        </div>
                                    </div>
                                    <!-- <div class="col-md-6">
										<label class="form-label">Select Image<span class="text-danger">*</span></label>
										<input type="file" class="form-control" name="userImage" value="<?php echo $image ?>" placeholder="">
									</div> -->
                                    <!-- <input type="file" id="uploadfile-1" name=userImage style="display: none;" accept="image/*" onchange="previewFile()"> -->
                                    <!-- Name -->
                                    <div class="col-md-6">
                                        <label class="form-label">First Name<span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="firstname" value="<?php echo $fname ?>" placeholder="Enter your full name">
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">Last Name<span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="lastname" value="<?php echo $lastname ?>" placeholder="Enter your full name">
                                    </div>

                                    <!-- Email -->
                                    <div class="col-md-6">
                                        <label class="form-label">Email address<span class="text-danger">*</span></label>
                                        <input type="email" class="form-control" name="email" value="<?php echo $email ?>" placeholder="Enter your email id" readonly disabled>
                                    </div>

                                    <!-- Mobile -->
                                    <div class="col-md-6">
                                        <label class="form-label">Mobile number <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <input type="text" class="form-control" name="mobile" id="mobile" value="<?php echo $mobile ?>" placeholder="Enter your mobile number">
                                            <!-- Example button to trigger the modal -->
                                            <!-- <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#otpModal">Verify</button> -->

                                        <!-- </div>
                                        <div id="mobileError" class="text-danger mt-2" style="display: none;">Please enter a valid mobile number.</div>
                                    </div> -->
                                    <!-- ------------------------------------------------------------------------------ -->
                                    <!-- OTP Modal -->
                                    <!-- <div class="modal fade" id="otpModal" tabindex="-1" aria-labelledby="otpModalLabel" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="otpModalLabel">Enter OTP</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body" style="text-align:center;">
                                                    <div class="otp-input-container">
                                                        <input type="text" class="form-control otp-input" maxlength="1">
                                                        <input type="text" class="form-control otp-input" maxlength="1">
                                                        <input type="text" class="form-control otp-input" maxlength="1">
                                                        <input type="text" class="form-control otp-input" maxlength="1">
                                                    </div>
                                                    <div id="otpError" class="text-danger mt-2" style="display: none;">Please enter the complete OTP.</div>
                                                    <button type="button" class="btn btn-success mt-3" id="submitOtpBtn">Submit OTP</button>
                                                </div>
                                            </div> -->
                                        </div>
                                    </div>
                                    <!-- <style>
                                        .otp-input-container {
                                            display: flex;
                                            justify-content: space-between;
                                            max-width: 200px;
                                            margin: auto;
                                        }

                                        .otp-input {
                                            text-align: center;
                                            font-size: 24px;
                                            width: 50px;
                                            margin: 0 5px;
                                        }
                                    </style> -->
                                    <!-- ----------------------------------------------------------------------------------- -->
                                    <!-- Nationality -->
                                    

                                    <!-- Date of birth -->
                                    <!-- <div class="col-md-6">
                                        <label class="form-label">Date of Birth<span class="text-danger">*</span></label>
                                        <input type="text" name="dob" class="form-control flatpickr" value="<php echo $dob ?>" placeholder="Enter date of birth" data-date-format="d M Y">

                                    </div> -->
                                    <div class="col-md-6">
                                        <label class="form-label">Date of Birth<span class="text-danger">*</span></label>
                                        <input type="text" name="dob" class="form-control flatpickr" value="<?php echo $dob; ?>" placeholder="Enter date of birth" data-date-format="d M Y">
                                    </div>

                                     <div class="col-md-6">
<label class="form-label">Country<span class="text-danger">*</span></label>
<select name="country" class="form-control">
<option value="">Select Country</option>
<option value="India" <?php if($country=="India") echo "selected"; ?>>India</option>
</select>
</div>
                                <div class="col-md-6">
<label class="form-label">State<span class="text-danger">*</span></label>

<!-- <select name="state" class="form-control state-dropdown"> -->
    <select name="state" id="state" class="form-select">

<option value="">Select State</option>

<option value="Andhra Pradesh" <?php if($state=="Andhra Pradesh") echo "selected"; ?>>Andhra Pradesh</option>

<option value="Bihar" <?php if($state=="Bihar") echo "selected"; ?>>Bihar</option>

<option value="Gujarat" <?php if($state=="Gujarat") echo "selected"; ?>>Gujarat</option>

<option value="Haryana" <?php if($state=="Haryana") echo "selected"; ?>>Haryana</option>

<option value="Karnataka" <?php if($state=="Karnataka") echo "selected"; ?>>Karnataka</option>

<option value="Kerala" <?php if($state=="Kerala") echo "selected"; ?>>Kerala</option>

<option value="Madhya Pradesh" <?php if($state=="Madhya Pradesh") echo "selected"; ?>>Madhya Pradesh</option>

<option value="Maharashtra" <?php if($state=="Maharashtra") echo "selected"; ?>>Maharashtra</option>

<option value="Odisha" <?php if($state=="Odisha") echo "selected"; ?>>Odisha</option>

<option value="Punjab" <?php if($state=="Punjab") echo "selected"; ?>>Punjab</option>

<option value="Rajasthan" <?php if($state=="Rajasthan") echo "selected"; ?>>Rajasthan</option>

<option value="Tamil Nadu" <?php if($state=="Tamil Nadu") echo "selected"; ?>>Tamil Nadu</option>

<option value="Telangana" <?php if($state=="Telangana") echo "selected"; ?>>Telangana</option>

<option value="Uttar Pradesh" <?php if($state=="Uttar Pradesh") echo "selected"; ?>>Uttar Pradesh</option>

<option value="West Bengal" <?php if($state=="West Bengal") echo "selected"; ?>>West Bengal</option>
</select>

</div>

                                    <div class="col-md-6">
                                        <label class="form-label">Location<span class="text-danger">*</span></label>
                                        <input type="text" name="location" class="form-control" value="<?php echo $location ?>" placeholder="Location">
                                    </div>

                                    <!-- <div class="col-md-6">
                                        <label class="form-label">Country</label>
                                        <input type="text" name="country" class="form-control" value="<?php echo $country ?>" placeholder="Country">
                                    </div> -->
                                   

                                    <!-- Gender -->
                                    <div class="col-md-6">
                                        <label class="form-label">Select Gender<span class="text-danger">*</span></label>
                                        <div class="d-flex gap-4">
                                            <div class="form-check radio-bg-light">
                                                <input class="form-check-input" type="radio" name="gender" id="male" value="Male" <?php if ($gender == 'Male') echo 'checked'; ?>>
                                                <label class="form-check-label" for="male">
                                                    Male
                                                </label>
                                            </div>
                                            <div class="form-check radio-bg-light">
                                                <input class="form-check-input" type="radio" name="gender" id="female" value="Female" <?php if ($gender == 'Female') echo 'checked'; ?>>
                                                <label class="form-check-label" for="female">
                                                    Female
                                                </label>
                                            </div>
                                            <div class="form-check radio-bg-light">
                                                <input class="form-check-input" type="radio" name="gender" id="others" value="Others" <?php if ($gender == 'Others') echo 'checked'; ?>>
                                                <label class="form-check-label" for="others">
                                                    Others
                                                </label>
                                            </div>
                                        </div>
                                    </div>



                                    <!-- Address -->
                                    <!-- <div class="col-12">
                                        <label class="form-label">About</label>
                                        <textarea class="form-control" name="aboutinfo" rows="3" spellcheck="false" value=""><?php echo $aboutinfo ?></textarea>
                                    </div> -->

                                    <!-- Button -->
                                    <div class="col-12 text-end">
                                        <!--<a href="#" class="btn btn-primary mb-0">Save Changes</a>-->
                                        <button type="submit" name="update" class="btn btn-primary mb-0">Save Changes</button>
                                    </div>
                                </form>
                                <!-- Form END -->
                            </div>
                            <!-- Card body END -->
                        </div>
                        <!-- Personal info END -->


                    </div>
                </div>
                <!-- Main content END -->

            </div>
            </div>
        </section>
        <!-- =======================
Content END -->

    </main>
    <!-- **************** MAIN CONTENT END **************** -->
<script>
    function showToast(message) {
    var toastEl = document.getElementById('liveToast');
    var toastMsg = document.getElementById('toastMessage');

    if (!toastEl || !toastMsg) {
        console.error("Toast elements missing");
        alert(message); // fallback
        return;
    }

    toastMsg.innerText = message;

    var toast = new bootstrap.Toast(toastEl);
    toast.show();
}
</script>
 <script>
function showToast(message, type = "danger") {
    var toastEl = document.getElementById('liveToast');
    var toastMsg = document.getElementById('toastMessage');

    toastMsg.innerText = message;

    // Remove previous color classes
    toastEl.classList.remove("text-bg-success");
    toastEl.classList.remove("text-bg-danger");

    // Apply correct color
    if (type === "success") {
        toastEl.classList.add("text-bg-success");
    } else {
        toastEl.classList.add("text-bg-danger");
    }

    var toast = new bootstrap.Toast(toastEl);
    toast.show();

    // Reload page after success
    if (type === "success") {
        setTimeout(() => {
            location.reload();
        }, 2000);
    }
}

function personaldetails() {
    var fname = document.forms["myform"]["firstname"].value.trim();
    var lastname = document.forms["myform"]["lastname"].value.trim();
    var email = document.forms["myform"]["email"].value.trim();
    var mobile = document.forms["myform"]["mobile"].value.trim();
    var dob = document.forms["myform"]["dob"].value.trim();
    var country = document.forms["myform"]["country"].value.trim();
    var state = document.forms["myform"]["state"].value.trim();
    var location = document.forms["myform"]["location"].value.trim();
    var gender = document.querySelector('input[name="gender"]:checked');

    function isValidName(value) {
        return /^[a-zA-Z]+$/.test(value);
    }

    if (fname === "") { showToast("Please enter your first name."); return false; }
    else if (fname.length < 3) { showToast("First name must be at least three characters long."); return false; }
    else if (!isValidName(fname)) { showToast("First name must contain only alphabetic characters."); return false; }

    if (lastname === "") { showToast("Please enter your last name."); return false; }
    else if (lastname.length < 3) { showToast("Last name must be at least three characters long."); return false; }
    else if (!isValidName(lastname)) { showToast("Last name must contain only alphabetic characters."); return false; }

    if (email === "") { showToast("Please enter your email address."); return false; }
    else if (!/^[A-Za-z0-9._-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,}$/.test(email)) { showToast("Invalid email format."); return false; }

    if (mobile === "") { showToast("Please enter your mobile number."); return false; }
    else if (!/^[6-9]\d{9}$/.test(mobile)) { showToast("Please enter a valid 10-digit mobile number starting with 6-9."); return false; }
    else if (/^(\d)\1{9}$/.test(mobile)) { showToast("Mobile number cannot contain the same digit repeated 10 times."); return false; }

    if (dob === "") { showToast("Please enter your date of birth."); return false; }
    var today = new Date();
    var birthDate = new Date(dob);
    var age = today.getFullYear() - birthDate.getFullYear();
    var m = today.getMonth() - birthDate.getMonth();
    if (m < 0 || (m === 0 && today.getDate() < birthDate.getDate())) age--;
    if (age < 18) { showToast("You must be at least 18 years old to submit this form."); return false; }

    if (country === "") { showToast("Please select country."); return false; }
    if (state === "") { showToast("Please select your state."); return false; }

    if (location === "") { showToast("Please enter your location."); return false; }
    else if (location.length < 4) { showToast("Location must be at least 4 characters long."); return false; }
    else if (/^\d+$/.test(location)) { showToast("Location cannot be only numbers."); return false; }
    else if (!/^[a-zA-Z0-9\s,-]+$/.test(location)) { showToast("Location contains Only letters, numbers, spaces, comma (,) and hyphen (-) are allowed."); return false; }
    else if ((location.match(/[a-zA-Z]/g) || []).length < 3) { showToast("Location must contain at least 3 alphabet characters."); return false; }

    if (!gender) { showToast("Please select your gender."); return false; }

    // ✅ All validations passed - show success toast
    showToast("Form submitted successfully!", "success");
    return true;
}
</script>







    <!-- =======================
Footer START -->
    <?php include "f.php" ?>
    <!-- =======================
Footer END -->

    <!-- Back to top -->
    <div class="back-top"></div>

    <!-- Bootstrap JS -->
    <script src="assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
    <!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script> -->
    

    <!-- Vendors -->
    <script src="assets/vendor/aos/aos.js"></script>
    <script src="assets/vendor/flatpickr/js/flatpickr.min.js"></script>
    <script src="assets/vendor/choices/js/choices.min.js"></script>

    <!-- ThemeFunctions -->
    <script src="assets/js/functions.js"></script>
    <!-- ===================================OTP Verify Script Start================================== -->
    <script src="https://code.jquery.com/jquery-3.3.1.min.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function () {

new Choices('#state', {
searchEnabled: true,
itemSelectText: '',
shouldSort: false
});

});
</script>

    <!-- <script>
        $(document).ready(function() {
            $('.otp-input').on('input', function() {
                var numericInput = $(this).val().replace(/[^0-9]/g, '');
                $(this).val(numericInput);
            });


            $('.otp-input').on('input', function() {
                if ($(this).val().length === 1) {
                    $(this).next('.otp-input').focus();
                }
            });


            $('.otp-input').on('keydown', function(e) {
                if (e.key === 'Backspace' && $(this).val().length === 0) {
                    $(this).prev('.otp-input').focus();
                }
            });

            // Handle OTP submission
            $('#submitOtpBtn').on('click', function() {
                var otp = '';
                var allFilled = true;
                $('.otp-input').each(function() {
                    otp += $(this).val();
                    if ($(this).val().length === 0) {
                        allFilled = false;
                    }
                });

                if (allFilled) {
                    $('#otpError').hide();
                    alert('OTP entered: ' + otp);


                    $('#otpModal').modal('hide');
                } else {
                    $('#otpError').show();
                }
            });
        });
    </script> -->
    <!-- ===================================OTP Verify Script Start================================== -->
</body>

</html>