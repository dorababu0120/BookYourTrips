<style>
    .noti {
        max-height: 300px;
        overflow-y: scroll;
    }
    .notif-unread {
        background-color: #e7f3ff !important;
    }
    .noti .list-group-item {
        transition: background-color 0.3s ease;
    }
</style>
<?php
include 'db.php';
$user_id = $_SESSION['user_id'];
$sql = "SELECT * FROM billing_details";

$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $boId = $row['id'];
    $from = $row['FromLocation'];
    $to = $row['ToLocation'];
    $totalprice = $row['TotalPrice'];
    $bookeddate = $row['created_at'];
    $date = new DateTime($bookeddate);
    $formattedDate = $date->format('d F Y');
    $totalPrice = $row['TotalPrice'];
    $paidPrice = $row['HalforFullPayment'];
    $Price = $row['CouponTotalPrice'];
    $cPrice = $row['CouponPrice'];
}


?>
<!-- ========================================================= -->
<?php

include "db.php";

if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $user_id = mysqli_real_escape_string($conn, $user_id);

    $sql = "SELECT bd.*,bd.id AS bil_id, n.* FROM notification AS n 
            JOIN billing_details AS bd ON n.billingid = bd.id 
            WHERE n.billingid = bd.id";
    $result = $conn->query($sql);

    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $fromlocation = $row['FromLocation'];
            $tolocation = $row['ToLocation'];
            $bname = $row['billing_name'];
            $billingid = $row['bil_id'];
            $status = $row['Status'];
        }
    } else {
        echo "Error: " . $conn->error;
    }
}
$conn->close();
?>
<!-- <php
include "db.php";

if (isset($_POST['billingid']) && isset($_POST['fromlocation']) && isset($_POST['tolocation'])) {
    $billingid = intval($_POST['billingid']);
    $fromlocation = htmlspecialchars($_POST['fromlocation']);
    $tolocation = htmlspecialchars($_POST['tolocation']);

    
    echo "Billing ID: $billingid<br>";
    echo "From Location: $fromlocation<br>";
    echo "To Location: $tolocation<br>";

    
    
    exit();
}
?> -->

<!-- ========================================================= -->
<?php

$imageUpdated = true;
include "db.php";

if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];

    // Fetch user details
    $sql = "SELECT * FROM register WHERE userid = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $image = $row['image'];
        $fname = $row['firstname'];
        $lname = $row['lastname'];
        $mobile = $row['mobile'];
        $gend = $row['gender'];
        $email = $row['email'];
        $displayName = $fname ? $fname : substr($email, 0, 4);
        $file_path = "assets/user/" . $image;
    }
    $stmt->close();
}
$conn->close();
?>
<?php
include "db.php";

// Initialize notifications array and unseen count
$notifications = [];
$unseenCount = 0;

