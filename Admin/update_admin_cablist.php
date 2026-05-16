<?php
session_start();
?>
<?php
include "../db.php";

if (isset($_GET['UpdateCabid'])) {
    $cabId = $_GET['UpdateCabid'];

    $sql = "SELECT * FROM cabs WHERE cabid = '$cabId'";
    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);

        $company = $row['company'];
        $carName = $row['carName'];
        $carModel = $row['carModel'];
        $location = $row['location']; // Added this line
        $carType = $row['carType'];
        $supplier = $row['supplier'];
        $supplierPolicy = $row['supplierPolicy'];
        $carAccessories = $row['carAccessories'];
        $paymentMethod = $row['paymentMethod'];
        $seats = $row['seats'];
        $gearType = $row['gearType'];
        $carSpaceSmall = $row['carSpaceSmall'];
        $fuel = $row['fuel'];
        $carDescription = $row['carDescrption'];
        $waitingTime = $row['waitingTime'];
        $cancellation = $row['cancelation'];
        $tax = $row['tax'];
        $discount = $row['discount'];
        $availability = $row['availability'];
        $carSpaceLarge = $row['carSpaceLarge'];
        $overview = $row['overview'];
        $highlights_1 = $row['highlights_1'];
        $highlights_2 = $row['highlights_2'];
        $highlights_3 = $row['highlights_3'];
        $highlights_4 = $row['highlights_4'];
        $highlights_5 = $row['highlights_5'];
        $carManufactureYear = $row['carmanufactureyear'];
        $version = $row['version'];
        $mileage = $row['mileage'];
        $rating = $row['rating'];
        $hourlyKm = $row['hourlykm'];
        $hourlyMin = $row['hourlymin'];
        $hours = $row['hours'];
        $cabPrice = $row['cabPrice'];
        $membership = $row['membership'];
        $rides = $row['rides'];
        $distance = $row['distance'];
        $pickup = $row['pickup'];
        $destination = $row['destination'];
        $review = $row['review'];
        $driverEmail = $row['ownermail'];
        $image = $row['image'];
        $imgone = $row['img_1'];
        $imgtwo = $row['img_2'];
        $imgthree = $row['img_3'];
        $cabstatus = $row['CabStatus'];
        $hourlyrs = $row['hourlyRs'];
        $hourlykms = $row['hourlyKms'];
        $allowances = $row['allowances'];
        $refundtype = $row['RefundType'];
        $vehiclenum = $row['VehicleNumber'];

        // $CabimagePath = "../assets/images/cab/";
    } else {
        echo "<script>alert('Error Cab: " . mysqli_error($conn) . "');</script>";
    }
} else {
    echo "Please select a Cabid.";
}
?>
<?php
include "../db.php";

