<?php

session_start();
include('../db.php');
$username = $_SESSION['agentemail'];
$result = mysqli_query($conn, "SELECT * FROM agentlogin WHERE agentemail = '$username'");
$userDetails = mysqli_fetch_assoc($result);
$id = $userDetails['agentid'];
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

    <style>
        /* Style for select button */
        .select-btn,
        .services {
            display: flex;
            height: 50px;
            align-items: center;
            justify-content: space-between;
            padding: 0 16px;
            border-radius: 8px;
            cursor: pointer;
            background-color: #fff;
            box-shadow: 0 5px 10px rgba(0, 0, 0, 0.1);
        }

        .select-btn .btn-text,
        .services .servtxt {
            font-size: 17px;
            font-weight: 400;
            color: #333;
        }

        .select-btn .arrow-dwn,
        .services .arrow-dwn {
            display: flex;
            height: 21px;
            width: 21px;
            color: #fff;
            font-size: 14px;
            border-radius: 50%;
            background: #6e93f7;
            align-items: center;
            justify-content: center;
            transition: 0.3s;
        }

        .select-btn.open .arrow-dwn,
        .services.open .arrow-dwn {
            transform: rotate(-180deg);
        }

        /* Style for dropdown list */
        .list-items,
        .services-list {
            position: relative;
            margin-top: 15px;
            border-radius: 8px;
            padding: 16px;
            background-color: #fff;
            box-shadow: 0 5px 10px rgba(0, 0, 0, 0.1);
            display: none;
            z-index: 10;
        }

        .select-btn.open~.list-items,
        .services.open~.services-list {
            display: block;
        }

        .list-items .item,
        .services-list .ser {
            display: flex;
            align-items: center;
            list-style: none;
            height: 50px;
            cursor: pointer;
            transition: 0.3s;
            padding: 0 15px;
            border-radius: 8px;
        }

        .list-items .item:hover,
        .services-list .ser:hover {
            background-color: #e7edfe;
        }

        .item .item-text,
        .services-list .item-text {
            font-size: 16px;
            font-weight: 400;
            color: #333;
        }

        .item .checkbox,
        .services-list .checkbox {
            display: flex;
            align-items: center;
            justify-content: center;
            height: 16px;
            width: 16px;
            border-radius: 4px;
            margin-right: 12px;
            border: 1.5px solid #c0c0c0;
            transition: all 0.3s ease-in-out;
        }

        .item.checked .checkbox,
        .services-list .checked .checkbox {
            background-color: #4070f4;
            border-color: #4070f4;
        }

        .checkbox .check-icon,
        .services-list .check-icon {
            color: #fff;
            font-size: 11px;
            transform: scale(0);
            transition: all 0.2s ease-in-out;
        }

        .item.checked .check-icon,
        .services-list .checked .check-icon {
            transform: scale(1);
        }
    </style>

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

<div class="toast-container position-fixed top-0 end-0 p-3">
  <div id="liveToast" class="toast align-items-center text-bg-danger border-0" role="alert">
    <div class="d-flex">
      <div class="toast-body" id="toastMessage"></div>
      <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
    </div>
  </div>
</div>
 <section class="py-0 pt-sm-5">
<div class="container position-relative">

<?php
include '../db.php';
$hotelId = $_GET['hotelId'] ?? '';

$sql = "SELECT * FROM hotelnew WHERE hotelId='$hotelId'";
$res = $conn->query($sql);

