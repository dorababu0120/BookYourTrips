<?php

session_start();
include('../db.php');
$username = $_SESSION['agentemail'];
$result = mysqli_query($conn, "SELECT * FROM agentlogin WHERE agentemail = '$username'");
$userDetails = mysqli_fetch_assoc($result);
$id = $userDetails['agentid'];
?>

<?php
include('../db.php');

if (!isset($_GET['hotelId'])) {
    die("Hotel ID missing");
}

$hotelId = $_GET['hotelId'];

// Fetch hotel main data
$sql = "SELECT * FROM hotelnew WHERE hotelId = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $hotelId);
$stmt->execute();
$result = $stmt->get_result();
$hotel = $result->fetch_assoc();

// Fetch room details
$roomSql = "SELECT * FROM hoteldetails WHERE hotelId = ?";
$roomStmt = $conn->prepare($roomSql);
$roomStmt->bind_param("i", $hotelId);
$roomStmt->execute();
$roomResult = $roomStmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Agent Listings | BookYourTrips</title>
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
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Plugins CSS -->
    <link rel="stylesheet" type="text/css" href="../assets/vendor/font-awesome/css/all.min.css">
    <link rel="stylesheet" type="text/css" href="../assets/vendor/bootstrap-icons/bootstrap-icons.css">
    <link rel="stylesheet" type="text/css" href="../assets/vendor/apexcharts/css/apexcharts.css">
    <link rel="stylesheet" type="text/css" href="../assets/vendor/choices/css/choices.min.css">

    <!-- Theme CSS -->
    <link rel="stylesheet" type="text/css" href="../assets/css/style.css">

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

   <style>

form#hotelForm {
    max-width: 900px;
    margin: 30px auto; /* horizontally center with margin top */
    background: #fff;
    padding: 25px 30px;
    border-radius: 10px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

/* Section headings */
form#hotelForm h3 {
    background: #f0f0f0;
    padding: 10px 15px;
    border-radius: 5px;
    margin-top: 20px;
}

/* Labels styling */
form#hotelForm label {
    display: block;
    margin-top: 15px;
    font-weight: 600;
}

/* Inputs & Textareas */
form#hotelForm input[type="text"],
form#hotelForm input[type="number"],
form#hotelForm input[type="file"],
form#hotelForm textarea,
form#hotelForm select {
    width: 100%;
    padding: 8px 10px;
    margin-top: 5px;
    border: 1px solid #ccc;
    border-radius: 5px;
    box-sizing: border-box;
    font-size: 14px;
}

/* Textarea resize */
form#hotelForm textarea {
    resize: vertical;
}

/* Room block */
.room-block {
    border: 1px solid #dcdcdc;
    padding: 15px;
    border-radius: 8px;
    margin-top: 15px;
    background-color: #fafafa;
}

/* Images inside the form */
.room-block img,
#hotelPreview {
    display: block;
    max-width: 200px;
    margin-top: 10px;
    margin-bottom: 10px;
    border-radius: 5px;
    border: 1px solid #ccc;
}

/* Submit button */
.submit-btn {
    display: block;
    width: 100%;
    padding: 12px;
    background-color: #2d89ff;
    color: #fff;
    font-size: 16px;
    font-weight: 600;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    margin-top: 25px;
    transition: background 0.3s ease;
}

.submit-btn:hover {
    background-color: #1b6fe0;
}

