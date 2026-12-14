<?php
ob_start();
session_start();

include('connect.php');

if (!isset($_SESSION['account_user']) || empty($_SESSION['account_user'])) {
  header("Location: ../../account/index?error=session_expired");
  exit;
}

$username = $_SESSION['account_user'] ?? '';

$row = [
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

// Default filters
$from = $_GET['from'] ?? '';
$to = $_GET['to'] ?? '';
$currency = $_GET['currency'] ?? 'All eCurrencies';

// Base query
$query = "SELECT type, currency, amount, description, created_at 
          FROM transactions 
          WHERE username = ?";

// Apply date filter
$params = [$username];
$types = "s";

if (!empty($from)) {
  $query .= " AND created_at >= ?";
  $params[] = $from . " 00:00:00";
  $types .= "s";
}
if (!empty($to)) {
  $query .= " AND created_at <= ?";
  $params[] = $to . " 23:59:59";
  $types .= "s";
}

// Apply currency filter
if ($currency && $currency != 'All eCurrencies') {
  $query .= " AND currency = ?";
  $params[] = $currency;
  $types .= "s";
}

$query .= " ORDER BY created_at DESC";

// Prepare statement
$stmt = $conn->prepare($query);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$result = $stmt->get_result();
$total = 0;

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

  <title>Transactions History | Globe Capital Assets</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  <meta name="description" content="Globe Capital Assets Client Transactions History" />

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
       GLOBE CAPITAL ASSETS TRANSACTIONS HISTORY (BLACK + GOLD GLASS)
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

    .card-custom {
      position: relative;
      background: linear-gradient(145deg, rgba(25, 22, 15, 0.88), rgba(12, 12, 11, 0.92)) !important;
      backdrop-filter: blur(18px);
      -webkit-backdrop-filter: blur(18px);
      border: 1px solid rgba(214, 181, 109, 0.24) !important;
      border-radius: 22px !important;
      box-shadow: 0 20px 45px rgba(0, 0, 0, 0.52), inset 0 1px 0 rgba(255, 232, 180, 0.08) !important;
      padding: 24px;
      margin-top: 20px;
      overflow: hidden;
    }

    .card-custom::before {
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
      display: flex;
      align-items: center;
      gap: 10px;
      border-bottom: 1px solid rgba(214, 181, 109, 0.22);
      padding-bottom: 14px;
      margin-bottom: 22px;
    }

    .section-header i {
      font-size: 1.65rem;
      color: #E9D49A;
    }

    .section-header h5 {
      color: #E9D49A;
      font-weight: 700;
    }

    .filter-bar label {
      font-weight: 600;
      color: #e9dfc8;
      font-size: 0.88rem;
    }

    .filter-bar .form-control,
    .filter-bar .form-select {
      background-color: rgba(5, 5, 5, 0.78) !important;
      color: #fffaf0 !important;
      border: 1px solid rgba(214, 181, 109, 0.26) !important;
      border-radius: 12px !important;
      padding: 0.58rem 0.85rem;
    }

    .filter-bar .form-control:focus,
    .filter-bar .form-select:focus {
      background-color: rgba(5, 5, 5, 0.95) !important;
      border-color: rgba(233, 212, 154, 0.65) !important;
      box-shadow: 0 0 0 3px rgba(214, 181, 109, 0.14) !important;
    }

    .btn-gold-filter {
      background: linear-gradient(135deg, #E9D49A, #B99249) !important;
      color: #100e09 !important;
      border: 1px solid rgba(233, 212, 154, 0.65) !important;
      border-radius: 12px !important;
      font-weight: 700;
      letter-spacing: 0.04em;
      padding: 0.58rem 1rem;
      transition: all 0.2s ease;
    }

    .btn-gold-filter:hover {
      background: linear-gradient(135deg, #f2dfad, #c49a4b) !important;
      box-shadow: 0 0 20px rgba(214, 181, 109, 0.25) !important;
    }

    .table {
      --bs-table-bg: transparent;
      --bs-table-color: #f8f5ec;
      --bs-table-border-color: rgba(214, 181, 109, 0.18);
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
      vertical-align: middle;
    }

    .no-transactions {
      color: #b6ad99 !important;
      font-style: italic;
      padding: 1.25rem !important;
    }

    .total-badge {
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
      padding: 0.5rem 1.15rem;
      border-radius: 999px;
      background: rgba(214, 181, 109, 0.12);
      border: 1px solid rgba(214, 181, 109, 0.32);
      color: #E9D49A;
      font-weight: 700;
    }

    .bg-footer-theme {
      background: transparent !important;
      color: #968d7a !important;
    }

    @media (max-width: 768px) {
      .filter-bar .col-md-3 {
        margin-bottom: 6px;
      }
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
          <li class="menu-item">
            <a href="withdraw" class="menu-link">
              <i class="menu-icon tf-icons bx bx-export"></i>
              <div data-i18n="#">Withdraw</div>
            </a>
          </li>

          <!-- HISTORIES -->
          <li class="menu-header small text-uppercase"><span class="menu-header-text">HISTORIES</span></li>

          <li class="menu-item active">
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
          <div class="container py-4">
            <div class="card-custom">
              <div class="section-header">
                <i class="bx bx-credit-card"></i>
                <h5 class="mb-0">Earnings / Deposit History</h5>
              </div>

              <!-- Filter Section -->
              <form method="GET" class="filter-bar row g-3 mb-4">
                <div class="col-md-3 col-6">
                  <label for="fromDate" class="form-label">From:</label>
                  <input type="date" id="fromDate" name="from" class="form-control" value="<?= htmlspecialchars($from, ENT_QUOTES, 'UTF-8') ?>">
                </div>
                <div class="col-md-3 col-6">
                  <label for="toDate" class="form-label">To:</label>
                  <input type="date" id="toDate" name="to" class="form-control" value="<?= htmlspecialchars($to, ENT_QUOTES, 'UTF-8') ?>">
                </div>
                <div class="col-md-3 col-6">
                  <label for="currency" class="form-label">Currency:</label>
                  <select id="currency" name="currency" class="form-select">
                    <option <?= $currency == 'All eCurrencies' ? 'selected' : '' ?>>All eCurrencies</option>
                    <option <?= $currency == 'Bitcoin' ? 'selected' : '' ?>>Bitcoin</option>
                    <option <?= $currency == 'Ethereum' ? 'selected' : '' ?>>Ethereum</option>
                    <option <?= $currency == 'USDT (TRC20)' ? 'selected' : '' ?>>USDT (TRC20)</option>
                  </select>
                </div>
                <div class="col-md-3 col-6 d-flex align-items-end">
                  <button type="submit" class="btn btn-gold-filter w-100">
                    <i class="bx bx-filter"></i> Filter
                  </button>
                </div>
              </form>

              <!-- Transactions Table -->
              <div class="table-responsive">
                <table class="table table-bordered text-center mb-0">
                  <thead>
                    <tr>
                      <th>Type</th>
                      <th>Currency</th>
                      <th>Amount</th>
                      <th>Description</th>
                      <th>Date</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php if ($result && $result->num_rows > 0): ?>
                      <?php while ($txRow = $result->fetch_assoc()):
                        $total += (float)($txRow['amount'] ?? 0);
                      ?>
                        <tr>
                          <td><?= htmlspecialchars((string)($txRow['type'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                          <td><?= htmlspecialchars((string)($txRow['currency'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                          <td class="text-gold fw-semibold">$<?= number_format((float)($txRow['amount'] ?? 0), 2) ?></td>
                          <td><?= htmlspecialchars((string)($txRow['description'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                          <td><?= !empty($txRow['created_at']) ? date('d M Y, H:i', strtotime((string)$txRow['created_at'])) : '' ?></td>
                        </tr>
                      <?php endwhile; ?>
                    <?php else: ?>
                      <tr>
                        <td colspan="5" class="no-transactions">No transactions found</td>
                      </tr>
                    <?php endif; ?>
                  </tbody>
                </table>
              </div>

              <!-- Total -->
              <div class="text-end mt-4">
                <div class="total-badge">
                  <span>Total:</span>
                  <span>$<?= number_format($total, 2) ?></span>
                </div>
              </div>
            </div>
          </div>
          <!-- / Content -->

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