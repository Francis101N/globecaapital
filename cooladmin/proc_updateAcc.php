<?php
include 'connect.php';
require './PHPMailer/PHPMailerAutoload.php';

$success = "";
$error = "";

// Validate required fields
if (empty($_POST['accountid']) || empty($_POST['amount']) || empty($_POST['action']) || empty($_POST['currency'])) {
  $error = "Please fill all required fields.";
  include('update_account.php');
  exit;
}

$accountid = mysqli_real_escape_string($conn, $_POST['accountid']);
$date_time = isset($_POST['date/time']) ? mysqli_real_escape_string($conn, $_POST['date/time']) : '';
$from = isset($_POST['from']) ? mysqli_real_escape_string($conn, $_POST['from']) : '';
$amount = floatval($_POST['amount']);
$action = mysqli_real_escape_string($conn, $_POST['action']);
$currency = mysqli_real_escape_string($conn, $_POST['currency']);
$reference = isset($_POST['reference']) ? mysqli_real_escape_string($conn, $_POST['reference']) : '';
$desc = isset($_POST['transaction']) ? mysqli_real_escape_string($conn, $_POST['transaction']) : '';
$module = isset($_POST['transfermodule']) ? mysqli_real_escape_string($conn, $_POST['transfermodule']) : '';

// Fetch the user record
$userSQL = "SELECT * FROM registration WHERE account_id = '$accountid' LIMIT 1";
$userResult = mysqli_query($conn, $userSQL);
$user = mysqli_fetch_assoc($userResult);

if (!$user) {
  $error = "Account not Found.";
  include('update_account.php');
  exit;
}

$email = $user['email'];
$oldBalance = floatval($user['account_balance']);
$newBalance = $oldBalance;

// Handle Deposit
if ($action === "Deposit") {
  $newBalance = $oldBalance + $amount;
}

// Handle Withdrawal
elseif ($action === "Withdraw") {
  // Check for insufficient balance
  if ($amount > $oldBalance) {
    $error = "Insufficient Funds to Withdraw.";
    include('update_account.php');
    exit;
  }

  // Deduct the amount
  $newBalance = $oldBalance - $amount;
}

// Update in DB
$updateSQL = "UPDATE registration SET account_balance = '$newBalance' WHERE account_id = '$accountid'";
mysqli_query($conn, $updateSQL);

// Insert transaction record
$insertSQL = "INSERT INTO transactions 
(account_id, username, type, currency, amount, reference, description, created_at)
VALUES 
('$accountid', '{$user['username']}', '$action', '$currency', '$amount', '$reference', '$desc', NOW())";

mysqli_query($conn, $insertSQL);

// Prepare safe formatted email values
$safeFirstname = htmlspecialchars($user['firstname'] ?: $user['username'], ENT_QUOTES, 'UTF-8');
$safeAction = htmlspecialchars($action, ENT_QUOTES, 'UTF-8');
$safeCurrency = htmlspecialchars($currency, ENT_QUOTES, 'UTF-8');
$safeFrom = htmlspecialchars($from ?: 'Sovereign Nexar Capital Desk', ENT_QUOTES, 'UTF-8');
$safeDesc = htmlspecialchars($desc ?: 'Cryptocurrency investment / profit ledger update', ENT_QUOTES, 'UTF-8');
$safeRef = htmlspecialchars($reference ?: 'N/A', ENT_QUOTES, 'UTF-8');
$formattedAmount = number_format($amount, 2);
$formattedNewBalance = number_format($newBalance, 2);
$currentYear = date('Y');
$isDeposit = (strcasecmp($action, 'Deposit') === 0);
$badgeColor = $isDeposit ? '#34d399' : '#93c5fd';
$badgeBg = $isDeposit ? 'rgba(52, 211, 153, 0.14)' : 'rgba(59, 130, 246, 0.16)';

