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
$searchQuery = isset($_GET['search']) ? trim((string)$_GET['search']) : (isset($_POST['search']) ? trim((string)$_POST['search']) : '');
$safeSearch = htmlspecialchars($searchQuery, ENT_QUOTES, 'UTF-8');
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Required meta tags-->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Globe Capital Assets Mining Equipment Orders">
    <meta name="author" content="Globe Capital Assets">
    <meta name="keywords" content="Globe Capital Assets Admin Mining Equipment Orders">

    <!-- Title Page-->
    <title>Mining Equipment Orders | Globe Capital Assets</title>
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
           GLOBE CAPITAL ASSETS MINING EQUIPMENT ORDERS (BLACK + GOLD GLASS)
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

        /* Section Title & Glass Table */
        .title-5 {
            color: #E9D49A !important;
            font-weight: 700 !important;
            letter-spacing: 0.03em;
        }

        .gca-sub-note {
            color: #b6ad99;
            font-size: 0.88rem;
            margin-bottom: 1.25rem;
        }

        .gca-table-card {
            position: relative;
            background: linear-gradient(145deg, rgba(25, 22, 15, 0.90), rgba(12, 12, 11, 0.95));
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            border: 1px solid rgba(214, 181, 109, 0.26);
            border-radius: 22px;
            box-shadow: 0 22px 50px rgba(0, 0, 0, 0.6), inset 0 1px 0 rgba(255, 232, 180, 0.08);
            overflow: hidden;
        }

        .gca-table-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 14%;
            width: 72%;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(233, 212, 154, 0.75), transparent);
            pointer-events: none;
        }

        .table {
            color: #f8f5ec !important;
            margin-bottom: 0 !important;
        }

        .table thead.gca-table-head th {
            background-color: rgba(214, 181, 109, 0.12) !important;
            color: #E9D49A !important;
            border-color: rgba(214, 181, 109, 0.22) !important;
            font-size: 0.76rem;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            padding: 16px 12px !important;
            vertical-align: middle !important;
            white-space: nowrap;
        }

        .table tbody td {
            background-color: transparent !important;
            color: #e9dfc8 !important;
            border-color: rgba(214, 181, 109, 0.14) !important;
            padding: 16px 12px !important;
            vertical-align: middle !important;
            font-size: 0.88rem;
        }

        .table tbody tr:hover td {
            background-color: rgba(214, 181, 109, 0.08) !important;
            color: #fffaf0 !important;
            transition: background-color 0.25s ease;
        }

        .gca-ref-code {
            color: #E9D49A;
            font-weight: 700;
            font-family: monospace;
            font-size: 0.84rem;
        }

        .gca-wallet-addr {
            font-family: monospace;
            font-size: 0.78rem;
            color: #e9dfc8;
            word-break: break-all;
            max-width: 190px;
            display: inline-block;
        }

        .gca-badge-approved {
            background: rgba(16, 185, 129, 0.16);
            color: #6ee7b7;
            border: 1px solid rgba(52, 211, 153, 0.4);
        }

        .gca-badge-pending {
            background: rgba(214, 181, 109, 0.16);
            color: #E9D49A;
            border: 1px solid rgba(233, 212, 154, 0.42);
        }

        .gca-badge-declined {
            background: rgba(239, 68, 68, 0.16);
            color: #fca5a5;
            border: 1px solid rgba(248, 113, 113, 0.4);
        }

        .gca-btn-edit {
            color: #E9D49A;
            border-color: rgba(214, 181, 109, 0.45);
            background: rgba(214, 181, 109, 0.08);
        }

        .gca-btn-edit:hover {
            background: linear-gradient(135deg, #E9D49A, #B99249);
            color: #090806;
            border-color: rgba(233, 212, 154, 0.8);
        }

        .gca-btn-delete {
            color: #fca5a5;
            border-color: rgba(248, 113, 113, 0.42);
            background: rgba(239, 68, 68, 0.08);
        }

        .gca-btn-delete:hover {
            background-color: #dc3545;
            color: #fff;
            border-color: #dc3545;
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
                            <ul class="navbar-mobile-sub__list list-unstyled js-sub-list">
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
                            <form class="form-header" action="" method="GET">
                                <input class="au-input au-input--xl" type="text" name="search"
                                    value="<?php echo $safeSearch; ?>"
                                    placeholder="Search reference, client, miner or status..." />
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
                        <div class="row">
                            <div class="col-md-12">
                                <!-- DATA TABLE -->
                                <h3 class="title-5 mb-2">Mining Equipment Orders</h3>
                                <p class="gca-sub-note">
                                    Review client hardware allocations—every verified order helps deliver profits tailored to the equipment and plan the client selected.
                                </p>
                                <div class="gca-table-card">
                                    <div class="table-responsive">
                                        <table class="table table-hover align-middle">
                                            <thead class="gca-table-head text-center">
                                                <tr>
                                                    <th>No</th>
                                                    <th>Reference</th>
                                                    <th>Client</th>
                                                    <th>Hardware Unit</th>
                                                    <th>Unit Price</th>
                                                    <th>Qty</th>
                                                    <th>Total Amount</th>
                                                    <th>Payment Method</th>
                                                    <th>Wallet Address</th>
                                                    <th>Status</th>
                                                    <th>Date Created</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>

                                            <tbody class="text-center">
                                                <?php
                                                if ($searchQuery !== '') {
                                                    $like = '%' . $searchQuery . '%';
                                                    $stmt = $conn->prepare(
                                                        "SELECT * FROM miner_orders
                                                         WHERE reference LIKE ? OR username LIKE ? OR account_id LIKE ? OR miner_name LIKE ? OR payment_method LIKE ? OR status LIKE ?
                                                         ORDER BY id DESC"
                                                    );
                                                    if ($stmt) {
                                                        $stmt->bind_param("ssssss", $like, $like, $like, $like, $like, $like);
                                                        $stmt->execute();
                                                        $result = $stmt->get_result();
                                                    } else {
                                                        $result = false;
                                                    }
                                                } else {
                                                    $result = mysqli_query($conn, "SELECT * FROM miner_orders ORDER BY id DESC");
                                                }

                                                $no = 1;
                                                $hasOrders = false;

                                                if ($result && mysqli_num_rows($result) > 0) {
                                                    while ($row = mysqli_fetch_assoc($result)) {
                                                        $hasOrders = true;
                                                        $statusRaw = (string)($row['status'] ?? 'Pending');
                                                        $statusSafe = htmlspecialchars($statusRaw, ENT_QUOTES, 'UTF-8');

                                                        if (strcasecmp($statusRaw, 'Approved') === 0 || strcasecmp($statusRaw, 'Completed') === 0 || strcasecmp($statusRaw, 'Confirmed') === 0) {
                                                            $badgeClass = 'gca-badge-approved';
                                                        } elseif (strcasecmp($statusRaw, 'Pending') === 0) {
                                                            $badgeClass = 'gca-badge-pending';
                                                        } else {
                                                            $badgeClass = 'gca-badge-declined';
                                                        }

                                                        $clientDisplay = trim((string)($row['username'] ?? ''));
                                                        if ($clientDisplay === '') {
                                                            $clientDisplay = (string)($row['account_id'] ?? 'Client');
                                                        }

                                                        $unitPriceFormatted = '$' . number_format((float)($row['unit_price'] ?? 0), 2);
                                                        $qtyInt = (int)($row['quantity'] ?? 1);
                                                        $totalFormatted = '$' . number_format((float)($row['total_amount'] ?? 0), 2);
                                                        $orderId = urlencode((string)($row['id'] ?? ''));
                                                        $refSafe = htmlspecialchars((string)($row['reference'] ?? ''), ENT_QUOTES, 'UTF-8');

                                                        echo "<tr>";
                                                        echo "<td>" . $no++ . "</td>";
                                                        echo "<td><span class='gca-ref-code'>" . $refSafe . "</span></td>";
                                                        echo "<td>" . htmlspecialchars($clientDisplay, ENT_QUOTES, 'UTF-8') . "</td>";
                                                        echo "<td style='color: #fffaf0; font-weight: 600;'>" . htmlspecialchars((string)($row['miner_name'] ?? ''), ENT_QUOTES, 'UTF-8') . "</td>";
                                                        echo "<td>" . $unitPriceFormatted . "</td>";
                                                        echo "<td>" . $qtyInt . "</td>";
                                                        echo "<td style='color: #E9D49A; font-weight: 700;'>" . $totalFormatted . "</td>";
                                                        echo "<td>" . htmlspecialchars((string)($row['payment_method'] ?? ''), ENT_QUOTES, 'UTF-8') . "</td>";
                                                        echo "<td><span class='gca-wallet-addr'>" . htmlspecialchars((string)($row['wallet_address'] ?? ''), ENT_QUOTES, 'UTF-8') . "</span></td>";
                                                        echo "<td><span class='badge " . $badgeClass . " px-3 py-2 rounded-pill'>" . $statusSafe . "</span></td>";
                                                        echo "<td>" . htmlspecialchars((string)($row['date_created'] ?? ''), ENT_QUOTES, 'UTF-8') . "</td>";
                                                        echo "<td>
                                                                <div class='d-inline-flex justify-content-center' style='gap: 8px;'>
                                                                    <a href='edit_miner_order?id=" . $orderId . "'
                                                                       class='btn btn-sm gca-btn-edit'
                                                                       title='Edit Order'>
                                                                        <i class='zmdi zmdi-edit'></i>
                                                                    </a>
                                                                    <a href='delete_miner_order?id=" . $orderId . "'
                                                                       class='btn btn-sm gca-btn-delete'
                                                                       onclick='return confirm(\"Are you sure you want to delete this mining equipment order?\");'
                                                                       title='Delete Order'>
                                                                        <i class='zmdi zmdi-delete'></i>
                                                                    </a>
                                                                </div>
                                                              </td>";
                                                        echo "</tr>";
                                                    }
                                                }

                                                if (isset($stmt) && $stmt) {
                                                    $stmt->close();
                                                }

                                                if (!$hasOrders) {
                                                    echo "<tr><td colspan='12' class='py-4' style='color: #b6ad99;'>No mining equipment orders found.</td></tr>";
                                                }
                                                ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <!-- END DATA TABLE -->
                            </div>
                        </div>

                        <div class="row mt-5">
                            <div class="col-md-12">
                                <div class="copyright">
                                    <p>&copy; <?php echo date('Y'); ?> <strong>Globe Capital Assets</strong>. All rights reserved.</p>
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