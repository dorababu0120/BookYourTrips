<?php
include('../db.php');
session_start();

/*
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin-sign-in");
    exit();
}
*/

$completed_status = "Status = 'Completed' OR Status = 'Updated'";

/* ================= DETECT ALL YEARS (Completed Only) ================= */
$years_res = mysqli_query($conn,"SELECT DISTINCT YEAR(created_at) AS y FROM billing_details WHERE $completed_status ORDER BY y ASC");
$all_years = [];
while($r = mysqli_fetch_assoc($years_res)) $all_years[] = $r['y'];

/* ================= YEARLY DATA (Completed Only) ================= */
$year_labels = $all_years;
$year_data = [];
foreach($all_years as $y){
    $row = mysqli_fetch_assoc(mysqli_query($conn,"SELECT SUM(CAST(HalforFullPayment AS DECIMAL(10,2))) AS t FROM billing_details WHERE YEAR(created_at)=$y AND ($completed_status)"));
    $year_data[] = (float)($row['t'] ?? 0);
}

/* ================= MONTHLY DATA (current year, Completed Only) ================= */
$current_year = date('Y');
$month_labels = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
$month_data = [];
for($m=1;$m<=12;$m++){
    $row = mysqli_fetch_assoc(mysqli_query($conn,"SELECT SUM(CAST(HalforFullPayment AS DECIMAL(10,2))) AS t FROM billing_details WHERE YEAR(created_at)=$current_year AND MONTH(created_at)=$m AND ($completed_status)"));
    $month_data[] = (float)($row['t'] ?? 0);
}

/* ================= WEEKLY DATA (current month, Completed Only) ================= */
$week_labels = ['Week 1','Week 2','Week 3','Week 4','Week 5'];
$week_data = [];
$current_month = date('m');
for($w=1;$w<=5;$w++){
    $row = mysqli_fetch_assoc(mysqli_query($conn,"SELECT SUM(CAST(HalforFullPayment AS DECIMAL(10,2))) AS t FROM billing_details WHERE YEAR(created_at)=$current_year AND MONTH(created_at)=$current_month AND FLOOR((DAY(created_at)-1)/7)+1=$w AND ($completed_status)"));
    $week_data[] = (float)($row['t'] ?? 0);
}

/* ================= SUMMARY METRICS ================= */
// 1. Overall Completed
$total_completed = mysqli_fetch_assoc(mysqli_query($conn,"SELECT SUM(CAST(HalforFullPayment AS DECIMAL(10,2))) AS t FROM billing_details WHERE $completed_status"))['t'] ?? 0;

// 2. Weekly Completed (Current Month Sum)
$weekly_comp_sum = array_sum($week_data);

// 3. Monthly Completed (Current Year Sum)
$monthly_comp_sum = array_sum($month_data);

// 4. Yearly Completed
$yearly_comp_sum = array_sum($year_data);

// 5. Total Refunded Paid
$total_refunded = mysqli_fetch_assoc(mysqli_query($conn,"SELECT SUM(CAST(RefundAmount AS DECIMAL(10,2))) AS t FROM billing_details WHERE Status = 'Refund Paid'"))['t'] ?? 0;

// 6. Processing Amount
$total_processing = mysqli_fetch_assoc(mysqli_query($conn,"SELECT SUM(CAST(HalforFullPayment AS DECIMAL(10,2))) AS t FROM billing_details WHERE Status = 'Active' OR Status = 'Agent Accepted'"))['t'] ?? 0;

// 7. Overall Records Earnings (All Status)
$total_overall = mysqli_fetch_assoc(mysqli_query($conn,"SELECT SUM(CAST(HalforFullPayment AS DECIMAL(10,2))) AS t FROM billing_details"))['t'] ?? 0;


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

/* ================= FORMAT ================= */
function money($n){
    if($n>=10000000) return round($n/10000000,1).'Cr';
    if($n>=100000) return round($n/100000,1).'L';
    if($n>=1000) return round($n/1000,1).'K';
    return number_format($n);
}

