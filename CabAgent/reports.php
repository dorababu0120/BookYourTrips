<?php
session_start();
include('../db.php');

if (!isset($_SESSION['agent_id'])) {
    header("Location: ../agentssignin");
    exit();
}

// SESSION
$agentid = isset($_SESSION['agent_id']) ? intval($_SESSION['agent_id']) : 0;

$condition = "WHERE (bd.Status='Completed' OR bd.Status='Updated') AND c.driver_id=$agentid";

// ---------------- GET BOOKINGS ----------------
$sql = "SELECT bd.TotalPrice, bd.created_at 
        FROM billing_details bd
        JOIN cabs c ON bd.cab_booking_id = c.cabid
        $condition";

$res = $conn->query($sql);

$dailyData = [];

while ($row = $res->fetch_assoc()) {
    $date = (new DateTime($row['created_at']))->format('Y-m-d');
    if (!isset($dailyData[$date]))
        $dailyData[$date] = 0;

    $dailyData[$date] += $row['TotalPrice'];
}

$conn->close();
ksort($dailyData);

// ---------------- CALCULATE TOTALS ----------------
$today = new DateTime();
$weekStart = clone $today;
$weekStart->modify('monday this week');
$weekEnd = clone $weekStart;
$weekEnd->modify('sunday this week');

$weeklyTotal = 0;
$monthlyTotal = 0;
$yearlyTotal = 0;
$overallTotal = array_sum($dailyData);

$weeksInMonth = array_fill(1, 5, 0); // Week 1 to 5
$monthsInYear = array_fill(1, 12, 0); // Jan to Dec
$yearlyChartData = [];

foreach ($dailyData as $date => $amount) {
    $d = new DateTime($date);

    // Current week (for summary block)
    if ($d >= $weekStart && $d <= $weekEnd) {
        $weeklyTotal += $amount;
    }

    // Current month
    if ($d->format('Y') == $today->format('Y') && $d->format('n') == $today->format('n')) {
        $monthlyTotal += $amount;

        $dayOfMonth = (int) $d->format('j');
        $weekNum = ceil($dayOfMonth / 7);
        if ($weekNum > 5)
            $weekNum = 5;
        $weeksInMonth[$weekNum] += $amount;
    }

    // Current year
    if ($d->format('Y') == $today->format('Y')) {
        $yearlyTotal += $amount;

        $monthNum = (int) $d->format('n');
        $monthsInYear[$monthNum] += $amount;
    }

    // Overall Yearly
    $yearNum = (int) $d->format('Y');
    if (!isset($yearlyChartData[$yearNum]))
        $yearlyChartData[$yearNum] = 0;
    $yearlyChartData[$yearNum] += $amount;
}
ksort($yearlyChartData);

// Format numbers like 11.4K
function formatAmount($amount)
{
    if ($amount >= 1000)
        return number_format($amount / 1000, 1) . 'K';
    return number_format($amount);
}

$weeklyTotalFormatted = formatAmount($weeklyTotal);
$monthlyTotalFormatted = formatAmount($monthlyTotal);
$yearlyTotalFormatted = formatAmount($yearlyTotal);
$overallTotalFormatted = formatAmount($overallTotal);
?>

<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<title>Agent Dashboard | BookYourTrips</title>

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

