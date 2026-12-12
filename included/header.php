
<style>
  *,
  *::before,
  *::after {
    box-sizing: border-box;
  }

  .glass {
    background: rgba(15, 15, 15, 0.78);
    backdrop-filter: blur(18px);
    -webkit-backdrop-filter: blur(18px);
  }

  .gold-border {
    border: 1px solid rgba(214, 181, 109, 0.25);
  }

  /* Desktop navigation */
  .nav-link {
    position: relative;
    color: #d1d1d1;
    padding: 6px 10px;
    border-radius: 999px;
    transition: color 0.3s ease, background 0.3s ease;
  }

  .nav-link:hover {
    color: #D6B56D;
  }

  .nav-link::after {
    content: "";
    position: absolute;
    left: 10px;
    bottom: -6px;
    width: 0;
    height: 2px;
    background: linear-gradient(90deg, #E9D49A, #D6B56D);
    transition: width 0.3s ease;
  }

  .nav-link:hover::after {
    width: calc(100% - 20px);
  }

  /* Active desktop nav item */
  .nav-link.active {
    color: #E9D49A;
    font-weight: 600;
    background: rgba(214, 181, 109, 0.12);
  }

  .nav-link.active::after {
    width: calc(100% - 20px);
  }

  /* Gold account button */
  .gold-button {
    position: relative;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
    padding: 11px 18px;
    border-radius: 50px;
    color: #080808;
    font-weight: 700;
    font-size: 13px;
    background: linear-gradient(135deg, #E9D49A, #D6B56D, #A8873E);
    box-shadow: 0 5px 20px rgba(214, 181, 109, 0.12);
    overflow: hidden;
    transition: all 0.3s ease;
  }

  .gold-button:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(214, 181, 109, 0.28);
  }

  .gold-button .button-arrow {
    width: 27px;
    height: 27px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    background: rgba(0, 0, 0, 0.13);
    transition: all 0.3s ease;
  }

  .gold-button:hover .button-arrow {
    transform: rotate(45deg);
    background: rgba(0, 0, 0, 0.22);
  }

  /* Mobile toggle - hidden by default */
  .mobile-toggle {
    display: none !important;
    width: 43px;
    height: 43px;
    border: 1px solid rgba(214, 181, 109, 0.4);
    border-radius: 50%;
    background: rgba(214, 181, 109, 0.08);
    flex-direction: column;
    justify-content: center;
    align-items: center;
    gap: 5px;
    cursor: pointer;
    transition: all 0.3s ease;
  }

  .mobile-toggle:hover {
    background: rgba(214, 181, 109, 0.17);
    border-color: #D6B56D;
  }

  .mobile-toggle span {
    display: block;
    width: 17px;
    height: 2px;
    border-radius: 5px;
    background: #D6B56D;
    transition: all 0.3s ease;
  }

  .mobile-toggle span:nth-child(2) {
    width: 11px;
    margin-left: 6px;
  }

  /* Toggle animation */
  .mobile-toggle.active span:nth-child(1) {
    transform: translateY(7px) rotate(45deg);
  }

  .mobile-toggle.active span:nth-child(2) {
    opacity: 0;
    transform: translateX(10px);
  }

  .mobile-toggle.active span:nth-child(3) {
    transform: translateY(-7px) rotate(-45deg);
  }

  /* Mobile menu */
  .mobile-menu {
    opacity: 1;
    visibility: visible;
    transform: translateY(0);
    transition: all 0.3s ease;
  }

  .mobile-menu.hidden-menu {
    opacity: 0;
    visibility: hidden;
    transform: translateY(-12px);
    pointer-events: none;
  }

  .mobile-menu a {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 13px 10px;
    color: #d1d1d1;
    border-bottom: 1px solid rgba(255, 255, 255, 0.06);
    border-left: 3px solid transparent;
    border-radius: 8px;
    transition: all 0.3s ease;
  }

  .mobile-menu a:hover {
    color: #D6B56D;
    padding-left: 14px;
  }

  .mobile-menu a.active {
    color: #E9D49A;
    font-weight: 600;
    background: rgba(214, 181, 109, 0.12);
    border-left-color: #D6B56D;
  }

  .mobile-menu a i {
    color: #D6B56D;
    font-size: 16px;
  }

  /* MOBILE ONLY: 767px and below */
  @media screen and (max-width: 767px) {
    .mobile-toggle {
      display: flex !important;
    }

    .desktop-navigation,
    .desktop-account {
      display: none !important;
    }
  }

  /* TABLET AND DESKTOP: 768px and above */
  @media screen and (min-width: 768px) {

    .mobile-toggle,
    .mobile-menu {
      display: none !important;
    }

    .desktop-navigation {
      display: flex !important;
    }

    .desktop-account {
      display: flex !important;
    }
  }
</style>

<header class="fixed top-0 left-0 w-full z-50 px-4 md:px-8 py-4">
  <div class="max-w-7xl mx-auto">

    <div class="glass gold-border rounded-full px-5 md:px-7 py-3 flex items-center justify-between">

      <!-- Logo -->
      <a href="home.php" class="flex items-center gap-3 shrink-0">
        <img
          src="./assets/img/new-logo.png"
          alt="Globe Capital Assets"
          class="h-12 md:h-14 w-auto object-contain">
      </a>

      <!-- Desktop Navigation -->
      <nav class="desktop-navigation hidden items-center gap-5 lg:gap-7" aria-label="Primary Navigation">

        <a href="home.php" class="nav-link text-sm">Home</a>

        <a href="about.php" class="nav-link text-sm">About Us</a>

        <a href="chart.php" class="nav-link text-sm">Live Charts</a>

        <!-- <a href="approach.php" class="nav-link text-sm">Our Approach</a> -->

        <a href="investment-plans.php" class="nav-link text-sm">
          Investment Plans
        </a>

        <a href="contact-us.php" class="nav-link text-sm">Contact Us</a>

      </nav>

      <!-- Desktop Account Button -->
      <div class="desktop-account hidden items-center">
        <a href="./account/" class="gold-button">
          <span>My Account</span>
          <span class="button-arrow">
            <i class="ri-arrow-right-up-line"></i>
          </span>
        </a>
      </div>

      <!-- Mobile Toggle -->
      <button
        id="menuToggle"
        class="mobile-toggle"
        aria-label="Open navigation menu"
        aria-expanded="false"
        aria-controls="mobileMenu"
        type="button">
        <span></span>
        <span></span>
        <span></span>
      </button>

    </div>

    <!-- Mobile Menu -->
    <div
      id="mobileMenu"
      class="mobile-menu hidden-menu glass gold-border rounded-2xl mt-3 p-5">

      <nav class="flex flex-col" aria-label="Mobile Navigation">

        <a href="home.php">
          <span>Home</span>
          <i class="ri-arrow-right-up-line"></i>
        </a>

        <a href="about.php">
          <span>About Us</span>
          <i class="ri-arrow-right-up-line"></i>
        </a>

        <a href="chart.php">
          <span>Live Charts</span>
          <i class="ri-arrow-right-up-line"></i>
        </a>

        <!-- <a href="approach.php">
          <span>Our Approach</span>
          <i class="ri-arrow-right-up-line"></i>
        </a> -->

        <a href="investment-plans.php">
          <span>Investment Plans</span>
          <i class="ri-arrow-right-up-line"></i>
        </a>

        <a href="contact-us.php">
          <span>Contact Us</span>
          <i class="ri-arrow-right-up-line"></i>
        </a>

      </nav>

      <!-- Mobile Account Button -->
      <a href="./account/" class="gold-button w-full mt-5">
        <span>My Account</span>
        <span class="button-arrow">
          <i class="ri-arrow-right-up-line"></i>
        </span>
      </a>

    </div>

  </div>
</header>

<script>
  const menuToggle = document.getElementById("menuToggle");
  const mobileMenu = document.getElementById("mobileMenu");
  const trackableLinks = Array.from(
    document.querySelectorAll(".desktop-navigation a, .mobile-menu nav a")
  );

  function setActiveNavByHref(targetHref) {
    const cleanTarget = (targetHref || "").split("#")[0].split("/").pop().toLowerCase();

    trackableLinks.forEach((link) => {
      const linkFile = (link.getAttribute("href") || "").split("#")[0].split("/").pop().toLowerCase();
      const isMatch = cleanTarget !== "" && linkFile === cleanTarget;

      link.classList.toggle("active", isMatch);
      if (isMatch) {
        link.setAttribute("aria-current", "page");
      } else {
        link.removeAttribute("aria-current");
      }
    });
  }

  function syncActiveNavWithCurrentPage() {
    const currentPath = window.location.pathname;
    const currentFile = (currentPath.split("/").pop() || "home.php").toLowerCase();
    setActiveNavByHref(currentFile);
  }

  // Highlight active page on initial load and browser back/forward
  syncActiveNavWithCurrentPage();
  window.addEventListener("popstate", syncActiveNavWithCurrentPage);

  // Highlight immediately on click
  trackableLinks.forEach((link) => {
    link.addEventListener("click", function() {
      const href = this.getAttribute("href");
      if (href && !href.startsWith("./account")) {
        setActiveNavByHref(href);
      }
    });
  });

  if (menuToggle && mobileMenu) {

    menuToggle.addEventListener("click", function() {

      const isOpen = menuToggle.classList.toggle("active");

      mobileMenu.classList.toggle("hidden-menu", !isOpen);

      menuToggle.setAttribute("aria-expanded", isOpen);

      menuToggle.setAttribute(
        "aria-label",
        isOpen ? "Close navigation menu" : "Open navigation menu"
      );

    });

    // Close menu after clicking a link
    mobileMenu.querySelectorAll("nav a").forEach(link => {

      link.addEventListener("click", function() {

        menuToggle.classList.remove("active");
        mobileMenu.classList.add("hidden-menu");

        menuToggle.setAttribute("aria-expanded", "false");
        menuToggle.setAttribute("aria-label", "Open navigation menu");

      });

    });

    // Close menu when clicking outside
    document.addEventListener("click", function(event) {

      if (
        !mobileMenu.contains(event.target) &&
        !menuToggle.contains(event.target)
      ) {

        menuToggle.classList.remove("active");
        mobileMenu.classList.add("hidden-menu");

        menuToggle.setAttribute("aria-expanded", "false");
        menuToggle.setAttribute("aria-label", "Open navigation menu");

      }

    });

    // Reset menu when switching to desktop
    window.addEventListener("resize", function() {

      if (window.innerWidth >= 768) {

        menuToggle.classList.remove("active");
        mobileMenu.classList.add("hidden-menu");

        menuToggle.setAttribute("aria-expanded", "false");
        menuToggle.setAttribute("aria-label", "Open navigation menu");

      }

    });

  }
</script>