if($res->num_rows > 0){
$hotel = $res->fetch_assoc();
?>

<!-- TITLE -->
<h2><?php echo $hotel['hotelname']; ?></h2>
<p>
<i class="bi bi-geo-alt"></i>
<?php echo $hotel['city'].' , '.$hotel['state'].' , '.$hotel['country']; ?>
</p>

<!-- IMAGE SLIDER -->
<div id="hotelSlider" class="carousel slide mb-4" data-bs-ride="carousel">
<div class="carousel-inner">
<?php
$images = array_filter(array_map('trim', explode(",", $hotel['hotelimg'])));
if (empty($images)) {
    $images[] = 'default.jpg';
}
$active="active";

foreach($images as $img){
echo '<div class="carousel-item '.$active.'">
<img src="../assets/images/Hotelimages/'.$img.'" class="d-block w-100" style="height:400px;object-fit:cover;">
</div>';
$active="";
}
?>
</div>
</div>

<!-- ABOUT -->
<div class="mb-4">
<h4>About Hotel</h4>
<p><?php echo $hotel['detaildesc']; ?></p>
</div>

<div class="row">

<!-- LEFT -->
<div class="col-md-8">

<!-- AMENITIES & SERVICES -->
<div class="row mb-4">

<div class="col-md-6">

<h5>Amenities</h5>
<ul class="list-unstyled">
<?php
if(isset($hotel['amenities']) && !empty($hotel['amenities'])){
    $amenities = array_filter(array_map('trim', explode('|', $hotel['amenities'])));
    foreach($amenities as $a){
        if($a !== ''){
            echo '<li>
                    <i class="bi bi-check-circle text-success me-2"></i>'
                    .htmlspecialchars($a).
                 '</li>';
        }
    }
}
?>
</ul>

</div>

<div class="col-md-6">
<!-- <h5>Services</h5> -->
<ul class="list-unstyled">
<?php
if(isset($hotel['services']) && !empty($hotel['services'])){
$services = array_filter(array_map('trim', explode('|', $hotel['services'])));
foreach($services as $s){
echo '<li><i class="bi bi-check-circle text-success me-2"></i>'.htmlspecialchars($s).'</li>';
}
}
?>
</ul>
</div>

</div>

<!-- ROOM OPTIONS -->
<h4>Room Options</h4>

<?php
$sql2 = "SELECT * FROM hoteldetails WHERE hotelId='$hotelId' LIMIT 3";
$res2 = $conn->query($sql2);

while($room = $res2->fetch_assoc()){

$roomno = $room['roomno'];
$price = $room['price'];
$discount = $room['discount'];
$finalPrice = floor($price - ($price * $discount/100));

$imgs = array_filter(array_map('trim', explode(",", $room['img'])));
$roomImg = !empty($imgs) ? $imgs[0] : 'default.jpg';

echo '<div class="mb-4">';
echo '<div class="row">';

echo '<div class="col-md-4">
<img src="../assets/images/Hotelimages/'.$roomImg.'" class="img-fluid rounded">
</div>';

echo '<div class="col-md-8">';
echo '<h5>'.$room['roomname'].'</h5>';

// 3 AMENITIES
$roomAmenities = array_filter(array_map('trim', explode(',', $room['amenities'] ?? '')));
echo '<ul class="list-unstyled">';
$count=0;
foreach($roomAmenities as $a){
if($count==3) break;
echo '<li><i class="bi bi-check-circle text-success me-2"></i>'.htmlspecialchars($a).'</li>';
$count++;
}
echo '</ul>';

echo '<h6>₹'.$finalPrice.' 
<small class="text-muted text-decoration-line-through">₹'.$price.'</small>
</h6>';

// EDIT BUTTON
echo '<button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#editModal'.$roomno.'">Edit</button>';

echo '</div></div></div>';
?>

<!-- MODAL -->
<div class="modal fade" id="editModal<?php echo $roomno; ?>" tabindex="-1">
<div class="modal-dialog">
<div class="modal-content p-3">

<form id="editRoomForm<?php echo $roomno; ?>" method="POST" action="update-room" onsubmit="return validateRoomForm(this)">

<input type="hidden" name="roomno" value="<?php echo $roomno; ?>">

<!-- Room Name -->
<div class="mb-2">
    <label>Room Name</label>
    <input type="text" name="roomname" class="form-control" value="<?php echo $room['roomname']; ?>" minlength="3" required>
    <small class="text-danger error-roomname"></small>
</div>

<!-- Amenities -->
<div class="mb-2">
    <label class="form-label">Amenities</label>
    <?php 
        $roomAmenitiesStr = $room['amenities'] ?? '';
        $roomAmenitiesArray = array_filter(array_map('trim', explode(',', $roomAmenitiesStr)));
    ?>
    <div class="select-btn">
        <span class="btn-text">Select Amenities</span>
        <span class="arrow-dwn"><i class="fa-solid fa-chevron-down"></i></span>
    </div>
    <ul class="list-items">
        <?php 
        $allAmenities = ["Swimming pool", "Spa", "Kid's play area", "Gym", "Bar", "Bonfire"];
        foreach($allAmenities as $ame){
            $checked = in_array($ame, $roomAmenitiesArray) ? "checked" : "";
            echo '<li class="item '.$checked.'" data-value="'.$ame.'">
                    <span class="checkbox"><i class="fa-solid fa-check check-icon"></i></span>
                    <span class="item-text">'.$ame.'</span>
                  </li>';
        }
        ?>
    </ul>
    <input type="hidden" name="amenities" value="<?php echo htmlspecialchars($roomAmenitiesStr); ?>">
    <small class="text-danger error-amenities"></small>
</div>

<!-- Services -->
<div class="mb-2">
    <label class="form-label">Services</label>
    <?php 
        $roomServicesStr = $room['Services'] ?? '';
        $roomServicesArray = array_filter(array_map('trim', explode(',', $roomServicesStr)));
    ?>
    <div class="services">
        <span class="servtxt">Select Services</span>
        <span class="arrow-dwn"><i class="fa-solid fa-chevron-down"></i></span>
    </div>
    <ul class="services-list">
        <?php 
        $allServices = ["Special service", "Dry cleaning", "Room Service", "Concierge", "Secrete smoking area", "Waiting Area"];
        foreach($allServices as $ser){
            $checked = in_array($ser, $roomServicesArray) ? "checked" : "";
            echo '<li class="ser '.$checked.'" data-value="'.$ser.'">
                    <span class="checkbox"><i class="fa-solid fa-check check-icon"></i></span>
                    <span class="item-text">'.$ser.'</span>
                  </li>';
        }
        ?>
    </ul>
    <input type="hidden" name="services" value="<?php echo htmlspecialchars($roomServicesStr); ?>">
    <small class="text-danger error-services"></small>
</div>

<!-- Price -->
<div class="mb-2">
    <label>Price</label>
    <input type="number" name="price" class="form-control" value="<?php echo $room['price']; ?>">
    <small class="text-danger error-price"></small>
</div>

<!-- Discount -->
<div class="mb-3">
    <label>Discount</label>
    <input type="number" name="discount" class="form-control" value="<?php echo $room['discount']; ?>" min="1" max="100" required>
    <small class="text-danger error-discount"></small>
</div>

<button type="submit" class="btn btn-success w-100">Save Changes</button>

</form>
<script>
/* ===========================
   TOAST FUNCTION
=========================== */
function showToast(message, type = "danger", redirectUrl = null, delay = 1500) {
    const toastEl = document.getElementById('liveToast');
    const toastBody = document.getElementById('toastMessage');

    toastEl.classList.remove('text-bg-success', 'text-bg-danger');
    toastEl.classList.add(type === 'success' ? 'text-bg-success' : 'text-bg-danger');
    toastBody.innerText = message;

    const toast = new bootstrap.Toast(toastEl);
    toast.show();

    if (redirectUrl) {
        setTimeout(() => window.location.href = redirectUrl, delay);
    }
}

/* ===========================
   VALIDATE FORM (TOAST ONLY)
=========================== */
function validateRoomForm(form) {
    let roomname = form.roomname.value.trim();
    let amenities = form.amenities.value.trim();
    let services = form.services.value.trim();
    let price = form.price.value.trim();
    let discount = form.discount.value.trim();

    if (!/^[A-Za-z\s]{3,}$/.test(roomname)) {
        showToast("Room Name must contain only letters and spaces, and be at least 3 characters", "danger");
        return false;
    }

    if (amenities === "") {
        showToast("Select at least one amenity", "danger");
        return false;
    }

    if (services === "") {
        showToast("Select at least one service", "danger");
        return false;
    }

    if (price === "" || isNaN(price) || Number(price) <= 0) {
        showToast("Price must be greater than 0", "danger");
        return false;
    }
 if (parseFloat(price) <= 100) { showToast("basePrice must be greater than 100.", "danger"); return; }

         
    if (discount === "" || isNaN(discount) || Number(discount) <= 0 || Number(discount) > 100) {
        showToast("Discount must be between 1 and 100", "danger");
        return false;
    }

    return true;
}

/* ===========================
   DROPDOWN TOGGLE
=========================== */
document.querySelectorAll(".select-btn").forEach(btn => {
    btn.addEventListener("click", () => btn.nextElementSibling.classList.toggle("show"));
});

document.querySelectorAll(".services").forEach(btn => {
    btn.addEventListener("click", () => btn.nextElementSibling.classList.toggle("show"));
});

/* ===========================
   AMENITIES SELECTION
=========================== */
document.querySelectorAll(".list-items .item").forEach(item => {
    item.addEventListener("click", function() {
        this.classList.toggle("checked");
        const selected = Array.from(document.querySelectorAll(".list-items .item.checked"))
                            .map(el => el.dataset.value);
        this.closest("form").amenities.value = selected.join(", ");
    });
});

/* ===========================
   SERVICES SELECTION
=========================== */
document.querySelectorAll(".services-list .ser").forEach(item => {
    item.addEventListener("click", function() {
        this.classList.toggle("checked");
        const selected = Array.from(document.querySelectorAll(".services-list .ser.checked"))
                            .map(el => el.dataset.value);
        this.closest("form").services.value = selected.join(", ");
    });
});

/* ===========================
   FORM SUBMIT HANDLER (TOAST + REDIRECT)
=========================== */
document.querySelectorAll("form[id^='editRoomForm']").forEach(form => {
    form.addEventListener("submit", function(e){
        e.preventDefault();

        if (!validateRoomForm(this)) return;

        // AJAX POST
        const formData = new FormData(this);
        fetch(this.action, { method: "POST", body: formData })
        .then(res => res.text())
        .then(data => {
            showToast("Room updated successfully!", "success", "agent-listings.php", 2000);
        })
        .catch(err => {
            showToast("Error updating room!", "danger");
            console.error(err);
        });
    });
});
</script>
</div>
</div>
</div>

<?php } ?>

</div>

<!-- RIGHT -->
<div class="col-md-4">

<!-- <h5>Hotel Policies</h5> -->
<ul class="list-unstyled">
<?php
$policies = array_filter(array_map('trim', explode('|', $hotel['hotelpolicies'] ?? '')));
foreach($policies as $p){
echo '<li><i class="bi bi-check-circle text-success me-2"></i>'.htmlspecialchars($p).'</li>';
}
?>
</ul>

</div>

</div>

<?php } else { echo "Hotel not found"; } $conn->close(); ?>

