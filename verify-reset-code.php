<?php
session_start();

// Process form submission
if(isset($_POST['submit'])){
    $entered_code = $_POST['code'];
    
    // Check if reset code exists in session
    if(!isset($_SESSION['reset_code']) || !isset($_SESSION['reset_email'])){
        $_SESSION['msg'] = 'Invalid session. Please request a new reset code.';
        $_SESSION['msg_status'] = 'danger';
        header('Location: forgot-password.php');
        exit();
    }
    
    // Check if code expired (15 minutes)
    if(time() - $_SESSION['reset_time'] > 900){
        $_SESSION['msg'] = 'Reset code has expired. Please request a new one.';
        $_SESSION['msg_status'] = 'danger';
        unset($_SESSION['reset_code'], $_SESSION['reset_email'], $_SESSION['reset_time']);
        header('Location: forgot-password.php');
        exit();
    }
    
    // Verify code
    if($entered_code == $_SESSION['reset_code']){
        $_SESSION['code_verified'] = true;
        header('Location: reset-password.php');
        exit();
    } else {
        $_SESSION['msg'] = 'Invalid code. Please try again.';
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

    <title>Verify Reset Code</title>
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
                                            <h6 class="text-uppercase">Verify Reset Code</h6>
                                            <p class="text-muted small">Enter the 5-digit code sent to your email</p>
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
                                            <input type="text" class="form-control form-control-user rounded text-center"
                                                id="code" name="code" 
                                                placeholder="Enter 5-Digit Code" required autocomplete="off" maxlength="5" pattern="[0-9]{5}">
                                        </div>

                                        <input type="submit" value="VERIFY CODE" name="submit" class="btn btn-black btn-user btn-block mt-4 mb-3 rounded">
                                    </form>

                                    <div class="text-center">
                                        <a href="forgot-password.php" class="small">Resend Code</a> |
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