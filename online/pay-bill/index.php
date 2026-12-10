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

        if (isset($_SESSION['bill_error']) != "") {
            $bill_error = $_SESSION['bill_error'];
        } else {
            $bill_error = "";
        }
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
                                include('../included/user-pan.php');
                                ?>
                                <div class="row row-deck">
                                    <div style="margin:auto;" class="col-12 col-md-6 col-lg-6">
                                        <div class="card">
                                            <?php
                                            if ($bill_error != '') {
                                            ?>
                                                <div class="alert alert-warning alert-dismissible fade show" role="alert">
                                                    <strong><?php echo $bill_error ?></strong>
                                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
                                            <?php } ?>
                                            <div class="card-header">
                                                <h4>Bills Payment</h4>
                                            </div>
                                            <div class="card-body">
                                                <form action="../bank-manager.php?action=pay-bill" method="post">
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
                                                        <div class="mb-3 col-12">
                                                            <label>Category</label>
                                                            <select name="category" class="form-control show-tick ms select2" data-placeholder="Select">
                                                                <option value="Data">Data</option>
                                                                <option value="Aid & Grant Donation">Aid & Grant Donation</option>
                                                                <option value="Betting & Lottery">Betting & Lottery</option>
                                                                <option value="Credit & Loans">Credit & Loans</option>
                                                                <option value="Dues & Service Charges">Dues & Service Charges</option>
                                                                <option value="Donations">Donations</option>
                                                                <option value="Electricity">Electricity</option>
                                                                <option value="Financial Services">Financial</option>
                                                                <option value="Utilities">Utilities</option>
                                                                <option value="Tax Payment">Tax Payment</option>
                                                                <option value="Ticketing">Ticketing</option>
                                                                <option value="Travel & Hotel">Travel & Hotel</option>
                                                            </select>
                                                        </div>
                                                        <div class="col-12">
                                                            <label>Company Name</label>
                                                            <div class="input-group masked-input">
                                                                <div class="input-group-prepend">
                                                                    <span class="input-group-text"><i class="fas fa-calendar"></i></span>
                                                                </div>
                                                                <input required type="text" name="company" class="form-control" placeholder="Ex: Southampton Electricity System">
                                                                <input type="hidden" name="email" value="<?php echo $email ?>">
                                                                <input type="hidden" name="account_number" value="<?php echo $account_number ?>">
                                                                <input type="hidden" name="status" value="<?php echo $status ?>">
                                                                <input type="hidden" name="currency" value="<?php echo $currency ?>">
                                                                <input type="hidden" name="balance" value="<?php echo $balance ?>">
                                                                <input type="hidden" name="fullname" value="<?php echo $fname . ' ' . $lname ?>">
                                                            </div>
                                                            <br>
                                                        </div>
                                                        <div class="mb-3 col-lg-6 col-md-6 col-sm-12">
                                                            <label>Amount</label>
                                                            <div class="input-group masked-input">
                                                                <div class="input-group-prepend">
                                                                    <span class="input-group-text"><i class="fas fa-dollar-sign"></i></span>
                                                                </div>
                                                                <input required type="number" inputmode="numeric" name="amount" class="form-control" placeholder="Ex: 50,000">
                                                            </div>
                                                        </div>
                                                        <hr><br>

                                                        <div class="col-lg-6 col-sm-12 col-md-6">
                                                            <label>Transfer Pin</label>
                                                            <div class="input-group masked-input mb-3">
                                                                <div class="input-group-prepend">
                                                                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                                                </div>
                                                                <input type="hidden" name="mypin" value="<?php echo $pin ?>">
                                                                <input type="number" required name="pin" inputmode="numeric" class="form-control key" placeholder="Ex: 1111">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="card-footer text-center">
                                                        <input class="btn btn-primary mr-1" value="Place Transfer" type="submit">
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