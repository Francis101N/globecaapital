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

  <title>Globe Capital Assets | Strategic Capital. Global Perspective.</title>
  <meta name="description" content="Explore Globe Capital Assets and its considered approach to investment opportunities, global markets and risk management.">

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
    * {
      box-sizing: border-box;
    }

    body {
      font-family: 'Inter', sans-serif;
      background: #080808;
      color: #fff;
      overflow-x: hidden;
    }

    html {
      scroll-behavior: smooth;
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

    .hero-slide {
      transition: opacity 1s ease-in-out;
    }

    .hero-slide.active {
      opacity: 1;
      pointer-events: auto;
    }

    .hero-slide:not(.active) {
      opacity: 0;
      pointer-events: none;
    }

    .hero-content {
      opacity: 0;
      transform: translateY(25px);
      transition: opacity .9s ease, transform .9s ease;
    }

    .hero-slide.active .hero-content {
      opacity: 1;
      transform: translateY(0);
      transition-delay: .25s;
    }

    .reveal {
      opacity: 0;
      transform: translateY(45px);
      transition: opacity .9s ease, transform .9s cubic-bezier(.2, .7, .2, 1);
    }

    .reveal-left {
      opacity: 0;
      transform: translateX(-50px);
      transition: opacity .9s ease, transform .9s ease;
    }

    .reveal-right {
      opacity: 0;
      transform: translateX(50px);
      transition: opacity .9s ease, transform .9s ease;
    }

    .reveal.active,
    .reveal-left.active,
    .reveal-right.active {
      opacity: 1;
      transform: translate(0, 0);
    }

    .plan-card {
      transition: transform .4s ease, border-color .4s ease, box-shadow .4s ease;
    }

    .plan-card:hover {
      transform: translateY(-10px);
      border-color: rgba(214, 181, 109, .7);
      box-shadow: 0 20px 60px rgba(0, 0, 0, .3);
    }

    .approach-line {
      background: linear-gradient(to bottom, #D6B56D, rgba(214, 181, 109, .05));
    }

    .gold-glow {
      box-shadow: 0 0 100px rgba(214, 181, 109, .09);
    }

    .faq-answer {
      max-height: 0;
      overflow: hidden;
      transition: max-height .4s ease;
    }

    .faq-item.open .faq-answer {
      max-height: 220px;
    }

    .faq-icon {
      transition: transform .3s ease;
    }

    .faq-item.open .faq-icon {
      transform: rotate(45deg);
    }

    .mobile-menu {
      transition: opacity .3s ease, transform .3s ease;
    }

    .mobile-menu.hidden-menu {
      opacity: 0;
      transform: translateY(-10px);
      pointer-events: none;
    }

    .slider-progress {
      height: 3px;
      width: 0%;
      background: #D6B56D;
    }


    /* TESTIMONIAL SLIDER */

    .testimonial-slide {
      opacity: 0;
      visibility: hidden;
      transform: translateX(35px);
      transition:
        opacity .7s ease,
        transform .7s ease,
        visibility .7s ease;
    }

    .testimonial-slide.active {
      opacity: 1;
      visibility: visible;
      transform: translateX(0);
      position: relative;
    }

    .testimonial-dot {
      width: 8px;
      height: 8px;
      border-radius: 50px;
      background: rgba(255, 255, 255, .25);
      transition: all .35s ease;
    }

    .testimonial-dot.active {
      width: 28px;
      background: #D6B56D;
    }

    @media (max-width: 640px) {
      #testimonial-track {
        min-height: 480px;
      }
    }

    @media (prefers-reduced-motion: reduce) {
      .testimonial-slide {
        transition: none;
        transform: none;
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
  <?php
  include('./included/header.php');
  ?>

  <!-- HERO / TWO-SLIDE BANNER -->
  <section id="home" class="relative min-h-[760px] md:min-h-[850px] overflow-hidden bg-dark">

    <!-- SLIDE 1 -->
    <div class="hero-slide active absolute inset-0">
      <div class="absolute inset-0 bg-cover bg-center scale-105"
        style="background-image:url('https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=2200&q=85')">
      </div>

      <div class="absolute inset-0 bg-gradient-to-r from-black via-black/85 to-black/35"></div>
      <div class="absolute inset-0 bg-gradient-to-t from-black via-transparent to-black/30"></div>

      <div class="relative z-10 max-w-7xl mx-auto px-6 lg:px-10 min-h-[760px] md:min-h-[850px] flex items-center">
        <div class="hero-content max-w-3xl pt-20">

          <div class="inline-flex items-center gap-2 rounded-full border border-gold/40 bg-white/5 backdrop-blur-xl px-5 py-3 mb-8">
            <span class="w-2 h-2 rounded-full bg-gold"></span>
            <span class="text-gold text-[10px] md:text-xs uppercase tracking-[.25em]">
              Strategic Capital. Global Perspective.
            </span>
          </div>

          <h1 class="font-serif text-5xl md:text-7xl lg:text-[88px] leading-[1.08] text-white mb-8">
            Capital with a
            <span class="gold-text italic">global</span>
            perspective.
          </h1>

          <p class="text-gray-300 text-base md:text-lg leading-8 max-w-2xl mb-10">
            Explore a considered approach to investing, built around research,
            disciplined decision-making and a long-term view of global markets.
          </p>

          <div class="flex flex-wrap gap-4">
            <a href="#contact" class="gold-button rounded-full px-8 py-4 font-semibold text-sm">
              Speak With Our Team
            </a>
            <a href="#approach" class="outline-button rounded-full px-8 py-4 text-white text-sm">
              Discover Our Approach
            </a>
          </div>

          <div class="mt-16 flex items-center gap-10 border-t border-white/15 pt-7 max-w-xl">
            <div>
              <p class="text-gold font-serif text-2xl">01</p>
              <p class="text-gray-400 text-xs mt-1">Strategic Thinking</p>
            </div>
            <div>
              <p class="text-gold font-serif text-2xl">02</p>
              <p class="text-gray-400 text-xs mt-1">Risk Awareness</p>
            </div>
            <div>
              <p class="text-gold font-serif text-2xl">03</p>
              <p class="text-gray-400 text-xs mt-1">Global Perspective</p>
            </div>
          </div>
        </div>
      </div>
    </div>


    <!-- SLIDE 2 -->
    <div class="hero-slide absolute inset-0">
      <div class="absolute inset-0 bg-cover bg-center scale-105"
        style="background-image:url('https://images.unsplash.com/photo-1480714378408-67cf0d13bc1b?auto=format&fit=crop&w=2200&q=85')">
      </div>

      <div class="absolute inset-0 bg-gradient-to-r from-black via-black/85 to-black/30"></div>
      <div class="absolute inset-0 bg-gradient-to-t from-black via-transparent to-black/30"></div>

      <div class="relative z-10 max-w-7xl mx-auto px-6 lg:px-10 min-h-[760px] md:min-h-[850px] flex items-center">
        <div class="hero-content max-w-3xl pt-20">

          <div class="inline-flex items-center gap-2 rounded-full border border-gold/40 bg-white/5 backdrop-blur-xl px-5 py-3 mb-8">
            <span class="w-2 h-2 rounded-full bg-gold"></span>
            <span class="text-gold text-[10px] md:text-xs uppercase tracking-[.25em]">
              Clarity. Discipline. Perspective.
            </span>
          </div>

          <h2 class="font-serif text-5xl md:text-7xl lg:text-[88px] leading-[1.08] text-white mb-8">
            Build your future
            <span class="gold-text italic">with purpose.</span>
          </h2>

          <p class="text-gray-300 text-base md:text-lg leading-8 max-w-2xl mb-10">
            Evaluate investment opportunities through a structured framework
            focused on understanding risk, assessing markets and making informed decisions.
          </p>

          <div class="flex flex-wrap gap-4">
            <a href="#investment-plans" class="gold-button rounded-full px-8 py-4 font-semibold text-sm">
              Explore Investment Plans
            </a>
            <a href="#about" class="outline-button rounded-full px-8 py-4 text-white text-sm">
              About Globe Capital
            </a>
          </div>

          <div class="mt-16 border-t border-white/15 pt-7 max-w-xl">
            <p class="font-serif text-2xl md:text-3xl text-white italic">
              "A thoughtful approach to every opportunity."
            </p>
            <p class="text-gray-400 text-xs mt-3 tracking-widest uppercase">
              The Globe Capital Philosophy
            </p>
          </div>
        </div>
      </div>
    </div>


    <!-- SLIDER CONTROLS -->
    <div class="absolute z-20 bottom-10 left-0 right-0">
      <div class="max-w-7xl mx-auto px-6 lg:px-10 flex items-center justify-between">

        <div class="flex items-center gap-3">
          <button class="hero-dot w-10 h-1.5 rounded-full bg-gold transition-all" data-index="0" aria-label="Go to slide 1"></button>
          <button class="hero-dot w-5 h-1.5 rounded-full bg-white/40 transition-all" data-index="1" aria-label="Go to slide 2"></button>
        </div>

        <div class="flex gap-3">
          <button id="hero-prev" class="w-12 h-12 rounded-full border border-white/30 text-white hover:bg-gold hover:text-black transition" aria-label="Previous slide">
            &#8592;
          </button>
          <button id="hero-next" class="w-12 h-12 rounded-full border border-white/30 text-white hover:bg-gold hover:text-black transition" aria-label="Next slide">
            &#8594;
          </button>
        </div>
      </div>
    </div>

    <div class="absolute bottom-0 left-0 w-full h-[3px] bg-white/10 z-30">
      <div id="slider-progress" class="slider-progress"></div>
    </div>

  </section>


  <!-- ABOUT -->
  <section id="about" class="py-24 md:py-32 bg-[#0b0b0b]">
    <div class="max-w-7xl mx-auto px-6 lg:px-10 grid lg:grid-cols-2 gap-16 items-center">

      <div class="reveal-left relative">
        <div class="relative rounded-[30px] overflow-hidden">
          <img
            src="https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=1100&q=85"
            alt="Modern global business architecture"
            class="w-full h-[430px] md:h-[550px] object-cover">

          <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent"></div>

          <div class="absolute bottom-7 left-7 right-7 glass rounded-2xl p-6">
            <p class="text-gold text-xs uppercase tracking-[.25em] mb-2">Our Perspective</p>
            <p class="font-serif text-2xl text-white">Thoughtful decisions. Long-term vision.</p>
          </div>
        </div>

        <div class="absolute -top-5 -right-5 w-32 h-32 border border-gold/30 rounded-full -z-0"></div>
      </div>

      <div class="reveal-right">
        <span class="text-gold text-xs uppercase tracking-[.25em]">Who We Are</span>

        <h2 class="font-serif text-4xl md:text-6xl leading-tight mt-5 mb-7">
          A different perspective on
          <span class="gold-text italic">capital.</span>
        </h2>

        <p class="text-gray-400 leading-8 mb-6">
          Globe Capital Assets is presented around a simple philosophy:
          investment decisions should be approached with clarity, discipline
          and a strong understanding of risk.
        </p>

        <p class="text-gray-400 leading-8 mb-9">
          We believe that understanding markets, evaluating opportunities
          and maintaining a long-term perspective are essential parts of
          a considered investment process.
        </p>

        <a href="#services" class="inline-flex items-center gap-3 text-gold text-sm font-semibold group">
          Explore Our Services
          <span class="group-hover:translate-x-2 transition-transform">→</span>
        </a>
      </div>
    </div>
  </section>


  <!-- WHY CHOOSE US -->
  <section class="py-24 bg-dark relative overflow-hidden">
    <div class="absolute top-20 right-0 w-96 h-96 bg-gold/5 blur-[130px] rounded-full"></div>

    <div class="relative max-w-7xl mx-auto px-6 lg:px-10">
      <div class="text-center max-w-3xl mx-auto mb-16 reveal">
        <span class="text-gold text-xs uppercase tracking-[.25em]">Our Principles</span>
        <h2 class="font-serif text-4xl md:text-6xl mt-5 mb-6">
          Why <span class="gold-text italic">Choose Us</span>
        </h2>
        <p class="text-gray-400 leading-8">
          A thoughtful investment philosophy begins with the right principles.
        </p>
      </div>

      <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-5">

        <div class="glass rounded-3xl p-8 reveal">
          <div class="text-gold text-3xl mb-7">✧</div>
          <h3 class="font-serif text-2xl mb-4">Strategic Thinking</h3>
          <p class="text-gray-400 text-sm leading-7">
            A structured way of evaluating opportunities and making considered decisions.
          </p>
        </div>

        <div class="glass rounded-3xl p-8 reveal">
          <div class="text-gold text-3xl mb-7">◇</div>
          <h3 class="font-serif text-2xl mb-4">Risk Awareness</h3>
          <p class="text-gray-400 text-sm leading-7">
            Understanding market uncertainty and the potential downside of investment decisions.
          </p>
        </div>

        <div class="glass rounded-3xl p-8 reveal">
          <div class="text-gold text-3xl mb-7">◎</div>
          <h3 class="font-serif text-2xl mb-4">Transparency</h3>
          <p class="text-gray-400 text-sm leading-7">
            Clear communication around investment considerations, risks and expectations.
          </p>
        </div>

        <div class="glass rounded-3xl p-8 reveal">
          <div class="text-gold text-3xl mb-7">⌘</div>
          <h3 class="font-serif text-2xl mb-4">Long-Term Vision</h3>
          <p class="text-gray-400 text-sm leading-7">
            Looking beyond short-term market movements when evaluating opportunities.
          </p>
        </div>

      </div>
    </div>
  </section>


  <!-- SERVICES -->
  <section id="services" class="py-24 md:py-32 bg-[#0b0b0b]">
    <div class="max-w-7xl mx-auto px-6 lg:px-10">

      <div class="flex flex-col md:flex-row md:items-end justify-between gap-8 mb-16 reveal">
        <div>
          <span class="text-gold text-xs uppercase tracking-[.25em]">What We Do</span>
          <h2 class="font-serif text-4xl md:text-6xl mt-5">
            Our <span class="gold-text italic">Services</span>
          </h2>
        </div>

        <p class="text-gray-400 max-w-md leading-8">
          Explore a range of investment-related areas through a disciplined,
          research-oriented and risk-conscious perspective.
        </p>
      </div>

      <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">

        <div class="reveal rounded-3xl overflow-hidden relative min-h-[360px] group">
          <img src="https://images.unsplash.com/photo-1611974789855-9c2a0a7236a3?auto=format&fit=crop&w=900&q=85"
            alt="Financial market data" class="absolute inset-0 w-full h-full object-cover group-hover:scale-110 transition duration-700">
          <div class="absolute inset-0 bg-gradient-to-t from-black via-black/60 to-transparent"></div>
          <div class="absolute bottom-0 p-8">
            <span class="text-gold text-xs tracking-[.2em] uppercase">01</span>
            <h3 class="font-serif text-3xl mt-3 mb-3">Market Analysis</h3>
            <p class="text-gray-300 text-sm leading-7">
              Evaluating market movements, financial developments and emerging trends.
            </p>
          </div>
        </div>

        <div class="reveal rounded-3xl overflow-hidden relative min-h-[360px] group">
          <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=900&q=85"
            alt="Financial analytics" class="absolute inset-0 w-full h-full object-cover group-hover:scale-110 transition duration-700">
          <div class="absolute inset-0 bg-gradient-to-t from-black via-black/60 to-transparent"></div>
          <div class="absolute bottom-0 p-8">
            <span class="text-gold text-xs tracking-[.2em] uppercase">02</span>
            <h3 class="font-serif text-3xl mt-3 mb-3">Portfolio Strategy</h3>
            <p class="text-gray-300 text-sm leading-7">
              Considering portfolio structure, diversification and investment objectives.
            </p>
          </div>
        </div>

        <div class="reveal rounded-3xl overflow-hidden relative min-h-[360px] group">
          <img src="https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=900&q=85"
            alt="Global financial environment" class="absolute inset-0 w-full h-full object-cover group-hover:scale-110 transition duration-700">
          <div class="absolute inset-0 bg-gradient-to-t from-black via-black/60 to-transparent"></div>
          <div class="absolute bottom-0 p-8">
            <span class="text-gold text-xs tracking-[.2em] uppercase">03</span>
            <h3 class="font-serif text-3xl mt-3 mb-3">Global Opportunities</h3>
            <p class="text-gray-300 text-sm leading-7">
              Assessing opportunities across changing global financial markets.
            </p>
          </div>
        </div>

      </div>
    </div>
  </section>


  <!-- OUR APPROACH -->
  <section id="approach" class="py-24 md:py-32 bg-dark relative overflow-hidden">
    <div class="absolute left-0 top-1/2 -translate-y-1/2 w-96 h-96 bg-gold/5 blur-[130px] rounded-full pointer-events-none"></div>

    <div class="relative max-w-7xl mx-auto px-6 lg:px-10">

      <div class="text-center max-w-3xl mx-auto mb-20 reveal">
        <!-- <span class="text-gold text-xs uppercase tracking-[.25em]">Our Methodology</span> -->
        <h2 class="font-serif text-4xl md:text-6xl mt-5 mb-6">
          Our <span class="gold-text italic">Approach</span>
        </h2>
        <p class="text-gray-400 leading-8">
          A structured process for understanding opportunities and evaluating
          the risks associated with investment decisions.
        </p>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-3 gap-10 items-stretch">

        <div class="reveal relative min-w-0">
          <div class="flex items-center gap-4 mb-7">
            <div class="w-14 h-14 rounded-full border border-gold/50 flex items-center justify-center text-gold font-serif text-xl shrink-0">01</div>
            <div class="h-px bg-gold/30 flex-1"></div>
          </div>
          <h3 class="font-serif text-2xl mb-4 break-words">Establish Your Profile</h3>
          <p class="text-gray-400 text-sm leading-7 break-words">
            Complete a streamlined registration in minutes to gain immediate access to your unified portfolio and account management dashboard.
          </p>
        </div>

        <div class="reveal relative min-w-0">
          <div class="flex items-center gap-4 mb-7">
            <div class="w-14 h-14 rounded-full border border-gold/50 flex items-center justify-center text-gold font-serif text-xl shrink-0">02</div>
            <div class="h-px bg-gold/30 flex-1"></div>
          </div>
          <h3 class="font-serif text-2xl mb-4 break-words">Allocate Capital</h3>
          <p class="text-gray-400 text-sm leading-7 break-words">
            Select an allocation mandate aligned with your financial objectives and fund your custody account securely across supported digital reserves.
          </p>
        </div>

        <div class="reveal relative min-w-0">
          <div class="flex items-center gap-4 mb-7">
            <div class="w-14 h-14 rounded-full border border-gold/50 flex items-center justify-center text-gold font-serif text-xl shrink-0">03</div>
            <div class="h-px bg-gold/30 flex-1"></div>
          </div>
          <h3 class="font-serif text-2xl mb-4 break-words">Monitor &amp; Settle</h3>
          <p class="text-gray-400 text-sm leading-7 break-words">
            Track performance metrics in real time as your portfolio matures, with seamless settlement and liquidity access whenever you require it.
          </p>
        </div>

      </div>
    </div>
  </section>

  <!-- INVESTMENT PLANS -->
  <section id="investment-plans" class="relative py-24 md:py-32 bg-[#0b0b0b] overflow-hidden">

    <div class="absolute top-0 left-1/2 -translate-x-1/2 w-[500px] h-[500px] bg-gold/5 blur-[140px] rounded-full pointer-events-none"></div>

    <div class="relative max-w-[1440px] mx-auto px-5 sm:px-8 lg:px-10">

      <div class="text-center max-w-3xl mx-auto mb-16 reveal">
        <span class="text-gold text-xs uppercase tracking-[.25em]">Investment Opportunities</span>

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
            <div class="w-12 h-12 rounded-2xl bg-gold/10 flex items-center justify-center mb-5 shrink-0">
              <span class="text-gold text-2xl">◇</span>
            </div>

            <p class="text-gold text-[11px] uppercase tracking-[.18em] mb-2 break-words">Tier 01 · 10% / 24 hrs</p>

            <h3 class="font-serif text-2xl mb-3 break-words">Basic Plan</h3>

            <p class="text-gray-400 text-sm leading-relaxed mb-6 break-words">
              Entry-level allocation designed for short-term 24-hour settlement
              with straightforward limits and client desk support.
            </p>

            <div class="border-t border-white/10 pt-5 mb-7">
              <p class="text-white font-semibold mb-3.5 text-sm">Plan Details</p>

              <ul class="space-y-3 text-xs sm:text-sm text-gray-300">
                <li class="flex items-start gap-2.5 min-w-0">
                  <span class="text-gold shrink-0 mt-0.5">✦</span>
                  <span class="min-w-0 break-words">Min. Allocation: <strong class="text-white">$100</strong></span>
                </li>
                <li class="flex items-start gap-2.5 min-w-0">
                  <span class="text-gold shrink-0 mt-0.5">✦</span>
                  <span class="min-w-0 break-words">Max. Allocation: <strong class="text-white">$999</strong></span>
                </li>
                <li class="flex items-start gap-2.5 min-w-0">
                  <span class="text-gold shrink-0 mt-0.5">✦</span>
                  <span class="min-w-0 break-words">10% yield after 24 hours</span>
                </li>
                <li class="flex items-start gap-2.5 min-w-0">
                  <span class="text-gold shrink-0 mt-0.5">✦</span>
                  <span class="min-w-0 break-words">3% Referral Bonus · 24/7 Client Desk</span>
                </li>
              </ul>
            </div>
          </div>

          <a href="account/" class="block w-full text-center py-3.5 px-4 rounded-full border border-gold/50 text-gold text-sm hover:bg-gold hover:text-black transition mt-auto">
            Get Started
          </a>
        </div>


        <!-- PLAN TWO: STANDARD PLAN -->
        <div class="plan-card reveal glass rounded-3xl p-6 gold-border flex flex-col justify-between min-w-0">
          <div class="min-w-0">
            <div class="w-12 h-12 rounded-2xl bg-gold/10 flex items-center justify-center mb-5 shrink-0">
              <span class="text-gold text-2xl">✧</span>
            </div>

            <p class="text-gold text-[11px] uppercase tracking-[.18em] mb-2 break-words">Tier 02 · 20% / 24 hrs</p>

            <h3 class="font-serif text-2xl mb-3 break-words">Standard Plan</h3>

            <p class="text-gray-400 text-sm leading-relaxed mb-6 break-words">
              Mid-tier portfolio allocation offering a 20% yield after 24 hours
              with dedicated account oversight and referral rewards.
            </p>

            <div class="border-t border-white/10 pt-5 mb-7">
              <p class="text-white font-semibold mb-3.5 text-sm">Plan Details</p>

              <ul class="space-y-3 text-xs sm:text-sm text-gray-300">
                <li class="flex items-start gap-2.5 min-w-0">
                  <span class="text-gold shrink-0 mt-0.5">✦</span>
                  <span class="min-w-0 break-words">Min. Allocation: <strong class="text-white">$1,000</strong></span>
                </li>
                <li class="flex items-start gap-2.5 min-w-0">
                  <span class="text-gold shrink-0 mt-0.5">✦</span>
                  <span class="min-w-0 break-words">Max. Allocation: <strong class="text-white">$9,999</strong></span>
                </li>
                <li class="flex items-start gap-2.5 min-w-0">
                  <span class="text-gold shrink-0 mt-0.5">✦</span>
                  <span class="min-w-0 break-words">20% yield after 24 hours</span>
                </li>
                <li class="flex items-start gap-2.5 min-w-0">
                  <span class="text-gold shrink-0 mt-0.5">✦</span>
                  <span class="min-w-0 break-words">3% Referral Bonus · 24/7 Client Desk</span>
                </li>
              </ul>
            </div>
          </div>

          <a href="account/" class="block w-full text-center py-3.5 px-4 rounded-full border border-gold/50 text-gold text-sm hover:bg-gold hover:text-black transition mt-auto">
            Get Started
          </a>
        </div>


        <!-- PLAN THREE: SILVER PLAN -->
        <div class="plan-card reveal glass rounded-3xl p-6 gold-border flex flex-col justify-between min-w-0">
          <div class="min-w-0">
            <div class="w-12 h-12 rounded-2xl bg-gold/10 flex items-center justify-center mb-5 shrink-0">
              <span class="text-gold text-2xl">✧</span>
            </div>

            <p class="text-gold text-[11px] uppercase tracking-[.18em] mb-2 break-words">Tier 03 · 35% / 7 days</p>

            <h3 class="font-serif text-2xl mb-3 break-words">Silver Plan</h3>

            <p class="text-gray-400 text-sm leading-relaxed mb-6 break-words">
              Seven-day portfolio cycle built for higher allocations with a 35%
              yield at cycle completion and ongoing desk support.
            </p>

            <div class="border-t border-white/10 pt-5 mb-7">
              <p class="text-white font-semibold mb-3.5 text-sm">Plan Details</p>

              <ul class="space-y-3 text-xs sm:text-sm text-gray-300">
                <li class="flex items-start gap-2.5 min-w-0">
                  <span class="text-gold shrink-0 mt-0.5">✦</span>
                  <span class="min-w-0 break-words">Min. Allocation: <strong class="text-white">$10,000</strong></span>
                </li>
                <li class="flex items-start gap-2.5 min-w-0">
                  <span class="text-gold shrink-0 mt-0.5">✦</span>
                  <span class="min-w-0 break-words">Max. Allocation: <strong class="text-white">$29,999</strong></span>
                </li>
                <li class="flex items-start gap-2.5 min-w-0">
                  <span class="text-gold shrink-0 mt-0.5">✦</span>
                  <span class="min-w-0 break-words">35% yield after 7 days</span>
                </li>
                <li class="flex items-start gap-2.5 min-w-0">
                  <span class="text-gold shrink-0 mt-0.5">✦</span>
                  <span class="min-w-0 break-words">3% Referral Bonus · 24/7 Client Desk</span>
                </li>
              </ul>
            </div>
          </div>

          <a href="account/" class="block w-full text-center py-3.5 px-4 rounded-full border border-gold/50 text-gold text-sm hover:bg-gold hover:text-black transition mt-auto">
            Get Started
          </a>
        </div>


        <!-- PLAN FOUR: GOLD PLAN (FEATURED) -->
        <div class="plan-card reveal rounded-3xl p-6 border border-gold/60 bg-gradient-to-b from-gold/10 to-white/[.02] backdrop-blur-xl gold-glow relative flex flex-col justify-between min-w-0">

          <div class="min-w-0">
            <div class="flex items-center justify-between gap-2 mb-5">
              <div class="w-12 h-12 rounded-2xl bg-gold/15 flex items-center justify-center shrink-0">
                <span class="text-gold text-2xl">✦</span>
              </div>
              <span class="text-[9px] uppercase tracking-widest bg-gold text-black rounded-full px-2.5 py-1.5 font-bold shrink-0">
                Private Tier
              </span>
            </div>

            <p class="text-gold text-[11px] uppercase tracking-[.18em] mb-2 break-words">Private · 50% / Cycle</p>

            <h3 class="font-serif text-2xl mb-3 break-words">Gold Plan</h3>

            <p class="text-gray-400 text-sm leading-relaxed mb-6 break-words">
              Private allocation tier from <strong class="text-white">$30,000</strong> to
              <strong class="text-white">Unlimited</strong> with executive benefits.
            </p>

            <div class="border-t border-white/10 pt-5 mb-7">
              <p class="text-white font-semibold mb-3.5 text-sm">Plan Details</p>

              <ul class="space-y-2.5 text-xs sm:text-sm text-gray-300">
                <li class="flex items-start gap-2.5 min-w-0">
                  <span class="text-gold shrink-0 mt-0.5">✦</span>
                  <span class="min-w-0 break-words">Min. <strong class="text-white">$30,000</strong> · Max: <strong class="text-white">Unlimited</strong></span>
                </li>
                <li class="flex items-start gap-2.5 min-w-0">
                  <span class="text-gold shrink-0 mt-0.5">✦</span>
                  <span class="min-w-0 break-words">Membership card required (18+)</span>
                </li>
                <li class="flex items-start gap-2.5 min-w-0">
                  <span class="text-gold shrink-0 mt-0.5">✦</span>
                  <span class="min-w-0 break-words">Iran investors: $1,000/mo · $500/wk bonus</span>
                </li>
                <li class="flex items-start gap-2.5 min-w-0">
                  <span class="text-gold shrink-0 mt-0.5">✦</span>
                  <span class="min-w-0 break-words">30-day family tour, SUV, apartment &amp; medical checkups</span>
                </li>
                <li class="flex items-start gap-2.5 min-w-0">
                  <span class="text-gold shrink-0 mt-0.5">✦</span>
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

      <!-- <p class="text-xs text-gray-500 text-center leading-6 mt-12 max-w-3xl mx-auto break-words">
        These are illustrative strategy descriptions, not offers of guaranteed returns.
        Investment involves risk, including possible loss of principal. Actual products,
        eligibility, fees, terms and availability must be confirmed before publication.
      </p> -->

    </div>
  </section>

  <section id="mining-hardware" class="py-20 md:py-28 bg-[#080808] text-[#f8f5ec]">
    <div class="max-w-6xl mx-auto px-6">

      <!-- Section Header -->
      <div class="text-center max-w-2xl mx-auto mb-14">
        <span class="text-xs uppercase tracking-[0.25em] text-[#E9D49A]">Hardware Allocation</span>
        <h2 class="font-serif text-3xl md:text-5xl mt-3 text-[#fffaf0]">
          Mining <span class="italic text-[#E9D49A]">Equipment</span>
        </h2>
        <p class="text-sm text-[#b6ad99] mt-3 leading-7">
          Select a dedicated mining unit to power your portfolio—every allocation is structured to generate profits based on the hardware and plan you choose.
        </p>
      </div>

      <!-- 2x2 Hardware Grid -->
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

        <!-- 1. BITMAIN MINER -->
        <article class="gca-miner-card flex flex-col justify-between rounded-2xl p-6">
          <div>
            <div class="gca-miner-media rounded-xl overflow-hidden mb-5 flex items-center justify-center h-60 p-3">
              <img src="./assets/img/bitmain.jpg" alt="Bitmain Miner" class="max-w-full max-h-full w-auto h-auto object-contain rounded-lg">
            </div>
            <h3 class="text-center text-base md:text-lg font-bold tracking-wider uppercase text-[#fffaf0]">
              BITMAIN MINER
            </h3>
            <p class="text-center text-xs md:text-sm text-[#b6ad99] mt-3 leading-6">
              Bitmain miners have different power consumption levels, typically measured in watts (W). The power consumption varies depending on the model and the efficiency of the mining chips used.
            </p>
          </div>
          <div class="text-center mt-6">
            <div class="text-sm font-bold tracking-wider uppercase text-[#E9D49A] mb-3">
              PRICE: $7500
            </div>
            <button type="button"
              onclick="openMinerModal('BITMAIN MINER', 7500)"
              class="gca-buy-btn inline-flex items-center justify-center px-6 py-2 text-xs font-bold uppercase tracking-widest rounded-md">
              BUY
            </button>
          </div>
        </article>

        <!-- 2. GPU MINER -->
        <article class="gca-miner-card flex flex-col justify-between rounded-2xl p-6">
          <div>
            <div class="gca-miner-media rounded-xl overflow-hidden mb-5 flex items-center justify-center h-60 p-3">
              <img src="./assets/img/Gpu-miner.jpeg" alt="GPU Miner" class="max-w-full max-h-full w-auto h-auto object-contain rounded-lg">
            </div>
            <h3 class="text-center text-base md:text-lg font-bold tracking-wider uppercase text-[#fffaf0]">
              GPU MINER
            </h3>
            <p class="text-center text-xs md:text-sm text-[#b6ad99] mt-3 leading-6">
              GPU miners are equipped with multiple high-performance GPUs that are specifically designed for parallel processing and optimized for mining cryptocurrencies.
            </p>
          </div>
          <div class="text-center mt-6">
            <div class="text-sm font-bold tracking-wider uppercase text-[#E9D49A] mb-3">
              PRICE: $5750
            </div>
            <button type="button"
              onclick="openMinerModal('GPU MINER', 5750)"
              class="gca-buy-btn inline-flex items-center justify-center px-6 py-2 text-xs font-bold uppercase tracking-widest rounded-md">
              BUY
            </button>
          </div>
        </article>

        <!-- 3. AVALON MINER -->
        <article class="gca-miner-card flex flex-col justify-between rounded-2xl p-6">
          <div>
            <div class="gca-miner-media rounded-xl overflow-hidden mb-5 flex items-center justify-center h-60 p-3">
              <img src="./assets/img/avalon-miner.jpg" alt="Avalon Miner" class="max-w-full max-h-full w-auto h-auto object-contain rounded-lg">
            </div>
            <h3 class="text-center text-base md:text-lg font-bold tracking-wider uppercase text-[#fffaf0]">
              AVALON MINER
            </h3>
            <p class="text-center text-xs md:text-sm text-[#b6ad99] mt-3 leading-6">
              Avalon miners are designed to mine specific cryptocurrencies based on their supported mining algorithms. They primarily focus on SHA-256 algorithm for Bitcoin mining, but there are also models available for other algorithms like Ethash or Scrypt.
            </p>
          </div>
          <div class="text-center mt-6">
            <div class="text-sm font-bold tracking-wider uppercase text-[#E9D49A] mb-3">
              PRICE: $9000
            </div>
            <button type="button"
              onclick="openMinerModal('AVALON MINER', 9000)"
              class="gca-buy-btn inline-flex items-center justify-center px-6 py-2 text-xs font-bold uppercase tracking-widest rounded-md">
              BUY
            </button>
          </div>
        </article>

        <!-- 4. ANT MINER -->
        <article class="gca-miner-card flex flex-col justify-between rounded-2xl p-6">
          <div>
            <div class="gca-miner-media rounded-xl overflow-hidden mb-5 flex items-center justify-center h-60 p-3">
              <img src="./assets/img/antminerr.jpg" alt="Ant Miner" class="max-w-full max-h-full w-auto h-auto object-contain rounded-lg">
            </div>
            <h3 class="text-center text-base md:text-lg font-bold tracking-wider uppercase text-[#fffaf0]">
              ANT MINER
            </h3>
            <p class="text-center text-xs md:text-sm text-[#b6ad99] mt-3 leading-6">
              Antminer models typically have a high hashrate, ranging from a few terahashes per second (TH/s) to several petahashes per second (PH/s). The hashrate determines the mining power and efficiency of the device.
            </p>
          </div>
          <div class="text-center mt-6">
            <div class="text-sm font-bold tracking-wider uppercase text-[#E9D49A] mb-3">
              PRICE: $6500
            </div>
            <button type="button"
              onclick="openMinerModal('ANT MINER', 6500)"
              class="gca-buy-btn inline-flex items-center justify-center px-6 py-2 text-xs font-bold uppercase tracking-widest rounded-md">
              BUY
            </button>
          </div>
        </article>

      </div>
    </div>
  </section>

  <!-- Order Modal -->
  <div id="gcaMinerModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/80 backdrop-blur-sm p-4">
    <div class="gca-miner-card w-full max-w-md rounded-2xl p-6 relative">
      <button type="button" onclick="closeMinerModal()" aria-label="Close"
        class="absolute top-4 right-4 text-[#b6ad99] hover:text-[#E9D49A] text-xl leading-none">
        &times;
      </button>
      <span class="text-[11px] uppercase tracking-[0.2em] text-[#E9D49A]">Hardware Order</span>
      <h4 id="gcaModalTitle" class="text-lg font-bold uppercase text-[#fffaf0] mt-1"></h4>
      <p id="gcaModalPrice" class="text-sm font-semibold text-[#E9D49A] mt-1 mb-5"></p>

      <form action="proc_buy_miner.php" method="POST" class="space-y-4">
        <input type="hidden" id="gcaMinerNameInput" name="miner_name">
        <input type="hidden" id="gcaMinerPriceInput" name="miner_price">
        <input type="hidden" id="gcaWalletAddressInput" name="wallet_address" value="bc1qrzdnsecuv6j5yxapf2d879rt05hd52zltghc8n">

        <div>
          <label class="block text-xs font-semibold text-[#e9dfc8] mb-1">Quantity</label>
          <input type="number" id="gcaQuantityInput" name="quantity" min="1" value="1" required
            class="w-full rounded-xl bg-[#080808]/90 border border-[#D6B56D]/30 px-3.5 py-2 text-sm text-[#fffaf0] focus:outline-none focus:border-[#E9D49A]" readonly>
        </div>

        <div>
          <label for="gcaPaymentCurrency" class="block text-xs font-semibold text-[#e9dfc8] mb-1">Payment Currency</label>
          <select id="gcaPaymentCurrency" name="payment_method" onchange="updateMinerWalletAddress()" required
            class="w-full rounded-xl bg-[#080808]/90 border border-[#D6B56D]/30 px-3.5 py-2 text-sm text-[#fffaf0] focus:outline-none focus:border-[#E9D49A]">
            <option value="Bitcoin">Bitcoin (BTC)</option>
            <option value="USDT">USDT (Tether)</option>
            <option value="Ethereum">Ethereum (ETH)</option>
          </select>
        </div>

        <!-- Dynamic Crypto Payment Address Box -->
        <div id="gcaWalletBox" class="rounded-xl p-3.5 bg-[#090806]/90 border border-[#D6B56D]/30 space-y-2">
          <div class="flex items-center justify-between gap-2">
            <span id="gcaWalletLabel" class="text-[11px] font-bold uppercase tracking-wider text-[#E9D49A]">
              Bitcoin (BTC) Payment Address
            </span>
            <button type="button" id="gcaCopyWalletBtn" onclick="copyMinerWalletAddress()"
              class="px-2.5 py-1 text-[11px] font-bold uppercase tracking-wider rounded-md bg-[#E9D49A]/15 text-[#E9D49A] border border-[#D6B56D]/40 hover:bg-[#E9D49A]/25 transition">
              Copy Address
            </button>
          </div>
          <div id="gcaWalletAddressText"
            class="font-mono text-xs text-[#fffaf0] bg-black/60 border border-[#D6B56D]/20 rounded-lg px-3 py-2 break-all select-all">
            bc1qrzdnsecuv6j5yxapf2d879rt05hd52zltghc8n
          </div>
          <p id="gcaWalletHelper" class="text-[11px] text-[#b6ad99] leading-5">
            Copy and send your payment to this Bitcoin (BTC) address, then click Confirm Order to log your hardware allocation.
          </p>
        </div>

        <div class="flex items-center justify-end gap-3 pt-2">
          <button type="button" onclick="closeMinerModal()"
            class="px-4 py-2 text-xs font-semibold rounded-lg border border-[#D6B56D]/30 text-[#e9dfc8] hover:bg-[#D6B56D]/10">
            Cancel
          </button>
          <button type="submit" class="gca-buy-btn px-5 py-2 text-xs font-bold uppercase tracking-wider rounded-lg">
            Confirm Order
          </button>
        </div>
      </form>
    </div>
  </div>

  <style>
    .gca-miner-card {
      position: relative;
      background: linear-gradient(145deg, rgba(25, 22, 15, 0.92), rgba(12, 12, 11, 0.96));
      border: 1px solid rgba(214, 181, 109, 0.26);
      box-shadow: 0 20px 45px rgba(0, 0, 0, 0.65), inset 0 1px 0 rgba(255, 232, 180, 0.08);
      transition: transform 0.25s ease, border-color 0.25s ease, box-shadow 0.25s ease;
    }

    .gca-miner-card::before {
      content: "";
      position: absolute;
      top: 0;
      left: 16%;
      width: 68%;
      height: 1px;
      background: linear-gradient(90deg, transparent, rgba(233, 212, 154, 0.7), transparent);
      pointer-events: none;
    }

    .gca-miner-card:hover {
      transform: translateY(-4px);
      border-color: rgba(233, 212, 154, 0.55);
      box-shadow: 0 24px 55px rgba(0, 0, 0, 0.75), 0 0 24px rgba(214, 181, 109, 0.14);
    }

    .gca-miner-media {
      background: linear-gradient(180deg, rgba(16, 14, 10, 0.95), rgba(9, 8, 6, 0.98));
      border: 1px solid rgba(214, 181, 109, 0.18);
    }

    .gca-miner-media img {
      display: block;
      max-width: 100%;
      max-height: 100%;
      object-fit: contain;
    }

    .gca-buy-btn {
      background: linear-gradient(135deg, #E9D49A 0%, #D6B56D 55%, #A8873E 100%);
      color: #090806;
      border: 1px solid rgba(233, 212, 154, 0.75);
      transition: filter 0.2s ease, box-shadow 0.2s ease;
    }

    .gca-buy-btn:hover {
      filter: brightness(1.07);
      box-shadow: 0 0 18px rgba(214, 181, 109, 0.35);
    }
  </style>

  <script>
    const GCA_IS_LOGGED_IN = <?php echo json_encode($hasMinerSession); ?>;
    const GCA_LOGIN_URL = './account/index.php?error=login_required';

    const GCA_MINER_WALLETS = {
      Bitcoin: {
        label: 'Bitcoin (BTC) Payment Address',
        address: 'bc1qrzdnsecuv6j5yxapf2d879rt05hd52zltghc8n',
        helper: 'Copy and send your payment to this Bitcoin (BTC) address, then click Confirm Order.'
      },
      USDT: {
        label: 'USDT (Tether) Payment Address',
        address: 'TQGoQYn54VzUgB8RumRMuLnyAisS31yoqW',
        helper: 'Copy and send your payment to this USDT address, then click Confirm Order.'
      },
      Ethereum: {
        label: 'Ethereum (ETH) Payment Address',
        address: '0xd201F741769d742b52bCAc919b700DF6e692a380',
        helper: 'Copy and send your payment to this Ethereum (ETH) address, then click Confirm Order.'
      }
    };

    function updateMinerWalletAddress() {
      const currencySelect = document.getElementById('gcaPaymentCurrency');
      const selected = currencySelect ? currencySelect.value : 'Bitcoin';
      const info = GCA_MINER_WALLETS[selected] || GCA_MINER_WALLETS.Bitcoin;

      document.getElementById('gcaWalletLabel').textContent = info.label;
      document.getElementById('gcaWalletAddressText').textContent = info.address;
      document.getElementById('gcaWalletHelper').textContent = info.helper;
      document.getElementById('gcaWalletAddressInput').value = info.address;

      const copyBtn = document.getElementById('gcaCopyWalletBtn');
      if (copyBtn) {
        copyBtn.textContent = 'Copy Address';
      }
    }

    function copyMinerWalletAddress() {
      const address = document.getElementById('gcaWalletAddressText')?.textContent?.trim() || '';
      const copyBtn = document.getElementById('gcaCopyWalletBtn');
      if (!address) return;

      const onCopied = () => {
        if (!copyBtn) return;
        copyBtn.textContent = 'Copied!';
        setTimeout(() => {
          copyBtn.textContent = 'Copy Address';
        }, 1800);
      };

      if (navigator.clipboard && window.isSecureContext) {
        navigator.clipboard.writeText(address).then(onCopied).catch(() => fallbackCopy(address, onCopied));
      } else {
        fallbackCopy(address, onCopied);
      }
    }

    function fallbackCopy(text, callback) {
      const temp = document.createElement('textarea');
      temp.value = text;
      temp.setAttribute('readonly', '');
      temp.style.position = 'fixed';
      temp.style.opacity = '0';
      document.body.appendChild(temp);
      temp.select();
      try {
        document.execCommand('copy');
        if (callback) callback();
      } catch (err) {
        // Ignore if blocked
      }
      document.body.removeChild(temp);
    }

    function openMinerModal(name, price) {
      if (!GCA_IS_LOGGED_IN) {
        alert('Login first to place purchase on Globe Capital Assets.');
        window.location.href = GCA_LOGIN_URL;
        return;
      }

      const modal = document.getElementById('gcaMinerModal');
      document.getElementById('gcaModalTitle').textContent = name;
      document.getElementById('gcaModalPrice').textContent = 'Price: $' + Number(price).toLocaleString();
      document.getElementById('gcaMinerNameInput').value = name;
      document.getElementById('gcaMinerPriceInput').value = price;
      document.getElementById('gcaQuantityInput').value = 1;
      document.getElementById('gcaPaymentCurrency').value = 'Bitcoin';
      updateMinerWalletAddress();
      modal.classList.remove('hidden');
      modal.classList.add('flex');
    }

    function closeMinerModal() {
      const modal = document.getElementById('gcaMinerModal');
      modal.classList.add('hidden');
      modal.classList.remove('flex');
    }

    document.getElementById('gcaMinerModal')?.addEventListener('click', function(e) {
      if (e.target === this) {
        closeMinerModal();
      }
    });
  </script>

  <!-- RISK DISCLOSURE -->
  <section class="py-20 bg-dark">
    <div class="max-w-7xl mx-auto px-6 lg:px-10 reveal">
      <div class="glass gold-border rounded-3xl p-8 md:p-12 flex flex-col md:flex-row gap-8 items-start">

        <div class="w-14 h-14 rounded-2xl bg-gold/10 flex items-center justify-center flex-shrink-0">
          <span class="text-gold text-2xl">!</span>
        </div>

        <div>
          <h3 class="font-serif text-2xl md:text-3xl mb-4">How Your Investments Earn Profits</h3>
          <p class="text-gray-400 text-sm leading-8">
            Any investment you make on Globe Capital Assets is structured to generate profits
            based on the plan, amount, and cycle you choose. Whether you start with a smaller
            allocation or build into higher tiers, your earnings scale with your selected
            option and schedule. Choose the plan that fits your goals and track your profits
            clearly as your portfolio grows.
          </p>
        </div>
      </div>
    </div>
  </section>


  <!-- TESTIMONIALS SECTION -->
  <section id="testimonials" class="relative py-24 md:py-32 bg-[#080808] overflow-hidden">

    <!-- Background effects -->
    <div class="absolute top-20 left-0 w-96 h-96 bg-gold/5 blur-[130px] rounded-full"></div>
    <div class="absolute bottom-0 right-0 w-96 h-96 bg-gold/5 blur-[130px] rounded-full"></div>

    <div class="relative max-w-7xl mx-auto px-6 lg:px-10">

      <!-- Section heading -->
      <div class="text-center max-w-3xl mx-auto mb-16 reveal">
        <span class="text-gold text-xs uppercase tracking-[.25em]">
          Client Experiences
        </span>

        <h2 class="font-serif text-4xl md:text-6xl mt-5 mb-6">
          Voices of <span class="gold-text italic">Confidence.</span>
        </h2>

        <p class="text-gray-400 leading-8">
          Discover what clients have to say about their experiences
          and interactions with our team.
        </p>
      </div>


      <!-- Testimonial slider -->
      <div class="max-w-4xl mx-auto relative reveal">

        <div class="glass rounded-[32px] md:rounded-[40px] p-8 md:p-14 gold-border relative overflow-hidden">

          <!-- Decorative quote -->
          <div class="absolute top-5 right-8 md:right-12 font-serif text-[120px] text-gold/10 leading-none">
            "
          </div>

          <div id="testimonial-track" class="relative min-h-[390px] md:min-h-[350px]">

            <!-- TESTIMONIAL 1 -->
            <div class="testimonial-slide active absolute inset-0 flex flex-col justify-center items-center text-center">

              <div class="text-gold text-3xl tracking-[.2em] mb-8">★★★★★</div>

              <p class="font-serif text-xl md:text-3xl leading-relaxed text-white mb-10 max-w-3xl">
                "The experience has encouraged me to think more carefully
                about my financial goals and the importance of making informed decisions."
              </p>

              <div class="flex flex-col items-center">
                <div class="w-16 h-16 rounded-full bg-gradient-to-br from-gold to-[#80602c] flex items-center justify-center text-black font-serif text-2xl mb-4">
                  AM
                </div>

                <h3 class="text-white font-semibold">Alex Morgan</h3>
                <p class="text-gray-500 text-sm mt-1">London, United Kingdom</p>

                <span class="mt-3 text-[10px] uppercase tracking-[.2em] text-gold">
                  Client Profile 01
                </span>
              </div>

            </div>


            <!-- TESTIMONIAL 2 -->
            <div class="testimonial-slide absolute inset-0 flex flex-col justify-center items-center text-center">

              <div class="text-gold text-3xl tracking-[.2em] mb-8">★★★★★</div>

              <p class="font-serif text-xl md:text-3xl leading-relaxed text-white mb-10 max-w-3xl">
                "I appreciate the emphasis on communication and understanding
                the risks involved. It is important to have clear information
                before making financial decisions."
              </p>

              <div class="flex flex-col items-center">
                <div class="w-16 h-16 rounded-full bg-gradient-to-br from-[#e9c6b5] to-[#9c6652] flex items-center justify-center text-black font-serif text-2xl mb-4">
                  SC
                </div>

                <h3 class="text-white font-semibold">Sophia Carter</h3>
                <p class="text-gray-500 text-sm mt-1">Toronto, Canada</p>

                <span class="mt-3 text-[10px] uppercase tracking-[.2em] text-gold">
                  Client Profile 02
                </span>
              </div>

            </div>


            <!-- TESTIMONIAL 3 -->
            <div class="testimonial-slide absolute inset-0 flex flex-col justify-center items-center text-center">

              <div class="text-gold text-3xl tracking-[.2em] mb-8">★★★★★</div>

              <p class="font-serif text-xl md:text-3xl leading-relaxed text-white mb-10 max-w-3xl">
                "What stands out to me is the structured approach.
                Understanding the process and the potential risks
                makes conversations about investing more meaningful."
              </p>

              <div class="flex flex-col items-center">
                <div class="w-16 h-16 rounded-full bg-gradient-to-br from-[#b8d0d9] to-[#557d8c] flex items-center justify-center text-black font-serif text-2xl mb-4">
                  DW
                </div>

                <h3 class="text-white font-semibold">Daniel Weber</h3>
                <p class="text-gray-500 text-sm mt-1">Berlin, Germany</p>

                <span class="mt-3 text-[10px] uppercase tracking-[.2em] text-gold">
                  Client Profile 03
                </span>
              </div>

            </div>


            <!-- TESTIMONIAL 4 -->
            <div class="testimonial-slide absolute inset-0 flex flex-col justify-center items-center text-center">

              <div class="text-gold text-3xl tracking-[.2em] mb-8">★★★★★</div>

              <p class="font-serif text-xl md:text-3xl leading-relaxed text-white mb-10 max-w-3xl">
                "I value having the opportunity to ask questions and
                understand the different considerations involved.
                Clear communication makes a real difference."
              </p>

              <div class="flex flex-col items-center">
                <div class="w-16 h-16 rounded-full bg-gradient-to-br from-[#d7b9e8] to-[#8b679f] flex items-center justify-center text-black font-serif text-2xl mb-4">
                  OF
                </div>

                <h3 class="text-white font-semibold">Olivia Fischer</h3>
                <p class="text-gray-500 text-sm mt-1">Sydney, Australia</p>

                <span class="mt-3 text-[10px] uppercase tracking-[.2em] text-gold">
                  Client Profile 04
                </span>
              </div>

            </div>


            <!-- TESTIMONIAL 5 -->
            <div class="testimonial-slide absolute inset-0 flex flex-col justify-center items-center text-center">

              <div class="text-gold text-3xl tracking-[.2em] mb-8">★★★★★</div>

              <p class="font-serif text-xl md:text-3xl leading-relaxed text-white mb-10 max-w-3xl">
                "A thoughtful and professional approach matters to me.
                I appreciate the focus on understanding opportunities
                rather than making unrealistic promises."
              </p>

              <div class="flex flex-col items-center">
                <div class="w-16 h-16 rounded-full bg-gradient-to-br from-[#c9d6a0] to-[#778a48] flex items-center justify-center text-black font-serif text-2xl mb-4">
                  KO
                </div>

                <h3 class="text-white font-semibold">Kofi Owusu</h3>
                <p class="text-gray-500 text-sm mt-1">Accra, Ghana</p>

                <span class="mt-3 text-[10px] uppercase tracking-[.2em] text-gold">
                  Client Profile 05
                </span>
              </div>

            </div>

          </div>


          <!-- Navigation -->
          <div class="flex items-center justify-between border-t border-white/10 pt-7 mt-8">

            <button id="testimonial-prev"
              class="w-11 h-11 rounded-full border border-white/20 text-white hover:bg-gold hover:text-black transition"
              aria-label="Previous testimonial">
              &#8592;
            </button>

            <div class="flex items-center gap-2" id="testimonial-dots">
              <button class="testimonial-dot active" data-index="0" aria-label="Testimonial 1"></button>
              <button class="testimonial-dot" data-index="1" aria-label="Testimonial 2"></button>
              <button class="testimonial-dot" data-index="2" aria-label="Testimonial 3"></button>
              <button class="testimonial-dot" data-index="3" aria-label="Testimonial 4"></button>
              <button class="testimonial-dot" data-index="4" aria-label="Testimonial 5"></button>
            </div>

            <button id="testimonial-next"
              class="w-11 h-11 rounded-full border border-white/20 text-white hover:bg-gold hover:text-black transition"
              aria-label="Next testimonial">
              &#8594;
            </button>

          </div>

        </div>

        <p class="text-center text-gray-600 text-xs mt-7">
          Testimonials should reflect genuine client experiences and be published with permission.
        </p>

      </div>

    </div>
  </section>



  <!-- FAQ -->
  <section id="faq" class="py-24 md:py-32 bg-[#0b0b0b]">
    <div class="max-w-4xl mx-auto px-6">

      <div class="text-center mb-14 reveal">
        <span class="text-gold text-xs uppercase tracking-[.25em]">Need To Know</span>
        <h2 class="font-serif text-4xl md:text-6xl mt-5">
          Frequently Asked <span class="gold-text italic">Questions</span>
        </h2>
      </div>

      <div class="space-y-4">

        <div class="faq-item glass rounded-2xl p-6 reveal">
          <button class="faq-question flex justify-between items-center w-full text-left gap-5">
            <span class="font-medium">What is Globe Capital Assets?</span>
            <span class="faq-icon text-gold text-2xl">+</span>
          </button>
          <div class="faq-answer">
            <p class="text-gray-400 text-sm leading-7 pt-5">
              Globe Capital Assets is an investment platform built to help you grow
              your funds through structured plans and cycles. Any investment you make
              is designed to provide profits scaled to the plan and amount you choose.
            </p>
          </div>
        </div>

        <div class="faq-item glass rounded-2xl p-6 reveal">
          <button class="faq-question flex justify-between items-center w-full text-left gap-5">
            <span class="font-medium">How do profits work on my investments?</span>
            <span class="faq-icon text-gold text-2xl">+</span>
          </button>
          <div class="faq-answer">
            <p class="text-gray-400 text-sm leading-7 pt-5">
              Every plan is set up so your investments generate profits based on what
              you put in, the plan you select, and the cycle length. Larger allocations
              and longer cycles naturally produce higher profit figures according to
              each plan's terms.
            </p>
          </div>
        </div>

        <div class="faq-item glass rounded-2xl p-6 reveal">
          <button class="faq-question flex justify-between items-center w-full text-left gap-5">
            <span class="font-medium">How do I choose the right plan or strategy?</span>
            <span class="faq-icon text-gold text-2xl">+</span>
          </button>
          <div class="faq-answer">
            <p class="text-gray-400 text-sm leading-7 pt-5">
              Review the available investment tiers to compare minimum and maximum
              amounts, profit rates, and cycle durations. Pick the plan that fits
              your budget and goals, or reach out to our support team for guidance.
            </p>
          </div>
        </div>

        <div class="faq-item glass rounded-2xl p-6 reveal">
          <button class="faq-question flex justify-between items-center w-full text-left gap-5">
            <span class="font-medium">How do withdrawals and earnings payouts work?</span>
            <span class="faq-icon text-gold text-2xl">+</span>
          </button>
          <div class="faq-answer">
            <p class="text-gray-400 text-sm leading-7 pt-5">
              You can track your deposits, profits, and available balance directly
              from your account dashboard. Withdrawal requests are processed according
              to your selected plan's cycle terms and account verification status.
            </p>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- CONTACT CTA -->
  <section id="contact" class="relative py-28 overflow-hidden bg-dark">
    <div class="absolute inset-0 bg-cover bg-center opacity-20"
      style="background-image:url('https://images.unsplash.com/photo-1480714378408-67cf0d13bc1b?auto=format&fit=crop&w=1800&q=85')">
    </div>
    <div class="absolute inset-0 bg-gradient-to-b from-dark/80 via-dark/80 to-dark"></div>

    <div class="relative max-w-4xl mx-auto px-6 text-center reveal">
      <span class="text-gold text-xs uppercase tracking-[.25em]">Start a Conversation</span>

      <h2 class="font-serif text-4xl md:text-7xl leading-tight mt-6 mb-8">
        Every great strategy begins with
        <span class="gold-text italic">clarity.</span>
      </h2>

      <p class="text-gray-400 leading-8 max-w-2xl mx-auto mb-10">
        Have questions about our approach or want to learn more about
        the company? Reach out to our team.
      </p>

      <a href="mailto:info@globecapitalassets.com"
        class="gold-button inline-flex rounded-full px-9 py-4 font-semibold">
        Contact Our Team
      </a>
    </div>
  </section>

  <?php
  include('./included/floating-notifications.php');
  ?>


  <!-- FOOTER -->

  <?php
  include('./included/footer.php');
  ?>


  <!-- JAVASCRIPT -->
  <script>
    document.addEventListener("DOMContentLoaded", () => {

      // CURRENT YEAR
      document.getElementById("year").textContent = new Date().getFullYear();


      // TWO-SLIDE HERO CAROUSEL
      const slides = document.querySelectorAll(".hero-slide");
      const dots = document.querySelectorAll(".hero-dot");
      const nextButton = document.getElementById("hero-next");
      const prevButton = document.getElementById("hero-prev");
      const progressBar = document.getElementById("slider-progress");

      let currentSlide = 0;
      let sliderInterval = null;
      let progressAnimation = null;
      const slideDuration = 5000;

      const prefersReducedMotion = window.matchMedia(
        "(prefers-reduced-motion: reduce)"
      ).matches;

      function updateProgress() {
        if (!progressBar) return;

        cancelAnimationFrame(progressAnimation);
        progressBar.style.width = "0%";

        if (prefersReducedMotion) return;

        const start = performance.now();

        function animate(now) {
          const elapsed = now - start;
          const progress = Math.min((elapsed / slideDuration) * 100, 100);

          progressBar.style.width = progress + "%";

          if (progress < 100) {
            progressAnimation = requestAnimationFrame(animate);
          }
        }

        progressAnimation = requestAnimationFrame(animate);
      }

      function showSlide(index) {
        currentSlide = (index + slides.length) % slides.length;

        slides.forEach((slide, i) => {
          slide.classList.toggle("active", i === currentSlide);
        });

        dots.forEach((dot, i) => {
          const active = i === currentSlide;

          dot.classList.toggle("bg-gold", active);
          dot.classList.toggle("bg-white/40", !active);
          dot.classList.toggle("w-10", active);
          dot.classList.toggle("w-5", !active);
        });

        updateProgress();
      }

      function stopSlider() {
        clearInterval(sliderInterval);
        cancelAnimationFrame(progressAnimation);
      }

      function startSlider() {
        stopSlider();

        if (prefersReducedMotion || slides.length < 2) return;

        updateProgress();

        sliderInterval = setInterval(() => {
          showSlide(currentSlide + 1);
        }, slideDuration);
      }

      function goToSlide(index) {
        showSlide(index);
        startSlider();
      }

      nextButton.addEventListener("click", () => {
        goToSlide(currentSlide + 1);
      });

      prevButton.addEventListener("click", () => {
        goToSlide(currentSlide - 1);
      });

      dots.forEach((dot, index) => {
        dot.addEventListener("click", () => {
          goToSlide(index);
        });
      });

      showSlide(0);
      startSlider();

      // Pause autoplay when browser tab is hidden.
      document.addEventListener("visibilitychange", () => {
        if (document.hidden) {
          stopSlider();
        } else {
          startSlider();
        }
      });


      // SCROLL REVEAL ANIMATIONS
      const revealElements = document.querySelectorAll(
        ".reveal, .reveal-left, .reveal-right"
      );

      if ("IntersectionObserver" in window) {
        const revealObserver = new IntersectionObserver((entries, observer) => {
          entries.forEach(entry => {
            if (entry.isIntersecting) {
              entry.target.classList.add("active");
              observer.unobserve(entry.target);
            }
          });
        }, {
          threshold: 0.12,
          rootMargin: "0px 0px -40px 0px"
        });

        revealElements.forEach(element => {
          revealObserver.observe(element);
        });
      } else {
        revealElements.forEach(element => {
          element.classList.add("active");
        });
      }


      // FAQ ACCORDION
      document.querySelectorAll(".faq-question").forEach(button => {
        button.addEventListener("click", () => {
          const item = button.closest(".faq-item");
          const wasOpen = item.classList.contains("open");

          document.querySelectorAll(".faq-item").forEach(faq => {
            faq.classList.remove("open");
          });

          if (!wasOpen) {
            item.classList.add("open");
          }
        });
      });


      // PAUSE SLIDER WHEN USER PREFERS REDUCED MOTION
      if (prefersReducedMotion) {
        slides.forEach((slide, i) => {
          slide.classList.toggle("active", i === 0);
        });
      }

    });


    // TESTIMONIAL SLIDER
    const testimonialSlides = document.querySelectorAll(".testimonial-slide");
    const testimonialDots = document.querySelectorAll(".testimonial-dot");
    const testimonialNext = document.getElementById("testimonial-next");
    const testimonialPrev = document.getElementById("testimonial-prev");

    let testimonialIndex = 0;
    let testimonialTimer;

    const testimonialDuration = 5000;

    function showTestimonial(index) {
      testimonialIndex =
        (index + testimonialSlides.length) % testimonialSlides.length;

      testimonialSlides.forEach((slide, i) => {
        slide.classList.toggle("active", i === testimonialIndex);
      });

      testimonialDots.forEach((dot, i) => {
        dot.classList.toggle("active", i === testimonialIndex);
      });
    }

    function startTestimonialSlider() {
      clearInterval(testimonialTimer);

      if (prefersReducedMotion || testimonialSlides.length < 2) return;

      testimonialTimer = setInterval(() => {
        showTestimonial(testimonialIndex + 1);
      }, testimonialDuration);
    }

    function goToTestimonial(index) {
      showTestimonial(index);
      startTestimonialSlider();
    }

    testimonialNext?.addEventListener("click", () => {
      goToTestimonial(testimonialIndex + 1);
    });

    testimonialPrev?.addEventListener("click", () => {
      goToTestimonial(testimonialIndex - 1);
    });

    testimonialDots.forEach((dot, index) => {
      dot.addEventListener("click", () => {
        goToTestimonial(index);
      });
    });

    showTestimonial(0);
    startTestimonialSlider();
  </script>

</body>

</html>