<?php
include('../db.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // ---------------------- HOTEL DATA ----------------------
    $hotelId = $_POST['hotelId'];
    $hotelname = $_POST['hotelname'];
    $shortdesc = $_POST['shortdesc'];
    $advantages = $_POST['advantages'];
    $city = $_POST['city'];
    $state = $_POST['state'];
    $street = $_POST['street'];
    $latitude = $_POST['latitude'];
    $longitude = $_POST['longitude'];
    $detaildesc = $_POST['detaildesc'];
    $totalfloors = $_POST['totalfloors'];
    $totalrooms = $_POST['totalrooms'];
    $roomarea = $_POST['roomarea'];

    // Server-side validation
    $generalPattern = "/^[a-zA-Z][a-zA-Z\s,.-]{2,}$/";

    if (!preg_match($generalPattern, $hotelname)) {
        echo "Error: Hotel Name must start with a letter, be at least 3 characters long, and contain only letters, spaces, commas, hyphens, or full stops.";
        exit;
    }
    if (!preg_match($generalPattern, $shortdesc)) {
        echo "Error: Short Description must start with a letter, be at least 3 characters long, and contain only letters, spaces, commas, hyphens, or full stops.";
        exit;
    }
    if (!preg_match($generalPattern, $advantages)) {
        echo "Error: Advantages must start with a letter, be at least 3 characters long, and contain only letters, spaces, commas, hyphens, or full stops.";
        exit;
    }
    if (!preg_match($generalPattern, $detaildesc)) {
        echo "Error: Detail Description must start with a letter, be at least 3 characters long, and contain only letters, spaces, commas, hyphens, or full stops.";
        exit;
    }

    $uploadDir = '../assets/images/Hotelimages/';

    // ---------------------- HOTEL IMAGE (REPLACE) ----------------------
    if (!empty($_FILES['hotelimg']['name'][0])) {

        // DELETE OLD IMAGES
        if (!empty($_POST['existingHotelImg'])) {
            $oldImgs = explode(',', $_POST['existingHotelImg']);
            foreach ($oldImgs as $img) {
                $path = $uploadDir . $img;
                if (file_exists($path)) {
                    unlink($path);
                }
            }
        }

        // UPLOAD NEW IMAGES
        $hotelImgNames = [];
        foreach ($_FILES['hotelimg']['name'] as $key => $name) {
            if ($_FILES['hotelimg']['error'][$key] === UPLOAD_ERR_OK) {
                $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
                $newImgName = 'hotel_' . time() . '_' . $key . '.' . $ext;

                if (move_uploaded_file($_FILES['hotelimg']['tmp_name'][$key], $uploadDir . $newImgName)) {
                    $hotelImgNames[] = $newImgName;
                }
            }
        }

        $hotelImgStr = implode(',', $hotelImgNames);

    }
    else {
        // KEEP OLD
        $hotelImgStr = $_POST['existingHotelImg'];
    }

    // ---------------------- UPDATE HOTEL ----------------------
    $sqlHotel = "UPDATE hotelnew 
        SET hotelname=?, shortdesc=?, advantages=?, city=?, state=?, street=?, latitude=?, longitude=?, detaildesc=?, totalfloors=?, totalrooms=?, roomarea=?, hotelimg=? 
        WHERE hotelId=?";

    $stmt = $conn->prepare($sqlHotel);
    $stmt->bind_param(
        "sssssssssiiiss",
        $hotelname, $shortdesc, $advantages, $city, $state, $street,
        $latitude, $longitude, $detaildesc,
        $totalfloors, $totalrooms, $roomarea,
        $hotelImgStr, $hotelId
    );
    $stmt->execute();

    // ---------------------- ROOM UPDATE ----------------------
    $stmtRoom = $conn->prepare("UPDATE hoteldetails 
        SET roomno=?, roomname=?, price=?, discount=?, tax=?, img=? 
        WHERE hotelDetailId=?");

    for ($i = 0; $i < count($_POST['roomId']); $i++) {

        $roomId = $_POST['roomId'][$i];

        // Validation for room name
        $roomType = $_POST['roomtype'][$i];
        if (!preg_match($generalPattern, $roomType)) {
            echo "Error: Room name (row " . ($i + 1) . ") must start with a letter, be at least 3 characters long, and contain only letters, spaces, commas, hyphens, or full stops.";
            exit;
        }

        // ---------------------- ROOM IMAGE (REPLACE) ----------------------
        if (!empty($_FILES['roomimg']['name'][$i][0])) {

            // DELETE OLD
            if (!empty($_POST['existingRoomImg'][$i])) {
                $oldImgs = explode(',', $_POST['existingRoomImg'][$i]);
                foreach ($oldImgs as $img) {
                    $path = $uploadDir . $img;
                    if (file_exists($path)) {
                        unlink($path);
                    }
                }
            }

            // UPLOAD NEW
            $roomImages = [];
            foreach ($_FILES['roomimg']['name'][$i] as $key => $name) {

                if ($_FILES['roomimg']['error'][$i][$key] === UPLOAD_ERR_OK) {

                    $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
                    $roomImgName = 'room_' . time() . '_' . $roomId . '_' . $key . '.' . $ext;

                    if (move_uploaded_file($_FILES['roomimg']['tmp_name'][$i][$key], $uploadDir . $roomImgName)) {
                        $roomImages[] = $roomImgName;
                    }
                }
            }

            $roomImagesStr = implode(',', $roomImages);

        }
        else {
            // KEEP OLD
            $roomImagesStr = $_POST['existingRoomImg'][$i];
        }

        // UPDATE ROOM
        $stmtRoom->bind_param(
            "isiissi",
            $_POST['roomno'][$i],
            $_POST['roomtype'][$i],
            $_POST['roomprice'][$i],
            $_POST['roomdisc'][$i],
            $_POST['tax'][$i],
            $roomImagesStr,
            $roomId
        );

        $stmtRoom->execute();
    }

    echo "Form updated successfully";
}
?>