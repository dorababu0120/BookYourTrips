<?php

session_start();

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
        <?php
        include "../db.php";

        if (isset($_GET['specialId'])) {
            $specialid = $_GET['specialId'];

            $sql = "SELECT * FROM special WHERE specialId = '$specialid'";
            $result = mysqli_query($conn, $sql);
            $row = mysqli_fetch_assoc($result);

            if (isset($_POST['UpdateOffer'])) {
                $upload_directory = "../assets/images/offer/";

                if (isset($_FILES['specialimage']) && !empty($_FILES['specialimage']['name'])) {
                    $UploadedFileNameOne = $_FILES['specialimage']['name'];
                    $TargetPath = $upload_directory . $UploadedFileNameOne;
                    if (move_uploaded_file($_FILES['specialimage']['tmp_name'], $TargetPath)) {
                        // Update offer details in the database
                        $title = $_POST['title'];
                        $detail = $_POST['small'];
                        $category = $_POST['category'];
                        $SpecialStatus = $_POST['SpecialStatus'];

                        $query = "UPDATE special SET image='$UploadedFileNameOne', title='$title', small='$detail', type='$category', SpecialStatus='$SpecialStatus' WHERE specialId='$specialid'";
                        $result = mysqli_query($conn, $query);
                        if ($result) {
                            echo "<script>alert('Offer updated successfully.');";
                            echo "window.location.href='hotel-special-offers';</script>";
                            exit();
                        } else {
                            echo "<script>alert('Error updating offer: " . mysqli_error($conn) . "');</script>";
                        }
                    } else {
                        echo "Error uploading file.";
                    }
                } else {
                    // If no new image is uploaded, update offer details without changing the image
                    $title = $_POST['title'];
                    $detail = $_POST['small'];
                    $category = $_POST['category'];
                    $SpecialStatus = $_POST['SpecialStatus'];

                    $query = "UPDATE special SET title='$title', small='$detail', type='$category', SpecialStatus='$SpecialStatus' WHERE specialId='$specialid'";
                    $result = mysqli_query($conn, $query);
                    if ($result) {
                        echo "<script>alert('Offer updated successfully.');";
                        echo "window.location.href='hotel-special-offers';</script>";
                        exit();
                    } else {
                        echo "<script>alert('Error updating offer: " . mysqli_error($conn) . "');</script>";
                    }
                }
            }
        }
        ?>


        <!-- =======================
Steps START -->
        <!-- Room options START -->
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
                    <option value="Hotels" <?php if ($row['type'] == 'Hotels') echo 'selected'; ?>>Hotels</option>
                    <option value="Cab" <?php if ($row['type'] == 'Cab') echo 'selected'; ?>>Cabs</option>
                    <option value="Flight" <?php if ($row['type'] == 'Flight') echo 'selected'; ?>>Flight</option>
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
            <div class="col-6">
                <a href="hotel-special-offers" class="btn btn-md btn-primary mb-0">Back</a>
            </div>
        </div>
    </div>
    <!-- Card body END -->
</form>

<script>
function validateSpecialOfferForm() {
    var image = document.getElementById("image").value.trim();
    var title = document.getElementById("title").value.trim();
    var small = document.getElementById("small").value.trim();
    var type = document.getElementById("type").value;

    // IMAGE validation (optional on edit, can remove if not required)
    if (image !== "") {
        var allowedExtensions = /(\.jpg|\.jpeg|\.png|\.gif)$/i;
        if (!allowedExtensions.exec(image)) {
            alert("Only JPG, JPEG, PNG, GIF images allowed");
            return false;
        }
    }

 /* TITLE */
var titlePattern = /^[A-Za-z][A-Za-z0-9\s!@#$%^&*()_\-+=.,]*$/;

if (title == "") {
    alert("Title is required");
    return false;
}
if (!titlePattern.test(title)) {
    alert("Title must start with a letter and can contain letters, numbers, and special characters");
    return false;
}
if (title.length < 3) {
    alert("Title must be at least 3 characters");
    return false;
}

    // SMALL description validation (required)
    if (small === "") {
        alert("Small description is required");
        return false;
    }
    if (small.length < 3) {
        alert("Small description must be at least 3 characters");
        return false;
    }
    if (small.length > 100) {
        alert("Small description cannot exceed 100 characters");
        return false;
    }

    // CATEGORY validation
    if (type === "") {
        alert("Please select a category");
        return false;
    }

    return true; // All validations passed
}
</script>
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

    <!-- ThemeFunctions -->
    <script src="../assets/js/functions.js"></script>

</body>


</html>