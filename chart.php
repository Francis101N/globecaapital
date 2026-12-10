<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Live Crypto Charts & Market Rates | Globe Capital Assets</title>

    <meta name="description" content="Explore live cryptocurrency charts, digital asset prices, market trends and cryptocurrency market data with Globe Capital Assets.">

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
            color: #ffffff;
            font-family: 'Inter', sans-serif;
            overflow-x: hidden;
        }

        /* =========================
           PAGE BANNER
        ========================== */

        .market-hero {
            position: relative;
            background:
                linear-gradient(90deg,
                    rgba(0, 0, 0, .97),
                    rgba(0, 0, 0, .83),
                    rgba(0, 0, 0, .65)),
                url('https://images.unsplash.com/photo-1640340434855-6084b1f4901d?auto=format&fit=crop&w=2000&q=85') center/cover;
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

        /* =========================
           MARKET SECTION
        ========================== */

        .market-section {
            padding: 75px 0;
        }

        .market-card {
            background: rgba(255, 255, 255, .035);
            border: 1px solid rgba(255, 255, 255, .09);
            border-radius: 24px;
            overflow: hidden;
            transition: border-color .3s ease, transform .3s ease;
        }

        .market-card:hover {
            border-color: rgba(214, 181, 109, .3);
        }

        .market-card-header {
            padding: 24px 26px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            border-bottom: 1px solid rgba(255, 255, 255, .08);
        }

        .market-card-header h2 {
            font-size: 16px;
            font-weight: 600;
        }

        .live-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 10px;
            color: #D6B56D;
            text-transform: uppercase;
            letter-spacing: 1px;
            white-space: nowrap;
        }

        .live-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #32c982;
            box-shadow: 0 0 10px rgba(50, 201, 130, .7);
            animation: pulse 1.8s infinite;
        }

        @keyframes pulse {

            0%,
            100% {
                opacity: 1;
                box-shadow: 0 0 10px rgba(50, 201, 130, .7);
            }

            50% {
                opacity: .45;
                box-shadow: 0 0 3px rgba(50, 201, 130, .3);
            }
        }

        /* =========================
           TICKER TAPE
        ========================== */

        .ticker-wrapper {
            padding: 15px 0;
            background: rgba(255, 255, 255, .025);
            border-top: 1px solid rgba(255, 255, 255, .06);
            border-bottom: 1px solid rgba(255, 255, 255, .06);
            overflow: hidden;
        }

        .tradingview-widget-container {
            width: 100%;
        }

        .tradingview-widget-container__widget {
            width: 100%;
        }

        /* =========================
           CHART CONTROLS
        ========================== */

        .chart-controls {
            display: flex;
            flex-wrap: wrap;
            gap: 14px;
            align-items: end;
            padding: 24px 26px;
            border-bottom: 1px solid rgba(255, 255, 255, .08);
        }

        .control-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
            flex: 1;
            min-width: 145px;
        }

        .control-group label {
            font-size: 11px;
            color: #999;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .chart-select {
            width: 100%;
            background: #151515;
            color: #f5f5f5;
            border: 1px solid rgba(255, 255, 255, .13);
            padding: 13px 15px;
            border-radius: 12px;
            outline: none;
            font-size: 13px;
        }

        .chart-select:focus {
            border-color: #D6B56D;
        }

        .chart-select option {
            background: #151515;
            color: white;
        }

        .chart-container {
            height: 560px;
            width: 100%;
            position: relative;
            background: #080808;
        }

        .chart-container .tradingview-widget-container,
        .chart-container .tradingview-widget-container__widget {
            height: 100%;
            width: 100%;
        }

        /* =========================
           MARKET OVERVIEW
        ========================== */

        .heatmap-container {
            height: 550px;
            padding: 15px;
        }

        /* =========================
           MARKET INFORMATION
        ========================== */

        .info-card {
            padding: 28px;
            border-radius: 22px;
            background: rgba(255, 255, 255, .035);
            border: 1px solid rgba(255, 255, 255, .08);
            transition: all .3s ease;
        }

        .info-card:hover {
            transform: translateY(-5px);
            border-color: rgba(214, 181, 109, .35);
        }

        .info-number {
            width: 45px;
            height: 45px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 14px;
            background: rgba(214, 181, 109, .1);
            color: #D6B56D;
            font-size: 19px;
        }

        /* =========================
           CTA
        ========================== */

        .market-cta {
            background:
                radial-gradient(circle at top right, rgba(214, 181, 109, .11), transparent 40%),
                rgba(255, 255, 255, .035);
            border: 1px solid rgba(214, 181, 109, .2);
        }

        /* =========================
           SCROLL ANIMATIONS
        ========================== */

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

        /* =========================
           FOOTER
        ========================== */

        .footer-link {
            color: #777;
            transition: color .3s ease;
        }

        .footer-link:hover {
            color: #D6B56D;
        }

        /* =========================
           RESPONSIVE
        ========================== */

        @media(max-width: 768px) {

            .market-section {
                padding: 50px 0;
            }

            .market-card-header {
                padding: 20px;
            }

            .chart-controls {
                padding: 20px;
            }

            .chart-container {
                height: 470px;
            }

            .heatmap-container {
                height: 470px;
            }

            .market-hero {
                background-position: center;
            }
        }

        @media(max-width: 480px) {

            .chart-container {
                height: 420px;
            }

            .heatmap-container {
                height: 420px;
            }

            .live-badge {
                font-size: 9px;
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
    <?php
    include('./included/header.php');
    ?>

    <!-- =====================================
         PAGE HERO
    ====================================== -->

    <section class="market-hero min-h-[500px] flex items-center pt-36 pb-20 px-6">

        <div class="max-w-7xl mx-auto w-full">

            <div class="max-w-3xl reveal">

                <!-- BREADCRUMB -->
                <div class="mb-8">

                    <div class="breadcrumb-pill">

                        <a href="index.html">
                            Home
                        </a>

                        <span class="text-gray-600">/</span>

                        <span class="text-white">
                            Live Market Charts
                        </span>

                    </div>

                </div>


                <div class="flex items-center gap-3 mb-7">

                    <div class="gold-line"></div>

                    <span class="text-gold uppercase tracking-[.3em] text-xs font-semibold">
                        Global Digital Asset Markets
                    </span>

                </div>


                <h1 class="font-display text-5xl md:text-7xl leading-tight mb-7">

                    Live Market Rates &

                    <span class="gold-text">
                        Asset Overview.
                    </span>

                </h1>


                <p class="text-gray-300 text-base md:text-lg leading-8 max-w-2xl mb-9">

                    Explore cryptocurrency market movements, price trends and
                    digital asset performance through interactive market charts
                    and independent market data.

                </p>


                <div class="flex flex-wrap gap-4">

                    <a
                        href="#market-chart"
                        class="gold-button rounded-full px-8 py-4 text-sm font-semibold">

                        Explore Live Charts

                    </a>

                    <a
                        href="#market-overview"
                        class="outline-button rounded-full px-8 py-4 text-sm font-semibold">

                        Market Overview

                    </a>

                </div>

            </div>

        </div>

    </section>



    <!-- =====================================
         LIVE MARKET TICKER
    ====================================== -->

    <section class="ticker-wrapper">

        <div class="max-w-7xl mx-auto px-3">

            <div class="tradingview-widget-container">

                <div class="tradingview-widget-container__widget"></div>

                <script
                    type="text/javascript"
                    src="https://s3.tradingview.com/external-embedding/embed-widget-ticker-tape.js"
                    async>
                    {
                        "symbols": [{
                                "proName": "BINANCE:BTCUSDT",
                                "title": "Bitcoin"
                            },
                            {
                                "proName": "BINANCE:ETHUSDT",
                                "title": "Ethereum"
                            },
                            {
                                "proName": "BINANCE:BNBUSDT",
                                "title": "BNB"
                            },
                            {
                                "proName": "BINANCE:SOLUSDT",
                                "title": "Solana"
                            },
                            {
                                "proName": "BINANCE:XRPUSDT",
                                "title": "XRP"
                            },
                            {
                                "proName": "BINANCE:ADAUSDT",
                                "title": "Cardano"
                            },
                            {
                                "proName": "BINANCE:DOGEUSDT",
                                "title": "Dogecoin"
                            }
                        ],
                        "showSymbolLogo": true,
                        "colorTheme": "dark",
                        "isTransparent": true,
                        "displayMode": "adaptive",
                        "locale": "en"
                    }
                </script>

            </div>

        </div>

    </section>



    <!-- =====================================
         MAIN LIVE CHART SECTION
    ====================================== -->

    <section id="market-chart" class="market-section px-4 md:px-6">

        <div class="max-w-7xl mx-auto">


            <!-- SECTION INTRO -->
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-10 reveal">

                <div>

                    <span class="text-gold uppercase tracking-[.25em] text-xs">
                        Market Intelligence
                    </span>

                    <h2 class="font-display text-3xl md:text-5xl mt-4">

                        Interactive Market

                        <span class="gold-text">
                            Charts
                        </span>

                    </h2>

                    <p class="text-gray-500 text-sm leading-7 mt-4 max-w-xl">

                        Analyse price movements, explore different digital assets
                        and view market trends across multiple time intervals.

                    </p>

                </div>


                <div class="live-badge">

                    <span class="live-dot"></span>

                    External Market Feed

                </div>

            </div>



            <!-- CHART CARD -->
            <div class="market-card reveal">


                <!-- CHART HEADER -->
                <div class="market-card-header">

                    <div>

                        <h2 class="text-white text-base font-semibold">
                            Cryptocurrency Price Chart
                        </h2>

                        <p class="text-gray-500 text-xs mt-2">
                            Select an asset and timeframe to explore its chart.
                        </p>

                    </div>

                    <span class="live-badge">
                        <span class="live-dot"></span>
                        Live chart
                    </span>

                </div>



                <!-- CHART CONTROLS -->
                <div class="chart-controls">


                    <!-- ASSET SELECTOR -->
                    <div class="control-group">

                        <label for="asset-selector">
                            Select Asset
                        </label>

                        <select id="asset-selector" class="chart-select">

                            <option value="BINANCE:BTCUSDT">
                                Bitcoin (BTC)
                            </option>

                            <option value="BINANCE:ETHUSDT">
                                Ethereum (ETH)
                            </option>

                            <option value="BINANCE:BNBUSDT">
                                BNB (BNB)
                            </option>

                            <option value="BINANCE:SOLUSDT">
                                Solana (SOL)
                            </option>

                            <option value="BINANCE:XRPUSDT">
                                XRP
                            </option>

                            <option value="BINANCE:ADAUSDT">
                                Cardano (ADA)
                            </option>

                            <option value="BINANCE:DOGEUSDT">
                                Dogecoin (DOGE)
                            </option>

                            <option value="BINANCE:AVAXUSDT">
                                Avalanche (AVAX)
                            </option>

                            <option value="BINANCE:LINKUSDT">
                                Chainlink (LINK)
                            </option>

                            <option value="BINANCE:TRXUSDT">
                                TRON (TRX)
                            </option>

                        </select>

                    </div>



                    <!-- TIMEFRAME SELECTOR -->
                    <div class="control-group">

                        <label for="timeframe-selector">
                            Chart Timeframe
                        </label>

                        <select id="timeframe-selector" class="chart-select">

                            <option value="1">1 Minute</option>

                            <option value="5">5 Minutes</option>

                            <option value="15">15 Minutes</option>

                            <option value="30">30 Minutes</option>

                            <option value="60">1 Hour</option>

                            <option value="240">4 Hours</option>

                            <option value="D" selected>1 Day</option>

                            <option value="W">1 Week</option>

                            <option value="M">1 Month</option>

                        </select>

                    </div>



                    <!-- UPDATE BUTTON -->
                    <button
                        id="update-chart"
                        type="button"
                        class="gold-button rounded-xl px-7 py-3 text-sm font-semibold">

                        Update Chart

                    </button>

                </div>



                <!-- CHART -->
                <div class="chart-container">

                    <div
                        id="tradingview-chart"
                        class="w-full h-full">

                    </div>

                </div>


                <!-- CHART FOOTER -->
                <div class="px-6 py-5 border-t border-white/10 flex flex-col md:flex-row justify-between gap-3">

                    <p class="text-gray-500 text-xs leading-6">

                        Chart data and market visualisation are provided by TradingView.

                    </p>

                    <a
                        href="https://www.tradingview.com/markets/cryptocurrencies/prices-all/"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="text-gold text-xs hover:underline">

                        Explore Market Data ↗

                    </a>

                </div>

            </div>

        </div>

    </section>



    <!-- =====================================
         CRYPTO MARKET OVERVIEW
    ====================================== -->

    <section id="market-overview" class="py-20 px-4 md:px-6 bg-[#0d0d0d]">

        <div class="max-w-7xl mx-auto">


            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-10 reveal">

                <div>

                    <span class="text-gold uppercase tracking-[.25em] text-xs">
                        Digital Asset Overview
                    </span>

                    <h2 class="font-display text-3xl md:text-5xl mt-4">

                        Cryptocurrency

                        <span class="gold-text">
                            Market Overview
                        </span>

                    </h2>

                    <p class="text-gray-500 text-sm leading-7 mt-4 max-w-xl">

                        Explore the wider cryptocurrency market through a visual
                        overview of digital assets and their relative market activity.

                    </p>

                </div>


                <span class="live-badge">
                    <span class="live-dot"></span>
                    Market data feed
                </span>

            </div>



            <!-- HEATMAP CARD -->
            <div class="market-card reveal">

                <div class="market-card-header">

                    <div>

                        <h2>
                            Crypto Market Heatmap
                        </h2>

                        <p class="text-gray-500 text-xs mt-2">
                            Visual market comparison across digital assets.
                        </p>

                    </div>

                    <span class="text-gold text-xs">
                        Market Explorer
                    </span>

                </div>


                <div class="heatmap-container">

                    <div class="tradingview-widget-container h-full">

                        <div class="tradingview-widget-container__widget"></div>

                        <script
                            type="text/javascript"
                            src="https://s3.tradingview.com/external-embedding/embed-widget-crypto-coins-heatmap.js"
                            async>
                            {
                                "dataSource": "Crypto",
                                "blockSize": "market_cap_calc",
                                "blockColor": "change",
                                "locale": "en",
                                "symbolUrl": "",
                                "colorTheme": "dark",
                                "hasTopBar": true,
                                "isDataSetEnabled": true,
                                "isZoomEnabled": true,
                                "hasSymbolTooltip": true,
                                "isMonoSize": false,
                                "width": "100%",
                                "height": "100%"
                            }
                        </script>

                    </div>

                </div>

            </div>

        </div>

    </section>



    <!-- =====================================
         MARKET INFORMATION
    ====================================== -->

    <section class="py-24 px-6">

        <div class="max-w-7xl mx-auto">


            <div class="text-center max-w-2xl mx-auto mb-16 reveal">

                <span class="text-gold uppercase tracking-[.25em] text-xs">
                    Understanding the Markets
                </span>

                <h2 class="font-display text-3xl md:text-5xl mt-5">

                    Navigate Markets With

                    <span class="gold-text">
                        Greater Clarity
                    </span>

                </h2>

                <p class="text-gray-500 leading-7 mt-5">

                    Market information can help investors understand price behaviour,
                    evaluate changing conditions and make more informed decisions.

                </p>

            </div>



            <div class="grid md:grid-cols-3 gap-7">


                <!-- CARD 1 -->
                <div class="info-card reveal">

                    <div class="info-number mb-7">
                        ◈
                    </div>

                    <h3 class="text-lg font-semibold mb-4">
                        Price Analysis
                    </h3>

                    <p class="text-gray-500 text-sm leading-7">

                        Observe how digital asset prices move over different
                        periods and examine patterns in market activity.

                    </p>

                </div>



                <!-- CARD 2 -->
                <div class="info-card reveal">

                    <div class="info-number mb-7">
                        ⌖
                    </div>

                    <h3 class="text-lg font-semibold mb-4">
                        Market Trends
                    </h3>

                    <p class="text-gray-500 text-sm leading-7">

                        Explore market movements and compare the relative
                        performance of different cryptocurrency assets.

                    </p>

                </div>



                <!-- CARD 3 -->
                <div class="info-card reveal">

                    <div class="info-number mb-7">
                        ✧
                    </div>

                    <h3 class="text-lg font-semibold mb-4">
                        Risk Awareness
                    </h3>

                    <p class="text-gray-500 text-sm leading-7">

                        Recognise that cryptocurrency markets can be volatile
                        and that price movements may involve substantial risk.

                    </p>

                </div>


            </div>

        </div>

    </section>



    <!-- =====================================
         CLIENT CTA
    ====================================== -->

    <section class="py-20 px-6">

        <div class="max-w-6xl mx-auto">

            <div class="market-cta rounded-[2rem] p-9 md:p-16 text-center reveal">

                <span class="text-gold text-xs uppercase tracking-[.3em]">
                    Globe Capital Assets
                </span>

                <h2 class="font-display text-3xl md:text-5xl mt-6 mb-7">

                    Explore Opportunities With

                    <span class="gold-text">
                        A Clearer Perspective.
                    </span>

                </h2>

                <p class="text-gray-400 leading-8 max-w-2xl mx-auto mb-10">

                    Learn more about our approach to financial markets,
                    investment principles and the importance of informed
                    decision-making.

                </p>

                <div class="flex flex-wrap justify-center gap-4">

                    <a
                        href="index.html#investment-plans"
                        class="gold-button rounded-full px-9 py-4 text-sm font-semibold">

                        Explore Investment Plans

                    </a>

                    <a
                        href="index.html#contact"
                        class="outline-button rounded-full px-9 py-4 text-sm font-semibold">

                        Contact Our Team

                    </a>

                </div>

            </div>

        </div>

    </section>



    <!-- =====================================
         RISK DISCLOSURE
    ====================================== -->

    <section class="px-6 pb-16">

        <div class="max-w-7xl mx-auto border-t border-white/10 pt-8">

            <h3 class="text-white text-sm font-semibold mb-3">
                Market Data & Risk Disclosure
            </h3>

            <p class="text-gray-600 text-xs leading-7">

                Cryptocurrency prices and market information displayed on this
                page are supplied by third-party market data providers. Data
                availability, exchange coverage and update frequency may vary.
                Market prices may be delayed and should be independently verified
                before making financial decisions. Digital assets are highly
                volatile and may result in partial or total loss of invested
                capital. Nothing on this page constitutes financial, investment
                or trading advice, or a recommendation to buy or sell any asset.

            </p>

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

                        <a href="index.html#contact" class="footer-link">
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


            /* =================================
               MOBILE NAVIGATION
            ================================== */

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

                        menuToggle.setAttribute('aria-label', 'Open menu');

                        menuToggle.innerHTML = '☰';

                    }

                });

            }



            /* =================================
               COPYRIGHT YEAR
            ================================== */

            const yearElement = document.getElementById('year');

            if (yearElement) {

                yearElement.textContent = new Date().getFullYear();

            }



            /* =================================
               TRADINGVIEW ADVANCED CHART
            ================================== */

            const chartContainer = document.getElementById('tradingview-chart');

            const assetSelector = document.getElementById('asset-selector');

            const timeframeSelector = document.getElementById('timeframe-selector');

            const updateChartButton = document.getElementById('update-chart');


            function loadTradingViewChart() {

                if (!chartContainer) return;


                const selectedAsset = assetSelector.value;

                const selectedTimeframe = timeframeSelector.value;


                // Remove previous chart
                chartContainer.innerHTML = '';


                // Create TradingView widget container
                const widgetContainer = document.createElement('div');

                widgetContainer.className = 'tradingview-widget-container';

                widgetContainer.style.width = '100%';

                widgetContainer.style.height = '100%';


                const widget = document.createElement('div');

                widget.className = 'tradingview-widget-container__widget';

                widget.style.width = '100%';

                widget.style.height = '100%';


                widgetContainer.appendChild(widget);


                // Create external TradingView script
                const script = document.createElement('script');

                script.type = 'text/javascript';

                script.src = 'https://s3.tradingview.com/external-embedding/embed-widget-advanced-chart.js';

                script.async = true;


                // TradingView chart settings
                const chartSettings = {

                    autosize: true,

                    symbol: selectedAsset,

                    interval: selectedTimeframe,

                    timezone: 'Etc/UTC',

                    theme: 'dark',

                    style: '1',

                    locale: 'en',

                    backgroundColor: '#080808',

                    gridColor: 'rgba(255,255,255,0.06)',

                    hide_top_toolbar: false,

                    hide_legend: false,

                    allow_symbol_change: true,

                    save_image: false,

                    calendar: false,

                    support_host: 'https://www.tradingview.com'

                };


                // Attach configuration
                script.textContent = JSON.stringify(chartSettings);


                widgetContainer.appendChild(script);

                chartContainer.appendChild(widgetContainer);

            }



            // Initial chart
            if (
                chartContainer &&
                assetSelector &&
                timeframeSelector
            ) {

                loadTradingViewChart();


                // Update chart when button is clicked
                updateChartButton.addEventListener('click', function() {

                    updateChartButton.textContent = 'Updating...';

                    updateChartButton.disabled = true;

                    loadTradingViewChart();

                    setTimeout(function() {

                        updateChartButton.textContent = 'Update Chart';

                        updateChartButton.disabled = false;

                    }, 900);

                });


                // Update automatically when asset changes
                assetSelector.addEventListener('change', function() {

                    loadTradingViewChart();

                });


                // Update automatically when timeframe changes
                timeframeSelector.addEventListener('change', function() {

                    loadTradingViewChart();

                });

            }



            /* =================================
               SCROLL REVEAL ANIMATIONS
            ================================== */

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

        });
    </script>


</body>

</html>