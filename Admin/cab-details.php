<?php
session_start();
include '../db.php';

// if (!isset($_SESSION['admin_id'])) {
//     header("Location: admin-sign-in");
//     exit();
// }


// if (isset($_SESSION['admin_id'])) {
//     $admin_id = $_SESSION['admin_id'];
//     $sql = "SELECT * FROM adminlogin WHERE id = '$admin_id'";
//     $result = $conn->query($sql);
//     $uname='';
//     $adminemail='';

//     if ($result->num_rows > 0) {
//         $row = $result->fetch_assoc();
//         $uname = $row['username'];
//         $adminemail=$row['adminemail'];
//     }
// }

if (isset($_GET['RegisterCabid'])) {
    $cabId = $_GET['RegisterCabid'];
    $sql = "SELECT * FROM cabs WHERE cabid = '$cabId'";
    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);

        // Assign all fields
        $company = $row['company'];
        $carName = $row['carName'];
        $carModel = $row['carModel'];
        $location = $row['location'];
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
        $carManufactureYear = $row['carmanufactureyear'];
        $version = $row['version'];
        $mileage = $row['mileage'];
        $rating = $row['rating'];
        $cabPrice = $row['cabPrice'];
        $ownermail = $row['ownermail'];
        $allowances = $row['allowances'];
        $refundtype = $row['RefundType'];
        $vehiclenum = $row['VehicleNumber'];
        $image = $row['image'];
    } else {
        $_SESSION['toast'] = "Error fetching cab: " . mysqli_error($conn);
        $_SESSION['toast_type'] = "danger";
    }
} else {
    // echo "Please select a Cabid.";
}

