<?php
session_start();
?>
<?php
include "../db.php";

if (isset($_GET['RegisterCabid'])) {
    $cabId = $_GET['RegisterCabid'];

    $sql = "SELECT * FROM cabs WHERE cabid = '$cabId'";
    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);

        $company = $row['company'];
        $carName = $row['carName'];
        $carModel = $row['carModel'];
        $location = $row['location'];
        $carType = $row['carType'];
        $supplier = $row['supplier'];
        $supplierPolicy = $row['supplierPolicy'];
        $carAccessories = $row['carAccessories'];
        // $paymentMethod = $row['paymentMethod'];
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
        $carManufactureYear = $row['carmanufactureyear'];
        $version = $row['version'];
        $mileage = $row['mileage'];
        $rating = $row['rating'];
        $cabPrice = $row['cabPrice'];
        $allowances = $row['allowances'];
        $refundtype = $row['RefundType'];
        $vehiclenum = $row['VehicleNumber'];
        $image = $row['image'];

        // $CabimagePath = "../assets/images/cab/";
    } else {
        echo "<script>alert('Error Cab: " . mysqli_error($conn) . "');</script>";
    }
} else {
    echo "Please select a Cabid.";
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <title>Agent Cab Details - BookYourTrips</title>

    <!-- Meta Tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="author" content="">
    <meta name="description"
        content="Access detailed information about cabs available for agents. Manage bookings, view cab specifications, and ensure smooth travel arrangements for clients with our comprehensive cab details.">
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
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&amp;family=Poppins:wght@400;500;700&amp;display=swap">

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
    <?php include "agent-navbar.php" ?>
    <?php include "agent-header.php"; ?>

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
        <section class="pt-0">
            <div class="container vstack gap-4">
                <div class="row">
                    <div class="col-12">
                        <div class="card border">
                            <!-- Card header -->
                            <div class="card-header border-bottom">
                                <h5 class="mb-0">Cab Options</h5>
                            </div>
                            <form method="POST" enctype="multipart/form-data" onsubmit="return validateVehicle()">
                                <!-- Card body START -->
                                <div class="card-body">
                                    <div class="row g-4">
                                        <!-- Room name -->
                                        <div class="col-md-6">
                                            <label class="form-label">Brand Name</label>
                                            <input type="text" class="form-control" name="comName"
                                                value="<?php echo htmlspecialchars($company); ?>" disabled>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Car Name</label>
                                            <input type="text" class="form-control" name="carname"
                                                value="<?php echo htmlspecialchars($carName); ?>" disabled>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Car Model</label>
                                            <input type="text" class="form-control" name="carModel"
                                                value="<?php echo htmlspecialchars($carModel); ?>" disabled>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Location</label>
                                            <input type="text" class="form-control" name="location"
                                                value="<?php echo htmlspecialchars($location); ?>" disabled>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Car Type</label>
                                            <select class="form-select js-choice border-0 z-index-9 bg-transparent"
                                                name="carType" disabled>
                                                <option value="">Select Car Type</option>
                                                <option value="AC" <?php if ($carType === 'AC')
                                                    echo ' selected'; ?>>AC
                                                </option>
                                                <option value="Non Ac" <?php if ($carType === 'Non Ac' || $carType === 'Non AC')
                                                    echo ' selected'; ?>>Non Ac</option>
                                                <option value="HATCHBACK" <?php if (strtoupper($carType) === 'HATCHBACK')
                                                    echo ' selected'; ?>>HATCHBACK</option>
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Supplier</label>
                                            <input type="text" class="form-control" name="Supplier"
                                                value="<?php echo htmlspecialchars($supplier); ?>" disabled>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Supplier Policy </label>
                                            <input type="text" class="form-control" name="supPolicy"
                                                value="<?php echo htmlspecialchars($supplierPolicy); ?>" disabled>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Car Accesssories</label>
                                            <input type="text" class="form-control" name="carAcc"
                                                value="<?php echo htmlspecialchars($carAccessories); ?>" disabled>
                                        </div>
                                        <!-- <div class="col-md-6">
                                            <label class="form-label">Payment Method</label>
                                            <input type="text" class="form-control" name="paymentMethod"
                                                value="<?php echo htmlspecialchars($paymentMethod); ?>" disabled>
                                        </div> -->
                                        <div class="col-md-6">
                                            <label class="form-label">Seats</label>
                                            <select class="form-select js-choice border-0 z-index-9 bg-transparent"
                                                name="seats" disabled>
                                                <option value="">Select Seats</option>
                                                <option value="5 Seats" <?php if ($seats === '5 Seats')
                                                    echo ' selected'; ?>>5 Seats</option>
                                                <option value="6 Seats" <?php if ($seats === '6 Seats')
                                                    echo ' selected'; ?>>6 Seats</option>
                                                <option value="7 Seats" <?php if ($seats === '7 Seats')
                                                    echo ' selected'; ?>>7 Seats</option>
                                                <option value="9 Seats" <?php if ($seats === '9 Seats')
                                                    echo ' selected'; ?>>9 Seats</option>
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Gear Type</label>
                                            <input type="text" class="form-control" name="gearType"
                                                value="<?php echo htmlspecialchars($gearType); ?>" disabled>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Fuel Type</label>
                                            <select class="form-select js-choice border-0 z-index-9 bg-transparent"
                                                name="fuel" disabled>
                                                <option value="">Select Fuel Type</option>
                                                <option value="Petrol" <?php if ($fuel === 'Petrol')
                                                    echo ' selected'; ?>>
                                                    Petrol</option>
                                                <option value="Diesel" <?php if ($fuel === 'Diesel')
                                                    echo ' selected'; ?>>
                                                    Diesel</option>
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Car Description</label>
                                            <input type="text" class="form-control" name="carDes"
                                                value="<?php echo htmlspecialchars($carDescription); ?>" disabled>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Waiting Time</label>
                                            <input type="text" class="form-control" name="wtime"
                                                value="<?php echo htmlspecialchars($waitingTime); ?>" disabled>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Cancellation</label>
                                            <input type="text" class="form-control" name="cancellation"
                                                value="<?php echo htmlspecialchars($cancellation); ?>" disabled>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Tax</label>
                                            <input type="text" class="form-control" name="tax"
                                                value="<?php echo htmlspecialchars($tax); ?>" disabled>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Discount</label>
                                            <input type="text" class="form-control" name="discount"
                                                value="<?php echo htmlspecialchars($discount); ?>" disabled>
                                        </div>

                                        <!-- Image Field -->
                                        <div class="col-md-6">
                                            <label class="form-label">Uploaded Images</label>
                                            <div id="imagePreviewContainer" class="d-flex mt-3 justify-content-start">
                                                <?php
                                                if (!empty($image)) {
                                                    $image_array = explode(',', $image);
                                                    foreach ($image_array as $index => $img_name) {
                                                        $img_name = trim($img_name);
                                                        if (!empty($img_name)) {
                                                            $margin = $index === 0 ? '0' : '-20px';
                                                            $zIndex = count($image_array) - $index;
                                                            echo '<img src="../assets/images/cab/' . htmlspecialchars($img_name) . '" class="rounded-circle border border-white border-2 shadow-sm" style="width: 60px; height: 60px; object-fit: cover; margin-left: ' . $margin . '; position: relative; z-index: ' . $zIndex . ';">';
                                                        }
                                                    }
                                                } else {
                                                    echo '<p class="text-muted mt-2" style="font-size: 0.8em;">No images found.</p>';
                                                }
                                                ?>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label">Availability</label>
                                            <select class="form-select js-choice border-0 z-index-9 bg-transparent"
                                                name="availability" disabled>
                                                <option value="">Select Availability</option>
                                                <option value="Available" <?php if ($availability === 'Available')
                                                    echo ' selected'; ?>>Available</option>
                                                <option value="Not Available" <?php if ($availability === 'Not Available')
                                                    echo ' selected'; ?>>
                                                    Not Available</option>
                                            </select>
                                        </div>

                                        <!-- <div class="col-md-6">
                            <label class="form-label">Car Space Small</label>
                            <select class="form-select js-choice border-0 z-index-9 bg-transparent" name="carSpace" disabled>
                                <option value="">Select Car Space Small</option>
                                <option value="1 Large Bag" <?php if ($carSpaceSmall === '1 Large Bag' || $carSpaceSmall === '1 Small Bag')
                                    echo ' selected'; ?>>1 Small Bag</option>
                                <option value="2 Large Bag" <?php if ($carSpaceSmall === '2 Large Bag')
                                    echo ' selected'; ?>>2 Large Bag</option>
                                <option value="3 Large Bag" <?php if ($carSpaceSmall === '3 Large Bag')
                                    echo ' selected'; ?>>3 Large Bag</option>
                                <option value="4 Large Bag" <?php if ($carSpaceSmall === '4 Large Bag')
                                    echo ' selected'; ?>>4 Large Bag</option>
                                <option value="5 Large Bag" <?php if ($carSpaceSmall === '5 Large Bag')
                                    echo ' selected'; ?>>5 Large Bag</option>
                            </select>
                        </div> -->

                                        <div class="col-md-6">
                                            <label class="form-label">Car Space Large</label>
                                            <select class="form-select js-choice border-0 z-index-9 bg-transparent"
                                                name="carSpace" disabled>
                                                <option value="">Select Car Space Large</option>
                                               <option value="1 Large Bag" <?php if ($carSpaceLarge == '1 Large Bag') echo 'selected'; ?>>
                                                 1 Large Bag
                                                </option>
                                                <option value="2 Large Bag" <?php if ($carSpaceLarge === '2 Large Bag')
                                                    echo ' selected'; ?>>2 Large Bag</option>
                                                <option value="3 Large Bag" <?php if ($carSpaceLarge === '3 Large Bag')
                                                    echo ' selected'; ?>>3 Large Bag</option>
                                                <option value="4 Large Bag" <?php if ($carSpaceLarge === '4 Large Bag')
                                                    echo ' selected'; ?>>4 Large Bag</option>
                                                <option value="5 Large Bag" <?php if ($carSpaceLarge === '5 Large Bag')
                                                    echo ' selected'; ?>>5 Large Bag</option>
                                            </select>
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label">Car Manfacture Year</label>
                                            <input type="text" class="form-control" name="carmanyear"
                                                value="<?php echo htmlspecialchars($carManufactureYear); ?>" disabled>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Version</label>
                                            <input type="text" class="form-control" name="version"
                                                value="<?php echo htmlspecialchars($version); ?>" disabled>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Car Mileage</label>
                                            <input type="text" class="form-control" name="carMil"
                                                value="<?php echo htmlspecialchars($mileage); ?>" disabled>
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label">Car Safety Rating</label>
                                            <select class="form-select js-choice border-0 z-index-9 bg-transparent"
                                                name="rating" disabled>
                                                <option value="">Select Rating</option>
                                                <option value="5" <?php if ($rating == '5') echo 'selected'; ?>>5</option>
    <option value="4.5" <?php if ($rating == '4.5') echo 'selected'; ?>>4.5</option>
    <option value="4" <?php if ($rating == '4') echo 'selected'; ?>>4</option>
    <option value="3.5" <?php if ($rating == '3.5') echo 'selected'; ?>>3.5</option>
    <option value="3" <?php if ($rating == '3') echo 'selected'; ?>>3</option>
    <option value="2.5" <?php if ($rating == '2.5') echo 'selected'; ?>>2.5</option>
    <option value="2" <?php if ($rating == '2') echo 'selected'; ?>>2</option>
    <option value="1.5" <?php if ($rating == '1.5') echo 'selected'; ?>>1.5</option>
    <option value="1" <?php if ($rating == '1') echo 'selected'; ?>>1</option>
                                            </select>
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label">Cab Price</label>
                                            <input type="text" class="form-control" name="carprice"
                                                value="<?php echo htmlspecialchars($cabPrice); ?>" disabled>
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label">Allowances</label>
                                            <select class="form-select js-choice border-0 z-index-9 bg-transparent"
                                                name="allowances" disabled>
                                                <option value="">Select Allowance</option>
                                                <option value="100" <?php if ($allowances === '100')
                                                    echo ' selected'; ?>>
                                                    100</option>
                                                <option value="200" <?php if ($allowances === '200')
                                                    echo ' selected'; ?>>
                                                    200</option>
                                                <option value="300" <?php if ($allowances === '300')
                                                    echo ' selected'; ?>>
                                                    300</option>
                                                <option value="400" <?php if ($allowances === '400')
                                                    echo ' selected'; ?>>
                                                    400</option>
                                            </select>
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label">Refund</label>
                                            <select class="form-select js-choice border-0 z-index-9 bg-transparent"
                                                name="refund" disabled>
                                                <option value="">Select refund</option>
                                                <option value="Refundable" <?php if ($refundtype === 'Refundable')
                                                    echo ' selected'; ?>>Refundable</option>
                                                <option value="Non-Refundable" <?php if ($refundtype === 'Non-Refundable')
                                                    echo ' selected'; ?>>Non-Refundable</option>
                                            </select>
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label">Vehicle Number</label>
                                            <input type="text" class="form-control" name="vehiclenum"
                                                value="<?php echo htmlspecialchars($vehiclenum); ?>"
                                                style="text-transform:uppercase;" disabled>
                                        </div>

                                        <div class="col-12">
                                            <label class="form-label">Car Overview</label>
                                            <textarea class="form-control" rows="2" name="overview"
                                                disabled><?php echo htmlspecialchars($overview); ?></textarea>
                                        </div>

                                        <?php
                                        mysqli_close($conn);
                                        ?>

                                        <!-- Button -->
                                        <div class="col-12" style="text-align:center;">
                                            <!-- <a href="#" class="btn btn-sm btn-primary-soft mb-0"><i class="bi bi-plus-circle me-2"></i>Add New Room</a> -->
                                            <?php if (isset($cabId)): ?>
                                                <a href="update-cablist?UpdateCabid=<?php echo $cabId; ?>"
                                                    class="btn btn-lg btn-warning mb-0" style="margin-left:10px">Edit</a>
                                            <?php endif; ?>
                                            <a href="agent_cablist" name="AddRoom" class="btn btn-lg btn-primary mb-0"
                                                style="margin:auto;text-align:center;">Back</a>
                                        </div>
                                    </div>
                                </div>
                                <!-- Card body END -->
                            </form>

                        </div> <!-- card -->
                    </div> <!-- col-12 -->
                </div> <!-- row -->
            </div> <!-- container -->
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
    <script src="../assets/vendor/choices/js/choices.min.js"></script>
    <script src="../assets/vendor/flatpickr/js/flatpickr.min.js"></script>
    <script src="../assets/vendor/stepper/js/bs-stepper.min.js"></script>
    <script src="../assets/vendor/quill/js/quill.min.js"></script>
    <script src="../assets/vendor/dropzone/js/dropzone.js"></script>

    <!-- ThemeFunctions -->
    <script src="../assets/js/functions.js"></script>
    <script>
        function validateVehicle() {
            var form = document.querySelector('form');
            var comname = form["comName"].value.trim();
            var carname = form["carname"].value.trim();
            var carModel = form["carModel"].value.trim();
            var location = form["location"].value.trim();
            var carType = form["carType"].value.trim();
            var Supplier = form["Supplier"].value.trim();
            var supPolicy = form["supPolicy"].value.trim();
            var carAcc = form["carAcc"].value.trim();
            // var paymentMethod = form["paymentMethod"].value.trim();
            var seats = form["seats"].value.trim();
            var gearType = form["gearType"].value.trim();
            var fuel = form["fuel"].value.trim();
            var carDes = form["carDes"].value.trim();
            var wtime = form["wtime"].value.trim();
            var cancellation = form["cancellation"].value.trim();
            var tax = form["tax"].value.trim();
            var discount = form["discount"].value.trim();
            var availability = form["availability"].value.trim();
            var carSpace = form["carSpaceLar"].value.trim();
            var carmanyear = form["carmanyear"].value.trim();
            var version = form["version"].value.trim();
            var carMil = form["carMil"].value.trim();
            var carprice = form["carprice"].value.trim();
            var allowances = form["allowances"].value.trim();
            var refund = form["refund"].value.trim();
            var vehiclenum = form["vehiclenum"].value.trim();
            var overview = form["overview"].value.trim();

            var textOnlyRegex = /^[a-zA-Z\s]{3,}$/;
            var numberOnlyRegex = /^[0-9]+$/;
            var taxRegex = /^[0-9]{1,3}$/;
            var discountRegex = /^[0-9]+$/;
            var versionRegex = /^[a-zA-Z0-9.,+\s]+$/;
            var vehicleRegex = /^[A-Z]{2}[0-9]{2}[A-Z]{2}[0-9]{4}$/;
            var locationRegex = /^[a-zA-Z\s]{3,}$/;
            var alphaNumericRegex = /^[a-zA-Z0-9\s]+$/;
            var carModelRegex = /^[a-zA-Z\s]{3,}[a-zA-Z0-9\s]*$/;
            var specialTextRegex = /^[a-zA-Z0-9\s,\-.]+$/;

            if (comname === "" || !textOnlyRegex.test(comname)) {
                alert("Brand Name must contain at least 3 letters without numbers or special characters.");
                return false;
            }
            if (carname === "" || !textOnlyRegex.test(carname)) {
                alert("Car Name must contain at least 3 letters without numbers or special characters.");
                return false;
            }
            if (carModel === "" || !carModelRegex.test(carModel)) {
                alert("Car Model must start with at least 3 letters.");
                return false;
            }
            if (!locationRegex.test(location)) {
                alert("Cab Location must contain at least 3 letters.");
                return false;
            }
            if (!carType) {
                alert("Please select your Car Type.");
                return false;
            }
            if (Supplier === "" || !textOnlyRegex.test(Supplier)) {
                alert("Please Enter a valid Supplier without numbers or special characters.");
                return false;
            }
            if (supPolicy.length < 10 || !specialTextRegex.test(supPolicy)) {
                alert("Supplier Policy should contain minimum 10 characters. Commas, spaces, hyphens, and full stops are optional.");
                return false;
            }
            if (carAcc.length < 10 || !specialTextRegex.test(carAcc)) {
                alert("Car Accessories should contain minimum 10 characters. Commas, spaces, hyphens, and full stops are optional.");
                return false;
            }
            // if (paymentMethod.length < 10 || !specialTextRegex.test(paymentMethod)) {
            //     alert("Payment Method should contain minimum 10 characters. Commas, spaces, hyphens, and full stops are optional.");
            //     return false;
            // }
            if (!seats) {
                alert("Please select Seats.");
                return false;
            }
            if (gearType === "" || !textOnlyRegex.test(gearType)) {
                alert("Gear Type must contain at least 3 letters without numbers or special characters.");
                return false;
            }
            if (!fuel) {
                alert("Please select Fuel Type.");
                return false;
            }
            if (carDes.length < 10 || !specialTextRegex.test(carDes)) {
                alert("Car Description should contain minimum 10 characters. Commas, spaces, hyphens, and full stops are optional.");
                return false;
            }
            if (wtime.length < 10 || !specialTextRegex.test(wtime)) {
                alert("Waiting Time should contain minimum 10 characters. Commas, spaces, hyphens, and full stops are optional.");
                return false;
            }
            if (cancellation.length < 10 || !specialTextRegex.test(cancellation)) {
                alert("Cancellation Policy should contain minimum 10 characters. Commas, spaces, hyphens, and full stops are optional.");
                return false;
            }
            if (tax === "" || !taxRegex.test(tax)) {
                alert("Please Enter a valid Tax with one to three-digit numbers only.");
                return false;
            }
            if (parseInt(tax) <= 0) {
                alert("Tax must be greater than 0.");
                return false;
            }
            if (discount === "" || !discountRegex.test(discount)) {
                alert("Please Enter a valid Discount with numbers only.");
                return false;
            }
            if (parseInt(discount) <= 0) {
                alert("Discount must be greater than 0.");
                return false;
            }

            if (!availability) {
                alert("Please select availability.");
                return false;
            }
            if (!carSpace) {
                alert("Please select Car Space.");
                return false;
            }
            if (carmanyear === "" || !numberOnlyRegex.test(carmanyear)) {
                alert("Please Enter a valid Car Manufacture Year with numbers only.");
                return false;
            }
            if (parseInt(carmanyear) <= 0) {
                alert("Car Manufacture Year must be greater than 0.");
                return false;
            }
            if (version === "" || !versionRegex.test(version)) {
                alert("Version can contain letters, numbers, '.', ',', '+' only.");
                return false;
            }
            if (carMil === "" || !numberOnlyRegex.test(carMil)) {
                alert("Please Enter a valid Car Mileage with numbers only.");
                return false;
            }
            if (parseInt(carMil) <= 0) {
                alert("Car Mileage must be greater than 0.");
                return false;
            }
            if (carprice === "" || !numberOnlyRegex.test(carprice)) {
                alert("Please Enter a valid Cab Price with numbers only.");
                return false;
            }
            if (parseInt(carprice) <= 0) {
                alert("Cab Price must be greater than 0.");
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
            if (vehiclenum === "" || !vehicleRegex.test(vehiclenum)) {
                alert("Please Enter a valid Vehicle Number in the format AP20GH1010 (2 Letters, 2 Numbers, 2 Letters, 4 Numbers).");
                return false;
            }
            if (overview.length < 10 || !specialTextRegex.test(overview)) {
                alert("Car Overview should contain minimum 10 characters. Commas, spaces, hyphens, and full stops are optional.");
                return false;
            }

            return true;
        }
    </script>

</body>


</html>