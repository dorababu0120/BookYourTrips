<?php
session_start();
include('../db.php');

if (!isset($_SESSION['agent_id'])) {
    header("Location: ../agentssignin");
    exit();
}

$agent_id = $_SESSION['agent_id'];

// --- Form Processing ---
if (isset($_POST['submit'])) {
    $fname = mysqli_real_escape_string($conn, $_POST['fname']);
    $lname = mysqli_real_escape_string($conn, $_POST['lname']);
    $mobile = mysqli_real_escape_string($conn, $_POST['mobile']);
    $birthday = date('Y-m-d', strtotime($_POST['birthday']));
    $gender = mysqli_real_escape_string($conn, $_POST['gender']);
    $city = mysqli_real_escape_string($conn, $_POST['city']);
    $country = mysqli_real_escape_string($conn, $_POST['country']);
    $license = mysqli_real_escape_string($conn, $_POST['License']);
    $aboutInfo = mysqli_real_escape_string($conn, $_POST['aboutInfo']);

    $UploadedFileName = '';
    $updateImage = false;

    if (isset($_FILES['dImage']) && $_FILES['dImage']['error'] === UPLOAD_ERR_OK) {
        $upload_directory = "../assets/images/CabAgent/";
        $UploadedFileName = basename($_FILES['dImage']['name']);
        $extension = strtolower(pathinfo($UploadedFileName, PATHINFO_EXTENSION));
        $allowed = array("jpg", "jpeg", "png");

        if (!in_array($extension, $allowed)) {
            $_SESSION['toast'] = "Only JPG, JPEG, PNG images allowed";
            $_SESSION['toast_type'] = "danger";
            header("Location: agent_profile");
            exit();
        } else {
            $TargetPath = $upload_directory . $UploadedFileName;
            if (move_uploaded_file($_FILES['dImage']['tmp_name'], $TargetPath)) {
                $updateImage = true;
            } else {
                $_SESSION['toast'] = "Error uploading file.";
                $_SESSION['toast_type'] = "danger";
                header("Location: agent_profile");
                exit();
            }
        }
    }

    if ($updateImage) {
        $sql = "UPDATE driver SET FirstName='$fname', LastName='$lname', Mobile='$mobile', Birthday='$birthday', Gender='$gender', City='$city', Country='$country', License='$license', AboutInfo='$aboutInfo', DriverImage='$UploadedFileName' WHERE id='$agent_id'";
    } else {
        $sql = "UPDATE driver SET FirstName='$fname', LastName='$lname', Mobile='$mobile', Birthday='$birthday', Gender='$gender', City='$city', Country='$country', License='$license', AboutInfo='$aboutInfo' WHERE id='$agent_id'";
    }

    if ($conn->query($sql) === TRUE) {
        $_SESSION['toast'] = "Record updated successfully";
        $_SESSION['toast_type'] = "success";
    } else {
        $_SESSION['toast'] = "Error updating record: " . $conn->error;
        $_SESSION['toast_type'] = "danger";
    }
    header("Location: agent_profile");
    exit();
}

// --- Fetch Data ---
$sql = "SELECT * FROM driver WHERE id = '$agent_id'";
$result = $conn->query($sql);
if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $fname = $row['FirstName'];
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <title>Agent Profile - BookYourTrips</title>

    <!-- Meta Tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="author" content="">
    <meta name="description" content="View and manage your agent profile with ease. Access booking details, update information, and track your performance seamlessly. Elevate your booking experience with our agent profile management system.">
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
    <link rel="stylesheet" type="text/css" href="../assets/vendor/apexcharts/css/apexcharts.css">
    <link rel="stylesheet" type="text/css" href="../assets/vendor/choices/css/choices.min.css">
    <link rel="stylesheet" type="text/css" href="assets/vendor/flatpickr/css/flatpickr.min.css">
    <!-- Flatpickr CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <!-- Flatpickr JavaScript -->
     <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

    <!-- Theme CSS -->
    <link rel="stylesheet" type="text/css" href="../assets/css/style.css">

     <script>
        document.addEventListener('DOMContentLoaded', function() {

    let dbDate = "<?php echo $row['Birthday']; ?>"; // 2002-03-01

    let parts = dbDate.split("-");

    let year = parseInt(parts[0]);
    let month = parseInt(parts[1]) - 1;
    let day = parseInt(parts[2]);

    let correctDate = new Date(year, month, day);

    flatpickr(".flatpickr", {
        dateFormat: "d-m-Y",
        defaultDate: correctDate,
        allowInput: true
    });

});
    </script>



