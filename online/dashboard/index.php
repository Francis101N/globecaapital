<?php
session_start();

require('../../includes/database.php');
include("../../log.php");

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
      <!-- 
<style>
body {
  background-image: url("back-two.gif");
  background-size: cover;

}
</style>
-->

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
                        <div class="col-lg-4 col-sm-12">
                           <div class="card card-statistic-2">
                              <div class="row">
                                 <div class="col-12">
                                    <div class="card-wrap">
                                       <div class="card-header">
                                          <h4>Hello,
                                             <?php
                                              date_default_timezone_set('America/USA');
                                              $Hour = date('G');
                                              if ($Hour >= 5 && $Hour <= 11) {
                                                 echo "Good Morning";
                                              } else if ($Hour >= 12 && $Hour <= 18) {
                                                 echo "Good Afternoon";
                                              } else if ($Hour >= 19 || $Hour <= 4) {
                                                 echo "Good Evening";
                                              }
                                             ?>

                                          </h4>
                                          <h3> <b> <?php echo $fname . " " . $lname ?></b> </h3>

                                       </div>
                                    </div>
                                    <div class="card-icon shadow-primary bg-primary">
                                       <i class="fas fa-archive"></i>
                                    </div>
                                    <div class="card-wrap">
                                       <div class="card-header">
                                          <h4>Account Number </h4>
                                       </div>
                                       <div style="font-size:22px; font-family: 'Montserrat', serif" class="card-body">
                                          <?php echo $account_number; ?>
                                       </div>
                                    </div>
                                 </div>
                                  <div class="col-12">
                                    <div class="card-icon shadow-primary bg-primary">
                                       <i class="fas fa-university"></i>
                                    </div>
                                    <div class="card-wrap">
                                       <div class="card-header">
                                          <h4>Available Balance </h4>
                                       </div>
                                      
                                       <div style="font-size:22px; font-family: 'Montserrat', serif" class="card-body">
                                          <?php echo $currency . " " . number_format($balance, 2); ?>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                           </div>
                        </div>
                        <div class="col-sm-12 col-lg-8">
                           <div class="card card-statistic-2">
                              <div style="text-align:center" class="p-3">
                                 <a class="btn btn-primary" href="../send-money/international.php">International Transfer <i class="fas fa-paper-plane"></i></a>
                                 <a class="btn btn-secondary" href="../send-money/local-transfer.php">Local Transfer <i class="fas fa-credit-card"></i></a> <br> <br>
                                 <div class="card">
                                     <div class="card-stats">
                                        <div class="card-stats-title">Transaction Statistics -
                                            <div class="dropdown d-inline">
                                                <a class="font-weight-600 dropdown-toggle" data-toggle="dropdown" href="#" id="Transactions-month">Last Month</a>
                                                <ul class="dropdown-menu dropdown-menu-sm">
                                                    <li class="dropdown-title">Select Month</li>
                                                    <li><a href="#" class="dropdown-item">January</a></li>
                                                    <li><a href="#" class="dropdown-item">February</a></li>
                                                    <li><a href="#" class="dropdown-item">March</a></li>
                                                    <li><a href="#" class="dropdown-item">April</a></li>
                                                    <li><a href="#" class="dropdown-item">May</a></li>
                                                    <li><a href="#" class="dropdown-item">June</a></li>
                                                    <li><a href="#" class="dropdown-item">July</a></li>
                                                    <li><a href="#" class="dropdown-item">August</a></li>
                                                    <li><a href="#" class="dropdown-item">September</a></li>
                                                    <li><a href="#" class="dropdown-item">October</a></li>
                                                    <li><a href="#" class="dropdown-item">November</a></li>
                                                    <li><a href="#" class="dropdown-item">December</a></li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="pb-2 card-stats-items">
                                            <div class="card-stats-item">
                                                <div class="card-stats-item-count text-warning">0</div>
                                                <div class="card-stats-item-label">Pending</div>
                                            </div>
                                            <div class="card-stats-item">
                                                <div class="card-stats-item-count text-primary">02</div>
                                                <div class="card-stats-item-label">Aborted</div>
                                            </div>
                                            <div class="card-stats-item">
                                                <div class="card-stats-item-count text-success">23</div>
                                                <div class="card-stats-item-label">Completed</div>
                                            </div>
                                        </div>
                                    </div>
                                 </div>
                                 <span><img width="32%" height="32%" src="../platinum.png"></span>
                                 <span><img width="32%" height="32%" src="../visa.png"></span>
                                 <span><img width="32%" height="32%" src="../master.png"></span>
                              </div>
                           </div>
                        </div>

                        <div class="row row-deck">
                           <div class="col-12 col-md-12 col-lg-5">
                              <div class="card profile-widget">
                                 <div class="profile-widget-header">
                                    <img alt="image" width="100px" height="100px" class="rounded-circle profile-widget-picture" <?php if ($passport != "") { ?> src="../xpanel/upload/picture/<?php echo $passport ?>"> <?php } else { ?> src='../xpanel/user.jpg'>
                                 <?php } ?></a>
                                 </div>
                                 <div class="profile-widget-description">
                                    <div class="profile-widget-name"> Account Holder <div class="text-muted d-inline font-weight-normal">
                                          <div class="slash"></div> <?php echo $fname . " " . $lname ?>
                                       </div>
                                       <hr>
                                    </div>
                                    <div class="profile-widget-name"> Account Number <div class="text-muted d-inline font-weight-normal">
                                          <div class="slash"></div> <?php echo $account_number ?>
                                       </div>
                                       <hr>
                                    </div>
                                    <div class="profile-widget-name"> Account Type <div class="text-muted d-inline font-weight-normal">
                                          <div class="slash"></div> <?php echo $acc_type ?>
                                       </div>
                                       <hr>
                                    </div>
                                    <div class="profile-widget-name"><?php echo $email ?>
                                       <div class="text-muted d-inline font-weight-normal"></div>
                                    </div>
                                    <hr>
                                    <div class="card-footer text-center">
                                       <a href="../profile/" class="btn btn-primary mr-1" value="View Profile"> <i class="fas fa-smile"></i> View Profile</a>
                                    </div>
                                    <p>Financial guidance to help with navigating the new normal. | Better Money Habits® has resources to help you navigate a changing world. Navigating the continuing</p>
                                 </div>
                              </div>
                           </div>
                           <div class="col-lg-7">
                              <div class="">
                                 <div class="card-header">

                                    <p><b>Introducing <?php echo $siteName ?> Life Plan®</b> —an easy way to set and track short- and long‑term financial goals, get personalized advice when you need it most and more.</p>
                                 </div>
                                 <div class="card-body">
                                    <img width="100%" height="100%" src="../banner-right.jpg">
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