<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include "../db.php";

// Ensure driver_booking_id is set for the queries below
if (!isset($_SESSION['driver_booking_id']) && isset($_SESSION['agent_id'])) {
    $_SESSION['driver_booking_id'] = $_SESSION['agent_id'];
}

// Handle AJAX actions before ANY output
if (isset($_SESSION['driver_booking_id']) && isset($_GET['action'])) {
    if ($_GET['action'] == 'mark_seen' && isset($_GET['id'])) {
        $id = intval($_GET['id']);
        $sql = "UPDATE agentnotification SET seen = TRUE WHERE id = $id";
        if ($conn->query($sql) === TRUE) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'error' => $conn->error]);
        }
        exit;
    } elseif ($_GET['action'] == 'clear_all') {
        $userId = $_SESSION['driver_booking_id'];
        $sql = "UPDATE agentnotification SET Status = 'Inactive' WHERE Status IN ('Start', 'Booked', 'Completed', 'Cancel', 'Reject', 'Started') AND driver_booking_id='$userId'";
        if ($conn->query($sql) === TRUE) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'error' => $conn->error]);
        }
        exit;
    }
}
?>
<style>
    .noti {
        max-height: 300px;
        overflow-y: scroll;
    }
</style>
<?php

// Initialize the notifications array
$notifications = [];
$unseenCount = 0;

// Define an array for valid statuses
$validStatuses = ['Start', 'Completed',  'Cancel', 'Reject', 'Started', 'Booked'];

if (isset($_SESSION['driver_booking_id'])) {

    $sql = "SELECT an.*, d.FirstName, d.LastName, bd.pickupdate
            FROM agentnotification an
            JOIN driver d ON an.driver_booking_id = d.id
            JOIN billing_details bd ON bd.id = an.billingid
            WHERE an.Status IN ('" . implode("','", $validStatuses) . "') 
            AND an.driver_booking_id='{$_SESSION['driver_booking_id']}'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            if (!$row['seen']) {
                $unseenCount++;
            }
            $from = $row['FromLocation'];
            $fromParts = explode(',', $from);
            $fromCity = trim($fromParts[0]);

            $to = $row['ToLocation'];
            $toParts = explode(',', $to);
            $toCity = trim($toParts[0]);

            $pickupDate = $row['pickupdate'];  // Assuming there's a PickupDate column
            $bname = $row['billing_name'];
            $verification = $row['VerificationCode'];
            $id = $row['id'];
            $seen = $row['seen'];
            $status = $row['Status'];
            $driverName = $row['FirstName'] . ' ' . $row['LastName'];
            //            $refundLink = "refund-detail.php?id=$id";  // Update with the actual refund page link

            // Construct the message based on status
            $message = "Hi, $driverName.\n";
            $message .= "Ride from $fromCity to $toCity on $pickupDate ";
            switch ($status) {
                case 'Completed':
                    $message .= "was completed.";
                    break;
                    // case 'Inactive':
                    //     $message .= "is inactive.";
                    //     break;
                case 'Cancel':
                    $message .= "was canceled.";
                    //                    if ($row['refundtype'] == 'refundable') {
                    //                        $message .= " You can request a refund <a href='$refundLink'>here</a>.";
                    //                    }
                    break;
                case 'Reject':
                    $message .= "was rejected.";
                    break;
                case 'Started':
                    $message .= "has started.";
                    break;
                case 'Booked':
                    $message .= "has been booked.";
                    break;
                default:
                    $message .= "was confirmed. Verification Code: $verification";
            }

            // Splitting the message into visible part and full message
            $visibleMessage = substr($message, 0, 36) . '...';
            $fullMessage = $message;

            $notifications[] = [
                'id' => $id,
                'visible_message' => $visibleMessage,
                'full_message' => $fullMessage,
                'seen' => $seen,
                'date' => date('d M', strtotime($row['created_at']))
            ];
        }
    }

    // Output notifications as JSON (optional)
    // echo json_encode([
    //     'notifications' => $notifications,
    //     'unseenCount' => $unseenCount
    // ]);
}
?>






