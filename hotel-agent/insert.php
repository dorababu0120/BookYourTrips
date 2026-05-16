<?php
ob_start();
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 0);
include('../db.php');

$response = array('success' => false, 'message' => '');
header('Content-Type: application/json');

try {    if (!isset($_SESSION['agentemail'])) {
        $response['message'] = 'Unauthorized access.';
        echo json_encode($response);
        exit();    }
    $username = $_SESSION['agentemail'];    $result = mysqli_query($conn, "SELECT * FROM agentlogin WHERE agentemail = '$username'");    $userDetails = mysqli_fetch_assoc($result);    $agentid = $userDetails['agentid'];

    try {
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            // Validate required inputs
            if (empty($_POST['hotelname']) || empty($_FILES['hotelimg']['name'])) {
                throw new Exception('Required fields are missing.');
            }
            if (!isset($_POST['hoteltype']) || empty($_POST['hoteltype'])) {
                throw new Exception('Please select a listing type in Basic Information.');
            }
            if (!isset($_POST['hotelname']) || empty($_POST['hotelname'])) {
                throw new Exception('Please provide a listing name.');
            }
            elseif (!preg_match('/^[a-zA-Z][a-zA-Z\s,.-]{2,}$/', $_POST['hotelname'])) {
                throw new Exception('Listing name must start with a letter, be at least 3 characters long, and contain only letters, spaces, commas, hyphens, or full stops.');
            }
            if (!isset($_POST['shrtdesc']) || empty($_POST['shrtdesc'])) {
                throw new Exception('Please provide a short description.');
            }
            elseif (!preg_match('/^[a-zA-Z][a-zA-Z\s,.-]{2,}$/', $_POST['shrtdesc'])) {
                throw new Exception('Short description must start with a letter, be at least 3 characters long, and contain only letters, spaces, commas, hyphens, or full stops.');
            }
            if (!isset($_POST['advantages']) || empty($_POST['advantages'])) {
                throw new Exception('Please provide advantages.');
            }
            elseif (!preg_match('/^[a-zA-Z][a-zA-Z\s,.-]{2,}$/', $_POST['advantages'])) {
                throw new Exception('Advantages must start with a letter, be at least 3 characters long, and contain only letters, spaces, commas, hyphens, or full stops.');
            }
            if (!isset($_POST['country']) || empty($_POST['country'])) {
                throw new Exception('Please select a country/region in Basic Information.');
            }
            if (!isset($_POST['state']) || empty($_POST['state'])) {
                throw new Exception('Please select a state in Basic Information.');
            }
            if (!isset($_POST['city']) || empty($_POST['city'])) {
                throw new Exception('Please provide a city in Basic Information.');
            }
            elseif (!preg_match("/^[a-zA-Z\s]+$/", $_POST['city'])) {
                throw new Exception('City name should contain only alphabets and spaces in Basic Information.');
            }
            if (!isset($_POST['pin']) || empty($_POST['pin'])) {
                throw new Exception('Please provide a postal number in Basic Information.');
            }
            elseif (!preg_match("/^5\d{5}$/", $_POST['pin'])) {
                throw new Exception('Postal number should start with 5 and be exactly six digits long in Basic Information.');
            }
            if (!isset($_POST['street']) || empty($_POST['street'])) {
                throw new Exception('Please provide a street name in Basic Information.');
            }
            if (!isset($_POST['latitude']) || empty($_POST['latitude'])) {
                throw new Exception('Please provide latitude in Basic Information.');
            }
            if (!isset($_POST['longitude']) || empty($_POST['longitude'])) {
                throw new Exception('Please provide longitude in Basic Information.');
            }
            if (!isset($_POST['htlamenities']) || empty($_POST['htlamenities'])) {
                throw new Exception('Please provide valid amenities in Detailed Information.');
            }
            if (!isset($_POST['htlservices']) || empty($_POST['htlservices'])) {
                throw new Exception('Please provide valid services in Detailed Information.');
            }
            if (!isset($_POST['htlcomplimentary']) || empty($_POST['htlcomplimentary'])) {
                throw new Exception('Please provide valid complimentary services in Detailed Information.');
            }
            if (!preg_match('/^[a-zA-Z][a-zA-Z\s,.-]{2,}$/', $_POST['detaildesc'])) {
                throw new Exception('Detail description must start with a letter, be at least 3 characters long, and contain only letters, spaces, commas, hyphens, or full stops.');
            }
            // Size Of Your Listing Section
            if (!isset($_POST['totalfloors']) || empty($_POST['totalfloors']) || $_POST['totalfloors'] <= 0) {
                throw new Exception('Please provide a valid number for total floors (greater than 0) in Detailed Information.');
            }
            if (!isset($_POST['totalrooms']) || empty($_POST['totalrooms']) || !is_numeric($_POST['totalrooms']) || $_POST['totalrooms'] <= 0) {
                throw new Exception('Please provide a valid number for total rooms (greater than 0) in Detailed Information.');
            }
            if (!isset($_POST['totalarea']) || empty($_POST['totalarea']) || !is_numeric($_POST['totalarea']) || $_POST['totalarea'] <= 0) {
                throw new Exception('Please provide a valid number for room area (greater than 0) in Detailed Information.');
            }
            // Room Options Section
            if (!isset($_POST['roomno1']) || empty($_POST['roomno1']) || !is_numeric($_POST['roomno1']) || $_POST['roomno1'] <= 0) {
                throw new Exception('Please provide a valid room number (greater than 0) in Detailed Information.');
            }
            // Validate Room Name
            if (!isset($_POST['roomtype1']) || empty($_POST['roomtype1'])) {
                throw new Exception('Please provide a room name in Detailed Information.');
            }
            // Validate that the room name contains only allowed characters
            if (!preg_match('/^[a-zA-Z][a-zA-Z\s,.-]{2,}$/', $_POST['roomtype1'])) {
                throw new Exception('Room name must start with a letter, be at least 3 characters long, and contain only letters, spaces, commas, hyphens, or full stops.');
            }
            // Validate Floor No
            if (!isset($_POST['floorno1']) || empty($_POST['floorno1'])) {
                throw new Exception('Please provide a floor number in Detailed Information.');
            }
            // Validate that the floor number contains only numeric characters and is greater than 0
            if (!is_numeric($_POST['floorno1']) || $_POST['floorno1'] <= 0) {
                throw new Exception('Floor number should be a number greater than 0 in Detailed Information.');
            }
            if (!isset($_POST['roomprice1']) || empty($_POST['roomprice1']) || !is_numeric($_POST['roomprice1']) || $_POST['roomprice1'] <= 0) {
                throw new Exception('Please provide a valid room price (greater than 0) in Detailed Information.');
            }
            if (!isset($_POST['roomdisc1']) || empty($_POST['roomdisc1']) || !is_numeric($_POST['roomdisc1']) || $_POST['roomdisc1'] < 0 || $_POST['roomdisc1'] > 100) {
                throw new Exception('Please provide a valid room discount (max 100) in Detailed Information.');
            }
            if (!isset($_POST['tax1']) || empty($_POST['tax1']) || !is_numeric($_POST['tax1']) || $_POST['tax1'] < 0 || $_POST['tax1'] > 100) {
                throw new Exception('Please provide a valid room tax (max 100) in Detailed Information.');
            }
            if (!isset($_POST['rmcancellation1']) || empty($_POST['rmcancellation1'])) {
                throw new Exception('Please select Additional Info in Detail Information.');
            }
            if (!isset($_POST['selectedamenities1']) || empty($_POST['selectedamenities1'])) {
                throw new Exception('Please select at least one amenity.');
            }
            if (!isset($_POST['selectedservices1']) || empty($_POST['selectedservices1'])) {
                throw new Exception('Please select at least one service.');
            }
            if (!isset($_POST['selectedfreeavailabilities1']) || empty($_POST['selectedfreeavailabilities1'])) {
                throw new Exception('Please select Select Free Availabilities.');
            }
            if (!isset($_POST['roomdescription1'])) {
                throw new Exception('Room description is missing.');
            }
            $roomDescription = trim($_POST['roomdescription1']);

            // Check if $roomDescription is empty after trimming
            if ($roomDescription === '') {
                throw new Exception('Please provide a valid room description.');
            }
            // Regular expression pattern to match allowed characters in room description
            if (!preg_match('/^[a-zA-Z][a-zA-Z\s,.-]{2,}$/', $roomDescription)) {
                throw new Exception('Room description must start with a letter, be at least 3 characters long, and contain only letters, spaces, commas, hyphens, or full stops.');
            }
            if (!isset($_POST['baseprice']) || empty($_POST['baseprice']) || !is_numeric($_POST['baseprice']) || $_POST['baseprice'] <= 0) {
                throw new Exception('Please provide a valid base price (greater than 0) in Price & Policy.');
            }
            if (!isset($_POST['basedisc']) || empty($_POST['basedisc']) || !is_numeric($_POST['basedisc']) || $_POST['basedisc'] < 0 || $_POST['basedisc'] > 100) {
                throw new Exception('Please provide a valid discount (max 100) in Price & Policy.');
            }
            if (!isset($_POST['basetax']) || empty($_POST['basetax']) || !is_numeric($_POST['basetax']) || $_POST['basetax'] < 0 || $_POST['basetax'] > 100) {
                throw new Exception('Please provide a valid tax (max 100) in Price & Policy.');
            }
            // Listing Policy Section
            if (!isset($_POST['cancellationoptions']) || empty($_POST['cancellationoptions'])) {
                throw new Exception('Please select a cancellation option in Price & Policy.');
            }
            if (!isset($_POST['cancellationcharges']) || empty($_POST['cancellationcharges']) || !is_numeric($_POST['cancellationcharges']) || $_POST['cancellationcharges'] < 0) {
                throw new Exception('Please provide valid cancellation charges in Price & Policy.');
            }

            $hoteltype = $_POST['hoteltype'];
            $hotelname = $_POST['hotelname'];
            $shrtdesc = $_POST['shrtdesc'];
            $advantages = $_POST['advantages'];
            $country = $_POST['country'];
            $state = $_POST['state'];
            $city = $_POST['city'];
            $pin = $_POST['pin'];
            $street = $_POST['street'];
            $latitude = $_POST['latitude'];
            $longitude = $_POST['longitude'];
            $htlamenities = isset($_POST['htlamenities']) ? implode(", ", $_POST['htlamenities']) : '';
            $htlservices = isset($_POST['htlservices']) ? implode(", ", $_POST['htlservices']) : '';
            $htlcomplimentary = isset($_POST['htlcomplimentary']) ? implode(", ", $_POST['htlcomplimentary']) : '';
            $detaileddesc = $_POST['detaildesc'];
            // Note: detaildesc validation already performed above
            $totalfloors = $_POST['totalfloors'];
            $totalrooms = $_POST['totalrooms'];
            $totalarea = $_POST['totalarea'];
            $baseprice = $_POST['baseprice'];
            $basedisc = $_POST['basedisc'];
            $basetax = $_POST['basetax'];
            $cancellationoptions = $_POST['cancellationoptions'];
            $cancellationcharges = $_POST['cancellationcharges'];

            // Target directory for image uploads
            $targetDir = "../assets/images/Hotelimages/";

            // Initialize array to store file paths for hotel images
            $hotelImgNames = array();

            // Loop through hotel images
            foreach ($_FILES['hotelimg']['tmp_name'] as $key => $tmp_name) {
                $hotelImg = basename($_FILES['hotelimg']['name'][$key]);
                $hotelImgPath = $targetDir . $hotelImg;
                if (move_uploaded_file($tmp_name, $hotelImgPath)) {
                    $hotelImgNames[] = $hotelImg;
                }
                else {
                    throw new Exception("Failed to upload hotel image: $hotelImg");
                }
            }

            // Comma-separated string of hotel image names
            $hotelImages = implode(",", $hotelImgNames);

            // SQL query for inserting into hotelnew table
            $sqlHotelNew = "INSERT INTO hotelnew (agentid, hoteltype, hotelname, shortdesc, advantages, country, state, hotelimg, city, postalnumber, street, latitude, longitude, amenities, Services, PopularType, detaildesc, totalfloors, totalrooms, roomarea, baseprice, basediscount, cancellationoption, cancellationcharges, tax)
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $stmtHotelNew = mysqli_prepare($conn, $sqlHotelNew);
            if ($stmtHotelNew === false) {
                throw new Exception('mysqli_prepare() failed: ' . htmlspecialchars(mysqli_error($conn)));
            }

            mysqli_stmt_bind_param($stmtHotelNew, 'issssssssssssssssssssssss',
                $agentid, $hoteltype, $hotelname, $shrtdesc, $advantages, $country, $state, $hotelImages,
                $city, $pin, $street, $latitude, $longitude, $htlamenities, $htlservices, $htlcomplimentary, $detaileddesc, $totalfloors,
                $totalrooms, $totalarea, $baseprice, $basedisc, $cancellationoptions, $cancellationcharges, $basetax
            );

            $execHotelNew = mysqli_stmt_execute($stmtHotelNew);
            if ($execHotelNew === false) {
                throw new Exception('mysqli_stmt_execute() failed: ' . htmlspecialchars(mysqli_stmt_error($stmtHotelNew)));
            }

            $lastInsertedHotelId = mysqli_insert_id($conn);

            // Loop through each room
            for ($roomIndex = 1; $roomIndex <= $totalrooms; $roomIndex++) {
                // Retrieve data for the current room
                $roomno = $_POST['roomno' . $roomIndex] ?? '';
                $roomtype = $_POST['roomtype' . $roomIndex] ?? '';
                $floorno = $_POST['floorno' . $roomIndex] ?? '';
                $cancellation = $_POST['rmcancellation' . $roomIndex] ?? '';
                $roomprice = $_POST['roomprice' . $roomIndex] ?? '';
                $roomdisc = $_POST['roomdisc' . $roomIndex] ?? '';
                $tax = $_POST['tax' . $roomIndex] ?? '';
                $rmamenities = isset($_POST['selectedamenities' . $roomIndex]) ? implode(",", $_POST['selectedamenities' . $roomIndex]) : '';

                $rmservices = isset($_POST['selectedservices' . $roomIndex]) ? implode(",", $_POST['selectedservices' . $roomIndex]) : '';
                $rmfreeavailabilities = isset($_POST['selectedfreeavailabilities' . $roomIndex]) ? implode(",", $_POST['selectedfreeavailabilities' . $roomIndex]) : '';
                $roomdescription = $_POST['roomdescription' . $roomIndex] ?? '';

                // If room number is not provided, skip this room entry (only for rooms after the first one)
                if ($roomIndex > 1 && (!isset($roomno) || empty($roomno))) {
                    continue;
                }

                if (!isset($roomno) || empty($roomno) || !is_numeric($roomno) || $roomno <= 0) {
                    throw new Exception('Please provide a valid room number (greater than 0).');
                }
                // Validate room type
                if (!isset($roomtype) || empty($roomtype) || strlen($roomtype) < 3) {
                    throw new Exception('Please provide a room name (at least 3 characters).');
                }
                // Validate that the room type contains only allowed characters
                if (!preg_match('/^[a-zA-Z][a-zA-Z\s,.-]{2,}$/', $roomtype)) {
                    throw new Exception('Room name should start with a letter, be at least 3 characters long, and contain only letters, spaces, commas, hyphens, or full stops.');
                }
                // Validate floor number
                if (!isset($floorno) || empty($floorno)) {
                    throw new Exception('Please provide a floor number.');
                }
                // Validate that the floor number contains only numeric characters and is greater than 0
                if (!is_numeric($floorno) || $floorno <= 0) {
                    throw new Exception('Floor number should be a number greater than 0.');
                }
                if (!isset($roomprice) || empty($roomprice) || !is_numeric($roomprice) || $roomprice <= 0) {
                    throw new Exception('Please provide a valid room price (greater than 0).');
                }
                // Validate room discount
                if (!isset($roomdisc) || empty($roomdisc) || !is_numeric($roomdisc) || $roomdisc <= 0 || $roomdisc > 100) {
                    throw new Exception('Please provide a valid room discount (max 100, greater than 0).');
                }
                // Validate room tax
                if (!isset($tax) || empty($tax) || !is_numeric($tax) || $tax <= 0 || $tax > 100) {
                    throw new Exception('Please provide a valid room tax (max 100, greater than 0).');
                }
                if (!isset($rmamenities) || empty($rmamenities)) {
                    throw new Exception('Please select at least one Amenity.');
                }
                // Validate room services
                if (!isset($rmservices) || empty($rmservices)) {
                    throw new Exception('Please select at least one service.');
                }
                // Validate room complimentary availabilities
                if (!isset($rmfreeavailabilities) || empty($rmfreeavailabilities)) {
                    throw new Exception('Please select at least one complimentary availability.');
                }

                // Check if at least one room image is uploaded for Room 1
                if ($roomIndex == 1 && (!isset($_FILES['roomimg1']['tmp_name'][0]) || empty($_FILES['roomimg1']['tmp_name'][0]))) {
                    throw new Exception("Please upload at least one image.");
                }

                // Validate room description
                if (!preg_match('/^[a-zA-Z][a-zA-Z\s,.-]{2,}$/', $roomdescription)) {
                    throw new Exception('Room description must start with a letter, be at least 3 characters long, and contain only letters, spaces, commas, hyphens, or full stops.');
                }
                $roomImgNames = array();

                foreach ($_FILES['roomimg' . $roomIndex]['tmp_name'] as $key => $tmp_name) {
                    $roomImg = basename($_FILES['roomimg' . $roomIndex]['name'][$key]);
                    $roomImgPath = $targetDir . $roomImg;
                    if (move_uploaded_file($tmp_name, $roomImgPath)) {
                        $roomImgNames[] = $roomImg;
                    }
                    else {
                        throw new Exception("Failed to upload room image: $roomImg");
                    }
                }
                $roomImages = implode(",", $roomImgNames);

                // SQL query for inserting room data into hoteldetails table
                $sqlHotelDetails = "INSERT INTO hoteldetails (agentid, hotelId, roomno, roomname,roomPopularType, floor, price, discount, tax, img, cancellationoption, amenities, Services, roomdiscription)
                                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?,?)";
                $stmtHotelDetails = mysqli_prepare($conn, $sqlHotelDetails);
                if ($stmtHotelDetails === false) {
                    throw new Exception('mysqli_prepare() failed: ' . htmlspecialchars(mysqli_error($conn)));
                }

                mysqli_stmt_bind_param($stmtHotelDetails, 'iissssssssssss',
                    $agentid, $lastInsertedHotelId, $roomno, $roomtype, $rmfreeavailabilities, $floorno, $roomprice, $roomdisc, $tax, $roomImages, $cancellation, $rmamenities, $rmservices, $roomdescription
                );

                $execHotelDetails = mysqli_stmt_execute($stmtHotelDetails);
                if ($execHotelDetails === false) {
                    throw new Exception('mysqli_stmt_execute() failed: ' . htmlspecialchars(mysqli_stmt_error($stmtHotelDetails)));
                }
            }

            $response['success'] = true;
            $response['message'] = 'Data inserted successfully.';
            echo json_encode($response);
            exit();
        }
        else {
            throw new Exception('Form submission method not allowed.');
        }    }
    catch (Throwable $t) {
        ob_end_clean();
        $response['success'] = false;
        $response['message'] = "Error: " . $t->getMessage();
        echo json_encode($response);
        exit();
    }
}
catch (Throwable $t) {
    if (ob_get_length())
        ob_end_clean();
    $response['success'] = false;
    $response['message'] = "Critical Error: " . $t->getMessage();
    echo json_encode($response);
    exit();
}
?>
