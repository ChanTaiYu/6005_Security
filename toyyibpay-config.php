<?php
// toyyibpay-config.php
// ToyyibPay API Configuration

// Development Mode (set to false for production)
define('TOYYIBPAY_DEV_MODE', false);

// Your ToyyibPay Credentials (PRODUCTION)
define('TOYYIBPAY_SECRET_KEY', '517utumq-8roy-sj67-edyz-gaqle3iyu1yd');
define('TOYYIBPAY_CATEGORY_CODE', 'driwlngz');

// API Base URL
if (TOYYIBPAY_DEV_MODE) {
    define('TOYYIBPAY_API_URL', 'https://dev.toyyibpay.com/index.php/api/');
    define('TOYYIBPAY_PAYMENT_URL', 'https://dev.toyyibpay.com/');
} else {
    define('TOYYIBPAY_API_URL', 'https://toyyibpay.com/index.php/api/');
    define('TOYYIBPAY_PAYMENT_URL', 'https://toyyibpay.com/');
}

// Return & Callback URLs
// Local development (inactive in production)
define('PAYMENT_RETURN_URL', 'http://localhost/facility_booking-main/payment-return.php');
define('PAYMENT_CALLBACK_URL', 'http://localhost/facility_booking-main/payment-callback.php');

// Production URLs (update with your actual domain or ngrok tunnel)
// define('PAYMENT_RETURN_URL', 'https://treefrog-moving-uniformly.ngrok-free.app/facility_booking-main/payment-return.php');
// define('PAYMENT_CALLBACK_URL', 'https://treefrog-moving-uniformly.ngrok-free.app/facility_booking-main/payment-callback.php');

// Payment Settings
define('PAYMENT_CHANNEL', '2'); // 0=FPX only, 1=Credit Card only, 2=Both
define('CHARGE_TO_CUSTOMER', '1'); // 1=Customer pays fee, 0=Owner pays fee

/**
 * Create ToyyibPay Bill
 */
function createToyyibPayBill($billData) {
    $curl = curl_init();
    curl_setopt($curl, CURLOPT_POST, 1);
    curl_setopt($curl, CURLOPT_URL, TOYYIBPAY_API_URL . 'createBill');
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($curl, CURLOPT_POSTFIELDS, $billData);
    
    $result = curl_exec($curl);
    $info = curl_getinfo($curl);
    curl_close($curl);
    
    return json_decode($result, true);
}

/**
 * Get Bill Transactions
 */
function getBillTransactions($billCode) {
    $data = array(
        'billCode' => $billCode,
        'billpaymentStatus' => '1' // 1=successful payment
    );
    
    $curl = curl_init();
    curl_setopt($curl, CURLOPT_POST, 1);
    curl_setopt($curl, CURLOPT_URL, TOYYIBPAY_API_URL . 'getBillTransactions');
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($curl, CURLOPT_POSTFIELDS, $data);
    
    $result = curl_exec($curl);
    curl_close($curl);
    
    return json_decode($result, true);
}
?>