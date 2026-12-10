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
    <meta name="description" content="Open an account with Sovereign Nexar Capital">
    <meta name="author" content="Sovereign Nexar Capital">
    <link rel="shortcut icon" href="./img/trust-icon.png" type="image/png">

    <title>Register | Sovereign Nexar Capital</title>

    <!-- Custom fonts for this template-->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="css/sb-admin-2.min.css" rel="stylesheet">

    <style>
        /* =========================================================
           SNC ACCOUNT REGISTRATION (LIGHT-DARK #16191F + GLASS)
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

        .snc-reg-body {
            position: relative;
            min-height: 100vh;
            background-image: url("img/walll.jpg") !important;
            background-size: cover !important;
            background-position: center !important;
            background-attachment: fixed !important;
        }

        /* Light-dark charcoal overlay with subtle blue ambient glow */
        .snc-reg-body::before {
            content: "";
            position: fixed;
            inset: 0;
            background:
                radial-gradient(ellipse at 50% 15%, rgba(96, 165, 250, 0.11) 0%, transparent 60%),
                linear-gradient(180deg, rgba(22, 25, 31, 0.85) 0%, rgba(22, 25, 31, 0.93) 100%);
            backdrop-filter: blur(6px);
            -webkit-backdrop-filter: blur(6px);
            pointer-events: none;
            z-index: 0;
        }

        .snc-reg-shell {
            position: relative;
            z-index: 1;
            padding: 2.5rem 0 3.5rem;
        }

        /* Top Bar */
        .snc-reg-topbar {
            max-width: 820px;
            margin: 0 auto 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
        }

        .snc-reg-logo img {
            width: 148px;
            height: auto;
            display: block;
        }

        .snc-reg-back {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            padding: 0.48rem 0.95rem;
            font-size: 0.8rem;
            font-weight: 500;
            color: #cbd5e1 !important;
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.13);
            border-radius: 10px;
            text-decoration: none !important;
            transition: all 0.22s ease;
        }

        .snc-reg-back:hover {
            color: #ffffff !important;
            background: rgba(59, 130, 246, 0.18);
            border-color: rgba(147, 197, 253, 0.45);
        }

        /* Main Frosted Glass Card */
        .snc-reg-card {
            max-width: 820px;
            margin: 0 auto;
            padding: 2.5rem 2.25rem;
            background: rgba(22, 25, 31, 0.76);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 24px;
            box-shadow: 0 24px 54px rgba(0, 0, 0, 0.44), inset 0 1px 0 rgba(255, 255, 255, 0.09);
        }

        .snc-reg-header {
            padding-bottom: 1.35rem;
            margin-bottom: 1.75rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.09);
        }

        .snc-reg-kicker {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            padding: 0.3rem 0.78rem;
            font-size: 0.72rem;
            font-weight: 600;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: #93c5fd;
            background: rgba(59, 130, 246, 0.14);
            border: 1px solid rgba(147, 197, 253, 0.28);
            border-radius: 999px;
            margin-bottom: 0.85rem;
        }

        .snc-reg-header h1 {
            font-size: clamp(1.45rem, 2.6vw, 1.9rem);
            font-weight: 600;
            letter-spacing: -0.02em;
            color: #ffffff;
            margin: 0 0 0.45rem;
        }

        .snc-reg-header p {
            font-size: 0.92rem;
            color: #a1a9b8;
            margin: 0;
        }

        .snc-req-note {
            color: #93c5fd;
            font-weight: 500;
        }

        /* Group Labels */
        .snc-group-label {
            font-size: 0.76rem;
            font-weight: 600;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: #93c5fd;
            margin: 1.5rem 0 0.85rem;
        }

        .snc-group-label:first-of-type {
            margin-top: 0;
        }

        /* Glass Form Inputs */
        .snc-reg-input,
        .snc-reg-file {
            width: 100%;
            height: 46px;
            padding: 0.65rem 1rem;
            font-size: 0.92rem;
            color: #f8fafc !important;
            background: rgba(15, 17, 22, 0.7) !important;
            border: 1px solid rgba(255, 255, 255, 0.13) !important;
            border-radius: 12px !important;
            box-shadow: none !important;
            outline: none;
            transition: border-color 0.22s ease, background 0.22s ease, box-shadow 0.22s ease;
        }

        .snc-reg-file {
            height: auto;
            padding: 0.55rem 0.85rem;
            font-size: 0.86rem;
            color: #cbd5e1 !important;
        }

        .snc-reg-input::placeholder {
            color: #7c8596;
        }

        .snc-reg-input:focus,
        .snc-reg-file:focus {
            background: rgba(15, 17, 22, 0.92) !important;
            border-color: rgba(147, 197, 253, 0.55) !important;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.16) !important;
        }

        .snc-field-caption {
            display: block;
            font-size: 0.76rem;
            color: #8f98a8;
            margin-bottom: 0.4rem;
        }

        /* Error Alert */
        .snc-reg-alert {
            padding: 0.85rem 1.05rem;
            margin-bottom: 1.35rem;
            font-size: 0.88rem;
            color: #fde68a;
            background: rgba(245, 158, 11, 0.12);
            border: 1px solid rgba(251, 191, 36, 0.35);
            border-radius: 12px;
        }

        /* Checkbox */
        .snc-terms-check {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            margin: 1.4rem 0 1.65rem;
        }

        .snc-terms-check input[type="checkbox"] {
            width: 18px;
            height: 18px;
            flex-shrink: 0;
            accent-color: #3b82f6;
            cursor: pointer;
        }

        .snc-terms-check label {
            font-size: 0.88rem;
            color: #aeb6c4;
            margin: 0;
            cursor: pointer;
        }

        .snc-terms-check a {
            color: #93c5fd;
            text-decoration: none;
            border-bottom: 1px solid rgba(147, 197, 253, 0.35);
        }

        .snc-terms-check a:hover {
            color: #ffffff;
        }

        /* Blurred Transparent Submit Button */
        .btn-frost-register {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.6rem;
            width: 100%;
            height: 48px;
            padding: 0 1.5rem;
            font-size: 0.85rem;
            font-weight: 600;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #ffffff !important;
            background: rgba(59, 130, 246, 0.22);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(147, 197, 253, 0.45);
            border-radius: 12px;
            box-shadow: 0 8px 22px rgba(0, 0, 0, 0.25), inset 0 1px 0 rgba(255, 255, 255, 0.16);
            cursor: pointer;
            transition: all 0.24s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .btn-frost-register:hover {
            background: rgba(59, 130, 246, 0.34);
            border-color: rgba(147, 197, 253, 0.7);
            box-shadow: 0 0 24px rgba(59, 130, 246, 0.28);
            transform: translateY(-2px);
        }

        .snc-reg-footer-links {
            margin-top: 1.25rem;
            text-align: center;
            font-size: 0.88rem;
            color: #94a3b8;
        }

        .snc-reg-footer-links a {
            color: #93c5fd;
            text-decoration: none;
            font-weight: 500;
        }

        .snc-reg-footer-links a:hover {
            color: #ffffff;
        }

        @media (max-width: 575px) {
            .snc-reg-card {
                padding: 1.75rem 1.25rem;
                border-radius: 20px;
            }
        }
    </style>

</head>

<body class="bg-gradient-primary snc-reg-body">

    <div class="container snc-reg-shell">

        <!-- Top Brand & Navigation -->
        <div class="snc-reg-topbar">
            <a href="../" class="snc-reg-logo">
                <img src="../assets/img/edited.png" alt="Sovereign Nexar Capital Logo">
            </a>
            <a href="index.php" class="snc-reg-back">
                <i class="fas fa-arrow-left"></i>
                <span>Back to Sign In</span>
            </a>
        </div>

        <!-- Frosted Glass Registration Card -->
        <div class="snc-reg-card">

            <div class="snc-reg-header">
                <div class="snc-reg-kicker">
                    <i class="fas fa-user-plus"></i>
                    <span>Client Onboarding</span>
                </div>
                <h1>Create an Account with Sovereign Nexar Capital</h1>
                <p>
                    Complete the application form below to get started. <span class="snc-req-note">All fields are required *</span>
                </p>
            </div>

            <?php if ($error) { ?>
                <div class="snc-reg-alert" role="alert"><?php echo $error; ?></div>
            <?php } ?>

            <form class="user" method="post" action="process-application.php" enctype="multipart/form-data">

                <!-- Personal Details -->
                <div class="snc-group-label">Personal Details</div>
                <div class="row mb-3">
                    <input type="hidden" name="ref"
                        value="<?php echo isset($_GET['ref']) ? htmlspecialchars($_GET['ref'], ENT_QUOTES, 'UTF-8') : ''; ?>">
                    <div class="col-md-4 mb-3 mb-md-0">
                        <input type="text" name="lname" class="form-control snc-reg-input" placeholder="Surname*" required>
                    </div>
                    <div class="col-md-4 mb-3 mb-md-0">
                        <input type="text" name="fname" class="form-control snc-reg-input" placeholder="First Name*" required>
                    </div>
                    <div class="col-md-4">
                        <input type="text" name="mname" class="form-control snc-reg-input" placeholder="Middle Name*" required>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6 mb-3 mb-md-0">
                        <span class="snc-field-caption">Sex / Gender*</span>
                        <input type="text" name="sex" class="form-control snc-reg-input" placeholder="Sex*" required>
                    </div>
                    <div class="col-md-6">
                        <span class="snc-field-caption">Date of Birth*</span>
                        <input type="date" name="dob" class="form-control snc-reg-input" placeholder="Date of Birth*" required>
                    </div>
                </div>

                <div class="mb-3">
                    <input type="text" name="address" class="form-control snc-reg-input"
                        placeholder="Full Home Address, City, State &amp; Country*" required>
                </div>

                <!-- Contact Information -->
                <div class="snc-group-label">Contact Information</div>
                <div class="row mb-3">
                    <div class="col-md-6 mb-3 mb-md-0">
                        <input type="email" name="email" class="form-control snc-reg-input"
                            placeholder="Email Address*" required>
                    </div>
                    <div class="col-md-6">
                        <input type="text" name="phone" class="form-control snc-reg-input"
                            placeholder="Phone Number*" required>
                    </div>
                </div>

                <!-- Portal Credentials & Verification -->
                <div class="snc-group-label">Portal Credentials &amp; Verification</div>
                <div class="mb-3">
                    <input type="text" name="username" class="form-control snc-reg-input"
                        placeholder="Username*" required>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6 mb-3 mb-md-0">
                        <input type="password" name="password" class="form-control snc-reg-input"
                            placeholder="Password*" required>
                    </div>
                    <div class="col-md-6">
                        <input type="password" name="confirm" class="form-control snc-reg-input"
                            placeholder="Confirm Password*" required>
                    </div>
                </div>

                <div class="mb-3">
                    <span class="snc-field-caption">Upload Passport Photograph*</span>
                    <input type="file" name="userfile" class="form-control snc-reg-file" accept="image/*" required>
                </div>

                <!-- Terms Agreement -->
                <div class="snc-terms-check">
                    <input type="checkbox" id="termsCheck" name="iAgree" required>
                    <label for="termsCheck">
                        I agree to the <a href="../terms-of-service/">Terms and Conditions</a>
                    </label>
                </div>

                <!-- Blurred Transparent Submit Button -->
                <button type="submit" class="btn-frost-register">
                    <span>Open Account</span>
                    <i class="fas fa-arrow-right"></i>
                </button>

                <div class="snc-reg-footer-links">
                    Already have an account? <a href="index.php">Sign In</a> &bull; <a href="../">Return Home</a>
                </div>
            </form>

        </div>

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