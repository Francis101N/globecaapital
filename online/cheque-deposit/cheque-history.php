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
                                    <div class="col-12">
                                        <div class="card">
                                            <div class="card-header">
                                                <h4 class="card-title">Cheque Deposit History</h4>
                                            </div>
                                            <div class="table-responsive">
                                                <table class="table table-hover-animation">
                                                    <thead>
                                                        <tr>
                                                            <th>#</th>
                                                            <th>Date</th>
                                                            <th>Amount</th>
                                                            <th>Bank Name</th>
                                                            <th>Status</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php
                                                        require('../../includes/database.php');
                                                        $query = "SELECT * FROM cheque_deposit WHERE account_number='$account_number'
                                                            ORDER BY date_created DESC";
                                                        $result = mysqli_query($con, $query) or die(mysqli_connect_error());
                                                        $i = 0;
                                                        while ($row = mysqli_fetch_assoc($result)) {
                                                            $i = $i + 1;
                                                        ?>
                                                            <tr>
                                                                <td><b><?php echo 'CQD' . "" . $i ?></b> </td>
                                                                <td><?php echo $row['date_created']; ?></td>
                                                                <td>
                                                                    <?php
                                                                    $balance = $row['amount'];
                                                                    setlocale(LC_MONETARY, 'en_US');
                                                                    $balance_new =  money_format('%i', $balance) . "\n";
                                                                    $balance_amount = substr("$balance_new", 3)
                                                                    ?>
                                                                    <span class=""><?php echo $currency . " " . $balance_amount; ?></span>
                                                                </td>
                                                                <td><?php echo $row['bank_name']; ?></td>
                                                                <td>
                                                                    <?php
                                                                    $status = $row['status'];

                                                                    if ($status == 0) {
                                                                    ?>
                                                                        <span class="badge badge-primary badge-light-primary mr-1">Cheque Declined</span>
                                                                    <?php } elseif ($status == 1) { ?>
                                                                        <span class="badge badge-success badge-light-success mr-1">Cheque Deposit Successful</span>
                                                                    <?php } else { ?>
                                                                        <span class="badge badge-warning badge-light-warning mr-1">Pending</span>
                                                                    <?php } ?>
                                                                </td>
                                                            </tr>
                                                        <?php } ?>
                                                    </tbody>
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