// Handle form submission
if (isset($_POST['submit'])) {
    // Sanitize inputs
    $company = mysqli_real_escape_string($conn, $_POST['comName']);
    $carName = mysqli_real_escape_string($conn, $_POST['carname']);
    $carModel = mysqli_real_escape_string($conn, $_POST['carModel']);
    $location = mysqli_real_escape_string($conn, strtolower(trim($_POST['location'])));
    $carType = mysqli_real_escape_string($conn, $_POST['carType']);
    $supplier = mysqli_real_escape_string($conn, $_POST['Supplier']);
    $supplierPolicy = mysqli_real_escape_string($conn, $_POST['supPolicy']);
    $carAccessories = mysqli_real_escape_string($conn, $_POST['carAcc']);
    $paymentMethod = mysqli_real_escape_string($conn, $_POST['paymentMethod']);
    $seats = mysqli_real_escape_string($conn, $_POST['seats']);
    $gearType = mysqli_real_escape_string($conn, $_POST['gearType']);
    $fuel = mysqli_real_escape_string($conn, $_POST['fuel']);
    $carDescription = mysqli_real_escape_string($conn, $_POST['carDes']);
    $waitingTime = mysqli_real_escape_string($conn, $_POST['wtime']);
    $cancellation = mysqli_real_escape_string($conn, $_POST['cancellation']);
    $tax = mysqli_real_escape_string($conn, $_POST['tax']);
    $discount = mysqli_real_escape_string($conn, $_POST['discount']);
    $availability = mysqli_real_escape_string($conn, $_POST['availability']);
    $carSpaceLarge = mysqli_real_escape_string($conn, $_POST['carSpaceLar']);
    $overview = mysqli_real_escape_string($conn, $_POST['overview']);
    $carmanyear = mysqli_real_escape_string($conn, $_POST['carmanyear']);
    $version = mysqli_real_escape_string($conn, $_POST['version']);
    $carMil = mysqli_real_escape_string($conn, $_POST['carMil']);
    $rating = mysqli_real_escape_string($conn, $_POST['rating']);
    $carprice = mysqli_real_escape_string($conn, $_POST['carprice']);
    $driverEmail = mysqli_real_escape_string($conn, $_POST['driverEmail']);
    $allowances = mysqli_real_escape_string($conn, $_POST['allowances']);
    $refund = mysqli_real_escape_string($conn, $_POST['refund']);
    $vehiclenum = mysqli_real_escape_string($conn, $_POST['vehiclenum']);
    $overview2 = mysqli_real_escape_string($conn, $_POST['overview']);

    // --- Server-side validation ---
    $errors = [];
    if (empty($company) || !preg_match("/^[a-zA-Z\s]{3,}$/", $company)) $errors[] = "Brand Name must contain at least 3 letters";
    if (empty($carName) || !preg_match("/^[a-zA-Z\s]{3,}$/", $carName)) $errors[] = "Car Name must contain at least 3 letters";
    if (empty($carModel) || !preg_match("/^[a-zA-Z\s]{3,}[a-zA-Z0-9\s]*$/", $carModel)) $errors[] = "Car Model must start with at least 3 letters";
    if (empty($location) || !preg_match("/^[a-zA-Z\s]{3,}$/", $location)) $errors[] = "Location must contain at least 3 letters";
    if (empty($gearType) || !preg_match("/^[a-zA-Z\s]{3,}$/", $gearType)) $errors[] = "Gear Type must contain at least 3 letters";
    if (!isset($tax) || !is_numeric($tax) || $tax <= 0 || $tax > 100) $errors[] = "Tax must be a number between 1 and 100";
    if (!isset($discount) || !is_numeric($discount) || $discount <= 0 || $discount > 100) $errors[] = "Discount must be a number between 1 and 100";

    if (!empty($errors)) {
        $_SESSION['toast'] = implode("\\n", $errors);
        $_SESSION['toast_type'] = "danger";
        header("Location: " . $_SERVER['PHP_SELF'] . "?RegisterCabid=" . $cabId);
        exit();
    }

    // Handle Image Upload
    $all_images = $image; // Default to existing images
    if (isset($_FILES['image']) && !empty($_FILES['image']['name'][0])) {
        $upload_directory = "../assets/images/cab/";
        $image_filenames = [];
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
        if (!empty($image_filenames)) {
            $all_images = implode(',', $image_filenames);
        }
    }

    // Update query
    $updateSql = "UPDATE cabs SET 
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
        fuel='$fuel',
        carDescrption='$carDescription',
        waitingTime='$waitingTime',
        cancelation='$cancellation',
        tax='$tax',
        discount='$discount',
        availability='$availability',
        carSpaceLarge='$carSpaceLarge',
        overview='$overview',
        carmanufactureyear='$carmanyear',
        version='$version',
        mileage='$carMil',
        rating='$rating',
        cabPrice='$carprice',
        ownermail='$driverEmail',
        allowances='$allowances',
        RefundType='$refund',
        VehicleNumber='$vehiclenum',
        image='$all_images'
        WHERE cabid='$cabId'";

    if (mysqli_query($conn, $updateSql)) {
        $_SESSION['toast'] = "Cab details updated successfully";
        $_SESSION['toast_type'] = "success";
        header("Location: Cab-list.php");
        exit();
    } else {
        $_SESSION['toast'] = "Error updating cab: " . mysqli_error($conn);
        $_SESSION['toast_type'] = "danger";
        header("Location: " . $_SERVER['PHP_SELF'] . "?RegisterCabid=" . $cabId);
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Cab Details</title>
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Favicon -->
    <link rel="shortcut icon" href="../assets/images/image_bookyourtrips_logo.png">

    <!-- Google Font -->
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&amp;family=Poppins:wght@400;500;700&amp;display=swap">

    <!-- Plugins CSS -->
    <link rel="stylesheet" href="../assets/vendor/overlay-scrollbar/css/overlayscrollbars.min.css">

    <link rel="stylesheet" href="../assets/vendor/font-awesome/css/all.min.css">
    <link rel="stylesheet" href="../assets/vendor/bootstrap-icons/bootstrap-icons.css">
    <link rel="stylesheet" href="../assets/vendor/choices/css/choices.min.css">
    <link rel="stylesheet" href="../assets/vendor/flatpickr/css/flatpickr.min.css">
    <link rel="stylesheet" href="../assets/vendor/stepper/css/bs-stepper.min.css">
    <link rel="stylesheet" href="../assets/vendor/quill/css/quill.snow.css">
    <link rel="stylesheet" href="../assets/vendor/dropzone/css/dropzone.css">

    <!-- Theme CSS -->
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>
    <?php include "admin-sidebar.php"; ?>

    <div class="page-content">


        <?php include "admin-navbar.php"; ?>


        <main>
            <section class="pb-0">
                <div class="container">
                    <div class="row">
                        <div class="col-12 text-center">
                            <h1 class="fs-2 mb-2">Cab Details</h1>
                        </div>
                    </div>
                </div>
            </section>

            <div class="card shadow">
                <div class="card-header border-bottom">
                    <h5 class="mb-0">Cab Options</h5>
                </div>

                <form method="POST" enctype="multipart/form-data" id="cabForm">
                    <div class="card-body">
                        <div class="row g-4">

                            <!-- Brand Name -->
                            <div class="col-md-6">
                                <label class="form-label">Brand Name</label>
                                <input type="text" class="form-control" name="comName" value="<?php echo $company ?>"
                                    readonly placeholder="Enter name">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Car Name</label>
                                <input type="text" class="form-control" name="carname" value="<?php echo $carName ?>"
                                    readonly placeholder="Enter name">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Car Model</label>
                                <input type="text" class="form-control" name="carModel" value="<?php echo $carModel ?>"
                                    readonly placeholder="Enter Car Model">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Cab city</label>
                                <input type="text" class="form-control" name="location" value="<?php echo $location ?>"
                                    readonly placeholder="Enter City Name">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Car Type</label>
                                <select class="form-select js-choice" name="carType" disabled>
                                    <option value="">Select Car Type</option>
                                    <option value="AC" <?php if ($carType == "AC")
                                        echo "selected"; ?>>AC</option>
                                    <option value="Non Ac" <?php if ($carType == "Non Ac")
                                        echo "selected"; ?>>Non Ac
                                    </option>
                                    <option value="HATCHBACK" <?php if ($carType == "HATCHBACK")
                                        echo "selected"; ?>>
                                        HATCHBACK</option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Supplier</label>
                                <input type="text" class="form-control" name="Supplier" value="<?php echo $supplier ?>"
                                    readonly placeholder="Enter Supplier name">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Supplier Policy</label>
                                <input type="text" class="form-control" name="supPolicy"
                                    value="<?php echo $supplierPolicy ?>" readonly placeholder="Enter Supper Policy">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Car Accessories</label>
                                <input type="text" class="form-control" name="carAcc"
                                    value="<?php echo $carAccessories ?>" readonly placeholder="Enter name">
                            </div>

                            <!-- <div class="col-md-6">
                                <label class="form-label">Payment Method</label>
                                <input type="text" class="form-control" name="paymentMethod"
                                    value="<?php echo $paymentMethod ?>" readonly placeholder="Enter Method">
                            </div> -->

                            <div class="col-md-6">
                                <label class="form-label">Seats</label>
                                <select class="form-select js-choice" name="seats" disabled>
                                    <option value="">Select Seats</option>
                                    <option value="5 Seats" <?php if ($seats == "5 Seats")
                                        echo "selected"; ?>>5 Seats
                                    </option>
                                    <option value="6 Seats" <?php if ($seats == "6 Seats")
                                        echo "selected"; ?>>6 Seats
                                    </option>
                                    <option value="7 Seats" <?php if ($seats == "7 Seats")
                                        echo "selected"; ?>>7 Seats
                                    </option>
                                    <option value="9 Seats" <?php if ($seats == "9 Seats")
                                        echo "selected"; ?>>9 Seats
                                    </option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Gear Type</label>
                                <input type="text" class="form-control" name="gearType" value="<?php echo $gearType ?>"
                                    readonly placeholder="Enter name">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Fuel Type</label>
                                <select class="form-select js-choice" name="fuel" disabled>
                                    <option value="">Select Fuel Type</option>
                                    <option value="Petrol" <?php if ($fuel == "Petrol")
                                        echo "selected"; ?>>Petrol
                                    </option>
                                    <option value="Diesel" <?php if ($fuel == "Diesel")
                                        echo "selected"; ?>>Diesel
                                    </option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Car Description</label>
                                <input type="text" class="form-control" name="carDes"
                                    value="<?php echo $carDescription ?>" readonly placeholder="Enter name">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Waiting Time</label>
                                <input type="text" class="form-control" name="wtime" value="<?php echo $waitingTime ?>"
                                    readonly placeholder="Enter Waiting Time">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Cancellation</label>
                                <input type="text" class="form-control" name="cancellation"
                                    value="<?php echo $cancellation ?>" readonly placeholder="Enter name">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Tax</label>
                                <input type="text" class="form-control" name="tax" value="<?php echo $tax ?>" readonly
                                    placeholder="Enter number">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Discount</label>
                                <input type="text" class="form-control" name="discount" value="<?php echo $discount ?>"
                                    readonly placeholder="Enter number">
                            </div>

                            <div class="col-md-12">
                                <label class="form-label">Images (Max 5 images)</label>
                                <div class="position-relative">
                                    <label for="image" class="w-100 text-center border border-dashed rounded p-3"
                                        style="cursor: pointer; border-style: dashed; border-color: #dee2e6;">
                                        <h5 class="mb-0"><i class="bi bi-plus-circle text-primary fs-2"></i></h5>
                                        <p class="mb-0 mt-2 text-muted">Click to add up to 5 images (will replace
                                            current images)</p>
                                    </label>
                                    <input class="form-control d-none" type="file" id="image" name="image[]" multiple
                                        accept="image/gif, image/jpeg, image/png" onchange="previewImages()" disabled>
                                    <div id="image-preview" class="mt-3 d-flex flex-wrap">
                                        <?php
                                        if (!empty($image)) {
                                            $imgs = explode(',', $image);
                                            foreach ($imgs as $img) {
                                                echo '<div class="position-relative me-2 mb-2">';
                                                echo '<img src="../assets/images/cab/' . trim($img) . '" class="img-thumbnail" style="width: 100px; height: 100px; object-fit: cover;">';
                                                echo '</div>';
                                            }
                                        }
                                        ?>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Availability</label>
                                <select class="form-select js-choice" name="availability" disabled>
                                    <option value="">Select Availability</option>
                                    <option value="Available" <?php if ($availability == "Available")
                                        echo "selected"; ?>>
                                        Available</option>
                                    <option value="Not Available" <?php if ($availability == "Not Available")
                                        echo "selected"; ?>>Not Available</option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Car Space Large</label>
                                <select class="form-select js-choice" name="carSpaceLar" disabled>
                                    <option value="">Select Car Space Large</option>
                                    <option value="1 Large Bag" <?php if ($carSpaceLarge == "1 Large Bag")
                                        echo "selected"; ?>>1 Large Bag</option>
                                    <option value="2 Large Bag" <?php if ($carSpaceLarge == "2 Large Bag")
                                        echo "selected"; ?>>2 Large Bag</option>
                                    <option value="3 Large Bag" <?php if ($carSpaceLarge == "3 Large Bag")
                                        echo "selected"; ?>>3 Large Bag</option>
                                    <option value="4 Large Bag" <?php if ($carSpaceLarge == "4 Large Bag")
                                        echo "selected"; ?>>4 Large Bag</option>
                                    <option value="5 Large Bag" <?php if ($carSpaceLarge == "5 Large Bag")
                                        echo "selected"; ?>>5 Large Bag</option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Car Manufacture Year</label>
                                <input type="text" class="form-control" name="carmanyear"
                                    value="<?php echo $carManufactureYear ?>" readonly placeholder="Enter name">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Version</label>
                                <input type="text" class="form-control" name="version" value="<?php echo $version ?>"
                                    readonly placeholder="Enter Version">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Car Mileage</label>
                                <input type="text" class="form-control" name="carMil" value="<?php echo $mileage ?>"
                                    readonly placeholder="Enter Car Mileage">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Car Safety Rating</label>
                                <select class="form-select js-choice" name="rating" disabled>
                                    <option value="">Select Rating</option>
                                    <option value="5" <?php if ($rating == "5")
                                        echo "selected"; ?>>5</option>
                                    <option value="4.5" <?php if ($rating == "4.5")
                                        echo "selected"; ?>>4.5</option>
                                    <option value="4" <?php if ($rating == "4")
                                        echo "selected"; ?>>4</option>
                                    <option value="3.5" <?php if ($rating == "3.5")
                                        echo "selected"; ?>>3.5</option>
                                    <option value="3" <?php if ($rating == "3")
                                        echo "selected"; ?>>3</option>
                                    <option value="2.5" <?php if ($rating == "2.5")
                                        echo "selected"; ?>>2.5</option>
                                    <option value="2" <?php if ($rating == "2")
                                        echo "selected"; ?>>2</option>
                                    <option value="1.5" <?php if ($rating == "1.5")
                                        echo "selected"; ?>>1.5</option>
                                    <option value="1" <?php if ($rating == "1")
                                        echo "selected"; ?>>1</option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Cab Price</label>
                                <input type="text" class="form-control" name="carprice" value="<?php echo $cabPrice ?>"
                                    readonly placeholder="Enter Price">
                            </div>

                            <?php
                            $sql_driver = "SELECT * FROM driver";
                            $result_driver = mysqli_query($conn, $sql_driver);
                            ?>

                            <div class="col-md-6">
                                <label class="form-label">Owner Mail</label>
                                <select class="form-select js-choice" name="driverEmail" disabled>
                                    <option value="">Select Email</option>
                                    <?php
                                    while ($row_driver = mysqli_fetch_assoc($result_driver)) {
                                        $demail = $row_driver['Email'];
                                        $selected = ($ownermail == $demail) ? "selected" : "";
                                        echo '<option value="' . $demail . '" ' . $selected . '>' . $demail . '</option>';
                                    }
                                    ?>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Allowances</label>
                                <select class="form-select js-choice" name="allowances" disabled>
                                    <option value="">Select Allowance</option>
                                    <option value="100" <?php if ($allowances == "100")
                                        echo "selected"; ?>>100</option>
                                    <option value="200" <?php if ($allowances == "200")
                                        echo "selected"; ?>>200</option>
                                    <option value="300" <?php if ($allowances == "300")
                                        echo "selected"; ?>>300</option>
                                    <option value="400" <?php if ($allowances == "400")
                                        echo "selected"; ?>>400</option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Refund</label>
                                <select class="form-select js-choice" name="refund" disabled>
                                    <option value="">Select refund</option>
                                    <option value="Refundable" <?php if ($refundtype == "Refundable")
                                        echo "selected"; ?>>
                                        Refundable</option>
                                    <option value="Non-Refundable" <?php if ($refundtype == "Non-Refundable")
                                        echo "selected"; ?>>Non-Refundable</option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Vehicle Number</label>
                                <input type="text" class="form-control" name="vehiclenum"
                                    value="<?php echo $vehiclenum ?>" readonly placeholder="Enter Vehicle Number">
                            </div>

                            <div class="col-12">
                                <label class="form-label">Car Overview</label>
                                <textarea class="form-control" name="overview" readonly rows="2"
                                    placeholder="Enter keywords"><?php echo $overview ?></textarea>
                            </div>

                            <!-- Buttons -->
                            <div class="col-12 text-center">
                                <button type="button" id="editBtn" class="btn btn-lg btn-warning mb-0">Edit</button>
                                <button type="submit" name="submit" class="btn btn-lg btn-primary mb-0"
                                    disabled>Submit</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </main>

        <script src="../assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js"></script>

        <script>

            document.getElementById('editBtn').addEventListener('click', function () {
                const inputs = document.querySelectorAll('#cabForm input, #cabForm textarea');
                const selects = document.querySelectorAll('#cabForm select');

                inputs.forEach(input => input.removeAttribute('readonly'));
                selects.forEach(select => select.removeAttribute('disabled'));

                // Specifically handle the hidden image input
                document.getElementById('image').removeAttribute('disabled');

                document.querySelector('#cabForm button[type="submit"]').disabled = false;
            });

            let selectedFiles = [];

            function previewImages() {
                var imageInput = document.getElementById('image');
                var newFiles = imageInput.files;

                for (let i = 0; i < newFiles.length; i++) {
                    if (selectedFiles.length < 5) {
                        selectedFiles.push(newFiles[i]);
                    } else {
                        showToast("only 5 images enough");
                        break;
                    }
                }

                // Sync with the actual input using DataTransfer
                const dataTransfer = new DataTransfer();
                selectedFiles.forEach(file => dataTransfer.items.add(file));
                imageInput.files = dataTransfer.files;

                renderPreview();
            }

            function renderPreview() {
                var preview = document.getElementById('image-preview');
                preview.innerHTML = "";
                selectedFiles.forEach((file, index) => {
                    var reader = new FileReader();
                    reader.onload = function (e) {
                        var container = document.createElement("div");
                        container.classList.add("position-relative", "me-2", "mb-2");

                        var img = document.createElement("img");
                        img.src = e.target.result;
                        img.classList.add("img-thumbnail");
                        img.style.width = "100px";
                        img.style.height = "100px";
                        img.style.objectFit = "cover";

                        var removeBtn = document.createElement("button");
                        removeBtn.innerHTML = "&times;";
                        removeBtn.type = "button";
                        removeBtn.classList.add("btn", "btn-danger", "btn-sm", "position-absolute", "top-0", "end-0", "p-0", "lh-1");
                        removeBtn.style.width = "20px";
                        removeBtn.style.height = "20px";
                        removeBtn.onclick = function () {
                            selectedFiles.splice(index, 1);

                            const dataTransfer = new DataTransfer();
                            selectedFiles.forEach(file => dataTransfer.items.add(file));
                            document.getElementById('image').files = dataTransfer.files;

                            renderPreview();
                        };

                        container.appendChild(img);
                        container.appendChild(removeBtn);
                        preview.appendChild(container);
                    }
                    reader.readAsDataURL(file);
                });
            }


            document.getElementById('cabForm').addEventListener('submit', function (e) {
                var form = e.target;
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
                var rating = form["rating"].value.trim();
                var carprice = form["carprice"].value.trim();
                var driverEmail = form["driverEmail"].value.trim();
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
                var startWithLetterRegex = /^[A-Za-z][a-zA-Z0-9\s,\-.]*$/;
                var wtimeRegex = /^[A-Za-z0-9][a-zA-Z0-9\s,\-.]*$/;

                if (comname === "" || !textOnlyRegex.test(comname)) {
                    showToast("Brand Name must contain at least 3 letters without numbers or special characters.");
                    e.preventDefault();
                    return false;
                }
                if (carname === "" || !textOnlyRegex.test(carname)) {
                    showToast("Car Name must contain at least 3 letters without numbers or special characters.");
                    e.preventDefault();
                    return false;
                }
                if (carModel === "" || !carModelRegex.test(carModel)) {
                    showToast("Car Model must start with at least 3 letters.");
                    e.preventDefault();
                    return false;
                }
                if (!locationRegex.test(location)) {
                    showToast("Cab Location must contain at least 3 letters.");
                    e.preventDefault();
                    return false;
                }
                // if (!carType) {
                //     alert("Please select your Car Type.");
                //     e.preventDefault();
                //     return false;
                // }
                if (Supplier === "" || !textOnlyRegex.test(Supplier)) {
                    showToast("Please Enter a valid Supplier without numbers or special characters.");
                    e.preventDefault();
                    return false;
                }
                // if (supPolicy.length < 10 || !specialTextRegex.test(supPolicy)) {
                //     alert("Supplier Policy should contain minimum 10 characters. Commas, spaces, hyphens, and full stops are optional.");
                //     e.preventDefault();
                //     return false;
                // }
                if (supPolicy.length < 3 || !startWithLetterRegex.test(supPolicy)) {
                showToast("Supplier Policy must be at least 3 characters, start with a letter after that Commas, spaces, hyphens, and full stops are optional.");
    e.preventDefault();
    return false;
}
                // if (carAcc.length < 10 || !specialTextRegex.test(carAcc)) {
                //     alert("Car Accessories should contain minimum 10 characters. Commas, spaces, hyphens, and full stops are optional.");
                //     e.preventDefault();
                //     return false;
                // }
                // if (paymentMethod.length < 10 || !specialTextRegex.test(paymentMethod)) {
                //     alert("Payment Method should contain minimum 10 characters. Commas, spaces, hyphens, and full stops are optional.");
                //     e.preventDefault();
                //     return false;
                // }
                 if (carAcc.length < 3 || !startWithLetterRegex.test(carAcc)) {
                    showToast("Car Accessories must be at least 3 characters, start with a letter after that Commas, spaces, hyphens, and full stops are optional.");
                    e.preventDefault();
                    return false;
}
                // if (paymentMethod.length < 3 || !startWithLetterRegex.test(paymentMethod)) {
                //     showToast("Payment Method must be at least 3 characters, start with a letter after that Commas, spaces, hyphens, and full stops are optional.");
                //     e.preventDefault();
                //     return false;
                //     }
                // if (!seats) {
                //     alert("Please select Seats.");
                //     e.preventDefault();
                //     return false;
                // }
                if (gearType === "" || !textOnlyRegex.test(gearType)) {
                    showToast("Gear Type must contain at least 3 letters without numbers or special characters.");
                    e.preventDefault();
                    return false;
                }
                // if (!fuel) {
                //     alert("Please select Fuel Type.");
                //     e.preventDefault();
                //     return false;
                // }
                // if (carDes.length < 10 || !specialTextRegex.test(carDes)) {
                //     alert("Car Description should contain minimum 10 characters. Commas, spaces, hyphens, and full stops are optional.");
                //     e.preventDefault();
                //     return false;
                // }
                 if (carDes.length < 3 || !startWithLetterRegex.test(carDes)) {
    showToast("Car Description must be at least 3 characters, start with a letter after that Commas, spaces, hyphens, and full stops are optional.");
    e.preventDefault();
    return false;
}
                // if (wtime.length < 10 || !specialTextRegex.test(wtime)) {
                //     alert("Waiting Time should contain minimum 10 characters. Commas, spaces, hyphens, and full stops are optional.");
                //     e.preventDefault();
                //     return false;
                // }
//                  if (wtime.length < 3 || !startWithLetterRegex.test(wtime)) {
//     alert("Waiting Time must be at least 3 characters, start with a letter after that Commas, spaces, hyphens, and full stops are optional.");
//     e.preventDefault();
//     return false;
// }
    if (wtime.length < 3 || !wtimeRegex.test(wtime)) {
    showToast("Waiting Time must be at least 3 characters, start with a letter or number, after that Commas, spaces, hyphens, and full stops are optional.");
     e.preventDefault();
    return false;
}
                // if (cancellation.length < 10 || !specialTextRegex.test(cancellation)) {
                //     alert("Cancellation Policy should contain minimum 10 characters. Commas, spaces, hyphens, and full stops are optional.");
                //     e.preventDefault();
                //     return false;
                // }
                 if (cancellation.length < 3 || !startWithLetterRegex.test(cancellation)) {
    showToast("Cancellation must be at least 3 characters, start with a letter after that Commas, spaces, hyphens, and full stops are optional.");
    e.preventDefault();
    return false;
}
                if (tax === "" || !taxRegex.test(tax)) {
                    showToast("Please Enter a valid Tax with one to three-digit numbers only.");
                    e.preventDefault();
                    return false;
                }
                if (parseInt(tax) <= 0 || parseInt(tax) > 100) {
                    showToast("Tax must be between 1 and 100.");
                    e.preventDefault();
                    return false;
                }
                if (discount === "" || !discountRegex.test(discount)) {
                    showToast("Please Enter a valid Discount with numbers only.");
                    e.preventDefault();
                    return false;
                }
                if (parseInt(discount) <= 0 || parseInt(discount) > 100) {
                    showToast("Discount must be between 1 and 100.");
                    e.preventDefault();
                    return false;
                }

                // if (!availability) {
                //     alert("Please select availability.");
                //     e.preventDefault();
                //     return false;
                // }
                // if (!carSpace) {
                //     alert("Please select Car Space.");
                //     e.preventDefault();
                //     return false;
                // }
             if (carmanyear === "" || !numberOnlyRegex.test(carmanyear)) {
    showToast("Please Enter a valid Car Manufacture Year with numbers only.", 'danger');
    e.preventDefault();
    return false;
}

// Must be exactly 4 digits
if (carmanyear.length !== 4) {
    showToast("Car Manufacture Year must be exactly 4 digits.", 'danger');
    e.preventDefault();
    return false;
}

if (parseInt(carmanyear) <= 1900) {
    showToast("Car Manufacture Year must be greater than 1900.", 'danger');
    e.preventDefault();
    return false;
}
                if (version === "" || !versionRegex.test(version)) {
                    showToast("Version can contain letters, numbers, '.', ',', '+' only.");
                    e.preventDefault();
                    return false;
                }
             if (carMil === "" || !numberOnlyRegex.test(carMil)) {
    showToast("Please Enter a valid Car Mileage with numbers only.", 'danger');
    e.preventDefault();
    return false;
}

if (parseInt(carMil) <= 0) {
    showToast("Car Mileage must be greater than 0.", 'danger');
    e.preventDefault();
    return false;
}

// Exceeds limit check
if (parseInt(carMil) > 1000000) {
    showToast("Car Mileage cannot exceed 10,00,000 km.", 'danger');
    e.preventDefault();
    return false;
}
                // if (!rating) {
                //     alert("Please select Rating.");
                //     e.preventDefault();
                //     return false;
                // }
                if (carprice === "" || !numberOnlyRegex.test(carprice)) {
                    showToast("Please Enter a valid Cab Price with numbers only.");
                    e.preventDefault();
                    return false;
                }
                if (parseInt(carprice) <= 0) {
                    showToast("Cab Price must be greater than 0.");
                    e.preventDefault();
                    return false;
                }
                // if (!driverEmail) {
                //     alert("Please select Owner Mail.");
                //     e.preventDefault();
                //     return false;
                // }
                // if (!allowances) {
                //     alert("Please select Allowances.");
                //     e.preventDefault();
                //     return false;
                // }
                // if (!refund) {
                //     alert("Please select Refund.");
                //     e.preventDefault();
                //     return false;
                // }
                if (vehiclenum === "" || !vehicleRegex.test(vehiclenum)) {
                    showToast("Please Enter a valid Vehicle Number in the format AP20GH1010 (2 Letters, 2 Numbers, 2 Letters, 4 Numbers).");
                    e.preventDefault();
                    return false;
                }
                // if (overview.length < 10 || !specialTextRegex.test(overview)) {
                //     alert("Car Overview should contain minimum 10 characters. Commas, spaces, hyphens, and full stops are optional.");
                //     e.preventDefault();
                //     return false;
                // }
                 if (overview.length < 3 || !startWithLetterRegex.test(overview)) {
                   showToast("Overview must be at least 3 characters, start with a letter after that Commas, spaces, hyphens, and full stops are optional.");
                   e.preventDefault();
                   return false;
                    }

                return true;
            });
        </script>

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

            toastEl.classList.remove('text-bg-danger', 'text-bg-success');

            if (type === "success") {
                toastEl.classList.add('text-bg-success');
            } else {
                toastEl.classList.add('text-bg-danger');
            }

            toastBody.innerHTML = message;

            var toast = new bootstrap.Toast(toastEl);
            toast.show();
        }
    </script>

    <?php if (isset($_SESSION['toast'])): ?>
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                setTimeout(function() {
                    showToast("<?php echo $_SESSION['toast']; ?>", "<?php echo $_SESSION['toast_type']; ?>");
                }, 100);
            });
        </script>
    <?php unset($_SESSION['toast']);
    endif; ?>

        <script src="../assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
        <script src="../assets/vendor/overlay-scrollbar/js/overlayscrollbars.min.js"></script>
        <script src="../assets/vendor/choices/js/choices.min.js"></script>
        <script src="../assets/vendor/flatpickr/js/flatpickr.min.js"></script>

        <!-- ThemeFunctions -->
        <script src="../assets/js/functions.js"></script>

    </body>

    </html>

<?php mysqli_close($conn); ?>