<?php
session_start();
include('../db.php');

// if (!isset($_SESSION['admin_id'])) {
//     header("Location: admin-sign-in");
//     exit();
// }

// if (isset($_SESSION['admin_id'])) {
//     $admin_id = $_SESSION['admin_id'];

//     $sql = "SELECT * FROM adminlogin WHERE id = '$admin_id'";
//     $result = $conn->query($sql);

//     if ($result->num_rows > 0) {
//         $row = $result->fetch_assoc();
//         $uname = $row['username'];
//     }
// }
?>
<!DOCTYPE html>
<html lang="en">


<head>
    <title></title>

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
    <link rel="stylesheet" type="text/css" href="../assets/vendor/overlay-scrollbar/css/overlayscrollbars.min.css">
    <link rel="stylesheet" type="text/css" href="../assets/vendor/choices/css/choices.min.css">

    <!-- Theme CSS -->
    <link rel="stylesheet" type="text/css" href="../assets/css/style.css">

        <style>
   
.booking-row .col{
    padding: 10px 15px;
    word-break: break-word; 
}

.booking-row .d-flex{
    gap:10px; 
    align-items: center; 
}

.booking-row h6{
    margin:0;
    font-size:12px; 
    overflow-wrap: break-word; 
}

.booking-row img{
    width:40px; 
    height:auto;
    flex-shrink: 0; 
}

/* @media (min-width: 992px) { 
    .booking-row .col {

         
    }
} */
.text-break-all {
    word-break: break-all !important;
    overflow-wrap: anywhere !important;
}
</style>

    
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
           <?php
include('../db.php');

$image = "Profile.png";
$fname = "";
$lname = "";
$email = "";
$mobile = "";

if (isset($_GET['CabBookingId'])) {

$cabBookingId = intval($_GET['CabBookingId']);

$sql = "SELECT bd.*, r.* 
        FROM billing_details bd
        JOIN register r ON bd.user_register_id = r.userid
        WHERE bd.user_register_id = $cabBookingId";

$result = $conn->query($sql);

if ($result->num_rows > 0) {

$row = $result->fetch_assoc();

$image = $row['image'];
$fname = $row['firstname'];
$lname = $row['lastname'];
$email = $row['email'];
$mobile = $row['mobile'];

}

}
?>

<style>
.mobile-title{
white-space: nowrap;
font-weight:600;
display:block;
margin-bottom:3px;
}
</style>

<div class="page-content-wrapper p-xxl-4">

<div class="card shadow">

<!-- USER HEADER -->

<div class="card-header border-bottom d-sm-flex justify-content-between align-items-center">

<div class="d-flex align-items-center">

<div class="avatar avatar-lg">
<img src="../assets/images/user/<?php echo (!empty($image) ? $image : 'Profile.png'); ?>" class="rounded" width="60">
</div>

<div class="ms-3">
<h5 class="mb-0"><?php echo $fname." ".$lname; ?></h5>
</div>

</div>

<div class="d-block d-lg-flex gap-lg-5 mt-3 mt-lg-0">

<h6 class="mb-2 mb-lg-0 text-break-all">
<i class="bi bi-envelope-fill me-1"></i>
<?php echo $email ?>
</h6>

<h6 class="mb-0">
<i class="bi bi-telephone-fill me-1"></i>
<?php echo $mobile ?>
</h6>

</div>

</div>


<!-- BODY -->

<div class="card-body">

<h5 class="mb-3">Booking History</h5>


<!-- DESKTOP HEADER -->

<div class="bg-light rounded p-3 d-none d-lg-block">

<div class="row text-center">

<div class="col-lg-3">
<h6 class="mb-0 text-nowrap">Location</h6>
</div>

<div class="col-lg-2">
<h6 class="mb-0 text-nowrap">Vehicle Name</h6>
</div>

<div class="col-lg-2">
<h6 class="mb-0 text-nowrap">Vehicle Number</h6>
</div>

<div class="col-lg-2">
<h6 class="mb-0 text-nowrap">Route Type</h6>
</div>

<div class="col-lg-2">
<h6 class="mb-0 text-nowrap">Pickup Date</h6>
</div>

<div class="col-lg-1">
<h6 class="mb-0 text-nowrap">Action</h6>
</div>

