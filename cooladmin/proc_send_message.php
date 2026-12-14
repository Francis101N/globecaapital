<?php
session_start();
require_once('connect.php');
require_once('PHPMailer/PHPMailerAutoload.php');

if (!function_exists('get_magic_quotes_runtime')) {
  function get_magic_quotes_runtime(): bool
  {
    return false;
  }
}

if (!isset($_SESSION['admin_user']) || empty($_SESSION['admin_user'])) {
  header("Location: index");
  exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header("Location: messages");
  exit;
}

$username = trim((string)($_POST['username'] ?? ''));
$accountId = trim((string)($_POST['account_id'] ?? ''));
$subject = trim((string)($_POST['subject'] ?? 'Globe Capital Assets Support Notice'));
$message = trim((string)($_POST['message'] ?? ''));
$sendEmail = !empty($_POST['send_email']);

if ($username === '' || $message === '') {
  header("Location: messages?user=" . urlencode($username) . "&error=" . urlencode("Client and message text are required."));
  exit;
}

// Look up client email, account_id & full name from registration
$clientEmail = '';
$clientFullname = $username;
$uStmt = $conn->prepare("
    SELECT
        account_id,
        email,
        COALESCE(NULLIF(TRIM(CONCAT_WS(' ', firstname, middlename, surname)), ''), username) AS display_name
    FROM registration
    WHERE username = ?
    LIMIT 1
");
if ($uStmt) {
  $uStmt->bind_param("s", $username);
  $uStmt->execute();
  $uRes = $uStmt->get_result();
  if ($uRow = $uRes->fetch_assoc()) {
    if ($accountId === '') {
      $accountId = (string)($uRow['account_id'] ?? '');
    }
    $clientEmail = (string)($uRow['email'] ?? '');
    $clientFullname = (string)($uRow['display_name'] ?? $username);
  }
  $uStmt->close();
}

$senderRole = 'admin';
$stmt = $conn->prepare("INSERT INTO client_messages (account_id, username, sender_role, subject, message, is_read, created_at) VALUES (?, ?, ?, ?, ?, 0, NOW())");
if (!$stmt) {
  header("Location: messages?user=" . urlencode($username) . "&error=" . urlencode("Database error: " . $conn->error));
  exit;
}

$stmt->bind_param("sssss", $accountId, $username, $senderRole, $subject, $message);
if (!$stmt->execute()) {
  $err = $stmt->error;
  $stmt->close();
  header("Location: messages?user=" . urlencode($username) . "&error=" . urlencode("Failed to send message: " . $err));
  exit;
}
$stmt->close();

// Send optional email notification to client
if ($sendEmail && $clientEmail !== '' && filter_var($clientEmail, FILTER_VALIDATE_EMAIL)) {
  $safeName = htmlspecialchars($clientFullname, ENT_QUOTES, 'UTF-8');
  $safeSubj = htmlspecialchars($subject, ENT_QUOTES, 'UTF-8');
  $safeBody = nl2br(htmlspecialchars($message, ENT_QUOTES, 'UTF-8'));
  $year = date('Y');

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
    $mail->addAddress($clientEmail, $clientFullname);
    $mail->isHTML(true);
    $mail->Subject = "New Message from Support: {$subject} — Globe Capital Assets";

    $mail->Body = '
        <!DOCTYPE html>
        <html lang="en">
        <head><meta charset="UTF-8"></head>
        <body style="margin:0;padding:24px 12px;background-color:#080808;font-family:Inter,Segoe UI,Arial,sans-serif;color:#f8f5ec;">
          <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0">
            <tr>
              <td align="center">
                <table role="presentation" width="100%" style="max-width:500px;background-color:#12100b;border:1px solid rgba(214,181,109,0.28);border-radius:20px;overflow:hidden;">
                  <tr>
                    <td style="padding:22px 26px;background-color:#19160f;border-bottom:1px solid rgba(214,181,109,0.2);text-align:center;">
                      <div style="font-size:11px;font-weight:700;letter-spacing:0.14em;text-transform:uppercase;color:#D6B56D;">Direct Support Message</div>
                      <div style="font-size:18px;font-weight:700;color:#E9D49A;margin-top:4px;">Globe Capital Assets</div>
                    </td>
                  </tr>
                  <tr>
                    <td style="padding:24px 26px;">
                      <p style="margin:0 0 12px;font-size:14px;color:#e9dfc8;">Hello <strong style="color:#fffaf0;">' . $safeName . '</strong>,</p>
                      <p style="margin:0 0 16px;font-size:13px;color:#b6ad99;line-height:1.6;">
                        You have received a new message from the <strong style="color:#E9D49A;">Globe Capital Assets</strong> support desk. Every investment provides profits tailored to what you choose, and you can log in to your account dashboard anytime to view and reply directly.
                      </p>
                      <div style="padding:16px;background-color:#0b0a07;border:1px solid rgba(214,181,109,0.24);border-radius:14px;">
                        <div style="font-size:12px;font-weight:700;color:#E9D49A;margin-bottom:8px;">' . $safeSubj . '</div>
                        <div style="font-size:13px;color:#f8f5ec;line-height:1.6;">' . $safeBody . '</div>
                      </div>
                    </td>
                  </tr>
                  <tr>
                    <td style="padding:14px 26px;background-color:#19160f;border-top:1px solid rgba(214,181,109,0.18);text-align:center;font-size:11px;color:#968d7a;">
                      &copy; ' . $year . ' Globe Capital Assets. All Rights Reserved.
                    </td>
                  </tr>
                </table>
              </td>
            </tr>
          </table>
        </body>
        </html>';

    $mail->send();
  } catch (Throwable $e) {
    error_log('Client Message Email Error: ' . $e->getMessage());
  }
}

header("Location: messages?user=" . urlencode($username) . "&sent=1");
exit;
