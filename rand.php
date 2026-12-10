<?php

require('includes/database.php');


$num = mt_rand(10000000, 99999999);
do {
   $num = mt_rand(10000000, 99999999);
   $account = "10$num";
   $sql2 = "SELECT account_number FROM accounts 
            WHERE account_number='$account'";
   $result2 = mysqli_query($con, $sql2);
   $count2 = mysqli_num_rows($result2);
} while ($count2 > 0);

echo $account;