</div>

</div>

<?php

if (isset($_GET['CabBookingId'])) {

$cabBookingId = intval($_GET['CabBookingId']);

$sql = "SELECT bd.*, c.*, bd.id AS billingId
        FROM billing_details bd
        JOIN cabs c ON bd.cab_booking_id = c.cabid
        WHERE bd.user_register_id = $cabBookingId";

$result = $conn->query($sql);

if ($result->num_rows > 0) {

while ($row = $result->fetch_assoc()) {

$drId = $row['billingId'];

$formattedDate = date("d M Y", strtotime($row["pickupdate"]));

$fromCity = strtok($row["FromLocation"], ",");
$toCity = strtok($row["ToLocation"], ",");

?>

<!-- BOOKING ROW -->

<!-- BOOKING ROW -->

<div class="row booking-row border-bottom px-3 py-3 align-items-center text-center">

<!-- LOCATION -->

<div class="col-lg-3 col-12 mb-2">

<small class="d-lg-none mobile-title text-center">Location :</small>

<div class="d-flex align-items-center justify-content-center">

<div class="flex-shrink-0">
<img src="../assets/images/user/<?php echo (!empty($image) ? $image : 'Profile.png'); ?>" width="40" class="rounded">
</div>

<h6 class="mb-0 ms-2"><?php echo $fromCity." - ".$toCity; ?></h6>

</div>

</div>


<!-- VEHICLE NAME -->

<div class="col-lg-2 col-12 mb-2">

<small class="d-lg-none mobile-title text-center">Vehicle Name :</small>

<h6 class="mb-0 fw-normal">
<?php echo $row['company']." ".$row['carName']; ?>
</h6>

</div>


<!-- VEHICLE NUMBER -->

<div class="col-lg-2 col-12 mb-2">

<small class="d-lg-none mobile-title text-center">Vehicle Number :</small>

<h6 class="mb-0 fw-normal">
<?php echo $row['VehicleNumber']; ?>
</h6>

</div>


<!-- ROUTE TYPE -->

<div class="col-lg-2 col-12 mb-2">

<small class="d-lg-none mobile-title text-center">Route Type :</small>

<h6 class="mb-0 fw-normal">
<?php echo $row['RouteType']; ?>
</h6>

</div>


<!-- PICKUP DATE -->

<div class="col-lg-2 col-12 mb-2">

<small class="d-lg-none mobile-title text-center">Pickup Date :</small>

<h6 class="text-success mb-0">
<?php echo $formattedDate; ?>
</h6>

</div>


<!-- ACTION -->

<div class="col-lg-1 col-12">

<small class="d-lg-none mobile-title text-center">Action :</small>

<a href="admin-cab-booking-detail?CabBooking=<?php echo $drId; ?>" class="btn btn-sm btn-primary mt-1">
View
</a>

</div>

</div>
<style>
.mobile-title{
white-space: nowrap;
font-weight:600;
display:block;
margin-bottom:3px;
}
</style>
<?php

}

} else {

echo "<p class='text-center mt-4'>No Booking Found</p>";

}

}

?>

</div>

</div>

</div>
            <!-- Page main content END -->

    </main>
    <!-- **************** MAIN CONTENT END **************** -->

    <!-- Bootstrap JS -->
    <script src="../assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Vendor -->
    <script src="../assets/vendor/overlay-scrollbar/js/overlayscrollbars.min.js"></script>
    <script src="../assets/vendor/choices/js/choices.min.js"></script>

    <!-- ThemeFunctions -->
    <script src="../assets/js/functions.js"></script>
    <!-- =================================Search Filter Start================================ -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('searchInput');
            const cabItems = document.querySelectorAll('.billingnames');

            console.log('cabItems:', cabItems);

            searchInput.addEventListener('input', function() {
                console.log('input event fired');
                const searchText = this.value.toLowerCase();

                cabItems.forEach(function(item) {
                    const company = item.textContent.toLowerCase();
                    const shouldShow = company.includes(searchText);
                    const row = item.closest('.row');
                    if (row) {
                        row.style.display = shouldShow ? 'flex' : 'none';
                    }
                });
            });
        });
    </script>
    <!-- =================================Search Filter End================================ -->
</body>

</html>