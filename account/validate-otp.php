<?php
ini_set('display_errors', 0);
session_start();

$error = isset($error) ? (string)$error : '';
if ($error === '' && isset($_GET['error'])) {
    $errorType = $_GET['error'];
    switch ($errorType) {
        case 'invalid_otp':
            $error = "Invalid or expired verification code. Please try again.";
            break;
        case 'session_expired':
            $error = "Your verification session has expired. Please sign in again.";
            break;
        default:
            $error = htmlspecialchars($errorType, ENT_QUOTES, 'UTF-8');
            break;
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>2FA Verification | Globe Capital Assets</title>
    <meta content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" name="viewport" />
    <meta content="Two-factor security verification for Globe Capital Assets client portal" name="description" />
    <meta content="Globe Capital Assets" name="author" />
    <link rel="shortcut icon" href="../assets/img/new-logo.png" type="image/png">

    <!-- ================== BEGIN BASE CSS STYLE ================== -->
    <link href="assets/plugins/jquery-ui/themes/base/minified/jquery-ui.min.css" rel="stylesheet" />
    <link href="assets/plugins/bootstrap/css/bootstrap.min.css" rel="stylesheet" />
    <link href="assets/plugins/icon/themify-icons/themify-icons.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link href="assets/css/animate.min.css" rel="stylesheet" />
    <link href="assets/css/style.min.css" rel="stylesheet" />
    <!-- ================== END BASE CSS STYLE ================== -->

    <style>
        /* =========================================================
           GLOBE CAPITAL ASSETS 2FA OTP PORTAL (BLACK + GOLD GLASS)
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

        .gca-otp-body {
            position: relative;
            min-height: 100vh;
            background-image: none;
            display: flex;
            flex-direction: column;
        }

        .gca-otp-body::before {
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

        .gca-otp-shell {
            position: relative;
            z-index: 2;
            min-height: 100vh;
            width: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: space-between;
            padding: 2rem 1.25rem 1.75rem;
        }

        /* Top Brand Bar */
        .gca-otp-topbar {
            width: 100%;
            max-width: 460px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1.5rem;
        }

        .gca-otp-logo {
            display: inline-flex;
            align-items: center;
            text-decoration: none;
        }

        .gca-otp-logo img {
            width: 136px;
            height: auto;
            display: block;
        }

        .gca-back-link {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.45rem 0.9rem;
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

        .gca-back-link:hover {
            color: #fffaf0 !important;
            background: rgba(214, 181, 109, 0.12);
            border-color: rgba(214, 181, 109, 0.48);
        }

        /* Centered Frosted Glass Card */
        .gca-otp-card {
            width: 100%;
            max-width: 460px;
            padding: 2.35rem 2.1rem;
            background: linear-gradient(145deg, rgba(25, 22, 15, 0.88), rgba(12, 12, 11, 0.88));
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(214, 181, 109, 0.18);
            border-radius: 28px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 28px 70px rgba(0, 0, 0, 0.58), 0 0 42px rgba(214, 181, 109, 0.06), inset 0 1px 0 rgba(255, 232, 180, 0.08);
        }

        .gca-otp-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 12%;
            width: 76%;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(233, 212, 154, 0.8), transparent);
        }

        .gca-otp-kicker {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.3rem 0.78rem;
            font-size: 0.72rem;
            font-weight: 600;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: #E9D49A;
            background: rgba(214, 181, 109, 0.10);
            border: 1px solid rgba(214, 181, 109, 0.30);
            border-radius: 999px;
            margin-bottom: 0.9rem;
        }

        .gca-otp-card h1 {
            font-size: 1.55rem;
            font-weight: 600;
            letter-spacing: -0.02em;
            color: #fffaf0;
            margin: 0 0 0.45rem;
        }

        .gca-otp-subtitle {
            font-size: 0.9rem;
            line-height: 1.6;
            color: #b6ad99;
            margin-bottom: 1.65rem;
        }

        .gca-otp-subtitle strong {
            color: #E9D49A;
            font-weight: 600;
        }

        /* Error Alert Banner */
        .gca-error-alert {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            padding: 0.85rem 1.1rem;
            margin-bottom: 1.35rem;
            font-size: 0.85rem;
            line-height: 1.45;
            font-weight: 500;
            color: #f5dfaa;
            background: rgba(214, 181, 109, 0.10);
            border: 1px solid rgba(214, 181, 109, 0.30);
            border-radius: 999px;
        }

        .gca-error-alert i {
            color: #E9D49A;
            flex-shrink: 0;
        }

        /* Form Fields */
        .gca-field-group {
            margin-bottom: 1.35rem;
        }

        .gca-label-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 0.5rem;
        }

        .gca-field-label {
            margin: 0;
            font-size: 0.8rem;
            font-weight: 500;
            letter-spacing: 0.04em;
            color: #d8d0bd;
        }

        .gca-toggle-vis {
            background: none;
            border: none;
            padding: 0;
            font-size: 0.72rem;
            font-weight: 600;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #E9D49A;
            cursor: pointer;
            transition: color 0.2s ease;
        }

        .gca-toggle-vis:hover {
            color: #fffaf0;
        }

        .gca-glass-input {
            width: 100%;
            height: 50px;
            padding: 0.65rem 1.15rem;
            font-size: 1.15rem;
            font-weight: 600;
            letter-spacing: 0.32em;
            text-align: center;
            color: #f8fafc !important;
            background: rgba(5, 5, 5, 0.72) !important;
            border: 1px solid rgba(214, 181, 109, 0.22) !important;
            border-radius: 999px !important;
            box-shadow: none !important;
            outline: none;
            transition: border-color 0.22s ease, background 0.22s ease, box-shadow 0.22s ease;
        }

        .gca-glass-input::placeholder {
            color: #9b8d6d;
            letter-spacing: 0.28em;
        }

        .gca-glass-input:focus {
            background: rgba(5, 5, 5, 0.94) !important;
            border-color: rgba(214, 181, 109, 0.60) !important;
            box-shadow: 0 0 0 3px rgba(214, 181, 109, 0.13) !important;
        }

        /* Action Buttons */
        .gca-otp-actions {
            display: grid;
            grid-template-columns: 1fr auto;
            gap: 0.85rem;
            margin-top: 1.65rem;
        }

        .btn-gold-primary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            height: 46px;
            padding: 0 1.35rem;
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
            text-decoration: none !important;
            transition: all 0.24s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .btn-gold-primary:hover {
            background: linear-gradient(135deg, #f2dfad, #c49a4b);
            border-color: rgba(233, 212, 154, 0.85);
            box-shadow: 0 0 24px rgba(214, 181, 109, 0.18);
            transform: translateY(-2px);
        }

        .btn-gold-secondary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.45rem;
            height: 46px;
            padding: 0 1.2rem;
            font-size: 0.82rem;
            font-weight: 600;
            letter-spacing: 0.07em;
            text-transform: uppercase;
            color: #e9dfc8 !important;
            background: rgba(214, 181, 109, 0.06);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(214, 181, 109, 0.18);
            border-radius: 999px;
            text-decoration: none !important;
            transition: all 0.24s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .btn-gold-secondary:hover {
            color: #fffaf0 !important;
            background: rgba(214, 181, 109, 0.12);
            border-color: rgba(214, 181, 109, 0.42);
            transform: translateY(-2px);
        }

        .gca-security-note {
            margin-top: 1.5rem;
            padding-top: 1.15rem;
            border-top: 1px solid rgba(214, 181, 109, 0.16);
            display: flex;
            align-items: center;
            gap: 0.55rem;
            font-size: 0.78rem;
            color: #968d7a;
        }

        .gca-security-note i {
            color: #E9D49A;
        }

        /* Footer */
        .gca-otp-footer {
            width: 100%;
            max-width: 460px;
            margin-top: 2rem;
            padding-top: 1rem;
            text-align: center;
            font-size: 0.8rem;
            color: #968d7a;
        }

        @media (max-width: 480px) {
            .gca-otp-card {
                padding: 1.85rem 1.4rem;
                border-radius: 20px;
            }

            .gca-otp-actions {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <!-- ================== BEGIN BASE JS ================== -->
    <script src="assets/plugins/loader/pace/pace.min.js"></script>
    <!-- ================== END BASE JS ================== -->
</head>

<body class="inverse-mode gca-otp-body">
    <div id="page-container" class="gca-otp-shell">

        <!-- Top Logo & Return Link -->
        <div class="gca-otp-topbar">
            <a href="../" class="gca-otp-logo" aria-label="Globe Capital Assets Home">
                <img src="../assets/img/new-logo.png" alt="Globe Capital Assets Logo">
            </a>
            <a href="../" class="gca-back-link">
                <i class="fa fa-arrow-left"></i>
                <span>Home</span>
            </a>
        </div>

        <!-- Centered Frosted Glass OTP Card -->
        <div class="gca-otp-card">
            <div class="gca-otp-kicker">
                <i class="fa fa-lock"></i>
                <span>2FA Verification</span>
            </div>

            <h1>Verify Your Identity</h1>
            <p class="gca-otp-subtitle">
                Enter the 6-digit security code sent to
                <?php if (!empty($_SESSION['client_email'])): ?>
                    <strong><?php echo htmlspecialchars($_SESSION['client_email'], ENT_QUOTES, 'UTF-8'); ?></strong>.
                <?php else: ?>
                    your registered email address.
                <?php endif; ?>
            </p>

            <?php if ($error !== '') { ?>
                <div class="gca-error-alert" role="alert">
                    <i class="fa fa-exclamation-triangle"></i>
                    <span><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></span>
                </div>
            <?php } ?>

            <form method="POST" action="auth-otp.php" autocomplete="off">
                <div class="gca-field-group">
                    <div class="gca-label-row">
                        <label class="gca-field-label" for="gcaOtpField">Verification Code</label>
                        <button type="button" class="gca-toggle-vis" id="gcaToggleOtpVis">Show Code</button>
                    </div>
                    <input
                        type="password"
                        id="gcaOtpField"
                        name="otp"
                        class="gca-glass-input"
                        value=""
                        maxlength="6"
                        pattern="[0-9]{6}"
                        placeholder="••••••"
                        autocomplete="one-time-code"
                        inputmode="numeric"
                        autofocus
                        required />
                </div>

                <div class="gca-otp-actions">
                    <button type="submit" name="login" class="btn-gold-primary">
                        <span>Continue to Account</span>
                        <i class="fa fa-arrow-right"></i>
                    </button>
                    <a href="index.php" class="btn-gold-secondary">
                        <i class="fa fa-arrow-left"></i>
                        <span>Sign In</span>
                    </a>
                </div>
            </form>

            <div class="gca-security-note">
                <i class="fa fa-shield"></i>
                <span>One-time verification protects your Globe Capital Assets session.</span>
            </div>
        </div>

        <!-- Minimal Glass Footer -->
        <footer class="gca-otp-footer">
            &copy; <?php echo date('Y'); ?> Globe Capital Assets. All Rights Reserved.
        </footer>
    </div>

    <!-- ================== BEGIN BASE JS ================== -->
    <script src="assets/plugins/jquery/jquery-1.9.1.min.js"></script>
    <script src="assets/plugins/jquery/jquery-migrate-1.1.0.min.js"></script>
    <script src="assets/plugins/jquery-ui/ui/minified/jquery-ui.min.js"></script>
    <script src="assets/plugins/cookie/js/js.cookie.js"></script>
    <script src="assets/plugins/bootstrap/js/bootstrap.min.js"></script>
    <script src="assets/plugins/scrollbar/slimscroll/jquery.slimscroll.min.js"></script>
    <!-- ================== END BASE JS ================== -->

    <!-- ================== BEGIN PAGE LEVEL JS ================== -->
    <script src="assets/js/apps.min.js"></script>
    <!-- ================== END PAGE LEVEL JS ================== -->

    <script>
        $(document).ready(function() {
            if (typeof App !== "undefined" && typeof App.init === "function") {
                App.init();
            }

            const otpInput = document.getElementById("gcaOtpField");
            const toggleBtn = document.getElementById("gcaToggleOtpVis");

            if (toggleBtn && otpInput) {
                toggleBtn.addEventListener("click", function() {
                    const isHidden = otpInput.type === "password";
                    otpInput.type = isHidden ? "text" : "password";
                    toggleBtn.textContent = isHidden ? "Hide Code" : "Show Code";
                    otpInput.focus();
                });
            }

            if (otpInput) {
                otpInput.addEventListener("input", function() {
                    otpInput.value = otpInput.value.replace(/\D/g, "").slice(0, 6);
                });
            }
        });
    </script>

</body>

</html>