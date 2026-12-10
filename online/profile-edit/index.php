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
                            </div>
                            <div class="row row-deck">
                                <div style="margin:auto" class="col-sm-12 col-md-12 col-lg-8">
                                    <div class="card">
                                        <form method="post" action="../bank-manager.php?action=acc-update" class="needs-validation" novalidate="">
                                            <div class="card-header">
                                                <h4>Update Account Information</h4>
                                            </div>
                                            <div class="card-body">
                                                <div class="row">
                                                    <div class="form-group col-md-6 col-12">
                                                        <label>Phone Number</label>
                                                        <input type="phone" name="phone" class="form-control" value="<?php echo $phone ?>" required="">
                                                        <div class="invalid-feedback">Please fill in the first name</div>
                                                    </div>
                                                    <div class="form-group col-md-6 col-12">
                                                        <label>Address </label>
                                                        <input type="text" class="form-control" name="address" value="<?php echo $address ?>" required="">
                                                        <div class="invalid-feedback">Please fill in the last name</div>
                                                    </div>
                                                    <div class="form-group col-md-6 col-12">
                                                        <label>State/ Province</label>
                                                        <input type="text" class="form-control" name="state" value="<?php echo $state ?>" required="">
                                                        <div class="invalid-feedback">Please fill in the first name</div>
                                                    </div>
                                                    <div class="form-group col-md-6 col-12">
                                                        <label>SSN - State Security Number </label>
                                                        <input type="text" class="form-control" value="<?php echo $ssn ?>" required="">
                                                        <div class="invalid-feedback">Please fill in the last name</div>
                                                        <input type="hidden" name="email" value="<?php echo $email ?>">
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="form-group mb-0 col-12">
                                                        <div class="custom-control custom-checkbox">
                                                            <input type="checkbox" name="remember" class="custom-control-input" id="newsletter">
                                                            <label class="custom-control-label" for="newsletter">Subscribe to newsletter</label>
                                                            <div class="text-muted form-text">You will get new information about products, offers and promotions</div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="card-footer text-center">
                                                <button type="submit" class="btn btn-primary"><i class="fas fa-cog"></i> Update Account Information</button>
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