<?php
ob_start();
session_start();
require_once('connect.php');
require_once('PHPMailer/PHPMailerAutoload.php');

if (!function_exists('get_magic_quotes_runtime')) {
    function get_magic_quotes_runtime(): bool
    {
        return false;
    }
}

function notifyAndRedirect(string $message, string $redirectUrl, bool $useHistoryBack = false): void
{
    $encodedMessage = json_encode($message, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
    $encodedUrl = json_encode($redirectUrl, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);

    echo '<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><title>Globe Capital Assets</title></head><body><script>';
    echo 'alert(' . $encodedMessage . ');';
    if ($useHistoryBack) {
        echo 'if (window.history.length > 1) { window.history.back(); } else { window.location.href = ' . $encodedUrl . '; }';
    } else {
        echo 'window.location.href = ' . $encodedUrl . ';';
    }
    echo '</script></body></html>';
    ob_end_flush();
    exit;
}

$loginRedirectUrl = "./account/index.php?error=login_required";
if (!file_exists($loginRedirectUrl) && file_exists("./account/index")) {
    $loginRedirectUrl = "./account/index";
}

$fallbackRedirect = !empty($_SERVER['HTTP_REFERER']) ? (string)$_SERVER['HTTP_REFERER'] : 'index.php';

// Support both client account session and user session keys
$username = trim((string)($_SESSION['account_user'] ?? $_SESSION['username'] ?? $_SESSION['user'] ?? ''));
$accountId = trim((string)($_SESSION['account_id'] ?? ''));

// Block any unauthenticated access or purchase attempt
if ($username === '' && $accountId === '') {
    notifyAndRedirect(
        "Login first to place purchase on Globe Capital Assets.",
        $loginRedirectUrl
    );
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    notifyAndRedirect(
        "Please select a mining unit and submit the hardware order form to place your purchase.",
        $fallbackRedirect
    );
}

// Server-side hardware catalog & payment wallets
$minerCatalog = [
    'BITMAIN MINER' => 7500.00,
    'GPU MINER'     => 5750.00,
    'AVALON MINER'  => 9000.00,
    'ANT MINER'     => 6500.00,
];

$walletMap = [
    'Bitcoin'  => 'bc1qrzdnsecuv6j5yxapf2d879rt05hd52zltghc8n',
    'USDT'     => 'TQGoQYn54VzUgB8RumRMuLnyAisS31yoqW',
    'Ethereum' => '0xd201F741769d742b52bCAc919b700DF6e692a380',
];

$minerNameRaw = strtoupper(trim((string)($_POST['miner_name'] ?? '')));
$quantityRaw = filter_input(INPUT_POST, 'quantity', FILTER_VALIDATE_INT);
$paymentMethodRaw = trim((string)($_POST['payment_method'] ?? ''));
$postedWallet = trim((string)($_POST['wallet_address'] ?? ''));

if (!array_key_exists($minerNameRaw, $minerCatalog)) {
    notifyAndRedirect(
        "Error: Please select a valid mining hardware unit before confirming your purchase.",
        $fallbackRedirect,
        true
    );
}

if ($quantityRaw === false || $quantityRaw === null || $quantityRaw < 1 || $quantityRaw > 100) {
    notifyAndRedirect(
        "Error: Please enter a valid quantity between 1 and 100.",
        $fallbackRedirect,
        true
    );
}

if (!array_key_exists($paymentMethodRaw, $walletMap)) {
    notifyAndRedirect(
        "Error: Please select a valid payment currency (Bitcoin, USDT, or Ethereum).",
        $fallbackRedirect,
        true
    );
}

$expectedWallet = $walletMap[$paymentMethodRaw];
$walletAddress = ($postedWallet !== '' && hash_equals($expectedWallet, $postedWallet))
    ? $postedWallet
    : $expectedWallet;

$unitPrice = $minerCatalog[$minerNameRaw];
$totalAmount = round($unitPrice * $quantityRaw, 2);
$reference = 'MNR-' . strtoupper(bin2hex(random_bytes(4)));
$status = 'Pending';
$dateCreated = date('Y-m-d H:i:s');

// Fetch account_id and user email if available
$userEmail = '';
if ($accountId === '' && $username !== '') {
    $accStmt = $conn->prepare("SELECT account_id, email FROM registration WHERE username = ? LIMIT 1");
    if ($accStmt) {
        $accStmt->bind_param("s", $username);
        $accStmt->execute();
        $accRes = $accStmt->get_result();
        if ($accRow = $accRes->fetch_assoc()) {
            $accountId = (string)($accRow['account_id'] ?? '');
            $userEmail = (string)($accRow['email'] ?? '');
        }
        $accStmt->close();
    }
} elseif ($accountId !== '') {
    $accStmt = $conn->prepare("SELECT username, email FROM registration WHERE account_id = ? LIMIT 1");
    if ($accStmt) {
        $accStmt->bind_param("s", $accountId);
        $accStmt->execute();
        $accRes = $accStmt->get_result();
        if ($accRow = $accRes->fetch_assoc()) {
            if ($username === '') {
                $username = (string)($accRow['username'] ?? '');
            }
            $userEmail = (string)($accRow['email'] ?? '');
        }
        $accStmt->close();
    }
}

$insertSql = "INSERT INTO miner_orders
    (reference, account_id, username, miner_name, unit_price, quantity, total_amount, payment_method, wallet_address, status, date_created)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($insertSql);
if (!$stmt) {
    notifyAndRedirect(
        "Error: Unable to prepare your hardware order right now. Please try again shortly.",
        $fallbackRedirect,
        true
    );
}

$stmt->bind_param(
    "ssssdidssss",
    $reference,
    $accountId,
    $username,
    $minerNameRaw,
    $unitPrice,
    $quantityRaw,
    $totalAmount,
    $paymentMethodRaw,
    $walletAddress,
    $status,
    $dateCreated
);

if (!$stmt->execute()) {
    $stmt->close();
    notifyAndRedirect(
        "Error: We could not save your hardware payment order. Please try again.",
        $fallbackRedirect,
        true
    );
}
$stmt->close();

// Prepare safe formatted email values
$safeReference = htmlspecialchars($reference, ENT_QUOTES, 'UTF-8');
$safeUsername = htmlspecialchars($username !== '' ? $username : ($accountId ?: 'Client'), ENT_QUOTES, 'UTF-8');
$safeMinerName = htmlspecialchars($minerNameRaw, ENT_QUOTES, 'UTF-8');
$safePaymentMethod = htmlspecialchars($paymentMethodRaw, ENT_QUOTES, 'UTF-8');
$safeWalletAddress = htmlspecialchars($walletAddress, ENT_QUOTES, 'UTF-8');
$safeStatus = htmlspecialchars($status, ENT_QUOTES, 'UTF-8');
$formattedUnitPrice = number_format($unitPrice, 2);
$formattedTotal = number_format($totalAmount, 2);
$currentYear = date('Y');

$emailBody = '
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Hardware Payment Order | Globe Capital Assets</title>
</head>
<body style="margin:0;padding:24px 12px;background-color:#080808;font-family:Inter,Segoe UI,Arial,sans-serif;color:#f8f5ec;">
  <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0">
    <tr>
      <td align="center">
        <table role="presentation" width="100%" style="max-width:500px;background-color:#12100b;border:1px solid rgba(214,181,109,0.28);border-radius:20px;overflow:hidden;box-shadow:0 22px 50px rgba(0,0,0,0.65);">
          <tr>
            <td style="padding:24px 28px 18px;border-bottom:1px solid rgba(214,181,109,0.20);background-color:#19160f;text-align:center;">
              <div style="font-size:11px;font-weight:700;letter-spacing:0.14em;text-transform:uppercase;color:#D6B56D;margin-bottom:5px;">
                Mining Hardware Order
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
                Your mining hardware payment order has been recorded on <strong style="color:#E9D49A;">Globe Capital Assets</strong>. Every allocation on our platform is structured to provide profits tailored to what you choose once verified.
              </p>

              <div style="margin:0 0 20px;padding:16px 18px;background-color:#0b0a07;border:1px solid rgba(214,181,109,0.24);border-radius:14px;">
                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0">
                  <tr>
                    <td style="padding:7px 0;font-size:13px;color:#b6ad99;border-bottom:1px solid rgba(214,181,109,0.12);">Order Reference:</td>
                    <td style="padding:7px 0;font-size:13px;font-weight:700;color:#E9D49A;text-align:right;border-bottom:1px solid rgba(214,181,109,0.12);">' . $safeReference . '</td>
                  </tr>
                  <tr>
                    <td style="padding:7px 0;font-size:13px;color:#b6ad99;border-bottom:1px solid rgba(214,181,109,0.12);">Hardware Unit:</td>
                    <td style="padding:7px 0;font-size:13px;font-weight:700;color:#fffaf0;text-align:right;border-bottom:1px solid rgba(214,181,109,0.12);">' . $safeMinerName . '</td>
                  </tr>
                  <tr>
                    <td style="padding:7px 0;font-size:13px;color:#b6ad99;border-bottom:1px solid rgba(214,181,109,0.12);">Unit Price / Qty:</td>
                    <td style="padding:7px 0;font-size:13px;color:#e9dfc8;text-align:right;border-bottom:1px solid rgba(214,181,109,0.12);">$' . $formattedUnitPrice . ' &times; ' . (int)$quantityRaw . '</td>
                  </tr>
                  <tr>
                    <td style="padding:7px 0;font-size:13px;color:#b6ad99;border-bottom:1px solid rgba(214,181,109,0.12);">Total Payment:</td>
                    <td style="padding:7px 0;font-size:14px;font-weight:700;color:#34d399;text-align:right;border-bottom:1px solid rgba(214,181,109,0.12);">$' . $formattedTotal . '</td>
                  </tr>
                  <tr>
                    <td style="padding:7px 0;font-size:13px;color:#b6ad99;border-bottom:1px solid rgba(214,181,109,0.12);">Payment Currency:</td>
                    <td style="padding:7px 0;font-size:13px;font-weight:600;color:#e9dfc8;text-align:right;border-bottom:1px solid rgba(214,181,109,0.12);">' . $safePaymentMethod . '</td>
                  </tr>
                  <tr>
                    <td style="padding:7px 0;font-size:13px;color:#b6ad99;border-bottom:1px solid rgba(214,181,109,0.12);">Wallet Address:</td>
                    <td style="padding:7px 0;font-size:12px;color:#E9D49A;text-align:right;word-break:break-all;border-bottom:1px solid rgba(214,181,109,0.12);">' . $safeWalletAddress . '</td>
                  </tr>
                  <tr>
                    <td style="padding:7px 0;font-size:13px;color:#b6ad99;">Order Status:</td>
                    <td style="padding:7px 0;font-size:13px;font-weight:700;color:#D6B56D;text-align:right;">' . $safeStatus . '</td>
                  </tr>
                </table>
              </div>

              <p style="margin:0;font-size:12px;line-height:1.6;color:#968d7a;">
                Thank you for investing with <strong style="color:#E9D49A;">Globe Capital Assets</strong>. Once your crypto payment is confirmed, our team will activate your hardware allocation smoothly.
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

$emailSent = false;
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

    $mail->addAddress('francisnwankwo1972@gmail.com', 'Admin');
    if ($userEmail !== '' && filter_var($userEmail, FILTER_VALIDATE_EMAIL)) {
        $mail->addAddress($userEmail, $safeUsername);
    }

    $mail->isHTML(true);
    $mail->Subject = "Hardware Order Logged ({$safeReference}) - Globe Capital Assets";
    $mail->Body = $emailBody;

    if (!$mail->send()) {
        error_log('Miner Order Mailer Error: ' . $mail->ErrorInfo);
        $emailSent = false;
    } else {
        $emailSent = true;
    }
} catch (Throwable $e) {
    error_log('Miner Order Mailer Exception: ' . $e->getMessage());
    $emailSent = false;
}

$successRedirect = $fallbackRedirect . (strpos($fallbackRedirect, '?') !== false ? '&' : '?') . 'miner_success=1&ref=' . urlencode($reference);

if ($emailSent) {
    notifyAndRedirect(
        "Success! Your {$minerNameRaw} order ({$reference}) for \${$formattedTotal} ({$paymentMethodRaw}) has been saved and an email confirmation has been sent.",
        $successRedirect
    );
} else {
    notifyAndRedirect(
        "Success! Your {$minerNameRaw} order ({$reference}) for \${$formattedTotal} ({$paymentMethodRaw}) has been saved. Email notification could not be sent right away.",
        $successRedirect
    );
}
