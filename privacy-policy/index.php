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



      <style>
         /* =========================================================
     SNC PRIVACY POLICY PAGE (LIGHT-DARK #16191F + GLASS)
     ========================================================= */
         .snc-privacy-page {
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

         /* Reset any legacy offset between sticky header and About Us banner */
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
            /* adjust to taste, or keep 7.5rem once flush */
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
            max-width: 620px;
            margin: 0;
         }

         /* 2. Privacy Content Section */
         .snc-privacy-section {
            position: relative;
            padding: 5.5rem 0 6.5rem;
            background-color: #16191f;
            background-image: radial-gradient(ellipse at 50% 0%, rgba(96, 165, 250, 0.08) 0%, transparent 65%);
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
         }

         /* Quick Jump Navigation Strip */
         .snc-privacy-nav {
            display: flex;
            flex-wrap: wrap;
            gap: 0.6rem;
            padding: 1.1rem 1.25rem;
            margin-bottom: 2rem;
            background: rgba(255, 255, 255, 0.04);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 18px;
         }

         .snc-privacy-pill {
            padding: 0.45rem 0.9rem;
            font-size: 0.78rem;
            font-weight: 500;
            color: #cbd5e1;
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 10px;
            text-decoration: none;
            transition: all 0.22s ease;
         }

         .snc-privacy-pill:hover {
            color: #ffffff;
            background: rgba(59, 130, 246, 0.18);
            border-color: rgba(147, 197, 253, 0.42);
         }

         /* Frosted Glass Policy Card */
         .snc-privacy-card {
            padding: 2.15rem 2rem;
            margin-bottom: 1.5rem;
            background: rgba(255, 255, 255, 0.045);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.11);
            border-radius: 22px;
            box-shadow: 0 18px 36px rgba(0, 0, 0, 0.24), inset 0 1px 0 rgba(255, 255, 255, 0.08);
            scroll-margin-top: 110px;
            transition: border-color 0.25s ease, background 0.25s ease;
         }

         .snc-privacy-card:hover {
            border-color: rgba(147, 197, 253, 0.32);
            background: rgba(255, 255, 255, 0.058);
         }

         .snc-privacy-head {
            display: flex;
            align-items: center;
            gap: 0.85rem;
            padding-bottom: 1rem;
            margin-bottom: 1.25rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
         }

         .snc-privacy-num {
            flex-shrink: 0;
            padding: 0.28rem 0.68rem;
            font-size: 0.72rem;
            font-weight: 600;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: #93c5fd;
            background: rgba(59, 130, 246, 0.14);
            border: 1px solid rgba(147, 197, 253, 0.26);
            border-radius: 8px;
         }

         .snc-privacy-head h3 {
            font-size: 1.28rem;
            font-weight: 600;
            letter-spacing: -0.015em;
            color: #ffffff;
            margin: 0;
         }

         .snc-privacy-card p {
            font-size: 0.94rem;
            line-height: 1.78;
            color: #aeb6c4;
            margin-bottom: 1rem;
         }

         .snc-privacy-card p:last-child {
            margin-bottom: 0;
         }

         /* Clean Feature List — Zero White Ovals or Circles */
         .snc-privacy-list {
            list-style: none !important;
            padding-left: 0 !important;
            margin: 1rem 0 0.25rem;
         }

         .snc-privacy-list li {
            position: relative;
            display: flex;
            align-items: flex-start;
            gap: 0.75rem;
            margin-bottom: 0.85rem;
            padding-left: 0 !important;
            font-size: 0.93rem;
            line-height: 1.72;
            color: #cbd5e1;
            background: transparent !important;
         }

         .snc-privacy-list li:last-child {
            margin-bottom: 0;
         }

         .snc-privacy-list li::before,
         .snc-privacy-list li::after {
            content: none !important;
            background: none !important;
            border-radius: 0 !important;
            box-shadow: none !important;
         }

         .snc-privacy-list li i {
            flex-shrink: 0;
            color: #60a5fa;
            font-size: 1.05rem;
            margin-top: 0.25rem;
         }

         /* Bottom Support Banner */
         .snc-privacy-footer {
            margin-top: 2rem;
            padding: 1.85rem 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 1.25rem;
            background: rgba(255, 255, 255, 0.045);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 20px;
         }

         .snc-privacy-footer h4 {
            font-size: 1.05rem;
            font-weight: 600;
            color: #ffffff;
            margin: 0 0 0.25rem;
         }

         .snc-privacy-footer p {
            font-size: 0.88rem;
            color: #a1a9b8;
            margin: 0;
         }

         .btn-frost-privacy {
            display: inline-flex;
            align-items: center;
            gap: 0.6rem;
            padding: 0.82rem 1.65rem;
            font-size: 0.82rem;
            font-weight: 600;
            letter-spacing: 0.07em;
            text-transform: uppercase;
            color: #ffffff;
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 11px;
            text-decoration: none;
            transition: all 0.25s ease;
         }

         .btn-frost-privacy:hover {
            background: rgba(59, 130, 246, 0.24);
            border-color: rgba(147, 197, 253, 0.55);
            box-shadow: 0 0 22px rgba(59, 130, 246, 0.24);
            color: #ffffff;
            transform: translateY(-2px);
         }
      </style>

      <div class="content-wrapper snc-privacy-page">

         <!-- 1. Editorial Page Banner & Breadcrumb -->
         <section class="snc-page-banner">
            <div class="container">
               <ul class="snc-breadcrumb-pill">
                  <li><a href="/">Home</a></li>
                  <li>Privacy Policy</li>
               </ul>
               <h1>Privacy Policy</h1>
               <p>
                  How <?php echo $siteName; ?> collects, protects, and manages personal and portal information across our platform.
               </p>
            </div>
         </section>

         <!-- 2. Privacy Clauses Section -->
         <section class="terms-wrap snc-privacy-section">
            <div class="container">
               <div class="row gx-5">
                  <div class="col-lg-12">

                     <!-- Quick Jump Navigation -->
                     <div class="snc-privacy-nav" aria-label="Jump to policy section">
                        <a href="#privacy-collection" class="snc-privacy-pill">01. Information Collection</a>
                        <a href="#privacy-sharing" class="snc-privacy-pill">02. Information Sharing</a>
                        <a href="#privacy-automatic" class="snc-privacy-pill">03. Automatic Data</a>
                        <a href="#privacy-protection" class="snc-privacy-pill">04. Data Protection</a>
                        <a href="#privacy-minors" class="snc-privacy-pill">05. Under Age 18 Policy</a>
                     </div>

                     <!-- Section 01 -->
                     <div class="single-terms snc-privacy-card" id="privacy-collection">
                        <div class="snc-privacy-head">
                           <span class="snc-privacy-num">Section 01</span>
                           <h3>Information Collection</h3>
                        </div>
                        <p>
                           Protecting your personal and financial information is a priority at <?php echo $siteName; ?>. Please take time to read our Privacy Policy to understand how we collect and utilize your personal information.
                        </p>
                        <p>
                           You are asked to provide us with information such as your name, email address, and zip code when you choose to contact us through our Website. We request this information so that we can respond to your inquiries and keep track of the individuals and organizations interested in our products and services.
                        </p>
                        <p>
                           When you enroll in our online customer portal, we ask for your email address and mobile phone number in order to manage and secure our online customer portal access.
                        </p>
                     </div>

                     <!-- Section 02 -->
                     <div class="single-terms snc-privacy-card" id="privacy-sharing">
                        <div class="snc-privacy-head">
                           <span class="snc-privacy-num">Section 02</span>
                           <h3>Is My Information Shared?</h3>
                        </div>
                        <p>We will share data with third parties only in the ways that are described above and:</p>
                        <ul class="content-feature-list list-style snc-privacy-list">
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
                     <div class="single-terms snc-privacy-card" id="privacy-automatic">
                        <div class="snc-privacy-head">
                           <span class="snc-privacy-num">Section 03</span>
                           <h3>Automatically Collected Information</h3>
                        </div>
                        <p>
                           We gather certain information automatically from our Website visitors such as their IP address or unique device identifier, and information about the browser being used, the pages viewed, and the time spent on each page. We use this information for the administration and operation of our Website, to understand how visitors interact with our services, to improve our Website and services, and for analytics and marketing purposes.
                        </p>
                     </div>

                     <!-- Section 04 -->
                     <div class="single-terms snc-privacy-card" id="privacy-protection">
                        <div class="snc-privacy-head">
                           <span class="snc-privacy-num">Section 04</span>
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
                     <div class="single-terms snc-privacy-card" id="privacy-minors">
                        <div class="snc-privacy-head">
                           <span class="snc-privacy-num">Section 05</span>
                           <h3>Our Policy For Age Under 18</h3>
                        </div>
                        <p>
                           Our Website is not intended for children under the age of 18. If you believe that we have inadvertently collected information from a child under 13, please contact us so we can promptly delete their information.
                        </p>
                     </div>

                     <!-- Bottom Support Prompt -->
                     <div class="snc-privacy-footer">
                        <div>
                           <h4>Privacy or Data Inquiry?</h4>
                           <p>Reach out to our team if you have questions regarding your personal information or data requests.</p>
                        </div>
                        <a href="../contact-us" class="btn-frost-privacy">
                           <span>Contact Support</span>
                           <i class="ri-arrow-right-s-line"></i>
                        </a>
                     </div>

                  </div>
               </div>
            </div>
         </section>

      </div>

   </div>
</body>
<?php
include('../customersupport.php');
?>

<?php
include('../included/footer.php');
?>