</div>
</section>

<!-- BOOTSTRAP -->

<!-- =======================
Footer START -->
<?php include "f.php" ?>
<!-- =======================
Footer END -->

<!-- Back to top -->
<div class="back-top"></div>

<script>
function initializeDropdown(context, type) {
    let selectClass, itemClass, btnTextClass, hiddenInputName;

    if (type === 'amenities') {
        selectClass = '.select-btn';
        itemClass = '.item';
        btnTextClass = '.btn-text';
        hiddenInputName = 'amenities';
    } else if (type === 'services') {
        selectClass = '.services';
        itemClass = '.ser';
        btnTextClass = '.servtxt';
        hiddenInputName = 'services';
    }

    const selectBtn = context.querySelector(selectClass),
        items = context.querySelectorAll(itemClass),
        btnText = context.querySelector(btnTextClass);

    if (selectBtn) {
        selectBtn.addEventListener("click", () => {
            selectBtn.classList.toggle("open");
        });
    }

    const updateHiddenInput = () => {
        let checkedItems = context.querySelectorAll(`${itemClass}.checked`);
        let selectedItems = Array.from(checkedItems).map(checkedItem => checkedItem.getAttribute("data-value"));

        let hiddenInput = context.querySelector(`input[name="${hiddenInputName}"]`);
        if (hiddenInput) {
            hiddenInput.value = selectedItems.join(', ');
        }
        if (btnText) {
            btnText.innerText = selectedItems.length > 0 ? `${selectedItems.length} Selected` : `Select ${type.charAt(0).toUpperCase() + type.slice(1)}`;
        }
    };

    if (items) {
        items.forEach(item => {
            item.addEventListener("click", () => {
                item.classList.toggle("checked");
                updateHiddenInput();
            });
        });
    }
    
    // Initial update for pre-checked items
    updateHiddenInput();
}

document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.modal-content').forEach(modal => {
        initializeDropdown(modal, 'amenities');
        initializeDropdown(modal, 'services');
    });
});
</script>

<!-- Bootstrap JS -->
<script src="../assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js"></script>

<!-- Vendors -->
<script src="../assets/vendor/apexcharts/js/apexcharts.min.js"></script>
<script src="../assets/vendor/choices/js/choices.min.js"></script>

<!-- ThemeFunctions -->
<script src="../assets/js/functions.js"></script>

</body>


</html>