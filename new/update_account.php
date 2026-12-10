<?php
session_start();
require('connect.php');
require_once ('fns.php');

if (!isset($_SESSION['admin_user'])) {
    // Redirect to login page if not logged in
    header("Location: index.php");
    exit;
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Required meta tags-->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="au theme template">
    <meta name="author" content="Hau Nguyen">
    <meta name="keywords" content="au theme template">

    <!-- Title Page-->
    <title>Account Update</title>

    <!-- Fontfaces CSS-->
    <link href="css/font-face.css" rel="stylesheet" media="all">
    <link href="vendor/font-awesome-5/css/fontawesome-all.min.css" rel="stylesheet" media="all">
    <link href="vendor/font-awesome-4.7/css/font-awesome.min.css" rel="stylesheet" media="all">
    <link href="vendor/mdi-font/css/material-design-iconic-font.min.css" rel="stylesheet" media="all">

    <!-- Bootstrap CSS-->
    <link href="vendor/bootstrap-4.1/bootstrap.min.css" rel="stylesheet" media="all">

    <!-- Vendor CSS-->
    <link href="vendor/animsition/animsition.min.css" rel="stylesheet" media="all">
    <link href="vendor/bootstrap-progressbar/bootstrap-progressbar-3.3.4.min.css" rel="stylesheet" media="all">
    <link href="vendor/wow/animate.css" rel="stylesheet" media="all">
    <link href="vendor/css-hamburgers/hamburgers.min.css" rel="stylesheet" media="all">
    <link href="vendor/slick/slick.css" rel="stylesheet" media="all">
    <link href="vendor/select2/select2.min.css" rel="stylesheet" media="all">
    <link href="vendor/perfect-scrollbar/perfect-scrollbar.css" rel="stylesheet" media="all">

    <!-- Main CSS-->
    <link href="css/theme.css" rel="stylesheet" media="all">

</head>

<body class="animsition">
    <div class="page-wrapper">
        <!-- HEADER MOBILE-->
        <header class="header-mobile d-block d-lg-none">
            <div class="header-mobile__bar">
                <div class="container-fluid">
                    <div class="header-mobile-inner">
                        <a class="logo" href="index.html">
                            <img src="images/logo.png" alt="CoolAdmin" width="200px" height="30px" />
                        </a>
                        <button class="hamburger hamburger--slider" type="button">
                            <span class="hamburger-box">
                                <span class="hamburger-inner"></span>
                            </span>
                        </button>
                    </div>
                </div>
            </div>
            <nav class="navbar-mobile">
                <div class="container-fluid">
                    <ul class="navbar-mobile__list list-unstyled">
                        <li class="has-sub">
                            <a class="js-arrow" href="dashboard.php">
                                <i class="fas fa-tachometer-alt"></i>Dashboard</a>
                        </li>
                        <li>
                            <a href="chart.php">
                                <i class="fas fa-chart-bar"></i>Bank Charts</a>
                        </li>
                        <li>
                            <a href="account_holders.php">
                                <i class="fas fa-table"></i>Account Holders</a>
                        </li>
                        <li>
                            <a href="create_account.php">
                                <i class="fa fa-pencil-square-o"></i>Create Account</a>
                        </li>
                        <li>
                            <a href="update_account.php">
                                <i class="far fa-check-square"></i>Update Account</a>
                        </li>
                        <li class="has-sub">
                            <a class="js-arrow" href="#">
                                <i class="fa fa-download"></i>Backups</a>
                            <ul class="navbar-mobile-sub__list list-unstyled js-sub-list">
                                <li>
                                    <a href="export.php" target="_blank">Back up account</a>
                                </li>
                                <li>
                                    <a href="export2.php" target="_blank">Back up transactions</a>
                                </li>
                            </ul>
                        </li>
                        <li>
                            <a href="calendar.php">
                                <i class="fas fa-calendar-alt"></i>Calendar</a>
                        </li>
                    </ul>
                </div>
            </nav>
        </header>
        <!-- END HEADER MOBILE-->

        <!-- MENU SIDEBAR-->
        <aside class="menu-sidebar d-none d-lg-block">
            <div class="logo">
                <a href="#">
                    <img src="images/logo.png" alt="Cool Admin" />
                </a>
            </div>
            <div class="menu-sidebar__content js-scrollbar1">
                <nav class="navbar-sidebar">
                    <ul class="list-unstyled navbar__list">
                        <li class="has-sub">
                            <a href="dashboard.php">
                                <i class="fas fa-tachometer-alt"></i>Dashboard</a>
                        </li>
                        <li>
                            <a href="chart.php">
                                <i class="fas fa-chart-bar"></i>Bank Charts</a>
                        </li>
                        <li>
                            <a href="account_holders.php">
                                <i class="fas fa-table"></i>Account Holders</a>
                        </li>
                        <li>
                            <a href="create_account.php">
                                <i class="fa fa-pencil-square-o"></i>Create Account</a>
                        </li>
                        <li class="active">
                            <a href="update_account.php">
                                <i class="far fa-check-square"></i>Update Account</a>
                        </li>
                        <li>
                            <a class="js-arrow" href="#">
                                <i class="fa fa-download"></i>Backups</a>
                            <ul class="list-unstyled navbar__sub-list js-sub-list">
                                <li>
                                    <a href="export.php" target="_blank">Back up account</a>
                                </li>
                                <li>
                                    <a href="export2.php" target="_blank">Back up transactions</a>
                                </li>
                            </ul>
                        </li>
                        <li>
                            <a href="calendar.php">
                                <i class="fas fa-calendar-alt"></i>Calendar</a>
                        </li>
                    </ul>
                </nav>
            </div>
        </aside>
        <!-- END MENU SIDEBAR-->

        <!-- PAGE CONTAINER-->
        <div class="page-container">
            <!-- HEADER DESKTOP-->
            <header class="header-desktop">
                <div class="section__content section__content--p30">
                    <div class="container-fluid">
                        <div class="header-wrap">
                            <form class="form-header" action="" method="POST">
                                <input class="au-input au-input--xl" type="text" name="search"
                                    placeholder="Search for datas &amp; reports..." />
                                <button class="au-btn--submit bg-danger" type="submit">
                                    <i class="zmdi zmdi-search"></i>
                                </button>
                            </form>
                            <div class="header-button">
                                <div class="noti-wrap">
                                    <div class="noti__item js-item-menu">
                                        <i class="zmdi zmdi-comment-more"></i>
                                        <span class="quantity">1</span>
                                        <div class="mess-dropdown js-dropdown">
                                            <div class="mess__title">
                                                <p>You have 2 news message</p>
                                            </div>
                                            <div class="mess__item">
                                                <div class="image img-cir img-40">
                                                    <img src="images/icon/avatar-06.jpg" alt="Michelle Moreno" />
                                                </div>
                                                <div class="content">
                                                    <h6>Michelle Moreno</h6>
                                                    <p>Have sent a photo</p>
                                                    <span class="time">3 min ago</span>
                                                </div>
                                            </div>
                                            <div class="mess__item">
                                                <div class="image img-cir img-40">
                                                    <img src="images/icon/avatar-04.jpg" alt="Diane Myers" />
                                                </div>
                                                <div class="content">
                                                    <h6>Diane Myers</h6>
                                                    <p>You are now connected on message</p>
                                                    <span class="time">Yesterday</span>
                                                </div>
                                            </div>
                                            <div class="mess__footer">
                                                <a href="#">View all messages</a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="noti__item js-item-menu">
                                        <i class="zmdi zmdi-email"></i>
                                        <span class="quantity">1</span>
                                        <div class="email-dropdown js-dropdown">
                                            <div class="email__title">
                                                <p>You have 3 New Emails</p>
                                            </div>
                                            <div class="email__item">
                                                <div class="image img-cir img-40">
                                                    <img src="images/icon/avatar-06.jpg" alt="Cynthia Harvey" />
                                                </div>
                                                <div class="content">
                                                    <p>Meeting about new dashboard...</p>
                                                    <span>Cynthia Harvey, 3 min ago</span>
                                                </div>
                                            </div>
                                            <div class="email__item">
                                                <div class="image img-cir img-40">
                                                    <img src="images/icon/avatar-05.jpg" alt="Cynthia Harvey" />
                                                </div>
                                                <div class="content">
                                                    <p>Meeting about new dashboard...</p>
                                                    <span>Cynthia Harvey, Yesterday</span>
                                                </div>
                                            </div>
                                            <div class="email__item">
                                                <div class="image img-cir img-40">
                                                    <img src="images/icon/avatar-04.jpg" alt="Cynthia Harvey" />
                                                </div>
                                                <div class="content">
                                                    <p>Meeting about new dashboard...</p>
                                                    <span>Cynthia Harvey, April 12,,2018</span>
                                                </div>
                                            </div>
                                            <div class="email__footer">
                                                <a href="#">See all emails</a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="noti__item js-item-menu">
                                        <i class="zmdi zmdi-notifications"></i>
                                        <span class="quantity">3</span>
                                        <div class="notifi-dropdown js-dropdown">
                                            <div class="notifi__title">
                                                <p>You have 3 Notifications</p>
                                            </div>
                                            <div class="notifi__item">
                                                <div class="bg-c1 img-cir img-40">
                                                    <i class="zmdi zmdi-email-open"></i>
                                                </div>
                                                <div class="content">
                                                    <p>You got a email notification</p>
                                                    <span class="date">April 12, 2018 06:50</span>
                                                </div>
                                            </div>
                                            <div class="notifi__item">
                                                <div class="bg-c2 img-cir img-40">
                                                    <i class="zmdi zmdi-account-box"></i>
                                                </div>
                                                <div class="content">
                                                    <p>Your account has been blocked</p>
                                                    <span class="date">April 12, 2018 06:50</span>
                                                </div>
                                            </div>
                                            <div class="notifi__item">
                                                <div class="bg-c3 img-cir img-40">
                                                    <i class="zmdi zmdi-file-text"></i>
                                                </div>
                                                <div class="content">
                                                    <p>You got a new file</p>
                                                    <span class="date">April 12, 2018 06:50</span>
                                                </div>
                                            </div>
                                            <div class="notifi__footer">
                                                <a href="#">All notifications</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="account-wrap">
                                    <div class="account-item clearfix js-item-menu">
                                        <div class="image">
                                            <img src="images/icon/avatar-01.jpg" alt="John Doe" />
                                        </div>
                                        <div class="content">
                                            <a class="js-acc-btn" href="#">Admin
                                                <?php echo $_SESSION['admin_user'];?></a>
                                        </div>
                                        <div class="account-dropdown js-dropdown">
                                            <div class="info clearfix">
                                                <div class="image">
                                                    <a href="#">
                                                        <img src="images/icon/avatar-01.jpg" alt="John Doe" />
                                                    </a>
                                                </div>
                                                <div class="content">
                                                    <h5 class="name">
                                                        <a href="#"><?php echo $_SESSION['admin_fullnames'];?></a>
                                                    </h5>
                                                    <span class="email"><?php echo $_SESSION['admin_email'];?></span>
                                                </div>
                                            </div>
                                            <div class="account-dropdown__body">
                                                <div class="account-dropdown__item">
                                                    <a href="#">
                                                        <i class="zmdi zmdi-account"></i>Account</a>
                                                </div>
                                                <div class="account-dropdown__item">
                                                    <a href="changeAdmin_pass.php">
                                                        <i class="zmdi zmdi-settings"></i>Change admin password</a>
                                                </div>
                                            </div>
                                            <div class="account-dropdown__footer">
                                                <a href="logout.php">
                                                    <i class="zmdi zmdi-power"></i>Logout</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </header>
            <!-- HEADER DESKTOP-->

            <!-- MAIN CONTENT-->
            <div class="main-content">
                <div class="section__content section__content--p30">
                    <div class="container-fluid">
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="card">
                                    <div class="card-header">UPDATE AN ACCOUNT</div>
                                    <?php 
              if ($msg == 'success1') {
                echo '<div class="alert alert-success" role="alert">
                 Account Updated successfully.
                 </div>';
                } 

               if ($msg == 'error1') {
                echo '<div class="alert alert-danger" role="alert">
                 You have not entered the required account details, Try Again.
                </div>';
                }
            ?>
                                    <div class="card-body">
                                        <form action="proc_updateAcc.php" method="post" novalidate="novalidate">
                                            <div class="form-group">
                                                <label for="accountNum" class="control-label mb-1">Enter the Account
                                                    number</label>
                                                <select id="accountNum" name="accountNum" class="form-control"
                                                    aria-required="true" aria-invalid="false" required>
                                                    <option value="">Select Account Number</option>
                                                    <?php
                                                          $query = "SELECT * FROM $tab_account";
                                                            $result = mysqli_query($conn, $query);

                                                                 if ($result && mysqli_num_rows($result) > 0) {
                                                                  while ($row = mysqli_fetch_assoc($result)) {
                                                                      $accnum = htmlspecialchars($row['accountnumber']);
                                                                        echo "<option value='$accnum'>$accnum</option>";
                                                                    }
                                                                      } else {
                                                                        echo "<option value=''>No accounts found</option>";
                                                                        }
                                                          ?>
                                                </select>
                                            </div>
                                            <div class="form-group has-success">
                                                <label for="date/time" class="control-label mb-1">Date/Time</label>
                                                <input id="date/time" name="date/time" type="text"
                                                    class="form-control date/time" data-val="true"
                                                    placeholder="2025-09-25 11:00am" autocomplete="date/time"
                                                    aria-required="true" aria-invalid="false"
                                                    aria-describedby="date/time-error">
                                                <span class="help-block field-validation-valid"
                                                    data-valmsg-for="date/time" data-valmsg-replace="true"></span>
                                            </div>
                                            <div class="form-group has-success">
                                                <label for="from" class="control-label mb-1">From</label>
                                                <input id="from" name="from" type="text" class="form-control from"
                                                    data-val="true" placeholder="Input sender name" autocomplete="from"
                                                    aria-required="true" aria-invalid="false"
                                                    aria-describedby="from-error">
                                                <span class="help-block field-validation-valid" data-valmsg-for="from"
                                                    data-valmsg-replace="true"></span>
                                            </div>
                                            <div class="form-group has-success">
                                                <label for="amount" class="control-label mb-1">Amount</label>
                                                <input id="amount" name="amount" type="number"
                                                    class="form-control amount" data-val="true"
                                                    placeholder="E.g 5000 no commas" autocomplete="amount"
                                                    aria-required="true" aria-invalid="false"
                                                    aria-describedby="amount-error">
                                                <span class="help-block field-validation-valid" data-valmsg-for="amount"
                                                    data-valmsg-replace="true"></span>
                                            </div>
                                            <div class="form-group">
                                                <label for="action" class="control-label mb-1">Action</label>
                                                <select id="action" name="action" class="form-control"
                                                    aria-required="true" aria-invalid="false" required>
                                                    <option value="DEBIT">DEBIT</option>
                                                    <option value="CREDIT">CREDIT</option>
                                                </select>
                                            </div>
                                            <div class="form-group has-success">
                                                <label for="currency" class="control-label mb-1">Currency</label>
                                                <input id="currency" name="currency" type="text"
                                                    class="form-control currency valid" data-val="true"
                                                    autocomplete="currency" aria-required="true" aria-invalid="false"
                                                    aria-describedby="currency-error">
                                                <span class="help-block field-validation-valid"
                                                    data-valmsg-for="currency" data-valmsg-replace="true"></span>
                                            </div>
                                            <div class="form-group">
                                                <label for="reference" class="control-label mb-1">Reference</label>
                                                <input id="reference" name="reference" type="tel"
                                                    class="form-control reference identified visa" value="000"
                                                    data-val="true" autocomplete="reference">
                                                <span class="help-block" data-valmsg-for="reference"
                                                    data-valmsg-replace="true"></span>
                                            </div>
                                            <div class="row form-group">
                                                <div class="col col-md-3">
                                                    <label for="textarea-input"
                                                        class=" form-control-label">Description</label>
                                                </div>
                                                <div class="col-12 col-md-9">
                                                    <textarea name="transaction" id="textarea-input" rows="4"
                                                        class="form-control" required></textarea>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label for="transfermodule" class="control-label mb-1">Show Transfer
                                                    module</label>
                                                <select id="transfermodule" name="transfermodule" class="form-control"
                                                    aria-required="true" aria-invalid="false" required>
                                                    <option value="YES">YES</option>
                                                    <option value="NO">NO</option>
                                                </select>
                                            </div>
                                            <div>
                                                <button type="submit" class="btn btn-success btn-sm">
                                                    <i class="fa fa-dot-circle-o"></i> Update This Account
                                                </button>
                                                <button type="reset" class="btn btn-danger btn-sm">
                                                    <i class="fa fa-ban"></i> Reset
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-lg-6">
                                <div class="card">
                                    <div class="card-header">REMOVE AN ACCOUNT HOLDER</div>
                                    <div class="card-body">
                                        <form action="remove_account.php" method="POST"
                                            onsubmit="return confirm('Are you sure you want to delete this account?');">
                                            <div class="form-group">
                                                <?php 
              if ($msg == 'success2') {
                echo '<div class="alert alert-success" role="alert">
                 Account Deleted successfully.
                 </div>';
                } 

               if ($msg == 'error') {
                echo '<div class="alert alert-danger" role="alert">
                 Error - An account must be Selected.
                </div>';
                }
               if ($msg == 'error2') {
                echo '<div class="alert alert-danger" role="alert">
                 Error Deleting account.
                </div>';
                }
            ?>
                                                <label for="accountnum" class="control-label mb-1">Enter the account
                                                    number</label>
                                                <select id="accountnum" name="accountnum" class="form-control" Required>
                                                    <option value="">Select Account Number</option>
                                                    <?php
                $query = "SELECT * FROM $tab_account";
                $result = mysqli_query($conn, $query);

                if ($result && mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        $accnum = htmlspecialchars($row['accountnumber']);
                        echo "<option value='$accnum'>$accnum</option>";
                    }
                } else {
                    echo "<option value=''>No accounts found</option>";
                }
            ?>
                                                </select>
                                            </div>

                                            <div class="form-group mt-3">
                                                <button type="submit" class="btn btn-success btn-sm">
                                                    <i class="fa fa-dot-circle-o"></i> Remove Account
                                                </button>
                                                <button type="reset" class="btn btn-danger btn-sm">
                                                    <i class="fa fa-ban"></i> Reset
                                                </button>
                                            </div>
                                        </form>

                                    </div>
                                </div>
                            </div>
                        </div>


                        <div class="row">
                            <div class="col-lg-6">
                                <div class="card">
                                    <div class="card-header">UPDATE ERROR CODE</div>
                                    <div class="card-body">
                                        <?php 
              if ($msg == 'success3') {
                echo '<div class="alert alert-success" role="alert">
                 Error Code Updated successfully.
                 </div>';
                } 

               if ($msg == 'error3') {
                echo '<div class="alert alert-danger" role="alert">
                 Error updating, Try Again.
                </div>';
                }
            ?>
                                        <form action="error_update.php" method="post" novalidate="novalidate">
                                            <?php
		                                     $query = "select * from $tab_error order by id";
  	                 	                     $result = mysqli_query($conn, $query);
  	                 	                     $num_results = mysqli_num_rows($result);
		                                     for($i=1; $i<=$num_results; $i++)
                                              {
                                             $row = mysqli_fetch_array($result);
		                                     ?>
                                            <label for="error1" class="control-label mb-1"><small>Error
                                                    <?php echo $i; ?></small></label>
                                            <div class="row">
                                                <div class="col-6">
                                                    <div class="form-group">
                                                        <input id="error_type" name="error_type<?php echo $i; ?>"
                                                            type="text" class="form-control"
                                                            value="<?php echo $row['error_type']; ?>">
                                                    </div>
                                                </div>
                                                <div class="col-6">
                                                    <div class="input-group">
                                                        <input id="error_value" name="error_value<?php echo $i; ?>"
                                                            type="text" class="form-control "
                                                            value="<?php echo $row['error_value']; ?>">
                                                    </div>
                                                </div>
                                            </div>
                                            <?php  }  ?>


                                            <div>
                                                <button type="submit" class="btn btn-success btn-sm">
                                                    <i class="fa fa-dot-circle-o"></i> Update Error Message
                                                </button>
                                                <button type="reset" class="btn btn-danger btn-sm">
                                                    <i class="fa fa-ban"></i> Reset
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <br><br>
                        <strong>REMOVE TRANSACTION</strong>
                        <div class="row m-t-30">
                            <div class="col-md-12">
                                <!-- DATA TABLE-->
                                <div class="table-responsive m-b-40">
                                    <table class="table table-borderless table-data3">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>DATE / TIME</th>
                                                <th>REFERENCE</th>
                                                <th>TYPE OF FINANCIAL TRANSACTION</th>
                                                <th>DEBIT</th>
                                                <th>CREDIT</th>
                                                <th>ACTION</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
		  $query_t = "select * from $tab_transact";
  		  $result_t = mysqli_query($conn,$query_t);
  		  $num_results_t = mysqli_num_rows($result_t);
		  for($i=1; $i<=$num_results_t; $i++)
		  {
          	$row_t = mysqli_fetch_array($result_t);
		  ?>
                                            <tr>
                                                <td><?php echo $i; ?></td>
                                                <td><?php echo $row_t['date_time']; ?></td>
                                                <td><?php echo $row_t['reference']; ?></td>
                                                <td><?php echo $row_t['description']; ?></td>
                                                <td><?php echo number_format($row_t['debit'],2); ?></td>
                                                <td><?php echo number_format($row_t['credit'],2); ?></td>
                                                <td>
                                                    <a href="remove-transaction.php?id=<?php echo urlencode($row_t['id']); ?>"
                                                        onclick="return confirm('Are you sure you want to delete this record?');"
                                                        title="Delete">
                                                        <i class="zmdi zmdi-delete text-danger"></i>
                                                    </a>
                                                </td>

                                            </tr>
                                            <?php } ?>


                                        </tbody>
                                    </table>
                                </div>
                                <!-- END DATA TABLE-->
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="copyright">
                                    <p>Copyright © 2018 Colorlib. All rights reserved. Template by <a
                                            href="https://colorlib.com">Colorlib</a>.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>


            </div>
        </div>
    </div>
    </div>

    </div>

    <!-- Jquery JS-->
    <script src="vendor/jquery-3.2.1.min.js"></script>
    <!-- Bootstrap JS-->
    <script src="vendor/bootstrap-4.1/popper.min.js"></script>
    <script src="vendor/bootstrap-4.1/bootstrap.min.js"></script>
    <!-- Vendor JS       -->
    <script src="vendor/slick/slick.min.js">
    </script>
    <script src="vendor/wow/wow.min.js"></script>
    <script src="vendor/animsition/animsition.min.js"></script>
    <script src="vendor/bootstrap-progressbar/bootstrap-progressbar.min.js">
    </script>
    <script src="vendor/counter-up/jquery.waypoints.min.js"></script>
    <script src="vendor/counter-up/jquery.counterup.min.js">
    </script>
    <script src="vendor/circle-progress/circle-progress.min.js"></script>
    <script src="vendor/perfect-scrollbar/perfect-scrollbar.js"></script>
    <script src="vendor/chartjs/Chart.bundle.min.js"></script>
    <script src="vendor/select2/select2.min.js">
    </script>

    <!-- Main JS-->
    <script src="js/main.js"></script>

</body>

</html>
<!-- end document-->