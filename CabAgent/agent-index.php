<?php
session_start();
include('../db.php');

if (!isset($_SESSION['agent_id'])) {
    header("Location: agent-sign-in");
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

<!DOCTYPE html>
<html lang="en">

<head>
    <title>Agent Dashboard - BookYourTrips </title>

    <!-- Meta Tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="author" content="">
    <meta name="description" content="Access your personalized agent dashboard. Manage bookings, view earnings, and track performance easily. Stay organized and efficient with our intuitive dashboard for agents.">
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
        <!-- =======================
Menu item END -->

        <!-- =======================
Content START -->
        <section class="pt-0">
            <div class="container vstack gap-4">
                <!-- Title START -->
                <div class="row">
                    <div class="col-12">
                        <h1 class="fs-4 mb-0"><i class="bi bi-house-door fa-fw me-1"></i>Dashboard</h1>
                    </div>
                </div>
                <!-- Title END -->

                <!-- Counter START -->
                <div class="row g-4">
                    <!-- Counter item -->
                    <div class="col-sm-6 col-xl-3">
                        <a href="completed" class="card card-body border" style="text-decoration: none; color: inherit;">
                            <div class="d-flex align-items-center">
                                <!-- Icon -->
                                <div class="icon-xl bg-success rounded-3 text-white">
                                    <i class="bi bi-journals"></i>
                                </div>
                                <!-- =================================Php Start================================== -->
                                <?php
                                include "../db.php";


                                if (isset($_SESSION['agent_id'])) {
                                    $agent_id = $_SESSION['agent_id'];
                                    $sql = "SELECT * FROM billing_details WHERE driver_booking_id = '$agent_id'";
                                    $result = mysqli_query($conn, $sql);


                                    if ($result->num_rows > 0) {
                                        $row = $result->fetch_assoc();
                                        $createdAt = $row['created_at'];
                                        $formattedCreatedAt = date('d/m/Y H:i', strtotime($createdAt));
                                    }

                                    // SQL query to count total billing details for the driver
                                    $sql_total_count = "SELECT COUNT(*) as total_count FROM billing_details WHERE driver_booking_id = '$agent_id'";
                                    $result_total_count = mysqli_query($conn, $sql_total_count);

                                    if ($result_total_count->num_rows > 0) {
                                        $row_total_count = $result_total_count->fetch_assoc();
                                        $total_count = $row_total_count['total_count'];
                                    } else {
                                        $total_count = 0;
                                    }

                                    // SQL query to count new bookings for the driver
                                    $sql_new_bookings = "SELECT COUNT(*) as new_bookings_count FROM billing_details WHERE driver_booking_id = '$agent_id' AND (Status = 'Start' OR Status = 'Started' OR Status ='Active')";
                                    $result_new_bookings = mysqli_query($conn, $sql_new_bookings);

                                    if ($result_new_bookings->num_rows > 0) {
                                        $row_new_bookings = $result_new_bookings->fetch_assoc();
                                        $newBookings = $row_new_bookings['new_bookings_count'];
                                    } else {
                                        $newBookings = 0;
                                    }

                                    // SQL query to count rejected bookings for the driver
                                    $sql_reject_count = "SELECT COUNT(*) as reject_count FROM billing_details WHERE driver_booking_id = '$agent_id' AND (Status = 'Agent Reject' OR Status = 'Admin Reject' OR Status = 'User Reject')";

                                    $result_reject_count = mysqli_query($conn, $sql_reject_count);

                                    if ($result_reject_count->num_rows > 0) {
                                        $row_reject_count = $result_reject_count->fetch_assoc();
                                        $reject_count = $row_reject_count['reject_count'];
                                    } else {
                                        $reject_count = 0;
                                    }

                                    // SQL query to count reviewed bookings for the driver
                                   
$sql_review_count = "SELECT COUNT(*) as review_count 
FROM feedback 
WHERE driverId = '$agent_id'";

$result_review_count = mysqli_query($conn, $sql_review_count);

if ($result_review_count && mysqli_num_rows($result_review_count) > 0) {
    $row_review_count = mysqli_fetch_assoc($result_review_count);
    $review_count = $row_review_count['review_count'];
} else {
    $review_count = 0;
}


                                    // SQL query to count total number of cabs
                                    $sql_total_cabs = "SELECT COUNT(*) as total_cabs FROM cabs WHERE driver_id= '$agent_id'";
                                    $result_total_cabs = mysqli_query($conn, $sql_total_cabs);

                                    if ($result_total_cabs && mysqli_num_rows($result_total_cabs) > 0) {
                                        $row_total_cabs = mysqli_fetch_assoc($result_total_cabs);
                                        $total_cabs = $row_total_cabs['total_cabs'];
                                    } else {
                                        $total_cabs = 0;
                                    }
                                    // SQL query to count total number of petrol cabs
                                    $sql_petrol_cabs = "SELECT COUNT(*) as total_cancel_cabs 
                                    FROM billing_details 
                                    WHERE driver_booking_id = '$agent_id' 
AND (Status = 'User Cancel' OR Status = 'Agent Cancel')";
                                    $result_petrol_cabs = mysqli_query($conn, $sql_petrol_cabs);

                                    if ($result_petrol_cabs && mysqli_num_rows($result_petrol_cabs) > 0) {
                                        $row_petrol_cabs = mysqli_fetch_assoc($result_petrol_cabs);
                                        $total_cancel_cabs = $row_petrol_cabs['total_cancel_cabs'];
                                    } else {
                                        $total_cancel_cabs = 0;
                                    }
                                    // SQL query to count total number of petrol cabs
                                    $sql_petrol_cabs = "SELECT COUNT(*) as total_petrol_cabs FROM cabs WHERE driver_id= '$agent_id' AND fuel = 'Petrol'";
                                    $result_petrol_cabs = mysqli_query($conn, $sql_petrol_cabs);

                                    if ($result_petrol_cabs && mysqli_num_rows($result_petrol_cabs) > 0) {
                                        $row_petrol_cabs = mysqli_fetch_assoc($result_petrol_cabs);
                                        $total_petrol_cabs = $row_petrol_cabs['total_petrol_cabs'];
                                    } else {
                                        $total_petrol_cabs = 0;
                                    }

                                    // SQL query to count total number of diesel cabs
                                    $sql_diesel_cabs = "SELECT COUNT(*) as total_disel_cabs FROM cabs WHERE driver_id= '$agent_id' AND fuel = 'Disel'";
                                    $result_diesel_cabs = mysqli_query($conn, $sql_diesel_cabs);

                                    if ($result_diesel_cabs && mysqli_num_rows($result_diesel_cabs) > 0) {
                                        $row_diesel_cabs = mysqli_fetch_assoc($result_diesel_cabs);
                                        $total_diesel_cabs = $row_diesel_cabs['total_disel_cabs'];
                                    } else {
                                        $total_diesel_cabs = 0;
                                    }
                                } else {
                                    // Handle the case where agent_id is not set in the session
                                    echo "Driver ID is not set in the session.";
                                }

                                // Close the database connection
                                mysqli_close($conn);
                                ?>

                                <!-- =================================Php End================================== -->

                                <!-- Content -->
                                <div class="ms-3">
                                    <h4><?php echo $total_count ?></h4>
                                    <span>Total Bookings</span>
                                </div>
                            </div>
                        </a>
                    </div>

                    <!-- Counter item -->
                    <div class="col-sm-6 col-xl-3">
                        <a href="newbookings" class="card card-body border" style="text-decoration: none; color: inherit;">
                            <div class="d-flex align-items-center">
                                <!-- Icon -->
                                <div class="icon-xl bg-info rounded-3 text-white">
                                    <i class="bi bi bi-taxi-front"></i>
                                </div>
                                <!-- Content -->
                                <div class="ms-3">
                                    <h4><?php echo $newBookings ?></h4>
                                    <span>New Bookings</span>
                                </div>
                            </div>
                        </a>
                    </div>

                    <!-- Counter item -->
                    <div class="col-sm-6 col-xl-3">
                        <a href="reject" class="card card-body border" style="text-decoration: none; color: inherit;">
                            <div class="d-flex align-items-center">
                                <!-- Icon -->
                                <div class="icon-xl bg-warning rounded-3 text-white">
                                    <i class="bi bi-x-circle-fill"></i>
                                </div>
                                <!-- Content -->
                                <div class="ms-3">
                                    <h4><?php echo $reject_count ?></h4>
                                    <span>Rejected</span>
                                </div>
                            </div>
                        </a>
                    </div>

                    <!-- Counter item -->
                    <div class="col-sm-6 col-xl-3">
                        <a href="agent_review" class="card card-body border" style="text-decoration: none; color: inherit;">
                            <div class="d-flex align-items-center">
                                <!-- Icon -->
                                <div class="icon-xl bg-primary rounded-3 text-white">
                                    <i class="bi bi-star"></i>
                                </div>
                                <!-- Content -->
                                <div class="ms-3">
                                    <h4><?php echo $review_count ?></h4>
                                    <span>Total Reviews</span>
                                </div>
                            </div>
                        </a>
                    </div>

                    <!-- Counter END -->

                    <!-- Counter item -->
                    <div class="col-sm-6 col-xl-3">
                        <a href="agent_cablist" class="card card-body border" style="text-decoration: none; color: inherit;">
                            <div class="d-flex align-items-center">
                                <!-- Icon -->
                                <div class="icon-xl bg-twitter rounded-3 text-white">
                                    <i class="fa-solid fa-car-side"></i>
                                </div>
                                <!-- Content -->
                                <div class="ms-3">
                                    <h4><?php echo $total_cabs ?></h4>
                                    <span>Total cabs</span>
                                </div>
                            </div>
                        </a>
                    </div>

                    <!-- Counter item -->
                    <div class="col-sm-6 col-xl-3">
                        <a href="agent_cablist?fuel=Petrol" class="card card-body border" style="text-decoration: none; color: inherit;">
                            <div class="d-flex align-items-center">
                                <!-- Icon -->
                                <div class="icon-xl bg-instagram rounded-3 text-white">
                                    <i class="fa-solid fa-droplet"></i>

                                </div>
                                <!-- Content -->
                                <div class="ms-3">
                                    <h4><?php echo $total_petrol_cabs ?></h4>
                                    <span>Petrol</span>
                                </div>
                            </div>
                        </a>
                    </div>

                    <!-- Counter item -->
                    <div class="col-sm-6 col-xl-3">
                        <a href="agent_cablist?fuel=Disel" class="card card-body border" style="text-decoration: none; color: inherit;">
                            <div class="d-flex align-items-center">
                                <!-- Icon -->
                                <div class="icon-xl bg-dark rounded-3 text-white">
                                    <i class="bi bi-fuel-pump"></i>
                                </div>
                                <!-- Content -->
                                <div class="ms-3">
                                    <h4><?php echo $total_diesel_cabs ?></h4>
                                    <span>Diesel</span>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-sm-6 col-xl-3">
                        <a href="cancel" class="card card-body border" style="text-decoration: none; color: inherit;">
                            <div class="d-flex align-items-center">
                                <!-- Icon -->
                                <div class="icon-xl bg-danger rounded-3 text-white">
                                    <i class="bi bi-x"></i>
                                </div>
                                <!-- Content -->
                                <div class="ms-3">
                                    <h4><?php echo $total_cancel_cabs ?></h4>
                                    <span>Total Cancel</span>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>

                <!-- Graph START -->
                <!-- <div class="row g-4">
                    
                    <div class="col-lg-7 col-xl-8">
                       
                        <div class="card border h-100">
                            
                            <div class="card-header border-bottom">
                                <h5 class="card-header-title">Booking status</h5>
                            </div>
                            
                            <div class="card-body">
                                
                               
                                <div id="apexChartTrafficStat" class="mt-2"></div>
                            </div>
                        </div>
                        
                    </div>
                   
                    <div class="col-lg-4">
                        <div class="card border h-100">

                           
                            <div class="card-header border-bottom d-flex justify-content-between align-items-center">
                                <h5 class="card-header-title">Booking Traffic</h5>
                                
                            </div>

                           
                            <div class="card-body p-3">
                                
                                <div class="col-sm-6 mx-auto">
                                   
                                    <div class="d-flex justify-content-center" id="ChartTrafficView"></div>
                                </div>

                                
                                <ul class="list-group list-group-borderless align-items-center mt-3">
                                    <li class="list-group-item"><i class="text-success fas fa-circle me-2"></i>Total Bookings</li>
                                    <li class="list-group-item"><i class="text-info fas fa-circle me-2"></i>New Bookings</li>
                                    <li class="list-group-item"><i class="text-warning fas fa-circle me-2"></i>Total Rejected</li>
                                    <li class="list-group-item"><i class="text-primary fas fa-circle me-2"></i>Total Reviews</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    
                </div> -->
                <!-- Graph END -->

                <!-- Booking table START -->

                <!-- Booking table END -->
            </div>
        </section>
        <!-- =======================
Content END -->

    </main>
    <!-- **************** MAIN CONTENT END **************** -->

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
    <!-- ============================Chart Scrip Startt================================= -->
    <!-- Include ApexCharts library -->
    <!-- <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // Get the current month
            var currentMonth = new Date().getMonth();

            // Generate the categories array
            var categories = [];
            for (var i = currentMonth; i < 12; i++) {
                categories.push(new Date(0, i).toLocaleString('default', {
                    month: 'short'
                }));
            }
            for (var i = 0; i < currentMonth; i++) {
                categories.push(new Date(0, i).toLocaleString('default', {
                    month: 'short'
                }));
            }

            var trafficStatsChart = new ApexCharts(document.querySelector("#apexChartTrafficStat"), {
                series: [{
                    name: 'Total Bookings',
                    data: [<?php echo $total_count; ?>]
                }],
                chart: {
                    height: 320,
                    type: 'area',
                    toolbar: {
                        show: false
                    }
                },
                grid: {
                    strokeDashArray: 4,
                    position: 'back'
                },
                dataLabels: {
                    enabled: false
                },
                stroke: {
                    curve: 'smooth'
                },
                legend: {
                    show: true,
                    horizontalAlign: 'right',
                    position: 'top',
                    labels: {},
                    markers: {
                        width: 8,
                        height: 8
                    }
                },
                xaxis: {
                    labels: {
                        show: true
                    },
                    axisBorder: {
                        show: false
                    },
                    categories: categories,
                    overflowX: 'scroll'
                },
                tooltip: {
                    x: {
                        format: '<?php echo $formattedCreatedAt; ?>'
                    }
                }
            });

            trafficStatsChart.render();
            // Traffic views chart
            var trafficViewsChart = new ApexCharts(document.querySelector("#ChartTrafficView"), {
                series: [<?php echo $total_count; ?>, <?php echo $newBookings; ?>, <?php echo $reject_count; ?>, <?php echo $review_count; ?>],
                labels: ['Total Bookings', 'New Bookings',
                    'Total Rejected', 'Total Reviews'

                ],

                chart: {
                    height: 200,
                    width: 200,
                    type: 'donut',
                    sparkline: {
                        enabled: true
                    }
                },
                colors: [
                    '#28a745',
                    '#17A2B8',
                    '#ffc107',
                    '#2163e8'
                ],
                tooltip: {
                    theme: "dark"
                },
                responsive: [{
                    breakpoint: 480,
                    options: {
                        chart: {
                            width: 200,
                            height: 200,
                        },
                        legend: {
                            position: 'bottom'
                        }
                    }
                }]
            });
            trafficViewsChart.render();
        });
    </script> -->

    <!-- ======================================Chart Script End=========================================== -->
</body>


</html>