<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#080808">

    <title>Frequently Asked Questions | Globe Capital Assets</title>

    <meta name="description" content="Find answers to frequently asked questions about Globe Capital Assets, account access, portfolio management, withdrawals and support.">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Tailwind Configuration -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        gold: {
                            DEFAULT: '#D6B56D',
                            light: '#E9D49A',
                            dark: '#A8873E'
                        },
                        dark: '#080808'
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        serif: ['Playfair Display', 'serif']
                    }
                }
            }
        }
    </script>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

    <!-- Remix Icons -->
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.6.0/fonts/remixicon.css" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            margin: 0;
            background: #080808;
            color: #fff;
            font-family: 'Inter', sans-serif;
            overflow-x: hidden;
        }

        ::selection {
            background: #D6B56D;
            color: #080808;
        }

        .gold-text {
            background: linear-gradient(120deg, #F3E1AE, #D6B56D, #A8873E);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .glass {
            background: rgba(255, 255, 255, .045);
            border: 1px solid rgba(214, 181, 109, .15);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
        }

        /* NAVIGATION */

        .main-nav {
            position: fixed;
            top: 20px;
            left: 50%;
            transform: translateX(-50%);
            width: min(1200px, calc(100% - 40px));
            z-index: 1000;
            padding: 12px 18px;
            border-radius: 100px;
            background: rgba(13, 13, 13, .82);
            border: 1px solid rgba(214, 181, 109, .2);
            backdrop-filter: blur(22px);
            -webkit-backdrop-filter: blur(22px);
            box-shadow: 0 10px 40px rgba(0, 0, 0, .25);
        }

        .nav-link {
            color: rgba(255, 255, 255, .72);
            font-size: 12px;
            font-weight: 500;
            transition: .3s ease;
            white-space: nowrap;
        }

        .nav-link:hover,
        .nav-link.active {
            color: #D6B56D;
        }

        .nav-cta {
            background: linear-gradient(135deg, #E9D49A, #B8954C);
            color: #080808;
            font-size: 12px;
            font-weight: 700;
            padding: 12px 22px;
            border-radius: 50px;
            transition: .3s ease;
        }

        .nav-cta:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(214, 181, 109, .2);
        }

        .mobile-menu {
            position: fixed;
            top: 91px;
            left: 20px;
            right: 20px;
            z-index: 999;
            padding: 20px;
            border-radius: 24px;
            background: rgba(12, 12, 12, .97);
            border: 1px solid rgba(214, 181, 109, .2);
            backdrop-filter: blur(20px);
            transition: .3s ease;
        }

        .hidden-menu {
            opacity: 0;
            visibility: hidden;
            transform: translateY(-10px);
            pointer-events: none;
        }

        .mobile-menu a {
            display: block;
            padding: 13px 10px;
            color: rgba(255, 255, 255, .8);
            border-bottom: 1px solid rgba(255, 255, 255, .06);
            font-size: 14px;
        }

        .mobile-menu a:hover {
            color: #D6B56D;
        }

        /* FAQ HERO */

        .faq-hero {
            min-height: 510px;
            position: relative;
            display: flex;
            align-items: center;
            overflow: hidden;
            padding: 150px 0 100px;
            background:
                radial-gradient(circle at 85% 45%, rgba(214, 181, 109, .15), transparent 30%),
                radial-gradient(circle at 10% 90%, rgba(214, 181, 109, .06), transparent 35%),
                linear-gradient(120deg, #080808, #11100c 60%, #19150c);
        }

        .hero-orbit {
            position: absolute;
            width: 460px;
            height: 460px;
            right: 7%;
            top: 5%;
            border: 1px solid rgba(214, 181, 109, .12);
            border-radius: 50%;
            box-shadow:
                0 0 0 45px rgba(214, 181, 109, .025),
                0 0 0 90px rgba(214, 181, 109, .018),
                0 0 0 135px rgba(214, 181, 109, .012);
        }

        .hero-orbit::before {
            content: '';
            position: absolute;
            inset: 65px;
            border: 1px dashed rgba(214, 181, 109, .2);
            border-radius: 50%;
        }

        .hero-orbit::after {
            content: '';
            position: absolute;
            width: 14px;
            height: 14px;
            border-radius: 50%;
            background: #D6B56D;
            top: 70px;
            right: 90px;
            box-shadow: 0 0 30px #D6B56D;
        }

        .hero-glow {
            position: absolute;
            width: 300px;
            height: 300px;
            right: 17%;
            top: 20%;
            background: rgba(214, 181, 109, .09);
            filter: blur(100px);
            border-radius: 50%;
        }

        .hero-content {
            position: relative;
            z-index: 2;
            max-width: 760px;
        }

        .hero-label {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            color: #D6B56D;
            letter-spacing: 3px;
            font-size: 11px;
            font-weight: 700;
            margin-bottom: 25px;
        }

        .hero-label i {
            font-size: 19px;
        }

        .hero-title {
            font-size: clamp(40px, 6vw, 70px);
            line-height: 1.12;
            font-weight: 700;
            letter-spacing: -2px;
        }

        .hero-description {
            max-width: 620px;
            color: rgba(255, 255, 255, .58);
            font-size: 15px;
            line-height: 1.9;
            margin-top: 24px;
        }

        .breadcrumb {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-top: 30px;
            font-size: 12px;
            color: #D6B56D;
        }

        .breadcrumb a {
            color: rgba(255, 255, 255, .55);
            transition: .3s;
        }

        .breadcrumb a:hover {
            color: #D6B56D;
        }

        .hero-line {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 1px;
            background: linear-gradient(90deg, transparent, #D6B56D, transparent);
            opacity: .5;
        }

        /* GENERAL SECTION */

        .section-label {
            color: #D6B56D;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 3px;
            text-transform: uppercase;
        }

        .section-heading {
            font-size: clamp(29px, 4vw, 43px);
            font-weight: 700;
            line-height: 1.25;
            letter-spacing: -1px;
        }

        /* FAQ SECTION */

        .faq-section {
            padding: 110px 0;
            position: relative;
        }

        .faq-section::before {
            content: '';
            position: absolute;
            width: 400px;
            height: 400px;
            left: -250px;
            top: 30%;
            background: rgba(214, 181, 109, .045);
            filter: blur(100px);
            border-radius: 50%;
            pointer-events: none;
        }

        .faq-search {
            width: 100%;
            height: 58px;
            padding: 0 20px 0 52px;
            border-radius: 14px;
            outline: none;
            background: rgba(255, 255, 255, .045);
            border: 1px solid rgba(214, 181, 109, .16);
            color: white;
            font-size: 13px;
            transition: .3s;
        }

        .faq-search:focus {
            border-color: #D6B56D;
            background: rgba(214, 181, 109, .045);
            box-shadow: 0 0 25px rgba(214, 181, 109, .06);
        }

        .faq-search::placeholder {
            color: rgba(255, 255, 255, .35);
        }

        .search-icon {
            position: absolute;
            left: 19px;
            top: 50%;
            transform: translateY(-50%);
            color: #D6B56D;
            font-size: 19px;
        }

        .faq-item {
            border: 1px solid rgba(214, 181, 109, .14);
            background: rgba(255, 255, 255, .025);
            border-radius: 17px;
            margin-bottom: 13px;
            overflow: hidden;
            transition: .3s ease;
        }

        .faq-item:hover,
        .faq-item.open {
            border-color: rgba(214, 181, 109, .4);
            background: rgba(214, 181, 109, .035);
        }

        .faq-question {
            width: 100%;
            display: flex;
            align-items: center;
            gap: 17px;
            text-align: left;
            padding: 22px 23px;
            color: white;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
        }

        .faq-number {
            flex-shrink: 0;
            width: 34px;
            height: 34px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            background: rgba(214, 181, 109, .1);
            color: #D6B56D;
            font-size: 11px;
            font-weight: 700;
        }

        .faq-icon {
            margin-left: auto;
            flex-shrink: 0;
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid rgba(214, 181, 109, .2);
            border-radius: 50%;
            color: #D6B56D;
            transition: .3s;
            font-size: 17px;
        }

        .faq-item.open .faq-icon {
            transform: rotate(45deg);
            background: #D6B56D;
            color: #080808;
        }

        .faq-answer {
            max-height: 0;
            overflow: hidden;
            transition: max-height .4s ease;
        }

        .faq-answer-inner {
            padding: 0 26px 24px 74px;
            color: rgba(255, 255, 255, .58);
            font-size: 13px;
            line-height: 1.9;
        }

        .faq-answer-inner p {
            margin-bottom: 12px;
        }

        .faq-answer-inner ul,
        .faq-answer-inner ol {
            padding-left: 18px;
            margin: 10px 0;
        }

        .faq-answer-inner li {
            padding: 3px 0;
        }

        .faq-answer-inner li::marker {
            color: #D6B56D;
        }

        .no-results {
            display: none;
            padding: 40px 20px;
            border: 1px dashed rgba(214, 181, 109, .25);
            border-radius: 17px;
            text-align: center;
            color: rgba(255, 255, 255, .6);
        }

        /* SUPPORT CARD */

        .support-card {
            position: relative;
            overflow: hidden;
            padding: 35px;
            border-radius: 22px;
            background:
                radial-gradient(circle at 100% 0%, rgba(214, 181, 109, .18), transparent 45%),
                linear-gradient(145deg, #17150f, #0e0e0e);
            border: 1px solid rgba(214, 181, 109, .22);
        }

        .support-card-icon {
            width: 55px;
            height: 55px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 16px;
            background: rgba(214, 181, 109, .12);
            border: 1px solid rgba(214, 181, 109, .2);
            color: #D6B56D;
            font-size: 25px;
            margin-bottom: 25px;
        }

        .gold-button {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
            padding: 14px 23px;
            border-radius: 50px;
            background: linear-gradient(135deg, #E9D49A, #B8954C);
            color: #080808;
            font-size: 12px;
            font-weight: 700;
            transition: .3s;
        }

        .gold-button:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(214, 181, 109, .17);
        }

        /* CTA */

        .cta-section {
            padding: 30px 0 100px;
        }

        .cta-box {
            position: relative;
            overflow: hidden;
            border: 1px solid rgba(214, 181, 109, .2);
            border-radius: 25px;
            padding: 55px 35px;
            text-align: center;
            background:
                radial-gradient(circle at 50% 100%, rgba(214, 181, 109, .12), transparent 50%),
                #11100c;
        }

        .cta-box::before,
        .cta-box::after {
            content: '';
            position: absolute;
            width: 180px;
            height: 180px;
            border: 1px solid rgba(214, 181, 109, .1);
            border-radius: 50%;
        }

        .cta-box::before {
            left: -90px;
            top: -90px;
        }

        .cta-box::after {
            right: -90px;
            bottom: -90px;
        }

        /* FOOTER */

        .footer {
            border-top: 1px solid rgba(214, 181, 109, .12);
            background: #050505;
            padding: 65px 0 25px;
        }

        .footer-link {
            display: block;
            margin-bottom: 13px;
            color: rgba(255, 255, 255, .5);
            font-size: 12px;
            transition: .3s;
        }

        .footer-link:hover {
            color: #D6B56D;
            transform: translateX(3px);
        }

        .footer-heading {
            color: #fff;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 22px;
        }

        .social-link {
            width: 36px;
            height: 36px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            border: 1px solid rgba(214, 181, 109, .2);
            color: #D6B56D;
            transition: .3s;
        }

        .social-link:hover {
            background: #D6B56D;
            color: #080808;
        }

        .risk-disclosure {
            color: rgba(255, 255, 255, .35);
            font-size: 10px;
            line-height: 1.8;
        }

        /* SCROLL REVEAL */

        .reveal {
            opacity: 0;
            transform: translateY(30px);
            transition: opacity .8s ease, transform .8s ease;
        }

        .reveal-left {
            opacity: 0;
            transform: translateX(-35px);
            transition: opacity .8s ease, transform .8s ease;
        }

        .reveal-right {
            opacity: 0;
            transform: translateX(35px);
            transition: opacity .8s ease, transform .8s ease;
        }

        .reveal.active,
        .reveal-left.active,
        .reveal-right.active {
            opacity: 1;
            transform: translate(0, 0);
        }

        @media (max-width: 768px) {
            .main-nav {
                top: 12px;
                width: calc(100% - 24px);
                padding: 11px 15px;
            }

            .faq-hero {
                min-height: 440px;
                padding: 140px 0 80px;
            }

            .hero-title {
                font-size: 43px;
                letter-spacing: -1.5px;
            }

            .hero-description {
                font-size: 13px;
            }

            .hero-orbit {
                right: -270px;
                top: 10%;
                width: 400px;
                height: 400px;
            }

            .faq-section {
                padding: 75px 0;
            }

            .faq-question {
                padding: 17px 14px;
                gap: 11px;
                font-size: 12px;
            }

            .faq-number {
                width: 30px;
                height: 30px;
            }

            .faq-answer-inner {
                padding: 0 17px 20px 56px;
                font-size: 12px;
            }

            .support-card {
                padding: 27px;
            }

            .cta-box {
                padding: 45px 20px;
            }
        }

        @media (prefers-reduced-motion: reduce) {

            *,
            *::before,
            *::after {
                scroll-behavior: auto !important;
                transition-duration: .01ms !important;
                animation-duration: .01ms !important;
            }

            .reveal,
            .reveal-left,
            .reveal-right {
                opacity: 1;
                transform: none;
            }
        }
    </style>
</head>

<body>

    <!-- NAVIGATION -->
    <nav class="main-nav flex items-center justify-between">

        <a href="index.html" class="flex items-center gap-3 min-w-0">
            <img src="./assets/img/new-logo.png"
                alt="Globe Capital Assets"
                class="w-10 h-10 object-contain">

            <div class="leading-tight">
                <span class="block text-white text-sm font-bold tracking-wide">
                    GLOBE CAPITAL
                </span>
                <span class="block text-gold text-[9px] tracking-[3px]">
                    ASSETS
                </span>
            </div>
        </a>

        <div class="hidden lg:flex items-center gap-6">
            <a href="index.html#home" class="nav-link">Home</a>
            <a href="about-us.html" class="nav-link">About</a>
            <a href="index.html#services" class="nav-link">Services</a>
            <a href="index.html#approach" class="nav-link">Our Approach</a>
            <a href="index.html#investment-plans" class="nav-link">Investment Plans</a>
            <a href="live-charts.html" class="nav-link">Live Markets</a>
            <a href="faq.html" class="nav-link active">FAQs</a>
        </div>

        <div class="hidden lg:block">
            <a href="contact-us.html" class="nav-cta">
                Contact Us <i class="ri-arrow-right-up-line ml-1"></i>
            </a>
        </div>

        <button id="menu-toggle"
            class="lg:hidden text-gold text-2xl"
            aria-label="Open navigation menu"
            aria-expanded="false"
            aria-controls="mobile-menu">
            <i class="ri-menu-3-line"></i>
        </button>
    </nav>

    <!-- MOBILE MENU -->
    <div id="mobile-menu" class="mobile-menu hidden-menu lg:hidden">
        <a href="index.html#home">Home</a>
        <a href="about-us.html">About Us</a>
        <a href="index.html#services">Services</a>
        <a href="index.html#approach">Our Approach</a>
        <a href="index.html#investment-plans">Investment Plans</a>
        <a href="live-charts.html">Live Markets</a>
        <a href="faq.html" class="!text-gold">Frequently Asked Questions</a>
        <a href="contact-us.html" class="!text-gold">Contact Us</a>
    </div>


    <!-- FAQ HERO BANNER -->
    <section class="faq-hero">

        <div class="hero-orbit"></div>
        <div class="hero-glow"></div>

        <div class="hero-line"></div>

        <div class="container mx-auto px-6 lg:px-10">
            <div class="hero-content reveal">

                <div class="hero-label">
                    <i class="ri-question-answer-line"></i>
                    HELP & SUPPORT
                </div>

                <h1 class="hero-title">
                    Frequently Asked
                    <span class="gold-text">Questions.</span>
                </h1>

                <p class="hero-description">
                    Find helpful information about Globe Capital Assets,
                    account access, portfolio management, withdrawals,
                    and the services we provide.
                </p>

                <div class="breadcrumb">
                    <a href="index.html">Home</a>
                    <i class="ri-arrow-right-s-line"></i>
                    <span>Frequently Asked Questions</span>
                </div>

            </div>
        </div>
    </section>


    <!-- FAQ SECTION -->
    <section class="faq-section">

        <div class="max-w-7xl mx-auto px-6 lg:px-10">

            <div class="grid lg:grid-cols-12 gap-12 lg:gap-16">

                <!-- LEFT COLUMN -->
                <div class="lg:col-span-4">

                    <div class="reveal-left lg:sticky lg:top-32">

                        <span class="section-label">KNOWLEDGE BASE</span>

                        <h2 class="section-heading mt-5">
                            Everything You Need
                            <span class="gold-text">To Know.</span>
                        </h2>

                        <p class="text-white/50 text-sm leading-8 mt-5">
                            We believe that informed decisions begin
                            with clear information. Explore our frequently
                            asked questions to learn more about our
                            platform and services.
                        </p>

                        <!-- FAQ Search -->
                        <div class="relative mt-8">
                            <i class="ri-search-line search-icon"></i>

                            <input
                                type="text"
                                id="faq-search"
                                class="faq-search"
                                placeholder="Search for a question..."
                                aria-label="Search frequently asked questions">
                        </div>

                        <p class="text-white/30 text-[10px] mt-3">
                            <i class="ri-information-line text-gold"></i>
                            Search using keywords related to your enquiry.
                        </p>

                        <!-- SUPPORT CARD -->
                        <div class="support-card mt-10">

                            <div class="support-card-icon">
                                <i class="ri-customer-service-2-line"></i>
                            </div>

                            <span class="section-label">NEED ASSISTANCE?</span>

                            <h3 class="text-white text-2xl font-bold mt-3">
                                Still Have Questions?
                            </h3>

                            <p class="text-white/50 text-xs leading-7 mt-4 mb-7">
                                Couldn't find the answer you were looking for?
                                Reach out through our contact page for further assistance.
                            </p>

                            <a href="contact-us.html" class="gold-button">
                                Contact Our Team
                                <i class="ri-arrow-right-line"></i>
                            </a>

                        </div>

                    </div>
                </div>


                <!-- RIGHT COLUMN -->
                <div class="lg:col-span-8">

                    <div class="reveal-right">

                        <div class="mb-8">
                            <span class="section-label">COMMON ENQUIRIES</span>

                            <h2 class="text-2xl md:text-3xl font-bold mt-3">
                                Answers for <span class="gold-text">Our Clients</span>
                            </h2>

                            <p class="text-white/40 text-xs mt-3">
                                Browse the questions below to find the information you need.
                            </p>
                        </div>


                        <!-- FAQ 1 -->
                        <div class="faq-item open" data-search="register registration create account sign up username account id password">

                            <button class="faq-question"
                                aria-expanded="true"
                                aria-controls="answer-1">

                                <span class="faq-number">01</span>

                                <span>How do I register an account with Globe Capital Assets?</span>

                                <span class="faq-icon">
                                    <i class="ri-add-line"></i>
                                </span>
                            </button>

                            <div class="faq-answer" id="answer-1">
                                <div class="faq-answer-inner">

                                    <ul>
                                        <li>If you already have an account, access the platform using your registered login credentials.</li>
                                        <li>If you are new to Globe Capital Assets, follow the registration process on the platform to create an account.</li>
                                        <li>Once registered, you can access the account features available to you through your dashboard.</li>
                                    </ul>

                                </div>
                            </div>
                        </div>


                        <!-- FAQ 2 -->
                        <div class="faq-item" data-search="mobile app web platform smartphone android ios browser access login">

                            <button class="faq-question"
                                aria-expanded="false"
                                aria-controls="answer-2">

                                <span class="faq-number">02</span>

                                <span>How do I access the Globe Capital Assets mobile app or web platform?</span>

                                <span class="faq-icon">
                                    <i class="ri-add-line"></i>
                                </span>
                            </button>

                            <div class="faq-answer" id="answer-2">
                                <div class="faq-answer-inner">

                                    <p>
                                        Globe Capital Assets can be accessed through its web platform using a compatible browser on your computer, smartphone, or tablet.
                                    </p>

                                    <ul>
                                        <li>Open the official website using your preferred browser.</li>
                                        <li>Sign in with your registered account credentials.</li>
                                        <li>Navigate through your available dashboard features.</li>
                                    </ul>

                                    <p>
                                        Any official mobile application or additional access options will be communicated through our verified channels when available.
                                    </p>

                                </div>
                            </div>
                        </div>


                        <!-- FAQ 3 -->
                        <div class="faq-item" data-search="security secure safe password encryption account protection login">

                            <button class="faq-question"
                                aria-expanded="false"
                                aria-controls="answer-3">

                                <span class="faq-number">03</span>

                                <span>Is using Globe Capital Assets secure?</span>

                                <span class="faq-icon">
                                    <i class="ri-add-line"></i>
                                </span>
                            </button>

                            <div class="faq-answer" id="answer-3">
                                <div class="faq-answer-inner">

                                    <p>
                                        Protecting account information is important. We encourage all clients to use strong, unique passwords, keep their login credentials private, and access their accounts through official website channels.
                                    </p>

                                    <p>
                                        Never share your password, verification codes, or sensitive account details with anyone claiming to represent the company through an unverified channel.
                                    </p>

                                </div>
                            </div>
                        </div>


                        <!-- FAQ 4 -->
                        <div class="faq-item" data-search="withdrawal withdraw request money funds transfer account dashboard">

                            <button class="faq-question"
                                aria-expanded="false"
                                aria-controls="answer-4">

                                <span class="faq-number">04</span>

                                <span>How do I request a withdrawal?</span>

                                <span class="faq-icon">
                                    <i class="ri-add-line"></i>
                                </span>
                            </button>

                            <div class="faq-answer" id="answer-4">
                                <div class="faq-answer-inner">

                                    <p>
                                        If withdrawal functionality is available for your account, you can initiate a request through the designated account dashboard.
                                    </p>

                                    <ul>
                                        <li>Sign in to your account.</li>
                                        <li>Navigate to the withdrawal section, if available.</li>
                                        <li>Enter the requested details and review them carefully.</li>
                                        <li>Submit your request and follow any applicable verification instructions.</li>
                                    </ul>

                                    <p>
                                        Contact our support team if you need assistance with a withdrawal enquiry.
                                    </p>

                                </div>
                            </div>
                        </div>


                        <!-- FAQ 5 -->
                        <div class="faq-item" data-search="withdrawal settlement processing time 24 hours transaction payment">

                            <button class="faq-question"
                                aria-expanded="false"
                                aria-controls="answer-5">

                                <span class="faq-number">05</span>

                                <span>How long does withdrawal settlement take?</span>

                                <span class="faq-icon">
                                    <i class="ri-add-line"></i>
                                </span>
                            </button>

                            <div class="faq-answer" id="answer-5">
                                <div class="faq-answer-inner">

                                    <p>
                                        Withdrawal processing times may depend on the applicable account terms, verification requirements, payment method, and transaction network.
                                    </p>

                                    <p>
                                        For an update on a specific request, contact our support team with your transaction reference.
                                    </p>

                                </div>
                            </div>
                        </div>


                        <!-- FAQ 6 -->
                        <div class="faq-item" data-search="portfolio performance balance allocation transaction history track investments">

                            <button class="faq-question"
                                aria-expanded="false"
                                aria-controls="answer-6">

                                <span class="faq-number">06</span>

                                <span>How can I track my portfolio performance?</span>

                                <span class="faq-icon">
                                    <i class="ri-add-line"></i>
                                </span>
                            </button>

                            <div class="faq-answer" id="answer-6">
                                <div class="faq-answer-inner">

                                    <p>
                                        Where portfolio tracking features are available, you can use your account dashboard to review relevant portfolio information, account balances, allocation details, and transaction history.
                                    </p>

                                    <p>
                                        Remember that cryptocurrency values can fluctuate significantly, and displayed values may change with market conditions.
                                    </p>

                                </div>
                            </div>
                        </div>


                        <!-- FAQ 7 -->
                        <div class="faq-item" data-search="personal information privacy data protection confidential third party">

                            <button class="faq-question"
                                aria-expanded="false"
                                aria-controls="answer-7">

                                <span class="faq-number">07</span>

                                <span>How is my personal information protected?</span>

                                <span class="faq-icon">
                                    <i class="ri-add-line"></i>
                                </span>
                            </button>

                            <div class="faq-answer" id="answer-7">
                                <div class="faq-answer-inner">

                                    <p>
                                        We recognise the importance of protecting personal information. Information submitted through our services should be handled in accordance with the company's applicable privacy practices.
                                    </p>

                                    <p>
                                        Clients should avoid sharing sensitive personal or account information through unofficial communication channels.
                                    </p>

                                </div>
                            </div>
                        </div>


                        <!-- FAQ 8 -->
                        <div class="faq-item" data-search="unusual account activity suspicious login unauthorized transaction security compromised">

                            <button class="faq-question"
                                aria-expanded="false"
                                aria-controls="answer-8">

                                <span class="faq-number">08</span>

                                <span>What should I do if I spot unusual account activity?</span>

                                <span class="faq-icon">
                                    <i class="ri-add-line"></i>
                                </span>
                            </button>

                            <div class="faq-answer" id="answer-8">
                                <div class="faq-answer-inner">

                                    <p>
                                        If you notice unfamiliar login activity, unexpected transactions, or changes you did not authorise, take the following precautions:
                                    </p>

                                    <ul>
                                        <li>Change your account password immediately, if you can still access your account.</li>
                                        <li>Do not share verification codes or login details.</li>
                                        <li>Contact Globe Capital Assets through its official communication channels.</li>
                                        <li>Provide relevant transaction references or details to help with the enquiry.</li>
                                    </ul>

                                </div>
                            </div>
                        </div>


                        <!-- NO SEARCH RESULTS -->
                        <div class="no-results" id="no-results">
                            <i class="ri-search-eye-line text-3xl text-gold"></i>

                            <h3 class="text-white font-semibold mt-4">
                                No matching questions found
                            </h3>

                            <p class="text-xs mt-2">
                                Try another search term or contact our team for assistance.
                            </p>

                            <a href="contact-us.html"
                                class="inline-block text-gold text-xs mt-5 underline">
                                Contact Us
                            </a>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </section>


    <!-- CONTACT CTA -->
    <section class="cta-section">
        <div class="max-w-7xl mx-auto px-6 lg:px-10">

            <div class="cta-box reveal">

                <span class="section-label">WE ARE HERE TO HELP</span>

                <h2 class="text-3xl md:text-4xl font-bold mt-5">
                    Need More <span class="gold-text">Information?</span>
                </h2>

                <p class="text-white/50 text-sm max-w-xl mx-auto leading-8 mt-5">
                    Our contact page provides a way to send your enquiry
                    and request further information about our services.
                </p>

                <div class="mt-8">
                    <a href="contact-us.html" class="gold-button">
                        Get In Touch
                        <i class="ri-arrow-right-up-line"></i>
                    </a>
                </div>

            </div>
        </div>
    </section>


    <!-- FOOTER -->
    <footer class="footer">

        <div class="max-w-7xl mx-auto px-6 lg:px-10">

            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-12 pb-14">

                <!-- BRAND -->
                <div>

                    <a href="index.html" class="flex items-center gap-3 mb-6">
                        <img src="./assets/img/new-logo.png"
                            alt="Globe Capital Assets"
                            class="w-11 h-11 object-contain">

                        <div class="leading-tight">
                            <span class="block text-white font-bold text-sm">
                                GLOBE CAPITAL
                            </span>

                            <span class="block text-gold text-[9px] tracking-[3px]">
                                ASSETS
                            </span>
                        </div>
                    </a>

                    <p class="text-white/40 text-xs leading-8">
                        A modern approach to exploring digital asset markets
                        and investment opportunities.
                    </p>

                    <div class="flex gap-3 mt-6">

                        <a href="#" class="social-link" aria-label="Facebook">
                            <i class="ri-facebook-fill"></i>
                        </a>

                        <a href="#" class="social-link" aria-label="Instagram">
                            <i class="ri-instagram-line"></i>
                        </a>

                        <a href="#" class="social-link" aria-label="LinkedIn">
                            <i class="ri-linkedin-fill"></i>
                        </a>

                        <a href="#" class="social-link" aria-label="X">
                            <i class="ri-twitter-x-line"></i>
                        </a>

                    </div>
                </div>


                <!-- QUICK LINKS -->
                <div>
                    <h4 class="footer-heading">Quick Links</h4>

                    <a href="index.html" class="footer-link">Home</a>
                    <a href="about-us.html" class="footer-link">About Us</a>
                    <a href="index.html#services" class="footer-link">Our Services</a>
                    <a href="index.html#approach" class="footer-link">Our Approach</a>
                    <a href="index.html#investment-plans" class="footer-link">Investment Plans</a>
                </div>


                <!-- RESOURCES -->
                <div>
                    <h4 class="footer-heading">Resources</h4>

                    <a href="live-charts.html" class="footer-link">Live Markets</a>
                    <a href="faq.html" class="footer-link">FAQs</a>
                    <a href="contact-us.html" class="footer-link">Contact Us</a>
                    <a href="privacy-policy.html" class="footer-link">Privacy Policy</a>
                    <a href="terms-and-conditions.html" class="footer-link">Terms & Conditions</a>
                </div>


                <!-- CONTACT -->
                <div>
                    <h4 class="footer-heading">Get In Touch</h4>

                    <p class="text-white/40 text-xs leading-7 mb-5">
                        Have questions or need further information?
                        Reach out through our contact page.
                    </p>

                    <a href="contact-us.html" class="text-gold text-xs font-semibold">
                        Contact Our Team
                        <i class="ri-arrow-right-up-line ml-1"></i>
                    </a>
                </div>

            </div>


            <!-- RISK DISCLOSURE -->
            <div class="border-t border-white/10 pt-7 pb-7">

                <h5 class="text-gold text-[10px] font-bold tracking-widest mb-3">
                    RISK DISCLOSURE
                </h5>

                <p class="risk-disclosure">
                    Cryptocurrency and other digital assets are subject to significant
                    market volatility and investment risk. Their value can rise or fall
                    substantially, and you may lose some or all of the capital invested.
                    Nothing on this website should be interpreted as a guarantee of
                    investment returns or as personalised financial advice. Always
                    conduct independent research and understand the risks before
                    making financial decisions.
                </p>

            </div>


            <!-- COPYRIGHT -->
            <div class="border-t border-white/10 pt-6 flex flex-col md:flex-row justify-between items-center gap-4">

                <p class="text-white/35 text-[10px]">
                    © <span id="copyright-year"></span> Globe Capital Assets.
                    All Rights Reserved.
                </p>

                <div class="flex gap-5">
                    <a href="privacy-policy.html" class="text-white/35 hover:text-gold text-[10px]">
                        Privacy Policy
                    </a>

                    <a href="terms-and-conditions.html" class="text-white/35 hover:text-gold text-[10px]">
                        Terms of Use
                    </a>
                </div>

            </div>

        </div>
    </footer>


    <!-- JAVASCRIPT -->
    <script>
        /* MOBILE NAVIGATION */

        const menuToggle = document.getElementById('menu-toggle');
        const mobileMenu = document.getElementById('mobile-menu');

        menuToggle.addEventListener('click', () => {

            const isHidden = mobileMenu.classList.toggle('hidden-menu');

            menuToggle.setAttribute('aria-expanded', String(!isHidden));

            menuToggle.innerHTML = isHidden ?
                '<i class="ri-menu-3-line"></i>' :
                '<i class="ri-close-line"></i>';

        });

        // Close mobile menu when a link is clicked
        mobileMenu.querySelectorAll('a').forEach(link => {

            link.addEventListener('click', () => {

                mobileMenu.classList.add('hidden-menu');

                menuToggle.setAttribute('aria-expanded', 'false');

                menuToggle.innerHTML = '<i class="ri-menu-3-line"></i>';

            });

        });


        /* FAQ ACCORDION */

        const faqItems = document.querySelectorAll('.faq-item');

        function closeFaq(item) {

            item.classList.remove('open');

            const button = item.querySelector('.faq-question');
            const answer = item.querySelector('.faq-answer');

            button.setAttribute('aria-expanded', 'false');
            answer.style.maxHeight = null;

        }

        function openFaq(item) {

            item.classList.add('open');

            const button = item.querySelector('.faq-question');
            const answer = item.querySelector('.faq-answer');

            button.setAttribute('aria-expanded', 'true');
            answer.style.maxHeight = answer.scrollHeight + 'px';

        }

        faqItems.forEach(item => {

            const button = item.querySelector('.faq-question');

            button.addEventListener('click', () => {

                const wasOpen = item.classList.contains('open');

                faqItems.forEach(closeFaq);

                if (!wasOpen) {
                    openFaq(item);
                }

            });

        });

        // Initialize the first FAQ as open
        const firstFaq = document.querySelector('.faq-item.open');

        if (firstFaq) {
            openFaq(firstFaq);
        }


        /* FAQ SEARCH */

        const faqSearch = document.getElementById('faq-search');
        const noResults = document.getElementById('no-results');

        faqSearch.addEventListener('input', function() {

            const searchTerm = this.value.toLowerCase().trim();

            let visibleCount = 0;

            faqItems.forEach(item => {

                const question = item.querySelector('.faq-question').innerText.toLowerCase();
                const answer = item.querySelector('.faq-answer').innerText.toLowerCase();
                const keywords = (item.dataset.search || '').toLowerCase();

                const matches =
                    question.includes(searchTerm) ||
                    answer.includes(searchTerm) ||
                    keywords.includes(searchTerm);

                item.style.display = matches ? '' : 'none';

                if (matches) {
                    visibleCount++;
                }

            });

            noResults.style.display = visibleCount === 0 ? 'block' : 'none';

        });


        /* SCROLL REVEAL */

        const revealElements = document.querySelectorAll(
            '.reveal, .reveal-left, .reveal-right'
        );

        const observer = new IntersectionObserver((entries, obs) => {

            entries.forEach(entry => {

                if (entry.isIntersecting) {

                    entry.target.classList.add('active');

                    obs.unobserve(entry.target);

                }

            });

        }, {
            threshold: 0.12
        });

        revealElements.forEach(element => {
            observer.observe(element);
        });


        /* DYNAMIC COPYRIGHT YEAR */

        document.getElementById('copyright-year').textContent =
            new Date().getFullYear();


        /* UPDATE ACCORDION HEIGHT ON RESIZE */

        window.addEventListener('resize', () => {

            document.querySelectorAll('.faq-item.open .faq-answer').forEach(answer => {
                answer.style.maxHeight = answer.scrollHeight + 'px';
            });

        });
    </script>

</body>

</html>