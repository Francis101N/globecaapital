<?php
require_once('fns.php');

require_once('PHPMailer/PHPMailerAutoload.php');

  // create short variable names
  $accountnumber=$_POST['accountNum'];
  $date_time=addslashes($_POST['date/time']);
  $from=$_POST['from'];
  $amount=$_POST['amount'];
  $action=$_POST['action'];
  $currency=$_POST['currency'];
  $reference=addslashes($_POST['reference']);
  $transaction=addslashes($_POST['transaction']);
  $show_transfer = $_POST['transfermodule'];

  if (!$accountnumber || !$amount)
  {
     $msg = 'error1';
     include('update_account.php');
     exit;
  }
	
	$amount = str_replace(',','',$amount);
	$amount = str_replace(' ','',$amount);
	
	
	//Get current balance so you can update record accordingly
	include ('connect.php');
    require_once('fns.php');
	
	//
		$query = "select * from $tab_transact where accountnumber='".$accountnumber."' order by id desc";
  		$result = mysqli_query($conn,$query);
  		$row = mysqli_fetch_array($result);	
		$balance = $row['balance'];
	
	
	
	if($action == 'DEBIT')
	{
		$debit = $amount;
		$balance = $balance - $debit;
		$credit = 0;
		$subject = $org.' Transaction Alert [Debit: '.number_format($amount).' '.$currency.' ]';
    
	update_notification("Your account was debited with $".number_format($amount),$accountnumber);
    
	}
	if($action == 'CREDIT')
	{
		$debit = 0;
		$credit = $amount;
		$balance = $balance + $credit;
		$subject = $org.' Transaction Alert [Credit: '.number_format($amount).' '.$currency.' ';

	update_notification("Your account was credited with $".number_format($amount),$accountnumber);
	}

	
	
 $query = "insert into $tab_transact set date_time='".$date_time."', reference = '".$reference."', description = '".$transaction."', debit = '".$debit."', credit = '".$credit."', balance = '".$balance."', currency = '".$currency."', accountnumber='".$accountnumber."'";
  $result = mysqli_query($conn,$query);
	//Update transfer module if you want it to show or not
	mysqli_query($conn,"update $tab_account set status = '$show_transfer' where accountnumber = '$accountnumber'");
	
	
	$query_a = "select * from $tab_account where accountnumber='".$accountnumber."'";
  	$result_a = mysqli_query($conn,$query_a);
  	$row_a = mysqli_fetch_array($result_a);
		
		//Send Email Notification to Customer
		
  $toaddress = $row_a['email'];

$mailcontent = '
<div style="font-family: \'Segoe UI\', Tahoma, Geneva, Verdana, sans-serif; font-size: 14px; color: #333; max-width: 650px; border: 1px solid #ccc; padding: 20px; line-height: 1.6;">
  
  <h3 style="color: #2a2a2a;"><u>' . htmlspecialchars($org) . ' Electronic Notification Service</u></h3>

  <p>We wish to inform you that a <strong>' . htmlspecialchars($action) . '</strong> transaction has been processed on your account.</p>
  
  <p><strong>Transaction Details:</strong></p>
  <table style="width: 100%; border-collapse: collapse;">
    <tr>
      <td style="padding: 5px;"><strong>Account Number:</strong></td>
      <td style="padding: 5px;">******' . substr(htmlspecialchars($row_a['accountnumber']), 5) . '</td>
    </tr>
    <tr>
      <td style="padding: 5px;"><strong>Transaction Location:</strong></td>
      <td style="padding: 5px;">ONLINE</td>
    </tr>
    <tr>
      <td style="padding: 5px;"><strong>From:</strong></td>
      <td style="padding: 5px;">' . htmlspecialchars($from) . '</td>
    </tr>
    <tr>
      <td style="padding: 5px;"><strong>Description:</strong></td>
      <td style="padding: 5px;">' . htmlspecialchars($transaction) . '</td>
    </tr>
    <tr>
      <td style="padding: 5px;"><strong>Amount:</strong></td>
      <td style="padding: 5px;">' . number_format($amount, 2) . ' ' . htmlspecialchars($currency) . '</td>
    </tr>
    <tr>
      <td style="padding: 5px;"><strong>Value Date:</strong></td>
      <td style="padding: 5px;">' . htmlspecialchars($date_time) . '</td>
    </tr>
    <tr>
      <td style="padding: 5px;"><strong>Time of Transaction:</strong></td>
      <td style="padding: 5px;">' . date('h:i A') . '</td>
    </tr>
  </table>

  <p><strong>Account Balance:</strong></p>
  <ul style="list-style-type: none; padding-left: 0;">
    <li><strong>Current Balance:</strong> ' . number_format($balance, 2) . ' ' . htmlspecialchars($currency) . '</li>
    <li><strong>Available Balance:</strong> ' . number_format($balance, 2) . ' ' . htmlspecialchars($currency) . '</li>
  </ul>

  <p>Thank you for banking with <strong>' . htmlspecialchars($org) . '</strong>.</p>
  <p><a href="' . htmlspecialchars($official_website) . '" target="_blank">' . htmlspecialchars($official_website) . '</a></p>


</div>';


send_email($toaddress,$row_a['firstname'].' '.$row_a['lastname'],$subject,$mailcontent,$sender_email);

	
  // include('update_sms.php'); 
  $msg = "success1";
  include ('update_account.php');
  exit();
?>
