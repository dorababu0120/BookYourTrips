<?php
session_start();
include('../db.php');

// if (!isset($_SESSION['admin_id'])) {
//     header("Location: admin-sign-in.php");
//     exit();
// }

// if (isset($_SESSION['admin_id'])) {
//     $admin_id = $_SESSION['admin_id'];

//     $sql = "SELECT * FROM adminlogin WHERE id = '$admin_id'";
//     $result = $conn->query($sql);

//     if ($result->num_rows > 0) {
//         $row = $result->fetch_assoc();
//         $uname = $row['username'];
//     }
// }

if (isset($_POST['AddRoom'])) {

    $company = $_POST['comName'];
    $carName = $_POST['carname'];
    $carModel = $_POST['carModel'];
    $location = mysqli_real_escape_string($conn, strtolower(trim($_POST['location'])));
    $carType = $_POST['carType'];
    $supplier = $_POST['Supplier'];
    $supplierPolicy = $_POST['supPolicy'];
    $carAccessories = $_POST['carAcc'];
    $paymentMethod = $_POST['paymentMethod'];
    $seats = $_POST['seats'];
    $gearType = $_POST['gearType'];
    $carSpaceSmall = $_POST['carSpace'];
    $fuel = $_POST['fuel'];
    $carDescrption = $_POST['carDes'];
    $waitingTime = $_POST['wtime'];
    $cancelation = $_POST['cancellation'];
    $tax = $_POST['tax'];
    $discount = $_POST['discount'];
    $availability = $_POST['availability'];
    $carSpaceLarge = isset($_POST['carSpaceLar']) ? $_POST['carSpaceLar'] : '';
    $overview = $_POST['overview'];
    $highlights_1 = isset($_POST['highOne']) ? $_POST['highOne'] : '';
    $highlights_2 = isset($_POST['highTwo']) ? $_POST['highTwo'] : '';
    $highlights_3 = isset($_POST['highThr']) ? $_POST['highThr'] : '';
    $highlights_4 = isset($_POST['highFour']) ? $_POST['highFour'] : '';
    $highlights_5 = isset($_POST['highFive']) ? $_POST['highFive'] : '';
    $carmanufactureyear = $_POST['carmanyear'];
    $version = $_POST['version'];
    $mileage = $_POST['carMil'];
    $rating = $_POST['rating'];
    $hourlykm = isset($_POST['hourlykilo']) ? $_POST['hourlykilo'] : '';
    $hourlymin = isset($_POST['hourlyMin']) ? $_POST['hourlyMin'] : '';
    $hours = isset($_POST['hourly']) ? $_POST['hourly'] : '';
    $cabPrice = $_POST['carprice'];
    $membership = isset($_POST['membership']) ? $_POST['membership'] : '';
    $rides = isset($_POST['rides']) ? $_POST['rides'] : '';
    $distance = isset($_POST['distance']) ? $_POST['distance'] : '';
    $pickup = isset($_POST['Pickup']) ? mysqli_real_escape_string($conn, $_POST['Pickup']) : '';
    $destination = isset($_POST['destination']) ? mysqli_real_escape_string($conn, $_POST['destination']) : '';
    $review = isset($_POST['review']) ? $_POST['review'] : '';
    $driverEmail = $_POST['driverEmail'];
    $hourlyrs = isset($_POST['hourlyrs']) ? $_POST['hourlyrs'] : '';
    $hourlykms = isset($_POST['hourlykms']) ? $_POST['hourlykms'] : '';
    $allowance = $_POST['allowances'];
    $refund = $_POST['refund'];
    $Vnumber = $_POST['vehiclenum'];

    // Server-side validation
    $errors = [];
    if (empty($company)) $errors[] = "Brand Name is required";
    if (empty($carName)) $errors[] = "Car Name is required";
    if (empty($location)) $errors[] = "Location is required";
    if (!isset($tax) || !is_numeric($tax) || $tax <= 0 || $tax > 100) $errors[] = "Tax must be a number between 1 and 100";
    if (!isset($discount) || !is_numeric($discount) || $discount <= 0 || $discount > 100) $errors[] = "Discount must be a number between 1 and 100";

    if (!empty($errors)) {
        $_SESSION['toast'] = implode("\\n", $errors);
        $_SESSION['toast_type'] = "danger";
        header("Location: cab-insert.php");
        exit();
    }

    $upload_directory = "../assets/images/cab/";
    $image_filenames = [];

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

    $all_images = implode(',', $image_filenames);

    if (!empty($all_images)) {

        $sql = "INSERT INTO cabs (company, carname, carModel, location, carType, supplier, supplierPolicy, carAccessories, paymentMethod, seats, gearType, carSpaceSmall, fuel, carDescrption, waitingTime, cancelation, tax, discount, image, availability, carSpaceLarge, overview, highlights_1, highlights_2, highlights_3, highlights_4, highlights_5, img_1, img_2, img_3, carmanufactureyear, version, mileage, rating, hourlykm, hourlymin, hours, cabPrice, membership, rides, distance, pickup, destination, review, driver_id, ownermail, hourlyrs, hourlykms, allowances, refundtype, VehicleNumber)
VALUES ('$company', '$carName', '$carModel', '$location', '$carType', '$supplier', '$supplierPolicy', '$carAccessories', '$paymentMethod', '$seats', '$gearType', '$carSpaceSmall', '$fuel', '$carDescrption', '$waitingTime', '$cancelation', '$tax', '$discount', '$all_images', '$availability', '$carSpaceLarge', '$overview', '$highlights_1', '$highlights_2', '$highlights_3', '$highlights_4', '$highlights_5', '', '', '', '$carmanufactureyear', '$version', '$mileage', '$rating', '$hourlykm', '$hourlymin', '$hours', '$cabPrice', '$membership', '$rides', '$distance', '$pickup', '$destination', '$review', (SELECT id FROM driver WHERE email = '$driverEmail'), '$driverEmail', '$hourlyrs', '$hourlykms', '$allowance', '$refund', '$Vnumber')";


        $result = mysqli_query($conn, $sql);

        if ($result) {
            $_SESSION['toast'] = "Cab added successfully.";
            $_SESSION['toast_type'] = "success";
            header("Location: cab-insert.php");
            exit();
        }
        else {
            $_SESSION['toast'] = "Error adding Cab: " . mysqli_error($conn);
            $_SESSION['toast_type'] = "danger";
            header("Location: cab-insert.php");
            exit();
        }
    }
    else {
        $_SESSION['toast'] = "Error uploading files or no files selected.";
        $_SESSION['toast_type'] = "danger";
        header("Location: cab-insert.php");
        exit();
    }
}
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

  
    <!-- **************** MAIN CONTENT START **************** -->
    <main>

        <!-- Sidebar START -->
        <?php include "admin-sidebar.php"; ?>
        <!-- Sidebar END -->

        <!-- Page content START -->
        <div class="page-content">

            <!-- Top bar START -->
            <div>
            <?php include "admin-navbar.php"; ?>
    </div>
    
            <!-- Top bar END -->

        <!-- =======================
