<?php
session_start();
include('connect.php');
require_once('../PHPMailer/PHPMailerAutoload.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Retrieve and sanitize form inputs
    $token = trim($_POST['token']);
    $username = trim($_POST['username']);
    $wallet_type = trim($_POST['wallet_type']);
    $amount = floatval($_POST['amount']);
    $reference = trim($_POST['reference']);
    $description = trim($_POST['description']);
    $status = trim($_POST['status']);

    // Fetch user email from registration table using username
    $email_stmt = $conn->prepare("SELECT email FROM registration WHERE username = ? LIMIT 1");
    $email_stmt->bind_param("s", $username);
    $email_stmt->execute();
    $email_result = $email_stmt->get_result();
    if ($email_result->num_rows === 0) {
        $error = "User email not found.";
        include('edit_withdrawal.php');
        exit;
    }
    $user = $email_result->fetch_assoc();
    $email = $user['email'];
    $email_stmt->close();

    // Update Withdrawal record
    $stmt = $conn->prepare("UPDATE withdrawal 
    SET status=? 
    WHERE token=?");

    if ($stmt) {
        $stmt->bind_param("ss", $status, $token); // both are strings

        if ($stmt->execute()) {
            $safeUsername = htmlspecialchars($username, ENT_QUOTES, 'UTF-8');
            $safeWalletType = htmlspecialchars($wallet_type ?: 'Crypto Wallet', ENT_QUOTES, 'UTF-8');
            $safeReference = htmlspecialchars($reference ?: $token, ENT_QUOTES, 'UTF-8');
            $safeDescription = htmlspecialchars($description ?: 'Cryptocurrency investment / profit withdrawal', ENT_QUOTES, 'UTF-8');
            $safeStatus = htmlspecialchars($status, ENT_QUOTES, 'UTF-8');
            $formattedAmount = number_format($amount, 2);
            $currentYear = date('Y');

            $isApproved = (strcasecmp($status, 'Approved') === 0);
            $isRejected = (strcasecmp($status, 'Rejected') === 0);

            if ($isApproved || $isRejected) {
                $accentColor = $isApproved ? '#34d399' : '#f87171';
                $kickerText = $isApproved ? 'Withdrawal Disbursed' : 'Withdrawal Status Update';
                $leadMessage = $isApproved
                    ? 'Your cryptocurrency profit/balance withdrawal has been <strong style="color:#34d399;">approved</strong> and processed to your designated wallet.'
                    : 'Your cryptocurrency withdrawal request was <strong style="color:#f87171;">rejected</strong>. Please review the details below or contact our client support desk.';

                $mail = new PHPMailer();
                $mail->isSMTP();
                $mail->Host = 'mail.sovereignnexarcapital.net';
                $mail->SMTPAuth = true;
                $mail->Username = '';
                $mail->Password = '';
                $mail->SMTPSecure = 'ssl';
                $mail->Port = 465;

                $mail->setFrom('', 'Sovereign Nexar Capital');
                $mail->addAddress($email, $username);
                $mail->isHTML(true);

                $mail->Subject = $isApproved
                    ? "Withdrawal Approved - Sovereign Nexar Capital"
                    : "Withdrawal Rejected - Sovereign Nexar Capital";

                $mail->Body = '
                <!DOCTYPE html>
                <html lang="en">
                <head>
                  <meta charset="UTF-8">
                  <title>Sovereign Nexar Capital Withdrawal Update</title>
                </head>
                <body style="margin:0;padding:24px 12px;background-color:#0e1014;font-family:Inter,Segoe UI,Arial,sans-serif;color:#f8fafc;">
                  <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0">
                    <tr>
                      <td align="center">
                        <table role="presentation" width="100%" style="max-width:500px;background-color:#16191f;border:1px solid rgba(255,255,255,0.12);border-radius:20px;overflow:hidden;box-shadow:0 20px 45px rgba(0,0,0,0.55);">
                          <tr>
                            <td style="padding:24px 28px 18px;border-bottom:1px solid rgba(255,255,255,0.08);background-color:#12151b;">
                              <div style="font-size:11px;font-weight:700;letter-spacing:0.14em;text-transform:uppercase;color:' . $accentColor . ';margin-bottom:6px;">
                                ' . $kickerText . '
                              </div>
                              <div style="font-size:18px;font-weight:700;color:#ffffff;letter-spacing:-0.01em;">
                                Sovereign Nexar Capital
                              </div>
                            </td>
                          </tr>

                          <tr>
                            <td style="padding:26px 28px;">
                              <p style="margin:0 0 12px;font-size:14px;line-height:1.6;color:#cbd5e1;">
                                Hello <strong style="color:#ffffff;">' . $safeUsername . '</strong>,
                              </p>
                              <p style="margin:0 0 20px;font-size:14px;line-height:1.65;color:#94a3b8;">
                                ' . $leadMessage . '
                              </p>

                              <div style="margin:0 0 20px;padding:16px 18px;background-color:#1d222b;border:1px solid rgba(147,197,253,0.28);border-radius:14px;">
                                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0">
                                  <tr>
                                    <td style="padding:7px 0;font-size:13px;color:#94a3b8;border-bottom:1px solid rgba(255,255,255,0.06);">Status:</td>
                                    <td style="padding:7px 0;font-size:13px;font-weight:700;color:' . $accentColor . ';text-align:right;border-bottom:1px solid rgba(255,255,255,0.06);">' . $safeStatus . '</td>
                                  </tr>
                                  <tr>
                                    <td style="padding:7px 0;font-size:13px;color:#94a3b8;border-bottom:1px solid rgba(255,255,255,0.06);">Withdrawal Amount:</td>
                                    <td style="padding:7px 0;font-size:13px;font-weight:700;color:#93c5fd;text-align:right;border-bottom:1px solid rgba(255,255,255,0.06);">$' . $formattedAmount . '</td>
                                  </tr>
                                  <tr>
                                    <td style="padding:7px 0;font-size:13px;color:#94a3b8;border-bottom:1px solid rgba(255,255,255,0.06);">Wallet / Network:</td>
                                    <td style="padding:7px 0;font-size:13px;font-weight:600;color:#e2e8f0;text-align:right;border-bottom:1px solid rgba(255,255,255,0.06);">' . $safeWalletType . '</td>
                                  </tr>
                                  <tr>
                                    <td style="padding:7px 0;font-size:13px;color:#94a3b8;border-bottom:1px solid rgba(255,255,255,0.06);">Reference ID:</td>
                                    <td style="padding:7px 0;font-size:13px;color:#e2e8f0;text-align:right;border-bottom:1px solid rgba(255,255,255,0.06);">' . $safeReference . '</td>
                                  </tr>
                                  <tr>
                                    <td style="padding:7px 0;font-size:13px;color:#94a3b8;">Notes:</td>
                                    <td style="padding:7px 0;font-size:13px;color:#e2e8f0;text-align:right;">' . $safeDescription . '</td>
                                  </tr>
                                </table>
                              </div>

                              <p style="margin:0;font-size:12px;line-height:1.6;color:#64748b;">
                                Thank you for investing with <strong style="color:#cbd5e1;">Sovereign Nexar Capital</strong>. Contact our support desk anytime if you need assistance with your payouts or investment tiers.
                              </p>
                            </td>
                          </tr>

                          <tr>
                            <td style="padding:16px 28px;border-top:1px solid rgba(255,255,255,0.07);background-color:#12151b;text-align:center;font-size:11px;color:#64748b;">
                              &copy; ' . $currentYear . ' Sovereign Nexar Capital. All Rights Reserved.
                            </td>
                          </tr>
                        </table>
                      </td>
                    </tr>
                  </table>
                </body>
                </html>';

                $mail->send();
            }

            $stmt->close();
            // Redirect back to edit page with token in GET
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
