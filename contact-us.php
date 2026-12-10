<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Contact Us | Globe Capital Assets</title>

    <meta name="description" content="Contact Globe Capital Assets for enquiries, investment information and client support. Connect with our team.">

    <script src="https://cdn.tailwindcss.com"></script>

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
                        display: ['Playfair Display', 'serif']
                    }
                }
            }
        }
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

    <style>
        html {
            scroll-behavior: smooth;
        }

        body {
            background: #080808;
            color: #fff;
            font-family: 'Inter', sans-serif;
            overflow-x: hidden;
        }

        .glass {
            background: rgba(255, 255, 255, .045);
            border: 1px solid rgba(255, 255, 255, .09);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
        }

        .gold-text {
            background: linear-gradient(110deg, #f6e6a8, #D6B56D, #a98218);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .gold-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(120deg, #ead08f, #D6B56D, #b48a43);
            color: #080808;
            transition: all .35s ease;
        }

        .gold-button:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 35px rgba(214, 181, 109, .2);
        }

        .outline-button {
            border: 1px solid rgba(214, 181, 109, .45);
            color: #D6B56D;
            transition: all .3s ease;
        }

        .outline-button:hover {
            background: rgba(214, 181, 109, .1);
            border-color: #D6B56D;
        }

        /* NAVIGATION */

        .nav-link {
            color: #c7c7c7;
            transition: color .3s ease;
        }

        .nav-link:hover,
        .nav-link.active {
            color: #D6B56D;
        }

        .mobile-menu {
            transition: opacity .3s ease, transform .3s ease, visibility .3s ease;
            visibility: visible;
            z-index: 60;
        }

        .mobile-menu.hidden-menu {
            opacity: 0;
            transform: translateY(-10px);
            pointer-events: none;
            visibility: hidden;
        }

        /* HERO */

        .contact-hero {
            position: relative;
            background:
                linear-gradient(90deg,
                    rgba(0, 0, 0, .96),
                    rgba(0, 0, 0, .83),
                    rgba(0, 0, 0, .72)),
                url('https://images.unsplash.com/photo-1497366754035-f200968a6e72?auto=format&fit=crop&w=2000&q=85') center/cover;
        }

        .gold-line {
            width: 55px;
            height: 2px;
            background: #D6B56D;
        }

        .breadcrumb-pill {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 10px 18px;
            border: 1px solid rgba(255, 255, 255, .13);
            border-radius: 50px;
            background: rgba(255, 255, 255, .045);
            color: #aaa;
            font-size: 12px;
        }

        .breadcrumb-pill a {
            color: #D6B56D;
        }

        /* CONTACT CARDS */

        .contact-card {
            padding: 28px;
            border-radius: 22px;
            background: rgba(255, 255, 255, .035);
            border: 1px solid rgba(255, 255, 255, .09);
            transition: all .35s ease;
        }

        .contact-card:hover {
            transform: translateY(-5px);
            border-color: rgba(214, 181, 109, .4);
            background: rgba(214, 181, 109, .045);
        }

        .contact-icon {
            width: 52px;
            height: 52px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(214, 181, 109, .1);
            border: 1px solid rgba(214, 181, 109, .18);
            color: #D6B56D;
        }

        /* FORM */

        .contact-input {
            width: 100%;
            background: rgba(255, 255, 255, .035);
            border: 1px solid rgba(255, 255, 255, .1);
            border-radius: 12px;
            padding: 15px 17px;
            color: #fff;
            font-size: 13px;
            outline: none;
            transition: all .3s ease;
        }

        .contact-input::placeholder {
            color: #696969;
        }

        .contact-input:focus {
            border-color: rgba(214, 181, 109, .65);
            background: rgba(214, 181, 109, .035);
            box-shadow: 0 0 0 3px rgba(214, 181, 109, .06);
        }

        .contact-input option {
            background: #111;
            color: #fff;
        }

        .form-label {
            display: block;
            font-size: 12px;
            color: #c5c5c5;
            margin-bottom: 9px;
            font-weight: 500;
        }

        /* FAQ */

        .faq-item {
            border-bottom: 1px solid rgba(255, 255, 255, .09);
        }

        .faq-question {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            text-align: left;
            padding: 23px 0;
            color: #eee;
            font-size: 14px;
            font-weight: 500;
        }

        .faq-answer {
            max-height: 0;
            overflow: hidden;
            transition: max-height .35s ease, padding .35s ease;
            color: #888;
            font-size: 13px;
            line-height: 1.9;
        }

        .faq-item.open .faq-answer {
            max-height: 200px;
            padding-bottom: 22px;
        }

        .faq-icon {
            color: #D6B56D;
            font-size: 20px;
            transition: transform .3s ease;
        }

        .faq-item.open .faq-icon {
            transform: rotate(45deg);
        }

        /* CTA */

        .contact-cta {
            background:
                radial-gradient(circle at top right, rgba(214, 181, 109, .12), transparent 40%),
                rgba(255, 255, 255, .035);
            border: 1px solid rgba(214, 181, 109, .2);
        }

        /* ANIMATIONS */

        .reveal {
            opacity: 0;
            transform: translateY(35px);
            transition: opacity .8s ease, transform .8s ease;
        }

        .reveal.visible {
            opacity: 1;
            transform: translateY(0);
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

        .reveal-left.visible,
        .reveal-right.visible {
            opacity: 1;
            transform: translateX(0);
        }

        /* FOOTER */

        .footer-link {
            color: #777;
            transition: color .3s ease;
        }

        .footer-link:hover {
            color: #D6B56D;
        }

        @media(max-width: 768px) {

            .contact-hero {
                background-position: center;
            }

        }

        @media(prefers-reduced-motion: reduce) {

            *,
            *::before,
            *::after {
                scroll-behavior: auto !important;
                animation-duration: .01ms !important;
                transition-duration: .01ms !important;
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


    <!-- =====================================
         NAVIGATION
    ====================================== -->

    <header class="fixed top-0 left-0 w-full z-50 px-4 md:px-8 pt-4">

        <nav class="max-w-7xl mx-auto glass rounded-full px-5 md:px-8 py-3 flex items-center justify-between shadow-2xl">

            <a href="index.html#home" class="flex items-center gap-3">

                <img
                    src="./assets/img/new-logo.png"
                    alt="Globe Capital Assets"
                    width="130">

            </a>


            <div class="hidden lg:flex items-center gap-7 text-sm">

                <a href="index.html#home" class="nav-link">
                    Home
                </a>

                <a href="about-us" class="nav-link">
                    About
                </a>

                <a href="index.html#services" class="nav-link">
                    Services
                </a>

                <a href="index.html#approach" class="nav-link">
                    Our Approach
                </a>

                <a href="index.html#investment-plans" class="nav-link">
                    Investment Plans
                </a>

                <a href="live-charts.html" class="nav-link">
                    Live Markets
                </a>

                <a href="contact-us.html" class="nav-link active">
                    Contact
                </a>

            </div>


            <div class="hidden lg:block">

                <a
                    href="#contact-form"
                    class="gold-button rounded-full px-6 py-3 text-xs font-bold">

                    Send Enquiry

                </a>

            </div>


            <button
                id="menu-toggle"
                class="lg:hidden text-white text-2xl w-10 h-10 flex items-center justify-center"
                aria-label="Open menu"
                aria-expanded="false"
                aria-controls="mobile-menu">

                ☰

            </button>

        </nav>


        <!-- MOBILE MENU -->

        <div
            id="mobile-menu"
            class="mobile-menu hidden-menu absolute top-[85px] left-4 right-4 glass rounded-3xl p-6 lg:hidden">

            <div class="flex flex-col gap-5 text-sm">

                <a href="index.html#home" class="nav-link mobile-link">
                    Home
                </a>

                <a href="about-us" class="nav-link mobile-link">
                    About
                </a>

                <a href="index.html#services" class="nav-link mobile-link">
                    Services
                </a>

                <a href="index.html#approach" class="nav-link mobile-link">
                    Our Approach
                </a>

                <a href="index.html#investment-plans" class="nav-link mobile-link">
                    Investment Plans
                </a>

                <a href="live-charts.html" class="nav-link mobile-link">
                    Live Markets
                </a>

                <a href="contact-us.html" class="nav-link mobile-link active">
                    Contact
                </a>

                <a
                    href="#contact-form"
                    class="gold-button rounded-full px-6 py-3 text-center font-bold">

                    Send Enquiry

                </a>

            </div>

        </div>

    </header>



    <!-- =====================================
         CONTACT HERO
    ====================================== -->

    <section class="contact-hero min-h-[480px] flex items-center pt-36 pb-20 px-6">

        <div class="max-w-7xl mx-auto w-full">

            <div class="max-w-3xl reveal">


                <div class="mb-8">

                    <div class="breadcrumb-pill">

                        <a href="index.html">
                            Home
                        </a>

                        <span class="text-gray-600">/</span>

                        <span class="text-white">
                            Contact Us
                        </span>

                    </div>

                </div>


                <div class="flex items-center gap-3 mb-7">

                    <div class="gold-line"></div>

                    <span class="text-gold uppercase tracking-[.3em] text-xs font-semibold">
                        We're Here To Help
                    </span>

                </div>


                <h1 class="font-display text-5xl md:text-7xl leading-tight mb-7">

                    Let's Start a

                    <span class="gold-text">
                        Conversation.
                    </span>

                </h1>


                <p class="text-gray-300 text-base md:text-lg leading-8 max-w-2xl mb-9">

                    Whether you have a question, need further information or
                    would like to learn more about our approach, our team is
                    available to hear from you.

                </p>


                <a
                    href="#contact-form"
                    class="gold-button rounded-full px-8 py-4 text-sm font-semibold">

                    Get In Touch

                </a>

            </div>

        </div>

    </section>



    <!-- =====================================
         CONTACT INFORMATION
    ====================================== -->

    <section class="py-20 px-6">

        <div class="max-w-7xl mx-auto">


            <div class="text-center max-w-2xl mx-auto mb-14 reveal">

                <span class="text-gold uppercase tracking-[.25em] text-xs">
                    Contact Information
                </span>

                <h2 class="font-display text-3xl md:text-5xl mt-5">

                    We'd Be Glad To

                    <span class="gold-text">
                        Hear From You
                    </span>

                </h2>

                <p class="text-gray-500 text-sm leading-7 mt-5">

                    Reach out to us through our enquiry form for assistance
                    and further information.

                </p>

            </div>



            <div class="grid md:grid-cols-3 gap-6">


                <!-- CARD 1 -->

                <div class="contact-card reveal">

                    <div class="contact-icon mb-6">

                        <svg width="23" height="23" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">

                            <rect x="3" y="5" width="18" height="14" rx="2" />

                            <path d="m3 7 9 6 9-6" />

                        </svg>

                    </div>


                    <h3 class="text-lg font-semibold mb-3">
                        Email Enquiries
                    </h3>


                    <p class="text-gray-500 text-sm leading-7">

                        For general enquiries and further information,
                        send us a message through our contact form.

                    </p>


                    <a href="#contact-form" class="inline-block text-gold text-xs mt-6">
                        Send an enquiry →
                    </a>

                </div>



                <!-- CARD 2 -->

                <div class="contact-card reveal">

                    <div class="contact-icon mb-6">

                        <svg width="23" height="23" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">

                            <path d="M22 16.92v3a2 2 0 0 1-2.18 2A19.79 19.79 0 0 1 11.19 18a19.5 19.5 0 0 1-6-6A19.79 19.79 0 0 1 2.09 3.18 2 2 0 0 1 4.08 1h3a2 2 0 0 1 2 1.72c.12.96.35 1.9.69 2.8a2 2 0 0 1-.45 2.11L8.05 8.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.9.34 1.84.57 2.8.69A2 2 0 0 1 22 16.92z" />

                        </svg>

                    </div>


                    <h3 class="text-lg font-semibold mb-3">
                        Client Assistance
                    </h3>


                    <p class="text-gray-500 text-sm leading-7">

                        Have a question about our services or need assistance?
                        Submit your enquiry and let us know how we can help.

                    </p>


                    <a href="#contact-form" class="inline-block text-gold text-xs mt-6">
                        Request assistance →
                    </a>

                </div>



                <!-- CARD 3 -->

                <div class="contact-card reveal">

                    <div class="contact-icon mb-6">

                        <svg width="23" height="23" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">

                            <path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11z" />

                            <path d="m9 12 2 2 4-4" />

                        </svg>

                    </div>


                    <h3 class="text-lg font-semibold mb-3">
                        Investment Information
                    </h3>


                    <p class="text-gray-500 text-sm leading-7">

                        Looking for more information about our investment
                        approach? Send us your questions.

                    </p>


                    <a href="#contact-form" class="inline-block text-gold text-xs mt-6">
                        Learn more →
                    </a>

                </div>


            </div>

        </div>

    </section>



    <!-- =====================================
         CONTACT FORM SECTION
    ====================================== -->

    <section id="contact-form" class="py-24 px-6 bg-[#0d0d0d]">

        <div class="max-w-7xl mx-auto">


            <div class="grid lg:grid-cols-2 gap-16 items-start">


                <!-- LEFT CONTENT -->

                <div class="reveal-left lg:sticky lg:top-32">

                    <span class="text-gold uppercase tracking-[.25em] text-xs">
                        Get In Touch
                    </span>


                    <h2 class="font-display text-4xl md:text-6xl mt-5 leading-tight">

                        Tell Us How We Can

                        <span class="gold-text">
                            Assist You.
                        </span>

                    </h2>


                    <p class="text-gray-500 leading-8 text-sm mt-7 max-w-lg">

                        We value clear communication and thoughtful engagement.
                        Complete the enquiry form and provide a few details
                        about what you'd like to discuss.

                    </p>


                    <div class="mt-12 space-y-7">


                        <div class="flex items-start gap-4">

                            <div class="contact-icon shrink-0">

                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">

                                    <path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11z" />

                                </svg>

                            </div>


                            <div>

                                <h4 class="text-sm font-semibold">
                                    Professional Engagement
                                </h4>

                                <p class="text-gray-500 text-xs mt-2 leading-6">
                                    Every enquiry deserves attention and a considered response.
                                </p>

                            </div>

                        </div>



                        <div class="flex items-start gap-4">

                            <div class="contact-icon shrink-0">

                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">

                                    <circle cx="12" cy="12" r="10" />

                                    <path d="M12 6v6l4 2" />

                                </svg>

                            </div>


                            <div>

                                <h4 class="text-sm font-semibold">
                                    Enquiry Follow-Up
                                </h4>

                                <p class="text-gray-500 text-xs mt-2 leading-6">
                                    Provide accurate contact details so we can respond to your enquiry.
                                </p>

                            </div>

                        </div>



                    </div>

                </div>



                <!-- RIGHT FORM -->

                <div class="glass rounded-[2rem] p-7 md:p-10 reveal-right">

                    <div class="mb-9">

                        <h3 class="font-display text-2xl md:text-3xl">
                            Send Us a Message
                        </h3>

                        <p class="text-gray-500 text-xs mt-3">
                            Fields marked with * are required.
                        </p>

                    </div>


                    <form id="contactForm" class="space-y-6">


                        <!-- NAME -->

                        <div>

                            <label class="form-label" for="fullName">
                                Full Name *
                            </label>

                            <input
                                type="text"
                                id="fullName"
                                name="fullName"
                                class="contact-input"
                                placeholder="Enter your full name"
                                autocomplete="name"
                                required>

                        </div>



                        <!-- EMAIL AND PHONE -->

                        <div class="grid md:grid-cols-2 gap-5">


                            <div>

                                <label class="form-label" for="email">
                                    Email Address *
                                </label>

                                <input
                                    type="email"
                                    id="email"
                                    name="email"
                                    class="contact-input"
                                    placeholder="you@example.com"
                                    autocomplete="email"
                                    required>

                            </div>



                            <div>

                                <label class="form-label" for="phone">
                                    Phone Number
                                </label>

                                <input
                                    type="tel"
                                    id="phone"
                                    name="phone"
                                    class="contact-input"
                                    placeholder="Enter phone number"
                                    autocomplete="tel">

                            </div>


                        </div>



                        <!-- SUBJECT -->

                        <div>

                            <label class="form-label" for="subject">
                                Subject *
                            </label>

                            <select
                                id="subject"
                                name="subject"
                                class="contact-input"
                                required>

                                <option value="" disabled selected>
                                    Select enquiry type
                                </option>

                                <option value="General Enquiry">
                                    General Enquiry
                                </option>

                                <option value="Investment Information">
                                    Investment Information
                                </option>

                                <option value="Client Support">
                                    Client Support
                                </option>

                                <option value="Partnership">
                                    Partnership
                                </option>

                                <option value="Other">
                                    Other

                                </option>

                            </select>

                        </div>



                        <!-- MESSAGE -->

                        <div>

                            <label class="form-label" for="message">
                                Your Message *
                            </label>

                            <textarea
                                id="message"
                                name="message"
                                rows="6"
                                class="contact-input resize-none"
                                placeholder="Tell us how we can assist you..."
                                required></textarea>

                        </div>



                        <!-- PRIVACY NOTICE -->

                        <div class="flex items-start gap-3">

                            <input
                                type="checkbox"
                                id="privacy"
                                name="privacy"
                                required
                                class="mt-1 accent-[#D6B56D]">

                            <label for="privacy" class="text-gray-500 text-xs leading-6">

                                I agree that the information provided may be used
                                to respond to my enquiry.

                            </label>

                        </div>



                        <!-- SUBMIT -->

                        <button
                            type="submit"
                            id="submitButton"
                            class="gold-button rounded-full w-full py-4 text-sm font-bold">

                            Submit Enquiry

                            <span class="ml-2">→</span>

                        </button>


                        <!-- FORM FEEDBACK -->

                        <p
                            id="formMessage"
                            class="hidden text-center text-sm leading-6"
                            role="status"
                            aria-live="polite">

                        </p>


                        <p class="text-gray-600 text-xs text-center leading-6">

                            Please do not submit passwords, private keys,
                            wallet recovery phrases or sensitive financial credentials.

                        </p>


                    </form>

                </div>


            </div>

        </div>

    </section>



    <!-- =====================================
         FAQ SECTION
    ====================================== -->

    <section class="py-24 px-6">

        <div class="max-w-4xl mx-auto">


            <div class="text-center mb-12 reveal">

                <span class="text-gold uppercase tracking-[.25em] text-xs">
                    Frequently Asked Questions
                </span>

                <h2 class="font-display text-3xl md:text-5xl mt-5">

                    How Can We

                    <span class="gold-text">
                        Help?
                    </span>

                </h2>

                <p class="text-gray-500 text-sm mt-5 leading-7">
                    Find answers to some common enquiries.
                </p>

            </div>



            <div class="reveal">


                <div class="faq-item">

                    <button class="faq-question" type="button" aria-expanded="false">

                        <span>
                            How can I contact Globe Capital Assets?
                        </span>

                        <span class="faq-icon">+</span>

                    </button>

                    <div class="faq-answer">

                        You can contact our team by completing the enquiry form
                        on this page. Provide your contact details and a clear
                        description of your enquiry.

                    </div>

                </div>



                <div class="faq-item">

                    <button class="faq-question" type="button" aria-expanded="false">

                        <span>
                            Where can I learn more about your services?
                        </span>

                        <span class="faq-icon">+</span>

                    </button>

                    <div class="faq-answer">

                        Visit our Services and Our Approach sections to explore
                        the information published on our website.

                    </div>

                </div>



                <div class="faq-item">

                    <button class="faq-question" type="button" aria-expanded="false">

                        <span>
                            Where can I view cryptocurrency market prices?
                        </span>

                        <span class="faq-icon">+</span>

                    </button>

                    <div class="faq-answer">

                        Visit our Live Markets page to explore cryptocurrency
                        charts and market information provided by third-party
                        market data services.

                    </div>

                </div>



                <div class="faq-item">

                    <button class="faq-question" type="button" aria-expanded="false">

                        <span>
                            How do I make an investment enquiry?
                        </span>

                        <span class="faq-icon">+</span>

                    </button>

                    <div class="faq-answer">

                        Select Investment Information from the enquiry subject
                        field, provide your questions and submit the form.
                        Our team can then review your enquiry.

                    </div>

                </div>



                <div class="faq-item">

                    <button class="faq-question" type="button" aria-expanded="false">

                        <span>
                            Is cryptocurrency investment risk-free?
                        </span>

                        <span class="faq-icon">+</span>

                    </button>

                    <div class="faq-answer">

                        No. Cryptocurrency and other digital assets can be highly
                        volatile. Their value can fluctuate significantly, and
                        investors may lose some or all of their capital.

                    </div>

                </div>


            </div>

        </div>

    </section>



    <!-- =====================================
         FINAL CTA
    ====================================== -->

    <section class="py-16 px-6">

        <div class="max-w-6xl mx-auto">

            <div class="contact-cta rounded-[2rem] p-9 md:p-16 text-center reveal">

                <span class="text-gold text-xs uppercase tracking-[.3em]">
                    Globe Capital Assets
                </span>


                <h2 class="font-display text-3xl md:text-5xl mt-6 mb-6">

                    Every Great Conversation

                    <span class="gold-text">
                        Starts Somewhere.
                    </span>

                </h2>


                <p class="text-gray-400 leading-8 max-w-2xl mx-auto mb-9">

                    Take the first step towards understanding our services
                    and exploring the information available through
                    Globe Capital Assets.

                </p>


                <a
                    href="index.html#home"
                    class="gold-button rounded-full px-9 py-4 text-sm font-semibold">

                    Explore Our Website

                </a>

            </div>

        </div>

    </section>



    <!-- =====================================
         FOOTER
    ====================================== -->

    <footer class="border-t border-white/10 py-12 px-6">

        <div class="max-w-7xl mx-auto">


            <div class="grid md:grid-cols-3 gap-10 mb-12">


                <!-- BRAND -->

                <div>

                    <a href="index.html" class="text-2xl font-bold">

                        <span class="gold-text">
                            GLOBE
                        </span>

                        CAPITAL

                    </a>


                    <p class="text-gray-500 text-sm leading-7 mt-5 max-w-sm">

                        A thoughtful perspective on investment opportunities,
                        financial markets and capital growth.

                    </p>

                </div>



                <!-- QUICK LINKS -->

                <div>

                    <h4 class="font-semibold mb-5">
                        Quick Links
                    </h4>


                    <div class="space-y-3 text-sm flex flex-col">

                        <a href="index.html#home" class="footer-link">
                            Home
                        </a>

                        <a href="about-us" class="footer-link">
                            About Us
                        </a>

                        <a href="index.html#services" class="footer-link">
                            Services
                        </a>

                        <a href="index.html#approach" class="footer-link">
                            Our Approach
                        </a>

                        <a href="index.html#investment-plans" class="footer-link">
                            Investment Plans
                        </a>

                        <a href="live-charts.html" class="footer-link">
                            Live Markets
                        </a>

                        <a href="contact-us.html" class="footer-link">
                            Contact Us
                        </a>

                    </div>

                </div>



                <!-- DISCLAIMER -->

                <div>

                    <h4 class="font-semibold mb-5">
                        Important Information
                    </h4>


                    <p class="text-gray-500 text-sm leading-7">

                        All investments involve risk. Digital assets can be highly
                        volatile, and you may lose some or all of your invested
                        capital. Past performance does not guarantee future results.

                    </p>

                </div>


            </div>



            <!-- COPYRIGHT -->

            <div class="border-t border-white/10 pt-7 flex flex-col md:flex-row justify-between gap-4 text-gray-600 text-xs">

                <p>
                    © <span id="year"></span> Globe Capital Assets. All rights reserved.
                </p>

                <p>
                    Invest thoughtfully. Understand the risks.
                </p>

            </div>


        </div>

    </footer>



    <!-- =====================================
         JAVASCRIPT
    ====================================== -->

    <script>
        document.addEventListener('DOMContentLoaded', function() {


            /* MOBILE NAVIGATION */

            const menuToggle = document.getElementById('menu-toggle');

            const mobileMenu = document.getElementById('mobile-menu');


            if (menuToggle && mobileMenu) {

                menuToggle.addEventListener('click', function() {

                    const isClosed = mobileMenu.classList.toggle('hidden-menu');

                    menuToggle.setAttribute('aria-expanded', String(!isClosed));

                    menuToggle.setAttribute(
                        'aria-label',
                        isClosed ? 'Open menu' : 'Close menu'
                    );

                    menuToggle.innerHTML = isClosed ? '☰' : '✕';

                });


                mobileMenu.querySelectorAll('a').forEach(function(link) {

                    link.addEventListener('click', function() {

                        mobileMenu.classList.add('hidden-menu');

                        menuToggle.setAttribute('aria-expanded', 'false');

                        menuToggle.setAttribute('aria-label', 'Open menu');

                        menuToggle.innerHTML = '☰';

                    });

                });


                document.addEventListener('keydown', function(event) {

                    if (event.key === 'Escape') {

                        mobileMenu.classList.add('hidden-menu');

                        menuToggle.setAttribute('aria-expanded', 'false');

                        menuToggle.innerHTML = '☰';

                    }

                });

            }



            /* COPYRIGHT YEAR */

            const yearElement = document.getElementById('year');

            if (yearElement) {

                yearElement.textContent = new Date().getFullYear();

            }



            /* FAQ ACCORDION */

            const faqItems = document.querySelectorAll('.faq-item');

            faqItems.forEach(function(item) {

                const button = item.querySelector('.faq-question');

                button.addEventListener('click', function() {

                    const wasOpen = item.classList.contains('open');

                    faqItems.forEach(function(otherItem) {

                        otherItem.classList.remove('open');

                        otherItem.querySelector('.faq-question')
                            .setAttribute('aria-expanded', 'false');

                    });


                    if (!wasOpen) {

                        item.classList.add('open');

                        button.setAttribute('aria-expanded', 'true');

                    }

                });

            });



            /* SCROLL ANIMATIONS */

            const revealElements = document.querySelectorAll(
                '.reveal, .reveal-left, .reveal-right'
            );

            const prefersReducedMotion = window.matchMedia(
                '(prefers-reduced-motion: reduce)'
            ).matches;


            if (
                'IntersectionObserver' in window &&
                !prefersReducedMotion
            ) {

                const observer = new IntersectionObserver(

                    function(entries, observer) {

                        entries.forEach(function(entry) {

                            if (entry.isIntersecting) {

                                entry.target.classList.add('visible');

                                observer.unobserve(entry.target);

                            }

                        });

                    },

                    {
                        threshold: 0.12
                    }

                );


                revealElements.forEach(function(element) {

                    observer.observe(element);

                });

            } else {

                revealElements.forEach(function(element) {

                    element.classList.add('visible');

                });

            }



            /* CONTACT FORM FRONT-END VALIDATION */

            const contactForm = document.getElementById('contactForm');

            const formMessage = document.getElementById('formMessage');

            const submitButton = document.getElementById('submitButton');


            if (contactForm) {

                contactForm.addEventListener('submit', function(event) {

                    event.preventDefault();


                    if (!contactForm.reportValidity()) {

                        return;

                    }


                    /*
                       FRONT-END DEMO ONLY.

                       Connect this form to your backend, PHP mail handler,
                       CRM or form service before accepting real enquiries.
                    */


                    formMessage.classList.remove('hidden');

                    formMessage.classList.remove('text-red-400');

                    formMessage.classList.add('text-gold');

                    formMessage.textContent =
                        'Your form is ready. Please connect the submission handler to receive enquiries.';


                    submitButton.textContent = 'Form Validated';

                    setTimeout(function() {

                        submitButton.innerHTML = 'Submit Enquiry <span class="ml-2">→</span>';

                    }, 2500);

                });

            }

        });
    </script>


</body>

</html>