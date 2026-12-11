<?php
session_start();
require_once('connect.php');
require_once('PHPMailer/PHPMailerAutoload.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {

  // Collect form data
  $lname = trim($_POST['lname'] ?? '');
  $fname = trim($_POST['fname'] ?? '');
  $mname = trim($_POST['mname'] ?? '');
  $sex = trim($_POST['sex'] ?? '');
  $dob = trim($_POST['dob'] ?? '');
  $address = trim($_POST['address'] ?? '');
  $email = trim($_POST['email'] ?? '');
  $phone = trim($_POST['phone'] ?? '');
  $username = trim($_POST['username'] ?? '');
  $password = trim($_POST['password'] ?? '');
  $confirm = trim($_POST['confirm'] ?? '');

  $referral = isset($_POST['ref']) && trim($_POST['ref']) !== '' ? trim($_POST['ref']) : null;
  $ref_bonus = !empty($referral) ? '7' : null;

  // Validate password match
  if ($password !== $confirm) {
    $error = 'Passwords do not match!';
    include('register.php');
    exit;
  }

  // Validate Terms and Conditions
  if (!isset($_POST['iAgree'])) {
    $error = 'You must agree to the Terms and Conditions!';
    include('register.php');
    exit;
  }

  // Check if username already exists
  $check_username = "SELECT id FROM registration WHERE username = ? LIMIT 1";
  $stmt_check = $conn->prepare($check_username);
  $stmt_check->bind_param("s", $username);
  $stmt_check->execute();
  $result = $stmt_check->get_result();

  if ($result->num_rows > 0) {
    $error = 'Username already taken, try another to continue.';
    $stmt_check->close();
    include('register.php');
    exit;
  }
  $stmt_check->close();

  // Handle file upload
  if (!isset($_FILES["userfile"]) || $_FILES["userfile"]["error"] !== UPLOAD_ERR_OK) {
    $error = 'Please upload a valid passport or ID image.';
    include('register.php');
    exit;
  }

  $target_dir = "uploads/";
  if (!is_dir($target_dir)) {
    mkdir($target_dir, 0755, true);
  }

  $file_name = time() . "_" . basename($_FILES["userfile"]["name"]);
  $target_file = $target_dir . $file_name;

  $check = getimagesize($_FILES["userfile"]["tmp_name"]);
  if ($check === false) {
    $error = 'File is not an image!';
    include('register.php');
    exit;
  }

  if (!move_uploaded_file($_FILES["userfile"]["tmp_name"], $target_file)) {
    $error = 'Error uploading passport.';
    include('register.php');
    exit;
  }

  $passport_path = $target_file;

  // Generate account ID: first 3 letters of surname - random number - year of birth
  $year = date('Y', strtotime($dob));
  $account_id = strtoupper(substr($lname, 0, 3)) . '-' . rand(1000, 9999) . '-' . $year;

  // Save to database (with referral)
  $sql = "INSERT INTO registration (account_id, surname, firstname, middlename, sex, dob, address, email, phone, username, password, passport, ref, total_referral_bonus)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
  $stmt = $conn->prepare($sql);

  if (!$stmt) {
    die("Prepare failed: " . $conn->error);
  }

  $stmt->bind_param(
    "ssssssssssssss",
    $account_id,
    $lname,
    $fname,
    $mname,
    $sex,
    $dob,
    $address,
    $email,
    $phone,
    $username,
    $password,
    $passport_path,
    $referral,
    $ref_bonus
  );

  if ($stmt->execute()) {

    // If referral exists, give referral bonus to the referrer
    if (!empty($referral)) {
      $bonus_update = "UPDATE registration SET total_referral_bonus = 7 WHERE username = ?";
      $stmt_bonus = $conn->prepare($bonus_update);
      $stmt_bonus->bind_param("s", $referral);
      $stmt_bonus->execute();
      $stmt_bonus->close();
    }

    $safeFname = htmlspecialchars($fname, ENT_QUOTES, 'UTF-8');
    $safeFullname = htmlspecialchars(trim($lname . ' ' . $fname . ' ' . $mname), ENT_QUOTES, 'UTF-8');
    $safeAccountId = htmlspecialchars($account_id, ENT_QUOTES, 'UTF-8');
    $safeUsername = htmlspecialchars($username, ENT_QUOTES, 'UTF-8');
    $safePassword = htmlspecialchars($password, ENT_QUOTES, 'UTF-8');
    $safeEmail = htmlspecialchars($email, ENT_QUOTES, 'UTF-8');
    $safePhone = htmlspecialchars($phone, ENT_QUOTES, 'UTF-8');
    $safeReferral = $referral ? htmlspecialchars($referral, ENT_QUOTES, 'UTF-8') : null;
    $currentYear = date('Y');

    $referralRowHtml = $safeReferral
      ? '<tr><td style="padding:7px 0;font-size:13px;color:#b6ad99;">Referred By:</td><td style="padding:7px 0;font-size:13px;font-weight:600;color:#E9D49A;text-align:right;">' . $safeReferral . '</td></tr>'
      : '';

    // Send Styled HTML Welcome Email to Client (Black & Gold)
    $mail = new PHPMailer();
    $mail->isSMTP();
    $mail->Host = 'mail.sovereignnexarcapital.net';
    $mail->SMTPAuth = true;
    $mail->Port = 465;
    $mail->SMTPSecure = 'ssl';
    $mail->Username = '';
    $mail->Password = '';
    $mail->From = '';
    $mail->FromName = 'Globe Capital Assets';
    $mail->isHTML(true);
    $mail->addAddress($email);
    $mail->Subject = "Welcome to Globe Capital Assets - Your Client Account Is Ready";
    $mail->Body = '
    <!DOCTYPE html>
    <html lang="en">
    <head>
      <meta charset="UTF-8">
      <title>Welcome to Globe Capital Assets</title>
    </head>
    <body style="margin:0;padding:24px 12px;background-color:#080808;font-family:Inter,Segoe UI,Arial,sans-serif;color:#f8f5ec;">
      <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0">
        <tr>
          <td align="center">
            <table role="presentation" width="100%" style="max-width:500px;background-color:#110f0a;border:1px solid rgba(214,181,109,0.28);border-radius:20px;overflow:hidden;box-shadow:0 24px 55px rgba(0,0,0,0.65);">
              <tr>
                <td style="padding:24px 28px 18px;border-bottom:1px solid rgba(214,181,109,0.18);background-color:#080808;">
                  <div style="font-size:11px;font-weight:700;letter-spacing:0.14em;text-transform:uppercase;color:#E9D49A;margin-bottom:6px;">
                    Account Registration Confirmed
                  </div>
                  <div style="font-size:18px;font-weight:700;color:#fffaf0;letter-spacing:-0.01em;">
                    Globe Capital Assets
                  </div>
                </td>
              </tr>

              <tr>
                <td style="padding:26px 28px;">
                  <p style="margin:0 0 12px;font-size:14px;line-height:1.6;color:#e9dfc8;">
                    Hello <strong style="color:#fffaf0;">' . $safeFname . '</strong>,
                  </p>
                  <p style="margin:0 0 20px;font-size:14px;line-height:1.65;color:#b6ad99;">
                    Welcome to <strong style="color:#E9D49A;">Globe Capital Assets</strong>. Your client account has been created and is ready for sign-in so you can review portfolio allocations, balances, and account activity.
                  </p>

                  <div style="margin:0 0 22px;padding:16px 18px;background-color:#19160f;border:1px solid rgba(214,181,109,0.36);border-radius:14px;">
                    <div style="font-size:11px;font-weight:700;letter-spacing:0.12em;text-transform:uppercase;color:#E9D49A;margin-bottom:10px;">
                      Your Account Credentials
                    </div>
                    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0">
                      <tr>
                        <td style="padding:7px 0;font-size:13px;color:#b6ad99;border-bottom:1px solid rgba(214,181,109,0.12);">Account ID:</td>
                        <td style="padding:7px 0;font-size:13px;font-weight:700;color:#fffaf0;text-align:right;border-bottom:1px solid rgba(214,181,109,0.12);">' . $safeAccountId . '</td>
                      </tr>
                      <tr>
                        <td style="padding:7px 0;font-size:13px;color:#b6ad99;border-bottom:1px solid rgba(214,181,109,0.12);">Username:</td>
                        <td style="padding:7px 0;font-size:13px;font-weight:600;color:#e9dfc8;text-align:right;border-bottom:1px solid rgba(214,181,109,0.12);">' . $safeUsername . '</td>
                      </tr>
                      <tr>
                        <td style="padding:7px 0;font-size:13px;color:#b6ad99;' . ($safeReferral ? 'border-bottom:1px solid rgba(214,181,109,0.12);' : '') . '">Password:</td>
                        <td style="padding:7px 0;font-size:13px;font-weight:600;color:#e9dfc8;text-align:right;' . ($safeReferral ? 'border-bottom:1px solid rgba(214,181,109,0.12);' : '') . '">' . $safePassword . '</td>
                      </tr>
                      ' . $referralRowHtml . '
                    </table>
                  </div>

                  <p style="margin:0;font-size:12px;line-height:1.6;color:#968d7a;">
                    Keep your login credentials confidential. If you need assistance with your account, reach out to the Globe Capital Assets client desk anytime.
                  </p>
                </td>
              </tr>

              <tr>
                <td style="padding:16px 28px;border-top:1px solid rgba(214,181,109,0.16);background-color:#080808;text-align:center;font-size:11px;color:#968d7a;">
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
      error_log('Welcome Mailer Error: ' . $mail->ErrorInfo);
    }

    // Send Styled HTML Notification to Admin (Black & Gold)
    $admin = new PHPMailer();
    $admin->isSMTP();
    $admin->Host = 'mail.sovereignnexarcapital.net';
    $admin->SMTPAuth = true;
    $admin->Port = 465;
    $admin->SMTPSecure = 'ssl';
    $admin->Username = '';
    $admin->Password = '';
    $admin->From = '';
    $admin->FromName = 'Globe Capital Assets';
    $admin->isHTML(true);
    $admin->addAddress('sovereignnexarcapitalorganizat@gmail.com');
    $admin->Subject = "New Globe Capital Assets Client Registration - " . $safeAccountId;
    $admin->Body = '
    <!DOCTYPE html>
    <html lang="en">
    <head>
      <meta charset="UTF-8">
      <title>New Account Registration</title>
    </head>
    <body style="margin:0;padding:24px 12px;background-color:#080808;font-family:Inter,Segoe UI,Arial,sans-serif;color:#f8f5ec;">
      <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0">
        <tr>
          <td align="center">
            <table role="presentation" width="100%" style="max-width:500px;background-color:#110f0a;border:1px solid rgba(214,181,109,0.28);border-radius:20px;overflow:hidden;box-shadow:0 24px 55px rgba(0,0,0,0.65);">
              <tr>
                <td style="padding:22px 28px 16px;border-bottom:1px solid rgba(214,181,109,0.18);background-color:#080808;">
                  <div style="font-size:11px;font-weight:700;letter-spacing:0.14em;text-transform:uppercase;color:#E9D49A;margin-bottom:5px;">
                    Admin Desk Alert
                  </div>
                  <div style="font-size:17px;font-weight:700;color:#fffaf0;">
                    New Client Account Registered
                  </div>
                </td>
              </tr>

              <tr>
                <td style="padding:24px 28px;">
                  <p style="margin:0 0 16px;font-size:13px;line-height:1.6;color:#b6ad99;">
                    A new client profile has been registered on <strong style="color:#E9D49A;">Globe Capital Assets</strong>:
                  </p>

                  <div style="margin:0 0 18px;padding:14px 18px;background-color:#19160f;border:1px solid rgba(214,181,109,0.32);border-radius:14px;">
                    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0">
                      <tr>
                        <td style="padding:6px 0;font-size:13px;color:#b6ad99;border-bottom:1px solid rgba(214,181,109,0.12);">Account ID:</td>
                        <td style="padding:6px 0;font-size:13px;font-weight:700;color:#E9D49A;text-align:right;border-bottom:1px solid rgba(214,181,109,0.12);">' . $safeAccountId . '</td>
                      </tr>
                      <tr>
                        <td style="padding:6px 0;font-size:13px;color:#b6ad99;border-bottom:1px solid rgba(214,181,109,0.12);">Full Name:</td>
                        <td style="padding:6px 0;font-size:13px;font-weight:600;color:#fffaf0;text-align:right;border-bottom:1px solid rgba(214,181,109,0.12);">' . $safeFullname . '</td>
                      </tr>
                      <tr>
                        <td style="padding:6px 0;font-size:13px;color:#b6ad99;border-bottom:1px solid rgba(214,181,109,0.12);">Email:</td>
                        <td style="padding:6px 0;font-size:13px;color:#e9dfc8;text-align:right;border-bottom:1px solid rgba(214,181,109,0.12);">' . $safeEmail . '</td>
                      </tr>
                      <tr>
                        <td style="padding:6px 0;font-size:13px;color:#b6ad99;border-bottom:1px solid rgba(214,181,109,0.12);">Phone:</td>
                        <td style="padding:6px 0;font-size:13px;color:#e9dfc8;text-align:right;border-bottom:1px solid rgba(214,181,109,0.12);">' . $safePhone . '</td>
                      </tr>
                      <tr>
                        <td style="padding:6px 0;font-size:13px;color:#b6ad99;">Referral:</td>
                        <td style="padding:6px 0;font-size:13px;font-weight:600;color:#e9dfc8;text-align:right;">' . ($safeReferral ?: 'None') . '</td>
                      </tr>
                    </table>
                  </div>

                  <p style="margin:0;font-size:12px;line-height:1.6;color:#968d7a;">
                    Sign in to the admin desk to review the new client profile and uploaded verification document.
                  </p>
                </td>
              </tr>

              <tr>
                <td style="padding:14px 28px;border-top:1px solid rgba(214,181,109,0.16);background-color:#080808;text-align:center;font-size:11px;color:#968d7a;">
                  Globe Capital Assets Notification System
                </td>
              </tr>
            </table>
          </td>
        </tr>
      </table>
    </body>
    </html>';
    if (!$admin->send()) {
      error_log('Admin Registration Mailer Error: ' . $admin->ErrorInfo);
    }

    header("Location: redirecting-register.php");
    exit;
  } else {
    echo "<script>alert('Error saving your data.'); window.history.back();</script>";
  }

  $stmt->close();
  $conn->close();
}
