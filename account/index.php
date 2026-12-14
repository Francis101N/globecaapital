<?php
ini_set('display_errors', 0);
session_start();

// Initialize variable
$error = '';

if (!empty($_SESSION['login_alert'])) {
    $error = htmlspecialchars((string)$_SESSION['login_alert'], ENT_QUOTES, 'UTF-8');
    unset($_SESSION['login_alert']);
}

// Check if there's an error in the URL
if (isset($_GET['error'])) {
    $errorType = $_GET['error'];

    // Translate the error code to a friendly message
    switch ($errorType) {
        case 'session_expired':
            $error = "Your session has expired. Please sign in again.";
            break;
        case 'invalid_credentials':
            $error = "Invalid account ID/username or password. Please try again.";
            break;
        case 'account_locked':
            $error = "Your account is locked. Contact our client desk for assistance.";
            break;
        case 'messages_login_required':
        case 'login_required':
            $error = "Log in first to access messages.";
            break;
        default:
            $error = htmlspecialchars($errorType, ENT_QUOTES, 'UTF-8');
            break;
    }
}

$redirectTarget = '';
if (!empty($_GET['redirect'])) {
    $candidate = basename((string)$_GET['redirect']);
    if (preg_match('/^[a-zA-Z0-9_\-]+\.php$/', $candidate)) {
        $redirectTarget = $candidate;
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>Login | Globe Capital Assets</title>
    <meta content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" name="viewport" />
    <meta content="Secure client portal sign-in for Globe Capital Assets" name="description" />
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
           GLOBE CAPITAL ASSETS CLIENT PORTAL (BLACK + GOLD GLASS)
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

        .snc-login-body {
            position: relative;
            min-height: 100vh;
            background-image: none;
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            display: flex;
            flex-direction: column;
        }

        /* Light-dark charcoal overlay with subtle blue ambient glow */
        .snc-login-body::before {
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

        /* Override legacy template login layers so our glass card shines cleanly */
        .snc-login-body .login,
        .snc-login-body .login-cover,
        .snc-login-body .login-content {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: none !important;
            left: 0 !important;
            right: 0 !important;
            top: 0 !important;
            margin: 0 !important;
            padding: 0 !important;
            background: transparent !important;
            box-shadow: none !important;
            color: #f8fafc !important;
        }

        .snc-login-shell {
            position: relative;
            z-index: 2;
            min-height: 100vh;
            width: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: space-between;
            padding: 2rem 1.25rem 5.25rem;
        }

        /* Top Brand Bar */
        .snc-login-topbar {
            width: 100%;
            max-width: 460px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1.5rem;
        }

        .snc-login-logo {
            display: inline-flex;
            align-items: center;
            text-decoration: none;
        }

        .snc-login-logo img {
            width: 136px;
            height: auto;
            display: block;
        }

        .snc-back-link {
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

        .snc-back-link:hover {
            color: #fffaf0 !important;
            background: rgba(214, 181, 109, 0.12);
            border-color: rgba(214, 181, 109, 0.48);
        }

        /* Centered Frosted Glass Card */
        .snc-login-card {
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

        .snc-login-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 12%;
            width: 76%;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(233, 212, 154, 0.8), transparent);
        }

        .snc-login-kicker {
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

        .snc-login-card h1 {
            font-size: 1.55rem;
            font-weight: 600;
            letter-spacing: -0.02em;
            color: #fffaf0;
            margin: 0 0 0.45rem;
        }

        .snc-login-subtitle {
            font-size: 0.9rem;
            line-height: 1.6;
            color: #b6ad99;
            margin-bottom: 1.65rem;
        }

        /* Error Alert Banner */
        .snc-error-alert {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            padding: 0.85rem 1.15rem;
            margin-bottom: 1.35rem;
            font-size: 0.86rem;
            line-height: 1.5;
            font-weight: 500;
            color: #f5dfaa;
            background: rgba(214, 181, 109, 0.12);
            border: 1px solid rgba(233, 212, 154, 0.38);
            border-radius: 16px;
        }

        .snc-error-alert i {
            color: #E9D49A;
            flex-shrink: 0;
        }

        /* Form Fields */
        .snc-field-group {
            margin-bottom: 1.2rem;
        }

        .snc-field-label {
            display: block;
            font-size: 0.8rem;
            font-weight: 500;
            letter-spacing: 0.04em;
            color: #d8d0bd;
            margin-bottom: 0.5rem;
        }

        .snc-input-wrap {
            position: relative;
            display: flex;
            align-items: center;
        }

        .snc-input-icon {
            position: absolute;
            left: 1rem;
            color: #9b8d6d;
            font-size: 0.92rem;
            pointer-events: none;
        }

        .snc-glass-input {
            width: 100%;
            height: 46px;
            padding: 0.65rem 1rem 0.65rem 2.65rem;
            font-size: 0.92rem;
            color: #f8fafc !important;
            background: rgba(5, 5, 5, 0.72) !important;
            border: 1px solid rgba(214, 181, 109, 0.22) !important;
            border-radius: 999px !important;
            box-shadow: none !important;
            outline: none;
            transition: border-color 0.22s ease, background 0.22s ease, box-shadow 0.22s ease;
        }

        .snc-glass-input.has-toggle {
            padding-right: 2.75rem;
        }

        .snc-glass-input::placeholder {
            color: #9b8d6d;
        }

        .snc-glass-input:focus {
            background: rgba(5, 5, 5, 0.94) !important;
            border-color: rgba(214, 181, 109, 0.60) !important;
            box-shadow: 0 0 0 3px rgba(214, 181, 109, 0.13) !important;
        }

        .snc-pw-toggle {
            position: absolute;
            right: 0.85rem;
            background: transparent;
            border: none;
            color: #b5a77f;
            font-size: 0.92rem;
            padding: 0.25rem;
            cursor: pointer;
            transition: color 0.2s ease;
        }

        .snc-pw-toggle:hover {
            color: #fffaf0;
        }

        /* Blurred Transparent Action Buttons */
        .snc-login-actions {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0.85rem;
            margin-top: 1.65rem;
        }

        .btn-frost-primary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            height: 46px;
            padding: 0 1.25rem;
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

        .btn-frost-primary:hover {
            background: linear-gradient(135deg, #f2dfad, #c49a4b);
            border-color: rgba(233, 212, 154, 0.85);
            box-shadow: 0 0 24px rgba(214, 181, 109, 0.18);
            transform: translateY(-2px);
        }

        .btn-frost-secondary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            height: 46px;
            padding: 0 1.25rem;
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

        .btn-frost-secondary:hover {
            color: #fffaf0 !important;
            background: rgba(214, 181, 109, 0.12);
            border-color: rgba(147, 197, 253, 0.42);
            transform: translateY(-2px);
        }

        .snc-security-note {
            margin-top: 1.5rem;
            padding-top: 1.15rem;
            border-top: 1px solid rgba(214, 181, 109, 0.16);
            display: flex;
            align-items: center;
            gap: 0.55rem;
            font-size: 0.78rem;
            color: #968d7a;
        }

        .snc-security-note i {
            color: #E9D49A;
        }

        /* Footer */
        .snc-login-footer {
            width: 100%;
            max-width: 460px;
            margin-top: 2rem;
            padding-top: 1rem;
            text-align: center;
            font-size: 0.8rem;
            color: #968d7a;
        }

        @media (max-width: 480px) {
            .snc-login-card {
                padding: 1.85rem 1.4rem;
                border-radius: 20px;
            }

            .snc-login-actions {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <!-- ================== BEGIN BASE JS ================== -->
    <script src="assets/plugins/loader/pace/pace.min.js"></script>
    <!-- ================== END BASE JS ================== -->
</head>

<body class="inverse-mode snc-login-body">
    <div id="page-container" class="snc-login-shell">

        <!-- Top Logo & Return Link -->
        <div class="snc-login-topbar">
            <a href="javascript:void(0)" class="snc-login-logo" aria-label="Globe Capital Assets Home">
                <img src="../assets/img/new-logo.png" alt="Globe Capital Assets Logo">
            </a>
            <a href="../home.php" class="snc-back-link">
                <i class="fa fa-arrow-left"></i>
                <span>Home</span>
            </a>
        </div>

        <!-- Centered Frosted Glass Login Card -->
        <div class="snc-login-card">
            <div class="snc-login-kicker">
                <i class="fa fa-lock"></i>
                <span>Client Portal</span>
            </div>

            <h1>Welcome Back</h1>
            <p class="snc-login-subtitle">
                Sign in securely to access your portfolio allocations, balances, and account activity.
            </p>

            <?php if ($error) { ?>
                <div class="snc-error-alert" role="alert">
                    <i class="fa fa-exclamation-triangle"></i>
                    <span><?php echo $error; ?></span>
                </div>
            <?php } ?>

            <form method="POST" action="validate-login.php">
                <?php if ($redirectTarget !== ''): ?>
                    <input type="hidden" name="redirect" value="<?php echo htmlspecialchars($redirectTarget, ENT_QUOTES, 'UTF-8'); ?>" />
                <?php endif; ?>

                <div class="snc-field-group">
                    <label class="snc-field-label" for="sncUsername">Account ID / Username</label>
                    <div class="snc-input-wrap">
                        <i class="fa fa-user snc-input-icon"></i>
                        <input
                            type="text"
                            id="sncUsername"
                            name="username"
                            class="snc-glass-input"
                            placeholder="Enter your account ID or username"
                            autofocus
                            required />
                        <input type="hidden" name="code" value="" />
                    </div>
                </div>

                <div class="snc-field-group">
                    <label class="snc-field-label" for="sncPassword">Password</label>
                    <div class="snc-input-wrap">
                        <i class="fa fa-key snc-input-icon"></i>
                        <input
                            type="password"
                            id="sncPassword"
                            name="password"
                            class="snc-glass-input has-toggle"
                            placeholder="Enter your password"
                            required />
                        <button type="button" class="snc-pw-toggle" id="sncTogglePassword" aria-label="Toggle password visibility">
                            <i class="fa fa-eye" id="sncToggleIcon"></i>
                        </button>
                    </div>
                </div>

                <div class="snc-login-actions">
                    <button type="submit" name="login" class="btn-frost-primary">
                        <span>Sign In</span>
                        <i class="fa fa-arrow-right"></i>
                    </button>
                    <a href="register" class="btn-frost-secondary">
                        <span>Open Account</span>
                    </a>
                </div>
            </form>

            <div class="snc-security-note">
                <i class="fa fa-shield"></i>
                <span>Protected by encrypted session verification and account access controls.</span>
            </div>
        </div>

        <div style="position: fixed; bottom: 0; left: 0; right: 0; z-index: 9999; height: 62px; background-color: #FFFFFF; overflow: hidden; box-sizing: border-box; border-top: 1px solid #d4c39a; box-shadow: 0 -8px 24px rgba(0, 0, 0, 0.14), inset 0 -20px 0 0 #f8f6f0; padding: 0px; margin: 0px; width: 100%; text-align: right; line-height: 14px; font-size: 12px; font-feature-settings: normal; text-size-adjust: 100%;">
            <div style="height: 42px; padding: 0px; margin: 0px; width: 100%;">
                <iframe src="https://widget.coinlib.io/widget?type=horizontal_v2&theme=light&pref_coin_id=1505&invert_hover=" width="100%" height="42px" scrolling="auto" marginwidth="0" marginheight="0" frameborder="0" border="0" style="border:0;margin:0;padding:0;display:block;"></iframe>
            </div>
            <div style="color: #555555; line-height: 14px; font-weight: 400; font-size: 11px; box-sizing: border-box; padding: 3px 10px; width: 100%; font-family: Verdana, Tahoma, Arial, sans-serif; background-color: #f8f6f0; border-top: 1px solid rgba(214, 181, 109, 0.25);">
                <a href="https://coinlib.io" target="_blank" rel="nofollow" style="font-weight: 600; color: #8a6922; text-decoration: none; font-size: 11px;">Coinlib</a>
            </div>
        </div>

        <!-- Minimal Glass Footer -->
        <footer class="snc-login-footer">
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

            const toggleBtn = document.getElementById("sncTogglePassword");
            const pwInput = document.getElementById("sncPassword");
            const pwIcon = document.getElementById("sncToggleIcon");

            if (toggleBtn && pwInput && pwIcon) {
                toggleBtn.addEventListener("click", function() {
                    const isPassword = pwInput.getAttribute("type") === "password";
                    pwInput.setAttribute("type", isPassword ? "text" : "password");
                    pwIcon.classList.toggle("fa-eye", !isPassword);
                    pwIcon.classList.toggle("fa-eye-slash", isPassword);
                });
            }
        });
    </script>

</body>

</html>