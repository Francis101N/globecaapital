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

$accountid = trim((string)$_POST['accountid']);
$date_time = trim((string)($_POST['date/time'] ?? ''));
$from = trim((string)($_POST['from'] ?? ''));
$amount = floatval($_POST['amount']);
$action = trim((string)$_POST['action']);
$currency = trim((string)$_POST['currency']);
$reference = trim((string)($_POST['reference'] ?? ''));
$desc = trim((string)($_POST['transaction'] ?? ''));

$rawModule = strtoupper(trim((string)($_POST['transfermodule'] ?? 'NO')));
$showModule = in_array($rawModule, ['YES', 'NO'], true) ? $rawModule : 'NO';

if ($amount <= 0) {
  $error = "Please enter a valid positive amount.";
  include('update_account.php');
  exit;
}

// Fetch the user record
$userStmt = $conn->prepare("SELECT * FROM registration WHERE account_id = ? LIMIT 1");
$user = null;
if ($userStmt) {
  $userStmt->bind_param("s", $accountid);
  $userStmt->execute();
  $userResult = $userStmt->get_result();
  if ($userResult) {
    $user = $userResult->fetch_assoc();
  }
  $userStmt->close();
}

if (!$user) {
  $error = "Account not Found.";
  include('update_account.php');
  exit;
}

$email = (string)($user['email'] ?? '');
$username = (string)($user['username'] ?? '');
$oldBalance = floatval($user['account_balance'] ?? 0);
$newBalance = $oldBalance;

// Handle Deposit
if ($action === "Deposit") {
  $newBalance = $oldBalance + $amount;
}
// Handle Withdrawal
elseif ($action === "Withdraw") {
  if ($amount > $oldBalance) {
    $error = "Insufficient Funds to Withdraw.";
    include('update_account.php');
    exit;
  }
  $newBalance = $oldBalance - $amount;
} else {
  $error = "Invalid transaction action.";
  include('update_account.php');
  exit;
}

// Update user balance in DB
$updateStmt = $conn->prepare("UPDATE registration SET account_balance = ? WHERE account_id = ?");
if ($updateStmt) {
  $updateStmt->bind_param("ds", $newBalance, $accountid);
  $updateStmt->execute();
  $updateStmt->close();
}

// Insert transaction record including show_module
$insertStmt = $conn->prepare(
  "INSERT INTO transactions (account_id, username, type, currency, amount, reference, description, show_module, created_at)
   VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())"
);
if ($insertStmt) {
  $insertStmt->bind_param("ssssdsss", $accountid, $username, $action, $currency, $amount, $reference, $desc, $showModule);
  $insertStmt->execute();
  $insertStmt->close();
}

// Prepare safe formatted email values
$safeFirstname = htmlspecialchars((string)($user['firstname'] ?: $username), ENT_QUOTES, 'UTF-8');
$safeAction = htmlspecialchars($action, ENT_QUOTES, 'UTF-8');
$safeCurrency = htmlspecialchars($currency, ENT_QUOTES, 'UTF-8');
$safeFrom = htmlspecialchars($from ?: 'Globe Capital Assets Desk', ENT_QUOTES, 'UTF-8');
$safeDesc = htmlspecialchars($desc ?: 'Investment profit & balance ledger update', ENT_QUOTES, 'UTF-8');
$safeRef = htmlspecialchars($reference ?: 'N/A', ENT_QUOTES, 'UTF-8');
$safeDateTime = htmlspecialchars($date_time ?: date('Y-m-d h:ia'), ENT_QUOTES, 'UTF-8');
$formattedAmount = number_format($amount, 2);
$formattedNewBalance = number_format($newBalance, 2);
$currentYear = date('Y');
$isDeposit = (strcasecmp($action, 'Deposit') === 0);
$badgeColor = $isDeposit ? '#34d399' : '#E9D49A';
$badgeBg = $isDeposit ? 'rgba(52, 211, 153, 0.14)' : 'rgba(214, 181, 109, 0.16)';

