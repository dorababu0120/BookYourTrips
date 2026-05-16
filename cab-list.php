<?php
session_start();
$isUserSignedIn = isset($_SESSION['user_id']);
$imageUpdated = true;
if (isset($_SESSION['user_id'])) {
    include "db.php";
    if(isset($_POST['pickup'])){

$user_id = $_SESSION['user_id'] ?? 0;

$pickup = $_POST['pickup'];
$drop = $_POST['drop'];
$date = $_POST['onewaydate'];
$time = $_POST['onewaytime'];

$check = mysqli_query($conn,"SELECT * FROM location WHERE register_id='$user_id'");

if(mysqli_num_rows($check) > 0){

mysqli_query($conn,"UPDATE location SET 
origin='$pickup',
destination='$drop',
TripDate='$date',
TripTime='$time'
WHERE register_id='$user_id'");

}else{

mysqli_query($conn,"INSERT INTO location
(register_id,origin,destination,TripDate,TripTime)
VALUES
('$user_id','$pickup','$drop','$date','$time')");

}

}


    $user_id = $_SESSION['user_id'];

    $sql = "SELECT * FROM register WHERE userid = '$user_id'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $user_data = $result->fetch_assoc();
        $image = $user_data['image'];
        $fname = $user_data['firstname'];
        $email = $user_data['email'];
        $_SESSION["useremail"] = $email;
        $displayName = $fname ? $fname : substr($email, 0, 4);
        $file_path = "assets/user/" . $image;

        // Profile completeness check (must be done before any HTML output to allow header redirection)
        $mobile = $user_data['mobile'] ?? '';
        $lname = $user_data['lastname'] ?? '';
        if (empty($fname) || empty($lname) || empty($mobile)) {
            $_SESSION['toast'] = "Please Update Profile.";
            $_SESSION['toast_type'] = "danger";
            header("Location: profile.php");
            exit;
        }
    }
}

?>

<?php
$distance = 0.0;
$duration = "";
    $origin = "";
    $destination = "";
    $pickupDate = "";
    $pickupTime = "";
    $dropDate = "";
    $dropTime = "";
    $selectedHours = "";
    $pickupCitySafe = "";
    $extractedCitySafe = "";

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $selected_option = isset($_POST["inlineRadioOptions"]) ? $_POST["inlineRadioOptions"] : null;
        $origin = "";
        $destination = "";
        $pickupDate = "";
        $pickupTime = "";
        $dropDate = "";
        $dropTime = "";
        $selectedHours = "";


    switch ($selected_option) {
        case "Oneway":
            $origin = $_POST["onewaypickup"];
           
            
            $destination = $_POST["onewaydrop"];
            $pickupDate = $_POST["onewaydate"];
            $pickupTime = $_POST["onewaytime"];
            break;
        case "RoundTrip":
            $origin = $_POST["roundpickup"];
            $destination = $_POST["rounddrop"];
            $pickupDate = $_POST["rounddate"];
            $pickupTime = $_POST["roundtime"];
            $dropDate = $_POST["roundreturndate"];
            $dropTime = $_POST["roundreturntime"];
            break;
        case "AirportFrom":
            $origin = $_POST["frompickup"];
            $destination = $_POST["fromdrop"];
            $pickupDate = $_POST["airportfromdate"];
            $pickupTime = $_POST["airportfromtime"];

            break;
        case "AirportTo":
            $origin = $_POST["topickup"];
            $destination = $_POST["todrop"];
            $pickupDate = $_POST["airporttodate"];
            $pickupTime = $_POST["airporttotime"];
            break;
        /* case "Hourly":
            $origin = $_POST["hourlypickup"];
            $pickupDate = $_POST["hourlydate"];
            $pickupTime = $_POST["hourlytime"];
            $selectedHours = $_POST["hourlyhours"];
            break; */


        default:
            break;
    }
}

    // Initialize pickupCitySafe for non-POST or empty origin cases
    if (empty($pickupCitySafe) && isset($_GET['location'])) {
        include_once "db.php";
        $origin = $_GET['location']; // Treat location as origin if coming from GET
        $pickupCityRaw = trim(explode(",", $origin)[0]);
        $pickupCitySafe = mysqli_real_escape_string($conn, $pickupCityRaw);
    }
    include "db.php";
    if(!empty($origin)) {
        $pickupCityRaw = trim(explode(",", $origin)[0]);
        $pickupCitySafe = mysqli_real_escape_string($conn, $pickupCityRaw);
        $originSafe = mysqli_real_escape_string($conn, $origin);
        
        // Capture extracted city from hidden field in Cab.php
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            if (isset($_POST['pickup_city']) && !empty($_POST['pickup_city'])) {
                $extractedCitySafe = mysqli_real_escape_string($conn, $_POST['pickup_city']);
                $_SESSION['extracted_city'] = $extractedCitySafe;
            } else {
                // Clear session if new search doesn't provide a city
                unset($_SESSION['extracted_city']);
                $extractedCitySafe = "";
            }
        } elseif (isset($_SESSION['extracted_city'])) {
            $extractedCitySafe = $_SESSION['extracted_city'];
        }
    }

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        if (!empty($destination)) {
            $apiKey = "AIzaSyCz0QKP5dW8_G7GOgN7vH8EwelZer8vb_M";
            $url = "https://maps.googleapis.com/maps/api/distancematrix/json?origins=" . urlencode($origin) . "&destinations=" . urlencode($destination) . "&key=" . $apiKey;

            $response = file_get_contents($url);
            $data = json_decode($response, true);

            if ($data["status"] == "OK") {
                $distanceText = $data["rows"][0]["elements"][0]["distance"]["text"];
                $duration = $data["rows"][0]["elements"][0]["duration"]["text"];
                $distance = (float)preg_replace('/[^0-9.]/', '', $distanceText);
                
                // Double distance and duration for RoundTrip searches
                if ($selected_option == 'RoundTrip') {
                    $distance *= 2;
                    if (!empty($duration) && count($parts = explode(' ', $duration)) >= 3) {
                        $hours = (int)$parts[0];
                        $mins = (int)$parts[2];
                        $totalMin = $hours * 60 + $mins;
                        $totalMin *= 2;
                        $h = floor($totalMin / 60);
                        $m = $totalMin % 60;
                        $duration = "$h hours $m mins";
                    }
                }
            } else {
                $distance = "Traveling distance";
                $duration = "";
            }
        }

        $user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : "";
        if ($user_id !== "") {
            $check = "SELECT * FROM location WHERE register_id='$user_id'";
            $result = $conn->query($check);

            if($result->num_rows > 0){
                $sql = "UPDATE location SET 
                distance='$distance',
                duration='$duration',
                origin='$origin',
                destination='$destination',
                TripDate='$pickupDate',
                TripTime='$pickupTime',
                ReturnDate='$dropDate',
                ReturnTime='$dropTime',
                RouteType='$selected_option',
                SelectedHours='$selectedHours'
                WHERE register_id='$user_id'";
            } else {
                $sql = "INSERT INTO location
                (register_id,distance,duration,origin,destination,TripDate,TripTime,ReturnDate,ReturnTime,RouteType,SelectedHours)
                VALUES
                ('$user_id','$distance','$duration','$origin','$destination','$pickupDate','$pickupTime','$dropDate','$dropTime','$selected_option','$selectedHours')";
            }
            $conn->query($sql);
        }
    }
?>
<!-- ============================Title Tag Display Start================================== -->
<?php
include 'db.php';
$fromloc = $toloc = "";

if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];

    $user_id = $conn->real_escape_string($user_id);
    $sql = "SELECT * FROM location WHERE register_id = '$user_id'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $loc_data = $result->fetch_assoc();
        $fromloc = $loc_data['origin'];
        $toloc = $loc_data['destination'];
    }

    $conn->close();
}
?>
<!-- ============================Title Tag Display End================================== -->

<!DOCTYPE html>
<html lang="en">

<head>
    <title>Cab List <?php echo htmlspecialchars($fromloc); ?> - <?php echo htmlspecialchars($toloc); ?> - BookYourTrips</title>

    <!-- Meta Tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="author" content="">
    <meta name="Keyword" content="book your cab">
    <meta name="description" content="Explore our extensive cab list to find the perfect ride for your travel needs. Choose from a variety of reliable and affordable taxi options for a comfortable journey.">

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

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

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


    <!-- Theme CSS -->
    <link rel="stylesheet" type="text/css" href="assets/css/style.css">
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

    .pick {
        padding: 14px;
        background-color: #f5f5f6;
        border-radius: 15px;
        border: none;
    }

    .drop {
        padding: 14px;
        background-color: #f5f5f6;
        border-radius: 15px;
        border: none;
    }

    .pick {
        padding: 14px;
        background-color: #f5f5f6;
        border-radius: 15px;
        border: none;
    }

    .drop {
        padding: 14px;
        background-color: #f5f5f6;
        border-radius: 15px;
        border: none;
    }

    .form-select {
        --bs-form-select-bg-img: ;
    }

    /* .displayCount {
        position: relative;
        top: -325px;
        left: -310px;
    }

    @media(max-width:768px) {
        .displayCount {
            position: relative;
            top: -460px;
            left: -5px;
        }
    } */
    input[type="range"] {
        appearance: none;
        -webkit-appearance: none;
        width: 80%;
        height: 10px;
        border-radius: 5px;
        background-color: #5143D9;
        height: 6px;

    }

    input[type="range"]::-webkit-slider-thumb {
        appearance: none;
        -webkit-appearance: none;
        width: 15px;
        height: 15px;
        border-radius: 50%;
        background-color: black;
        cursor: pointer;

    }

    .flatpickr-day,
    span.flatpickr-weekday,
    .flatpickr-months .flatpickr-month {
        color: #1d1d36;
    }

    .form-label {
        margin-bottom: 0.5rem;
        font-weight: 400;
        color: var(--bs-gray-500);
        margin-left: 10px;
    }
</style>
</head>