<!-- Profile and Notification START -->
<ul class="nav flex-row align-items-center list-unstyled ms-xl-auto">
    <!-- Notification dropdown START -->
    <li class="nav-item ms-0 ms-md-3 dropdown">
        <!-- Notification button -->
        <?php if (isset($_SESSION['driver_booking_id'])) : ?>
            <a class="nav-link p-0" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false" data-bs-auto-close="outside">
                <i class="bi bi-bell fa-fw fs-5"></i>
            </a>
            <!-- Notification dot -->
            <?php if ($unseenCount > 0) : ?>
                <span class="notif-badge animation-blink "></span>
            <?php endif; ?>

            <!-- Notification dropdown menu START -->
            <div class="dropdown-menu dropdown-animation dropdown-menu-end dropdown-menu-size-md p-0 shadow-lg">
                <div class="card bg-transparent">
                    <div class="card-header bg-transparent d-flex justify-content-between align-items-center border-bottom notification">
                        <h6 class="m-0">Notifications <span class="badge bg-danger bg-opacity-10 text-danger ms-2 count"><?= $unseenCount ?></span></h6>
                        <a class="small" href="#" id="clear-all">Clear all</a>
                    </div>

                    <!-- Card body START -->
                    <div class="card-body p-0">
                        <?php if (empty($notifications)) : ?>
                            <div class="p-3 text-center">No Notifications</div>
                        <?php else : ?>
                            <ul class="list-group list-group-flush list-unstyled p-2 noti">
                                <?php foreach ($notifications as $notification) : ?>
                                    <li class="list-group-item list-group-item-action rounded mb-1 p-3 <?= $notification['seen'] ? '' : 'notif-unread' ?>" data-id="<?= $notification['id'] ?>">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <h7 class="mb-2"><?= htmlspecialchars($notification['visible_message']) ?></h7><br>

                                                <div style="display:flex;justify-content:space-between">
                                                    <p class="d-flex justify-content-between align-items-center mb-0 color-black"><?= htmlspecialchars($notification['date']) ?></p>
                                                    <p class="view-btn mb-0" style='color:blue; cursor:pointer'>View</p>
                                                </div>
                                                <!-- Hidden full message -->
                                                <p class="full-message" style="display: none;"><?= htmlspecialchars($notification['full_message']) ?></p>
                                            </div>
                                        </div>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                    </div>
                    <!-- Card body END -->

                    <!-- Card footer -->
                    <!-- <div class="card-footer bg-transparent text-center border-top">
                        <a href="#" class="btn btn-sm btn-link mb-0 p-0">See all incoming activity</a>
                    </div> -->
                </div>
            </div>
            <!-- Notification dropdown menu END -->
        <?php else : ?>
            <a class="nav-link p-0" href="sign-in.php" role="button">
                <i class="bi bi-bell fa-fw fs-5"></i>
            </a>
        <?php endif; ?>
    </li>
    <!-- Notification dropdown END -->
</ul>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const countElement = document.querySelector('.notification .count');
        
        // Handle Individual Notification View
        document.querySelectorAll('.view-btn').forEach(button => {
            button.addEventListener('click', function(event) {
                event.preventDefault();
                const listItem = this.closest('.list-group-item');
                const visibleMessage = listItem.querySelector('h7');
                const fullMessage = listItem.querySelector('.full-message');
                const notificationId = listItem.dataset.id;

                if (listItem.classList.contains('notif-unread')) {
                    fetch(`agent_notification_incd.php?action=mark_seen&id=${notificationId}`)
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                listItem.classList.remove('notif-unread');
                                let currentCount = parseInt(countElement.innerText);
                                if (currentCount > 0) {
                                    const newCount = currentCount - 1;
                                    countElement.innerText = newCount;
                                    if (newCount === 0) {
                                        const badge = document.querySelector('.notif-badge');
                                        if (badge) badge.style.display = 'none';
                                    }
                                }
                            }
                        });
                }
                
                // Show full message
                visibleMessage.innerText = fullMessage.innerText;
            });
        });

        // Handle Clear All
        const clearAllBtn = document.getElementById('clear-all');
        if (clearAllBtn) {
            clearAllBtn.addEventListener('click', function(event) {
                event.preventDefault();
                fetch(`agent_notification_incd.php?action=clear_all`)
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            window.location.reload();
                        } else {
                            console.error('Error:', data.error);
                        }
                    })
                    .catch(error => console.error('Error:', error));
            });
        }
    });
</script>
