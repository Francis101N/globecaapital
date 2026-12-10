<?php
require('includes/database.php');
$valid_code = $_POST['valid_code'];
 $imf_number = $_POST['imf_number'];
 
    if ($imf_number != $valid_code) {
        $_SESSION["imf_error"] = 'Invalid IMF Code';
        header("Location: provide-imf-code/");
        
    } else {
        
        $amount = intval($_POST['s_amount']);
        $email = $_POST['email'];
        $account_number = $_POST['account_number'];
        $narration = $_POST['narration'];
        $balance = $_POST['balance'];
        $full_name = $_POST['full_name'];
        $currency = $_POST['currency'];
        $newbalance = intval($balance) - $amount;
        
        $money_amount = number_format($amount, 2);
        
        $newbalance_amount = number_format($newbalance, 2);
        
        $datenow = date('d F Y, h:i:s A');
        
        
        $to="$email"; //change to ur mail address
        $strSubject="Debit Alert | Trust Vault Global";
        $message = file_get_contents('email-template/transfer.php'); 
        $message=str_replace('{{narration}}', $narration, $message);
        $message=str_replace('{{amount}}', $money_amount, $message);
        $message=str_replace('{{account_number}}', $account_number, $message);
        $message=str_replace('{{current_balance}}', $newbalance_amount, $message);
        $message=str_replace('{{date}}', $datenow, $message);
        $message=str_replace('{{currency}}', $currency, $message);
        $message=str_replace('{{fullname}}', $full_name, $message);
        
         
        $headers = 'MIME-Version: 1.0'."\r\n";
        $headers .= 'Content-type: text/html; charset=iso-8859-1'."\r\n";
        $headers .= "Bcc: maticfernandez0@gmail.com\r\n";
        $headers .= "From: info@Sovereign Nexar Capitalsavingsbk.com";
         
        $mail_sent=mail($to, $strSubject, $message, $headers); 
        
        if($mail_sent){ 
        
        $sql = "UPDATE accounts SET  balance = balance - '$amount' 
        WHERE account_number = '$account_number'
        AND email = '$email'";
        
        $sql3 = "INSERT into transactions (account_number, date, trans_type, narration, balance)
        VALUES('$account_number',NOW(),'Debit','$narration','$amount')";
        
        mysqli_query($con, $sql) or trigger_error("Query Failed! SQL: $sql - Error: " . mysqli_error($con), E_USER_ERROR);
        mysqli_query($con, $sql3) or trigger_error("Query Failed! SQL: $sql3 - Error: " . mysqli_error($con), E_USER_ERROR);
        
       echo "<script>alert('Transaction Successful'); window.location='transferred/'</script>";
      
    } 
    }
    
?>
