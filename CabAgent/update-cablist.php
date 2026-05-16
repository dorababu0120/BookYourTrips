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
        $cabPrice = $row['cabPrice'];
        $image = $row['image'];
        $imgone = $row['img_1'];
        $imgtwo = $row['img_2'];
        $imgthree = $row['img_3'];
        $allowances = $row['allowances'];
        $refundtype = $row['RefundType'];
        $vehiclenum = $row['VehicleNumber'];
        $rating = $row['rating'];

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
    // Retrieve posted data

    $company = mysqli_real_escape_string($conn, $_POST['company']);
    $carName = mysqli_real_escape_string($conn, $_POST['carName']);
    $carModel = mysqli_real_escape_string($conn, $_POST['carModel']);
    $location = mysqli_real_escape_string($conn, strtolower(trim($_POST['location'])));
    $carType = mysqli_real_escape_string($conn, $_POST['carType']);
    $supplier = mysqli_real_escape_string($conn, $_POST['Supplier']);
    $supplierPolicy = mysqli_real_escape_string($conn, $_POST['supPolicy']);
    $carAccessories = mysqli_real_escape_string($conn, $_POST['carAcc']);
    // $paymentMethod = mysqli_real_escape_string($conn, $_POST['paymentMethod']);
    $seats = mysqli_real_escape_string($conn, $_POST['seats']);
    $gearType = mysqli_real_escape_string($conn, $_POST['gearType']);
    $carSpaceSmall = '1 Large Bag';
    $fuel = mysqli_real_escape_string($conn, $_POST['fuel']);
    $carDescription = mysqli_real_escape_string($conn, $_POST['carDes']);
    $waitingTime = mysqli_real_escape_string($conn, $_POST['wtime']);
    $cancellation = mysqli_real_escape_string($conn, $_POST['cancellation']);
    $tax = mysqli_real_escape_string($conn, $_POST['tax']);
    $discount = mysqli_real_escape_string($conn, $_POST['discount']);
    $availability = mysqli_real_escape_string($conn, $_POST['availability']);
    $carSpaceLarge = mysqli_real_escape_string($conn, $_POST['carSpace']);
    $overview = mysqli_real_escape_string($conn, $_POST['overview']);
    $carManufactureYear = mysqli_real_escape_string($conn, $_POST['carmanyear']);
    $version = mysqli_real_escape_string($conn, $_POST['version']);
    $mileage = mysqli_real_escape_string($conn, $_POST['carMil']);
    $rating = mysqli_real_escape_string($conn, $_POST['rating']);
    $cabPrice = mysqli_real_escape_string($conn, $_POST['carprice']);
    $allowances = mysqli_real_escape_string($conn, $_POST['allowances']);
    $refundtype = mysqli_real_escape_string($conn, $_POST['refundtype']);
    $vehiclenum = mysqli_real_escape_string($conn, $_POST['vehiclenum']);

    // --- Server-side validation ---
    $errors = [];
    if (empty($company) || !preg_match("/^[a-zA-Z\s]{3,}$/", $company)) $errors[] = "Company Name must contain at least 3 letters";
    if (empty($carName) || !preg_match("/^[a-zA-Z\s]{3,}$/", $carName)) $errors[] = "Car Name must contain at least 3 letters";
    if (empty($carModel) || !preg_match("/^[a-zA-Z\s]{3,}[a-zA-Z0-9\s]*$/", $carModel)) $errors[] = "Car Model must start with at least 3 letters";
    if (empty($location) || !preg_match("/^[a-zA-Z\s]{3,}$/", $location)) $errors[] = "Location must contain at least 3 letters";
    if (empty($gearType) || !preg_match("/^[a-zA-Z\s]{3,}$/", $gearType)) $errors[] = "Gear Type must contain at least 3 letters";
    if (!empty($tax) && (intval($tax) < 0 || intval($tax) > 100)) $errors[] = "Tax percentage must be between 0 and 100";
    if (!empty($discount) && (intval($discount) < 0 || intval($discount) > 100)) $errors[] = "Discount percentage must be between 0 and 100";

    if (!empty($errors)) {
        echo "<script>alert('" . implode("\\n", $errors) . "'); window.history.back();</script>";
        exit();
    }

    // IMAGE UPLOAD 
    $target_dir = "../assets/images/cab/";
    $image_filenames = [];

    if (isset($_FILES['image']) && is_array($_FILES['image']['name']) && !empty($_FILES['image']['name'][0])) {
        $file_count = count($_FILES['image']['name']);
        for ($i = 0; $i < min($file_count, 5); $i++) {
            $fileName = basename($_FILES['image']['name'][$i]);
            if (!empty($fileName)) {
                $targetPath = $target_dir . $fileName;
                if (move_uploaded_file($_FILES['image']['tmp_name'][$i], $targetPath)) {
                    $image_filenames[] = $fileName;
                }
            }
        }
        $all_images = implode(',', $image_filenames);
    } else {
        $old_img_sql = "SELECT image FROM cabs WHERE cabid='$cabId'";
        $old_img_res = mysqli_query($conn, $old_img_sql);
        if ($old_img_res && mysqli_num_rows($old_img_res) > 0) {
            $row_img = mysqli_fetch_assoc($old_img_res);
            $all_images = $row_img['image'];
        } else {
            $all_images = "";
        }
    }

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
    -- paymentMethod='$paymentMethod', 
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
    carManufactureYear='$carManufactureYear', 
    version='$version', 
    mileage='$mileage',
    rating= '$rating', 
    cabPrice='$cabPrice', 
    image='$all_images', 
    img_1='', 
    img_2='', 
    img_3='', 
    allowances='$allowances',
    refundtype='$refundtype',
    VehicleNumber='$vehiclenum'
    WHERE cabid='$cabId'";

    if (mysqli_query($conn, $sql)) {
        // echo "<script>alert('Record Updated successfully'); window.location='agent_cablist';</script>";
          $_SESSION['toast'] = "Record updated successfully";
$_SESSION['toast_type'] = "success";

header("Location: agent_cablist");
exit();
        } else {
        // echo "Error updating record: " . mysqli_error($conn);
        $_SESSION['toast'] = "Error updating record";
$_SESSION['toast_type'] = "danger";
header("Location: agent_cablist");
exit();
    }
}
mysqli_close($conn);
?>





