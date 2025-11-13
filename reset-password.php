<?php
session_start();
require_once 'dbcon.php';

// Check if code was verified
if(!isset($_SESSION['code_verified']) || $_SESSION['code_verified'] !== true){
    header('Location: forgot-password.php');
    exit();
}

// Process form submission
if(isset($_POST['submit'])){
    $new_password = mysqli_real_escape_string($conn, $_POST['new_password']);
    $confirm_password = mysqli_real_escape_string($conn, $_POST['confirm_password']);
    $email = $_SESSION['reset_email'];
    
    // Validate passwords match
    if($new_password !== $confirm_password){
        $_SESSION['msg'] = 'Passwords do not match!';
        $_SESSION['msg_status'] = 'danger';
    } else {
        // Update password in database
        $query = "UPDATE student SET password = '$new_password' WHERE email = '$email'";
        
        if(mysqli_query($conn, $query)){
            // Clear all reset session variables
            unset($_SESSION['reset_code']);
            unset($_SESSION['reset_email']);
            unset($_SESSION['reset_time']);
            unset($_SESSION['code_verified']);
            
            $_SESSION['msg'] = 'Password reset successfully! You can now login with your new password.';
            $_SESSION['msg_status'] = 'success';
            header('Location: index.php');
            exit();
        } else {
            $_SESSION['msg'] = 'Failed to reset password. Please try again.';
            $_SESSION['msg_status'] = 'danger';
        }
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

    <title>Reset Password</title>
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
                                            <h6 class="text-uppercase">Reset Password</h6>
                                            <p class="text-muted small">Enter your new password</p>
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
                                            <input type="password" class="form-control form-control-user rounded"
                                                id="new_password" name="new_password" 
                                                placeholder="Enter New Password" required minlength="3">
                                        </div>
                                        
                                        <div class="form-group">
                                            <input type="password" class="form-control form-control-user rounded"
                                                id="confirm_password" name="confirm_password" 
                                                placeholder="Confirm New Password" required minlength="3">
                                        </div>

                                        <input type="submit" value="RESET PASSWORD" name="submit" class="btn btn-black btn-user btn-block mt-4 mb-3 rounded">
                                    </form>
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