<?php
session_start();
require('connect.php');

if (!isset($_SESSION['admin_user']) || empty($_SESSION['admin_user'])) {
    header("Location: index");
    exit;
}

// 1. Registered Accounts
$totalUsersQuery = "SELECT COUNT(*) AS total FROM registration";
$result = $conn->query($totalUsersQuery);
$totalUsers = ($result && $result->num_rows > 0) ? (int)$result->fetch_assoc()['total'] : 0;

// 2. Total Deposits
$totalDepositsQuery = "SELECT COALESCE(SUM(amount), 0) AS total FROM transactions WHERE type='Deposit'";
$result = $conn->query($totalDepositsQuery);
$totalDeposits = ($result && $result->num_rows > 0) ? (float)$result->fetch_assoc()['total'] : 0.0;

// 3. Total Withdrawals
$totalWithdrawalsQuery = "SELECT COALESCE(SUM(amount), 0) AS total FROM transactions WHERE type='Withdraw'";
$result = $conn->query($totalWithdrawalsQuery);
$totalWithdrawals = ($result && $result->num_rows > 0) ? (float)$result->fetch_assoc()['total'] : 0.0;

// 4. Unique Visitors
$query = "SELECT COUNT(*) AS totalVisitors FROM visitors";
$visitors_result = $conn->query($query);
$totalVisitors = ($visitors_result && $row = $visitors_result->fetch_assoc()) ? (int)$row['totalVisitors'] : 0;

