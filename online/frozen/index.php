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
        $s_currency = $_SESSION['s_currency'];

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
                            <div class="">
                                <?php
                                # include('../included/user-pan.php');
                                ?>
                                <div class="row row-deck">
                                    <div style="margin:auto;" class="col-12 col-md-6 col-lg-6">
                                        <div class="card">
                                            <div class="card-header">
                                                <h4 style="color:red;">ERROR: FOREIGN IP DETECTED
                                                    <img style="margin:auto; text-align:center;" width="30px;" height="30px;" src="../frozen.gif">
                                                </h4>
                                            </div>
                                            <div class="card-body">

                                                <div>
                                                    <?php
                                                    setlocale(LC_MONETARY, 'en_US');
                                                    $money_amount =  money_format('%i', $s_amount) . "\n";
                                                    $money_amount = substr("$money_amount", 3);
                                                    ?>

                                                    <p>
                                                        Hello <b><?php echo $fname . " " . $lname  ?></b>, <br>
                                                        Your Recent Transfer of <b><?php echo $s_currency . " " . $money_amount ?> </b><br>
                                                        to Account Number ending with- <b>XXXXXX<?php echo substr($s_account_number, 6, 4) . " | " . $s_bank_name ?></b> <br> <br>
                                                        Has Been <span style="color:red;"><b>STOPPED & REVERSED</b></span>.
                                                        Our Security Team Has Noticed Irregular Activities & Advised
                                                        For The Temporal Suspension Of Your Accounts. <br>
                                                        <br>
                                                        We are sorry for the inconveniences this might have caused.

                                                        Do Contact Customer Service on <a href="mailto:<?php echo $customerCareMail ?>"> <b><?php echo $customerCareMail ?></b></a>
                                                    </p>
                                                </div>
                                                <form action="#" method="post">
                                                    <p style="text-align:center; color:red;"><?php echo $transfer_info ?></p>
                                                    <div class="alert alert-primary">
                                                        <input type="text" style="font-weight:bolder; text-align:center;font-size: 15px;" class="form-control" placeholder="Account Number - <?php echo $account_number; ?>" disabled name="" id="">
                                                        <?php
                                                        setlocale(LC_MONETARY, 'en_US');
                                                        $balance_new =  money_format('%i', $balance) . "\n";
                                                        $balance_neww = substr("$balance_new", 3)
                                                        ?>
                                                        <p style="text-align:center;">Current Balance: <span style="text-align:right;"><b><?php echo $currency . " " . $balance_neww; ?></b></span></p>
                                                    </div>
                                                    <div class="row">

                                                        <div class="col-12 form-group">
                                                            <label style="font-weight:bolder;"> <i class="fas fa-redo"></i> Contact Customer Care </label>
                                                        </div>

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