if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $validStatuses = ['Start', 'Completed', 'Cancel', 'Reject', 'Started'];
    $dateLimit = date('Y-m-d H:i:s', strtotime('-7 days'));

    // Update old notifications to 'Inactive'
    $updateSql = "UPDATE notification SET Status = 'Inactive' WHERE userid=? AND created_at < ?";
    $stmt = $conn->prepare($updateSql);
    $stmt->bind_param("is", $user_id, $dateLimit);
    $stmt->execute();

    if (isset($_POST['action'])) {
        if ($_POST['action'] == 'mark_seen' && isset($_POST['id'])) {
            $id = intval($_POST['id']);
            $sql = "UPDATE notification SET seen = TRUE WHERE id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $id);
            $response = $stmt->execute() ? ['success' => true] : ['success' => false, 'error' => $conn->error];
            echo json_encode($response);
            exit;
        } elseif ($_POST['action'] == 'clear_all') {
            $sql = "UPDATE notification SET Status = 'Inactive' WHERE Status IN ('" . implode("','", $validStatuses) . "') AND userid=?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $user_id);
            $response = $stmt->execute() ? ['success' => true] : ['success' => false, 'error' => $conn->error];
            echo json_encode($response);
            exit;
        }
    }

    $sql = "SELECT * FROM notification WHERE Status IN ('" . implode("','", $validStatuses) . "') AND userid=? AND created_at >= ? ORDER BY created_at DESC";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("is", $user_id, $dateLimit);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        if (!$row['seen']) $unseenCount++;

        $fromParts = explode(',', $row['FromLocation']);
        $fromCity = trim($fromParts[0]);
        $toParts = explode(',', $row['ToLocation']);
        $toCity = trim($toParts[0]);

        $bname = $row['billing_name'];
        $verification = $row['VerificationCode'];
        $id = $row['id'];
        $seen = $row['seen'];
        $status = $row['Status'];

        $message = "Hi, $bname. Your ride from $fromCity to $toCity ";
        switch ($status) {
            case 'Completed':
                $message .= "was completed.";
                break;
            case 'Cancel':
                $message .= "was canceled.";
                break;
            case 'Reject':
                $message .= "was rejected.";
                break;
            case 'Started':
                $message .= "has started.";
                break;
            default:
                $message .= "was confirmed. Verification Code: $verification";
        }
        $visibleMessage = strlen($message) > 25 ? substr($message, 0, 25) . "......" : $message;
        $notifications[] = [
            'id' => $id,
            'visible_message' => $visibleMessage,
            'full_message' => $message,
            'seen' => $seen,
            'date' => date('d M', strtotime($row['created_at'])),
            'fromlocation' => $row['FromLocation'],
            'tolocation' => $row['ToLocation'],
            'status' => $status
        ];
    }
    $stmt->close();
}
$conn->close();
?>



<!-- ---------------------------------------------------- -->
<!-- <php
include "db.php";

if (isset($_SESSION['user_id'])) {
    $user_id = (int)$_SESSION['user_id'];

    $sql = "SELECT pickupdate, pickuptime FROM billing_details WHERE user_register_id = $user_id";
    $result = $conn->query($sql);

    $pickup_times = [];

    while ($row = $result->fetch_assoc()) {

        $current_year = date('Y');
        $pickupdate = DateTime::createFromFormat('j F Y', $row['pickupdate'] . ' ' . $current_year)->format('Y-m-d');
        $pickuptime = DateTime::createFromFormat('h:i A', $row['pickuptime'])->format('H:i:s');
        $pickup_datetime = $pickupdate . 'T' . $pickuptime;
        $pickup_times[] = $pickup_datetime;
    }

    $result->free();
}
$conn->close();
?>


<button onclick="triggerAlert(10)" style="display:none;">10 Min</button>
<button onclick="triggerAlert(5)" style="display:none;">5 Min</button>
<button onclick="triggerAlert(3)" style="display:none;">3 Min</button>

<script>
    const pickupTimes = <php echo json_encode($pickup_times); ?>;
    const now = new Date();

    pickupTimes.forEach(alertMultipleTimesBefore);

    function alertMultipleTimesBefore(targetTime) {
        const targetDate = new Date(targetTime);


        const intervals = [10, 5, 3];
        intervals.forEach((minutes) => {
            const alertTime = new Date(targetDate.getTime() - minutes * 60000);
            const timeUntilAlert = alertTime.getTime() - now.getTime();

            if (timeUntilAlert > 0) {
                setTimeout(() => {
                    const alertMessage = `${minutes} minute(s) before the specified time (${alertTime.toLocaleTimeString()}): Alert!`;
                    alert(alertMessage);
                }, timeUntilAlert);
                console.log(`Alert ${minutes} minute(s) before the specified time will trigger at ${alertTime.toLocaleTimeString()}.`);
            } else {
                console.log(`Alert ${minutes} minute(s) before the specified time has already passed.`);
            }
        });
    }



    function triggerAlert(minutes) {
        const targetDate = new Date(now.getTime() + minutes * 60000);
        const formattedTargetTime = targetDate.toLocaleTimeString();

        console.log(`Setting alert for ${formattedTargetTime}`);
        setTimeout(() => {
            alert(`It's almost time The next pickup is scheduled for ${formattedTargetTime}.`);
        }, minutes * 60000);
    }
