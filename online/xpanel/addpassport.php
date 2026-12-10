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
            include('left-sidebar.php');
            include('settings&pops.php');
            ?>

            <?php
            require('includes/database.php');
            $user = $_GET['user'];
            $sql = "SELECT * FROM accounts where email = '$user'";
            $cons_list = mysqli_query($con, $sql) or die(mysqli_connect_error());
            if ($row = mysqli_fetch_assoc($cons_list)) {

            ?>
                <section class="content">
                    <div class="body_scroll">
                        <div class="block-header">
                            <div class="row">
                                <div class="col-lg-7 col-md-6 col-sm-12">
                                    <h2>Profile</h2>
                                    <ul class="breadcrumb">
                                        <li class="breadcrumb-item"><a href="dashboard.php"><i class="zmdi zmdi-home"></i> Online Bank</a></li>
                                        <li class="breadcrumb-item">Pages</li>
                                        <li class="breadcrumb-item active">Profile</li>
                                    </ul>
                                    <button style="background:red;" class="btn btn-icon mobile_menu" type="button"><i class="zmdi zmdi-sort-amount-desc"></i></button>
                                </div>
                                <div class="col-lg-5 col-md-6 col-sm-12">
                                    <button style="background:red;" class="btn btn-icon float-right right_icon_toggle_btn" type="button"><i class="zmdi zmdi-arrow-right"></i></button>
                                </div>
                            </div>
                        </div>
                        <div class="container-fluid">
                            <div class="row">
                                <div style="margin:auto;" class="col-lg-6 col-sm-12 col-md-6">
                                    <div class="card mcard_3">
                                        <div class="body">
                                            <form action="../bank-manager.php?action=add-pic" enctype="multipart/form-data" method="post">
                                                <a href="profile.php"><img class="rounded-circle shadow " alt="profile-image" <?php if ($row['passport'] != 0) { ?> src="upload/picture/<?php echo $row['passport'] ?>">
                                                <?php } else { ?> src='user.jpg'>
                                                <?php } ?>
                                                </a>
                                                <h4 class="m-t-10"><?php echo $row['fname'] . " " . $row['mname'] . " " . $row['lname']; ?></h4>
                                                <div class="col-12 m-t-10">
                                                    <ul class="social-links list-unstyled">
                                                        <input class="form-control " type="file" name="image">
                                                    </ul>
                                                    <ul class="social-links list-unstyled">
                                                        <input type="hidden" value="<?php echo $row['email'] ?>" name="email">
                                                        <input style="background-color:green;" class="btn " type="submit" value="Upload">
                                                    </ul>
                                                </div>
                                            </form>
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