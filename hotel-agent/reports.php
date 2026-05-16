<?php
session_start();
include('../db.php');

// Ensure agent is logged in
$agentid = isset($_SESSION['agentid']) ? intval($_SESSION['agentid']) : 0;
if($agentid == 0){
    die("No agent logged in.");
}

/* ================= DETECT ALL YEARS ================= */
$years_res = mysqli_query($conn,"SELECT DISTINCT YEAR(checkoutdate) AS y 
                                FROM bookings 
                                WHERE status='booked' AND agentid=$agentid 
                                ORDER BY y ASC");
$all_years = [];
while($r = mysqli_fetch_assoc($years_res)) $all_years[] = $r['y'];

/* ================= YEARLY DATA ================= */
$year_labels = $all_years;
$year_data = [];
foreach($all_years as $y){
    $row = mysqli_fetch_assoc(mysqli_query($conn,"SELECT SUM(price) AS t 
                                                   FROM bookings 
                                                   WHERE status='booked' AND agentid=$agentid AND YEAR(checkoutdate)=$y"));
    $year_data[] = (int)($row['t'] ?? 0);
}

/* ================= MONTHLY DATA (current year) ================= */
$current_year = date('Y');
$month_labels = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
$month_data = [];
for($m=1;$m<=12;$m++){
    $row = mysqli_fetch_assoc(mysqli_query($conn,"SELECT SUM(price) AS t 
                                                   FROM bookings 
                                                   WHERE status='booked' AND agentid=$agentid AND YEAR(checkoutdate)=$current_year AND MONTH(checkoutdate)=$m"));
    $month_data[] = (int)($row['t'] ?? 0);
}

/* ================= WEEKLY DATA (current month) ================= */
$week_labels = ['Week 1','Week 2','Week 3','Week 4','Week 5'];
$week_data = [];
$current_month = date('m');
for($w=1;$w<=5;$w++){
    $row = mysqli_fetch_assoc(mysqli_query($conn,"SELECT SUM(price) AS t 
                                                   FROM bookings 
                                                   WHERE status='booked' AND agentid=$agentid AND YEAR(checkoutdate)=$current_year AND MONTH(checkoutdate)=$current_month AND FLOOR((DAY(checkoutdate)-1)/7)+1=$w"));
    $week_data[] = (int)($row['t'] ?? 0);
}

/* ================= COLORS ================= */
function generateNearbyColors($baseHue, $count){
    $colors = [];
    for($i=0;$i<$count;$i++){
        $light = 50 + ($i*5);
        $saturation = 60 + ($i*5);
        $colors[] = "hsl($baseHue,$saturation%,$light%)";
    }
    return $colors;
}
$week_colors = generateNearbyColors(210, count($week_labels));
$month_colors = generateNearbyColors(120, count($month_labels));
$year_colors = generateNearbyColors(280, count($year_labels));

/* ================= TOTAL ================= */
$total = mysqli_fetch_assoc(mysqli_query($conn,"SELECT SUM(price) AS t 
                                                FROM bookings 
                                                WHERE status='booked' AND agentid=$agentid"))['t'] ?? 0;

/* ================= FORMAT ================= */
function money($n){
    if($n>=10000000) return round($n/10000000,1).'Cr';
    if($n>=100000) return round($n/100000,1).'L';
    if($n>=1000) return round($n/1000,1).'K';
    return number_format($n);
}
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

 
    <?php include 'agent-header.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<style>
.containerr{max-width:1200px;margin:auto;padding:20px;}
h2{margin-bottom:25px;color:#333;}

/* Totals Cards */
.totals-container{display:flex; flex-wrap:wrap; gap:20px; margin-bottom:40px;}
.db-total-card{flex:1 1 200px; display:flex; align-items:center; background:#fff; padding:15px 20px; border-radius:12px; box-shadow:0 4px 12px rgba(0,0,0,0.08); transition:0.3s;}
.db-total-card:hover{transform:translateY(-5px); box-shadow:0 8px 20px rgba(0,0,0,0.15);}
.db-card-icon{width:50px;height:50px;display:flex;justify-content:center;align-items:center;border-radius:10px;font-size:22px;color:#fff;margin-right:15px;}
.db-card-title{font-weight:600;margin-bottom:5px;}
.db-card-amount{font-size:20px;font-weight:bold;color:#333;}

/* Charts */
.charts-container{display:grid; grid-template-columns:repeat(auto-fit,minmax(300px,1fr)); gap:20px;}
.db-chart-card{background:#fff;padding:20px;border-radius:12px;box-shadow:0 4px 15px rgba(0,0,0,0.08);}
.db-chart-title{font-weight:600;margin-bottom:15px;text-align:center;}
canvas{width:100% !important; height:300px !important;}

/* Export button */
#exportBtn{background:#dc3545;color:#fff;border:none;padding:10px 20px;border-radius:8px;cursor:pointer;font-size:16px;margin-bottom:20px;}
#exportBtn:hover{background:#c82333;}
</style>
</head>
<body>
<div class="containerr" id="dashboardContainer">
    <h2>📊 Agent Earnings Dashboard</h2>

    <!-- TOTALS -->
    <div class="totals-container">
        <div class="db-total-card">
            <div class="db-card-icon" style="background:#007bff">₹</div>
            <div>
                <div class="db-card-title">Total Earnings</div>
                <div class="db-card-amount"><?= money($total) ?></div>
            </div>
        </div>
        <div class="db-total-card">
            <div class="db-card-icon" style="background:#17a2b8">₹</div>
            <div>
                <div class="db-card-title">Weekly Total</div>
                <div class="db-card-amount"><?= money(array_sum($week_data)) ?></div>
            </div>
        </div>
        <div class="db-total-card">
            <div class="db-card-icon" style="background:#28a745">₹</div>
            <div>
                <div class="db-card-title">Monthly Total</div>
                <div class="db-card-amount"><?= money(array_sum($month_data)) ?></div>
            </div>
        </div>
        <div class="db-total-card">
            <div class="db-card-icon" style="background:#ffc107">₹</div>
            <div>
                <div class="db-card-title">Yearly Total</div>
                <div class="db-card-amount"><?= money(array_sum($year_data)) ?></div>
            </div>
        </div>
    </div>

    <!-- CHARTS -->
    <div class="charts-container">
        <div class="db-chart-card">
            <div class="db-chart-title">Weekly Earnings (Current Month)</div>
            <canvas id="weekPieChart"></canvas>
        </div>
        <div class="db-chart-card">
            <div class="db-chart-title">Monthly Earnings (<?= $current_year ?>)</div>
            <canvas id="monthPieChart"></canvas>
        </div>
        <div class="db-chart-card">
            <div class="db-chart-title">Yearly Earnings</div>
            <canvas id="yearPieChart"></canvas>
        </div>
    </div>
</div>

<!-- Export Button -->
<div style="text-align:right; margin-bottom:20px;">
    <button id="exportBtn">📤 Export Dashboard</button>
</div>

<script>
// Initialize Charts
new Chart(document.getElementById('weekPieChart'), {
    type:'pie',
    data:{
        labels: <?= json_encode($week_labels) ?>,
        datasets:[{data: <?= json_encode($week_data) ?>, backgroundColor: <?= json_encode($week_colors) ?>}]
    },
    options:{plugins:{tooltip:{callbacks:{label: ctx=>"₹ "+ctx.raw.toLocaleString()}}}}
});

new Chart(document.getElementById('monthPieChart'), {
    type:'pie',
    data:{
        labels: <?= json_encode($month_labels) ?>,
        datasets:[{data: <?= json_encode($month_data) ?>, backgroundColor: <?= json_encode($month_colors) ?>}]
    },
    options:{plugins:{tooltip:{callbacks:{label: ctx=>"₹ "+ctx.raw.toLocaleString()}}}}
});

new Chart(document.getElementById('yearPieChart'), {
    type:'pie',
    data:{
        labels: <?= json_encode($year_labels) ?>,
        datasets:[{data: <?= json_encode($year_data) ?>, backgroundColor: <?= json_encode($year_colors) ?>}]
    },
    options:{plugins:{tooltip:{callbacks:{label: ctx=>"₹ "+ctx.raw.toLocaleString()}}}}
});

// Export Dashboard to PDF
document.getElementById('exportBtn').addEventListener('click', async function() {
    const dashboard = document.getElementById('dashboardContainer');
    if(!dashboard) return alert("Dashboard container not found!");

    // Convert each canvas to an image for html2canvas
    const canvasList = dashboard.querySelectorAll('canvas');
    const imgList = [];
    canvasList.forEach(canvas => {
        const img = document.createElement('img');
        img.src = canvas.toDataURL('image/png');

        // Match the rendered size
        const style = getComputedStyle(canvas);
        img.style.width = style.width;
        img.style.height = style.height;

        canvas.style.display = 'none';
        canvas.parentNode.insertBefore(img, canvas);
        imgList.push({img, canvas});
    });

    // Capture the dashboard
    const capturedCanvas = await html2canvas(dashboard, { scale: 2, useCORS: true });
    const imgData = capturedCanvas.toDataURL('image/png');

    // Generate PDF
    const { jsPDF } = window.jspdf;
    const pdf = new jsPDF('p','mm','a4');
    const pdfWidth = pdf.internal.pageSize.getWidth();
    const pdfHeight = (capturedCanvas.height * pdfWidth) / capturedCanvas.width;

    pdf.addImage(imgData, 'PNG', 0, 0, pdfWidth, pdfHeight);
    pdf.save(`Agent-Earnings-Dashboard-${new Date().toISOString().slice(0,10)}.pdf`);

    // Restore original canvases
    imgList.forEach(({img, canvas}) => {
        img.remove();
        canvas.style.display = '';
    });
});
</script>

</main>

<!-- **************** MAIN CONTENT END **************** -->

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