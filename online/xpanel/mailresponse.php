<?php
session_start();

$fullname = $_SESSION['fullname'];
$email = $_SESSION['mail'];
?>

<!doctype html>
<html class="no-js " lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=Edge">
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <meta name="description" content="BroadWay">

    <title>Registration Response</title>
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
                    <form class="card auth_form">
                        <div class="header">
                            <img style="height:70%; width:70%;" class="logo" src="assets/images/logo.png" alt="">
                            <h5>Registration Successful</h5>
                            <br><br>
                            <b>
                                <span>Hi <strong><?php echo $fullname ?></strong>!
                                    Your email has been sent successfully;
                                    We will get back to you shortly on <strong><?php echo $email ?></strong> ;
                                </span>
                            </b>
                        </div>
                        <div class="body">
                            <div class="input-group mb-3">
                                <input type="text" class="form-control" placeholder="Search...">
                                <div class="input-group-append">
                                    <span class="input-group-text"><i class="zmdi zmdi-search"></i></span>
                                </div>
                            </div>
                            <a href="index.php" class="btn btn-primary btn-block waves-effect waves-light"><b>GO TO LOGIN PAGE</b></a>
                            <div class="signin_with mt-3">
                                <a href="contact-us.php" class="link">Need Help?</a>
                            </div>
                        </div>
                    </form>

                </div>
                <div class="col-lg-8 col-sm-12">
                    <div class="card">
                        <img src="assets/images/signin.svg" alt="500" />
                    </div>
                </div>
            </div>
            <div class="copyright text-center">
                &copy;
                <script>
                    document.write(new Date().getFullYear())
                </script>,
                <span><a href="index.php"><b>N-Finance Bank</b></a></span>
            </div>
        </div>
    </div>

    <!-- Jquery Core Js -->
    <script src="assets/bundles/libscripts.bundle.js"></script>
    <script src="assets/bundles/vendorscripts.bundle.js"></script> <!-- Lib Scripts Plugin Js -->
</body>


</html>