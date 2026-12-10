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
                                            <div class="card-header">
                                                <h4 style="color:red;">Account Deactivated - <small> Hello <b><?php echo $fname ?></b>,
                                                        We are sorry to let you know that your account <b>(<?php echo $account_number ?>)</b> is currently
                                                        <b>NOT ACTIVE!!!</b>. Please do contact our customer care.
                                                    </small>
                                                    <br>
                                                    <p><a href="mailto:<?php echo $siteMail ?>"><b><?php echo $siteMail ?></b></a></p>
                                                </h4>
                                                <br>
                                            </div>
                                            <div class="card-body">
                                                <form action="#" method="post">
                                                    <p style="text-align:center; color:red;"><?php echo $transfer_info ?></p>
                                                    <div class="alert alert-primary">
                                                        <input type="text" style="font-weight:bolder; text-align:center;font-size: 15px;" class="form-control" placeholder="Account Number - <?php echo $account_number; ?>" disabled name="" id="">
                                                        <?php
                                                        // setlocale(LC_MONETARY, 'en_US');
                                                        // $balance_new =  money_format('%i', $balance) . "\n";
                                                        // $balance_neww = substr("$balance_new", 3)
                                                        ?>
                                                        <p style="text-align:center;">Current Balance: <span style="text-align:right;"><b><?php echo $currency . " " . $balance; ?></b></span></p>
                                                    </div>
                                                    <div class="row">

                                                        <div class="col-12 form-group">
                                                            <label style="font-weight:bolder;"> <i class="fas fa-redo"></i> Oh Snap! </label>
                                                            <span style="background-color:red; color:white" class="form-control btn" disabled="disabled">Your Account is not Active</span>
                                                        </div>

                                                    </div>
                                                    <div>
                                                        <p style="margin:auto; text-align:center;">
                                                            <img style="margin:auto; text-align:center;" width="300px;" height="300px;" src="../frozen.gif">
                                                        </p>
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