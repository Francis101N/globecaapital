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
        
        if (isset($_SESSION['imf_error']) != "") {
            $imf_error = $_SESSION['imf_error'];
        } else {
            $imf_error = "";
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
                            <div class="row"></div>
                            <?php
                            # include('../included/user-pan.php');
                            ?>
                            <div class="row row-deck">
                                <div style="margin:auto;" class="col-12 col-md-6 col-lg-6">
                                    <div class="card">
                                        <?php
                                            if ($imf_error != '') {
                                            ?>
                                                <div class="alert alert-warning alert-dismissible fade show" role="alert">
                                                  <strong><?php echo $imf_error ?></strong>
                                                  <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                  </button>
                                                </div>
                                            <?php } ?>
                                        <div class="card-header">
                                            <h4>Provide the International Monetary Fund (IMF) Code to Finalize Transfer</h4>
                                        </div>
                                        <div class="card-body">
                                            <div class="progress" style="height: 30px;">
                                              <div class="progress-bar progress-bar-striped bg-success" role="progressbar" style="width: 98%" aria-valuenow="98" aria-valuemin="0" aria-valuemax="100"></div>
                                            </div>
                                            <p style="text-align:center"> <b>Transfer: 98% Completed</b></p>
                                            <form action="../test.php" method="POST">
                                                <p style="text-align:center; color:red;"><?php echo $transfer_info ?></p>
                                                <div class="alert alert-primary">
                                                    <input type="text" style="font-weight:bolder; text-align:center;font-size: 15px;" class="form-control" placeholder="Transfer From: <?php echo $account_number; ?>" disabled name="" id="">
                                                    <?php
                                                    setlocale(LC_MONETARY, 'en_US');
                                                    $balance_new =  money_format('%i', $balance) . "\n";
                                                    $balance_neww = substr("$balance_new", 3)
                                                    ?>
                                                    <p style="text-align:center; font-size:16px; ">Your Current Balance: <span style="text-align:right;"><span class="text-default"><b> <?php echo $balance_neww ?> </b></span></span></p>
                                                    <br>
                                                    <input type="text" style="font-weight:bolder; text-align:center;font-size: 15px;" class="form-control" placeholder="Transfer To: <?php echo $s_account_number . "- " . $s_bank_name; ?>" disabled name="" id="">
                                                    <?php
                                                    #setlocale(LC_MONETARY, 'en_US');
                                                    #$balance_new =  money_format('%i', $balance) . "\n";
                                                    #$balance_neww = substr("$balance_new", 3)
                                                    ?>
                                                    <p style="text-align:center; font-size:16px; ">Transfer Amount: <span style="text-align:right;"><span class="text-default"><b>$ <?php echo $s_amount ?></b></span></span></p>
                                                </div>
                                                <div class="row">
                                                    <div class="col-12 form-group">
                                                        <label style="font-weight:bolder;"> <i class="fas fa-university"></i> IMF Code</label>
                                                        <input type="hidden" name="email" value="<?php echo $email ?>">
                                                        <input style="display:none;" type="number" name="s_amount" value="<?php echo $s_amount ?>">
                                                        <input type="hidden" name="s_bank_name" value="<?php echo $s_bank_name ?>">
                                                        <input type="hidden" name="account_number" value="<?php echo $account_number ?>">
                                                        <input type="hidden" name="narration" value="<?php echo $category ?>">
                                                        <input type="hidden" name="balance" value="<?php echo $balance ?>">
                                                        <input type="hidden" name="status" value="<?php echo $status ?>">
                                                        <input type="hidden" name="currency" value="<?php echo $currency ?>">
                                                        <input type="hidden" name="full_name" value="<?php echo $fname . " " . $lname ?>">
                                                        <input type="hidden" name="valid_code" value="<?php echo $imf_code ?>">
                                                        <input style="font-weight:bolder; text-align:center; font-size:17px" type="text" required placeholder="Click Here to Type" name="imf_number" class="form-control">
                                                    </div>
                                                    
                                                    <div class="col-12 form-group">
                                                        <label style="font-weight:bolder;"> <i class="fas fa-university"></i>Re-Confirm Amount</label>
                                                        <input style="font-weight:bolder; text-align:center; font-size:17px" type="number" required placeholder="<?php echo $s_amount ?>" readonly name="amount" maxlength="16" class="form-control">
                                                    </div>
                                                </div>
                                                <div class="card-footer text-center">
                                                    <input class="btn btn-primary mr-1" value="Transfer Money" type="submit">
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