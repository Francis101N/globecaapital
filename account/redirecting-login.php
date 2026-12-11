<?php
session_start();

if (!isset($_SESSION['account_user'])) {
  header('Location: index.php');
  exit();
}

$safeUser = htmlspecialchars((string)$_SESSION['account_user'], ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Redirecting... | Globe Capital Assets</title>
  <link rel="shortcut icon" href="../assets/img/new-logo.png" type="image/png">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style>
    :root {
      --bg-black: #080808;
      --bg-charcoal: #110f0a;
      --border-gold: rgba(214, 181, 109, 0.24);
      --border-gold-strong: rgba(233, 212, 154, 0.55);
      --text-primary: #fffaf0;
      --text-muted: #b6ad99;
      --gold-light: #E9D49A;
      --gold-mid: #D6B56D;
      --gold-dark: #A8873E;
      --gold-glow: rgba(214, 181, 109, 0.22);
      --success-emerald: #34d399;
    }

    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      min-height: 100vh;
      min-height: 100dvh;
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 1.25rem;
      font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
      color: var(--text-primary);
      background-color: var(--bg-black);
      background-image:
        radial-gradient(ellipse at 50% 15%, rgba(214, 181, 109, 0.16) 0%, transparent 58%),
        radial-gradient(ellipse at 85% 85%, rgba(168, 135, 62, 0.10) 0%, transparent 45%),
        linear-gradient(145deg, rgba(8, 8, 8, 0.98), rgba(17, 15, 10, 0.98));
      overflow: hidden;
    }

    .redirect-box {
      position: relative;
      width: 100%;
      max-width: 450px;
      text-align: center;
      padding: 2.65rem 2.2rem 2.25rem;
      background: linear-gradient(145deg, rgba(25, 22, 15, 0.90), rgba(12, 12, 11, 0.94));
      backdrop-filter: blur(20px);
      -webkit-backdrop-filter: blur(20px);
      border: 1px solid var(--border-gold);
      border-radius: 28px;
      box-shadow:
        0 28px 70px rgba(0, 0, 0, 0.72),
        0 0 42px rgba(214, 181, 109, 0.08),
        inset 0 1px 0 rgba(255, 232, 180, 0.10);
      overflow: hidden;
      animation: fadeIn 0.55s cubic-bezier(0.16, 1, 0.3, 1) forwards;
    }

    .redirect-box::before {
      content: "";
      position: absolute;
      top: 0;
      left: 12%;
      width: 76%;
      height: 1px;
      background: linear-gradient(90deg, transparent, rgba(233, 212, 154, 0.85), transparent);
      pointer-events: none;
    }

    .brand-logo {
      position: relative;
      z-index: 1;
      display: block;
      width: 100%;
      margin: 0 auto 1.25rem;
    }

    .brand-logo img {
      width: 136px;
      height: auto;
      display: block;
      margin: 0 auto;
    }

    .status-pill {
      position: relative;
      z-index: 1;
      display: inline-flex;
      align-items: center;
      gap: 0.45rem;
      padding: 0.36rem 0.9rem;
      margin-bottom: 1.55rem;
      font-size: 0.72rem;
      font-weight: 600;
      letter-spacing: 0.09em;
      text-transform: uppercase;
      color: #6ee7b7;
      background: rgba(16, 185, 129, 0.12);
      border: 1px solid rgba(52, 211, 153, 0.28);
      border-radius: 999px;
    }

    .status-pill .pulse-dot {
      width: 6px;
      height: 6px;
      border-radius: 50%;
      background: var(--success-emerald);
      box-shadow: 0 0 8px rgba(52, 211, 153, 0.8);
    }

    .circle-loader {
      position: relative;
      z-index: 1;
      width: 74px;
      height: 74px;
      margin: 0 auto 1.6rem;
    }

    .circle-loader::before,
    .circle-loader::after {
      content: "";
      position: absolute;
      inset: 0;
      border-radius: 50%;
      border: 3px solid transparent;
    }

    .circle-loader::before {
      border-top-color: var(--gold-light);
      border-right-color: var(--gold-mid);
      box-shadow: 0 0 18px var(--gold-glow);
      animation: spin 1.05s linear infinite;
    }

    .circle-loader::after {
      inset: 8px;
      border-bottom-color: rgba(233, 212, 154, 0.5);
      border-left-color: rgba(214, 181, 109, 0.16);
      animation: spin 1.6s linear infinite reverse;
    }

    h2 {
      position: relative;
      z-index: 1;
      font-size: 1.48rem;
      font-weight: 700;
      letter-spacing: -0.02em;
      line-height: 1.3;
      color: var(--text-primary);
      margin-bottom: 0.65rem;
    }

    h2 span {
      background: linear-gradient(135deg, #f4dfa7 0%, var(--gold-mid) 55%, var(--gold-dark) 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
    }

    .redirect-sub {
      position: relative;
      z-index: 1;
      font-size: 0.92rem;
      line-height: 1.6;
      color: var(--text-muted);
      margin-bottom: 1.7rem;
    }

    .progress-track {
      position: relative;
      z-index: 1;
      width: 100%;
      height: 5px;
      background: rgba(214, 181, 109, 0.14);
      border-radius: 999px;
      overflow: hidden;
      margin-bottom: 1.35rem;
    }

    .progress-fill {
      height: 100%;
      width: 0%;
      background: linear-gradient(90deg, var(--gold-dark), var(--gold-light), var(--gold-mid));
      border-radius: 999px;
      box-shadow: 0 0 12px rgba(214, 181, 109, 0.5);
      animation: fillProgress 6s linear forwards;
    }

    .redirect-footer {
      position: relative;
      z-index: 1;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 0.75rem;
      font-size: 0.78rem;
      color: var(--text-muted);
    }

    .manual-link {
      font-weight: 600;
      letter-spacing: 0.05em;
      text-transform: uppercase;
      font-size: 0.72rem;
      color: #100e09;
      text-decoration: none;
      padding: 0.46rem 0.95rem;
      background: linear-gradient(135deg, var(--gold-light), #B99249);
      border: 1px solid rgba(214, 181, 109, 0.55);
      border-radius: 999px;
      transition: all 0.2s ease;
      white-space: nowrap;
    }

    .manual-link:hover {
      background: linear-gradient(135deg, #f2dfad, #c49a4b);
      border-color: var(--border-gold-strong);
      box-shadow: 0 0 18px rgba(214, 181, 109, 0.25);
      transform: translateY(-1px);
    }

    .dot {
      display: inline-block;
      animation: blink 1.4s infinite;
    }

    .dot:nth-child(2) {
      animation-delay: 0.2s;
    }

    .dot:nth-child(3) {
      animation-delay: 0.4s;
    }

    @keyframes spin {
      0% {
        transform: rotate(0deg);
      }

      100% {
        transform: rotate(360deg);
      }
    }

    @keyframes fadeIn {
      from {
        opacity: 0;
        transform: translateY(16px) scale(0.98);
      }

      to {
        opacity: 1;
        transform: translateY(0) scale(1);
      }
    }

    @keyframes fillProgress {
      from {
        width: 0%;
      }

      to {
        width: 100%;
      }
    }

    @keyframes blink {

      0%,
      80%,
      100% {
        opacity: 0;
      }

      40% {
        opacity: 1;
      }
    }

    @media (max-width: 480px) {
      .redirect-box {
        padding: 2.15rem 1.45rem 1.85rem;
        border-radius: 22px;
      }

      .redirect-footer {
        flex-direction: column;
        text-align: center;
      }
    }
  </style>
  <script>
    setTimeout(function() {
      window.location.href = "../my-account/portal";
    }, 6000);
  </script>
</head>

<body>
  <div class="redirect-box">
    <div class="brand-logo">
      <img src="../assets/img/new-logo.png" alt="Globe Capital Assets Logo">
    </div>

    <div class="status-pill">
      <span class="pulse-dot"></span>
      <span>Login Successful</span>
    </div>

    <div class="circle-loader"></div>

    <h2>Welcome back, <span><?php echo $safeUser; ?></span>!</h2>
    <p class="redirect-sub">
      Authentication verified. Preparing your Globe Capital Assets client dashboard now.
    </p>

    <div class="progress-track">
      <div class="progress-fill"></div>
    </div>

    <div class="redirect-footer">
      <span>Redirecting to your dashboard<span class="dot">.</span><span class="dot">.</span><span class="dot">.</span></span>
      <a href="../my-account/portal" class="manual-link">Go to Portal &rarr;</a>
    </div>
  </div>
</body>

</html>