<?php
ob_start();
session_start();

include('connect.php');

if (!isset($_SESSION['account_user']) || empty($_SESSION['account_user'])) {
  header("Location: ../../account/index?error=session_expired");
  exit;
}

$current_user = $_SESSION['account_user'];

$row = [
  'username' => $current_user,
  'passport' => ''
];

$stmt_user = $conn->prepare("SELECT * FROM registration WHERE username = ? LIMIT 1");
if ($stmt_user) {
  $stmt_user->bind_param("s", $current_user);
  $stmt_user->execute();
  $res_user = $stmt_user->get_result();
  if ($res_user && $fetched = $res_user->fetch_assoc()) {
    $row = $fetched;
  }
  $stmt_user->close();
}

$query = "SELECT * FROM registration WHERE ref = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("s", $current_user);
$stmt->execute();
$results = $stmt->get_result();

$sql = "SELECT COUNT(*) AS total_referrals, 
               COALESCE(SUM(total_referral_bonus), 0) AS total_earnings
        FROM registration
        WHERE ref = ?";

$stmt_stats = $conn->prepare($sql);
if (!$stmt_stats) {
  die("Query error: " . $conn->error);
}

$stmt_stats->bind_param("s", $current_user);
$stmt_stats->execute();
$result_stats = $stmt_stats->get_result();
$data = $result_stats ? $result_stats->fetch_assoc() : [];
$stmt_stats->close();

$total_referrals = (int)($data['total_referrals'] ?? 0);
$total_earnings = (float)($data['total_earnings'] ?? 0.00);

if ($total_referrals >= 20 || $total_earnings >= 200) {
  $referral_level = "Level 3 (20%)";
} elseif ($total_referrals >= 10 || $total_earnings >= 100) {
  $referral_level = "Level 2 (15%)";
} elseif ($total_referrals >= 5 || $total_earnings >= 50) {
  $referral_level = "Level 1 (10%)";
} else {
  $referral_level = "Starter (0%)";
}

$safeUser = htmlspecialchars((string)$current_user, ENT_QUOTES, 'UTF-8');
$safeFullname = htmlspecialchars((string)($_SESSION['fullname'] ?? $current_user), ENT_QUOTES, 'UTF-8');
$passportSrc = !empty($row['passport'])
  ? '../../account/' . htmlspecialchars((string)$row['passport'], ENT_QUOTES, 'UTF-8')
  : '../assets/img/avatars/1.png';

