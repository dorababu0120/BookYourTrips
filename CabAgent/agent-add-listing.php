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


$agent_id = $_SESSION['agent_id'];
if (isset($_POST['AddRoom'])) {

            $company = mysqli_real_escape_string($conn, $_POST['comName']);
            $carName = mysqli_real_escape_string($conn, $_POST['carname']);
            $carModel = mysqli_real_escape_string($conn, $_POST['carModel']);
            $location = mysqli_real_escape_string($conn, trim($_POST['location']));
            $carType = mysqli_real_escape_string($conn, $_POST['carType']);
            $supplier = mysqli_real_escape_string($conn, $_POST['Supplier']);
            $supplierPolicy = mysqli_real_escape_string($conn, $_POST['supPolicy']);
            $carAccessories = mysqli_real_escape_string($conn, $_POST['carAcc']);
            // $paymentMethod = mysqli_real_escape_string($conn, $_POST['paymentMethod']);
            $seats = mysqli_real_escape_string($conn, $_POST['seats']);
            $gearType = mysqli_real_escape_string($conn, $_POST['gearType']);
            $fuel = mysqli_real_escape_string($conn, $_POST['fuel']);
            $carDescrption = mysqli_real_escape_string($conn, $_POST['carDes']);
            $waitingTime = mysqli_real_escape_string($conn, $_POST['wtime']);
            $cancelation = mysqli_real_escape_string($conn, $_POST['cancellation']);
            $tax = mysqli_real_escape_string($conn, $_POST['tax']);
            $discount = mysqli_real_escape_string($conn, $_POST['discount']);
            $availability = mysqli_real_escape_string($conn, $_POST['availability']);
            $carSpaceSmall = '';
            $carSpaceLarge = isset($_POST['carSpace']) ? mysqli_real_escape_string($conn, $_POST['carSpace']) : '';
            $overview = mysqli_real_escape_string($conn, $_POST['overview']);
            $carmanufactureyear = mysqli_real_escape_string($conn, $_POST['carmanyear']);
            $version = mysqli_real_escape_string($conn, $_POST['version']);
            $mileage = mysqli_real_escape_string($conn, $_POST['carMil']);
             $rating =  mysqli_real_escape_string($conn,$_POST['rating']);
            $cabPrice = mysqli_real_escape_string($conn, $_POST['carprice']);
            $allowance = mysqli_real_escape_string($conn, $_POST['allowances']);
            $refund = mysqli_real_escape_string($conn, $_POST['refund']);
            $Vnumber = mysqli_real_escape_string($conn, strtoupper($_POST['vehiclenum']));

            // --- Server-side validation ---
            $errors = [];
            if (empty($company) || !preg_match("/^[a-zA-Z\s]{3,}$/", $company)) $errors[] = "Brand Name must contain at least 3 letters";
            if (empty($carName) || !preg_match("/^[a-zA-Z\s]{3,}$/", $carName)) $errors[] = "Car Name must contain at least 3 letters";
            if (empty($carModel) || !preg_match("/^[a-zA-Z\s]{3,}[a-zA-Z0-9\s]*$/", $carModel)) $errors[] = "Car Model must start with at least 3 letters";
            if (empty($location) || !preg_match("/^[a-zA-Z\s]{3,}$/", $location)) $errors[] = "Location must contain at least 3 letters";
            if (empty($gearType) || !preg_match("/^[a-zA-Z\s]{3,}$/", $gearType)) $errors[] = "Gear Type must contain at least 3 letters";
            if (!empty($tax) && (intval($tax) < 0 || intval($tax) > 100)) $errors[] = "Tax percentage must be between 0 and 100";
            if (!empty($discount) && (intval($discount) < 0 || intval($discount) > 100)) $errors[] = "Discount percentage must be between 0 and 100";

            if (!empty($errors)) {
                $_SESSION['toast'] = implode("<br>", $errors);
                $_SESSION['toast_type'] = "danger";
                header("Location: agent-add-listing.php");
                exit();
            }

            $upload_directory = "../assets/images/cab/";
$image_filenames = [];

// IMAGE UPLOAD 
if (isset($_FILES['image']) && is_array($_FILES['image']['name'])) {
    $file_count = count($_FILES['image']['name']);

    for ($i = 0; $i < min($file_count, 5); $i++) {
        $fileName = basename($_FILES['image']['name'][$i]);

        if (!empty($fileName)) {
            $targetPath = $upload_directory . $fileName;

            if (move_uploaded_file($_FILES['image']['tmp_name'][$i], $targetPath)) {
                $image_filenames[] = $fileName;
            }
        }
    }
}

// Convert images array → string
$all_images = implode(',', $image_filenames);

// CHECK atleast one image
if (empty($all_images)) {
    $_SESSION['toast'] = "Please upload at least one image";
    $_SESSION['toast_type'] = "danger";
    header("Location: agent-add-listing.php");
    exit();
}

// ✅ YOUR SIMPLE SQL (NO EXTRA FIELDS)
$sql = "INSERT INTO cabs (
    company, carname, carModel, location, carType, supplier, supplierPolicy,
    carAccessories, seats, gearType, carSpaceSmall, fuel,
    carDescrption, waitingTime, cancelation, tax, discount, image,
    availability, overview, carSpaceLarge,
    carmanufactureyear, version, mileage, rating, cabPrice,
    driver_id, allowances, refundtype, VehicleNumber
) VALUES (
    '$company', '$carName', '$carModel', '$location', '$carType', '$supplier', '$supplierPolicy',
    '$carAccessories', '$seats', '$gearType', '$carSpaceSmall', '$fuel',
    '$carDescrption', '$waitingTime', '$cancelation', '$tax', '$discount', '$all_images',
    '$availability', '$overview', '$carSpaceLarge',
    '$carmanufactureyear', '$version', '$mileage', '$rating', '$cabPrice',
    '$agent_id', '$allowance', '$refund', '$Vnumber'
)";

