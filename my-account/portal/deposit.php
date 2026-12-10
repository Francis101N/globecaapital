<?php
ob_start();
session_start();

include('connect.php');

if (!isset($_SESSION['account_user']) || empty($_SESSION['account_user'])) {
  header("Location: ../../account/index?error=session_expired");
  exit;
}


$que = "select * from registration where username = '" . $_SESSION['account_user'] . "'";
$res = mysqli_query($conn, $que);
$row = mysqli_fetch_array($res);

?>
<!DOCTYPE html>

<!-- =========================================================
* Sneat - Bootstrap 5 HTML Admin Template - Pro | v1.0.0
==============================================================

* Product Page: https://themeselection.com/products/sneat-bootstrap-html-admin-template/
* Created by: ThemeSelection
* License: You must have a valid license purchased in order to legally use the theme for your project.
* Copyright ThemeSelection (https://themeselection.com)

=========================================================
 -->
<!-- beautify ignore:start -->
<html
  lang="en"
  class="light-style layout-menu-fixed"
  dir="ltr"
  data-theme="theme-default"
  data-assets-path="../assets/"
  data-template="vertical-menu-template-free"
>
  <head>
    <meta charset="utf-8" />
    <meta
      name="viewport"
      content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0"
    />

    <title>Deposits | Sovereign Nexar Capital</title>
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
     <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <meta name="description" content="" />

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="./img/edited.png" />

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap"
      rel="stylesheet"
    />

    <!-- Icons. Uncomment required icon fonts -->
    <link rel="stylesheet" href="../assets/vendor/fonts/boxicons.css" />

    <!-- Core CSS -->
    <link rel="stylesheet" href="../assets/vendor/css/core.css" class="template-customizer-core-css" />
    <link rel="stylesheet" href="../assets/vendor/css/theme-default.css" class="template-customizer-theme-css" />
    <link rel="stylesheet" href="../assets/css/demo.css" />

    <!-- Vendors CSS -->
    <link rel="stylesheet" href="../assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css" />

    <link rel="stylesheet" href="../assets/vendor/libs/apex-charts/apex-charts.css" />

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    

    <!-- Page CSS -->

    <!-- Helpers -->
    <script src="../assets/vendor/js/helpers.js"></script>

    <script src="../assets/js/config.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

  </head>
<style>
    body {
      background-color: #f8f9fa;
      font-family: 'Poppins', sans-serif;
    }
.plan-card {
  transition: transform 0.3s ease, box-shadow 0.3s ease;
  background-color: #fff;
}

.plan-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 5px 15px rgba(30, 144, 255, 0.2);
}
    .plan-icon {
      font-size: 3rem;
      color: #2e95c4;
      margin-bottom: 15px;
    }
    .plan-title {
      color: #2e95c4;
      font-weight: 700;
      font-size: 1.3rem;
    }
    .plan-duration {
      color: #6c757d;
      font-size: 1rem;
      margin-bottom: 10px;
    }
.plan-rate {
  font-size: 1rem;
  border-radius: 8px;
}

