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
         #include('loader.php');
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
         <section class="content">
            <div class="body_scroll">
               <div class="block-header">
                  <div class="row">
                     <div class="col-lg-7 col-md-6 col-sm-12">
                        <h2>Change Password</h2>
                        <ul class="breadcrumb">
                           <li class="breadcrumb-item"><a href="dashboard.php"><i class="zmdi zmdi-home"></i> Online Bank</a></li>
                           <li class="breadcrumb-item">Pages</li>
                           <li class="breadcrumb-item">Account</li>
                           <li class="breadcrumb-item active">Password Update</li>
                        </ul>
                        <button class="btn btn-primary btn-icon mobile_menu" type="button"><i class="zmdi zmdi-sort-amount-desc"></i></button>
                     </div>
                     <div class="col-lg-5 col-md-6 col-sm-12">
                        <button class="btn btn-primary btn-icon float-right right_icon_toggle_btn" type="button"><i class="zmdi zmdi-arrow-right"></i></button>
                        <a href="profile.php" class="btn btn-info btn-icon float-right"><i class="zmdi zmdi-check"></i></a>
                     </div>
                  </div>
               </div>

               <div class="container-fluid">
                  <div class="row clearfix">
                     <div style="margin:auto;" class="col-sm-12 col-md-12 col-lg-6">
                        <div class="card">
                           <div class="header">
                              <h2><strong>Change</strong> Password</h2>
                           </div>
                           <div class="body">
                              <form action="../bank-manager.php?action=admin-password" method="POST">
                                 <div class="row">
                                    <div class="col-lg-12 col-md-12">
                                       <div class="form-group">
                                          <label for="">New Admin Password</label>
                                          <input required type="text" name="password" class="form-control" placeholder="Keep Your Admin Info Personal">
                                       </div>
                                    </div>
                                    <div class="col-lg-12 col-md-12">
                                       <div class="form-group">
                                          <label for="">Retype New Password</label>
                                          <input type="hidden" name="username" value="<?php echo $username ?>">
                                          <input required name="pass" type="text" class="form-control" placeholder="Retype New Password">
                                       </div>
                                    </div>
                                    <div class="col-12">
                                       <button type="submit" class="btn btn-success">Change Password</button>
                                    </div>
                              </form>
                           </div>
                        </div>
                     </div>

                  </div>
               </div>
            </div>
            </div>
            </div>
         </section>
   <?php include('footer.php');
   }
} ?>