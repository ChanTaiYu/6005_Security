<?php
// payment-callback.php
// This file receives payment notifications from ToyyibPay

include 'dbcon.php';
require_once 'toyyibpay-config.php';

// Log everything for debugging
$log_data = "=== CALLBACK RECEIVED ===" . "\n";
$log_data .= "Time: " . date('Y-m-d H:i:s') . "\n";
$log_data .= "POST Data: " . json_encode($_POST, JSON_PRETTY_PRINT) . "\n";
$log_data .= "GET Data: " . json_encode($_GET, JSON_PRETTY_PRINT) . "\n";
$log_data .= "========================" . "\n\n";
file_put_contents('payment_log.txt', $log_data, FILE_APPEND);

// Get callback parameters
$refno = isset($_POST['refno']) ? mysqli_real_escape_string($conn, $_POST['refno']) : '';
$status = isset($_POST['status']) ? mysqli_real_escape_string($conn, $_POST['status']) : '';
$reason = isset($_POST['reason']) ? mysqli_real_escape_string($conn, $_POST['reason']) : '';
$billcode = isset($_POST['billcode']) ? mysqli_real_escape_string($conn, $_POST['billcode']) : '';
$order_id = isset($_POST['order_id']) ? mysqli_real_escape_string($conn, $_POST['order_id']) : '';
$amount = isset($_POST['amount']) ? mysqli_real_escape_string($conn, $_POST['amount']) : '';
$transaction_time = isset($_POST['transaction_time']) ? mysqli_real_escape_string($conn, $_POST['transaction_time']) : '';

if (empty($billcode)) {
    file_put_contents('payment_log.txt', "ERROR: No billcode received\n\n", FILE_APPEND);
    echo "ERROR: No billcode";
    exit;
}

if ($status == '1') { // Payment successful
    // Get booking by bill code
    $query = "SELECT * FROM booking WHERE payment_billcode = '$billcode'";
    $result = mysqli_query($conn, $query);
    
    if (mysqli_num_rows($result) > 0) {
        $booking = mysqli_fetch_assoc($result);
        $booking_id = $booking['booking_id'];
        
        // Format payment date
        $payment_date = date('Y-m-d H:i:s');
        if (!empty($transaction_time)) {
            $payment_date = date('Y-m-d H:i:s', strtotime($transaction_time));
        }
        
        $payment_channel = isset($_POST['channel']) ? mysqli_real_escape_string($conn, $_POST['channel']) : 'Unknown';
        
        // Update payment status (keep booking status as 'pending' for admin approval)
        $update_query = "UPDATE booking SET 
                         payment_status = 'paid',
                         payment_invoice_no = '$refno',
                         payment_date = '$payment_date',
                         payment_channel = '$payment_channel'
                         WHERE booking_id = '$booking_id'";
        
        if (mysqli_query($conn, $update_query)) {
            file_put_contents('payment_log.txt', "SUCCESS: Payment updated for Booking $booking_id (awaiting admin approval)\n\n", FILE_APPEND);
            echo "OK";
        } else {
            file_put_contents('payment_log.txt', "ERROR: " . mysqli_error($conn) . "\n\n", FILE_APPEND);
            echo "ERROR: Database update failed";
        }
    } else {
        file_put_contents('payment_log.txt', "ERROR: Booking not found for billcode $billcode\n\n", FILE_APPEND);
        echo "ERROR: Booking not found";
    }
} elseif ($status == '3' || $status == '0') { // Payment failed or cancelled
    // ✅ DELETE the booking - no data should remain
    $delete_query = "DELETE FROM booking WHERE payment_billcode = '$billcode' AND payment_status = 'pending'";
    
    if (mysqli_query($conn, $delete_query)) {
        file_put_contents('payment_log.txt', "Payment failed/cancelled: Booking deleted for billcode $billcode\n\n", FILE_APPEND);
    } else {
        file_put_contents('payment_log.txt', "ERROR deleting booking: " . mysqli_error($conn) . "\n\n", FILE_APPEND);
    }
    
    echo "OK";
} else { // Payment pending (status == '2')
    // Update payment status to pending, keep booking
    $update_query = "UPDATE booking SET 
                     payment_status = 'pending'
                     WHERE payment_billcode = '$billcode'";
    
    mysqli_query($conn, $update_query);
    file_put_contents('payment_log.txt', "Payment status: pending\n\n", FILE_APPEND);
    echo "OK";
}
?>