<?php
date_default_timezone_set("Asia/Kuala_Lumpur");
include 'dbcon.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

include 'user-session.php';

switch ($_POST['action']) {
	case 'fetch-my-booking':
		fetchMyBooking();
		break;
	case 'cancel-booking':
		cancelBooking();
		break;
	case 'approve-booking':
		approveBooking();
		break;
	case 'view-all-booking':
		allBooking();
		break;
	case 'book-slot':
		bookSlot();
		break;
	case "get-time-slot":
		getTimeSlot();
		break;
	case "fetch-admins":
		fetchAdmins();
		break;
	case "delete-admin":
		deleteAdmin();
		break;
	case "create-admin":
		createAdmin();
		break;
	case "update-admin":
		updateAdmin();
		break;
	case "fetch-facility":
		fetchFacility();
		break;
	case "delete-facility":
		deleteFacility();
		break;
	case "create-facility":
		createFacility();
		break;
	case "update-facility":
		updateFacility();
		break;
	case "update-student-profile":
		updateStudentProfile();
		break;
	case "update-admin-profile":
		updateAdminProfile();
		break;
	default:
		echo "<script>alert('No function found!'); window.location.href='dashboard.php';</script>";
}

function fetchMyBooking()
{
	global $conn;
	$student_id = $_POST['student_id'];
	$limit = isset($_POST['limit']) ? $_POST['limit'] : 10; // Records per page
	$page = isset($_POST['page']) ? $_POST['page'] : 1;
	$offset = ($page - 1) * $limit;

	// Query to fetch booking and facility details
	$sql = "SELECT * FROM booking 
	            INNER JOIN facility ON booking.facility_id = facility.facility_id 
	            WHERE booking.student_id = '$student_id' 
	            LIMIT $offset, $limit";
	$result = mysqli_query($conn, $sql);
	$data = [];

	if ($result && mysqli_num_rows($result) > 0) {
		while ($row = mysqli_fetch_assoc($result)) {
			$data[] = $row;
		}
	}

	// Query to get the total number of records
	$count_sql = "SELECT COUNT(*) AS total FROM booking WHERE student_id = '$student_id'";
	$count_result = mysqli_query($conn, $count_sql);
	$total_records = mysqli_fetch_assoc($count_result)['total'];

	$response = [
		'status' => 'success',
		'data' => $data,
		'total_records' => $total_records,
		'limit' => $limit,
	];

	echo json_encode($response);
}


