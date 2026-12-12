<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Globe Capital Assets</title>
    <link rel="icon" type="image/png" href="../assets/img/new-logo.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,600;0,700;1,600&family=Inter:wght@400;500;600;700&display=swap');

        :root {
            --bg-black: #080808;
            --gold-bright: #E9D49A;
            --gold-mid: #D6B56D;
            --gold-deep: #A8873E;
            --text-primary: #f8f5ec;
            --text-muted: #b6ad99;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            min-height: 100dvh;
            padding: 1.25rem;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            color: var(--text-primary);
            display: flex;
            justify-content: center;
            align-items: center;
            background-color: var(--bg-black);
            background-image:
                radial-gradient(ellipse at 20% 15%, rgba(214, 181, 109, 0.16) 0%, transparent 45%),
                radial-gradient(ellipse at 82% 85%, rgba(168, 135, 62, 0.11) 0%, transparent 45%),
                linear-gradient(145deg, rgba(8, 8, 8, 0.98), rgba(17, 15, 10, 0.98));
        }

        /* Login container glass card */
        .login-container {
            position: relative;
            width: 100%;
            max-width: 440px;
            padding: 40px 34px;
            border-radius: 24px;
            background: linear-gradient(145deg, rgba(25, 22, 15, 0.90), rgba(12, 12, 11, 0.95));
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(214, 181, 109, 0.28);
            box-shadow:
                0 26px 58px rgba(0, 0, 0, 0.75),
                inset 0 1px 0 rgba(255, 232, 180, 0.10);
            opacity: 0;
            transform: translateY(-24px);
            animation: fadeInUp 0.75s ease forwards;
            overflow: hidden;
        }

        .login-container::before {
            content: "";
            position: absolute;
            top: 0;
            left: 14%;
            width: 72%;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(233, 212, 154, 0.8), transparent);
            pointer-events: none;
        }

        @keyframes fadeInUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .brand-logo-wrap {
            text-align: center;
            margin-bottom: 1.15rem;
        }

        .brand-logo-wrap img {
            max-width: 165px;
            height: 68px;
            object-fit: contain;
        }

        .admin-kicker {
            display: block;
            width: fit-content;
            margin: 0 auto 0.65rem;
            padding: 0.28rem 0.85rem;
            font-size: 0.7rem;
            font-weight: 700;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            color: var(--gold-bright);
            background: rgba(214, 181, 109, 0.11);
            border: 1px solid rgba(214, 181, 109, 0.30);
            border-radius: 999px;
        }

        .login-container h2 {
            text-align: center;
            font-family: 'Cormorant Garamond', Georgia, serif;
            font-size: 2rem;
            color: #fffaf0;
            font-weight: 700;
            margin-bottom: 1.75rem;
            letter-spacing: 0.02em;
        }

        .login-container h2 span {
            color: var(--gold-bright);
            font-style: italic;
        }

        /* Dark gold floating inputs */
        .form-floating>.form-control {
            background-color: rgba(8, 8, 7, 0.82);
            color: #fffaf0;
            border: 1px solid rgba(214, 181, 109, 0.26);
            border-radius: 14px;
            transition: all 0.25s ease;
        }

        .form-floating>.form-control:focus {
            background-color: rgba(12, 11, 9, 0.95);
            color: #fffaf0;
            border-color: rgba(233, 212, 154, 0.65);
            box-shadow: 0 0 0 0.22rem rgba(214, 181, 109, 0.16);
        }

        .form-floating>label {
            color: var(--text-muted);
        }

        .form-floating>.form-control:focus~label,
        .form-floating>.form-control:not(:placeholder-shown)~label {
            color: var(--gold-bright);
        }

        .form-floating>.form-control:focus~label::after,
        .form-floating>.form-control:not(:placeholder-shown)~label::after {
            background-color: transparent !important;
        }

        /* Gold button */
        .btn-gold {
            background: linear-gradient(135deg, var(--gold-bright) 0%, var(--gold-mid) 55%, var(--gold-deep) 100%);
            border: 1px solid rgba(233, 212, 154, 0.7);
            color: #090806;
            font-size: 0.85rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            border-radius: 999px;
            padding: 0.82rem 1.25rem;
            transition: all 0.25s ease;
        }

        .btn-gold:hover {
            background: linear-gradient(135deg, #f3e1b3 0%, #dfc078 55%, #b59245 100%);
            color: #090806;
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(214, 181, 109, 0.30);
        }

        /* Error alert style */
        .alert-danger {
            background: rgba(239, 68, 68, 0.14);
            border: 1px solid rgba(248, 113, 113, 0.38);
            color: #fca5a5;
            border-radius: 12px;
            font-size: 0.88rem;
            font-weight: 500;
        }

        .footer-text {
            text-align: center;
            margin-top: 1.5rem;
            padding-top: 1rem;
            border-top: 1px solid rgba(214, 181, 109, 0.16);
            font-size: 0.82rem;
            color: #968d7a;
        }

        .footer-text strong {
            color: var(--gold-bright);
            font-weight: 600;
        }
    </style>
</head>

<body>

    <div class="login-container">
        <div class="brand-logo-wrap">
            <img src="../assets/img/new-logo.png" alt="Globe Capital Assets Logo" onerror="this.src='./images/logo (3).png'">
        </div>

        <span class="admin-kicker">Control Desk</span>
        <h2>Admin <span>Login</span></h2>

        <?php if (isset($error) && $error): ?>
            <div class="alert alert-danger text-center mb-3"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
        <?php endif; ?>

        <form method="POST" action="proc_admin">
            <div class="form-floating mb-3">
                <input type="text" name="username" class="form-control" id="username" placeholder="Username" required autofocus>
                <label for="username">Username</label>
            </div>
            <div class="form-floating mb-4">
                <input type="password" name="password" class="form-control" id="password" placeholder="Password" required>
                <label for="password">Password</label>
            </div>
            <button type="submit" class="btn btn-gold w-100">Sign In</button>
        </form>

        <div class="footer-text">&copy; <?php echo date('Y'); ?> <strong>Globe Capital Assets</strong>. All Rights Reserved.</div>
    </div>

</body>

</html>