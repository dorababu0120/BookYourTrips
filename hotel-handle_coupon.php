<?php
include 'db.php';

session_start(); // Ensure session is started to get user id

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['couponInput'])) {
        $couponCode = $_POST['couponInput'];
        $userId = $_SESSION['user_id']; // Assuming you have a user session

        // Query to check if the coupon code exists, its status is equal to 1, and it belongs to the "Hotels" category
        // Also added validity date check to ensure manual entry is validated as well
        $todayDate = date("Y-m-d");
        $couponQuery = "SELECT *, `Maximum booking value` FROM offers 
                        WHERE couponCode = '$couponCode' 
                        AND status = 1 
                        AND OfferStatus = 'Active' 
                        AND category = 'Hotels' 
                        AND COALESCE(STR_TO_DATE(Validity, '%d %b %Y'), STR_TO_DATE(Validity, '%Y-%m-%d')) >= '$todayDate'";
        $couponResult = $conn->query($couponQuery);

        if ($couponResult && $couponResult->num_rows > 0) {
            $couponRow = $couponResult->fetch_assoc();
            $discountPrice = $couponRow['discountPrice'];
            $couponId = $couponRow['offerId']; // Use offerId as the coupon ID
            $maxBookingValue = $couponRow['Maximum booking value'];

            // Check if total price is provided and validate against minimum and maximum booking value
            if (isset($_POST['totalPrice'])) {
                $totalPrice = (float)$_POST['totalPrice'];
                
                // Requirement: Minimum booking total price 1200
                if ($totalPrice < 1200) {
                    $response = array("success" => false, "message" => "Coupon is only applicable for bookings above ₹1200.");
                    echo json_encode($response);
                    mysqli_close($conn);
                    exit();
                }

                if ($totalPrice < $maxBookingValue) {
                    $neededAmount = $maxBookingValue - $totalPrice;
                    $response = array("success" => false, "message" => "To apply this coupon, please add ₹" . $neededAmount . " more to your booking.");
                    echo json_encode($response);
                    mysqli_close($conn);
                    exit();
                }
            }

            // Check if the user has already used this coupon
            $usageQuery = "SELECT * FROM coupon_usage WHERE coupon_id = '$couponId' AND user_id = '$userId'";
            $usageResult = $conn->query($usageQuery);

            if ($usageResult->num_rows == 0) {
                // The user has not used this coupon yet, so they can use it now
                $status = 1; // Set status to 1 for a valid coupon
                $response = array("success" => true, "status" => $status, "discountPrice" => $discountPrice);
            } else {
                $status = 0; // Coupon has already been used by this user
                $response = array("success" => false, "status" => $status, "message" => "You have already used this coupon.");
            }
        } else {
            $status = 0; // Invalid coupon, not active, or expired
            $response = array("success" => false, "status" => $status, "message" => "invalid code");
        }

        echo json_encode($response);
    } else if (isset($_POST['updateCouponStatus']) && isset($_POST['couponCode'])) {
        $couponCode = $_POST['couponCode'];
        $userId = $_SESSION['user_id']; // Assuming you have a user session

        // Query to get the coupon ID
        $couponQuery = "SELECT offerId FROM offers WHERE couponCode = '$couponCode'";
        $couponResult = $conn->query($couponQuery);

        if ($couponResult && $couponResult->num_rows > 0) {
            $couponRow = $couponResult->fetch_assoc();
            $couponId = $couponRow['offerId'];

            // Check if the user has already used this coupon
            $usageQuery = "SELECT * FROM coupon_usage WHERE coupon_id = '$couponId' AND user_id = '$userId'";
            $usageResult = $conn->query($usageQuery);

            if ($usageResult->num_rows == 0) {
                // Mark the coupon as used for the current user by setting the usage count to 1
                $updateUsageQuery = "INSERT INTO coupon_usage (coupon_id, user_id, usage_count) VALUES ('$couponId', '$userId', 1)";
                if ($conn->query($updateUsageQuery) === TRUE) {
                    $response = array("success" => true);
                } else {
                    $response = array("success" => false, "message" => "Error updating coupon status: " . $conn->error);
                }
            } else {
                $response = array("success" => false, "message" => "You have already used this coupon.");
            }
        } else {
            $response = array("success" => false, "message" => "Coupon code not found.");
        }

        echo json_encode($response);
    }
}

mysqli_close($conn);                                            
?>





                                                                                                                                                                                                                                  
                                                                                         
