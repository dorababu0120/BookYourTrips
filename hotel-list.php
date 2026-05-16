<?php
session_start();
$imageUpdated = true;
$toastMessage = "";
$toastType = "danger"; // default

if (isset($_SESSION['user_id'])) {
    include "db.php";

    $user_id = $_SESSION['user_id'];

    $sql = "SELECT * FROM register WHERE userid = '$user_id'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $image = $row['image'];
        $fname = $row['firstname'];
        $email = $row['email'];
        $_SESSION["useremail"] = $email;
        $displayName = $fname ? $fname : substr($email, 0, 4);
        $file_path = "assets/user/" . $image;
    }

    $conn->close();
}
?>

<?php
include 'db.php';

$selectedCity = isset($_POST['destination']) ? $_POST['destination'] : (isset($_GET['city']) ? $_GET['city'] : '');

if (!empty($selectedCity)) {
    // $sql = "SELECT * FROM hotelnew WHERE city = ? AND status='active' ORDER BY baseprice";
    $sql = "SELECT h.*, d.price AS min_price, d.discount AS min_discount
FROM hotelnew h
LEFT JOIN hoteldetails d 
    ON h.hotelId = d.hotelId
WHERE h.city = ? 
AND h.status = 'active'
AND d.price = (
    SELECT MIN(price) 
    FROM hoteldetails 
    WHERE hotelId = h.hotelId
)
ORDER BY d.price ASC";
        
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $selectedCity);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $totalCount = $result->num_rows;
        $toastMessage = "$totalCount hotels found in $selectedCity";
        $toastType = "success";

        while ($rowhotel = $result->fetch_assoc()) {
            // Process and display each hotel row
        }
    } else {
        $toastMessage = "No hotels found in $selectedCity";
        $toastType = "danger";
    }

    $stmt->close();
} else {
    $toastMessage = "Please select a city";
    $toastType = "danger";
}

$conn->close();
?>
<!----Wish list php code start-->


<!DOCTYPE html>
<html lang="en">


