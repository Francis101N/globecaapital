<?php
session_start();
include('connect.php');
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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['id'] ?? 0);
    $username = trim((string)($_POST['username'] ?? ''));
    $accountId = trim((string)($_POST['account_id'] ?? ''));
    $miner_name = trim((string)($_POST['miner_name'] ?? ''));
    $payment_method = trim((string)($_POST['payment_method'] ?? ''));
    $quantity = max(1, intval($_POST['quantity'] ?? 1));
    $unit_price = floatval($_POST['unit_price'] ?? 0);
    $total_amount = floatval($_POST['total_amount'] ?? 0);
    if ($total_amount <= 0 && $unit_price > 0) {
        $total_amount = round($unit_price * $quantity, 2);
    }
    $wallet_address = trim((string)($_POST['wallet_address'] ?? ''));
    $status = trim((string)($_POST['status'] ?? 'Pending'));

    if ($id <= 0) {
        header("Location: miner_orders?error=" . urlencode("Invalid mining equipment order ID."));
        exit;
    }

    // Fetch order reference and client email/address details
    $reference = '';
    $orderStmt = $conn->prepare("SELECT reference, account_id, username, miner_name, unit_price, quantity, total_amount, payment_method, wallet_address FROM miner_orders WHERE id = ? LIMIT 1");
    if ($orderStmt) {
        $orderStmt->bind_param("i", $id);
        $orderStmt->execute();
        $orderRes = $orderStmt->get_result();
        if ($orderRow = $orderRes->fetch_assoc()) {
            $reference = (string)($orderRow['reference'] ?? '');
            if ($accountId === '') {
                $accountId = (string)($orderRow['account_id'] ?? '');
            }
            if ($username === '') {
                $username = (string)($orderRow['username'] ?? '');
            }
            if ($miner_name === '') {
                $miner_name = (string)($orderRow['miner_name'] ?? '');
            }
            if ($unit_price <= 0) {
                $unit_price = (float)($orderRow['unit_price'] ?? 0);
            }
            if ($quantity <= 0) {
                $quantity = max(1, (int)($orderRow['quantity'] ?? 1));
            }
            if ($total_amount <= 0) {
                $total_amount = (float)($orderRow['total_amount'] ?? 0);
            }
            if ($payment_method === '') {
                $payment_method = (string)($orderRow['payment_method'] ?? '');
            }
            if ($wallet_address === '') {
                $wallet_address = (string)($orderRow['wallet_address'] ?? '');
            }
        }
        $orderStmt->close();
    }

    // Fetch client email, full name, and address from registration table
    $email = '';
    $deliveryAddress = '';
    $clientFullname = $username !== '' ? $username : ($accountId !== '' ? $accountId : 'Client');

    if ($username !== '' || $accountId !== '') {
        $email_stmt = $conn->prepare("
            SELECT
                username,
                email,
                address,
                COALESCE(NULLIF(TRIM(CONCAT_WS(' ', firstname, middlename, surname)), ''), username) AS display_name
            FROM registration
            WHERE username = ? OR account_id = ?
            LIMIT 1
        ");
        if ($email_stmt) {
            $email_stmt->bind_param("ss", $username, $accountId);
            $email_stmt->execute();
            $email_result = $email_stmt->get_result();
            if ($user = $email_result->fetch_assoc()) {
                $email = (string)($user['email'] ?? '');
                $deliveryAddress = trim((string)($user['address'] ?? ''));
                if ($username === '' && !empty($user['username'])) {
                    $username = (string)$user['username'];
                }
                if (!empty($user['display_name'])) {
                    $clientFullname = (string)$user['display_name'];
                }
            }
            $email_stmt->close();
        }
    }

    // Update mining equipment order record
    $stmt = $conn->prepare("UPDATE miner_orders
        SET miner_name = ?, unit_price = ?, quantity = ?, total_amount = ?, payment_method = ?, wallet_address = ?, status = ?
        WHERE id = ?");

    if ($stmt) {
        $stmt->bind_param("sdidsssi", $miner_name, $unit_price, $quantity, $total_amount, $payment_method, $wallet_address, $status, $id);

        if ($stmt->execute()) {
            $stmt->close();

            $displayClient = $username !== '' ? $username : ($accountId !== '' ? $accountId : 'Client');
            $safeGreetingName = htmlspecialchars($clientFullname, ENT_QUOTES, 'UTF-8');
            $safeReference = htmlspecialchars($reference !== '' ? $reference : ('MNR-' . $id), ENT_QUOTES, 'UTF-8');
            $safeMinerName = htmlspecialchars($miner_name, ENT_QUOTES, 'UTF-8');
            $safeMethod = htmlspecialchars($payment_method, ENT_QUOTES, 'UTF-8');
            $safeWallet = htmlspecialchars($wallet_address, ENT_QUOTES, 'UTF-8');
            $safeStatus = htmlspecialchars($status, ENT_QUOTES, 'UTF-8');
            $safeDeliveryAddress = htmlspecialchars(
                $deliveryAddress !== '' ? $deliveryAddress : 'your registered profile / delivery address on file',
                ENT_QUOTES,
                'UTF-8'
            );
            $formattedTotal = number_format($total_amount, 2);
            $currentYear = date('Y');

            $isApproved = (strcasecmp($status, 'Approved') === 0 || strcasecmp($status, 'Completed') === 0);
            $isRejected = (strcasecmp($status, 'Rejected') === 0);

            if (($isApproved || $isRejected) && $email !== '' && filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $accentColor = $isApproved ? '#34d399' : '#fca5a5';
                $kickerText = $isApproved ? 'Hardware Order Approved & Dispatching' : 'Mining Equipment Order Update';
                $leadMessage = $isApproved
                    ? 'Your mining equipment order (<strong style="color:#E9D49A;">' . $safeReference . '</strong>) has been <strong style="color:#34d399;">approved</strong>. Your hardware will be delivered to <strong style="color:#fffaf0;">' . $safeDeliveryAddress . '</strong> soon, and every investment on Globe Capital Assets provides profits tailored to what you choose.'
                    : 'Your mining equipment order (<strong style="color:#E9D49A;">' . $safeReference . '</strong>) was <strong style="color:#fca5a5;">not approved</strong> during payment verification. Please contact our support team if you need assistance completing your hardware allocation.';

                $deliveryRowHtml = $isApproved
                    ? '<tr>
                        <td style="padding:7px 0;font-size:13px;color:#b6ad99;border-bottom:1px solid rgba(214,181,109,0.12);">Delivery Destination:</td>
                        <td style="padding:7px 0;font-size:12px;font-weight:700;color:#34d399;text-align:right;border-bottom:1px solid rgba(214,181,109,0.12);">' . $safeDeliveryAddress . '</td>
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
                    $mail->addAddress($email, $clientFullname);
                    $mail->isHTML(true);

                    $mail->Subject = $isApproved
                        ? "Mining Equipment Approved & Dispatching ({$safeReference}) — Globe Capital Assets"
                        : "Mining Equipment Order Update ({$safeReference}) — Globe Capital Assets";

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
                      <title>Globe Capital Assets Mining Equipment Update</title>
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
                                    Hello <strong style="color:#fffaf0;">' . $safeGreetingName . '</strong>,
                                  </p>
                                  <p style="margin:0 0 20px;font-size:13px;line-height:1.65;color:#b6ad99;">
                                    ' . $leadMessage . '
                                  </p>

                                  <div style="margin:0 0 20px;padding:16px 18px;background-color:#0b0a07;border:1px solid rgba(214,181,109,0.24);border-radius:14px;">
                                    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0">
                                      <tr>
                                        <td style="padding:7px 0;font-size:13px;color:#b6ad99;border-bottom:1px solid rgba(214,181,109,0.12);">Order Reference:</td>
                                        <td style="padding:7px 0;font-size:13px;font-weight:700;color:#E9D49A;text-align:right;border-bottom:1px solid rgba(214,181,109,0.12);">' . $safeReference . '</td>
                                      </tr>
                                      <tr>
                                        <td style="padding:7px 0;font-size:13px;color:#b6ad99;border-bottom:1px solid rgba(214,181,109,0.12);">Status:</td>
                                        <td style="padding:7px 0;font-size:13px;font-weight:700;color:' . $accentColor . ';text-align:right;border-bottom:1px solid rgba(214,181,109,0.12);">' . $safeStatus . '</td>
                                      </tr>
                                      <tr>
                                        <td style="padding:7px 0;font-size:13px;color:#b6ad99;border-bottom:1px solid rgba(214,181,109,0.12);">Hardware Unit:</td>
                                        <td style="padding:7px 0;font-size:13px;font-weight:600;color:#fffaf0;text-align:right;border-bottom:1px solid rgba(214,181,109,0.12);">' . $safeMinerName . ' &times; ' . $quantity . '</td>
                                      </tr>
                                      <tr>
                                        <td style="padding:7px 0;font-size:13px;color:#b6ad99;border-bottom:1px solid rgba(214,181,109,0.12);">Total Payment:</td>
                                        <td style="padding:7px 0;font-size:13px;font-weight:700;color:#E9D49A;text-align:right;border-bottom:1px solid rgba(214,181,109,0.12);">$' . $formattedTotal . '</td>
                                      </tr>
                                      ' . $deliveryRowHtml . '
                                      <tr>
                                        <td style="padding:7px 0;font-size:13px;color:#b6ad99;border-bottom:1px solid rgba(214,181,109,0.12);">Payment Method:</td>
                                        <td style="padding:7px 0;font-size:13px;color:#e9dfc8;text-align:right;border-bottom:1px solid rgba(214,181,109,0.12);">' . $safeMethod . '</td>
                                      </tr>
                                      <tr>
                                        <td style="padding:7px 0;font-size:13px;color:#b6ad99;">Payment Wallet:</td>
                                        <td style="padding:7px 0;font-size:12px;color:#e9dfc8;text-align:right;word-break:break-all;">' . $safeWallet . '</td>
                                      </tr>
                                    </table>
                                  </div>

                                  <p style="margin:0;font-size:12px;line-height:1.6;color:#968d7a;">
                                    Thank you for building with <strong style="color:#E9D49A;">Globe Capital Assets</strong>. Every investment provides profits tailored to what you choose, and our support team is ready to assist with your delivery and portfolio.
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

                    if (!$mail->send()) {
                        error_log('Miner Order Update Mailer Error: ' . $mail->ErrorInfo);
                    }
                } catch (Throwable $e) {
                    error_log('Miner Order Update Mailer Exception: ' . $e->getMessage());
                }
            }

            header("Location: edit_miner_order.php?id=$id&success=1");
            exit;
        } else {
            $errMsg = $stmt->error;
            $stmt->close();
            header("Location: edit_miner_order.php?id=$id&error=" . urlencode($errMsg));
            exit;
        }
    } else {
        header("Location: edit_miner_order.php?id=$id&error=" . urlencode($conn->error));
        exit;
    }
} else {
    header("Location: miner_orders");
    exit;
}