if (isset($_POST['AddRoom'])) {
    $company = mysqli_real_escape_string($conn, $_POST['company']);
    $carName = mysqli_real_escape_string($conn, $_POST['carName']);
    $carModel = mysqli_real_escape_string($conn, $_POST['carModel']);
    $location = mysqli_real_escape_string($conn, strtolower(trim($_POST['location']))); // Added this line
    $carType = mysqli_real_escape_string($conn, $_POST['carType']);
    $supplier = mysqli_real_escape_string($conn, $_POST['Supplier']);
    $supplierPolicy = mysqli_real_escape_string($conn, $_POST['supPolicy']);
    $carAccessories = mysqli_real_escape_string($conn, $_POST['carAcc']);
    $paymentMethod = mysqli_real_escape_string($conn, $_POST['paymentMethod']);
    $seats = mysqli_real_escape_string($conn, $_POST['seats']);
    $gearType = mysqli_real_escape_string($conn, $_POST['gearType']);
    $carSpaceSmall = mysqli_real_escape_string($conn, $_POST['carSpace']);
    $fuel = mysqli_real_escape_string($conn, $_POST['fuel']);
    $carDescription = mysqli_real_escape_string($conn, $_POST['carDes']);
    $waitingTime = mysqli_real_escape_string($conn, $_POST['wtime']);
    $cancellation = mysqli_real_escape_string($conn, $_POST['cancellation']);
    $tax = mysqli_real_escape_string($conn, $_POST['tax']);
    $discount = mysqli_real_escape_string($conn, $_POST['discount']);
    $availability = mysqli_real_escape_string($conn, $_POST['availability']);
    $carSpaceLarge = mysqli_real_escape_string($conn, $_POST['carSpaceLar']);
    $overview = mysqli_real_escape_string($conn, $_POST['overview']);
    $highlights_1 = mysqli_real_escape_string($conn, $_POST['highOne']);
    $highlights_2 = mysqli_real_escape_string($conn, $_POST['highTwo']);
    $highlights_3 = mysqli_real_escape_string($conn, $_POST['highThr']);
    $highlights_4 = mysqli_real_escape_string($conn, $_POST['highFour']);
    $highlights_5 = mysqli_real_escape_string($conn, $_POST['highFive']);
    $carManufactureYear = mysqli_real_escape_string($conn, $_POST['carmanyear']);
    $version = mysqli_real_escape_string($conn, $_POST['version']);
    $mileage = mysqli_real_escape_string($conn, $_POST['carMil']);
    $rating = mysqli_real_escape_string($conn, $_POST['rating']);
    $hourlyKm = mysqli_real_escape_string($conn, $_POST['hourlykilo']);
    $hourlyMin = mysqli_real_escape_string($conn, $_POST['hourlyMin']);
    $hours = mysqli_real_escape_string($conn, $_POST['hourly']);
    $cabPrice = mysqli_real_escape_string($conn, $_POST['carprice']);
    $membership = mysqli_real_escape_string($conn, $_POST['membership']);
    $rides = mysqli_real_escape_string($conn, $_POST['rides']);
    $distance = mysqli_real_escape_string($conn, $_POST['distance']);
    $pickup = mysqli_real_escape_string($conn, $_POST['Pickup']);
    $destination = mysqli_real_escape_string($conn, $_POST['destination']);
    $review = mysqli_real_escape_string($conn, $_POST['review']);
    $driverEmail = mysqli_real_escape_string($conn, $_POST['driverEmail']);
    $image = $_FILES['image']['name'];
    $imgone = $_FILES['imageOne']['name'];
    $imgtwo = $_FILES['imagetwo']['name'];
    $imgthree = $_FILES['imageThr']['name'];
    $cabstatus = mysqli_real_escape_string($conn, $_POST['cabstatus']);
    $hourlyrs = mysqli_real_escape_string($conn, $_POST['hourlyrs']);
    $hourlykms = mysqli_real_escape_string($conn, $_POST['hourlykms']);
    $allowances = mysqli_real_escape_string($conn, $_POST['allowances']);
    $refundtype = mysqli_real_escape_string($conn, $_POST['refundtype']);
    $vehiclenum = mysqli_real_escape_string($conn, $_POST['vehiclenum']);
    
    
    // Upload images to a directory
    $target_dir = "../assets/images/cab/";
    $image_target = $target_dir . basename($_FILES["image"]["name"]);
    $imgone_target = $target_dir . basename($_FILES["imageOne"]["name"]);
    $imgtwo_target = $target_dir . basename($_FILES["imagetwo"]["name"]);
    $imgthree_target = $target_dir . basename($_FILES["imageThr"]["name"]);
    move_uploaded_file($_FILES["image"]["tmp_name"], $image_target);
    move_uploaded_file($_FILES["imageOne"]["tmp_name"], $imgone_target);
    move_uploaded_file($_FILES["imagetwo"]["tmp_name"], $imgtwo_target);
    move_uploaded_file($_FILES["imageThr"]["tmp_name"], $imgthree_target);

    // Update query
    $sql = "UPDATE cabs SET 
    company='$company', 
    carName='$carName', 
    carModel='$carModel', 
    location='$location', 
    carType='$carType', 
    supplier='$supplier', 
    supplierPolicy='$supplierPolicy', 
    carAccessories='$carAccessories', 
    paymentMethod='$paymentMethod', 
    seats='$seats', 
    gearType='$gearType', 
    carSpaceSmall='$carSpaceSmall', 
    fuel='$fuel', 
    carDescrption='$carDescription', 
    waitingTime='$waitingTime', 
    cancelation='$cancellation', 
    tax='$tax', 
    discount='$discount', 
    availability='$availability', 
    carSpaceLarge='$carSpaceLarge', 
    overview='$overview', 
    highlights_1='$highlights_1', 
    highlights_2='$highlights_2', 
    highlights_3='$highlights_3', 
    highlights_4='$highlights_4', 
    highlights_5='$highlights_5', 
    carManufactureYear='$carManufactureYear', 
    version='$version', 
    mileage='$mileage', 
    rating='$rating', 
    hourlyKm='$hourlyKm', 
    hourlyMin='$hourlyMin', 
    hours='$hours', 
    cabPrice='$cabPrice', 
    membership='$membership', 
    rides='$rides', 
    distance='$distance', 
    pickup='$pickup', 
    destination='$destination', 
    review='$review', 
    driver_id = (SELECT id FROM driver WHERE email = '$driverEmail'), 
    ownermail='$driverEmail', 
    image='$image', 
    img_1='$imgone', 
    img_2='$imgtwo', 
    img_3='$imgthree', 
    cabstatus='$cabstatus',
    hourlyrs='$hourlyrs',
    hourlykms='$hourlykms',
    allowances='$allowances',
    refundtype='$refundtype',
    VehicleNumber='$vehiclenum'
    WHERE cabid='$cabId'";
    
   

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Record Updated successfully'); window.location='Cab-list';</script>";
        //        echo "Record updated successfully";
    } else {
        echo "Error updating record: " . mysqli_error($conn);
    }
}
mysqli_close($conn);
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
    <?php include "admin-navbar.php" ?>
    <!-- Header END -->

    <!-- **************** MAIN CONTENT START **************** -->
    <main>

        <!-- =======================