<head>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>BookYourTrips | Hotels </title>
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

        const setTheme = function (theme) {
            if (theme === 'auto' && window.matchMedia('(prefers-color-scheme: dark)').matches) {
                document.documentElement.setAttribute('data-bs-theme', 'dark')
            } else {
                document.documentElement.setAttribute('data-bs-theme', theme)
            }
        }

        setTheme(getPreferredTheme())

        window.addEventListener('DOMContentLoaded', () => {
            var el = document.querySelector('.theme-icon-active');
            if (el !== 'undefined' && el != null) {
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
    <!-- Google Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com/">
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
    <link rel="stylesheet"
          href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&amp;family=Poppins:wght@400;500;700&amp;display=swap">

    <!-- Plugins CSS -->
    <link rel="stylesheet" type="text/css" href="assets/vendor/font-awesome/css/all.min.css">
    <link rel="stylesheet" type="text/css" href="assets/vendor/bootstrap-icons/bootstrap-icons.css">
    <link rel="stylesheet" type="text/css" href="assets/vendor/tiny-slider/tiny-slider.css">
    <link rel="stylesheet" type="text/css" href="assets/vendor/glightbox/css/glightbox.css">
    <link rel="stylesheet" type="text/css" href="assets/vendor/flatpickr/css/flatpickr.min.css">
    <link rel="stylesheet" type="text/css" href="assets/vendor/choices/css/choices.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">


    <!-- Theme CSS -->
    <link rel="stylesheet" type="text/css" href="assets/css/style.css">


</head>
<style>
    .red-heart {
    color: red;
}
    .tabs {
        margin-right: 40px;
    }

    .tabs2 {
        margin-left: 50px;
        margin-top: 10px;
    }

    .tabmain {
        margin-left: 30px;
    }
    .rooms-disable button {
    pointer-events: none;
    opacity: 0.5;
}


    @media (max-width: 768px) {
        .form-check-inline {
            display: inline-block;
            margin-right: 1rem;
            margin-top: 10px;
        }

        .tabs,
        .tabs2 {
            margin: 10px;
        }

        .tabmain {
            margin-left: 10px;
        }
    }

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
        height: 40px;
        color: #888ef1
    }

    @media (max-width: 768px) {
        .micon {
            min-width: 40px;
            padding-left: 3px;
            padding-top: 6px;
            height: 40px;
            font-size: 30px;
            color: #888ef1
        }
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

    .tns-controls [data-controls=prev] {
        left: 0;
        display: none;
    }

    input[type="range"] {
        width: 80%;
    }
</style>

<body class="has-navbar-mobile">
<?php if(!empty($toastMessage)) { ?>
<script>
document.addEventListener("DOMContentLoaded", function() {
    showToast("<?= $toastMessage ?>", "<?= $toastType ?>");
});
</script>
<?php } ?>

<!-- Toast HTML (Bottom Center) -->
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
    let toastEl = document.getElementById('liveToast');
    let toastBody = document.getElementById('toastMessage');

    // Remove previous type classes
    toastEl.classList.remove('text-bg-danger', 'text-bg-success');

    // Add new type class
    if (type === "success") {
        toastEl.classList.add('text-bg-success');
    } else {
        toastEl.classList.add('text-bg-danger');
    }

    // Set message
    toastBody.innerText = message;

    // Show toast
    let toast = new bootstrap.Toast(toastEl, { delay: 3000 });
    toast.show();
}
</script>
<!-- Header START -->
<header class="navbar-light header-sticky">
    <!-- Logo Nav START -->
    <nav class="navbar navbar-expand-xl">
        <div class="container">
            <!-- Logo START -->
            <a class="navbar-brand" href="index">
                <img class="light-mode-item navbar-brand-item" src="assets/images/image_bookyourtrips_logo.png"
                     alt="logo" style="margin-top:-10px;">
                <img class="dark-mode-item navbar-brand-item" src="assets/images/image_bookyourtrips_logo.png"
                     alt="logo">

            </a>
            <!-- Logo END -->
            <!-- Nav category menu START -->
            <div class="navbar-collapse collapse" id="navbarCategoryCollapse">
                <ul class="navbar-nav navbar-nav-scroll nav-pills-primary-soft text-center  p-2 p-xl-0">
                    <!-- Nav item Hotel -->
                    <li class="nav-item"><a class="nav-link active" href="index"><i
                                    class="fa-solid fa-hotel me-2"></i>Hotel</a></li>

                    <!-- Nav item Flight -->
                    <li class="nav-item"><a class="nav-link" href="flight"><i class="fa-solid fa-plane me-2"></i>Flight</a>
                    </li>

                    <!-- Nav item Tour -->
                    <li class="nav-item"><a class="nav-link" href="tour"><i
                                    class="fa-solid fa-globe-americas me-2"></i>Tour</a></li>

                    <!-- Nav item hotels -->
                    <li class="nav-item"><a class="nav-link " href="cab"><i class="fa-solid fa-car me-2"></i>Cab</a>
                    </li>
                                        <li class="nav-item"><a class="nav-link " href="about"><i class="fa-solid fa-circle-info me-2"></i>AboutUs</a>
                    </li>

                    <li class="nav-item dropdown dropdown-fullwidth">
                        <a class="nav-link dropdown-toggle" href="#" id="hotelMenu" data-bs-toggle="dropdown"
                           aria-haspopup="true" aria-expanded="false">Find a hotel</a>
                        <div class="dropdown-menu" aria-labelledby="hotelMenu">
                            <div class="container">
                                <div class="row g-4 justify-content-between p-lg-3">
                                    <!-- Destination -->
                                    <div class="col-lg-5">
                                        <h6 class="mb-3"><i class="bi bi-pin-map-fill text-primary me-2"></i>Destination
                                        </h6>
                                        <hr class="my-2">
                                        <div class="row">
                                            <div class="col-lg-6">
                                                <ul class="list-unstyled">
                                                    <li><a class="dropdown-item" href="#">New York</a></li>
                                                    <li><a class="dropdown-item" href="#">California</a></li>
                                                    <li><a class="dropdown-item" href="#">New Jersey</a></li>
                                                    <li><a class="dropdown-item" href="#">Canada</a></li>
                                                    <li><a class="dropdown-item" href="#">Las vegas</a></li>
                                                </ul>
                                            </div>

                                            <div class="col-lg-6">
                                                <ul class="list-unstyled">
                                                    <li><a class="dropdown-item" href="#">London</a></li>
                                                    <li><a class="dropdown-item" href="#">Singapore</a></li>
                                                    <li><a class="dropdown-item" href="#">Malaysia</a></li>
                                                    <li><a class="dropdown-item" href="#">manhattan</a></li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Hotel type -->
                                    <div class="col-lg-3">
                                        <h6 class="mb-3"><i class="bi bi-list-ul text-primary me-2"></i>Hotel type</h6>
                                        <hr class="my-2">
                                        <ul class="list-unstyled">
                                            <li><a class="dropdown-item" href="#">All</a></li>
                                            <li><a class="dropdown-item" href="#">Hotels</a></li>
                                            <li><a class="dropdown-item" href="#">Villas</a></li>
                                            <li><a class="dropdown-item" href="#">Palace</a></li>
                                            <li><a class="dropdown-item" href="#">Resorts</a></li>
                                            <li><a class="dropdown-item" href="#">Restaurants</a></li>
                                        </ul>
                                    </div>

                                    <!-- Category -->
                                    <div class="col-lg-3">
                                        <h6 class="mb-3"><i class="bi bi-grid-3x3-gap text-primary me-2"></i>Category
                                        </h6>
                                        <hr class="my-2">
                                        <ul class="list-unstyled">
                                            <li><a class="dropdown-item" href="#"><i
                                                            class="fa-solid fa-umbrella-beach fa-fw me-2"></i>Beach</a>
                                            </li>
                                            <li><a class="dropdown-item" href="#"><i
                                                            class="fa-solid fa-city fa-fw me-2"></i>City</a></li>
                                            <li><a class="dropdown-item" href="#"><i
                                                            class="fa-solid fa-spa fa-fw me-2"></i>Spa</a></li>
                                            <li><a class="dropdown-item" href="#"><i
                                                            class="fa-solid fa-mountain-sun fa-fw me-2"></i>Wildlife</a>
                                            </li>
                                            <li><a class="dropdown-item" href="#"><i
                                                            class="fa-solid fa-golf-ball-tee fa-fw me-2"></i>Golf</a>
                                            </li>
                                            <li><a class="dropdown-item" href="#"><i
                                                            class="fa-solid fa-gopuram fa-fw me-2"></i>Heritage</a></li>
                                        </ul>
                                    </div>
                                    <?php
                                    // Check if the user is logged in
                                    $userLoggedIn = isset($_SESSION['user_id']);

                                    // Conditionally render based on the user's login status
                                    if ($userLoggedIn) {
                                        // User is logged in, do not display the promotional card
                                        $displayStyle = 'style="display: none;"'; // Hide the card
                                    } else {
                                        // User is not logged in, display the promotional card
                                        $displayStyle = ''; // Display the card
                                    }
                                    ?>
                                    <!-- Action box -->
                                    <div class="col-12" <?php echo $displayStyle; ?>>
                                        <div class="card overflow-hidden"
                                             style="background-image:url(assets/images/bg/05.jpg); background-position: center left; background-size: cover;">
                                            <div class="bg-overlay bg-dark opacity-5"></div>
                                            <div class="card-body d-lg-flex justify-content-between align-items-center position-relative z-index-9">
                                                <!-- Meta -->
                                                <div class="mb-3 mb-lg-0">
                                                    <h5 class="text-white">Enjoy Great Times with us</h5>
                                                    <ul class="list-inline">
                                                        <li class="list-inline-item text-white me-2"><i
                                                                    class="bi bi-patch-check-fill me-1"></i>Get 1000
                                                            bonus points on every stay
                                                        </li>
                                                        <li class="list-inline-item text-white me-2"><i
                                                                    class="bi bi-patch-check-fill me-1"></i>Earn through
                                                            Dec 15
                                                        </li>
                                                        <li class="list-inline-item text-white"><i
                                                                    class="bi bi-patch-check-fill me-1"></i>Redeem for
                                                            free night and more
                                                        </li>
                                                    </ul>
                                                </div>
                                                <!-- Button -->
                                                <a href="sign-in" class="btn btn-white mb-0">Register Now</a>
                                            </div>
                                        </div>
                                    </div>


                                </div>
                            </div>
                        </div>
                    </li>

                    <?php
                    if (!isset($_SESSION['user_id'])) {
                        echo '
                    <li class="nav-item"> <a class="nav-link" href="agentssignin">Listings</a></li>';
                    }
                    ?>
                    <li class="nav-item"><a class="nav-link" href="contact">Contact us</a></li>
                </ul>


            </div>

            <!-- Nav category menu END -->
            <!-- Responsive navbar toggler -->
            <!-- <button class="navbar-toggler ms-auto ms-sm-0 p-0 p-sm-2" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarCollapse" aria-controls="navbarCollapse" aria-expanded="false"
                    aria-label="Toggle navigation">
                    <span class="navbar-toggler-animation">
                        <span></span>
                        <span></span>
                        <span></span>
                    </span>
                <span class="d-none d-sm-inline-block small">Menu</span>
            </button> -->

            <!-- Responsive category toggler -->
            <button class="navbar-toggler ms-sm-auto mx-3 me-md-0 p-0 p-sm-2" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarCategoryCollapse" aria-controls="navbarCategoryCollapse"
                    aria-expanded="false" aria-label="Toggle navigation">
                <i class="bi bi-grid-3x3-gap-fill fa-fw"></i><span
                        class="d-none d-sm-inline-block small">Category</span>
            </button>

            <!-- Main navbar START -->
            <div class="navbar-collapse collapse" id="navbarCollapse">
                <ul class="navbar-nav navbar-nav-scroll me-auto">

                </ul>
            </div>
            <!-- Main navbar END -->

            <!-- Nav category menu END -->

            <!-- Profile and Notification START -->
            <ul class="nav flex-row align-items-center list-unstyled ms-xl-auto">

                <!-- Notification dropdown START -->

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
                    ' . (isset($_SESSION['user_id']) && $row['image'] ? '<img class="avatar-img rounded-circle shadow" src="assets/images/user/' . $image . '" alt="avatar">' : '<img class="avatar-img rounded-circle shadow" src="assets/images/user/Profile.png" alt="Profile">') . '
                </a>

                <ul class="dropdown-menu dropdown-animation dropdown-menu-end shadow pt-3" aria-labelledby="profileDropdown">
                    <!-- Profile info -->
                    <li class="px-3 mb-3">
                        <div class="d-flex align-items-center">
                            <!-- Avatar -->
                            <div class="avatar me-3">
                                ' . (isset($_SESSION['user_id']) && $row['image'] ? '<img class="avatar-img rounded-circle shadow" src="assets/images/user/' . $image . '" alt="avatar">' : '<img class="avatar-img rounded-circle shadow" src="assets/images/user/Profile.png" alt="avatar">') . '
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
                                                <a href="sign-in" class="">												
                                                    <div class="bg-body d-flex rounded-0 p-0t">
                    <h3 class="micon"><i class="fa-solid fa-user"></i></h3>
                    <div class="ms-0">
                        <h1 class="heading">Customer Login</h1>
                        <p class="mb-0 para">Login & check bookings</p>
                    </div>
                </div></a>	</div>
                <div class="options">
                                                <a href="sign-in" class="">												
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
                        <p class="mb-0 para">Login your hotel-agent account</p>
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
    Main Banner START -->

    <section class="pt-0">
        <div class="container">

            <!-- Background image -->
            <div class="rounded-3 p-3 p-sm-5"
                 style="background-image: url(assets/images/bg/05.jpg); background-position: center center; background-repeat: no-repeat; background-size: cover;">
                <!-- Banner title -->
                <div class="row my-2 my-xl-5">
                    <div class="col-md-8 mx-auto">
                        <h1 class="text-center text-white">
                            <?php
                            include 'db.php';

                            $bedType = isset($_GET['bedType']) ? $_GET['bedType'] : '';

                            $selectedCity = isset($_POST['destination']) ? $_POST['destination'] : (isset($_GET['city']) ? $_GET['city'] : '');


                            $selectedDestination = isset($_POST['destination']) ? $_POST['destination'] : '';

                            // Construct the SQL query based on the presence of bedType, selectedCity, selectedDestination, or selectedPickup_location
                            if (!empty($bedType)) {
                                $sql = "SELECT * FROM hotelnew WHERE bedType = ? AND status='active' ORDER BY baseprice";
                                $stmt = $conn->prepare($sql);
                                $stmt->bind_param("s", $bedType);
                            } elseif (!empty($selectedDestination)) {
                                // $sql = "SELECT * FROM hotelnew WHERE city = ? AND status='active' ORDER BY baseprice";
                                $sql = "SELECT h.*, d.price AS min_price, d.discount AS min_discount
FROM hotelnew h
LEFT JOIN hoteldetails d 
    ON h.hotelId = d.hotelId
WHERE h.city = ? 
AND h.status = 'active'
AND d.price = (
    SELECT MIN(price) 
    FROM hoteldetails 
    WHERE hotelId = h.hotelId
)
ORDER BY d.price ASC";
                                $stmt = $conn->prepare($sql);
                                $stmt->bind_param("s", $selectedDestination);
                            } elseif (!empty($selectedCity)) {
                            
                                // $sql = "SELECT * FROM hotelnew WHERE city = ? AND status='active' ORDER BY baseprice";
                                $sql = "SELECT h.*, d.price AS min_price, d.discount AS min_discount
FROM hotelnew h
LEFT JOIN hoteldetails d 
    ON h.hotelId = d.hotelId
WHERE h.city = ? 
AND h.status = 'active'
AND d.price = (
    SELECT MIN(price) 
    FROM hoteldetails 
    WHERE hotelId = h.hotelId
)
ORDER BY d.price ASC";
                                $stmt = $conn->prepare($sql);
                                $stmt->bind_param("s", $selectedCity);
                            } else {
                                $sql = "SELECT * FROM hotelnew WHERE status='active' ORDER BY baseprice";
                                $stmt = $conn->prepare($sql);
                            }

                            $stmt->execute();
                            $result = $stmt->get_result();

                            if ($result->num_rows > 0) {
                                $totalCount = $result->num_rows;
                                $cityName = $selectedCity; // Assuming $selectedCity holds the city name

                                // Display the total number of search results and the city name (if available)
                                echo "$totalCount";
                                echo ($totalCount == 1) ? ' Hotel' : ' Hotels';
                                if (!empty($cityName)) {
                                    echo " in $cityName";
                                }
                                echo "<br>";
                                while ($rowhotel = $result->fetch_assoc()) {

                                }
                            } else {
                                // No hotels found based on the query
                                echo "No Hotels Available<br>";
                            }

                            $stmt->close();
                            $conn->close();
                            ?>


                        </h1>
                    </div>
                </div>
                <?php

                // Handling POST method
                if ($_SERVER["REQUEST_METHOD"] == "POST") {

                    $children = $_POST["children"];
                    $rooms = $_POST["rooms"];
                    $adults = $_POST["adults"];
                    $checkinout = isset($_POST["checkinout"]) ? $_POST["checkinout"] : "";

                } else {
                    $adults = "1";
                    $rooms = "1";
                    $children = "1";
                }

                ?>
                <!-- Offcanvas button for search -->
                <button class="btn btn-primary d-sm-none w-100 mb-0" type="button" data-bs-toggle="offcanvas"
                        data-bs-target="#offcanvasEditsearch" aria-controls="offcanvasEditsearch"><i
                            class="bi bi-pencil-square me-2"></i>Edit Search
                </button>

                <!-- Search with offcanvas START -->
                <div class="offcanvas-sm offcanvas-top" tabindex="-1" id="offcanvasEditsearch"
                     aria-labelledby="offcanvasEditsearchLabel">
                    <div class="offcanvas-header">
                        <h5 class="offcanvas-title" id="offcanvasEditsearchLabel">Edit search</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="offcanvas"
                                data-bs-target="#offcanvasEditsearch" aria-label="Close"></button>
                    </div>
                    <div class="offcanvas-body p-2">
                        <div class="bg-light p-4 rounded w-100">
                            <form action="hotel-list" method="post" onsubmit="return validateForm()"
                                  name="searchForm" class="row g-4">
                                <!-- Location -->
                                <div class="col-md-6 col-lg-3">
                                    <div class="form-size-lg form-fs-md p-0">
                                        <!-- Select input -->
                                        <label class="form-label"><i class="bi bi-geo-alt me-2"></i>Location</label>
                                         <select class="form-select js-choice" name="destination" id="froms" data-search-enabled="true">
                                            <option value="">Select location</option>
                                            <?php
                                            include 'db.php';
                                            $getLocations = mysqli_query($conn, "SELECT DISTINCT LOWER(city) as city FROM hotelnew");
                                            if ($getLocations) {
                                                while($row = mysqli_fetch_assoc($getLocations)) {
                                                    $cityValue = $row['city'];
                                                    $selected = ($cityValue == $selectedCity) ? 'selected' : '';
                                                    echo '<option value="'.$cityValue.'" '.$selected.'>'.ucfirst($cityValue).'</option>';
                                                }
                                            }
                                            $conn->close();
                                            ?>
                                        </select> 
                                        
                                    </div>
                                </div>

                                <!-- Check in -->
                                <div class="col-md-6 col-lg-3">
                                    <!-- Date input -->
                                    <div class="form-fs-md">
                                         <!-- Icon -->
                                    <i class="bi bi-calendar  me-2"></i>
                                        <label class="form-label">Check in - out</label>
                                        <input type="text" class="form-control form-control-lg flatpickr"
                                               name="checkinout" data-mode="range" placeholder="Select date"
                                               value="<?php echo isset($_POST['checkinout']) ? $_POST['checkinout'] : (isset($_GET['checkinout']) ? $_GET['checkinout'] : date('Y-m-d')); ?>"
                                               id="checkinout" data-min-date="today">
                                    </div>
                                </div>

                                <!-- Guest -->
                                <div class="col-md-6 col-lg-4">
                                    <div class="form-fs-md">
                                        <!-- Dropdown input -->
                                        <div class="w-100">
                                            <!-- Icon -->
                                    <i class="bi bi-person  me-2 mt-2"></i>
                                            <label class="form-label">Guests & rooms</label>
                                            <div class="dropdown guest-selector me-2">
                                                <button id="guests-input-btn" type="text"
                                                        class="form-guest-selector form-control form-control-lg selection-result"
                                                        value="2 guest" id="dropdownguest"
                                                        data-bs-auto-close="outside" data-bs-toggle="dropdown"></button>

                                                <!-- dropdown items -->
                                                <ul class="dropdown-menu guest-selector-dropdown"
                                                    aria-labelledby="dropdownguest" id="guests-input-options">
                                                    <!-- Adult -->
                                                    <li class="d-flex justify-content-between">
                                                        <div>
                                                            <h6 class="mb-0">Adults</h6>
                                                            <small>Ages 13 or above</small>
                                                        </div>

                                                        <div class="hstack gap-1 align-items-center">
                                                            <button type="button"
                                                                    class="btn btn-link adult-remove p-0 mb-0"
                                                                    id="adults-subs-btn"><i
                                                                        class="bi bi-dash-circle fs-5 fa-fw"></i>
                                                            </button>
                                                            <h6 class="guest-selector-count mb-0 adults"
                                                                id="guests-count-adults">2</h6>
                                                            <button type="button"
                                                                    class="btn btn-link adult-add p-0 mb-0"
                                                                    id="adults-add-btn"><i
                                                                        class="bi bi-plus-circle fs-5 fa-fw"></i>
                                                            </button>
                                                        </div>
                                                    </li>

                                                    <!-- Divider -->
                                                    <li class="dropdown-divider"></li>

                                                    <!-- Child -->
                                                    <li class="d-flex justify-content-between">
                                                        <div>
                                                            <h6 class="mb-0">Child</h6>
                                                            <small>Ages 13 below</small>
                                                        </div>

                                                        <div class="hstack gap-1 align-items-center">
                                                            <button type="button"
                                                                    class="btn btn-link child-remove p-0 mb-0"
                                                                    id="children-subs-btn"><i
                                                                        class="bi bi-dash-circle fs-5 fa-fw"></i>
                                                            </button>
                                                            <h6 class="guest-selector-count mb-0 child"
                                                                id="guests-count-children">0</h6>
                                                            <button type="button"
                                                                    class="btn btn-link child-add p-0 mb-0"
                                                                    id="children-add-btn"><i
                                                                        class="bi bi-plus-circle fs-5 fa-fw"></i>
                                                            </button>
                                                        </div>
                                                    </li>

                                                    <!-- Divider -->
                                                    <li class="dropdown-divider"></li>

                                                    <!-- Rooms -->
                                                   <!-- <li class="d-flex justify-content-between rooms-disable">
                                                        <div>
                                                            <h6 class="mb-0">Rooms</h6>
                                                            <!- - <small>Max room 8</small> - ->
                                                        </div>

                                                        <div class="hstack gap-1 align-items-center">
                                                            <button type="button"
                                                                    class="btn btn-link room-remove p-0 mb-0"
                                                                    id="room-subs-btn"><i
                                                                        class="bi bi-dash-circle fs-5 fa-fw"></i>
                                                            </button>
                                                            <h6 class="guest-selector-count mb-0 rooms"
                                                                id="guests-count-room">1</h6>
                                                            <button type="button" class="btn btn-link room-add p-0 mb-0"
                                                                    id="room-add-btn"><i
                                                                        class="bi bi-plus-circle fs-5 fa-fw"></i>
                                                            </button>
                                                        </div>
                                                    </li> -->
                                                    <input type="hidden" name="adults" id="hiddenAdults" value="1">
                                                    <input type="hidden" name="children" id="hiddenChildren"
                                                           value="0">
                                                    <input type="hidden" name="rooms" id="hiddenRooms" value="1">
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Button -->
                                <div class="col-md-6 col-lg-2 mt-md-auto">
                                    <button type="submit" class="btn btn-lg btn-primary w-100 mb-0" href="#"><i
                                                class="bi bi-search fa-fw"></i>Search
                                    </button>
                                </div>

                            </form>
                        </div>
                    </div>
                </div>
                <!-- Search with offcanvas END -->
            </div>
        </div>
    </section>

    <script>
        (function ($) {
            "use strict";

            (function () {

                // Add Adult & childElementCount
                const guestBtn = document.querySelector("#guests-input-btn"),
                    guestOptions = document.querySelector("#guests-input-options"),
                    adultsSubsBtn = document.querySelector("#adults-subs-btn"),
                    adultsAddBtn = document.querySelector("#adults-add-btn"),
                    childrenSubsBtn = document.querySelector("#children-subs-btn"),
                    childrenAddBtn = document.querySelector("#children-add-btn"),
                    roomSubsBtn = document.querySelector("#room-subs-btn"),
                    roomAddBtn = document.querySelector("#room-add-btn"),
                    adultsCountEl = document.querySelector("#guests-count-adults"),
                    childrenCountEl = document.querySelector("#guests-count-children"),
                    roomCountEl = document.querySelector("#guests-count-room");

                let maxNumGuests = 15,
                    adultsCount = <?php echo isset($adults) ? $adults : 1; ?>,
                    childrenCount = <?php echo isset($children) ? $children : 0; ?>,
                    roomCount = <?php echo isset($rooms) ? $rooms : 0; ?>;

                updateValues();

                guestBtn.addEventListener('click', function (e) {
                    guestOptions.classList.toggle("open");
                    e.preventDefault();
                });

                adultsAddBtn.addEventListener('click', function () {
                    adultsCount = addValues(adultsCount);
                    updateValues();
                });
                adultsSubsBtn.addEventListener('click', function () {
                    adultsCount = substractValues(adultsCount, 1);
                    updateValues();
                });
                childrenAddBtn.addEventListener('click', function () {
                    childrenCount = addValues(childrenCount);
                    updateValues();
                });
                childrenSubsBtn.addEventListener('click', function () {
                    childrenCount = substractValues(childrenCount, 0);
                    updateValues();
                });
                roomAddBtn.addEventListener('click', function () {
                    roomCount = addValues(roomCount);
                    updateValues();
                });
                roomSubsBtn.addEventListener('click', function () {
                    roomCount = substractValues(roomCount, 0);
                    updateValues();
                });

                function calcTotalGuests() {
                    return adultsCount + childrenCount + roomCount;
                }

                function addValues(count) {
                    return (calcTotalGuests() < maxNumGuests) ? count + 1 : count;
                }

                function substractValues(count, min) {
                    return (count > min) ? count - 1 : count;
                }

                function updateValues() {
                    let btnText = `${adultsCount} Adults`;
                    btnText += (childrenCount > 0) ? `, ${childrenCount} Children` : '';
                    // btnText += (roomCount > 0) ? `, ${roomCount} Rooms` : '';
                    guestBtn.innerHTML = btnText;
                    adultsCountEl.innerHTML = adultsCount;
                    childrenCountEl.innerHTML = childrenCount;
                    if (roomCountEl) roomCountEl.innerHTML = roomCount;

                    // Update hidden inputs for search form
                    if (document.getElementById('hiddenAdults')) document.getElementById('hiddenAdults').value = adultsCount;
                    if (document.getElementById('hiddenChildren')) document.getElementById('hiddenChildren').value = childrenCount;
                    if (document.getElementById('hiddenRooms')) document.getElementById('hiddenRooms').value = roomCount;

                    // Enable/disable buttons based on maxNumGuests
                    adultsSubsBtn.disabled = (adultsCount === 1);
                    childrenSubsBtn.disabled = (childrenCount === 0);
                    if (roomSubsBtn) roomSubsBtn.disabled = (roomCount === 0);
                    
                    if (calcTotalGuests() === maxNumGuests) {
                        adultsAddBtn.disabled = true;
                        childrenAddBtn.disabled = true;
                        if (roomAddBtn) roomAddBtn.disabled = true;
                    } else {
                        adultsAddBtn.disabled = false;
                        childrenAddBtn.disabled = false;
                        if (roomAddBtn) roomAddBtn.disabled = false;
                    }
                }

            })();
        })(this.jQuery);
    </script>

    <script>
function validateForm() {
    var form = document.forms["searchForm"];
    var destination = form["destination"].value.trim();
    var checkinout = form["checkinout"].value.trim();

    if (destination === "") {
        showToast("Please select a destination.", "danger");
        return false;
    }

    if (checkinout === "") {
        showToast("Please choose a date for check-in and check-out.", "danger");
        return false;
    }

    // You can add more validations here if needed

    return true; // form is valid
}

// Toast function
function showToast(message, type = "danger") {
    var toastEl = document.getElementById('liveToast');
    var toastBody = document.getElementById('toastMessage');

    // Remove previous type classes
    toastEl.classList.remove('text-bg-danger', 'text-bg-success');

    // Add type class
    if (type === "success") {
        toastEl.classList.add('text-bg-success');
    } else {
        toastEl.classList.add('text-bg-danger');
    }

    // Set message
    toastBody.innerText = message;

    // Show toast
    var toast = new bootstrap.Toast(toastEl, { delay: 3000 });
    toast.show();
}
</script>
    <!-- =======================
Hotel list START -->
    <section class="pt-0">
        <div class="container">
            <!-- Tabs and alert START -->
            <div class="row mb-4">
                <div class="col-12">
                    <!-- Alert box START -->
                    <div class="alert alert-danger alert-dismissible d-flex justify-content-between align-items-center rounded-3 fade show mb-4 mb-0 pe-2"
                         role="alert">
                        <div class="d-flex">
                            <span class="alert-heading h5 mb-0 me-2"><i
                                        class="bi bi-exclamation-octagon-fill"></i></span>
                            <span><strong class="alert-heading me-2">Covid Policy:</strong>You may require to present an RT-PCR negative test report at the hotel</span>
                        </div>
                        <button type="button" class="btn btn-link pb-0 text-end" data-bs-dismiss="alert"
                                aria-label="Close"><i class="bi bi-x-lg text-dark"></i></button>
                    </div>
                    <!-- Alert box END -->

                    <!-- Buttons -->
                    <div class="hstack gap-3 justify-content-between justify-content-md-end">
                        <!-- Filter offcanvas button -->
                        <button class="btn btn-primary-soft btn-primary-check mb-0 d-xl-none" type="button"
                                data-bs-toggle="offcanvas" data-bs-target="#offcanvasSidebar"
                                aria-controls="offcanvasSidebar">
                            <i class="fa-solid fa-sliders-h me-1"></i> Show filters
                        </button>

                    </div>
                </div>
            </div>
            <!-- Tabs and alert END -->

            <div class="row">
                <!-- Left sidebar START -->
                <aside class="col-xl-4 col-xxl-3">
                    <!-- Responsive offcanvas body START -->
                    <div class="offcanvas-xl offcanvas-end" tabindex="-1" id="offcanvasSidebar"
                         aria-labelledby="offcanvasSidebarLabel">
                        <div class="offcanvas-header">
                            <h5 class="offcanvas-title" id="offcanvasSidebarLabel">Advance Filters</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="offcanvas"
                                    data-bs-target="#offcanvasSidebar" aria-label="Close"></button>
                        </div>


                        <!-- -------------------------------------------------------Filters  part start------------------------------------------------------------------------------->

                        <div class="offcanvas-body flex-column p-3 p-xl-0">
                            <form class="rounded-3 shadow">
                                <!-- Hotel type START -->
                                <div class="card card-body rounded-0 rounded-top p-4">
                                    <!-- Title -->
                                    <h6 class="mb-2">Hotel Type</h6>
                                    <!-- Hotel Type group -->
                                    <div class="col-12">

                                        <!-- Checkbox -->
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox"
                                                   id="hotelType2">
                                            <label class="form-check-label" for="hotelType2">Hotel</label>
                                        </div>
                                        <!-- Checkbox -->
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox"
                                                   id="hotelType3">
                                            <label class="form-check-label" for="hotelType3">Apartment</label>
                                        </div>
                                        <!-- Checkbox -->
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox"
                                                   id="hotelType4">
                                            <label class="form-check-label" for="hotelType4">Resort</label>
                                        </div>
                                        <!-- Checkbox -->
                                        <!-- <div class="form-check">
                                            <input class="form-check-input" type="checkbox"
                                                   id="hotelType5">
                                            <label class="form-check-label" for="hotelType5">Villa</label>
                                        </div> -->
                                        <!-- Checkbox -->
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox"
                                                   id="hotelType6">
                                            <label class="form-check-label" for="hotelType6">Lodge</label>
                                        </div>

                                        <!-- Collapse body -->
                                        <div class="multi-collapse collapse" id="hotelType">
                                            <!-- Checkbox -->
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox"
                                                       id="hotelType7">
                                                <label class="form-check-label" for="hotelType7">Guest House</label>
                                            </div>
                                            <!-- Checkbox -->
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox"
                                                       id="hotelType8">
                                                <label class="form-check-label" for="hotelType8">Cottage</label>
                                            </div>
                                            <!-- Checkbox -->
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox"
                                                       id="hotelType9">
                                                <label class="form-check-label" for="hotelType9">Beach Hut</label>
                                            </div>
                                            <!-- Checkbox -->
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox"
                                                       id="hotelType10">
                                                <label class="form-check-label" for="hotelType10">Farm house</label>
                                            </div>
                                        </div>

                                        <!-- Collapse button -->
                                        <a class="p-0 mb-0 mt-2 btn-more d-flex align-items-center collapsed"
                                           data-bs-toggle="collapse" href="#hotelType" role="button"
                                           aria-expanded="false" aria-controls="hotelType">
                                            See <span class="see-more ms-1">more</span><span
                                                    class="see-less ms-1">less</span><i
                                                    class="fa-solid fa-angle-down ms-2"></i>
                                        </a>


                                    </div>
                                </div>


                                <hr class="my-0"> <!-- Divider -->

                                <!-- Price range START -->
                                <div class="card card-body rounded-0 p-4">
                                    <div class="searchBar-single-title d-flex mb-3">
                                        <h6 class="sidebar-subTitle fs-6 fw-medium m-0">Pricing Range in ₹</h6>
                                    </div>
                                    <div class="searchBar-single-wrap">
                                        <input type="range" class="" name="price_range" value="20000" data-skin="round"
                                               data-type="double" min="0" max="20000" data-grid="false"
                                               id="price_range">
                                        <div class="range-values">
                                            <span class="max-value">₹20000</span>
                                        </div>
                                    </div>
                                </div>


                                <hr class="my-0"> <!-- Divider -->

                                <!-- Popular type START -->
                                <div class="card card-body rounded-0 p-4">
                                    <!-- Title -->
                                    <h6 class="mb-2">Popular Type</h6>
                                    <!-- Popular Type group -->
                                    <div class="col-12" id="popularTypesFilter">
                                        <!-- Checkbox -->
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox"
                                                   id="popularType1">
                                            <label class="form-check-label" for="popularType1">Free Breakfast
                                                Included</label>
                                        </div>
                                        <!-- Checkbox -->
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox"
                                                   id="popularType2">
                                            <label class="form-check-label" for="popularType2">Pay At Hotel
                                                Available</label>
                                        </div>
                                        <!-- Checkbox -->
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox"
                                                   id="popularType3">
                                            <label class="form-check-label" for="popularType3">Free Cancellation
                                                Available</label>
                                        </div>
                                    </div>

                                </div>

                                <hr class="my-0">

                                <!-- Customer Rating START -->
                                <div class="card card-body rounded-0 p-4">
                                    <!-- Title -->
                                    <h6 class="mb-2">Customer Rating</h6>
                                    <!-- Customer Rating group -->
                                    <ul class="list-inline mb-0 g-4">
                                        <!-- Item -->
                                        <li class="list-inline-item mb-0">
                                            <input type="checkbox" class="btn-check" id="threehigher">
                                            <label class="btn btn-sm btn-light btn-primary-soft-check"
                                                   for="threehigher">3+</label>
                                        </li>
                                        <!-- Item -->
                                        <li class="list-inline-item mb-0">
                                            <input type="checkbox" class="btn-check" id="threeplus">
                                            <label class="btn btn-sm btn-light btn-primary-soft-check" for="threeplus">3.5+</label>
                                        </li>
                                        <!-- Item -->
                                        <li class="list-inline-item mb-0">
                                            <input type="checkbox" class="btn-check" id="fourhigher">
                                            <label class="btn btn-sm btn-light btn-primary-soft-check" for="fourhigher">4+</label>
                                        </li>

                                        <!-- Item -->
                                        <li class="list-inline-item mb-0">
                                            <input type="checkbox" class="btn-check" id="fourplus">
                                            <label class="btn btn-sm btn-light btn-primary-soft-check" for="fourplus">4.5+</label>
                                        </li>
                                    </ul>
                                </div>


                                <!-- Customer Rating END -->

                                <hr class="my-0"> <!-- Divider -->


                                <hr class="my-0">

                                <!-- Amenities START -->
                                <div class="card card-body rounded-0 rounded-bottom p-4">
                                    <!-- Title -->
                                    <h6 class="mb-2">Amenities</h6>
                                    <!-- Amenities group -->
                                    <div class="col-12">
                                        <!-- Checkbox -->
                                        <!-- <div class="form-check">
                                            <input class="form-check-input" type="checkbox"
                                                  value="All" id="all">
                                            <label class="form-check-label" for="all">All</label>
                                        </div> -->
                                        <!-- Checkbox -->
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox"
                                                   id="ac">
                                            <label class="form-check-label" for="ac">Air
                                                Conditioning</label>
                                        </div>
                                        <!-- Checkbox -->
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox"
                                                   id="bar">
                                            <label class="form-check-label" for="bar">Bar</label>
                                        </div>
                                        <!-- Checkbox -->
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox"
                                                   id="bonfire">
                                            <label class="form-check-label" for="bonfire">Bonfire</label>
                                        </div>
                                        <!-- Checkbox -->
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox"
                                                   id="busnserv">
                                            <label class="form-check-label" for="busnserv">Business
                                                Services</label>
                                        </div>
                                        <!-- Checkbox -->
                                        <div class="form-check">
                                            <input class="form-check-input" class="amenities-checkbox" type="checkbox"
                                                   id="caretak">
                                            <label class="form-check-label" for="caretak">Caretaker</label>
                                        </div>

                                        <!-- Collapse body -->
                                        <div class="multi-collapse collapse" id="amenitiesCollapes">
                                            <!-- Checkbox -->
                                            <div class="form-check">
                                                <input class="form-check-input" class="amenities-checkbox"
                                                       type="checkbox" id="dining">
                                                <label class="form-check-label" for="dining">Dining</label>
                                            </div>
                                            <!-- Checkbox -->
                                            <div class="form-check">
                                                <input class="form-check-input" class="amenities-checkbox"
                                                       type="checkbox" id="internet">
                                                <label class="form-check-label" for="internet">Free
                                                    Internet</label>
                                            </div>
                                            <!-- Checkbox -->
                                            <div class="form-check">
                                                <input class="form-check-input" class="amenities-checkbox"
                                                       type="checkbox" id="hairnet">
                                                <label class="form-check-label" for="hairnet">Hair nets</label>
                                            </div>
                                            <!-- Checkbox -->
                                            <div class="form-check">
                                                <input class="form-check-input" class="amenities-checkbox"
                                                       type="checkbox" id="mask">
                                                <label class="form-check-label" for="mask">Masks</label>
                                            </div>


                                        </div>
                                        <!-- Collapse button -->
                                        <a class="p-0 mb-0 mt-2 btn-more d-flex align-items-center collapsed"
                                           data-bs-toggle="collapse" href="#amenitiesCollapes" role="button"
                                           aria-expanded="false" aria-controls="amenitiesCollapes">
                                            See <span class="see-more ms-1">more</span><span
                                                    class="see-less ms-1">less</span><i
                                                    class="fa-solid fa-angle-down ms-2"></i>
                                        </a>
                                    </div>
                                </div>
                                <!-- Amenities END -->
                            </form><!-- Form End -->
                        </div>
                        <!-- Buttons -->
                        <div class="d-flex justify-content-between p-2 p-xl-0 mt-xl-4">
                            <button type="button" class="btn btn-link p-0 mb-0" id="clearAll">Clear all</button>
                            <!-- <button class="btn btn-primary mb-0">Filter Result</button> -->
                        </div>
                    </div>
                    <!-- Responsive offcanvas body END -->
                </aside>
                <!-- Left sidebar END -->

                <!-- Main content START -->
                <div class="col-xl-8 col-xxl-9">
                    <div class="vstack gap-4">

                        <!-- Card item START -->
                        <?php
                        include 'db.php';
                        $bedType = isset($_GET['bedType']) ? $_GET['bedType'] : '';
                        $selectedCity = isset($_GET['city']) ? $_GET['city'] : '';
                        $selectedDestination = isset($_POST['destination']) ? $_POST['destination'] : '';

                        // Construct the SQL query based on the presence of bedType, selectedCity, selectedDestination, or selectedPickup_location
                        if (!empty($bedType)) {
                            $sql = "SELECT * FROM hotelnew WHERE bedType = ? AND status='active' ORDER BY baseprice";
                            $stmt = $conn->prepare($sql);
                            $stmt->bind_param("s", $bedType);
                        } elseif (!empty($selectedDestination)) {
                            // $sql = "SELECT * FROM hotelnew WHERE city = ? AND status='active' ORDER BY baseprice";
                            $sql = "SELECT h.*, d.price AS min_price, d.discount AS min_discount
FROM hotelnew h
LEFT JOIN hoteldetails d 
    ON h.hotelId = d.hotelId
WHERE h.city = ? 
AND h.status = 'active'
AND d.price = (
    SELECT MIN(price) 
    FROM hoteldetails 
    WHERE hotelId = h.hotelId
)
ORDER BY d.price ASC";
                            $stmt = $conn->prepare($sql);
                            $stmt->bind_param("s", $selectedDestination);
                        } elseif (!empty($selectedCity)) {
                            // $sql = "SELECT * FROM hotelnew WHERE city = ? AND status='active' ORDER BY baseprice";
                            $sql = "SELECT h.*, d.price AS min_price, d.discount AS min_discount
FROM hotelnew h
LEFT JOIN hoteldetails d 
    ON h.hotelId = d.hotelId
WHERE h.city = ? 
AND h.status = 'active'
AND d.price = (
    SELECT MIN(price) 
    FROM hoteldetails 
    WHERE hotelId = h.hotelId
)
ORDER BY d.price ASC";
                            $stmt = $conn->prepare($sql);
                            $stmt->bind_param("s", $selectedCity);
                        } else {
                            $sql = "SELECT * FROM hotelnew WHERE status='active' ORDER BY baseprice";
                            $stmt = $conn->prepare($sql);
                        }

                        $stmt->execute();
                        $result = $stmt->get_result();

                        if ($result->num_rows > 0) {
                            while ($rowhotel = $result->fetch_assoc()) {
// room price
$roomPrice = !empty($rowhotel['min_price']) ? $rowhotel['min_price'] : $rowhotel['baseprice'];

// room discount only
$discount = !empty($rowhotel['min_discount']) ? $rowhotel['min_discount'] : 0;

// strike price
$baseprice = $roomPrice;

// final price
$price = floor($roomPrice - ($roomPrice * $discount / 100));

// extras
if ($adults > 3) {
    $price += 100 * ($adults - 3);
}
if ($children > 4) {
    $price += 50 * ($children - 4);
}
if ($rooms > 1) {
    $price += 500 * ($rooms - 1);
}
                               
                                $tax = $rowhotel['tax'];
                                // $discount = $rowhotel['basediscount'];


                                $PopularType = $rowhotel['PopularType'];
                                $PopularTypenewArray = explode(',', $PopularType);
                                // $baseprice = $price; // Calculate base price as price + tax
                                // $discountedPrice = floor($baseprice - ($baseprice * ($discount / 100))); // Calculate discounted price
                               $discountedPrice = $price;
                                $taxAmount = $price + $tax;
                                $hotelimg = $rowhotel['hotelimg'];

                                $hotelId = $rowhotel['hotelId'];
                                $hotelname = $rowhotel['hotelname'];
                                $city = $rowhotel['city'];
                                $state = $rowhotel['state'];
                                // $baseprice = $rowhotel['baseprice'];
                                // $baseprice = $price;
                                $hoteltype = $rowhotel['hoteltype'];
                                  

                                 echo '<div class="card list-layout-block rounded-3 p-1" data-price="' . $price . '">';
                                 echo '<div class="card shadow p-2">';
                                echo ' <form id="wishlistForm' . $hotelId . '" action="hotel-detail" method="post">';
                                echo '<div class="row g-0">';
                                echo '<!-- Card img -->';
                                echo '<div class="col-md-5 position-relative">';
                                echo '<!-- Overlay item -->';
                                // echo '<div class="position-absolute top-0 start-0 z-index-1 m-2">';
                                // if($rowhotel['basediscount']>0){
                                // echo '<div class="badge text-bg-danger" id="pricerange">' . $rowhotel['basediscount'] . '% Off</div>';}
                                // echo '</div>';
                                echo '<!-- Slider START -->';
                                echo '            <div class="tiny-slider arrow-round arrow-xs arrow-dark overflow-hidden rounded-2">';
                                echo '                <div class="tiny-slider-inner" data-autoplay="true" data-arrow="true" data-dots="false" data-items="1">';

                                $hotelImages = array_filter(array_map('trim', explode(',', $rowhotel['hotelimg'])));

                                foreach ($hotelImages as $image) {

                                    echo '                    <div><img style="height:264px;width:352px;" src="assets/images/Hotelimages/' . trim($image) . '" alt="Card image"></div>';
                                }
                                echo '                </div>';
                                echo '            </div>';
                                echo '<!-- Slider END -->';
                                echo '</div>';
                                echo '<!-- Card body -->';
                                echo '<div class="col-md-7">';
                                echo '<div class="card-body py-md-2 d-flex flex-column h-100 position-relative">';
                                echo '<!-- Rating and buttons -->';
                                echo '<div class="d-flex justify-content-between align-items-center rating">';

                                // Retrieve and calculate overall rating
                                $query = "SELECT AVG(rating) AS overall_rating FROM review_table WHERE hotelId = '$hotelId'";
                                $rating_result = $conn->query($query);
                                $overall_rating = 0;

                                if ($rating_result->num_rows > 0) {
                                    $rating_data = $rating_result->fetch_assoc();
                                    $overall_rating = $rating_data['overall_rating'];
                                }

                                // Ensure the minimum rating is 1
                                if ($overall_rating < 1) {
                                    $overall_rating = 1;
                                }

                                echo '<ul class="list-inline mb-2">
                                      <li class="list-inline-item me-1 h6 fw-light mb-0 rating-value">' . number_format($overall_rating, 1) . '/5</li>';

                                for ($i = 1; $i <= 5; $i++) {
                                    if ($i <= floor($overall_rating)) {
                                        echo '<li class="list-inline-item me-0 success text-success star-rating-icon"><i class="fa-solid fa-star text-warning"></i></li>';
                                    } elseif ($i == ceil($overall_rating) && ($overall_rating - floor($overall_rating)) >= 0.5) {
                                        echo '<li class="list-inline-item me-0"><i class="fa-solid fa-star-half-alt text-warning"></i></li>';
                                    } else {
                                        echo '<li class="list-inline-item me-0"><i class="fa-solid fa-star-alt text-secondary"></i></li>';
                                    }
                                }

                                echo '</ul>';

                                echo '<ul class="list-inline mb-0 z-index-2">';
                                echo '<!-- Heart icon -->';
                                echo '<li class="list-inline-item">';


                                echo '<span class="label bg-light-success text-success hotel-type-label" style="display:none;">' . $rowhotel['hoteltype'] . '</span>';



                                echo '<input type="hidden" name="hotelimg" value="' . $hotelimg . '">';

                                echo '<input type="hidden" name="hotelId" value="' . $hotelId . '">';
                                echo '<input type="hidden" name="hotelname" value="' . $hotelname . '">';
                                echo '<input type="hidden" name="city" value="' . $city . '">';
                                echo '<input type="hidden" name="state" value="' . $rowhotel['state'] . '">';
                                echo '<input type="hidden" name="baseprice" value="' . $baseprice . '">';
                                echo '<input type="hidden" name="discountedprice" value="' . $discountedPrice . '">';

                                // Adding the 'checkinoutlist' field
                                echo '<input type="hidden" name="checkinoutlist" value="' . (isset($_POST['checkinout']) ? $_POST['checkinout'] : (isset($_GET['checkinout']) ? $_GET['checkinout'] : date('Y-m-d'))) . '">';
                                if((isset($_SESSION['user_id']))){
                                $wis="select * from wishlistdata WHERE email = '$email'  AND hotelId = '$hotelId'";
                                  $reswis=$conn->query($wis);
                                 
                                echo '<button type="button" class="btn btn-sm btn-round btn-light" id="wishlistButton' . $hotelId . '"  onclick="addToWishlist(\'' . $hotelId . '\', \'' . $hotelimg . '\', \'' . $hotelname . '\', \'' . $city . '\', \'' . $state . '\', \'' . $baseprice . '\', \'' . $discountedPrice . '\')">';
                                if($reswis->num_rows>0){
                                    echo '<i class="fa-solid fa-fw fa-heart red-heart"  ></i>';
                                }
                                else{
                                    echo '<i class="fa-solid fa-fw fa-heart" ></i>';
                                }
                           
                                echo '</button>';

                            }
                                echo '</li>';

                                echo '</ul>';
                                echo '</div>';
                                echo '<!-- Title -->';

                                echo '<h5 class="card-title mb-1">' . $rowhotel['hotelname'] . '</h5>';
                                echo '<small><i class="bi bi-geo-alt me-2"></i>' . $rowhotel['city'] . '<span class="ms-2"></span>' . $rowhotel['state'] . '<span class="ms-2"></span>' . $rowhotel['country'] . '</small>';
                                echo '<!-- Amenities -->';
                                echo '<ul class="nav nav-divider mt-3" id="facilityList">';
                                $amenities = isset($rowhotel['amenities']) ? explode(',', $rowhotel['amenities']) : array();
                                for ($i = 0; $i < count($amenities); $i++) {
                                    $displayStyle = $i < 3 ? 'display: inline;' : 'display: none;';
                                    echo '<li class="nav-item amenity amenities" style="' . $displayStyle . '">' . $amenities[$i] . '</li>';
                                }
                                echo '</ul>';
                                echo '<!-- List -->';
                                echo '<ul class="list-group list-group-borderless small mb-0 mt-2">';
                                echo '<li class="list-group-item d-flex text-danger p-0">';
                                $cancellationOption = $rowhotel['cancellationoption'];
                                if ($cancellationOption === "Non Refundable") {
                                    $icon = '<i class="bi bi-exclamation-triangle-fill text-danger me-2"></i>';
                                    // Wrap cancellation option with span tag with Bootstrap danger color
                                    $cancellationOption = '<span class="text-danger">' . $cancellationOption . '</span>';
                                } else {
                                    $icon = '<i class="bi bi-check-circle-fill text-success me-2"></i>';
                                    // Wrap cancellation option with span tag with Bootstrap success color
                                    $cancellationOption = '<span class="text-success">' . $cancellationOption . '</span>';
                                }

                                echo $icon . $cancellationOption;
                                echo '</li>';
                                $popularTypes = isset($rowhotel['PopularType']) ? explode(',', $rowhotel['PopularType']) : array();
                                foreach ($popularTypes as $index => $popularType) {
                                    $id = 'popularType' . ($index + 1);
                                    // Container for both the checkbox and the UI model

                                    echo '<div class="popular-type-container">';
                                    // Checkbox with UI model
                                    echo '<div class="form-check"  style="display: none;">';
                                    echo '<input class="form-check-input popular-type-checkbox" type="checkbox" value="' . $popularType . '" id="hotel_cb_' . $id . '">';
                                    echo '<label class="form-check-label" for="hotel_cb_' . $id . '">' . $popularType . '</label>';
                                    echo '</div>';
                                    // UI model
                                    echo '<li id="hotel_' . $id . '" class="list-group-item d-flex text-success p-0" style="display: none;">';
                                    echo '    <i class="bi bi-patch-check-fill me-2"></i>' . $popularType;
                                    echo '</li>';
                                    echo '</div>';
                                }
                                echo '</ul>';
                                // echo '<!-- Price and Button -->';
                                // echo '<div class="d-sm-flex justify-content-sm-between align-items-center mt-3 mt-md-auto">';
                                // echo '<div class="d-flex align-items-center">';
                                // echo '<h5 class="fw-bold mb-0 me-1"> <span  id="discountPrice">₹' . $discountedPrice . '</span> </h5>';
                                // echo '<span class="mb-0 me-2">/day</span>';
                                // echo '<span class="text-decoration-line-through mb-0">₹' . $rowhotel['baseprice'] . '</span>';
                                // echo '</div>';
                                // echo '<div class="mt-3 mt-sm-0">';
                                // echo '<button type="submit" formaction="hotel-detail?hotelId=' . $rowhotel['hotelId'] . '&checkinout=' . (isset($_POST['checkinout']) ? $_POST['checkinout'] : (isset($_GET['checkinout']) ? $_GET['checkinout'] : date('Y-m-d'))) . '" class="btn btn-sm btn-dark mb-0 w-100">Select Room</button>';
                                // echo '</div>';
                                // echo '</div>';
                                // echo '</div>';
                                // echo '</div>';
                                // echo '</div>';
                                // echo '</div>';
                                echo '<!-- Price and Button -->';
echo '<div class="d-sm-flex justify-content-sm-between align-items-center mt-3 mt-md-auto">';
// echo '<div class="d-flex align-items-center">';


// // ✅ Final price
// echo '<h5 class="fw-bold mb-0 me-1"> <span id="discountPrice">₹' . $price . '</span> </h5>';
// echo '<span class="mb-0 me-2">/day</span>';

// // ✅ Strike price (correct one)
// echo '<span class="text-decoration-line-through mb-0">₹' . $baseprice . '</span>';

// echo '</div>';
echo '<div class="d-flex flex-column">';

// ✅ Updated text
echo '<small class="text-muted mb-1">Room price starting from</small>';

// price row
echo '<div class="d-flex align-items-center">';
echo '<h5 class="fw-bold mb-0 me-1">₹' . $price . '</h5>';
echo '<span class="mb-0 me-2">/day</span>';
echo '<span class="text-decoration-line-through text-muted">₹' . $baseprice . '</span>';
echo '</div>';

echo '</div>';
echo '<div class="mt-3 mt-sm-0">';
echo '<button type="submit" formaction="hotel-detail?hotelId=' . $rowhotel['hotelId'] . '&checkinout=' . (isset($_POST['checkinout']) ? $_POST['checkinout'] : (isset($_GET['checkinout']) ? $_GET['checkinout'] : date('Y-m-d'))) . '" class="btn btn-sm btn-dark mb-0 w-100">Select Room</button>';
echo '</div>';
echo '</div>';
echo '</div>';
echo '</div>';
echo '</div>';
echo '</div>';
                                echo '<input type="hidden" value="' . (isset($_POST['checkinout']) ? $_POST['checkinout'] : (isset($_GET['checkinout']) ? $_GET['checkinout'] : date('Y-m-d'))) . '" name="checkinoutlist">';
                                echo '<input type="hidden" name="adults" id="hiddenAdults" value="' . $adults . '">
           <input type="hidden" name="pricelist" id="hiddenprice" value="' . $price . '">
                                                        <input type="hidden" name="children" id="hiddenChildren"
                                                               value="' . $children . '">
                                                        <input type="hidden" name="rooms" id="hiddenRooms" value="' . $rooms . '">';
                                echo '</form>';
                                echo '</div>';
                            }
                        } else {
                            echo "Hotels Not Available";
                        }

                        $stmt->close();
                        $conn->close();
                        ?>
                <!-- Toast HTML (Bottom Center) -->
<!-- Toast HTML (Bottom Center) -->
 <!-- Wishlist Toast -->
<div class="toast-container position-fixed top-0 start-50 translate-middle-x p-3" style="z-index: 1100;">
    <div id="wishlistToast" class="toast align-items-center text-bg-danger border-0">
        <div class="d-flex">
            <div class="toast-body" id="wishlistToastMessage"></div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    </div>
</div>

<script>
function addToWishlist(hotelId, hotelImages, hotelname, city, state, baseprice, discountedPrice) {
    var wishlistButton = document.getElementById('wishlistButton' + hotelId);
    var heartIcon = wishlistButton ? wishlistButton.querySelector('i.fa-heart') : null;
    var isWishlisted = heartIcon ? heartIcon.classList.contains('red-heart') : false;

    if (isWishlisted) {
        // Remove from wishlist
        var xhr = new XMLHttpRequest();
        xhr.open("POST", "remove_from_wishlist", true);
        xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
        xhr.onreadystatechange = function () {
            if (xhr.readyState === 4) {
                if (xhr.status === 200) {
                    // Expecting plain text or JSON. Let's handle both.
                    var message = xhr.responseText;
                    if (message.includes("successfully")) {
                        showToast(message, "success");
                        if (heartIcon) heartIcon.classList.remove('red-heart');
                    } else {
                        showToast(message, "danger");
                    }
                } else {
                    showToast("Failed to remove hotel from wishlist.", "danger");
                }
            }
        };
        xhr.send("hotelId=" + hotelId);
    } else {
        // Add to wishlist
        var hotelDetails = { hotelId, hotelImages, hotelname, city, state, baseprice, discountedPrice };
        var xhr = new XMLHttpRequest();
        xhr.open("POST", "hotel-addwish", true);
        xhr.setRequestHeader("Content-Type", "application/json");
        xhr.onreadystatechange = function () {
            if (xhr.readyState === 4) {
                if (xhr.status === 200) {
                    var response = JSON.parse(xhr.responseText);
                    if (response && response.message) {
                        var toastType = (response.message === "Hotel added to wishlist successfully!") ? "success" : "danger";
                        showToast(response.message, toastType);
                        if (toastType === "success" && heartIcon) {
                            heartIcon.classList.add('red-heart');
                        }
                    }
                } else {
                    showToast("Failed to add hotel to wishlist.", "danger");
                }
            }
        };
        xhr.send(JSON.stringify(hotelDetails));
    }
}

// Toast function
function showToast(message, type = "danger") {
    var toastEl = document.getElementById('wishlistToast');
    var toastBody = document.getElementById('wishlistToastMessage');

    toastEl.classList.remove('text-bg-danger', 'text-bg-success');
    toastEl.classList.add(type === 'success' ? 'text-bg-success' : 'text-bg-danger');

    toastBody.innerText = message;

    var toast = new bootstrap.Toast(toastEl, { delay: 3000 });
    toast.show();
}
</script>
                        <!-- =======================
                        Hotel list END -->
                        <!----------------------------Amenities filter start------------------------------------ -->


<script>
document.addEventListener('DOMContentLoaded', function () {
    // Event listeners for all checkboxes and slider
    var checkboxes = [
        'ac', 'bar', 'bonfire', 'busnserv', 'caretak', 'dining', 'internet',
        'hairnet', 'mask', 'popularType1', 'popularType2', 'popularType3',
        'hotelType2', 'hotelType3', 'hotelType4', 'hotelType5',
        'hotelType6', 'hotelType7', 'hotelType8', 'hotelType9', 'hotelType10',
        'fourplus', 'fourhigher', 'threeplus', 'threehigher'
    ];

    checkboxes.forEach(function (id) {
        var el = document.getElementById(id);
        if (el) el.addEventListener('change', filterAmenities);
    });

    var priceSlider = document.getElementById('price_range');
    if (priceSlider) priceSlider.addEventListener('input', updateSliderValues);

    var filteredHotels = [];

    function filterAmenities() {
        filteredHotels = [];

        var anyCheckboxChecked = checkboxes.some(id => document.getElementById(id) && document.getElementById(id).checked);

        if (!anyCheckboxChecked) {
            var hotels = document.querySelectorAll('.card.list-layout-block');
            hotels.forEach(hotel => hotel.style.display = '');
            updateSliderValues();
            return;
        }

        var hotels = document.querySelectorAll('.card.list-layout-block');

        hotels.forEach(hotel => {
            var hotelType = hotel.querySelector('.hotel-type-label')?.textContent.trim() || '';
            var rating = parseFloat(hotel.querySelector('.rating-value')?.textContent.trim() || 0);
            var amenities = Array.from(hotel.querySelectorAll('.amenities')).map(a => a.textContent.trim());
            var popularLabels = Array.from(hotel.querySelectorAll('.list-group-item.text-success')).map(l => l.textContent.trim());

            var show = (
                (document.getElementById('ac')?.checked && amenities.includes('Air Conditioning')) ||
                (document.getElementById('bar')?.checked && amenities.includes('Bar')) ||
                (document.getElementById('bonfire')?.checked && amenities.includes('Bonfire')) ||
                (document.getElementById('busnserv')?.checked && amenities.includes('Business Services')) ||
                (document.getElementById('caretak')?.checked && amenities.includes('Caretaker')) ||
                (document.getElementById('dining')?.checked && amenities.includes('Dining')) ||
                (document.getElementById('internet')?.checked && amenities.includes('Free Internet')) ||
                (document.getElementById('hairnet')?.checked && amenities.includes('Hair nets')) ||
                (document.getElementById('mask')?.checked && amenities.includes('Masks')) ||
                (document.getElementById('popularType1')?.checked && popularLabels.includes('Free Breakfast Included')) ||
                (document.getElementById('popularType2')?.checked && popularLabels.includes('Pay At Hotel Available')) ||
                (document.getElementById('popularType3')?.checked && popularLabels.includes('Free Cancellation Available')) ||
                (document.getElementById('hotelType2')?.checked && hotelType.includes('Hotel')) ||
                (document.getElementById('hotelType3')?.checked && hotelType.includes('Apartment')) ||
                (document.getElementById('hotelType4')?.checked && hotelType.includes('Resort')) ||
                (document.getElementById('hotelType5')?.checked && hotelType.includes('Villa')) ||
                (document.getElementById('hotelType6')?.checked && hotelType.includes('Lodge')) ||
                (document.getElementById('hotelType7')?.checked && hotelType.includes('Guest House')) ||
                (document.getElementById('hotelType8')?.checked && hotelType.includes('Cottage')) ||
                (document.getElementById('hotelType9')?.checked && hotelType.includes('Beach Hut')) ||
                (document.getElementById('hotelType10')?.checked && hotelType.includes('Farm house')) ||
                (document.getElementById('fourplus')?.checked && rating >= 4.5) ||
                (document.getElementById('fourhigher')?.checked && rating >= 4) ||
                (document.getElementById('threeplus')?.checked && rating >= 3.5) ||
                (document.getElementById('threehigher')?.checked && rating >= 3)
            );

            if (show) {
                hotel.style.display = '';
                filteredHotels.push(hotel);
            } else {
                hotel.style.display = 'none';
            }
        });

        if (filteredHotels.length === 0) {
            showToast("No results found.", "danger");
        }

        updateSliderValues();
    }

    function isAnyFilterApplied() {
        return checkboxes.some(id => document.getElementById(id) && document.getElementById(id).checked);
    }

    function updateSliderValues() {
        var priceRangeSlider = document.getElementById('price_range');
        var maxValueLabel = document.querySelector('.max-value');
        var hotelListings = document.querySelectorAll('.card.list-layout-block');

        if (!priceRangeSlider) return;

        var currentMaxValue = parseInt(priceRangeSlider.value);
        if (maxValueLabel) maxValueLabel.textContent = "₹" + currentMaxValue;

        hotelListings.forEach(hotelListing => {
            var hotelPrice = parseInt(hotelListing.getAttribute('data-price')) || 0;

            if (!isAnyFilterApplied()) {
                hotelListing.style.display = hotelPrice <= currentMaxValue ? '' : 'none';
            } else {
                hotelListing.style.display = filteredHotels.includes(hotelListing) && hotelPrice <= currentMaxValue ? '' : 'none';
            }
        });
    }

    function clearAll(e) {
        if (e) e.preventDefault();
        checkboxes.forEach(id => {
            var el = document.getElementById(id);
            if (el) el.checked = false;
        });

        var priceRangeSlider = document.getElementById('price_range');
        if (priceRangeSlider) priceRangeSlider.value = priceRangeSlider.defaultValue;

        filteredHotels = [];
        filterAmenities();
    }

    document.getElementById('clearAll')?.addEventListener('click', clearAll);

    // --- Toast Function ---
    function showToast(message, type = "danger") {
        var toastEl = document.getElementById('liveToast');
        var toastBody = document.getElementById('toastMessage');

        toastEl.classList.remove('text-bg-danger', 'text-bg-success');
        toastEl.classList.add(type === 'success' ? 'text-bg-success' : 'text-bg-danger');

        toastBody.innerText = message;

        var toast = new bootstrap.Toast(toastEl, { delay: 3000 });
        toast.show();
    }
});
</script>

                        <!----------------------------Amenities filter end------------------------------------ -->
</main>
<!-- **************** MAIN CONTENT END **************** -->
<!-- Initialize Flatpickr -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        flatpickr("#checkinout", {
            minDate: "today",
            maxDate: new Date().fp_incr(30), // 30 days from now
            mode: "range",
            dateFormat: "Y-m-d",
        });
    });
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



<!-- Vendors -->
<script src="assets/vendor/flatpickr/js/flatpickr.min.js"></script>
<script src="assets/vendor/choices/js/choices.min.js"></script>
<script src="assets/vendor/tiny-slider/tiny-slider.js"></script>
<script src="assets/vendor/nouislider/nouislider.min.js"></script>

<!-- ThemeFunctions -->
<script src="assets/js/functions.js"></script>

</body>
</html>