$result = mysqli_query($conn, $sql);

// if ($result) {
//     echo "<script> alert('Cab added successfully');</script>";
// } else {
//     echo "<script> alert('Error adding Cab: " . mysqli_error($conn) . "');</script>";
// }
if ($result) {
    $_SESSION['toast'] = "Cab added successfully";
    $_SESSION['toast_type'] = "success";
} else {
    $_SESSION['toast'] = "Error adding cab: " . mysqli_error($conn);
    $_SESSION['toast_type'] = "danger";
}
header("Location: agent-add-listing.php");
exit();
        }


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <title>Agent Add Listing - BookYourTrips</title>

    <!-- Meta Tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="author" content="">
    <meta name="description" content="Easily add new listings as an agent. Manage your properties, update details, and attract more customers with our user-friendly listing platform. Start showcasing your properties today.">
    <meta name="Keyword" content="book your cab">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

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


    <!-- =======================
Menu item START -->
    <?php include 'agent-header.php'; ?>
    <!-- =======================
Menu item END -->

    <!-- =======================
Content START -->
    <!-- =================================Php Start================================== -->
    <?php
    include "../db.php";


    if (isset($_SESSION['agent_id'])) {
        $agent_id = $_SESSION['agent_id'];
        $sql = "SELECT * FROM billing_details WHERE driver_booking_id = '$agent_id'";
        $result = mysqli_query($conn, $sql);


        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $createdAt = $row['created_at'];
            $formattedCreatedAt = date('d/m/Y H:i', strtotime($createdAt));
        }

        // SQL query to count total billing details for the driver
        $sql_total_count = "SELECT COUNT(*) as total_count FROM billing_details WHERE driver_booking_id = '$agent_id'";
        $result_total_count = mysqli_query($conn, $sql_total_count);

        if ($result_total_count->num_rows > 0) {
            $row_total_count = $result_total_count->fetch_assoc();
            $total_count = $row_total_count['total_count'];
        } else {
            $total_count = 0;
        }

        // SQL query to count new bookings for the driver
        $sql_new_bookings = "SELECT COUNT(*) as new_bookings_count FROM billing_details WHERE driver_booking_id = '$agent_id' AND (Status = 'Start' OR Status = 'Started' OR Status ='Active')";
        $result_new_bookings = mysqli_query($conn, $sql_new_bookings);

        if ($result_new_bookings->num_rows > 0) {
            $row_new_bookings = $result_new_bookings->fetch_assoc();
            $newBookings = $row_new_bookings['new_bookings_count'];
        } else {
            $newBookings = 0;
        }

        // SQL query to count rejected bookings for the driver
        $sql_reject_count = "SELECT COUNT(*) as reject_count FROM billing_details WHERE driver_booking_id = '$agent_id' AND (Status = 'Agent Reject' OR Status = 'Admin Reject' OR Status = 'User Reject')";

        $result_reject_count = mysqli_query($conn, $sql_reject_count);

        if ($result_reject_count->num_rows > 0) {
            $row_reject_count = $result_reject_count->fetch_assoc();
            $reject_count = $row_reject_count['reject_count'];
        } else {
            $reject_count = 0;
        }

        // SQL query to count total number of cabs
        $sql_total_cabs = "SELECT COUNT(*) as total_cabs FROM cabs WHERE driver_id= '$agent_id'";
        $result_total_cabs = mysqli_query($conn, $sql_total_cabs);

        if ($result_total_cabs && mysqli_num_rows($result_total_cabs) > 0) {
            $row_total_cabs = mysqli_fetch_assoc($result_total_cabs);
            $total_cabs = $row_total_cabs['total_cabs'];
        } else {
            $total_cabs = 0;
        }

        // SQL query to count total number of petrol cabs
        $sql_petrol_cabs = "SELECT COUNT(*) as total_petrol_cabs FROM cabs WHERE driver_id= '$agent_id' AND fuel = 'Petrol'";
        $result_petrol_cabs = mysqli_query($conn, $sql_petrol_cabs);

        if ($result_petrol_cabs && mysqli_num_rows($result_petrol_cabs) > 0) {
            $row_petrol_cabs = mysqli_fetch_assoc($result_petrol_cabs);
            $total_petrol_cabs = $row_petrol_cabs['total_petrol_cabs'];
        } else {
            $total_petrol_cabs = 0;
        }

        // SQL query to count total number of diesel cabs
        $sql_diesel_cabs = "SELECT COUNT(*) as total_diesel_cabs FROM cabs WHERE driver_id= '$agent_id' AND fuel = 'Diesel'";
        $result_diesel_cabs = mysqli_query($conn, $sql_diesel_cabs);

        if ($result_diesel_cabs && mysqli_num_rows($result_diesel_cabs) > 0) {
            $row_diesel_cabs = mysqli_fetch_assoc($result_diesel_cabs);
            $total_diesel_cabs = $row_diesel_cabs['total_diesel_cabs'];
        } else {
            $total_diesel_cabs = 0;
        }
    } else {
        // Handle the case where agent_id is not set in the session
        echo "Driver ID is not set in the session.";
    }

    // Close the database connection
    mysqli_close($conn);
    ?>

    <!-- =================================Php End================================== -->
    <!-- **************** MAIN CONTENT START **************** -->
    <main>


        <!-- =======================