<link rel="shortcut icon" href="../assets/images/image_bookyourtrips_logo.png">
<link rel="stylesheet" type="text/css" href="../assets/vendor/font-awesome/css/all.min.css">
<link rel="stylesheet" type="text/css" href="../assets/vendor/bootstrap-icons/bootstrap-icons.css">
<link rel="stylesheet" type="text/css" href="../assets/css/style.css">

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
.dashboard-container{ max-width:1200px; margin:auto; padding:20px; }
.dashboard-header{ font-size:24px; font-weight:bold; margin-bottom:25px; color:var(--bs-heading-color); }
.dashboard-summary{ display:grid; grid-template-columns: repeat(auto-fit,minmax(220px,1fr)); gap:20px; margin-bottom:35px; }
.dashboard-card{ background:var(--bs-body-bg); padding:18px; border-radius:12px; box-shadow:0 4px 12px rgba(0,0,0,0.08); display:flex; justify-content:space-between; align-items:center; transition:0.3s; border:1px solid var(--bs-border-color); }
.dashboard-card:hover{ transform:translateY(-5px); box-shadow:0 10px 18px rgba(0,0,0,0.15); }
.dashboard-card h5{ margin:0; color:var(--bs-gray-600); font-size:14px; }
.dashboard-card p{ margin-top:6px; font-size:22px; font-weight:bold; color:var(--bs-heading-color); }
.dashboard-card span{ font-size:22px; padding:8px; border-radius:8px; color:#fff; }
.dashboard-summary .dashboard-card:nth-child(1) span{ background:#3f51b5; }
.dashboard-summary .dashboard-card:nth-child(2) span{ background:#2e7d32; }
.dashboard-summary .dashboard-card:nth-child(3) span{ background:#fb8c00; }
.dashboard-summary .dashboard-card:nth-child(4) span{ background:#333; }
.dashboard-chart-box{ background:var(--bs-body-bg); padding:18px; border-radius:12px; margin-bottom:25px; box-shadow:0 4px 10px rgba(0,0,0,0.08); border:1px solid var(--bs-border-color); display:flex; flex-direction:column; }
.chart-wrapper{ position:relative; flex-grow:1; min-height:0; width:100%; display:flex; justify-content:center; align-items:center; }
canvas{ width:100% !important; height:100% !important; max-width: 300px; max-height: 300px; }
.dashboard-chart-box h4{ margin-bottom:15px; font-size:16px; color:var(--bs-heading-color); flex-shrink:0; text-align:center; }
.pie-charts-container { display:grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap:20px; }
</style>
</head>

<body>

<header class="navbar-light header-sticky">
<?php include 'agent-navbar.php'; ?>
</header>
<main>
<?php include 'agent-header.php'; ?>

<div class="dashboard-container">
    <div class="dashboard-header"><i class="bi bi-graph-up fa-fw me-1"></i> Earnings Dashboard</div>

    <!-- SUMMARY CARDS -->
    <div class="dashboard-summary">
        <div class="dashboard-card">
            <div>
                <h5>Weekly Earnings</h5>
                <p>₹<?php echo $weeklyTotalFormatted; ?></p>
            </div>
            <span>📅</span>
        </div>
        <div class="dashboard-card">
            <div>
                <h5>Monthly Earnings</h5>
                <p>₹<?php echo $monthlyTotalFormatted; ?></p>
            </div>
            <span>📆</span>
        </div>
        <div class="dashboard-card">
            <div>
                <h5>Yearly Earnings</h5>
                <p>₹<?php echo $yearlyTotalFormatted; ?></p>
            </div>
            <span>📊</span>
        </div>
        <div class="dashboard-card">
            <div>
                <h5>Overall Earnings</h5>
                <p>₹<?php echo $overallTotalFormatted; ?></p>
            </div>
            <span>💰</span>
        </div>
    </div>

    <!-- PIE CHARTS GRID -->
    <div class="pie-charts-container">
        <!-- WEEKLY CHART -->
        <div class="dashboard-chart-box">
            <h4>Weekly Earnings (Current Month)</h4>
            <div class="chart-wrapper">
                <canvas id="weeklyChart"></canvas>
            </div>
        </div>

        <!-- MONTHLY CHART -->
        <div class="dashboard-chart-box">
            <h4>Monthly Earnings (<?php echo date('Y'); ?>)</h4>
            <div class="chart-wrapper">
                <canvas id="monthlyChart"></canvas>
            </div>
        </div>

        <!-- YEARLY CHART -->
        <div class="dashboard-chart-box">
            <h4>Yearly Earnings</h4>
            <div class="chart-wrapper">
                <canvas id="yearlyChart"></canvas>
            </div>
        </div>
    </div>
</div>

<script>
const pieOptions = {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
        legend: { position: 'top', labels: { boxWidth: 12, padding: 15 } },
        tooltip: { callbacks: { label: ctx => '₹ ' + ctx.raw } }
    }
};

const weeklyColors = ['#3a86ff', '#4f94ff', '#64a3ff', '#79b1ff', '#8ec0ff'];
const monthlyColors = ['#2dc653', '#4cd06f', '#6bda8b', '#8ae4a7', '#a9ecc3', '#2dc653', '#4cd06f', '#6bda8b', '#8ae4a7', '#a9ecc3', '#2dc653', '#4cd06f'];
const yearlyColors = ['#9d4edd', '#c77dff', '#e0aaff', '#5a189a', '#7b2cbf'];

const yearlyLabels = <?php echo json_encode(array_keys($yearlyChartData)); ?>;
const yearlyData = <?php echo json_encode(array_values($yearlyChartData)); ?>;

// WEEKLY CHART
new Chart(document.getElementById('weeklyChart'), {
    type: 'pie',
    data: {
        labels: ['Week 1', 'Week 2', 'Week 3', 'Week 4', 'Week 5'],
        datasets: [{
            data: <?php echo json_encode(array_values($weeksInMonth)); ?>,
            backgroundColor: weeklyColors,
            borderWidth: 1,
            borderColor: '#fff'
        }]
    },
    options: pieOptions
});

// MONTHLY CHART
new Chart(document.getElementById('monthlyChart'), {
    type: 'pie',
    data: {
        labels: ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'],
        datasets: [{
            data: <?php echo json_encode(array_values($monthsInYear)); ?>,
            backgroundColor: monthlyColors,
            borderWidth: 1,
            borderColor: '#fff'
        }]
    },
    options: pieOptions
});

// YEARLY CHART
new Chart(document.getElementById('yearlyChart'), {
    type: 'pie',
    data: {
        labels: yearlyLabels,
        datasets: [{
            data: yearlyData,
            backgroundColor: yearlyColors.slice(0, yearlyLabels.length),
            borderWidth: 1,
            borderColor: '#fff'
        }]
    },
    options: pieOptions
});
</script>
<!-- Export Button -->
<div style="text-align:right; margin-bottom:20px; max-width:1200px; margin-left:auto; margin-right:auto; padding:0 20px;">
    <button id="exportBtn" class="btn btn-primary"><i class="bi bi-file-earmark-pdf me-2"></i>Export Dashboard</button>
</div>

<!-- Include libraries -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

<script>
document.getElementById('exportBtn').addEventListener('click', function() {
    const dashboard = document.querySelector('.dashboard-container');

    html2canvas(dashboard, { scale: 2 }).then(canvas => {
        const imgData = canvas.toDataURL('image/png');

        const { jsPDF } = window.jspdf;
        const pdf = new jsPDF('p', 'mm', 'a4');
        const pdfWidth = pdf.internal.pageSize.getWidth();
        const pdfHeight = (canvas.height * pdfWidth) / canvas.width;

        pdf.addImage(imgData, 'PNG', 0, 0, pdfWidth, pdfHeight);
        pdf.save('Earnings-Dashboard-<?php echo date("Y-m-d"); ?>.pdf');
    });
});
</script>
</main>
<?php include "agent_f.php" ?>

<script src="../assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
<script src="../assets/vendor/apexcharts/js/apexcharts.min.js"></script>
<script src="../assets/vendor/choices/js/choices.min.js"></script>
<script src="../assets/js/functions.js"></script>

</body>
</html>
