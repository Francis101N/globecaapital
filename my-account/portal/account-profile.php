<?php
ob_start();
session_start();

error_reporting(0);
ini_set('display_errors', 0);

include('connect.php');

if (!isset($_SESSION['account_user']) || empty($_SESSION['account_user'])) {
  header("Location: ../../account/index?error=session_expired");
  exit;
}

$username = $_SESSION['account_user'];
$row = [
  'account_id' => '',
  'date_created' => '',
  'username' => $username,
  'surname' => '',
  'firstname' => '',
  'middlename' => '',
  'sex' => '',
  'dob' => '',
  'address' => '',
  'email' => '',
  'phone' => '',
  'bitcoin_address' => '',
  'usdt_address' => '',
  'eth_address' => '',
  'usdcErc20_address' => '',
  'passport' => ''
];

$stmt_user = $conn->prepare("SELECT * FROM registration WHERE username = ? LIMIT 1");
if ($stmt_user) {
  $stmt_user->bind_param("s", $username);
  $stmt_user->execute();
  $res_user = $stmt_user->get_result();
  if ($res_user && $fetched = $res_user->fetch_assoc()) {
    $row = array_merge($row, $fetched);
  }
  $stmt_user->close();
}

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

  <title>Account Profile | Globe Capital Assets</title>

  <meta name="description" content="Globe Capital Assets Client Account Profile" />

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

  <!-- Helpers -->
  <script src="../assets/vendor/js/helpers.js"></script>
  <script src="../assets/js/config.js"></script>

  <style>
    /* =========================================================
       GLOBE CAPITAL ASSETS ACCOUNT PROFILE (BLACK + GOLD GLASS)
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

    .nav-pills .nav-link.active {
      background: linear-gradient(135deg, #E9D49A, #B99249) !important;
      color: #100e09 !important;
      font-weight: 700;
      border: 1px solid rgba(233, 212, 154, 0.65);
      border-radius: 999px;
      padding: 0.5rem 1.25rem;
    }

    .card {
      position: relative;
      background: linear-gradient(145deg, rgba(25, 22, 15, 0.88), rgba(12, 12, 11, 0.92)) !important;
      backdrop-filter: blur(18px);
      -webkit-backdrop-filter: blur(18px);
      border: 1px solid rgba(214, 181, 109, 0.24) !important;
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
      background: transparent !important;
      color: #E9D49A !important;
      border-bottom: 1px solid rgba(214, 181, 109, 0.18) !important;
      font-weight: 700;
    }

    #uploadedAvatar {
      border: 2px solid rgba(233, 212, 154, 0.6);
      box-shadow: 0 0 20px rgba(214, 181, 109, 0.16);
    }

    .form-label {
      color: #e9dfc8 !important;
      font-weight: 600;
      font-size: 0.82rem;
      letter-spacing: 0.04em;
    }

    .form-control {
      background-color: rgba(5, 5, 5, 0.78) !important;
      color: #fffaf0 !important;
      border: 1px solid rgba(214, 181, 109, 0.26) !important;
      border-radius: 12px !important;
      padding: 0.6rem 0.9rem;
    }

    .form-control:focus {
      background-color: rgba(5, 5, 5, 0.95) !important;
      border-color: rgba(233, 212, 154, 0.65) !important;
      box-shadow: 0 0 0 3px rgba(214, 181, 109, 0.14) !important;
    }

    .form-control[readonly] {
      background-color: rgba(25, 22, 15, 0.55) !important;
      color: #b6ad99 !important;
    }

    .btn-gold-update {
      background: linear-gradient(135deg, #E9D49A, #B99249) !important;
      color: #100e09 !important;
      border: 1px solid rgba(233, 212, 154, 0.65) !important;
      border-radius: 999px !important;
      font-weight: 700;
      letter-spacing: 0.04em;
      padding: 0.5rem 1.4rem;
    }

    .btn-gold-update:hover {
      background: linear-gradient(135deg, #f2dfad, #c49a4b) !important;
      box-shadow: 0 0 20px rgba(214, 181, 109, 0.25) !important;
    }

    .btn-gold-reset {
      background: rgba(255, 255, 255, 0.04) !important;
      color: #e9dfc8 !important;
      border: 1px solid rgba(214, 181, 109, 0.35) !important;
      border-radius: 999px !important;
      font-weight: 600;
      padding: 0.5rem 1.3rem;
    }

    .btn-gold-reset:hover {
      background: rgba(214, 181, 109, 0.12) !important;
      color: #fffaf0 !important;
    }

    hr {
      border-color: rgba(214, 181, 109, 0.18) !important;
      opacity: 1;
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
            <h4 class="fw-bold py-3 mb-4">
              <span class="text-muted-gold fw-light">Account Information /</span>
              <span class="text-gold">My Profile</span>
            </h4>

            <div class="row">
              <div class="col-md-12">
                <ul class="nav nav-pills d-flex flex-row mb-3">
                  <li class="nav-item">
                    <a class="nav-link active" href="javascript:void(0);">
                      <i class="bx bx-user me-1"></i> Account
                    </a>
                  </li>
                </ul>

                <div class="card mb-4">
                  <h5 class="card-header">Profile Details</h5>
                  <!-- Account -->
                  <div class="card-body">
                    <div class="d-flex align-items-start align-items-sm-center gap-4">
                      <img
                        src="<?php echo $passportSrc; ?>"
                        alt="user-avatar"
                        class="d-block rounded"
                        height="100"
                        width="100"
                        id="uploadedAvatar" />
                    </div>
                  </div>

                  <div class="row pb-3">
                    <div class="ps-4 col-12 col-lg-6 col-md-6">
                      <span class="fs-6 text-gold"><b>Account ID:</b></span>
                      <small class="fs-6 text-white"><?php echo esc($row['account_id']); ?></small>
                    </div>
                    <div class="ps-4 col-12 col-lg-6 col-md-6">
                      <span class="fs-6 text-gold"><b>Account opened:</b></span>
                      <small class="fs-6 text-white"><?php echo esc($row['date_created']); ?></small>
                    </div>
                  </div>

                  <hr class="my-0" />

                  <div class="card-body">
                    <form id="formAccountSettings" method="POST" action="update_profile" enctype="multipart/form-data"
                      onsubmit="return confirm('Are you sure you want to update your Profile?');">
                      <?php
                      if (!empty($success)) {
                        echo '
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                          ' . esc($success) . '
                          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>';
                      }

                      if (!empty($error)) {
                        echo '
                        <div class="alert alert-warning alert-dismissible fade show" role="alert">
                          ' . esc($error) . '
                          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>';
                      }
                      ?>

                      <div class="row">
                        <div class="mb-3 col-md-6">
                          <label for="username" class="form-label">USERNAME</label>
                          <input class="form-control" type="text" name="username" id="username"
                            value="<?php echo esc($row['username']); ?>" />
                        </div>

                        <div class="mb-3 col-md-6">
                          <label for="surName" class="form-label">Surname</label>
                          <input class="form-control" type="text" name="lastName" id="surName"
                            value="<?php echo esc($row['surname']); ?>" />
                        </div>

                        <div class="mb-3 col-md-6">
                          <label for="firstName" class="form-label">First Name</label>
                          <input class="form-control" type="text" id="firstName" name="firstName"
                            value="<?php echo esc($row['firstname']); ?>" autofocus />
                        </div>

                        <div class="mb-3 col-md-6">
                          <label for="middleName" class="form-label">Middle Name</label>
                          <input class="form-control" type="text" id="middleName" name="middleName"
                            value="<?php echo esc($row['middlename']); ?>" />
                        </div>

                        <div class="mb-3 col-md-6">
                          <label for="sex" class="form-label">Sex</label>
                          <input class="form-control" type="text" id="sex" name="sex"
                            value="<?php echo esc($row['sex']); ?>" readonly />
                        </div>

                        <div class="mb-3 col-md-6">
                          <label for="dob" class="form-label">Date of Birth</label>
                          <input class="form-control" type="text" id="dob" name="dob"
                            value="<?php echo esc($row['dob']); ?>" readonly />
                        </div>

                        <div class="mb-3 col-md-6">
                          <label for="address" class="form-label">Address</label>
                          <input type="text" class="form-control" id="address" name="address"
                            value="<?php echo esc($row['address']); ?>" />
                        </div>

                        <div class="mb-3 col-md-6">
                          <label for="email" class="form-label">E-mail</label>
                          <input class="form-control" type="text" id="email" name="email"
                            value="<?php echo esc($row['email']); ?>" />
                        </div>

                        <div class="mb-3 col-md-6">
                          <label class="form-label" for="phoneNumber">Phone Number</label>
                          <div class="input-group input-group-merge">
                            <input type="text" id="phoneNumber" name="phoneNumber" class="form-control"
                              value="<?php echo esc($row['phone']); ?>" />
                          </div>
                        </div>

                        <div class="mb-3 col-md-6">
                          <label for="btc-address" class="form-label">BITCOIN ADDRESS</label>
                          <input type="text" class="form-control" id="btc-address" name="btc-address"
                            value="<?php echo esc($row['bitcoin_address']); ?>" />
                        </div>

                        <div class="mb-3 col-md-6">
                          <label for="usdt_address" class="form-label">USDT ADDRESS</label>
                          <input type="text" class="form-control" id="usdt_address" name="usdt_address"
                            value="<?php echo esc($row['usdt_address']); ?>" />
                        </div>

                        <div class="mb-3 col-md-6">
                          <label for="eth_address" class="form-label">ETH ADDRESS</label>
                          <input type="text" class="form-control" id="eth_address" name="eth_address"
                            value="<?php echo esc(trim((string)($row['eth_address'] ?? ''))); ?>" />
                        </div>

                        <div class="mb-3 col-md-6">
                          <label for="usdc_address" class="form-label">USDC ERC20</label>
                          <input type="text" class="form-control" id="usdc_address" name="usdc_address"
                            value="<?php echo esc(trim((string)($row['usdcErc20_address'] ?? ''))); ?>" />
                        </div>
                      </div>

                      <div class="mt-2 d-flex gap-2">
                        <button type="submit" class="btn btn-gold-update btn-sm">
                          <i class="bx bx-check me-1"></i> Update
                        </button>
                        <button type="reset" class="btn btn-gold-reset btn-sm">
                          <i class="bx bx-reset me-1"></i> Reset
                        </button>
                      </div>
                    </form>
                  </div>
                  <!-- /Account -->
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

  <!-- Main JS -->
  <script src="../assets/js/main.js"></script>

  <!-- Page JS -->
  <script src="../assets/js/pages-account-settings-account.js"></script>

  <script async defer src="https://buttons.github.io/buttons.js"></script>
</body>

</html>