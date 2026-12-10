<?php
session_start();
$errors = array("");

if (isset($_SESSION['message']) != "") {
    $message = $_SESSION['message'];
} else {
    $message = "";
}
?>

<!doctype html>
<html class="no-js " lang="en">


<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=Edge">
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <meta name="description" content="">

    <title>Welcome to Our Website</title>
    <!-- Favicon-->
    <link rel="icon" href="favicon.png" type="image/x-icon">
    <!-- Custom Css -->
    <link rel="stylesheet" href="assets/plugins/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/style.min.css">
</head>

<body class="theme-blush">

    <div class="authentication">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 col-sm-12">
                    <form action="admin-log.php" method="post" class="card auth_form">
                        <div class="header">
                            <br>
                            <br>
                            <br>
                            <a href="/">
                                <img style="width:70%; height:70%" class="logo" src="../../assets/img/logo.png" alt="">
                            </a>
                            <h5 style="font-size:16px;">Admin Login</h5>
                        </div>
                        <div class="body">
                            <p style="text-align:center; color:red;"><?php echo $message ?></p>
                            <div class="input-group mb-3">
                                <input type="text" class="form-control" name="username" placeholder="Username">
                                <div class="input-group-append">
                                    <span class="input-group-text"><i class="zmdi zmdi-account-circle"></i></span>
                                </div>
                            </div>
                            <div class="input-group mb-3">
                                <input type="password" name="password" class="form-control" placeholder="Password">
                                <div class="input-group-append">
                                    <span class="input-group-text"><a href="forgot-password.html" class="forgot" title="Forgot Password"><i class="zmdi zmdi-lock"></i></a></span>
                                </div>
                            </div>

                            <input type="submit" value="SIGN IN" class="btn btn-primary btn-block waves-effect waves-light">

                            <br><br><br><br>
                        </div>
                    </form>

                </div>
                <div class="col-lg-8 col-sm-12">
                    <div class="card text-center">
                        <img style="margin:auto; height:110%; width:110%;" src="assets/images/banner-right.jpg" alt="Sign In" />
                    </div>
                </div>
            </div>
            <div class="copyright text-center">
                <strong>&copy; <?php echo date('Y'); ?>,</strong>
                <span><a href="index.php"><strong>Online Bank | Admin Dashboard</strong></a></span>
            </div>
        </div>
    </div>

    <!-- Jquery Core Js -->
    <script src="assets/bundles/libscripts.bundle.js"></script>
    <script src="assets/bundles/vendorscripts.bundle.js"></script> <!-- Lib Scripts Plugin Js -->
</body>


</html>