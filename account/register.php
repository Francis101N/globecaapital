<?php
include('connect.php');
require_once('fns.php');
ini_set('display_errors', 0); // Disable error display
error_reporting(0);           // Turn off all error reporting
?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Open an account with Globe Capital Assets">
    <meta name="author" content="Globe Capital Assets">
    <link rel="shortcut icon" href="../assets/img/new-logo.png" type="image/png">

    <title>Register | Globe Capital Assets</title>

    <!-- Custom fonts for this template-->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="css/sb-admin-2.min.css" rel="stylesheet">

    <style>
        /* =========================================================
           GLOBE CAPITAL ASSETS REGISTRATION (BLACK + GOLD GLASS)
           ========================================================= */
        html,
        body {
            min-height: 100%;
            margin: 0;
            padding: 0;
            background-color: #080808 !important;
            color: #f8f5ec !important;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
        }

        .gca-reg-body {
            position: relative;
            min-height: 100vh;
            background-image: none;
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            display: flex;
            flex-direction: column;
        }

        /* Deep obsidian-black overlay with warm gold radial ambient glow */
        .gca-reg-body::before {
            content: "";
            position: fixed;
            inset: 0;
            background:
                radial-gradient(ellipse at 16% 12%, rgba(214, 181, 109, 0.15) 0%, transparent 42%),
                radial-gradient(ellipse at 88% 82%, rgba(168, 135, 62, 0.10) 0%, transparent 38%),
                linear-gradient(145deg, rgba(8, 8, 8, 0.97), rgba(17, 15, 10, 0.96));
            backdrop-filter: blur(6px);
            -webkit-backdrop-filter: blur(6px);
            pointer-events: none;
            z-index: 0;
        }

        .gca-reg-shell {
            position: relative;
            z-index: 1;
            width: 100%;
            padding: 2.25rem 1.25rem 3.25rem;
        }

        /* Top Bar */
        .gca-reg-topbar {
            max-width: 820px;
            margin: 0 auto 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
        }

        .gca-reg-logo {
            display: inline-flex;
            align-items: center;
            text-decoration: none;
        }

        .gca-reg-logo img {
            width: 136px;
            height: auto;
            display: block;
        }

        .gca-reg-back {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            padding: 0.45rem 0.95rem;
            font-size: 0.78rem;
            font-weight: 500;
            letter-spacing: 0.04em;
            color: #d8d0bd !important;
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(214, 181, 109, 0.24);
            border-radius: 999px;
            text-decoration: none !important;
            transition: all 0.22s ease;
        }

        .gca-reg-back:hover {
            color: #fffaf0 !important;
            background: rgba(214, 181, 109, 0.12);
            border-color: rgba(214, 181, 109, 0.48);
        }

        /* Main Frosted Glass Card */
        .gca-reg-card {
            max-width: 820px;
            margin: 0 auto;
            padding: 2.35rem 2.15rem;
            background: linear-gradient(145deg, rgba(25, 22, 15, 0.88), rgba(12, 12, 11, 0.88));
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(214, 181, 109, 0.18);
            border-radius: 28px;
            position: relative;
            overflow: hidden;
            box-shadow:
                0 28px 70px rgba(0, 0, 0, 0.58),
                0 0 42px rgba(214, 181, 109, 0.06),
                inset 0 1px 0 rgba(255, 232, 180, 0.08);
        }

        .gca-reg-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 12%;
            width: 76%;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(233, 212, 154, 0.8), transparent);
        }

        .gca-reg-header {
            padding-bottom: 1.35rem;
            margin-bottom: 1.75rem;
            border-bottom: 1px solid rgba(214, 181, 109, 0.16);
        }

        .gca-reg-kicker {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            padding: 0.3rem 0.78rem;
            font-size: 0.72rem;
            font-weight: 600;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: #E9D49A;
            background: rgba(214, 181, 109, 0.10);
            border: 1px solid rgba(214, 181, 109, 0.30);
            border-radius: 999px;
            margin-bottom: 0.85rem;
        }

        .gca-reg-header h1 {
            font-size: clamp(1.45rem, 2.6vw, 1.85rem);
            font-weight: 600;
            letter-spacing: -0.02em;
            color: #fffaf0;
            margin: 0 0 0.45rem;
        }

        .gca-reg-header p {
            font-size: 0.9rem;
            line-height: 1.6;
            color: #b6ad99;
            margin: 0;
        }

        .gca-req-note {
            color: #E9D49A;
            font-weight: 500;
        }

        /* Group Labels */
        .gca-group-label {
            font-size: 0.76rem;
            font-weight: 600;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: #E9D49A;
            margin: 1.5rem 0 0.85rem;
        }

        .gca-group-label:first-of-type {
            margin-top: 0;
        }

        /* Rounded Pill Glass Inputs */
        .gca-reg-input {
            width: 100%;
            height: 46px;
            padding: 0.65rem 1.15rem;
            font-size: 0.92rem;
            color: #f8fafc !important;
            background: rgba(5, 5, 5, 0.72) !important;
            border: 1px solid rgba(214, 181, 109, 0.22) !important;
            border-radius: 999px !important;
            box-shadow: none !important;
            outline: none;
            transition: border-color 0.22s ease, background 0.22s ease, box-shadow 0.22s ease;
        }

        .gca-reg-file {
            width: 100%;
            height: auto;
            padding: 0.6rem 1.05rem;
            font-size: 0.86rem;
            color: #d8d0bd !important;
            background: rgba(5, 5, 5, 0.72) !important;
            border: 1px solid rgba(214, 181, 109, 0.22) !important;
            border-radius: 999px !important;
            box-shadow: none !important;
            outline: none;
            transition: border-color 0.22s ease, background 0.22s ease, box-shadow 0.22s ease;
        }

        .gca-reg-input::placeholder {
            color: #9b8d6d;
        }

        .gca-reg-input:focus,
        .gca-reg-file:focus {
            background: rgba(5, 5, 5, 0.94) !important;
            border-color: rgba(214, 181, 109, 0.60) !important;
            box-shadow: 0 0 0 3px rgba(214, 181, 109, 0.13) !important;
        }

        .gca-field-caption {
            display: block;
            font-size: 0.76rem;
            font-weight: 500;
            color: #b6ad99;
            margin-bottom: 0.4rem;
            padding-left: 0.35rem;
        }

        /* Error Alert */
        .gca-reg-alert {
            padding: 0.85rem 1.15rem;
            margin-bottom: 1.35rem;
            font-size: 0.86rem;
            line-height: 1.5;
            font-weight: 500;
            color: #f5dfaa;
            background: rgba(214, 181, 109, 0.10);
            border: 1px solid rgba(214, 181, 109, 0.30);
            border-radius: 999px;
        }

        /* Checkbox */
        .gca-terms-check {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            margin: 1.4rem 0 1.65rem;
        }

        .gca-terms-check input[type="checkbox"] {
            width: 18px;
            height: 18px;
            flex-shrink: 0;
            accent-color: #d6b56d;
            cursor: pointer;
        }

        .gca-terms-check label {
            font-size: 0.88rem;
            color: #b6ad99;
            margin: 0;
            cursor: pointer;
        }

        .gca-terms-check a {
            color: #E9D49A;
            text-decoration: none;
            border-bottom: 1px solid rgba(233, 212, 154, 0.35);
        }

        .gca-terms-check a:hover {
            color: #fffaf0;
        }

        /* Gold Gradient Submit Button */
        .btn-frost-register {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.55rem;
            width: 100%;
            height: 46px;
            padding: 0 1.5rem;
            font-size: 0.82rem;
            font-weight: 600;
            letter-spacing: 0.07em;
            text-transform: uppercase;
            color: #100e09 !important;
            background: linear-gradient(135deg, #E9D49A, #B99249);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(214, 181, 109, 0.48);
            border-radius: 999px;
            box-shadow: 0 8px 22px rgba(0, 0, 0, 0.25), inset 0 1px 0 rgba(214, 181, 109, 0.18);
            cursor: pointer;
            transition: all 0.24s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .btn-frost-register:hover {
            background: linear-gradient(135deg, #f2dfad, #c49a4b);
            border-color: rgba(233, 212, 154, 0.85);
            box-shadow: 0 0 24px rgba(214, 181, 109, 0.18);
            transform: translateY(-2px);
        }

        .gca-reg-footer-links {
            margin-top: 1.25rem;
            text-align: center;
            font-size: 0.88rem;
            color: #968d7a;
        }

        .gca-reg-footer-links a {
            color: #E9D49A;
            text-decoration: none;
            font-weight: 500;
        }

        .gca-reg-footer-links a:hover {
            color: #fffaf0;
        }

        .gca-reg-footer {
            max-width: 820px;
            margin: 2rem auto 0;
            padding-top: 1rem;
            text-align: center;
            font-size: 0.8rem;
            color: #968d7a;
        }

        @media (max-width: 575px) {
            .gca-reg-card {
                padding: 1.85rem 1.35rem;
                border-radius: 20px;
            }
        }
    </style>

</head>

<body class="gca-reg-body">

    <div class="container gca-reg-shell">

        <!-- Top Brand & Navigation -->
        <div class="gca-reg-topbar">
            <a href="../" class="gca-reg-logo" aria-label="Globe Capital Assets Home">
                <img src="../assets/img/new-logo.png" alt="Globe Capital Assets Logo">
            </a>
            <a href="index.php" class="gca-reg-back">
                <i class="fas fa-arrow-left"></i>
                <span>Back to Sign In</span>
            </a>
        </div>

        <!-- Frosted Glass Registration Card -->
        <div class="gca-reg-card">

            <div class="gca-reg-header">
                <div class="gca-reg-kicker">
                    <i class="fas fa-user-plus"></i>
                    <span>Client Onboarding</span>
                </div>
                <h1>Create an Account with Globe Capital Assets</h1>
                <p>
                    Complete the application form below to get started. <span class="gca-req-note">All fields are required *</span>
                </p>
            </div>

            <?php if (!empty($error)) { ?>
                <div class="gca-reg-alert" role="alert"><?php echo $error; ?></div>
            <?php } ?>

            <form class="user" method="post" action="process-application.php" enctype="multipart/form-data">

                <!-- Personal Details -->
                <div class="gca-group-label">Personal Details</div>
                <div class="row mb-3">
                    <input type="hidden" name="ref"
                        value="<?php echo isset($_GET['ref']) ? htmlspecialchars($_GET['ref'], ENT_QUOTES, 'UTF-8') : ''; ?>">
                    <div class="col-md-4 mb-3 mb-md-0">
                        <input type="text" name="lname" class="form-control gca-reg-input" placeholder="Surname*" required>
                    </div>
                    <div class="col-md-4 mb-3 mb-md-0">
                        <input type="text" name="fname" class="form-control gca-reg-input" placeholder="First Name*" required>
                    </div>
                    <div class="col-md-4">
                        <input type="text" name="mname" class="form-control gca-reg-input" placeholder="Middle Name*" required>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6 mb-3 mb-md-0">
                        <span class="gca-field-caption">Sex / Gender*</span>
                        <input type="text" name="sex" class="form-control gca-reg-input" placeholder="Sex*" required>
                    </div>
                    <div class="col-md-6">
                        <span class="gca-field-caption">Date of Birth*</span>
                        <input type="date" name="dob" class="form-control gca-reg-input" placeholder="Date of Birth*" required>
                    </div>
                </div>

                <div class="mb-3">
                    <input type="text" name="address" class="form-control gca-reg-input"
                        placeholder="Full Home Address, City, State &amp; Country*" required>
                </div>

                <!-- Contact Information -->
                <div class="gca-group-label">Contact Information</div>
                <div class="row mb-3">
                    <div class="col-md-6 mb-3 mb-md-0">
                        <input type="email" name="email" class="form-control gca-reg-input"
                            placeholder="Email Address*" required>
                    </div>
                    <div class="col-md-6">
                        <input type="text" name="phone" class="form-control gca-reg-input"
                            placeholder="Phone Number*" required>
                    </div>
                </div>

                <!-- Portal Credentials & Verification -->
                <div class="gca-group-label">Portal Credentials &amp; Verification</div>
                <div class="mb-3">
                    <input type="text" name="username" class="form-control gca-reg-input"
                        placeholder="Username*" required>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6 mb-3 mb-md-0">
                        <input type="password" name="password" class="form-control gca-reg-input"
                            placeholder="Password*" required>
                    </div>
                    <div class="col-md-6">
                        <input type="password" name="confirm" class="form-control gca-reg-input"
                            placeholder="Confirm Password*" required>
                    </div>
                </div>

                <div class="mb-3">
                    <span class="gca-field-caption">Upload Passport Photograph*</span>
                    <input type="file" name="userfile" class="form-control gca-reg-file" accept="image/*" required>
                </div>

                <!-- Terms Agreement -->
                <div class="gca-terms-check">
                    <input type="checkbox" id="termsCheck" name="iAgree" required>
                    <label for="termsCheck">
                        I agree to the <a href="../terms-of-service/">Terms and Conditions</a>
                    </label>
                </div>

                <!-- Gold Gradient Submit Button -->
                <button type="submit" class="btn-frost-register">
                    <span>Open Account</span>
                    <i class="fas fa-arrow-right"></i>
                </button>

                <div class="gca-reg-footer-links">
                    Already have an account? <a href="index.php">Sign In</a> &bull; <a href="../">Return Home</a>
                </div>
            </form>

        </div>

        <div style="position: fixed; bottom: 0; left: 0; right: 0; z-index: 9999; height: 62px; background-color: #FFFFFF; overflow: hidden; box-sizing: border-box; border-top: 1px solid #d4c39a; box-shadow: 0 -8px 24px rgba(0, 0, 0, 0.14), inset 0 -20px 0 0 #f8f6f0; padding: 0px; margin: 0px; width: 100%; text-align: right; line-height: 14px; font-size: 12px; font-feature-settings: normal; text-size-adjust: 100%;">
            <div style="height: 42px; padding: 0px; margin: 0px; width: 100%;">
                <iframe src="https://widget.coinlib.io/widget?type=horizontal_v2&theme=light&pref_coin_id=1505&invert_hover=" width="100%" height="42px" scrolling="auto" marginwidth="0" marginheight="0" frameborder="0" border="0" style="border:0;margin:0;padding:0;display:block;"></iframe>
            </div>
            <div style="color: #555555; line-height: 14px; font-weight: 400; font-size: 11px; box-sizing: border-box; padding: 3px 10px; width: 100%; font-family: Verdana, Tahoma, Arial, sans-serif; background-color: #f8f6f0; border-top: 1px solid rgba(214, 181, 109, 0.25);">
                <a href="https://coinlib.io" target="_blank" rel="nofollow" style="font-weight: 600; color: #8a6922; text-decoration: none; font-size: 11px;">Coinlib</a>
            </div>
        </div>

        <footer class="gca-reg-footer">
            &copy; <?php echo date('Y'); ?> Globe Capital Assets. All Rights Reserved.
        </footer>

    </div>

    <!-- Bootstrap core JavaScript-->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="js/sb-admin-2.min.js"></script>

</body>

</html>