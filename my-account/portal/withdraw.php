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
  'username' => $username,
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

$pending_amount = 0.0;
$stmt_pending = $conn->prepare("SELECT COALESCE(SUM(amount), 0) AS pending_sum FROM withdrawal WHERE username = ? AND status = 'Pending'");
if ($stmt_pending) {
  $stmt_pending->bind_param("s", $username);
  $stmt_pending->execute();
  $res_pending = $stmt_pending->get_result();
  if ($res_pending && $row_pending = $res_pending->fetch_assoc()) {
    $pending_amount = (float)($row_pending['pending_sum'] ?? 0);
  }
  $stmt_pending->close();
}

$approvedWithdrawals = [];
$stmt = $conn->prepare("SELECT wallet_type, amount, reference, description, created_at 
                        FROM withdrawal 
                        WHERE username = ? AND status = 'Approved' 
                        ORDER BY created_at DESC");
if ($stmt) {
  $stmt->bind_param("s", $username);
  $stmt->execute();
  $result = $stmt->get_result();
  if ($result) {
    while ($item = $result->fetch_assoc()) {
      $approvedWithdrawals[] = $item;
    }
  }
  $stmt->close();
}

$safeUser = htmlspecialchars((string)$username, ENT_QUOTES, 'UTF-8');
$safeFullname = htmlspecialchars((string)($_SESSION['fullname'] ?? $username), ENT_QUOTES, 'UTF-8');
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

  <title>Withdraw | Globe Capital Assets</title>

  <meta name="description" content="Globe Capital Assets Client Withdrawal Portal" />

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
       GLOBE CAPITAL ASSETS WITHDRAW (BLACK + GOLD GLASS)
       ========================================================= */
    html,
    body,
    .layout-wrapper,
    .layout-container,
    .content-wrapper {
      background-color: #080808 !important;
      color: #f8f5ec !important;
      font-family: 'Public Sans', -apple-system, BlinkMacSystemFont, sans-serif;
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

    .text-gold {
      color: #E9D49A !important;
    }

    .text-muted-gold {
      color: #b6ad99 !important;
    }

    .info-box {
      position: relative;
      background: linear-gradient(145deg, rgba(25, 22, 15, 0.88), rgba(12, 12, 11, 0.92));
      backdrop-filter: blur(18px);
      -webkit-backdrop-filter: blur(18px);
      border: 1px solid rgba(214, 181, 109, 0.28);
      padding: 20px;
      border-radius: 20px;
      margin-bottom: 24px;
      box-shadow: 0 18px 40px rgba(0, 0, 0, 0.5);
    }

    .info-box h5 {
      color: #E9D49A;
      font-weight: 700;
      font-size: 0.85rem;
      letter-spacing: 0.08em;
      text-transform: uppercase;
      margin-bottom: 0.4rem;
    }

    .card-custom {
      position: relative;
      border: 1px solid rgba(214, 181, 109, 0.24) !important;
      border-radius: 22px !important;
      background: linear-gradient(145deg, rgba(25, 22, 15, 0.88), rgba(12, 12, 11, 0.92)) !important;
      backdrop-filter: blur(18px);
      -webkit-backdrop-filter: blur(18px);
      box-shadow: 0 20px 45px rgba(0, 0, 0, 0.52), inset 0 1px 0 rgba(255, 232, 180, 0.08) !important;
      overflow: hidden;
      margin-bottom: 24px;
    }

    .card-custom::before,
    .gca-withdraw-form::before {
      content: "";
      position: absolute;
      top: 0;
      left: 14%;
      width: 72%;
      height: 1px;
      background: linear-gradient(90deg, transparent, rgba(233, 212, 154, 0.72), transparent);
      pointer-events: none;
    }

    .section-header {
      background: linear-gradient(90deg, rgba(214, 181, 109, 0.20), rgba(25, 22, 15, 0.92));
      color: #E9D49A;
      padding: 13px 20px;
      border-bottom: 1px solid rgba(214, 181, 109, 0.22);
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .section-header i {
      font-size: 1.4rem;
      color: #E9D49A;
    }

    .gca-withdraw-form {
      position: relative;
      background: linear-gradient(145deg, rgba(25, 22, 15, 0.90), rgba(12, 12, 11, 0.94)) !important;
      backdrop-filter: blur(20px);
      -webkit-backdrop-filter: blur(20px);
      border: 1px solid rgba(214, 181, 109, 0.25) !important;
      border-radius: 22px !important;
      color: #f8f5ec !important;
      box-shadow: 0 22px 50px rgba(0, 0, 0, 0.55) !important;
      overflow: hidden;
    }

    .gca-withdraw-form .form-label {
      color: #e9dfc8 !important;
    }

    .gca-withdraw-form .form-control,
    .gca-withdraw-form .form-select {
      background-color: rgba(5, 5, 5, 0.78) !important;
      color: #fffaf0 !important;
      border: 1px solid rgba(214, 181, 109, 0.26) !important;
      border-radius: 14px !important;
      padding: 0.65rem 1rem;
    }

    .gca-withdraw-form .form-control:focus,
    .gca-withdraw-form .form-select:focus {
      background-color: rgba(5, 5, 5, 0.95) !important;
      border-color: rgba(233, 212, 154, 0.65) !important;
      box-shadow: 0 0 0 3px rgba(214, 181, 109, 0.14) !important;
    }

    .gca-withdraw-form .form-control::placeholder {
      color: #968d7a;
    }

    .btn-gold-submit {
      background: linear-gradient(135deg, #E9D49A, #B99249) !important;
      color: #100e09 !important;
      border: 1px solid rgba(233, 212, 154, 0.65) !important;
      border-radius: 999px !important;
      font-weight: 700;
      letter-spacing: 0.06em;
      text-transform: uppercase;
      transition: all 0.22s ease;
    }

    .btn-gold-submit:hover {
      background: linear-gradient(135deg, #f2dfad, #c49a4b) !important;
      box-shadow: 0 0 24px rgba(214, 181, 109, 0.25) !important;
      transform: translateY(-1px);
    }

    .table {
      --bs-table-bg: transparent;
      --bs-table-color: #f8f5ec;
      --bs-table-border-color: rgba(214, 181, 109, 0.18);
      --bs-table-striped-bg: rgba(214, 181, 109, 0.04);
      --bs-table-hover-bg: rgba(214, 181, 109, 0.08);
      margin-bottom: 0;
    }

    .table thead th {
      background-color: rgba(214, 181, 109, 0.15) !important;
      color: #E9D49A !important;
      border-color: rgba(214, 181, 109, 0.22) !important;
      font-weight: 600;
      letter-spacing: 0.04em;
      text-transform: uppercase;
      font-size: 0.78rem;
    }

    .table tbody td {
      color: #e9dfc8 !important;
      border-color: rgba(214, 181, 109, 0.14) !important;
    }

    .bg-footer-theme {
      background: transparent !important;
      color: #968d7a !important;
    }
  </style>
</head>

<body>
  <?php include('messages.php'); ?>
  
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
          <li class="menu-item">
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
          <li class="menu-item active">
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
          <div class="container py-5">
            <h3 class="text-center mb-4 fw-bold text-gold">Ask for Withdrawal</h3>

            <!-- Account Summary -->
            <div class="info-box">
              <div class="row text-center">
                <div class="col-md-6 mb-2 mb-md-0">
                  <h5>Account Balance</h5>
                  <p class="fs-5 fw-semibold mb-0 text-white">
                    <?php echo '$' . number_format((float)($row['account_balance'] ?? 0), 2); ?>
                  </p>
                </div>
                <div class="col-md-6">
                  <h5>Pending Withdrawals</h5>
                  <p class="fs-5 fw-semibold mb-0 text-gold">
                    <?php echo '$' . number_format($pending_amount, 2); ?>
                  </p>
                </div>
              </div>
            </div>

            <!-- Withdraw Status Header -->
            <div class="card-custom">
              <div class="section-header">
                <i class="bx bx-transfer"></i>
                <h5 class="mb-0 text-gold">Withdrawal Request</h5>
              </div>
            </div>

            <form action="confirm_withdrawal" method="POST" class="mt-3 p-4 p-md-5 gca-withdraw-form">
              <input type="hidden" id="username" name="username" value="<?php echo $safeUser; ?>">

              <div class="mb-3">
                <label for="withdrawMethod" class="form-label fw-semibold">Select Withdrawal Method</label>
                <select class="form-select" id="withdrawMethod" name="method" required>
                  <option value="">-- Choose Withdrawal Method --</option>
                  <option value="Bitcoin">Bitcoin (BTC)</option>
                  <option value="Ethereum">Ethereum (ETH)</option>
                  <option value="USDT">USDT (Tether TRC20)</option>
                  <option value="USDC_ERC20">USDC (ERC20)</option>
                </select>
              </div>

              <div class="mb-3">
                <label for="withdrawAmount" class="form-label fw-semibold">Withdrawal Amount ($)</label>
                <input type="number" step="any" min="1" class="form-control" id="withdrawAmount" name="amount"
                  placeholder="Enter amount to withdraw" required>
              </div>

              <div class="mb-3">
                <label for="reference" class="form-label fw-semibold">Reference</label>
                <input type="text" class="form-control" id="reference" name="reference"
                  value="<?php echo '000' . random_int(100, 999); ?>" readonly>
              </div>

              <div class="mb-3">
                <label for="description" class="form-label fw-semibold">Description</label>
                <textarea class="form-control" id="description" name="description" rows="2"
                  placeholder="Optional note for this withdrawal (e.g. reason or wallet details)"></textarea>
              </div>

              <div class="text-center mt-4">
                <button type="submit" class="btn btn-gold-submit px-5 py-2">
                  Proceed to Withdraw
                </button>
              </div>
            </form>
          </div>

          <div class="container mt-2 mb-4">
            <div class="card-custom p-4">
              <h4 class="mb-4 text-center text-gold fw-bold">Approved Withdrawals</h4>
              <div class="table-responsive">
                <table class="table table-striped table-hover align-middle text-center">
                  <thead>
                    <tr>
                      <th>#</th>
                      <th>Wallet Type</th>
                      <th>Amount</th>
                      <th>Reference</th>
                      <th>Description</th>
                      <th>Date</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php if (!empty($approvedWithdrawals)): ?>
                      <?php $count = 1; ?>
                      <?php foreach ($approvedWithdrawals as $wRow): ?>
                        <tr>
                          <td><?php echo $count++; ?></td>
                          <td><?php echo htmlspecialchars((string)($wRow['wallet_type'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></td>
                          <td class="text-gold fw-semibold">$<?php echo number_format((float)($wRow['amount'] ?? 0), 2); ?></td>
                          <td><?php echo htmlspecialchars((string)($wRow['reference'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></td>
                          <td><?php echo htmlspecialchars((string)($wRow['description'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></td>
                          <td><?php echo !empty($wRow['created_at']) ? date('d M Y, H:i', strtotime((string)$wRow['created_at'])) : ''; ?></td>
                        </tr>
                      <?php endforeach; ?>
                    <?php else: ?>
                      <tr>
                        <td colspan="6" class="text-muted-gold py-4 fst-italic">No approved withdrawals found.</td>
                      </tr>
                    <?php endif; ?>
                  </tbody>
                </table>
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