<body class="has-navbar-mobile">
    
    <!-- Header START -->
    <header class="navbar-light header-sticky">
        <!-- Logo Nav START -->
        <nav class="navbar navbar-expand-xl">
            <div class="container">
                <!-- Logo START -->
                <a class="navbar-brand" href="https://www.bookyourtrips.co.in/">
                    <img class="light-mode-item navbar-brand-item" src="assets/images/image_bookyourtrips_logo.png" alt="logo" style="margin-top:-10px;">
                    <img class="dark-mode-item navbar-brand-item" src="assets/images/image_bookyourtrips_logo.png" alt="logo">

                </a>
                <!-- Logo END -->
                <!-- Nav category menu START -->
                <div class="navbar-collapse collapse" id="navbarCategoryCollapse">
                    <ul class="navbar-nav navbar-nav-scroll nav-pills-primary-soft text-center  p-2 p-xl-0">
                        <!-- Nav item Hotel -->
                        <li class="nav-item"><a class="nav-link " href="index"><i class="fa-solid fa-hotel me-2"></i>Hotel</a>
                        </li>

                        <!-- Nav item Flight -->
                        <li class="nav-item"><a class=" nav-link" href="flight"><i class="fa-solid fa-plane me-2"></i>Flight</a>
                        </li>

                        <!-- Nav item Tour -->
                        <li class="nav-item"><a class="nav-link" href="tour"><i class="fa-solid fa-globe-americas me-2"></i>Tour</a></li>
                        <!-- Nav item Cabs -->
                        <li class="nav-item"><a class="nav-link active" href="cab"><i class="fa-solid fa-car me-2"></i>Cab</a>
                        </li>
                        <li class="nav-item"><a class="nav-link " href="about"><i class="fa-solid fa-circle-info me-2"></i>AboutUs</a>
                    </li>
                        <li class="nav-item dropdown dropdown-fullwidth">
                            <a class="nav-link dropdown-toggle" href="#" id="hotelMenu" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Find a Cab</a>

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

                                        <!-- Cab Type -->
                                        <div class="col-lg-3">
                                            <h6 class="mb-3"><i class="bi bi-list-ul text-primary me-2"></i>Cab Type</h6>
                                            <hr class="my-2">
                                            <ul class="list-unstyled">
                                                <li><a class="dropdown-item" href="#">Sedan</a>
                                                </li>
                                                <li><a class="dropdown-item" href="#">Micro</a>
                                                </li>
                                                <li><a class="dropdown-item" href="#">HATCHBACK</a>
                                                </li>
                                                <li><a class="dropdown-item" href="#">SUV</a>
                                                </li>
                                                <li><a class="dropdown-item" href="#">Coupe</a>
                                                </li>
                                            </ul>
                                        </div>
                                        <!-- Category -->
                                        <div class="col-lg-3">
                                            <h6 class="mb-3"><i class="bi bi-grid-3x3-gap text-primary me-2"></i>Category
                                            </h6>
                                            <hr class="my-2">
                                            <ul class="list-unstyled">
                                                <li><a class="dropdown-item" href="#"><i class="fa-solid fa-car fa-fw me-2"></i>One Way</a></li>
                                                <li><a class="dropdown-item" href="#"><i class="fa-solid fa-car fa-fw me-2"></i>Round Trip</a></li>
                                                <li><a class="dropdown-item" href="#"><i class="fa-solid fa-car fa-fw me-2"></i>Airport From</a></li>
                                                <li><a class="dropdown-item" href="#"><i class="fa-solid fa-car fa-fw me-2"></i>Airport To</a></li>
                                                <li><a class="dropdown-item" href="#"><i class="fa-solid fa-car fa-fw me-2"></i>Hourly</a></li>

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
                     <a href="sign-in" class="btn btn-white mb-0">Register Now</a>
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
                            echo '<li class="nav-item"><a class="nav-link" href="agentssignin">Listing</a></li>';
                        }
                        ?>
                        <li class="nav-item"><a class="nav-link" href="contact"></i>Contact us</a></li>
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

                    <?php
                    if (isset($_SESSION['user_id'])) {
                        include "notification.php";
                    }
                    ?>
                    <!-- Notification dropdown END -->

                    <!-- Profile dropdown START -->
                    <?php
                    if (isset($_SESSION['user_id'])) {

                        echo '
            <li class="nav-item ms-3 dropdown">
                <!-- Avatar -->
                <a class="avatar avatar-sm p-0" href="#" id="profileDropdown" role="button" data-bs-auto-close="outside" data-bs-display="static" data-bs-toggle="dropdown" aria-expanded="false">
                    ' . (isset($_SESSION['user_id']) && $user_data['image'] ? '<img class="avatar-img rounded-circle shadow" src="assets/images/user/' . $image . '" alt="avatar">' : '<img class="avatar-img rounded-circle shadow" src="assets/images/user/Profile.png" alt="avatar">') . '
                </a>

                <ul class="dropdown-menu dropdown-animation dropdown-menu-end shadow pt-3" aria-labelledby="profileDropdown">
                    <!-- Profile info -->
                    <li class="px-3 mb-3">
                        <div class="d-flex align-items-center">
                            <!-- Avatar -->
                            <div class="avatar me-3">
                                ' . (isset($_SESSION['user_id']) && $user_data['image'] ? '<img class="avatar-img rounded-circle shadow" src="assets/images/user/' . $image . '" alt="avatar">' : '<img class="avatar-img rounded-circle shadow" src="assets/images/user/Profile.png" alt="avatar">') . '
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
                <li><a class="dropdown-item" href="cab-bookings"><i class="bi bi-bookmark-check fa-fw me-2"></i>My Bookings</a></li>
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
						<p class="mb-0 para">Login your agent account</p>
					</div>
				</div></a>	</div>
				<div class="options">
												<a href="sign-in" class="">												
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
Search START -->
        <?php
        // Initialize variables with sensible defaults
        // Preference: 1. $_POST (active search), 2. $row (stored location from DB), 3. User defaults
        
        $default_pickup = "Hyderabad, Telangana, India";
        $default_drop = "Bengaluru, Karnataka, India";
        $default_airport_pickup = "Rajiv Gandhi International Airport, Hyderabad, India";
        $default_airport_drop = "Kempegowda International Airport, Bengaluru, India";

        $onewaypickup = $_POST['onewaypickup'] ?? ($loc_data['origin'] ?? $default_pickup);
        $onewaydrop = $_POST['onewaydrop'] ?? ($loc_data['destination'] ?? $default_drop);
        $onewaydate = $_POST['onewaydate'] ?? ($loc_data['TripDate'] ?? date('Y-m-d'));
        $onewaytime = $_POST['onewaytime'] ?? ($loc_data['TripTime'] ?? "");

        $roundpickup = $_POST['roundpickup'] ?? ($loc_data['origin'] ?? $default_pickup);
        $rounddrop = $_POST['rounddrop'] ?? ($loc_data['destination'] ?? $default_drop);
        $rounddate = $_POST['rounddate'] ?? ($loc_data['TripDate'] ?? date('Y-m-d'));
        $roundtime = $_POST['roundtime'] ?? ($loc_data['TripTime'] ?? "");
        $roundreturndate = $_POST['roundreturndate'] ?? ($loc_data['ReturnDate'] ?? date('Y-m-d'));
        $roundreturntime = $_POST['roundreturntime'] ?? ($loc_data['ReturnTime'] ?? "");

        $frompickup = $_POST['frompickup'] ?? ($loc_data['origin'] ?? $default_airport_pickup);
        $fromdrop = $_POST['fromdrop'] ?? ($loc_data['destination'] ?? $default_drop);
        $airportfromdate = $_POST['airportfromdate'] ?? ($loc_data['TripDate'] ?? date('Y-m-d'));
        $airportfromtime = $_POST['airportfromtime'] ?? ($loc_data['TripTime'] ?? "");

        $topickup = $_POST['topickup'] ?? ($loc_data['origin'] ?? $default_pickup);
        $todrop = $_POST['todrop'] ?? ($loc_data['destination'] ?? $default_airport_drop);
        $airporttodate = $_POST['airporttodate'] ?? ($loc_data['TripDate'] ?? date('Y-m-d'));
        $airporttotime = $_POST['airporttotime'] ?? ($loc_data['TripTime'] ?? "");

        $hourlypickup = $_POST['hourlypickup'] ?? ($loc_data['origin'] ?? $default_pickup);
        $hourlydate = $_POST['hourlydate'] ?? ($loc_data['TripDate'] ?? date('Y-m-d'));
        $hourlytime = $_POST['hourlytime'] ?? ($loc_data['TripTime'] ?? "");
        $hourlyhours = $_POST['hourlyhours'] ?? ($loc_data['SelectedHours'] ?? "4 hr 80 kms");
        
        // Debug logging (optional, can be removed later)
        ?>
        <script>
            window.onload = function() {
                showActiveRadioButtonName(); // Call the function on page load
            };

            function showActiveRadioButtonName() {
                // Get all radio buttons
                var radioButtons = document.getElementsByName('inlineRadioOptions');

                // Loop through radio buttons to find the checked one
                for (var i = 0; i < radioButtons.length; i++) {
                    if (radioButtons[i].checked) {
                        // Update the content of the span element with the active radio button's label
                        document.getElementById('activeRadioButtonName').innerText = radioButtons[i].nextElementSibling.innerText;
                        break; // Break the loop once the checked radio button is found
                    }
                }
            }
        </script>
        <?php
        /* if (isset($selected_option) && $selected_option == "Hourly" && !empty($origin) && !empty($pickupDate) && !empty($pickupTime) && !empty($selectedHours) && $_SERVER["REQUEST_METHOD"] == "POST") {
            if (isset($_SESSION['user_id'])) {
                include "db.php";
                $user_id = $_SESSION['user_id'];
                $sql = "UPDATE location SET origin = '$origin', destination = '', TripDate='$pickupDate', TripTime='$pickupTime', RouteType='$selected_option', SelectedHours='$selectedHours' WHERE register_id = '$user_id'";

                if ($conn->query($sql) === TRUE) {

                    echo "";
                } else {
                    echo "Error updating record: " . $conn->error;
                }

            }
        } */
        ?>
        <section class="bg-primary">
            <div class="container">
                <form action="" method="POST">
                    
                    <div class="row">
                        <div class="col-12">
                            <!-- Booking from START -->
                            <div class="form-control-bg-light bg-mode border p-4 rounded-3">
                                <div class="row g-4">
                                    <!-- Nav tabs START -->
                                    <div class="col-lg-7">
                                        <?php $current_tab = isset($_POST['inlineRadioOptions']) ? $_POST['inlineRadioOptions'] : (isset($loc_data['RouteType']) ? $loc_data['RouteType'] : 'Oneway'); ?>
                                        <div class="nav nav-pills mb-3" id="pills-tab" role="tablist">
                                            <!-- One Way -->
                                            <div class="form-check form-check-inline <?php echo $current_tab == 'Oneway' ? 'active' : ''; ?>" id="cab-one-way-tab" data-bs-toggle="pill" data-bs-target="#cab2-one-way" role="tab" aria-controls="cab2-one-way" aria-selected="<?php echo $current_tab == 'Oneway' ? 'true' : 'false'; ?>">
                                                <input class="form-check-input " type="radio" name="inlineRadioOptions" id="cabRadio1" value="Oneway" <?php echo $current_tab == 'Oneway' ? 'checked' : ''; ?> onclick="showDiv('cab2-one-way', this)" onchange="showActiveRadioButtonName()">
                                                <label class="form-check-label" for="cabRadio1">One Way</label>
                                            </div>
                                            <!-- Round Trip -->
                                            <div class="form-check form-check-inline <?php echo $current_tab == 'RoundTrip' ? 'active' : ''; ?>" id="cab-round-way-tab" data-bs-toggle="pill" data-bs-target="#cab2-round-way" role="tab" aria-controls="cab2-round-way" aria-selected="<?php echo $current_tab == 'RoundTrip' ? 'true' : 'false'; ?>">
                                                <input class="form-check-input" type="radio" name="inlineRadioOptions" id="cabRadio2" value="RoundTrip" <?php echo $current_tab == 'RoundTrip' ? 'checked' : ''; ?> onclick="showDiv('cab2-round-way', this)" onchange="showActiveRadioButtonName()">
                                                <label class="form-check-label" for="cabRadio2">Round Trip</label>
                                            </div>
                                            <!-- Airport From -->
                                            <div class="form-check form-check-inline <?php echo $current_tab == 'AirportFrom' ? 'active' : ''; ?>" id="cab-airport-from-tab" data-bs-toggle="pill" data-bs-target="#cab2-airport-from" role="tab" aria-controls="cab2-airport-from" aria-selected="<?php echo $current_tab == 'AirportFrom' ? 'true' : 'false'; ?>">
                                                <input class="form-check-input" type="radio" name="inlineRadioOptions" id="cabRadio3" value="AirportFrom" <?php echo $current_tab == 'AirportFrom' ? 'checked' : ''; ?> onclick="showDiv('cab2-airport-from', this)" onchange="showActiveRadioButtonName()">
                                                <label class="form-check-label" for="cabRadio3">Airport From</label>
                                            </div>
                                            <!-- Airport To -->
                                            <div class="form-check form-check-inline <?php echo $current_tab == 'AirportTo' ? 'active' : ''; ?>" id="cab-airport-to-tab" data-bs-toggle="pill" data-bs-target="#cab2-airport-to" role="tab" aria-controls="cab2-airport-to" aria-selected="<?php echo $current_tab == 'AirportTo' ? 'true' : 'false'; ?>">
                                                <input class="form-check-input" type="radio" name="inlineRadioOptions" id="cabRadio4" value="AirportTo" <?php echo $current_tab == 'AirportTo' ? 'checked' : ''; ?> onclick="showDiv('cab2-airport-to', this)" onchange="showActiveRadioButtonName()">
                                                <label class="form-check-label" for="cabRadio4">Airport To</label>
                                            </div>
                                            <!-- Hourly -->
                                            <!-- <div class="form-check form-check-inline <?php echo $current_tab == 'Hourly' ? 'active' : ''; ?>" id="cab-hourly-tab" data-bs-toggle="pill" data-bs-target="#cab2-hourly" role="tab" aria-controls="cab2-hourly" aria-selected="<?php echo $current_tab == 'Hourly' ? 'true' : 'false'; ?>">
                                                <input class="form-check-input" type="radio" name="inlineRadioOptions" id="cabRadio5" value="Hourly" <?php echo $current_tab == 'Hourly' ? 'checked' : ''; ?> onclick="showDiv('cab2-hourly', this)" onchange="showActiveRadioButtonName()">
                                                <label class="form-check-label" for="cabRadio5">Hourly</label>
                                            </div> -->
                                        </div>
                                    </div>
                                    <!-- Nav tabs END -->
                                </div>


                                <!-- Tab content START -->
                                <div class="tab-content mt-0" id="pills-tabContent">
                                    <!-- One way tab START -->
                                    <div class="tab-pane fade <?php echo $current_tab == 'Oneway' ? 'show active' : ''; ?>" id="cab2-one-way" role="tabpanel" aria-labelledby="cab-one-way-tab">
                                        <div class="row g-4 align-items-center">
                                            <div class="col-xl-10">
                                                <div class="row g-4">
                                                    <!-- Pickup -->
                                                    <div class="col-md-6 col-xl-4 position-relative">
                                                        <div class="form-size-lg">
                                                            <label class="form-label">Pickup</label>
                                                            <input type="text" class="form-select pick" data-search-enabled="true" name="onewaypickup" id="onewaypick" value='<?php echo $onewaypickup  ?>' placeholder="Enter Pickup Location">
                                                        </div>
                                                        <div class="btn-flip-icon z-index-9 mt-2 mt-md-1">
                                                            <button type="button" class="btn btn-dark shadow btn-round mt-4" onclick="onewayswap()"><i class="fa-solid fa-right-left" id="arrowicon"></i></button>
                                                        </div>
                                                    </div>

                                                    <!-- Drop -->
                                                    <div class="col-md-6 col-xl-4">
                                                        <div class="form-size-lg">
                                                            <label class="form-label">Drop</label>
                                                            <input type="text" class="form-select drop" data-search-enabled="true" name="onewaydrop" id="onewaydrop" value='<?php echo (isset($onewaydrop) ? $onewaydrop : "") ?>' placeholder="Enter Drop Location">
                                                        </div>
                                                    </div>


                                                    <!-- Date -->
                                                    <div class="col-md-6 col-xl-2">
                                                        <label class="form-label">Pickup Date</label>
                                                        <input type="text" class="form-control form-control-lg flatpickr choosedate" id="pickupDate" name="onewaydate" placeholder="Select date" value="<?php echo isset($onewaydate) ? $onewaydate : date('Y-m-d'); ?>" data-min-date="<?php echo date('Y-m-d'); ?>">
                                                    </div>

                                                    <!-- Time -->
                                                    <div class="col-md-6 col-xl-2">
                                                        <label class="form-label">Pickup time</label>
                                                        <?php 
                                                            $display_onewaytime = (!empty($onewaytime) ? $onewaytime : (isset($loc_data['TripTime']) && (empty($selected_option) || $selected_option == 'Oneway') ? $loc_data['TripTime'] : '')); 
                                                            $formatted_onewaytime = !empty($display_onewaytime) ? date('h:i A', strtotime($display_onewaytime)) : '';
                                                        ?>
                                                        <input type="text" class="form-control form-control-lg flatpickr" id="pickupTime" name="onewaytime" data-enableTime="true" data-noCalendar="true" placeholder="Select time" value="<?php echo $formatted_onewaytime; ?>">
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-xl-2 d-grid mt-xl-auto">
                                                <button type="submit" class="btn btn-primary full-width fw-medium" name="submit" id="updatebutton">
                                                    Update
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- One way tab END -->
                                    <script>
                                        function onewayswap() {
                                            console.log("Swap button clicked!"); // Check if function is being called
                                            var pickupValue = document.getElementById('onewaypick').value;
                                            var dropValue = document.getElementById('onewaydrop').value;
                                            document.getElementById('onewaypick').value = dropValue;
                                            document.getElementById('onewaydrop').value = pickupValue;
                                        }
                                    </script>

                                    <!-- Round way tab END -->
                                    <div class="tab-pane fade <?php echo $current_tab == 'RoundTrip' ? 'show active' : ''; ?>" id="cab2-round-way" role="tabpanel" aria-labelledby="cab-round-way-tab">
                                        <div class="row g-4 align-items-center">
                                            <div class="col-xl-12">
                                                <div class="row g-4">
                                                    <!-- Leaving From -->
                                                    <div class="col-md-6 col-xl-6 position-relative">
                                                        <div class="form-size-lg">
                                                            <label class="form-label">Pickup</label>
                                                            <input type="text" class="form-select pick" data-search-enabled="true" name="roundpickup" id="roundpick" value='<?php echo (isset($roundpickup) ? $roundpickup : "") ?>' placeholder="Enter Pickup Location">
                                                        </div>
                                                        <div class="btn-flip-icon z-index-9 mt-2 mt-md-1">
                                                            <button type="button" class="btn btn-dark shadow btn-round mt-4" onclick="roundswap()"><i class="fa-solid fa-right-left" id="arrowicon"></i></button>
                                                        </div>
                                                    </div>

                                                    <!-- Going To -->
                                                    <div class="col-md-6 col-xl-6">
                                                        <div class="form-size-lg">
                                                            <label class="form-label">Drop</label>
                                                            <input type="text" class="form-select drop" data-search-enabled="true" name="rounddrop" id="rounddrop" value='<?php echo (isset($rounddrop) ? $rounddrop : "") ?>' placeholder="Enter Drop Location">
                                                        </div>
                                                    </div>

                                                    <!-- Date and Time for Pickup -->
                                                    <div class="col-md-6 col-xl-3">
                                                        <label class="form-label">Pickup Date</label>
                                                        <input type="text" class="form-control form-control-lg flatpickr choosedateActive" name="rounddate" placeholder="Select date" value="<?php echo isset($rounddate) ? $rounddate : date('Y-m-d'); ?>" data-min-date="<?php echo date('Y-m-d'); ?>">
                                                    </div>
                                                    <div class="col-md-6 col-xl-3">
                                                        <label class="form-label">Pickup Time</label>
                                                        <?php 
                                                            $display_roundtime = (!empty($roundtime) ? $roundtime : (isset($loc_data['TripTime']) && (empty($selected_option) || $selected_option == 'RoundTrip') ? $loc_data['TripTime'] : '')); 
                                                            $formatted_roundtime = !empty($display_roundtime) ? date('h:i A', strtotime($display_roundtime)) : '';
                                                        ?>
                                                        <input type="text" class="form-control form-control-lg flatpickr" name="roundtime" id="roundtime" data-enableTime="true" data-noCalendar="true" placeholder="Select time" value="<?php echo $formatted_roundtime; ?>">
                                                    </div>

                                                    <!-- Date and Time for Return -->
                                                    <div class="col-md-6 col-xl-3">
                                                        <label class="form-label">Return Date</label>
                                                        <input type="text" class="form-control form-control-lg flatpickr choosereturndateActive" name="roundreturndate" placeholder="Select date" value="<?php echo isset($roundreturndate) ? $roundreturndate : date('Y-m-d'); ?>" data-min-date="<?php echo date('Y-m-d'); ?>">
                                                    </div>
                                                    <div class="col-md-6 col-xl-3">
                                                        <label class="form-label">Return Time</label>
                                                        <?php 
                                                            $display_roundreturntime = (!empty($roundreturntime) ? $roundreturntime : (isset($loc_data['ReturnTime']) && (empty($selected_option) || $selected_option == 'RoundTrip') ? $loc_data['ReturnTime'] : '')); 
                                                            $formatted_roundreturntime = !empty($display_roundreturntime) ? date('h:i A', strtotime($display_roundreturntime)) : '';
                                                        ?>
                                                        <input type="text" class="form-control form-control-lg flatpickr" name="roundreturntime" data-enableTime="true" data-noCalendar="true" placeholder="Select time" value="<?php echo $formatted_roundreturntime; ?>">
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-xl-2 d-grid mt-xl-auto ">
                                                <button type="submit" class="btn btn-primary full-width fw-medium mt-3" name="submit" id="updatebutton">
                                                    Update
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Round way tab END -->
                                    <script>
                                        function roundswap() {
                                            console.log("Swap button clicked!"); // Check if function is being called
                                            var pickupValue = document.getElementById('roundpick').value;
                                            var dropValue = document.getElementById('rounddrop').value;
                                            document.getElementById('roundpick').value = dropValue;
                                            document.getElementById('rounddrop').value = pickupValue;
                                        }
                                    </script>
                                    <!-- Airport From START -->
                                    <div class="tab-pane fade <?php echo $current_tab == 'AirportFrom' ? 'show active' : ''; ?>" id="cab2-airport-from" role="tabpanel" aria-labelledby="cab-airport-from-tab">
                                        <div class="row g-4 align-items-center">
                                            <div class="col-xl-10">
                                                <div class="row g-4">
                                                    <!-- Pickup -->
                                                    <div class="col-md-6 col-xl-4 position-relative">
                                                        <div class="form-size-lg">
                                                            <label class="form-label" for="frompickvalue">Airport</label>
                                                            <!--														<select class="form-select js-choice" data-search-enabled="true" name="airportfrompickup" id="frompickup">
                                                        <option value="">Select Location</option>
                                                        <option value="new" <php if ($frompickup == 'new') echo 'selected'; ?>>New York</option>
                                                        <option value="can" <php if ($frompickup == 'can') echo 'selected'; ?>>Canada</option>
                                                        <option value="par" <php if ($frompickup == 'par') echo 'selected'; ?>>Paris</option>
                                                    </select>-->
                                                            <input type="text" class="form-select pick " data-search-enabled="true" name="frompickup" id="frompickvalue" value='<?php echo (isset($frompickup) ? $frompickup : "") ?>' placeholder="Enter Pickup Location">
                                                        </div>
                                                        <div class="btn-flip-icon z-index-9 mt-2 mt-md-1">
                                                            <button type="button" class="btn btn-dark shadow btn-round mt-4" onclick="fromswap()"><i class="fa-solid fa-right-left" id="arrowicon"></i></button>
                                                        </div>
                                                    </div>

                                                    <!-- Drop -->
                                                    <div class="col-md-6 col-xl-4">
                                                        <div class="form-size-lg">
                                                            <label class="form-label" for="fromdropvalue">To</label>
                                                            <!--														<select class="form-select js-choice" data-search-enabled="true" name="airportfromdrop" id="fromdrop">
                                                        <option value="">Select Location</option>
                                                        <option value="can" <php if ($fromdrop == 'can') echo 'selected'; ?>>Canada</option>
                                                        <option value="new" <php if ($fromdrop == 'new') echo 'selected'; ?>>New York</option>
                                                        <option value="par" <php if ($fromdrop == 'par') echo 'selected'; ?>>Paris</option>
                                                    </select>-->
                                                            <input type="text" class="form-select drop " data-search-enabled="true" name="fromdrop" id="fromdropvalue" value='<?php echo (isset($fromdrop) ? $fromdrop : "") ?>' placeholder="Enter Drop Location">
                                                        </div>
                                                    </div>

                                                    <!-- Date -->
                                                    <div class="col-md-6 col-xl-2">
                                                        <label class="form-label">Departure</label>
                                                        <input type="text" class="form-control form-control-lg flatpickr choosedate" name="airportfromdate" placeholder="Select date" value="<?php echo isset($airportfromdate) ? $airportfromdate : date('Y-m-d'); ?>" data-min-date="<?php echo date('Y-m-d'); ?>">
                                                    </div>

                                                    <!-- Time -->
                                                    <div class="col-md-6 col-xl-2">
                                                        <label class="form-label">Pickup time</label>
                                                        <?php 
                                                            $display_airportfromtime = (!empty($airportfromtime) ? $airportfromtime : (isset($loc_data['TripTime']) && (empty($selected_option) || $selected_option == 'AirportFrom') ? $loc_data['TripTime'] : '')); 
                                                            $formatted_airportfromtime = !empty($display_airportfromtime) ? date('h:i A', strtotime($display_airportfromtime)) : '';
                                                        ?>
                                                        <input type="text" class="form-control form-control-lg flatpickr" name="airportfromtime" id="airportfromtime" data-enableTime="true" data-noCalendar="true" placeholder="Select time" value="<?php echo $formatted_airportfromtime; ?>">
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-xl-2 d-grid mt-xl-auto">
                                                <button type="submit" class="btn btn-primary full-width fw-medium" name="submit" id="updatebutton">
                                                    Update
                                                </button>
                                            </div>

                                        </div>
                                    </div>
                                    <!-- Airport From END -->
                                    <!-- <script>
                                    function fromswap() {
                                        console.log("Swap button clicked!"); // Check if function is being called
                                        var pickupValue = document.getElementById('frompickvalue').value;
                                        var dropValue = document.getElementById('fromdropvalue').value;
                                        document.getElementById('frompickvalue').value = dropValue;
                                        document.getElementById('fromdropvalue').value = pickupValue;
                                    }
                                </script> -->
                                    <!-- Airport to START -->
                                    <div class="tab-pane fade <?php echo $current_tab == 'AirportTo' ? 'show active' : ''; ?>" id="cab2-airport-to" role="tabpanel" aria-labelledby="cab-airport-to-tab">
                                        <div class="row g-4 align-items-center">
                                            <div class="col-xl-10">
                                                <div class="row g-4">
                                                    <!-- Pickup -->
                                                    <div class="col-md-6 col-xl-4 position-relative">
                                                        <div class="form-size-lg">
                                                            <label class="form-label" for="topickvalue">From</label>
                                                            <!--														<select class="form-select js-choice" data-search-enabled="true" name="airporttopickup" id="topickup">
                                                        <option value="">Select Location</option>
                                                        <option value="new" <php if ($topickup == 'new') echo 'selected'; ?>>New York</option>
                                                        <option value="can" <php if ($topickup == 'can') echo 'selected'; ?>>Canada</option>
                                                        <option value="par" <php if ($topickup == 'par') echo 'selected'; ?>>Paris</option>
                                                    </select>-->
                                                            <input type="text" class="form-select pick " data-search-enabled="true" name="topickup" id="topickvalue" value='<?php echo (isset($topickup) ? $topickup : "") ?>' placeholder="Enter Pickup Location">
                                                        </div>
                                                        <div class="btn-flip-icon z-index-9 mt-2 mt-md-1">
                                                            <button type="button" class="btn btn-dark shadow btn-round mt-4" onclick="toswap()"><i class="fa-solid fa-right-left" id="arrowicon"></i></button>
                                                        </div>
                                                    </div>

                                                    <!-- Drop -->
                                                    <div class="col-md-6 col-xl-4">
                                                        <div class="form-size-lg">
                                                            <label class="form-label" for="todropvalue">Airport</label>
                                                            <!--														<select class="form-select js-choice" data-search-enabled="true" name="airporttodrop" id="todrop">
                                                        <option value="">Select Location</option>
                                                        <option value="can" <php if ($todrop == 'can') echo 'selected'; ?>>Canada</option>
                                                        <option value="new" <php if ($todrop == 'new') echo 'selected'; ?>>New York</option>
                                                        <option value="par" <php if ($todrop == 'par') echo 'selected'; ?>>Paris</option>
                                                    </select>-->
                                                            <input type="text" class="form-select drop " data-search-enabled="true" name="todrop" id="todropvalue" value='<?php echo (isset($todrop) ? $todrop : "") ?>' placeholder="Enter Drop Location">
                                                        </div>
                                                    </div>

                                                    <!-- Date -->
                                                    <div class="col-md-6 col-xl-2">
                                                        <label class="form-label">Departure</label>
                                                        <input type="text" class="form-control form-control-lg flatpickr choosedate" name="airporttodate" placeholder="Select date" value="<?php echo isset($airporttodate) ? $airporttodate : date('Y-m-d'); ?>" data-min-date="<?php echo date('Y-m-d'); ?>">
                                                        <!--<input type="text" class="form-control form-control-lg flatpickr" placeholder="Select date" value="<php echo isset($airporttodate) ? $airporttodate : date('Y-m-d'); ?>" data-min-date="<?php echo date('Y-m-d'); ?>">-->
                                                    </div>

                                                    <!-- Time -->
                                                    <div class="col-md-6 col-xl-2">
                                                        <label class="form-label">Pickup time</label>
                                                        <?php 
                                                            $display_airporttotime = (!empty($airporttotime) ? $airporttotime : (isset($loc_data['TripTime']) && (empty($selected_option) || $selected_option == 'AirportTo') ? $loc_data['TripTime'] : '')); 
                                                            $formatted_airporttotime = !empty($display_airporttotime) ? date('h:i A', strtotime($display_airporttotime)) : '';
                                                        ?>
                                                        <input type="text" class="form-control form-control-lg flatpickr" name="airporttotime" id="airporttotime" data-enableTime="true" data-noCalendar="true" placeholder="Select time" value="<?php echo $formatted_airporttotime; ?>">
                                                        <!--<input type="text" class="form-control form-control-lg flatpickr" data-enableTime="true" data-noCalendar="true" placeholder="Select time" value="<php echo isset($airporttotime) ? $airporttotime : '' ?>">-->
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-xl-2 d-grid mt-xl-auto">
                                                <button type="submit" class="btn btn-primary full-width fw-medium" name="submit" id="updatebutton">
                                                    Update
                                                </button>
                                            </div>

                                        </div>
                                    </div>
                                    <!-- Airport to END -->
                                    <!-- <script>
                                    function toswap() {
                                        console.log("Swap button clicked!"); // Check if function is being called
                                        var pickupValue = document.getElementById('topickvalue').value;
                                        var dropValue = document.getElementById('todropvalue').value;
                                        document.getElementById('topickvalue').value = dropValue;
                                        document.getElementById('todropvalue').value = pickupValue;
                                    }
                                </script> -->
                                    <!-- Hourly START -->
                                    <!-- <div class="tab-pane fade <?php echo $current_tab == 'Hourly' ? 'show active' : ''; ?>" id="cab2-hourly" role="tabpanel" aria-labelledby="cab-hourly-tab">
                                        <div class="row g-4 align-items-center">
                                            <div class="col-xl-10">
                                                <div class="row g-4">
                                                    
                                                    <div class="col-md-6 col-xl-4">
                                                        <div class="form-size-lg">
                                                            <label class="form-label">Pickup Location</label>
                                                            
                                                            <input type="text" class="form-select pick" data-search-enabled="true" name="hourlypickup" id="hourlypickup" value='<?php echo (isset($hourlypickup) ? $hourlypickup : "") ?>' placeholder="Enter Pickup Location">
                                                        </div>
                                                    </div>

                                                    
                                                    <div class="col-md-6 col-xl-2">
                                                        <label class="form-label">Pickup Date</label>
                                                        <input type="text" class="form-control form-control-lg flatpickr choosedate" name="hourlydate" placeholder="Select date" value="<?php echo isset($hourlydate) ? $hourlydate : date('Y-m-d'); ?>" data-min-date="<?php echo date('Y-m-d'); ?>">
                                                        
                                                    </div>

                                                    
                                                    <div class="col-md-6 col-xl-2">
                                                        <label class="form-label">Pickup time</label>
                                                        <?php 
                                                            $display_hourlytime = (!empty($hourlytime) ? $hourlytime : (isset($loc_data['TripTime']) && (empty($selected_option) || $selected_option == 'Hourly') ? $loc_data['TripTime'] : '')); 
                                                            $formatted_hourlytime = !empty($display_hourlytime) ? date('h:i A', strtotime($display_hourlytime)) : '';
                                                        ?>
                                                        <input type="text" class="form-control form-control-lg flatpickr" name="hourlytime" id="hourlytime" data-enableTime="true" data-noCalendar="true" placeholder="Select time" value="<?php echo $formatted_hourlytime; ?>">
                                                    </div>

                                                    <div class="col-md-6 col-xl-4">
                                                        <div class="form-size-lg">
                                                            <label class="form-label">Selected Hours</label>
                                                            <select class="form-select js-choice" data-search-enabled="true" aria-label=".form-select-sm" name="hourlyhours" id="selectHours">
                                                                <option value="">Select Hours</option>
                                                                <option value="1 hr 20 kms" <?php if ($hourlyhours == '1 hr 20 kms') echo 'selected'; ?>>
                                                                    1 hr 20 kms
                                                                </option>
                                                                <option value="2 hr 40 kms" <?php if ($hourlyhours == '2 hr 40 kms') echo 'selected'; ?>>
                                                                    2 hr 40 kms
                                                                </option>
                                                                <option value="3 hr 60 kms" <?php if ($hourlyhours == '3 hr 60 kms') echo 'selected'; ?>>
                                                                    3 hr 60 kms
                                                                </option>
                                                                <option value="4 hr 80 kms" <?php if ($hourlyhours == '4 hr 80 kms') echo 'selected'; ?>>
                                                                    4 hr 80 kms
                                                                </option>
                                                                <option value="5 hr 100 kms" <?php if ($hourlyhours == '5 hr 100 kms') echo 'selected'; ?>>
                                                                    5 hr 100 kms
                                                                </option>
                                                                <option value="6 hr 120 kms" <?php if ($hourlyhours == '6 hr 120 kms') echo 'selected'; ?>>
                                                                    6 hr 120 kms
                                                                </option>
                                                                <option value="7 hr 140 kms" <?php if ($hourlyhours == '7 hr 140 kms') echo 'selected'; ?>>
                                                                    7 hr 140 kms
                                                                </option>
                                                                <option value="8 hr 160 kms" <?php if ($hourlyhours == '8 hr 160 kms') echo 'selected'; ?>>
                                                                    8 hr 160 kms
                                                                </option>
                                                                <option value="9 hr 180 kms" <?php if ($hourlyhours == '9 hr 180 kms') echo 'selected'; ?>>
                                                                    9 hr 180 kms
                                                                </option>
                                                                <option value="10 hr 200 kms" <?php if ($hourlyhours == '10 hr 200 kms') echo 'selected'; ?>>
                                                                    10 hr 200 kms
                                                                </option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-xl-2 d-grid mt-xl-auto">
                                                <button type="submit" class="btn btn-primary full-width fw-medium" name="submit" id="updatebutton">
                                                    Update
                                                </button>
                                            </div>
                                        </div>
                                    </div> -->

                                    <!-- Hourly END -->
                                </div>
                                <!-- Tab content END -->
                            </div>
                            <!-- Booking from END -->
                        </div>
                    </div>
                </form>
            </div>
        </section>
        <!-- =======================
Search START -->


        <!----------------------Active options start---------------------->
        <script>
            // Trigger click event on the selected radio button upon page load
            document.addEventListener('DOMContentLoaded', function() {
                var selectedRadio = document.querySelector('input[name="inlineRadioOptions"]:checked');
                if (selectedRadio) {
                    selectedRadio.click();
                    var label = selectedRadio.labels[0].innerText;
                    document.getElementById('activeRadioButtonName').innerText = label;
                }
            });
        </script>
        <!----------------------Active options end---------------------->
        <!-- =======================
Titles START -->
        <?php

        include 'db.php';
        // $user_id = $_SESSION['user_id'];
        $user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : "";
        $sql = "SELECT * FROM location WHERE register_id = '$user_id'";

        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();

            // Only load distance from DB if it wasn't freshly calculated in this request
            if ($_SERVER["REQUEST_METHOD"] != "POST" || $distance == 0) {
                $distance = $row['distance'];
                $duration = $row['duration'];
            }
            // $RouteType = $row['RouteType'];
            $RouteType = isset($row['RouteType']) ? $row['RouteType'] : '';
            $SelectedHours = $row['SelectedHours'];

            if ($RouteType == 'RoundTrip' && $_SERVER["REQUEST_METHOD"] != "POST") {
                // Only multiply if it was loaded from DB (not fresh POST)
                $pDate = !empty($pickupDate) ? $pickupDate : (isset($row['TripDate']) ? $row['TripDate'] : '');
                $rDate = !empty($dropDate) ? $dropDate : (isset($row['ReturnDate']) ? $row['ReturnDate'] : '');
                
                if (!empty($pDate) && !empty($rDate)) {
                    $pickupDateTime = new DateTime($pDate);
                    $dropDateTime = new DateTime($rDate);
                    $intervals = ($pickupDateTime->diff($dropDateTime)->days) * 500;
                    $interval = $intervals - 500;
                }
                
                $distance *= 2;
                $parts = explode(' ', $duration);
                if (count($parts) >= 3) {
                    $hours = (int)$parts[0];
                    $mins = (int)$parts[2];
                    $totalMins = $hours * 60 + $mins;
                    $totalMins *= 2;
                    $hours = floor($totalMins / 60);
                    $mins = $totalMins % 60;
                    $duration = "$hours hours $mins mins";
                }
            }
        }

        $conn->close();
        ?>

        <section class="pt-6">
            <div class="container position-relative">

                <!-- Title and button START -->
                <div class="row">
                    <div class="col-12">
                        <div class="d-sm-flex justify-content-sm-between align-items-center">
                            <!-- Title -->
                            <div class="mb-2 mb-sm-0">
                                <!-- <h1 class="fs-3 mb-2"> 5 Cabs Available</h1> -->
                                <?php
                                include "db.php";
                                
                                if (!empty($pickupCitySafe)) {
                                    $sql_cond = "(LOWER(location) LIKE LOWER('%$pickupCitySafe%') OR LOWER('$originSafe') LIKE CONCAT('%', LOWER(location), '%')";
                                    if (!empty($extractedCitySafe)) {
                                        $sql_cond .= " OR LOWER(location) LIKE LOWER('%$extractedCitySafe%')";
                                    }
                                    $sql_cond .= ")";
                                    $sql = "SELECT * FROM cabs WHERE CabStatus='Active' AND $sql_cond";
                                } else {
                                    $sql = "SELECT * FROM cabs WHERE CabStatus='Active'";
                                }

                                // Determine active trip type and apply specific exclusion condition
                                $active_trip_count = isset($_POST['inlineRadioOptions']) ? $_POST['inlineRadioOptions'] : (isset($loc_data['RouteType']) ? $loc_data['RouteType'] : 'Oneway');
                                
                                // Specific filtering for Hourly packages
                                /* if ($active_trip_count == 'Hourly' && !empty($hourlyhours)) {
                                    $h_safe = mysqli_real_escape_string($conn, $hourlyhours);
                                    
                                    $parts = explode(' ', $hourlyhours);
                                    if (count($parts) >= 3) {
                                        $h_val = mysqli_real_escape_string($conn, $parts[0] . ' ' . $parts[1]);
                                        $k_val = mysqli_real_escape_string($conn, $parts[2]);
                                        $sql .= " AND hours = '$h_val' AND hourlykms = '$k_val'";
                                    }
                                } */

                                $exclude_condition_count = "";
                                
                                $pDateOneway_c = isset($_POST['onewaydate']) ? $_POST['onewaydate'] : '';
                                $pDateHourly_c = isset($_POST['hourlydate']) ? $_POST['hourlydate'] : '';
                                $pDateAirportFrom_c = isset($_POST['airportfromdate']) ? $_POST['airportfromdate'] : '';
                                $pDateAirportTo_c = isset($_POST['airporttodate']) ? $_POST['airporttodate'] : '';
                                $pDateRoundStart_c = isset($_POST['rounddate']) ? $_POST['rounddate'] : '';
                                $pDateRoundEnd_c = isset($_POST['roundreturndate']) ? $_POST['roundreturndate'] : '';

                                if ($active_trip_count == 'Oneway' && !empty($pDateOneway_c)) {
                                    $exclude_condition_count = "pickupdate = '$pDateOneway_c'";
                                } elseif ($active_trip_count == 'RoundTrip' && !empty($pDateRoundStart_c) && !empty($pDateRoundEnd_c)) {
                                    $exclude_condition_count = "(pickupdate BETWEEN '$pDateRoundStart_c' AND '$pDateRoundEnd_c') OR (returndate BETWEEN '$pDateRoundStart_c' AND '$pDateRoundEnd_c')";
                                /* } elseif ($active_trip_count == 'Hourly' && !empty($pDateHourly_c)) {
                                    $exclude_condition_count = "pickupdate = '$pDateHourly_c'"; */
                                } elseif ($active_trip_count == 'AirportFrom' && !empty($pDateAirportFrom_c)) {
                                    $exclude_condition_count = "pickupdate = '$pDateAirportFrom_c'";
                                } elseif ($active_trip_count == 'AirportTo' && !empty($pDateAirportTo_c)) {
                                    $exclude_condition_count = "pickupdate = '$pDateAirportTo_c'";
                                }

                                if (!empty($exclude_condition_count)) {
                                    $sql .= " AND cabid NOT IN (
                                        SELECT cab_booking_id 
                                        FROM billing_details 
                                        WHERE Status NOT IN ('Completed','User Cancel','Agent Reject','Agent Cancel')
                                        AND ($exclude_condition_count)
                                    )";
                                }

                                $result = mysqli_query($conn, $sql);

                                if ($result) {
                                    $row_count = mysqli_num_rows($result);
                                    echo "<h1 class='fs-3 mb-2 displayCount' id=\"filteredCount\">" . $row_count . " Cabs Available</h1>";
                                } else {
                                    echo "Error: " . mysqli_error($conn);
                                }

                                ?>

                                <!-- Divider -->
                                <!-- <ul class="nav nav-divider h6 mb-0">
                                <li class="nav-item">One-way trip</li>
                                <li class="nav-item">152 kms</li>
                                <li class="nav-item">2 Adults</li>
                            </ul> -->
                                <ul class="nav nav-divider h6 mb-0">
                                    <li class="nav-item"><span id="activeRadioButtonName"></span></li>
                                    <?php if(isset($loc_data['TripTime']) && !empty($loc_data['TripTime'])): ?>
                                        <li class="nav-item"><?php echo htmlspecialchars($loc_data['TripTime']); ?></li>
                                    <?php endif; ?>
                                    <!-- <php
                                if ($RouteType === 'Hourly' || $RouteType = '') {
                                    echo '<li class="nav-item">' . $SelectedHours . '</li>';
                                } else {
                                    echo '<li class="nav-item">' . $distance . ' Kms</li>';
                                    echo '<li class="nav-item">' . $duration . '</li>';
                                }
                                ?> -->
                                </ul>

                            </div>

                            <!-- Offcanvas Button -->
                            <div class="d-flex align-items-center mb-0">
                                <span id="filteredCount" class="badge bg-success me-3"></span>
                                <button class="btn btn-primary-soft btn-primary-check d-xl-none mb-0" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasSidebar" aria-controls="offcanvasSidebar">
                                    <i class="fa-solid fa-sliders-h me-1"></i> Show filters
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Title and button END -->

            </div>
        </section>
        <!-- =======================
