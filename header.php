<style>
    /* =========================================================
     SNC FROSTED GLASS HEADER & NAVIGATION (LIGHT-DARK #16191F)
     ========================================================= */
    .snc-header-wrap {
        position: sticky;
        top: 0;
        z-index: 1030;
        width: 100%;
        background: rgba(22, 25, 31, 0.78);
        backdrop-filter: blur(18px);
        -webkit-backdrop-filter: blur(18px);
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        transition: background 0.3s ease, box-shadow 0.3s ease;
    }

    .snc-header-wrap.is-scrolled {
        background: rgba(18, 21, 26, 0.92);
        box-shadow: 0 12px 32px rgba(0, 0, 0, 0.45);
    }

    /* Slim Top Utility Strip (Google Translate + Subtle Status) */
    .snc-header-top {
        padding: 0.42rem 0;
        background: rgba(15, 17, 22, 0.65);
        border-bottom: 1px solid rgba(255, 255, 255, 0.06);
        font-size: 0.76rem;
        color: #94a3b8;
    }

    .snc-top-inner {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
    }

    .snc-top-status {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        font-size: 0.7rem;
        color: #a1a9b8;
        white-space: nowrap;
    }

    .snc-top-status .dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: #34d399;
        box-shadow: 0 0 8px rgba(52, 211, 153, 0.6);
    }

    /* Straight-Line Row for Google Translate Label + Dropdown */
    .snc-translate-box {
        display: inline-flex;
        align-items: center;
        flex-direction: row;
        flex-wrap: nowrap;
        gap: 0.45rem;
        height: 28px;
        overflow: hidden;
        white-space: nowrap;
    }

    .snc-translate-box #google_translate_element,
    .snc-translate-box .goog-te-gadget {
        display: inline-flex !important;
        align-items: center !important;
        flex-direction: row !important;
        flex-wrap: nowrap !important;
        gap: 0.45rem !important;
        height: 28px !important;
        line-height: 1 !important;
        font-family: inherit !important;
        font-size: 0.72rem !important;
        color: #94a3b8 !important;
        white-space: nowrap !important;
        vertical-align: middle !important;
    }

    .snc-translate-box .goog-te-gadget span,
    .snc-translate-box .goog-te-gadget img {
        display: inline-flex !important;
        align-items: center !important;
        vertical-align: middle !important;
    }

    .snc-translate-box .goog-te-gadget .goog-te-combo {
        display: inline-block !important;
        width: auto !important;
        min-width: 135px;
        max-width: 170px;
        height: 24px !important;
        margin: 0 !important;
        padding: 0.1rem 0.55rem;
        font-size: 0.74rem;
        font-weight: 500;
        color: #e2e8f0;
        background: rgba(255, 255, 255, 0.07);
        border: 1px solid rgba(255, 255, 255, 0.14);
        border-radius: 8px;
        outline: none;
        cursor: pointer;
        vertical-align: middle !important;
    }

    .snc-translate-box .goog-te-gadget .goog-te-combo option {
        background: #16191f;
        color: #f8fafc;
    }

    /* Main Navigation Bar */
    .snc-header-main {
        padding: 0.85rem 0;
    }

    .snc-navbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1.5rem;
        padding: 0;
    }

    .snc-brand img {
        width: 130px;
        height: auto;
        display: block;
        filter: drop-shadow(0 2px 8px rgba(0, 0, 0, 0.35));
    }

    /* Desktop Nav Links */
    .snc-nav-list {
        display: flex;
        align-items: center;
        gap: 0.35rem;
        list-style: none;
        margin: 0;
        padding: 0;
    }

    .snc-nav-item {
        position: relative;
    }

    .snc-nav-link {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        padding: 0.55rem 0.95rem;
        font-size: 0.82rem;
        font-weight: 500;
        letter-spacing: 0.07em;
        text-transform: uppercase;
        color: #cbd5e1;
        text-decoration: none;
        border-radius: 10px;
        transition: color 0.2s ease, background 0.2s ease;
    }

    .snc-nav-link:hover,
    .snc-nav-link.active {
        color: #ffffff;
        background: rgba(255, 255, 255, 0.06);
    }

    .snc-nav-link.active {
        color: #93c5fd;
    }

    /* Frosted Glass Dropdown Menu */
    .snc-dropdown-menu {
        position: absolute;
        top: calc(100% + 10px);
        left: 0;
        min-width: 220px;
        padding: 0.5rem;
        list-style: none;
        background: rgba(22, 25, 31, 0.94);
        backdrop-filter: blur(18px);
        -webkit-backdrop-filter: blur(18px);
        border: 1px solid rgba(255, 255, 255, 0.12);
        border-radius: 14px;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.55);
        opacity: 0;
        visibility: hidden;
        transform: translateY(8px);
        transition: all 0.24s cubic-bezier(0.16, 1, 0.3, 1);
        z-index: 1050;
    }

    .snc-nav-item:hover>.snc-dropdown-menu,
    .snc-nav-item:focus-within>.snc-dropdown-menu {
        opacity: 1;
        visibility: visible;
        transform: translateY(0);
    }

    .snc-dropdown-menu li a {
        display: block;
        padding: 0.62rem 0.95rem;
        font-size: 0.8rem;
        font-weight: 500;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        color: #cbd5e1;
        text-decoration: none;
        border-radius: 9px;
        transition: background 0.2s ease, color 0.2s ease;
    }

    .snc-dropdown-menu li a:hover {
        background: rgba(59, 130, 246, 0.16);
        color: #ffffff;
    }

    /* Right Action Controls */
    .snc-header-actions {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    /* Frosted Blur Transparent Button */
    .btn-frost-nav {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.65rem 1.35rem;
        font-size: 0.8rem;
        font-weight: 600;
        letter-spacing: 0.07em;
        text-transform: uppercase;
        color: #ffffff;
        background: rgba(255, 255, 255, 0.08);
        backdrop-filter: blur(16px);
        -webkit-backdrop-filter: blur(16px);
        border: 1px solid rgba(255, 255, 255, 0.2);
        border-radius: 11px;
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.25), inset 0 1px 0 rgba(255, 255, 255, 0.14);
        text-decoration: none;
        transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .btn-frost-nav:hover {
        background: rgba(59, 130, 246, 0.24);
        border-color: rgba(147, 197, 253, 0.55);
        box-shadow: 0 0 22px rgba(59, 130, 246, 0.25);
        color: #ffffff;
        transform: translateY(-1px);
    }

    .btn-frost-nav i {
        font-size: 1rem;
        transition: transform 0.2s ease;
    }

    .btn-frost-nav:hover i {
        transform: translateX(2px);
    }

    /* Mobile Hamburger Toggle */
    .snc-mobile-toggle {
        display: none;
        align-items: center;
        gap: 0.5rem;
        padding: 0.55rem 0.9rem;
        background: rgba(255, 255, 255, 0.07);
        backdrop-filter: blur(12px);
        border: 1px solid rgba(255, 255, 255, 0.16);
        border-radius: 10px;
        color: #ffffff;
        font-size: 0.82rem;
        font-weight: 500;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        cursor: pointer;
    }

    /* Lock body scroll when mobile menu is open */
    body.snc-drawer-locked {
        overflow: hidden !important;
        touch-action: none;
    }

    /* Mobile Responsive Fixed Dropdown / Overlay Menu */
    @media (max-width: 991px) {
        .snc-mobile-toggle {
            display: inline-flex;
        }

        .snc-header-actions {
            display: none;
        }

        .snc-nav-drawer {
            position: fixed;
            inset: 0;
            width: 100vw;
            height: 100vh;
            height: 100dvh;
            padding: 1.5rem 1.35rem 2rem;
            background: rgba(18, 21, 26, 0.98);
            backdrop-filter: blur(22px);
            -webkit-backdrop-filter: blur(22px);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
            transform: translateY(-10px);
            transition: opacity 0.26s ease, transform 0.26s cubic-bezier(0.16, 1, 0.3, 1), visibility 0.26s ease;
            z-index: 1200;
            overflow-y: auto;
            overscroll-behavior: contain;
        }

        .snc-nav-drawer.is-open {
            opacity: 1;
            visibility: visible;
            pointer-events: auto;
            transform: translateY(0);
        }

        .snc-drawer-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding-bottom: 1.15rem;
            margin-bottom: 1.15rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.09);
        }

        .snc-drawer-close {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.16);
            color: #ffffff;
            font-size: 1.25rem;
            cursor: pointer;
        }

        .snc-nav-list {
            flex-direction: column;
            align-items: stretch;
            gap: 0.35rem;
        }

        .snc-nav-link {
            justify-content: space-between;
            padding: 0.8rem 0.95rem;
        }

        .snc-dropdown-menu {
            position: static;
            opacity: 1;
            visibility: visible;
            transform: none;
            box-shadow: none;
            margin-top: 0.35rem;
            margin-left: 0.75rem;
            background: rgba(255, 255, 255, 0.035);
            border-color: rgba(255, 255, 255, 0.08);
        }

        .snc-drawer-footer {
            padding-top: 1.35rem;
            margin-top: 1.5rem;
            border-top: 1px solid rgba(255, 255, 255, 0.09);
            display: flex;
            flex-direction: column;
            gap: 0.65rem;
        }

        .snc-drawer-footer .btn-frost-nav {
            justify-content: center;
            width: 100%;
        }
    }
