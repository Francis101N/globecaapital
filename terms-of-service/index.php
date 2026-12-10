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
     SNC TERMS & CONDITIONS PAGE (LIGHT-DARK #16191F + GLASS)
     ========================================================= */
      .snc-terms-page {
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

      /* 2. Terms Content Container */
      .snc-terms-section {
        position: relative;
        padding: 5.5rem 0 6.5rem;
        background-color: #16191f;
        background-image: radial-gradient(ellipse at 50% 0%, rgba(96, 165, 250, 0.07) 0%, transparent 65%);
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
      }

      /* Quick Clause Navigation Strip */
      .snc-clause-nav {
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

      .snc-clause-pill {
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

      .snc-clause-pill:hover {
        color: #ffffff;
        background: rgba(59, 130, 246, 0.18);
        border-color: rgba(147, 197, 253, 0.42);
      }

      /* Frosted Glass Clause Card */
      .snc-terms-card {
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

      .snc-terms-card:hover {
        border-color: rgba(147, 197, 253, 0.32);
        background: rgba(255, 255, 255, 0.058);
      }

      .snc-clause-head {
        display: flex;
        align-items: center;
        gap: 0.85rem;
        padding-bottom: 1rem;
        margin-bottom: 1.25rem;
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
      }

      .snc-clause-num {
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

      .snc-clause-head h3 {
        font-size: 1.28rem;
        font-weight: 600;
        letter-spacing: -0.015em;
        color: #ffffff;
        margin: 0;
      }

      .snc-terms-card p {
        font-size: 0.94rem;
        line-height: 1.78;
        color: #aeb6c4;
        margin-bottom: 1rem;
      }

      .snc-terms-card p:last-child {
        margin-bottom: 0;
      }

      /* Clean ordered list with zero inherited white ovals/circles */
      .snc-terms-card ol {
        list-style: none !important;
        counter-reset: snc-terms-counter;
        padding-left: 0 !important;
        margin: 1rem 0 0.5rem;
      }

      .snc-terms-card ol li {
        position: relative;
        counter-increment: snc-terms-counter;
        padding-left: 1.75rem;
        margin-bottom: 0.7rem;
        font-size: 0.94rem;
        line-height: 1.7;
        color: #cbd5e1;
        background: transparent !important;
      }

      .snc-terms-card ol li::before {
        content: counter(snc-terms-counter) "." !important;
        position: absolute;
        left: 0;
        top: 0;
        background: none !important;
        border-radius: 0 !important;
        box-shadow: none !important;
        color: #93c5fd;
        font-weight: 600;
        font-size: 0.88rem;
      }

      .snc-terms-card ol li::after {
        content: none !important;
        background: none !important;
      }

      /* Bottom Support Banner */
      .snc-terms-footer {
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

      .snc-terms-footer h4 {
        font-size: 1.05rem;
        font-weight: 600;
        color: #ffffff;
        margin: 0 0 0.25rem;
      }

      .snc-terms-footer p {
        font-size: 0.88rem;
        color: #a1a9b8;
        margin: 0;
      }

      .btn-frost-terms {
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

      .btn-frost-terms:hover {
        background: rgba(59, 130, 246, 0.24);
        border-color: rgba(147, 197, 253, 0.55);
        box-shadow: 0 0 22px rgba(59, 130, 246, 0.24);
        color: #ffffff;
        transform: translateY(-2px);
      }
    </style>

    <div class="content-wrapper snc-terms-page">

      <!-- 1. Editorial Page Banner & Breadcrumb -->
      <section class="snc-page-banner">
        <div class="container">
          <ul class="snc-breadcrumb-pill">
            <li><a href="/">Home</a></li>
            <li>Terms &amp; Conditions</li>
          </ul>
          <h1>Terms &amp; Conditions</h1>
          <p>
            Governing terms, security disclosures, identification standards, and platform usage guidelines for Sovereign Nexar Capital.
          </p>
        </div>
      </section>

      <!-- 2. Legal Clauses Section -->
      <section class="terms-wrap snc-terms-section">
        <div class="container">
          <div class="row">
            <div class="col-xl-10 offset-xl-1">

              <!-- Quick Jump Pills -->
              <div class="snc-clause-nav" aria-label="Jump to section">
                <a href="#clause-disclaimer" class="snc-clause-pill">01. Legal Disclaimer</a>
                <a href="#clause-company" class="snc-clause-pill">02. Investment Company</a>
                <a href="#clause-ownership" class="snc-clause-pill">03. Site Ownership &amp; Use</a>
                <a href="#clause-identification" class="snc-clause-pill">04. Account Identification</a>
                <a href="#clause-security" class="snc-clause-pill">05. Enhanced Security</a>
              </div>

              <!-- Clause 01 -->
              <div class="single-terms snc-terms-card" id="clause-disclaimer">
                <div class="snc-clause-head">
                  <span class="snc-clause-num">Section 01</span>
                  <h3>Legal Disclaimer</h3>
                </div>
                <p>
                  Sovereign Nexar Capital places the utmost importance on the information you share with us, and we remain fully committed to safeguarding your privacy. As part of that commitment, we provide resources to help you protect your personal data and financial security. If you ever encounter fraud or identity theft, we also offer clear guidance on how to notify us and any other relevant financial institutions.
                </p>
                <p>
                  We use industry-standard security measures to protect information submitted through our website, including encrypted customer service forms and secure data handling processes. However, please be aware that regular email communication over the Internet may not always be secure. Emails may be intercepted, delayed, or accessed by unauthorized third parties.
                </p>
                <p>
                  For your safety, please do not send sensitive information such as account IDs, financial details, or urgent requests via email. If certain information requires a signed document or a more secure communication method, please use the channels we specify.
                </p>
                <p>
                  Sovereign Nexar Capital will not be responsible for any loss or damage resulting from intercepted or improperly transmitted emails, or from sending information through email that we require to be submitted through a more secure method.
                </p>
              </div>

              <!-- Clause 02 -->
              <div class="single-terms snc-terms-card" id="clause-company">
                <div class="snc-clause-head">
                  <span class="snc-clause-num">Section 02</span>
                  <h3>Investment Company</h3>
                </div>
                <p>
                  The body of state and federal law that governs our relationship with you, however, is too large and complex to be reproduced here. The purpose of this document is to:
                </p>
                <ol>
                  <li>establish rules to cover transactions or events which the law does not regulate;</li>
                  <li>establish rules for certain transactions or events which the law regulates but permits variation by agreement; and</li>
                  <li>give you disclosures of some of our policies to which you may be entitled or in which you may be interested.</li>
                </ol>
              </div>

              <!-- Clause 03 -->
              <div class="single-terms snc-terms-card" id="clause-ownership">
                <div class="snc-clause-head">
                  <span class="snc-clause-num">Section 03</span>
                  <h3>Ownership of Site &amp; Agreement to Terms of Use</h3>
                </div>
                <p>
                  You are responsible for obtaining and maintaining all telephone equipment and services, internet connection services, computer hardware and software, and other equipment necessary for you to access and use the Website. We are not responsible or liable to you for any errors or failures resulting from defects in or malfunction of your computer or related equipment or services, nor are we responsible or liable to you for any computer virus or related problems that may be associated with the use of an online system.
                </p>
              </div>

              <!-- Clause 04 -->
              <div class="single-terms snc-terms-card" id="clause-identification">
                <div class="snc-clause-head">
                  <span class="snc-clause-num">Section 04</span>
                  <h3>Minimum Account Identification Requirements</h3>
                </div>
                <p>
                  To help the government fight the funding of terrorism and money laundering activities, Federal law requires all financial institutions to obtain, verify, and record information that identifies each person who opens an account.
                </p>
                <p>
                  What this means for you: When you open an account, we will ask for your name, address, date of birth, and other information that will allow us to identify you. We will also ask to see your driver's license or other identifying documents.
                </p>
              </div>

              <!-- Clause 05 -->
              <div class="single-terms snc-terms-card" id="clause-security">
                <div class="snc-clause-head">
                  <span class="snc-clause-num">Section 05</span>
                  <h3>Enhanced Security for Sovereign Nexar Capital Investment</h3>
                </div>
                <p>
                  To authorize our customers’ access to a Sovereign Nexar Capital account, we use password verification and enhanced security. Enhanced security utilizes a “cookie”, which is a small text file stored on your computer. This “cookie” is unique, and when used in combination with your login information, creates a unique way to identify you to the system.
                </p>
                <p>
                  This “cookie” is only used to validate your identity. This “cookie” does not contain any personal information, and will not be used to share any information about you with a third party.
                </p>
              </div>

              <!-- Bottom Support Prompt -->
              <div class="snc-terms-footer">
                <div>
                  <h4>Questions Regarding These Terms?</h4>
                  <p>Connect with our compliance and client support desk for clarification.</p>
                </div>
                <a href="../contact-us" class="btn-frost-terms">
                  <span>Contact Support</span>
                  <i class="ri-arrow-right-s-line"></i>
                </a>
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
    include('../included/footer.php');
    ?>