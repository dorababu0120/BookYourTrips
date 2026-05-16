<?php
session_start();
include "../db.php";

if (isset($_GET['specialId'])) {
    $specialid = $_GET['specialId'];

    $sql = "SELECT * FROM special WHERE specialId = '$specialid'";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);

    if (isset($_POST['UpdateOffer'])) {
        $upload_directory = "../assets/images/offer/";
        $title = mysqli_real_escape_string($conn, $_POST['title']);
        $detail = mysqli_real_escape_string($conn, $_POST['small']);
        $category = mysqli_real_escape_string($conn, $_POST['category']);
        $SpecialStatus = mysqli_real_escape_string($conn, $_POST['SpecialStatus']);

        if (isset($_FILES['specialimage']) && !empty($_FILES['specialimage']['name'])) {
            $UploadedFileNameOne = $_FILES['specialimage']['name'];
            $TargetPath = $upload_directory . $UploadedFileNameOne;
            if (move_uploaded_file($_FILES['specialimage']['tmp_name'], $TargetPath)) {
                $query = "UPDATE special SET image='$UploadedFileNameOne', title='$title', small='$detail', type='$category', SpecialStatus='$SpecialStatus' WHERE specialId='$specialid'";
                $result = mysqli_query($conn, $query);
                if ($result) {
                    $_SESSION['toast'] = "Offer updated successfully.";
                    $_SESSION['toast_type'] = "success";
                    header("Location: special-offers");
                    exit();
                } else {
                    $_SESSION['toast'] = "Error updating offer: " . mysqli_error($conn);
                    $_SESSION['toast_type'] = "danger";
                    header("Location: special-offers-update.php?specialId=$specialid");
                    exit();
                }
            } else {
                $_SESSION['toast'] = "Error uploading file.";
                $_SESSION['toast_type'] = "danger";
                header("Location: special-offers-update.php?specialId=$specialid");
                exit();
            }
        } else {
            $query = "UPDATE special SET title='$title', small='$detail', type='$category', SpecialStatus='$SpecialStatus' WHERE specialId='$specialid'";
            $result = mysqli_query($conn, $query);
            if ($result) {
                $_SESSION['toast'] = "Offer updated successfully.";
                $_SESSION['toast_type'] = "success";
                header("Location: special-offers");
                exit();
            } else {
                $_SESSION['toast'] = "Error updating offer: " . mysqli_error($conn);
                $_SESSION['toast_type'] = "danger";
                header("Location: special-offers-update.php?specialId=$specialid");
                exit();
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>hotel-special-offers-Update | BookYourTrips</title>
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
                         <h1 class="fs-2 mb-2">Special Offers Update</h1>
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
            <form method="POST" enctype="multipart/form-data" onsubmit="return validateSpecialOfferForm()">
    <!-- Card body START -->
    <?php if (isset($row)): ?>
    <div class="card-body">
        <div class="row g-4">
            <!-- Offer Image -->
            <div class="col-md-6">
                <label class="form-label">Offer Image</label>
                <input class="form-control" type="file" name="specialimage" id="image" accept="image/gif, image/jpeg, image/png">
                <img src="../assets/images/offer/<?php echo $row['image']; ?>" style="height: 100px; width: auto;" alt="Offer Image">
            </div>

            <!-- Title -->
            <div class="col-md-6">
                <label class="form-label">Title</label>
                <input type="text" class="form-control" name="title" id="title" placeholder="Enter name" value="<?php echo $row['title']; ?>">
            </div>

            <!-- Small Description -->
            <div class="col-md-4">
                <label class="form-label">Small Description</label>
                <input type="text" class="form-control" placeholder="Enter small description" name="small" id="small" value="<?php echo isset($row['small']) ? htmlspecialchars($row['small']) : ''; ?>">
            </div>

            <!-- Category -->
            <div class="col-md-4">
                <label class="form-label">Category</label>
                <select class="form-select js-choice border-0 z-index-9 bg-transparent" name="category" id="type">
                    <option value="">Select Category</option>
                    <option value="hotel" <?php if ($row['type'] == 'hotel') echo 'selected'; ?>>Hotels</option>
                    <option value="car" <?php if ($row['type'] == 'car') echo 'selected'; ?>>Cabs</option>
                    <option value="flight" <?php if ($row['type'] == 'flight') echo 'selected'; ?>>Flight</option>
                    <option value="Tour" <?php if ($row['type'] == 'Tour') echo 'selected'; ?>>Tour</option>
                </select>
            </div>

            <!-- Offer Status -->
            <div class="col-md-4">
                <label class="form-label">Offer Status</label>
                <select class="form-select js-choice border-0 z-index-9 bg-transparent" name="SpecialStatus" id="SpecialStatus">
                    <option value="">Select Status</option>
                    <option value="Active" <?php if ($row['SpecialStatus'] == 'Active') echo 'selected'; ?>>Active</option>
                    <option value="Inactive" <?php if ($row['SpecialStatus'] == 'Inactive') echo 'selected'; ?>>Inactive</option>
                </select>
            </div>

            <!-- Buttons -->
            <div class="col-6">
                <button type="submit" name="UpdateOffer" class="btn btn-sm btn-primary-soft mb-0">Update Special Offer</button>
            </div>
            <!-- <div class="col-6">
                <a href="hotel-hotel-special-offers" class="btn btn-md btn-primary mb-0">Back</a>
            </div> -->
        </div>
    </div>
    <?php endif; ?>
    <!-- Card body END -->
</form>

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

        function validateSpecialOfferForm() {
            var image = document.getElementById("image").value.trim();
            var title = document.getElementById("title").value.trim();
            var small = document.getElementById("small").value.trim();
            var type = document.getElementById("type").value;

            // IMAGE validation (optional on edit, can remove if not required)
            if (image !== "") {
                var allowedExtensions = /(\.jpg|\.jpeg|\.png|\.gif)$/i;
                if (!allowedExtensions.exec(image)) {
                    showToast("Only JPG, JPEG, PNG, GIF images allowed");
                    return false;
                }
            }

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

            // SMALL description validation (required)
            if (small === "") {
                showToast("Small description is required");
                return false;
            }
            if (small.length < 3) {
                showToast("Small description must be at least 3 characters");
                return false;
            }
            if (small.length > 100) {
                showToast("Small description cannot exceed 100 characters");
                return false;
            }

            // CATEGORY validation
            if (type === "") {
                showToast("Please select a category");
                return false;
            }

            return true; // All validations passed
        }
    </script>

    <?php if(isset($_SESSION['toast'])): ?>
    <script>
    document.addEventListener("DOMContentLoaded", function () {
        setTimeout(function () {
            showToast("<?php echo $_SESSION['toast']; ?>", "<?php echo $_SESSION['toast_type']; ?>");
        }, 100);
    });
    </script>
    <?php unset($_SESSION['toast']); endif; ?>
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
    <script src="../assets/vendor/overlay-scrollbar/js/overlayscrollbars.min.js"></script>

    <!-- ThemeFunctions -->
    <script src="../assets/js/functions.js"></script>

</body>


</html>