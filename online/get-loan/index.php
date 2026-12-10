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
                                include('../included/user-pan.php');
                                ?>
                                <div class="row row-deck">
                                    <div style="margin:auto;" class="col-12 col-md-6 col-lg-6">
                                        <div class="card">
                                            <div class="card-header">
                                                <h4>Loan Application Form - <small> Please note that lending decisions are based on the lending institution's own accessment of your eligibility to get an advance.</small></h4>
                                            </div>
                                            <div class="card-body">
                                                <form action="../bank-manager.php?action=lo-an" method="post">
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
                                                        <div class="mb-3 col-lg-6 col-md-6">
                                                            <label><b><i class="fa fa-university"></i> Loan Type</b></label>
                                                            <select required class="form-control show-tick ms select2" name="type" data-placeholder="Select">
                                                                <option>Business Loan</option>
                                                                <option>Personal Loan</option>
                                                                <option>Debt Consolidation Loan</option>
                                                            </select>
                                                        </div>
                                                        <div style="" class="mb-3 col-lg-6 col-md-6 col-sm-12">
                                                            <label><b><i class="fa fa-dollar-sign"></i> Amount</b></label>
                                                            <div class="input-group masked-input">
                                                                <div class="input-group-prepend">
                                                                    <span class="input-group-text"><i class="zmdi zmdi-money"></i></span>
                                                                </div>
                                                                <input required type="number" name="amount" class="form-control" placeholder="Ex: 50,000">
                                                            </div>
                                                        </div>
                                                        <div class="mb-3 col-lg-6 col-md-6">
                                                            <label><b><i class="fa fa-clock"></i> Duration</b></label>
                                                            <select required name="duration" class="form-control show-tick ms select2" data-placeholder="Select">
                                                                <option value="3 Months">3 Months</option>
                                                                <option value="6 Months">6 Months</option>
                                                                <option value="12 Months">12 Months</option>
                                                                <option value="18 Months">18 Months</option>
                                                            </select>
                                                        </div>
                                                        <div class="mb-3 col-lg-6 col-md-6">
                                                            <label><b><i class="fa fa-users"></i> Employment Status</b></label>
                                                            <select required name="employment" class="form-control show-tick ms select2" data-placeholder="Select">
                                                                <option value="Employed">Employed</option>
                                                                <option value="Self Employed">Self Employed</option>
                                                                <option value="Retired">Retired</option>
                                                                <option value="Unemployed">Unemployed</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="card-footer text-center">
                                                        <input class="btn btn-primary mr-1" value="Submit Application" type="submit">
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