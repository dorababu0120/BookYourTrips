<?php

session_start();
include('../db.php');
if (!isset($_SESSION['adminemail'])) {
    header("Location: admin-sign-in");
    exit();
}



$username = $_SESSION['adminemail'];
$result = mysqli_query($conn, "SELECT * FROM adminlogin WHERE adminemail = '$username'");
$userDetails = mysqli_fetch_assoc($result);

if (isset($_POST['AddOffer'])) {
    $title = $_POST['title'];
    $validtill = $_POST['validtill'];
    $mbookingValue = $_POST['mbookingValue'];
    $applicableCard = $_POST['applicableCard'];
    $discountPrice = $_POST['discountPrice'];
    $CouponCode = $_POST['CouponCode'];
    $validDate = $_POST['validDate'];
    $category = $_POST['category'];
    $detail = $_POST['detail'];

    $upload_directory = "../assets/images/offer/";

    if (isset($_FILES['offerimage']) && !empty($_FILES['offerimage']['name'])) {
        $UploadedFileNameOne = basename($_FILES['offerimage']['name']);
        $TargetPath = $upload_directory . $UploadedFileNameOne;

        // Check if the file is a real image
        $check = getimagesize($_FILES['offerimage']['tmp_name']);
        if ($check !== false) {
            if (move_uploaded_file($_FILES['offerimage']['tmp_name'], $TargetPath)) {
                // Prepare the SQL statement
                $stmt = $conn->prepare("INSERT INTO offers (image, title, validTill, discountPrice, `Maximum booking value`, `Applicable Card`, `CouponCode`, Validity, Detail, Category)
                                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->bind_param("ssssssssss", $UploadedFileNameOne, $title, $validtill, $discountPrice, $mbookingValue, $applicableCard, $CouponCode, $validDate, $detail, $category);

                if ($stmt->execute()) {
                    $stmt->close();
                    $_SESSION['toast'] = "Offer added successfully.";
                    $_SESSION['toast_type'] = "success";
                    header("Location: offer-add.php");
                    exit();
                } else {
                    $stmt->close();
                    $_SESSION['toast'] = "Error adding offer: " . $stmt->error;
                    $_SESSION['toast_type'] = "danger";
                    header("Location: offer-add.php");
                    exit();
                }
            } else {
                $_SESSION['toast'] = "Error uploading file.";
                $_SESSION['toast_type'] = "danger";
                header("Location: offer-add.php");
                exit();
            }
        } else {
            $_SESSION['toast'] = "File is not an image.";
            $_SESSION['toast_type'] = "danger";
            header("Location: offer-add.php");
            exit();
        }
    } else {
        $_SESSION['toast'] = "Please select an image file.";
        $_SESSION['toast_type'] = "danger";
        header("Location: offer-add.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Admin Offers-Add | BookYourTrips</title>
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

    <!-- Google Fonts & Plugins CSS -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&family=Poppins:wght@400;500;700&display=swap">
    <link rel="stylesheet" href="../assets/vendor/font-awesome/css/all.min.css">
    <link rel="stylesheet" href="../assets/vendor/bootstrap-icons/bootstrap-icons.css">
    <link rel="stylesheet" href="../assets/vendor/choices/css/choices.min.css">
    <link rel="stylesheet" href="../assets/vendor/overlay-scrollbar/css/overlayscrollbars.min.css">
   

    <!-- Theme CSS -->
    <link rel="stylesheet" type="text/css" href="../assets/css/style.css">

</head>

<body>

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
                    <h1 class="fs-2 mb-2">Add New Offer</h1>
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

   <div class="container mt-4" style="margin-left:160px; margin-top:160px;">
<div class="row justify-content-center">

<div class="col-lg-8">

<div class="card shadow">
<!-- Card header -->
<!-- <div class="card-header border-bottom">
<h5 class="mb-0">Add Offers</h5>
</div> -->

<form method="POST" enctype="multipart/form-data" onsubmit="return validateOfferForm()">

<div class="card-body">
<div class="row g-4">

<div class="col-md-6">
<label class="form-label">Offer Image</label>
<input class="form-control" type="file" name="offerimage" id="image"
accept="image/gif, image/jpeg, image/png">
</div>

<div class="col-md-6">
<label class="form-label">Title</label>
<input type="text" class="form-control" name="title" id="title"
placeholder="Enter title">
</div>

<div class="col-md-6">
<label class="form-label">Valid Till</label>
<input type="date" class="form-control" name="validtill" id="validtill">
</div>

<div class="col-md-6">
<label class="form-label">Maximum Booking Value</label>
<input type="text" class="form-control" name="mbookingValue" id="mbookingValue"
placeholder="Enter amount">
</div>

<div class="col-md-6">
<label class="form-label">Applicable Card</label>
<select class="form-select" name="applicableCard" id="applicableCard">
<option value="">Select Card</option>
<option value="HDFC">HDFC</option>
<option value="SBI">SBI</option>
<option value="ICICI">ICICI</option>
</select>
</div>

<div class="col-md-6">
<label class="form-label">Discount Price</label>
<input type="text" class="form-control" name="discountPrice" id="discountPrice"
placeholder="Enter discount price">
</div>

<div class="col-md-6">
<label class="form-label">Coupon Code</label>
<input type="text" class="form-control" name="CouponCode" id="CouponCode"
placeholder="Enter coupon code">
</div>

<div class="col-md-6">
<label class="form-label">Valid Date</label>
<input type="date" class="form-control" name="validDate" id="validDate">
</div>

<div class="col-md-6">
<label class="form-label">Category</label>
<select class="form-select" name="category" id="category">
<option value="">Select Category</option>
<option value="Hotels">Hotels</option>
<option value="Cabs">Cabs</option>
</select>
</div>

<div class="col-md-6">
<label class="form-label">Detail</label>
<textarea class="form-control" rows="2" name="detail" id="detail"
placeholder="Enter offer detail"></textarea>
</div>

<div class="col-12 text-center">
<button type="submit" name="AddOffer"
class="btn btn-sm btn-primary-soft">
Add New Offer
</button>
</div>

</div>
</div>
</div>
</div>
</form>


<script>

document.getElementById("CouponCode").addEventListener("input", function(){
this.value = this.value.toUpperCase();
});

function validateOfferForm() {

var title = document.getElementById("title").value.trim();
var validtill = document.getElementById("validtill").value;
var mbookingValue = document.getElementById("mbookingValue").value.trim();
var applicableCard = document.getElementById("applicableCard").value;
var discountPrice = document.getElementById("discountPrice").value.trim();
var coupon = document.getElementById("CouponCode").value.trim();
var validDate = document.getElementById("validDate").value;
var category = document.getElementById("category").value;
var detail = document.getElementById("detail").value.trim();
var image = document.getElementById("image").value;

/* IMAGE */

if (image == "") {
    showToast("Please upload offer image", "danger");
    return false;
}

var allowedExtensions = /(\.jpg|\.jpeg|\.png|\.gif)$/i;

if (!allowedExtensions.exec(image)) {
    showToast("Only JPG, JPEG, PNG, GIF images allowed", "danger");
    return false;
}

/* TITLE */

/* TITLE */
var titlePattern = /^[A-Za-z\s]+$/;

if (title == "") {
    showToast("Title is required", "danger");
    return false;
}
if (!titlePattern.test(title)) {
    showToast("Title must contain only letters and spaces", "danger");
    return false;
}
if (title.length < 3) {
    showToast("Title must be at least 3 characters", "danger");
    return false;
}

/* VALID TILL */

if (validtill == "") {
    showToast("Please select offer valid till date", "danger");
    return false;
} else {

    var today = new Date();
    today.setHours(0,0,0,0);

    var oneYearLater = new Date(today);
    oneYearLater.setFullYear(today.getFullYear()+1);

    var selectedTill = new Date(validtill);

    if (selectedTill < today) {
        showToast("Valid till cannot be past date", "danger");
        return false;
    }

    if (selectedTill > oneYearLater) {
        showToast("Offer valid till cannot exceed 1 year from today", "danger");
        return false;
    }

}

/* MAX BOOKING VALUE */

if (mbookingValue == "") {
    showToast("Enter maximum booking value", "danger");
    return false;
}

if (isNaN(mbookingValue)) {
    showToast("Booking value must be numeric", "danger");
    return false;
}

if (mbookingValue <= 0) {
    showToast("Booking value must be greater than 0", "danger");
    return false;
}

/* APPLICABLE CARD */

if (applicableCard == "") {
    showToast("Please select applicable card", "danger");
    return false;
}

/* DISCOUNT PRICE */

if (discountPrice == "") {
    showToast("Enter discount price", "danger");
    return false;
}

if (isNaN(discountPrice)) {
    showToast("Discount price must be numeric", "danger");
    return false;
}

if (discountPrice <= 0) {
    showToast("Discount price must be greater than 0", "danger");
    return false;
}

/* COUPON CODE */

var couponPattern = /^[A-Z0-9]+$/;

if (coupon == "") {
    showToast("Enter coupon code", "danger");
    return false;
}

if (coupon.length < 5) {
    showToast("Coupon code must be at least 5 characters", "danger");
    return false;
}

if (!couponPattern.test(coupon)) {
    showToast("Coupon code must contain only capital letters and numbers", "danger");
    return false;
}

/* VALID DATE */

if (validDate == "") {
    showToast("Please select valid date", "danger");
    return false;
} else {

    var todayDate = new Date();
    todayDate.setHours(0,0,0,0);

    var oneMonthLater = new Date(todayDate);
    oneMonthLater.setMonth(todayDate.getMonth()+1);

    var selectedDateObj = new Date(validDate);

    if (selectedDateObj < todayDate) {
        showToast("Valid date cannot be past date", "danger");
        return false;
    }

    if (selectedDateObj > oneMonthLater) {
        showToast("Valid date cannot exceed 1 month from today", "danger");
        return false;
    }

}

/* CATEGORY */

if (category == "") {
    showToast("Please select category", "danger");
    return false;
}

/* DETAIL */

if (detail == "") {
    showToast("Enter offer detail", "danger");
    return false;
}

if (detail.length < 5) {
    showToast("Detail must be at least 5 characters", "danger");
    return false;
}

if (!/^[A-Za-z0-9\s.,]+$/.test(detail)) {
    showToast("Detail contains invalid characters", "danger");
    return false;
}

return true;

}

</script>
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
    <script src="../assets/vendor/choices/js/choices.min.js"></script>
    <script src="../assets/vendor/overlay-scrollbar/js/overlayscrollbars.min.js"></script>
    <script src="../assets/js/functions.js"></script>

  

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
        showToast("<?php echo $_SESSION['toast']; ?>", "<?php echo $_SESSION['toast_type']; ?>");
    }, 300);
});
</script>
<?php unset($_SESSION['toast']); endif; ?>

</body>


</html>