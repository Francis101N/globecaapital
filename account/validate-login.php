<?php
session_start();
include('connect.php');
require_once('fns.php');

require_once('PHPMailer/PHPMailerAutoload.php');

$raw_username = isset($_POST['username']) ? trim($_POST['username']) : '';
$raw_password = isset($_POST['password']) ? $_POST['password'] : '';

$username = mysqli_real_escape_string($conn, $raw_username);
$password = mysqli_real_escape_string($conn, $raw_password);

if (!$raw_username || !$raw_password) {
    $error = 'Enter your username and password to continue';
    include('index.php');
    exit;
}

$query = "SELECT * FROM registration 
          WHERE (username = '$username' AND password = '$password') 
          OR (account_id = '$username' AND password = '$password')";

$result = mysqli_query($conn, $query);
if (!$result) {
    echo 'Cannot run query.';
    exit;
}

$count = mysqli_num_rows($result);
$row = mysqli_fetch_array($result);

if ($count > 0) {
    // Visitor's name and password combination are correct
    $_SESSION['fullname'] = $fullname = trim($row['surname'] . ' ' . $row['firstname'] . ' ' . $row['middlename']);
    $_SESSION['client_email'] = $client_email = $row['email'];
    $_SESSION['account_user'] = $row['username'];
    $_SESSION['account_id'] = $row['account_id'];

    if ($row['last_login']) {
        $_SESSION['last_login'] = $row['last_login'];
    } else {
        $_SESSION['last_login'] = 'Never';
    }

    // Update last login column
    $update_lastlogin = mysqli_real_escape_string($conn, date('jS M, Y h:ia'));
    $user_id = (int)$row['id'];
    mysqli_query($conn, "UPDATE registration SET last_login = '$update_lastlogin' WHERE id = $user_id");

    // Set random 6-digit OTP in session for this user
    $_SESSION['otp'] = random_int(100000, 999999);
    $otpCode = htmlspecialchars((string)$_SESSION['otp'], ENT_QUOTES, 'UTF-8');
    $safeFullname = htmlspecialchars($fullname ?: $row['username'], ENT_QUOTES, 'UTF-8');
    $year = date('Y');
    $subject = 'Sovereign Nexar Capital - Verification OTP';

    // Styled HTML Email Body (inline CSS for broad email client compatibility)
    $content = '
    <!DOCTYPE html>
    <html lang="en">
    <head>
      <meta charset="UTF-8">
      <title>Sovereign Nexar Capital OTP</title>
    </head>
    <body style="margin:0;padding:24px 12px;background-color:#0e1014;font-family:Inter,Segoe UI,Arial,sans-serif;color:#f8fafc;">
      <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0">
        <tr>
          <td align="center">
            <table role="presentation" width="100%" style="max-width:480px;background-color:#16191f;border:1px solid rgba(255,255,255,0.12);border-radius:20px;overflow:hidden;box-shadow:0 20px 45px rgba(0,0,0,0.55);">
              <tr>
                <td style="padding:24px 28px 18px;border-bottom:1px solid rgba(255,255,255,0.08);background-color:#12151b;">
                  <div style="font-size:11px;font-weight:700;letter-spacing:0.14em;text-transform:uppercase;color:#93c5fd;margin-bottom:6px;">
                    Security Verification
                  </div>
                  <div style="font-size:18px;font-weight:700;color:#ffffff;letter-spacing:-0.01em;">
                    Sovereign Nexar Capital
                  </div>
                </td>
              </tr>

              <tr>
                <td style="padding:26px 28px;">
                  <p style="margin:0 0 12px;font-size:14px;line-height:1.6;color:#cbd5e1;">
                    Hello <strong style="color:#ffffff;">' . $safeFullname . '</strong>,
                  </p>
                  <p style="margin:0 0 20px;font-size:14px;line-height:1.65;color:#94a3b8;">
                    Use the one-time verification code below to complete your sign-in to your cryptocurrency investment &amp; profit portal:
                  </p>

                  <div style="margin:0 0 22px;padding:18px 16px;text-align:center;background-color:#1d222b;border:1px solid rgba(147,197,253,0.35);border-radius:14px;">
                    <div style="font-size:11px;font-weight:600;letter-spacing:0.12em;text-transform:uppercase;color:#93c5fd;margin-bottom:8px;">
                      Your One-Time Passcode (OTP)
                    </div>
                    <h2 style="margin:0;text-align:center;font-size:30px;font-weight:700;letter-spacing:8px;color:#ffffff;">
                      ' . $otpCode . '
                    </h2>
                  </div>

                  <p style="margin:0;font-size:12px;line-height:1.6;color:#64748b;">
                    If you did not request this login code, please ignore this email or contact the Sovereign Nexar Capital support desk immediately.
                  </p>
                </td>
              </tr>

              <tr>
                <td style="padding:16px 28px;border-top:1px solid rgba(255,255,255,0.07);background-color:#12151b;text-align:center;font-size:11px;color:#64748b;">
                  &copy; ' . $year . ' Sovereign Nexar Capital. All Rights Reserved.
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
    $mail->Username = '';
    $mail->Password = '';
    $mail->From = '';
    $mail->FromName = 'Sovereign Nexar Capital';

    $mail->addAddress($row['email']);
    $mail->isHTML(true);
    $mail->Subject = $subject;
    $mail->Body = $content;
    $adminSent = $mail->send();

    header("Location: validate-otp");
    exit;
} else {
    // Visitor's name and password combination are not correct
    $error = 'You have entered an invalid credential';
    include('index.php');
    exit;
}
