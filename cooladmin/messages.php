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

$selectedUser = trim((string)($_GET['user'] ?? ''));
$searchClient = trim((string)($_GET['search'] ?? ''));

// Fetch all clients with unread client message count and latest activity
$clients = [];
$clientSql = "
    SELECT 
        r.id,
        r.account_id,
        r.username,
        r.email,
        r.address,
        COALESCE(NULLIF(TRIM(CONCAT_WS(' ', r.firstname, r.middlename, r.surname)), ''), r.username) AS display_name,
        (SELECT COUNT(*) FROM client_messages m WHERE m.username = r.username AND m.sender_role = 'client' AND m.is_read = 0) AS unread_count,
        (SELECT MAX(m2.created_at) FROM client_messages m2 WHERE m2.username = r.username) AS last_msg_at,
        (SELECT m3.message FROM client_messages m3 WHERE m3.username = r.username ORDER BY m3.id DESC LIMIT 1) AS last_msg_preview
    FROM registration r
    ORDER BY unread_count DESC, last_msg_at DESC, r.id DESC
";
$clientRes = mysqli_query($conn, $clientSql);
if ($clientRes) {
    while ($row = mysqli_fetch_assoc($clientRes)) {
        if ($searchClient !== '') {
            $haystack = strtolower(($row['username'] ?? '') . ' ' . ($row['display_name'] ?? '') . ' ' . ($row['email'] ?? '') . ' ' . ($row['account_id'] ?? ''));
            if (strpos($haystack, strtolower($searchClient)) === false) {
                continue;
            }
        }
        $clients[] = $row;
    }
}

// Default to first client in list if none explicitly selected
if ($selectedUser === '' && !empty($clients)) {
    $selectedUser = (string)$clients[0]['username'];
}

$activeClient = null;
foreach ($clients as $c) {
    if (strcasecmp((string)$c['username'], $selectedUser) === 0) {
        $activeClient = $c;
        break;
    }
}