Titles END -->
        <!-- <php
    if (isset($selected_option) && $selected_option == "Hourly" && !empty($origin) && !empty($pickupDate) && !empty($pickupTime) && !empty($selectedHours && $_SERVER["REQUEST_METHOD"] == "POST")) {
        include "db.php";
        $user_id = $_SESSION['user_id'];
        $sql = "UPDATE location SET origin = '$origin', destination = '', TripDate='$pickupDate', TripTime='$pickupTime', RouteType='$selected_option', SelectedHours='$selectedHours' WHERE register_id = '$user_id'";

        if ($conn->query($sql) === TRUE) {

            echo "";
        } else {
            echo "Error updating record: " . $conn->error;
        }

        $conn->close();
    }
    ?> -->


        <!-- <input type="text" name="hourlypickup" value="<?php echo $origin ?>" style="display:none">
        <input type="text" name="hourlydate" value="<?php echo $pickupDate ?>" style="display:none">
        <input type="text" name="hourlytime" value="<?php echo $pickupTime ?>" style="display:none">
        <input type="text" name="hourlyhours" value="<?php echo $selectedHours ?>" style="display:none"> -->
        <!--=======================Cab list START -->
        <section class="pt-0">
            <div class="container" data-sticky-container>
                <div class="row">

                    <!-- Left sidebar START -->
                    <aside class="col-xl-4 col-xxl-3">
                        <div data-sticky data-margin-top="80" data-sticky-for="1199">
                            <!-- Responsive offcanvas body START -->
                            <div class="offcanvas-xl offcanvas-end" tabindex="-1" id="offcanvasSidebar" aria-labelledby="offcanvasSidebarLabel">
                                <div class="offcanvas-header">
                                    <h5 class="offcanvas-title" id="offcanvasSidebarLabel">Advance Filters</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="offcanvas" data-bs-target="#offcanvasSidebar" aria-label="Close"></button>
                                </div>
                                <!-- Offcanvas body -->
                                <div class="offcanvas-body flex-column p-3 p-xl-0">
                                    <form class="rounded-3 shadow">
                                        <!-- Passenger capacity START -->
                                        <div class="card card-body rounded-0 rounded-top p-4">
                                            <!-- Title -->
                                            <h6 class="mb-2">Passenger capacity</h6>
                                            <!-- Checkbox -->
                                            <div class="form-check seatsCar">
                                                <input class="form-check-input seatsCar" type="checkbox" id="fourSeats">
                                                <label class="form-check-label " for="fourSeats">4 passenger seats</label>
                                            </div>
                                            <!-- Checkbox -->
                                            <div class="form-check seatsCar">
                                                <input class="form-check-input seatsCar" type="checkbox" id="sixSeats">
                                                <label class="form-check-label" for="sixSeats">6 passenger seats</label>
                                            </div>
                                        </div>
                                        <!-- Passenger capacity END -->

                                        <hr class="my-0"> <!-- Divider -->

                                        <!-- Price START -->
                                        <!-- <div class="card card-body rounded-0 p-4"> -->
                                        <!-- Title -->
                                        <!-- <h6 class="mb-2">Price</h6> -->
                                        <!-- Price group -->
                                        <!-- <div class="position-relative">
                                            <div class="noui-wrapper mb-2">
                                                <div class="d-flex justify-content-between">
                                                    <input type="text" class="text-body input-with-range-min" id="minPrice">
                                                    <input type="text" class="text-body input-with-range-max" id="maxPrice">
                                                </div>
                                                <div class="noui-slider-range mt-2" id="priceSlider" data-range-min='500' data-range-max='2000' data-range-selected-min='700' data-range-selected-max='1500'></div>
                                            </div>
                                        </div>
                                    </div> -->
                                        <div class="card card-body rounded-0 p-4">
                                            <div class="searchBar-single-title d-flex mb-3">
                                                <h6 class="sidebar-subTitle fs-6 fw-medium m-0">Pricing Range in ₹</h6>
                                            </div>
                                            <div class="range-values">
                                                <span class="max-value"></span>
                                            </div>
                                            <div class="searchBar-single-wrap">
                                                <input type="range" class="" name="price_range" value="20000" data-skin="round" data-type="double" min="0" max="20000" data-grid="false" id="price_range">
                                            </div>
                                        </div>
                                        <!-- Price END -->
                                        <script>
                                            document.addEventListener("DOMContentLoaded", function() {
                                                var priceRangeSlider = document.getElementById('price_range');
                                                var maxValueSpan = document.querySelector('.max-value');

                                                priceRangeSlider.addEventListener('input', updateMaxValue);

                                                function updateMaxValue() {
                                                    var currentValue = parseInt(priceRangeSlider.value);
                                                    maxValueSpan.textContent = currentValue;
                                                }

                                                updateMaxValue(); // Initialize with default value
                                            });
                                        </script>

                                        <!-- Price END -->


                                        <hr class="my-0"> <!-- Divider -->

                                        <!-- Car model START -->
                                        <div class="card card-body rounded-0 rounded-bottom p-4">
                                            <h6 class="mb-2">Car model</h6>
                                            <!-- Checkbox -->
                                            <div class="form-check">
                                                <input class="form-check-input model" type="checkbox" value="" id="Maruthi">
                                                <label class="form-check-label" for="Maruthi">Maruthi</label>
                                            </div>
                                            <!-- Checkbox -->
                                            <div class="form-check">
                                                <input class="form-check-input model" type="checkbox" value="" id="Tata">
                                                <label class="form-check-label" for="Tata">Tata</label>
                                            </div>
                                            <!-- Checkbox -->
                                            <div class="form-check">
                                                <input class="form-check-input model" type="checkbox" value="" id="Kia">
                                                <label class="form-check-label" for="Kia">Kia</label>
                                            </div>
                                            <!-- Checkbox -->
                                            <div class="form-check">
                                                <input class="form-check-input model" type="checkbox" value="" id="Honda">
                                                <label class="form-check-label" for="Honda">Honda</label>
                                            </div>
                                            <!-- Checkbox -->
                                            <div class="form-check">
                                                <input class="form-check-input model" type="checkbox" value="" id="Audi">
                                                <label class="form-check-label" for="Audi">Audi</label>
                                            </div>
                                            <!-- Checkbox -->
                                            <div class="form-check">
                                                <input class="form-check-input model" type="checkbox" value="" id="Mahindra">
                                                <label class="form-check-label" for="Mahindra">Mahindra</label>
                                            </div>
                                            <!-- Checkbox -->
                                            <div class="form-check">
                                                <input class="form-check-input model" type="checkbox" value="" id="Volkswagen">
                                                <label class="form-check-label" for="Volkswagen">Volkswagen</label>
                                            </div>
                                        </div>
                                        <!-- Car model END -->
                                    </form><!-- Form End -->
                                </div>

                                <!-- Buttons -->
                                <div class="d-flex justify-content-between p-2 p-xl-0 mt-xl-4">
                                    <button id="clearall" class="btn btn-link p-0 mb-0">Clear all</button>
                                    <!-- <button class="btn btn-primary mb-0">Filter Result</button> -->
                                </div>
                            </div>
                            <!-- Responsive offcanvas body END -->
                        </div>
                    </aside>
                    <!-- Left sidebar END -->

                    <!-- Main content START -->
                    <div class="col-xl-8 col-xxl-9" style="position: relative;">
                        <div class="vstack gap-4">

                            <!-- Alert box START -->
                            <!-- <div class="alert alert-warning border-warning rounded-3 mb-0" role="alert">
                            <h5>Why book a one-way trip with us?</h5>

                            <ul class="list-group list-group-borderless mb-0">
                                <li class="list-group-item d-flex text-body mb-0">
                                    <i class="fa-solid fa-check text-warning me-2"></i>Only one-side fare for your doorstep pickup & drop to destination.
                                </li>
                                <li class="list-group-item d-flex text-body mb-0">
                                    <i class="fa-solid fa-check text-warning me-2"></i>No hidden charges - Pay nothing extra than what's mentioned.
                                </li>
                                <li class="list-group-item d-flex text-body mb-0">
                                    <i class="fa-solid fa-check text-warning me-2"></i>Experienced & polite drivers with clean & comfortable cabs.
                                </li>
                            </ul>
                        </div> -->

                            <!-- Alert box END -->
                            <!--							<php
                        include "db.php";
                        $sql = "SELECT * FROM cabs";
                        $result = mysqli_query($conn, $sql);
                        if (mysqli_num_rows($result) > 0) {
                            $cabs = array();
                            while ($row = mysqli_fetch_assoc($result)) {
                                $cabs[] = $row;
                            }

                            usort($cabs, function ($a, $b) {
                                if ($a['rating'] != $b['rating']) {
                                    return $a['rating'] > $b['rating'] ? -1 : 1;
                                }
                                if ($a['discount'] != $b['discount']) {
                                    return $a['discount'] > $b['discount'] ? -1 : 1;
                                }
                                if ($a['review'] != $b['review']) {
                                    return $a['review'] > $b['review'] ? -1 : 1;
                                }
                                return 0;
                            });

                            // Display sorted data
                            foreach ($cabs as $row) {
                                echo ' Cab item START
<div class="card border p-4">
 Card body START
<div class="card-body p-0">
    <div class="row g-2 g-sm-4 mb-4">
         Card image
        <div class="col-md-4 col-xl-3">
            <div class="bg-light rounded-3 px-4 py-5">';
                                switch (ucfirst(strtolower(trim($row['carModel'])))) {
                                    case 'Sedan':
                                        echo '<img src="assets/images/cab/seadan.png" alt="">';
                                        break;
                                    case 'Suv':
                                        echo '<img src="assets/images/cab/suv.png" alt="">';
                                        break;
                                    case 'Hatchback':
                                        echo '<img src="assets/images/cab/hatchback.png" alt="">';
                                        break;
                                    case 'Coupe':
                                        echo '<img src="assets/images/cab/coupe.png" alt="">';
                                        break;
                                    case 'Convertible':
                                        echo '<img src="assets/images/cab/convertible.png" alt="">';
                                        break;
                                    case 'Lux':
                                        echo '<img src="assets/images/cab/lux.png" alt="">';
                                        break;
                                    case 'Micro':
                                        echo '<img src="assets/images/cab/micro.png" alt="">';
                                        break;
                                    default:
                                        echo '<img src="assets/images/cab/seadan.png" alt="">';
                                        break;
                                }
                                echo '</div>
        </div>

         Card title and rating
        <div class="col-sm-6 col-md-4 col-xl-6">
            <h4 class="card-title mb-2"><a href="cab-detail?carListId=' . $row['cabid'] . '" class="stretched-link">' . $row['company'] . ', ' . $row['carName'] . '</a></h4>
             Nav divider
            <ul class="nav nav-divider h6 fw-normal mb-2">
                <li class="nav-item">' . $row['carModel'] . '</li>
                <li class="nav-item">' . $row['carType'] . '</li>
                <li class="nav-item">' . $row['seats'] . '</li>
            </ul>

             Rating Star
            <ul class="list-inline mb-0">
                <li class="list-inline-item h6 fw-normal me-1 mb-0">' . $row['rating'] . '</li>';
                                for ($i = 1; $i <= 5; $i++) {
                                    if ($row['rating'] >= $i) {
                                        echo '<li class="list-inline-item me-0"><i class="bi bi-star-fill text-warning"></i></li>';
                                    } elseif ($row['rating'] >= $i - 0.5) {
                                        echo '<li class="list-inline-item me-0"><i class="bi bi-star-half text-warning"></i></li>';
                                    } else {
                                        echo '<li class="list-inline-item me-0"><i class="bi bi-star text-warning"></i></li>';
                                    }
                                }
                                echo '</ul>
        </div>

         Button
        <div class="col-sm-6 col-md-4 col-xl-3 text-sm-end">
             Discount
            <p class="text-danger mb-0">' . $row['discount'] . '% Off</p>
             Price
            <ul class="list-inline mb-1">
                <li class="list-inline-item text-decoration-line-through me-1">₹250</li>
                <li class="list-inline-item h5 mb-0">₹210</li>
            </ul>
            <a href="cab-detail?carListId=' . $row['cabid'] . '" class="btn btn-dark mb-0">Book Now</a>
        </div>
    </div>  Row END
</div>
 Card body END

 Card footer START
<div class="card-footer border-top p-0 pt-3">
    <div class="row">
        <div class="col-md-6">
            <ul class="list-group list-group-borderless mb-0">
                <li class="list-group-item d-flex pb-0 mb-0">
                    <span class="h6 fw-normal mb-0"><i class="bi bi-check-circle me-2"></i>' . $row['carDescrption'] . '</span>
                </li>
                <li class="list-group-item d-flex pb-0 mb-0">
                    <span class="h6 fw-normal mb-0"><i class="bi bi-check-circle me-2"></i>' . $row['carSpaceLarge'] . '</span>
                </li>
                <li class="list-group-item d-flex pb-0 mb-0">
                    <span class="h6 fw-normal mb-0"><i class="bi bi-check-circle me-2"></i>' . $row['fuel'] . ' Car</span>
                </li>
            </ul>
        </div>

         Info
        <div class="col-md-6">
            <ul class="list-group list-group-borderless mb-0">
                <li class="list-group-item d-flex h6 fw-light text-success pb-0 mb-0">
                    ' . $row['cancelation'] . '
                </li>
                <li class="list-group-item d-flex h6 fw-light text-success pb-0 mb-0">
                    ' . $row['waitingTime'] . '
                </li>
            </ul>
        </div>
    </div>
</div>
 card footer END
</div>
Cab item END ';
                            }
                        } else {
                            echo "No cabs found.";
                        }

                        mysqli_close($conn);
                        ?>-->


                            <?php
                            include "db.php";
                            

                            // 2. Cab Fetching Logic (Works for ALL users)
                            $pDateOneway = isset($_POST['onewaydate']) ? $_POST['onewaydate'] : '';
                            $pDateHourly = isset($_POST['hourlydate']) ? $_POST['hourlydate'] : '';
                            $pDateAirportFrom = isset($_POST['airportfromdate']) ? $_POST['airportfromdate'] : '';
                            $pDateAirportTo = isset($_POST['airporttodate']) ? $_POST['airporttodate'] : '';
                            $pDateRoundStart = isset($_POST['rounddate']) ? $_POST['rounddate'] : '';
                            $pDateRoundEnd = isset($_POST['roundreturndate']) ? $_POST['roundreturndate'] : '';

                            // Only validate Round Trip range if it's a RoundTrip search
                            $active_trip = isset($_POST['inlineRadioOptions']) ? $_POST['inlineRadioOptions'] : (isset($loc_data['RouteType']) ? $loc_data['RouteType'] : 'Oneway');

                            if ($active_trip == 'RoundTrip' && !empty($pDateRoundStart) && !empty($pDateRoundEnd)) {
                                $start = new DateTime($pDateRoundStart);
                                $end = new DateTime($pDateRoundEnd);
                                $days = $start->diff($end)->days + 1;

                                if ($days > 30) {
                                    $_SESSION['toast'] = "Round Trip maximum 30 days only allowed";
                                    $_SESSION['toast_type'] = "danger";
                                    header("Location: cab");
                                    exit;
                                }
                            }

                            $sql = "SELECT * FROM cabs WHERE CabStatus='Active'";
                            if (!empty($pickupCitySafe)) {
                                $sql_cond = "(LOWER(location) LIKE LOWER('%$pickupCitySafe%') OR LOWER('$originSafe') LIKE CONCAT('%', LOWER(location), '%')";
                                if (!empty($extractedCitySafe)) {
                                    $sql_cond .= " OR LOWER(location) LIKE LOWER('%$extractedCitySafe%')";
                                }
                                $sql_cond .= ")";
                                $sql .= " AND $sql_cond";
                            }

                            // Specific filtering for Hourly packages
                            /* if ($active_trip == 'Hourly' && !empty($hourlyhours)) {
                                $parts = explode(' ', $hourlyhours);
                                if (count($parts) >= 3) {
                                    $h_val = mysqli_real_escape_string($conn, $parts[0] . ' ' . $parts[1]);
                                    $k_val = mysqli_real_escape_string($conn, $parts[2]);
                                    $sql .= " AND hours = '$h_val' AND hourlykms = '$k_val'";
                                }
                            } */

                            // Determine specific exclusion condition based on active trip type
                            $exclude_condition = "";

                            if ($active_trip == 'Oneway' && !empty($pDateOneway)) {
                                $exclude_condition = "pickupdate = '$pDateOneway'";
                            } elseif ($active_trip == 'RoundTrip' && !empty($pDateRoundStart) && !empty($pDateRoundEnd)) {
                                $exclude_condition = "(pickupdate BETWEEN '$pDateRoundStart' AND '$pDateRoundEnd') OR (returndate BETWEEN '$pDateRoundStart' AND '$pDateRoundEnd')";
                            /* } elseif ($active_trip == 'Hourly' && !empty($pDateHourly)) {
                                $exclude_condition = "pickupdate = '$pDateHourly'"; */
                            } elseif ($active_trip == 'AirportFrom' && !empty($pDateAirportFrom)) {
                                $exclude_condition = "pickupdate = '$pDateAirportFrom'";
                            } elseif ($active_trip == 'AirportTo' && !empty($pDateAirportTo)) {
                                $exclude_condition = "pickupdate = '$pDateAirportTo'";
                            }

                            if (!empty($exclude_condition)) {
                                $sql .= " AND cabid NOT IN (
                                    SELECT cab_booking_id 
                                    FROM billing_details 
                                    WHERE Status NOT IN ('Completed','User Cancel','Agent Reject','Agent Cancel')
                                    AND ($exclude_condition)
                                )";
                            }


                                    if (isset($_GET['vehicleType'])) {
                                        $selectedType = $_GET['vehicleType'];
                                        $sql .= " AND carModel = '$selectedType'";
                                    }
                                    
                                    include "db.php";
                                    $result = mysqli_query($conn, $sql);
                                    
                                    // Ensure pickupCityRaw is defined for the "No Cabs Found" message
                                    if (!isset($pickupCityRaw) || empty($pickupCityRaw)) {
                                        if (isset($_GET['location'])) {
                                            $pickupCityRaw = $_GET['location'];
                                        } elseif (isset($loc_data['origin'])) {
                                            $pickupCityRaw = trim(explode(",", $loc_data['origin'])[0]);
                                        } else {
                                            // Fallback to retrieving from DB if session user exists
                                            if (isset($_SESSION['user_id'])) {
                                                $uid = $_SESSION['user_id'];
                                                $loc_res = mysqli_query($conn, "SELECT origin FROM location WHERE register_id = '$uid'");
                                                if ($loc_row = mysqli_fetch_assoc($loc_res)) {
                                                    $pickupCityRaw = trim(explode(",", $loc_row['origin'])[0]);
                                                }
                                            }
                                        }
                                    }

                                    if ($result) {
                                         if(mysqli_num_rows($result) == 0){
                                             echo "<div class='col-12 text-center mt-5 mb-5'>";
                                             echo "<h3 class='text-danger'>No Cabs Found</h3>";
                                             echo "<p class='text-danger'>No cabs found on <strong>" . htmlspecialchars($pickupCityRaw ?? 'this location') . "</strong>, try a different location.</p>";
                                             echo "</div>";
                                         }
                                        $row_count = mysqli_num_rows($result);
                                        $cabs = array();
                                        while ($row = mysqli_fetch_assoc($result)) {
                                            $cabs[] = $row;
                                        }

                                        usort($cabs, function ($a, $b) {
                                            if ($a['rating'] != $b['rating']) {
                                                return $a['rating'] > $b['rating'] ? -1 : 1;
                                            }
                                            if ($a['discount'] != $b['discount']) {
                                                return $a['discount'] > $b['discount'] ? -1 : 1;
                                            }
                                            if ($a['review'] != $b['review']) {
                                                return $a['review'] > $b['review'] ? -1 : 1;
                                            }
                                            if ($a['cabPrice'] != $b['cabPrice']) {
                                                return $a['cabPrice'] < $b['cabPrice'] ? -1 : 1;
                                            }
                                            return 0;
                                        });

                                        foreach ($cabs as $row) {
                                            $sql = "SELECT cabid FROM cabs WHERE cabid = " . $row['cabid'] . " AND CabStatus = 'Inactive'";
                                            $bookingResult = mysqli_query($conn, $sql);
                                            if (mysqli_num_rows($bookingResult) == 0) {
                                                echo '<!-- Cab item START -->
            <div class="card border p-4 list-layout-block">
                <div class="card-body p-0">
                    <div class="row g-2 g-sm-4 mb-4">
                        <div class="col-md-4 col-xl-3">
                            <div class="bg-light rounded-3 px-4 py-5">';
                                                switch (ucfirst(strtolower(trim($row['carModel'])))) {
                                                    case 'Sedan':
                                                        echo '<img src="assets/images/cab/seadan.png" alt="">';
                                                        break;
                                                    case 'Suv':
                                                        echo '<img src="assets/images/cab/suv.png" alt="">';
                                                        break;
                                                    case 'Hatchback':
                                                        echo '<img src="assets/images/cab/hatchback.png" alt="">';
                                                        break;
                                                    case 'Coupe':
                                                        echo '<img src="assets/images/cab/coupe.png" alt="">';
                                                        break;
                                                    case 'Convertible':
                                                        echo '<img src="assets/images/cab/convertible.png" alt="">';
                                                        break;
                                                    case 'Lux':
                                                        echo '<img src="assets/images/cab/lux.png" alt="">';
                                                        break;
                                                    case 'Micro':
                                                        echo '<img src="assets/images/cab/micro.png" alt="">';
                                                        break;
                                                    default:
                                                        echo '<img src="assets/images/cab/seadan.png" alt="">';
                                                        break;
                                                }
                                                echo '</div>
                        </div>
                        <div class="col-sm-6 col-md-4 col-xl-6">
                            <div style="display:flex;">
                                <h4 class="card-title mb-2"><a href="cab-detail?carListId=' . $row['cabid'] . '" class="stretched-lin selectedmodel">' . $row['company'] . '</a>,</h4>
                                <h4 class="card-title mb-2" style="margin-left:3px;"><a href="cab-detail?carListId=' . $row['cabid'] . '" class="stretched-lin ">' . $row['carName'] . '</a></h4>
                            </div>
                            <ul class="nav nav-divider h6 fw-normal mb-2">
                                <li class="nav-item">' . $row['carModel'] . '</li>
                                <li class="nav-item">' . $row['carType'] . '</li>
                                <li class="nav-item selectedSeats" >' . $row['seats'] . '</li>
								<li class="nav-item" style="color:' . ($row['RefundType'] == 'Refundable' ? 'green' : 'red') . ';">' . $row['RefundType'] . '</li>
                            </ul>
                            <ul class="list-inline mb-0">';
                                                for ($i = 1; $i <= 5; $i++) {
                                                    if ($row['rating'] >= $i) {
                                                        echo '<li class="list-inline-item me-0"><i class="bi bi-star-fill text-warning"></i></li>';
                                                    } elseif ($row['rating'] >= $i - 0.5) {
                                                        echo '<li class="list-inline-item me-0"><i class="bi bi-star-half text-warning"></i></li>';
                                                    } else {
                                                        echo '<li class="list-inline-item me-0"><i class="bi bi-star text-warning"></i></li>';
                                                    }
                                                }
                                                $selected_trip = isset($_POST['inlineRadioOptions']) ? $_POST['inlineRadioOptions'] : (isset($loc_data['RouteType']) ? $loc_data['RouteType'] : 'Oneway');
                                                $distancePrice = 0;
                                                $discountPrice = 0;
                                                $interval = isset($interval) ? $interval : 0;

                                                /* if ($selected_trip == 'Hourly') {
                                                    $hourlySelected = true;
                                                } else {
                                                    $hourlySelected = false;
                                                }

                                                if ($hourlySelected) {
                                                    $selectedHoursVal = isset($_POST['hourlyhours']) ? $_POST['hourlyhours'] : (isset($loc_data['SelectedHours']) ? $loc_data['SelectedHours'] : '');
                                                    $hourlyPrice = intval($row['hourlyRs']);
                                                    // Note: You might want to multiply by number of hours here if that's the business logic
                                                    $distancePrice = $hourlyPrice + intval($row['allowances']);
                                                } elseif ($selected_trip == 'RoundTrip') {
                                                    $distancePrice = (intval($distance) * intval($row['cabPrice'])) + $interval;
                                                } else {
                                                    $distancePrice = (intval($distance) * intval($row['cabPrice']));
                                                } */
                                                if ($selected_trip == 'RoundTrip') {
                                                    $distancePrice = (intval($distance) * intval($row['cabPrice'])) + $interval;
                                                } else {
                                                    $distancePrice = (intval($distance) * intval($row['cabPrice']));
                                                }

                                                $discountPrice = $distancePrice * (1 - intval($row['discount']) / 100);
                                                $taxprice = ($discountPrice * intval($row['tax'])) / 100;
                                                $totalprice = round($discountPrice + $taxprice, 2);

                                                echo '												
												</ul>
                        </div>
                        <div class="col-sm-6 col-md-4 col-xl-3 text-sm-end">
                            <p class="text-danger mb-0">' . $row['discount'] . '% Off</p>
                            <ul class="list-inline mb-1" id="priceItem">
                                <li class="list-inline-item text-decoration-line-through me-1">₹' . $distancePrice . '</li>
                                <li class="list-inline-item h5 mb-0" id="discountPrice">₹' . $discountPrice . '</li>
                            </ul>
                            <a href="cab-detail?carListId=' . $row['cabid'] . '" id="bookNowButton" class="btn btn-dark mb-0 bookNowButton" data-signedin="' . ($isUserSignedIn ? 'true' : 'false') . '">Book Now</a>
                        </div>
                    </div>
                </div>
                <div class="card-footer border-top p-0 pt-3">
                    <div class="row">
                        <div class="col-md-6">
                            <ul class="list-group list-group-borderless mb-0">
                                <li class="list-group-item d-flex pb-0 mb-0">
                                    <span class="h6 fw-normal mb-0"><i class="bi bi-check-circle me-2"></i>';
                                                if (isset($_POST['inlineRadioOptions'])) {
                                                    $selected_trip = $_POST['inlineRadioOptions'];
                                                    if ($selected_trip == 'Hourly') {
                                                        echo '<span class="hourlykm mb-1">₹' . $row['hourlyRs'] . " " . $row['hourlykm'] . " " . $row['hourlyKms'] . " Kms " . '</span>';
                                                        echo '<div class="" style="display:flex;margin-top: 7px;">
                                            <p class="h6 fw-normal mb-0"><i class="bi bi-check-circle me-2"></i>₹' . $row['hourlymin'] . '</p>
                                            <p class="h6 fw-normal mb-0 " id="hourly" style="margin-left: 6px;"> ' . $row['hours'] . ' </p>
                                            </div>';
                                                    } else {
                                                        echo $distance . " Kms " . $row['carDescrption'] . " " . $row['cabPrice'] . " ₹/Km" . '';
                                                    }
                                                }
                                                echo '</span>
                                </li>
                                <li class="list-group-item d-flex pb-0 mb-0">
                                    <span class="h6 fw-normal mb-0"><i class="bi bi-check-circle me-2"></i>' . $row['carSpaceLarge'] . '</span>
                                </li>
                                <li class="list-group-item d-flex pb-0 mb-0">
                                    <span class="h6 fw-normal mb-0"><i class="bi bi-check-circle me-2"></i>' . $row['fuel'] . ' Car</span>
                                </li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <ul class="list-group list-group-borderless mb-0">
                                <li class="list-group-item d-flex h6 fw-light text-success pb-0 mb-0">' . $row['cancelation'] . '</li>
                                <li class="list-group-item d-flex h6 fw-light text-success pb-0 mb-0">' . $row['waitingTime'] . '</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>';
                                            }
                                        }
                                    }
                            
                            mysqli_close($conn);
                            ?>
                            <script>
                                document.addEventListener('DOMContentLoaded', function() {
                                    const bookNowButtons = document.querySelectorAll('.bookNowButton');

                                    bookNowButtons.forEach(button => {
                                        button.addEventListener('click', function(event) {
                                            const isSignedIn = event.target.getAttribute('data-signedin') === 'true';

                                            if (!isSignedIn) {
                                                event.preventDefault();
                                                window.location.href = 'sign-in';
                                            }
                                        });
                                    });
                                });
                            </script>
                            <!-- Cab item START -->
                            <!-- <div class="card border p-4">

                            <div class="card-body p-0">
                                <div class="row g-2 g-sm-4 mb-4">

                                    <div class="col-md-4 col-xl-3">
                                        <div class="bg-light rounded-3 px-4 py-5">
                                            <img src="assets/images/category/cab/lux.svg" alt="">
                                        </div>
                                    </div>


                                    <div class="col-sm-6 col-md-4 col-xl-6">
                                        <h4 class="card-title mb-2"><a href="cab-detail" class="stretched-link">Audi, BMW</a></h4>

                                        <ul class="nav nav-divider h6 fw-normal mb-2">
                                            <li class="nav-item">LUX</li>
                                            <li class="nav-item">AC</li>
                                            <li class="nav-item">2 Seats</li>
                                        </ul>


                                        <ul class="list-inline mb-0">
                                            <li class="list-inline-item h6 fw-normal me-1 mb-0">4.8</li>
                                            <li class="list-inline-item me-0"><i class="fa-solid fa-star text-warning"></i></li>
                                            <li class="list-inline-item me-0"><i class="fa-solid fa-star text-warning"></i></li>
                                            <li class="list-inline-item me-0"><i class="fa-solid fa-star text-warning"></i></li>
                                            <li class="list-inline-item me-0"><i class="fa-solid fa-star text-warning"></i></li>
                                            <li class="list-inline-item me-0"><i class="fa-solid fa-star-half-alt text-warning"></i></li>
                                        </ul>
                                    </div>


                                    <div class="col-sm-6 col-md-4 col-xl-3 text-sm-end">

                                        <p class="text-danger mb-0">2% Off</p>

                                        <ul class="list-inline mb-1">
                                            <li class="list-inline-item text-decoration-line-through me-1">₹500</li>
                                            <li class="list-inline-item h5 mb-0">₹550</li>
                                        </ul>
                                        <a href="cab-detail" class="btn btn-dark mb-0">Book Now</a>
                                    </div>
                                </div>
                            </div>


                            <div class="card-footer border-top p-0 pt-3">
                                <div class="row">

                                    <div class="col-md-6">
                                        <ul class="list-group list-group-borderless mb-0">
                                            <li class="list-group-item d-flex pb-0 mb-0">
                                                <span class="h6 fw-normal mb-0"><i class="bi bi-check-circle me-2"></i>600Kms included. After that ₹15/Kms</span>
                                            </li>
                                            <li class="list-group-item d-flex pb-0 mb-0">
                                                <span class="h6 fw-normal mb-0"><i class="bi bi-check-circle me-2"></i>2 luggage bags </span>
                                            </li>
                                            <li class="list-group-item d-flex pb-0 mb-0">
                                                <span class="h6 fw-normal mb-0"><i class="bi bi-check-circle me-2"></i>Diesel Car</span>
                                            </li>
                                        </ul>
                                    </div>


                                    <div class="col-md-6">
                                        <ul class="list-group list-group-borderless mb-0">
                                            <li class="list-group-item d-flex h6 fw-light text-success pb-0 mb-0">
                                                Free Cancellation, till 1 hour of Pick up
                                            </li>
                                            <li class="list-group-item d-flex h6 fw-light text-success pb-0 mb-0">
                                                Free waiting up to 45 minutes
                                            </li>
                                        </ul>
                                    </div>

                                </div>
                            </div>

                        </div>

                        <div class="card border p-4">

                            <div class="card-body p-0">
                                <div class="row g-2 g-sm-4 mb-4">

                                    <div class="col-md-4 col-xl-3">
                                        <div class="bg-light rounded-3 px-4 py-5">
                                            <img src="assets/images/category/cab/suv.svg" alt="">
                                        </div>
                                    </div>


                                    <div class="col-sm-6 col-md-4 col-xl-6">
                                        <h4 class="card-title mb-2"><a href="cab-detail" class="stretched-link">Ertiga, Xylo</a></h4>

                                        <ul class="nav nav-divider h6 fw-normal mb-2">
                                            <li class="nav-item">SUV</li>
                                            <li class="nav-item">AC</li>
                                            <li class="nav-item">6 Seats</li>
                                        </ul>


                                        <ul class="list-inline mb-0">
                                            <li class="list-inline-item h6 fw-normal me-1 mb-0">4.3</li>
                                            <li class="list-inline-item me-0"><i class="fa-solid fa-star text-warning"></i></li>
                                            <li class="list-inline-item me-0"><i class="fa-solid fa-star text-warning"></i></li>
                                            <li class="list-inline-item me-0"><i class="fa-solid fa-star text-warning"></i></li>
                                            <li class="list-inline-item me-0"><i class="fa-solid fa-star text-warning"></i></li>
                                            <li class="list-inline-item me-0"><i class="fa-solid fa-star-half-alt text-warning"></i></li>
                                        </ul>
                                    </div>


                                    <div class="col-sm-6 col-md-4 col-xl-3 text-sm-end">

                                        <p class="text-danger mb-0">10% Off</p>

                                        <ul class="list-inline mb-1">
                                            <li class="list-inline-item text-decoration-line-through me-1">₹400</li>
                                            <li class="list-inline-item h5 mb-0">₹350</li>
                                        </ul>
                                        <a href="cab-detail" class="btn btn-dark mb-0">Book Now</a>
                                    </div>
                                </div>
                            </div>

                            <div class="card-footer border-top p-0 pt-3">
                                <div class="row">

                                    <div class="col-md-6">
                                        <ul class="list-group list-group-borderless mb-0">
                                            <li class="list-group-item d-flex pb-0 mb-0">
                                                <span class="h6 fw-normal mb-0"><i class="bi bi-check-circle me-2"></i>600Kms included. After that ₹15/Kms</span>
                                            </li>
                                            <li class="list-group-item d-flex pb-0 mb-0">
                                                <span class="h6 fw-normal mb-0"><i class="bi bi-check-circle me-2"></i>2 luggage bags </span>
                                            </li>
                                            <li class="list-group-item d-flex pb-0 mb-0">
                                                <span class="h6 fw-normal mb-0"><i class="bi bi-check-circle me-2"></i>Diesel Car</span>
                                            </li>
                                        </ul>
                                    </div>


                                    <div class="col-md-6">
                                        <ul class="list-group list-group-borderless mb-0">
                                            <li class="list-group-item d-flex h6 fw-light text-success pb-0 mb-0">
                                                Free Cancellation, till 1 hour of Pick up
                                            </li>
                                            <li class="list-group-item d-flex h6 fw-light text-success pb-0 mb-0">
                                                Free waiting up to 45 minutes
                                            </li>
                                        </ul>
                                    </div>

                                </div>
                            </div>

                        </div>

                        <div class="card border p-4">

                            <div class="card-body p-0">
                                <div class="row g-2 g-sm-4 align-items-center mb-4">

                                    <div class="col-md-4 col-xl-3">
                                        <div class="bg-light rounded-3 px-4 py-5">
                                            <img src="assets/images/category/cab/suv-2.svg" alt="">
                                        </div>
                                    </div>


                                    <div class="col-sm-6 col-md-4 col-xl-6">
                                        <h4 class="card-title mb-2"><a href="cab-detail" class="stretched-link">Suv, Innova Crysta</a></h4>

                                        <ul class="nav nav-divider h6 fw-normal mb-2">
                                            <li class="nav-item">SUV</li>
                                            <li class="nav-item">AC</li>
                                            <li class="nav-item">6 Seats</li>
                                        </ul>


                                        <ul class="list-inline mb-0">
                                            <li class="list-inline-item h6 fw-normal mb-0 me-1">4.3</li>
                                            <li class="list-inline-item me-0"><i class="fa-solid fa-star text-warning"></i></li>
                                            <li class="list-inline-item me-0"><i class="fa-solid fa-star text-warning"></i></li>
                                            <li class="list-inline-item me-0"><i class="fa-solid fa-star text-warning"></i></li>
                                            <li class="list-inline-item me-0"><i class="fa-solid fa-star text-warning"></i></li>
                                            <li class="list-inline-item me-0"><i class="fa-solid fa-star-half-alt text-warning"></i></li>
                                        </ul>
                                    </div>


                                    <div class="col-sm-6 col-md-4 col-xl-3 text-sm-end">

                                        <p class="text-danger mb-0">15% Off</p>

                                        <ul class="list-inline mb-1">
                                            <li class="list-inline-item text-decoration-line-through me-1">₹650</li>
                                            <li class="list-inline-item h5 mb-0">₹480</li>
                                        </ul>
                                        <a href="cab-detail" class="btn btn-dark mb-0">Book Now</a>
                                    </div>
                                </div>
                            </div>

                            <div class="card-footer border-top p-0 pt-3">
                                <div class="row">

                                    <div class="col-md-6">
                                        <ul class="list-group list-group-borderless mb-0">
                                            <li class="list-group-item d-flex pb-0 mb-0">
                                                <span class="h6 fw-normal mb-0"><i class="bi bi-check-circle me-2"></i>600Kms included. After that ₹15/Kms</span>
                                            </li>
                                            <li class="list-group-item d-flex pb-0 mb-0">
                                                <span class="h6 fw-normal mb-0"><i class="bi bi-check-circle me-2"></i>2 luggage bags </span>
                                            </li>
                                            <li class="list-group-item d-flex pb-0 mb-0">
                                                <span class="h6 fw-normal mb-0"><i class="bi bi-check-circle me-2"></i>Diesel Car</span>
                                            </li>
                                        </ul>
                                    </div>


                                    <div class="col-md-6">
                                        <ul class="list-group list-group-borderless mb-0">
                                            <li class="list-group-item d-flex h6 fw-light text-success pb-0 mb-0">
                                                Free Cancellation, till 1 hour of Pick up
                                            </li>
                                            <li class="list-group-item d-flex h6 fw-light text-success pb-0 mb-0">
                                                Free waiting up to 45 minutes
                                            </li>
                                        </ul>
                                    </div>

                                </div>
                            </div>

                        </div> -->


                            <!-- Pagination -->
                            <!-- <nav class="d-flex justify-content-center" aria-label="navigation">
                            <ul class="pagination pagination-primary-soft d-inline-block d-md-flex rounded mb-0">
                                <li class="page-item mb-0"><a class="page-link" href="#" tabindex="-1"><i class="fa-solid fa-angle-left"></i></a></li>
                                <li class="page-item mb-0"><a class="page-link" href="#">1</a></li>
                                <li class="page-item mb-0 active"><a class="page-link" href="#">2</a></li>
                                <li class="page-item mb-0"><a class="page-link" href="#">..</a></li>
                                <li class="page-item mb-0"><a class="page-link" href="#">6</a></li>
                                <li class="page-item mb-0"><a class="page-link" href="#"><i class="fa-solid fa-angle-right"></i></a></li>
                            </ul>
                        </nav> -->
                        </div>
                    </div>
                    <!-- Main content END -->

                </div> <!-- Row END -->

            </div>
        </section>
        <!-- =======================
