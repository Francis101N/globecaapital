<?php
session_start();
include('connect.php');
require_once('PHPMailer/PHPMailerAutoload.php');

if (!isset($_SESSION['admin_user']) || empty($_SESSION['admin_user'])) {
  header("Location: index");
  exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $id = intval($_POST['id'] ?? 0);
  $username = trim((string)($_POST['username'] ?? ''));
  $package = trim((string)($_POST['package'] ?? ''));
  $payment_method = trim((string)($_POST['payment_method'] ?? ''));
  $amount = floatval($_POST['amount'] ?? 0);
  $profit = floatval($_POST['profit'] ?? 0);
  $wallet_address = trim((string)($_POST['wallet_address'] ?? ''));
  $status = trim((string)($_POST['status'] ?? 'Pending'));

  if ($id <= 0 || $username === '') {
    header("Location: deposits?error=" . urlencode("Invalid deposit request."));
    exit;
  }

  // Fetch user email from registration table using username
  $email_stmt = $conn->prepare("SELECT email FROM registration WHERE username = ? LIMIT 1");
  if (!$email_stmt) {
    header("Location: edit_deposit.php?id=$id&error=" . urlencode("Database error while looking up user."));
    exit;
  }

  $email_stmt->bind_param("s", $username);
  $email_stmt->execute();
  $email_result = $email_stmt->get_result();

  if (!$email_result || $email_result->num_rows === 0) {
    $email_stmt->close();
    header("Location: edit_deposit.php?id=$id&error=" . urlencode("User email not found."));
    exit;
  }

  $user = $email_result->fetch_assoc();
  $email = (string)($user['email'] ?? '');
  $email_stmt->close();

  // Update deposit record
  $stmt = $conn->prepare("UPDATE deposit 
        SET package = ?, payment_method = ?, amount = ?, profit = ?, wallet_address = ?, status = ? 
        WHERE id = ?");

  if ($stmt) {
    $stmt->bind_param("ssddssi", $package, $payment_method, $amount, $profit, $wallet_address, $status, $id);

    if ($stmt->execute()) {
      $stmt->close();

      $safeUsername = htmlspecialchars($username, ENT_QUOTES, 'UTF-8');
      $safePackage = htmlspecialchars($package, ENT_QUOTES, 'UTF-8');
      $safeMethod = htmlspecialchars($payment_method, ENT_QUOTES, 'UTF-8');
      $safeWallet = htmlspecialchars($wallet_address, ENT_QUOTES, 'UTF-8');
      $safeStatus = htmlspecialchars($status, ENT_QUOTES, 'UTF-8');
      $formattedAmount = number_format($amount, 2);
      $formattedProfit = number_format($profit, 2);
      $currentYear = date('Y');

      $isApproved = (strcasecmp($status, 'Approved') === 0);
      $isRejected = (strcasecmp($status, 'Rejected') === 0);

      if (($isApproved || $isRejected) && $email !== '') {
        $accentColor = $isApproved ? '#34d399' : '#fca5a5';
        $kickerText = $isApproved ? 'Deposit Approved & Active' : 'Deposit Status Update';
        $leadMessage = $isApproved
          ? 'Your cryptocurrency deposit has been <strong style="color:#34d399;">approved</strong> and allocated to your selected plan. Every investment provides profits tailored to what you choose, and your profit tracking is now active.'
          : 'Your cryptocurrency deposit was <strong style="color:#fca5a5;">not approved</strong> during verification. Please review the details below or reach out to our client support desk so we can help you get started smoothly.';

        $profitRowHtml = $isApproved
          ? '<tr>
                        <td style="padding:7px 0;font-size:13px;color:#b6ad99;border-bottom:1px solid rgba(214,181,109,0.12);">Projected Profit:</td>
                        <td style="padding:7px 0;font-size:13px;font-weight:700;color:#E9D49A;text-align:right;border-bottom:1px solid rgba(214,181,109,0.12);">+$' . $formattedProfit . '</td>
                      </tr>'
          : '';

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
            ? "Deposit Approved — Globe Capital Assets"
            : "Deposit Status Update — Globe Capital Assets";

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
                      <title>Globe Capital Assets Deposit Update</title>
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
                                        <td style="padding:7px 0;font-size:13px;color:#b6ad99;border-bottom:1px solid rgba(214,181,109,0.12);">Investment Tier:</td>
                                        <td style="padding:7px 0;font-size:13px;font-weight:600;color:#fffaf0;text-align:right;border-bottom:1px solid rgba(214,181,109,0.12);">' . $safePackage . '</td>
                                      </tr>
                                      <tr>
                                        <td style="padding:7px 0;font-size:13px;color:#b6ad99;border-bottom:1px solid rgba(214,181,109,0.12);">Deposit Amount:</td>
                                        <td style="padding:7px 0;font-size:13px;font-weight:700;color:#E9D49A;text-align:right;border-bottom:1px solid rgba(214,181,109,0.12);">$' . $formattedAmount . '</td>
                                      </tr>
                                      ' . $profitRowHtml . '
                                      <tr>
                                        <td style="padding:7px 0;font-size:13px;color:#b6ad99;border-bottom:1px solid rgba(214,181,109,0.12);">Payment Method:</td>
                                        <td style="padding:7px 0;font-size:13px;color:#e9dfc8;text-align:right;border-bottom:1px solid rgba(214,181,109,0.12);">' . $safeMethod . '</td>
                                      </tr>
                                      <tr>
                                        <td style="padding:7px 0;font-size:13px;color:#b6ad99;">Wallet Address:</td>
                                        <td style="padding:7px 0;font-size:12px;color:#e9dfc8;text-align:right;word-break:break-all;">' . $safeWallet . '</td>
                                      </tr>
                                    </table>
                                  </div>

                                  <p style="margin:0;font-size:12px;line-height:1.6;color:#968d7a;">
                                    Thank you for growing with <strong style="color:#E9D49A;">Globe Capital Assets</strong>. Contact our support desk anytime if you need assistance with your portfolio or profit payouts.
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

      header("Location: edit_deposit.php?id=$id&success=1");
      exit;
    } else {
      $errMsg = $stmt->error;
      $stmt->close();
      header("Location: edit_deposit.php?id=$id&error=" . urlencode($errMsg));
      exit;
    }
  } else {
    header("Location: edit_deposit.php?id=$id&error=" . urlencode($conn->error));
    exit;
  }
}