function approveBooking()
{
	global $conn;
	$booking_id = $_POST['id'];

	// Get booking details with student and facility info
	$query = "SELECT b.*, s.name, s.email, s.student_id, f.facility_name, f.facility_location 
              FROM booking b 
              JOIN student s ON b.student_id = s.student_id 
              JOIN facility f ON b.facility_id = f.facility_id 
              WHERE b.booking_id = '$booking_id'";
	$result = mysqli_query($conn, $query);
	$booking = mysqli_fetch_assoc($result);

	$sql = "UPDATE booking SET status='confirmed' ";
	$sql .= "WHERE booking_id = '$booking_id'";

	if (mysqli_query($conn, $sql)) {

		// Format time for display
		$startTime = date('h:i A', strtotime($booking['start_time']));
		$endTime = date('h:i A', strtotime($booking['end_time']));
		$bookingDate = date('F d, Y', strtotime($booking['booking_date']));

		// Send confirmation email using PHPMailer
		$mail = new PHPMailer(true);

		try {
			// Server settings
			$mail->isSMTP();
			$mail->Host = 'smtp.gmail.com';
			$mail->SMTPAuth = true;
			$mail->Username = 'cty7388@gmail.com';
			$mail->Password = 'yvox nseb fkmx artr';
			$mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
			$mail->Port = 587;

			// Recipients
			$mail->setFrom('cty7388@gmail.com', 'Facility Booking System');
			$mail->addAddress($booking['email'], $booking['name']);

			// Content
			$mail->isHTML(true);
			$mail->Subject = 'Booking Confirmed - ' . $booking['facility_name'];
			$mail->Body = '
                <html>
                <body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">
                    <div style="max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #ddd; border-radius: 5px;">
                        <h2 style="color: #28a745; text-align: center;">Booking Confirmed!</h2>
                        
                        <p>Dear ' . $booking['name'] . ',</p>
                        
                        <p>Great news! Your booking request has been <strong style="color: #28a745;">CONFIRMED</strong> by the admin.</p>
                        
                        <div style="background-color: #f8f9fa; padding: 20px; border-radius: 5px; margin: 20px 0;">
                            <h3 style="margin-top: 0; color: #333;">Booking Details:</h3>
                            <table style="width: 100%; border-collapse: collapse;">
                                <tr>
                                    <td style="padding: 8px 0;"><strong>Booking ID:</strong></td>
                                    <td style="padding: 8px 0;">' . $booking['booking_id'] . '</td>
                                </tr>
                                <tr>
                                    <td style="padding: 8px 0;"><strong>Student ID:</strong></td>
                                    <td style="padding: 8px 0;">' . $booking['student_id'] . '</td>
                                </tr>
                                <tr>
                                    <td style="padding: 8px 0;"><strong>Facility:</strong></td>
                                    <td style="padding: 8px 0;">' . $booking['facility_name'] . '</td>
                                </tr>
                                <tr>
                                    <td style="padding: 8px 0;"><strong>Location:</strong></td>
                                    <td style="padding: 8px 0;">' . $booking['facility_location'] . '</td>
                                </tr>
                                <tr>
                                    <td style="padding: 8px 0;"><strong>Date:</strong></td>
                                    <td style="padding: 8px 0;">' . $bookingDate . '</td>
                                </tr>
                                <tr>
                                    <td style="padding: 8px 0;"><strong>Time:</strong></td>
                                    <td style="padding: 8px 0;">' . $startTime . ' - ' . $endTime . '</td>
                                </tr>
                                <tr>
                                    <td style="padding: 8px 0;"><strong>Status:</strong></td>
                                    <td style="padding: 8px 0; color: #28a745; font-weight: bold;">CONFIRMED</td>
                                </tr>
                            </table>
                        </div>
                        
                        <p><strong>Important:</strong> Please arrive at the facility on time. If you need to make any changes, please contact us as soon as possible.</p>
                        
                        <p>If you have any questions, feel free to reach out to us.</p>
                        
                        <hr style="border: none; border-top: 1px solid #ddd; margin: 30px 0;">
                        
                        <p style="margin-bottom: 0;">Best regards,</p>
                        <p style="margin-top: 5px;"><strong>Facility Booking Team</strong></p>
                    </div>
                </body>
                </html>
            ';

			$mail->send();

			echo json_encode(array(
				'msg' => 'Confirmed Successfully! Email sent to student.',
				'status' => true
			));

		} catch (Exception $e) {
			echo json_encode(array(
				'msg' => 'Confirmed Successfully! But failed to send email: ' . $mail->ErrorInfo,
				'status' => true
			));
		}

	} else {
		echo json_encode(array(
			'msg' => 'Failed to confirm!',
			'status' => false
		));
	}
}

