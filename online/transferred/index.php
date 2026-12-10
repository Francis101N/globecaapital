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

        $s_amount = $_SESSION['s_amount'];
        $s_account_number = $_SESSION['s_account_number'];
        $s_bank_name = $_SESSION['s_bank_name'];
        $category = $_SESSION['s_narration'];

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
                            <div class="row"></div>
                            <?php
                            # include('../included/user-pan.php');
                            ?>
                            <div class="row row-deck">
                                <div style="margin:auto;" class="col-12 col-md-6 col-lg-6">
                                    <div class="card">
                                        <div class="card-header">
                                            <span style="margin:auto;" class="btn btn-success text-center"><b>Transfer Successful</b></span>
                                        </div>
                                        <div class="card-body">
                                            <form action="../test.php" method="POST">
                                                <p style="text-align:center; color:red;"><?php echo $transfer_info ?></p>
                                                <div class="alert alert-primary">
                                                    <input type="text" style="font-weight:bolder; text-align:center;font-size: 15px;" class="form-control" placeholder="Transfer From: <?php echo $account_number; ?>" disabled name="" id="">
                                                    <?php
                                                    setlocale(LC_MONETARY, 'en_US');
                                                    $balance_new =  money_format('%i', $balance) . "\n";
                                                    $balance_neww = substr("$balance_new", 3)
                                                    ?>
                                                    <p style="text-align:center; font-size:16px; ">Your New Balance: <span style="text-align:right;"><span class="text-default"><b> <?php echo $balance_neww ?> </b></span></span></p>
                                                    <br>
                                                    <input type="text" style="font-weight:bolder; text-align:center;font-size: 15px;" class="form-control" placeholder="Transfer To: <?php echo $s_account_number . "- " . $s_bank_name; ?>" disabled name="" id="">
                                                    <?php
                                                    #setlocale(LC_MONETARY, 'en_US');
                                                    #$balance_new =  money_format('%i', $balance) . "\n";
                                                    #$balance_neww = substr("$balance_new", 3)
                                                    ?>
                                                    <p style="text-align:center; font-size:16px; ">Transfer Amount: <span style="text-align:right;"><span class="text-default"><b>$ <?php echo $s_amount ?></b></span></span></p>
                                                    <div class="row">
                                                        <div class="col-12 form-group">
                                                            <br>
                                                            <input type="text" style="font-weight:bolder; text-align:center;font-size: 15px;" class="form-control" placeholder="Narration" disabled name="" id="">
                                                            <br>
                                                            <p style="text-align:center; font-weight:bold"><?php echo $category ?></p>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="card-footer text-center">
                                                    <a href="../transactions/" class="btn btn-primary mr-1" value=""><i class="fas fa-eye"></i>View Transaction History</a>
                                                </div>
                                            </form>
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