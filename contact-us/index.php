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
     SNC CONTACT US PAGE (LIGHT-DARK #16191F + FROSTED GLASS)
     ========================================================= */
      .snc-contact-page {
        background-color: #16191f;
        color: #f8fafc;
        overflow: hidden;
      }

      /* 1. Architectural Page Banner / Breadcrumb */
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
        max-width: 600px;
        margin: 0;
      }

      /* 2. Main Contact Section */
      .snc-contact-section {
        position: relative;
        padding: 5.5rem 0 6.5rem;
        background-color: #16191f;
        background-image: radial-gradient(ellipse at 50% 0%, rgba(96, 165, 250, 0.07) 0%, transparent 65%);
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
      }

      /* Top 3 Frosted Contact Info Cards */
      .snc-contact-card {
        height: 100%;
        display: flex;
        align-items: flex-start;
        gap: 1.15rem;
        padding: 1.85rem 1.65rem;
        background: rgba(255, 255, 255, 0.045);
        backdrop-filter: blur(16px);
        -webkit-backdrop-filter: blur(16px);
        border: 1px solid rgba(255, 255, 255, 0.11);
        border-radius: 20px;
        box-shadow: 0 18px 36px rgba(0, 0, 0, 0.24), inset 0 1px 0 rgba(255, 255, 255, 0.08);
        transition: transform 0.28s cubic-bezier(0.16, 1, 0.3, 1), border-color 0.28s ease, background 0.28s ease;
      }

      .snc-contact-card:hover {
        transform: translateY(-4px);
        border-color: rgba(147, 197, 253, 0.36);
        background: rgba(255, 255, 255, 0.065);
      }

      .snc-contact-icon {
        flex-shrink: 0;
        width: 48px;
        height: 48px;
        border-radius: 13px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.3rem;
        color: #93c5fd;
        background: rgba(59, 130, 246, 0.14);
        border: 1px solid rgba(147, 197, 253, 0.28);
      }

      .snc-contact-info h3 {
        font-size: 1.05rem;
        font-weight: 600;
        color: #ffffff;
        margin-bottom: 0.4rem;
      }

      .snc-contact-info p,
      .snc-contact-info a {
        font-size: 0.92rem;
        line-height: 1.6;
        color: #aeb6c4;
        text-decoration: none;
        margin: 0;
        word-break: break-word;
        transition: color 0.2s ease;
      }

      .snc-contact-info a:hover {
        color: #93c5fd;
      }

      /* Frosted Form Panel */
      .snc-form-panel {
        height: 100%;
        padding: 2.25rem 2rem;
        background: rgba(255, 255, 255, 0.045);
        backdrop-filter: blur(16px);
        -webkit-backdrop-filter: blur(16px);
        border: 1px solid rgba(255, 255, 255, 0.11);
        border-radius: 22px;
        box-shadow: 0 20px 42px rgba(0, 0, 0, 0.26), inset 0 1px 0 rgba(255, 255, 255, 0.08);
      }

      .snc-form-head {
        margin-bottom: 1.75rem;
      }

      .snc-form-head h2 {
        font-size: 1.55rem;
        font-weight: 600;
        letter-spacing: -0.02em;
        color: #ffffff;
        margin-bottom: 0.4rem;
      }

      .snc-form-head p {
        font-size: 0.92rem;
        color: #a1a9b8;
        margin: 0;
      }

      .snc-form-group {
        margin-bottom: 1.15rem;
      }

      .snc-input,
      .snc-textarea {
        width: 100%;
        padding: 0.85rem 1.05rem;
        font-size: 0.92rem;
        color: #f8fafc;
        background: rgba(15, 17, 22, 0.65);
        border: 1px solid rgba(255, 255, 255, 0.12);
        border-radius: 12px;
        outline: none;
        transition: border-color 0.22s ease, background 0.22s ease, box-shadow 0.22s ease;
      }

      .snc-input::placeholder,
      .snc-textarea::placeholder {
        color: #7c8596;
      }

      .snc-input:focus,
      .snc-textarea:focus {
        background: rgba(15, 17, 22, 0.88);
        border-color: rgba(147, 197, 253, 0.55);
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15);
      }

      .snc-textarea {
        min-height: 145px;
        resize: vertical;
      }

      .snc-checkbox-row {
        display: flex;
        align-items: flex-start;
        gap: 0.65rem;
        margin-bottom: 1.5rem;
      }

      .snc-checkbox-row .form-check-input {
        width: 18px;
        height: 18px;
        margin-top: 0.15rem;
        flex-shrink: 0;
        background-color: rgba(15, 17, 22, 0.8);
        border: 1px solid rgba(255, 255, 255, 0.24);
        border-radius: 5px;
        cursor: pointer;
      }

      .snc-checkbox-row .form-check-input:checked {
        background-color: #3b82f6;
        border-color: #60a5fa;
      }

      .snc-checkbox-row .form-check-label {
        font-size: 0.86rem;
        line-height: 1.55;
        color: #a1a9b8;
        cursor: pointer;
      }

      .snc-checkbox-row a {
        color: #93c5fd;
        text-decoration: none;
        border-bottom: 1px solid rgba(147, 197, 253, 0.35);
      }

      .snc-checkbox-row a:hover {
        color: #ffffff;
        border-color: #ffffff;
      }

      /* Frosted Blur Transparent Submit Button */
      .btn-frost-submit {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.65rem;
        width: 100%;
        padding: 0.92rem 1.85rem;
        font-size: 0.85rem;
        font-weight: 600;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: #ffffff;
        background: rgba(255, 255, 255, 0.08);
        backdrop-filter: blur(16px);
        -webkit-backdrop-filter: blur(16px);
        border: 1px solid rgba(255, 255, 255, 0.2);
        border-radius: 12px;
        box-shadow: 0 8px 22px rgba(0, 0, 0, 0.25), inset 0 1px 0 rgba(255, 255, 255, 0.14);
        cursor: pointer;
        transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
      }

      .btn-frost-submit:hover {
        background: rgba(59, 130, 246, 0.24);
        border-color: rgba(147, 197, 253, 0.55);
        box-shadow: 0 0 25px rgba(59, 130, 246, 0.26);
        transform: translateY(-2px);
        color: #ffffff;
      }

      .btn-frost-submit i {
        font-size: 1.1rem;
        transition: transform 0.25s ease;
      }

      .btn-frost-submit:hover i {
        transform: translateX(3px);
      }

      /* Frosted Map Container */
      .snc-map-panel {
        height: 100%;
        min-height: 440px;
        padding: 0.75rem;
        background: rgba(255, 255, 255, 0.045);
        backdrop-filter: blur(16px);
        -webkit-backdrop-filter: blur(16px);
        border: 1px solid rgba(255, 255, 255, 0.11);
        border-radius: 22px;
        box-shadow: 0 20px 42px rgba(0, 0, 0, 0.26), inset 0 1px 0 rgba(255, 255, 255, 0.08);
        overflow: hidden;
      }

      .snc-map-panel iframe {
        width: 100%;
        height: 100%;
        min-height: 425px;
        border: 0;
        border-radius: 16px;
        filter: invert(92%) hue-rotate(180deg) contrast(95%) saturate(85%);
        display: block;
      }

      @media (max-width: 991px) {
        .snc-map-panel {
          margin-top: 2rem;
          min-height: 360px;
        }

        .snc-map-panel iframe {
          min-height: 345px;
        }
      }
    </style>

    <div class="content-wrapper snc-contact-page">

      <!-- 1. Editorial Page Header & Breadcrumb -->
      <section class="snc-page-banner">
        <div class="container">
          <ul class="snc-breadcrumb-pill">
            <li><a href="/">Home</a></li>
            <li>Contact Us</li>
          </ul>
          <h1>Contact Our Client Desk</h1>
          <p>
            Reach out for account assistance, partnership inquiries, or general guidance across our global operations.
          </p>
        </div>
      </section>

      <!-- 2. Contact Cards, Message Form & Location Map -->
      <section class="contact-us-wrap snc-contact-section">
        <div class="container">

          <!-- Top 3 Contact Info Cards -->
          <div class="row g-4 justify-content-center mb-5">
            <div class="col-xl-4 col-lg-6 col-md-6">
              <div class="snc-contact-card">
                <span class="snc-contact-icon">
                  <i class="ri-map-pin-line"></i>
                </span>
                <div class="snc-contact-info">
                  <h3>Our Location</h3>
                  <p><?php echo $siteAddress; ?></p>
                </div>
              </div>
            </div>

            <div class="col-xl-4 col-lg-6 col-md-6">
              <div class="snc-contact-card">
                <span class="snc-contact-icon">
                  <i class="ri-mail-send-line"></i>
                </span>
                <div class="snc-contact-info">
                  <h3>Email Us</h3>
                  <a href="mailto:<?php echo $siteMail; ?>"><span><?php echo $siteMail; ?></span></a>
                </div>
              </div>
            </div>

            <div class="col-xl-4 col-lg-6 col-md-6">
              <div class="snc-contact-card">
                <span class="snc-contact-icon">
                  <i class="ri-phone-line"></i>
                </span>
                <div class="snc-contact-info">
                  <h3>Phone</h3>
                  <a href="tel:+84588382181">+84 58 838 2181</a>
                </div>
              </div>
            </div>
          </div>

          <!-- Form + Map Row -->
          <div class="row g-4 align-items-stretch">
            <div class="col-lg-7">
              <div class="snc-form-panel">
                <div class="snc-form-head">
                  <h2>Send a Direct Message</h2>
                  <p>Complete the form below and a specialist will respond promptly.</p>
                </div>

                <form action="../online/bank-manager.php?action=text-me" method="POST" class="form-wrap" id="contactForm">
                  <div class="row">
                    <div class="col-md-6">
                      <div class="snc-form-group">
                        <input type="text" name="fullname" id="name" class="snc-input" placeholder="Full Name*" required data-error="Please enter your name">
                        <div class="help-block with-errors"></div>
                      </div>
                    </div>

                    <div class="col-md-6">
                      <div class="snc-form-group">
                        <input type="email" name="email" id="email" class="snc-input" placeholder="Email Address*" required data-error="Please enter your email">
                        <div class="help-block with-errors"></div>
                      </div>
                    </div>

                    <div class="col-md-6">
                      <div class="snc-form-group">
                        <input type="text" name="phone_number" id="phone_number" class="snc-input" placeholder="Phone Number*" required data-error="Please enter your phone number">
                        <div class="help-block with-errors"></div>
                      </div>
                    </div>

                    <div class="col-md-6">
                      <div class="snc-form-group">
                        <input type="text" name="subject" id="msg_subject" class="snc-input" placeholder="Subject*" required data-error="Please enter your subject">
                        <div class="help-block with-errors"></div>
                      </div>
                    </div>

                    <div class="col-md-12">
                      <div class="snc-form-group">
                        <textarea name="message" id="message" class="snc-textarea" placeholder="Write your message..." cols="30" rows="8" required data-error="Please enter your message"></textarea>
                        <div class="help-block with-errors"></div>
                      </div>
                    </div>

                    <div class="col-md-12">
                      <div class="snc-checkbox-row">
                        <input name="gridCheck" value="I agree to the terms and privacy policy." class="form-check-input" type="checkbox" id="gridCheck" required>
                        <label class="form-check-label" for="gridCheck">
                          I agree to the <a href="../terms-of-service/">Terms &amp; Conditions</a> and <a href="../privacy-policy/">Privacy Policy</a>.
                        </label>
                        <div class="help-block with-errors gridCheck-error"></div>
                      </div>
                    </div>

                    <div class="col-md-12">
                      <button type="submit" class="btn-frost-submit">
                        <span>Send Message</span>
                        <i class="ri-arrow-right-s-line"></i>
                      </button>
                      <div id="msgSubmit" class="h3 text-center hidden mt-3"></div>
                      <div class="clearfix"></div>
                    </div>
                  </div>
                </form>
              </div>
            </div>

            <div class="col-lg-5">
              <div class="snc-map-panel">
                <iframe
                  src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d482780.05758811394!2d106.36556197528809!3d10.755292865572985!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x317529292e8d3dd1%3A0xf15f5aad773c112b!2sHo%20Chi%20Minh%20City%2C%20Vietnam!5e1!3m2!1sen!2sng!4v1761894223756!5m2!1sen!2sng"
                  width="600" height="450" allowfullscreen="" loading="lazy"
                  referrerpolicy="no-referrer-when-downgrade"></iframe>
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