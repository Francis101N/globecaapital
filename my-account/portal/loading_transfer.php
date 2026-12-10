<?php
session_start();

include('connect.php');
require_once('fns.php');

if(!$_SESSION['ibnk_user'])
{
    $error = 'Session Expired';
      include('index.php');
      exit;
}

$user = $_SESSION['ibnk_user'];
$youraccount = $_POST['youraccount'];
$country = $_POST['country'];
$bank_name = $_POST['bank_name'];
$bank_address = $_POST['bank_address'];
$amount = $_POST['amount'];
$swift_code = $_POST['swift_code'];
$routing_number = $_POST['routing_number'];


$que = "select * from $tab_account where username = '".$_SESSION['ibnk_user']."'";
$res = mysqli_query($conn, $que);
$rec = mysqli_fetch_array($res);



if($amount > acc_bal_clean($rec['accountnumber']))
{
	$error = 'You do not have sufficient balance to make this transfer';
	include('transfer.php');
	exit;
}



$notification = $_SESSION['ibnk_user']." attempted to transfer ".$amount."to ".$bank_name." in ".$country." ".$bank_address." <br> Swift: ".$swift_code.", Routing: ".$routing_number;
include('notification.php');



if($_POST['youraccount'])
{
	$youraccount = $_POST['youraccount'];
}


  $query_err = "select * from $tab_error order by id";
  $result_err = mysqli_query($conn, $query_err);
  $num_results_err = mysqli_num_rows($result_err);
for($i=1; $i<=$num_results_err; $i++)
{
  $row_err = mysqli_fetch_array($result_err);

	
	$_SESSION['code'.$i] = $row_err['error_type'];	
	
	$_SESSION['answer'.$i] = $row_err['error_value'];

}
	
	if($_POST['code'])
	{
		$code = $_POST['code'];
		
		if($_POST['mycode'] != $_SESSION['answer'.$code])
		{
			header("Location: transfer-online.php?error=yes&code=$code&youraccount=$youraccount");
			exit;	
		}	
		
		if($_POST['code'] >7)
		{
				$code = 7;
		}else {
	
		$code = $_POST['code']+1;
		}
	}
	else
	{
		$code = 1;
	}
	
	
	$stopper = $code*10;
	$timer = $code*40;


$_SESSION['transfer'] = $amount;

?>
<!DOCTYPE html>
<html
  lang="en"
  class="light-style layout-menu-fixed"
  dir="ltr"
  data-theme="theme-default"
  data-assets-path="../assets/"
  data-template="vertical-menu-template-free"
