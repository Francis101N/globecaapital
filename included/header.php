<style>
  .glass {
    background: rgba(255, 255, 255, 0.045);
    border: 1px solid rgba(255, 255, 255, 0.10);
    backdrop-filter: blur(18px);
    -webkit-backdrop-filter: blur(18px);
  }

  .gold-border {
    border: 1px solid rgba(214, 181, 109, 0.35);
  }

  .gold-button {
    background: linear-gradient(120deg, #ead08f, #D6B56D, #b48a43);
    color: #080808;
    transition: all .35s ease;
  }

  .gold-button:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 35px rgba(214, 181, 109, .2);
  }

  .outline-button {
    border: 1px solid rgba(255, 255, 255, .3);
    transition: all .3s ease;
  }

  .outline-button:hover {
    border-color: #D6B56D;
    color: #D6B56D;
    background: rgba(214, 181, 109, .06);
  }

  .nav-link {
    color: #c7c7c7;
    transition: color .3s ease;
  }

  .nav-link:hover {
    color: #D6B56D;
  }
</style>
<header class="fixed top-0 left-0 w-full z-50 px-4 md:px-8 pt-4">
  <nav class="max-w-7xl mx-auto glass rounded-full px-5 md:px-8 py-3 flex items-center justify-between shadow-2xl">

    <a href="#home" class="flex items-center gap-3">
      <img src="./assets/img/new-logo.png" alt="" width="130px">
    </a>

    <div class="hidden lg:flex items-center gap-8 text-sm">
      <a href="#home" class="nav-link">Home</a>
      <a href="about.php" class="nav-link">About Us</a>
      <a href="chart.php" class="nav-link">Live Charts</a>
      <a href="approach.php" class="nav-link">Our Approach</a>
      <a href="investment-plans.php" class="nav-link">Investment Plans</a>
      <a href="contact.php" class="nav-link">Contact Us</a>
    </div>

    <div class="hidden lg:block">
      <a href="contact.php" class="gold-button rounded-full px-6 py-3 text-xs font-bold">
        Get Started
      </a>
    </div>

    <button id="menu-toggle" class="lg:hidden text-white text-2xl w-10 h-10" aria-label="Open menu" aria-expanded="false">
      ☰
    </button>
  </nav>

  <!-- MOBILE MENU -->
  <div id="mobile-menu" class="mobile-menu hidden-menu absolute top-[85px] left-4 right-4 glass rounded-3xl p-6 lg:hidden">
    <div class="flex flex-col gap-5 text-sm">
      <a href="#home" class="nav-link mobile-link">Home</a>
      <a href="about.php" class="nav-link mobile-link">About Us</a>
      <a href="chart.php" class="nav-link mobile-link">Live Charts</a>
      <a href="approach.php" class="nav-link mobile-link">Our Approach</a>
      <a href="investment-plans.php" class="nav-link mobile-link">Investment Plans</a>
      <a href="contact.php" class="nav-link mobile-link">Contact Us</a>
      <a href="contact.php" class="gold-button rounded-full px-6 py-3 text-center font-bold">Get Started</a>
    </div>
  </div>
</header>


<script>
  // MOBILE NAVIGATION
  const menuToggle = document.getElementById("menu-toggle");
  const mobileMenu = document.getElementById("mobile-menu");

  menuToggle.addEventListener("click", () => {
    const isHidden = mobileMenu.classList.toggle("hidden-menu");
    menuToggle.setAttribute("aria-expanded", String(!isHidden));
    menuToggle.innerHTML = isHidden ? "☰" : "✕";
  });

  document.querySelectorAll(".mobile-link").forEach(link => {
    link.addEventListener("click", () => {
      mobileMenu.classList.add("hidden-menu");
      menuToggle.setAttribute("aria-expanded", "false");
      menuToggle.innerHTML = "☰";
    });
  });
</script>