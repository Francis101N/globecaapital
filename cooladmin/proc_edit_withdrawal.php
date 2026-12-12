<?php
session_start();
include('connect.php');
require_once('../PHPMailer/PHPMailerAutoload.php');

if (!isset($_SESSION['admin_user']) || empty($_SESSION['admin_user'])) {
  header("Location: index");
  exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

  // Retrieve and sanitize form inputs
  $token = trim((string)($_POST['token'] ?? ''));
  $username = trim((string)($_POST['username'] ?? ''));
  $wallet_type = trim((string)($_POST['wallet_type'] ?? ''));
  $amount = floatval($_POST['amount'] ?? 0);
  $reference = trim((string)($_POST['reference'] ?? ''));
  $description = trim((string)($_POST['description'] ?? ''));
  $status = trim((string)($_POST['status'] ?? 'Pending'));

  if ($token === '' || $username === '') {
    header("Location: withdrawals?error=1");
    exit;
  }

  // Fetch user email from registration table using username
  $email_stmt = $conn->prepare("SELECT email FROM registration WHERE username = ? LIMIT 1");
  if (!$email_stmt) {
    $error = "Unable to verify client account right now.";
    include('edit_withdrawal.php');
    exit;
  }

  $email_stmt->bind_param("s", $username);
  $email_stmt->execute();
  $email_result = $email_stmt->get_result();

  if (!$email_result || $email_result->num_rows === 0) {
    $email_stmt->close();
    $error = "User email not found.";
    include('edit_withdrawal.php');
    exit;
  }

  $user = $email_result->fetch_assoc();
  $email = (string)($user['email'] ?? '');
  $email_stmt->close();

  // Update Withdrawal record
  $stmt = $conn->prepare("UPDATE withdrawal 
        SET status = ? 
        WHERE token = ?");

  if ($stmt) {
    $stmt->bind_param("ss", $status, $token);

    if ($stmt->execute()) {
      $stmt->close();

      $safeUsername = htmlspecialchars($username, ENT_QUOTES, 'UTF-8');
      $safeWalletType = htmlspecialchars($wallet_type ?: 'Crypto Wallet', ENT_QUOTES, 'UTF-8');
      $safeReference = htmlspecialchars($reference ?: $token, ENT_QUOTES, 'UTF-8');
      $safeDescription = htmlspecialchars($description ?: 'Investment profit & balance withdrawal', ENT_QUOTES, 'UTF-8');
      $safeStatus = htmlspecialchars($status, ENT_QUOTES, 'UTF-8');
      $formattedAmount = number_format($amount, 2);
      $currentYear = date('Y');

      $isApproved = (strcasecmp($status, 'Approved') === 0);
      $isRejected = (strcasecmp($status, 'Rejected') === 0);

      if (($isApproved || $isRejected) && $email !== '') {
        $accentColor = $isApproved ? '#34d399' : '#fca5a5';
        $kickerText = $isApproved ? 'Withdrawal Approved & Disbursed' : 'Withdrawal Status Update';
        $leadMessage = $isApproved
          ? 'Your withdrawal request of <strong style="color:#E9D49A;">$' . $formattedAmount . '</strong> has been <strong style="color:#34d399;">approved</strong> and processed to your designated wallet. Every investment on Globe Capital Assets provides profits tailored to what you choose, and you can continue growing with us anytime.'
          : 'Your withdrawal request was <strong style="color:#fca5a5;">not approved</strong> during review. Please check the details below or reach out to our support desk so we can assist you smoothly.';

        $mail = new PHPMailer();
        try {
          $mail->isSMTP();
          $mail->Host = 'mail.sovereignnexarcapital.net';
          $mail->SMTPAuth = true;
          $mail->Port = 465;
          $mail->SMTPSecure = 'ssl';
          $mail->Username = 'notifications@sovereignnexarcapital.net';
          $mail->Password = 'Xk88GHvX3r3LKLd';

          $mail->setFrom('notifications@sovereignnexarcapital.net', 'Globe Capital Assets');
          $mail->addAddress($email, $username);
          $mail->isHTML(true);

          $mail->Subject = $isApproved
            ? "Withdrawal Approved — Globe Capital Assets"
            : "Withdrawal Status Update — Globe Capital Assets";

          if (file_exists('../assets/img/new-logo.png')) {
            $mail->AddEmbeddedImage('../assets/img/new-logo.png', 'logoimg', 'new-logo.png');
          }

          $logoHtml = file_exists('../assets/img/new-logo.png')
            ? '<img src="cid:logoimg" alt="Globe Capital Assets" style="width:125px;height:auto;display:block;margin:0 auto 12px;">'
            : '';

          $mail->Body = '
                    <!DOCTYPE html>
                    <html lang="en">
                    <head>
                      <meta charset="UTF-8">
                      <title>Globe Capital Assets Withdrawal Update</title>
                    </head>
                    <body style="margin:0;padding:24px 12px;background-color:#080808;font-family:Inter,Segoe UI,Arial,sans-serif;color:#f8f5ec;">
                      <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0">
                        <tr>
                          <td align="center">
                            <table role="presentation" width="100%" style="max-width:500px;background-color:#12100b;border:1px solid rgba(214,181,109,0.28);border-radius:20px;overflow:hidden;box-shadow:0 22px 50px rgba(0,0,0,0.65);">
                              <tr>
                                <td style="padding:24px 28px 18px;border-bottom:1px solid rgba(214,181,109,0.20);background-color:#19160f;text-align:center;">
                                  ' . $logoHtml . '
                                  <div style="font-size:11px;font-weight:700;letter-spacing:0.14em;text-transform:uppercase;color:' . $accentColor . ';margin-bottom:5px;">
                                    ' . $kickerText . '
                                  </div>
                                  <div style="font-size:18px;font-weight:700;color:#E9D49A;letter-spacing:-0.01em;">
                                    Globe Capital Assets
                                  </div>
                                </td>
                              </tr>

                              <tr>
                                <td style="padding:26px 28px;">
                                  <p style="margin:0 0 12px;font-size:14px;line-height:1.6;color:#e9dfc8;">
                                    Hello <strong style="color:#fffaf0;">' . $safeUsername . '</strong>,
                                  </p>
                                  <p style="margin:0 0 20px;font-size:13px;line-height:1.65;color:#b6ad99;">
                                    ' . $leadMessage . '
                                  </p>

                                  <div style="margin:0 0 20px;padding:16px 18px;background-color:#0b0a07;border:1px solid rgba(214,181,109,0.24);border-radius:14px;">
                                    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0">
                                      <tr>
                                        <td style="padding:7px 0;font-size:13px;color:#b6ad99;border-bottom:1px solid rgba(214,181,109,0.12);">Status:</td>
                                        <td style="padding:7px 0;font-size:13px;font-weight:700;color:' . $accentColor . ';text-align:right;border-bottom:1px solid rgba(214,181,109,0.12);">' . $safeStatus . '</td>
                                      </tr>
                                      <tr>
                                        <td style="padding:7px 0;font-size:13px;color:#b6ad99;border-bottom:1px solid rgba(214,181,109,0.12);">Withdrawal Amount:</td>
                                        <td style="padding:7px 0;font-size:13px;font-weight:700;color:#E9D49A;text-align:right;border-bottom:1px solid rgba(214,181,109,0.12);">$' . $formattedAmount . '</td>
                                      </tr>
                                      <tr>
                                        <td style="padding:7px 0;font-size:13px;color:#b6ad99;border-bottom:1px solid rgba(214,181,109,0.12);">Wallet / Network:</td>
                                        <td style="padding:7px 0;font-size:13px;font-weight:600;color:#e9dfc8;text-align:right;border-bottom:1px solid rgba(214,181,109,0.12);">' . $safeWalletType . '</td>
                                      </tr>
                                      <tr>
                                        <td style="padding:7px 0;font-size:13px;color:#b6ad99;border-bottom:1px solid rgba(214,181,109,0.12);">Reference ID:</td>
                                        <td style="padding:7px 0;font-size:13px;color:#e9dfc8;text-align:right;border-bottom:1px solid rgba(214,181,109,0.12);">' . $safeReference . '</td>
                                      </tr>
                                      <tr>
                                        <td style="padding:7px 0;font-size:13px;color:#b6ad99;">Notes:</td>
                                        <td style="padding:7px 0;font-size:13px;color:#e9dfc8;text-align:right;">' . $safeDescription . '</td>
                                      </tr>
                                    </table>
                                  </div>

                                  <p style="margin:0;font-size:12px;line-height:1.6;color:#968d7a;">
                                    Thank you for growing with <strong style="color:#E9D49A;">Globe Capital Assets</strong>. Reach out to our support desk anytime if you need assistance with your payouts or investment plans.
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
          // Email delivery failed silently; DB update already succeeded
        }
      }

      header("Location: edit_withdrawal.php?token=" . urlencode($token) . "&success=1");
      exit;
    } else {
      $stmt->close();
      header("Location: edit_withdrawal.php?token=" . urlencode($token) . "&error=1");
      exit;
    }
  } else {
    header("Location: edit_withdrawal.php?token=" . urlencode($token) . "&error=1");
    exit;
  }
}
