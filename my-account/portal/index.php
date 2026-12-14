<?php
ob_start();
session_start();

include('connect.php');

if (!isset($_SESSION['account_user']) || empty($_SESSION['account_user'])) {
  header("Location: ../../account/index?error=session_expired");
  exit;
}

$username = $_SESSION['account_user'];

$row = [
  'account_id' => $_SESSION['account_id'] ?? '',
  'account_balance' => 0,
  'passport' => ''
];

$stmt_user = $conn->prepare("SELECT * FROM registration WHERE username = ? LIMIT 1");
if ($stmt_user) {
  $stmt_user->bind_param("s", $username);
  $stmt_user->execute();
  $res_user = $stmt_user->get_result();
  if ($res_user && $fetched = $res_user->fetch_assoc()) {
    $row = $fetched;
  }
  $stmt_user->close();
}

$total_deposit = 0;
$stmt_dep = $conn->prepare("SELECT COALESCE(SUM(amount), 0) AS total_deposit FROM transactions WHERE username = ? AND type = 'Deposit'");
if ($stmt_dep) {
  $stmt_dep->bind_param("s", $username);
  $stmt_dep->execute();
  $res_dep = $stmt_dep->get_result();
  if ($res_dep && $row_dep = $res_dep->fetch_assoc()) {
    $total_deposit = (float)($row_dep['total_deposit'] ?? 0);
  }
  $stmt_dep->close();
}

$total_withdraw = 0;
$stmt_w = $conn->prepare("SELECT COALESCE(SUM(amount), 0) AS total_withdraw FROM transactions WHERE username = ? AND type = 'Withdraw'");
if ($stmt_w) {
  $stmt_w->bind_param("s", $username);
  $stmt_w->execute();
  $res_w = $stmt_w->get_result();
  if ($res_w && $row_w = $res_w->fetch_assoc()) {
    $total_withdraw = (float)($row_w['total_withdraw'] ?? 0);
  }
  $stmt_w->close();
}

$pending_count = 0;
$stmt_p = $conn->prepare("SELECT COUNT(*) AS pending_count FROM withdrawal WHERE username = ? AND status = 'Pending'");
if ($stmt_p) {
  $stmt_p->bind_param("s", $username);
  $stmt_p->execute();
  $res_p = $stmt_p->get_result();
  if ($res_p && $row_p = $res_p->fetch_assoc()) {
    $pending_count = (int)($row_p['pending_count'] ?? 0);
  }
  $stmt_p->close();
}

$safeUser = htmlspecialchars((string)$username, ENT_QUOTES, 'UTF-8');
$safeFullname = htmlspecialchars((string)($_SESSION['fullname'] ?? $username), ENT_QUOTES, 'UTF-8');
$safeAccountId = htmlspecialchars((string)($row['account_id'] ?? ''), ENT_QUOTES, 'UTF-8');
$passportSrc = !empty($row['passport'])
  ? '../../account/' . htmlspecialchars((string)$row['passport'], ENT_QUOTES, 'UTF-8')
  : '../assets/img/avatars/1.png';
?>
<!DOCTYPE html>
<html
  lang="en"
  class="light-style layout-menu-fixed"
  dir="ltr"
  data-theme="theme-default"
  data-assets-path="../assets/"
  data-template="vertical-menu-template-free">

