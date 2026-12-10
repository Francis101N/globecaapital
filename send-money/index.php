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


      <div class="content-wrapper">

         <div class="breadcrumb-wrap bg-f br-1">
            <div class="container">
               <div class="breadcrumb-title">
                  <h2>Send Money</h2>
                  <ul class="breadcrumb-menu list-style">
                     <li><a href="..//">Home </a></li>
                     <li>Send Money</li>
                  </ul>
               </div>
            </div>
         </div>


         <section class="convert-wrap ptb-100">
            <div class="container">
               <div class="row">
                  <div class="col-xl-6 offset-xl-3 col-lg-8 offset-lg-2">
                     <div class="section-title style1 text-center mb-40">
                        <span>EASY MONEY TRANSFER</span>
                        <h2>Send Money With Cuex,The World's Trusted Currency Authority</h2>
                     </div>
                  </div>
               </div>
               <div class="convert-box">
                  <ul class="convert-tablist list-style" role="tablist">
                     <li class="nav-item">
                        <a href="../converter/"><i class="ri-exchange-dollar-line"></i>Convert</a>
                     </li>
                     <li class="nav-item">
                        <a class="active" href="../send-money/"><i class="ri-send-plane-line"></i>Send</a>
                     </li>
                     <li class="nav-item">
                        <a href="../chart/"><i class="ri-line-chart-line"></i>Charts</a>
                     </li>
                     <li class="nav-item">
                        <a href="../alerts/"><i class="ri-notification-3-line"></i>Alerts</a>
                     </li>
                  </ul>
                  <div class="convert-tabcontent">
                     <div class="row align-items-center gx-5">
                        <div class="col-lg-6">
                           <div class="alert-video-img style2">
                              <img src="../assets/img/about/converter-2.jpg" alt="Image">
                           </div>
                        </div>
                        <div class="col-lg-6">
                           <div class="alert-content">
                              <h3>The Fastest &amp; Most Trusted Way To Send Money Worldwide</h3>
                              <h5>Millions of people check our rates and send money with us everyday.</h5>
                              <ul class="content-feature-list list-style">
                                 <li><i class="flaticon-checked"></i>See our low fees &amp; exchange rate in real-time.</li>
                                 <li><i class="flaticon-checked"></i>Transparent delivery time so you can move money fast.</li>
                                 <li><i class="flaticon-checked"></i>Sign up for a free personal or business account in minutes.</li>
                              </ul>
                              <ul class="payment-method list-style">
                                 <li><img src="../assets/img/about/payment-1.png" alt="Image"></li>
                                 <li><img src="../assets/img/about/payment-2.png" alt="Image"></li>
                                 <li><img src="../assets/img/about/payment-3.png" alt="Image"></li>
                                 <li><img src="../assets/img/about/payment-4.png" alt="Image"></li>
                              </ul>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </section>


         <section class="map-wrap ptb-100 bg-whisper">
            <div class="container">
               <div class="row">
                  <div class="col-xl-6 offset-xl-3 col-lg-8 offset-lg-2">
                     <div class="section-title style1  text-center mb-40">
                        <span>SEND MONEY TO 100+ COUNTRIES</span>
                        <h2>Exchange Money Across The World In Real Time With Lowest Fees</h2>
                     </div>
                  </div>
                  <div class="col-lg-10 offset-lg-1">
                     <div class="map-img">
                        <img src="../assets/img/map-1.png" alt="Image">
                     </div>
                  </div>
               </div>
            </div>
         </section>


         <div class="feature-wrap style1 pt-100 pb-75">
            <div class="container">
               <div class="row">
                  <div class="col-xl-6 offset-xl-3 col-lg-10 offset-lg-1">
                     <div class="section-title style1 text-center mb-40">
                        <span>TRANSFER PROCESS</span>
                        <h2>Set Up &amp; Exchange Money From Your Cards In A Minute</h2>
                     </div>
                  </div>
               </div>
               <div class="row justify-content-center">
                  <div class="col-xl-4 col-lg-6 col-md-6">
                     <div class="feature-card style3">
                        <div class="feature-title">
                           <span>
                              <i class="ri-user-add-line"></i>
                           </span>
                           <h3>Create Account</h3>
                        </div>
                        <p>Lorem ipsum dolor sit amet iusn consect tetur adig elitor fugit pariatur iusto provid entomo dolor amet.</p>
                     </div>
                  </div>
                  <div class="col-xl-4 col-lg-6 col-md-6">
                     <div class="feature-card style3">
                        <div class="feature-title">
                           <span>
                              <i class="ri-article-line"></i>
                           </span>
                           <h3>Enter Details</h3>
                        </div>
                        <p>Lorem ipsum dolor sit amet iusn consect tetur adig elitor fugit pariatur iusto provid entomo dolor amet.</p>
                     </div>
                  </div>
                  <div class="col-xl-4 col-lg-6 col-md-6">
                     <div class="feature-card style3">
                        <div class="feature-title">
                           <span>
                              <i class="ri-send-plane-line"></i>
                           </span>
                           <h3>Confirm &amp; Send</h3>
                        </div>
                        <p>Lorem ipsum dolor sit amet iusn consect tetur adig elitor fugit pariatur iusto provid entomo dolor amet.</p>
                     </div>
                  </div>
               </div>
            </div>
         </div>


         <section class="currency-wrap pb-75">
            <div class="container">
               <div class="row">
                  <div class="col-xl-6 offset-xl-3 col-lg-8 offset-lg-2">
                     <div class="section-title style1 text-center mb-40">
                        <span>CURRENCY PROFILE</span>
                        <h2>Get These Local Account Details Just Like Pay A Local</h2>
                     </div>
                  </div>
               </div>
               <div class="row justify-content-center">
                  <div class="col-xl-4 col-lg-6 col-md-6">
                     <div class="currency-card style2">
                        <div class="currency-flag"><img src="../assets/img/flag/usa.png" alt="Image"></div>
                        <div class="currency-info">
                           <h3><a href="../register/">Transfer To USA
                                 <i class="ri-arrow-right-s-line"></i>
                              </a></h3>
                        </div>
                     </div>
                  </div>
                  <div class="col-xl-4 col-lg-6 col-md-6">
                     <div class="currency-card style2">
                        <div class="currency-flag"><img src="../assets/img/flag/eu.png" alt="Image"></div>
                        <div class="currency-info">
                           <h3><a href="../register/">Transfer To Europe
                                 <i class="ri-arrow-right-s-line"></i>
                              </a></h3>
                        </div>
                     </div>
                  </div>
                  <div class="col-xl-4 col-lg-6 col-md-6">
                     <div class="currency-card style2">
                        <div class="currency-flag"><img src="../assets/img/flag/uk.png" alt="Image"></div>
                        <div class="currency-info">
                           <h3><a href="../register/">Transfer To UK
                                 <i class="ri-arrow-right-s-line"></i>
                              </a></h3>
                        </div>
                     </div>
                  </div>
                  <div class="col-xl-4 col-lg-6 col-md-6">
                     <div class="currency-card style2">
                        <div class="currency-flag"><img src="../assets/img/flag/canada.png" alt="Image"></div>
                        <div class="currency-info">
                           <h3><a href="../register/">Transfer To Canada
                                 <i class="ri-arrow-right-s-line"></i>
                              </a></h3>
                        </div>
                     </div>
                  </div>
                  <div class="col-xl-4 col-lg-6 col-md-6">
                     <div class="currency-card style2">
                        <div class="currency-flag"><img src="../assets/img/flag/australia.png" alt="Image"></div>
                        <div class="currency-info">
                           <h3><a href="../register/">Transfer To AUS
                                 <i class="ri-arrow-right-s-line"></i>
                              </a></h3>
                        </div>
                     </div>
                  </div>
                  <div class="col-xl-4 col-lg-6 col-md-6">
                     <div class="currency-card style2">
                        <div class="currency-flag"><img src="../assets/img/flag/japan.png" alt="Image"></div>
                        <div class="currency-info">
                           <h3><a href="../register/">Transfer To Japan
                                 <i class="ri-arrow-right-s-line"></i>
                              </a></h3>
                        </div>
                     </div>
                  </div>
                  <div class="col-xl-4 col-lg-6 col-md-6">
                     <div class="currency-card style2">
                        <div class="currency-flag"><img src="../assets/img/flag/india.png" alt="Image"></div>
                        <div class="currency-info">
                           <h3><a href="../register/">Transfer To India
                                 <i class="ri-arrow-right-s-line"></i>
                              </a></h3>
                        </div>
                     </div>
                  </div>
                  <div class="col-xl-4 col-lg-6 col-md-6">
                     <div class="currency-card style2">
                        <div class="currency-flag"><img src="../assets/img/flag/newzland.png" alt="Image"></div>
                        <div class="currency-info">
                           <h3><a href="../register/">Transfer To NZ
                                 <i class="ri-arrow-right-s-line"></i>
                              </a></h3>
                        </div>
                     </div>
                  </div>
                  <div class="col-xl-4 col-lg-6 col-md-6">
                     <div class="currency-card style2">
                        <div class="currency-flag"><img src="../assets/img/flag/france.png" alt="Image"></div>
                        <div class="currency-info">
                           <h3><a href="../register/">Transfer To France
                                 <i class="ri-arrow-right-s-line"></i>
                              </a></h3>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </section>

      </div>


      <?php
      include('../included/footer.php')
      ?>