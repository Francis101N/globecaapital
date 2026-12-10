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
                                include('../included/user-pan.php');
                                ?>
                                <div class="row row-deck">
                                    <div class="col-12">
                                        <div class="card">
                                            <div class="card-header">
                                                <h4>Recent Transactions</h4>
                                                <div class="card-header-action">
                                                    <a href="#" class="btn btn-primary">View More <i class="fas fa-chevron-right"></i></a>
                                                </div>
                                            </div>
                                            <div class="card-body p-0">
                                                <div class="table-responsive table-invoice">
                                                    <table class="table table-striped">
                                                        <tr>
                                                            <th>#</th>
                                                            <th>Date</th>
                                                            <th>Type</th>
                                                            <th>Amount</th>
                                                            <th>Narration</th>
                                                            <th>Status</th>
                                                        </tr>
                                                        <?php
                                                        require('../../includes/database.php');
                                                        $query = "SELECT * FROM transactions WHERE account_number='$account_number'
                                                        ORDER BY date DESC";
                                                        $result = mysqli_query($con, $query) or die(mysqli_connect_error());
                                                        $i = 0;
                                                        while ($row = mysqli_fetch_assoc($result)) {
                                                            $i = $i + 1;
                                                        ?>
                                                            <tr>
                                                                <td><a href="#"><?php echo 'INV' . "" . $i . "" . '2HN0' ?> </a></td>
                                                                <td><?php echo $row['date']; ?></td>

                                                                <?php $type = $row['trans_type'];
                                                                if ($type == 'Debit') {
                                                                ?>
                                                                    <td><span class="badge badge-primary" style="background-color:red;"><i class="fas fa-paper-plane"></i></span> <b>Debit</b></td>
                                                                <?php } else { ?>
                                                                    <td><span class="badge badge-success"><i class="fas fa-arrow-down"></i></span> <b>Credit</b></td>
                                                                <?php } ?>

                                                                <td>
                                                                    <?php
                                                                    $balance = $row['balance'];
                                                                    ?>
                                                                    <a href="#" class="btn btn-success"><?php echo $currency . " " . number_format($balance, 2); ?></a>
                                                                </td>
                                                                <td>
                                                                    <a href="#" class="btn btn-lg btn-primary"><b><?php echo $row['narration']; ?></b></a>
                                                                </td>
                                                                <td>
                                                                    <div class="badge badge-success">Successful</div>
                                                                </td>

                                                            </tr>
                                                        <?php } ?>
                                                        </tr>
                                                    </table>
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