function cancelBooking()
{
	global $conn;
	$booking_id = $_POST['id'];
	$reason = isset($_POST['reason']) ? $_POST['reason'] : 'No reason provided';

	// Get booking details with student and facility info
	$query = "SELECT b.*, s.name, s.email, s.student_id, f.facility_name, f.facility_location 
              FROM booking b 
              JOIN student s ON b.student_id = s.student_id 
              JOIN facility f ON b.facility_id = f.facility_id 
              WHERE b.booking_id = '$booking_id'";
	$result = mysqli_query($conn, $query);
	$booking = mysqli_fetch_assoc($result);

	$sql = "UPDATE booking SET status='cancel' ";
	$sql .= "WHERE booking_id = '$booking_id'";

	if (mysqli_query($conn, $sql)) {

		// Format time for display
		$startTime = date('h:i A', strtotime($booking['start_time']));
		$endTime = date('h:i A', strtotime($booking['end_time']));
		$bookingDate = date('F d, Y', strtotime($booking['booking_date']));

		// Send cancellation email using PHPMailer
		$mail = new PHPMailer(true);

		try {
			// Server settings
			$mail->isSMTP();
			$mail->Host = 'smtp.gmail.com';
			$mail->SMTPAuth = true;
			$mail->Username = 'cty7388@gmail.com';
			$mail->Password = 'yvox nseb fkmx artr';
			$mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
			$mail->Port = 587;

			// Recipients
			$mail->setFrom('cty7388@gmail.com', 'Facility Booking System');
			$mail->addAddress($booking['email'], $booking['name']);

			// Content
			$mail->isHTML(true);
			$mail->Subject = 'Booking Cancelled - ' . $booking['facility_name'];
			$mail->Body = '
                <html>
                <body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">
                    <div style="max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #ddd; border-radius: 5px;">
                        <h2 style="color: #dc3545; text-align: center;">Booking Cancelled</h2>
                        
                        <p>Dear ' . $booking['name'] . ',</p>
                        
                        <p>We regret to inform you that your booking request has been <strong style="color: #dc3545;">CANCELLED</strong> by the admin.</p>
                        
                        <div style="background-color: #f8f9fa; padding: 20px; border-radius: 5px; margin: 20px 0;">
                            <h3 style="margin-top: 0; color: #333;">Booking Details:</h3>
                            <table style="width: 100%; border-collapse: collapse;">
                                <tr>
                                    <td style="padding: 8px 0;"><strong>Booking ID:</strong></td>
                                    <td style="padding: 8px 0;">' . $booking['booking_id'] . '</td>
                                </tr>
                                <tr>
                                    <td style="padding: 8px 0;"><strong>Student ID:</strong></td>
                                    <td style="padding: 8px 0;">' . $booking['student_id'] . '</td>
                                </tr>
                                <tr>
                                    <td style="padding: 8px 0;"><strong>Facility:</strong></td>
                                    <td style="padding: 8px 0;">' . $booking['facility_name'] . '</td>
                                </tr>
                                <tr>
                                    <td style="padding: 8px 0;"><strong>Location:</strong></td>
                                    <td style="padding: 8px 0;">' . $booking['facility_location'] . '</td>
                                </tr>
                                <tr>
                                    <td style="padding: 8px 0;"><strong>Date:</strong></td>
                                    <td style="padding: 8px 0;">' . $bookingDate . '</td>
                                </tr>
                                <tr>
                                    <td style="padding: 8px 0;"><strong>Time:</strong></td>
                                    <td style="padding: 8px 0;">' . $startTime . ' - ' . $endTime . '</td>
                                </tr>
                                <tr>
                                    <td style="padding: 8px 0;"><strong>Status:</strong></td>
                                    <td style="padding: 8px 0; color: #dc3545; font-weight: bold;">CANCELLED</td>
                                </tr>
                            </table>
                        </div>
                        
                        <div style="background-color: #fff3cd; padding: 15px; border-left: 4px solid #ffc107; border-radius: 3px; margin: 20px 0;">
                            <h4 style="margin-top: 0; color: #856404;">Reason for Cancellation:</h4>
                            <p style="margin-bottom: 0; color: #856404;">' . htmlspecialchars($reason) . '</p>
                        </div>
                        
                        <p>We apologize for any inconvenience this may cause. You are welcome to submit a new booking request for another time slot.</p>
                        
                        <p>If you have any questions or concerns, please feel free to contact us.</p>
                        
                        <hr style="border: none; border-top: 1px solid #ddd; margin: 30px 0;">
                        
                        <p style="margin-bottom: 0;">Best regards,</p>
                        <p style="margin-top: 5px;"><strong>Facility Booking Team</strong></p>
                    </div>
                </body>
                </html>
            ';

			$mail->send();

			echo json_encode(array(
				'msg' => 'Cancelled Successfully! Email sent to student.',
				'status' => true
			));

		} catch (Exception $e) {
			echo json_encode(array(
				'msg' => 'Cancelled Successfully! But failed to send email: ' . $mail->ErrorInfo,
				'status' => true
			));
		}

	} else {
		echo json_encode(array(
			'msg' => 'Failed to cancel!',
			'status' => false
		));
	}
}