$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$referralUrl = $scheme . '://' . $host . '/account/register?ref=' . rawurlencode((string)($row['username'] ?? $current_user));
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

  <title>Referrals | Globe Capital Assets</title>

  <meta name="description" content="Globe Capital Assets Client Referral Program" />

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
       GLOBE CAPITAL ASSETS REFERRALS (BLACK + GOLD GLASS)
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
      background: linear-gradient(145deg, rgba(25, 22, 15, 0.88), rgba(12, 12, 11, 0.92)) !important;
      backdrop-filter: blur(18px);
      -webkit-backdrop-filter: blur(18px);
      border: 1px solid rgba(214, 181, 109, 0.28);
      padding: 22px;
      border-radius: 20px;
      margin-bottom: 24px;
      box-shadow: 0 18px 40px rgba(0, 0, 0, 0.5);
    }

    .info-box h5 {
      color: #b6ad99 !important;
      font-weight: 600;
      font-size: 0.82rem;
      letter-spacing: 0.08em;
      text-transform: uppercase;
      margin-bottom: 0.45rem;
    }

    .card,
    .card-custom {
      position: relative;
      border: 1px solid rgba(214, 181, 109, 0.24) !important;
      border-radius: 22px !important;
      background: linear-gradient(145deg, rgba(25, 22, 15, 0.88), rgba(12, 12, 11, 0.92)) !important;
      backdrop-filter: blur(18px);
      -webkit-backdrop-filter: blur(18px);
      box-shadow: 0 20px 45px rgba(0, 0, 0, 0.52), inset 0 1px 0 rgba(255, 232, 180, 0.08) !important;
      color: #f8f5ec !important;
      overflow: hidden;
      margin-bottom: 28px;
      transition: transform 0.25s ease, box-shadow 0.25s ease;
    }

    .card::before,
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

    .card:hover {
      transform: translateY(-2px);
      box-shadow: 0 24px 52px rgba(0, 0, 0, 0.6) !important;
    }

    .section-header,
    .gca-card-header {
      background: linear-gradient(90deg, rgba(214, 181, 109, 0.20), rgba(25, 22, 15, 0.92)) !important;
      color: #E9D49A !important;
      padding: 13px 20px;
      border-bottom: 1px solid rgba(214, 181, 109, 0.22) !important;
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .section-header i,
    .gca-card-header i {
      font-size: 1.45rem;
      color: #E9D49A;
    }

    .ref-link {
      font-size: 0.92rem;
      background-color: rgba(5, 5, 5, 0.82);
      border: 1px solid rgba(214, 181, 109, 0.28);
      border-radius: 14px;
      padding: 8px 10px 8px 14px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 10px;
    }

    .ref-link input {
      background: transparent;
      color: #fffaf0;
      border: none;
      outline: none;
      width: 100%;
    }

    .copy-btn {
      background: linear-gradient(135deg, #E9D49A, #B99249);
      color: #100e09;
      border: 1px solid rgba(233, 212, 154, 0.65);
      padding: 8px 16px;
      border-radius: 999px;
      font-weight: 700;
      font-size: 0.82rem;
      letter-spacing: 0.04em;
      cursor: pointer;
      white-space: nowrap;
      transition: all 0.2s ease;
    }

    .copy-btn:hover {
      background: linear-gradient(135deg, #f2dfad, #c49a4b);
      box-shadow: 0 0 18px rgba(214, 181, 109, 0.25);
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

          <li class="menu-item active">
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
            <h2 class="text-center mb-4 fw-bold text-gold">Your Referrals</h2>

            <!-- Referral Summary -->
            <div class="info-box">
              <div class="row text-center">
                <div class="col-md-4 mb-3 mb-md-0">
                  <h5>Total Referrals</h5>
                  <p class="fs-5 fw-semibold text-white mb-0">
                    <?php echo $total_referrals; ?>
                  </p>
                </div>

                <div class="col-md-4 mb-3 mb-md-0">
                  <h5>Total Referral Earnings</h5>
                  <p class="fs-5 fw-semibold text-success mb-0">
                    $<?php echo number_format($total_earnings, 2); ?>
                  </p>
                </div>

                <div class="col-md-4">
                  <h5>Referral Level</h5>
                  <p class="fs-5 fw-semibold text-gold mb-0">
                    <?php echo htmlspecialchars($referral_level, ENT_QUOTES, 'UTF-8'); ?>
                  </p>
                </div>
              </div>
            </div>

            <!-- Referral Link -->
            <div class="card-custom">
              <div class="section-header">
                <i class="bx bx-link-alt"></i>
                <h5 class="mb-0 text-gold">Your Referral Link</h5>
              </div>
              <div class="p-4">
                <div class="ref-link mb-3">
                  <input type="text" id="refLink" readonly value="<?php echo htmlspecialchars($referralUrl, ENT_QUOTES, 'UTF-8'); ?>">
                  <button type="button" class="copy-btn" onclick="copyLink()">Copy</button>
                </div>
                <p class="text-muted-gold small mb-0">
                  Share this link with friends. When they sign up and invest, you earn referral commissions automatically.
                </p>
              </div>
            </div>

            <!-- Referral History -->
            <div class="card border-0">
              <div class="gca-card-header d-flex align-items-center justify-content-center">
                <i class="bx bx-user-circle fs-4 me-2"></i>
                <h5 class="mb-0 fw-bold text-gold">Referral History</h5>
              </div>

              <div class="card-body p-4">
                <div class="table-responsive">
                  <table class="table table-bordered align-middle text-center mb-0">
                    <thead>
                      <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Date Registered</th>
                        <th>Referral Bonus ($)</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php
                      if ($results && $results->num_rows > 0) {
                        $count = 1;
                        while ($row2 = $results->fetch_assoc()) {
                          echo "<tr>";
                          echo "<td>" . $count++ . "</td>";
                          echo "<td>" . htmlspecialchars((string)($row2['username'] ?? ''), ENT_QUOTES, 'UTF-8') . "</td>";
                          echo "<td>" . htmlspecialchars((string)($row2['email'] ?? ''), ENT_QUOTES, 'UTF-8') . "</td>";
                          echo "<td>" . htmlspecialchars((string)($row2['date_created'] ?? ''), ENT_QUOTES, 'UTF-8') . "</td>";
                          echo "<td class='text-gold fw-semibold'>$" . number_format((float)($row2['total_referral_bonus'] ?? 0), 2) . "</td>";
                          echo "</tr>";
                        }
                      } else {
                        echo '<tr>
                                <td colspan="5" class="text-muted-gold py-4 fst-italic">You haven’t referred anyone yet.</td>
                              </tr>';
                      }
                      ?>
                    </tbody>
                  </table>
                </div>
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

          <script>
            function copyLink() {
              const refInput = document.getElementById('refLink');
              if (!refInput) return;
              if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(refInput.value)
                  .then(() => alert('Referral link copied to clipboard!'))
                  .catch(() => fallbackCopy(refInput));
              } else {
                fallbackCopy(refInput);
              }
            }

            function fallbackCopy(inputEl) {
              inputEl.select();
              inputEl.setSelectionRange(0, 99999);
              document.execCommand('copy');
              alert('Referral link copied to clipboard!');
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