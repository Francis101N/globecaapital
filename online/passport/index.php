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
                                <div style="margin:auto;" class="col-12 col-md-12 col-lg-6">
                                    <div class="card profile-widget">
                                        <div class="profile-widget-header">
                                            <img alt="image" class="rounded-circle profile-widget-picture" <?php if ($passport != "") { ?> src="../xpanel/upload/picture/<?php echo $passport ?>"> <?php } else { ?> src='../xpanel/user.jpg'>
                                        <?php } ?></a>
                                        </div>
                                        <div class="profile-widget-description">
                                            <div class="profile-widget-name"><?php echo $fname . " " . $lname ?> <div class="text-muted d-inline font-weight-normal">
                                                    <div class="slash"></div> Account Holder
                                                </div>
                                                <hr>
                                            </div>
                                            <div class="profile-widget-name">Please, Upload a passport photograph that clearly shows your face <div class="text-muted d-inline font-weight-normal"></div>
                                            </div>
                                            <hr>
                                            <form action="../bank-manager.php?action=add-picture" method="post" enctype="multipart/form-data">
                                                <div class="form-group">
                                                    <input required name="image" type="file" />
                                                    <input type="hidden" value="<?php echo $email ?>" name="email">
                                                </div>
                                                <div class="card-footer text-center">
                                                    <button type="submit" class="btn btn-primary mr-1" value="View Profile"> <i class="fas fa-smile"></i> Update Profile Picture</button>
                                                </div>
                                            </form>
                                        </div>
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
        <script src="../assets/modules/dropzonejs/min/dropzone.min.js"></script>

        <!-- Page Specific JS File -->
        <script src="../js/page/components-multiple-upload.js"></script>