Page Banner START -->
        <section class="pt-4 pb-4">
<div class="container">

<div class="row">
<div class="col-12 text-center">
<h1 class="fs-2 fw-bold mb-4">Add New Listing</h1>
</div>

</div>

<div class="row">
<div class="col-12">

<div class="card border">
        <!-- =======================
Page Banner END -->
        <?php
        include "../db.php";

        

        ?>

        <script>
function newcardetails() {

var comname = document.forms["addnewcarform"]["comName"].value.trim();
var carname = document.forms["addnewcarform"]["carname"].value.trim();
var carModel = document.forms["addnewcarform"]["carModel"].value.trim();
var location = document.forms["addnewcarform"]["location"].value.trim();

var carType = document.forms["addnewcarform"]["carType"].value.trim();
var Supplier = document.forms["addnewcarform"]["Supplier"].value.trim();
var supPolicy = document.forms["addnewcarform"]["supPolicy"].value.trim();
var carAcc = document.forms["addnewcarform"]["carAcc"].value.trim();
// var paymentMethod = document.forms["addnewcarform"]["paymentMethod"].value.trim();
var seats = document.forms["addnewcarform"]["seats"].value.trim();
var gearType = document.forms["addnewcarform"]["gearType"].value.trim();

var fuel = document.forms["addnewcarform"]["fuel"].value.trim();
var carDes = document.forms["addnewcarform"]["carDes"].value.trim();
var wtime = document.forms["addnewcarform"]["wtime"].value.trim();
var cancellation = document.forms["addnewcarform"]["cancellation"].value.trim();
var tax = document.forms["addnewcarform"]["tax"].value.trim();
var discount = document.forms["addnewcarform"]["discount"].value.trim();
var image = document.forms["addnewcarform"]["image"].files.length;
var availability = document.forms["addnewcarform"]["availability"].value.trim();
var carSpace = document.forms["addnewcarform"]["carSpace"].value.trim();
var carmanyear = document.forms["addnewcarform"]["carmanyear"].value.trim();
var version = document.forms["addnewcarform"]["version"].value.trim();
var carMil = document.forms["addnewcarform"]["carMil"].value.trim();
var rating = document.forms["addnewcarform"]["rating"].value.trim();
var carprice = document.forms["addnewcarform"]["carprice"].value.trim();
var allowances = document.forms["addnewcarform"]["allowances"].value.trim();
var refund = document.forms["addnewcarform"]["refund"].value.trim();
var vehiclenum = document.forms["addnewcarform"]["vehiclenum"].value.trim();
var overview = document.forms["addnewcarform"]["overview"].value.trim();

var textOnlyRegex = /^[a-zA-Z\s]{3,}$/;
    var numberOnlyRegex = /^[0-9]+$/;
    var taxRegex = /^[0-9]{1,3}$/;
    var discountRegex = /^[0-9]+$/;
    var versionRegex = /^[a-zA-Z0-9.,+\s]+$/;
    var vehicleRegex = /^[A-Z]{2}[0-9]{2}[A-Z]{2}[0-9]{4}$/;
    var locationRegex = /^[a-zA-Z\s]{3,}$/;
    var alphaNumericRegex = /^[a-zA-Z0-9\s]+$/;
    var carModelRegex = /^[a-zA-Z\s]{3,}[a-zA-Z0-9\s]*$/;
    // var specialTextRegex = /^[a-zA-Z0-9\s,\-.]+$/;
     var startWithLetterRegex = /^[A-Za-z][a-zA-Z0-9\s,\-.]*$/;
     var wtimeRegex = /^[A-Za-z0-9][a-zA-Z0-9\s,\-.]*$/;

    if (comname === "" || !textOnlyRegex.test(comname)) {
        showToast("Brand Name must contain at least 3 letters without numbers or special characters", 'danger');
        return false;
    }
    if (carname === "" || !textOnlyRegex.test(carname)) {
       showToast("Car Name must contain at least 3 letters without numbers or special characters", 'danger');
        return false;
    }
    if (carModel === "" || !carModelRegex.test(carModel)) {
       showToast("Car Model must start with at least 3 letters", 'danger');
        return false;
    }
    if (!locationRegex.test(location)) {
        showToast("Cab city must contain at least 3 letters", 'danger');
        return false;
    }
    if (!carType) {
        showToast("Please Select Car Type", 'danger');
        return false;
    }
    if (Supplier === "" || !textOnlyRegex.test(Supplier)) {
        showToast("Please Enter a valid Supplier without numbers or special characters", 'danger');
        return false;
    }
    // if (supPolicy.length < 10 || !specialTextRegex.test(supPolicy)) {
    //     alert("Supplier Policy should contain minimum 10 characters. Commas, spaces, hyphens, and full stops are optional.");
    //     return false;
    // }
    if (supPolicy.length < 3 || !startWithLetterRegex.test(supPolicy)) {
   showToast("Supplier Policy must be at least 3 characters, start with a letter after that Commas, spaces, hyphens, and full stops are optional", 'danger');
    return false;
}
    // if (carAcc.length < 10 || !specialTextRegex.test(carAcc)) {
    //     alert("Car Accessories should contain minimum 10 characters. Commas, spaces, hyphens, and full stops are optional.");
    //     return false;
    // }
     if (carAcc.length < 3 || !startWithLetterRegex.test(carAcc)) {
                    showToast("Car Accessories must be at least 3 characters, start with a letter after that Commas, spaces, hyphens, and full stops are optional", 'danger');
                    return false;
}
    // if (paymentMethod.length < 10 || !specialTextRegex.test(paymentMethod)) {
    //     alert("Payment Method should contain minimum 10 characters. Commas, spaces, hyphens, and full stops are optional.");
    //     return false;
    // }
    //  if (paymentMethod.length < 3 || !startWithLetterRegex.test(paymentMethod)) {
    //                showToast("Payment Method must be at least 3 characters, start with a letter after that Commas, spaces, hyphens, and full stops are optional", 'danger');
    //                 return false;
    //                 }
    if (!seats) {
       showToast("Please select Number of Seats", 'danger');
        return false;
    }
    if (gearType === "" || !textOnlyRegex.test(gearType)) {
        showToast("Gear Type must contain at least 3 letters without numbers or special characters", 'danger');
        return false;
    }
    if (!fuel) {
        showToast("Please Select Fuel Type", 'danger');
        return false;
    }
    // if (carDes.length < 10 || !specialTextRegex.test(carDes)) {
    //     alert("Car Description should contain minimum 10 characters. Commas, spaces, hyphens, and full stops are optional.");
    //     return false;
    // }
     if (carDes.length < 3 || !startWithLetterRegex.test(carDes)) {
    showToast("Car Description must be at least 3 characters, start with a letter after that Commas, spaces, hyphens, and full stops are optional", 'danger');
    return false;
}
    // if (wtime.length < 10 || !specialTextRegex.test(wtime)) {
    //     alert("Waiting Time should contain minimum 10 characters. Commas, spaces, hyphens, and full stops are optional.");
    //     return false;
    // }
//     if (wtime.length < 3 || !startWithLetterRegex.test(wtime)) {
//     alert("Waiting Time must be at least 3 characters, start with a letter after that Commas, spaces, hyphens, and full stops are optional.");
//     return false;
// }
 if (wtime.length < 3 || !wtimeRegex.test(wtime)) {
    showToast("Waiting Time must be at least 3 characters, start with a letter or number, after that Commas, spaces, hyphens, and full stops are optional", 'danger');
    return false;
}
    // if (cancellation.length < 10 || !specialTextRegex.test(cancellation)) {
    //     alert("Cancellation Policy should contain minimum 10 characters. Commas, spaces, hyphens, and full stops are optional.");
    //     return false;
    // }
     if (cancellation.length < 3 || !startWithLetterRegex.test(cancellation)) {
    showToast("Cancellation must be at least 3 characters, start with a letter after that Commas, spaces, hyphens, and full stops are optional", 'danger');
    return false;
}
    if (tax === "" || !taxRegex.test(tax)) {
        showToast("Please Enter a valid Tax with one to three-digit numbers only", 'danger');
        return false;
    }
    if (parseInt(tax) <= 0) {
        showToast("Tax must be greater than 0", 'danger');
        return false;
    }
    if (parseInt(tax) > 100) {
        showToast("max limit 100 only", 'danger');
        return false;
    }
    if (discount === "" || !discountRegex.test(discount)) {
        showToast("Please Enter a valid Discount with numbers only", 'danger');
        return false;
    }
    if (parseInt(discount) <= 0) {
        showToast("Discount must be greater than 0", 'danger');
        return false;
    }
    if (parseInt(discount) > 100) {
        showToast("max limit 100 only", 'danger');
        return false;
    }
    if (image === 0) {
        showToast("Please upload at least one image", 'danger');
        return false;
    }
    if (image > 5) {
        showToast("You can only upload a maximum of 5 images", 'danger');
        return false;
    }
    if (!availability) {
        showToast("Please Select Availability", 'danger');
        return false;
    }
    if (!carSpace) {
        showToast("Please Select Car Space (Large Bag)", 'danger');
        return false;
    }
if (carmanyear === "" || !/^\d{4}$/.test(carmanyear)) {
    showToast("Please enter a valid 4-digit manufacture year", 'danger');
    return false;
}

const year = parseInt(carmanyear, 10);

if (year < 1900) {
    showToast("Manufacture year must be 1900 or later", 'danger');
    return false;
}

// // Optional: prevent future years
// const currentYear = new Date().getFullYear();
// if (year > currentYear) {
//     showToast("Manufacture year cannot be in the future", 'danger');
//     return false;
// }

    if (version === "" || !versionRegex.test(version)) {
        showToast("Version can contain letters, numbers, '.', ',', '+' only", 'danger');
        return false;
    }
   if (carMil === "" || !numberOnlyRegex.test(carMil)) {
    showToast("Please Enter a valid Car Mileage with numbers only", 'danger');
    return false;
}

const mileage = parseInt(carMil);

if (mileage <= 0) {
    showToast("Car Mileage must be greater than 0", 'danger');
    return false;
}

// Add max limit check here
if (mileage > 1000000) {
    showToast("Car Mileage cannot exceed 10,00,000 km", 'danger');
    return false;
}
     if (!rating) {
                    showToast("Please select Car Safety Rating", 'danger');
                    return false;
                }
    if (carprice === "" || !numberOnlyRegex.test(carprice)) {
        showToast("Please Enter a valid Cab Price with numbers only", 'danger');
        return false;
    }
    if (parseInt(carprice) <= 0) {
        showToast("Cab Price must be greater than 0", 'danger');
        return false;
    }
    if (!allowances) {
        showToast("Please Select Allowances", 'danger');
        return false;
    }
    if (!refund) {
        showToast("Please Select Refund Type", 'danger');
        return false;
    }
    if (vehiclenum === "" || !vehicleRegex.test(vehiclenum.toUpperCase())) {
       showToast("Please Enter a valid Vehicle Number in the format AP20GH1010 (2 Letters, 2 Numbers, 2 Letters, 4 Numbers)", 'danger');
        return false;
    }
     if (overview.length < 3 || !startWithLetterRegex.test(overview)) {
                  showToast("Overview must be at least 3 characters, start with a letter after that Commas, spaces, hyphens, and full stops are optional", 'danger');
                   return false;
                    }

    return true;
}

