<?php
include('../log.php');
include('../included/head.php');

?>

<body>

   <?php
   include('../loader.php');
   ?>


   <div class="switch-theme-mode">
      <label id="switch" class="switch">
         <input type="checkbox" onchange="toggleTheme()" id="slider">
         <span class="slider round"></span>
      </label>
   </div>


   <div class="page-wrapper">

      <?php
      include('../included/header.php');
      ?>
      <div class="switch-theme-mode">
         <label id="switch" class="switch">
            <input type="checkbox" onchange="toggleTheme()" id="slider">
            <span class="slider round"></span>
         </label>
      </div>


      <div class="page-wrapper">


         <style>
            /* =========================================================
      SNC FAQ PAGE (LIGHT-DARK #16191F + FROSTED GLASS)
      ========================================================= */
            .snc-faq-page {
               background-color: #16191f;
               color: #f8fafc;
               overflow: hidden;
            }

            /* 1. Architectural Page Header / Breadcrumb */
            .snc-page-banner {
               position: relative;
               padding: 7.5rem 0 4.5rem;
               background-color: #16191f;
               background-image:
                  radial-gradient(ellipse at 20% 20%, rgba(59, 130, 246, 0.12) 0%, transparent 55%),
                  linear-gradient(rgba(255, 255, 255, 0.025) 1px, transparent 1px),
                  linear-gradient(90deg, rgba(255, 255, 255, 0.025) 1px, transparent 1px);
               background-size: 100% 100%, 44px 44px, 44px 44px;
               border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            }

            /* Reset any legacy offset between sticky header and banner */
            body {
               margin-top: 0 !important;
               padding-top: 0 !important;
               top: 0 !important;
            }

            .page-wrapper,
            .content-wrapper {
               margin-top: 0 !important;
               padding-top: 0 !important;
            }

            section.snc-page-banner,
            .snc-page-banner {
               margin-top: 0 !important;
               padding-top: 4.5rem;
            }

            /* Hide Google Translate top banner bar if it pushes body down */
            .goog-te-banner-frame.skiptranslate,
            .skiptranslate>iframe {
               display: none !important;
            }

            .snc-breadcrumb-pill {
               display: inline-flex;
               align-items: center;
               gap: 0.6rem;
               padding: 0.42rem 1rem;
               margin-bottom: 1.25rem;
               list-style: none;
               font-size: 0.78rem;
               font-weight: 500;
               letter-spacing: 0.08em;
               text-transform: uppercase;
               color: #a1a9b8;
               background: rgba(255, 255, 255, 0.05);
               backdrop-filter: blur(12px);
               -webkit-backdrop-filter: blur(12px);
               border: 1px solid rgba(255, 255, 255, 0.12);
               border-radius: 999px;
            }

            .snc-breadcrumb-pill li a {
               color: #93c5fd;
               text-decoration: none;
               transition: color 0.2s ease;
            }

            .snc-breadcrumb-pill li a:hover {
               color: #ffffff;
            }

            .snc-breadcrumb-pill li+li::before {
               content: "/";
               margin-right: 0.6rem;
               color: #64748b;
            }

            .snc-page-banner h1 {
               font-size: clamp(2.1rem, 3.8vw, 3rem);
               font-weight: 600;
               letter-spacing: -0.025em;
               color: #ffffff;
               margin-bottom: 0.75rem;
            }

            .snc-page-banner p {
               font-size: 1.02rem;
               line-height: 1.65;
               color: #a1a9b8;
               max-width: 600px;
               margin: 0;
            }

            /* 2. Main FAQ Section */
            .snc-faq-section {
               position: relative;
               padding: 5.5rem 0 6.5rem;
               background-color: #16191f;
               background-image: radial-gradient(ellipse at 50% 0%, rgba(96, 165, 250, 0.07) 0%, transparent 65%);
               border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            }

            /* Left Visual Frame */
            .snc-faq-visual {
               position: relative;
               padding: 1.5rem;
               background: rgba(255, 255, 255, 0.035);
               backdrop-filter: blur(16px);
               -webkit-backdrop-filter: blur(16px);
               border: 1px solid rgba(255, 255, 255, 0.1);
               border-radius: 24px;
               box-shadow: 0 22px 45px rgba(0, 0, 0, 0.28), inset 0 1px 0 rgba(255, 255, 255, 0.08);
            }

            .snc-faq-shape {
               position: absolute;
               top: -16px;
               left: -16px;
               max-width: 150px;
               opacity: 0.16;
               filter: grayscale(100%);
               pointer-events: none;
            }

            .snc-faq-visual img.snc-faq-main-img {
               width: 100%;
               height: auto;
               border-radius: 16px;
               filter: brightness(0.92) contrast(1.04);
               display: block;
            }

            .snc-faq-help-card {
               margin-top: 1.25rem;
               padding: 1.35rem 1.5rem;
               display: flex;
               align-items: center;
               justify-content: space-between;
               flex-wrap: wrap;
               gap: 1rem;
               background: rgba(255, 255, 255, 0.045);
               border: 1px solid rgba(255, 255, 255, 0.1);
               border-radius: 16px;
            }

            .snc-faq-help-card h4 {
               font-size: 1rem;
               font-weight: 600;
               color: #ffffff;
               margin: 0 0 0.25rem;
            }

            .snc-faq-help-card p {
               font-size: 0.85rem;
               color: #a1a9b8;
               margin: 0;
            }

            /* Frosted Blur Transparent Button */
            .btn-frost-faq {
               display: inline-flex;
               align-items: center;
               gap: 0.55rem;
               padding: 0.72rem 1.35rem;
               font-size: 0.78rem;
               font-weight: 600;
               letter-spacing: 0.07em;
               text-transform: uppercase;
               color: #ffffff;
               background: rgba(255, 255, 255, 0.08);
               backdrop-filter: blur(14px);
               -webkit-backdrop-filter: blur(14px);
               border: 1px solid rgba(255, 255, 255, 0.2);
               border-radius: 11px;
               text-decoration: none;
               transition: all 0.25s ease;
            }

            .btn-frost-faq:hover {
               background: rgba(59, 130, 246, 0.24);
               border-color: rgba(147, 197, 253, 0.55);
               box-shadow: 0 0 22px rgba(59, 130, 246, 0.24);
               color: #ffffff;
               transform: translateY(-2px);
            }

            /* Right Column Header */
            .snc-kicker {
               display: inline-flex;
               align-items: center;
               gap: 0.65rem;
               font-size: 0.76rem;
               font-weight: 500;
               letter-spacing: 0.16em;
               text-transform: uppercase;
               color: #a1a9b8;
               margin-bottom: 0.85rem;
            }

            .snc-kicker::before {
               content: "";
               width: 24px;
               height: 1px;
               background: rgba(147, 197, 253, 0.55);
            }

            .snc-faq-heading h2 {
               font-size: clamp(1.8rem, 3vw, 2.4rem);
               font-weight: 600;
               line-height: 1.22;
               letter-spacing: -0.025em;
               color: #ffffff;
               margin-bottom: 2rem;
            }

            .snc-faq-heading h2 span {
               color: #93c5fd;
               font-weight: 500;
            }

            /* Frosted Glass Accordion Items */
            .snc-accordion .accordion-item {
               position: relative;
               background: rgba(255, 255, 255, 0.04);
               backdrop-filter: blur(14px);
               -webkit-backdrop-filter: blur(14px);
               border: 1px solid rgba(255, 255, 255, 0.1);
               border-radius: 16px !important;
               margin-bottom: 0.9rem;
               overflow: hidden;
               box-shadow: 0 12px 28px rgba(0, 0, 0, 0.18);
               transition: border-color 0.25s ease, background 0.25s ease;
            }

            .snc-accordion .accordion-item:hover {
               border-color: rgba(147, 197, 253, 0.32);
               background: rgba(255, 255, 255, 0.055);
            }

            .snc-accordion .accordion-header {
               position: relative;
               margin: 0;
               overflow: hidden;
            }

            .snc-accordion .accordion-header::before,
            .snc-accordion .accordion-header::after {
               content: none !important;
               display: none !important;
            }

            /* Eliminate any expanding oval/pill overlay on FAQ buttons */
            .snc-accordion .accordion-button,
            .snc-accordion .accordion-button:hover,
            .snc-accordion .accordion-button:focus,
            .snc-accordion .accordion-button:focus-visible,
            .snc-accordion .accordion-button:active,
            .snc-accordion .accordion-button.collapsed,
            .snc-accordion .accordion-button:not(.collapsed) {
               position: relative;
               width: 100%;
               display: flex;
               align-items: center;
               gap: 0.95rem;
               padding: 1.15rem 1.35rem;
               background: transparent !important;
               background-color: transparent !important;
               background-image: none !important;
               color: #ffffff !important;
               font-size: 0.98rem;
               font-weight: 600;
               line-height: 1.45;
               text-align: left;
               border: none !important;
               border-radius: 0 !important;
               box-shadow: none !important;
               outline: none !important;
               transform: none !important;
               animation: none !important;
               overflow: hidden;
               cursor: pointer;
            }

            .snc-accordion .accordion-button::before,
            .snc-accordion .accordion-button::after,
            .snc-accordion .accordion-button:hover::before,
            .snc-accordion .accordion-button:hover::after,
            .snc-accordion .accordion-button:focus::before,
            .snc-accordion .accordion-button:focus::after,
            .snc-accordion .accordion-button:active::before,
            .snc-accordion .accordion-button:active::after,
            .snc-accordion .accordion-button.collapsed::before,
            .snc-accordion .accordion-button.collapsed::after,
            .snc-accordion .accordion-button:not(.collapsed)::before,
            .snc-accordion .accordion-button:not(.collapsed)::after,
            .snc-accordion .accordion-button>span::before,
            .snc-accordion .accordion-button>span::after {
               content: none !important;
               display: none !important;
               width: 0 !important;
               height: 0 !important;
               background: none !important;
               border-radius: 0 !important;
               box-shadow: none !important;
               transform: none !important;
               animation: none !important;
            }

            .snc-accordion .accordion-button>span:last-child {
               position: relative;
               z-index: 2;
               background: transparent !important;
               color: #ffffff !important;
            }

            .snc-toggle-badge {
               position: relative;
               z-index: 2;
               flex-shrink: 0;
               width: 30px;
               height: 30px;
               border-radius: 9px;
               display: inline-flex;
               align-items: center;
               justify-content: center;
               font-size: 1rem;
               color: #93c5fd;
               background: rgba(59, 130, 246, 0.14);
               border: 1px solid rgba(147, 197, 253, 0.26);
               transition: background 0.2s ease, color 0.2s ease;
            }

            .snc-accordion .accordion-button:not(.collapsed) .snc-toggle-badge {
               background: rgba(59, 130, 246, 0.28);
               color: #ffffff;
            }

            .snc-accordion .accordion-button .minus {
               display: none;
            }

            .snc-accordion .accordion-button:not(.collapsed) .plus {
               display: none;
            }

            .snc-accordion .accordion-button:not(.collapsed) .minus {
               display: inline-block;
            }

            .snc-faq-body {
               padding: 0.15rem 1.35rem 1.35rem 3.9rem;
               font-size: 0.91rem;
               line-height: 1.72;
               color: #aeb6c4;
               border-top: 1px solid rgba(255, 255, 255, 0.06);
            }

            .snc-faq-body p {
               margin-top: 0.85rem;
               margin-bottom: 0.75rem;
            }

            .snc-faq-body p:last-child {
               margin-bottom: 0;
            }

            .snc-faq-body ul,
            .snc-faq-body ol {
               padding-left: 1.15rem;
               margin: 0.65rem 0;
            }

            .snc-faq-body li {
               margin-bottom: 0.45rem;
            }

            .snc-faq-body strong {
               color: #ffffff;
               font-weight: 600;
            }

            @media (max-width: 991px) {
               .snc-faq-visual {
                  margin-bottom: 2.75rem;
               }

               .snc-faq-body {
                  padding-left: 1.35rem;
               }
            }
         </style>

         <div class="content-wrapper snc-faq-page">

            <!-- 1. Editorial Page Banner & Breadcrumb -->
            <section class="snc-page-banner">
               <div class="container">
                  <ul class="snc-breadcrumb-pill">
                     <li><a href="/">Home</a></li>
                     <li>FAQ</li>
                  </ul>
                  <h1>Frequently Asked Questions</h1>
                  <p>
                     Clear answers regarding account setup, platform access, security protocols, and liquidity settlement.
                  </p>
               </div>
            </section>

            <!-- 2. Main FAQ Section -->
            <section class="faq-wrap style1 snc-faq-section">
               <div class="container">
                  <div class="row gx-5 align-items-start">

                     <!-- Left Visual & Direct Desk Prompt -->
                     <div class="col-lg-5 mb-4 mb-lg-0">
                        <div class="snc-faq-visual">
                           <img src="../assets/img/about/faq-shape-1.png" alt="Decorative Shape" class="faq-shape-one snc-faq-shape">
                           <img src="../assets/img/about/faq-img-1.png" alt="Client Support & Guidance" class="snc-faq-main-img moveHorizontal">

                           <div class="snc-faq-help-card">
                              <div>
                                 <h4>Still Have Questions?</h4>
                                 <p>Our client desk is available 24/7 for account assistance.</p>
                              </div>
                              <a href="../contact-us" class="btn-frost-faq">
                                 <span>Contact Desk</span>
                                 <i class="ri-arrow-right-s-line"></i>
                              </a>
                           </div>
                        </div>
                     </div>

                     <!-- Right Frosted Glass Accordion -->
                     <div class="col-lg-7">
                        <div class="snc-faq-heading">
                           <div class="snc-kicker">Knowledge Base</div>
                           <h2>Answers for <span>Account Holders</span></h2>
                        </div>

                        <div class="accordion snc-accordion" id="accordionExample">

                           <!-- Q1 -->
                           <div class="accordion-item">
                              <h2 class="accordion-header" id="headingOne">
                                 <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                    <span class="snc-toggle-badge">
                                       <i class="ri-add-line plus"></i>
                                       <i class="ri-subtract-line minus"></i>
                                    </span>
                                    <span>How do I register an account with <?php echo $siteName; ?>?</span>
                                 </button>
                              </h2>
                              <div id="collapseOne" class="accordion-collapse collapse show"
                                 aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                                 <div class="snc-faq-body">
                                    <ul>
                                       <li>If you are already enrolled with Sovereign Nexar Capital, sign in using your username or account ID and password through the <?php echo $siteName; ?> portal.</li>
                                       <li>If you do not yet have an account, complete a new profile registration to get started.</li>
                                       <li>Once signed in, Android and iOS browser users can access deposit and allocation options directly from their dashboard and submit withdrawal requests whenever needed.</li>
                                    </ul>
                                 </div>
                              </div>
                           </div>

                           <!-- Q2 -->
                           <div class="accordion-item">
                              <h2 class="accordion-header" id="headingTwo">
                                 <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                    <span class="snc-toggle-badge">
                                       <i class="ri-add-line plus"></i>
                                       <i class="ri-subtract-line minus"></i>
                                    </span>
                                    <span>How do I access the <?php echo $siteName; ?> mobile app or web platform?</span>
                                 </button>
                              </h2>
                              <div id="collapseTwo" class="accordion-collapse collapse"
                                 aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
                                 <div class="snc-faq-body">
                                    <p>
                                       Our dedicated mobile application is currently in development and will roll out for both Android and iOS devices.
                                    </p>
                                    <ol>
                                       <li>The Android release will be published on the Google Play Store upon launch.</li>
                                       <li>The iPhone and iPad versions will be available via the Apple App Store.</li>
                                       <li>Initial app releases will launch in English.</li>
                                       <li>iPhone, iPod Touch, and iPad are trademarks of Apple Inc.</li>
                                       <li>External store links, once available, may direct you outside the main web portal.</li>
                                    </ol>
                                    <p>
                                       In the meantime, the web platform is live, encrypted, and fully operational. Visit <strong>Sovereign Nexar Capital</strong> to manage your account seamlessly.
                                    </p>
                                 </div>
                              </div>
                           </div>

                           <!-- Q3 -->
                           <div class="accordion-item">
                              <h2 class="accordion-header" id="headingThree">
                                 <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                    <span class="snc-toggle-badge">
                                       <i class="ri-add-line plus"></i>
                                       <i class="ri-subtract-line minus"></i>
                                    </span>
                                    <span>Is using Sovereign Nexar Capital secure?</span>
                                 </button>
                              </h2>
                              <div id="collapseThree" class="accordion-collapse collapse"
                                 aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                                 <div class="snc-faq-body">
                                    <p>
                                       Yes. <?php echo $siteName; ?> employs industry-standard security controls to safeguard both account data and client allocations—including credential protection, a three-attempt login lockout mechanism, transport and storage encryption, and layered firewall defenses.
                                    </p>
                                 </div>
                              </div>
                           </div>

                           <!-- Q4 -->
                           <div class="accordion-item">
                              <h2 class="accordion-header" id="headingFour">
                                 <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
                                    <span class="snc-toggle-badge">
                                       <i class="ri-add-line plus"></i>
                                       <i class="ri-subtract-line minus"></i>
                                    </span>
                                    <span>How do I request a withdrawal?</span>
                                 </button>
                              </h2>
                              <div id="collapseFour" class="accordion-collapse collapse"
                                 aria-labelledby="headingFour" data-bs-parent="#accordionExample">
                                 <div class="snc-faq-body">
                                    <p>
                                       Withdrawal requests can be initiated directly from your account dashboard. Enter your desired withdrawal amount, confirm your designated destination details, and submit—requests are reviewed and processed within the applicable tier window.
                                    </p>
                                 </div>
                              </div>
                           </div>

                           <!-- Q5 -->
                           <div class="accordion-item">
                              <h2 class="accordion-header" id="headingFive">
                                 <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapseFive" aria-expanded="false" aria-controls="collapseFive">
                                    <span class="snc-toggle-badge">
                                       <i class="ri-add-line plus"></i>
                                       <i class="ri-subtract-line minus"></i>
                                    </span>
                                    <span>How long does withdrawal settlement take?</span>
                                 </button>
                              </h2>
                              <div id="collapseFive" class="accordion-collapse collapse"
                                 aria-labelledby="headingFive" data-bs-parent="#accordionExample">
                                 <div class="snc-faq-body">
                                    <p>
                                       Settlement timing varies by allocation tier and settlement rail, with most standard requests completed within 24 to 72 hours.
                                    </p>
                                 </div>
                              </div>
                           </div>

                           <!-- Q6 -->
                           <div class="accordion-item">
                              <h2 class="accordion-header" id="headingSix">
                                 <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapseSix" aria-expanded="false" aria-controls="collapseSix">
                                    <span class="snc-toggle-badge">
                                       <i class="ri-add-line plus"></i>
                                       <i class="ri-subtract-line minus"></i>
                                    </span>
                                    <span>How can I track my portfolio performance?</span>
                                 </button>
                              </h2>
                              <div id="collapseSix" class="accordion-collapse collapse"
                                 aria-labelledby="headingSix" data-bs-parent="#accordionExample">
                                 <div class="snc-faq-body">
                                    <p>
                                       You can monitor allocation status, balance updates, and transaction records in real time directly inside your account dashboard.
                                    </p>
                                 </div>
                              </div>
                           </div>

                           <!-- Q7 -->
                           <div class="accordion-item">
                              <h2 class="accordion-header" id="headingSeven">
                                 <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapseSeven" aria-expanded="false" aria-controls="collapseSeven">
                                    <span class="snc-toggle-badge">
                                       <i class="ri-add-line plus"></i>
                                       <i class="ri-subtract-line minus"></i>
                                    </span>
                                    <span>How is my personal information protected?</span>
                                 </button>
                              </h2>
                              <div id="collapseSeven" class="accordion-collapse collapse"
                                 aria-labelledby="headingSeven" data-bs-parent="#accordionExample">
                                 <div class="snc-faq-body">
                                    <p>
                                       We protect personal data using encryption, network firewalls, and strict access controls, and we do not sell or share client information with unauthorized third parties.
                                    </p>
                                 </div>
                              </div>
                           </div>

                           <!-- Q8 -->
                           <div class="accordion-item">
                              <h2 class="accordion-header" id="headingEight">
                                 <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapseEight" aria-expanded="false" aria-controls="collapseEight">
                                    <span class="snc-toggle-badge">
                                       <i class="ri-add-line plus"></i>
                                       <i class="ri-subtract-line minus"></i>
                                    </span>
                                    <span>What should I do if I spot unusual account activity?</span>
                                 </button>
                              </h2>
                              <div id="collapseEight" class="accordion-collapse collapse"
                                 aria-labelledby="headingEight" data-bs-parent="#accordionExample">
                                 <div class="snc-faq-body">
                                    <p>
                                       If you notice unfamiliar sign-ins or unauthorized activity, notify our client support desk immediately through our official contact channels so your account can be reviewed and secured right away.
                                    </p>
                                 </div>
                              </div>
                           </div>

                        </div>
                     </div>

                  </div>
               </div>
            </section>

         </div>
         <?php
         include('../customersupport.php');
         ?>

         <?php
         include('../included/footer.php')
         ?>