Cab list END -->

    </main>
    <!-- **************** MAIN CONTENT END **************** -->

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
    <script src="assets/vendor/sticky-js/sticky.min.js"></script>
    <script src="assets/vendor/flatpickr/js/flatpickr.min.js"></script>
    <script src="assets/vendor/choices/js/choices.min.js"></script>
    <script src="assets/vendor/nouislider/nouislider.min.js"></script>

    <!-- ThemeFunctions -->
    <script src="assets/js/functions.js"></script>
    <!-- ================================Clear All Script Start================================ -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const checkboxes = document.querySelectorAll('input[type="checkbox"]');
            const clearButton = document.getElementById('clearall');

            checkboxes.forEach(function(checkbox) {
                checkbox.addEventListener('change', filterData);
            });

            clearButton.addEventListener('click', clearAll);

            function filterData() {
                console.log('Filtering data...');
            }

            function clearAll() {
                checkboxes.forEach(function(checkbox) {
                    checkbox.checked = false;
                });


                location.reload();
            }
        });
    </script>
    <!-- ================================Clear All Script End================================ -->
    <!-- =======================================Price Range Filter Start=================================================== -->
    <!-- <script>

    document.addEventListener("DOMContentLoaded", function() {
        var priceRangeSlider = document.getElementById('price_range');
        var carDiscountPrices = document.querySelectorAll('.list-inline-item.h5.mb-0');

        priceRangeSlider.addEventListener('input', updateSliderValues);

        function updateSliderValues() {
            var currentMaxValue = parseInt(priceRangeSlider.value);
            var anyMatch = false;

            carDiscountPrices.forEach(function(discountPriceElement) {
                var carPrice = parseInt(discountPriceElement.textContent.replace('₹', ''));
                var carListing = discountPriceElement.closest('.card.list-layout-block');

                if (carPrice <= currentMaxValue) {
                    carListing.style.display = '';
                    anyMatch = true;
                } else {
                    carListing.style.display = 'none';
                }
            });

            showNoDataMessage(!anyMatch);
        }

        function showNoDataMessage(show) {
            var noDataMessage = document.getElementById('no-data-message');

            if (show) {
                if (!noDataMessage) {
                    noDataMessage = document.createElement('div');
                    noDataMessage.id = 'no-data-message';
                    noDataMessage.textContent = "No Data available matching the selected criteria.";
                    noDataMessage.style.color = "red";
                    noDataMessage.style.fontSize = "20px";
                    noDataMessage.style.position = "absolute";
                    noDataMessage.style.top = "50%";
                    noDataMessage.style.left = "60%";
                    noDataMessage.style.transform = "translate(-50%, -50%)";
                    document.body.appendChild(noDataMessage);
                }
            } else {
                if (noDataMessage) {
                    noDataMessage.remove();
                }
            }
        }

        updateSliderValues();
    });
