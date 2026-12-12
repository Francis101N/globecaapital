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
                        goldlight: '#E9D49A',
                        dark: '#080808',
                        charcoal: '#12100b'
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
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/remixicon@4.6.0/fonts/remixicon.css">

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
           GOLD ACCENTS & BUTTONS
        ========================== */

        .gold-text {
            background: linear-gradient(135deg, #F5E6B8 0%, #E9D49A 48%, #C9A456 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .gold-button {
            background: linear-gradient(135deg, #E9D49A 0%, #D6B56D 55%, #A8873E 100%);
            color: #090806;
            border: 1px solid rgba(233, 212, 154, 0.72);
            transition: transform .25s ease, filter .25s ease, box-shadow .25s ease;
        }

        .gold-button:hover {
            transform: translateY(-2px);
            filter: brightness(1.06);
            box-shadow: 0 12px 28px rgba(214, 181, 109, 0.28);
        }

        .outline-button {
            background: rgba(255, 255, 255, .03);
            color: #E9D49A;
            border: 1px solid rgba(214, 181, 109, 0.42);
            transition: transform .25s ease, background .25s ease, border-color .25s ease;
        }

        .outline-button:hover {
            transform: translateY(-2px);
            background: rgba(214, 181, 109, 0.12);
            border-color: rgba(233, 212, 154, 0.75);
        }

        /* =========================
           PAGE BANNER
        ========================== */

        .market-hero {
            position: relative;
            background:
                linear-gradient(90deg,
                    rgba(8, 8, 8, .97),
                    rgba(18, 16, 11, .84),
                    rgba(8, 8, 8, .68)),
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
            border: 1px solid rgba(214, 181, 109, .24);
            border-radius: 50px;
            background: rgba(18, 16, 11, .75);
            color: #b6ad99;
            font-size: 12px;
        }

        .breadcrumb-pill a {
            color: #E9D49A;
        }

        /* =========================
           MARKET SECTION & COINLIB WIDGET
        ========================== */

        .market-section {
            padding: 75px 0;
        }

        .market-card {
            background: linear-gradient(145deg, rgba(25, 22, 15, 0.90), rgba(12, 12, 11, 0.95));
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            border: 1px solid rgba(214, 181, 109, .22);
            border-radius: 24px;
            overflow: hidden;
            transition: border-color .3s ease, transform .3s ease;
        }

        .market-card:hover {
            border-color: rgba(214, 181, 109, .42);
        }

        .market-card-header {
            padding: 24px 26px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            border-bottom: 1px solid rgba(214, 181, 109, .14);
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
            color: #E9D49A;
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

        .gca-crypto-widget-wrap {
            position: relative;
            width: 100%;
            background: linear-gradient(145deg, rgba(25, 22, 15, 0.92), rgba(12, 12, 11, 0.96));
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            border: 1px solid rgba(214, 181, 109, 0.28);
            border-radius: 20px;
            padding: 16px;
            box-sizing: border-box;
            box-shadow: 0 22px 50px rgba(0, 0, 0, 0.68), inset 0 1px 0 rgba(255, 232, 180, 0.10);
            overflow: hidden;
        }

        .gca-crypto-widget-wrap::before {
            content: "";
            position: absolute;
            top: 0;
            left: 15%;
            width: 70%;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(233, 212, 154, 0.75), transparent);
            pointer-events: none;
        }

        .gca-crypto-widget-header {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            margin-bottom: 12px;
            padding: 0 4px;
        }

        .gca-crypto-widget-kicker {
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 0.16em;
            text-transform: uppercase;
            color: #D6B56D;
        }

        .gca-crypto-widget-title {
            font-size: 13px;
            font-weight: 600;
            color: #E9D49A;
        }

        .gca-crypto-widget-frame {
            height: 449px;
            background-color: #080808;
            overflow: hidden;
            box-sizing: border-box;
            border: 1px solid rgba(214, 181, 109, 0.24);
            border-radius: 14px;
            text-align: right;
            line-height: 14px;
            font-size: 12px;
            font-feature-settings: normal;
            text-size-adjust: 100%;
            box-shadow: inset 0 -20px 0 0 #080808;
            padding: 0px;
            margin: 0px;
            width: 100%;
        }

        .gca-crypto-widget-footer {
            color: #968d7a;
            line-height: 14px;
            font-weight: 400;
            font-size: 11px;
            box-sizing: border-box;
            padding: 3px 8px;
            width: 100%;
            font-family: Verdana, Tahoma, Arial, sans-serif;
            background-color: #080808;
        }

        .gca-crypto-widget-footer a {
            font-weight: 600;
            color: #E9D49A;
            text-decoration: none;
            font-size: 11px;
        }

        .gca-crypto-widget-footer a:hover {
            color: #fffaf0;
        }

        /* =========================
           TICKER TAPE
        ========================== */

        .ticker-wrapper {
            padding: 15px 0;
            background: rgba(18, 16, 11, .75);
            border-top: 1px solid rgba(214, 181, 109, .14);
            border-bottom: 1px solid rgba(214, 181, 109, .14);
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
            border-bottom: 1px solid rgba(214, 181, 109, .14);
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
            color: #b6ad99;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .chart-select {
            width: 100%;
            background: #12100b;
            color: #f8f5ec;
            border: 1px solid rgba(214, 181, 109, .24);
            padding: 13px 15px;
            border-radius: 12px;
            outline: none;
            font-size: 13px;
        }

        .chart-select:focus {
            border-color: #E9D49A;
        }

        .chart-select option {
            background: #12100b;
            color: #f8f5ec;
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
            background: linear-gradient(145deg, rgba(25, 22, 15, 0.85), rgba(12, 12, 11, 0.92));
            border: 1px solid rgba(214, 181, 109, .18);
            transition: all .3s ease;
        }

        .info-card:hover {
            transform: translateY(-5px);
            border-color: rgba(214, 181, 109, .45);
        }

        .info-number {
            width: 45px;
            height: 45px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 14px;
            background: rgba(214, 181, 109, .12);
            border: 1px solid rgba(214, 181, 109, .26);
            color: #E9D49A;
            font-size: 19px;
        }

        /* =========================
           CTA
        ========================== */

        .market-cta {
            background:
                radial-gradient(circle at top right, rgba(214, 181, 109, .16), transparent 45%),
                linear-gradient(145deg, rgba(25, 22, 15, 0.92), rgba(12, 12, 11, 0.96));
            border: 1px solid rgba(214, 181, 109, .28);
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
            color: #968d7a;
            transition: color .3s ease;
        }

        .footer-link:hover {
            color: #E9D49A;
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

                        <a href="index.php">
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

                    <span class="text-goldlight uppercase tracking-[.3em] text-xs font-semibold">
                        Global Digital Asset Markets
                    </span>

                </div>


                <h1 class="font-display text-5xl md:text-7xl leading-tight mb-7">

                    Live Market Rates &amp;

                    <span class="gold-text">
                        Asset Overview.
                    </span>

                </h1>


                <p class="text-gray-300 text-base md:text-lg leading-8 max-w-2xl mb-9">

                    Track live cryptocurrency rates and market movements with
                    <strong class="text-goldlight">Globe Capital Assets</strong>—where
                    every investment provides profits tailored to what you choose.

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
         CRYPTO PRICE WIDGET (COINLIB)
    ====================================== -->

    <section class="pt-12 pb-6 px-4 md:px-6">

        <div class="max-w-7xl mx-auto reveal">

            <div class="gca-crypto-widget-wrap">
                <div class="gca-crypto-widget-header">
                    <span class="gca-crypto-widget-kicker">Market Feed</span>
                    <span class="gca-crypto-widget-title">Globe Capital Assets &bull; Live Crypto Prices</span>
                </div>

                <div class="gca-crypto-widget-frame">
                    <div style="height:429px; padding:0px; margin:0px; width:100%;">
                        <iframe
                            src="https://widget.coinlib.io/widget?type=full_v2&theme=dark&cnt=10&pref_coin_id=1505&graph=yes"
                            width="100%"
                            height="425px"
                            scrolling="auto"
                            marginwidth="0"
                            marginheight="0"
                            frameborder="0"
                            border="0"
                            style="border:0;margin:0;padding:0;display:block;"></iframe>
                    </div>
                    <div class="gca-crypto-widget-footer">
                        <a href="https://coinlib.io" target="_blank" rel="nofollow">Coinlib</a>
                    </div>
                </div>
            </div>

        </div>

    </section>


    <!-- =====================================
         LIVE MARKET TICKER
    ====================================== -->

    <section class="ticker-wrapper mt-6">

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

                    <span class="text-goldlight uppercase tracking-[.25em] text-xs font-semibold">
                        Market Intelligence
                    </span>

                    <h2 class="font-display text-3xl md:text-5xl mt-4">

                        Interactive Market

                        <span class="gold-text">
                            Charts
                        </span>

                    </h2>

                    <p class="text-[#b6ad99] text-sm leading-7 mt-4 max-w-xl">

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

                        <p class="text-[#b6ad99] text-xs mt-2">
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
                <div class="px-6 py-5 border-t border-gold/15 flex flex-col md:flex-row justify-between gap-3">

                    <p class="text-[#968d7a] text-xs leading-6">

                        Chart data and market visualisation are provided by TradingView.

                    </p>

                    <a
                        href="https://www.tradingview.com/markets/cryptocurrencies/prices-all/"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="text-goldlight text-xs hover:underline">

                        Explore Market Data ↗

                    </a>

                </div>

            </div>

        </div>

    </section>



    <!-- =====================================
         CRYPTO MARKET OVERVIEW
    ====================================== -->

    <section id="market-overview" class="py-20 px-4 md:px-6 bg-[#0d0c09]">

        <div class="max-w-7xl mx-auto">


            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-10 reveal">

                <div>

                    <span class="text-goldlight uppercase tracking-[.25em] text-xs font-semibold">
                        Digital Asset Overview
                    </span>

                    <h2 class="font-display text-3xl md:text-5xl mt-4">

                        Cryptocurrency

                        <span class="gold-text">
                            Market Overview
                        </span>

                    </h2>

                    <p class="text-[#b6ad99] text-sm leading-7 mt-4 max-w-xl">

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

                        <p class="text-[#b6ad99] text-xs mt-2">
                            Visual market comparison across digital assets.
                        </p>

                    </div>

                    <span class="text-goldlight text-xs">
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

                <span class="text-goldlight uppercase tracking-[.25em] text-xs font-semibold">
                    Understanding the Markets
                </span>

                <h2 class="font-display text-3xl md:text-5xl mt-5">

                    Navigate Markets With

                    <span class="gold-text">
                        Greater Clarity
                    </span>

                </h2>

                <p class="text-[#b6ad99] leading-7 mt-5">

                    Clear market insight helps you plan your portfolio with confidence
                    as every investment provides profits tailored to what you choose.

                </p>

            </div>



            <div class="grid md:grid-cols-3 gap-7">


                <!-- CARD 1 -->
                <div class="info-card reveal">

                    <div class="info-number mb-7">
                        ◈
                    </div>

                    <h3 class="text-lg font-semibold text-white mb-4">
                        Price Analysis
                    </h3>

                    <p class="text-[#b6ad99] text-sm leading-7">

                        Observe how digital asset prices move over different
                        periods and examine patterns in market activity.

                    </p>

                </div>



                <!-- CARD 2 -->
                <div class="info-card reveal">

                    <div class="info-number mb-7">
                        ⌖
                    </div>

                    <h3 class="text-lg font-semibold text-white mb-4">
                        Market Trends
                    </h3>

                    <p class="text-[#b6ad99] text-sm leading-7">

                        Explore market movements and compare the relative
                        performance of different cryptocurrency assets.

                    </p>

                </div>



                <!-- CARD 3 -->
                <div class="info-card reveal">

                    <div class="info-number mb-7">
                        ✧
                    </div>

                    <h3 class="text-lg font-semibold text-white mb-4">
                        Tailored Growth Strategy
                    </h3>

                    <p class="text-[#b6ad99] text-sm leading-7">

                        Pair live market awareness with structured allocation plans
                        designed to deliver profits tailored to the tier and cycle you select.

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

                <span class="text-goldlight text-xs uppercase tracking-[.3em] font-semibold">
                    Globe Capital Assets
                </span>

                <h2 class="font-display text-3xl md:text-5xl mt-6 mb-7">

                    Grow Your Portfolio With

                    <span class="gold-text">
                        Tailored Profit Plans.
                    </span>

                </h2>

                <p class="text-[#b6ad99] leading-8 max-w-2xl mx-auto mb-10">

                    Every investment on Globe Capital Assets provides profits tailored to what
                    you choose—select the plan or hardware allocation that fits your goals
                    and start building steady returns.

                </p>

                <div class="flex flex-wrap justify-center gap-4">

                    <a
                        href="index.php#investment-plans"
                        class="gold-button rounded-full px-9 py-4 text-sm font-semibold">

                        Explore Investment Plans

                    </a>

                    <a
                        href="index.php#mining-hardware"
                        class="outline-button rounded-full px-9 py-4 text-sm font-semibold">

                        View Mining Equipment

                    </a>

                </div>

            </div>

        </div>

    </section>


    <!-- =====================================
         FOOTER
    ====================================== -->

    <footer class="border-t border-gold/15 bg-[#080808] py-12 px-6">

        <div class="max-w-7xl mx-auto flex flex-col md:flex-row items-center justify-between gap-6 text-xs">

            <p class="text-[#968d7a]">
                &copy; <?php echo date('Y'); ?> <strong class="text-goldlight">Globe Capital Assets</strong>. All Rights Reserved.
            </p>

            <div class="flex flex-wrap items-center gap-6">
                <a href="index.php" class="footer-link">Home</a>
                <a href="#market-chart" class="footer-link">Live Charts</a>
                <a href="#market-overview" class="footer-link">Market Heatmap</a>
                <a href="index.php#investment-plans" class="footer-link">Investment Plans</a>
            </div>

        </div>

    </footer>


    <!-- =====================================
         TRADINGVIEW CHART & SCROLL REVEAL
    ====================================== -->

    <script src="https://s3.tradingview.com/tv.js"></script>
    <script>
        let tvWidget = null;

        function renderTradingViewChart(symbol, interval) {
            const container = document.getElementById('tradingview-chart');
            if (!container || typeof TradingView === 'undefined') return;
            container.innerHTML = '';

            tvWidget = new TradingView.widget({
                "autosize": true,
                "symbol": symbol,
                "interval": interval,
                "timezone": "Etc/UTC",
                "theme": "dark",
                "style": "1",
                "locale": "en",
                "toolbar_bg": "#12100b",
                "enable_publishing": false,
                "allow_symbol_change": false,
                "container_id": "tradingview-chart",
                "backgroundColor": "#080808",
                "gridColor": "rgba(214, 181, 109, 0.08)"
            });
        }

        document.addEventListener('DOMContentLoaded', function() {
            const assetSelect = document.getElementById('asset-selector');
            const timeframeSelect = document.getElementById('timeframe-selector');
            const updateBtn = document.getElementById('update-chart');

            const initChart = () => {
                renderTradingViewChart(
                    assetSelect ? assetSelect.value : 'BINANCE:BTCUSDT',
                    timeframeSelect ? timeframeSelect.value : 'D'
                );
            };

            if (typeof TradingView !== 'undefined') {
                initChart();
            } else {
                const tvScript = document.querySelector('script[src="https://s3.tradingview.com/tv.js"]');
                tvScript?.addEventListener('load', initChart);
            }

            updateBtn?.addEventListener('click', initChart);

            const observer = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('visible');
                    }
                });
            }, {
                threshold: 0.12
            });

            document.querySelectorAll('.reveal, .reveal-left, .reveal-right').forEach((el) => {
                observer.observe(el);
            });
        });
    </script>

</body>

</html>