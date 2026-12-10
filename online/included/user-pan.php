<div class="col-lg-4 col-md-4 col-sm-12">
    <div class="card card-statistic-2">
        <div class="card-stats">
            <div class="card-stats-title">Transaction Statistics -
                <div class="dropdown d-inline">
                    <a class="font-weight-600 dropdown-toggle" data-toggle="dropdown" href="#" id="Transactions-month">Last Month</a>
                    <ul class="dropdown-menu dropdown-menu-sm">
                        <li class="dropdown-title">Select Month</li>
                        <li><a href="#" class="dropdown-item">January</a></li>
                        <li><a href="#" class="dropdown-item">February</a></li>
                        <li><a href="#" class="dropdown-item">March</a></li>
                        <li><a href="#" class="dropdown-item">April</a></li>
                        <li><a href="#" class="dropdown-item">May</a></li>
                        <li><a href="#" class="dropdown-item">June</a></li>
                        <li><a href="#" class="dropdown-item">July</a></li>
                        <li><a href="#" class="dropdown-item">August</a></li>
                        <li><a href="#" class="dropdown-item">September</a></li>
                        <li><a href="#" class="dropdown-item">October</a></li>
                        <li><a href="#" class="dropdown-item">November</a></li>
                        <li><a href="#" class="dropdown-item">December</a></li>
                    </ul>
                </div>
            </div>
            <div class="card-stats-items">
                <div class="card-stats-item">
                    <div class="card-stats-item-count text-warning">0</div>
                    <div class="card-stats-item-label">Pending</div>
                </div>
                <div class="card-stats-item">
                    <div class="card-stats-item-count text-primary">02</div>
                    <div class="card-stats-item-label">Aborted</div>
                </div>
                <div class="card-stats-item">
                    <div class="card-stats-item-count text-success">23</div>
                    <div class="card-stats-item-label">Completed</div>
                </div>
            </div>
        </div>
        <div class="card-icon shadow-primary bg-primary">
            <i class="fas fa-archive"></i>
        </div>
        <div class="card-wrap">
            <div class="card-header">
                <h4>Account Number </h4>
            </div>
            <div style="font-size:22px; font-family: 'Montserrat', serif"class="card-body">
                <?php echo $account_number ?>
            </div>
        </div>
    </div>
</div>
<div class="col-lg-8 col-md-8 col-sm-12">
    <div class="card card-statistic-2">
        <div style="margin:auto;">
            <?php # if($status == 0){ ?>
            <!--
            <p style="margin:auto; text-align:center"><img style="margin:auto; text-align:center;" height="70px" width="70px" src="../frozen.gif"></p>
            <p style="margin:auto; text-align:center; color:red; font-weight:bolder;"> <b>Account Frozen</b> </p>
            -->
            <?php # } ?>
        </div>
        <div class="card-icon shadow-primary bg-primary">
            <i class="fas fa-credit-card"></i>
        </div>
        <div class="card-wrap">
            <div class="card-header">
                <h4>Available Balance</h4>
            </div>
            <?php
            setlocale(LC_MONETARY, 'en_US');
            $balance_new =  money_format('%i', $balance) . "\n";
            $balance_neww = substr("$balance_new", 3)
            ?>
            <div style="font-size:22px; font-family: 'Montserrat', serif" class="card-body">
                <?php echo $currency . " " . $balance_neww; ?>
            </div>
        </div>
    </div>
</div>
<!--
<div class="col-lg-4 col-md-4 col-sm-12">
    <div class="card card-statistic-2">
        <div style="margin:auto;">
            <?php # if($status == 0){ ?>
            <!--
            <p style="margin:auto; text-align:center"><img style="margin:auto; text-align:center;" height="70px" width="70px" src="../frozen.gif"></p>
            <p style="margin:auto; text-align:center; color:red; font-weight:bolder;"> <b>Account Frozen</b> </p>
           
            <?php # } ?>
        </div>
        <div class="card-icon shadow-primary bg-primary">
            <i class="fas fa-book"></i>
        </div>
        <div class="card-wrap">
            <div class="card-header">
                <h4>Checkings</h4>
            </div>
            <div class="card-body">
                <?php
                #$bal = 0.05*$balance;
                #setlocale(LC_MONETARY, 'en_US');
                #$balance_new =  money_format('%i', $bal) . "\n";
                #$balance_newww = substr("$balance_new", 3)
                #?>
                <?php #echo $currency . " " . $balance_newww; ?>
            </div>
        </div>
    </div>
</div>
 -->

</div>