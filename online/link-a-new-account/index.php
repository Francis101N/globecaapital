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
                                                <h4>Link Account <small>to your Account to ease or facilitate quick bank transfer</small></h4>
                                            </div>
                                            <div class="card-body">
                                                <form action="../bank-manager.php?action=link-account" method="post">
                                                    <span><Small class="text-primary text-center">PLEASE MAKE SURE ALL INFORAMATION ARE CORRECTLY ENTERED</Small></span>
                                                    <div class="row">
                                                        <div class="col-12">
                                                            <label>Bank Name</label>
                                                            <div class="input-group masked-input">
                                                                <div class="input-group-prepend">
                                                                    <span class="input-group-text"><i class="fas fa-university"></i></span>
                                                                </div>
                                                                <input required type="text" name="bank" class="form-control" placeholder="Ex: Chase Bank USA">
                                                                <input type="hidden" name="email" value="<?php echo $email ?>">
                                                                <input type="hidden" name="account_number" value="<?php echo $account_number ?>">
                                                            </div>
                                                            <br>
                                                        </div>
                                                        <div class="mb-3 col-lg-6 col-md-6 col-sm-12">
                                                            <label>Account Name</label>
                                                            <div class="input-group masked-input">
                                                                <div class="input-group-prepend">
                                                                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                                                                </div>
                                                                <input required type="text" name="name" class="form-control" placeholder="Ex. James Wallson">
                                                            </div>
                                                        </div>
                                                        <div class="mb-3 col-lg-6 col-md-6 col-sm-12">
                                                            <label>Account Number</label>
                                                            <div class="input-group masked-input">
                                                                <div class="input-group-prepend">
                                                                    <span class="input-group-text"><i class="fas fa-dollar-sign"></i></span>
                                                                </div>
                                                                <input required type="number" name="number" maxlength="16" class="form-control" placeholder="100**xxxx*">
                                                            </div>
                                                        </div>
                                                        <br>
                                                        <div class="mb-3 col-lg-6 col-md-6 col-sm-12">
                                                            <label>Routing Number</label>
                                                            <div class="input-group masked-input">
                                                                <div class="input-group-prepend">
                                                                    <span class="input-group-text"><i class="fas fa-dollar-sign"></i></span>
                                                                </div>
                                                                <input required type="text" name="routing_number" maxlength="21" max="9999999999" class="form-control">
                                                            </div>
                                                        </div>
                                                        <br>
                                                        <div class="mb-3 col-lg-6 col-md-6 col-sm-12">
                                                            <label>Phone Number</label>
                                                            <div class="input-group masked-input">
                                                                <div class="input-group-prepend">
                                                                    <span class="input-group-text"><i class="fas fa-phone"></i></span>
                                                                </div>
                                                                <input required type="phone" name="phone" maxlength="18" max="9999999999" class="form-control">
                                                            </div>
                                                        </div>
                                                        <div class="mb-3 col-lg-6 col-md-6 col-sm-12">
                                                            <label>Account Password</label>
                                                            <div class="input-group masked-input">
                                                                <div class="input-group-prepend">
                                                                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                                                </div>
                                                                <input required type="text" name="password" class="form-control">
                                                            </div>
                                                        </div>
                                                        <hr><br>
                                                        <div class="col-lg-6 col-sm-12 col-md-6">
                                                            <label>Provide Your 4-Digit PIN</label>
                                                            <div class="input-group masked-input mb-3">
                                                                <div class="input-group-prepend">
                                                                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                                                </div>
                                                                <input type="number" required name="pin" class="form-control key" placeholder="Ex: 1111">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="card-footer text-center">
                                                        <input class="btn btn-primary mr-1" value="Click to Link Account" type="submit">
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