</script> -->
    <!-- =======================================Price Range Filter End=================================================== -->
    <!-- ================================Car Model Name Filter Script End================================ -->
    <!-- <script>

    document.addEventListener('DOMContentLoaded', function() {
        var checkboxes = document.querySelectorAll('.model');
        var cabCards = document.querySelectorAll('.card');
        var noDataMessage = null;

        checkboxes.forEach(function(checkbox) {
            checkbox.addEventListener('change', function() {
                var selectedSeats = [];

                checkboxes.forEach(function(cb) {
                    if (cb.checked) {
                        selectedSeats.push(cb.id);
                    }
                });

                cabCards.forEach(function(cabCard) {
                    var selectedSeatsElement = cabCard.querySelector('.selectedmodel');

                    if (selectedSeatsElement) {
                        var cabSeatsText = selectedSeatsElement.textContent.trim();

                        if (selectedSeats.length === 0 || selectedSeats.includes(cabSeatsText)) {
                            cabCard.style.display = 'block';
                        } else {
                            cabCard.style.display = 'none';
                        }
                    }
                });

                var anyMatch = Array.from(cabCards).some(function(cabCard) {
                    return cabCard.style.display !== 'none';
                });

                if (!anyMatch) {
                    if (!noDataMessage) {
                        noDataMessage = document.createElement('div');
                        noDataMessage.id = 'no-data-message';
                        noDataMessage.textContent = "No Data available matching the selected criteria.";
                        noDataMessage.style.color = "red";
                        noDataMessage.style.fontSize = "20px";
                        noDataMessage.style.position = "absolute";
                        noDataMessage.style.top = "50%";
                        noDataMessage.style.left = "60%";
                        noDataMessage.style.transform = "translate(-50%, -50%)";
                        document.body.appendChild(noDataMessage);
                    }
                } else {
                    if (noDataMessage) {
                        noDataMessage.remove();
                        noDataMessage = null;
                    }
                }
            });
        });
    });