// Send Email to User
if (!empty($email)) {
  $mail = new PHPMailer();
  try {
    $mail->isSMTP();
    $mail->Host = 'mail.sovereignnexarcapital.net';
    $mail->SMTPAuth = true;
    $mail->Username = 'notifications@sovereignnexarcapital.net';
    $mail->Password = 'Xk88GHvX3r3LKLd';
    $mail->SMTPSecure = 'ssl';
    $mail->Port = 465;

    $mail->setFrom('notifications@sovereignnexarcapital.net', 'Globe Capital Assets');
    $mail->addAddress($email);

    $mail->isHTML(true);
    $mail->Subject = "Globe Capital Assets — $safeAction Alert of $$formattedAmount ($safeCurrency)";

    if (file_exists('../assets/img/new-logo.png')) {
      $mail->AddEmbeddedImage('../assets/img/new-logo.png', 'logoimg', 'new-logo.png');
    } elseif (file_exists('./images/edited.png')) {
      $mail->AddEmbeddedImage('./images/edited.png', 'logoimg', 'logo.png');
    }

    $mail->Body = '
    <!DOCTYPE html>
    <html lang="en">
    <head>
      <meta charset="UTF-8">
      <title>Globe Capital Assets Transaction Alert</title>
    </head>
    <body style="margin:0;padding:24px 12px;background-color:#080808;font-family:Inter,Segoe UI,Arial,sans-serif;color:#f8f5ec;">
      <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0">
        <tr>
          <td align="center">
            <table role="presentation" width="100%" style="max-width:500px;background-color:#12100b;border:1px solid rgba(214,181,109,0.28);border-radius:20px;overflow:hidden;box-shadow:0 22px 50px rgba(0,0,0,0.65);">
              <tr>
                <td style="padding:24px 28px 18px;border-bottom:1px solid rgba(214,181,109,0.20);background-color:#19160f;text-align:center;">
                  <img src="cid:logoimg" alt="Globe Capital Assets Logo" style="width:130px;height:auto;display:block;margin:0 auto 12px;">
                  <span style="display:inline-block;padding:4px 12px;font-size:11px;font-weight:700;letter-spacing:0.12em;text-transform:uppercase;color:' . $badgeColor . ';background-color:' . $badgeBg . ';border:1px solid rgba(214,181,109,0.32);border-radius:999px;">
                    ' . $safeAction . ' Alert
                  </span>
                </td>
              </tr>

              <tr>
                <td style="padding:26px 28px;">
                  <p style="margin:0 0 12px;font-size:14px;line-height:1.6;color:#e9dfc8;">
                    Hello <strong style="color:#fffaf0;">' . $safeFirstname . '</strong>,
                  </p>
                  <p style="margin:0 0 20px;font-size:13px;line-height:1.65;color:#b6ad99;">
                    Your <strong style="color:#E9D49A;">Globe Capital Assets</strong> account has recorded a new <strong style="color:' . $badgeColor . ';">' . $safeAction . '</strong> entry. Every investment on our platform provides profits tailored to what you choose—here is your updated account summary:
                  </p>

                  <div style="margin:0 0 20px;padding:16px 18px;background-color:#0b0a07;border:1px solid rgba(214,181,109,0.24);border-radius:14px;">
                    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0">
                      <tr>
                        <td style="padding:7px 0;font-size:13px;color:#b6ad99;border-bottom:1px solid rgba(214,181,109,0.12);">Transaction Type:</td>
                        <td style="padding:7px 0;font-size:13px;font-weight:700;color:#fffaf0;text-align:right;border-bottom:1px solid rgba(214,181,109,0.12);">' . $safeAction . '</td>
                      </tr>
                      <tr>
                        <td style="padding:7px 0;font-size:13px;color:#b6ad99;border-bottom:1px solid rgba(214,181,109,0.12);">Amount:</td>
                        <td style="padding:7px 0;font-size:13px;font-weight:700;color:' . $badgeColor . ';text-align:right;border-bottom:1px solid rgba(214,181,109,0.12);">$' . $formattedAmount . '</td>
                      </tr>
                      <tr>
                        <td style="padding:7px 0;font-size:13px;color:#b6ad99;border-bottom:1px solid rgba(214,181,109,0.12);">Asset / Currency:</td>
                        <td style="padding:7px 0;font-size:13px;font-weight:600;color:#e9dfc8;text-align:right;border-bottom:1px solid rgba(214,181,109,0.12);">' . $safeCurrency . '</td>
                      </tr>
                      <tr>
                        <td style="padding:7px 0;font-size:13px;color:#b6ad99;border-bottom:1px solid rgba(214,181,109,0.12);">Source / From:</td>
                        <td style="padding:7px 0;font-size:13px;color:#e9dfc8;text-align:right;border-bottom:1px solid rgba(214,181,109,0.12);">' . $safeFrom . '</td>
                      </tr>
                      <tr>
                        <td style="padding:7px 0;font-size:13px;color:#b6ad99;border-bottom:1px solid rgba(214,181,109,0.12);">Date / Time:</td>
                        <td style="padding:7px 0;font-size:13px;color:#e9dfc8;text-align:right;border-bottom:1px solid rgba(214,181,109,0.12);">' . $safeDateTime . '</td>
                      </tr>
                      <tr>
                        <td style="padding:7px 0;font-size:13px;color:#b6ad99;border-bottom:1px solid rgba(214,181,109,0.12);">Reference:</td>
                        <td style="padding:7px 0;font-size:13px;color:#e9dfc8;text-align:right;border-bottom:1px solid rgba(214,181,109,0.12);">' . $safeRef . '</td>
                      </tr>
                      <tr>
                        <td style="padding:7px 0;font-size:13px;color:#b6ad99;border-bottom:1px solid rgba(214,181,109,0.12);">Details:</td>
                        <td style="padding:7px 0;font-size:13px;color:#e9dfc8;text-align:right;border-bottom:1px solid rgba(214,181,109,0.12);">' . $safeDesc . '</td>
                      </tr>
                      <tr>
                        <td style="padding:9px 0 4px;font-size:13px;font-weight:600;color:#e9dfc8;">Updated Balance:</td>
                        <td style="padding:9px 0 4px;font-size:15px;font-weight:700;color:#E9D49A;text-align:right;">$' . $formattedNewBalance . '</td>
                      </tr>
                    </table>
                  </div>

                  <p style="margin:0;font-size:12px;line-height:1.6;color:#968d7a;">
                    Thank you for growing with <strong style="color:#E9D49A;">Globe Capital Assets</strong>. Reach out to our support desk anytime if you have questions about your balance or profits.
                  </p>
                </td>
              </tr>

              <tr>
                <td style="padding:16px 28px;border-top:1px solid rgba(214,181,109,0.18);background-color:#19160f;text-align:center;font-size:11px;color:#968d7a;">
                  &copy; ' . $currentYear . ' Globe Capital Assets. All Rights Reserved.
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
}

$success = "Account Updated Successfully";
include('update_account.php');
exit;
