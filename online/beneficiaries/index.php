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
                            <div class="row row-deck">
                                <div style="margin:auto" class="col-sm-12 col-lg-10">
                                    <div class="card">
                                        <div class="card-header">
                                            <h4>Beneficiaries Linked to This Account</h4>
                                            <div class="card-header-action">
                                                <a href="../add-beneficiaries" class="btn btn-success">Add A Beneficiary <i class="fas fa-user-plus"></i></a>
                                            </div>
                                        </div>
                                        <div class="card-body p-0">
                                            <div class="table-responsive table-invoice">
                                                <table class="table table-striped">
                                                    <tr>
                                                        <th>#</th>
                                                        <th>Name</th>
                                                        <th>Bank</th>
                                                        <th>Account Number</th>
                                                        <th>Status</th>
                                                    </tr>
                                                    <?php
                                                    require('../../includes/database.php');
                                                    $query = "SELECT * FROM beneficiaries WHERE email='$email'";
                                                    $result = mysqli_query($con, $query) or die(mysqli_connect_error());
                                                    $i = 0;
                                                    while ($row = mysqli_fetch_assoc($result)) {
                                                        $i = $i + 1;
                                                    ?>
                                                        <tr>
                                                            <td><a href="#"><?php echo 'BEN' . "" . $i  ?> </a></td>
                                                            <td><?php echo $row['name']; ?></td>
                                                            <td>
                                                                <a href="#" class="btn btn-success"><?php echo $row['bank']; ?></a>
                                                            </td>
                                                            <td>
                                                                <a href="#" class="btn btn-lg btn-primary"><b><?php echo $row['number']; ?></b></a>
                                                            </td>
                                                            <td>
                                                                <div class="badge badge-success">Active</div>
                                                            </td>

                                                        </tr>
                                                    <?php } ?>
                                                    </tr>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                    </div>
                </div>

            <?php
            include('../included/footer.php');
        }
    }
            ?>