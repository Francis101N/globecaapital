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
                                #include('../included/user-pan.php');
                                ?>
                                <div class="row row-deck">
                                    <div class="col-12 col-md-12 col-lg-4">
                                        <div class="card profile-widget">
                                            <div class="profile-widget-header">
                                                <img alt="image" class="rounded-circle profile-widget-picture" <?php if ($passport != "") { ?> src="../xpanel/upload/picture/<?php echo $passport ?>"> <?php } else { ?> src='../xpanel/user.jpg'>
                                            <?php } ?></a>
                                            </div>
                                            <div class="profile-widget-description">
                                                <div class="profile-widget-name"><?php echo $fname . " " . $lname ?> <div class="text-muted d-inline font-weight-normal">
                                                        <div class="slash"></div> <small><?php echo $acc_type ?> </small>
                                                    </div>
                                                    <hr>
                                                </div>
                                                <div class="profile-widget-name"><?php echo $address . ', ' . $state . ", " . $country ?> <div class="text-muted d-inline font-weight-normal"></div>
                                                </div>
                                                <hr>

                                                <div class="card-footer text-center">
                                                    <a href="../passport/" class="btn btn-primary mr-1" value="View Profile"> <i class="fas fa-smile"></i> Update Profile Picture</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-12 col-md-12 col-lg-8">
                                        <div class="card">
                                            <form method="post" class="needs-validation" novalidate="">
                                                <div class="card-header">
                                                    <h4>Your Account Information</h4>
                                                </div>
                                                <div class="card-body">
                                                    <div class="row">
                                                        <div class="form-group col-md-6 col-12">
                                                            <label>Account Number</label>
                                                            <input type="text" readonly class="form-control" value="<?php echo $account_number ?>" required="">
                                                            <div class="invalid-feedback">Please fill in the first name</div>
                                                        </div>
                                                        <div class="form-group col-md-6 col-12">
                                                            <label>Account Type </label>
                                                            <input readonly type="text" class="form-control" value="<?php echo $acc_type ?>" required="">
                                                            <div class="invalid-feedback">Please fill in the last name</div>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="form-group col-md-7 col-12">
                                                            <label>Email</label>
                                                            <input readonly type="email" class="form-control" value="<?php echo $email ?>" required="">
                                                            <div class="invalid-feedback">Please fill in the email</div>
                                                        </div>
                                                        <div class="form-group col-md-5 col-12">
                                                            <label>Phone</label>
                                                            <input readonly type="tel" class="form-control" value="<?php echo $phone ?>">
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="form-group col-md-7 col-12">
                                                            <label>SSN</label>
                                                            <input readonly type="email" class="form-control" value="<?php echo $ssn ?>" required="">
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
                                                <div class="card-footer text-right">
                                                    <a href="../profile-edit/" class="btn btn-primary"><i class="fas fa-cog"></i> Update Account Information</a>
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