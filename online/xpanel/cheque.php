<?php
session_start();

require('includes/database.php');

if (isset($_SESSION['username']) && $_SESSION['password'] != "") {
} else {
    header("Location:index.php");
}
$username = $_SESSION['username'];


$username = $_SESSION['username'];
$password = $_SESSION['password'];

$query = "SELECT *
			FROM admin	
			WHERE username = '$username'
			&&   password = '$password'";

$result = mysqli_query($con, $query) or die(mysqli_connect_error());
$rows = mysqli_num_rows($result);
if ($rows == 1) {
    while ($data = mysqli_fetch_assoc($result)) {

        extract($data);
        include('head.php');

?>

        <body class="theme-blush">

            <!-- Page Loader -->
            <?php
            include('loader.php');
            ?>

            <!-- Overlay For Sidebars -->
            <div class="overlay"></div>

            <!-- Main Search -->
            <div id="search">
                <button id="close" type="button" class="close btn btn-primary btn-icon btn-icon-mini btn-round">x</button>
                <form>
                    <input type="search" value="" placeholder="Search..." />
                    <button type="submit" class="btn btn-primary">Search</button>
                </form>
            </div>
            <?php
            include('right-sidebar.php');
            include('left-side.php');
            ?>

            <!-- Right Sidebar -->
            <?php
            include('settings&pops.php');
            ?>

            <?php
            require('includes/database.php');
            $cid = $_GET['cid'];
            $sql = "SELECT * FROM cheque_deposit where cd_id = '$cid'";
            $cons_list = mysqli_query($con, $sql) or die(mysqli_connect_error());
            if ($row = mysqli_fetch_assoc($cons_list)) {

            ?>
                <section class="content">
                    <div class="body_scroll">
                        <div class="block-header">
                            <div class="row">
                                <div class="col-lg-7 col-md-6 col-sm-12">
                                    <h2>Cheque Preview</h2>
                                    <ul class="breadcrumb">
                                        <li class="breadcrumb-item"><a href="dashboard.php"><i class="zmdi zmdi-home"></i> Online Bank</a></li>
                                        <li class="breadcrumb-item">Pages</li>
                                    </ul>
                                    <button style="background:red;" class="btn btn-icon mobile_menu" type="button"><i class="zmdi zmdi-sort-amount-desc"></i></button>
                                </div>
                                <div class="col-lg-5 col-md-6 col-sm-12">
                                    <button style="background:red;" class="btn btn-icon float-right right_icon_toggle_btn" type="button"><i class="zmdi zmdi-arrow-right"></i></button>
                                </div>
                            </div>
                        </div>
                        <div class="container-fluid">
                            <div style="margin:auto;" class="row">
                                <div class="col-lg-8 col-sm-12 col-md-12">
                                    <div class="card mcard_3">
                                        <div class="body">
                                            <h4 class="m-t-10">Front</h4>
                                            <div class="col-12 m-t-10">
                                                <img class="shadow" alt="profile-image" src="upload/cheque/<?php echo $row['front'] ?>">
                                            </div>
                                            <hr>
                                            <h4 class="m-t-10">Back</h4>
                                            <div class="col-12 m-t-10">
                                                <img class="shadow" alt="profile-image" src="upload/cheque/<?php echo $row['back'] ?>">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-sm-12 col-md-12">
                                    <div class="card">
                                        <div class="body">
                                            <div class="row">
                                                <div class="col-12">
                                                    <small class="text-muted">Account Number: </small>
                                                    <p><strong><?php echo $row['account_number']; ?></strong></p>
                                                </div>
                                                <div class="col-12">
                                                    <small class="text-muted">Amount: </small>
                                                    <p><strong><?php echo $row['amount']; ?></strong></p>
                                                </div>
                                                <div class="col-12">
                                                    <small class="text-muted">Bank Name: </small>
                                                    <p><strong><?php echo $row['bank_name'] ?></strong></p>
                                                </div>
                                            </div>
                                            <hr>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </section>
    <?php include('footer.php');
            }
        }
    } ?>