function allBooking()
{

	global $conn;
	$limit = isset($_POST['limit']) ? $_POST['limit'] : 10; // Records per page
	$page = isset($_POST['page']) ? $_POST['page'] : 1;
	$offset = ($page - 1) * $limit;

	$sql = "SELECT * FROM booking INNER JOIN facility ON booking.facility_id = facility.facility_id INNER JOIN student ON booking.student_id = student.student_id LIMIT $offset, $limit";
	$result = mysqli_query($conn, $sql);
	$data = [];

	if ($result && mysqli_num_rows($result) > 0) {
		while ($row = mysqli_fetch_assoc($result)) {
			$data[] = $row;
		}
	}

	// Get total number of records
	$count_sql = "SELECT COUNT(*) AS total FROM booking";
	$count_result = mysqli_query($conn, $count_sql);
	$total_records = mysqli_fetch_assoc($count_result)['total'];

	$response = [
		'status' => 'success',
		'data' => $data,
		'total_records' => $total_records,
		'limit' => $limit,
	];

	echo json_encode($response);

}

function getTimeSlot()
{
	global $conn;
	$facility_id = $_POST['facility_id'];
	$date = $_POST['date'];

	// Define available slots from 9:00 to 17:00
	$slots = [];
	for ($hour = 9; $hour <= 16; $hour++) {
		$slots[] = [
			'time' => $hour . ':00',
			'status' => 'available'
		];
	}

	// Query to check existing bookings for the facility on the selected date
	$query = "SELECT start_time, end_time FROM booking 
	              WHERE facility_id = '$facility_id' 
	              AND booking_date = '$date' 
	              AND (status = 'confirmed' OR status = 'pending')";

	$result = mysqli_query($conn, $query);

	while ($row = mysqli_fetch_assoc($result)) {
		$startHour = (int) date('H', strtotime($row['start_time']));
		$endHour = (int) date('H', strtotime($row['end_time']));

		// Update the slot status for each booked hour within start and end times
		foreach ($slots as &$slot) {
			$slotHour = (int) explode(':', $slot['time'])[0];
			if ($slotHour >= $startHour && $slotHour < $endHour) {
				$slot['status'] = 'booked';
			}
		}
	}

	echo json_encode($slots);
}


function bookSlot() {
    global $conn;
    require_once 'toyyibpay-config.php';
    
    $facility_id = mysqli_real_escape_string($conn, $_POST['facility_id']);
    $student_id = mysqli_real_escape_string($conn, $_POST['student_id']);
    $date = mysqli_real_escape_string($conn, $_POST['date']);
    $start_time = mysqli_real_escape_string($conn, $_POST['start_time']) . ':00:00';
    $end_time = mysqli_real_escape_string($conn, $_POST['end_time']) . ':00:00';
    
    // Get facility details
    $facility_query = "SELECT * FROM facility WHERE facility_id = '$facility_id'";
    $facility_result = mysqli_query($conn, $facility_query);
    $facility = mysqli_fetch_assoc($facility_result);
    
    // Get student details
    $student_query = "SELECT * FROM student WHERE student_id = '$student_id'";
    $student_result = mysqli_query($conn, $student_query);
    $student = mysqli_fetch_assoc($student_result);
    
    // Calculate payment amount
    $hours = 1;
    $amount = $facility['price_per_hour'] * $hours;
    $amount_in_cents = $amount * 100;
    
    // Check availability
    $check_query = "SELECT * FROM booking 
                    WHERE facility_id = '$facility_id' 
                    AND booking_date = '$date' 
                    AND start_time = '$start_time' 
                    AND status != 'cancel'";
    $check_result = mysqli_query($conn, $check_query);
    
    if (mysqli_num_rows($check_result) > 0) {
        echo json_encode(array(
            'status' => false,
            'msg' => 'This time slot is already booked!'
        ));
        return;
    }
    
    // Create booking record
    $insert_query = "INSERT INTO booking (student_id, facility_id, booking_date, start_time, end_time, status, created_at, payment_status, payment_amount) 
                     VALUES ('$student_id', '$facility_id', '$date', '$start_time', '$end_time', 'pending', NOW(), 'pending', '$amount')";
    
    if (mysqli_query($conn, $insert_query)) {
        $booking_id = mysqli_insert_id($conn);
        
        // Get phone number (use from student table if exists, otherwise use default)
        $phone = !empty($student['phone']) ? $student['phone'] : '0123456789';
        
        // Create ToyyibPay bill
        $billData = array(
            'userSecretKey' => TOYYIBPAY_SECRET_KEY,
            'categoryCode' => TOYYIBPAY_CATEGORY_CODE,
            'billName' => 'Booking_' . $booking_id,
            'billDescription' => $facility['facility_name'] . ' on ' . date('d-m-Y', strtotime($date)),
            'billPriceSetting' => 1,
            'billPayorInfo' => 1,
            'billAmount' => $amount_in_cents,
            'billReturnUrl' => PAYMENT_RETURN_URL,
            'billCallbackUrl' => PAYMENT_CALLBACK_URL,
            'billExternalReferenceNo' => 'BOOKING_' . $booking_id,
            'billTo' => $student['name'],
            'billEmail' => $student['email'],
            'billPhone' => $phone, // ✅ FIXED: Now has phone number
            'billSplitPayment' => 0,
            'billSplitPaymentArgs' => '',
            'billPaymentChannel' => PAYMENT_CHANNEL,
            'billContentEmail' => 'Thank you for booking ' . $facility['facility_name'] . '!',
            'billChargeToCustomer' => CHARGE_TO_CUSTOMER
        );
        
        $result = createToyyibPayBill($billData);
        
        if (isset($result[0]['BillCode'])) {
            $billCode = $result[0]['BillCode'];
            
            // Update booking with bill code
            $update_query = "UPDATE booking SET payment_billcode = '$billCode' WHERE booking_id = '$booking_id'";
            mysqli_query($conn, $update_query);
            
            // Return payment URL
            $paymentUrl = TOYYIBPAY_PAYMENT_URL . $billCode;
            
            echo json_encode(array(
                'status' => true,
                'msg' => 'Redirecting to payment...',
                'payment_url' => $paymentUrl,
                'booking_id' => $booking_id
            ));
        } else {
            // Payment creation failed, delete booking
            mysqli_query($conn, "DELETE FROM booking WHERE booking_id = '$booking_id'");
            
            echo json_encode(array(
                'status' => false,
                'msg' => 'Failed to create payment. Please try again.'
            ));
        }
    } else {
        echo json_encode(array(
            'status' => false,
            'msg' => 'Failed to create booking!'
        ));
    }
}