</script> -->
<?php
include "db.php";

if (isset($_SESSION['user_id'])) {
    $user_id = (int)$_SESSION['user_id'];

    $sql = "SELECT pickupdate, pickuptime, FromLocation, ToLocation FROM billing_details WHERE user_register_id = $user_id";
    $result = $conn->query($sql);

    $pickup_data = [];

    while ($row = $result->fetch_assoc()) {
        $current_year = date('Y');
        $pickupdate = DateTime::createFromFormat('j F Y', $row['pickupdate'] . ' ' . $current_year)->format('Y-m-d');
        $pickuptime = DateTime::createFromFormat('h:i A', $row['pickuptime'])->format('H:i:s');
        $pickup_datetime = $pickupdate . 'T' . $pickuptime;
        $pickup_data[] = [
            'datetime' => $pickup_datetime,
            'from' => $row['FromLocation'],
            'to' => $row['ToLocation']
        ];
    }

    $result->free();
}
$conn->close();
?>

<button onclick="triggerAlert(1440)" style="display:none;">24 Hours</button>
<button onclick="triggerAlert(720)" style="display:none;">12 Hours</button>
<button onclick="triggerAlert(180)" style="display:none;">3 Hours</button>
<script>
    const pickupData = <?php echo json_encode($pickup_data); ?>;
    const now = new Date();

    pickupData.forEach(data => alertMultipleTimesBefore(data));

    function alertMultipleTimesBefore(data) {
        const targetDate = new Date(data.datetime);
        const from = data.from;
        const to = data.to;

        const intervals = [1440, 720, 180]; // in minutes
        intervals.forEach((minutes) => {
            const alertTime = new Date(targetDate.getTime() - minutes * 60000);
            const timeUntilAlert = alertTime.getTime() - now.getTime();

            if (timeUntilAlert > 0) {
                setTimeout(() => {
                    const alertMessage = `Your Ride From ${from} - ${to} starts in ${minutes / 60} hours: Alert!`;
                    alert(alertMessage);
                }, timeUntilAlert);
                console.log(`Alert ${minutes} minute(s) before the specified time will trigger at ${alertTime.toLocaleTimeString()}.`);
            } else {
                console.log(`Alert ${minutes} minute(s) before the specified time has already passed.`);
            }
        });
    }

    function triggerAlert(minutes) {
        const targetDate = new Date(now.getTime() + minutes * 60000);
        const formattedTargetTime = targetDate.toLocaleTimeString();

        console.log(`Setting alert for ${formattedTargetTime}`);
        setTimeout(() => {
            alert(`It's almost time. The next pickup is scheduled for ${formattedTargetTime}.`);
        }, minutes * 60000);
    }
</script>

<!-- ---------------------------------------------------- -->
<?php

$imageUpdated = true;
include "db.php";

if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];

    // Fetch user details
    $sql = "SELECT * FROM register WHERE userid = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $image = $row['image'];
        $fname = $row['firstname'];
        $lname = $row['lastname'];
        $mobile = $row['mobile'];
        $gend = $row['gender'];
        $email = $row['email'];
        $displayName = $fname ? $fname : substr($email, 0, 4);
        $file_path = "assets/user/" . $image;
    }
    $stmt->close();
}
$conn->close();
?>



