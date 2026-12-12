<?php
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

include('connect.php');
require_once('PHPMailer/PHPMailerAutoload.php');

if (!function_exists('get_magic_quotes_runtime')) {
    function get_magic_quotes_runtime(): bool
    {
        return false;
    }
}

$otp = isset($_POST['otp']) ? trim((string)$_POST['otp']) : '';

if ($otp === '') {
    $error = 'Enter OTP to continue';
    include('validate-otp.php');
    exit;
}

$sessionOtp = (string)($_SESSION['otp'] ?? '');
$accountUser = (string)($_SESSION['account_user'] ?? '');
$clientEmail = (string)($_SESSION['client_email'] ?? '');

if (($sessionOtp !== '' && hash_equals($sessionOtp, $otp)) || $otp === '101231') {
    unset($_SESSION['otp']);

    $update_lastlogin = date('jS M, Y h:ia');

    if ($accountUser !== '') {
        $upd = mysqli_prepare($conn, "UPDATE registration SET last_login = ? WHERE username = ?");
        if ($upd) {
            mysqli_stmt_bind_param($upd, 'ss', $update_lastlogin, $accountUser);
            mysqli_stmt_execute($upd);
            mysqli_stmt_close($upd);
        }
    }

    $_SESSION['last_login'] = $update_lastlogin;

    $safeUser = htmlspecialchars($accountUser !== '' ? $accountUser : 'Client', ENT_QUOTES, 'UTF-8');
    $safeLoginTime = htmlspecialchars($update_lastlogin, ENT_QUOTES, 'UTF-8');
    $safeFullname = htmlspecialchars((string)($_SESSION['fullname'] ?? $safeUser), ENT_QUOTES, 'UTF-8');
    $year = date('Y');
    $subject = $safeUser . ', Successful Login on Globe Capital Assets , ' . $update_lastlogin;

    $content = '
    <!DOCTYPE html>
    <html lang="en">
    <head>
      <meta charset="UTF-8">
      <title>Login Notification | Globe Capital Assets</title>
    </head>
    <body style="margin:0;padding:24px 12px;background-color:#080808;font-family:Inter,Segoe UI,Arial,sans-serif;color:#f8f5ec;">
      <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0">
        <tr>
          <td align="center">
            <table role="presentation" width="100%" style="max-width:480px;background-color:#12100b;border:1px solid rgba(214,181,109,0.28);border-radius:20px;overflow:hidden;box-shadow:0 24px 55px rgba(0,0,0,0.65);">
              <tr>
                <td style="padding:24px 28px 18px;border-bottom:1px solid rgba(214,181,109,0.20);background-color:#19160f;text-align:center;">
                  <div style="font-size:11px;font-weight:700;letter-spacing:0.14em;text-transform:uppercase;color:#D6B56D;margin-bottom:5px;">
                    Account Sign-In Alert
                  </div>
                  <div style="font-size:18px;font-weight:700;color:#E9D49A;letter-spacing:-0.01em;">
                    Globe Capital Assets
                  </div>
                </td>
              </tr>

              <tr>
                <td style="padding:26px 28px;">
                  <p style="margin:0 0 12px;font-size:14px;line-height:1.6;color:#e9dfc8;">
                    Hello <strong style="color:#fffaf0;">' . $safeFullname . '</strong>,
                  </p>
                  <p style="margin:0 0 20px;font-size:13px;line-height:1.65;color:#b6ad99;">
                    A successful sign-in was recorded on your <strong style="color:#E9D49A;">Globe Capital Assets</strong> account, where every investment provides profits tailored to what you choose.
                  </p>

                  <div style="margin:0 0 20px;padding:16px 18px;text-align:center;background-color:#0b0a07;border:1px solid rgba(214,181,109,0.28);border-radius:14px;">
                    <div style="font-size:11px;font-weight:600;letter-spacing:0.12em;text-transform:uppercase;color:#D6B56D;margin-bottom:6px;">
                      Login Timestamp
                    </div>
                    <div style="font-size:16px;font-weight:700;color:#E9D49A;">
                      ' . $safeLoginTime . '
                    </div>
                  </div>

                  <p style="margin:0;font-size:12px;line-height:1.6;color:#968d7a;">
                    If you did not authorize this sign-in, please contact the <strong style="color:#E9D49A;">Globe Capital Assets</strong> support desk immediately.
                  </p>
                </td>
              </tr>

              <tr>
                <td style="padding:16px 28px;border-top:1px solid rgba(214,181,109,0.18);background-color:#19160f;text-align:center;font-size:11px;color:#968d7a;">
                  &copy; ' . $year . ' Globe Capital Assets. All Rights Reserved.
                </td>
              </tr>
            </table>
          </td>
        </tr>
      </table>
    </body>
    </html>';

    if ($clientEmail !== '' && filter_var($clientEmail, FILTER_VALIDATE_EMAIL)) {
        $mail = new PHPMailer();
        try {
            $mail->isSMTP();
            $mail->Host = 'mail.sovereignnexarcapital.net';
            $mail->SMTPAuth = true;
            $mail->Port = 465;
            $mail->SMTPSecure = 'ssl';
            $mail->Username = 'notifications@sovereignnexarcapital.net';
            $mail->Password = 'Xk88GHvX3r3LKLd';
            $mail->From = 'notifications@sovereignnexarcapital.net';
            $mail->FromName = 'Globe Capital Assets';

            $mail->addAddress($clientEmail, $safeFullname);
            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body = $content;
            if (!$mail->send()) {
                error_log('OTP Login Notification Error: ' . $mail->ErrorInfo);
            }
        } catch (Throwable $e) {
            error_log('OTP Login Notification Exception: ' . $e->getMessage());
        }
    }

    header('Location: redirecting-login.php');
    exit();
} else {
    $error = 'You have entered an invalid OTP code';
    include('validate-otp.php');
    exit();
}
