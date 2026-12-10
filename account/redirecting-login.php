<?php
session_start();

// Optional: Make sure user just logged in
if (!isset($_SESSION['account_user'])) {
  header('Location: index.php');
  exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Redirecting... | Sovereign Nexar Capital</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style>
    :root {
      --bg-charcoal: #16191f;
      --surface-glass: rgba(24, 28, 36, 0.85);
      --border-subtle: rgba(255, 255, 255, 0.1);
      --text-primary: #f8fafc;
      --text-muted: #94a3b8;
      --accent-blue: #3b82f6;
      --accent-light: #93c5fd;
      --accent-glow: rgba(59, 130, 246, 0.28);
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
      background-color: var(--bg-charcoal);
      background-image:
        radial-gradient(ellipse at 50% 15%, rgba(59, 130, 246, 0.16) 0%, transparent 58%),
        linear-gradient(rgba(255, 255, 255, 0.025) 1px, transparent 1px),
        linear-gradient(90deg, rgba(255, 255, 255, 0.025) 1px, transparent 1px);
      background-size: 100% 100%, 44px 44px, 44px 44px;
      overflow: hidden;
    }

    .redirect-box {
      position: relative;
      width: 100%;
      max-width: 450px;
      text-align: center;
      padding: 2.85rem 2.25rem;
      background: linear-gradient(155deg, rgba(28, 32, 40, 0.92), rgba(20, 23, 29, 0.96));
      backdrop-filter: blur(20px);
      -webkit-backdrop-filter: blur(20px);
      border: 1px solid var(--border-subtle);
      border-radius: 24px;
      box-shadow:
        0 26px 55px -12px rgba(0, 0, 0, 0.72),
        inset 0 1px 0 rgba(255, 255, 255, 0.08);
      overflow: hidden;
      animation: fadeIn 0.55s cubic-bezier(0.16, 1, 0.3, 1) forwards;
    }

    /* Ambient top glow */
    .redirect-box::before {
      content: "";
      position: absolute;
      top: -60px;
      left: 50%;
      transform: translateX(-50%);
      width: 240px;
      height: 120px;
      background: radial-gradient(circle, var(--accent-glow) 0%, transparent 72%);
      pointer-events: none;
    }

    .status-pill {
      position: relative;
      z-index: 1;
      display: inline-flex;
      align-items: center;
      gap: 0.45rem;
      padding: 0.36rem 0.9rem;
      margin-bottom: 1.65rem;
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
      margin: 0 auto 1.65rem;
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
      border-top-color: var(--accent-blue);
      border-right-color: var(--accent-light);
      box-shadow: 0 0 18px rgba(59, 130, 246, 0.25);
      animation: spin 1.05s linear infinite;
    }

    .circle-loader::after {
      inset: 8px;
      border-bottom-color: rgba(147, 197, 253, 0.45);
      border-left-color: rgba(255, 255, 255, 0.12);
      animation: spin 1.6s linear infinite reverse;
    }

    h2 {
      position: relative;
      z-index: 1;
      font-size: 1.5rem;
      font-weight: 700;
      letter-spacing: -0.02em;
      line-height: 1.3;
      color: #ffffff;
      margin-bottom: 0.65rem;
    }

    h2 span {
      background: linear-gradient(135deg, #93c5fd 0%, #3b82f6 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
    }

    .redirect-sub {
      position: relative;
      z-index: 1;
      font-size: 0.94rem;
      line-height: 1.6;
      color: var(--text-muted);
      margin-bottom: 1.75rem;
    }

    .progress-track {
      position: relative;
      z-index: 1;
      width: 100%;
      height: 5px;
      background: rgba(255, 255, 255, 0.07);
      border-radius: 999px;
      overflow: hidden;
      margin-bottom: 1.35rem;
    }

    .progress-fill {
      height: 100%;
      width: 0%;
      background: linear-gradient(90deg, #3b82f6, #93c5fd);
      border-radius: 999px;
      box-shadow: 0 0 12px rgba(59, 130, 246, 0.6);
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
      letter-spacing: 0.04em;
      text-transform: uppercase;
      font-size: 0.72rem;
      color: var(--accent-light);
      text-decoration: none;
      padding: 0.42rem 0.85rem;
      background: rgba(255, 255, 255, 0.06);
      border: 1px solid rgba(255, 255, 255, 0.14);
      border-radius: 9px;
      transition: all 0.2s ease;
    }

    .manual-link:hover {
      background: rgba(59, 130, 246, 0.22);
      border-color: rgba(147, 197, 253, 0.5);
      color: #ffffff;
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
  </style>
  <script>
    // Auto redirect after 6 seconds
    setTimeout(function() {
      window.location.href = "../my-account/portal";
    }, 6000);
  </script>
</head>

<body>
  <div class="redirect-box">
    <div class="status-pill">
      <span class="pulse-dot"></span>
      <span>Login Successful</span>
    </div>

    <div class="circle-loader"></div>

    <h2>Welcome back, <span><?php echo htmlspecialchars($_SESSION['account_user']); ?></span>!</h2>
    <p class="redirect-sub">
      Authentication verified. Preparing your client dashboard now.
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