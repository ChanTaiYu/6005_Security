<?php
session_start();
require_once 'dbcon.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

// Process form submission
if(isset($_POST['submit'])){
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    
    // Check if email exists in student table
    $query = "SELECT * FROM student WHERE email = '$email'";
    $result = mysqli_query($conn, $query);
    
    if(mysqli_num_rows($result) > 0){
        $student = mysqli_fetch_assoc($result);
        
        // Generate 5 random numbers
        $reset_code = rand(10000, 99999);
        
        // Store reset code in session
        $_SESSION['reset_code'] = $reset_code;
        $_SESSION['reset_email'] = $email;
        $_SESSION['reset_time'] = time();
        
        // Send email using PHPMailer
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
            $mail->addAddress($email, $student['name']);
            
            // Content
            $mail->isHTML(true);
            $mail->Subject = 'Password Reset Code';
            $mail->Body    = '
                <html>
                <body style="font-family: Arial, sans-serif;">
                    <h2>Password Reset Request</h2>
                    <p>Hello ' . $student['name'] . ',</p>
                    <p>You have requested to reset your password. Please use the following code:</p>
                    <h1 style="background-color: #f4f4f4; padding: 20px; text-align: center; letter-spacing: 5px;">' . $reset_code . '</h1>
                    <p>This code will expire in 15 minutes.</p>
                    <p>If you did not request this, please ignore this email.</p>
                    <br>
                    <p>Best regards,<br>Facility Booking Team</p>
                </body>
                </html>
            ';
            
            $mail->send();
            
            $_SESSION['msg'] = 'Reset code has been sent to your email!';
            $_SESSION['msg_status'] = 'success';
            header('Location: verify-reset-code.php');
            exit();
            
        } catch (Exception $e) {
            $_SESSION['msg'] = 'Failed to send email. Error: ' . $mail->ErrorInfo;
            $_SESSION['msg_status'] = 'danger';
        }
        
    } else {
        $_SESSION['msg'] = 'Email not found in our system!';
        $_SESSION['msg_status'] = 'danger';
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Forgot Password</title>
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <style type="text/css">
        html, body{
            height: auto;
        }

        .bg-body {
            position: relative;
            background: url('img/bg.jpg');
            background-size: cover;
            background-repeat: no-repeat;
            height: 100vh;
        }

        .bg-body::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.3);
            z-index: 1;
        }

        .bg-body > * {
            position: relative;
            z-index: 2;
        }

        .custom-select{
            height: 50px;
        }
    </style>
</head>

<body class="bg-body">

    <div class="container h-100">
        <div class="row justify-content-center align-items-center h-100">
            <div class="col-xl-5 col-lg-6 col-md-9">
                <div class="card o-hidden border-0 shadow-lg my-5">
                    <div class="card-body p-0">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="p-5">
                                    <div class="text-center mb-3">
                                        <div class="d-flex justify-content-center align-items-center mb-4">
                                            <img src="img/logo.png" style="max-width: 100px;" />
                                        </div>
                                        <div class="text-center">
                                            <h6 class="text-uppercase">Forgot Password</h6>
                                            <p class="text-muted small">Enter your email to receive a reset code</p>
                                        </div>
                                    </div>

                                    <?php if(isset($_SESSION['msg']) && !empty($_SESSION['msg'])){ ?>
                                        <div class="alert alert-<?php echo $_SESSION['msg_status'] ?> alert-dismissible fade show" role="alert">
                                          <strong><?php echo $_SESSION['msg'] ?></strong>
                                          <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                          </button>
                                        </div>
                                    <?php $_SESSION['msg'] = ''; $_SESSION['msg_status'] = ''; } ?>

                                    <form class="user" method="POST" action="">
                                        <div class="form-group">
                                            <input type="email" class="form-control form-control-user rounded"
                                                id="email" name="email" 
                                                placeholder="Enter Your Email" required autocomplete="off">
                                        </div>

                                        <input type="submit" value="SEND RESET CODE" name="submit" class="btn btn-black btn-user btn-block mt-4 mb-3 rounded">
                                    </form>

                                    <div class="text-center">
                                        <a href="index.php" class="small">Back to Login</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>
    <script src="js/sb-admin-2.min.js"></script>

</body>

</html>