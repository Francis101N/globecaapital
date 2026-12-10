<style>
  /* =========================================================
     SNC GLOBAL FOOTER & TRANSLATE WIDGET (LIGHT-DARK #16191F)
     ========================================================= */
  .snc-footer-wrap {
    position: relative;
    background-color: #16191f;
    background-image: radial-gradient(ellipse at 50% 0%, rgba(96, 165, 250, 0.08) 0%, transparent 65%);
    color: #f8fafc;
    border-top: 1px solid rgba(255, 255, 255, 0.08);
    overflow: hidden;
  }

  .snc-footer-top {
    padding: 5.5rem 0 3.5rem;
  }

  /* Frosted Glass Footer Column Cards */
  .snc-footer-card {
    height: 100%;
    padding: 1.85rem 1.65rem;
    background: rgba(255, 255, 255, 0.038);
    backdrop-filter: blur(14px);
    -webkit-backdrop-filter: blur(14px);
    border: 1px solid rgba(255, 255, 255, 0.09);
    border-radius: 20px;
    box-shadow: 0 16px 34px rgba(0, 0, 0, 0.22), inset 0 1px 0 rgba(255, 255, 255, 0.07);
    transition: border-color 0.25s ease, background 0.25s ease;
  }

  .snc-footer-card:hover {
    border-color: rgba(147, 197, 253, 0.28);
    background: rgba(255, 255, 255, 0.05);
  }

  .snc-footer-logo {
    display: inline-block;
    margin-bottom: 1.15rem;
  }

  .snc-footer-logo img {
    width: 132px;
    height: auto;
    display: block;
  }

  .snc-footer-desc {
    font-size: 0.89rem;
    line-height: 1.72;
    color: #a1a9b8;
    margin: 0;
  }

  .snc-footer-desc .snc-year-line {
    display: block;
    font-size: 0.82rem;
    font-weight: 600;
    color: #cbd5e1;
    margin-bottom: 0.55rem;
  }

  .snc-footer-title {
    position: relative;
    font-size: 0.96rem;
    font-weight: 600;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    color: #ffffff;
    padding-bottom: 0.7rem;
    margin-bottom: 1.25rem;
    border-bottom: 1px solid rgba(255, 255, 255, 0.08);
  }

  .snc-footer-title::after {
    content: "";
    position: absolute;
    left: 0;
    bottom: -1px;
    width: 34px;
    height: 2px;
    background: #60a5fa;
    border-radius: 2px;
  }

  /* Clean Footer Menu — Zero Bullets or Ovals */
  .snc-footer-menu {
    list-style: none !important;
    padding-left: 0 !important;
    margin: 0;
  }

  .snc-footer-menu li {
    position: relative;
    margin-bottom: 0.72rem;
    padding-left: 0 !important;
    background: transparent !important;
  }

  .snc-footer-menu li:last-child {
    margin-bottom: 0;
  }

  .snc-footer-menu li::before,
  .snc-footer-menu li::after {
    content: none !important;
    background: none !important;
  }

  .snc-footer-menu li a {
    display: inline-flex;
    align-items: center;
    gap: 0.45rem;
    font-size: 0.89rem;
    color: #aeb6c4;
    text-decoration: none;
    transition: color 0.2s ease, transform 0.2s ease;
  }

  .snc-footer-menu li a i {
    font-size: 0.9rem;
    color: #93c5fd;
    transition: transform 0.2s ease;
  }

  .snc-footer-menu li a:hover {
    color: #ffffff;
    transform: translateX(3px);
  }

  .snc-footer-menu li a:hover i {
    transform: translateX(2px);
  }

  /* Contact List in Footer */
  .snc-footer-contact {
    list-style: none !important;
    padding-left: 0 !important;
    margin: 0;
  }

  .snc-footer-contact li {
    display: flex;
    align-items: flex-start;
    gap: 0.7rem;
    margin-bottom: 0.85rem;
    font-size: 0.88rem;
    line-height: 1.58;
    color: #aeb6c4;
    background: transparent !important;
  }

  .snc-footer-contact li:last-child {
    margin-bottom: 0;
  }

  .snc-footer-contact li::before,
  .snc-footer-contact li::after {
    content: none !important;
    background: none !important;
  }

  .snc-footer-contact li i {
    flex-shrink: 0;
    color: #60a5fa;
    font-size: 1rem;
    margin-top: 0.18rem;
  }

  .snc-footer-contact li p,
  .snc-footer-contact li a {
    margin: 0;
    color: #aeb6c4;
    text-decoration: none;
    word-break: break-word;
    transition: color 0.2s ease;
  }

  .snc-footer-contact li a:hover {
    color: #93c5fd;
  }

  .snc-fax-label {
    font-weight: 600;
    color: #cbd5e1;
  }

  /* Bottom Copyright Bar */
  .snc-footer-bottom {
    padding: 1.35rem 0 1.85rem;
    border-top: 1px solid rgba(255, 255, 255, 0.08);
  }

  .snc-footer-bottom-inner {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 1rem;
  }

  .snc-copyright-text {
    display: inline-flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 0.3rem;
    font-size: 0.84rem;
    color: #94a3b8;
    margin: 0;
  }

  .snc-copyright-text span {
    color: #e2e8f0;
    font-weight: 500;
  }

  .snc-copyright-text a {
    color: #93c5fd;
    text-decoration: none;
    font-weight: 500;
  }

  .snc-copyright-text a:hover {
    color: #ffffff;
  }

  .snc-footer-legal-links {
    display: flex;
    align-items: center;
    gap: 1.25rem;
    font-size: 0.82rem;
  }

  .snc-footer-legal-links a {
    color: #94a3b8;
    text-decoration: none;
    transition: color 0.2s ease;
  }

  .snc-footer-legal-links a:hover {
    color: #ffffff;
  }

  /* Frosted Blur Transparent Back-to-Top Button */
  .snc-back-to-top {
    position: fixed;
    right: 22px;
    bottom: 22px;
    width: 44px;
    height: 44px;
    border-radius: 12px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 1.25rem;
    color: #ffffff !important;
    background: rgba(255, 255, 255, 0.08);
    backdrop-filter: blur(16px);
    -webkit-backdrop-filter: blur(16px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    box-shadow: 0 10px 24px rgba(0, 0, 0, 0.35), inset 0 1px 0 rgba(255, 255, 255, 0.14);
    text-decoration: none !important;
    z-index: 990;
    transition: all 0.25s ease;
  }

  .snc-back-to-top:hover {
    background: rgba(59, 130, 246, 0.25);
    border-color: rgba(147, 197, 253, 0.55);
    box-shadow: 0 0 22px rgba(59, 130, 246, 0.26);
    transform: translateY(-3px);
  }

  /* Google Translate Selector Styling */
  .goog-logo-link {
    display: none !important;
  }

  .goog-te-gadget {
    color: transparent !important;
    border-color: transparent !important;
    background-color: transparent !important;
  }

  .goog-te-gadget .goog-te-combo {
    width: 176px;
    padding: 0.22rem 0.65rem;
    font-weight: 500;
    font-family: inherit;
    color: #f8fafc !important;
    border-radius: 8px;
    font-size: 0.76rem;
    border: 1px solid rgba(255, 255, 255, 0.16) !important;
    background-color: rgba(255, 255, 255, 0.07) !important;
    outline: none;
  }

  .goog-te-gadget .goog-te-combo option {
    background-color: #16191f;
    color: #f8fafc;
  }
</style>

<footer class="footer-wrap snc-footer-wrap">
  <div class="container">
    <div class="row g-4 snc-footer-top">

      <!-- Brand & Overview -->
      <div class="col-xl-4 col-lg-5 col-md-6">
        <div class="snc-footer-card">
          <a href="/" class="snc-footer-logo">
            <img class="logo-dark" src="assets/img/edited.png" alt="Sovereign Nexar Capital Logo">
          </a>
          <p class="snc-footer-desc">
            <span class="snc-year-line">&copy; <?php echo date('Y'); ?> Sovereign Nexar Capital.</span>
            Sovereign Nexar Capital is an international investment firm registered in Vietnam and established in October 2018. Working alongside experienced market specialists and liquidity partners worldwide, we deliver structured, dependable digital asset services for global clients.
          </p>
        </div>
      </div>

      <!-- Resources -->
      <div class="col-xl-2 col-lg-3 col-md-6 col-sm-6">
        <div class="snc-footer-card">
          <h3 class="snc-footer-title">Resources</h3>
          <ul class="footer-menu list-style snc-footer-menu">
            <li>
              <a href="contact/"><i class="ri-arrow-right-s-line"></i><span>Contact Us</span></a>
            </li>
            <li>
              <a href="faq/"><i class="ri-arrow-right-s-line"></i><span>FAQ's</span></a>
            </li>
            <li>
              <a href="privacy-policy/"><i class="ri-arrow-right-s-line"></i><span>Privacy Policy</span></a>
            </li>
            <li>
              <a href="terms-of-service/"><i class="ri-arrow-right-s-line"></i><span>Terms &amp; Conditions</span></a>
            </li>
          </ul>
        </div>
      </div>

      <!-- Transfer & Markets -->
      <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6">
        <div class="snc-footer-card">
          <h3 class="snc-footer-title">Transfer &amp; Markets</h3>
          <ul class="footer-menu list-style snc-footer-menu">
            <li>
              <a href="login/"><i class="ri-arrow-right-s-line"></i><span>Register / Login</span></a>
            </li>
            <li>
              <a href="chart/"><i class="ri-arrow-right-s-line"></i><span>Currency Chart</span></a>
            </li>
            <li>
              <a href="login/"><i class="ri-arrow-right-s-line"></i><span>USA Money Transfer</span></a>
            </li>
            <li>
              <a href="login/"><i class="ri-arrow-right-s-line"></i><span>EUR Money Transfer</span></a>
            </li>
          </ul>
        </div>
      </div>

      <!-- Contact Details -->
      <div class="col-xl-3 col-lg-12 col-md-6">
        <div class="snc-footer-card">
          <h3 class="snc-footer-title">Contact Us</h3>
          <ul class="contact-info list-style snc-footer-contact">
            <li>
              <i class="ri-map-pin-fill"></i>
              <p><?php echo $siteAddress; ?></p>
            </li>
            <li>
              <i class="ri-mail-open-fill"></i>
              <a href="mailto:<?php echo $siteMail; ?>"><span><?php echo $siteMail; ?></span></a>
            </li>
            <li>
              <i class="ri-phone-fill"></i>
              <a href="tel:+84588382181">+84 58 838 2181</a>
            </li>
            <li>
              <i class="ri-printer-line"></i>
              <span><strong class="snc-fax-label">Fax:</strong> <a href="#"><?php echo $siteFax; ?></a></span>
            </li>
          </ul>
        </div>
      </div>

    </div>

    <!-- Bottom Bar -->
    <div class="snc-footer-bottom">
      <div class="snc-footer-bottom-inner">
        <p class="copyright-text snc-copyright-text">
          <i class="ri-copyright-line"></i>
          <span><?php echo $displayName; ?></span>. All Rights Reserved By
          <a href="https://<?php echo $siteDomain; ?>"><?php echo $siteName; ?></a>&trade;
        </p>

        <div class="snc-footer-legal-links">
          <a href="privacy-policy/">Privacy</a>
          <a href="terms-of-service/">Terms</a>
          <a href="contact/">Support</a>
        </div>
      </div>
    </div>
  </div>
</footer>

<a href="javascript:void(0)" class="back-to-top bounce snc-back-to-top" aria-label="Back to top">
  <i class="ri-arrow-up-s-line"></i>
</a>

<script data-cfasync="false" src="https://cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script>
<script src="assets/js/jquery.min.js"></script>
<script src="assets/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/form-validator.min.js"></script>
<script src="assets/js/contact-form-script.js"></script>
<script src="assets/js/aos.js"></script>
<script src="assets/js/owl.carousel.min.js"></script>
<script src="assets/js/odometer.min.js"></script>
<script src="assets/js/jquery.countdown.min.js"></script>
<script src="assets/js/fancybox.js"></script>
<script src="assets/js/jquery.appear.js"></script>
<script src="assets/js/tweenmax.min.js"></script>
<script src="assets/js/main.js"></script>

<script type="text/javascript">
  function googleTranslateElementInit() {
    new google.translate.TranslateElement({
      pageLanguage: 'en'
    }, 'google_translate_element');
  }
</script>
<script type="text/javascript"
  src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>

<!-- <script src="//code.tidio.co/rkulkrubzwzbbgc3bvticyr6jtaubymt.js" async></script> -->
</body>

</html>