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
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Globe Capital Assets | Structured Investment Plans</title>
    <link rel="icon" type="image/png" href="assets/img/new-logo.png" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,600;0,700;1,600&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/remixicon@4.6.0/fonts/remixicon.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        serif: ['"Cormorant Garamond"', 'Georgia', 'serif'],
                        sans: ['"Inter"', 'system-ui', 'sans-serif'],
                    },
                    colors: {
                        gold: {
                            DEFAULT: '#D6B56D',
                            bright: '#E9D49A',
                            deep: '#A8873E',
                        },
                        obsidian: {
                            DEFAULT: '#080808',
                            panel: '#0b0b0b',
                            card: '#110f0a',
                        },
                    },
                },
            },
        };
    </script>
    <style>
        html,
        body {
            background-color: #080808;
            color: #f8f5ec;
            font-family: 'Inter', system-ui, sans-serif;
        }

        .gold-text {
            background: linear-gradient(135deg, #E9D49A 0%, #D6B56D 55%, #A8873E 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }


        .plan-card {
            position: relative;
            transition: transform 0.25s ease, border-color 0.25s ease, box-shadow 0.25s ease;
        }

        .plan-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 14%;
            width: 72%;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(233, 212, 154, 0.75), transparent);
            pointer-events: none;
        }

        .plan-card:hover {
            transform: translateY(-4px);
            border-color: rgba(233, 212, 154, 0.55);
        }

        .reveal {
            opacity: 0;
            transform: translateY(18px);
            transition: opacity 0.65s ease, transform 0.65s ease;
        }

        .reveal.is-visible {
            opacity: 1;
            transform: translateY(0);
        }
    </style>
</head>