// Send Email to User
$mail = new PHPMailer();
try {
  $mail->isSMTP();
  $mail->Host = 'mail.sovereignnexarcapital.net';
  $mail->SMTPAuth = true;
  $mail->Username = '';
  $mail->Password = '';
  $mail->SMTPSecure = 'ssl';
  $mail->Port = 465;

  $mail->setFrom('', 'Sovereign Nexar Capital');
  $mail->addAddress($email);

  $mail->isHTML(true);
  $mail->Subject = "Transaction Alert: $action of $$formattedAmount ($currency)";

  // Embed the logo
  $mail->AddEmbeddedImage('./images/edited.png', 'logoimg', 'logo.png');

  $mail->Body = '
  <!DOCTYPE html>
  <html lang="en">
  <head>
    <meta charset="UTF-8">
    <title>Sovereign Nexar Capital Transaction Alert</title>
  </head>
  <body style="margin:0;padding:24px 12px;background-color:#0e1014;font-family:Inter,Segoe UI,Arial,sans-serif;color:#f8fafc;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0">
      <tr>
        <td align="center">
          <table role="presentation" width="100%" style="max-width:500px;background-color:#16191f;border:1px solid rgba(255,255,255,0.12);border-radius:20px;overflow:hidden;box-shadow:0 20px 45px rgba(0,0,0,0.55);">
            <tr>
              <td style="padding:24px 28px 18px;border-bottom:1px solid rgba(255,255,255,0.08);background-color:#12151b;text-align:center;">
                <img src="cid:logoimg" alt="Sovereign Nexar Capital Logo" style="width:130px;height:auto;display:block;margin:0 auto 12px;">
                <span style="display:inline-block;padding:4px 12px;font-size:11px;font-weight:700;letter-spacing:0.12em;text-transform:uppercase;color:' . $badgeColor . ';background-color:' . $badgeBg . ';border-radius:999px;">
                  ' . $safeAction . ' Alert
                </span>
              </td>
            </tr>

            <tr>
              <td style="padding:26px 28px;">
                <p style="margin:0 0 12px;font-size:14px;line-height:1.6;color:#cbd5e1;">
                  Hello <strong style="color:#ffffff;">' . $safeFirstname . '</strong>,
                </p>
                <p style="margin:0 0 20px;font-size:14px;line-height:1.65;color:#94a3b8;">
                  Your <strong style="color:#ffffff;">Sovereign Nexar Capital</strong> investment account has recorded a new <strong style="color:' . $badgeColor . ';">' . $safeAction . '</strong> entry. Here is your updated transaction summary:
                </p>

                <div style="margin:0 0 20px;padding:16px 18px;background-color:#1d222b;border:1px solid rgba(147,197,253,0.28);border-radius:14px;">
                  <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0">
                    <tr>
                      <td style="padding:7px 0;font-size:13px;color:#94a3b8;border-bottom:1px solid rgba(255,255,255,0.06);">Transaction Type:</td>
                      <td style="padding:7px 0;font-size:13px;font-weight:700;color:#ffffff;text-align:right;border-bottom:1px solid rgba(255,255,255,0.06);">' . $safeAction . '</td>
                    </tr>
                    <tr>
                      <td style="padding:7px 0;font-size:13px;color:#94a3b8;border-bottom:1px solid rgba(255,255,255,0.06);">Amount:</td>
                      <td style="padding:7px 0;font-size:13px;font-weight:700;color:' . $badgeColor . ';text-align:right;border-bottom:1px solid rgba(255,255,255,0.06);">$' . $formattedAmount . '</td>
                    </tr>
                    <tr>
                      <td style="padding:7px 0;font-size:13px;color:#94a3b8;border-bottom:1px solid rgba(255,255,255,0.06);">Asset / Currency:</td>
                      <td style="padding:7px 0;font-size:13px;font-weight:600;color:#e2e8f0;text-align:right;border-bottom:1px solid rgba(255,255,255,0.06);">' . $safeCurrency . '</td>
                    </tr>
                    <tr>
                      <td style="padding:7px 0;font-size:13px;color:#94a3b8;border-bottom:1px solid rgba(255,255,255,0.06);">Source / From:</td>
                      <td style="padding:7px 0;font-size:13px;color:#e2e8f0;text-align:right;border-bottom:1px solid rgba(255,255,255,0.06);">' . $safeFrom . '</td>
                    </tr>
                    <tr>
                      <td style="padding:7px 0;font-size:13px;color:#94a3b8;border-bottom:1px solid rgba(255,255,255,0.06);">Reference:</td>
                      <td style="padding:7px 0;font-size:13px;color:#e2e8f0;text-align:right;border-bottom:1px solid rgba(255,255,255,0.06);">' . $safeRef . '</td>
                    </tr>
                    <tr>
                      <td style="padding:7px 0;font-size:13px;color:#94a3b8;border-bottom:1px solid rgba(255,255,255,0.06);">Details:</td>
                      <td style="padding:7px 0;font-size:13px;color:#e2e8f0;text-align:right;border-bottom:1px solid rgba(255,255,255,0.06);">' . $safeDesc . '</td>
                    </tr>
                    <tr>
                      <td style="padding:9px 0 4px;font-size:13px;font-weight:600;color:#cbd5e1;">Updated Balance:</td>
                      <td style="padding:9px 0 4px;font-size:15px;font-weight:700;color:#93c5fd;text-align:right;">$' . $formattedNewBalance . '</td>
                    </tr>
                  </table>
                </div>

                <p style="margin:0;font-size:12px;line-height:1.6;color:#64748b;">
                  Thank you for investing with <strong style="color:#cbd5e1;">Sovereign Nexar Capital</strong>. If you have any questions about this balance update, please reach out to our client support desk.
                </p>
              </td>
            </tr>

            <tr>
              <td style="padding:16px 28px;border-top:1px solid rgba(255,255,255,0.07);background-color:#12151b;text-align:center;font-size:11px;color:#64748b;">
                &copy; ' . $currentYear . ' Sovereign Nexar Capital. All Rights Reserved.
              </td>
            </tr>
          </table>
        </td>
      </tr>
    </table>
  </body>
  </html>';

  $mail->send();
} catch (Exception $e) {
  // email failed silently
}

$success = "Account Updated Successfully";
include('update_account.php');
exit;