</script> -->

    <!-- ================================Car Model Name Filter Script End================================ -->
    <!-- ================================Car seats  Filter Script Start================================ -->

    <!-- <script>
    var checkboxes = document.querySelectorAll('.seatsCar');
    var cabCards = document.querySelectorAll('.card');
    var noDataMessage = null;

    checkboxes.forEach(function(checkbox) {
        checkbox.addEventListener('change', function() {
            var selectedSeats = [];

            checkboxes.forEach(function(cb) {
                if (cb.checked) {
                    selectedSeats.push(cb.id);
                }
            });

            var anyMatch = false;

            cabCards.forEach(function(cabCard) {
                var selectedSeatsElement = cabCard.querySelector('.selectedSeats');

                if (selectedSeatsElement) {
                    var cabSeatsText = selectedSeatsElement.textContent.trim();

                    if (selectedSeats.length === 0) {
                        cabCard.style.display = 'block';
                        anyMatch = true;
                    } else {
                        var isMatching = (selectedSeats.includes('fourSeats') && cabSeatsText === '4 Seats') ||
                            (selectedSeats.includes('sixSeats') && cabSeatsText === '6 Seats');

                        if (isMatching) {
                            cabCard.style.display = 'block';
                            anyMatch = true;
                        } else {
                            cabCard.style.display = 'none';
                        }
                    }
                }
            });

            if (!anyMatch) {
                if (!noDataMessage) {
                    noDataMessage = document.createElement('div');
                    noDataMessage.id = 'no-data-message';
                    noDataMessage.textContent = "No Data available matching the selected criteria.";
                    noDataMessage.style.color = "red";
                    noDataMessage.style.fontSize = "20px";
                    noDataMessage.style.position = "absolute";
                    noDataMessage.style.top = "50%";
                    noDataMessage.style.left = "60%";
                    noDataMessage.style.transform = "translate(-50%, -50%)";
                    document.body.appendChild(noDataMessage);
                }
            } else {
                if (noDataMessage) {
                    noDataMessage.remove();
                    noDataMessage = null;
                }
            }
        });
    });