<body class="bg-[#080808] text-[#f8f5ec] antialiased selection:bg-[#D6B56D]/30 selection:text-[#E9D49A]">

    <!-- NAVBAR -->
    <?php
    include('./included/header.php');
    ?>
    <br><br>

    <!-- HERO -->
    <section id="top" class="relative pt-20 pb-20 md:pt-28 md:pb-24 bg-[#080808] overflow-hidden">
        <div class="absolute -top-24 left-1/2 -translate-x-1/2 w-[640px] h-[420px] bg-[#D6B56D]/10 blur-[140px] rounded-full pointer-events-none"></div>

        <div class="relative max-w-5xl mx-auto px-5 sm:px-8 text-center">
            <span class="inline-block px-4 py-1.5 rounded-full border border-[#D6B56D]/30 bg-[#D6B56D]/10 text-[#E9D49A] text-xs uppercase tracking-[.22em] mb-6">
                Disciplined Capital &amp; Portfolio Management
            </span>

            <h1 class="font-serif text-4xl sm:text-6xl md:text-7xl leading-[1.08] font-semibold text-[#fffaf0] mb-6">
                Structured Wealth Built on <span class="gold-text italic">Clarity &amp; Precision</span>
            </h1>

            <p class="text-gray-400 text-base sm:text-lg leading-8 max-w-2xl mx-auto mb-10">
                Globe Capital Assets provides structured portfolio tiers, clear allocation windows,
                and dedicated client desk oversight across digital reserves and global opportunities.
            </p>

            <div class="flex flex-wrap items-center justify-center gap-4">
                <a href="#investment-plans" class="gold-button px-7 py-4 rounded-full text-sm font-semibold">
                    Explore Investment Plans
                </a>
                <a href="account/" class="px-7 py-4 rounded-full border border-[#D6B56D]/45 text-[#E9D49A] text-sm font-medium hover:bg-[#D6B56D]/15 transition">
                    Access Client Account
                </a>
            </div>
        </div>
    </section>

    <!-- ABOUT SNAPSHOT -->
    <section id="about" class="py-16 md:py-20 border-y border-[#D6B56D]/15 bg-[#0a0907]">
        <div class="max-w-[1440px] mx-auto px-5 sm:px-8 lg:px-10">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="glass gold-border rounded-3xl p-6 min-w-0">
                    <p class="text-[#D6B56D] text-xs uppercase tracking-[.2em] mb-2">01 · Transparent Structure</p>
                    <h2 class="font-serif text-2xl text-[#fffaf0] mb-2">Defined Allocation Tiers</h2>
                    <p class="text-gray-400 text-sm leading-relaxed">
                        Clear minimum and maximum ranges across Basic, Standard, Silver, and Gold tiers so every allocation starts with defined parameters.
                    </p>
                </div>

                <div class="glass gold-border rounded-3xl p-6 min-w-0">
                    <p class="text-[#D6B56D] text-xs uppercase tracking-[.2em] mb-2">02 · Streamlined Settlement</p>
                    <h2 class="font-serif text-2xl text-[#fffaf0] mb-2">Scheduled Cycle Windows</h2>
                    <p class="text-gray-400 text-sm leading-relaxed">
                        Whether tracking a 24-hour cycle, a 7-day window, or a private Gold cycle, clients can monitor progress directly inside the portal.
                    </p>
                </div>

                <div class="glass gold-border rounded-3xl p-6 min-w-0">
                    <p class="text-[#D6B56D] text-xs uppercase tracking-[.2em] mb-2">03 · Dedicated Support</p>
                    <h2 class="font-serif text-2xl text-[#fffaf0] mb-2">24/7 Client Desk</h2>
                    <p class="text-gray-400 text-sm leading-relaxed">
                        Continuous assistance for deposits, withdrawals, referral tracking, and tier inquiries whenever you need guidance.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- INVESTMENT PLANS -->
    <section id="investment-plans" class="relative py-24 md:py-32 bg-[#0b0b0b] overflow-hidden">

        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-[500px] h-[500px] bg-[#D6B56D]/5 blur-[140px] rounded-full pointer-events-none"></div>

        <div class="relative max-w-[1440px] mx-auto px-5 sm:px-8 lg:px-10">

            <div class="text-center max-w-3xl mx-auto mb-16 reveal">
                <span class="text-[#D6B56D] text-xs uppercase tracking-[.25em]">Investment Opportunities</span>

                <h2 class="font-serif text-4xl md:text-6xl mt-5 mb-6">
                    Investment <span class="gold-text italic">Plans</span>
                </h2>

                <p class="text-gray-400 leading-8">
                    Explore structured portfolio tiers designed around varying
                    allocation ranges, settlement cycles, and client privileges.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-5 items-stretch">

                <!-- PLAN ONE: BASIC PLAN -->
                <div class="plan-card reveal glass rounded-3xl p-6 gold-border flex flex-col justify-between min-w-0">
                    <div class="min-w-0">
                        <div class="w-12 h-12 rounded-2xl bg-[#D6B56D]/10 flex items-center justify-center mb-5 shrink-0">
                            <span class="text-[#D6B56D] text-2xl">◇</span>
                        </div>

                        <p class="text-[#D6B56D] text-[11px] uppercase tracking-[.18em] mb-2 break-words">Tier 01 · 10% / 24 hrs</p>

                        <h3 class="font-serif text-2xl mb-3 break-words">Basic Plan</h3>

                        <p class="text-gray-400 text-sm leading-relaxed mb-6 break-words">
                            Entry-level allocation designed for short-term 24-hour settlement
                            with straightforward limits and client desk support.
                        </p>

                        <div class="border-t border-white/10 pt-5 mb-7">
                            <p class="text-white font-semibold mb-3.5 text-sm">Plan Details</p>

                            <ul class="space-y-3 text-xs sm:text-sm text-gray-300">
                                <li class="flex items-start gap-2.5 min-w-0">
                                    <span class="text-[#D6B56D] shrink-0 mt-0.5">✦</span>
                                    <span class="min-w-0 break-words">Min. Allocation: <strong class="text-white">$100</strong></span>
                                </li>
                                <li class="flex items-start gap-2.5 min-w-0">
                                    <span class="text-[#D6B56D] shrink-0 mt-0.5">✦</span>
                                    <span class="min-w-0 break-words">Max. Allocation: <strong class="text-white">$999</strong></span>
                                </li>
                                <li class="flex items-start gap-2.5 min-w-0">
                                    <span class="text-[#D6B56D] shrink-0 mt-0.5">✦</span>
                                    <span class="min-w-0 break-words">10% yield after 24 hours</span>
                                </li>
                                <li class="flex items-start gap-2.5 min-w-0">
                                    <span class="text-[#D6B56D] shrink-0 mt-0.5">✦</span>
                                    <span class="min-w-0 break-words">3% Referral Bonus · 24/7 Client Desk</span>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <a href="account/" class="block w-full text-center py-3.5 px-4 rounded-full border border-[#D6B56D]/50 text-[#E9D49A] text-sm hover:bg-[#D6B56D] hover:text-black transition mt-auto">
                        Get Started
                    </a>
                </div>


                <!-- PLAN TWO: STANDARD PLAN -->
                <div class="plan-card reveal glass rounded-3xl p-6 gold-border flex flex-col justify-between min-w-0">
                    <div class="min-w-0">
                        <div class="w-12 h-12 rounded-2xl bg-[#D6B56D]/10 flex items-center justify-center mb-5 shrink-0">
                            <span class="text-[#D6B56D] text-2xl">✧</span>
                        </div>

                        <p class="text-[#D6B56D] text-[11px] uppercase tracking-[.18em] mb-2 break-words">Tier 02 · 20% / 24 hrs</p>

                        <h3 class="font-serif text-2xl mb-3 break-words">Standard Plan</h3>

                        <p class="text-gray-400 text-sm leading-relaxed mb-6 break-words">
                            Mid-tier portfolio allocation offering a 20% yield after 24 hours
                            with dedicated account oversight and referral rewards.
                        </p>

                        <div class="border-t border-white/10 pt-5 mb-7">
                            <p class="text-white font-semibold mb-3.5 text-sm">Plan Details</p>

                            <ul class="space-y-3 text-xs sm:text-sm text-gray-300">
                                <li class="flex items-start gap-2.5 min-w-0">
                                    <span class="text-[#D6B56D] shrink-0 mt-0.5">✦</span>
                                    <span class="min-w-0 break-words">Min. Allocation: <strong class="text-white">$1,000</strong></span>
                                </li>
                                <li class="flex items-start gap-2.5 min-w-0">
                                    <span class="text-[#D6B56D] shrink-0 mt-0.5">✦</span>
                                    <span class="min-w-0 break-words">Max. Allocation: <strong class="text-white">$9,999</strong></span>
                                </li>
                                <li class="flex items-start gap-2.5 min-w-0">
                                    <span class="text-[#D6B56D] shrink-0 mt-0.5">✦</span>
                                    <span class="min-w-0 break-words">20% yield after 24 hours</span>
                                </li>
                                <li class="flex items-start gap-2.5 min-w-0">
                                    <span class="text-[#D6B56D] shrink-0 mt-0.5">✦</span>
                                    <span class="min-w-0 break-words">3% Referral Bonus · 24/7 Client Desk</span>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <a href="account/" class="block w-full text-center py-3.5 px-4 rounded-full border border-[#D6B56D]/50 text-[#E9D49A] text-sm hover:bg-[#D6B56D] hover:text-black transition mt-auto">
                        Get Started
                    </a>
                </div>


                <!-- PLAN THREE: SILVER PLAN -->
                <div class="plan-card reveal glass rounded-3xl p-6 gold-border flex flex-col justify-between min-w-0">
                    <div class="min-w-0">
                        <div class="w-12 h-12 rounded-2xl bg-[#D6B56D]/10 flex items-center justify-center mb-5 shrink-0">
                            <span class="text-[#D6B56D] text-2xl">✧</span>
                        </div>

                        <p class="text-[#D6B56D] text-[11px] uppercase tracking-[.18em] mb-2 break-words">Tier 03 · 35% / 7 days</p>

                        <h3 class="font-serif text-2xl mb-3 break-words">Silver Plan</h3>

                        <p class="text-gray-400 text-sm leading-relaxed mb-6 break-words">
                            Seven-day portfolio cycle built for higher allocations with a 35%
                            yield at cycle completion and ongoing desk support.
                        </p>

                        <div class="border-t border-white/10 pt-5 mb-7">
                            <p class="text-white font-semibold mb-3.5 text-sm">Plan Details</p>

                            <ul class="space-y-3 text-xs sm:text-sm text-gray-300">
                                <li class="flex items-start gap-2.5 min-w-0">
                                    <span class="text-[#D6B56D] shrink-0 mt-0.5">✦</span>
                                    <span class="min-w-0 break-words">Min. Allocation: <strong class="text-white">$10,000</strong></span>
                                </li>
                                <li class="flex items-start gap-2.5 min-w-0">
                                    <span class="text-[#D6B56D] shrink-0 mt-0.5">✦</span>
                                    <span class="min-w-0 break-words">Max. Allocation: <strong class="text-white">$29,999</strong></span>
                                </li>
                                <li class="flex items-start gap-2.5 min-w-0">
                                    <span class="text-[#D6B56D] shrink-0 mt-0.5">✦</span>
                                    <span class="min-w-0 break-words">35% yield after 7 days</span>
                                </li>
                                <li class="flex items-start gap-2.5 min-w-0">
                                    <span class="text-[#D6B56D] shrink-0 mt-0.5">✦</span>
                                    <span class="min-w-0 break-words">3% Referral Bonus · 24/7 Client Desk</span>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <a href="account/" class="block w-full text-center py-3.5 px-4 rounded-full border border-[#D6B56D]/50 text-[#E9D49A] text-sm hover:bg-[#D6B56D] hover:text-black transition mt-auto">
                        Get Started
                    </a>
                </div>


                <!-- PLAN FOUR: GOLD PLAN (FEATURED) -->
                <div class="plan-card reveal rounded-3xl p-6 border border-[#E9D49A]/60 bg-gradient-to-b from-[#D6B56D]/10 to-white/[.02] backdrop-blur-xl gold-glow relative flex flex-col justify-between min-w-0">

                    <div class="min-w-0">
                        <div class="flex items-center justify-between gap-2 mb-5">
                            <div class="w-12 h-12 rounded-2xl bg-[#D6B56D]/15 flex items-center justify-center shrink-0">
                                <span class="text-[#E9D49A] text-2xl">✦</span>
                            </div>
                            <span class="text-[9px] uppercase tracking-widest bg-[#E9D49A] text-black rounded-full px-2.5 py-1.5 font-bold shrink-0">
                                Private Tier
                            </span>
                        </div>

                        <p class="text-[#E9D49A] text-[11px] uppercase tracking-[.18em] mb-2 break-words">Private · 50% / Cycle</p>

                        <h3 class="font-serif text-2xl mb-3 break-words">Gold Plan</h3>

                        <p class="text-gray-400 text-sm leading-relaxed mb-6 break-words">
                            Private allocation tier from <strong class="text-white">$30,000</strong> to
                            <strong class="text-white">Unlimited</strong> with executive benefits.
                        </p>

                        <div class="border-t border-white/10 pt-5 mb-7">
                            <p class="text-white font-semibold mb-3.5 text-sm">Plan Details</p>

                            <ul class="space-y-2.5 text-xs sm:text-sm text-gray-300">
                                <li class="flex items-start gap-2.5 min-w-0">
                                    <span class="text-[#E9D49A] shrink-0 mt-0.5">✦</span>
                                    <span class="min-w-0 break-words">Min. <strong class="text-white">$30,000</strong> · Max: <strong class="text-white">Unlimited</strong></span>
                                </li>
                                <li class="flex items-start gap-2.5 min-w-0">
                                    <span class="text-[#E9D49A] shrink-0 mt-0.5">✦</span>
                                    <span class="min-w-0 break-words">Membership card required (18+)</span>
                                </li>
                                <li class="flex items-start gap-2.5 min-w-0">
                                    <span class="text-[#E9D49A] shrink-0 mt-0.5">✦</span>
                                    <span class="min-w-0 break-words">Iran investors: $1,000/mo · $500/wk bonus</span>
                                </li>
                                <li class="flex items-start gap-2.5 min-w-0">
                                    <span class="text-[#E9D49A] shrink-0 mt-0.5">✦</span>
                                    <span class="min-w-0 break-words">30-day family tour, SUV, apartment &amp; medical checkups</span>
                                </li>
                                <li class="flex items-start gap-2.5 min-w-0">
                                    <span class="text-[#E9D49A] shrink-0 mt-0.5">✦</span>
                                    <span class="min-w-0 break-words">5% Referral Bonus · 24/7 Priority Desk</span>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <a href="account/" class="gold-button block w-full text-center py-3.5 px-4 rounded-full text-sm font-semibold mt-auto">
                        Get Started
                    </a>
                </div>

            </div>

            <p class="text-xs text-gray-500 text-center leading-6 mt-12 max-w-3xl mx-auto break-words">
                These are illustrative strategy descriptions, not offers of guaranteed returns.
                Investment involves risk, including possible loss of principal. Actual products,
                eligibility, fees, terms and availability must be confirmed before publication.
            </p>

        </div>
    </section>

    <!-- FAQ SECTION -->
    <section id="faq" class="py-20 md:py-28 bg-[#080808] border-t border-[#D6B56D]/15">
        <div class="max-w-4xl mx-auto px-5 sm:px-8">
            <div class="text-center mb-12 reveal">
                <span class="text-[#D6B56D] text-xs uppercase tracking-[.25em]">Common Questions</span>
                <h2 class="font-serif text-3xl sm:text-5xl mt-4">
                    Plan <span class="gold-text italic">Overview</span>
                </h2>
            </div>

            <div class="space-y-4 reveal">
                <div class="glass gold-border rounded-2xl overflow-hidden">
                    <button type="button" class="faq-trigger w-full px-6 py-5 text-left flex items-center justify-between gap-4 font-medium text-[#fffaf0] hover:text-[#E9D49A] transition" aria-expanded="false">
                        <span>How do the Basic, Standard, Silver, and Gold tiers differ?</span>
                        <span class="faq-icon text-[#E9D49A] text-xl leading-none shrink-0">+</span>
                    </button>
                    <div class="faq-panel hidden px-6 pb-5 text-sm text-gray-400 leading-relaxed border-t border-white/10 pt-4">
                        Each tier sets distinct minimum and maximum capital allocations, cycle durations, and yield rates—ranging from Basic ($100–$999, 10% / 24 hrs) and Standard ($1,000–$9,999, 20% / 24 hrs) to Silver ($10,000–$29,999, 35% / 7 days) and the Gold Private Tier ($30,000 to Unlimited, 50% / Cycle).
                    </div>
                </div>

                <div class="glass gold-border rounded-2xl overflow-hidden">
                    <button type="button" class="faq-trigger w-full px-6 py-5 text-left flex items-center justify-between gap-4 font-medium text-[#fffaf0] hover:text-[#E9D49A] transition" aria-expanded="false">
                        <span>How do I begin after choosing a plan?</span>
                        <span class="faq-icon text-[#E9D49A] text-xl leading-none shrink-0">+</span>
                    </button>
                    <div class="faq-panel hidden px-6 pb-5 text-sm text-gray-400 leading-relaxed border-t border-white/10 pt-4">
                        Select <strong class="text-white">Get Started</strong> on your preferred tier to enter the client portal, review your allocation summary, and submit your deposit for verification.
                    </div>
                </div>
            </div>
        </div>
    </section>
    <?php
    include('./included/floating-notifications.php');
    ?>


    <!-- FOOTER -->

    <?php
    include('./included/footer.php');
    ?>


    <script>
        document.getElementById('year').textContent = new Date().getFullYear();

        // Reveal elements on scroll
        const revealItems = document.querySelectorAll('.reveal');
        if ('IntersectionObserver' in window) {
            const observer = new IntersectionObserver(
                (entries) => {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('is-visible');
                            observer.unobserve(entry.target);
                        }
                    });
                }, {
                    threshold: 0.1
                }
            );
            revealItems.forEach((el) => observer.observe(el));
        } else {
            revealItems.forEach((el) => el.classList.add('is-visible'));
        }

        // FAQ accordion toggle
        document.querySelectorAll('.faq-trigger').forEach((btn) => {
            btn.addEventListener('click', () => {
                const panel = btn.nextElementSibling;
                const icon = btn.querySelector('.faq-icon');
                const expanded = btn.getAttribute('aria-expanded') === 'true';
                btn.setAttribute('aria-expanded', String(!expanded));
                panel.classList.toggle('hidden', expanded);
                if (icon) icon.textContent = expanded ? '+' : '−';
            });
        });
    </script>
</body>

</html>