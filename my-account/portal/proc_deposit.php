<?php
ob_start();
session_start();
include('connect.php');
require_once('PHPMailer/PHPMailerAutoload.php');

// Ensure user session is active
if (!isset($_SESSION['account_user']) || empty($_SESSION['account_user'])) {
  header("Location: ../../account/index.php?error=session_expired");
  exit;
}

// Collect form inputs
$package = trim($_POST['package'] ?? '');
$payment_method = strtoupper(trim($_POST['payment_method'] ?? ''));
$amount = floatval($_POST['amount'] ?? 0);
$username = $_SESSION['account_user'];

// Define wallet addresses
$wallets = [
  'BITCOIN' => 'bc1qrzdnsecuv6j5yxapf2d879rt05hd52zltghc8n',
  'ETHEREUM' => '0xd201F741769d742b52bCAc919b700DF6e692a380',
  'USDT' => 'TQGoQYn54VzUgB8RumRMuLnyAisS31yoqW',
  'USDC_ERC20' => '0x7Cbfb53dD3fa08ac98c92cca034e0Cc0Ea7703BD'
];

// Choose wallet based on payment method
$wallet_address = $wallets[$payment_method] ?? '';

// Define profit rates
$profitRates = [
  'BASIC PLAN' => 0.10,
  'STANDARD PLAN' => 0.15,
  'SILVER PLAN' => 0.30,
  'GOLD PLAN' => 0.45
];

$normalizedPackage = strtoupper($package);
$profit = isset($profitRates[$normalizedPackage]) ? $amount * $profitRates[$normalizedPackage] : 0.00;