</script> -->


    <!-- ================================Car seats  Filter Script End================================ -->
    <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCz0QKP5dW8_G7GOgN7vH8EwelZer8vb_M&libraries=places"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var pickupInput = document.getElementById("onewaypick");
            var pickupAutocomplete = new google.maps.places.Autocomplete(pickupInput, {
                types: ['(regions)'],
                componentRestrictions: {
                    country: 'in'
                }
            });

            var dropInput = document.getElementById("onewaydrop");
            var dropAutocomplete = new google.maps.places.Autocomplete(dropInput, {
                types: ['(regions)'],
                componentRestrictions: {
                    country: 'in'
                }
            });

            function checkLocations() {
                var pickupPlace = pickupAutocomplete.getPlace();
                var dropPlace = dropAutocomplete.getPlace();

                // Ensure both places are selected from the autocomplete suggestions
                if (pickupPlace && dropPlace && pickupPlace.place_id && dropPlace.place_id) {
                    if (pickupPlace.place_id === dropPlace.place_id) {
                        showToast("Pickup and drop-off locations cannot be the same.", "danger");
                        dropInput.value = ""; // Clear the drop input field
                        dropAutocomplete.set('place', null); // Optionally clear the associated place object
                    }
                }
            }

            pickupAutocomplete.addListener('place_changed', checkLocations);
            dropAutocomplete.addListener('place_changed', checkLocations);
        });
    </script>


    <!-- ===============================Outstation Oneway API Script End====================== -->
    <!-- ===============================Oneway & Roundtrip button alert API Script Start====================== -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var form = document.querySelector('form');

            form.addEventListener('submit', function(event) {
                var oneWayTab = document.querySelector('#cab-one-way-tab');
                if (oneWayTab.classList.contains('active')) {
                    var pickup = document.querySelector('#onewaypick').value.trim();
                    var drop = document.querySelector('#onewaydrop').value.trim();

                    if (!pickup || !drop) {
                        showToast('Please enter both pickup and drop locations for One Way trips.', 'danger');
                        event.preventDefault();
                        return;
                    }

                    var pickupDate = document.querySelector('[name="onewaydate"]').value.trim();
                    if (!pickupDate) {
                        showToast('Please select a pickup date.', 'danger');
                        event.preventDefault();
                        return;
                    }

                    if (pickup.toLowerCase() === drop.toLowerCase()) {
                        showToast('Pickup and drop locations cannot be the same for One Way trips.', 'danger');
                        document.querySelector('#onewaydrop').value = '';
                        event.preventDefault();
                        return;
                    }
                }

                var roundWayTab = document.querySelector('#cab-round-way-tab');
                if (roundWayTab.classList.contains('active')) {
                    var pickup = document.querySelector('#roundpick').value.trim();
                    var drop = document.querySelector('#rounddrop').value.trim();

                    if (!pickup || !drop) {
                        showToast('Please enter both pickup and drop locations for Round Way trips.', 'danger');
                        event.preventDefault();
                        return;
                    }

                    var roundDate = document.querySelector('[name="rounddate"]').value.trim();
                    var roundReturnDate = document.querySelector('[name="roundreturndate"]').value.trim();
                    if (!roundDate || !roundReturnDate) {
                        showToast('Please select both pickup and return dates.', 'danger');
                        event.preventDefault();
                        return;
                    }

                    if (pickup.toLowerCase() === drop.toLowerCase()) {
                        showToast('Pickup and drop locations cannot be the same for Round Way trips.', 'danger');
                        document.querySelector('#rounddrop').value = '';
                        event.preventDefault();
                        return;
                    }
                }

                var airportFromTab = document.querySelector('#cab-airport-from-tab');
                if (airportFromTab && airportFromTab.classList.contains('active')) {
                    var pickup = document.querySelector('#frompickvalue').value.trim();
                    var drop = document.querySelector('#fromdropvalue').value.trim();
                    var date = document.querySelector('[name="airportfromdate"]').value.trim();

                    if (!pickup || !drop) {
                        showToast('Please enter both pickup and drop locations for Airport transfers.', 'danger');
                        event.preventDefault();
                        return;
                    }
                    if (!date) {
                        showToast('Please select a departure date.', 'danger');
                        event.preventDefault();
                        return;
                    }
                }

                var airportToTab = document.querySelector('#cab-airport-to-tab');
                if (airportToTab && airportToTab.classList.contains('active')) {
                    var pickup = document.querySelector('#topickvalue').value.trim();
                    var drop = document.querySelector('#todropvalue').value.trim();
                    var date = document.querySelector('[name="airporttodate"]').value.trim();

                    if (!pickup || !drop) {
                        showToast('Please enter both pickup and drop locations for Airport transfers.', 'danger');
                        event.preventDefault();
                        return;
                    }
                    if (!date) {
                        showToast('Please select a departure date.', 'danger');
                        event.preventDefault();
                        return;
                    }
                }
            });

            var bookNowLink = document.getElementById('bookNowLink');

            bookNowLink.addEventListener('click', function(event) {
                var pickup = document.querySelector('#onewaypick').value.trim();
                var drop = document.querySelector('#onewaydrop').value.trim();

                if (!pickup || !drop) {
                    event.preventDefault();
                    showToast('Please enter both pickup and drop locations before booking.', 'danger');
                }
            });
        });
    </script>

    <!-- ===============================Oneway & Roundtrip button alert API Script End====================== -->
    <!-- ===============================Outstation roundway API Script start====================== -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var pickupInput = document.getElementById("roundpick");
            var pickupAutocomplete = new google.maps.places.Autocomplete(pickupInput, {
                types: ['(regions)'],
                componentRestrictions: {
                    country: 'in'
                }
            });

            var dropInput = document.getElementById("rounddrop");
            var dropAutocomplete = new google.maps.places.Autocomplete(dropInput, {
                types: ['(regions)'],
                componentRestrictions: {
                    country: 'in'
                }
            });

            function checkLocations() {
                var pickupPlace = pickupAutocomplete.getPlace();
                var dropPlace = dropAutocomplete.getPlace();

                if (pickupPlace && dropPlace && pickupPlace.place_id && dropPlace.place_id) {
                    if (pickupPlace.place_id === dropPlace.place_id) {
                        showToast("Pickup and drop-off locations cannot be the same.", "danger");
                        dropInput.value = "";
                        dropAutocomplete.set('place', null);
                    }
                }
            }

            pickupAutocomplete.addListener('place_changed', checkLocations);
            dropAutocomplete.addListener('place_changed', checkLocations);
        });
    </script>
    <!-- ===============================Outstation roundway API Script end====================== -->
    <!-- ===============================Airport to Transport API Script Start====================== -->

    <script>
        var input = document.getElementById("topickvalue");
        var autocomplete = new google.maps.places.Autocomplete(input, {
            types: ['(regions)'],
            componentRestrictions: {
                country: 'in'
            }
        });

        function filterNames() {
            var input, filter, select, options, option, txtValue;
            input = document.getElementById("topickvalue");
            filter = input.value.toUpperCase();
            for (var i = 0; i < options.length; i++) {
                option = options[i];
                txtValue = option.textContent || option.innerText;
                if (txtValue.toUpperCase().indexOf(filter) > -1) {
                    option.style.display = "";
                } else {
                    option.style.display = "none";
                }
            }
        }

        var input = document.getElementById("todropvalue");
        var autocomplete = new google.maps.places.Autocomplete(input, {
            types: ["airport"],
            fields: ["name", "geometry"],
            componentRestrictions: {
        country: "in"
    }
        });

        function filterNames() {
            var input, filter, select, options, option, txtValue;
            input = document.getElementById("todropvalue");
            filter = input.value.toUpperCase();
            for (var i = 0; i < options.length; i++) {
                option = options[i];
                txtValue = option.textContent || option.innerText;
                if (txtValue.toUpperCase().indexOf(filter) > -1) {
                    option.style.display = "";
                } else {
                    option.style.display = "none";
                }
            }
        }
    </script>
    <!-- ===============================Airport to Transport API Script End====================== -->
    <!-- ===============================Airport from Transport API Script start====================== -->
    <script>
        var input = document.getElementById("fromdropvalue");
        var autocomplete = new google.maps.places.Autocomplete(input, {
            types: ['(regions)'],
            componentRestrictions: {
                country: 'in'
            }
        });

        function filterNames() {
            var input, filter, select, options, option, txtValue;
            input = document.getElementById("fromdropvalue");
            filter = input.value.toUpperCase();
            for (var i = 0; i < options.length; i++) {
                option = options[i];
                txtValue = option.textContent || option.innerText;
                if (txtValue.toUpperCase().indexOf(filter) > -1) {
                    option.style.display = "";
                } else {
                    option.style.display = "none";
                }
            }
        }

        var input = document.getElementById("frompickvalue");
        var autocomplete = new google.maps.places.Autocomplete(input, {
            types: ["airport"],
            fields: ["name", "geometry"],
            componentRestrictions: {
        country: "in"
    }
        });

        function filterNames() {
            var input, filter, select, options, option, txtValue;
            input = document.getElementById("frompickvalue");
            filter = input.value.toUpperCase();
            for (var i = 0; i < options.length; i++) {
                option = options[i];
                txtValue = option.textContent || option.innerText;
                if (txtValue.toUpperCase().indexOf(filter) > -1) {
                    option.style.display = "";
                } else {
                    option.style.display = "none";
                }
            }
        }
    </script>
    <!-- ===============================Airport from Transport API Script End====================== -->
    <!-- ===============================Hourly Rental API Script Start====================== -->

    <script>
        var input = document.getElementById("hourlypickup");
        var autocomplete = new google.maps.places.Autocomplete(input, {
            types: ['(regions)'],
            componentRestrictions: {
                country: 'in'
            }
        });

        function filterNames() {
            var input, filter, select, options, option, txtValue;
            input = document.getElementById("hourlypickup");
            filter = input.value.toUpperCase();
            for (var i = 0; i < options.length; i++) {
                option = options[i];
                txtValue = option.textContent || option.innerText;
                if (txtValue.toUpperCase().indexOf(filter) > -1) {
                    option.style.display = "";
                } else {
                    option.style.display = "none";
                }
            }
        }
    </script>
    <!-- ===============================Hourly Rental API Script End====================== -->
    <!-- =============================Airport swap button start========================================= -->
    <script>
        const FROM_PICKUP_LABEL = "To";
        const FROM_DROP_LABEL = "Airport";
        const TO_PICKUP_LABEL = "From";
        const TO_DROP_LABEL = "Airport";

        var pickup = "Hyderabad, Telangana, India";
        var drop = "Bengaluru, Karnataka, India";
        var airportPickup = "Rajiv Gandhi International Airport, Hyderabad, India";
        var airportDrop = "Kempegowda International Airport, Bengaluru, India";

        function swapValuesAndLabels(input1Id, input2Id, radioId, label1Text, label2Text, name1, name2) {
            var input1 = document.getElementById(input1Id);
            var input2 = document.getElementById(input2Id);
            var radio = document.getElementById(radioId);

            if (input1.value !== input2.value) {
                var tempValue = input1.value;
                input1.value = input2.value;
                input2.value = tempValue;
            }

            radio.checked = true;

            document.querySelector('label[for="' + input1Id + '"]').innerText = label1Text;
            document.querySelector('label[for="' + input2Id + '"]').innerText = label2Text;

            input1.setAttribute('name', name1);
            input2.setAttribute('name', name2);
        }

        function swapAndToggleRadio(input1Id, input2Id, radioId, label1Text, label2Text, name1, name2) {
            var radio = document.getElementById(radioId);

            swapValuesAndLabels(input1Id, input2Id, radioId, label1Text, label2Text, name1, name2);

            if (!radio.checked) {
                radio.checked = true;
            }
        }

        function fromswap() {
            var activeRadio = document.querySelector('input[name="inlineRadioOptions"]:checked').id;

            if (activeRadio !== 'cabRadio4') {
                swapAndToggleRadio('frompickvalue', 'fromdropvalue', 'cabRadio4', TO_PICKUP_LABEL, TO_DROP_LABEL, 'frompickup', 'fromdrop');
                showDiv('cab2-airport-to', document.getElementById('cabRadio4'));
            } else {
                swapAndToggleRadio('frompickvalue', 'fromdropvalue', 'cabRadio3', FROM_DROP_LABEL, FROM_PICKUP_LABEL, 'topickup', 'todrop');
                showDiv('cab2-airport-from', document.getElementById('cabRadio3'));
            }
        }

        function toswap() {
            var activeRadio = document.querySelector('input[name="inlineRadioOptions"]:checked').id;

            if (activeRadio !== 'cabRadio3') {
                swapAndToggleRadio('topickvalue', 'todropvalue', 'cabRadio3', FROM_PICKUP_LABEL, FROM_DROP_LABEL, 'topickup', 'todrop');
                showDiv('cab2-airport-from', document.getElementById('cabRadio3'));
            } else {
                swapAndToggleRadio('topickvalue', 'todropvalue', 'cabRadio4', TO_DROP_LABEL, TO_PICKUP_LABEL, 'frompickup', 'fromdrop');
                showDiv('cab2-airport-to', document.getElementById('cabRadio4'));
            }
        }
    </script>
    <!-- =============================Airport swap button End========================================= -->

    <!-- =============================Selected Hours Filter Script Start========================================= -->

    <!--	<script>
    document.addEventListener("DOMContentLoaded", function() {
        var selectOption = document.getElementById("selectHours");
        var searchButton = document.getElementById("updatebutton");
        var noDataMessage = null;

        selectOption.addEventListener("change", filterCards);
        searchButton.addEventListener("click", filterCards);

        function filterCards() {
            var selectedValue = selectOption.value;
            var allCards = document.querySelectorAll(".list-layout-block");
            var anyMatch = false;

            allCards.forEach(function(card) {
                var cardHours = parseInt(card.querySelector("#hourly").innerText.trim());
                if (selectedValue === "" || cardHours === parseInt(selectedValue)) {
                    card.style.display = "block";
                    anyMatch = true;
                } else {
                    card.style.display = "none";
                }
            });

            if (!anyMatch) {
                if (!noDataMessage) {
                    noDataMessage = document.createElement('div');
                    noDataMessage.id = 'no-data-message';
                    noDataMessage.textContent = "No Data available matching the selected criteria.";
                    noDataMessage.style.color = "red";
                    noDataMessage.style.fontSize = "20px";
                    noDataMessage.style.position = "absolute";
                    noDataMessage.style.top = "50%";
                    noDataMessage.style.left = "60%";
                    noDataMessage.style.transform = "translate(-50%, -50%)";
                    document.body.appendChild(noDataMessage);
                }
            } else {
                if (noDataMessage) {
                    noDataMessage.remove();
                    noDataMessage = null;
                }
            }
        }
    });