<!-- Profile and Notification START -->
<ul class="nav flex-row align-items-center list-unstyled ms-xl-auto">
    <!-- Notification dropdown START -->
    <li class="nav-item ms-0 ms-md-3 dropdown">
        <!-- Notification button -->
        <?php if (isset($_SESSION['user_id'])) : ?>
            <a class="nav-link p-0" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false" data-bs-auto-close="outside">
                <i class="bi bi-bell fa-fw fs-5"></i>
            </a>
            <!-- Notification dot -->
            <?php if ($unseenCount > 0) : ?>
                <span class="notif-badge animation-blink"></span>
            <?php endif; ?>

            <!-- Notification dropdown menu START -->
            <div class="dropdown-menu dropdown-animation dropdown-menu-end dropdown-menu-size-md p-0 shadow-lg">
                <div class="card bg-transparent">
                    <!-- Card header -->
                    <div class="card-header bg-transparent d-flex justify-content-between align-items-center border-bottom notification">
                        <h6 class="m-0">Notifications <span class="badge bg-danger bg-opacity-10 text-danger ms-2 count"><?= $unseenCount ?></span></h6>
                        <a class="small" href="#" id="clear-all">Clear all</a>
                    </div>
                    <script>
                        document.getElementById('clear-all').addEventListener('click', function(event) {
                            event.preventDefault();
                            document.getElementById('clear-all-form').submit();
                        });
                    </script>
                    <!-- Card body START -->
                    <div class="card-body p-0">
                        <?php if (empty($notifications)) : ?>
                            <div class="p-3 text-center">No Notifications</div>
                        <?php else : ?>
                            <ul class="list-group list-group-flush list-unstyled p-2 noti">
                                <?php foreach ($notifications as $notification) : ?>
                                    <li class="list-group-item list-group-item-action rounded mb-1 p-3 <?= $notification['seen'] ? '' : 'notif-unread' ?>" data-id="<?= $notification['id'] ?>">
                                        <div class="">
                                            <div>
                                                <h7 class="mb-2"><?= htmlspecialchars($notification['visible_message']) ?></h7><br>
                                                <div style="display:flex;justify-content:space-between">
                                                    <p class="d-flex justify-content-between align-items-center mb-0 color-black"><?= htmlspecialchars($notification['date']) ?></p>
                                                    <p class="view-btn mb-0" style='color:blue; cursor:pointer'>View</p>
                                                </div>
                                                <p class="full-message" style="display: none;"><?= htmlspecialchars($notification['full_message']) ?></p>

                                               
                                            </div>
                                        </div>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                    </div>
                    <!-- Card body END -->
                </div>
            </div>
            <!-- Notification dropdown menu END -->
        <?php else : ?>
            <a class="nav-link p-0" href="sign-in" role="button">
                <i class="bi bi-bell fa-fw fs-5"></i>
            </a>
        <?php endif; ?>
    </li>
    <!-- Notification dropdown END -->
</ul>

<style>
    .bookdiv {

        place-items: center;
        margin-left: 80px;
        margin-bottom: 9px;
    }

    .book-btn {
        background-color: transparent;
        width: 130px;
        font-size: 15px;
        margin: -18px 0 -5px 0;
    }
</style>
<script>
    document.addEventListener('DOMContentLoaded', function () {

    // VIEW BUTTON
    document.querySelectorAll('.view-btn').forEach(button => {

        button.addEventListener('click', function () {

            const listItem = this.closest('.list-group-item');
            const visibleMessage = listItem.querySelector('.mb-2');
            const fullMessage = listItem.querySelector('.full-message');
            const notificationId = listItem.dataset.id;

            visibleMessage.innerText = fullMessage.innerText;

            fetch('', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded'
                },
                body: 'action=mark_seen&id=' + notificationId
            })
            .then(res => res.text())
            .then(() => {
                
                const countElement = document.querySelector('.notification .count');

                if (listItem.classList.contains('notif-unread')) {
                    listItem.classList.remove('notif-unread');
                    if (countElement) {
                        let count = parseInt(countElement.innerText);
                        if (count > 0) {
                            countElement.innerText = count - 1;
                        }
                    }
                }

            });

        });

    });


    // CLEAR ALL BUTTON
    document.getElementById('clear-all').addEventListener('click', function (e) {

        e.preventDefault();

        fetch('', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            body: 'action=clear_all'
        })
        .then(res => res.text())
        .then(() => {

            location.reload();

        });

    });

});
    </script>