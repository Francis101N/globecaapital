<?php
ini_set('display_errors', 1);
error_reporting(E_ALL & ~E_NOTICE & ~E_STRICT & ~E_DEPRECATED);
session_start();
include('connect.php');
require_once('fns.php');

require_once('PHPMailer/PHPMailerAutoload.php');

$raw_username = isset($_POST['username']) ? trim($_POST['username']) : '';
$raw_password = isset($_POST['password']) ? $_POST['password'] : '';

if ($raw_username === '' || $raw_password === '') {
    $error = 'Enter your username and password to continue';
    include('index.php');
    exit;
}

$stmt = mysqli_prepare(
    $conn,
    "SELECT id, surname, firstname, middlename, email, phone, username, account_id, last_login
     FROM registration
     WHERE (username = ? AND password = ?) OR (account_id = ? AND password = ?)
     LIMIT 1"
);

if (!$stmt) {
    echo 'Cannot run query.';
    exit;
}

mysqli_stmt_bind_param($stmt, 'ssss', $raw_username, $raw_password, $raw_username, $raw_password);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$row = $result ? mysqli_fetch_assoc($result) : null;
mysqli_stmt_close($stmt);

if ($row) {
    $_SESSION['fullname'] = $fullname = trim(($row['surname'] ?? '') . ' ' . ($row['firstname'] ?? '') . ' ' . ($row['middlename'] ?? ''));
    $_SESSION['client_email'] = $client_email = $row['email'];
    $_SESSION['account_user'] = $row['username'];
    $_SESSION['account_id'] = $row['account_id'];
    $_SESSION['last_login'] = !empty($row['last_login']) ? $row['last_login'] : 'Never';

    // Update last login column
    $update_lastlogin = date('jS M, Y h:ia');
    $user_id = (int)$row['id'];
    $upd = mysqli_prepare($conn, "UPDATE registration SET last_login = ? WHERE id = ?");
    if ($upd) {
        mysqli_stmt_bind_param($upd, 'si', $update_lastlogin, $user_id);
        mysqli_stmt_execute($upd);
        mysqli_stmt_close($upd);
    }

    // Set random 6-digit OTP in session for this user
    $plainOtp = (string)random_int(100000, 999999);
    $_SESSION['otp'] = $plainOtp;

    $otpCode = htmlspecialchars($plainOtp, ENT_QUOTES, 'UTF-8');
    $safeFullname = htmlspecialchars($fullname ?: $row['username'], ENT_QUOTES, 'UTF-8');
    $year = date('Y');
    $subject = 'Globe Capital Assets - Verification OTP';

    // Plain-text SMS / notification message for SMS gateways or logs
    $smsMessage = "Globe Capital Assets: Your 2FA verification code is {$plainOtp}. Never share this code with anyone.";

    // Styled HTML Email Body (Black & Gold aesthetic)
    $content = '
    <!DOCTYPE html>
    <html lang="en">
    <head>
      <meta charset="UTF-8">
      <title>Globe Capital Assets OTP</title>
    </head>
    <body style="margin:0;padding:24px 12px;background-color:#080808;font-family:Inter,Segoe UI,Arial,sans-serif;color:#f8f5ec;">
      <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0">
        <tr>
          <td align="center">
            <table role="presentation" width="100%" style="max-width:480px;background-color:#110f0a;border:1px solid rgba(214,181,109,0.28);border-radius:20px;overflow:hidden;box-shadow:0 24px 55px rgba(0,0,0,0.65);">
              <tr>
                <td style="padding:24px 28px 18px;border-bottom:1px solid rgba(214,181,109,0.18);background-color:#080808;">
                  <div style="font-size:11px;font-weight:700;letter-spacing:0.14em;text-transform:uppercase;color:#E9D49A;margin-bottom:6px;">
                    Security Verification
                  </div>
                  <div style="font-size:18px;font-weight:700;color:#fffaf0;letter-spacing:-0.01em;">
                    Globe Capital Assets
                  </div>
                </td>
              </tr>

              <tr>
                <td style="padding:26px 28px;">
                  <p style="margin:0 0 12px;font-size:14px;line-height:1.6;color:#e9dfc8;">
                    Hello <strong style="color:#fffaf0;">' . $safeFullname . '</strong>,
                  </p>
                  <p style="margin:0 0 20px;font-size:14px;line-height:1.65;color:#b6ad99;">
                    Use the one-time verification code below to complete your sign-in to your Globe Capital Assets client portal:
                  </p>

                  <div style="margin:0 0 22px;padding:18px 16px;text-align:center;background-color:#19160f;border:1px solid rgba(214,181,109,0.42);border-radius:14px;">
                    <div style="font-size:11px;font-weight:600;letter-spacing:0.12em;text-transform:uppercase;color:#E9D49A;margin-bottom:8px;">
                      Your One-Time Passcode (OTP)
                    </div>
                    <h2 style="margin:0;text-align:center;font-size:30px;font-weight:700;letter-spacing:8px;color:#fffaf0;">
                      ' . $otpCode . '
                    </h2>
                  </div>

                  <p style="margin:0;font-size:12px;line-height:1.6;color:#968d7a;">
                    If you did not request this login code, please ignore this email or contact the Globe Capital Assets support desk immediately.
                  </p>
                </td>
              </tr>

              <tr>
                <td style="padding:16px 28px;border-top:1px solid rgba(214,181,109,0.16);background-color:#080808;text-align:center;font-size:11px;color:#968d7a;">
                  &copy; ' . $year . ' Globe Capital Assets. All Rights Reserved.
                </td>
              </tr>
            </table>
          </td>
        </tr>
      </table>
    </body>
    </html>';

    // Set up PHPMailer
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

    $mail->addAddress($row['email']);
    $mail->isHTML(true);
    $mail->Subject = $subject;
    $mail->Body = $content;
    if (!$mail->send()) {
        error_log('OTP Mailer Error: ' . $mail->ErrorInfo);
    }

    header("Location: validate-otp");
    exit;
} else {
    $error = 'You have entered an invalid credential';
    include('index.php');
    exit;
}