function fetchAdmins()
{
	global $conn;

	$limit = isset($_POST['limit']) ? $_POST['limit'] : 10; // Records per page
	$page = isset($_POST['page']) ? $_POST['page'] : 1;
	$offset = ($page - 1) * $limit;

	$sql = "SELECT * FROM admin LIMIT $offset, $limit";
	$result = mysqli_query($conn, $sql);
	$admins = [];

	if ($result && mysqli_num_rows($result) > 0) {
		while ($row = mysqli_fetch_assoc($result)) {
			$admins[] = $row;
		}
	}

	// Get total number of records
	$count_sql = "SELECT COUNT(*) AS total FROM admin";
	$count_result = mysqli_query($conn, $count_sql);
	$total_records = mysqli_fetch_assoc($count_result)['total'];

	$response = [
		'status' => 'success',
		'data' => $admins,
		'total_records' => $total_records,
		'limit' => $limit,
	];

	echo json_encode($response);

}

function deleteAdmin()
{
	global $conn;
	$id = $_POST['id'];

	$sql = "DELETE FROM admin WHERE id = '$id'";
	if (mysqli_query($conn, $sql)) {
		echo json_encode(['status' => 'success', 'message' => 'Admin deleted successfully']);
	} else {
		echo json_encode(['status' => 'error', 'message' => 'Failed to delete admin']);
	}
}



function createAdmin()
{

	global $conn;
	$name = $_POST['name'];
	$email = $_POST['email'];
	$password = $_POST['password'];
	// date_default_timezone_set("Asia/Kuala_Lumpur");
	$current = date('Y-m-d H:i:s'); //Returns IST

	$sql = "SELECT * FROM admin where email = '$email'";
	$result = mysqli_query($conn, $sql);

	if (mysqli_num_rows($result) > 0) {

		$msg = "This email is existed.";
		$status = "danger";
		returnMsg($msg, $status);
		header('location:new-admin.php');

	} else {



		$sql = "INSERT INTO admin (name, email, password) VALUES ('$name', '$email', '$password')";

		$query_run = mysqli_query($conn, $sql);

		if ($query_run) {

			$msg = "Successfully create new admin";
			$status = "success";
			returnMsg($msg, $status);
			header('location:new-admin.php');

		} else {
			$msg = "Failed to create new admin";
			$status = "danger";
			returnMsg($msg, $status);
			header('location: new-admin.php');
		}



	}

}

