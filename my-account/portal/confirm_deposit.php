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

// Collect inputs
$package = $_POST['package'] ?? '';
$payment_method = $_POST['payment_method'] ?? '';
$amount = floatval($_POST['amount'] ?? 0);

// Define profit rates per plan
$profitRates = [
  'BASIC PLAN' => 0.10,
  'STANDARD PLAN' => 0.15,
  'SILVER PLAN' => 0.30,
  'GOLD PLAN' => 0.45
];

// Calculate profit
$profit = isset($profitRates[$package]) ? $amount * $profitRates[$package] : 0.00;

// Format for display
$profit_display = number_format($profit, 2);
$amount_display = number_format($amount, 2);

// Define wallet addresses for each payment method
$walletAddresses = [
  'Bitcoin' => 'bc1qrzdnsecuv6j5yxapf2d879rt05hd52zltghc8n',
  'Ethereum' => '0xd201F741769d742b52bCAc919b700DF6e692a380',
  'USDT' => 'TQGoQYn54VzUgB8RumRMuLnyAisS31yoqW',
  'USDC_ERC20' => '0x7Cbfb53dD3fa08ac98c92cca034e0Cc0Ea7703BD'
];

// Get wallet address based on selected method
$walletAddress = $walletAddresses[$payment_method] ?? 'N/A';

function esc($val)
{
  return htmlspecialchars((string)($val ?? ''), ENT_QUOTES, 'UTF-8');
}