$safeAdminUser = htmlspecialchars((string)($_SESSION['admin_user'] ?? ''), ENT_QUOTES, 'UTF-8');
$safeAdminEmail = htmlspecialchars((string)($_SESSION['admin_email'] ?? ''), ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Required meta tags-->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Globe Capital Assets Admin Control Desk">
    <meta name="author" content="Globe Capital Assets">
    <meta name="keywords" content="Globe Capital Assets Admin Dashboard">

    <!-- Title Page-->
    <title>Admin Dashboard | Globe Capital Assets</title>
    <link rel="icon" type="image/png" href="../assets/img/new-logo.png" />

    <!-- Fontfaces CSS-->
    <link href="css/font-face.css" rel="stylesheet" media="all">
    <link href="vendor/font-awesome-4.7/css/font-awesome.min.css" rel="stylesheet" media="all">
    <link href="vendor/font-awesome-5/css/fontawesome-all.min.css" rel="stylesheet" media="all">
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

    <style>
        /* =========================================================
           GLOBE CAPITAL ASSETS ADMIN DASHBOARD (BLACK + GOLD GLASS)
           ========================================================= */
        html,
        body,
        .page-wrapper,
        .page-container,
        .main-content {
            background-color: #080808 !important;
            color: #f8f5ec !important;
        }

        .page-container {
            background-image:
                radial-gradient(ellipse at 16% 10%, rgba(214, 181, 109, 0.14) 0%, transparent 45%),
                radial-gradient(ellipse at 86% 85%, rgba(168, 135, 62, 0.09) 0%, transparent 45%),
                linear-gradient(145deg, rgba(8, 8, 8, 0.98), rgba(17, 15, 10, 0.98)) !important;
        }

        /* Sidebar & Mobile Header */
        .menu-sidebar,
        .menu-sidebar__content,
        .header-mobile,
        .header-mobile__bar,
        .navbar-mobile {
            background: linear-gradient(180deg, rgba(16, 14, 10, 0.98), rgba(8, 8, 8, 0.99)) !important;
            border-right: 1px solid rgba(214, 181, 109, 0.18) !important;
        }

        .menu-sidebar .logo {
            background: rgba(14, 12, 9, 0.98) !important;
            border-bottom: 1px solid rgba(214, 181, 109, 0.18) !important;
            box-shadow: none !important;
        }

        .navbar-sidebar .navbar__list li a,
        .navbar-mobile .navbar-mobile__list li a {
            color: #b6ad99 !important;
            border-radius: 10px;
            transition: all 0.2s ease;
        }

        .navbar-sidebar .navbar__list li.active>a,
        .navbar-sidebar .navbar__list li a:hover,
        .navbar-mobile .navbar-mobile__list li a:hover {
            color: #E9D49A !important;
            background: rgba(214, 181, 109, 0.12) !important;
        }

        .navbar-sidebar .navbar__sub-list,
        .navbar-mobile .navbar-mobile-sub__list {
            background: rgba(14, 12, 9, 0.95) !important;
        }

        .hamburger-inner,
        .hamburger-inner::before,
        .hamburger-inner::after {
            background-color: #E9D49A !important;
        }

        /* Top Desktop Header */
        .header-desktop {
            background: linear-gradient(145deg, rgba(25, 22, 15, 0.90), rgba(12, 12, 11, 0.94)) !important;
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            border-bottom: 1px solid rgba(214, 181, 109, 0.22) !important;
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.55) !important;
        }

        .au-input {
            background-color: rgba(8, 8, 7, 0.85) !important;
            border: 1px solid rgba(214, 181, 109, 0.26) !important;
            color: #fffaf0 !important;
        }

        .au-input::placeholder {
            color: #968d7a !important;
        }

        .au-btn--submit {
            background: linear-gradient(135deg, #E9D49A, #B99249) !important;
            color: #090806 !important;
            border: 1px solid rgba(233, 212, 154, 0.75) !important;
        }

        .au-btn--submit i {
            color: #090806 !important;
        }

        .account-wrap .account-item>.content>a {
            color: #E9D49A !important;
            font-weight: 600;
        }

        .account-dropdown {
            background: #14120c !important;
            border: 1px solid rgba(214, 181, 109, 0.28) !important;
            box-shadow: 0 20px 45px rgba(0, 0, 0, 0.7) !important;
        }

        .account-dropdown .info {
            border-bottom: 1px solid rgba(214, 181, 109, 0.16) !important;
        }

        .account-dropdown .info .content .email {
            color: #b6ad99 !important;
        }

        .account-dropdown__item a,
        .account-dropdown__footer a {
            color: #e9dfc8 !important;
        }

        .account-dropdown__item a:hover,
        .account-dropdown__footer a:hover {
            background: rgba(214, 181, 109, 0.12) !important;
            color: #E9D49A !important;
        }

        .account-dropdown__footer {
            border-top: 1px solid rgba(214, 181, 109, 0.16) !important;
        }

        /* Overview Heading & Welcome Banner */
        .title-1 {
            color: #fffaf0 !important;
            font-weight: 700;
            letter-spacing: 0.04em;
        }

        .gca-admin-marquee {
            padding: 0.65rem 1.15rem;
            border-radius: 999px;
            background: rgba(214, 181, 109, 0.10);
            border: 1px solid rgba(214, 181, 109, 0.28);
            color: #E9D49A !important;
            font-size: 0.9rem;
            font-weight: 500;
        }

        /* Overview Metric Cards (Gold Glass) */
        .overview-item {
            position: relative;
            background: linear-gradient(145deg, rgba(25, 22, 15, 0.90), rgba(12, 12, 11, 0.95)) !important;
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            border: 1px solid rgba(214, 181, 109, 0.26) !important;
            border-radius: 22px !important;
            box-shadow: 0 20px 45px rgba(0, 0, 0, 0.55), inset 0 1px 0 rgba(255, 232, 180, 0.08) !important;
            overflow: hidden;
            transition: transform 0.25s ease, border-color 0.25s ease;
        }

        .overview-item::before {
            content: "";
            position: absolute;
            top: 0;
            left: 14%;
            width: 72%;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(233, 212, 154, 0.75), transparent);
            pointer-events: none;
        }

        .overview-item:hover {
            transform: translateY(-3px);
            border-color: rgba(233, 212, 154, 0.52) !important;
        }

        .overview-box .icon {
            width: 52px;
            height: 52px;
            border-radius: 14px;
            background: rgba(214, 181, 109, 0.14);
            border: 1px solid rgba(214, 181, 109, 0.28);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 12px;
        }

        .overview-box .icon i {
            color: #E9D49A !important;
            font-size: 26px !important;
        }

        .overview-box .text h2 {
            color: #fffaf0 !important;
            font-weight: 700 !important;
            font-size: 1.65rem !important;
            word-break: break-word;
        }

        .overview-box .text span {
            color: #b6ad99 !important;
            font-size: 0.85rem !important;
            text-transform: uppercase;
            letter-spacing: 0.06em;
        }

        /* Footer Copyright */
        .copyright {
            color: #968d7a !important;
            border-top: 1px solid rgba(214, 181, 109, 0.16);
            padding-top: 1.5rem;
            text-align: center;
        }

        .copyright strong {
            color: #E9D49A !important;
        }
    </style>