</head>

<body>

    <!-- Header START -->
    <header class="navbar-light header-sticky">

        <!-- Logo Nav START -->
        <?php include 'agent-navbar.php'; ?>
        <!-- Logo Nav END -->
    </header>
    <!-- Header END -->


    <!-- **************** MAIN CONTENT START **************** -->
    <main>

        <!-- =======================
Menu item START -->
        <?php include 'agent-header.php'; ?>
        <!-- =======================
Menu item END -->
        <!-- =======================
Contact form and vector START -->
        <section class="pt-0 pt-lg-5">
            <div class="container">
                <div class="row g-4 g-lg-5 align-items-center">

                    <!-- Contact form START -->
                    <div class="col-lg-12">
                        <div class="card bg-light p-4">

                            <!-- Card header -->
                            <div class="card-header bg-light p-0 pb-3">
                                <h3 class="mb-0">Profile</h3>
                            </div>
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


                            <!-- Card body START -->
                            <div class="card-body p-0">
                                <form class="row g-4" method="POST" enctype="multipart/form-data" name="myform">
                                    <!-- Name -->
                                    <div class="col-md-6">
                                        <label class="form-label">First Name</label>
                                        <input type="text" class="form-control" value="<?php echo isset($row['FirstName']) ? $row['FirstName'] : '' ?>" name="fname">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Last Name</label>
                                        <input type="text" class="form-control" value="<?php echo isset($row['LastName']) ? $row['LastName'] : '' ?>" name="lname">
                                    </div>
                                    <!-- Email -->
                                    <div class="col-md-6">
                                        <label class="form-label">Email ID</label>
                                        <input type="text" class="form-control" value="<?php echo isset($row['Email']) ? $row['Email'] : '' ?>" name="email" disabled>
                                    </div>
                                    <!-- Mobile number -->
                                    <div class="col-6">
                                        <label class="form-label">Mobile</label>
                                        <input type="text" class="form-control" value="<?php echo isset($row['Mobile']) ? $row['Mobile'] : ''; ?>" name="mobile">
                                    </div>
                                    <!-- <div class="col-6">
                                        <label class="form-label">Date of Birth</label>
                                        <input type="text" class="form-control flatpickr" value="<php echo isset($row['Birthday']) ? $row['Birthday'] : '' ?>" name="birthday">
                                    </div> -->
                                    <div class="col-6">
                                        <label class="form-label">Date of Birth</label>
                                         <input type="text" class="form-control flatpickr" name="birthday">
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label">Gender</label>
                                        <select class="form-select" name="gender">
                                            <option value="male" <?php echo (isset($row['Gender']) && $row['Gender'] == 'male') ? 'selected' : ''; ?>>Male</option>
                                            <option value="female" <?php echo (isset($row['Gender']) && $row['Gender'] == 'female') ? 'selected' : ''; ?>>Female</option>
                                            <option value="other" <?php echo (isset($row['Gender']) && $row['Gender'] == 'other') ? 'selected' : ''; ?>>Other</option>
                                        </select>
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label">City</label>
                                        <input type="text" class="form-control" value="<?php echo isset($row['City']) ? $row['City'] : '' ?>" name="city">
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label">Country</label>
                                        <select class="form-select" name="country">
                                            <option value="">Select Country</option>
                                            <option value="India" <?php if(isset($row['Country']) && $row['Country'] == 'India') echo 'selected'; ?>>India</option>
                                        </select>
                                    </div>

                                    <div class="col-6">
                                        <label class="form-label">Profile Image</label>
                                        <input type="file" class="form-control" name="dImage" accept="image/jpeg,image/png">
                                        <!-- Preview -->
                                        <?php if(isset($row['DriverImage']) && $row['DriverImage'] != ''): ?>
                                            <img src="../assets/images/CabAgent/<?php echo $row['DriverImage']; ?>" style="max-width:150px;margin-top:10px;">
                                        <?php endif; ?>
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label">Agent License</label>
                                        <input type="text" class="form-control"
                                        value="<?php echo isset($row['License']) ? $row['License'] : '' ?>"
                                        name="License"
                                        oninput="this.value=this.value.toUpperCase()">
                                    </div>
                                    <!-- Message -->
                                    <div class="col-6">
                                        <label class="form-label">About Info</label>
                                        <textarea class="form-control ht-120" name="aboutInfo"><?php echo isset($row['AboutInfo']) ?  $row['AboutInfo'] : '' ?></textarea>
                                    </div>
                                    <!-- Checkbox -->

                                    <!-- Button -->
                                    <div class="col-12">
                                        <button class="btn btn-dark mb-0" name="submit" type="submit">Update</button>
                                    </div>
                                </form>
                            </div>
                            <!-- Card body END -->
                        </div>
                    </div>
                    <!-- Contact form END -->
                </div>
            </div>
        </section>
        <!-- =======================
