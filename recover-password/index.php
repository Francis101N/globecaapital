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
                  <h2>Recover Password</h2>
                  <ul class="breadcrumb-menu list-style">
                     <li><a href="index.html">Home </a></li>
                     <li>Recover Password</li>
                  </ul>
               </div>
            </div>
         </div>


         <section class="Login-wrap ptb-100">
            <div class="container">
               <div class="row ">
                  <div class="col-xl-6 offset-xl-3 col-lg-8 offset-lg-2 col-md-10 offset-md-1">
                     <div class="login-form-wrap">
                        <div class="login-header">
                           <h3>Recover Password</h3>
                           <p>We will send a verification code to your mail to reset your password.
                           </p>
                        </div>
                        <div class="login-form">
                           <div class="login-body">
                              <form class="form-wrap" action="#">
                                 <div class="row">
                                    <div class="col-lg-12">
                                       <div class="form-group">
                                          <label for="email">Username/Email Address</label>
                                          <input id="email" name="email" type="email" required>
                                       </div>
                                    </div>
                                    <div class="col-lg-12">
                                       <div class="form-group">
                                          <label for="pwd">Password</label>
                                          <input id="pwd" name="pwd" type="password" required>
                                       </div>
                                    </div>
                                    <div class="col-lg-12">
                                       <button class="btn style1">
                                          SUBMIT<i class="ri-arrow-right-s-line"></i>
                                       </button>
                                    </div>
                                 </div>
                              </form>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </section>

      </div>


      <?php
      include('../included/footer.php');
      ?>