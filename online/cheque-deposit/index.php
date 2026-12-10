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
    if (isset($_SESSION['transfer_info']) != "") {
      $transfer_info = $_SESSION['transfer_info'];
    } else {
      $transfer_info = "";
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
                      <div class="card-header">
                        <h4>Cheque Deposit - <small>With your camera enabled phone take a photo of the front and back of the endorsed check. Submit the photos and you are done! The deposit process is underway as if you had gone to the bank!</small></h4>
                      </div>
                      <div class="card-body">
                        <p class="card-text" style="font-weight:bold;">
                          Using this method, Account holders gets an option to deposit a cheque to account. Please do Upload clear images of the scanned front-side and back-side of your cheque
                        </p>

                        <br> <br>
                        <form action="../bank-manager.php?action=cheque-deposit" method="POST" enctype="multipart/form-data">
                          <div class="row">
                            <div class="col-lg-6 col-md-12">
                              <div class="form-group">
                                <label for="customFile1"><b>Front Page</b></label>
                                <div class="custom-file">
                                  <input required type="file" name="frontpage" class="custom-file-input" id="customFile1" />
                                  <label class="custom-file-label" for="customFile">Choose file</label>
                                </div>
                              </div>
                            </div>
                            <div class="col-lg-6 col-md-12">
                              <div class="form-group">
                                <label for="customFile"><b>Back Page</b></label>
                                <div class="custom-file">
                                  <input required type="file" name="backpage" class="custom-file-input" id="customFile" />
                                  <label class="custom-file-label" for="customFile">Choose file</label>
                                </div>
                              </div>
                            </div>
                          </div>
                          <div class="col-12">
                            <div class="form-group">
                              <label for="basic-addon5"><b>Bank Name - <small>(from which cheque is issued)</small></b></label>
                              <div class="input-group input-group-merge mb-2">
                                <div class="input-group-prepend">
                                  <span class="input-group-text" id="basic-addon5"><i data-feather="home"></i></span>
                                </div>
                                <input type="text" name="bank_name" class="form-control" placeholder="Cheque Issuing Bank Name" aria-label="Bank Name " aria-describedby="basic-addon5" />
                              </div>
                            </div>
                          </div>
                          <input type="hidden" name="account_number" value="<?php echo $account_number; ?>">
                          <label for=""><b>Amount</b></label>
                          <div class="input-group mb-2">
                            <div class="input-group-prepend">
                              <span class="input-group-text"><?php echo $currency ?></span>
                            </div>
                            <input type="text" required class="form-control" name="amount" placeholder="Input Cheque Amount" aria-label="Amount (to the nearest dollar)" />
                            <div class="input-group-append">
                              <span class="input-group-text">.00</span>
                            </div>
                          </div>
                          <div class="card-footer text-center">
                            <input class="btn btn-primary mr-1" value="Deposit Cheque" type="submit">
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