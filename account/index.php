<?php
ini_set('display_errors', 0);
session_start();

// Initialize variable
$error = '';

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
    <title>Login | Sovereign Nexar Capital</title>
    <meta content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" name="viewport" />
    <meta content="Secure client portal sign-in for Sovereign Nexar Capital" name="description" />
    <meta content="Sovereign Nexar Capital" name="author" />
    <link rel="shortcut icon" href="./img/edited.png" type="image/png">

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
           SNC CLIENT PORTAL LOGIN (LIGHT-DARK #16191F + FROSTED GLASS)
           ========================================================= */
        html,
        body {
            min-height: 100%;
            margin: 0;
            padding: 0;
            background-color: #16191f !important;
            color: #f8fafc !important;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
        }

        .snc-login-body {
            position: relative;
            min-height: 100vh;
            background-image: url("img/walll.jpg");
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
                radial-gradient(ellipse at 50% 18%, rgba(96, 165, 250, 0.11) 0%, transparent 60%),
                linear-gradient(180deg, rgba(22, 25, 31, 0.84) 0%, rgba(22, 25, 31, 0.92) 100%);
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
            padding: 2rem 1.25rem 1.75rem;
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
            color: #cbd5e1 !important;
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 10px;
            text-decoration: none !important;
            transition: all 0.22s ease;
        }

        .snc-back-link:hover {
            color: #ffffff !important;
            background: rgba(59, 130, 246, 0.18);
            border-color: rgba(147, 197, 253, 0.45);
        }

        /* Centered Frosted Glass Card */
        .snc-login-card {
            width: 100%;
            max-width: 460px;
            padding: 2.35rem 2.1rem;
            background: rgba(22, 25, 31, 0.72);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 24px;
            box-shadow: 0 24px 54px rgba(0, 0, 0, 0.42), inset 0 1px 0 rgba(255, 255, 255, 0.09);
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
            color: #93c5fd;
            background: rgba(59, 130, 246, 0.14);
            border: 1px solid rgba(147, 197, 253, 0.28);
            border-radius: 999px;
            margin-bottom: 0.9rem;
        }

        .snc-login-card h1 {
            font-size: 1.55rem;
            font-weight: 600;
            letter-spacing: -0.02em;
            color: #ffffff;
            margin: 0 0 0.45rem;
        }

        .snc-login-subtitle {
            font-size: 0.9rem;
            line-height: 1.6;
            color: #a1a9b8;
            margin-bottom: 1.65rem;
        }

        /* Error Alert Banner */
        .snc-error-alert {
            display: flex;
            align-items: flex-start;
            gap: 0.65rem;
            padding: 0.85rem 1rem;
            margin-bottom: 1.35rem;
            font-size: 0.86rem;
            line-height: 1.5;
            font-weight: 500;
            color: #fde68a;
            background: rgba(245, 158, 11, 0.12);
            border: 1px solid rgba(251, 191, 36, 0.35);
            border-radius: 12px;
        }

        .snc-error-alert i {
            color: #fbbf24;
            margin-top: 0.15rem;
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
            color: #cbd5e1;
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
            color: #7c8596;
            font-size: 0.92rem;
            pointer-events: none;
        }

        .snc-glass-input {
            width: 100%;
            height: 46px;
            padding: 0.65rem 1rem 0.65rem 2.65rem;
            font-size: 0.92rem;
            color: #f8fafc !important;
            background: rgba(15, 17, 22, 0.68) !important;
            border: 1px solid rgba(255, 255, 255, 0.13) !important;
            border-radius: 12px !important;
            box-shadow: none !important;
            outline: none;
            transition: border-color 0.22s ease, background 0.22s ease, box-shadow 0.22s ease;
        }

        .snc-glass-input.has-toggle {
            padding-right: 2.75rem;
        }

        .snc-glass-input::placeholder {
            color: #7c8596;
        }

        .snc-glass-input:focus {
            background: rgba(15, 17, 22, 0.9) !important;
            border-color: rgba(147, 197, 253, 0.55) !important;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.16) !important;
        }

        .snc-pw-toggle {
            position: absolute;
            right: 0.85rem;
            background: transparent;
            border: none;
            color: #94a3b8;
            font-size: 0.92rem;
            padding: 0.25rem;
            cursor: pointer;
            transition: color 0.2s ease;
        }

        .snc-pw-toggle:hover {
            color: #ffffff;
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
            color: #ffffff !important;
            background: rgba(59, 130, 246, 0.22);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(147, 197, 253, 0.45);
            border-radius: 12px;
            box-shadow: 0 8px 22px rgba(0, 0, 0, 0.25), inset 0 1px 0 rgba(255, 255, 255, 0.16);
            cursor: pointer;
            text-decoration: none !important;
            transition: all 0.24s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .btn-frost-primary:hover {
            background: rgba(59, 130, 246, 0.34);
            border-color: rgba(147, 197, 253, 0.7);
            box-shadow: 0 0 24px rgba(59, 130, 246, 0.28);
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
            color: #e2e8f0 !important;
            background: rgba(255, 255, 255, 0.06);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.16);
            border-radius: 12px;
            text-decoration: none !important;
            transition: all 0.24s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .btn-frost-secondary:hover {
            color: #ffffff !important;
            background: rgba(255, 255, 255, 0.12);
            border-color: rgba(147, 197, 253, 0.42);
            transform: translateY(-2px);
        }

        .snc-security-note {
            margin-top: 1.5rem;
            padding-top: 1.15rem;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
            display: flex;
            align-items: center;
            gap: 0.55rem;
            font-size: 0.78rem;
            color: #8f98a8;
        }

        .snc-security-note i {
            color: #93c5fd;
        }

        /* Footer */
        .snc-login-footer {
            width: 100%;
            max-width: 460px;
            margin-top: 2rem;
            padding-top: 1rem;
            text-align: center;
            font-size: 0.8rem;
            color: #8f98a8;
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
            <a href="../" class="snc-login-logo" aria-label="Sovereign Nexar Capital Home">
                <img src="../assets/img/edited.png" alt="Sovereign Nexar Capital Logo">
            </a>
            <a href="../" class="snc-back-link">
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

            <h1>Sovereign Nexar Capital</h1>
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
                            required
                        />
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
                            required
                        />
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

        <!-- Minimal Glass Footer -->
        <footer class="snc-login-footer">
            &copy; <?php echo date('Y'); ?> Sovereign Nexar Capital. All Rights Reserved.
        </footer>

        <!-- BEGIN btn-scroll-top -->
        <a href="#" data-click="scroll-top" class="btn-scroll-top fade"><i class="ti-arrow-up"></i></a>
        <!-- END btn-scroll-top -->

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
        $(document).ready(function () {
            if (typeof App !== "undefined" && typeof App.init === "function") {
                App.init();
            }

            const toggleBtn = document.getElementById("sncTogglePassword");
            const pwInput = document.getElementById("sncPassword");
            const pwIcon = document.getElementById("sncToggleIcon");

            if (toggleBtn && pwInput && pwIcon) {
                toggleBtn.addEventListener("click", function () {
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