Page Banner START -->
        <section class="pb-0">
            <div class="container">
                <div class="row">
                    <div class="col-12 text-center">
                        <h1 class="fs-2 mb-2">Add New Listing</h1>
                        <!-- <p class="mb-0">Praise effects wish change way and any wanted. Lively use looked latter regard had.</p> -->
                    </div>
                </div>
            </div>
        </section>
        <!-- =======================
Page Banner END -->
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

            toastBody.innerHTML = message;

            var toast = new bootstrap.Toast(toastEl);
            toast.show();
        }

        function newcardetails() {
            var form = document.forms["addnewcarform"];
            
            // Capture values
            var comname = form["comName"].value.trim();
            var carname = form["carname"].value.trim();
            var carModel = form["carModel"].value.trim();
            var location = form["location"].value.trim();
            var carType = form["carType"].value;
            var Supplier = form["Supplier"].value.trim();
            var supPolicy = form["supPolicy"].value.trim();
            var carAcc = form["carAcc"].value.trim();
            // var paymentMethod = form["paymentMethod"].value.trim();
            var seats = form["seats"].value;
            var gearType = form["gearType"].value.trim();
            var fuel = form["fuel"].value;
            var carDes = form["carDes"].value.trim();
            var wtime = form["wtime"].value.trim();
            var cancellation = form["cancellation"].value.trim();
            var tax = form["tax"].value.trim();
            var discount = form["discount"].value.trim();
            var availability = form["availability"].value;
            var carSpaceLar = form["carSpaceLar"].value;
            var carmanyear = form["carmanyear"].value.trim();
            var version = form["version"].value.trim();
            var carMil = form["carMil"].value.trim();
            var rating = form["rating"].value;
            var carprice = form["carprice"].value.trim();
            var driverEmail = form["driverEmail"].value.trim();
            var allowances = form["allowances"].value;
            var refund = form["refund"].value;
            var vehiclenum = form["vehiclenum"].value.trim();
            var overview = form["overview"].value.trim();

            var textOnlyRegex = /^[a-zA-Z\s]+$/;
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

            if (comname === "") {
                showToast("Brand Name is required.");
                return false;
            }
            if (comname.length < 3) {
                showToast("Brand Name must be at least 3 characters long.");
                return false;
            }
            if (!textOnlyRegex.test(comname)) {
                showToast("Please Enter a valid Brand Car Name without numbers or special characters.");
                return false;
            }

            if (carname === "") {
                showToast("Car Name is required.");
                return false;
            }
            if (carname.length < 3) {
                showToast("Car Name must be at least 3 characters long.");
                return false;
            }
            if (!textOnlyRegex.test(carname)) {
                showToast("Please Enter a valid Car Name without numbers or special characters.");
                return false;
            }

            if (carModel === "") {
                showToast("Car Model is required.");
                return false;
            }
            if (carModel.length < 3) {
                showToast("Car Model must be at least 3 characters long.");
                return false;
            }
            if (!carModelRegex.test(carModel)) {
                showToast("Please Enter a valid Car Model (minimum 3 characters and numbers only).");
                return false;
            }

            if (location === "") {
                showToast("Cab City is required.");
                return false;
            }
            if (location.length < 3) {
                showToast("Cab City must be at least 3 characters long.");
                return false;
            }
            if (!locationRegex.test(location)) {
                showToast("Please enter a valid cab city (minimum 3 characters, letters only).");
                return false;
            }

            if (!carType) {
                showToast("Please select your Car Type.");
                return false;
            }

            if (Supplier === "") {
                showToast("Supplier name is required.");
                return false;
            }
            if (Supplier.length < 3) {
                showToast("Supplier Name must be at least 3 characters long.");
                return false;
            }
            if (!textOnlyRegex.test(Supplier)) {
                showToast("Please Enter a valid Supplier without numbers or special characters.");
                return false;
            }

            // if (supPolicy.length < 3 || !specialTextRegex.test(supPolicy)) {
            //     alert("Supplier Policy should contain minimum 3 characters. Commas, spaces, hyphens, and full stops are optional.");
            //     return false;
            // }
            if (supPolicy.length < 3 || !startWithLetterRegex.test(supPolicy)) {
                showToast("Supplier Policy must be at least 3 characters, start with a letter after that Commas, spaces, hyphens, and full stops are optional.");
                return false;
            }

            // if (carAcc.length < 3 || !specialTextRegex.test(carAcc)) {
            //     alert("Car Accessories should contain minimum 3 characters. Commas, spaces, hyphens, and full stops are optional.");
            //     return false;
            // }
            if (carAcc.length < 3 || !startWithLetterRegex.test(carAcc)) {
                showToast("Car Accessories must be at least 3 characters, start with a letter after that Commas, spaces, hyphens, and full stops are optional.");
                return false;
            }

            // if (paymentMethod.length < 3 || !specialTextRegex.test(paymentMethod)) {
            //     alert("Payment Method should contain minimum 3 characters. Commas, spaces, hyphens, and full stops are optional.");
            //     return false;
            // }
            // if (paymentMethod.length < 3 || !startWithLetterRegex.test(paymentMethod)) {
            //     showToast("Payment Method must be at least 3 characters, start with a letter after that Commas, spaces, hyphens, and full stops are optional.");
            //     return false;
            // }

            if (!seats) {
                showToast("Please select Seats.");
                return false;
            }

            if (gearType === "") {
                showToast("Gear Type is required.");
                return false;
            }
            if (gearType.length < 3) {
                showToast("Gear Type must be at least 3 characters long.");
                return false;
            }
            if (!textOnlyRegex.test(gearType)) {
                showToast("Please Enter a valid Gear Type without numbers or special characters.");
                return false;
            }

            if (!fuel) {
                showToast("Please select Fuel Type.");
                return false;
            }

            // if (carDes.length < 3 || !specialTextRegex.test(carDes)) {
            //     alert("Car Description should contain minimum 3 characters. Commas, spaces, hyphens, and full stops are optional.");
            //     return false;
            // }
            if (carDes.length < 3 || !startWithLetterRegex.test(carDes)) {
                showToast("Car Description must be at least 3 characters, start with a letter after that Commas, spaces, hyphens, and full stops are optional.");
                return false;
            }

            // if (wtime.length < 3 || !specialTextRegex.test(wtime)) {
            //     alert("Waiting Time should contain minimum 3 characters. Commas, spaces, hyphens, and full stops are optional.");
            //     return false;
            // }
            if (wtime.length < 3 || !wtimeRegex.test(wtime)) {
                showToast("Waiting Time must be at least 3 characters, start with a letter or number, after that Commas, spaces, hyphens, and full stops are optional.");
                return false;
            }
            // if (cancellation.length < 3 || !specialTextRegex.test(cancellation)) {
            //     alert("Cancellation Policy should contain minimum 3 characters. Commas, spaces, hyphens, and full stops are optional.");
            //     return false;
            // }
            if (cancellation.length < 3 || !startWithLetterRegex.test(cancellation)) {
                showToast("Cancellation must be at least 3 characters, start with a letter after that Commas, spaces, hyphens, and full stops are optional.");
                return false;
            }

            if (tax === "" || !taxRegex.test(tax)) {
                showToast("Please Enter a valid Tax with one to three-digit numbers only.");
                return false;
            }
            if (parseInt(tax) <= 0 || parseInt(tax) > 100) {
                showToast("Tax must be between 1 and 100.");
                return false;
            }

            if (discount === "" || !discountRegex.test(discount)) {
                showToast("Please Enter a valid Discount with numbers only.");
                return false;
            }
            if (parseInt(discount) <= 0 || parseInt(discount) > 100) {
                showToast("Discount must be between 1 and 100.");
                return false;
            }

            // Image validation
            var imageInput = document.getElementById('image');
            if (imageInput.files.length === 0) {
                showToast("minimum 1 image is required");
                return false;
            }
            if (imageInput.files.length > 5) {
                showToast("only 5 images enough for uploading");
                return false;
            }

            if (!availability) {
                showToast("Please select availability.");
                return false;
            }

            if (!carSpaceLar) {
                showToast("Please select Car Space Large.");
                return false;
            }

             if (carmanyear === "" || !numberOnlyRegex.test(carmanyear)) {
        showToast("Please Enter a valid Manufacture Year with numbers only", 'danger');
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
                showToast("Please select Car Safety Rating.");
                return false;
            }

            if (carprice === "") {
                showToast("Cab Price is required.");
                return false;
            }
            if (!numberOnlyRegex.test(carprice)) {
                showToast("Please Enter a valid Cab Price with numbers only.");
                return false;
            }
            if (parseInt(carprice) <= 0) {
                showToast("Cab Price must be greater than 0.");
                return false;
            }

            if (!driverEmail) {
                showToast("Please select Owner Mail.");
                return false;
            }

            if (!allowances) {
                showToast("Please select Allowances.");
                return false;
            }

            if (!refund) {
                showToast("Please select Refund type.");
                return false;
            }

            if (vehiclenum === "") {
                showToast("Vehicle Number is required.");
                return false;
            }
            if (!vehicleRegex.test(vehiclenum)) {
                showToast("Please Enter a valid Vehicle Number in the format AP20GH1010 (2 Letters, 2 Numbers, 2 Letters, 4 Numbers).");
                return false;
            }

            // if (overview.length < 3 || !specialTextRegex.test(overview)) {
            //     alert("Car Overview should contain minimum 3 characters. Commas, spaces, hyphens, and full stops are optional.");
            //     return false;
            // }
            if (overview.length < 3 || !startWithLetterRegex.test(overview)) {
                showToast("Overview must be at least 3 characters, start with a letter after that Commas, spaces, hyphens, and full stops are optional.");
                return false;
            }

            return true;
        }

        let selectedFiles = [];

        function previewImages() {
            var imageInput = document.getElementById('image');
            var preview = document.getElementById('image-preview');
            var newFiles = imageInput.files;

            for (let i = 0; i < newFiles.length; i++) {
                if (selectedFiles.length < 5) {
                    selectedFiles.push(newFiles[i]);
                } else {
                    showToast("only 5 images enoug");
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
                reader.onload = function(e) {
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
                    removeBtn.classList.add("btn", "btn-danger", "btn-sm", "position-absolute", "top-0", "end-0", "p-0", "lh-1");
                    removeBtn.style.width = "20px";
                    removeBtn.style.height = "20px";
                    removeBtn.onclick = function() {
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

        // Prevent Enter key from submitting the form in input fields
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.querySelector('form[name="addnewcarform"]');
            if (form) {
                form.addEventListener('keydown', function(e) {
                    if (e.key === 'Enter' && e.target.tagName === 'INPUT') {
                        e.preventDefault();
                        return false;
                    }
                });
            }
        });
    </script>

    <?php if (isset($_SESSION['toast'])): ?>
    <script>
    document.addEventListener("DOMContentLoaded", function () {
        setTimeout(function () {
            showToast("<?php echo $_SESSION['toast']; ?>", "<?php echo $_SESSION['toast_type']; ?>");
        }, 100);
    });
    </script>
    <?php unset($_SESSION['toast']);
endif; ?>

        <!-- =======================
Steps START -->
        <!-- Room options START -->
        <div class="card shadow">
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
                            <input type="text" class="form-control" name="location" placeholder="Enter City Name">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Car Type</label>
                            <select class="form-select js-choice border-0 z-index-9 bg-transparent" name="carType">
                                <option value="">Select Car Type</option>
                                <option value="AC">AC</option>
                                <option value="Non Ac">Non Ac</option>
                                <!-- <option value="HATCHBACK">HATCHBACk</option> -->
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Supplier</label>
                            <input type="text" class="form-control" placeholder="Enter Supplier name" name="Supplier">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Supplier Policy </label>
                            <input type="text" class="form-control" placeholder="Enter Supper Policy" name="supPolicy">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Car Accesssories</label>
                            <input type="text" class="form-control" placeholder="Enter name" name="carAcc">
                        </div>
                        <!-- <div class="col-md-6">
                            <label class="form-label">Payment Method</label>
                            <input type="text" class="form-control" placeholder="Enter Method" name="paymentMethod">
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
                            <input type="text" class="form-control" placeholder="Enter name" name="gearType">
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
                            <input type="text" class="form-control" placeholder="Enter name" name="carDes">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Waiting Time</label>
                            <input type="text" class="form-control" placeholder="Enter Waiting Time" name="wtime">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Cancellation</label>
                            <input type="text" class="form-control" placeholder="Enter name" name="cancellation">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Tax</label>
                            <input type="text" class="form-control" placeholder="Enter number" name="tax">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Discount</label>
                            <input type="text" class="form-control" placeholder="Enter number" name="discount">
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">Images (Max 5 images)</label>
                            <div class="position-relative">
                                <label for="image" class="w-100 text-center border border-dashed rounded p-3" style="cursor: pointer; border-style: dashed; border-color: #dee2e6;">
                                    <h5 class="mb-0"><i class="bi bi-plus-circle text-primary fs-2"></i></h5>
                                    <p class="mb-0 mt-2 text-muted">Click to add up to 5 images</p>
                                </label>
                                <input class="form-control d-none" type="file" id="image" name="image[]" multiple accept="image/gif, image/jpeg, image/png" onchange="previewImages()">
                                <div id="image-preview" class="mt-3 d-flex flex-wrap"></div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Availability</label>
                            <select class="form-select js-choice border-0 z-index-9 bg-transparent" name="availability">
                                <option value="">Select Availability</option>
                                <option value="Available">Available</option>
                                <option value="Not Available">Not Available</option>
                            </select></div>

                        <!-- <div class="col-md-6">
                            <label class="form-label">Car Space</label>
                            <select class="form-select js-choice border-0 z-index-9 bg-transparent" name="carSpace">
                                <option value="">Select Car Space</option>
                                <option value="1 Large Bag">1 Small Bag</option>
                                <option value="2 Large Bag">2 Large Bag</option>
                                <option value="3 Large Bag">3 Large Bag</option>
                                <option value="4 Large Bag">4 Large Bag</option>
                                <option value="5 Large Bag">5 Large Bag</option>
                            </select>
                        </div> -->
                        <div class="col-md-6">
                            <label class="form-label">Car Space Large</label>
                            <select class="form-select js-choice border-0 z-index-9 bg-transparent" name="carSpaceLar">
                                <option value="">Select Car Space Large</option>
                                <option value="1 Large Bag">1 Large Bag</option>
                                <option value="2 Large Bag">2 Large Bag</option>
                                <option value="3 Large Bag">3 Large Bag</option>
                                <option value="4 Large Bag">4 Large Bag</option>
                                <option value="5 Large Bag">5 Large Bag</option>
                            </select>
                        </div>

                        <!-- Redundant image fields removed as per request -->
                        <!-- <div class="col-md-6">
                            <label class="form-label">Image One</label>
                            <input class="form-control" type="file" id="imageOne" name="imageOne" accept="image/gif, image/jpeg, image/png">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Image Two</label>
                            <input class="form-control" type="file" id="imagetwo" name="imagetwo" accept="image/gif, image/jpeg, image/png">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Image Three</label>
                            <input class="form-control" type="file" id="imageThr" name="imageThr" accept="image/gif, image/jpeg, image/png">
                        </div> -->

                        <div class="col-md-6">
                            <label class="form-label">Car Manfacture Year</label>
                            <input type="text" class="form-control" placeholder="Enter name" name="carmanyear">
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
                        <!-- <div class="col-md-6">
                            <label class="form-label">Hourly Kilometer</label>
                            <input type="text" class="form-control" placeholder="Enter Hourly kilometer" name="hourlykilo">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Hourly Min</label>
                            <input type="text" class="form-control" placeholder="Enter Hourly min" name="hourlyMin">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Hourly</label>
                            <select class="form-select js-choice border-0 z-index-9 bg-transparent" name="hourly">
                                <option value="">Select Hourly</option>
                                <option value="1 hr">1 hr</option>
                                <option value="2 hr">2 hr</option>
                                <option value="3 hr">3 hr</option>
                                <option value="4 hr">4 hr</option>
                                <option value="5 hr">5 hr</option>

                            </select>
                        </div> -->
                        <div class="col-md-6">
                            <label class="form-label">Cab Price</label>
                            <input type="text" class="form-control" placeholder="Enter Price" name="carprice">
                        </div>
                        <!-- <div class="col-md-6">
                            <label class="form-label">Membership</label>
                            <select class="form-select js-choice border-0 z-index-9 bg-transparent" name="membership">
                                <option value="">Select Membership</option>
                                <option value="Platinum">Platinum</option>
                                <option value="Gold">Gold</option>
                                <option value="Silver">Silver</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Rides</label>
                            <input type="text" class="form-control" placeholder="Enter rides" name="rides">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Distance</label>
                            <input type="text" class="form-control" placeholder="Enter name" name="distance">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Pickup</label>
                            <input type="text" class="form-control" placeholder="Enter name" name="Pickup">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Destination</label>
                            <input type="text" class="form-control" placeholder="Enter name" name="destination">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Review</label>
                            <input type="text" class="form-control" placeholder="Enter Review 1 to 5" name="review">
                        </div> -->


                        <?php
include "../db.php";
$sql = "SELECT * FROM driver";
$result = mysqli_query($conn, $sql);
?>

                        <div class="col-md-6">
                            <label class="form-label">Owner Mail</label>
                            <select class="form-select js-choice border-0 z-index-9 bg-transparent" name="driverEmail">
                                <option value="">Select Email</option>
                                <?php
while ($row = mysqli_fetch_assoc($result)) {
    $demail = $row['Email'];
    echo '<option value="' . $demail . '">' . $demail . '</option>';
}
?>
                            </select>
                        </div>

                        <!-- <div class="col-md-6">
                            <label class="form-label">Hourly Rs</label>

                            <select class="form-select js-choice border-0 z-index-9 bg-transparent" name="hourlyrs">
                                <option value="">Select Hourly Rupees</option>
                                <option value="5.1">5.1</option>
                                <option value="6.1">6.1</option>
                                <option value="10.2">10.2</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Hourly Kms</label>

                            <select class="form-select js-choice border-0 z-index-9 bg-transparent" name="hourlykms">
                                <option value="">Select Hourly Kms</option>
                                <option value="5">5</option>
                                <option value="6">6</option>
                                <option value="7">7</option>
                                <option value="8">8</option>
                            </select>
                        </div> -->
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
                            <input type="text" class="form-control" placeholder="Enter Vehicle Number" name="vehiclenum">
                        </div>

                        <div class="col-12">
                            <label class="form-label">Car Overview</label>
                            <textarea class="form-control" rows="2" placeholder="Enter keywords" name="overview"></textarea>
                        </div>
                        <!-- <div class="col-12">
                            <label class="form-label">Write hignlights One</label>
                            <textarea class="form-control" rows="2" placeholder="Enter keywords" name="highOne"></textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Write hignlights Two</label>
                            <textarea class="form-control" rows="2" placeholder="Enter keywords" name="highTwo"></textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Write hignlights Three</label>
                            <textarea class="form-control" rows="2" placeholder="Enter keywords" name="highThr"></textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Write hignlights Four</label>
                            <textarea class="form-control" rows="2" placeholder="Enter keywords" name="highFour"></textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Write hignlights Five</label>
                            <textarea class="form-control" rows="2" placeholder="Enter keywords" name="highFive"></textarea>
                        </div> -->
                        <?php
mysqli_close($conn);
?>


                        <!-- Button -->
                        <div class="col-12">
                            <!-- <a href="#" class="btn btn-sm btn-primary-soft mb-0"><i class="bi bi-plus-circle me-2"></i>Add New Room</a> -->
                            <button type="submit" name="AddRoom" class="btn btn-sm btn-primary-soft mb-0">Add New Cab</button>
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
    <link rel="stylesheet" href="../assets/vendor/overlay-scrollbar/css/overlayscrollbars.min.css">
<script src="../assets/vendor/overlay-scrollbar/js/overlayscrollbars.min.js"></script>

    <!-- ThemeFunctions -->
    <script src="../assets/js/functions.js"></script>

</body>


</html>