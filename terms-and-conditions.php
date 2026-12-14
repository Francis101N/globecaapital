<?php
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

$hasMinerSession = (
    !empty($_SESSION['account_user']) ||
    !empty($_SESSION['account_id']) ||
    !empty($_SESSION['username']) ||
    !empty($_SESSION['user']) ||
    !empty($_SESSION['client_email']) ||
    !empty($_SESSION['email']) ||
    !empty($_SESSION['user_id']) ||
    !empty($_SESSION['id'])
);
?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#080808">

    <title>Terms &amp; Conditions | Globe Capital Assets</title>
    <meta name="description" content="Explore Globe Capital Assets terms and conditions, security disclosures, account identification standards, and platform usage rules.">

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500;1,600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/remixicon@4.6.0/fonts/remixicon.css">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        gold: '#D6B56D',
                        dark: '#080808',
                        charcoal: '#111111'
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        serif: ['Playfair Display', 'serif']
                    }
                }
            }
        }
    </script>

    <style>
        *,
        *::before,
        *::after {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body,
        .page-wrapper,
        .content-wrapper {
            margin-top: 0 !important;
            padding-top: 0 !important;
            top: 0 !important;
            background-color: #080808 !important;
            color: #f8f5ec;
            font-family: 'Inter', sans-serif;
            overflow-x: hidden;
        }

        .font-serif {
            font-family: 'Playfair Display', serif;
        }

        .gold-text {
            background: linear-gradient(120deg, #f4dfa7, #D6B56D, #a77b35);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        /* Hide Google Translate top banner bar if it pushes body down */
        .goog-te-banner-frame.skiptranslate,
        .skiptranslate>iframe {
            display: none !important;
        }

        /* =========================================================
           GLOBE CAPITAL ASSETS TERMS & CONDITIONS (BLACK + GOLD GLASS)
           ========================================================= */
        .gca-terms-page {
            background-color: #080808;
            color: #f8f5ec;
            overflow: hidden;
        }

        /* 1. Architectural Page Header / Breadcrumb */
        .gca-page-banner {
            position: relative;
            padding: 8.25rem 0 4.5rem;
            background-color: #080808;
            background-image:
                radial-gradient(ellipse at 18% 18%, rgba(214, 181, 109, 0.16) 0%, transparent 52%),
                radial-gradient(ellipse at 85% 80%, rgba(168, 135, 62, 0.09) 0%, transparent 45%),
                linear-gradient(rgba(214, 181, 109, 0.035) 1px, transparent 1px),
                linear-gradient(90deg, rgba(214, 181, 109, 0.035) 1px, transparent 1px);
            background-size: 100% 100%, 100% 100%, 44px 44px, 44px 44px;
            border-bottom: 1px solid rgba(214, 181, 109, 0.18);
        }

        .gca-breadcrumb-pill {
            display: inline-flex;
            align-items: center;
            gap: 0.6rem;
            padding: 0.45rem 1.05rem;
            margin-bottom: 1.35rem;
            list-style: none;
            font-size: 0.74rem;
            font-weight: 600;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: #d8d0bd;
            background: rgba(214, 181, 109, 0.09);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(214, 181, 109, 0.28);
            border-radius: 999px;
        }

        .gca-breadcrumb-pill li a {
            color: #E9D49A;
            text-decoration: none;
            transition: color 0.2s ease;
        }

        .gca-breadcrumb-pill li a:hover {
            color: #fffaf0;
        }

        .gca-breadcrumb-pill li+li::before {
            content: "/";
            margin-right: 0.6rem;
            color: #9b8d6d;
        }

        .gca-page-banner h1 {
            font-family: 'Playfair Display', serif;
            font-size: clamp(2.25rem, 4vw, 3.25rem);
            font-weight: 600;
            letter-spacing: -0.02em;
            color: #fffaf0;
            margin-bottom: 0.85rem;
        }

        .gca-page-banner p {
            font-size: 1rem;
            line-height: 1.7;
            color: #b6ad99;
            max-width: 640px;
            margin: 0;
        }

        /* 2. Terms Content Section */
        .gca-terms-section {
            position: relative;
            padding: 4.5rem 0 6.5rem;
            background:
                radial-gradient(ellipse at 50% 0%, rgba(214, 181, 109, 0.09) 0%, transparent 60%),
                linear-gradient(145deg, rgba(8, 8, 8, 0.98), rgba(17, 15, 10, 0.97));
            border-bottom: 1px solid rgba(214, 181, 109, 0.16);
        }

        /* Quick Clause Navigation Strip */
        .gca-clause-nav {
            display: flex;
            flex-wrap: wrap;
            gap: 0.6rem;
            padding: 1rem 1.15rem;
            margin-bottom: 2.25rem;
            background: linear-gradient(145deg, rgba(25, 22, 15, 0.88), rgba(12, 12, 11, 0.88));
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            border: 1px solid rgba(214, 181, 109, 0.22);
            border-radius: 24px;
        }

        .gca-clause-pill {
            padding: 0.5rem 1rem;
            font-size: 0.78rem;
            font-weight: 500;
            color: #d8d0bd;
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(214, 181, 109, 0.2);
            border-radius: 999px;
            text-decoration: none;
            transition: all 0.22s ease;
        }

        .gca-clause-pill:hover,
        .gca-clause-pill.is-active {
            color: #100e09;
            font-weight: 700;
            background: linear-gradient(135deg, #E9D49A, #D6B56D);
            border-color: rgba(233, 212, 154, 0.85);
            box-shadow: 0 4px 18px rgba(214, 181, 109, 0.24);
        }

        /* Frosted Glass Clause Card */
        .gca-terms-card {
            position: relative;
            overflow: hidden;
            padding: 2.25rem 2.15rem;
            margin-bottom: 1.5rem;
            background: linear-gradient(145deg, rgba(25, 22, 15, 0.88), rgba(12, 12, 11, 0.88));
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(214, 181, 109, 0.18);
            border-radius: 26px;
            box-shadow:
                0 24px 60px rgba(0, 0, 0, 0.5),
                0 0 36px rgba(214, 181, 109, 0.04),
                inset 0 1px 0 rgba(255, 232, 180, 0.08);
            scroll-margin-top: 120px;
            transition: border-color 0.25s ease, transform 0.25s ease;
        }

        .gca-terms-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 12%;
            width: 76%;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(233, 212, 154, 0.65), transparent);
        }

        .gca-terms-card:hover {
            border-color: rgba(214, 181, 109, 0.42);
        }

        .gca-clause-head {
            display: flex;
            align-items: center;
            gap: 0.85rem;
            padding-bottom: 1rem;
            margin-bottom: 1.25rem;
            border-bottom: 1px solid rgba(214, 181, 109, 0.16);
        }

        .gca-clause-num {
            flex-shrink: 0;
            padding: 0.32rem 0.82rem;
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: #E9D49A;
            background: rgba(214, 181, 109, 0.10);
            border: 1px solid rgba(214, 181, 109, 0.30);
            border-radius: 999px;
        }

        .gca-clause-head h3 {
            font-family: 'Playfair Display', serif;
            font-size: 1.38rem;
            font-weight: 600;
            letter-spacing: -0.01em;
            color: #fffaf0;
            margin: 0;
        }

        .gca-terms-card p {
            font-size: 0.94rem;
            line-height: 1.78;
            color: #b6ad99;
            margin-bottom: 1rem;
        }

        .gca-terms-card p:last-child {
            margin-bottom: 0;
        }

        /* Clean ordered list with zero inherited white ovals/circles */
        .gca-terms-card ol {
            list-style: none !important;
            counter-reset: gca-terms-counter;
            padding-left: 0 !important;
            margin: 1rem 0 0.5rem;
        }

        .gca-terms-card ol li {
            position: relative;
            counter-increment: gca-terms-counter;
            padding-left: 1.75rem;
            margin-bottom: 0.75rem;
            font-size: 0.94rem;
            line-height: 1.72;
            color: #d8d0bd;
            background: transparent !important;
        }

        .gca-terms-card ol li:last-child {
            margin-bottom: 0;
        }

        .gca-terms-card ol li::before {
            content: counter(gca-terms-counter) "." !important;
            position: absolute;
            left: 0;
            top: 0;
            background: none !important;
            border-radius: 0 !important;
            box-shadow: none !important;
            color: #D6B56D;
            font-weight: 700;
            font-size: 0.9rem;
        }

        .gca-terms-card ol li::after {
            content: none !important;
            background: none !important;
        }

        /* Bottom Support Banner */
        .gca-terms-footer {
            position: relative;
            overflow: hidden;
            margin-top: 2rem;
            padding: 1.9rem 2.15rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 1.25rem;
            background: linear-gradient(145deg, rgba(25, 22, 15, 0.9), rgba(12, 12, 11, 0.9));
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(214, 181, 109, 0.26);
            border-radius: 26px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.45);
        }

        .gca-terms-footer::before {
            content: "";
            position: absolute;
            top: 0;
            left: 12%;
            width: 76%;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(233, 212, 154, 0.75), transparent);
        }

        .gca-terms-footer h4 {
            font-family: 'Playfair Display', serif;
            font-size: 1.18rem;
            font-weight: 600;
            color: #fffaf0;
            margin: 0 0 0.25rem;
        }

        .gca-terms-footer p {
            font-size: 0.88rem;
            color: #b6ad99;
            margin: 0;
        }

        .btn-gold-terms {
            display: inline-flex;
            align-items: center;
            gap: 0.55rem;
            padding: 0.85rem 1.75rem;
            font-size: 0.82rem;
            font-weight: 700;
            letter-spacing: 0.07em;
            text-transform: uppercase;
            color: #100e09 !important;
            background: linear-gradient(135deg, #E9D49A, #D6B56D, #A8873E);
            border: 1px solid rgba(214, 181, 109, 0.48);
            border-radius: 999px;
            box-shadow: 0 8px 22px rgba(214, 181, 109, 0.16);
            text-decoration: none !important;
            transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .btn-gold-terms:hover {
            background: linear-gradient(135deg, #f2dfad, #c49a4b);
            border-color: rgba(233, 212, 154, 0.85);
            box-shadow: 0 10px 28px rgba(214, 181, 109, 0.28);
            color: #080808 !important;
            transform: translateY(-2px);
        }

        @media (max-width: 767px) {
            .gca-page-banner {
                padding: 7.25rem 0 3.5rem;
            }

            .gca-clause-nav {
                border-radius: 20px;
            }

            .gca-terms-card,
            .gca-terms-footer {
                padding: 1.65rem 1.35rem;
                border-radius: 20px;
            }
        }

        @media (prefers-reduced-motion: reduce) {

            *,
            *::before,
            *::after {
                scroll-behavior: auto !important;
                animation-duration: .01ms !important;
                transition-duration: .01ms !important;
            }
        }
    </style>
</head>

<body>

    <div class="page-wrapper">

        <!-- NAVIGATION -->
        <?php
        include('./included/header.php');
        ?>

        <div class="content-wrapper gca-terms-page">

            <!-- 1. Editorial Page Banner & Breadcrumb -->
            <section class="gca-page-banner">
                <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
                    <ul class="gca-breadcrumb-pill">
                        <li><a href="/">Home</a></li>
                        <li>Terms &amp; Conditions</li>
                    </ul>
                    <h1>Terms &amp; <span class="gold-text">Conditions</span></h1>
                    <p>
                        Governing terms, security disclosures, account identification standards, and platform usage guidelines for Globe Capital Assets.
                    </p>
                </div>
            </section>

            <!-- 2. Legal Clauses Section -->
            <section class="terms-wrap gca-terms-section">
                <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="w-full">

                        <!-- Quick Jump Pills -->
                        <div class="gca-clause-nav" id="termsJumpNav" aria-label="Jump to section">
                            <a href="#clause-disclaimer" class="gca-clause-pill is-active">01. Legal Disclaimer</a>
                            <a href="#clause-company" class="gca-clause-pill">02. Investment Company</a>
                            <a href="#clause-ownership" class="gca-clause-pill">03. Site Ownership &amp; Use</a>
                            <a href="#clause-identification" class="gca-clause-pill">04. Account Identification</a>
                            <a href="#clause-security" class="gca-clause-pill">05. Enhanced Security</a>
                        </div>

                        <!-- Clause 01 -->
                        <div class="single-terms gca-terms-card" id="clause-disclaimer">
                            <div class="gca-clause-head">
                                <span class="gca-clause-num">Section 01</span>
                                <h3>Legal Disclaimer</h3>
                            </div>
                            <p>
                                Globe Capital Assets places the utmost importance on the information you share with us, and we remain fully committed to safeguarding your privacy. As part of that commitment, we provide resources to help you protect your personal data and financial security. If you ever encounter fraud or identity theft, we also offer clear guidance on how to notify us and any other relevant financial institutions.
                            </p>
                            <p>
                                We use industry-standard security measures to protect information submitted through our website, including encrypted client service forms and secure data handling processes. However, please be aware that regular email communication over the Internet may not always be secure. Emails may be intercepted, delayed, or accessed by unauthorized third parties.
                            </p>
                            <p>
                                For your safety, please do not send sensitive information such as account IDs, financial details, or urgent requests via email. If certain information requires a signed document or a more secure communication method, please use the channels we specify.
                            </p>
                            <p>
                                Globe Capital Assets will not be responsible for any loss or damage resulting from intercepted or improperly transmitted emails, or from sending information through email that we require to be submitted through a more secure method.
                            </p>
                        </div>

                        <!-- Clause 02 -->
                        <div class="single-terms gca-terms-card" id="clause-company">
                            <div class="gca-clause-head">
                                <span class="gca-clause-num">Section 02</span>
                                <h3>Investment Company</h3>
                            </div>
                            <p>
                                The body of state and federal law that governs our relationship with you, however, is too large and complex to be reproduced here. The purpose of this document is to:
                            </p>
                            <ol>
                                <li>establish rules to cover transactions or events which the law does not regulate;</li>
                                <li>establish rules for certain transactions or events which the law regulates but permits variation by agreement; and</li>
                                <li>give you disclosures of some of our policies to which you may be entitled or in which you may be interested.</li>
                            </ol>
                        </div>

                        <!-- Clause 03 -->
                        <div class="single-terms gca-terms-card" id="clause-ownership">
                            <div class="gca-clause-head">
                                <span class="gca-clause-num">Section 03</span>
                                <h3>Ownership of Site &amp; Agreement to Terms of Use</h3>
                            </div>
                            <p>
                                You are responsible for obtaining and maintaining all telephone equipment and services, internet connection services, computer hardware and software, and other equipment necessary for you to access and use the Website. We are not responsible or liable to you for any errors or failures resulting from defects in or malfunction of your computer or related equipment or services, nor are we responsible or liable to you for any computer virus or related problems that may be associated with the use of an online system.
                            </p>
                        </div>

                        <!-- Clause 04 -->
                        <div class="single-terms gca-terms-card" id="clause-identification">
                            <div class="gca-clause-head">
                                <span class="gca-clause-num">Section 04</span>
                                <h3>Minimum Account Identification Requirements</h3>
                            </div>
                            <p>
                                To help the government fight the funding of terrorism and money laundering activities, Federal law requires all financial institutions to obtain, verify, and record information that identifies each person who opens an account.
                            </p>
                            <p>
                                What this means for you: When you open an account, we will ask for your name, address, date of birth, and other information that will allow us to identify you. We will also ask to see your driver's license or other identifying documents.
                            </p>
                        </div>

                        <!-- Clause 05 -->
                        <div class="single-terms gca-terms-card" id="clause-security">
                            <div class="gca-clause-head">
                                <span class="gca-clause-num">Section 05</span>
                                <h3>Enhanced Security for Globe Capital Assets</h3>
                            </div>
                            <p>
                                To authorize our clients’ access to a Globe Capital Assets account, we use password verification and enhanced security. Enhanced security utilizes a “cookie”, which is a small text file stored on your computer. This “cookie” is unique, and when used in combination with your login information, creates a unique way to identify you to the system.
                            </p>
                            <p>
                                This “cookie” is only used to validate your identity. This “cookie” does not contain any personal information, and will not be used to share any information about you with a third party.
                            </p>
                        </div>

                        <!-- Bottom Support Prompt -->
                        <div class="gca-terms-footer">
                            <div>
                                <h4>Questions Regarding These Terms?</h4>
                                <p>Connect with our compliance and client desk for clarification.</p>
                            </div>
                            <a href="../contact-us" class="btn-gold-terms">
                                <span>Contact Client Desk</span>
                                <i class="ri-arrow-right-s-line"></i>
                            </a>
                        </div>

                    </div>
                </div>
            </section>

        </div>

    </div>

    <script>
        (function() {
            const pills = Array.from(document.querySelectorAll('#termsJumpNav .gca-clause-pill'));
            const sections = pills
                .map((pill) => {
                    const id = (pill.getAttribute('href') || '').replace('#', '');
                    const el = document.getElementById(id);
                    return el ? {
                        pill,
                        el
                    } : null;
                })
                .filter(Boolean);

            function setActivePill(activeId) {
                pills.forEach((pill) => {
                    const targetId = (pill.getAttribute('href') || '').replace('#', '');
                    pill.classList.toggle('is-active', targetId === activeId);
                });
            }

            pills.forEach((pill) => {
                pill.addEventListener('click', () => {
                    const targetId = (pill.getAttribute('href') || '').replace('#', '');
                    if (targetId) {
                        setActivePill(targetId);
                    }
                });
            });

            if (sections.length && 'IntersectionObserver' in window) {
                const observer = new IntersectionObserver(
                    (entries) => {
                        const visible = entries
                            .filter((entry) => entry.isIntersecting)
                            .sort((a, b) => a.boundingClientRect.top - b.boundingClientRect.top);
                        if (visible.length > 0) {
                            setActivePill(visible[0].target.id);
                        }
                    }, {
                        rootMargin: '-140px 0px -55% 0px',
                        threshold: 0.1
                    }
                );

                sections.forEach(({
                    el
                }) => observer.observe(el));
            }
        })();
    </script>

    <?php
    include('./included/floating-notifications.php');
    ?>

    <!-- FOOTER -->
    <?php
    include('./included/footer.php');
    ?>
</body>

</html>