<!DOCTYPE html>
<html lang="en">

<head>
    <title>Agent Update Cab-List - BookYourTrips</title>

    <!-- Meta Tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="author" content="">
    <meta name="description" content="Effortlessly update your cab list as an agent. Manage your fleet, add new vehicles, and ensure accurate availability information for a seamless booking experience.">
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
    <script>
 function updatecab() {
    var form = document.forms["updatecar"];
    var company = form["company"].value.trim();
    var carName = form["carName"].value.trim();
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
    var image = document.getElementById("image").files.length;
    var availability = form["availability"].value.trim();
    // var carSpaceLar = form["carSpaceLar"].value.trim();
    var carSpaceLar = form["carSpace"].value.trim();
    var carmanyear = form["carmanyear"].value.trim();
    var version = form["version"].value.trim();
    var carMil = form["carMil"].value.trim();
    var rating = form["rating"].value.trim();
    var carprice = form["carprice"].value.trim();
    var allowances = form["allowances"].value.trim();
    var refundtype = form["refundtype"].value.trim();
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

    if (company === "" || !textOnlyRegex.test(company)) {
        showToast("Company Name must contain at least 3 letters without numbers or special characters", 'danger');
        return false;
    }
    if (carName === "" || !textOnlyRegex.test(carName)) {
        showToast("Car Name must contain at least 3 letters without numbers or special characters", 'danger');
        return false;
    }
    if (carModel === "" || !carModelRegex.test(carModel)) {
        showToast("Car Model must start with at least 3 letters", 'danger');
        return false;
    }
    if (!locationRegex.test(location)) {
        showToast("Cab City must contain at least 3 letters", 'danger');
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
    //     showToast("Supplier Policy should contain minimum 10 characters. Commas, spaces, hyphens, and full stops are optional.");
    //     return false;
    // }
    if (supPolicy.length < 3 || !startWithLetterRegex.test(supPolicy)) {
    showToast("Supplier Policy must be at least 3 characters, start with a letter after that Commas, spaces, hyphens, and full stops are optional", 'danger');
   
    return false;
}
    // if (carAcc.length < 10 || !specialTextRegex.test(carAcc)) {
    //     showToast("Car Accessories should contain minimum 10 characters. Commas, spaces, hyphens, and full stops are optional.");
    //     return false;
    // }
    // if (paymentMethod.length < 10 || !specialTextRegex.test(paymentMethod)) {
    //     showToast("Payment Method should contain minimum 10 characters. Commas, spaces, hyphens, and full stops are optional.");
    //     return false;
    // }
     if (carAcc.length < 3 || !startWithLetterRegex.test(carAcc)) {
                    showToast("Car Accessories must be at least 3 characters, start with a letter after that Commas, spaces, hyphens, and full stops are optional", 'danger');
                    
                    return false;
}
                // if (paymentMethod.length < 3 || !startWithLetterRegex.test(paymentMethod)) {
                //     showToast("Payment Method must be at least 3 characters, start with a letter after that Commas, spaces, hyphens, and full stops are optional", 'danger');
                    
                //     return false;
                //     }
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
    //     showToast("Car Description should contain minimum 10 characters. Commas, spaces, hyphens, and full stops are optional.");
    //     return false;
    // }
     if (carDes.length < 3 || !startWithLetterRegex.test(carDes)) {
    showToast("Car Description must be at least 3 characters, start with a letter after that Commas, spaces, hyphens, and full stops are optional", 'danger');
    
    return false;
}
    // if (wtime.length < 10 || !specialTextRegex.test(wtime)) {
    //     showToast("Waiting Time should contain minimum 10 characters. Commas, spaces, hyphens, and full stops are optional.");
    //     return false;
    // }
//      if (wtime.length < 3 || !startWithLetterRegex.test(wtime)) {
//     showToast("Waiting Time must be at least 3 characters, start with a letter after that Commas, spaces, hyphens, and full stops are optional.");
    
//     return false;
// }
 if (wtime.length < 3 || !wtimeRegex.test(wtime)) {
    showToast("Waiting Time must be at least 3 characters, start with a letter or number, after that Commas, spaces, hyphens, and full stops are optional", 'danger');
    return false;
}
    // if (cancellation.length < 10 || !specialTextRegex.test(cancellation)) {
    //     showToast("Cancellation Policy should contain minimum 10 characters. Commas, spaces, hyphens, and full stops are optional.");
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
    if (image > 5) {
        showToast("You can only upload a maximum of 5 images", 'danger');
        return false;
    }
    if (!availability) {
        showToast("Please Select Availability", 'danger');
        return false;
    }
    if (!carSpaceLar) {
        showToast("Please Select Car Space (Large Bag)", 'danger');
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
    if (!refundtype) {
        showToast("Please Select Refund Type", 'danger');
        return false;
    }
    if (vehiclenum === "" || !vehicleRegex.test(vehiclenum.toUpperCase())) {
        showToast("Please Enter a valid Vehicle Number in the format AP20GH1010 (2 Letters, 2 Numbers, 2 Letters, 4 Numbers)", 'danger');
        return false;
    }
    // if (overview.length < 10 || !specialTextRegex.test(overview)) {
    //     showToast("Car Overview should contain minimum 10 characters. Commas, spaces, hyphens, and full stops are optional.");
    //     return false;
    // }
     if (overview.length < 3 || !startWithLetterRegex.test(overview)) {
                   showToast("Overview must be at least 3 characters, start with a letter after that Commas, spaces, hyphens, and full stops are optional", 'danger');
                  
                   return false;
                    }

    return true;
}

function previewImages() {
    var previewContainer = document.getElementById('imagePreviewContainer');
    var files = document.getElementById('image').files;
    
    previewContainer.innerHTML = '';
    
    if(files.length > 5) {
        showToast("You can only upload a maximum of 5 images", 'danger');
        document.getElementById('image').value = '';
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
         <div class="container">
         <div class="row">
         <div class="col-12">
        <div class="card border">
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
                            <input type="text" class="form-control" name="carModel" value="<?php echo $carModel ?>" placeholder="Enter name">
                            <!-- <select class="form-select js-choice border-0 z-index-9 bg-transparent" name="carModel">
                                <option value="">Select Model</option>
                                <option value="Sedan" <php if ($carModel === 'Sedan') echo ' selected'; ?>>Sedan</option>
                                <option value="SUV" <php if ($carModel === 'SUV') echo ' selected'; ?>>SUV</option>
                                <option value="HATCHBACK" <php if ($carModel === 'HATCHBACK') echo ' selected'; ?>>HATCHBACK</option>
                            </select> -->

                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Cab City</label>
                            <input type="text" class="form-control" name="location" value="<?php echo $location ?>" placeholder="Enter Location">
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
                        <!-- <div class="col-md-6">
                            <label class="form-label">Payment Method</label>
                            <input type="text" class="form-control" value="<?php echo $paymentMethod ?>" placeholder="Enter name" name="paymentMethod">
                        </div> -->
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
                            <label class="form-label">Image *</label>
                            <input class="form-control" type="file" id="image" name="image[]" multiple accept="image/gif, image/jpeg, image/png" onchange="previewImages()">
                            <!-- Container for overlapping previews -->
                            <div id="imagePreviewContainer" class="d-flex mt-3 justify-content-center"></div>
                            <!-- Existing Image Info -->
                            <?php if (!empty($image)): ?>
                            <p class="text-muted text-center mt-2" style="font-size: 0.8em;">Note: Uploading new images will replace existing images.</p>
                            <?php endif; ?>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Availability</label>
                            <select class="form-select js-choice border-0 z-index-9 bg-transparent" name="availability">
                                <option value="">Select Availability</option>
                                <option value="Available" <?php if ($availability === 'Available') echo ' selected'; ?>>Available</option>
                                <option value="Not Available" <?php if ($availability === 'Not Available') echo ' selected'; ?>>Not Available</option>
                            </select>
                        </div>

                        <!-- <div class="col-md-6">
                            <label class="form-label">Car Space Small</label>
                            <select class="form-select js-choice border-0 z-index-9 bg-transparent" name="carSpace">
                                <option value="">Select Car Space Small</option>
                                <option value="1 Small Bag" <?php if ($carSpaceSmall === '1 Small Bag' || $carSpaceSmall === '1 Large Bag') echo ' selected'; ?>>1 Small Bag</option>
                                <option value="2 Large Bag" <?php if ($carSpaceSmall === '2 Large Bag') echo ' selected'; ?>>2 Large Bag</option>
                                <option value="3 Large Bag" <?php if ($carSpaceSmall === '3 Large Bag') echo ' selected'; ?>>3 Large Bag</option>
                                <option value="4 Large Bag" <?php if ($carSpaceSmall === '4 Large Bag') echo ' selected'; ?>>4 Large Bag</option>
                                <option value="5 Large Bag" <?php if ($carSpaceSmall === '5 Large Bag') echo ' selected'; ?>>5 Large Bag</option>
                            </select>
                        </div> -->

                        <div class="col-md-6">
                            <label class="form-label">Car Space Large</label>
                            <select class="form-select js-choice border-0 z-index-9 bg-transparent" name="carSpace">
                                <option value="">Select Car Space Large</option>
                               <option value="1 Large Bag" <?php if ($carSpaceLarge == '1 Large Bag') echo 'selected'; ?>>
                                1 Large Bag
                                </option>
                                <option value="2 Large Bag" <?php if ($carSpaceLarge === '2 Large Bag') echo ' selected'; ?>>2 Large Bag</option>
                                <option value="3 Large Bag" <?php if ($carSpaceLarge === '3 Large Bag') echo ' selected'; ?>>3 Large Bag</option>
                                <option value="4 Large Bag" <?php if ($carSpaceLarge === '4 Large Bag') echo ' selected'; ?>>4 Large Bag</option>
                                <option value="5 Large Bag" <?php if ($carSpaceLarge === '5 Large Bag') echo ' selected'; ?>>5 Large Bag</option>
                            </select>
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
                            <input type="text" class="form-control" name="carMil" value="<?php echo $mileage ?>" placeholder="Enter Car Mileage">
                        </div>
                          <div class="col-md-6">
                                <label class="form-label">Car Safety Rating</label>
                                <select class="form-select js-choice" name="rating">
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
                            <input type="text" class="form-control" value="<?php echo $cabPrice ?>" placeholder="Enter text" name="carprice">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Allowances</label>
                            <select class="form-select js-choice border-0 z-index-9 bg-transparent" name="allowances">
                                <option value="">Select Allowance</option>
                                <option value="100" <?php if ($allowances === '100') echo ' selected'; ?>>100</option>
                                <option value="200" <?php if ($allowances === '200') echo ' selected'; ?>>200</option>
                                <option value="300" <?php if ($allowances === '300') echo ' selected'; ?>>300</option>
                                <option value="400" <?php if ($allowances === '400') echo ' selected'; ?>>400</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Refund</label>
                            <select class="form-select js-choice border-0 z-index-9 bg-transparent" name="refundtype">
                                <option value="">Select refund</option>
                                <option value="Refundable" <?php if ($refundtype === 'Refundable') echo ' selected'; ?>>Refundable</option>
                                <option value="Non-Refundable" <?php if ($refundtype === 'Non-Refundable') echo ' selected'; ?>>Non-Refundable</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Vehicle Number</label>
                            <input type="text" class="form-control" name="vehiclenum" value="<?php echo $vehiclenum ?>" placeholder="Enter Vehicle Number" style="text-transform:uppercase;">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Car Overview</label>
                            <textarea class="form-control" rows="2" placeholder="Enter Car Overview" name="overview"><?php echo $overview ?></textarea>
                        </div>

                        <?php
                        mysqli_close($conn);
                        ?>


                        <!-- Button -->
                        <div class="col-12" style="display:flex;justify-content:center;align-items:center;">
                            <!-- <a href="#" class="btn btn-sm btn-primary-soft mb-0"><i class="bi bi-plus-circle me-2"></i>Add New Room</a> -->
                            <button type="submit" name="AddRoom" class="btn btn-lg btn-primary-soft mb-0">Update</button>
                            <a href="agent_cablist" name="AddRoom" class="btn btn-lg btn-primary mb-0" style="margin-left:15px;">Back</a>
                        </div>

                    </div>
                </div>
                <!-- Card body END -->
            </form>
        </div></div>
</div>
</div>
         </section>
        <!-- Room options END -->
        <!-- =======================
Steps END -->

    </main>
    
<!--Footer START -->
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
   <div class="toast-container position-fixed top-0 start-50 translate-middle-x p-3">
    <div id="liveToast" class="toast align-items-center text-bg-danger border-0">
        <div class="d-flex">
            <div class="toast-body" id="toastMessage"></div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    </div>
</div>

<!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script> -->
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
        showToast("<?php echo $_SESSION['toast']; ?>", "<?php echo $_SESSION['toast_type']; ?>");
    }, 300);
});
</script>
<?php unset($_SESSION['toast']); endif; ?>

</body>


</html>