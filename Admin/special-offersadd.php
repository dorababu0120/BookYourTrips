<?php
session_start();
include "../db.php";

if (isset($_POST['AddSpecialOffer'])) {
    $title = $_POST['title'];
    $small = $_POST['small'];
    $type = $_POST['type'];

    $upload_directory = "../assets/images/offer/";

    if (isset($_FILES['offerimage']) && !empty($_FILES['offerimage']['name'])) {
        $UploadedFileNameOne = $_FILES['offerimage']['name'];
        $TargetPath = $upload_directory . $UploadedFileNameOne;
        if (move_uploaded_file($_FILES['offerimage']['tmp_name'], $TargetPath)) {
            $query = "INSERT INTO special (image, title, small, type)
              VALUES ('$UploadedFileNameOne', '$title', '$small',  '$type')";
            $result = mysqli_query($conn, $query);

            if ($result) {
                $_SESSION['toast'] = "Special Offer added successfully.";
                $_SESSION['toast_type'] = "success";
                header("Location: special-offersadd.php");
                exit();
            } else {
                $_SESSION['toast'] = "Error adding offer: " . mysqli_error($conn);
                $_SESSION['toast_type'] = "danger";
                header("Location: special-offersadd.php");
                exit();
            }
        } else {
            $_SESSION['toast'] = "Error uploading file.";
            $_SESSION['toast_type'] = "danger";
            header("Location: special-offersadd.php");
            exit();
        }
    } else {
        $_SESSION['toast'] = "Please select an image file.";
        $_SESSION['toast_type'] = "danger";
        header("Location: special-offersadd.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Admin Special-Offers Add | BookYourTrips</title>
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
    <link rel="shortcut icon" href="../assets/images/image_bookyourtrips_logo.png">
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
                        <h1 class="fs-2 mb-2">Add New Special Offer</h1>
                        <!-- <p class="mb-0">Praise effects wish change way and any wanted. Lively use looked latter regard had.</p> -->
                    </div>
                </div>
            </div>
        </section>
        <!-- =======================
Page Banner END -->
  <div class="container mt-4" style="margin-left:160px; margin-top:160px;">
<div class="row justify-content-center">

<div class="col-lg-8">

<div class="card shadow">
           <form method="POST" enctype="multipart/form-data" onsubmit="return validateSpecialOfferForm()">
    <!-- Card body START -->
    <div class="card-body">
        <div class="row g-4">
            <!-- Offer Image -->
            <div class="col-md-6">
                <label class="form-label">Offer Image</label>
                <input class="form-control" type="file" name="offerimage" id="image" accept="image/gif, image/jpeg, image/png">
            </div>

            <!-- Title -->
            <div class="col-md-6">
                <label class="form-label">Title</label>
                <input type="text" class="form-control" name="title" placeholder="Enter title" id="title">
            </div>

            <!-- Small description -->
            <div class="col-md-6">
                <label class="form-label">Small Description</label>
                <input type="text" class="form-control" placeholder="Enter small description" name="small" id="small">
            </div>

            <!-- Category -->
            <div class="col-md-6">
                <label class="form-label">Category</label>
                <select class="form-select js-choice border-0 z-index-9 bg-transparent" name="type" id="type">
                    <option value="">Select Category</option>
                    <option value="hotel">hotel</option>
                    <option value="car">Cabs</option>
                    <option value="flight">Flight</option>
                    <option value="Tour">Tour</option>
                </select>
            </div>

            <!-- Buttons -->
            <div class="col-12 text-center">
                <button type="submit" name="AddSpecialOffer" class="btn btn-sm btn-primary-soft mb-0">Add New Special Offer</button>
                <a href="Special-Offers" class="btn btn-primary mb-0">Back</a>
            </div>
        </div>
    </div>
</form>

<script>
function validateSpecialOfferForm() {
    var image = document.getElementById("image").value.trim();
    var title = document.getElementById("title").value.trim();
    var small = document.getElementById("small").value.trim();
    var type = document.getElementById("type").value;

    // IMAGE validation
    if (image === "") {
        showToast("Please upload an offer image", "danger");
        return false;
    }
    var allowedExtensions = /(\.jpg|\.jpeg|\.png|\.gif)$/i;
    if (!allowedExtensions.exec(image)) {
        showToast("Only JPG, JPEG, PNG, GIF images allowed", "danger");
        return false;
    }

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

    // SMALL description validation (required)
    if (small === "") {
        showToast("Small description is required", "danger");
        return false;
    }
    if (small.length < 3) {
        showToast("Small description must be at least 3 characters", "danger");
        return false;
    }
    if (small.length > 100) {
        showToast("Small description cannot exceed 100 characters", "danger");
        return false;
    }

    // CATEGORY validation
    if (type === "") {
        showToast("Please select a category", "danger");
        return false;
    }

    return true; // All validations passed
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
    <!-- <php include "admin-footer.php" ?> -->
    <!-- =======================
Footer END -->

    <!-- Back to top -->
    <div class="back-top"></div>

   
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