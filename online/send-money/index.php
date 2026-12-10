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

        if (isset($_SESSION['transfer_error']) != "") {
            $transfer_error = $_SESSION['transfer_error'];
        } else {
            $transfer_error = "";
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
                            <div class="">
                                <?php
                                if ($transfer_error != '') {
                                ?>
                                    <div class="alert alert-warning alert-dismissible fade show" role="alert">
                                        <strong><?php echo $transfer_error ?></strong>
                                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                <?php } ?>
                                <div class="row row-deck">
                                    <div style="margin:auto;" class="col-12 col-md-6 col-lg-6">
                                        <div class="card">
                                            <div class="card-header">
                                                <h4>Local Transfer</h4>
                                                <a href="local-transfer.php" class="btn btn-warning mr-1" value="Place Transfer" type="submit">Continue</a>
                                            </div>
                                            <div class="card-body">
                                                <p>
                                                    Send money locally to banks within the United States.
                                                    Local transfer goes through a nation's domestic payment gateway to destinated bank or account
                                                </p>
                                                <!-- <div class="card-footer">
                                                    <a href="local-transfer.php">
                                                        <img width="400" src="../banner-right.jpg" alt="" srcset="">
                                                    </a>
                                                </div> -->
                                            </div>
                                        </div>
                                    </div>
                                    <div style="margin:auto;" class="col-sm-12col-12 col-md-6 col-lg-6">
                                        <div class="card">
                                            <div class="card-header">
                                                <h4>International Wire Transfer</h4>
                                                <a href="international.php" class="btn btn-success mr-1" value="Place Transfer" type="submit">Continue</a>
                                            </div>
                                            <div class="card-body">
                                                <p>
                                                    A wire transfer is an electronic transfer of funds across a network administered by hundreds of banks around the world.
                                                </p>
                                                <!-- <div class="card-footer">
                                                    <a href="international.php">
                                                        <img width="380" src="../international-transfer.jpg" alt="" srcset="">
                                                    </a>
                                                </div> -->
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