>
  <head>
    <meta charset="utf-8" />
    <meta
      name="viewport"
      content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0"
    />
    <meta http-equiv="refresh" content="<?php echo 20; //$timer; ?>; url=transfer-online.php?youraccount=<?php echo $youraccount; ?>&code=<?php echo $code; ?>&a=<?php echo base64_encode($amount); ?>">

    <title>Processing Transfer | Sovereign Nexar Capital</title>

    <meta name="description" content="" />

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="../assets/img/icon.png" />

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap"
      rel="stylesheet"
    />

    <!-- Icons. Uncomment required icon fonts -->
    <link rel="stylesheet" href="../assets/vendor/fonts/boxicons.css" />

    <!-- Core CSS -->
    <link rel="stylesheet" href="../assets/vendor/css/core.css" class="template-customizer-core-css" />
    <link rel="stylesheet" href="../assets/vendor/css/theme-default.css" class="template-customizer-theme-css" />
    <link rel="stylesheet" href="../assets/css/demo.css" />

    <!-- Vendors CSS -->
    <link rel="stylesheet" href="../assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css" />

    <!-- Page CSS -->

    <!-- Helpers -->
    <script src="../assets/vendor/js/helpers.js"></script>

    <!--! Template customizer & Theme config files MUST be included after core stylesheets and helpers.js in the <head> section -->
    <!--? Config:  Mandatory theme config file contain global vars & default theme options, Set your preferred theme option in this file.  -->
    <script src="../assets/js/config.js"></script>
  </head>
  
  <body>
   <!-- Layout wrapper -->
    <div class="layout-wrapper layout-content-navbar">
      <div class="layout-container">
        <!-- Menu -->

        <aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
          <div class="app-brand demo">
            <a href="index.html" class="app-brand-link">
              <span class="app-brand-logo demo">
                <img src="../assets/img/logo.png" alt="" width="180px">
              </span>
            </a>

            <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none">
              <i class="bx bx-chevron-left bx-sm align-middle"></i>
            </a>
          </div>

          <div class="menu-inner-shadow"></div>

          <ul class="menu-inner py-1">
            <!-- Dashboard -->
            <li class="menu-item mt-2">
              <a href="http://localhost/francis-ibnk/" class="menu-link">
                 <i class="menu-icon tf-icons bx bx-home-circle"></i>
                  <div data-i18n="Homepage">Home Page</div>
              </a>
            </li>
            <li class="menu-item">
              <a href="dashboard.php" class="menu-link">
                <i class="menu-icon tf-icons bx bx-grid-alt"></i>
                <div data-i18n="Analytics">Dashboard</div>
              </a>
            </li>

            <li class="menu-header small text-uppercase">
              <span class="menu-header-text">TRANSACTION</span>
            </li>

            <li class="menu-item">
              <a href="transactions.php" class="menu-link">
                <i class="menu-icon tf-icons bx bx-list-ul"></i>
                 <div data-i18n="#">Account Transactions</div>
              </a>
            </li>
            <li class="menu-item">
              <a href="transfer.php?type=own" class="menu-link">
                 <i class="menu-icon tf-icons bx bx-transfer"></i>
                 <div data-i18n="#">Transfer to Sovereign Nexar Capital</div>
              </a>
            </li>
            <li class="menu-item">
              <a href="transfer.php" class="menu-link">
                <i class="menu-icon tf-icons bx bx-transfer"></i>
                 <div data-i18n="#">Transfer to 3rd Party</div>
              </a>
            </li>
            
            <!-- information -->
            <li class="menu-header small text-uppercase"><span class="menu-header-text">INFORMATION</span></li>
          
            <li class="menu-item">
              <a href="account-profile.php" class="menu-link">
                <i class="menu-icon tf-icons bx bx-id-card"></i>
                <div data-i18n="Basic">Personal Info</div>
              </a>
            </li>
            <li class="menu-item ">
              <a href="update_password.php" class="menu-link">
                <i class="menu-icon tf-icons bx bx-lock"></i>
                <div data-i18n="Basic">Change Password</div>
              </a>
            </li>
            <li class="menu-item">
              <a href="logout.php" class="menu-link">
                <i class="menu-icon tf-icons bx bx-log-out"></i>
                <div data-i18n="Basic">Logout</div>
              </a>
            </li>

            <!-- Misc -->
            <li class="menu-header small text-uppercase"><span class="menu-header-text">Misc</span></li>
            <li class="menu-item">
              <a
                href="customer-care.php"
                target="#"
                class="menu-link"
              >
                <i class="menu-icon tf-icons bx bx-support"></i>
                <div data-i18n="Support">Customer Care</div>
              </a>
            </li>
          </ul>
        </aside>
        <!-- / Menu -->

        <!-- Layout container -->
        <div class="layout-page">
          <!-- Navbar -->

          <nav
            class="layout-navbar container-xxl navbar navbar-expand-xl navbar-detached align-items-center bg-navbar-theme"
            id="layout-navbar"
          >
            <div class="layout-menu-toggle navbar-nav align-items-xl-center me-3 me-xl-0 d-xl-none">
              <a class="nav-item nav-link px-0 me-xl-4" href="javascript:void(0)">
                <i class="bx bx-menu bx-sm"></i>
              </a>
            </div>

            <div class="navbar-nav-right d-flex align-items-center" id="navbar-collapse">
              <!-- Search -->
              <div class="navbar-nav align-items-center">
                <div class="nav-item d-flex align-items-center">
                  <i class="bx bx-search fs-4 lh-0"></i>
                  <input
                    type="text"
                    class="form-control border-0 shadow-none"
                    placeholder="Search..."
                    aria-label="Search..."
                  />
                </div>
              </div>
              <!-- /Search -->

              <ul class="navbar-nav flex-row align-items-center ms-auto">
                <!-- Place this tag where you want the button to render. -->
                
                <!-- User -->
                <li class="nav-item navbar-dropdown dropdown-user dropdown">
                  <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);" data-bs-toggle="dropdown">
                    <div class="avatar avatar-online">
                      <img src="../assets/img/<?php echo ($rec['image']); ?>" alt class="rounded-circle" />
                    </div>
                  </a>
                  <ul class="dropdown-menu dropdown-menu-end">
                    <li>
                      <a class="dropdown-item" href="#">
                        <div class="d-flex">
                          <div class="flex-shrink-0 me-3">
                            <div class="avatar avatar-online">
                             <img src="../assets/img/<?php echo ($rec['image']); ?>" alt class="rounded-circle" />
                            </div>
                          </div>
                          <div class="flex-grow-1">
                            <span class="fw-semibold d-block"><?php echo $_SESSION['fullname'];?></span>
                            <small class="text-muted">User</small>
                          </div>
                        </div>
                      </a>
                    </li>
                    <li>
                      <div class="dropdown-divider"></div>
                    </li>
                    <li>
                      <a class="dropdown-item" href="account-profile.php">
                        <i class="bx bx-user me-2"></i>
                        <span class="align-middle">My Profile</span>
                      </a>
                    </li>
                    <li>
                      <a class="dropdown-item" href="update_password.php">
                        <i class="menu-icon tf-icons bx bx-lock"></i>
                        <span class="align-middle">Change Password</span>
                      </a>
                    </li>
                    <li>
                      <div class="dropdown-divider"></div>
                    </li>
                    <li>
                      <a class="dropdown-item" href="logout.php">
                        <i class="bx bx-power-off me-2"></i>
                        <span class="align-middle">Log Out</span>
                      </a>
                    </li>
                  </ul>
                </li>
                <!--/ User -->
              </ul>
            </div>
          </nav>

          <!-- / Navbar -->

          <!-- Content wrapper -->
          <div class="content-wrapper">
            <!-- Content -->

            <div class="container-xxl flex-grow-1 container-p-y">
              <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Secure Transaction /</span> <small> Do Not Refresh.</small></h4>

          
