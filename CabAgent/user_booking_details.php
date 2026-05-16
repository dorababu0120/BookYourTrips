<?php
session_start();
include('../db.php');

if (!isset($_SESSION['agent_id'])) {
    header("Location: ../agentssignin");
    exit();
}

if (isset($_SESSION['agent_id'])) {
    $agent_id = $_SESSION['agent_id'];

    $sql = "SELECT * FROM driver WHERE id = '$agent_id'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $fname = $row['FirstName'];
    }
}
?>
<?php
include "../db.php";

// Check if BookingId is set in the URL
if (isset($_GET['BookingId'])) {
    $bookingId = mysqli_real_escape_string($conn, $_GET['BookingId']);

    // SQL query to fetch booking details including billing_name, email, phone, and gender
    $sql = "SELECT bd.*, c.driver_id, c.CabStatus
            FROM billing_details bd
            INNER JOIN cabs c ON bd.cab_booking_id = c.cabid
            WHERE bd.id = '$bookingId'";
    $result = mysqli_query($conn, $sql);

    if (!$result) {
        echo "Error: " . mysqli_error($conn);
    } else {
        if (mysqli_num_rows($result) > 0) {
            $row = mysqli_fetch_assoc($result);
            // Display the booking details
            $displayBookingId = $row['id'];
            $fromLocation = $row['FromLocation'];
            $toLocation = $row['ToLocation'];
            $totalPrice = $row['TotalPrice'];
            $paidPrice = $row['HalforFullPayment'];
            $date = $row['pickupdate'];
            $formattedDate = date("d F Y", strtotime($date));
            $routeType = $row['RouteType'];
            $displayStatus = $row['Status'];
            $driverId = $row['driver_id'];
            $cabStatus = $row['CabStatus'];
            $billingName = $row['billing_name'];
            $email = $row['Email'];
            $phone = $row['phone'];
            $gender = $row['gender'];

            $couponPrice = $row['CouponPrice'];
            // Calculate the payment status
            $paymentStatus = calculatePaymentStatus($totalPrice, $paidPrice, $couponPrice);
?>
            <!DOCTYPE html>
            <html lang="en">

            <head>
                <meta charset="UTF-8">
                <meta name="viewport" content="width=device-width, initial-scale=1.0">
                <title>User Booking Details - BookYourTrips</title>
                <meta charset="utf-8">
                <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
                <meta name="author" content="">
                <meta name="description" content="Access detailed information about your bookings. View booking status, manage preferences, and stay updated on your travel arrangements for a hassle-free experience.">
                <meta name="Keyword" content="book your cab">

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

                <!-- Theme CSS -->
                <link rel="stylesheet" type="text/css" href="../assets/css/style.css">
                <link rel="stylesheet" href="styles.css">
                <style>
                    .container-1 {
                        max-width: 900px;
                        margin: 0 auto;
                        background: #fff;
                        padding: 20px;
                        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
                        border-radius: 8px;
                        margin-bottom: 20px;
                    }

                    h2 {
                        text-align: center;
                        color: #333;
                        margin-bottom: 40px;
                        border-bottom: 2px solid black;
                    }

                    .details {
                        display: grid;
                        grid-template-columns: auto auto;
                        gap: 10px;
                        margin-left: 30px;
                    }

                    .details div {
                        display: flex;
                        flex-direction: row;
                    }

                    .details .label {
                        flex: 1;
                        font-weight: bold;
                        text-align: left;
                        margin-right: 10px;
                        font-size: 18px;
                    }

                    .details .value {
                        flex: 1;
                        text-align: left;
                        font-size: 16px;
                    }
                </style>

            </head>

            <body>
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
                    <div class="container-1">
                        <h2 class="center-text">User Details</h2>
                        <div class="details center-content">
                            <div>
                                <div class="label">User Name:</div>
                                <div class="value"><?php echo $billingName; ?></div>
                            </div>
                            <div>
                                <div class="label">Phone:</div>
                                <div class="value"><?php echo $phone; ?></div>
                            </div>
                            <div>
                                <div class="label">Booking ID:</div>
                                <div class="value"><?php echo $displayBookingId; ?></div>
                            </div>
                            <div>
                                <div class="label">Total Price:</div>
                                <div class="value">₹ <?php echo $totalPrice; ?></div>
                            </div>
                            <div>
                                <div class="label">Paid Price:</div>
                                <div class="value">₹ <?php echo $paidPrice; ?></div>
                            </div>
                            <?php if ($displayStatus === 'Completed' || $displayStatus === 'Updated'): ?>
                            <div>
                                <div class="label">Ride Status:</div>
                                <div class="value">Completed</div>
                            </div>
                            <div>
                                <div class="label">Payment Status:</div>
                                <div class="value"><?php echo $paymentStatus; ?></div>
                            </div>
                            <?php else: ?>
                            <div>
                                <div class="label">Payment Status:</div>
                                <div class="value"><?php echo $paymentStatus; ?></div>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php
                    $backUrl = "NewBookings";
                    if (isset($_SERVER['HTTP_REFERER'])) {
                        $backUrl = $_SERVER['HTTP_REFERER'];
                    }
                    ?>
                    <a href="<?php echo htmlspecialchars($backUrl); ?>" class="btn btn-success m-1 backbtn">Back</a>

                    <style>
                        .backbtn {
                            left: 680px;
                        }

                        @media (max-width: 768px) {

                            .container-1 {
                                max-width: 600px;
                                margin: auto;
                                padding: 20px;
                            }

                            .center-text {
                                text-align: center;
                            }

                            .details {
                                display: flex;
                                flex-direction: column;
                                gap: 10px;
                            }

                            .details div {
                                display: flex;
                                justify-content: space-between;
                            }

                            .label {
                                font-weight: bold;
                            }

                            .backbtn {
                                display: block;
                                margin: 20px auto;
                                width: 100px;
                                text-align: center;
                            }

                            .container-1 {
                                padding: 10px;
                            }

                            .details {
                                gap: 5px;
                            }

                            .backbtn {
                                width: 80px;
                                left: 150px;
                            }

                        }
                    </style>


        <?php
        } else {
            echo "<p>No booking details found for the given ID.</p>";
        }
    }
} else {
    echo "<p>No BookingId provided.</p>";
}

mysqli_close($conn);

function calculatePaymentStatus($totalPrice, $paidPrice, $couponPrice)
{
    $totalPrice = (float)$totalPrice;
    $paidPrice = (float)$paidPrice;
    $couponPrice = (float)$couponPrice;
    
    $expectedFullPayment = round($totalPrice - $couponPrice);
    if ($paidPrice >= $expectedFullPayment) {
        return "Full Payment";
    } 
    elseif ($paidPrice >= ($expectedFullPayment / 2)) {
        return "Half Payment";
    } 
    else {
        return "Pending Payment";
    }
}
        ?>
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

        <!-- ThemeFunctions -->
        <script src="../assets/js/functions.js"></script>

            </body>

            </html>