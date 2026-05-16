<?php
// Start session only if not started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

include('../db.php');

// Check if admin is logged in
// if (!isset($_SESSION['admin_id'])) {
//     header("Location: admin-sign-in");
//     exit();
// }

// Get admin username
// $uname = '';
// $adminemail = '';
// // $admin_id = $_SESSION['admin_id'];
// $sql = "SELECT * from adminlogin WHERE id = '$admin_id'";
// $result = $conn->query($sql);
// if ($result->num_rows > 0) {
//     $row = $result->fetch_assoc();
//     $uname = $row['username'];
//      $adminemail = $row['adminemail'];
// }

// Initialize errors array
$errors = [];

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize inputs
    $firstname = mysqli_real_escape_string($conn, trim($_POST['firstname']));
    $lastname  = mysqli_real_escape_string($conn, trim($_POST['lastname']));
    $email     = mysqli_real_escape_string($conn, trim($_POST['email']));
    $password  = trim($_POST['password']);
    $mobile    = mysqli_real_escape_string($conn, trim($_POST['mobile']));
    $birthday  = mysqli_real_escape_string($conn, trim($_POST['dob']));
    $gender    = isset($_POST['gender']) ? mysqli_real_escape_string($conn, $_POST['gender']) : '';
    $CarName   = mysqli_real_escape_string($conn, trim($_POST['CarName']));
    $CarModel  = mysqli_real_escape_string($conn, trim($_POST['CarModel']));
    $aboutinfo = mysqli_real_escape_string($conn, trim($_POST['aboutinfo']));

    // --- Server-side validations ---
    if (empty($firstname) || !preg_match("/^[A-Za-z\s]+$/", $firstname) || strlen($firstname) < 3) $errors[] = "First Name must contain at least 3 letters";
    if (empty($lastname)  || !preg_match("/^[A-Za-z\s]+$/", $lastname) || strlen($lastname) < 3)  $errors[] = "Last Name must contain at least 3 letters";
    if (empty($email)     || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Invalid Email";
    if (empty($password)) $errors[] = "Password is required";
    else $passwordHash = password_hash($password, PASSWORD_BCRYPT);
    if (empty($mobile) || !preg_match("/^[6-9]\d{9}$/", $mobile)) $errors[] = "Mobile number must be exactly 10 digits and start with 6-9";
    if (empty($gender))   $errors[] = "Gender is required";
    if (empty($birthday)) $errors[] = "Date of Birth required";
    else {
        $dob = new DateTime($birthday);
        $now = new DateTime();
        $age = $now->diff($dob)->y;
        if ($age < 18) $errors[] = "Agent must be at least 18 years old";
    }
    if (empty($CarName)   || !preg_match("/^[A-Za-z\s]+$/", $CarName) || strlen($CarName) < 3) $errors[] = "Car Name must contain at least 3 letters";
    if (empty($CarModel)  || !preg_match("/^[A-Za-z0-9\s]+$/", $CarModel) || preg_match_all("/[A-Za-z]/", $CarModel) < 3) $errors[] = "Car Model must contain at least 3 letters";
    if (empty($aboutinfo)) $errors[] = "About info required";

    // --- Handle image upload ---
    $UploadedFileName = '';
    if (isset($_FILES['offerimage']) && $_FILES['offerimage']['error'] === UPLOAD_ERR_OK) {
        $upload_directory = "../assets/images/CabDriver/";  // <-- Important: matches admin-agent-list
        $UploadedFileName  = basename($_FILES['offerimage']['name']);
        $TargetPath = $upload_directory . $UploadedFileName;
        $imageFileType = strtolower(pathinfo($TargetPath, PATHINFO_EXTENSION));

        $check = getimagesize($_FILES["offerimage"]["tmp_name"]);
        if ($check === false) $errors[] = "Uploaded file is not an image.";

        if ($_FILES["offerimage"]["size"] > 5000000) $errors[] = "File size must be less than 5MB.";

        $allowed_formats = ["jpg","jpeg","png","gif"];
        if (!in_array($imageFileType, $allowed_formats)) $errors[] = "Only JPG, JPEG, PNG, GIF allowed";

        if (empty($errors)) {
            if (!file_exists($upload_directory)) mkdir($upload_directory, 0777, true);
            if (!move_uploaded_file($_FILES["offerimage"]["tmp_name"], $TargetPath)) {
                $UploadedFileName = '';
                $errors[] = "Failed to upload image.";
            }
        }
    }

    // --- Insert into database if no errors ---
    if (empty($errors)) {
        $sql = "INSERT INTO driver 
(FirstName, LastName, Email, Password, Mobile, Birthday, Gender, City, Country, License, AboutInfo, DriverImage, AgentStatus)
VALUES 
('$firstname', '$lastname', '$email', '$passwordHash', '$mobile', '$birthday', '$gender', '', '', '', '$aboutinfo', '$UploadedFileName', 'Active')";
        if ($conn->query($sql) === TRUE) {
            $_SESSION['toast'] = "Agent registered successfully";
            $_SESSION['toast_type'] = "success";
            header("Location: admin-agent-list");
            exit();
        } else {
            $_SESSION['toast'] = "Database error: " . $conn->error;
            $_SESSION['toast_type'] = "danger";
        }
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <title>Add New Agent</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Google Fonts -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&amp;family=Poppins:wght@400;500;700&amp;display=swap">

    <!-- Vendor CSS -->
   <link rel="shortcut icon" href="../assets/images/image_bookyourtrips_logo.png">
    <link rel="stylesheet" href="../assets/vendor/font-awesome/css/all.min.css">
    <link rel="stylesheet" href="../assets/vendor/bootstrap-icons/bootstrap-icons.css">
    <link rel="stylesheet" href="../assets/vendor/choices/css/choices.min.css">
    <link rel="stylesheet" href="../assets/vendor/overlay-scrollbar/css/overlayscrollbars.min.css">
    <link rel="stylesheet" href="../assets/vendor/flatpickr/css/flatpickr.min.css">
    <!-- Theme CSS -->
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>
<main>

    <!-- Sidebar -->
    <?php include "admin-sidebar.php"; ?>

    <div class="page-content">

        <div>
        <!-- Navbar -->
        <?php include "admin-navbar.php"; ?>
</div>
        <!-- PAGE CONTENT -->
    <section class="pb-0">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center">
                    <h1 class="fs-2 mb-2">Add New Agent</h1>
                </div>
            </div>
        </div>
    </section>



    <section class="pt-3">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 col-xl-12">
                    <div class="card border">
                        <div class="card-header border-bottom">
                            <h4 class="card-header-title">Personal Information</h4>
                        </div>
                        <div class="card-body">
                            <?php if (!empty($errors)): ?>
                                <script>
                                    document.addEventListener("DOMContentLoaded", function() {
                                        showToast("<?php echo addslashes($errors[0]); ?>", "danger");
                                    });
                                </script>
                            <?php endif; ?>
                            <form name="myform" method="post" enctype="multipart/form-data" onsubmit="return validateForm();" class="row g-3">
                                <!-- First Name -->
                                <div class="col-md-6">
                                    <label>First Name<span class="text-danger">*</span></label>
                                    <input type="text" name="firstname" class="form-control">
                                </div>

                                <!-- Last Name -->
                                <div class="col-md-6">
                                    <label>Last Name<span class="text-danger">*</span></label>
                                    <input type="text" name="lastname" class="form-control">
                                </div>

                                <!-- Email -->
                                <div class="col-md-6">
                                    <label>Email<span class="text-danger">*</span></label>
                                    <input type="email" name="email" class="form-control">
                                </div>

                                <!-- Password -->
                                <div class="col-md-6">
                                <label>Password<span class="text-danger">*</span></label>
                                <div class="input-group">
                                <input type="password" name="password" id="password" class="form-control">
                                <span class="input-group-text" onclick="togglePassword()" style="cursor:pointer;">
                                <i class="bi bi-eye" id="eyeIcon"></i>
                                </span>
                                </div>
                                </div>

                                 <!-- Mobile -->
                                <div class="col-md-6">
                                    <label>Mobile<span class="text-danger">*</span></label>
                                    <input type="text" name="mobile" class="form-control" maxlength="10">
                                </div>

                                <!-- DOB -->
                                <div class="col-md-6">
                                    <label>Date of Birth<span class="text-danger">*</span></label>
                                    <input type="text" name="dob" class="form-control flatpickr" placeholder="YYYY-MM-DD">
                                </div>

                                <!-- Car Name -->
                                <div class="col-md-6">
                                    <label>Car Name<span class="text-danger">*</span></label>
                                    <input type="text" name="CarName" class="form-control">
                                </div>

                                <!-- Car Model -->
                                <div class="col-md-6">
                                    <label>Car Model<span class="text-danger">*</span></label>
                                    <input type="text" name="CarModel" class="form-control">
                                </div>

                                <!-- Gender -->
                                <div class="col-md-6">
                                    <label>Gender<span class="text-danger">*</span></label>
                                    <div class="d-flex gap-4">
                                        <input type="radio" name="gender" value="Male"> Male
                                        <input type="radio" name="gender" value="Female"> Female
                                        <input type="radio" name="gender" value="Others"> Others
                                    </div>
                                </div>

                                <!-- Image -->
                                <div class="col-md-6">
                                    <label>Agent Image</label>
                                    <input type="file" name="offerimage" class="form-control">
                                </div>

                                <!-- About -->
                                <div class="col-12">
                                    <label>About</label>
                                    <textarea name="aboutinfo" class="form-control" rows="3"></textarea>
                                </div>

                                <div class="col-12 text-center">
                                    <button type="submit" class="btn btn-primary">Submit</button>
                                    <a href="admin-agent-list" class="btn btn-secondary">Back</a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
</main>


<!-- Vendor JS -->

<script>
// Client-side validation
function calculateAge(dob) {
    const birthDate = new Date(dob);
    const today = new Date();
    let age = today.getFullYear() - birthDate.getFullYear();
    const m = today.getMonth() - birthDate.getMonth();
    if (m < 0 || (m === 0 && today.getDate() < birthDate.getDate())) age--;
    return age;
}

function togglePassword() {

const pass = document.getElementById("password");
const eye = document.getElementById("eyeIcon");

if(pass.type === "password"){
pass.type = "text";
eye.classList.remove("bi-eye");
eye.classList.add("bi-eye-slash");
}else{
pass.type = "password";
eye.classList.remove("bi-eye-slash");
eye.classList.add("bi-eye");
}

}

function validateForm(){

const form = document.forms["myform"];

const fname = form["firstname"].value.trim();
const lname = form["lastname"].value.trim();
const email = form["email"].value.trim();
const password = form["password"].value.trim();
const mobile = form["mobile"].value.trim();
const dob = form["dob"].value.trim();
const carname = form["CarName"].value.trim();
const carmodel = form["CarModel"].value.trim();
const aboutinfo = form["aboutinfo"].value.trim();

const gender = document.querySelector('input[name="gender"]:checked');

const nameRegex = /^[A-Za-z\s]+$/;
const alphaNumRegex = /^[A-Za-z0-9\s]+$/;
const emailRegex = /^[a-zA-Z][a-zA-Z0-9._%+-]*@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
const mobileRegex = /^[6-9]\d{9}$/;

const passwordRegex = /^(?=.*[A-Z])(?=.*[0-9])(?=.*[!@#$%^&*]).{8,}$/;



if(fname === ""){
showToast("First Name is required");
form["firstname"].focus();
return false;
}

if(!nameRegex.test(fname)){
showToast("First Name should contain letters only");
form["firstname"].focus();
return false;
}

if(fname.length < 3){
showToast("First Name must contain at least 3 letters");
form["firstname"].focus();
return false;
}


if(lname === ""){
showToast("Last Name is required");
form["lastname"].focus();
return false;
}

if(!nameRegex.test(lname)){
showToast("Last Name should contain letters only");
form["lastname"].focus();
return false;
}

if(lname.length < 3){
showToast("Last Name must contain at least 3 letters");
form["lastname"].focus();
return false;
}


// Email
if(email === ""){
showToast("Email is required");
form["email"].focus();
return false;
}

if(!emailRegex.test(email)){
showToast("Enter valid email like username@gmail.com");
form["email"].focus();
return false;
}


// Password
if(password === ""){
showToast("Password is required");
form["password"].focus();
return false;
}

if(!passwordRegex.test(password)){
showToast("Password must contain minimum 8 characters, 1 capital letter, 1 number and 1 special character");
form["password"].focus();
return false;
}


// Mobile
if(mobile === ""){
showToast("Mobile number is required");
form["mobile"].focus();
return false;
}

if(mobile.length !== 10){
showToast("Mobile number must be exactly 10 digits");
form["mobile"].focus();
return false;
}

if(!mobileRegex.test(mobile)){
showToast("Mobile number must start with 6-9");
form["mobile"].focus();
return false;
}


// DOB
if(dob === ""){
showToast("Date of Birth is required");
form["dob"].focus();
return false;
}

if(calculateAge(dob) < 18){
showToast("Agent must be at least 18 years old");
form["dob"].focus();
return false;
}





if(carname === ""){
showToast("Car Name is required");
form["CarName"].focus();
return false;
}

if(!nameRegex.test(carname)){
showToast("Car Name should contain letters only");
form["CarName"].focus();
return false;
}

if(carname.length < 3){
showToast("Car Name must contain at least 3 letters");
form["CarName"].focus();
return false;
}


if(carmodel === ""){
showToast("Car Model is required");
form["CarModel"].focus();
return false;
}

if(!alphaNumRegex.test(carmodel)){
showToast("Car Model should contain letters and numbers only");
form["CarModel"].focus();
return false;
}

const letterCount = (carmodel.match(/[a-zA-Z]/g) || []).length;
if(letterCount < 3){
showToast("Car Model must contain at least 3 letters");
form["CarModel"].focus();
return false;
}

// Gender
if(!gender){
showToast("Please select Gender");
return false;
}

// About
if(aboutinfo === ""){
showToast("About information is required");
form["aboutinfo"].focus();
return false;
}

return true;

}

</script>


<script src="../assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js"></script>

<script src="../assets/vendor/choices/js/choices.min.js"></script>

<script src="../assets/vendor/overlay-scrollbar/js/overlayscrollbars.min.js"></script>

<script src="../assets/vendor/flatpickr/js/flatpickr.min.js"></script>

<script src="../assets/js/functions.js"></script>

<script>
// Initialize flatpickr
flatpickr(".flatpickr", { dateFormat: "Y-m-d" });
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