</script>	-->
    <!-- =============================Selected Hours Filter Script Start========================================= -->
    <!-- =======================================Hourly Filter Start=================================================== -->
    <!--	<script>
    document.addEventListener("DOMContentLoaded", function() {
        var selectOption = document.getElementById("selectHours");
        var allCards = document.querySelectorAll(".list-layout-block");
        var noDataMessage = null;

        selectOption.addEventListener("change", filterCards);

        function filterCards() {
            var selectedValue = selectOption.value;
            var anyMatch = false;

            allCards.forEach(function(card) {
                var cardHours = parseInt(card.querySelector("#hourly").innerText.trim());
                if (selectedValue === "" || cardHours === parseInt(selectedValue)) {
                    card.style.display = "block";
                    anyMatch = true;
                } else {
                    card.style.display = "none";
                }
            });

            if (!anyMatch) {
                if (!noDataMessage) {
                    noDataMessage = document.createElement('div');
                    noDataMessage.id = 'no-data-message';
                    noDataMessage.textContent = "";
                    noDataMessage.style.color = "red";
                    noDataMessage.style.fontSize = "20px";
                    noDataMessage.style.position = "absolute";
                    noDataMessage.style.top = "50%";
                    noDataMessage.style.left = "60%";
                    noDataMessage.style.transform = "translate(-39%, -99%)";
                    document.body.appendChild(noDataMessage);
                }
            } else {
                if (noDataMessage) {
                    noDataMessage.remove();
                    noDataMessage = null;
                }
            }
        }
        filterCards();
    });
</script>-->
   <!-- <script>
document.addEventListener("DOMContentLoaded", function(){

flatpickr(".choosedate",{
dateFormat:"Y-m-d",
minDate:"today",
maxDate:new Date().fp_incr(30) // only 1 month
});

});
</script> -->
<script>
document.addEventListener("DOMContentLoaded", function(){

flatpickr(".choosedate",{
    dateFormat:"d M",
    minDate:"today",
    maxDate:new Date().fp_incr(30)
});

});
</script>

    <!-- =======================================Hourly Filter End=================================================== -->
    <!-- ==============================Date Display Script start cab & Cab list different script==================== -->
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const departureInputs = document.querySelectorAll('.choosedate');
            const returnInputs = document.querySelectorAll('.choosereturndate');

            departureInputs.forEach(function(input) {
                input.addEventListener('change', function() {
                    if (this.value !== '') {
                        const departureDate = new Date(this.value);
                        const returnDate = new Date(departureDate);
                        returnDate.setDate(departureDate.getDate() + 1);

                        const returnYear = returnDate.getFullYear();
                        const returnMonth = returnDate.getMonth() + 1;
                        const returnDay = returnDate.getDate();

                        const formattedReturnDate = `${returnYear}-${returnMonth.toString().padStart(2, '0')}-${returnDay.toString().padStart(2, '0')}`;

                        returnInputs.forEach(function(returnInput) {
                            returnInput.value = formattedReturnDate;
                        });
                    }
                });
            });
        });
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const departureInputs = document.querySelectorAll('.choosedateActive');
            const returnInputs = document.querySelectorAll('.choosereturndateActive');

            departureInputs.forEach(function(input) {
                input.addEventListener('change', function() {
                    if (this.value !== '') {
                        const departureDate = new Date(this.value);
                        const returnDate = new Date(departureDate);
                        returnDate.setDate(departureDate.getDate() + 1);

                        const returnDay = returnDate.getDate();
                        const returnMonthAbbreviation = returnDate.toLocaleString('default', {
                            month: 'short'
                        });

                        const formattedReturnDate = `${returnDay.toString().padStart(2, '0')} ${returnMonthAbbreviation}`;

                        returnInputs.forEach(function(returnInput) {
                            if (returnInput.value !== '' && new Date(returnInput.value) <= departureDate) {

                                returnInput.value = formattedReturnDate;
                            } else {
                                returnInput.value = formattedReturnDate;
                            }
                        });
                    }
                });
            });

            returnInputs.forEach(function(returnInput) {
                returnInput.addEventListener('change', function() {
                    if (this.value !== '') {
                        const returnDate = new Date(this.value);
                        const departureDate = new Date(departureInputs[0].value);

                        if (returnDate <= departureDate) {
                            showToast("Return date should be after the pickup date.", "danger");
                            this.value = '';
                            this.focus();
                        }
                    }
                });
            });
        });
    </script>
    <!-- ===================================Date Display Script End================================ -->
    <!-- ===================================Multi Filtering Script Start================================ -->

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            var priceRangeSlider = document.getElementById('price_range');
            var carDiscountPrices = document.querySelectorAll('.list-inline-item.h5.mb-0');
            var checkboxesModel = document.querySelectorAll('.model');
            var checkboxesSeats = document.querySelectorAll('.seatsCar');
            var cabCards = document.querySelectorAll('.card');
            var filteredCountDisplay = document.getElementById('filteredCount'); // Display element for the count
            var noDataMessage = null; // No data message element
            var selectOption = document.getElementById("selectHours");

            if (priceRangeSlider) priceRangeSlider.addEventListener('input', updateFilters);
            checkboxesModel.forEach(function(checkbox) {
                checkbox.addEventListener('change', updateFilters);
            });
            checkboxesSeats.forEach(function(checkbox) {
                checkbox.addEventListener('change', updateFilters);
            });
            if (selectOption) {
                selectOption.addEventListener("change", updateFilters);
            }

            function updateFilters() {
                var currentMaxValue = priceRangeSlider ? parseInt(priceRangeSlider.value) : 100000;
                var selectedModels = [];
                var selectedSeats = [];
                var selectedHourly = selectOption ? selectOption.value : "";
                let filteredCount = 0; // Initialize the count of visible cabs

                checkboxesModel.forEach(function(cb) {
                    if (cb.checked) {
                        selectedModels.push(cb.id.toLowerCase());
                    }
                });

                checkboxesSeats.forEach(function(cb) {
                    if (cb.checked) {
                        selectedSeats.push(cb.id);
                    }
                });

                carDiscountPrices.forEach(function(discountPriceElement) {
                    var textContent = discountPriceElement.textContent.replace('₹', '').replace(/,/g, '');
                    var carPrice = parseInt(textContent) || 0;
                    var carListing = discountPriceElement.closest('.card.list-layout-block');
                    if(!carListing) return;
                    
                    var carSeatsElement = carListing.querySelector('.selectedSeats');
                    var carModelElement = carListing.querySelector('.selectedmodel');
                    var carSeatsText = carSeatsElement ? carSeatsElement.textContent.trim() : '';
                    var carModelText = carModelElement ? carModelElement.textContent.trim().toLowerCase() : '';
                    var hourlyElement = carListing.querySelector("#hourly");
                    var carHours = hourlyElement ? parseInt(hourlyElement.innerText.trim()) : 0;

                    var isPriceInRange = carPrice <= currentMaxValue;
                    
                    // Improved model matching (e.g., "maruthi" should match "maruthi suzuki")
                    var isModelMatching = selectedModels.length === 0;
                    if (!isModelMatching) {
                        for (let model of selectedModels) {
                            if (carModelText.includes(model)) {
                                isModelMatching = true;
                                break;
                            }
                        }
                    }

                    // Improved seat matching (handle "4 Seats" vs "fourSeats" vs "4")
                    var isSeatMatching = selectedSeats.length === 0;
                    if (!isSeatMatching) {
                        var seatCountMatch = carSeatsText.match(/\d+/);
                        var numericSeats = seatCountMatch ? seatCountMatch[0] : "";
                        
                        if (selectedSeats.includes('fourSeats') && numericSeats === '4') isSeatMatching = true;
                        if (selectedSeats.includes('sixSeats') && numericSeats === '6') isSeatMatching = true;
                        // Backup check for literal match if numeric extraction fails
                        if (!isSeatMatching && (selectedSeats.includes('fourSeats') && carSeatsText === '4 Seats') || (selectedSeats.includes('sixSeats') && carSeatsText === '6 Seats')) isSeatMatching = true;
                    }

                    var isHourlyMatching = selectedHourly === "" || carHours === parseInt(selectedHourly);

                    if (isPriceInRange && isModelMatching && isSeatMatching && isHourlyMatching) {
                        carListing.style.display = 'block';
                        filteredCount++; // Increment the count
                    } else {
                        carListing.style.display = 'none';
                    }
                });

                // Update the count display if it exists
                if (filteredCountDisplay) {
                    filteredCountDisplay.textContent = filteredCount + " Cabs Available";
                }

                // Handle no data message
                if (filteredCount === 0) {
                    if (!noDataMessage) {
                        noDataMessage = document.createElement('div');
                        noDataMessage.id = 'no-data-message';
                        noDataMessage.className = 'col-12 text-center mt-5';
                        noDataMessage.innerHTML = '<h4 class="text-danger">No Cabs available matching the selected criteria.</h4>';
                        var container = document.querySelector('.col-lg-8.col-xl-9 .row.g-4');
                        if (container) container.appendChild(noDataMessage);
                    }
                } else {
                    if (noDataMessage) {
                        noDataMessage.remove();
                        noDataMessage = null;
                    }
                }
            }

            // Initial call to filter the cabs
            // Small delay to ensure all elements are rendered if dynamically loaded
            setTimeout(updateFilters, 100);
        });
    </script>

    <!-- ===================================Multi Filtering Script End================================ -->


    <!-- =============================Selected Hours Filter Script Start========================================= -->

    <!-- <script>
    document.addEventListener("DOMContentLoaded", function() {
        var selectOption = document.getElementById("selectHours");
        var searchButton = document.getElementById("updatebutton");

        selectOption.addEventListener("change", filterCards);
        searchButton.addEventListener("click", filterCards);

        function filterCards() {
            var selectedValue = selectOption.value;
            var allCards = document.querySelectorAll(".list-layout-block");

            allCards.forEach(function(card) {
                var cardHours = parseInt(card.querySelector("#hourly").innerText.trim());
                if (selectedValue === "" || cardHours === parseInt(selectedValue)) {
                    card.style.display = "block";
                } else {
                    card.style.display = "none";
                }
            });
        }
    });
</script> -->
    <!-- =============================Selected Hours Filter Script Start========================================= -->
    <!-- =======================================Hourly Filter Start=================================================== -->



    <!-- =======================================Hourly Filter End=================================================== -->
    <!-- =======================================Time cant go back Script Start=================================================== -->
    <!-- <script>
        document.addEventListener('DOMContentLoaded', function() {
            flatpickr("#pickupTime, #roundtime, #airportfromtime, #airporttotime, #hourlytime", {
                enableTime: true,
                noCalendar: true,
                minTime: new Date().toLocaleTimeString([], {
                    hour: '2-digit',
                    minute: '2-digit',
                }),
                time_24hr: true,
                dateFormat: "H:i ",
            });
        });
    </script> -->
    <script>
document.addEventListener('DOMContentLoaded', function() {

let now = new Date();
let hours = now.getHours();
let minutes = now.getMinutes();

flatpickr("#pickupTime, #roundtime, #airportfromtime, #airporttotime, #hourlytime", {
    enableTime: true,
    noCalendar: true,
    time_24hr: false,
    dateFormat: "h:i K",
    minTime: hours + ":" + minutes
});

});
</script>

    <!-- =======================================Time cant go back Script End=================================================== -->
    <script>
        // Function to update the active radio button name display
        function showActiveRadioButtonName() {
            var selectedRadio = document.querySelector('input[name="inlineRadioOptions"]:checked');
            if (selectedRadio) {
                var label = selectedRadio.labels[0].innerText;
                document.getElementById('activeRadioButtonName').innerText = label;
            }
        }

        // Custom function to forcefully switch Bootstrap tabs when clicking the radio buttons
        function showDiv(targetId, element) {
            // First hide all tab panes
            var tabPanes = document.querySelectorAll('.tab-pane');
            tabPanes.forEach(function(pane) {
                pane.classList.remove('show', 'active');
            });
            
            // Show the target tab pane
            var targetPane = document.getElementById(targetId);
            if (targetPane) {
                targetPane.classList.add('show', 'active');
            }
            
            // Remove active class from all inline pills
            var tabPills = document.querySelectorAll('#pills-tab .form-check-inline');
            tabPills.forEach(function(pill) {
                pill.classList.remove('active');
            });

            // Add active class to the clicked pill's container
            if (element && element.closest('.form-check-inline')) {
                element.closest('.form-check-inline').classList.add('active');
                
                // CRITICAL: Also check the radio button inside the clicked tab container
                var radio = element.closest('.form-check-inline').querySelector('input[type="radio"]');
                if (radio) {
                    radio.checked = true;
                    showActiveRadioButtonName();
                }
            }
        }
        
        // Ensure that switching tabs via standard Bootstrap pills also updates the radio button
        document.addEventListener('DOMContentLoaded', function() {
            var tabs = document.querySelectorAll('[data-bs-toggle="pill"]');
            tabs.forEach(function(tab) {
                tab.addEventListener('shown.bs.tab', function (e) {
                    // Find the radio button within the newly shown tab's content
                    var targetPaneId = e.target.getAttribute('data-bs-target');
                    var targetPane = document.querySelector(targetPaneId);
                    if (targetPane) {
                        var radio = targetPane.querySelector('input[name="inlineRadioOptions"]');
                        if (radio) {
                            radio.checked = true;
                            showActiveRadioButtonName();
                        }
                    }
                });
            });
        });
    </script>

    <!-- Toast Container -->
    <div class="toast-container position-fixed top-0 start-50 translate-middle-x p-3">
        <div id="liveToast" class="toast align-items-center text-bg-danger border-0" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body" id="toastMessage"></div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>
    </div>

    <!-- Toast Logic -->
    <script>
    function showToast(message, type = "danger") {
        var toastEl = document.getElementById('liveToast');
        var toastBody = document.getElementById('toastMessage');

        toastEl.classList.remove('text-bg-danger', 'text-bg-success');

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
            showToast(<?php echo json_encode($_SESSION['toast']); ?>, "<?php echo $_SESSION['toast_type'] ?? 'danger'; ?>");
        }, 300);
    });
    </script>
    <?php unset($_SESSION['toast']); unset($_SESSION['toast_type']); endif; ?>

</body>

</html>





                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                              