/* HR line */
form#hotelForm hr {
    border: 0;
    border-top: 1px solid #ddd;
    margin: 20px 0;
}
</style>
<form id="hotelForm" action="update-hotel.php" method="POST" enctype="multipart/form-data" novalidate>
    <input type="hidden" name="hotelId" value="<?= htmlspecialchars($hotel['hotelId'], ENT_QUOTES, 'UTF-8') ?>">
    <input type="hidden" name="existingHotelImg" value="<?= htmlspecialchars($hotel['hotelimg'], ENT_QUOTES, 'UTF-8') ?>">


    <h3>Hotel Edit</h3>

    <label>Hotel Name *</label>
    <input type="text" name="hotelname" value="<?= htmlspecialchars($hotel['hotelname'], ENT_QUOTES, 'UTF-8') ?>" required minlength="3">

    <label>Short Description *</label>
    <textarea name="shortdesc" required minlength="10"><?= htmlspecialchars($hotel['shortdesc'], ENT_QUOTES, 'UTF-8') ?></textarea>

    <label>Advantages</label>
    <textarea name="advantages"><?= htmlspecialchars($hotel['advantages'], ENT_QUOTES, 'UTF-8') ?></textarea>

    <label>City *</label>
    <input type="text" name="city" value="<?= htmlspecialchars($hotel['city'], ENT_QUOTES, 'UTF-8') ?>">

    <label>State *</label>
    <select class="form-select js-choice" data-search-enabled="true" name="state" required>
        <option value="">Select state</option>
        <option value="Andhra Pradesh" <?= $hotel['state'] == 'Andhra Pradesh' ? 'selected' : '' ?>>Andhra Pradesh</option>
        <option value="Telangana" <?= $hotel['state'] == 'Telangana' ? 'selected' : '' ?>>Telangana</option>
    </select>

    <label>Street</label>
    <input type="text" name="street" value="<?= htmlspecialchars($hotel['street'], ENT_QUOTES, 'UTF-8') ?>">

    <label>Latitude *</label>
    <input type="text" name="latitude" value="<?= htmlspecialchars($hotel['latitude'], ENT_QUOTES, 'UTF-8') ?>" pattern="^-?\d+(\.\d+)?$" title="Enter valid latitude">

    <label>Longitude *</label>
    <input type="text" name="longitude" value="<?= htmlspecialchars($hotel['longitude'], ENT_QUOTES, 'UTF-8') ?>" pattern="^-?\d+(\.\d+)?$" title="Enter valid longitude">

    <label>Detailed Description *</label>
    <textarea name="detaildesc" required minlength="20"><?= htmlspecialchars($hotel['detaildesc'], ENT_QUOTES, 'UTF-8') ?></textarea>

    <label>Total Floors *</label>
    <input type="number" name="totalfloors" value="<?= htmlspecialchars($hotel['totalfloors'], ENT_QUOTES, 'UTF-8') ?>" min="1">

    <label>Total Rooms *</label>
    <input type="number" name="totalrooms" value="<?= htmlspecialchars($hotel['totalrooms'], ENT_QUOTES, 'UTF-8') ?>" min="1" max="100">

    <label>Room Area (sq.ft) *</label>
    <input type="number" name="roomarea" value="<?= htmlspecialchars($hotel['roomarea'], ENT_QUOTES, 'UTF-8') ?>" min="1" max="10000">

    <!-- Hotel Image -->
                              <script>
                                            document.addEventListener('change', function (event) {
                                                const target = event.target;
                                                if (target && (target.id === 'image' || target.id === 'image-2' || target.id === 'image3')) {
                                                    validateFiles(target);
                                                }
                                            });

                                            function validateFiles(inputElement) {
                                                const allowedTypes = ['image/jpeg', 'image/png', 'image/jpg'];
                                                const files = inputElement.files;
                                                const errorMsg = document.createElement('p');
                                                errorMsg.style.color = 'red';
                                                errorMsg.className = 'fileError'; // Changed to className to handle multiple inputs

                                                // Remove previous error message if it exists for this input
                                                const prevErrorMsg = inputElement.parentNode.querySelector('.fileError');
                                                if (prevErrorMsg) {
                                                    prevErrorMsg.remove();
                                                }

                                                // Validate file types for all inputs
                                                for (let i = 0; i < files.length; i++) {
                                                    if (!allowedTypes.includes(files[i].type)) {
                                                        errorMsg.innerText = 'Only JPG, JPEG, and PNG files are allowed.';
                                                        inputElement.parentNode.appendChild(errorMsg); // Append error message to parent element
                                                        inputElement.value = ''; // Clear the input value
                                                        return; // Return to prevent further execution
                                                    }
                                                }

                                                // Check if at least 1 files are uploaded for image3 input only
                                                if (inputElement.id === 'image3') {
                                                    if (files.length > 0 && files.length < 1) {
                                                        errorMsg.innerText = 'Please upload at least 1 image.';
                                                        inputElement.parentNode.appendChild(errorMsg); // Append error message to parent element
                                                        inputElement.value = ''; // Clear the input value
                                                        return; // Return to prevent further execution
                                                    }
                                                }

                                                // Check if at least 1 files are uploaded for first two inputs
                                                if ((inputElement.id === 'image' || inputElement.id === 'image-2') && files.length > 0 && files.length < 1) {
                                                    errorMsg.innerText = 'Please upload at least 1 image.';
                                                    inputElement.parentNode.appendChild(errorMsg); // Append error message to parent element
                                                    inputElement.value = ''; // Clear the input value
                                                    return; // Return to prevent further execution
                                                }
                                            }
                                        </script>
                                            <!-- Card header -->
                                            <div class="card-header border-bottom">
                                                <!-- Title -->
                                                <h5 class="mb-0">Upload Images</h5>
                                            </div>

                                            <!-- Card body START -->
                                            <div class="card-body">
                                                <div class="row g-3">
                                                    <!-- Thumbnail image -->
                                                    <div class="col-12">
                                                        <label class="form-label">Upload thumbnail image (Optional)</label>
                                                       <input type="file" name="hotelimg[]" multiple>
                                                        <p class="small mb-0 mt-2"><b>Note:</b> Only JPG, JPEG, and PNG.
                                                            Our suggested dimensions are 600px * 450px. The larger image
                                                            will be cropped to 4:3 to fit our thumbnails/previews.</p>
                                                    </div>
                                                     </div>
                                                      </div>
    <h3>Rooms</h3>

    <?php $i = 0; while ($room = $roomResult->fetch_assoc()): ?>
    <div class="room-block">
        <input type="hidden" name="roomId[]" value="<?= htmlspecialchars($room['hotelDetailId'], ENT_QUOTES, 'UTF-8') ?>">
        <input type="hidden" name="existingRoomImg[<?php echo $i; ?>]" value="<?= htmlspecialchars($room['img'], ENT_QUOTES, 'UTF-8') ?>">


        <label>Room No *</label>
        <input type="number" name="roomno[]" value="<?= htmlspecialchars($room['roomno'], ENT_QUOTES, 'UTF-8') ?>" min="1">

        <label>Room Name *</label>
        <input type="text" name="roomtype[]" value="<?= htmlspecialchars($room['roomname'], ENT_QUOTES, 'UTF-8') ?>" minlength="2">

        <label>Price *</label>
        <input type="number" name="roomprice[]" value="<?= htmlspecialchars($room['price'], ENT_QUOTES, 'UTF-8') ?>" min="0">

        <label>Discount *</label>
        <input type="number" name="roomdisc[]" value="<?= htmlspecialchars($room['discount'], ENT_QUOTES, 'UTF-8') ?>" min="0" max="100">

        <label>Tax *</label>
        <input type="number" name="tax[]" value="<?= htmlspecialchars($room['tax'], ENT_QUOTES, 'UTF-8') ?>" min="0" max="100">

        <!-- <label>Staff Language *</label>
        <input type="text" name="stafflanguage[]" value="<?= htmlspecialchars($room['stafflanguage'], ENT_QUOTES, 'UTF-8') ?>" minlength="2">

        <label>Security & Safety *</label>
        <input type="text" name="safetysecurity[]" value="<?= htmlspecialchars($room['safetysecurity'], ENT_QUOTES, 'UTF-8') ?>" minlength="5"> -->

        <!-- Room Image -->
   <div class="col-md-6">
                                                    <label class="form-label">Room thumbnail image (Optional)</label>
                                                  <input class="form-control" type="file" name="roomimg[<?php echo $i; ?>][]" id="image3"
       accept="image/gif, image/jpeg, image/png" multiple>
                                                </div>
                                                 </div>
    <hr>
    
    <?php $i++; endwhile; ?>

    <button type="submit" class="submit-btn">Update Hotel</button>
