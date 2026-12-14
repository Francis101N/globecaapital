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

  <title>Deposits | Globe Capital Assets</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  <meta name="description" content="Globe Capital Assets Client Deposit & Investment Plans" />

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
       GLOBE CAPITAL ASSETS DEPOSITS (BLACK + GOLD GLASS)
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

    .gca-section-header {
      background: linear-gradient(135deg, rgba(233, 212, 154, 0.18), rgba(214, 181, 109, 0.06));
      border: 1px solid rgba(214, 181, 109, 0.38);
      color: #E9D49A;
      border-radius: 999px;
      padding: 0.65rem 1.5rem;
      letter-spacing: 0.08em;
      font-weight: 700;
    }

    .text-gold {
      color: #E9D49A !important;
    }

    .text-muted-gold {
      color: #b6ad99 !important;
    }

    .plan-card {
      position: relative;
      background: linear-gradient(145deg, rgba(25, 22, 15, 0.88), rgba(12, 12, 11, 0.92)) !important;
      backdrop-filter: blur(18px);
      -webkit-backdrop-filter: blur(18px);
      border: 1px solid rgba(214, 181, 109, 0.22) !important;
      border-radius: 22px !important;
      color: #f8f5ec !important;
      overflow: hidden;
      transition: transform 0.28s ease, box-shadow 0.28s ease, border-color 0.28s ease;
    }

    .plan-card::before {
      content: "";
      position: absolute;
      top: 0;
      left: 14%;
      width: 72%;
      height: 1px;
      background: linear-gradient(90deg, transparent, rgba(233, 212, 154, 0.75), transparent);
      pointer-events: none;
    }

    .plan-card:hover {
      transform: translateY(-5px);
      border-color: rgba(233, 212, 154, 0.55) !important;
      box-shadow: 0 22px 48px rgba(0, 0, 0, 0.6), 0 0 28px rgba(214, 181, 109, 0.14) !important;
    }

    .plan-icon {
      font-size: 2.75rem;
      color: #E9D49A !important;
      margin-bottom: 0.85rem;
    }

    .plan-title {
      color: #fffaf0 !important;
      font-weight: 700;
      font-size: 1.25rem;
      letter-spacing: 0.02em;
    }

    .plan-duration {
      color: #b6ad99 !important;
      font-size: 0.92rem;
      margin-bottom: 0.6rem;
    }

    .plan-rate {
      font-size: 0.85rem;
      font-weight: 700;
      color: #100e09 !important;
      background: linear-gradient(135deg, #E9D49A, #B99249) !important;
      border-radius: 999px;
      padding: 0.42rem 1rem !important;
    }

    .deposit-form {
      position: relative;
      background: linear-gradient(145deg, rgba(25, 22, 15, 0.90), rgba(12, 12, 11, 0.94)) !important;
      backdrop-filter: blur(20px);
      -webkit-backdrop-filter: blur(20px);
      border: 1px solid rgba(214, 181, 109, 0.25) !important;
      border-radius: 24px !important;
      color: #f8f5ec !important;
      box-shadow: 0 24px 55px rgba(0, 0, 0, 0.58) !important;
      overflow: hidden;
    }

    .deposit-form::before {
      content: "";
      position: absolute;
      top: 0;
      left: 12%;
      width: 76%;
      height: 1px;
      background: linear-gradient(90deg, transparent, rgba(233, 212, 154, 0.8), transparent);
      pointer-events: none;
    }

    .deposit-form .form-label {
      color: #e9dfc8 !important;
    }

    .deposit-form .form-control,
    .deposit-form .form-select {
      background-color: rgba(5, 5, 5, 0.78) !important;
      color: #fffaf0 !important;
      border: 1px solid rgba(214, 181, 109, 0.26) !important;
      border-radius: 14px !important;
      padding: 0.65rem 1rem;
    }

    .deposit-form .form-control:focus,
    .deposit-form .form-select:focus {
      background-color: rgba(5, 5, 5, 0.95) !important;
      border-color: rgba(233, 212, 154, 0.65) !important;
      box-shadow: 0 0 0 3px rgba(214, 181, 109, 0.14) !important;
    }

    .deposit-form .form-control::placeholder {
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
          <!-- Content -->
          <div class="container py-5">
            <h3 class="text-center gca-section-header mx-auto d-table mb-3">
              MAKE A DEPOSIT
            </h3>
            <h5 class="text-center mb-5 fw-semibold text-gold">Our Investment Plans</h5>

            <div class="row g-4">
              <!-- BASIC PLAN -->
              <div class="col-md-6 col-lg-6">
                <div class="plan-card text-center p-4 h-100">
                  <i class="bi bi-cash-stack plan-icon d-block"></i>
                  <p class="plan-duration fw-semibold">After 24 Hours</p>
                  <h4 class="plan-title fw-bold mb-3">BASIC PLAN</h4>
                  <p class="text-muted-gold mb-1"><strong class="text-gold">Min. Investment:</strong> $100</p>
                  <p class="text-muted-gold mb-3"><strong class="text-gold">Max. Investment:</strong> $1,000</p>
                  <span class="plan-rate badge mt-2">10% Return</span>
                </div>
              </div>

              <!-- STANDARD PLAN -->
              <div class="col-md-6 col-lg-6">
                <div class="plan-card text-center p-4 h-100">
                  <i class="bi bi-briefcase plan-icon d-block"></i>
                  <p class="plan-duration fw-semibold">After 48 Hours</p>
                  <h4 class="plan-title fw-bold mb-3">STANDARD PLAN</h4>
                  <p class="text-muted-gold mb-1"><strong class="text-gold">Min. Investment:</strong> $1,000</p>
                  <p class="text-muted-gold mb-3"><strong class="text-gold">Max. Investment:</strong> $10,000</p>
                  <span class="plan-rate badge mt-2">15% Return</span>
                </div>
              </div>

              <!-- SILVER PLAN -->
              <div class="col-md-6 col-lg-6">
                <div class="plan-card text-center p-4 h-100">
                  <i class="bi bi-gem plan-icon d-block"></i>
                  <p class="plan-duration fw-semibold">1 Week</p>
                  <h4 class="plan-title fw-bold mb-3">SILVER PLAN</h4>
                  <p class="text-muted-gold mb-1"><strong class="text-gold">Min. Investment:</strong> $10,000</p>
                  <p class="text-muted-gold mb-3"><strong class="text-gold">Max. Investment:</strong> $30,000</p>
                  <span class="plan-rate badge mt-2">30% Return</span>
                </div>
              </div>

              <!-- GOLD PLAN -->
              <div class="col-md-6 col-lg-6">
                <div class="plan-card text-center p-4 h-100">
                  <i class="bi bi-trophy plan-icon d-block"></i>
                  <p class="plan-duration fw-semibold">2 Weeks / 30 Days</p>
                  <h4 class="plan-title fw-bold mb-3">GOLD PLAN</h4>
                  <p class="text-muted-gold mb-1"><strong class="text-gold">Min. Investment:</strong> $30,000</p>
                  <p class="text-muted-gold mb-3"><strong class="text-gold">Max. Investment:</strong> Unlimited</p>
                  <span class="plan-rate badge mt-2">45% Return</span>
                </div>
              </div>
            </div>

            <!-- Deposit Form -->
            <div class="deposit-form mt-5 p-4 p-md-5">
              <form action="confirm_deposit" method="POST">
                <div class="mb-3">
                  <label for="accountBalance" class="form-label fw-semibold">Account Balance</label>
                  <input type="text" class="form-control" id="accountBalance" name="accountBalance"
                    value="<?php echo '$' . number_format((float)($row['account_balance'] ?? 0), 2); ?>"
                    placeholder="$0.00" readonly>
                </div>

                <div class="mb-3">
                  <label for="package" class="form-label fw-semibold">Select Package</label>
                  <select class="form-select" id="package" name="package" required>
                    <option value="">-- Select Investment Plan --</option>
                    <option value="BASIC PLAN">BASIC PLAN</option>
                    <option value="STANDARD PLAN">STANDARD PLAN</option>
                    <option value="SILVER PLAN">SILVER PLAN</option>
                    <option value="GOLD PLAN">GOLD PLAN</option>
                  </select>
                </div>

                <div class="mb-3">
                  <label for="paymentMethod" class="form-label fw-semibold">Select Payment Method</label>
                  <select class="form-select" id="paymentMethod" name="payment_method" required>
                    <option value="">-- Choose Payment Method --</option>
                    <option value="Bitcoin">Bitcoin</option>
                    <option value="Ethereum">Ethereum</option>
                    <option value="USDT">USDT (Tether)</option>
                    <option value="USDC_ERC20">USDC (ERC20)</option>
                  </select>
                </div>

                <div class="mb-3">
                  <label for="amount" class="form-label fw-semibold">Enter Amount</label>
                  <input type="number" step="any" min="1" class="form-control" id="amount" name="amount"
                    placeholder="Enter amount to deposit" required>
                </div>

                <div class="text-center mt-4">
                  <button type="submit" class="btn btn-gold-submit px-5 py-2">Proceed to Deposit</button>
                </div>
              </form>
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