function updateAdmin()
{
	global $conn;
	$id = $_POST['id'];
	$name = $_POST['name'];
	$password = $_POST['password'];
	$sql = "UPDATE admin SET name='$name'";

	if (isset($password) && !empty($password)) {

		$encrypPass = $password;
		$sql .= ", password = '$password'";


	}

	$sql .= "WHERE id = '$id'";

	if (mysqli_query($conn, $sql)) {

		$msg = "Successfully update admin";
		$status = "success";
		returnMsg($msg, $status);
		header('location:edit-admin.php?eid=' . $id);

	} else {
		$msg = "Failed to update admin";
		$status = "danger";
		returnMsg($msg, $status);
		header('location: edit-admin.php?eid=' . $id);
	}
}

if (isset($_POST['create-patient'])) {

	$name = mysqli_real_escape_string($conn, $_POST['name']);
	$email = $_POST['email'];
	$address = mysqli_real_escape_string($conn, $_POST['address']);
	$password = $_POST['password'];
	$mobile = mysqli_real_escape_string($conn, $_POST['mobile']);
	$gender = $_POST['gender'];
	$dob = $_POST['dob'];
	$postcode = mysqli_real_escape_string($conn, $_POST['postcode']);

	// date_default_timezone_set("Asia/Kuala_Lumpur");
	$current = date('Y-m-d H:i:s'); //Returns IST

	$sql = "SELECT * FROM patient where patient_email = '$email'";
	$result = mysqli_query($conn, $sql);

	if (mysqli_num_rows($result) > 0) {

		$msg = "This email is existed.";
		$status = "danger";
		returnMsg($msg, $status);
		header('location:new-patient.php');

	} else {


		$sql = "INSERT INTO patient (patient_email, patient_password, patient_name, patient_contact, patient_address, patient_gender, patient_dob, patient_postcode, patient_created) VALUES ('$email', '$password', '$name', '$mobile', '$address', '$gender', '$dob', '$postcode', '$current')";

		$query_run = mysqli_query($conn, $sql);

		if ($query_run) {

			$msg = "Successfully create new patient";
			$status = "success";
			returnMsg($msg, $status);
			header('location:new-patient.php');

		} else {
			$msg = "Failed to create new doctor";
			$status = "danger";
			returnMsg($msg, $status);
			header('location: new-patient.php');
		}



	}

}

function updateStudentProfile()
{

	global $conn;
	$id = $_POST['id'];
	$name = $_POST['name'];
	$email = $_POST['email'];
	$student_id = mysqli_real_escape_string($conn, $_POST['student_id']);
	$password = $_POST['password'];

	$sql = "UPDATE student SET name='$name', email='$email' ";

	if (isset($password) && !empty($password)) {


		$sql .= ", password = '$password'";


	}

	$sql .= "WHERE id = '$id'";

	if (mysqli_query($conn, $sql)) {

		$msg = "Successfully update profile";
		$status = "success";
		returnMsg($msg, $status);
		header('location:student-profile.php');

	} else {
		$msg = "Failed to update profile";
		$status = "danger";
		returnMsg($msg, $status);
		header('location:student-profile.php');
	}

}


function updateAdminProfile()
{
	global $conn;
	$id = $_POST['id'];
	$admin_username = $_POST['name'];
	$admin_email = $_POST['email'];
	$admin_password = $_POST['password'];
	$sql = "UPDATE admin SET name='$admin_username', email = '$admin_email'";

	if (isset($admin_password) && !empty($admin_password)) {

		$encrypPass = $admin_password;
		$sql .= ", password = '$encrypPass'";


	}

	$sql .= "WHERE id = '$id'";

	if (mysqli_query($conn, $sql)) {

		$msg = "Successfully update profile";
		$status = "success";
		returnMsg($msg, $status);
		header('location:admin-profile.php');

	} else {
		$msg = "Failed to update profile";
		$status = "danger";
		returnMsg($msg, $status);
		header('location:admin-profile.php');
	}
}