</style>

<header class="header-wrap style2 snc-header-wrap" id="sncMainHeader">
    <!-- Slim Top Bar -->
    <div class="snc-header-top">
        <div class="container">
            <div class="snc-top-inner">
                <div class="snc-top-status">
                    <span class="dot"></span>
                    <span>Global Client Desk &bull; 24/7 Operational</span>
                </div>

                <div class="snc-translate-box">
                    <div id="google_translate_element"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Frosted Navigation -->
    <div class="snc-header-main">
        <div class="container">
            <nav class="snc-navbar" aria-label="Primary Navigation">
                <!-- Brand Logo -->
                <a class="snc-brand" href="/">
                    <img src="assets/img/edited.png" alt="Sovereign Nexar Capital Logo">
                </a>

                <!-- Navigation Links (Desktop + Fixed Mobile Menu) -->
                <div class="snc-nav-drawer" id="sncNavDrawer">
                    <div>
                        <!-- Mobile Drawer Top -->
                        <div class="snc-drawer-head d-lg-none">
                            <img src="assets/img/edited.png" alt="Logo" style="width: 110px;">
                            <button type="button" class="snc-drawer-close" id="sncDrawerClose" aria-label="Close menu">
                                <i class="ri-close-line"></i>
                            </button>
                        </div>

                        <ul class="snc-nav-list">
                            <li class="snc-nav-item">
                                <a href="./" class="snc-nav-link active">Home</a>
                            </li>
                            <li class="snc-nav-item">
                                <a href="about-us" class="snc-nav-link">About Us</a>
                            </li>
                            <li class="snc-nav-item">
                                <a href="chart/" class="snc-nav-link">Live Chart</a>
                            </li>
                            <li class="snc-nav-item">
                                <a href="javascript:void(0)" class="snc-nav-link">
                                    <span>Pages</span>
                                    <i class="ri-arrow-down-s-line"></i>
                                </a>
                                <ul class="snc-dropdown-menu">
                                    <li><a href="faq/">FAQ</a></li>
                                    <li><a href="terms-of-service/">Terms of Service</a></li>
                                    <li><a href="privacy-policy/">Privacy Policy</a></li>
                                </ul>
                            </li>
                            <li class="snc-nav-item">
                                <a href="contact-us" class="snc-nav-link">Contact Us</a>
                            </li>
                        </ul>
                    </div>

                    <!-- Mobile Menu Footer Action -->
                    <div class="snc-drawer-footer d-lg-none">
                        <a href="./account/" class="btn-frost-nav">
                            <span>My Account</span>
                            <i class="ri-arrow-right-s-line"></i>
                        </a>
                    </div>
                </div>

                <!-- Desktop Right Action -->
                <div class="snc-header-actions">
                    <a href="./account/" class="btn-frost-nav">
                        <span>My Account</span>
                        <i class="ri-arrow-right-s-line"></i>
                    </a>
                </div>

                <!-- Mobile Menu Button -->
                <button type="button" class="snc-mobile-toggle" id="sncMobileToggle" aria-label="Open menu">
                    <i class="ri-menu-line"></i>
                    <span>Menu</span>
                </button>
            </nav>
        </div>
    </div>
