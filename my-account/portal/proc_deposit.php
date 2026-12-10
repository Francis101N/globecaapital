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

if ($stmt) {
  $stmt->bind_param("sssdds", $username, $package, $payment_method, $amount, $profit, $wallet_address);
  $stmt->execute();

  $safeUsername = htmlspecialchars($username, ENT_QUOTES, 'UTF-8');
  $safePackage = htmlspecialchars($package ?: 'Standard Tier', ENT_QUOTES, 'UTF-8');
  $safeMethod = htmlspecialchars($payment_method ?: 'CRYPTO', ENT_QUOTES, 'UTF-8');
  $safeWallet = htmlspecialchars($wallet_address ?: 'Assigned by Desk', ENT_QUOTES, 'UTF-8');
  $formattedAmount = number_format($amount, 2);
  $formattedProfit = number_format($profit, 2);
  $currentYear = date('Y');

  // ===================== ADMIN EMAIL NOTIFICATION =====================
  $admin = new PHPMailer();
  $admin->isSMTP();
  $admin->Host = 'mail.sovereignnexarcapital.net';
  $admin->SMTPAuth = true;
  $admin->Port = 465;
  $admin->SMTPSecure = 'ssl';
  $admin->Username = '';
  $admin->Password = '';
  $admin->From = '';
  $admin->FromName = 'Sovereign Nexar Capital';
  $admin->isHTML(true);
  $admin->addAddress('sovereignnexarcapitalorganizat@gmail.com');
  $admin->Subject = "New Deposit Alert - " . $safeUsername . " ($" . $formattedAmount . ")";

  $admin->Body = '
  <!DOCTYPE html>
  <html lang="en">
  <head>
    <meta charset="UTF-8">
    <title>New Deposit Alert | Sovereign Nexar Capital</title>
  </head>
  <body style="margin:0;padding:24px 12px;background-color:#0e1014;font-family:Inter,Segoe UI,Arial,sans-serif;color:#f8fafc;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0">
      <tr>
        <td align="center">
          <table role="presentation" width="100%" style="max-width:500px;background-color:#16191f;border:1px solid rgba(255,255,255,0.12);border-radius:20px;overflow:hidden;box-shadow:0 20px 45px rgba(0,0,0,0.55);">
            <tr>
              <td style="padding:22px 28px 16px;border-bottom:1px solid rgba(255,255,255,0.08);background-color:#12151b;">
                <div style="font-size:11px;font-weight:700;letter-spacing:0.14em;text-transform:uppercase;color:#fbbf24;margin-bottom:5px;">
                  Pending Verification
                </div>
                <div style="font-size:17px;font-weight:700;color:#ffffff;">
                  New Cryptocurrency Deposit Alert
                </div>
              </td>
            </tr>

            <tr>
              <td style="padding:24px 28px;">
                <p style="margin:0 0 12px;font-size:14px;line-height:1.6;color:#cbd5e1;">
                  Hello <strong style="color:#ffffff;">Admin</strong>,
                </p>
                <p style="margin:0 0 18px;font-size:13px;line-height:1.65;color:#94a3b8;">
                  A client has submitted a new deposit request on <strong style="color:#ffffff;">Sovereign Nexar Capital</strong>. Review the transaction details below and approve it in the admin panel once confirmed on-chain:
                </p>

                <div style="margin:0 0 18px;padding:16px 18px;background-color:#1d222b;border:1px solid rgba(147,197,253,0.28);border-radius:14px;">
                  <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0">
                    <tr>
                      <td style="padding:7px 0;font-size:13px;color:#94a3b8;border-bottom:1px solid rgba(255,255,255,0.06);">Client Username:</td>
                      <td style="padding:7px 0;font-size:13px;font-weight:700;color:#ffffff;text-align:right;border-bottom:1px solid rgba(255,255,255,0.06);">' . $safeUsername . '</td>
                    </tr>
                    <tr>
                      <td style="padding:7px 0;font-size:13px;color:#94a3b8;border-bottom:1px solid rgba(255,255,255,0.06);">Investment Tier:</td>
                      <td style="padding:7px 0;font-size:13px;font-weight:600;color:#93c5fd;text-align:right;border-bottom:1px solid rgba(255,255,255,0.06);">' . $safePackage . '</td>
                    </tr>
                    <tr>
                      <td style="padding:7px 0;font-size:13px;color:#94a3b8;border-bottom:1px solid rgba(255,255,255,0.06);">Deposit Amount:</td>
                      <td style="padding:7px 0;font-size:13px;font-weight:700;color:#34d399;text-align:right;border-bottom:1px solid rgba(255,255,255,0.06);">$' . $formattedAmount . '</td>
                    </tr>
                    <tr>
                      <td style="padding:7px 0;font-size:13px;color:#94a3b8;border-bottom:1px solid rgba(255,255,255,0.06);">Estimated Profit:</td>
                      <td style="padding:7px 0;font-size:13px;font-weight:600;color:#e2e8f0;text-align:right;border-bottom:1px solid rgba(255,255,255,0.06);">+$' . $formattedProfit . '</td>
                    </tr>
                    <tr>
                      <td style="padding:7px 0;font-size:13px;color:#94a3b8;border-bottom:1px solid rgba(255,255,255,0.06);">Payment Method:</td>
                      <td style="padding:7px 0;font-size:13px;font-weight:600;color:#e2e8f0;text-align:right;border-bottom:1px solid rgba(255,255,255,0.06);">' . $safeMethod . '</td>
                    </tr>
                    <tr>
                      <td style="padding:7px 0;font-size:13px;color:#94a3b8;border-bottom:1px solid rgba(255,255,255,0.06);">Target Wallet:</td>
                      <td style="padding:7px 0;font-size:12px;color:#cbd5e1;text-align:right;word-break:break-all;border-bottom:1px solid rgba(255,255,255,0.06);">' . $safeWallet . '</td>
                    </tr>
                    <tr>
                      <td style="padding:7px 0;font-size:13px;color:#94a3b8;">Status:</td>
                      <td style="padding:7px 0;font-size:13px;font-weight:700;color:#fbbf24;text-align:right;">Pending</td>
                    </tr>
                  </table>
                </div>

                <p style="margin:0;font-size:12px;line-height:1.6;color:#64748b;">
                  Log in to your Sovereign Nexar Capital control panel to verify and approve this deposit.
                </p>
              </td>
            </tr>

            <tr>
              <td style="padding:14px 28px;border-top:1px solid rgba(255,255,255,0.07);background-color:#12151b;text-align:center;font-size:11px;color:#64748b;">
                &copy; ' . $currentYear . ' Sovereign Nexar Capital Notification System. All Rights Reserved.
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
    <title>Deposit Confirmation | Sovereign Nexar Capital</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <meta http-equiv="refresh" content="6;url=deposit-list.php">
    <style>
      :root {
        --bg-charcoal: #16191f;
        --border-subtle: rgba(255, 255, 255, 0.11);
        --text-primary: #f8fafc;
        --text-muted: #94a3b8;
        --accent-blue: #3b82f6;
        --accent-light: #93c5fd;
        --accent-glow: rgba(59, 130, 246, 0.28);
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
        background-color: var(--bg-charcoal);
        background-image:
          radial-gradient(ellipse at 50% 15%, rgba(59, 130, 246, 0.16) 0%, transparent 58%),
          linear-gradient(rgba(255, 255, 255, 0.025) 1px, transparent 1px),
          linear-gradient(90deg, rgba(255, 255, 255, 0.025) 1px, transparent 1px);
        background-size: 100% 100%, 44px 44px, 44px 44px;
      }

      .success-box {
        position: relative;
        width: 100%;
        max-width: 480px;
        text-align: center;
        padding: 2.5rem 2rem;
        background: linear-gradient(155deg, rgba(28, 32, 40, 0.92), rgba(20, 23, 29, 0.96));
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border: 1px solid var(--border-subtle);
        border-radius: 24px;
        box-shadow:
          0 26px 55px -12px rgba(0, 0, 0, 0.72),
          inset 0 1px 0 rgba(255, 255, 255, 0.08);
        overflow: hidden;
      }

      .success-box::before {
        content: "";
        position: absolute;
        top: -60px;
        left: 50%;
        transform: translateX(-50%);
        width: 240px;
        height: 120px;
        background: radial-gradient(circle, var(--accent-glow) 0%, transparent 72%);
        pointer-events: none;
      }

      .status-badge {
        position: relative;
        z-index: 1;
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        padding: 0.35rem 0.9rem;
        margin-bottom: 1.25rem;
        font-size: 0.72rem;
        font-weight: 600;
        letter-spacing: 0.09em;
        text-transform: uppercase;
        color: #6ee7b7;
        background: rgba(16, 185, 129, 0.12);
        border: 1px solid rgba(52, 211, 153, 0.28);
        border-radius: 999px;
      }

      .status-badge .dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: var(--success-emerald);
        box-shadow: 0 0 8px rgba(52, 211, 153, 0.8);
      }

      .success-icon {
        position: relative;
        z-index: 1;
        width: 62px;
        height: 62px;
        margin: 0 auto 1.25rem;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.75rem;
        color: var(--success-emerald);
        background: rgba(52, 211, 153, 0.12);
        border: 1px solid rgba(52, 211, 153, 0.3);
      }

      h4 {
        position: relative;
        z-index: 1;
        font-size: 1.45rem;
        font-weight: 700;
        letter-spacing: -0.02em;
        color: #ffffff;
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
        color: #ffffff;
      }

      .summary-strip {
        position: relative;
        z-index: 1;
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0.85rem 1rem;
        margin-bottom: 1.35rem;
        font-size: 0.84rem;
        color: var(--text-muted);
        background: rgba(255, 255, 255, 0.04);
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 14px;
      }

      .summary-strip strong {
        color: var(--accent-light);
      }

      .progress-track {
        position: relative;
        z-index: 1;
        width: 100%;
        height: 4px;
        background: rgba(255, 255, 255, 0.08);
        border-radius: 999px;
        overflow: hidden;
        margin-bottom: 1rem;
      }

      .progress-fill {
        height: 100%;
        width: 0%;
        background: linear-gradient(90deg, #3b82f6, #93c5fd);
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

      .btn-frost-go {
        position: relative;
        z-index: 1;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0.72rem 1.6rem;
        font-size: 0.78rem;
        font-weight: 600;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: #ffffff;
        text-decoration: none;
        background: linear-gradient(135deg, rgba(59, 130, 246, 0.3), rgba(255, 255, 255, 0.08));
        border: 1px solid rgba(147, 197, 253, 0.38);
        border-radius: 12px;
        transition: all 0.22s ease;
      }

      .btn-frost-go:hover {
        background: linear-gradient(135deg, rgba(59, 130, 246, 0.45), rgba(59, 130, 246, 0.2));
        border-color: rgba(147, 197, 253, 0.65);
        color: #ffffff;
      }

      @keyframes fillBar {
        from { width: 0%; }
        to { width: 100%; }
      }
    </style>
  </head>
  <body>
    <div class="success-box">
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
      <a href="deposit-list.php" class="btn-frost-go">View Deposit List &rarr;</a>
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
    <title>Deposit Error | Sovereign Nexar Capital</title>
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
        color: #f8fafc;
        background-color: #16191f;
      }
      .err-box {
        max-width: 460px;
        width: 100%;
        padding: 2.25rem 2rem;
        text-align: center;
        background: rgba(24, 28, 36, 0.92);
        border: 1px solid rgba(248, 113, 113, 0.35);
        border-radius: 20px;
      }
      h5 {
        margin: 0 0 0.6rem;
        font-size: 1.2rem;
        color: #fca5a5;
      }
      p {
        margin: 0;
        font-size: 0.9rem;
        color: #94a3b8;
        line-height: 1.6;
      }
    </style>
  </head>
  <body>
    <div class="err-box">
      <h5>Unable to Save Deposit</h5>
      <p>Something went wrong while recording your cryptocurrency deposit. Please try again shortly or contact support.</p>
    </div>
  </body>
  </html>';
}