function fetchFacility()
{
    global $conn;

    $limit = isset($_POST['limit']) ? $_POST['limit'] : 10;
    $page = isset($_POST['page']) ? $_POST['page'] : 1;
    $offset = ($page - 1) * $limit;

    $sql = "SELECT * FROM facility LIMIT $offset, $limit";
    $result = mysqli_query($conn, $sql);
    $datas = [];

    if ($result && mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $datas[] = $row;
        }
    }

    // Get total number of records
    $count_sql = "SELECT COUNT(*) AS total FROM facility";
    $count_result = mysqli_query($conn, $count_sql);
    $total_records = mysqli_fetch_assoc($count_result)['total'];

    $response = [
        'status' => 'success',
        'data' => $datas,
        'total_records' => $total_records,
        'limit' => $limit,
    ];

    echo json_encode($response);
}

function deleteFacility()
{
	global $conn;
	$id = $_POST['id'];

	$sql = "DELETE FROM facility WHERE facility_id = '$id'";
	if (mysqli_query($conn, $sql)) {
		echo json_encode(['status' => 'success', 'message' => 'Data deleted successfully']);
	} else {
		echo json_encode(['status' => 'error', 'message' => 'Failed to delete data']);
	}
}

function createFacility()
{
    global $conn;
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $location = mysqli_real_escape_string($conn, $_POST['location']);
    $desc = mysqli_real_escape_string($conn, $_POST['desc']);
    $price = mysqli_real_escape_string($conn, $_POST['price']); // ADD THIS LINE

    if (isset($_FILES['image']['name']) && $_FILES['image']["name"] != '') {

        $img = $_FILES['image'];
        $filename = date('YmdHis') . '_' . (str_replace(' ', '', $img['name']));
        $path = $img['tmp_name'];
        $move = move_uploaded_file($path, 'upload/' . $filename);

        // UPDATED SQL WITH PRICE
        $sql = "INSERT INTO facility (facility_name, facility_location, facility_desc, facility_img, price_per_hour) 
                VALUES ('$name', '$location', '$desc', '$filename', '$price')";

        $query_run = mysqli_query($conn, $sql);

        if ($query_run) {

            $msg = "Successfully create new facility";
            $status = "success";
            returnMsg($msg, $status);
            header('location:new-facility.php');

        } else {
            $msg = "Failed to create new facility";
            $status = "danger";
            returnMsg($msg, $status);
            header('location: new-facility.php');
        }

    }
}


function updateFacility()
{
    global $conn;
    $id = $_POST['id'];
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $location = mysqli_real_escape_string($conn, $_POST['location']);
    $desc = mysqli_real_escape_string($conn, $_POST['desc']);
    $price = mysqli_real_escape_string($conn, $_POST['price']); // ADD THIS LINE
    $oldpath = $_POST['oldpath'];

    // UPDATED SQL WITH PRICE
    $sql = "UPDATE facility SET facility_name='$name', facility_location = '$location', facility_desc = '$desc', price_per_hour = '$price'";

    if (isset($_FILES['image']['name']) && $_FILES['image']["name"] != '') {

        $img = $_FILES['image'];
        $filename = date('YmdHis') . '_' . (str_replace(' ', '', $img['name']));
        $path = $img['tmp_name'];
        $move = move_uploaded_file($path, 'upload/' . $filename);

        if ($move) {
            $sql .= ", facility_img = '$filename'";
            if (!empty($oldpath)) {
                if (file_exists("upload/" . $oldpath)) {
                    unlink("upload/" . $oldpath);
                }
            }
        }

    }

    $sql .= " WHERE facility_id = '$id'"; // ADDED SPACE BEFORE WHERE

    if (mysqli_query($conn, $sql)) {

        $msg = "Successfully update facility info";
        $status = "success";
        returnMsg($msg, $status);
        header('location:edit-facility.php?eid=' . $id);

    } else {
        $msg = "Failed to update facility";
        $status = "danger";
        returnMsg($msg, $status);
        header('location: edit-facility.php?eid=' . $id);
    }

}

function returnMsg($msgR, $statusR)
{

	$_SESSION['msg'] = $msgR;
	$_SESSION['msg_status'] = $statusR;

}


function returnMsgE($msgE, $statusE)
{

	$_SESSION['msgE'] = $msgE;
	$_SESSION['msg_statusE'] = $statusE;

}



?>