<head>
  <meta charset="utf-8" />
  <meta
    name="viewport"
    content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />

  <title>Dashboard | Globe Capital Assets</title>

  <meta name="description" content="Globe Capital Assets Client Portal Dashboard" />

  <!-- Favicon -->
  <link rel="icon" type="image/png" href="../assets/img/new-logo.png" />

  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link
    href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap"
    rel="stylesheet" />

  <!-- Icons -->
  <link rel="stylesheet" href="../assets/vendor/fonts/boxicons.css" />

  <!-- Core CSS -->
  <link rel="stylesheet" href="../assets/vendor/css/core.css" class="template-customizer-core-css" />
  <link rel="stylesheet" href="../assets/vendor/css/theme-default.css" class="template-customizer-theme-css" />
  <link rel="stylesheet" href="../assets/css/demo.css" />

  <!-- Vendors CSS -->
  <link rel="stylesheet" href="../assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css" />
  <link rel="stylesheet" href="../assets/vendor/libs/apex-charts/apex-charts.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <!-- Helpers -->
  <script src="../assets/vendor/js/helpers.js"></script>
  <script src="../assets/js/config.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

  <style>
    /* =========================================================
       GLOBE CAPITAL ASSETS DASHBOARD (BLACK + GOLD GLASS)
       ========================================================= */
    html,
    body,
    .layout-wrapper,
    .layout-container,
    .content-wrapper {
      background-color: #080808 !important;
      color: #f8f5ec !important;
    }

    body {
      background-image:
        radial-gradient(ellipse at 14% 10%, rgba(214, 181, 109, 0.14) 0%, transparent 42%),
        radial-gradient(ellipse at 88% 85%, rgba(168, 135, 62, 0.09) 0%, transparent 40%),
        linear-gradient(145deg, rgba(8, 8, 8, 0.98), rgba(17, 15, 10, 0.98)) !important;
    }

    .bg-menu-theme {
      background: linear-gradient(180deg, rgba(16, 14, 10, 0.96), rgba(8, 8, 8, 0.99)) !important;
      color: #e9dfc8 !important;
      border-right: 1px solid rgba(214, 181, 109, 0.18) !important;
    }

    .bg-menu-theme .menu-link,
    .bg-menu-theme .menu-header-text {
      color: #b6ad99 !important;
    }

    .bg-menu-theme .menu-item.active>.menu-link {
      color: #E9D49A !important;
      background: linear-gradient(90deg, rgba(214, 181, 109, 0.18), rgba(214, 181, 109, 0.03)) !important;
      border-right: 3px solid #D6B56D;
    }

    .bg-menu-theme .menu-link:hover {
      color: #fffaf0 !important;
      background: rgba(214, 181, 109, 0.08) !important;
    }

    .bg-navbar-theme {
      background: linear-gradient(145deg, rgba(25, 22, 15, 0.88), rgba(12, 12, 11, 0.92)) !important;
      backdrop-filter: blur(18px);
      -webkit-backdrop-filter: blur(18px);
      border: 1px solid rgba(214, 181, 109, 0.22) !important;
      color: #fffaf0 !important;
    }

    .bg-navbar-theme .form-control,
    .bg-navbar-theme .bx-search {
      color: #e9dfc8 !important;
    }

    .bg-navbar-theme .form-control::placeholder {
      color: #968d7a;
    }

    .dropdown-menu {
      background-color: #14120c !important;
      border: 1px solid rgba(214, 181, 109, 0.28) !important;
      box-shadow: 0 18px 40px rgba(0, 0, 0, 0.65) !important;
    }

    .dropdown-item {
      color: #e9dfc8 !important;
    }

    .dropdown-item:hover {
      background-color: rgba(214, 181, 109, 0.12) !important;
      color: #fffaf0 !important;
    }

    .gca-welcome-banner {
      padding: 0.65rem 1.1rem;
      margin-bottom: 1rem;
      border-radius: 999px;
      background: rgba(214, 181, 109, 0.09);
      border: 1px solid rgba(214, 181, 109, 0.26);
      color: #E9D49A !important;
      font-size: 0.9rem;
      font-weight: 500;
    }

    .gca-account-pill {
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
      padding: 0.45rem 0.95rem;
      border-radius: 999px;
      background: rgba(25, 22, 15, 0.85);
      border: 1px solid rgba(214, 181, 109, 0.25);
      margin-bottom: 1.5rem;
    }

    .card {
      position: relative;
      background: linear-gradient(145deg, rgba(25, 22, 15, 0.88), rgba(12, 12, 11, 0.92)) !important;
      backdrop-filter: blur(18px);
      -webkit-backdrop-filter: blur(18px);
      border: 1px solid rgba(214, 181, 109, 0.22) !important;
      border-radius: 22px !important;
      box-shadow: 0 20px 45px rgba(0, 0, 0, 0.5), inset 0 1px 0 rgba(255, 232, 180, 0.08) !important;
      color: #f8f5ec !important;
      overflow: hidden;
    }

    .card::before {
      content: "";
      position: absolute;
      top: 0;
      left: 14%;
      width: 72%;
      height: 1px;
      background: linear-gradient(90deg, transparent, rgba(233, 212, 154, 0.7), transparent);
      pointer-events: none;
    }

    .card-header {
      background: transparent !important;
      border-bottom: 1px solid rgba(214, 181, 109, 0.16) !important;
    }

    .card-title,
    h3,
    h5,
    h6 {
      color: #fffaf0 !important;
    }

    .text-gold {
      color: #E9D49A !important;
    }

    .text-muted-gold {
      color: #b6ad99 !important;
    }

    .gca-lcw-center {
      width: 100%;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .gca-lcw-center .livecoinwatch-widget-3 {
      margin: 0 auto !important;
      float: none !important;
    }

    .gca-tx-row {
      border-bottom: 1px solid rgba(214, 181, 109, 0.14) !important;
    }

    .bg-footer-theme {
      background: transparent !important;
      color: #968d7a !important;
    }
  </style>
</head>

<body>
  <?php include('messages.php');?>
  
  <!-- Layout wrapper -->
  <div class="layout-wrapper layout-content-navbar">
    <div class="layout-container">
      <!-- Menu -->
      <aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
        <div class="app-brand demo">
          <a href="../" class="app-brand-link">
            <span class="app-brand-logo demo">
              <img src="../assets/img/new-logo.png" alt="Globe Capital Assets Logo" width="132">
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
            <a href="../" class="menu-link">
              <i class="menu-icon tf-icons bx bx-home-circle"></i>
              <div data-i18n="Homepage">Home Page</div>
            </a>
          </li>
          <li class="menu-item active">
            <a href="index" class="menu-link">
              <i class="menu-icon tf-icons bx bx-grid-alt"></i>
              <div data-i18n="Analytics">Dashboard</div>
            </a>
          </li>

          <li class="menu-header small text-uppercase">
            <span class="menu-header-text">ACCOUNT</span>
          </li>

          <li class="menu-item">
            <a href="deposit" class="menu-link">
              <i class="menu-icon tf-icons bx bx-wallet"></i>
              <div data-i18n="#">Deposit</div>
            </a>
          </li>
          <li class="menu-item">
            <a href="deposit-list" class="menu-link">
              <i class="menu-icon tf-icons bx bx-list-check"></i>
              <div data-i18n="#">Deposit List</div>
            </a>
          </li>
          <li class="menu-item">
            <a href="withdraw" class="menu-link">
              <i class="menu-icon tf-icons bx bx-export"></i>
              <div data-i18n="#">Withdraw</div>
            </a>
          </li>

          <!-- HISTORIES -->
          <li class="menu-header small text-uppercase"><span class="menu-header-text">HISTORIES</span></li>

          <li class="menu-item">
            <a href="transactions_history" class="menu-link">
              <i class="menu-icon tf-icons bx bx-list-check"></i>
              <div data-i18n="Basic">Transactions History</div>
            </a>
          </li>

          <!-- INFORMATION -->
          <li class="menu-header small text-uppercase"><span class="menu-header-text">INFORMATION</span></li>

          <li class="menu-item">
            <a href="referrals" class="menu-link">
              <i class="menu-icon tf-icons bx bx-id-card"></i>
              <div data-i18n="Basic">Referrals</div>
            </a>
          </li>

          <!-- Misc -->
          <li class="menu-header small text-uppercase"><span class="menu-header-text">Misc</span></li>
          <li class="menu-item">
            <a href="customer-care" class="menu-link">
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
          id="layout-navbar">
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
                  aria-label="Search..." />
              </div>
            </div>
            <!-- /Search -->

            <ul class="navbar-nav flex-row align-items-center ms-auto">
              <!-- User -->
              <li class="nav-item navbar-dropdown dropdown-user dropdown">
                <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);" data-bs-toggle="dropdown">
                  <div class="avatar avatar-online">
                    <img src="<?php echo $passportSrc; ?>" alt="Profile" class="rounded-circle" />
                  </div>
                </a>
                <ul class="dropdown-menu dropdown-menu-end">
                  <li>
                    <a class="dropdown-item" href="account-profile">
                      <div class="d-flex">
                        <div class="flex-shrink-0 me-3">
                          <div class="avatar avatar-online">
                            <img src="<?php echo $passportSrc; ?>" alt="Profile" class="rounded-circle" />
                          </div>
                        </div>
                        <div class="flex-grow-1">
                          <span class="fw-semibold d-block"><?php echo $safeFullname; ?></span>
                          <small class="text-muted-gold"><?php echo $safeUser; ?></small>
                        </div>
                      </div>
                    </a>
                  </li>
                  <li>
                    <div class="dropdown-divider"></div>
                  </li>
                  <li>
                    <a class="dropdown-item" href="account-profile">
                      <i class="bx bx-user me-2"></i>
                      <span class="align-middle">My Profile</span>
                    </a>
                  </li>
                  <li>
                    <a class="dropdown-item" href="update_password">
                      <i class="menu-icon tf-icons bx bx-lock"></i>
                      <span class="align-middle">Change Password</span>
                    </a>
                  </li>
                  <li>
                    <div class="dropdown-divider"></div>
                  </li>
                  <li>
                    <a class="dropdown-item" href="logout">
                      <i class="bx bx-power-off me-2"></i>
                      <span class="align-middle">Log Out</span>
                    </a>
                  </li>
                </ul>
              </li>
              <!-- / User -->
            </ul>
          </div>
        </nav>
        <!-- / Navbar -->

        <!-- Content wrapper -->
        <div class="content-wrapper">
          <!-- Content -->
          <div class="container-xxl flex-grow-1 container-p-y">
            <h3 class="mb-2">DASHBOARD</h3>
            <div class="gca-welcome-banner">
              <marquee behavior="" direction="">Welcome to Globe Capital Assets, <?php echo $safeUser; ?> 👋</marquee>
            </div>
            <div class="gca-account-pill">
              <span class="text-gold fw-bold small text-uppercase">Account ID:</span>
              <span class="fw-semibold"><?php echo $safeAccountId; ?></span>
            </div>

            <div class="row">
              <div class="col-lg-6 col-md-4 order-1">
                <div class="row">
                  <div class="col-lg-6 col-md-12 col-sm-12 col-12 mb-3">
                    <div class="card h-100">
                      <div class="card-body">
                        <div class="d-flex align-items-start justify-content-between mb-2">
                          <div class="avatar flex-shrink-0">
                            <img
                              src="../assets/img/icons/unicons/wallet.png"
                              alt="account balance"
                              class="rounded"
                              style="width: 40px; height: 40px; object-fit: contain;" />
                          </div>
                        </div>

                        <span class="text-uppercase fw-semibold small text-muted-gold">Account Balance</span>
                        <h3 class="card-title mb-1 mt-1" style="max-width: 100%;">
                          <?php echo '$' . number_format((float)($row['account_balance'] ?? 0), 2); ?>
                        </h3>
                      </div>
                    </div>
                  </div>

                  <div class="col-lg-6 col-md-12 col-sm-12 col-12 mb-3">
                    <div class="card h-100">
                      <div class="card-body">
                        <div class="d-flex align-items-start justify-content-between mb-2">
                          <div class="avatar flex-shrink-0">
                            <i class="menu-icon tf-icons bx bx-down-arrow-circle text-success fs-3 p-1"
                              style="background-color: rgba(52, 211, 153, 0.14); border-radius: 8px;"></i>
                          </div>
                        </div>
                        <span class="text-uppercase fw-semibold small text-muted-gold">Total Deposit</span>
                        <h3 class="card-title mb-1 mt-1" style="max-width: 100%;">
                          <?php echo '$' . number_format($total_deposit, 2); ?>
                        </h3>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <div class="col-12 col-md-8 col-lg-6 order-3 order-md-2">
                <div class="row">
                  <div class="col-lg-6 col-md-12 col-sm-12 col-12 mb-4">
                    <div class="card h-100">
                      <div class="card-body">
                        <div class="d-flex align-items-start justify-content-between mb-2">
                          <div class="avatar flex-shrink-0">
                            <i class="menu-icon tf-icons bx bx-up-arrow-circle text-gold fs-3 p-1"
                              style="background-color: rgba(214, 181, 109, 0.14); border-radius: 8px;"></i>
                          </div>
                        </div>
                        <span class="text-uppercase fw-semibold small text-muted-gold">Total Withdrawal</span>
                        <h3 class="card-title mb-2 mt-1" style="word-break: break-word; overflow-wrap: break-word;">
                          <?php echo '$' . number_format($total_withdraw, 2); ?>
                        </h3>
                      </div>
                    </div>
                  </div>

                  <div class="col-lg-6 col-md-12 col-sm-12 col-12 mb-4">
                    <div class="card h-100">
                      <div class="card-body">
                        <div class="d-flex align-items-start justify-content-between mb-2">
                          <div class="avatar flex-shrink-0">
                            <i class="menu-icon tf-icons bx bx-bell text-warning fs-3 p-1"
                              style="background-color: rgba(250, 204, 21, 0.14); border-radius: 8px;"></i>
                          </div>
                        </div>
                        <span class="fw-semibold d-block mb-1 text-uppercase small text-muted-gold">Pending Withdrawals</span>
                        <h3 class="text-gold fw-bold mb-0"><?php echo $pending_count; ?></h3>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <section class="exchange-table-wrap pb-4">
              <div class="container px-0">
                <div class="row g-4">
                  <div class="col-lg-6">
                    <div class="card h-100 p-3">
                      <div class="section-title style1 text-center mb-3">
                        <h5 class="mt-1 mb-0">Live Currency Rates</h5>
                      </div>
                      <div class="gca-lcw-center">
                        <script defer src="https://www.livecoinwatch.com/static/lcw-widget.js"></script>
                        <div class="livecoinwatch-widget-3" lcw-base="USD" lcw-d-head="true" lcw-d-name="true"
                          lcw-d-code="true" lcw-d-icon="true" lcw-color-tx="#fffaf0" lcw-color-bg="#14120c"
                          lcw-border-w="1"></div>
                      </div>
                    </div>
                  </div>

                  <div class="col-lg-6">
                    <div class="card h-100 p-3">
                      <div class="section-title style1 text-center mb-3">
                        <h5 class="mt-1 mb-0">Crypto Currency Converter</h5>
                      </div>
                      <script>
                        var fm = "BTC";
                        var to = "USD";
                        var tz = "timezone";
                        var sz = "1x1";
                        var lg = "en";
                        var st = "primary";
                        var lr = "0";
                        var rd = "0";
                      </script>
                      <script src="//currencyrate.today/converter"></script>
                      <div style="text-align:right" class="mt-1"><a href="https://currencyrate.today" class="text-muted-gold small">CurrencyRate</a></div>
                    </div>
                  </div>
                </div>
              </div>
            </section>
          </div>
          <!-- / Content -->

          <div class="container-xxl col-md-12 col-lg-12 mb-4">
            <div class="card h-100">
              <div class="card-header d-flex align-items-center justify-content-between">
                <h5 class="card-title m-0 me-2 text-gold">
                  TRANSACTIONS
                  <img src="../assets/img/bell red.gif" alt="bell-img" width="42" class="ms-1">
                  <small class="text-warning ms-1">(Top 5 most recent)</small>
                </h5>
              </div>
              <div class="card-body">
                <ul class="p-0 m-0">
                  <li class="d-flex flex-column list-unstyled">
                    <?php
                    $stmt_t = $conn->prepare("SELECT type, currency, description, amount, created_at FROM transactions WHERE account_id = ? ORDER BY id DESC LIMIT 5");
                    $has_tx = false;
                    if ($stmt_t && !empty($row['account_id'])) {
                      $stmt_t->bind_param("s", $row['account_id']);
                      $stmt_t->execute();
                      $result_t = $stmt_t->get_result();

                      if ($result_t && $result_t->num_rows > 0) {
                        $has_tx = true;
                        while ($row_t = $result_t->fetch_assoc()) {
                          $is_deposit = strtolower((string)($row_t['type'] ?? '')) === 'deposit';
                          $type_badge = $is_deposit
                            ? "<span class='badge bg-success'>Deposit</span>"
                            : "<span class='badge bg-danger'>Withdraw</span>";
                          $amount_prefix = $is_deposit ? '+' : '-';
                          $txCurrency = htmlspecialchars((string)($row_t['currency'] ?? ''), ENT_QUOTES, 'UTF-8');
                          $txDesc = htmlspecialchars((string)($row_t['description'] ?? ''), ENT_QUOTES, 'UTF-8');
                          $txAmount = number_format((float)($row_t['amount'] ?? 0), 2);
                          $txDate = !empty($row_t['created_at']) ? date('M d, Y h:i A', strtotime((string)$row_t['created_at'])) : '';

                          echo "
                          <div class='col-12 mb-2 gca-tx-row pb-2'>
                            <div class='d-flex justify-content-between align-items-center'>
                              <div>
                                <h6 class='mb-1'>$type_badge - $txCurrency</h6>
                                <p class='mb-0 small text-muted-gold'>$txDesc</p>
                              </div>
                              <div class='text-end'>
                                <h6 class='mb-1 fw-semibold' style='color:" . ($is_deposit ? '#34d399' : '#f87171') . ";'>
                                  $amount_prefix$txAmount
                                </h6>
                                <p class='mb-0 text-muted-gold small'>$txDate</p>
                              </div>
                            </div>
                          </div>";
                        }
                      }
                      $stmt_t->close();
                    }

                    if (!$has_tx) {
                      echo "<p class='text-muted-gold small mb-0'>No recent transactions available.</p>";
                    }
                    ?>
                  </li>
                </ul>
              </div>
            </div>
          </div>

          <!-- Footer -->
          <footer class="content-footer footer bg-footer-theme">
            <div class="container-xxl py-3 d-flex justify-content-center text-center">
              <div>
                &copy;
                <script>
                  document.write(new Date().getFullYear());
                </script>
                , <strong class="text-gold">Globe Capital Assets.</strong> All Rights Reserved.
              </div>
            </div>
          </footer>
          <!-- / Footer -->

          <script>
            const chartEl = document.getElementById('incomeExpenseChart');
            if (chartEl && typeof Chart !== 'undefined') {
              const ctx = chartEl.getContext('2d');
              new Chart(ctx, {
                type: 'pie',
                data: {
                  labels: ['Income', 'Expenses'],
                  datasets: [{
                    label: 'Amount in USD',
                    data: [750, 500],
                    backgroundColor: ['#28a745', '#dc3545'],
                    borderColor: ['#14120c', '#14120c'],
                    borderWidth: 2
                  }]
                },
                options: {
                  responsive: true,
                  plugins: {
                    legend: {
                      position: 'bottom'
                    }
                  }
                }
              });
            }
          </script>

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
  <script src="../assets/vendor/libs/jquery/jquery.js"></script>
  <script src="../assets/vendor/libs/popper/popper.js"></script>
  <script src="../assets/vendor/js/bootstrap.js"></script>
  <script src="../assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>
  <script src="../assets/vendor/js/menu.js"></script>

  <!-- Vendors JS -->
  <script src="../assets/vendor/libs/apex-charts/apexcharts.js"></script>

  <!-- Main JS -->
  <script src="../assets/js/main.js"></script>

  <!-- Page JS -->
  <script src="../assets/js/dashboards-analytics.js"></script>

  <script async defer src="https://buttons.github.io/buttons.js"></script>
</body>

</html>