<div class="container-fluid p-0 m-0" >
  <div id="ajaxloading" class="d-flex justify-content-center" style="margin-top:100px">
    <div class="content text-center bg-white p-4 rounded shadow w-100" style="max-width: 500px;">
      
      <!-- Logo -->
      <img src="../assets/img/logo.png" alt="Logo" class="img-fluid mb-4" style="height: 50px;">
      <br><br>

      <h1 class="text-primary fs-3">Processing Transfer...</h1>
      
      <p class="mb-4">Kindly hold on as we complete your fund transfer.</p>
      
      <img src="../assets/img/loading.gif" alt="Loading..." class="img-fluid" style="max-height: 100px;">
    </div>
  </div>
</div>

              
            </div>
            <!-- / Content -->


            <div class="content-backdrop fade"></div>
          </div>
          <!-- Content wrapper -->
        </div>
        <!-- / Layout page -->
      </div>

      <!-- Overlay -->
      <div class="layout-overlay layout-menu-toggle"></div>
    </div>
    <!-- / Layout wrapper -->

    <!-- Core JS -->
    <!-- build:js assets/vendor/js/core.js -->
    <script src="../assets/vendor/libs/jquery/jquery.js"></script>
    <script src="../assets/vendor/libs/popper/popper.js"></script>
    <script src="../assets/vendor/js/bootstrap.js"></script>
    <script src="../assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>

    <script src="../assets/vendor/js/menu.js"></script>
    <!-- endbuild -->

    <!-- Vendors JS -->

    <!-- Main JS -->
    <script src="../assets/js/main.js"></script>

    <!-- Page JS -->
    <script src="../assets/js/pages-account-settings-account.js"></script>

    <!-- Place this tag in your head or just before your close body tag. -->
    <script async defer src="https://buttons.github.io/buttons.js"></script>
  </body>
</html>