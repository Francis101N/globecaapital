<?php
session_start();
require('connect.php');
require_once('fns.php');

if (!isset($_SESSION['admin_user']) || empty($_SESSION['admin_user'])) {
    header("Location: index");
    exit;
}

$safeAdminUser = htmlspecialchars((string)($_SESSION['admin_user'] ?? ''), ENT_QUOTES, 'UTF-8');
$safeAdminEmail = htmlspecialchars((string)($_SESSION['admin_email'] ?? ''), ENT_QUOTES, 'UTF-8');

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    die("<div class='alert alert-danger text-center m-5'>Invalid mining order ID.</div>");
}

$stmt = $conn->prepare("SELECT * FROM miner_orders WHERE id = ?");
$order = null;
if ($stmt) {
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result) {
        $order = $result->fetch_assoc();
    }
    $stmt->close();
}

if (!$order) {
    die("<div class='alert alert-danger text-center m-5'>Mining order not found.</div>");
}

$safeOrderId = htmlspecialchars((string)($order['id'] ?? ''), ENT_QUOTES, 'UTF-8');
$safeReference = htmlspecialchars((string)($order['reference'] ?? ''), ENT_QUOTES, 'UTF-8');
$safeAccountId = htmlspecialchars((string)($order['account_id'] ?? ''), ENT_QUOTES, 'UTF-8');
$safeUsername = htmlspecialchars((string)($order['username'] ?? ''), ENT_QUOTES, 'UTF-8');
$safeMinerName = htmlspecialchars((string)($order['miner_name'] ?? ''), ENT_QUOTES, 'UTF-8');
$safeUnitPrice = htmlspecialchars((string)($order['unit_price'] ?? '0.00'), ENT_QUOTES, 'UTF-8');
$safeQuantity = htmlspecialchars((string)($order['quantity'] ?? '1'), ENT_QUOTES, 'UTF-8');
$safeTotalAmount = htmlspecialchars((string)($order['total_amount'] ?? '0.00'), ENT_QUOTES, 'UTF-8');
$safeMethod = htmlspecialchars((string)($order['payment_method'] ?? ''), ENT_QUOTES, 'UTF-8');
$safeWallet = htmlspecialchars((string)($order['wallet_address'] ?? ''), ENT_QUOTES, 'UTF-8');
$safeDateCreated = htmlspecialchars((string)($order['date_created'] ?? ''), ENT_QUOTES, 'UTF-8');
$currentStatus = (string)($order['status'] ?? 'Pending');
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Required meta tags-->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Globe Capital Assets Edit Mining Equipment Order">
    <meta name="author" content="Globe Capital Assets">
    <meta name="keywords" content="Globe Capital Assets Admin Edit Mining Equipment Order">

    <!-- Title Page-->
    <title>Edit Mining Order | Globe Capital Assets</title>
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
           GLOBE CAPITAL ASSETS EDIT MINING ORDER (BLACK + GOLD GLASS)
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
            display: flex;
            align-items: center;
            gap: 10px;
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

        /* Edit Glass Box */
        .gca-edit-box {
            position: relative;
            max-width: 620px;
            background: linear-gradient(145deg, rgba(25, 22, 15, 0.92), rgba(12, 12, 11, 0.96));
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            margin: 16px auto;
            padding: 30px;
            border-radius: 22px;
            border: 1px solid rgba(214, 181, 109, 0.26);
            box-shadow: 0 22px 50px rgba(0, 0, 0, 0.65), inset 0 1px 0 rgba(255, 232, 180, 0.08);
            overflow: hidden;
        }

        .gca-edit-box::before {
            content: "";
            position: absolute;
            top: 0;
            left: 14%;
            width: 72%;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(233, 212, 154, 0.75), transparent);
            pointer-events: none;
        }

        .gca-edit-title {
            color: #E9D49A;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-align: center;
            margin-bottom: 8px;
        }

        .gca-edit-subtitle {
            color: #b6ad99;
            font-size: 0.84rem;
            text-align: center;
            margin-bottom: 24px;
        }

        .gca-edit-box .form-label {
            color: #e9dfc8;
            font-size: 0.84rem;
            font-weight: 600;
            margin-bottom: 6px;
        }

        .gca-edit-box .form-control,
        .gca-edit-box .form-select {
            width: 100%;
            background-color: rgba(8, 8, 7, 0.85) !important;
            border: 1px solid rgba(214, 181, 109, 0.25) !important;
            color: #fffaf0 !important;
            border-radius: 12px;
            padding: 10px 14px;
            font-size: 0.9rem;
        }

        .gca-edit-box .form-control:focus,
        .gca-edit-box .form-select:focus {
            background-color: rgba(12, 11, 9, 0.96) !important;
            border-color: rgba(233, 212, 154, 0.65) !important;
            box-shadow: 0 0 0 0.2rem rgba(214, 181, 109, 0.16) !important;
            color: #fffaf0 !important;
            outline: none;
        }

        .gca-edit-box .form-control[readonly] {
            background-color: rgba(214, 181, 109, 0.07) !important;
            color: #e9dfc8 !important;
        }

        .gca-edit-box select option {
            background-color: #14120c;
            color: #fffaf0;
        }

        .btn-gca-save {
            background: linear-gradient(135deg, #E9D49A 0%, #D6B56D 55%, #A8873E 100%) !important;
            border: 1px solid rgba(233, 212, 154, 0.75) !important;
            color: #090806 !important;
            font-weight: 700;
            border-radius: 999px;
            padding: 9px 22px;
            font-size: 0.86rem;
            transition: all 0.22s ease;
        }

        .btn-gca-save:hover {
            filter: brightness(1.06);
            box-shadow: 0 0 20px rgba(214, 181, 109, 0.32);
        }

        .btn-gca-cancel {
            background: rgba(255, 250, 240, 0.06) !important;
            border: 1px solid rgba(214, 181, 109, 0.32) !important;
            color: #e9dfc8 !important;
            font-weight: 600;
            border-radius: 999px;
            padding: 9px 20px;
            font-size: 0.86rem;
            transition: all 0.22s ease;
        }

        .btn-gca-cancel:hover {
            background: rgba(214, 181, 109, 0.14) !important;
            color: #E9D49A !important;
            text-decoration: none;
        }

        .alert-success {
            background: rgba(16, 185, 129, 0.15);
            border: 1px solid rgba(52, 211, 153, 0.4);
            color: #6ee7b7;
            border-radius: 12px;
        }

        .alert-danger {
            background: rgba(239, 68, 68, 0.15);
            border: 1px solid rgba(248, 113, 113, 0.4);
            color: #fca5a5;
            border-radius: 12px;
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
                                <i class="fas fa-arrow-down text-success mr-2"></i>Deposits</a>
                        </li>
                        <li>
                            <a href="withdrawals">
                                <i class="fas fa-arrow-up text-danger mr-2"></i>Withdrawals</a>
                        </li>
                        <li>
                            <a href="transactions">
                                <i class="fas fa-exchange-alt mr-2" style="color: #E9D49A;"></i>Transactions</a>
                        </li>
                        <li class="active">
                            <a href="miner_orders">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="flex-shrink: 0;">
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
                        <li class="has-sub">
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
                                <i class="fas fa-arrow-down text-success mr-2"></i>Deposits</a>
                        </li>
                        <li>
                            <a href="withdrawals">
                                <i class="fas fa-arrow-up text-danger mr-2"></i>Withdrawals</a>
                        </li>
                        <li>
                            <a href="transactions">
                                <i class="fas fa-exchange-alt mr-2" style="color: #E9D49A;"></i>Transactions</a>
                        </li>
                        <li class="active">
                            <a href="miner_orders">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="flex-shrink: 0;">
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
                            <form class="form-header" action="miner_orders" method="GET">
                                <input class="au-input au-input--xl" type="text" name="search"
                                    placeholder="Search mining orders..." />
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
            <!-- END HEADER DESKTOP-->

            <!-- MAIN CONTENT-->
            <div class="main-content">
                <div class="section__content section__content--p30">
                    <div class="container-fluid">
                        <div class="gca-edit-box">
                            <h4 class="gca-edit-title">Edit Mining Equipment Order</h4>
                            <p class="gca-edit-subtitle">
                                Confirm verified payment details so the client's hardware allocation can deliver profits tailored to their selection.
                            </p>

                            <?php if (isset($_GET['success'])): ?>
                                <div class="alert alert-success text-center mb-4" role="alert">
                                    Mining equipment order updated successfully!
                                </div>
                            <?php elseif (isset($_GET['error'])): ?>
                                <div class="alert alert-danger text-center mb-4" role="alert">
                                    Error updating mining order: <?php echo htmlspecialchars((string)$_GET['error'], ENT_QUOTES, 'UTF-8'); ?>
                                </div>
                            <?php endif; ?>

                            <form action="proc_edit_miner_order" method="POST">
                                <input type="hidden" name="id" value="<?php echo $safeOrderId; ?>">

                                <div class="form-group">
                                    <label class="form-label">Order Reference</label>
                                    <input type="text" class="form-control"
                                        value="<?php echo $safeReference; ?>" name="reference" readonly>
                                </div>

                                <div class="form-group">
                                    <label class="form-label">Username</label>
                                    <input type="text" class="form-control"
                                        value="<?php echo $safeUsername; ?>" name="username" readonly>
                                </div>

                                <div class="form-group">
                                    <label class="form-label">Account ID</label>
                                    <input type="text" class="form-control"
                                        value="<?php echo $safeAccountId; ?>" name="account_id" readonly>
                                </div>

                                <div class="form-group">
                                    <label class="form-label">Hardware Unit</label>
                                    <input type="text" name="miner_name" class="form-control"
                                        value="<?php echo $safeMinerName; ?>" readonly>
                                </div>

                                <div class="form-group">
                                    <label class="form-label">Unit Price ($)</label>
                                    <input type="number" name="unit_price" step="0.01" class="form-control"
                                        value="<?php echo $safeUnitPrice; ?>" readonly>
                                </div>

                                <div class="form-group">
                                    <label class="form-label">Quantity</label>
                                    <input type="number" name="quantity" class="form-control"
                                        value="<?php echo $safeQuantity; ?>" readonly>
                                </div>

                                <div class="form-group">
                                    <label class="form-label">Total Amount ($)</label>
                                    <input type="number" name="total_amount" step="0.01" class="form-control"
                                        value="<?php echo $safeTotalAmount; ?>" readonly>
                                </div>

                                <div class="form-group">
                                    <label class="form-label">Payment Method</label>
                                    <input type="text" name="payment_method" class="form-control"
                                        value="<?php echo $safeMethod; ?>" readonly>
                                </div>

                                <div class="form-group">
                                    <label class="form-label">Wallet Address</label>
                                    <input type="text" name="wallet_address" class="form-control"
                                        value="<?php echo $safeWallet; ?>" readonly>
                                </div>

                                <div class="form-group">
                                    <label class="form-label">Date Created</label>
                                    <input type="text" name="date_created" class="form-control"
                                        value="<?php echo $safeDateCreated; ?>" readonly>
                                </div>

                                <div class="form-group">
                                    <label class="form-label" for="status">Status</label>
                                    <select id="status" name="status" class="form-select" required>
                                        <option value="Pending" <?php if ($currentStatus === 'Pending') echo 'selected'; ?>>Pending</option>
                                        <option value="Approved" <?php if ($currentStatus === 'Approved') echo 'selected'; ?>>Approved</option>
                                        <option value="Rejected" <?php if ($currentStatus === 'Rejected') echo 'selected'; ?>>Rejected</option>
                                    </select>
                                </div>

                                <div class="d-flex justify-content-center flex-wrap mt-4" style="gap: 12px;">
                                    <button type="submit" class="btn btn-gca-save">Save Changes</button>
                                    <a href="miner_orders" class="btn btn-gca-cancel">Cancel</a>
                                </div>
                            </form>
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