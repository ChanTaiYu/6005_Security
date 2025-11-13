<?php
// reminder_check.php
// This file checks and sends booking reminders

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once 'vendor/autoload.php';

// Prevent multiple simultaneous executions
$lock_file = 'reminder_lock.txt';
$last_check_file = 'last_reminder_check.txt';

// Check if another process is running
if (file_exists($lock_file)) {
    $lock_time = filemtime($lock_file);
    // If lock file is older than 2 minutes, remove it (stuck process)
    if (time() - $lock_time > 120) {
        unlink($lock_file);
    } else {
        return; // Another check is running, skip
    }
}

// Check when last check was done
$should_check = false;
if (file_exists($last_check_file)) {
    $last_check = file_get_contents($last_check_file);
    $time_diff = time() - $last_check;
    // Check every 2 minutes
    if ($time_diff >= 120) {
        $should_check = true;
    }
} else {
    $should_check = true; // First time, so check
}

if (!$should_check) {
    return; // Not time yet, skip
}

// Create lock file
file_put_contents($lock_file, time());

try {
    // Get current date and time
    $current_date = date('Y-m-d');
    $current_time = date('H:i:s');
    
    // MODIFIED: Find bookings that start in the future (haven't started yet)
    // This will send reminder anytime before booking starts
    $query = "SELECT b.*, s.name, s.email, s.student_id, f.facility_name, f.facility_location 
              FROM booking b 
              JOIN student s ON b.student_id = s.student_id 
              JOIN facility f ON b.facility_id = f.facility_id 
              WHERE b.booking_date = '$current_date' 
              AND b.start_time > '$current_time'
              AND b.status = 'confirmed' 
              AND b.reminder_sent = 0";
    
    $result = mysqli_query($conn, $query);
    
    if (mysqli_num_rows($result) > 0) {
        while ($booking = mysqli_fetch_assoc($result)) {
            
            // Calculate time until booking starts
            $start_datetime = strtotime($booking['booking_date'] . ' ' . $booking['start_time']);
            $current_datetime = strtotime($current_date . ' ' . $current_time);
            $minutes_until_booking = round(($start_datetime - $current_datetime) / 60);
            
            // Format time for display
            $startTime = date('h:i A', strtotime($booking['start_time']));
            $endTime = date('h:i A', strtotime($booking['end_time']));
            $bookingDate = date('F d, Y', strtotime($booking['booking_date']));
            
            // Send reminder email
            $mail = new PHPMailer(true);
            
            try {
                // Server settings
                $mail->isSMTP();
                $mail->Host       = 'smtp.gmail.com';
                $mail->SMTPAuth   = true;
                $mail->Username   = 'cty7388@gmail.com';
                $mail->Password   = 'yvox nseb fkmx artr';
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                $mail->Port       = 587;
                
                // Recipients
                $mail->setFrom('cty7388@gmail.com', 'Facility Booking System');
                $mail->addAddress($booking['email'], $booking['name']);
                
                // Content
                $mail->isHTML(true);
                $mail->Subject = 'Reminder: Your Booking - ' . $booking['facility_name'];
                $mail->Body    = '
                    <html>
                    <body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">
                        <div style="max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #ddd; border-radius: 5px;">
                            <h2 style="color: #007bff; text-align: center;">⏰ Booking Reminder</h2>
                            
                            <p>Dear ' . $booking['name'] . ',</p>
                            
                            <p>This is a friendly reminder about your upcoming booking.</p>
                            
                            <div style="background-color: #fff3cd; padding: 15px; border-radius: 3px; margin: 20px 0; text-align: center;">
                                <h3 style="margin: 0; color: #856404;">Your booking starts in approximately <strong>' . $minutes_until_booking . ' minutes</strong></h3>
                            </div>
                            
                            <div style="background-color: #e7f3ff; padding: 20px; border-radius: 5px; margin: 20px 0; border-left: 4px solid #007bff;">
                                <h3 style="margin-top: 0; color: #007bff;">📅 Booking Details:</h3>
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
                                        <td style="padding: 8px 0; font-weight: bold; color: #007bff;">' . $startTime . ' - ' . $endTime . '</td>
                                    </tr>
                                </table>
                            </div>
                            
                            <div style="background-color: #fff3cd; padding: 15px; border-radius: 3px; margin: 20px 0;">
                                <p style="margin: 0; color: #856404;"><strong>📍 Important:</strong> Please arrive on time at <strong>' . $booking['facility_location'] . '</strong></p>
                            </div>
                            
                            <p>We look forward to seeing you!</p>
                            
                            <hr style="border: none; border-top: 1px solid #ddd; margin: 30px 0;">
                            
                            <p style="margin-bottom: 0;">Best regards,</p>
                            <p style="margin-top: 5px;"><strong>Facility Booking Team</strong></p>
                        </div>
                    </body>
                    </html>
                ';
                
                $mail->send();
                
                // Mark reminder as sent
                $update_query = "UPDATE booking SET reminder_sent = 1 WHERE booking_id = '" . $booking['booking_id'] . "'";
                mysqli_query($conn, $update_query);
                
            } catch (Exception $e) {
                // Silently fail - don't disrupt page load
            }
        }
    }
    
    // Update last check time
    file_put_contents($last_check_file, time());
    
} catch (Exception $e) {
    // Silently fail
} finally {
    // Remove lock file
    if (file_exists($lock_file)) {
        unlink($lock_file);
    }
}
?>