.deposit-form {
  background-color: #ffffff;
  border-top: 4px solid #2e95c4;
}

  </style>
  <body>
    <!-- Layout wrapper -->
    <div class="layout-wrapper layout-content-navbar">
      <div class="layout-container">
        <!-- Menu -->

        <aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
          <div class="app-brand demo">
            <a href="index.html" class="app-brand-link">
              <span class="app-brand-logo demo">
                <img src="./img/logo (3).png" alt="" width="120px">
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
              <a href="https://sovereignnexarcapital.net/" class="menu-link">
                 <i class="menu-icon tf-icons bx bx-home-circle"></i>
                  <div data-i18n="Homepage">Home Page</div>
              </a>
            </li>
            <li class="menu-item ">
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
            
            <!-- information -->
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
              <a
                href="customer-care"
                target="#"
                class="menu-link"
              >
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
            id="layout-navbar"
          >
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
                    aria-label="Search..."
                  />
                </div>
              </div>
              <!-- /Search -->

              <ul class="navbar-nav flex-row align-items-center ms-auto">
                <!-- Place this tag where you want the button to render. -->
                
                <!-- User -->
                <li class="nav-item navbar-dropdown dropdown-user dropdown">
                  <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);" data-bs-toggle="dropdown">
                    <div class="avatar avatar-online">
                      <img src="../../account/<?php echo ($row['passport']); ?>" alt class="rounded-circle" />
                    </div>
                  </a>
                  <ul class="dropdown-menu dropdown-menu-end">
                    <li>
                      <a class="dropdown-item" href="#">
                        <div class="d-flex">
                          <div class="flex-shrink-0 me-3">
                            <div class="avatar avatar-online">
                              <img src="../../account/<?php echo ($row['passport']); ?>" alt class="rounded-circle" />
                            </div>
                          </div>
                          <div class="flex-grow-1">
                            <span class="fw-semibold d-block"><?php echo $_SESSION['fullname']; ?></span>
                            <small class="text-muted"><?php echo $_SESSION['account_user']; ?></small>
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
                <!--/ User -->
              </ul>
            </div>
          </nav>

          <!-- / Navbar -->

          <!-- Content wrapper -->
          <div class="content-wrapper">
  <!-- Content -->
  <div class="container py-5">
    <h3 class="text-center" style="background-color: #1a74da; color: white; padding: 6px;">
      MAKE A DEPOSIT
    </h3>
    <h5 class="text-center mb-5 fw-bold text-primary">Our Investment Plans</h5>

    <div class="row g-4">
      <!-- BASIC PLAN -->
      <div class="col-md-6 col-lg-6">
        <div class="plan-card text-center p-4 border rounded-3 shadow-sm">
          <i class="bi bi-cash-stack plan-icon fs-1 text-primary mb-3"></i>
          <p class="plan-duration fw-semibold text-secondary">After 24 Hours</p>
          <h4 class="plan-title fw-bold text-dark">BASIC PLAN</h4>
          <p><strong>Min. Investment:</strong> $100</p>
          <p><strong>Max. Investment:</strong> $1,000</p>
          <span class="plan-rate badge bg-primary p-2 mt-2">10% Return</span>
        </div>
      </div>

      <!-- STANDARD PLAN -->
      <div class="col-md-6 col-lg-6">
        <div class="plan-card text-center p-4 border rounded-3 shadow-sm">
          <i class="bi bi-briefcase plan-icon fs-1 text-primary mb-3"></i>
          <p class="plan-duration fw-semibold text-secondary">After 48 Hours</p>
          <h4 class="plan-title fw-bold text-dark">STANDARD PLAN</h4>
          <p><strong>Min. Investment:</strong> $1,000</p>
          <p><strong>Max. Investment:</strong> $10,000</p>
          <span class="plan-rate badge bg-primary p-2 mt-2">15% Return</span>
        </div>
      </div>

      <!-- SILVER PLAN -->
      <div class="col-md-6 col-lg-6">
        <div class="plan-card text-center p-4 border rounded-3 shadow-sm">
          <i class="bi bi-gem plan-icon fs-1 text-primary mb-3"></i>
          <p class="plan-duration fw-semibold text-secondary">1 week</p>
          <h4 class="plan-title fw-bold text-dark">SILVER PLAN</h4>
          <p><strong>Min. Investment:</strong> $10,000</p>
          <p><strong>Max. Investment:</strong> $30,000</p>
          <span class="plan-rate badge bg-primary p-2 mt-2">30% Return</span>
        </div>
      </div>

      <!-- GOLD PLAN -->
      <div class="col-md-6 col-lg-6">
        <div class="plan-card text-center p-4 border rounded-3 shadow-sm">
          <i class="bi bi-trophy plan-icon fs-1 text-primary mb-3"></i>
          <p class="plan-duration fw-semibold text-secondary">2 weeks/30 Days</p>
          <h4 class="plan-title fw-bold text-dark">GOLD PLAN</h4>
          <p><strong>Min. Investment:</strong> $30,000</p>
          <p><strong>Max. Investment:</strong> Unlimited</p>
          <span class="plan-rate badge bg-primary p-2 mt-2">45% Return</span>
        </div>
      </div>
    </div>

    <!-- Deposit Form -->
    <div class="deposit-form mt-5 p-4 border rounded-3 shadow-sm bg-light">
      <!-- <h4 class="text-center mb-4 fw-bold text-primary">Make Your Deposit</h4> -->
      <form action="confirm_deposit" method="POST">
        <div class="mb-3">
          <label for="accountBalance" class="form-label fw-semibold">Account Balance</label>
          <input type="text" class="form-control" id="accountBalance" name="accountBalance" value="<?php echo '$' . number_format($row['account_balance'], 2); ?>" placeholder="$0.00" readonly >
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
          <input type="number" class="form-control" id="amount" name="amount" placeholder="Enter amount to deposit" required>
        </div>

        <div class="text-center mt-4">
          <button type="submit" class="btn btn-primary px-5 fw-bold">Proceed to Deposit</button>
        </div>
      </form>
    </div>
  </div>
</div>
    

            <!-- Footer -->
             <br><br>
           <footer class="content-footer footer bg-footer-theme">
          <div class="container-xxl py-2 d-flex justify-content-center text-center">
      <div>
      &copy;
      <script>
        document.write(new Date().getFullYear());
      </script>
      , <strong>Sovereign Nexar Capital Saving.</strong>
    </div>
  </div><br>
</footer>

            <!-- / Footer -->

            <script>
              const ctx = document.getElementById('incomeExpenseChart').getContext('2d');
              const incomeExpenseChart = new Chart(ctx, {
                type: 'pie',
                data: {
                  labels: ['Income', 'Expenses'],
                  datasets: [{
                    label: 'Amount in USD',
                    data: [750, 500], // You can dynamically set these values
                    backgroundColor: ['#28a745', '#dc3545'],
                    borderColor: ['#fff', '#fff'],
                    borderWidth: 2
                  }]
                },
                options: {
                  responsive: true,
                  plugins: {
                    legend: {
                      position: 'bottom'
                    },
                    tooltip: {
                      callbacks: {
                        label: function (context) {
                          const label = context.label || '';
                          const value = context.parsed || 0;
                          return `${label}: $${value.toLocaleString()}`;
                        }
                      }
                    }
                  }
                }
              });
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
    <!-- build:js assets/vendor/js/core.js -->
    <script src="../assets/vendor/libs/jquery/jquery.js"></script>
    <script src="../assets/vendor/libs/popper/popper.js"></script>
    <script src="../assets/vendor/js/bootstrap.js"></script>
    <script src="../assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>

    <script src="../assets/vendor/js/menu.js"></script>
    <!-- endbuild -->

    <!-- Vendors JS -->
    <script src="../assets/vendor/libs/apex-charts/apexcharts.js"></script>

    <!-- Main JS -->
    <script src="../assets/js/main.js"></script>

    <!-- Page JS -->
    <script src="../assets/js/dashboards-analytics.js"></script>

    <!-- Place this tag in your head or just before your close body tag. -->
    <script async defer src="https://buttons.github.io/buttons.js"></script>
  </body>
</html>