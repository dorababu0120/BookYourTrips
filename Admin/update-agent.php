<?php
session_start();
include('../db.php');

if (isset($_GET['Agent'])) {
    $agent_id = $_GET['Agent'];

    $sql = "SELECT * FROM driver WHERE id = '$agent_id'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
    }
}

if (isset($_POST['submit'])) {
    $agent_id = $_GET['Agent']; 
    $fname = mysqli_real_escape_string($conn, $_POST['fname']);
    $lname = mysqli_real_escape_string($conn, $_POST['lname']);
    $mobile = mysqli_real_escape_string($conn, $_POST['mobile']);
    $birthday = mysqli_real_escape_string($conn, $_POST['birthday']);
    $gender = mysqli_real_escape_string($conn, $_POST['gender']);
    $cName = mysqli_real_escape_string($conn, $_POST['cName']);
    $cModel = mysqli_real_escape_string($conn, $_POST['cModel']);
    $aboutInfo = mysqli_real_escape_string($conn, $_POST['aboutInfo']);
    $agentStatus = mysqli_real_escape_string($conn, $_POST['AgentStatus']);
    $license = mysqli_real_escape_string($conn, $_POST['license']);

    $update_success = false;

    if (isset($_FILES['dImage']) && $_FILES['dImage']['error'] === UPLOAD_ERR_OK) {
        $upload_directory = "../assets/images/CabAgent/";
        $UploadedFileName = basename($_FILES['dImage']['name']);
        $TargetPath = $upload_directory . $UploadedFileName;

        if (move_uploaded_file($_FILES['dImage']['tmp_name'], $TargetPath)) {
            $sql = "UPDATE driver SET FirstName='$fname', LastName='$lname', Mobile='$mobile', Birthday='$birthday', Gender='$gender', City='$cName', Country='$cModel', License='$license', aboutInfo='$aboutInfo', DriverImage='$UploadedFileName', AgentStatus='$agentStatus' WHERE id='$agent_id'";

            if ($conn->query($sql) === TRUE) {
                $_SESSION['toast'] = "Record updated successfully";
                $_SESSION['toast_type'] = "success";
                $update_success = true;
            } else {
                $_SESSION['toast'] = "Error updating record: " . $conn->error;
                $_SESSION['toast_type'] = "danger";
            }
        } else {
            $_SESSION['toast'] = "Error uploading file.";
            $_SESSION['toast_type'] = "danger";
        }
    } else {
        $sql = "UPDATE driver SET FirstName='$fname', LastName='$lname', Mobile='$mobile', Birthday='$birthday', Gender='$gender', City='$cName', Country='$cModel', License='$license', aboutInfo='$aboutInfo', AgentStatus='$agentStatus' WHERE id='$agent_id'";

        if ($conn->query($sql) === TRUE) {
            $_SESSION['toast'] = "Record updated successfully";
            $_SESSION['toast_type'] = "success";
            $update_success = true;
        } else {
            $_SESSION['toast'] = "Error updating record: " . $conn->error;
            $_SESSION['toast_type'] = "danger";
        }
    }

    if ($update_success) {
        header("Location: admin-agent-list");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <title>Update Agent</title>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Favicon -->
    <link rel="shortcut icon" href="../assets/images/image_bookyourtrips_logo.png">

    <!-- Google Font -->
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&family=Poppins:wght@400;500;700&display=swap">

    <!-- Plugins CSS -->
    <link rel="stylesheet" href="../assets/vendor/font-awesome/css/all.min.css">
    <link rel="stylesheet" href="../assets/vendor/bootstrap-icons/bootstrap-icons.css">
    <link rel="stylesheet" href="../assets/vendor/overlay-scrollbar/css/overlayscrollbars.min.css">
    <link rel="stylesheet" href="../assets/vendor/choices/css/choices.min.css">

    <!-- Theme CSS -->
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

    <main>
        <!-- Sidebar -->
        <?php include "admin-sidebar.php"; ?>

        <div class="page-content">

            <div>
                <?php include "admin-navbar.php"; ?>
            </div>

            <section class="pt-0 pt-sm-5">
                <div class="container">
                    <div class="row g-0 g-sm-5 align-items-center">

                        <div class="col-lg-12">
                            <div class="card bg-light p-4">
                                <div class="card-header bg-light p-0 pb-3">
                                    <h3 class="mb-0">Agent Details</h3>
                                </div>


                                <div class="card-body p-0">
                                    <form class="row g-4" method="POST" enctype="multipart/form-data" name="agentForm">
                                        <!-- First & Last Name -->
                                        <div class="col-md-6">
                                            <label class="form-label">First Name</label>
                                            <input type="text" class="form-control"
                                                value="<?php echo isset($row['FirstName']) ? $row['FirstName'] : '' ?>"
                                                name="fname">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Last Name</label>
                                            <input type="text" class="form-control"
                                                value="<?php echo isset($row['LastName']) ? $row['LastName'] : '' ?>"
                                                name="lname">
                                        </div>

                                        <!-- Email -->
                                        <div class="col-md-6">
                                            <label class="form-label">Email ID</label>
                                            <input type="text" class="form-control"
                                                value="<?php echo isset($row['Email']) ? $row['Email'] : '' ?>"
                                                name="email" disabled>
                                        </div>

                                        <!-- Mobile & Birthday -->
                                        <div class="col-md-6">
                                            <label class="form-label">Mobile</label>
                                            <input type="text" class="form-control"
                                                value="<?php echo isset($row['Mobile']) ? $row['Mobile'] : ''; ?>"
                                                name="mobile">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Date of Birth</label>
                                            <input type="date" class="form-control" name="birthday" id="birthday"
                                                value="<?php echo isset($row['Birthday']) ? $row['Birthday'] : ''; ?>">
                                        </div>




                                        <!-- Gender -->
                                        <div class="col-md-6">
                                            <label class="form-label">Gender</label>
                                            <select class="form-select" name="gender">
                                                <option value="">Select Gender</option>
                                                <option value="Male" <?php if (isset($row['Gender']) && $row['Gender'] == 'Male') echo 'selected'; ?>>Male</option>
                                                <option value="Female" <?php if (isset($row['Gender']) && $row['Gender'] == 'Female') echo 'selected'; ?>>Female</option>
                                                <option value="Other" <?php if (isset($row['Gender']) && $row['Gender'] == 'Other') echo 'selected'; ?>>Other</option>
                                            </select>
                                        </div>

                                        <!-- City & Country -->
                                        <div class="col-md-6">
                                            <label class="form-label">City</label>
                                            <input type="text" class="form-control"
                                                value="<?php echo isset($row['City']) ? $row['City'] : '' ?>"
                                                name="cName">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Country</label>
                                            <select class="form-select" name="cModel">
                                                <option value="">Select Country</option>
                                                <option value="India" <?php if (isset($row['Country']) && $row['Country'] == 'India')
                                                    echo 'selected'; ?>>India</option>
                                            </select>
                                        </div>

                                        <!-- License & Profile Image -->

                                        <div class="col-md-6">
                                            <label class="form-label">License</label>
                                            <input type="text" class="form-control"
                                                value="<?php echo isset($row['License']) ? $row['License'] : '' ?>"
                                                name="license" placeholder="Example: AP0520123456789"
                                                style="text-transform:uppercase">
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label">Profile Image</label>
                                            <input type="file" class="form-control" name="dImage"
                                                accept="image/jpeg,image/png">
                                            <!-- Preview -->
                                            <?php if (isset($row['DriverImage']) && $row['DriverImage'] != ''): ?>
                                                <img src="../assets/images/CabAgent/<?php echo $row['DriverImage']; ?>"
                                                    style="max-width:150px;margin-top:10px;">
                                            <?php endif; ?>
                                        </div>

                                        <!-- Agent Status & About -->
                                        <div class="col-md-6">
                                            <label class="form-label">Agent Status</label>
                                            <select class="form-select js-choice" name="AgentStatus">
                                                <option value="">Select Category</option>
                                                <option value="Active" <?php if ($row['AgentStatus'] == 'Active')
                                                    echo 'selected'; ?>>Active</option>
                                                <option value="Inactive" <?php if ($row['AgentStatus'] == 'Inactive')
                                                    echo 'selected'; ?>>Inactive</option>
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">About Info</label>
                                            <textarea class="form-control ht-120"
                                                name="aboutInfo"><?php echo isset($row['AboutInfo']) ? $row['AboutInfo'] : '' ?></textarea>
                                        </div>

                                        <div class="col-12 text-center">
                                            <button class="btn btn-dark mb-0" name="submit"
                                                type="submit">Update</button>
                                            <a href="cab-agent-list" class="btn btn-md btn-primary mb-0">Back</a>
                                        </div>

                                    </form>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </section>

    </main>

    <!-- Bootstrap JS -->
    <script src="../assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/vendor/overlay-scrollbar/js/overlayscrollbars.min.js"></script>
    <script src="../assets/vendor/choices/js/choices.min.js"></script>
    <script src="../assets/js/functions.js"></script>

    <!-- ======= JS Form Validation & Image Preview ======= -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const form = document.querySelector('form[name="agentForm"]');
            const imageInput = form.querySelector('input[name="dImage"]');

            // Image preview
            const preview = document.createElement('img');
            preview.style.maxWidth = '150px';
            preview.style.marginTop = '10px';
            preview.style.display = 'block';
            imageInput.parentNode.appendChild(preview);

            imageInput.addEventListener('change', function () {
                const file = this.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function (e) {
                        preview.src = e.target.result;
                    }
                    reader.readAsDataURL(file);
                } else {
                    preview.src = '';
                }
            });

            // Single-alert form validation
            form.addEventListener('submit', function (e) {
                // First Name
                if (!/^[A-Za-z\s\-]{3,}$/.test(form.fname.value.trim())) {
                    showToast("First name: min 3 letters, no numbers.");
                    form.fname.focus();
                    e.preventDefault();
                    return false;
                }

                // Last Name
                if (!/^[A-Za-z\s\-]{3,}$/.test(form.lname.value.trim())) {
                    showToast("Last name: min 3 letters, no numbers.");
                    form.lname.focus();
                    e.preventDefault();
                    return false;
                }

                // Mobile
                if (!/^[6-9]\d{9}$/.test(form.mobile.value.trim())) {
                    showToast("Mobile: 10 digits, starts with 6-9.");
                    form.mobile.focus();
                    e.preventDefault();
                    return false;
                }

                // Birthday
                if (!form.birthday.value) {
                    showToast("Birthday: required.");
                    form.birthday.focus();
                    e.preventDefault();
                    return false;
                }
                const birth = new Date(form.birthday.value);
                const today = new Date();
                let age = today.getFullYear() - birth.getFullYear();
                const m = today.getMonth() - birth.getMonth();
                if (m < 0 || (m === 0 && today.getDate() < birth.getDate())) age--;
                if (age < 18) {
                    showToast("Birthday: must be at least 18 years old.");
                    form.birthday.focus();
                    e.preventDefault();
                    return false;
                }

                // Gender
                if (!form.gender.value.trim()) {
                    showToast("Gender: required.");
                    form.gender.focus();
                    e.preventDefault();
                    return false;
                }

                // City
                if (!/^[A-Za-z\s]{4,}$/.test(form.cName.value.trim())) {
                    showToast("City: min 4 letters.");
                    form.cName.focus();
                    e.preventDefault();
                    return false;
                }

                // Country
                if (!/^[A-Za-z\s]{4,}$/.test(form.cModel.value.trim())) {
                    showToast("Must choose country");
                    form.cModel.focus();
                    e.preventDefault();
                    return false;
                }

                // License Validation (Indian Driving License)
                const licensePattern = /^[A-Z]{2}[ -]?[0-9]{2}[ -]?[0-9]{4}[ -]?[0-9]{7}$/;

                if (!licensePattern.test(form.license.value.trim())) {
                    showToast("Enter valid Driving License (Example: AP0520123456789) with 15 character");
                    form.license.focus();
                    e.preventDefault();
                    return false;
                }

                // About Info
                var aboutVal = form.aboutInfo.value.trim();
                if (aboutVal === '') {
                    showToast("About Info: required.");
                    form.aboutInfo.focus();
                    e.preventDefault();
                    return false;
                }
                if (!/^[A-Za-z\s]{5,}[A-Za-z0-9\s.,!'\-\n]*$/.test(aboutVal)) {
                    showToast("About Info: must start with at least 5 letters.");
                    form.aboutInfo.focus();
                    e.preventDefault();
                    return false;
                }

                // Agent Status
                if (!['Active', 'Inactive'].includes(form.AgentStatus.value)) {
                    showToast("Agent Status: required (Active or Inactive).");
                    form.AgentStatus.focus();
                    e.preventDefault();
                    return false;
                }

            });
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
</body>

</html>