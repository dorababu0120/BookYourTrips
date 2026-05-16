<?php
session_start();
include('../db.php');

if (isset($_GET['OfferId'])) {
    $offerid = $_GET['OfferId'];

    // Fetch offer details
    $sql = "SELECT * FROM offers WHERE offerId = '$offerid'";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);

    // Format dates for flatpickr
    $validDate = date('d M Y', strtotime($row['Validity']));
    $validtill_fmt = date('d M Y', strtotime($row['validTill']));

    if (isset($_POST['UpdateOffer'])) {
        // Collect form data
        $title = trim($_POST['title']);
        $validtill = date('d M Y', strtotime($_POST['validtill'])); // convert to "29 Dec 2026" format
        $mbookingValue = trim($_POST['mbookingValue']);
        $applicableCard = trim($_POST['applicableCard']);
        $couponcode = trim($_POST['couponcode']);
        $validDatePost = date('d M Y', strtotime($_POST['validDate'])); // convert to "29 Dec 2026" format
        $category = trim($_POST['category']);
        $detail = trim($_POST['detail']);
        $offerStatus = trim($_POST['OfferStatus']);

        $title = mysqli_real_escape_string($conn, $title);
        $validtill = mysqli_real_escape_string($conn, $validtill);
        $mbookingValue = mysqli_real_escape_string($conn, $mbookingValue);
        $applicableCard = mysqli_real_escape_string($conn, $applicableCard);
        $couponcode = mysqli_real_escape_string($conn, $couponcode);
        $category = mysqli_real_escape_string($conn, $category);
        $detail = mysqli_real_escape_string($conn, $detail);
        $offerStatus = mysqli_real_escape_string($conn, $offerStatus);

        // Validate required fields
        $errors = [];
        if (empty($title) || strlen($title) < 3 || !preg_match("/^[a-zA-Z\s]+$/", $title)) $errors[] = "Title must contain only letters and spaces and be at least 3 characters.";
        if (empty($validDatePost)) $errors[] = "Valid Date is required.";
        if (empty($category)) $errors[] = "Please select a category.";
        if (empty($offerStatus)) $errors[] = "Please select an offer status.";
        if (empty($mbookingValue) || !is_numeric($mbookingValue) || intval($mbookingValue) <= 0) $errors[] = "Maximum Booking Value must be a number greater than 0.";
        if (strlen($applicableCard) < 3 || !preg_match("/^[a-zA-Z\s]+$/", $applicableCard)) $errors[] = "Applicable Card must be at least 3 letters.";
        if (!preg_match("/^[a-zA-Z]{3,}/", $couponcode)) $errors[] = "Coupon Code must start with at least 3 letters.";
        if (empty($detail) || strlen($detail) < 10) $errors[] = "Detail must be at least 10 characters.";

        if (!empty($errors)) {
            $_SESSION['toast'] = $errors[0];
            $_SESSION['toast_type'] = "danger";
            header("Location: hotel-offer-update.php?OfferId=$offerid");
            exit();
        } else {
            $upload_directory = "../assets/images/offer/";
            $imageSQL = "";

            // Handle image upload if selected
            if (isset($_FILES['offerimage']) && !empty($_FILES['offerimage']['name'])) {
                $UploadedFileNameOne = $_FILES['offerimage']['name'];
                $TargetPath = $upload_directory . $UploadedFileNameOne;
                if (move_uploaded_file($_FILES['offerimage']['tmp_name'], $TargetPath)) {
                    $imageSQL = "image='$UploadedFileNameOne',";
                } else {
                    $_SESSION['toast'] = "Error uploading file.";
                    $_SESSION['toast_type'] = "danger";
                    header("Location: hotel-offer-update.php?OfferId=$offerid");
                    exit();
                }
            }

            // Update query
            $query = "UPDATE offers SET 
                        $imageSQL
                        title='$title',
                        validTill='$validtill',
                        `Maximum booking value`='$mbookingValue',
                        `Applicable Card`='$applicableCard',
                        `CouponCode`='$couponcode',
                        Validity='$validDatePost',
                        Detail='$detail',
                        Category='$category',
                        OfferStatus='$offerStatus'
                      WHERE offerId='$offerid'";

            if (mysqli_query($conn, $query)) {
                $_SESSION['toast'] = "Offer updated successfully.";
                $_SESSION['toast_type'] = "success";
                header("Location: hoteloffers");
                exit();
            } else {
                $_SESSION['toast'] = "Error updating offer: " . mysqli_error($conn);
                $_SESSION['toast_type'] = "danger";
                header("Location: hotel-offer-update.php?OfferId=$offerid");
                exit();
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <title>Offer Update | BookYourTrips</title>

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
    <link rel="stylesheet" type="text/css" href="../assets/vendor/overlay-scrollbar/css/overlayscrollbars.min.css">

    <!-- Theme CSS -->
    <link rel="stylesheet" type="text/css" href="../assets/css/style.css">

</head>

<body>

    <!-- **************** MAIN CONTENT START **************** -->
    <main>

        <!-- Sidebar START -->
        <?php include "admin-sidebar.php" ?>
        <!-- Sidebar END -->

        <!-- Page content START -->
        <div class="page-content">

            <!-- Top bar START -->
            <?php include "admin-navbar.php" ?>
            <!-- Top bar END -->

            <!-- Page main content START -->
            <div class="page-content-wrapper p-xxl-4">

                <!-- Page Banner START -->
                <section class="pb-0">
                    <div class="container">
                        <div class="row">
                            <div class="col-12 text-center">
                                <h1 class="fs-2 mb-2">Offer Update</h1>
                            </div>
                        </div>
                    </div>
                </section>
                <!-- Page Banner END -->

        <!-- =======================
Steps START -->
        <!-- Room options START -->
        <div class="card shadow">
            <!-- Card header -->
            <div class="card-header border-bottom">
                <h5 class="mb-0">Offers</h5>
            </div>
            <form method="POST" enctype="multipart/form-data" onsubmit="return validateForm()">
                <!-- Card body START -->
                <div class="card-body">
                    <div class="row g-4">
                        <!-- Room name -->
                        <div class="col-md-6">
                            <label class="form-label">Offer Image</label>
                            <input class="form-control" type="file" name="offerimage" id="offerimage" accept="image/gif, image/jpeg, image/png">
                            <img src="../assets/images/offer/<?php echo $row['image']; ?>" style="height: 100px; width: auto;" alt="Offer Image">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Title</label>
                            <input type="text" class="form-control" name="title" id="title" placeholder="Enter name" value="<?php echo $row['title']; ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Valid Till</label>
                            <input type="text" class="form-control flatpickr" data-date-format="d M Y" placeholder="Select date" name="validtill" id="validtill" value="<?php echo $validtill_fmt; ?>">
                        </div>

                         <div class="col-md-6">
    <label class="form-label">Valid Date</label>
    <input type="text" class="form-control flatpickr" 
           data-date-format="d M Y" 
           placeholder="Select date" 
           name="validDate" 
           id="validDate" 
           value="<?php echo $validDate; ?>">
</div>


                        <div class="col-md-6">
                            <label class="form-label">Maximum Booking Value </label>
                            <input type="text" class="form-control" placeholder="Enter name" name="mbookingValue" id="mbookingValue" value="<?php echo $row['Maximum booking value']; ?>">
                        </div>
                        <!-- <div class="col-md-6">
                            <label class="form-label">Applicable Card</label>
                            <input type="text" class="form-control" placeholder="Enter name" name="applicableCard" id="applicableCard" value="<?php echo $row['Applicable Card']; ?>">
                        </div> -->
                            <div class="col-md-6">
<label class="form-label">Applicable Card</label>
<select class="form-select" name="applicableCard" id="applicableCard">
<option value="<?php echo $row['Applicable Card']; ?>">Select Card</option>
<option value="HDFC">HDFC</option>
<option value="SBI">SBI</option>
<option value="ICICI">ICICI</option>
</select>
</div>
                        <div class="col-md-6">
                            <label class="form-label">Coupon Code</label>
                            <input type="text" class="form-control" placeholder="Enter name" name="couponcode" id="couponcode" value="<?php echo $row['CouponCode']; ?>">
                        </div>
                      
                        <div class="col-md-6">
                            <label class="form-label">Category</label>
                            <select class="form-select js-choice border-0 z-index-9 bg-transparent" name="category" id="category">
                                <option value="">Select Category</option>
                                <option value="Hotels" <?php if ($row['Category'] == 'Hotels') echo 'selected'; ?>>Hotels</option>
                                <option value="Cabs" <?php if ($row['Category'] == 'Cabs') echo 'selected'; ?>>Cabs</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Offer Status</label>
                            <select class="form-select js-choice border-0 z-index-9 bg-transparent" name="OfferStatus" id="OfferStatus">
                                <option value="">Select Status</option>
                                <option value="Active" <?php if ($row['OfferStatus'] == 'Active') echo 'selected'; ?>>Active</option>
                                <option value="Inactive" <?php if ($row['OfferStatus'] == 'Inactive') echo 'selected'; ?>>Inactive</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Detail</label>
                            <textarea class="form-control" rows="2" name="detail" id="detail" placeholder="Enter keywords"><?php echo $row['Detail']; ?></textarea>
                        </div>


                        <!-- Button -->
                        <div class="col-6">
                            <!-- <a href="#" class="btn btn-sm btn-primary-soft mb-0"><i class="bi bi-plus-circle me-2"></i>Add New Room</a> -->
                            <button type="submit" name="UpdateOffer" class="btn btn-sm btn-primary mb-0 text-center">Update Offer</button>
                        </div>

                        <div class="col-6">
                            <!-- <a href="#" class="btn btn-sm btn-primary-soft mb-0"><i class="bi bi-plus-circle me-2"></i>Add New Room</a> -->
                            <a href="hoteloffers" class="btn btn-md btn-primary mb-0">Back</a>
                        </div>
                    </div>
                </div>
                <!-- Card body END -->
            </form>

        </div>
        <!-- Room options END -->
        <!-- =======================
Steps END -->
        <style>
            .form-label {
                margin-bottom: 0.5rem;
                font-weight: 400;
                color: var(--bs-gray-500);
                padding-left: 5px;
            }
        </style>
                </div>
                <!-- Page main content END -->
            </div>
            <!-- Page content END -->

    </main>
    <!-- **************** MAIN CONTENT END **************** -->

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
    <script src="../assets/vendor/overlay-scrollbar/js/overlayscrollbars.min.js"></script>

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

        function validateForm() {
            var title = document.getElementById('title').value;
            var validDate = document.getElementById('validDate').value;
            var validtill = document.getElementById('validtill').value;
            var mbookingValue = document.getElementById('mbookingValue').value;
            var applicableCard = document.getElementById('applicableCard').value;
            var couponcode = document.getElementById('couponcode').value;
            var category = document.getElementById('category').value;
            var OfferStatus = document.getElementById('OfferStatus').value;
            var detail = document.getElementById('detail').value;

            // Title validation
            var titlePattern = /^[A-Za-z\s]+$/;

if (title == "") {
    showToast("Title is required");
    return false;
}
if (!titlePattern.test(title)) {
    showToast("Title must contain only letters and spaces");
    return false;
}
if (title.length < 3) {
    showToast("Title must be at least 3 characters");
    return false;
}

            // Valid Date validation
            if (validDate == "") {
                showToast("Valid Date is required");
                return false;
            }

            // Valid Till validation
            if (validtill == "") {
                showToast("Valid Till is required");
                return false;
            }

            var startDate = new Date(validtill);
            var endDate = new Date(validDate);

            if (endDate < startDate) {
                showToast("Valid Date cannot be before Valid Till");
                return false;
            }

            // Check if validDate is within 1 month of validtill
            var maxEndDate = new Date(startDate);
            maxEndDate.setMonth(maxEndDate.getMonth() + 1);
            if (endDate > maxEndDate) {
                showToast("Valid Date must be within one month from Valid Till");
                return false;
            }

            // Maximum Booking Value validation
            if (mbookingValue == "") {
                showToast("Maximum Booking Value is required");
                return false;
            }
            if (!/^\d+$/.test(mbookingValue)) {
                showToast("Maximum Booking Value must contain only numbers");
                return false;
            }
            if (parseInt(mbookingValue) <= 0) {
                showToast("Maximum Booking Value must be greater than 0");
                return false;
            }

            // Applicable Card validation
            if (applicableCard == "") {
                showToast("Applicable Card is required");
                return false;
            }
            if (!/^[a-zA-Z\s]+$/.test(applicableCard)) {
                showToast("Applicable Card must contain only letters");
                return false;
            }
            if (applicableCard.length < 3) {
                showToast("Applicable Card must be at least 3 letters long");
                return false;
            }

            // Coupon Code validation
            if (couponcode == "") {
                showToast("Coupon Code is required");
                return false;
            }
            if (!/^[a-zA-Z]{3,}/.test(couponcode)) {
                showToast("Coupon Code must start with at least 3 letters");
                return false;
            }
            if (!/^[a-zA-Z0-9\s]+$/i.test(couponcode)) {
                showToast("Coupon Code must contain only letters and numbers");
                return false;
            }

            // Category validation
            if (category == "") {
                showToast("Please select a category");
                return false;
            }

            // Offer Status validation
            if (OfferStatus == "") {
                showToast("Please select an offer status");
                return false;
            }

            // Detail validation
            if (detail == "") {
                showToast("Detail is required");
                return false;
            }
            if (detail.length < 10) {
                showToast("Detail must be at least 10 characters long");
                return false;
            }

            return true;
        }

        document.addEventListener('DOMContentLoaded', function() {
            const today = new Date();
            const nextMonth = new Date();
            nextMonth.setMonth(today.getMonth() + 1);

            // Configure Valid Till flatpickr (Primary / Start Date)
            const validTillPicker = flatpickr("#validtill", {
                dateFormat: "d M Y",
                minDate: "today",
                maxDate: nextMonth,
                onChange: function(selectedDates, dateStr, instance) {
                    if (selectedDates.length > 0) {
                        const minDate = selectedDates[0];
                        const maxDate = new Date(minDate);
                        maxDate.setMonth(minDate.getMonth() + 1);
                        
                        validDatePicker.set('minDate', minDate);
                        validDatePicker.set('maxDate', maxDate);
                    }
                }
            });

            // Configure Valid Date flatpickr (Secondary / End Date)
            const validDatePicker = flatpickr("#validDate", {
                dateFormat: "d M Y",
                minDate: "today"
            });
        });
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