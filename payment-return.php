<?php
session_start();
include 'dbcon.php';
require_once 'toyyibpay-config.php';

// Get parameters from ToyyibPay
$status_id = isset($_GET['status_id']) ? $_GET['status_id'] : '';
$billcode = isset($_GET['billcode']) ? $_GET['billcode'] : '';
$order_id = isset($_GET['order_id']) ? $_GET['order_id'] : '';

// If payment failed or cancelled, delete the booking
if ($status_id == '3' || $status_id == '0') {
    if (!empty($billcode)) {
        // Delete booking with this billcode
        $delete_query = "DELETE FROM booking WHERE payment_billcode = '$billcode' AND payment_status = 'pending'";
        mysqli_query($conn, $delete_query);
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Payment Status</title>
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>
<body class="bg-gradient-primary">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-6 col-lg-8 col-md-9">
                <div class="card o-hidden border-0 shadow-lg my-5">
                    <div class="card-body p-5 text-center">
                        <?php if ($status_id == '1'): ?>
                            <i class="fas fa-check-circle text-success" style="font-size: 4rem;"></i>
                            <h3 class="mt-3">Payment Successful!</h3>
                            <p class="text-muted">Your booking has been created and is awaiting admin approval.</p>
                            <p><strong>Bill Code:</strong> <?php echo htmlspecialchars($billcode); ?></p>
                        <?php elseif ($status_id == '2'): ?>
                            <i class="fas fa-clock text-warning" style="font-size: 4rem;"></i>
                            <h3 class="mt-3">Payment Pending</h3>
                            <p class="text-muted">Your payment is being processed.</p>
                        <?php elseif ($status_id == '3'): ?>
                            <i class="fas fa-times-circle text-danger" style="font-size: 4rem;"></i>
                            <h3 class="mt-3">Payment Failed</h3>
                            <p class="text-muted">Your payment was unsuccessful. The booking has been cancelled.</p>
                            <p class="text-muted">Please try again.</p>
                        <?php elseif ($status_id == '0'): ?>
                            <i class="fas fa-ban text-secondary" style="font-size: 4rem;"></i>
                            <h3 class="mt-3">Payment Cancelled</h3>
                            <p class="text-muted">You cancelled the payment. The booking has been removed.</p>
                        <?php else: ?>
                            <i class="fas fa-question-circle text-secondary" style="font-size: 4rem;"></i>
                            <h3 class="mt-3">Unknown Status</h3>
                            <p class="text-muted">Please contact support.</p>
                        <?php endif; ?>
                        
                        <div class="mt-4">
                            <?php if ($status_id == '1'): ?>
                                <a href="my-booking.php" class="btn btn-primary">View My Bookings</a>
                            <?php else: ?>
                                <a href="facility-list.php" class="btn btn-primary">Try Again</a>
                            <?php endif; ?>
                            <a href="facility-list.php" class="btn btn-secondary">Browse Facilities</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>