</head>

<body class="animsition">
    <div class="page-wrapper">
        <!-- HEADER MOBILE-->
        <header class="header-mobile d-block d-lg-none">
            <div class="header-mobile__bar">
                <div class="container-fluid">
                    <div class="header-mobile-inner">
                        <a class="logo" href="dashboard">
                            <img src="../assets/img/new-logo.png" alt="Globe Capital Assets" style="max-height: 40px; width: auto;" onerror="this.src='images/logo (3).png'" />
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
                            <a class="js-arrow" href="dashboard">
                                <i class="fas fa-tachometer-alt"></i>Dashboard</a>
                        </li>
                        <li>
                            <a href="visitors">
                                <i class="fas fa-chart-bar"></i>Unique Visitors</a>
                        </li>
                        <li>
                            <a href="account_holders">
                                <i class="fas fa-table"></i>Account Holders</a>
                        </li>
                        <li>
                            <a href="deposits">
                                <i class="fas fa-arrow-down text-success mr-2"></i>Deposits
                            </a>
                        </li>
                        <li>
                            <a href="withdrawals">
                                <i class="fas fa-arrow-up text-danger mr-2"></i>Withdrawals
                            </a>
                        </li>
                        <li>
                            <a href="transactions">
                                <i class="fas fa-exchange-alt mr-2" style="color: #E9D49A;"></i>Transactions
                            </a>
                        </li>
                        <li>
                            <a href="miner_orders" style="display: inline-flex; align-items: center; gap: 10px;">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#E9D49A" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="flex-shrink: 0;">
                                    <rect x="7" y="7" width="10" height="10" rx="2"></rect>
                                    <rect x="10" y="10" width="4" height="4"></rect>
                                    <path d="M9 2v3"></path>
                                    <path d="M15 2v3"></path>
                                    <path d="M9 19v3"></path>
                                    <path d="M15 19v3"></path>
                                    <path d="M2 9h3"></path>
                                    <path d="M2 15h3"></path>
                                    <path d="M19 9h3"></path>
                                    <path d="M19 15h3"></path>
                                </svg>
                                <span>Mining Equipment Orders</span>
                            </a>
                        </li>
                        <li>
                            <a href="messages">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0;">
                                    <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                                </svg>
                                <span class="m-2">Client Messages</span>
                            </a>
                        </li>
                        <li>
                            <a href="update_account">
                                <i class="far fa-check-square"></i>Update Account</a>
                        </li>
                        <li class="has-sub">
                            <a class="js-arrow" href="#">
                                <i class="fa fa-download"></i>Backups</a>
                            <ul class="navbar-mobile-sub__list list-unstyled js-sub-list">
                                <li>
                                    <a href="export" target="_blank">Back up accounts</a>
                                </li>
                            </ul>
                        </li>
                    </ul>
                </div>
            </nav>
        </header>
        <!-- END HEADER MOBILE-->

        <!-- MENU SIDEBAR-->
        <aside class="menu-sidebar d-none d-lg-block">
            <div class="logo">
                <a href="dashboard">
                    <img src="../assets/img/new-logo.png" alt="Globe Capital Assets" style="max-height: 46px; width: auto;" onerror="this.src='images/logo (3).png'" />
                </a>
            </div>
            <div class="menu-sidebar__content js-scrollbar1">
                <nav class="navbar-sidebar">
                    <ul class="list-unstyled navbar__list">
                        <li class="has-sub active">
                            <a href="dashboard">
                                <i class="fas fa-tachometer-alt"></i>Dashboard</a>
                        </li>
                        <li>
                            <a href="visitors">
                                <i class="fas fa-chart-bar"></i>Unique Visitors</a>
                        </li>
                        <li>
                            <a href="account_holders">
                                <i class="fas fa-table"></i>Account Holders</a>
                        </li>
                        <li>
                            <a href="deposits">
                                <i class="fas fa-arrow-down text-success mr-2"></i>Deposits
                            </a>
                        </li>
                        <li>
                            <a href="withdrawals">
                                <i class="fas fa-arrow-up text-danger mr-2"></i>Withdrawals
                            </a>
                        </li>

                        <li>
                            <a href="transactions">
                                <i class="fas fa-exchange-alt mr-2" style="color: #E9D49A;"></i>Transactions
                            </a>
                        </li>
                        <li>
                            <a href="miner_orders" style="display: inline-flex; align-items: center; gap: 10px;">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#E9D49A" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="flex-shrink: 0;">
                                    <rect x="7" y="7" width="10" height="10" rx="2"></rect>
                                    <rect x="10" y="10" width="4" height="4"></rect>
                                    <path d="M9 2v3"></path>
                                    <path d="M15 2v3"></path>
                                    <path d="M9 19v3"></path>
                                    <path d="M15 19v3"></path>
                                    <path d="M2 9h3"></path>
                                    <path d="M2 15h3"></path>
                                    <path d="M19 9h3"></path>
                                    <path d="M19 15h3"></path>
                                </svg>
                                <span>Mining Equipment Orders</span>
                            </a>
                        </li>
                        <li>
                            <a href="messages">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0;">
                                    <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                                </svg>
                                <span class="m-2">Client Messages</span>
                            </a>
                        </li>
                        <li>
                            <a href="update_account">
                                <i class="far fa-check-square"></i>Update Account</a>
                        </li>
                        <li>
                            <a class="js-arrow" href="#">
                                <i class="fa fa-download"></i>Backups</a>
                            <ul class="list-unstyled navbar__sub-list js-sub-list">
                                <li>
                                    <a href="export" target="_blank">Back up accounts</a>
                                </li>
                            </ul>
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
                                    placeholder="Search for data &amp; reports..." />
                                <button class="au-btn--submit" type="submit">
                                    <i class="zmdi zmdi-search"></i>
                                </button>
                            </form>
                            <div class="header-button">
                                <div class="noti-wrap"></div>
                                <div class="account-wrap">
                                    <div class="account-item clearfix js-item-menu">
                                        <div class="image">
                                            <img src="images/icon/avatar-01.jpg" alt="Admin Avatar" />
                                        </div>
                                        <div class="content">
                                            <a class="js-acc-btn" href="#">Admin <?php echo $safeAdminUser; ?></a>
                                        </div>
                                        <div class="account-dropdown js-dropdown">
                                            <div class="info clearfix">
                                                <div class="image">
                                                    <a href="#">
                                                        <img src="images/icon/avatar-01.jpg" alt="Admin Avatar" />
                                                    </a>
                                                </div>
                                                <div class="content">
                                                    <span class="email"><?php echo $safeAdminEmail; ?></span>
                                                </div>
                                            </div>
                                            <div class="account-dropdown__body">
                                                <div class="account-dropdown__item">
                                                    <a href="account-profile">
                                                        <i class="zmdi zmdi-account"></i>Account</a>
                                                </div>
                                                <div class="account-dropdown__item">
                                                    <a href="changeAdmin_pass">
                                                        <i class="zmdi zmdi-settings"></i>Change admin password</a>
                                                </div>
                                            </div>
                                            <div class="account-dropdown__footer">
                                                <a href="logout">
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
                            <div class="col-md-12">
                                <div class="overview-wrap mb-3">
                                    <h2 class="title-1">ADMIN OVERVIEW</h2>
                                </div>
                                <div class="gca-admin-marquee mb-4">
                                    <marquee behavior="" direction="">🚀 Welcome to the Globe Capital Assets Admin Control Desk! Manage accounts, deposits, and payouts efficiently. 🛠️</marquee>
                                </div>
                            </div>
                        </div>
                        <div class="row mt-25">
                            <!-- Registered Accounts -->
                            <div class="col-sm-6 col-lg-3 mb-4">
                                <div class="overview-item overview-item--c1 h-100">
                                    <div class="overview__inner">
                                        <div class="overview-box clearfix">
                                            <div class="icon">
                                                <i class="zmdi zmdi-account"></i>
                                            </div>
                                            <div class="text">
                                                <h2><?php echo $totalUsers; ?></h2>
                                                <span>Registered Accounts</span>
                                            </div>
                                        </div>
                                        <div class="overview-chart">
                                            <canvas id="widgetChart1"></canvas>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Total Deposits -->
                            <div class="col-sm-6 col-lg-3 mb-4">
                                <div class="overview-item overview-item--c2 h-100">
                                    <div class="overview__inner">
                                        <div class="overview-box clearfix">
                                            <div class="icon">
                                                <i class="zmdi zmdi-trending-up"></i>
                                            </div>
                                            <div class="text">
                                                <h2>$<?php echo number_format($totalDeposits, 2); ?></h2>
                                                <span>Total Deposits</span>
                                            </div>
                                        </div>
                                        <div class="overview-chart">
                                            <canvas id="widgetChart2"></canvas>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Total Withdrawals -->
                            <div class="col-sm-6 col-lg-3 mb-4">
                                <div class="overview-item overview-item--c3 h-100">
                                    <div class="overview__inner">
                                        <div class="overview-box clearfix">
                                            <div class="icon">
                                                <i class="zmdi zmdi-trending-down"></i>
                                            </div>
                                            <div class="text">
                                                <h2>$<?php echo number_format($totalWithdrawals, 2); ?></h2>
                                                <span>Total Withdrawals</span>
                                            </div>
                                        </div>
                                        <div class="overview-chart">
                                            <canvas id="widgetChart3"></canvas>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Unique Visitors -->
                            <div class="col-sm-6 col-lg-3 mb-4">
                                <div class="overview-item overview-item--c4 h-100">
                                    <div class="overview__inner">
                                        <div class="overview-box clearfix">
                                            <div class="icon">
                                                <i class="zmdi zmdi-accounts"></i>
                                            </div>
                                            <div class="text">
                                                <h2><?php echo $totalVisitors; ?></h2>
                                                <span>Unique Visitors</span>
                                            </div>
                                        </div>
                                        <div class="overview-chart">
                                            <canvas id="widgetChart4"></canvas>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row mt-5">
                            <div class="col-md-12">
                                <div class="copyright">
                                    &copy; <?php echo date('Y'); ?> <strong>Globe Capital Assets</strong>. All rights reserved.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- END MAIN CONTENT-->
        </div>
        <!-- END PAGE CONTAINER-->

    </div>

    <!-- Jquery JS-->
    <script src="vendor/jquery-3.2.1.min.js"></script>
    <!-- Bootstrap JS-->
    <script src="vendor/bootstrap-4.1/popper.min.js"></script>
    <script src="vendor/bootstrap-4.1/bootstrap.min.js"></script>
    <!-- Vendor JS       -->
    <script src="vendor/slick/slick.min.js"></script>
    <script src="vendor/wow/wow.min.js"></script>
    <script src="vendor/animsition/animsition.min.js"></script>
    <script src="vendor/bootstrap-progressbar/bootstrap-progressbar.min.js"></script>
    <script src="vendor/counter-up/jquery.waypoints.min.js"></script>
    <script src="vendor/counter-up/jquery.counterup.min.js"></script>
    <script src="vendor/circle-progress/circle-progress.min.js"></script>
    <script src="vendor/perfect-scrollbar/perfect-scrollbar.js"></script>
    <script src="vendor/chartjs/Chart.bundle.min.js"></script>
    <script src="vendor/select2/select2.min.js"></script>

    <!-- Main JS-->
    <script src="js/main.js"></script>

</body>

</html>