Page Banner START -->
        <section class="pb-0">
            <div class="container">
                <div class="row">
                    <div class="col-12 text-center">
                        <h1 class="fs-2 mb-2">Cab Details</h1>
                        <!-- <p class="mb-0">Praise effects wish change way and any wanted. Lively use looked latter regard had.</p> -->
                    </div>
                </div>
            </div>
        </section>
        <!-- =======================
Page Banner END -->



        <!-- =======================
Steps START -->
        <!-- Room options START -->
        <div class="card shadow">
            <!-- Card header -->
            <div class="card-header border-bottom">
                <h5 class="mb-0">Cab Options</h5>
            </div>
            <form method="POST" enctype="multipart/form-data" name="updatecar" onsubmit="return updatecab()">
                <!-- Card body START -->
                <div class="card-body">
                    <div class="row g-4">
                        <!-- Room name -->
                        <div class="col-md-6">
                            <label class="form-label">Company Name</label>
                            <input type="text" class="form-control" name="company" value="<?php echo $company ?>" placeholder="Enter name">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Car Name</label>
                            <input type="text" class="form-control" name="carName" value="<?php echo $carName ?>" placeholder="Enter name">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Car Model</label>
                            <select class="form-select js-choice border-0 z-index-9 bg-transparent" name="carModel">
                                <option value="">Select Model</option>
                                <option value="Sedan" <?php if ($carModel === 'Sedan') echo ' selected'; ?>>Sedan</option>
                                <option value="SUV" <?php if ($carModel === 'SUV') echo ' selected'; ?>>SUV</option>
                                <option value="HATCHBACK" <?php if ($carModel === 'HATCHBACK') echo ' selected'; ?>>HATCHBACK</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Cab Location</label>
                            <select class="form-select js-choice border-0 z-index-9 bg-transparent" name="location">
                                <option value="">Select Location</option>
                                <option value="Vizag" <?php if (strtolower($location) == 'vizag') echo 'selected'; ?>>Vizag</option>
                                <option value="Hyderabad" <?php if (strtolower($location) == 'hyderabad') echo 'selected'; ?>>Hyderabad</option>
                                <option value="Tirupati" <?php if (strtolower($location) == 'tirupati') echo 'selected'; ?>>Tirupati</option>
                                <option value="Bengaluru" <?php if (strtolower($location) == 'bengaluru') echo 'selected'; ?>>Bengaluru</option>
                                <option value="Chennai" <?php if (strtolower($location) == 'chennai') echo 'selected'; ?>>Chennai</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Car Type</label>
                            <select class="form-select js-choice border-0 z-index-9 bg-transparent" name="carType">
                                <option value="">Select Car Type</option>
                                <option value="AC" <?php if ($carType === 'AC') echo ' selected'; ?>>AC</option>
                                <option value="Non Ac" <?php if ($carType === 'Non AC') echo ' selected'; ?>>Non AC</option>
                            </select>

                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Supplier</label>
                            <input type="text" class="form-control" value="<?php echo $supplier ?>" placeholder="Enter name" name="Supplier">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Supplier Policy </label>
                            <input type="text" class="form-control" value="<?php echo $supplierPolicy ?>" placeholder="Enter name" name="supPolicy">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Car Accesssories</label>
                            <input type="text" class="form-control" value="<?php echo $carAccessories ?>" placeholder="Enter name" name="carAcc">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Payment Method</label>
                            <input type="text" class="form-control" value="<?php echo $paymentMethod ?>" placeholder="Enter name" name="paymentMethod">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Seats</label>
                            <select class="form-select js-choice border-0 z-index-9 bg-transparent" name="seats">
                                <option value="">Select Seats</option>
                                <option value="5 Seats" <?php if ($seats === '5 Seats') echo ' selected'; ?>>5 Seats</option>
                                <option value="6 Seats" <?php if ($seats === '6 Seats') echo ' selected'; ?>>6 Seats</option>
                                <option value="7 Seats" <?php if ($seats === '7 Seats') echo ' selected'; ?>>7 Seats</option>
                                <option value="9 Seats" <?php if ($seats === '9 Seats') echo ' selected'; ?>>9 Seats</option>
                            </select>

                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Gear Type</label>
                            <input type="text" class="form-control" value="<?php echo $gearType ?>" placeholder="Enter name" name="gearType">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Car Space</label>
                            <select class="form-select js-choice border-0 z-index-9 bg-transparent" name="carSpace">
                                <option value="">Select Car Space</option>
                                <option value="1 Small Bag" <?php if ($carSpaceSmall === '1 Small Bag') echo ' selected'; ?>>1 Small Bag</option>
                                <option value="2 Large Bag" <?php if ($carSpaceSmall === '2 Large Bag') echo ' selected'; ?>>2 Large Bag</option>
                                <option value="3 Large Bag" <?php if ($carSpaceSmall === '3 Large Bag') echo ' selected'; ?>>3 Large Bag</option>
                                <option value="4 Large Bag" <?php if ($carSpaceSmall === '4 Large Bag') echo ' selected'; ?>>4 Large Bag</option>
                                <option value="5 Large Bag" <?php if ($carSpaceSmall === '5 Large Bag') echo ' selected'; ?>>5 Large Bag</option>
                            </select>

                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Fuel Type</label>
                            <select class="form-select js-choice border-0 z-index-9 bg-transparent" name="fuel">
                                <option value="">Select Fuel Type</option>
                                <option value="Petrol" <?php if ($fuel === 'Petrol') echo ' selected'; ?>>Petrol</option>
                                <option value="Diesel" <?php if ($fuel === 'Diesel') echo ' selected'; ?>>Diesel</option>
                            </select>

                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Car Description</label>
                            <input type="text" class="form-control" value="<?php echo $carDescription ?>" placeholder="Enter name" name="carDes">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Waiting Time</label>
                            <input type="text" class="form-control" value="<?php echo $waitingTime ?>" placeholder="Enter name" name="wtime">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Cancellation</label>
                            <input type="text" class="form-control" value="<?php echo $cancellation ?>" placeholder="Enter name" name="cancellation">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Tax</label>
                            <input type="text" class="form-control" value="<?php echo $tax ?>" placeholder="Enter name" name="tax">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Discount</label>
                            <input type="text" class="form-control" value="<?php echo $discount ?>" placeholder="Enter name" name="discount">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Image</label>
                            <input class="form-control" type="file" id="image" name="image" value="<?php echo $image ?>" accept="image/gif, image/jpeg, image/png">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Avaiability</label>
                            <input type="text" class="form-control" value="<?php echo $availability ?>" placeholder="Enter name" name="availability">
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label">Car Space Large</label>
                            <select class="form-select js-choice border-0 z-index-9 bg-transparent" name="carSpaceLar">
                                <option value="">Select Car Space Large</option>
                                <option value="1 Small Bag" <?php if ($carSpaceLarge === '1 Small Bag') echo ' selected'; ?>>1 Small Bag</option>
                                <option value="2 Large Bag" <?php if ($carSpaceLarge === '2 Large Bag') echo ' selected'; ?>>2 Large Bag</option>
                                <option value="3 Large Bag" <?php if ($carSpaceLarge === '3 Large Bag') echo ' selected'; ?>>3 Large Bag</option>
                                <option value="4 Large Bag" <?php if ($carSpaceLarge === '4 Large Bag') echo ' selected'; ?>>4 Large Bag</option>
                                <option value="5 Large Bag" <?php if ($carSpaceLarge === '5 Large Bag') echo ' selected'; ?>>5 Large Bag</option>
                            </select>

                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label">Image One</label>
                            <input class="form-control" type="file" id="imageOne" value="<?php echo $imgone ?>" name="imageOne" accept="image/gif, image/jpeg, image/png">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Image Two</label>
                            <input class="form-control" type="file" id="imagetwo" value="<?php echo $imgtwo ?>" name="imagetwo" accept="image/gif, image/jpeg, image/png">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Image Three</label>
                            <input class="form-control" type="file" id="imageThr" name="imageThr" value="<?php echo $imgthree ?>" accept="image/gif, image/jpeg, image/png">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Car Manfacture Year</label>
                            <input type="text" class="form-control" value="<?php echo $carManufactureYear ?>" placeholder="Enter name" name="carmanyear">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Version</label>
                            <input type="text" class="form-control" value="<?php echo $version ?>" placeholder="Enter name" name="version">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Car Mileage</label>
                            <select class="form-select js-choice border-0 z-index-9 bg-transparent" name="carMil">
                                <option value="">Select Car Mileage</option>
                                <option value="10" <?php if ($mileage === '10') echo ' selected'; ?>>10</option>
                                <option value="12" <?php if ($mileage === '12') echo ' selected'; ?>>12</option>
                                <option value="15" <?php if ($mileage === '15') echo ' selected'; ?>>15</option>
                                <option value="20" <?php if ($mileage === '20') echo ' selected'; ?>>20</option>
                                <option value="25" <?php if ($mileage === '25') echo ' selected'; ?>>25</option>
                            </select>

                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Car Rating</label>
                            <select class="form-select js-choice border-0 z-index-9 bg-transparent" name="rating">
                                <option value="">Select Rating</option>
                                <option value="5" <?php if ($rating === '5') echo ' selected'; ?>>5</option>
                                <option value="4.5" <?php if ($rating === '4.5') echo ' selected'; ?>>4.5</option>
                                <option value="4" <?php if ($rating === '4') echo ' selected'; ?>>4</option>
                                <option value="3.5" <?php if ($rating === '3.5') echo ' selected'; ?>>3.5</option>
                                <option value="3" <?php if ($rating === '3') echo ' selected'; ?>>3</option>
                                <option value="2.5" <?php if ($rating === '2.5') echo ' selected'; ?>>2.5</option>
                                <option value="2" <?php if ($rating === '2') echo ' selected'; ?>>2</option>
                                <option value="1.5" <?php if ($rating === '1.5') echo ' selected'; ?>>1.5</option>
                                <option value="1" <?php if ($rating === '1') echo ' selected'; ?>>1</option>
                            </select>

                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Hourly Kilometer</label>
                            <input type="text" class="form-control" value="<?php echo $hourlyKm ?>" placeholder="Enter name" name="hourlykilo">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Hourly Min</label>
                            <input type="text" class="form-control" value="<?php echo $hourlyMin ?>" placeholder="Enter name" name="hourlyMin">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Hourly</label>
                            <select class="form-select js-choice border-0 z-index-9 bg-transparent" name="hourly">
                                <option value="">Select Hourly</option>
                                <option value="1 hr" <?php if ($hours === '1 hr') echo ' selected'; ?>>1 hr</option>
                                <option value="2 hr" <?php if ($hours === '2 hr') echo ' selected'; ?>>2 hr</option>
                                <option value="3 hr" <?php if ($hours === '3 hr') echo ' selected'; ?>>3 hr</option>
                                <option value="4 hr" <?php if ($hours === '4 hr') echo ' selected'; ?>>4 hr</option>
                                <option value="5 hr" <?php if ($hours === '5 hr') echo ' selected'; ?>>5 hr</option>
                            </select>

                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Cab Price</label>
                            <input type="text" class="form-control" value="<?php echo $cabPrice ?>" placeholder="Enter name" name="carprice">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Membership</label>
                            <select class="form-select js-choice border-0 z-index-9 bg-transparent" name="membership">
                                <option value="">Select Membership</option>
                                <option value="Platinum" <?php if ($membership === 'Platinum') echo ' selected'; ?>>Platinum</option>
                                <option value="Gold" <?php if ($membership === 'Gold') echo ' selected'; ?>>Gold</option>
                                <option value="Silver" <?php if ($membership === 'Silver') echo ' selected'; ?>>Silver</option>
                            </select>

                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Rides</label>
                            <input type="text" class="form-control" value="<?php echo $rides ?>" placeholder="Enter name" name="rides">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Distance</label>
                            <input type="text" class="form-control" value="<?php echo $distance ?>" placeholder="Enter name" name="distance">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Pickup</label>
                            <input type="text" class="form-control" value="<?php echo $pickup ?>" placeholder="Enter name" name="Pickup">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Destination</label>
                            <input type="text" class="form-control" value="<?php echo $destination ?>" placeholder="Enter name" name="destination">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Review</label>
                            <input type="text" class="form-control" value="<?php echo $review ?>" placeholder="Enter name" name="review">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">CabStatus</label>
                            <select class="form-select js-choice border-0 z-index-9 bg-transparent" name="cabstatus">
                                <option value="">Select CabStatus</option>
                                <option value="Active" <?php if ($cabstatus === 'Active') echo 'selected'; ?>>Active</option>
                                <option value="Inactive" <?php if ($cabstatus === 'Inactive') echo 'selected'; ?>>Inactive</option>
                            </select>
                        </div>
                        <?php
                        include "../db.php";
                        $sql = "SELECT * FROM driver";
                        $result = mysqli_query($conn, $sql);
                        ?>

                        <div class="col-md-6">
                            <label class="form-label">Owner Mail</label>
                            <select class="form-select js-choice border-0 z-index-9 bg-transparent" data-search-enabled="true" name="driverEmail">
                                <option value="">Select Email</option>
                                <?php
                                while ($row = mysqli_fetch_assoc($result)) {
                                    $demail = $row['Email'];
                                    $selected = ($demail == $driverEmail) ? 'selected' : '';
                                    echo '<option value="' . $demail . '"' . $selected . '>' . $demail . '</option>';
                                }
                                ?>
                            </select>

                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label">Hourly Rs</label>
                            <input type="text" class="form-control" value="<?php echo $hourlyrs ?>" placeholder="Enter Hourly Rs" name="hourlyrs">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Hourly Kms</label>
                            <input type="text" class="form-control" placeholder="Enter Hourly Kms" name="hourlykms" value="<?php echo $hourlykms ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Allowances</label>
                            <input type="text" class="form-control" placeholder="Enter Allowance" name="allowances" value="<?php echo $allowances ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Refund Type</label>
                            <input type="text" class="form-control" value="<?php echo $refundtype ?>" placeholder="Enter Refund Type" name="refundtype">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Vehicle Number</label>
                            <input type="text" class="form-control" value="<?php echo $vehiclenum ?>" placeholder="Enter Vehicle Number" name="vehiclenum">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Car Overview</label>
                            <textarea class="form-control" rows="4" placeholder="Enter keywords" name="overview"><?php echo $overview ?></textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Write hignlights One</label>
                            <textarea class="form-control" rows="2" placeholder="Enter keywords" name="highOne"><?php echo $highlights_1 ?></textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Write hignlights Two</label>
                            <textarea class="form-control" rows="2" placeholder="Enter keywords" name="highTwo"><?php echo $highlights_2 ?></textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Write hignlights Three</label>
                            <textarea class="form-control" rows="2" placeholder="Enter keywords" name="highThr"><?php echo $highlights_3 ?></textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Write hignlights Four</label>
                            <textarea class="form-control" rows="2" placeholder="Enter keywords" name="highFour"><?php echo $highlights_4 ?></textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Write hignlights Five</label>
                            <textarea class="form-control" rows="2" placeholder="Enter keywords" name="highFive"><?php echo $highlights_5 ?></textarea>
                        </div>

                        <?php
                        mysqli_close($conn);
                        ?>


                        <!-- Button -->
                        <div class="col-12" style="display:flex;justify-content:center;align-items:center;">
    <!-- <a href="#" class="btn btn-sm btn-primary-soft mb-0"><i class="bi bi-plus-circle me-2"></i>Add New Room</a> -->
    <button type="submit" name="AddRoom" class="btn btn-lg btn-primary-soft mb-0">Update</button>
    <a href="Cab-list" name="AddRoom" class="btn btn-lg btn-primary mb-0" style="margin-left:15px;">Back</a>