</header>

<script>
    document.addEventListener("DOMContentLoaded", () => {
        const header = document.getElementById("sncMainHeader");
        const drawer = document.getElementById("sncNavDrawer");
        const openBtn = document.getElementById("sncMobileToggle");
        const closeBtn = document.getElementById("sncDrawerClose");

        function openDrawer() {
            drawer?.classList.add("is-open");
            document.body.classList.add("snc-drawer-locked");
        }

        function closeDrawer() {
            drawer?.classList.remove("is-open");
            document.body.classList.remove("snc-drawer-locked");
        }

        // Subtle elevation on scroll
        window.addEventListener("scroll", () => {
            if (window.scrollY > 24) {
                header?.classList.add("is-scrolled");
            } else {
                header?.classList.remove("is-scrolled");
            }
        }, {
            passive: true
        });

        openBtn?.addEventListener("click", openDrawer);
        closeBtn?.addEventListener("click", closeDrawer);

        // Close menu when clicking a link inside it
        drawer?.querySelectorAll("a[href]").forEach((link) => {
            if (link.getAttribute("href") !== "javascript:void(0)") {
                link.addEventListener("click", closeDrawer);
            }
        });

        // Close drawer when clicking outside
        document.addEventListener("click", (e) => {
            if (drawer?.classList.contains("is-open") && !drawer.contains(e.target) && !openBtn?.contains(e.target)) {
                closeDrawer();
            }
        });

        // Ensure scroll lock resets if resized to desktop
        window.addEventListener("resize", () => {
            if (window.innerWidth >= 992) {
                closeDrawer();
            }
        }, {
            passive: true
        });
    });
</script>