// Insert into database
$stmt = $conn->prepare("INSERT INTO deposit (username, package, payment_method, amount, profit, wallet_address, status, created_at)
                        VALUES (?, ?, ?, ?, ?, ?, 'Pending', NOW())");

$inserted = false;
if ($stmt) {
  $stmt->bind_param("sssdds", $username, $package, $payment_method, $amount, $profit, $wallet_address);
  $inserted = $stmt->execute();
  $stmt->close();
}

$safeUsername = htmlspecialchars($username, ENT_QUOTES, 'UTF-8');
$safePackage = htmlspecialchars($package ?: 'Standard Tier', ENT_QUOTES, 'UTF-8');
$safeMethod = htmlspecialchars($payment_method ?: 'CRYPTO', ENT_QUOTES, 'UTF-8');
$safeWallet = htmlspecialchars($wallet_address ?: 'Assigned by Desk', ENT_QUOTES, 'UTF-8');
$formattedAmount = number_format($amount, 2);
$formattedProfit = number_format($profit, 2);
$currentYear = date('Y');

if ($inserted) {
  // ===================== ADMIN EMAIL NOTIFICATION =====================
  $admin = new PHPMailer();
  $admin->isSMTP();
  $admin->Host = 'mail.sovereignnexarcapital.net';
  $admin->SMTPAuth = true;
  $admin->Port = 465;
  $admin->SMTPSecure = 'ssl';
  $admin->Username = 'notifications@sovereignnexarcapital.net';
  $admin->Password = 'Xk88GHvX3r3LKLd';
  $admin->From = 'notifications@sovereignnexarcapital.net';
  $admin->FromName = 'Globe Capital Assets';
  $admin->isHTML(true);
  $admin->addAddress('francisnwankwo1972@gmail.com');
  $admin->Subject = "New Deposit Alert - " . $safeUsername . " ($" . $formattedAmount . ")";

  $admin->Body = '
  <!DOCTYPE html>
  <html lang="en">
  <head>
    <meta charset="UTF-8">
    <title>New Deposit Alert | Globe Capital Assets</title>
  </head>
  <body style="margin:0;padding:24px 12px;background-color:#080808;font-family:Inter,Segoe UI,Arial,sans-serif;color:#f8f5ec;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0">
      <tr>
        <td align="center">
          <table role="presentation" width="100%" style="max-width:500px;background-color:#12100b;border:1px solid rgba(214,181,109,0.28);border-radius:20px;overflow:hidden;box-shadow:0 22px 50px rgba(0,0,0,0.65);">
            <tr>
              <td style="padding:22px 28px 16px;border-bottom:1px solid rgba(214,181,109,0.20);background-color:#19160f;">
                <div style="font-size:11px;font-weight:700;letter-spacing:0.14em;text-transform:uppercase;color:#D6B56D;margin-bottom:5px;">
                  Pending Verification
                </div>
                <div style="font-size:17px;font-weight:700;color:#E9D49A;">
                  New Cryptocurrency Deposit Alert
                </div>
              </td>
            </tr>

            <tr>
              <td style="padding:24px 28px;">
                <p style="margin:0 0 12px;font-size:14px;line-height:1.6;color:#e9dfc8;">
                  Hello <strong style="color:#fffaf0;">Admin</strong>,
                </p>
                <p style="margin:0 0 18px;font-size:13px;line-height:1.65;color:#b6ad99;">
                  A client has submitted a new deposit request on <strong style="color:#E9D49A;">Globe Capital Assets</strong>. Review the transaction details below and approve it in the admin panel once confirmed on-chain:
                </p>

                <div style="margin:0 0 18px;padding:16px 18px;background-color:#0b0a07;border:1px solid rgba(214,181,109,0.24);border-radius:14px;">
                  <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0">
                    <tr>
                      <td style="padding:7px 0;font-size:13px;color:#b6ad99;border-bottom:1px solid rgba(214,181,109,0.12);">Client Username:</td>
                      <td style="padding:7px 0;font-size:13px;font-weight:700;color:#fffaf0;text-align:right;border-bottom:1px solid rgba(214,181,109,0.12);">' . $safeUsername . '</td>
                    </tr>
                    <tr>
                      <td style="padding:7px 0;font-size:13px;color:#b6ad99;border-bottom:1px solid rgba(214,181,109,0.12);">Investment Tier:</td>
                      <td style="padding:7px 0;font-size:13px;font-weight:600;color:#E9D49A;text-align:right;border-bottom:1px solid rgba(214,181,109,0.12);">' . $safePackage . '</td>
                    </tr>
                    <tr>
                      <td style="padding:7px 0;font-size:13px;color:#b6ad99;border-bottom:1px solid rgba(214,181,109,0.12);">Deposit Amount:</td>
                      <td style="padding:7px 0;font-size:13px;font-weight:700;color:#34d399;text-align:right;border-bottom:1px solid rgba(214,181,109,0.12);">$' . $formattedAmount . '</td>
                    </tr>
                    <tr>
                      <td style="padding:7px 0;font-size:13px;color:#b6ad99;border-bottom:1px solid rgba(214,181,109,0.12);">Estimated Profit:</td>
                      <td style="padding:7px 0;font-size:13px;font-weight:600;color:#E9D49A;text-align:right;border-bottom:1px solid rgba(214,181,109,0.12);">+$' . $formattedProfit . '</td>
                    </tr>
                    <tr>
                      <td style="padding:7px 0;font-size:13px;color:#b6ad99;border-bottom:1px solid rgba(214,181,109,0.12);">Payment Method:</td>
                      <td style="padding:7px 0;font-size:13px;font-weight:600;color:#e9dfc8;text-align:right;border-bottom:1px solid rgba(214,181,109,0.12);">' . $safeMethod . '</td>
                    </tr>
                    <tr>
                      <td style="padding:7px 0;font-size:13px;color:#b6ad99;border-bottom:1px solid rgba(214,181,109,0.12);">Target Wallet:</td>
                      <td style="padding:7px 0;font-size:12px;color:#e9dfc8;text-align:right;word-break:break-all;border-bottom:1px solid rgba(214,181,109,0.12);">' . $safeWallet . '</td>
                    </tr>
                    <tr>
                      <td style="padding:7px 0;font-size:13px;color:#b6ad99;">Status:</td>
                      <td style="padding:7px 0;font-size:13px;font-weight:700;color:#D6B56D;text-align:right;">Pending</td>
                    </tr>
                  </table>
                </div>

                <p style="margin:0;font-size:12px;line-height:1.6;color:#968d7a;">
                  Log in to your Globe Capital Assets control panel to verify and approve this deposit.
                </p>
              </td>
            </tr>

            <tr>
              <td style="padding:14px 28px;border-top:1px solid rgba(214,181,109,0.18);background-color:#19160f;text-align:center;font-size:11px;color:#968d7a;">
                &copy; ' . $currentYear . ' Globe Capital Assets Notification System. All Rights Reserved.
              </td>
            </tr>
          </table>
        </td>
      </tr>
    </table>
  </body>
  </html>';
  $admin->send();

  // ===================== SUCCESS PAGE =====================
  echo '
  <!DOCTYPE html>
  <html lang="en">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Deposit Confirmation | Globe Capital Assets</title>
    <link rel="icon" type="image/png" href="../assets/img/new-logo.png" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <meta http-equiv="refresh" content="6;url=deposit-list.php">
    <style>
      :root {
        --bg-black: #080808;
        --border-gold: rgba(214, 181, 109, 0.28);
        --text-primary: #f8f5ec;
        --text-muted: #b6ad99;
        --gold-bright: #E9D49A;
        --gold-mid: #D6B56D;
        --gold-deep: #A8873E;
        --gold-glow: rgba(214, 181, 109, 0.24);
        --success-emerald: #34d399;
      }

      * {
        box-sizing: border-box;
        margin: 0;
        padding: 0;
      }

      body {
        min-height: 100vh;
        min-height: 100dvh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 1.25rem;
        font-family: "Inter", -apple-system, BlinkMacSystemFont, sans-serif;
        color: var(--text-primary);
        background-color: var(--bg-black);
        background-image:
          radial-gradient(ellipse at 20% 12%, rgba(214, 181, 109, 0.16) 0%, transparent 45%),
          radial-gradient(ellipse at 85% 88%, rgba(168, 135, 62, 0.10) 0%, transparent 45%),
          linear-gradient(145deg, rgba(8, 8, 8, 0.98), rgba(17, 15, 10, 0.98));
      }

      .success-box {
        position: relative;
        width: 100%;
        max-width: 480px;
        text-align: center;
        padding: 2.35rem 2rem;
        background: linear-gradient(145deg, rgba(25, 22, 15, 0.90), rgba(12, 12, 11, 0.95));
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border: 1px solid var(--border-gold);
        border-radius: 24px;
        box-shadow:
          0 26px 55px -12px rgba(0, 0, 0, 0.78),
          inset 0 1px 0 rgba(255, 232, 180, 0.10);
        overflow: hidden;
      }

      .success-box::before {
        content: "";
        position: absolute;
        top: 0;
        left: 14%;
        width: 72%;
        height: 1px;
        background: linear-gradient(90deg, transparent, rgba(233, 212, 154, 0.8), transparent);
        pointer-events: none;
      }

      .brand-logo {
        position: relative;
        z-index: 1;
        margin-bottom: 1rem;
      }

      .brand-logo img {
        width: 128px;
        height: auto;
        display: inline-block;
      }

      .status-badge {
        position: relative;
        z-index: 1;
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        padding: 0.35rem 0.9rem;
        margin-bottom: 1.15rem;
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 0.09em;
        text-transform: uppercase;
        color: var(--gold-bright);
        background: rgba(214, 181, 109, 0.12);
        border: 1px solid rgba(214, 181, 109, 0.34);
        border-radius: 999px;
      }

      .status-badge .dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: var(--success-emerald);
        box-shadow: 0 0 8px rgba(52, 211, 153, 0.85);
      }

      .success-icon {
        position: relative;
        z-index: 1;
        width: 60px;
        height: 60px;
        margin: 0 auto 1.15rem;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.7rem;
        color: var(--gold-bright);
        background: rgba(214, 181, 109, 0.12);
        border: 1px solid rgba(233, 212, 154, 0.42);
        box-shadow: 0 0 24px var(--gold-glow);
      }

      h4 {
        position: relative;
        z-index: 1;
        font-size: 1.4rem;
        font-weight: 700;
        letter-spacing: -0.02em;
        color: var(--gold-bright);
        margin-bottom: 0.65rem;
      }

      .lead-copy {
        position: relative;
        z-index: 1;
        font-size: 0.92rem;
        line-height: 1.65;
        color: var(--text-muted);
        margin-bottom: 1.35rem;
      }

      .lead-copy strong {
        color: #fffaf0;
      }

      .summary-strip {
        position: relative;
        z-index: 1;
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
        justify-content: space-between;
        align-items: center;
        padding: 0.85rem 1rem;
        margin-bottom: 1.35rem;
        font-size: 0.84rem;
        color: var(--text-muted);
        background: rgba(5, 5, 5, 0.72);
        border: 1px solid rgba(214, 181, 109, 0.22);
        border-radius: 14px;
      }

      .summary-strip strong {
        color: var(--gold-bright);
      }

      .progress-track {
        position: relative;
        z-index: 1;
        width: 100%;
        height: 4px;
        background: rgba(214, 181, 109, 0.14);
        border-radius: 999px;
        overflow: hidden;
        margin-bottom: 1rem;
      }

      .progress-fill {
        height: 100%;
        width: 0%;
        background: linear-gradient(90deg, var(--gold-deep), var(--gold-bright));
        border-radius: 999px;
        animation: fillBar 6s linear forwards;
      }

      .redirect-note {
        position: relative;
        z-index: 1;
        font-size: 0.8rem;
        color: var(--text-muted);
        margin-bottom: 1.25rem;
      }

      .btn-gold-go {
        position: relative;
        z-index: 1;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0.75rem 1.7rem;
        font-size: 0.78rem;
        font-weight: 700;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: #100e09;
        text-decoration: none;
        background: linear-gradient(135deg, var(--gold-bright), #B99249);
        border: 1px solid rgba(233, 212, 154, 0.65);
        border-radius: 999px;
        transition: all 0.22s ease;
      }

      .btn-gold-go:hover {
        background: linear-gradient(135deg, #f2dfad, #c49a4b);
        box-shadow: 0 0 22px rgba(214, 181, 109, 0.28);
        color: #100e09;
      }

      @keyframes fillBar {
        from { width: 0%; }
        to { width: 100%; }
      }
    </style>
  </head>
  <body>
    <div class="success-box">
      <div class="brand-logo">
        <img src="../assets/img/new-logo.png" alt="Globe Capital Assets Logo">
      </div>

      <div class="status-badge">
        <span class="dot"></span>
        <span>Deposit Logged</span>
      </div>

      <div class="success-icon">&#10003;</div>
      <h4>Deposit Submitted Successfully</h4>
      <p class="lead-copy">
        Your cryptocurrency allocation is recorded and will become <strong>active once the administrator approves it</strong> so profit tracking can begin.
      </p>

      <div class="summary-strip">
        <span>Amount: <strong>$' . $formattedAmount . ' (' . $safeMethod . ')</strong></span>
        <span>Est. Profit: <strong>+$' . $formattedProfit . '</strong></span>
      </div>

      <div class="progress-track">
        <div class="progress-fill"></div>
      </div>

      <p class="redirect-note">Redirecting to your deposit history in 6 seconds...</p>
      <a href="deposit-list.php" class="btn-gold-go">View Deposit List &rarr;</a>
    </div>
  </body>
  </html>';
} else {
  echo '
  <!DOCTYPE html>
  <html lang="en">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Deposit Error | Globe Capital Assets</title>
    <link rel="icon" type="image/png" href="../assets/img/new-logo.png" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
      body {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 1.25rem;
        margin: 0;
        font-family: "Inter", sans-serif;
        color: #f8f5ec;
        background-color: #080808;
        background-image:
          radial-gradient(ellipse at 50% 15%, rgba(214, 181, 109, 0.12) 0%, transparent 55%),
          linear-gradient(145deg, rgba(8, 8, 8, 0.98), rgba(17, 15, 10, 0.98));
      }
      .err-box {
        max-width: 460px;
        width: 100%;
        padding: 2.25rem 2rem;
        text-align: center;
        background: linear-gradient(145deg, rgba(25, 22, 15, 0.90), rgba(12, 12, 11, 0.95));
        border: 1px solid rgba(248, 113, 113, 0.38);
        border-radius: 22px;
        box-shadow: 0 22px 50px rgba(0, 0, 0, 0.65);
      }
      .err-box img {
        width: 120px;
        margin-bottom: 1rem;
      }
      h5 {
        margin: 0 0 0.6rem;
        font-size: 1.2rem;
        color: #fca5a5;
      }
      p {
        margin: 0;
        font-size: 0.9rem;
        color: #b6ad99;
        line-height: 1.6;
      }
    </style>
  </head>
  <body>
    <div class="err-box">
      <img src="../assets/img/new-logo.png" alt="Globe Capital Assets Logo">
      <h5>Unable to Save Deposit</h5>
      <p>Something went wrong while recording your cryptocurrency deposit. Please try again shortly or contact Globe Capital Assets support.</p>
    </div>
  </body>
  </html>';
}
