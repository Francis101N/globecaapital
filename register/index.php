<?php
session_start();

$errors = array("");

if (isset($_SESSION['reg_error']) != "") {
   $reg_error = $_SESSION['reg_error'];
} else {
   $reg_error = "";
}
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
                  <h2>Register</h2>
                  <ul class="breadcrumb-menu list-style">
                     <li><a href="/">Home </a></li>
                     <li>Register</li>
                  </ul>
               </div>
            </div>
         </div>


         <section class="Login-wrap ptb-100">
            <div class="container">
               <form action="../online/bank-manager.php?action=cre-ate" method="post">
                  <div class="row ">
                     <div class="col-xl-10 col-lg-10  col-md-10 offset-md-1">
                        <div class="login-form-wrap">
                           <div class="login-header">
                              <h3>Enroll For A New Account</h3>
                              <p><small>Enroll in <?php echo $siteName ?> Online Banking | <b>Let's Get Started</b></small></p>
                           </div>
                           <div class="login-form">
                              <div class="login-body">
                                 <div class="form-wrap">
                                    <div class="row">
                                       <?php
                                       if ($reg_error != '') {
                                       ?>
                                          <div class="alert alert-primary alert-icon alert-dismissible">
                                             <em class="icon ni ni-cross-circle"></em> <strong></strong><?php echo $reg_error ?> <button class="close" data-dismiss="alert"></button>
                                          </div>
                                       <?php } ?>
                                       <div class="col-sm-12 col-lg-4">
                                          <div class="form-group">
                                             <label for="username"><small>First Name</small><span class="text-primary">* </span></label>
                                             <input id="text" name="fname" placeholder="First Name" type="text" required>
                                          </div>
                                       </div>
                                       <div class="col-sm-12 col-lg-4">
                                          <div class="form-group">
                                             <label for="username"><small>Middle Name</small></label>
                                             <input id="text" name="mname" placeholder="Middle Name" type="text">
                                          </div>
                                       </div>
                                       <div class="col-sm-12 col-lg-4">
                                          <div class="form-group">
                                             <label for="username"><small>Last Name</small><span class="text-primary">* </span></label>
                                             <input id="text" name="lname" placeholder="Last Name" type="text" required>
                                          </div>
                                       </div>
                                       <div class="col-12 col-lg-8">
                                          <div class="form-group">
                                             <label for="username"><small><b>Email</b> </small><span class="text-primary">* </span></label>
                                             <input id="email" name="email" type="email" placeholder="sample@<?php echo $siteDomain ?>" required>
                                          </div>
                                       </div>
                                       <div class="col-sm-12 col-lg-4">
                                          <div class="form-group">
                                             <label for="phone"><small><b>Phone Number</b></small><span class="text-primary">* </span></label>
                                             <input id="text" name="phone" placeholder="+1 (000) 000-0000" type="phone" required>
                                          </div>
                                       </div>

                                       <div class="col-sm-12 col-lg-4">
                                          <div class="form-group">
                                             <label for="phone"><small><b>Gender</b></small><span class="text-primary">* </span></label>
                                             <select class="form-control" name="gender" id="">
                                                <option value="Male">Male</option>
                                                <option value="Female">Female</option>
                                             </select>
                                          </div>
                                       </div>
                                       <div class="col-sm-12 col-lg-4">
                                          <div class="form-group">
                                             <label for="phone"><small><b>Date of Birth</b></small><span class="text-primary">* </span></label>
                                             <input type="date" name="dob" id="">
                                          </div>
                                       </div>
                                       <div class="col-sm-12 col-lg-4">
                                          <div class="form-group">
                                             <label for="">Account Type</label>
                                             <select required name="acc_type" id="acctype" class="form-first-name form-control" id="form-first-name">
                                                <option value="Checking Account">Checking Account</option>
                                                <option value="Savings Account">Saving Account</option>
                                                <option value="Fixed Deposit Account">Fixed Deposit Account</option>
                                                <option value="Current Account">Current Account</option>
                                                <option value="Business Account">Business Account</option>
                                                <option value="Non Resident Account">Non Resident Account</option>
                                                <option value="Cooperate Business Account">Cooperate Business Account</option>
                                                <option value="Investment Account">Investment Account</option>
                                             </select>
                                          </div>
                                       </div>

                                       <hr style="border: 1px dashed">
                                       <br>
                                       <div class="col-lg-12">
                                          <div class="form-group">
                                             <label for="email"><small>Residential Address</small><span class="text-primary">* </span></label>
                                             <input id="email" name="address" type="address" required>
                                          </div>
                                       </div>
                                       <div class="col-lg-3 col-sm-12">
                                          <div class="form-group">
                                             <label for="email"><small>Postal Code</small><span class="text-primary">* </span></label>
                                             <input id="email" name="postalcode" type="text" required>
                                          </div>
                                       </div>
                                       <div class="col-lg-3 col-sm-12">
                                          <div class="form-group">
                                             <label for="email"><small>State</small><span class="text-primary">* </span></label>
                                             <input id="email" name="state" type="address" required>
                                          </div>
                                       </div>
                                       <div class="col-sm-12 col-lg-3">
                                          <div class="form-group">
                                             <label for="phone"><small><b>Country</b></small><span class="text-primary">* </span></label>
                                             <select required class="form-control" name="country" id="">
                                                <?php
                                                include('../includes/database.php');
                                                $country_list = mysqli_query($con, "SELECT * FROM apps_countries") or die(mysql_error());
                                                while ($row = mysqli_fetch_assoc($country_list)) {
                                                ?>
                                                   <option value="<?php echo $row['country_name']; ?>"><?php echo $row['country_name']; ?></option>

                                                <?php } ?>
                                             </select>
                                          </div>
                                       </div>
                                       <div class="col-lg-3 col-sm-12">
                                          <div class="form-group">
                                             <label for="currency" class="">Currency<span class="text-primary">* </span><i class="fa fa-credit-card"></i></label>
                                             <select required class="form-control show-tick ms select2" name="currency">
                                                <option value="&dollar;">($) Dollar</option>
                                                <option value="&euro;">(€) Euros </option>
                                                <option value="&pound;">(£) Pounds</option>
                                                <option value="&#20803;"> (元)Yuan </option>
                                                <option value="&yen;">(¥) Yen</option>
                                                <option value="&#8361;">(₩) Won</option>
                                                <option value="&#8358;">(₦) Naira</option>
                                                <option value="&#8377;">(₹) Indian Rupee</option>
                                                <option value="&#8369;">(₱) Pesos</option>
                                             </select>
                                          </div>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                     <div class="col-xl-10 col-lg-10  col-md-10 offset-md-1">
                        <div class="login-form-wrap">
                           <div class="login-header">
                              <h3>Account Security Information</h3>
                           </div>
                           <div class="login-form">
                              <div class="login-body">
                                 <div class="form-wrap" action="#">
                                    <div class="row">
                                       <div class="col-lg-12">
                                          <div class="form-group">
                                             <label for="pwd">Password</label>
                                             <input id="pwd" name="password" type="password" required>
                                          </div>
                                       </div>
                                       <div class="col-lg-12">
                                          <div class="form-group">
                                             <label for="pwd_2">Confirm Password</label>
                                             <input id="pwd_2" name="xpassword" type="password" required>
                                          </div>
                                       </div>
                                       <div class="col-12">
                                          <p>The password should be at least 8 characters long. To make it stronger use uppercase & lowercase letters &ampl symbols like !#&%)</p>
                                       </div>
                                       <div class="col-sm-12 col-12 mb-20">
                                          <div class="checkbox style3">
                                             <input required type="checkbox" id="test_1">
                                             <label for="test_1">
                                                I Agree with the <a class="link style1" href=".../terms-of-service/">Terms &amp; conditions</a>
                                             </label>
                                          </div>
                                       </div>
                                       <div class="col-lg-12">
                                          <div class="form-group">
                                             <button class="btn style1">
                                                CREATE ACCOUNT<i class="ri-arrow-right-s-line"></i>
                                             </button>
                                          </div>
                                       </div>
                                       <div class="col-md-12">
                                          <p class="mb-0">Have an Account? <a class="link style1" href="../login/">Sign In</a></p>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </form>
         </section>

      </div>


      <?php
      include('../included/footer.php');
      ?>