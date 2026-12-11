<style>
    /* =========================================================
       GLOBE CAPITAL ASSETS — GRAND ENTRANCE WELCOME OVERLAY
       ========================================================= */
    .gca-welcome-lock {
        overflow: hidden !important;
    }

    .gca-welcome-overlay {
        position: fixed;
        inset: 0;
        z-index: 2147483647;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 1.5rem;
        background:
            radial-gradient(circle at 50% 42%, rgba(214, 181, 109, 0.20) 0%, rgba(168, 135, 62, 0.06) 36%, transparent 66%),
            linear-gradient(145deg, rgba(8, 8, 8, 0.985), rgba(17, 15, 10, 0.99));
        backdrop-filter: blur(22px);
        -webkit-backdrop-filter: blur(22px);
        opacity: 1;
        visibility: visible;
        transition: opacity 0.65s cubic-bezier(0.22, 1, 0.36, 1), visibility 0.65s ease, transform 0.65s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .gca-welcome-overlay.is-exiting {
        opacity: 0;
        visibility: hidden;
        transform: scale(1.03);
        pointer-events: none;
    }

    .gca-welcome-overlay.is-hidden {
        display: none !important;
    }

    /* Ambient rotating gold halo behind logo */
    .gca-welcome-halo {
        position: absolute;
        width: min(360px, 76vw);
        height: min(360px, 76vw);
        border-radius: 999px;
        background: conic-gradient(from 0deg,
                rgba(214, 181, 109, 0.02),
                rgba(233, 212, 154, 0.45),
                rgba(214, 181, 109, 0.04),
                rgba(168, 135, 62, 0.35),
                rgba(214, 181, 109, 0.02));
        filter: blur(18px);
        opacity: 0;
        animation: gcaHaloSpin 14s linear infinite, gcaHaloFadeIn 1.1s ease forwards;
        pointer-events: none;
    }

    .gca-welcome-stage {
        position: relative;
        z-index: 2;
        width: 100%;
        max-width: 520px;
        padding: 2.75rem 2rem 2.25rem;
        text-align: center;
        border-radius: 32px;
        background: linear-gradient(145deg, rgba(25, 22, 15, 0.84), rgba(10, 10, 9, 0.9));
        border: 1px solid rgba(214, 181, 109, 0.28);
        box-shadow:
            0 32px 80px rgba(0, 0, 0, 0.75),
            0 0 60px rgba(214, 181, 109, 0.10),
            inset 0 1px 0 rgba(255, 232, 180, 0.16);
        opacity: 0;
        transform: translateY(24px) scale(0.96);
        animation: gcaStageEntrance 0.95s cubic-bezier(0.16, 1, 0.3, 1) 0.12s forwards;
    }

    .gca-welcome-stage::before {
        content: "";
        position: absolute;
        top: 0;
        left: 14%;
        width: 72%;
        height: 1px;
        background: linear-gradient(90deg, transparent, rgba(233, 212, 154, 0.9), transparent);
    }

    .gca-welcome-kicker {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        padding: 0.35rem 0.95rem;
        margin-bottom: 1.5rem;
        font-family: 'Inter', sans-serif;
        font-size: 0.7rem;
        font-weight: 700;
        letter-spacing: 0.18em;
        text-transform: uppercase;
        color: #E9D49A;
        background: rgba(214, 181, 109, 0.10);
        border: 1px solid rgba(214, 181, 109, 0.32);
        border-radius: 999px;
        opacity: 0;
        animation: gcaFadeUp 0.7s ease 0.25s forwards;
    }

    /* Centered Logo Frame + Pulse Ring */
    .gca-welcome-logo-wrap {
        position: relative;
        width: 148px;
        height: 148px;
        margin: 0 auto 1.65rem;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .gca-welcome-ring {
        position: absolute;
        inset: 0;
        border-radius: 999px;
        border: 1px solid rgba(233, 212, 154, 0.45);
        box-shadow: 0 0 32px rgba(214, 181, 109, 0.18);
        opacity: 0;
        transform: scale(0.82);
        animation: gcaRingExpand 1.2s cubic-bezier(0.16, 1, 0.3, 1) 0.25s forwards, gcaRingPulse 3.2s ease-in-out 1.45s infinite;
    }

    .gca-welcome-ring::after {
        content: "";
        position: absolute;
        inset: -8px;
        border-radius: 999px;
        border: 1px dashed rgba(214, 181, 109, 0.28);
        animation: gcaHaloSpin 18s linear infinite;
    }

    .gca-welcome-logo-box {
        position: relative;
        z-index: 2;
        width: 124px;
        height: 124px;
        border-radius: 999px;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 1.15rem;
        background: radial-gradient(circle at 30% 25%, rgba(233, 212, 154, 0.16), rgba(8, 8, 8, 0.94));
        border: 1px solid rgba(233, 212, 154, 0.42);
        box-shadow: 0 14px 36px rgba(0, 0, 0, 0.65), inset 0 1px 0 rgba(255, 238, 198, 0.22);
        overflow: hidden;
        opacity: 0;
        transform: scale(0.85);
        animation: gcaLogoGrandIn 0.95s cubic-bezier(0.16, 1, 0.3, 1) 0.3s forwards;
    }

    .gca-welcome-logo-box::after {
        content: "";
        position: absolute;
        top: -120%;
        left: -120%;
        width: 65%;
        height: 320%;
        background: linear-gradient(90deg, transparent, rgba(255, 245, 214, 0.28), transparent);
        transform: rotate(28deg);
        animation: gcaLogoShimmer 2.4s ease-in-out 0.85s forwards;
    }

    .gca-welcome-logo-box img {
        width: 100%;
        height: auto;
        max-height: 82px;
        object-fit: contain;
        display: block;
    }

    .gca-welcome-title {
        font-family: 'Playfair Display', Georgia, serif;
        font-size: clamp(1.55rem, 3.6vw, 2.2rem);
        font-weight: 600;
        line-height: 1.2;
        letter-spacing: -0.02em;
        color: #fffaf0;
        margin: 0 0 0.6rem;
        opacity: 0;
        animation: gcaFadeUp 0.75s ease 0.5s forwards;
    }

    .gca-welcome-gold {
        background: linear-gradient(120deg, #f4dfa7, #D6B56D, #a77b35);
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
    }

    .gca-welcome-subtitle {
        font-family: 'Inter', sans-serif;
        font-size: 0.92rem;
        line-height: 1.65;
        color: #b6ad99;
        margin: 0 auto 1.65rem;
        max-width: 390px;
        opacity: 0;
        animation: gcaFadeUp 0.75s ease 0.65s forwards;
    }

    /* Progress Bar */
    .gca-welcome-track {
        width: 100%;
        max-width: 240px;
        height: 3px;
        margin: 0 auto 1.45rem;
        border-radius: 999px;
        background: rgba(214, 181, 109, 0.16);
        overflow: hidden;
        opacity: 0;
        animation: gcaFadeIn 0.5s ease 0.7s forwards;
    }

    .gca-welcome-bar {
        width: 0%;
        height: 100%;
        border-radius: 999px;
        background: linear-gradient(90deg, #A8873E, #E9D49A, #D6B56D);
        animation: gcaProgressFill 4.55s cubic-bezier(0.22, 1, 0.36, 1) 0.35s forwards;
    }

    .gca-welcome-enter-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.55rem;
        padding: 0.72rem 1.6rem;
        font-family: 'Inter', sans-serif;
        font-size: 0.76rem;
        font-weight: 700;
        letter-spacing: 0.1em;
        text-transform: uppercase;
        color: #100e09;
        background: linear-gradient(135deg, #E9D49A, #D6B56D, #A8873E);
        border: 1px solid rgba(233, 212, 154, 0.75);
        border-radius: 999px;
        box-shadow: 0 10px 26px rgba(214, 181, 109, 0.24);
        cursor: pointer;
        opacity: 0;
        animation: gcaFadeUp 0.7s ease 0.78s forwards;
        transition: transform 0.22s ease, box-shadow 0.22s ease, filter 0.22s ease;
    }

    .gca-welcome-enter-btn:hover {
        transform: translateY(-2px);
        filter: brightness(1.05);
        box-shadow: 0 14px 32px rgba(214, 181, 109, 0.36);
    }

    @keyframes gcaHaloSpin {
        to {
            transform: rotate(360deg);
        }
    }

    @keyframes gcaHaloFadeIn {
        to {
            opacity: 0.85;
        }
    }

    @keyframes gcaStageEntrance {
        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    @keyframes gcaRingExpand {
        to {
            opacity: 1;
            transform: scale(1);
        }
    }

    @keyframes gcaRingPulse {

        0%,
        100% {
            transform: scale(1);
            box-shadow: 0 0 28px rgba(214, 181, 109, 0.16);
        }

        50% {
            transform: scale(1.05);
            box-shadow: 0 0 42px rgba(233, 212, 154, 0.34);
        }
    }

    @keyframes gcaLogoGrandIn {
        to {
            opacity: 1;
            transform: scale(1);
        }
    }

    @keyframes gcaLogoShimmer {
        0% {
            top: -120%;
            left: -120%;
        }

        100% {
            top: 120%;
            left: 160%;
        }
    }

    @keyframes gcaFadeUp {
        from {
            opacity: 0;
            transform: translateY(12px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes gcaFadeIn {
        to {
            opacity: 1;
        }
    }

    @keyframes gcaProgressFill {
        0% {
            width: 0%;
        }

        75% {
            width: 86%;
        }

        100% {
            width: 100%;
        }
    }

    @media (max-width: 575px) {
        .gca-welcome-stage {
            padding: 2.25rem 1.35rem 1.9rem;
            border-radius: 24px;
        }

        .gca-welcome-logo-wrap {
            width: 132px;
            height: 132px;
        }

        .gca-welcome-logo-box {
            width: 110px;
            height: 110px;
        }
    }

    @media (prefers-reduced-motion: reduce) {

        .gca-welcome-overlay,
        .gca-welcome-halo,
        .gca-welcome-stage,
        .gca-welcome-kicker,
        .gca-welcome-ring,
        .gca-welcome-ring::after,
        .gca-welcome-logo-box,
        .gca-welcome-logo-box::after,
        .gca-welcome-title,
        .gca-welcome-subtitle,
        .gca-welcome-track,
        .gca-welcome-bar,
        .gca-welcome-enter-btn {
            animation: none !important;
            opacity: 1 !important;
            transform: none !important;
            width: 100%;
        }
    }
</style>



<div id="gcaWelcomeOverlay" class="gca-welcome-overlay" role="dialog" aria-modal="true" aria-label="Welcome to Globe Capital Assets">
    <div class="gca-welcome-halo" aria-hidden="true"></div>

    <div class="gca-welcome-stage">
        <div class="gca-welcome-kicker">
            <i class="ri-vip-crown-2-line" aria-hidden="true"></i>
            <span>Globe Capital Assets</span>
        </div>

        <div class="gca-welcome-logo-wrap" aria-hidden="true">
            <div class="gca-welcome-ring"></div>
            <div class="gca-welcome-logo-box">
                <img src="./assets/img/new-logo.png" alt="Globe Capital Assets Logo">
            </div>
        </div>

        <h2 class="gca-welcome-title">
            Welcome, <span class="gca-welcome-gold">Valued Client</span>
        </h2>

        <p class="gca-welcome-subtitle">
            Strategic Capital. Global Perspective. Preparing your digital asset experience.
        </p>

        <div class="gca-welcome-track" aria-hidden="true">
            <div class="gca-welcome-bar"></div>
        </div>

        <button type="button" id="gcaEnterPlatformBtn" class="gca-welcome-enter-btn">
            <span>Enter Platform</span>
            <i class="ri-arrow-right-up-line" aria-hidden="true"></i>
        </button>
    </div>
</div>

<script>
    (function() {
        const REDIRECT_URL = "home.php";
        const REDIRECT_DELAY_MS = 5000;
        const EXIT_TRANSITION_MS = 450;

        const overlay = document.getElementById("gcaWelcomeOverlay");
        const enterBtn = document.getElementById("gcaEnterPlatformBtn");
        if (!overlay) return;

        if (overlay.parentElement !== document.body && document.body) {
            document.body.appendChild(overlay);
        }

        document.documentElement.classList.add("gca-welcome-lock");
        document.body.classList.add("gca-welcome-lock");

        let hasRedirected = false;
        let redirectTimer = null;

        function redirectToHome() {
            if (hasRedirected) return;
            hasRedirected = true;

            if (redirectTimer) {
                window.clearTimeout(redirectTimer);
            }

            overlay.classList.add("is-exiting");
            window.setTimeout(function() {
                window.location.href = REDIRECT_URL;
            }, EXIT_TRANSITION_MS);
        }

        if (enterBtn) {
            enterBtn.addEventListener("click", redirectToHome);
        }

        redirectTimer = window.setTimeout(redirectToHome, REDIRECT_DELAY_MS);
    })();
</script>