function previewImages() {
    var previewContainer = document.getElementById('imagePreviewContainer');
    var files = document.getElementById('image').files;
    
    // Clear existing previews
    previewContainer.innerHTML = '';
    
    if(files.length > 5) {
       showToast("You can only upload a maximum of 5 images", 'danger');
        document.getElementById('image').value = ''; // Reset files
        return;
    }

    Array.from(files).forEach((file, index) => {
        if (!file.type.match('image.*')) return;

        var reader = new FileReader();

        reader.onload = (function(theFile, idx) {
            return function(e) {
                var img = document.createElement('img');
                img.src = e.target.result;
                img.className = 'rounded-circle border border-white border-2 shadow-sm'; 
                img.style.width = '60px';
                img.style.height = '60px';
                img.style.objectFit = 'cover';
                // Overlap effect
                img.style.marginLeft = idx === 0 ? '0' : '-20px';
                img.style.position = 'relative';
                img.style.zIndex = files.length - idx;
                previewContainer.appendChild(img);
            };
        })(file, index);

        reader.readAsDataURL(file);
    });
}
</script>
        <!-- =======================
Steps START -->
        <!-- Room options START -->
        <div class="card border">
            <!-- Card header -->
            <div class="card-header border-bottom">
                <h5 class="mb-0">Cab Options</h5>
            </div>
            <form method="POST" enctype="multipart/form-data" name="addnewcarform" onsubmit="return newcardetails()">
                <!-- Card body START -->
                <div class="card-body">
                    <div class="row g-4">
                        <!-- Room name -->
                        <div class="col-md-6">
                            <label class="form-label">Brand Name</label>
                            <input type="text" class="form-control" name="comName" placeholder="Enter name">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Car Name</label>
                            <input type="text" class="form-control" name="carname" placeholder="Enter name">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Car Model</label>
                            <input type="text" class="form-control" name="carModel" placeholder="Enter Car Model">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Cab City</label>
                            <input type="text" class="form-control" name="location" placeholder="Enter Location">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Car Type</label>
                            <select class="form-select js-choice border-0 z-index-9 bg-transparent" name="carType">
                                <option value="">Select Car Type</option>
                                <option value="AC">AC</option>
                                <option value="Non Ac">Non Ac</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Supplier</label>
                            <input type="text" class="form-control" placeholder="Enter name" name="Supplier">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Supplier Policy </label>
                            <input type="text" class="form-control" placeholder="Enter name" name="supPolicy">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Car Accesssories</label>
                            <input type="text" class="form-control" placeholder="Enter name" name="carAcc">
                        </div>
                        <!-- <div class="col-md-6">
                            <label class="form-label">Payment Method</label>
                            <input type="text" class="form-control" placeholder="Enter Payment Method" name="paymentMethod">
                        </div> -->
                        <div class="col-md-6">
                            <label class="form-label">Seats</label>
                            <select class="form-select js-choice border-0 z-index-9 bg-transparent" name="seats">
                                <option value="">Select Seats</option>
                                <option value="5 Seats">5 Seats</option>
                                <option value="6 Seats">6 Seats</option>
                                <option value="7 Seats">7 Seats</option>
                                <option value="9 Seats">9 Seats</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Gear Type</label>
                            <input type="text" class="form-control" placeholder="Enter Gear Type" name="gearType">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Fuel Type</label>
                            <select class="form-select js-choice border-0 z-index-9 bg-transparent" name="fuel">
                                <option value="">Select Fuel Type</option>
                                <option value="Petrol">Petrol</option>
                                <option value="Diesel">Diesel</option>

                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Car Description</label>
                            <input type="text" class="form-control" placeholder="Enter Car Description" name="carDes">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Waiting Time</label>
                            <input type="text" class="form-control" placeholder="Enter Waiting Time" name="wtime">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Cancellation</label>
                            <input type="text" class="form-control" placeholder="Enter Cancellation Policy" name="cancellation">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Tax</label>
                            <input type="text" class="form-control" placeholder="Enter Tax" name="tax">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Discount</label>
                            <input type="text" class="form-control" placeholder="Enter Discount" name="discount">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Image *</label>
                            <input class="form-control" type="file" id="image" name="image[]" multiple accept="image/gif, image/jpeg, image/png" onchange="previewImages()">
                            <!-- Container for overlapping previews -->
                            <div id="imagePreviewContainer" class="d-flex mt-3 justify-content-center"></div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Availability</label>
                            <select class="form-select js-choice border-0 z-index-9 bg-transparent" name="availability">
                                <option value="">Select Availability</option>
                                <option value="Available">Available</option>
                                <option value="Not Available">Not Available</option>
                            </select>
                        </div>

                        <!-- <div class="col-md-6">
                            <label class="form-label">Car Space Small</label>
                            <select class="form-select js-choice border-0 z-index-9 bg-transparent" name="carSpace">
                                <option value="">Select Car Space Small</option>
                                <option value="1 Large Bag">1 Small Bag</option>
                                <option value="2 Large Bag">2 Large Bag</option>
                                <option value="3 Large Bag">3 Large Bag</option>
                                <option value="4 Large Bag">4 Large Bag</option>
                                <option value="5 Large Bag">5 Large Bag</option>
                            </select>
                        </div> -->

                        <div class="col-md-6">
                            <label class="form-label">Car Space Large</label>
                            <select class="form-select js-choice border-0 z-index-9 bg-transparent" name="carSpace">
                                <option value="">Select Car Space Large</option>
                                <option value="1 Large Bag">1 Large Bag</option>
                                <option value="2 Large Bag">2 Large Bag</option>
                                <option value="3 Large Bag">3 Large Bag</option>
                                <option value="4 Large Bag">4 Large Bag</option>
                                <option value="5 Large Bag">5 Large Bag</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Car Manfacture Year</label>
                            <input type="text" class="form-control" placeholder="Enter Car Manufacture Year" name="carmanyear">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Version</label>
                            <input type="text" class="form-control" placeholder="Enter Version" name="version">
                            </div>

                        <div class="col-md-6">
                            <label class="form-label">Car Mileage</label>
                            <input type="text" class="form-control" name="carMil" placeholder="Enter Car Mileage">
                        </div>
                         <div class="col-md-6">
                            <label class="form-label">Car Safety Rating</label>
                            <select class="form-select js-choice border-0 z-index-9 bg-transparent" name="rating">
                                <option value="">Select Rating</option>
                                <option value="5">5</option>
                                <option value="4.5">4.5</option>
                                <option value="4">4</option>
                                <option value="3.5">3.5</option>
                                <option value="3">3</option>
                                <option value="2.5">2.5</option>
                                <option value="2">2</option>
                                <option value="1.5">1.5</option>
                                <option value="1">1</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Cab Price</label>
                            <input type="text" class="form-control" placeholder="Enter " name="carprice">
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label">Allowances</label>

                            <select class="form-select js-choice border-0 z-index-9 bg-transparent" name="allowances">
                                <option value="">Select Allowance</option>
                                <option value="100">100</option>
                                <option value="200">200</option>
                                <option value="300">300</option>
                                <option value="400">400</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Refund</label>

                            <select class="form-select js-choice border-0 z-index-9 bg-transparent" name="refund">
                                <option value="">Select refund</option>
                                <option value="Refundable">Refundable</option>
                                <option value="Non-Refundable">Non-Refundable</option>

                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Vehicle Number</label>
                           <input type="text" class="form-control"
                            name="vehiclenum"
                            placeholder="Enter Vehicle Number"
                            style="text-transform:uppercase;">
                        </div>

                        <div class="col-12">
                            <label class="form-label">Car Overview</label>
                            <textarea class="form-control" rows="2" placeholder="Enter Car Overview" name="overview"></textarea>
                        </div>
                        
                        <?php
                        mysqli_close($conn);
                        ?>


                        <!-- Button -->
                        <div class="col-12">
                            <!-- <a href="#" class="btn btn-sm btn-primary-soft mb-0"><i class="bi bi-plus-circle me-2"></i>Add New Room</a> -->
                            <button type="submit" name="AddRoom" class="btn btn-primary-soft">
                            Add New Cab
                           </button>
                        </div>
                    </div>
                </div>
                <!-- Card body END -->
            </form>
        </div>
        </div>
