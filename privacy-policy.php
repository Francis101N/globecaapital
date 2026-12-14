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

    <title>Privacy Policy | Globe Capital Assets</title>
    <meta name="description" content="Explore Globe Capital Assets privacy practices, data protection standards, and client portal information handling.">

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
           GLOBE CAPITAL ASSETS PRIVACY POLICY (BLACK + GOLD GLASS)
           ========================================================= */
        .gca-privacy-page {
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

        /* 2. Privacy Content Section */
        .gca-privacy-section {
            position: relative;
            padding: 4.5rem 0 6.5rem;
            background:
                radial-gradient(ellipse at 50% 0%, rgba(214, 181, 109, 0.09) 0%, transparent 60%),
                linear-gradient(145deg, rgba(8, 8, 8, 0.98), rgba(17, 15, 10, 0.97));
            border-bottom: 1px solid rgba(214, 181, 109, 0.16);
        }

        /* Quick Jump Navigation Strip */
        .gca-privacy-nav {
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

        .gca-privacy-pill {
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

        .gca-privacy-pill:hover,
        .gca-privacy-pill.is-active {
            color: #100e09;
            font-weight: 700;
            background: linear-gradient(135deg, #E9D49A, #D6B56D);
            border-color: rgba(233, 212, 154, 0.85);
            box-shadow: 0 4px 18px rgba(214, 181, 109, 0.24);
        }

        /* Frosted Glass Policy Card */
        .gca-privacy-card {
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

        .gca-privacy-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 12%;
            width: 76%;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(233, 212, 154, 0.65), transparent);
        }

        .gca-privacy-card:hover {
            border-color: rgba(214, 181, 109, 0.42);
        }

        .gca-privacy-head {
            display: flex;
            align-items: center;
            gap: 0.85rem;
            padding-bottom: 1rem;
            margin-bottom: 1.25rem;
            border-bottom: 1px solid rgba(214, 181, 109, 0.16);
        }

        .gca-privacy-num {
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

        .gca-privacy-head h3 {
            font-family: 'Playfair Display', serif;
            font-size: 1.38rem;
            font-weight: 600;
            letter-spacing: -0.01em;
            color: #fffaf0;
            margin: 0;
        }

        .gca-privacy-card p {
            font-size: 0.94rem;
            line-height: 1.78;
            color: #b6ad99;
            margin-bottom: 1rem;
        }

        .gca-privacy-card p:last-child {
            margin-bottom: 0;
        }

        /* Clean Feature List — Zero White Ovals or Circles */
        .gca-privacy-list {
            list-style: none !important;
            padding-left: 0 !important;
            margin: 1rem 0 0.25rem;
        }

        .gca-privacy-list li {
            position: relative;
            display: flex;
            align-items: flex-start;
            gap: 0.75rem;
            margin-bottom: 0.85rem;
            padding-left: 0 !important;
            font-size: 0.93rem;
            line-height: 1.72;
            color: #d8d0bd;
            background: transparent !important;
        }

        .gca-privacy-list li:last-child {
            margin-bottom: 0;
        }

        .gca-privacy-list li::before,
        .gca-privacy-list li::after {
            content: none !important;
            background: none !important;
            border-radius: 0 !important;
            box-shadow: none !important;
        }

        .gca-privacy-list li i {
            flex-shrink: 0;
            color: #D6B56D;
            font-size: 1.05rem;
            margin-top: 0.25rem;
        }

        /* Bottom Support Banner */
        .gca-privacy-footer {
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

        .gca-privacy-footer::before {
            content: "";
            position: absolute;
            top: 0;
            left: 12%;
            width: 76%;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(233, 212, 154, 0.75), transparent);
        }

        .gca-privacy-footer h4 {
            font-family: 'Playfair Display', serif;
            font-size: 1.18rem;
            font-weight: 600;
            color: #fffaf0;
            margin: 0 0 0.25rem;
        }

        .gca-privacy-footer p {
            font-size: 0.88rem;
            color: #b6ad99;
            margin: 0;
        }

        .btn-gold-privacy {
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

        .btn-gold-privacy:hover {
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

            .gca-privacy-nav {
                border-radius: 20px;
            }

            .gca-privacy-card,
            .gca-privacy-footer {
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

        <div class="content-wrapper gca-privacy-page">

            <!-- 1. Editorial Page Banner & Breadcrumb -->
            <section class="gca-page-banner">
                <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
                    <ul class="gca-breadcrumb-pill">
                        <li><a href="/">Home</a></li>
                        <li>Privacy Policy</li>
                    </ul>
                    <h1>Privacy <span class="gold-text">Policy</span></h1>
                    <p>
                        How <?php echo $siteName; ?> collects, protects, and manages personal and client portal information across our platform.
                    </p>
                </div>
            </section>

            <!-- 2. Privacy Clauses Section -->
            <section class="terms-wrap gca-privacy-section">
                <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="w-full">

                        <!-- Quick Jump Navigation -->
                        <div class="gca-privacy-nav" id="privacyJumpNav" aria-label="Jump to policy section">
                            <a href="#privacy-collection" class="gca-privacy-pill is-active">01. Information Collection</a>
                            <a href="#privacy-sharing" class="gca-privacy-pill">02. Information Sharing</a>
                            <a href="#privacy-automatic" class="gca-privacy-pill">03. Automatic Data</a>
                            <a href="#privacy-protection" class="gca-privacy-pill">04. Data Protection</a>
                            <a href="#privacy-minors" class="gca-privacy-pill">05. Under Age 18 Policy</a>
                        </div>

                        <!-- Section 01 -->
                        <div class="single-terms gca-privacy-card" id="privacy-collection">
                            <div class="gca-privacy-head">
                                <span class="gca-privacy-num">Section 01</span>
                                <h3>Information Collection</h3>
                            </div>
                            <p>
                                Protecting your personal and financial information is a priority at <?php echo $siteName; ?>. Please take time to read our Privacy Policy to understand how we collect and utilize your personal information.
                            </p>
                            <p>
                                You are asked to provide us with information such as your name, email address, and zip code when you choose to contact us through our Website. We request this information so that we can respond to your inquiries and keep track of the individuals and organizations interested in our products and services.
                            </p>
                            <p>
                                When you enroll in our online client portal, we ask for your email address and mobile phone number in order to manage and secure our online client portal access.
                            </p>
                        </div>

                        <!-- Section 02 -->
                        <div class="single-terms gca-privacy-card" id="privacy-sharing">
                            <div class="gca-privacy-head">
                                <span class="gca-privacy-num">Section 02</span>
                                <h3>Is My Information Shared?</h3>
                            </div>
                            <p>We will share data with third parties only in the ways that are described above and:</p>
                            <ul class="content-feature-list list-style gca-privacy-list">
                                <li>
                                    <i class="ri-checkbox-multiple-line"></i>
                                    <span>as required by law, such as to comply with a subpoena, or similar legal process;</span>
                                </li>
                                <li>
                                    <i class="ri-checkbox-multiple-line"></i>
                                    <span>when we believe in good faith that disclosure is necessary to protect our rights, protect your safety or the safety of others, investigate fraud, or respond to a government request;</span>
                                </li>
                                <li>
                                    <i class="ri-checkbox-multiple-line"></i>
                                    <span>with trusted service providers, if required for purposes of responding to specific inquiries; or</span>
                                </li>
                                <li>
                                    <i class="ri-checkbox-multiple-line"></i>
                                    <span>if <?php echo $siteName; ?> is involved in a merger, acquisition, or sale; in such a case, you will be notified via a notification sent through email, and/or a prominent notice on our Website of any change in ownership or uses of your information, as well as any choices you may have.</span>
                                </li>
                            </ul>
                        </div>

                        <!-- Section 03 -->
                        <div class="single-terms gca-privacy-card" id="privacy-automatic">
                            <div class="gca-privacy-head">
                                <span class="gca-privacy-num">Section 03</span>
                                <h3>Automatically Collected Information</h3>
                            </div>
                            <p>
                                We gather certain information automatically from our Website visitors such as their IP address or unique device identifier, and information about the browser being used, the pages viewed, and the time spent on each page. We use this information for the administration and operation of our Website, to understand how visitors interact with our services, to improve our Website and services, and for analytics and marketing purposes.
                            </p>
                        </div>

                        <!-- Section 04 -->
                        <div class="single-terms gca-privacy-card" id="privacy-protection">
                            <div class="gca-privacy-head">
                                <span class="gca-privacy-num">Section 04</span>
                                <h3>Data Protection</h3>
                            </div>
                            <p>
                                We provide commercially reasonable physical, electronic, and procedural safeguards to protect information collected through our Website. Please be aware that no security system is foolproof.
                            </p>
                            <p>
                                As a result, we cannot guarantee the security of any information transmitted to us and cannot be responsible for the theft, destruction, misuse, unauthorized access, alteration, or inadvertent disclosure of your information.
                            </p>
                        </div>

                        <!-- Section 05 -->
                        <div class="single-terms gca-privacy-card" id="privacy-minors">
                            <div class="gca-privacy-head">
                                <span class="gca-privacy-num">Section 05</span>
                                <h3>Our Policy For Age Under 18</h3>
                            </div>
                            <p>
                                Our Website is not intended for children under the age of 18. If you believe that we have inadvertently collected information from a child under 13, please contact us so we can promptly delete their information.
                            </p>
                        </div>

                        <!-- Bottom Support Prompt -->
                        <div class="gca-privacy-footer">
                            <div>
                                <h4>Privacy or Data Inquiry?</h4>
                                <p>Reach out to our client desk if you have questions regarding your personal information or data requests.</p>
                            </div>
                            <a href="../contact-us" class="btn-gold-privacy">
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
            const pills = Array.from(document.querySelectorAll('#privacyJumpNav .gca-privacy-pill'));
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