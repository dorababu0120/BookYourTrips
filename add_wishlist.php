<?php
session_start();
include 'db.php';

if (!isset($_SESSION['email'])) {
    echo "Login first";
    exit();
}

$email = $_SESSION['email'];
$hotelId = $_GET['hotelId'];

// check already exists
$check = mysqli_query($conn, "SELECT * FROM wishlistdata WHERE email='$email' AND hotelid='$hotelId'");

if (mysqli_num_rows($check) == 0) {

    $sql = mysqli_query($conn, "SELECT * FROM hotelnew WHERE hotelId='$hotelId'");
    $row = mysqli_fetch_assoc($sql);

    $image = explode(',', $row['hotelimg'])[0];
    $hotelname = $row['hotelname'];
    $city = $row['city'];
    $state = $row['state'];
    $baseprice = $row['baseprice'];
    $discountedprice = floor($baseprice - ($baseprice * ($row['basediscount'] / 100)));

    mysqli_query($conn, "INSERT INTO wishlistdata 
    (email, hotelid, image, hotelname, city, state, baseprice, discountedprice)
    VALUES 
    ('$email','$hotelId','$image','$hotelname','$city','$state','$baseprice','$discountedprice')");
}

header("Location: index.php");
?>