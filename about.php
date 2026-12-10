<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>About Us | Globe Capital Assets</title>
    <meta name="description" content="Discover Globe Capital Assets, our investment philosophy, values and approach to long-term capital growth.">

    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        gold: '#D4AF37',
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

        /* HERO */
        .hero-bg {
            background:
                linear-gradient(90deg,
                    rgba(0, 0, 0, .95),
                    rgba(0, 0, 0, .62),
                    rgba(0, 0, 0, .35)),
                url('https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=2000&q=85') center/cover;
        }

        /* SCROLL ANIMATIONS */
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
            transform: translateX(-40px);
            transition: opacity .8s ease, transform .8s ease;
        }

        .reveal-right {
            opacity: 0;
            transform: translateX(40px);
            transition: opacity .8s ease, transform .8s ease;
        }

        .reveal-left.visible,
        .reveal-right.visible {
            opacity: 1;
            transform: translateX(0);
        }

        /* GOLD LINE */
        .gold-line {
            height: 2px;
            width: 55px;
            background: #D4AF37;
        }

        /* VALUE CARDS */
        .value-card {
            transition: transform .35s ease, border-color .35s ease;
        }

        .value-card:hover {
            transform: translateY(-8px);
            border-color: rgba(212, 175, 55, .5);
        }

        /* IMAGE */
        img {
            max-width: 100%;
        }

        /* ACCESSIBILITY */
        @media (prefers-reduced-motion: reduce) {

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

    <?php
    include('./included/header.php');
    ?>


    <!-- =====================================
         HERO SECTION
    ====================================== -->

    <section class="hero-bg min-h-[650px] flex items-center pt-32 pb-24 px-6">

        <div class="max-w-7xl mx-auto w-full">

            <div class="max-w-3xl reveal">
                <br><br>

                <div class="flex items-center gap-3 mb-7">

                    <div class="gold-line"></div>

                    <span class="text-gold uppercase tracking-[.3em] text-xs font-semibold">
                        About Globe Capital Assets
                    </span>

                </div>

                <h1 class="font-display text-5xl md:text-7xl leading-tight mb-8">

                    A clearer perspective on

                    <span class="gold-text">
                        capital growth.
                    </span>

                </h1>

                <p class="text-gray-300 text-lg md:text-xl leading-8 max-w-2xl mb-10">

                    We believe investment decisions should be guided by research,
                    discipline and a long-term perspective. Our focus is on helping
                    investors understand opportunities and approach capital growth
                    with greater clarity.

                </p>

                <a
                    href="#our-story"
                    class="inline-flex items-center gap-3 bg-gold text-black px-8 py-4 rounded-full font-semibold hover:bg-yellow-500 transition">

                    Discover Our Story

                    <span>↓</span>

                </a>

            </div>

        </div>

    </section>


    <!-- =====================================
         WHO WE ARE
    ====================================== -->

    <section id="our-story" class="py-28 px-6">

        <div class="max-w-7xl mx-auto grid md:grid-cols-2 gap-16 items-center">

            <div class="reveal">

                <div class="flex items-center gap-3 mb-6">

                    <div class="gold-line"></div>

                    <span class="text-gold text-xs tracking-[.25em] uppercase">
                        Who We Are
                    </span>

                </div>

                <h2 class="font-display text-4xl md:text-5xl leading-tight mb-7">

                    Built around a philosophy of

                    <span class="gold-text">
                        purposeful investing.
                    </span>

                </h2>

                <p class="text-gray-400 leading-8 mb-6">

                    Globe Capital Assets is an investment-focused brand built around
                    the belief that financial decisions deserve careful thought,
                    informed analysis and a disciplined approach.

                </p>

                <p class="text-gray-400 leading-8 mb-6">

                    We place emphasis on understanding financial markets, evaluating
                    opportunities and communicating investment concepts in a clear
                    and accessible way.

                </p>

                <p class="text-gray-400 leading-8">

                    Our philosophy is straightforward: approach every opportunity
                    with a defined strategy, understand the associated risks and
                    keep long-term objectives in view.

                </p>

            </div>


            <div class="relative reveal">

                <div class="absolute -inset-4 border border-gold/20 rounded-3xl"></div>

                <img
                    src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=1000&q=85"
                    alt="Financial analysis displayed on a computer"
                    class="relative w-full h-[450px] object-cover rounded-3xl">

                <div class="absolute bottom-6 left-6 right-6 glass rounded-2xl p-6">

                    <p class="text-gold text-xs uppercase tracking-widest mb-2">
                        Our Philosophy
                    </p>

                    <p class="font-display text-2xl">
                        Clarity. Discipline. Perspective.
                    </p>

                </div>

            </div>

        </div>

    </section>


    <!-- =====================================
         MISSION AND VISION
    ====================================== -->

    <section class="py-24 px-6 bg-[#0d0d0d]">

        <div class="max-w-7xl mx-auto">

            <div class="text-center max-w-2xl mx-auto mb-16 reveal">

                <span class="text-gold uppercase tracking-[.25em] text-xs">
                    Our Direction
                </span>

                <h2 class="font-display text-4xl md:text-5xl mt-5">

                    What guides

                    <span class="gold-text">
                        our purpose
                    </span>

                </h2>

                <p class="text-gray-400 mt-5 leading-7">

                    A consistent philosophy shapes how we think about investments,
                    opportunities and the people we aim to serve.

                </p>

            </div>


            <div class="grid md:grid-cols-2 gap-8">

                <!-- MISSION -->
                <div class="glass rounded-3xl p-9 md:p-12 reveal">

                    <div class="w-14 h-14 rounded-2xl bg-gold/10 flex items-center justify-center text-gold text-2xl mb-8">
                        ◈
                    </div>

                    <h3 class="font-display text-3xl mb-5">
                        Our Mission
                    </h3>

                    <p class="text-gray-400 leading-8">

                        To promote a more informed approach to investing through
                        thoughtful market analysis, transparent communication and
                        disciplined investment principles.

                    </p>

                </div>


                <!-- VISION -->
                <div class="glass rounded-3xl p-9 md:p-12 reveal">

                    <div class="w-14 h-14 rounded-2xl bg-gold/10 flex items-center justify-center text-gold text-2xl mb-8">
                        ✧
                    </div>

                    <h3 class="font-display text-3xl mb-5">
                        Our Vision
                    </h3>

                    <p class="text-gray-400 leading-8">

                        To build a respected investment brand recognised for its
                        commitment to clarity, responsible decision-making and a
                        thoughtful perspective on evolving financial markets.

                    </p>

                </div>

            </div>

        </div>

    </section>


    <!-- =====================================
         CORE VALUES
    ====================================== -->

    <section class="py-28 px-6">

        <div class="max-w-7xl mx-auto">

            <div class="max-w-2xl mb-16 reveal">

                <span class="text-gold uppercase tracking-[.25em] text-xs">
                    What We Stand For
                </span>

                <h2 class="font-display text-4xl md:text-5xl mt-5 mb-5">

                    Principles that define

                    <span class="gold-text">
                        our approach.
                    </span>

                </h2>

                <p class="text-gray-400 leading-7">

                    The principles below are intended to guide our approach to
                    investment communication and decision-making.

                </p>

            </div>


            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">

                <!-- INTEGRITY -->
                <div class="glass rounded-3xl p-8 value-card reveal">

                    <span class="text-gold text-3xl">◈</span>

                    <h3 class="text-xl font-semibold mt-7 mb-4">
                        Integrity
                    </h3>

                    <p class="text-gray-400 text-sm leading-7">

                        We believe in honest communication, realistic expectations
                        and responsible representation of investment opportunities.

                    </p>

                </div>


                <!-- DISCIPLINE -->
                <div class="glass rounded-3xl p-8 value-card reveal">

                    <span class="text-gold text-3xl">⌖</span>

                    <h3 class="text-xl font-semibold mt-7 mb-4">
                        Discipline
                    </h3>

                    <p class="text-gray-400 text-sm leading-7">

                        A structured approach and thoughtful evaluation should
                        remain central to every investment decision.

                    </p>

                </div>


                <!-- TRANSPARENCY -->
                <div class="glass rounded-3xl p-8 value-card reveal">

                    <span class="text-gold text-3xl">✧</span>

                    <h3 class="text-xl font-semibold mt-7 mb-4">
                        Transparency
                    </h3>

                    <p class="text-gray-400 text-sm leading-7">

                        Clear information helps people better understand opportunities,
                        limitations, fees and associated risks.

                    </p>

                </div>


                <!-- LONG-TERM THINKING -->
                <div class="glass rounded-3xl p-8 value-card reveal">

                    <span class="text-gold text-3xl">◎</span>

                    <h3 class="text-xl font-semibold mt-7 mb-4">
                        Long-Term Thinking
                    </h3>

                    <p class="text-gray-400 text-sm leading-7">

                        We value considered decisions that take broader financial
                        objectives and changing market conditions into account.

                    </p>

                </div>

            </div>

        </div>

    </section>


    <!-- =====================================
         INVESTMENT PHILOSOPHY
    ====================================== -->

    <section class="py-28 px-6 bg-[#0d0d0d]">

        <div class="max-w-7xl mx-auto grid md:grid-cols-2 gap-16 items-center">

            <!-- IMAGE -->
            <div class="reveal-left">

                <img
                    src="https://images.unsplash.com/photo-1611974789855-9c2a0a7236a3?auto=format&fit=crop&w=1100&q=85"
                    alt="Financial market data and analysis"
                    class="rounded-3xl w-full h-[460px] object-cover">

            </div>


            <!-- CONTENT -->
            <div class="reveal-right">

                <span class="text-gold uppercase tracking-[.25em] text-xs">
                    Our Investment Philosophy
                </span>

                <h2 class="font-display text-4xl md:text-5xl mt-6 mb-7 leading-tight">

                    Think strategically.

                    <span class="gold-text">
                        Invest thoughtfully.
                    </span>

                </h2>

                <p class="text-gray-400 leading-8 mb-8">

                    Financial markets evolve constantly. We believe that understanding
                    market conditions, evaluating risk and defining clear objectives
                    are important parts of making informed investment decisions.

                </p>


                <div class="space-y-6">

                    <!-- ITEM 1 -->
                    <div class="flex gap-5">

                        <span class="text-gold text-xl">
                            01
                        </span>

                        <div>

                            <h4 class="font-semibold mb-2">
                                Research and Analysis
                            </h4>

                            <p class="text-gray-500 text-sm leading-6">

                                Examine market developments and evaluate available information.

                            </p>

                        </div>

                    </div>


                    <!-- ITEM 2 -->
                    <div class="flex gap-5">

                        <span class="text-gold text-xl">
                            02
                        </span>

                        <div>

                            <h4 class="font-semibold mb-2">
                                Risk Awareness
                            </h4>

                            <p class="text-gray-500 text-sm leading-6">

                                Understand that every investment involves risk, including
                                the potential loss of capital.

                            </p>

                        </div>

                    </div>


                    <!-- ITEM 3 -->
                    <div class="flex gap-5">

                        <span class="text-gold text-xl">
                            03
                        </span>

                        <div>

                            <h4 class="font-semibold mb-2">
                                Strategic Perspective
                            </h4>

                            <p class="text-gray-500 text-sm leading-6">

                                Consider investment decisions in the context of broader
                                financial objectives.

                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>


    <!-- =====================================
         CLOSING CTA
    ====================================== -->

    <section class="py-28 px-6">

        <div class="max-w-5xl mx-auto glass rounded-[2rem] p-10 md:p-16 text-center reveal">

            <span class="text-gold text-xs uppercase tracking-[.3em]">
                The Next Step
            </span>

            <h2 class="font-display text-4xl md:text-6xl mt-6 mb-7">

                Your financial future deserves

                <span class="gold-text">
                    a thoughtful approach.
                </span>

            </h2>

            <p class="text-gray-400 leading-8 max-w-2xl mx-auto mb-10">

                Explore our investment philosophy and learn more about the
                opportunities and risks associated with different financial markets.

            </p>

            <a
                href="index.html#investment-plans"
                class="gold-button inline-block px-9 py-4 rounded-full font-semibold">

                Explore Investment Plans

            </a>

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

                    <div class="space-y-3 text-gray-500 text-sm flex flex-col">

                        <a href="index.html#home" class="hover:text-gold transition">
                            Home
                        </a>

                        <a href="about-us" class="hover:text-gold transition">
                            About Us
                        </a>

                        <a href="index.html#approach" class="hover:text-gold transition">
                            Our Approach
                        </a>

                        <a href="index.html#investment-plans" class="hover:text-gold transition">
                            Investment Plans
                        </a>

                        <a href="index.html#contact" class="hover:text-gold transition">
                            Contact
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
                        volatile, and you may lose some or all of your invested capital.
                        Past performance does not guarantee future results.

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

                    menuToggle.setAttribute(
                        'aria-expanded',
                        String(!isClosed)
                    );

                    menuToggle.setAttribute(
                        'aria-label',
                        isClosed ? 'Open menu' : 'Close menu'
                    );

                    menuToggle.innerHTML = isClosed ? '☰' : '✕';

                });


                /* CLOSE MENU AFTER CLICKING A LINK */

                mobileMenu.querySelectorAll('a').forEach(function(link) {

                    link.addEventListener('click', function() {

                        mobileMenu.classList.add('hidden-menu');

                        menuToggle.setAttribute('aria-expanded', 'false');

                        menuToggle.setAttribute('aria-label', 'Open menu');

                        menuToggle.innerHTML = '☰';

                    });

                });


                /* CLOSE MENU WHEN ESCAPE IS PRESSED */

                document.addEventListener('keydown', function(event) {

                    if (event.key === 'Escape') {

                        mobileMenu.classList.add('hidden-menu');

                        menuToggle.setAttribute('aria-expanded', 'false');

                        menuToggle.setAttribute('aria-label', 'Open menu');

                        menuToggle.innerHTML = '☰';

                    }

                });

            }


            /* DYNAMIC COPYRIGHT YEAR */

            const yearElement = document.getElementById('year');

            if (yearElement) {
                yearElement.textContent = new Date().getFullYear();
            }


            /* SCROLL REVEAL ANIMATIONS */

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

                /* FALLBACK: SHOW CONTENT IF ANIMATIONS ARE UNSUPPORTED */

                revealElements.forEach(function(element) {

                    element.classList.add('visible');

                });

            }

        });
    </script>

</body>

</html>