Contact form and vector END -->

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
    <script src="../assets/vendor/apexcharts/js/apexcharts.min.js"></script>
    <script src="../assets/vendor/choices/js/choices.min.js"></script>
    <!-- <script src="assets/vendor/flatpickr/js/flatpickr.min.js"></script> -->

    <!-- ThemeFunctions -->
    <script src="../assets/js/functions.js"></script>
    <!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script> -->

<!-- ======= JS Form Validation & Image Preview ======= -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('form[name="myform"]');
    const imageInput = form.querySelector('input[name="dImage"]');

    // Image preview
    const preview = document.createElement('img');
    preview.style.maxWidth = '150px';
    preview.style.marginTop = '10px';
    preview.style.display = 'block';
    imageInput.parentNode.appendChild(preview);

    imageInput.addEventListener('change', function() {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
            }
            reader.readAsDataURL(file);
        } else {
            preview.src = '';
        }
    });

    // Single-alert form validation
    form.addEventListener('submit', function(e) {
        // First Name
        if (!/^[A-Za-z\s\-]{3,}$/.test(form.fname.value.trim())) {
           showToast("First name: min 3 letters, no numbers", 'danger');
            form.fname.focus();
            e.preventDefault();
            return false;
        }

        // Last Name
        if (!/^[A-Za-z\s\-]{1,}$/.test(form.lname.value.trim())) {
            showToast("Last name: min 1 letter, no numbers", 'danger');
            form.lname.focus();
            e.preventDefault();
            return false;
        }

        // Mobile
        if (!/^[6-9]\d{9}$/.test(form.mobile.value.trim())) {
           showToast("Mobile: 10 digits, starts with 6-9", 'danger');
            form.mobile.focus();
            e.preventDefault();
            return false;
        }

        // Birthday
        // Birthday
if (!form.birthday.value) {
    showToast("Birthday: required", 'danger');
    form.birthday.focus();
    e.preventDefault();
    return false;
}

let parts = form.birthday.value.split("-");

let day = parseInt(parts[0]);
let month = parseInt(parts[1]) - 1;
let year = parseInt(parts[2]);

const birth = new Date(year, month, day);

const today = new Date();
let age = today.getFullYear() - birth.getFullYear();

const m = today.getMonth() - birth.getMonth();
if (m < 0 || (m === 0 && today.getDate() < birth.getDate())) age--;

if (age < 18) {
   showToast("Birthday: must be at least 18 years old", 'danger');
    form.birthday.focus();
    e.preventDefault();
    return false;
}

        // Gender
        if (!form.gender.value.trim()) {
            showToast("Gender: required", 'danger');
            form.gender.focus();
            e.preventDefault();
            return false;
        }

        // City
        if (!/^[A-Za-z\s]{4,}$/.test(form.city.value.trim())) {
           showToast("City: min 4 letters", 'danger');
            form.city.focus();
            e.preventDefault();
            return false;
        }

        // Country
        if (!/^[A-Za-z\s]{4,}$/.test(form.country.value.trim())) {
            showToast("Must choose country", 'danger');
            form.country.focus();
            e.preventDefault();
            return false;
        }

        // License Validation (Indian Driving License)
        const licensePattern = /^[A-Z]{2}[ -]?[0-9]{2}[ -]?[0-9]{4}[ -]?[0-9]{7}$/;

        if (!licensePattern.test(form.License.value.trim())) {
           showToast("Enter valid Driving License (Example: AP0520123456789) with 15 character", 'danger');
            form.License.focus();
            e.preventDefault();
            return false;
        }

        // About Info
        if (form.aboutInfo.value.trim().length < 10) {
           showToast("About Info: min 10 characters", 'danger');
            form.aboutInfo.focus();
            e.preventDefault();
            return false;
        }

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