</div>

                    </div>
                </div>
                <!-- Card body END -->
            </form>
        </div>
        <!-- Room options END -->
        <!-- =======================
Steps END -->

    </main>
    <!-- **************** MAIN CONTENT END **************** -->
<script>
    function updatecab() {
    var company = document.forms["updatecar"]["company"].value.trim();
        var carName = document.forms["updatecar"]["carName"].value.trim();
        var carModel = document.forms["updatecar"]["carModel"].value.trim();
        var location = document.forms["updatecar"]["location"].value.trim(); // Added this line
        var carType = document.forms["updatecar"]["carType"].value.trim();
        var Supplier = document.forms["updatecar"]["Supplier"].value.trim();
        var supPolicy = document.forms["updatecar"]["supPolicy"].value.trim();
        var carAcc = document.forms["updatecar"]["carAcc"].value.trim();
        var paymentMethod = document.forms["updatecar"]["paymentMethod"].value.trim();
        var seats = document.forms["updatecar"]["seats"].value.trim();
        var gearType = document.forms["updatecar"]["gearType"].value.trim();
        var carSpace = document.forms["updatecar"]["carSpace"].value.trim();
        var fuel = document.forms["updatecar"]["fuel"].value.trim();
        var carDes = document.forms["updatecar"]["carDes"].value.trim();
        var wtime = document.forms["updatecar"]["wtime"].value.trim();
        var cancellation = document.forms["updatecar"]["cancellation"].value.trim();
        var tax = document.forms["updatecar"]["tax"].value.trim();
        var discount = document.forms["updatecar"]["discount"].value.trim();
        var image = document.forms["updatecar"]["image"].value.trim();
        var availability = document.forms["updatecar"]["availability"].value.trim();
        var carSpaceLar = document.forms["updatecar"]["carSpaceLar"].value.trim();
        var imageOne = document.forms["updatecar"]["imageOne"].value.trim();
        var imagetwo = document.forms["updatecar"]["imagetwo"].value.trim();
        var imageThr = document.forms["updatecar"]["imageThr"].value.trim();
        var carmanyear = document.forms["updatecar"]["carmanyear"].value.trim();
        var version = document.forms["updatecar"]["version"].value.trim();
        var carMil = document.forms["updatecar"]["carMil"].value.trim();
        var rating = document.forms["updatecar"]["rating"].value.trim();
        var hourlykilo = document.forms["updatecar"]["hourlykilo"].value.trim();
        var hourlyMin = document.forms["updatecar"]["hourlyMin"].value.trim();
        var hourly = document.forms["updatecar"]["hourly"].value.trim();
        var carprice = document.forms["updatecar"]["carprice"].value.trim();
        var membership = document.forms["updatecar"]["membership"].value.trim();
        var rides = document.forms["updatecar"]["rides"].value.trim();
        var distance = document.forms["updatecar"]["distance"].value.trim();
        var Pickup = document.forms["updatecar"]["Pickup"].value.trim();
        var destination = document.forms["updatecar"]["destination"].value.trim();
        var review = document.forms["updatecar"]["review"].value.trim();
        var driverEmail = document.forms["updatecar"]["driverEmail"].value.trim();
        var hourlyrs = document.forms["updatecar"]["hourlyrs"].value.trim();
        var hourlykms = document.forms["updatecar"]["hourlykms"].value.trim();
        var allowances = document.forms["updatecar"]["allowances"].value.trim();
        var refundtype = document.forms["updatecar"]["refundtype"].value.trim(); // Corrected variable name
        var vehiclenum = document.forms["updatecar"]["vehiclenum"].value.trim().toUpperCase();
        var overview = document.forms["updatecar"]["overview"].value.trim();
        var highOne = document.forms["updatecar"]["highOne"].value.trim();
        var highTwo = document.forms["updatecar"]["highTwo"].value.trim();
        var highThr = document.forms["updatecar"]["highThr"].value.trim();
        var highFour = document.forms["updatecar"]["highFour"].value.trim();
        var highFive = document.forms["updatecar"]["highFive"].value.trim();

        var alphaNumericRegex = /^[a-zA-Z0-9\s]+$/;


    if (company === "") {
        alert("Please Enter your Company Car Name.");
        return false;
    }

    if (carName === "") {
        alert("Please Enter your Car Name.");
        return false;
    }

    if (carModel === "") { // Changed from !carModel to carModel === ""
        alert("Please select your Car Model.");
        return false;
    }

    if (location === "") { // Added validation for location
        alert("Please select cab Location.");
        return false;
    }

    if (carType === "") { // Changed from !carType.checked to carType === ""
    alert("Please select your Car Type.");
    return false;
}

    if (Supplier === "") {
        alert("Please Enter Supplier.");
        return false;
    }

    if (supPolicy === "") {
        alert("Please Enter Supplier Policy.");
        return false;
    }

    if (carAcc === "") {
        alert("Please Enter Car Accessories.");
        return false;
    }

    if (paymentMethod === "") {
        alert("Please Enter Payment Method.");
        return false;
    }

    if (!seats) {
        alert("Please select Seats.");
        return false;
    }

    if (gearType === "") {
        alert("Please Enter Gear Type.");
        return false;
    }

    if (!carSpace) {
        alert("Please select Car Space.");
        return false;
    }

    if (!fuel) {
        alert("Please select Fuel Type.");
        return false;
    }

    if (carDes === "") {
        alert("Please Enter Car Description.");
        return false;
    }

    if (wtime === "" || !alphaNumericRegex.test(wtime)) {
        alert("Please Enter a valid Waiting Time (letters, numbers and spaces only).");
        return false;
    }

    if (cancellation === "") {
        alert("Please Enter Cancellation Policy.");
        return false;
    }

    if (tax === "") {
        alert("Please Enter Tax.");
        return false;
    }

    if (discount === "") {
        alert("Please Enter Discount.");
        return false;
    }

    if (image === "") {
        alert("Please Upload an Image.");
        return false;
    }

    if (availability === "") {
        alert("Please Enter Availability.");
        return false;
    }

    if (!carSpaceLar) {
        alert("Please select Car Space Large.");
        return false;
    }

    if (imageOne === "") {
        alert("Please Upload Image One.");
        return false;
    }

    if (imagetwo === "") {
        alert("Please Upload Image Two.");
        return false;
    }

    if (imageThr === "") {
        alert("Please Upload Image Three.");
        return false;
    }

    if (carmanyear === "") {
        alert("Please Enter Car Manufacture Year.");
        return false;
    }

    if (version === "") {
        alert("Please Enter Version.");
        return false;
    }

    if (!carMil) {
        alert("Please select Car Mileage.");
        return false;
    }

    if (!rating) {
        alert("Please select Rating.");
        return false;
    }

    if (hourlykilo === "") {
        alert("Please Enter Hourly Kilometer.");
        return false;
    }

    if (hourlyMin === "") {
        alert("Please Enter Hourly Min.");
        return false;
    }

    if (!hourly) {
        alert("Please select Hourly.");
        return false;
    }

    if (carprice === "") {
        alert("Please Enter Cab Price.");
        return false;
    }

    if (!membership) {
        alert("Please select Membership.");
        return false;
    }

    if (rides === "") {
        alert("Please Enter Rides.");
        return false;
    }

    if (distance === "") {
        alert("Please Enter Distance.");
        return false;
    }

    if (Pickup === "") {
        alert("Please Enter Pickup Location.");
        return false;
    }

    if (destination === "") {
        alert("Please Enter Destination.");
        return false;
    }

    if (review === "") {
        alert("Please Enter Review.");
        return false;
    }

    if (!driverEmail) {
        alert("Please select Owner Mail.");
        return false;
    }

    if (!hourlyrs) {
        alert("Please select Hourly Rupees.");
        return false;
    }

    if (!hourlykms) {
        alert("Please select Hourly Kms.");
        return false;
    }

    if (!allowances) {
        alert("Please select Allowances.");
        return false;
    }

    if (!refund) {
        alert("Please select Refund.");
        return false;
    }
    
    if (!vehiclenum) {
    alert("Please Enter Vehicle Number.");
    return false;
}


    if (overview === "") {
        alert("Please Enter Car Overview.");
        return false;
    }

    if (highOne === "") {
        alert("Please Enter Highlight One.");
        return false;
    }

    if (highTwo === "") {
        alert("Please Enter Highlight Two.");
        return false;
    }

    if (highThr === "") {
        alert("Please Enter Highlight Three.");
        return false;
    }

    if (highFour === "") {
        alert("Please Enter Highlight Four.");
        return false;
    }

    if (highFive === "") {
        alert("Please Enter Highlight Five.");
        return false;
    }

    return true;
}


    </script>
    <!-- =======================
Footer START -->
    <?php include "admin-footer.php" ?>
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