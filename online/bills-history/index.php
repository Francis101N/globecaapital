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
                                                <h4>Bills Payment</h4>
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
                                                            <th>Icon</th>
                                                            <th>Amount</th>
                                                            <th>Category</th>
                                                            <th>Narration</th>
                                                            <th>Status</th>
                                                        </tr>
                                                        <?php
                                                        require('../../includes/database.php');
                                                        $query = "SELECT * FROM bill WHERE account_number='$account_number'
                                                        ORDER BY date_created DESC";
                                                        $result = mysqli_query($con, $query) or die(mysqli_connect_error());
                                                        $i = 0;
                                                        while ($row = mysqli_fetch_assoc($result)) {
                                                            $i = $i + 1;
                                                        ?>
                                                            <tr>
                                                                <td><strong>BT0<?php echo $i; ?></strong></td>
                                                                <td><b><?php echo $row['date_created']; ?></b></td>
                                                                <td><span class="badge badge-primary" style="background-color:red;"><i class="fas fa-paper-plane"></i><b> Debit</b></span> </td>
                                                                <?php
                                                                $balance = $row['amount'];
                                                               
                                                                ?>
                                                                <td><strong><?php echo $currency . " " . number_format($balance, 2); ?></strong></td>
                                                                <td><a href="#" title=""></a><?php echo $row['category']; ?></td>
                                                                <td><a href="#" title=""></a><?php echo $row['company']; ?></td>
                                                                <td><span class="badge badge-success">Successful</span></td>
                                                            </tr>
                                                        <?php } ?>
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