</div>
</div>
</section>
        <!-- Room options END -->
        <!-- =======================
Steps END -->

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
    <!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script> -->
    <!-- ============================Chart Scrip Startt================================= -->
    <!-- Include ApexCharts library -->
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // Get the current month
            var currentMonth = new Date().getMonth();

            // Generate the categories array
            var categories = [];
            for (var i = currentMonth; i < 12; i++) {
                categories.push(new Date(0, i).toLocaleString('default', {
                    month: 'short'
                }));
            }
            for (var i = 0; i < currentMonth; i++) {
                categories.push(new Date(0, i).toLocaleString('default', {
                    month: 'short'
                }));
            }

            var trafficStatsChart = new ApexCharts(document.querySelector("#apexChartTrafficStat"), {
                series: [{
                    name: 'Total Bookings',
                    data: [<?php echo $total_count; ?>]
                }],
                chart: {
                    height: 320,
                    type: 'area',
                    toolbar: {
                        show: false
                    }
                },
                grid: {
                    strokeDashArray: 4,
                    position: 'back'
                },
                dataLabels: {
                    enabled: false
                },
                stroke: {
                    curve: 'smooth'
                },
                legend: {
                    show: true,
                    horizontalAlign: 'right',
                    position: 'top',
                    labels: {},
                    markers: {
                        width: 8,
                        height: 8
                    }
                },
                xaxis: {
                    labels: {
                        show: true
                    },
                    axisBorder: {
                        show: false
                    },
                    categories: categories,
                    overflowX: 'scroll'
                },
                tooltip: {
                    x: {
                        format: '<?php echo $formattedCreatedAt; ?>'
                    }
                }
            });

            trafficStatsChart.render();
            // Traffic views chart
            var trafficViewsChart = new ApexCharts(document.querySelector("#ChartTrafficView"), {
                series: [<?php echo $total_count; ?>, <?php echo $newBookings; ?>, <?php echo $reject_count; ?>, <?php echo $review_count; ?>],
                labels: ['Total Bookings', 'New Bookings',
                    'Total Rejected', 'Total Reviews'

                ],

                chart: {
                    height: 200,
                    width: 200,
                    type: 'donut',
                    sparkline: {
                        enabled: true
                    }
                },
                colors: [
                    '#28a745',
                    '#17A2B8',
                    '#ffc107',
                    '#2163e8'
                ],
                tooltip: {
                    theme: "dark"
                },
                responsive: [{
                    breakpoint: 480,
                    options: {
                        chart: {
                            width: 200,
                            height: 200,
                        },
                        legend: {
                            position: 'bottom'
                        }
                    }
                }]
            });
            trafficViewsChart.render();
        });
    </script>

    <!-- ======================================Chart Script End=========================================== -->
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
        showToast(<?php echo json_encode($_SESSION['toast']); ?>, "<?php echo $_SESSION['toast_type']; ?>");
    }, 300);
});
</script>
<?php unset($_SESSION['toast']); endif; ?>

</body>


</html>