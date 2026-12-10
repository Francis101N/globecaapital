<?php
session_start();

require('../../includes/database.php');

if (isset($_SESSION['account_number']) && $_SESSION['password'] != "") {
} else {
    header("Location:../../login/");
}
$account_number = $_SESSION['account_number'];


$account_number = $_SESSION['account_number'];
$password = $_SESSION['password'];

$query = "SELECT *
			FROM accounts	
			WHERE account_number = '$account_number'
			&&   password = '$password'";

$result = mysqli_query($con, $query) or die(mysqli_connect_error());
$rows = mysqli_num_rows($result);
if ($rows == 1) {
    while ($data = mysqli_fetch_assoc($result)) {

        extract($data);

        $errors = array("");
        if (isset($_SESSION['transfer_info']) != "") {
            $transfer_info = $_SESSION['transfer_info'];
        } else {
            $transfer_info = "";
        }

        include('../included/head.php');
?>

        <body class="layout-4">
            <!-- Page Loader -->
            <?php
            include('../included/loader.php')
            ?>

            <div id="app">
                <div class="main-wrapper main-wrapper-1">
                    <div class="navbar-bg"></div>

                    <?php
                    include('../included/top-nav.php');
                    ?>

                    <?php
                    include('../included/left-side.php');
                    ?>

                    <!-- Start app main Content -->
                    <div class="main-content">
                        <section class="section">
                            <div class="row">
                                <?php
                                # include('../included/user-pan.php');
                                ?>
                                <div class="row row-deck">
                                    <div style="margin:auto;" class="col-12 col-md-6 col-lg-6">
                                        <div class="card">
                                            <div class="card-body">
                                                <div style="margin:auto;" class="col-lg-10 col-md-12 mb-1 mb-lg-0">
                                                    <button type="button" class="btn btn-warning btn-block"><b>Cheque Deposit Pending</b></button>
                                                </div>
                                                <br>
                                                <p class="card-text" style="font-weight:bold;">
                                                    Your Cheque Deposit is currently being proccessed, Please NOTE: It take 2-3 Business Days for reflection..
                                                    <br><br><br>
                                                    <br>
                                                    Thanks for Banking With Us!!!!
                                                </p>

                                                <br> <br>

                                                <div class="card-footer text-center">
                                                    <a type="button" href="cheque-history.php" class="btn btn-primary mr-1"> <i data-feather="activity"></i> Cheque Deposit History </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                        </section>
                    </div>

            <?php
            include('../included/footer.php');
        }
    }
            ?>