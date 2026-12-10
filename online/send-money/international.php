<?php
session_start();

require('../../includes/database.php');

if (isset($_SESSION['account_number']) && $_SESSION['password'] != "") {
} else {
   header("Location:../../login/");
}
$account_number = $_SESSION['account_number'];


$account_number = $_SESSION['account_number'];
$password = $_SESSION['password'];

$query = "SELECT *
			FROM accounts	
			WHERE account_number = '$account_number'
			&&   password = '$password'";

$result = mysqli_query($con, $query) or die(mysqli_connect_error());
$rows = mysqli_num_rows($result);
if ($rows == 1) {
   while ($data = mysqli_fetch_assoc($result)) {

      extract($data);

      $errors = array("");

      if (isset($_SESSION['transfer_error']) != "") {
         $transfer_error = $_SESSION['transfer_error'];
      } else {
         $transfer_error = "";
      }


      include('../included/head.php');
?>

      <body class="layout-4">
         <!-- Page Loader -->
         <?php
         include('../included/loader.php')
         ?>

         <div id="app">
            <div class="main-wrapper main-wrapper-1">
               <div class="navbar-bg"></div>

               <?php
               include('../included/top-nav.php');
               ?>

               <?php
               include('../included/left-side.php');
               ?>

               <!-- Start app main Content -->
               <div class="main-content">
                  <section class="section">
                     <div class="row">
                        <?php
                        # include('../included/user-pan.php');
                        ?>
                        <div class="row row-deck">
                           <div style="margin:auto;" class="col-12 col-md-6 col-lg-6">
                              <div class="card">
                                 <?php
                                 if ($transfer_error != '') {
                                 ?>
                                    <div class="alert alert-warning alert-dismissible fade show" role="alert">
                                       <strong><?php echo $transfer_error ?></strong>
                                       <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                          <span aria-hidden="true">&times;</span>
                                       </button>
                                    </div>
                                 <?php } ?>
                                 <div class="card-header">
                                    <h4>International Money Transfer</h4>
                                 </div>
                                 <div class="card-body">
                                    <form action="../bank-manager.php?action=trans-fer" method="post">
                                       <div class="alert alert-primary">
                                          <input type="text" style="font-weight:bolder; text-align:center;font-size: 15px;" class="form-control" placeholder="Acc Number - <?php echo $account_number; ?>" disabled name="" id="">
                                         
                                          <p style="text-align:center;">Current Balance: <span style="text-align:right;"><b><?php echo $currency . " " . number_format($balance, 2); ?></b></span></p>
                                       </div>

                                       <div class="row">
                                          <div class="col-lg-6 col-sm-12 form-group">
                                             <label style="font-weight:bolder;"> <i class="fas fa-university"></i> Bank Name</label>
                                             <input type="text" required placeholder="Beneficiary Bank Name" name="bank_name" class="form-control">
                                          </div>
                                          <div class="col-lg-6 col-sm-12 form-group">
                                             <label style="font-weight:bolder;"> <i class="fas fa-smile"></i> Account Name</label>
                                             <input type="text" required placeholder="Acc-holder's Name" name="acc_name" class="form-control">
                                          </div>
                                          <div class="col-12 form-group">
                                             <label style="font-weight:bolder;"> <i class="fas fa-book"></i> Account Number</label>
                                             <input required style="font-weight:bold; text-align:center;" inputmode="numeric" name="anumber" maxlength="10" type="number" placeholder="100*****2XX" class="form-control">
                                          </div>
                                          <div class="col-lg-4 col-sm-12">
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
                                          <div class="col-lg-12 col-sm-12 form-group">
                                             <label style="font-weight:bolder;"> <i class="fas fa-credit-card"></i> Amount </label>
                                             <input required style="font-weight:bold;" name="amount" inputmode="numeric" type="number" placeholder="" class="form-control">
                                          </div>
                                          <div class="col-lg-6 col-sm-12 form-group">
                                             <label style="font-weight:bolder;"> <i class="fas fa-map-marker"></i> Country of Destination</label>
                                             <select required style="font-weight:bold;" class="form-control">
                                                <?php
                                                $country_list = mysqli_query($con, "SELECT * FROM apps_countries") or die(mysql_error());
                                                while ($row = mysqli_fetch_assoc($country_list)) {
                                                ?>
                                                   <option style="font-weight:bold;" value="<?php echo $row['country_name']; ?>"><?php echo $row['country_name']; ?></option>
                                                <?php } ?>
                                             </select>
                                          </div>
                                          <div class="col-lg-6 col-sm-12 form-group">
                                             <label style="font-weight:bolder;"> <i class="fas fa-redo"></i> Swift Code </label>
                                             <input required type="text" name="swift" placeholder="1******00" max="999999999" maxlength="20" class="form-control">
                                          </div>
                                          <div class="col-12 form-group">
                                             <label> <i class="fas fa-comments"></i> Narration</label>
                                             <textarea required name="narration" style="font-weight:bold;" placeholder="" class="form-control"></textarea>
                                             <input type="hidden" name="account_number" value="<?php echo $account_number ?>">
                                             <input type="hidden" name="email" value="<?php echo $email ?>">
                                             <input type="hidden" name="balance" value="<?php echo $balance ?>">
                                             <input type="hidden" name="status" value="<?php echo $status ?>">
                                             <input type="hidden" name="transfer" value="<?php echo $transfer ?>">
                                             <input type="hidden" name="full_name" value="<?php echo $fname . " " . $lname ?>">
                                          </div>
                                          <div class="col-12 form-group">
                                             <input type="hidden" name="mypin" value="<?php echo $pin ?>">
                                             <label style="font-weight:bolder;"> <i class="fas fa-lock"></i> 4-Digit PIN </label>
                                             <input style="font-weight:bolder; font-size: 17px; text-align:center" required type="password" max="9999" inputmode="numeric" maxlength="4" name="pin" placeholder="****" class="form-control">
                                          </div>
                                       </div>


                                       <div class="card-footer text-right">
                                          <input class="btn btn-primary mr-1" value="Place Transfer" type="submit">
                                       </div>
                                    </form>
                                 </div>
                              </div>
                           </div>
                        </div>
                  </section>
               </div>

         <?php
         include('../included/footer.php');
      }
   }
         ?>