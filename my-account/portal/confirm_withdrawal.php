<?php
ob_start();
session_start();
include('connect.php');
require_once('PHPMailer/PHPMailerAutoload.php');

if (!isset($_SESSION['account_user']) || empty($_SESSION['account_user'])) {
  header("Location: ../../account/index.php?error=session_expired");
  exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header("Location: withdraw");
  exit;
}

// Collect and sanitize form inputs
$username = trim((string)($_POST['username'] ?? $_SESSION['account_user']));
$method = trim((string)($_POST['method'] ?? ''));
$amount = floatval($_POST['amount'] ?? 0);
$reference = trim((string)($_POST['reference'] ?? ''));
$description = trim((string)($_POST['description'] ?? ''));

// Step 1: Fetch user's balance
$query_balance = "SELECT account_balance FROM registration WHERE username = ? LIMIT 1";
$stmt = $conn->prepare($query_balance);

if (!$stmt) {
  echo "<script>alert('Unable to check account balance right now. Please try again.'); window.history.back();</script>";
  ob_end_flush();
  exit;
}

$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result && $result->num_rows > 0) {
  $user = $result->fetch_assoc();
  $balance = floatval($user['account_balance']);

  // Step 2: Ensure valid and sufficient balance
  if ($amount <= 0) {
    echo "<script>alert('Please enter a valid withdrawal amount so we can process your payout.'); window.history.back();</script>";
    $stmt->close();
    ob_end_flush();
    exit;
  }

  if ($amount > $balance) {
    echo "<script>alert('Your requested amount exceeds your current available balance. You can enter a lower amount or grow your balance further.'); window.history.back();</script>";
    $stmt->close();
    ob_end_flush();
    exit;
  }

  // Step 3: Generate a secure unique token
  $token = bin2hex(random_bytes(16)); // 32-character secure token

  // Step 4: Insert withdrawal request
  $status = "Pending";
  $insert = "INSERT INTO withdrawal (username, wallet_type, amount, reference, description, status, token, created_at)
               VALUES (?, ?, ?, ?, ?, ?, ?, NOW())";
  $stmt_insert = $conn->prepare($insert);

  if ($stmt_insert) {
    $stmt_insert->bind_param("ssdssss", $username, $method, $amount, $reference, $description, $status, $token);

    if ($stmt_insert->execute()) {
      $safeUsername = htmlspecialchars($username, ENT_QUOTES, 'UTF-8');
      $safeMethod = htmlspecialchars($method ?: 'Crypto Wallet', ENT_QUOTES, 'UTF-8');
      $safeReference = htmlspecialchars($reference ?: $token, ENT_QUOTES, 'UTF-8');
      $safeDescription = nl2br(htmlspecialchars($description ?: 'Investment profit / balance payout request', ENT_QUOTES, 'UTF-8'));
      $formattedAmount = number_format($amount, 2);
      $requestTime = date('jS M, Y h:ia');
      $currentYear = date('Y');

      // Step 5: Send styled HTML admin email notification using configured SMTP settings
      $mail = new PHPMailer();
      $mail->isSMTP();
      $mail->Host = 'mail.sovereignnexarcapital.net';
      $mail->SMTPAuth = true;
      $mail->Port = 465;
      $mail->SMTPSecure = 'ssl';
      $mail->Username = 'notifications@sovereignnexarcapital.net';
      $mail->Password = 'Xk88GHvX3r3LKLd';
      $mail->From = 'notifications@sovereignnexarcapital.net';
      $mail->FromName = 'Globe Capital Assets';
      $mail->isHTML(true);
      $mail->addAddress('francisnwankwo1972@gmail.com', 'Admin');
      $mail->Subject = 'New Withdrawal Request - ' . $safeUsername . ' ($' . $formattedAmount . ')';

      $mail->Body = '
      <!DOCTYPE html>
      <html lang="en">
      <head>
        <meta charset="UTF-8">
        <title>New Withdrawal Request | Globe Capital Assets</title>
      </head>
      <body style="margin:0;padding:24px 12px;background-color:#080808;font-family:Inter,Segoe UI,Arial,sans-serif;color:#f8f5ec;">
        <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0">
          <tr>
            <td align="center">
              <table role="presentation" width="100%" style="max-width:500px;background-color:#12100b;border:1px solid rgba(214,181,109,0.28);border-radius:20px;overflow:hidden;box-shadow:0 22px 50px rgba(0,0,0,0.65);">
                <tr>
                  <td style="padding:22px 28px 16px;border-bottom:1px solid rgba(214,181,109,0.20);background-color:#19160f;">
                    <div style="font-size:11px;font-weight:700;letter-spacing:0.14em;text-transform:uppercase;color:#D6B56D;margin-bottom:5px;">
                      Payout Desk Alert
                    </div>
                    <div style="font-size:17px;font-weight:700;color:#E9D49A;">
                      New Cryptocurrency Withdrawal Request
                    </div>
                  </td>
                </tr>

                <tr>
                  <td style="padding:24px 28px;">
                    <p style="margin:0 0 12px;font-size:14px;line-height:1.6;color:#e9dfc8;">
                      Hello <strong style="color:#fffaf0;">Admin</strong>,
                    </p>
                    <p style="margin:0 0 18px;font-size:13px;line-height:1.65;color:#b6ad99;">
                      A client has submitted a withdrawal request on <strong style="color:#E9D49A;">Globe Capital Assets</strong>. Every investment provides profits tailored to what they choose, and this payout request is ready for review in your admin panel:
                    </p>

                    <div style="margin:0 0 18px;padding:16px 18px;background-color:#0b0a07;border:1px solid rgba(214,181,109,0.24);border-radius:14px;">
                      <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0">
                        <tr>
                          <td style="padding:7px 0;font-size:13px;color:#b6ad99;border-bottom:1px solid rgba(214,181,109,0.12);">Client Username:</td>
                          <td style="padding:7px 0;font-size:13px;font-weight:700;color:#fffaf0;text-align:right;border-bottom:1px solid rgba(214,181,109,0.12);">' . $safeUsername . '</td>
                        </tr>
                        <tr>
                          <td style="padding:7px 0;font-size:13px;color:#b6ad99;border-bottom:1px solid rgba(214,181,109,0.12);">Withdrawal Amount:</td>
                          <td style="padding:7px 0;font-size:13px;font-weight:700;color:#E9D49A;text-align:right;border-bottom:1px solid rgba(214,181,109,0.12);">$' . $formattedAmount . '</td>
                        </tr>
                        <tr>
                          <td style="padding:7px 0;font-size:13px;color:#b6ad99;border-bottom:1px solid rgba(214,181,109,0.12);">Wallet / Method:</td>
                          <td style="padding:7px 0;font-size:13px;font-weight:600;color:#e9dfc8;text-align:right;border-bottom:1px solid rgba(214,181,109,0.12);">' . $safeMethod . '</td>
                        </tr>
                        <tr>
                          <td style="padding:7px 0;font-size:13px;color:#b6ad99;border-bottom:1px solid rgba(214,181,109,0.12);">Reference / Wallet:</td>
                          <td style="padding:7px 0;font-size:12px;color:#e9dfc8;text-align:right;word-break:break-all;border-bottom:1px solid rgba(214,181,109,0.12);">' . $safeReference . '</td>
                        </tr>
                        <tr>
                          <td style="padding:7px 0;font-size:13px;color:#b6ad99;border-bottom:1px solid rgba(214,181,109,0.12);">Status:</td>
                          <td style="padding:7px 0;font-size:13px;font-weight:700;color:#D6B56D;text-align:right;border-bottom:1px solid rgba(214,181,109,0.12);">Pending</td>
                        </tr>
                        <tr>
                          <td style="padding:7px 0;font-size:13px;color:#b6ad99;border-bottom:1px solid rgba(214,181,109,0.12);">Submitted At:</td>
                          <td style="padding:7px 0;font-size:13px;color:#e9dfc8;text-align:right;border-bottom:1px solid rgba(214,181,109,0.12);">' . $requestTime . '</td>
                        </tr>
                        <tr>
                          <td style="padding:7px 0;font-size:13px;color:#b6ad99;vertical-align:top;">Notes / Details:</td>
                          <td style="padding:7px 0;font-size:13px;color:#e9dfc8;text-align:right;">' . $safeDescription . '</td>
                        </tr>
                      </table>
                    </div>

                    <p style="margin:0;font-size:12px;line-height:1.6;color:#968d7a;">
                      Please log in to the Globe Capital Assets admin panel to review and complete this payout request smoothly.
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

      if ($mail->send()) {
        echo "<script>alert('Your withdrawal request has been submitted smoothly. Your profits and balance are queued for admin approval.'); window.location.href='withdraw';</script>";
      } else {
        echo "<script>alert('Your withdrawal request is saved and queued for approval. Email alert delivery had a temporary delay.'); window.location.href='withdraw';</script>";
      }
    } else {
      echo "<script>alert('We could not save your withdrawal request right now. Please try again in a moment.'); window.history.back();</script>";
    }

    $stmt_insert->close();
  } else {
    echo "<script>alert('Unable to prepare your withdrawal request. Please try again.'); window.history.back();</script>";
  }
} else {
  echo "<script>alert('Account session not found. Please log in again.'); window.location.href='../../account/index.php';</script>";
}

$stmt->close();
ob_end_flush();