/* ================= EXPORT LOGIC ================= */
if(isset($_GET['export']) && $_GET['export'] == 'csv'){
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="cab_reports_'.date('Y-m-d').'.csv"');
    $output = fopen('php://output', 'w');
    fputcsv($output, ['Metric', 'Period', 'Amount (₹)']);
    fputcsv($output, ['Total Completed (Overall)', 'All Time', $total_completed]);
    fputcsv($output, ['Weekly Completed', date('F'), $weekly_comp_sum]);
    fputcsv($output, ['Monthly Completed', date('Y'), $monthly_comp_sum]);
    fputcsv($output, ['Yearly Completed', 'All Years', $yearly_comp_sum]);
    fputcsv($output, ['Total Refunded', 'All Time', $total_refunded]);
    fputcsv($output, ['Processing Amount', 'All Time', $total_processing]);
    fputcsv($output, ['Overall All Status', 'All Time', $total_overall]);
    fclose($output);
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Cab Reports Dashboard | BookYourTrips</title>
    <script>
        const storedTheme = localStorage.getItem('theme')
        const getPreferredTheme = () => {
            if (storedTheme) return storedTheme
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
    </script>
    <link rel="shortcut icon" href="../assets/images/image_bookyourtrips_tab.png">
    <link rel="preconnect" href="https://fonts.googleapis.com/">
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&amp;family=Poppins:wght@400;500;700&amp;display=swap">
    <link rel="stylesheet" type="text/css" href="../assets/vendor/font-awesome/css/all.min.css">
    <link rel="stylesheet" type="text/css" href="../assets/vendor/bootstrap-icons/bootstrap-icons.css">
    <link rel="stylesheet" type="text/css" href="../assets/vendor/overlay-scrollbar/css/overlayscrollbars.min.css">
    <link rel="stylesheet" type="text/css" href="../assets/css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    <style>
        .page-content-wrapper { background: #f8f9fa; }
        .report-header { display: flex; align-items: center; margin-bottom: 2rem; }
        .report-header i { font-size: 2rem; margin-right: 1rem; color: #5846E9; }
        
        .premium-card { border-radius:15px; border:none; background:#fff; padding:1.5rem; display:flex; align-items:center; box-shadow: 0 4px 12px rgba(0,0,0,0.03); transition: transform 0.2s; height: 100%; }
        .premium-card:hover { transform: translateY(-5px); }
        
        .icon-box { width:60px; height:60px; border-radius:12px; display:flex; justify-content:center; align-items:center; margin-right:1.25rem; font-size:1.5rem; color:#fff; }
        .icon-purple { background: #5846E9; }
        .icon-teal { background: #2BB2BB; }
        .icon-green { background: #1DB48F; }
        .icon-orange { background: #FFB822; }
        
        .card-info .label { font-size: 0.85rem; color: #666; font-weight: 500; margin-bottom: 2px; }
        .card-info .value { font-size: 1.75rem; font-weight: 700; color: #333; }
        
        .chart-container { background:#fff; border-radius:15px; padding:1.5rem; box-shadow: 0 4px 12px rgba(0,0,0,0.03); height: 100%; }
        .chart-title { font-weight: 700; color: #444; margin-bottom: 1.5rem; font-size: 1rem; display: flex; align-items: center; min-height: 3rem; }
        .chart-title::before { content: ""; width: 4px; min-height: 16px; background: #5846E9; border-radius: 2px; margin-right: 10px; flex-shrink: 0; }
        
        .btn-export-pdf { background: #E53E3E; color: white; border: none; padding: 0.6rem 1.5rem; border-radius: 8px; font-weight: 600; transition: 0.3s; display: flex; align-items: center; }
        .btn-export-pdf:hover { background: #C53030; color: white; transform: scale(1.05); }
        
        [data-bs-theme='dark'] .premium-card, [data-bs-theme='dark'] .chart-container { background: #1e1e1e; }
        [data-bs-theme='dark'] .card-info .value { color: #eee; }
        [data-bs-theme='dark'] .card-info .label { color: #aaa; }
        
        /* PDF Export Tweaks */
        .exporting { 
            width: 800px !important; 
            min-width: 800px !important; 
            margin: 0 !important; 
            padding: 30px !important; 
            background: #fff !important; 
            color: #000 !important;
        }
        .exporting .premium-card, .exporting .chart-container { border: 1px solid #eee !important; box-shadow: none !important; }
        .exporting .card-info .value { color: #000 !important; }
        .exporting .card-info .label { color: #666 !important; }
        [data-bs-theme='dark'] .exporting { background: #fff !important; color: #000 !important; }
        [data-bs-theme='dark'] .exporting .card-info .value { color: #000 !important; }
        [data-bs-theme='dark'] .exporting .card-info .label { color: #666 !important; }
    </style>
</head>
<body>
<main>
    <?php include "admin-sidebar.php" ?>
    <div class="page-content">
        <?php include "admin-navbar.php" ?>
        <div class="page-content-wrapper p-xxl-4">
            <div class="container-fluid">
                <div id="report-area">
                    <div class="d-flex justify-content-between align-items-center mb-5 mt-2">
                        <div class="report-header">
                            <i class="fas fa-chart-bar"></i>
                            <h1 class="h3 mb-0 fw-bold">Cab Earnings Reports</h1>
                        </div>
                        <div class="d-flex gap-2">
                            <button onclick="downloadPDF()" class="btn-export-pdf">
                                <i class="bi bi-file-earmark-pdf-fill me-2"></i>Export
                            </button>
                            <!-- <a href="?export=csv" class="btn btn-outline-primary btn-sm d-flex align-items-center">
                                <i class="bi bi-file-earmark-excel me-2"></i>CSV
                            </a> -->
                        </div>
                    </div>

                    <!-- ROW 1: PRIMARY METRICS -->
                    <div class="row g-4 mb-5">
                        <div class="col-md-3">
                            <div class="premium-card">
                                <div class="icon-box icon-purple">₹</div>
                                <div class="card-info">
                                    <div class="label">Total Earnings</div>
                                    <div class="value"><?= money($total_completed) ?></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="premium-card">
                                <div class="icon-box icon-teal">₹</div>
                                <div class="card-info">
                                    <div class="label">Weekly Total</div>
                                    <div class="value"><?= money($weekly_comp_sum) ?></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="premium-card">
                                <div class="icon-box icon-green">₹</div>
                                <div class="card-info">
                                    <div class="label">Monthly Total</div>
                                    <div class="value"><?= money($monthly_comp_sum) ?></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="premium-card">
                                <div class="icon-box icon-orange">₹</div>
                                <div class="card-info">
                                    <div class="label">Yearly Total</div>
                                    <div class="value"><?= money($yearly_comp_sum) ?></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- CHARTS -->
                    <div class="row g-4 mb-5">
                        <div class="col-lg-4">
                            <div class="chart-container">
                                <div class="chart-title">Weekly Earnings (Current Month)</div>
                                <div style="height: 400px;"><canvas id="weekChart"></canvas></div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="chart-container">
                                <div class="chart-title">Monthly Earnings (<?= $current_year ?>)</div>
                                <div style="height: 400px;"><canvas id="monthChart"></canvas></div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="chart-container">
                                <div class="chart-title">Yearly Earnings</div>
                                <div style="height: 400px;"><canvas id="yearChart"></canvas></div>
                            </div>
                        </div>
                    </div>

                    <!-- SECONDARY METRICS -->
                    <?php /*
                     <div class="row g-4 mb-4">
                        <div class="col-md-4">
                            <div class="premium-card" style="border-left: 4px solid #E53E3E;">
                                <div class="card-info">
                                    <div class="label text-danger">Total Refunded Paid</div>
                                    <div class="h4 mb-0 fw-bold">₹<?= number_format($total_refunded) ?></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="premium-card" style="border-left: 4px solid #3182CE;">
                                <div class="card-info">
                                    <div class="label text-primary">Processing Amount</div>
                                    <div class="h4 mb-0 fw-bold">₹<?= number_format($total_processing) ?></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="premium-card" style="border-left: 4px solid #4A5568;">
                                <div class="card-info">
                                    <div class="label">Overall (All Status)</div>
                                    <div class="h4 mb-0 fw-bold">₹<?= number_format($total_overall) ?></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    */ ?>
                </div>
            </div>
        </div>
    </div>
</main>
<script>
const chartOpts = {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
        legend: { position: 'bottom', labels: { usePointStyle: true, boxWidth: 8, font: { size: 10, weight: 'bold' }, padding: 12 } },
        tooltip: { 
            backgroundColor: 'rgba(0,0,0,0.8)',
            padding: 12,
            titleFont: { size: 14 },
            bodyFont: { size: 13 },
            callbacks: { label: ctx => " ₹ " + ctx.raw.toLocaleString() } 
        }
    }
};

// Compact options for the Monthly chart (lots of legend items)
const compactChartOpts = JSON.parse(JSON.stringify(chartOpts));
compactChartOpts.plugins.legend.labels.font.size = 9;
compactChartOpts.plugins.legend.labels.padding = 8;

// Colors from reference image
const blueShades = ['#3182CE', '#4299E1', '#63B3ED', '#90CDF4', '#BEE3F8'];
const greenShades = ['#2F855A', '#38A169', '#48BB78', '#68D391', '#9AE6B4', '#C6F6D5', '#F0FFF4', '#E6FFFA', '#B2F5EA', '#81E6D9', '#4FD1C5', '#38B2AC'];
const purpleShades = ['#553C9A', '#6B46C1', '#805AD5', '#9F7AEA', '#B794F4'];

new Chart(document.getElementById('weekChart'),{
    type:'pie',
    data: { labels:<?= json_encode($week_labels) ?>, datasets: [{ data:<?= json_encode($week_data) ?>, backgroundColor:blueShades, borderWidth:2, borderColor:'#fff' }] },
    options: chartOpts
});

new Chart(document.getElementById('monthChart'),{
    type:'pie',
    data: { labels:<?= json_encode($month_labels) ?>, datasets: [{ data:<?= json_encode($month_data) ?>, backgroundColor:greenShades, borderWidth:2, borderColor:'#fff' }] },
    options: compactChartOpts
});

new Chart(document.getElementById('yearChart'),{
    type:'pie',
    data: { labels:<?= json_encode($year_labels) ?>, datasets: [{ data:<?= json_encode($year_data) ?>, backgroundColor:purpleShades, borderWidth:2, borderColor:'#fff' }] },
    options: chartOpts
});

function downloadPDF() {
    const element = document.getElementById('report-area');

    const opt = {
        margin:       0,
        filename:     'Cab_Reports_<?= date('Y-m-d') ?>.pdf',
        image:        { type: 'jpeg', quality: 0.98 },
        html2canvas:  { 
            scale: 2, 
            useCORS: true, 
            logging: false, 
            letterRendering: true, 
            scrollX: 0, 
            scrollY: 0,
            onclone: (clonedDoc) => {
                // Apply the 'exporting' class to the element in the clone
                const clonedElement = clonedDoc.getElementById('report-area');
                if (clonedElement) {
                    clonedElement.classList.add('exporting');
                }
            }
        },
        jsPDF:        { unit: 'in', format: 'a4', orientation: 'portrait' }
    };
    
    html2pdf().set(opt).from(element).save();
}
</script>
<script src="../assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
<script src="../assets/vendor/overlay-scrollbar/js/overlayscrollbars.min.js"></script>
<script src="../assets/js/functions.js"></script>
</body>
</html>