// If selectedUser wasn't in filtered list, look up directly in registration
if (!$activeClient && $selectedUser !== '') {
    $uStmt = $conn->prepare("
        SELECT 
            id,
            account_id,
            username,
            email,
            address,
            COALESCE(NULLIF(TRIM(CONCAT_WS(' ', firstname, middlename, surname)), ''), username) AS display_name
        FROM registration
        WHERE username = ?
        LIMIT 1
    ");
    if ($uStmt) {
        $uStmt->bind_param("s", $selectedUser);
        $uStmt->execute();
        $uRes = $uStmt->get_result();
        if ($uRow = $uRes->fetch_assoc()) {
            $activeClient = $uRow;
        }
        $uStmt->close();
    }
}

$threadMessages = [];
if ($activeClient) {
    $activeUsername = (string)$activeClient['username'];

    // Mark client-sent messages as read by admin
    $markStmt = $conn->prepare("UPDATE client_messages SET is_read = 1 WHERE username = ? AND sender_role = 'client' AND is_read = 0");
    if ($markStmt) {
        $markStmt->bind_param("s", $activeUsername);
        $markStmt->execute();
        $markStmt->close();
    }

    // Load thread history
    $msgStmt = $conn->prepare("SELECT * FROM client_messages WHERE username = ? ORDER BY id ASC");
    if ($msgStmt) {
        $msgStmt->bind_param("s", $activeUsername);
        $msgStmt->execute();
        $msgRes = $msgStmt->get_result();
        while ($mRow = $msgRes->fetch_assoc()) {
            $threadMessages[] = $mRow;
        }
        $msgStmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Client Messages &amp; Live Support | Globe Capital Assets</title>
    <link rel="icon" type="image/png" href="../assets/img/new-logo.png" />

    <!-- Fontfaces & Vendor CSS -->
    <link href="css/font-face.css" rel="stylesheet" media="all">
    <link href="vendor/font-awesome-4.7/css/font-awesome.min.css" rel="stylesheet" media="all">
    <link href="vendor/font-awesome-5/css/fontawesome-all.min.css" rel="stylesheet" media="all">
    <link href="vendor/mdi-font/css/material-design-iconic-font.min.css" rel="stylesheet" media="all">
    <link href="vendor/bootstrap-4.1/bootstrap.min.css" rel="stylesheet" media="all">
    <link href="vendor/animsition/animsition.min.css" rel="stylesheet" media="all">
    <link href="vendor/css-hamburgers/hamburgers.min.css" rel="stylesheet" media="all">
    <link href="vendor/perfect-scrollbar/perfect-scrollbar.css" rel="stylesheet" media="all">
    <link href="css/theme.css" rel="stylesheet" media="all">

    <style>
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

        .header-desktop {
            background: linear-gradient(145deg, rgba(25, 22, 15, 0.90), rgba(12, 12, 11, 0.94)) !important;
            backdrop-filter: blur(18px);
            border-bottom: 1px solid rgba(214, 181, 109, 0.22) !important;
        }

        .au-input {
            background-color: rgba(8, 8, 7, 0.85) !important;
            border: 1px solid rgba(214, 181, 109, 0.26) !important;
            color: #fffaf0 !important;
        }

        .au-btn--submit {
            background: linear-gradient(135deg, #E9D49A, #B99249) !important;
            color: #090806 !important;
        }

        .account-wrap .account-item>.content>a {
            color: #E9D49A !important;
            font-weight: 600;
        }

        .account-dropdown {
            background: #14120c !important;
            border: 1px solid rgba(214, 181, 109, 0.28) !important;
        }

        .account-dropdown__item a,
        .account-dropdown__footer a {
            color: #e9dfc8 !important;
        }

        .title-5 {
            color: #E9D49A !important;
            font-weight: 700 !important;
        }

        /* Glass Chat Layout */
        .gca-chat-shell {
            background: linear-gradient(145deg, rgba(25, 22, 15, 0.92), rgba(12, 12, 11, 0.96));
            border: 1px solid rgba(214, 181, 109, 0.26);
            border-radius: 22px;
            box-shadow: 0 22px 50px rgba(0, 0, 0, 0.65);
            overflow: hidden;
        }

        .gca-client-list {
            border-right: 1px solid rgba(214, 181, 109, 0.16);
            max-height: 670px;
            overflow-y: auto;
            background: rgba(10, 9, 7, 0.65);
        }

        .gca-client-item {
            display: block;
            padding: 14px 18px;
            border-bottom: 1px solid rgba(214, 181, 109, 0.10);
            color: #e9dfc8;
            text-decoration: none !important;
            transition: background 0.2s ease;
        }

        .gca-client-item:hover {
            background: rgba(214, 181, 109, 0.08);
            color: #fffaf0;
        }

        .gca-client-item.active {
            background: linear-gradient(90deg, rgba(214, 181, 109, 0.18), rgba(214, 181, 109, 0.05));
            border-left: 3px solid #E9D49A;
        }

        .gca-unread-pill {
            background: linear-gradient(135deg, #E9D49A, #B99249);
            color: #090806;
            font-size: 11px;
            font-weight: 800;
            padding: 2px 8px;
            border-radius: 999px;
        }

        .gca-thread-header {
            padding: 18px 24px;
            border-bottom: 1px solid rgba(214, 181, 109, 0.16);
            background: rgba(25, 22, 15, 0.85);
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }

        .gca-thread-body {
            height: 390px;
            overflow-y: auto;
            padding: 22px 24px;
            display: flex;
            flex-direction: column;
            gap: 14px;
            background: rgba(8, 8, 7, 0.72);
        }

        .gca-bubble {
            max-width: 78%;
            padding: 13px 16px;
            border-radius: 16px;
            font-size: 0.9rem;
            line-height: 1.55;
        }

        .gca-bubble-admin {
            align-self: flex-end;
            background: linear-gradient(145deg, rgba(214, 181, 109, 0.20), rgba(168, 135, 62, 0.12));
            border: 1px solid rgba(233, 212, 154, 0.38);
            color: #fffaf0;
            border-bottom-right-radius: 4px;
        }

        .gca-bubble-client {
            align-self: flex-start;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(214, 181, 109, 0.18);
            color: #e9dfc8;
            border-bottom-left-radius: 4px;
        }

        .gca-bubble-meta {
            font-size: 11px;
            color: #968d7a;
            margin-top: 6px;
            display: flex;
            justify-content: space-between;
            gap: 12px;
        }

        .gca-compose-box {
            padding: 18px 24px;
            border-top: 1px solid rgba(214, 181, 109, 0.16);
            background: rgba(18, 16, 11, 0.92);
        }

        .gca-input {
            width: 100%;
            background-color: rgba(8, 8, 7, 0.9) !important;
            border: 1px solid rgba(214, 181, 109, 0.26) !important;
            color: #fffaf0 !important;
            border-radius: 12px;
            padding: 10px 14px;
            font-size: 0.9rem;
        }

        .gca-input:focus {
            border-color: #E9D49A !important;
            outline: none;
            box-shadow: 0 0 0 0.2rem rgba(214, 181, 109, 0.16);
        }

        .btn-gca-send {
            background: linear-gradient(135deg, #E9D49A 0%, #D6B56D 55%, #A8873E 100%) !important;
            color: #090806 !important;
            font-weight: 700;
            border-radius: 999px;
            padding: 10px 24px;
            border: 1px solid rgba(233, 212, 154, 0.75);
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
    </style>
</head>

<body class="animsition">
    <div class="page-wrapper">
        <!-- HEADER MOBILE -->
        <header class="header-mobile d-block d-lg-none">
            <div class="header-mobile__bar">
                <div class="container-fluid">
                    <div class="header-mobile-inner">
                        <a class="logo" href="dashboard">
                            <img src="../assets/img/new-logo.png" alt="Globe Capital Assets" style="max-height: 40px; width: auto;" onerror="this.src='images/logo (3).png'" />
                        </a>
                        <button class="hamburger hamburger--slider" type="button">
                            <span class="hamburger-box"><span class="hamburger-inner"></span></span>
                        </button>
                    </div>
                </div>
            </div>
            <nav class="navbar-mobile">
                <div class="container-fluid">
                    <ul class="navbar-mobile__list list-unstyled">
                        <li><a href="dashboard"><i class="fas fa-tachometer-alt"></i>Dashboard</a></li>
                        <li><a href="account_holders"><i class="fas fa-table"></i>Account Holders</a></li>
                        <li><a href="deposits"><i class="fas fa-arrow-down text-success"></i>Deposits</a></li>
                        <li><a href="withdrawals"><i class="fas fa-arrow-up text-danger"></i>Withdrawals</a></li>
                        <li><a href="miner_orders"><i class="fas fa-microchip" style="color:#E9D49A;"></i>Mining Equipment Orders</a></li>
                        <li class="active"><a href="messages"><i class="fas fa-comments" style="color:#E9D49A;"></i>Client Messages</a></li>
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
                </div>
            </nav>
        </header>

        <!-- MENU SIDEBAR -->
        <aside class="menu-sidebar d-none d-lg-block">
            <div class="logo">
                <a href="dashboard">
                    <img src="../assets/img/new-logo.png" alt="Globe Capital Assets" style="max-height: 46px; width: auto;" onerror="this.src='images/logo (3).png'" />
                </a>
            </div>
            <div class="menu-sidebar__content js-scrollbar1">
                <nav class="navbar-sidebar">
                    <ul class="list-unstyled navbar__list">
                        <li><a href="dashboard"><i class="fas fa-tachometer-alt"></i>Dashboard</a></li>
                        <li><a href="visitors"><i class="fas fa-chart-bar"></i>Unique Visitors</a></li>
                        <li><a href="account_holders"><i class="fas fa-table"></i>Account Holders</a></li>
                        <li><a href="deposits"><i class="fas fa-arrow-down text-success"></i>Deposits</a></li>
                        <li><a href="withdrawals"><i class="fas fa-arrow-up text-danger"></i>Withdrawals</a></li>
                        <li><a href="transactions"><i class="fas fa-exchange-alt" style="color: #E9D49A;"></i>Transactions</a></li>
                        <li>
                            <a href="miner_orders">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0;">
                                    <rect x="7" y="7" width="10" height="10" rx="2"></rect>
                                    <rect x="10" y="10" width="4" height="4"></rect>
                                    <path d="M9 2v3M15 2v3M9 19v3M15 19v3M2 9h3M2 15h3M19 9h3M19 15h3"></path>
                                </svg>
                                <span>Mining Equipment Orders</span>
                            </a>
                        </li>
                        <li class="active">
                            <a href="messages">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0;">
                                    <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                                </svg>
                                <span>Client Messages</span>
                            </a>
                        </li>
                        <li><a href="update_account"><i class="far fa-check-square"></i>Update Account</a></li>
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

        <!-- PAGE CONTAINER -->
        <div class="page-container">
            <header class="header-desktop">
                <div class="section__content section__content--p30">
                    <div class="container-fluid">
                        <div class="header-wrap">
                            <form class="form-header" action="messages" method="GET">
                                <input class="au-input au-input--xl" type="text" name="search"
                                    value="<?php echo htmlspecialchars($searchClient, ENT_QUOTES, 'UTF-8'); ?>"
                                    placeholder="Search client username, email or ID..." />
                                <button class="au-btn--submit" type="submit">
                                    <i class="zmdi zmdi-search"></i>
                                </button>
                            </form>
                            <div class="header-button">
                                <div class="account-wrap">
                                    <div class="account-item clearfix js-item-menu">
                                        <div class="image"><img src="images/icon/avatar-01.jpg" alt="Admin" /></div>
                                        <div class="content"><a class="js-acc-btn" href="#">Admin <?php echo $safeAdminUser; ?></a></div>
                                        <div class="account-dropdown js-dropdown">
                                            <div class="info clearfix">
                                                <div class="content"><span class="email"><?php echo $safeAdminEmail; ?></span></div>
                                            </div>
                                            <div class="account-dropdown__footer">
                                                <a href="logout"><i class="zmdi zmdi-power"></i>Logout</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <div class="main-content">
                <div class="section__content section__content--p30">
                    <div class="container-fluid">
                        <h3 class="title-5 mb-3">Client Direct Messages &amp; Support Thread</h3>

                        <?php if (isset($_GET['sent'])): ?>
                            <div class="alert alert-success mb-3">Message sent to client successfully.</div>
                        <?php elseif (isset($_GET['error'])): ?>
                            <div class="alert alert-danger mb-3"><?php echo htmlspecialchars((string)$_GET['error'], ENT_QUOTES, 'UTF-8'); ?></div>
                        <?php endif; ?>

                        <div class="gca-chat-shell">
                            <div class="row no-gutters">
                                <!-- LEFT: CLIENT ROSTER -->
                                <div class="col-lg-4 gca-client-list">
                                    <div class="p-3" style="border-bottom: 1px solid rgba(214,181,109,0.16); color:#E9D49A; font-size:12px; font-weight:700; letter-spacing:0.1em; text-transform:uppercase;">
                                        Registered Clients (<?php echo count($clients); ?>)
                                    </div>
                                    <?php if (empty($clients)): ?>
                                        <div class="p-4 text-center" style="color:#968d7a; font-size:13px;">No clients matched your search.</div>
                                    <?php else: ?>
                                        <?php foreach ($clients as $client):
                                            $cUser = (string)$client['username'];
                                            $isActive = ($activeClient && strcasecmp((string)$activeClient['username'], $cUser) === 0);
                                            $unread = (int)($client['unread_count'] ?? 0);
                                            $preview = trim((string)($client['last_msg_preview'] ?? ''));
                                        ?>
                                            <a href="messages?user=<?php echo urlencode($cUser); ?>" class="gca-client-item <?php echo $isActive ? 'active' : ''; ?>">
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <strong style="color:#fffaf0; font-size:14px;">
                                                        <?php echo htmlspecialchars((string)$client['display_name'], ENT_QUOTES, 'UTF-8'); ?>
                                                    </strong>
                                                    <?php if ($unread > 0): ?>
                                                        <span class="gca-unread-pill"><?php echo $unread; ?> new</span>
                                                    <?php endif; ?>
                                                </div>
                                                <div style="font-size:11px; color:#D6B56D; margin-top:2px;">
                                                    @<?php echo htmlspecialchars($cUser, ENT_QUOTES, 'UTF-8'); ?>
                                                    <?php if (!empty($client['account_id'])): ?>
                                                        &bull; <?php echo htmlspecialchars((string)$client['account_id'], ENT_QUOTES, 'UTF-8'); ?>
                                                    <?php endif; ?>
                                                </div>
                                                <?php if ($preview !== ''): ?>
                                                    <div style="font-size:12px; color:#968d7a; margin-top:5px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
                                                        <?php echo htmlspecialchars($preview, ENT_QUOTES, 'UTF-8'); ?>
                                                    </div>
                                                <?php endif; ?>
                                            </a>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </div>

                                <!-- RIGHT: ACTIVE CONVERSATION -->
                                <div class="col-lg-8 d-flex flex-column">
                                    <?php if ($activeClient):
                                        $targetUser = (string)$activeClient['username'];
                                        $targetAccId = (string)($activeClient['account_id'] ?? '');
                                        $targetEmail = (string)($activeClient['email'] ?? '');
                                        $targetAddress = trim((string)($activeClient['address'] ?? ''));
                                    ?>
                                        <div class="gca-thread-header">
                                            <div>
                                                <div style="font-size:16px; font-weight:700; color:#fffaf0;">
                                                    <?php echo htmlspecialchars((string)$activeClient['display_name'], ENT_QUOTES, 'UTF-8'); ?>
                                                    <span style="font-size:12px; color:#E9D49A; font-weight:500;">(@<?php echo htmlspecialchars($targetUser, ENT_QUOTES, 'UTF-8'); ?>)</span>
                                                </div>
                                                <div style="font-size:12px; color:#968d7a;">
                                                    <?php echo htmlspecialchars($targetEmail, ENT_QUOTES, 'UTF-8'); ?>
                                                    <?php if ($targetAccId !== ''): ?> &bull; ID: <?php echo htmlspecialchars($targetAccId, ENT_QUOTES, 'UTF-8'); ?><?php endif; ?>
                                                </div>
                                                <?php if ($targetAddress !== ''): ?>
                                                    <div style="font-size:11px; color:#b6ad99; margin-top:2px;">
                                                        Address: <?php echo htmlspecialchars($targetAddress, ENT_QUOTES, 'UTF-8'); ?>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                            <span style="font-size:11px; text-transform:uppercase; letter-spacing:0.12em; color:#34d399;">
                                                ● Direct Client Channel
                                            </span>
                                        </div>

                                        <div id="gcaAdminThreadBody" class="gca-thread-body">
                                            <?php if (empty($threadMessages)): ?>
                                                <div class="my-auto text-center" style="color:#968d7a; font-size:13px;">
                                                    No messages exchanged with <strong style="color:#E9D49A;"><?php echo htmlspecialchars($targetUser, ENT_QUOTES, 'UTF-8'); ?></strong> yet. Send the first message below.
                                                </div>
                                            <?php else: ?>
                                                <?php foreach ($threadMessages as $msg):
                                                    $isFromAdmin = (($msg['sender_role'] ?? 'admin') === 'admin');
                                                ?>
                                                    <div class="gca-bubble <?php echo $isFromAdmin ? 'gca-bubble-admin' : 'gca-bubble-client'; ?>">
                                                        <?php if (!empty($msg['subject'])): ?>
                                                            <div style="font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:0.08em; color:#E9D49A; margin-bottom:4px;">
                                                                <?php echo htmlspecialchars((string)$msg['subject'], ENT_QUOTES, 'UTF-8'); ?>
                                                            </div>
                                                        <?php endif; ?>
                                                        <div><?php echo nl2br(htmlspecialchars((string)$msg['message'], ENT_QUOTES, 'UTF-8')); ?></div>
                                                        <div class="gca-bubble-meta">
                                                            <span><?php echo $isFromAdmin ? 'Globe Capital Assets Admin' : htmlspecialchars($targetUser, ENT_QUOTES, 'UTF-8'); ?></span>
                                                            <span><?php echo htmlspecialchars((string)$msg['created_at'], ENT_QUOTES, 'UTF-8'); ?></span>
                                                        </div>
                                                    </div>
                                                <?php endforeach; ?>
                                            <?php endif; ?>
                                        </div>

                                        <div class="gca-compose-box">
                                            <form action="proc_send_message.php" method="POST">
                                                <input type="hidden" name="username" value="<?php echo htmlspecialchars($targetUser, ENT_QUOTES, 'UTF-8'); ?>">
                                                <input type="hidden" name="account_id" value="<?php echo htmlspecialchars($targetAccId, ENT_QUOTES, 'UTF-8'); ?>">

                                                <div class="form-group mb-2">
                                                    <input type="text" name="subject" class="gca-input"
                                                        placeholder="Subject (e.g., Portfolio Update, Hardware Dispatch, Account Notice)"
                                                        value="Globe Capital Assets Support Notice" required>
                                                </div>

                                                <div class="form-group mb-3">
                                                    <textarea name="message" rows="3" class="gca-input"
                                                        placeholder="Write your direct message to <?php echo htmlspecialchars($targetUser, ENT_QUOTES, 'UTF-8'); ?>..." required></textarea>
                                                </div>

                                                <div class="d-flex flex-wrap justify-content-between align-items-center" style="gap:10px;">
                                                    <label class="mb-0" style="font-size:12px; color:#b6ad99; cursor:pointer;">
                                                        <input type="checkbox" name="send_email" value="1" checked style="accent-color:#D6B56D; margin-right:6px;">
                                                        Also notify client by email
                                                    </label>
                                                    <button type="submit" class="btn btn-gca-send">
                                                        Send Message <i class="fa fa-paper-plane ml-1"></i>
                                                    </button>
                                                </div>
                                            </form>
                                        </div>
                                    <?php else: ?>
                                        <div class="p-5 text-center my-auto" style="color:#968d7a;">
                                            Select a client on the left to start or continue a conversation.
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <div class="row mt-5">
                            <div class="col-md-12 text-center" style="color:#968d7a;">
                                &copy; <?php echo date('Y'); ?> <strong style="color:#E9D49A;">Globe Capital Assets</strong>. All rights reserved.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="vendor/jquery-3.2.1.min.js"></script>
    <script src="vendor/bootstrap-4.1/popper.min.js"></script>
    <script src="vendor/bootstrap-4.1/bootstrap.min.js"></script>
    <script src="vendor/animsition/animsition.min.js"></script>
    <script src="vendor/perfect-scrollbar/perfect-scrollbar.js"></script>
    <script src="js/main.js"></script>
    <script>
        const threadBox = document.getElementById('gcaAdminThreadBody');
        if (threadBox) {
            threadBox.scrollTop = threadBox.scrollHeight;
        }
    </script>
</body>

</html>