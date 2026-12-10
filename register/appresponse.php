<?php
session_start();
include('../log.php');
include('../included/head.php');


$mail = $_SESSION['mail'];
$full_name = $_SESSION['fullname'];

?>

<body>

   <?php
   include('../loader.php');
   ?>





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

      <div class="content-wrapper">

         <div class="breadcrumb-wrap bg-f br-1">
            <div class="container">
               <div class="breadcrumb-title">
                  <h2>Account Registration</h2>
                  <ul class="breadcrumb-menu list-style">
                     <li><a href="#">Successful </a></li>
                  </ul>
               </div>
            </div>
         </div>


         <section class="Login-wrap ptb-100">
            <div class="container">
               <div class="row ">
                  <div class="col-xl-10 col-lg-10  col-md-10 offset-md-1">
                     <div class="login-form-wrap">
                        <div class="login-header">
                           <h3>Welcome to <?php echo $displayName ?></h3>
                        </div>
                        <div class="login-form">
                           <div class="login-body">
                              <div class="form-wrap" action="#">
                                 <div class="row">
                                    <div class="col-lg-12">
                                       <div class="form-group">
                                          <label for="pwd">Hello</label>
                                          <input id="pwd" readonly name="password" value="<?php echo $full_name ?>" type="text" required>
                                       </div>
                                    </div>
                                    <div class="col-12">
                                       <p>
                                          Your Account Enrollment Was Successful; Please Check Your Email: <b><?php echo $mail ?></b>
                                          To Get Your Allocated Account Number & Other Banking Information

                                       </p>
                                    </div>
                                    <div class="col-sm-12 col-12 mb-20">
                                       <div class="checkbox style3">
                                          <input type="checkbox" disabled readonly checked id="test_1">
                                          <label for="test_1">
                                             Thanks for using <a class="link style1" href="#"><?php echo $siteName ?></a>
                                          </label>
                                       </div>
                                    </div>
                                    <div class="col-lg-12">
                                       <div class="form-group">
                                          <a href="../login/" class="btn style1">
                                             LOGIN NOW<i class="ri-arrow-right-s-line"></i>
                                          </a>
                                       </div>
                                    </div>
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
      include('../included/footer.php');
      ?>