</form>

<script>
function previewImage(input, previewId) {
    const preview = document.getElementById(previewId);
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.style.display = 'block';
        }
        reader.readAsDataURL(input.files[0]);
    } else {
        preview.src = '#';
        preview.style.display = 'none';
    }
}
</script>
<div class="toast-container position-fixed top-0 end-0 p-3">
  <div id="liveToast" class="toast align-items-center text-bg-danger border-0" role="alert">
    <div class="d-flex">
      <div class="toast-body" id="toastMessage"></div>
      <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
    </div>
  </div>
</div>
<?php
if(isset($_SESSION['toast'])){
    $message = $_SESSION['toast'];
    $type = $_SESSION['toast_type'];

    echo "<script>
        document.addEventListener('DOMContentLoaded', function() {
            showToast('$message','$type');
        });
    </script>";

    unset($_SESSION['toast']);
    unset($_SESSION['toast_type']);
}
?>
<script>
document.getElementById('hotelForm').addEventListener('submit', async function(e) {
    e.preventDefault(); // prevent default form submission

    const form = this;

    // --- Validation ---
    const generalPattern = /^[a-zA-Z][a-zA-Z\s,.-]{2,}$/;
    const isNumber = /^\d+$/;
    const latLongPattern = /^-?\d+(\.\d+)?$/;

    const hotelName = form.hotelname.value.trim();
    const shortDesc = form.shortdesc.value.trim();
    const advantages = form.advantages.value.trim();
    const city = form.city.value.trim();
    const state = form.state.value.trim();
    const latitude = form.latitude.value.trim();
    const longitude = form.longitude.value.trim();
    const detailDesc = form.detaildesc.value.trim();
    const totalFloors = form.totalfloors.value.trim();
    const totalRoomsCount = form.totalrooms.value.trim();
    const roomArea = form.roomarea.value.trim();

    if(!hotelName || !generalPattern.test(hotelName)){ showToast('Hotel Name must start with a letter, be at least 3 characters long, and contain only letters, spaces, commas, hyphens, or full stops.', 'danger'); return; }
    if(!shortDesc || !generalPattern.test(shortDesc)){ 
        showToast('Short Description must start with a letter, be at least 3 characters long, and contain only letters, spaces, commas, hyphens, or full stops.', 'danger'); 
        return; 
    }
    if(advantages && !generalPattern.test(advantages)){
        showToast('Advantages must start with a letter, be at least 3 characters long, and contain only letters, spaces, commas, hyphens, or full stops.', 'danger');
        return;
    }
    if(!city || !/^[a-zA-Z\s]+$/.test(city)){ showToast('City must contain only letters.', 'danger'); return; }
    if(!state){ showToast('Please select a State.', 'danger'); return; }
    if(!latitude || !latLongPattern.test(latitude)){ showToast('Latitude invalid.', 'danger'); return; }
    if(!longitude || !latLongPattern.test(longitude)){ showToast('Longitude invalid.', 'danger'); return; }
    if(!detailDesc || !generalPattern.test(detailDesc)){ 
        showToast('Detailed Description must start with a letter, be at least 3 characters long, and contain only letters, spaces, commas, hyphens, or full stops.', 'danger'); 
        return; 
    }
    if(!totalFloors || !isNumber.test(totalFloors) || parseInt(totalFloors) <= 0 || parseInt(totalFloors) >= 100)    { showToast('Total Floors must be between 0 and 100', 'danger'); return; }
    if(!totalRoomsCount || !isNumber.test(totalRoomsCount) || parseInt(totalRoomsCount) <= 0 || parseInt(totalRoomsCount) > 100){ showToast('Total Rooms must be between 1 and 100', 'danger'); return; }
    if(!roomArea || !isNumber.test(roomArea) || parseInt(roomArea) <= 0 || parseInt(roomArea) > 10000){ showToast('Room Area must be between 1 and 10000', 'danger'); return; }

    // Rooms validation
    const rooms = document.querySelectorAll('.room-block');
    for(let i=0;i<rooms.length;i++){
        const room = rooms[i];
        const roomNo = room.querySelector('input[name="roomno[]"]').value.trim();
        const roomType = room.querySelector('input[name="roomtype[]"]').value.trim();
        const price = room.querySelector('input[name="roomprice[]"]').value.trim();
        const discount = room.querySelector('input[name="roomdisc[]"]').value.trim();
        const tax = room.querySelector('input[name="tax[]"]').value.trim();

        if(!roomNo || parseFloat(roomNo)<=0){ showToast(`Room #${i+1}: Room number must be > 0`, 'danger'); return; }
        if(!roomType || !generalPattern.test(roomType)){ showToast(`Room #${i+1}: Room name invalid (must start with a letter, be at least 3 chars long, and allow only letters, spaces, hyphens, commas, or full stops)`, 'danger'); return; }
        if(!price || parseFloat(price)<=0){ showToast(`Room #${i+1}: Price must be > 0`, 'danger'); return; }
         if (parseFloat(price) <= 100) { showToast("Room #"+(i+1)+": Price must be greater than 100.", "danger"); return; }
        if(!discount || parseFloat(discount)<0 || parseFloat(discount)>100){ showToast(`Room #${i+1}: Discount must be between 0 and 100`, 'danger'); return; }
        if(!tax || parseFloat(tax)<0 || parseFloat(tax)>100){ showToast(`Room #${i+1}: Tax must be between 0 and 100`, 'danger'); return; }
    }

    // --- Submit via AJAX ---
    const formData = new FormData(form);

    try {
        const response = await fetch(form.action, {
            method: 'POST',
            body: formData
        });
        const result = await response.text();

        // Show success toast
        showToast('Form updated successfully!', 'success');

        // Redirect after 2 seconds
        setTimeout(() => {
            window.location.href = 'agent-listings.php?hotelId=' + form.hotelId.value;
        }, 2000);

    } catch(err) {
        console.error(err);
        showToast('Error updating form', 'danger');
    }
});

// Toast function
function showToast(message, type='success'){
    const toastEl = document.getElementById('liveToast');
    const toastBody = document.getElementById('toastMessage');

    toastEl.classList.remove('text-bg-success','text-bg-danger');
    toastEl.classList.add(type==='success'?'text-bg-success':'text-bg-danger');

    toastBody.innerText = message;

    const toast = new bootstrap.Toast(toastEl);
    toast.show();
}
</script>


<!-- =======================
Footer START -->
<?php include "f.php" ?>
<!-- =======================
Footer END -->

<!-- Back to top -->
<div class="back-top"></div>

<!-- Bootstrap JS -->
<script src="../assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js"></script>


<!-- Vendors -->
<script src="../assets/vendor/apexcharts/js/apexcharts.min.js"></script>
<script src="../assets/vendor/choices/js/choices.min.js"></script>

<!-- ThemeFunctions -->
<script src="../assets/js/functions.js"></script>

</body>
</html>