$safeUser = esc($username);
$safeFullname = esc($_SESSION['fullname'] ?? $username);
$passportSrc = !empty($row['passport'])
  ? '../../account/' . esc($row['passport'])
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

  <title>Confirm Deposit | Globe Capital Assets</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  <meta name="description" content="Globe Capital Assets Deposit Confirmation" />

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
       GLOBE CAPITAL ASSETS CONFIRM DEPOSIT (BLACK + GOLD GLASS)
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

    .card {
      position: relative;
      background: linear-gradient(145deg, rgba(25, 22, 15, 0.88), rgba(12, 12, 11, 0.92)) !important;
      backdrop-filter: blur(18px);
      -webkit-backdrop-filter: blur(18px);
      border: 1px solid rgba(214, 181, 109, 0.25) !important;
      border-radius: 22px !important;
      box-shadow: 0 22px 50px rgba(0, 0, 0, 0.55), inset 0 1px 0 rgba(255, 232, 180, 0.08) !important;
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
      background: linear-gradient(90deg, transparent, rgba(233, 212, 154, 0.75), transparent);
      pointer-events: none;
    }

    .card-header {
      background: linear-gradient(90deg, rgba(214, 181, 109, 0.18), rgba(25, 22, 15, 0.92)) !important;
      color: #E9D49A !important;
      border-bottom: 1px solid rgba(214, 181, 109, 0.22) !important;
    }

    .alert-gold-info {
      background: rgba(214, 181, 109, 0.10) !important;
      border: 1px solid rgba(214, 181, 109, 0.35) !important;
      color: #E9D49A !important;
    }

    .table {
      --bs-table-bg: transparent;
      --bs-table-color: #f8f5ec;
      --bs-table-border-color: rgba(214, 181, 109, 0.18);
    }

    .table th.summary-label {
      background-color: rgba(214, 181, 109, 0.10) !important;
      color: #E9D49A !important;
      border-color: rgba(214, 181, 109, 0.18) !important;
      font-weight: 600;
    }

    .table td {
      color: #fffaf0 !important;
      border-color: rgba(214, 181, 109, 0.16) !important;
    }

    .wallet-code-box {
      background: rgba(5, 5, 5, 0.85);
      border: 1px solid rgba(214, 181, 109, 0.25);
      border-radius: 12px;
      padding: 10px 14px;
    }

    .btn-gold-primary {
      background: linear-gradient(135deg, #E9D49A, #B99249) !important;
      color: #100e09 !important;
      border: 1px solid rgba(233, 212, 154, 0.65) !important;
      border-radius: 999px !important;
      font-weight: 700;
      letter-spacing: 0.04em;
    }

    .btn-gold-primary:hover {
      background: linear-gradient(135deg, #f2dfad, #c49a4b) !important;
      box-shadow: 0 0 22px rgba(214, 181, 109, 0.25) !important;
    }

    .btn-gold-outline {
      background: rgba(255, 255, 255, 0.04) !important;
      color: #E9D49A !important;
      border: 1px solid rgba(214, 181, 109, 0.42) !important;
      border-radius: 999px !important;
      font-weight: 600;
    }

    .btn-gold-outline:hover {
      background: rgba(214, 181, 109, 0.14) !important;
      color: #fffaf0 !important;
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

          <li class="menu-item active">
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
          <div class="container-xxl flex-grow-1 container-p-y">
            <!-- Page Title -->
            <div class="d-flex justify-content-between align-items-center mb-4">
              <h4 class="fw-bold mb-0 text-gold">Deposit Confirmation</h4>
              <a href="deposit" class="btn btn-gold-outline btn-sm px-3 py-2">
                <i class="bx bx-arrow-back me-1"></i> Back
              </a>
            </div>

            <!-- Confirmation Card -->
            <div class="card border-0">
              <div class="card-header py-3">
                <h5 class="mb-0 fw-semibold text-gold">Review Your Deposit Details</h5>
              </div>
              <div class="card-body p-4">
                <!-- Summary Banner -->
                <div class="alert alert-gold-info mb-4 text-center rounded-3">
                  <strong>Note:</strong> Please review the details carefully before confirming your deposit.
                </div>

                <!-- Deposit Summary Table -->
                <div class="table-responsive">
                  <table class="table table-bordered align-middle mb-4">
                    <tbody>
                      <tr>
                        <th class="summary-label" style="width: 38%">Investment Plan</th>
                        <td class="text-gold fw-semibold"><?php echo esc($package); ?></td>
                      </tr>
                      <tr>
                        <th class="summary-label">Expected Profit</th>
                        <td class="text-success fw-semibold">$<?php echo $profit_display; ?></td>
                      </tr>
                      <tr>
                        <th class="summary-label">Principal Return</th>
                        <td>Yes</td>
                      </tr>
                      <tr>
                        <th class="summary-label">Principal Withdraw</th>
                        <td class="text-muted-gold">Not Available</td>
                      </tr>
                      <tr>
                        <th class="summary-label">Deposit Amount</th>
                        <td class="fw-bold text-gold">$<?php echo $amount_display; ?></td>
                      </tr>
                      <tr>
                        <th class="summary-label">Payment Method</th>
                        <td><?php echo esc($payment_method); ?></td>
                      </tr>
                      <tr>
                        <th class="summary-label">Wallet Address</th>
                        <td>
                          <div class="wallet-code-box d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                            <span class="text-gold fw-semibold text-break" id="walletAddress">
                              <?php echo esc($walletAddress); ?>
                            </span>
                            <button type="button" class="btn btn-sm btn-gold-outline px-3"
                              onclick='copyWalletAddress(<?php echo json_encode($walletAddress, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>)'>
                              <i class="bx bx-copy me-1"></i> Copy
                            </button>
                          </div>
                          <small class="text-warning">Copy the address and make payment into it before clicking the Confirm Deposit button.</small>
                        </td>
                      </tr>
                    </tbody>
                  </table>
                </div>

                <!-- Copy success alert -->
                <div id="copyAlert" class="alert alert-success text-center py-2 mt-3"
                  style="display:none; font-size:14px;">
                  ✅ Wallet address copied successfully!
                </div>

                <!-- Action Buttons -->
                <form action="proc_deposit" method="POST"
                  onsubmit="return confirm('Are you sure you have made the transfer and want to proceed?');">
                  <input type="hidden" name="package" value="<?php echo esc($package); ?>">
                  <input type="hidden" name="payment_method" value="<?php echo esc($payment_method); ?>">
                  <input type="hidden" name="amount" value="<?php echo esc($amount); ?>">

                  <div class="text-center mt-4 d-flex flex-wrap justify-content-center gap-3">
                    <button type="submit" class="btn btn-gold-primary px-4 py-2">
                      <i class="bx bx-check-circle me-1"></i> Confirm Deposit
                    </button>
                    <a href="deposit" class="btn btn-gold-outline px-4 py-2">
                      <i class="bx bx-x-circle me-1"></i> Cancel
                    </a>
                  </div>
                </form>
              </div>
            </div>
          </div>

          <!-- Footer -->
          <footer class="content-footer footer bg-footer-theme mt-4">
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

            function showCopySuccess() {
              const alertBox = document.getElementById('copyAlert');
              if (!alertBox) return;
              alertBox.style.display = 'block';
              setTimeout(() => {
                alertBox.style.display = 'none';
              }, 2000);
            }

            function copyWalletAddress(address) {
              if (!address || address === 'N/A') return;
              if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(address)
                  .then(showCopySuccess)
                  .catch(() => fallbackCopyText(address));
              } else {
                fallbackCopyText(address);
              }
            }

            function fallbackCopyText(text) {
              const tempInput = document.createElement('textarea');
              tempInput.value = text;
              tempInput.setAttribute('readonly', '');
              tempInput.style.position = 'absolute';
              tempInput.style.left = '-9999px';
              document.body.appendChild(tempInput);
              tempInput.select();
              document.execCommand('copy');
              document.body.removeChild(tempInput);
              showCopySuccess();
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