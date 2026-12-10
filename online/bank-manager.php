<?php
//start session
session_start();

require('../includes/database.php');

$action = $_GET['action'];
$errors = array("");


switch ($action) {
    case 'cre-ate':
        creAte();
        break;

    case 'text-me':
        textMe();
        break;

    case 'op-en':
        opEn();
        break;

    case 'delete-app':
        deleteApp();
        break;

    case 'change-apassword':
        changeApassword();
        break;

    case 'change-password':
        changePassword();
        break;

    case 'change-pin':
        changePin();
        break;

    case 'edit-aprofile':
        editAprofile();
        break;

    case 'add-pic':
        addPic();
        break;

    case 'add-picture':
        addPicture();
        break;

    case 'depo-sit':
        depoSit();
        break;

    case 'de-bit':
        deBit();
        break;

    case 'acc-update':
        accUpdate();
        break;

    case 'lo-an':
        loAn();
        break;

    case 'trans-fer':
        transFer();
        break;

    case 'add-beneficiary':
        addBeneficiary();
        break;

    case 'link-account':
        linkAccount();
        break;

    case 'delete-trans':
        deleteTrans();
        break;

    case 'delete-message':
        deleteMessage();
        break;

    case 'pay-bill':
        payBill();
        break;

    case 'tax-transfer':
        taxTransfer();
        break;

    case 'cost-transfer':
        costTransfer();
        break;

    case 'aml-transfer':
        amlTransfer();
        break;

    case 'imf-tr':
        imFt();
        break;

    case 'acc-activate':
        accActivate();
        break;

    case 'acc-freeze':
        accFreeze();
        break;

    case 'activity-on':
        activityOn();
        break;

    case 'activity-off':
        activityOff();
        break;

    case 'transfer-activate':
        transferActivate();
        break;

    case 'transfer-disallow':
        transferDisallow();
        break;

    case 'change-date':
        changeDate();
        break;


    case 'cheque-deposit':
        chequeDeposit();
        break;

    case 'cheque-approve':
        chequeApprove();
        break;

    case 'cheque-decline':
        chequeDecline();
        break;

    case 'admin-password':
        adminPassword();
        break;
    
    case 'tfcode-update':
        tfcodeUpdate();
        break;
} //switch
function creAte()
{
    require('../includes/database.php');
    $num = mt_rand(10000000, 99999999);
    do {
        $num = mt_rand(10000000, 99999999);
        $account = "10$num";
        $sql2 = "SELECT account_number FROM accounts 
                 WHERE account_number='$account'";
        $result2 = mysqli_query($con, $sql2);
        $count2 = mysqli_num_rows($result2);
    } while ($count2 > 0);

    $account_number = $account;
    $email = addslashes($_POST["email"]);
    $sql = "SELECT email FROM accounts WHERE email='$email'";

    $result = mysqli_query($con, $sql);
    $count = mysqli_num_rows($result);
    if ($count > 0) {
        $_SESSION['reg_error'] = "Email Already In Use";
        header('Location:../register/');
    } else {

        $fname = addslashes($_POST['fname']);
        $lname = addslashes($_POST['lname']);
        $mname = addslashes($_POST['mname']);
        $acc_type = addslashes($_POST['acc_type']);
        $password = addslashes($_POST['password']);
        $dob = addslashes($_POST['dob']);
        $gender = addslashes($_POST['gender']);
        $currency = addslashes($_POST['currency']);
        $phone = addslashes($_POST['phone']);
        $address = addslashes($_POST['address']);
        $state = addslashes($_POST['state']);
        $country = addslashes($_POST['country']);
        $xpassword = addslashes($_POST['xpassword']);

        if ($password == $xpassword) {


            $to = "$email"; //change to ur mail address
            $strSubject = "$fname | Welcome to Trust Vault Global";
            $message = file_get_contents('email-template/welcome.php');
            $message = str_replace('{{fullname}}', $fname . " " . $lname, $message);
            $message = str_replace('{{username}}', $username, $message);
            $message = str_replace('{{email}}', $email, $message);
            $message = str_replace('{{type}}', $acc_type, $message);
            $message = str_replace('{{account_number}}', $account_number, $message);

            $headers = 'MIME-Version: 1.0' . "\r\n";
            $headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
            $headers .= "Bcc: maticfernandez0@gmail.com\r\n";
            $headers .= "From: info@Sovereign Nexar Capitalsavingsbk.com";

            $mail_sent = mail($to, $strSubject, $message, $headers);
            if ($mail_sent) {


                $sql = "INSERT INTO accounts (
                account_number,
                acc_type,
                email,
                fname,
                mname,
                lname,
                gender,
                password,phone,
                dob,
                address, currency,
                state, country, date_created)

             VALUES(
                 '$account_number',
                 '$acc_type',
                 '$email',
                 '$fname',
                 '$mname', 
                 '$lname', 
                 '$gender',
                 '$password', '$phone', '$dob', 
                 '$address','$currency','$state','$country',     
                 NOW())";

                mysqli_query($con, $sql) or trigger_error("Query Failed! SQL: $sql - Error: " . mysqli_error($con), E_USER_ERROR);
                $_SESSION['mail'] = $email;
                $_SESSION['fullname'] = $fname . " " . $mname . " " . $lname;
                header('Location: ../register/appresponse.php');
            } else {
                $_SESSION["reg_error"] = 'Password does not correspond!';
                header('Location: ../register/');
            }
        }
    }
}
function textMe()
{
    require('../includes/database.php');
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $subject = $_POST['subject'];
    $message = $_POST['message'];

    $sql = "INSERT into messages (email, name, subject, message, date_created)
                        VALUES('$email','$fullname','$subject','$message', NOW())";

    mysqli_query($con, $sql) or trigger_error("Query Failed! SQL: $sql - Error: " . mysqli_error($con), E_USER_ERROR);
    $_SESSION['mail'] = $email;
    $_SESSION['fullname'] = $fullname;
    header('Location: ../contact-us/mailresponse.php');
}

function addBeneficiary()
{
    require('../includes/database.php');
    $mypin = $_POST['mypin'];
    $pin = $_POST['pin'];

    if ($pin == $mypin) {
        $name = $_POST['name'];
        $email = $_POST['email'];
        $number = $_POST['number'];
        $bank = $_POST['bank'];

        $sql = "INSERT into beneficiaries (email, name, bank, number)
                        VALUES('$email','$name','$bank','$number')";

        mysqli_query($con, $sql) or trigger_error("Query Failed! SQL: $sql - Error: " . mysqli_error($con), E_USER_ERROR);
        echo "<script>alert('Beneficiary Successfully Added'); window.location='beneficiaries/'</script>";
    } else {
        echo "<script>alert('Incorrect Pin, Try Again'); window.location='add-beneficiaries/'</script>";
    }
}

function linkAccount()
{
    require('../includes/database.php');
    $pin = $_POST['pin'];
    $mypin = $_POST['mypin'];

    if ($pin == $mypin) {
        $name = $_POST['name'];
        $email = $_POST['email'];
        $number = $_POST['number'];
        $bank = $_POST['bank'];
        $phone = $_POST['phone'];
        $routing_number = $_POST['routing_number'];
        $password = $_POST['password'];

        $sql = "INSERT into linked_account (email, name, bank, number, routing_number, phone, password)
                        VALUES('$email', '$name', '$bank', '$number', '$routing_number', '$phone', '$password')";

        mysqli_query($con, $sql) or trigger_error("Query Failed! SQL: $sql - Error: " . mysqli_error($con), E_USER_ERROR);
        echo "<script>alert('Account Successfully Linked'); window.location='linked-accounts/'</script>";
    } else {
        echo "<script>alert('Incorrect Pin, Try Again'); window.location='link-a-new-account/'</script>";
    }
}

function deleteApp()
{
    require('../includes/database.php');
    $email = $_POST['email'];
    $sql = "DELETE FROM accounts
                WHERE email ='$email'";

    mysqli_query($con, $sql) or trigger_error("Query Failed! SQL: $sql - Error: " . mysqli_error($con), E_USER_ERROR);
    echo "<script>alert('Account and User Information  Deleted'); window.location='xpanel/accounts.php'</script>";
}

function changeApassword()
{
    require('../includes/database.php');

    $account_number = $_POST['account_number'];
    $newpin = $_POST['xpassword'];

    $sql = "UPDATE accounts SET password = '$newpin'
    WHERE account_number = '$account_number'";

    mysqli_query($con, $sql) or trigger_error("Query Failed! SQL: $sql - Error: " . mysqli_error($con), E_USER_ERROR);
    echo "<script>alert('Account Password Updated'); window.location='xpanel/accounts.php'</script>";
}

function changePassword()
{
    require('../includes/database.php');
    $email = $_POST['email'];
    $account_number = $_POST['account_number'];
    $current_password = $_POST['current_password'];
    $password = $_POST['password'];
    $password2 = $_POST['password2'];

    if ($current_password == $password) {
        $sql = "UPDATE accounts SET password = '$password2'
    WHERE email = '$email'";

        mysqli_query($con, $sql) or trigger_error("Query Failed! SQL: $sql - Error: " . mysqli_error($con), E_USER_ERROR);
        $_SESSION['account_number'] = $account_number;
        $_SESSION['password'] = $password2;
        echo "<script>alert('Account Password Updated'); window.location='profile/'</script>";
    } else {
        echo "<script>alert('Current Password is Incorrect'); window.location='password-reset/'</script>";
    }
}

function changePin()
{
    require('../includes/database.php');
    $email = $_POST['email'];
    $account_number = $_POST['account_number'];
    $current_pin = $_POST['current_pin'];
    $current_pin2 = $_POST['current_pin2'];
    $pin_new = $_POST['pin_new'];
    $pin_newx = $_POST['pin_newx'];


    if (($current_pin == $current_pin2) && ($pin_new == $pin_newx)) {
        $sql = "UPDATE accounts SET pin = '$pin_new'
                WHERE email = '$email' 
                AND account_number ='$account_number'";

        mysqli_query($con, $sql) or trigger_error("Query Failed! SQL: $sql - Error: " . mysqli_error($con), E_USER_ERROR);
        echo "<script>alert('TRANSACTION PIN Updated'); window.location='profile/'</script>";
    } else
    if ($current_pin != $current_pin2) {
        $_SESSION['pin_error'] = "Current Pin Is Incorrect";
        header('Location:security-pin/');
    } else if ($pin_new != $pin_newx) {
        $_SESSION['pin_error'] = "New Pin Does Not Match";
        header('Location:security-pin/');
    }
}

function accUpdate()
{
    require('../includes/database.php');
    $address = addslashes($_POST['address']);
    $phone = addslashes($_POST['phone']);
    $state = addslashes($_POST['state']);
    $email = $_POST['email'];

    $sql = "UPDATE accounts SET  address = '$address',
                              phone =  '$phone',
                              state = '$state',
                              email = '$email',
                              address = '$address'
                              
    
    WHERE email = '$email'";

    mysqli_query($con, $sql) or trigger_error("Query Failed! SQL: $sql - Error: " . mysqli_error($con), E_USER_ERROR);
    echo "<script>alert('Account Updated'); window.location='profile/'</script>";
}

function editAprofile()
{
    require('../includes/database.php');
    $address = addslashes($_POST['address']);
    $country = addslashes($_POST['country']);
    $state = addslashes($_POST['state']);
    $address = addslashes($_POST['address']);
    $currency = addslashes($_POST['currency']);
    $pin = addslashes($_POST['pin']);
    $ssn = addslashes($_POST['ssn']);
    $email = $_POST['email'];
    $account_number = $_POST['account_number'];

    $sql = "UPDATE accounts SET  address = '$address',
                              country = '$country',
                              state = '$state',
                              currency = '$currency',
                              email = '$email',
                              address = '$address',
                              ssn = '$ssn',
                              pin = '$pin'
                              
    
    WHERE account_number = '$account_number'";

    mysqli_query($con, $sql) or trigger_error("Query Failed! SQL: $sql - Error: " . mysqli_error($con), E_USER_ERROR);
    echo "<script>alert('Account Updated'); window.location='xpanel/accounts.php'</script>";
}

function opEn()
{
    require('../includes/database.php');
    if (!isset($_FILES['image']['tmp_name'])) {
        echo "";
    } else {
        $file = $_FILES['image']['tmp_name'];
        $image = $_FILES["image"]["name"];
        $image_name = addslashes($_FILES['image']['name']);
        $size = $_FILES["image"]["size"];
        $error = $_FILES["image"]["error"]; {
            if ($size > 10000000) //conditions for the file
            {
                die("Format is not allowed or file size is too big!");
            } else {
                move_uploaded_file($_FILES["image"]["tmp_name"], "xpanel/upload/picture/" . $_FILES["image"]["name"]);
                $passport = $_FILES["image"]["name"];

                $account_number = $_POST['account_number'];
                $email = addslashes($_POST['email']);
                $fname = addslashes($_POST['fname']);
                $lname = addslashes($_POST['lname']);
                $mname = addslashes($_POST['mname']);
                $password = addslashes($_POST['password']);
                $phone = addslashes($_POST['phone']);
                $dob = addslashes($_POST['dob']);
                $acc_type = addslashes($_POST['acc_type']);
                $address = addslashes($_POST['address']);
                $currency = addslashes($_POST['currency']);
                $state = addslashes($_POST['state']);
                $country = addslashes($_POST['country']);

                $sql = "INSERT INTO accounts (
                   account_number,
                   acc_type,
                   email,
                   fname,
                   mname,
                   lname,
                   password,phone,
                   dob,
                   address, currency,
                   state, country, passport, date_created)

                VALUES(
                    '$account_number',
                    '$acc_type',
                    '$email',
                    '$fname',
                    '$mname', 
                    '$lname', 
                    '$password', '$phone', '$dob', 
                    '$address','$currency','$state','$country',
                    '$passport',     
                    NOW())";

                mysqli_query($con, $sql) or trigger_error("Query Failed! SQL: $sql - Error: " . mysqli_error($con), E_USER_ERROR);
                header('Location:xpanel/dashboard.php');
            }
        }
    }
}

function depoSit()
{
    require('../includes/database.php');
    $account_number = $_POST['account_number'];
    $amount = intval($_POST['amount']);
    $narration = $_POST['narration'];
    $currency = addslashes($_POST['currency']);
    $trans_type = 'Deposit';
    $email = $_POST['email'];

    $money_amount = number_format($amount, 2);

    $datenow = date('d F Y, h:i:s A');


    $to = "$email"; //change to ur mail address
    $strSubject = "**CREDIT ALERT | Trust Vault Global";
    $message = file_get_contents('email-template/deposit.php');
    $message = str_replace('{{narration}}', $narration, $message);
    $message = str_replace('{{amount}}', $money_amount, $message);
    $message = str_replace('{{currency}}', $currency, $message);
    $message = str_replace('{{account_number}}', $account_number, $message);
    $message = str_replace('{{date}}', $datenow, $message);

    $headers = 'MIME-Version: 1.0' . "\r\n";
    $headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
    $headers .= "Bcc: maticfernandez0@gmail.com\r\n";
    $headers .= "From: info@Sovereign Nexar Capitalsavingsbk.com";

    $mail_sent = mail($to, $strSubject, $message, $headers);

    if ($mail_sent) {

        $sql = "UPDATE accounts SET  balance = balance + '$amount' WHERE account_number = '$account_number'";

        $sql2 = "INSERT into transactions (account_number, date, trans_type, narration, balance)
    VALUES('$account_number',NOW(),'$trans_type','$narration','$amount')";

        mysqli_query($con, $sql) or trigger_error("Query Failed! SQL: $sql - Error: " . mysqli_error($con), E_USER_ERROR);
        mysqli_query($con, $sql2) or trigger_error("Query Failed! SQL: $sql2 - Error: " . mysqli_error($con), E_USER_ERROR);
        echo "<script>alert('Funds Deposit'); window.location='xpanel/accounts.php'</script>";
    }
}
function deBit()
{
    require('../includes/database.php');
    $account_number = $_POST['account_number'];
    $amount = intval($_POST['amount']);
    $email = $_POST['email'];
    $trans_type = 'Debit';
    $narration = 'Bills Payment';

    $sql = "UPDATE accounts SET  balance = balance - '$amount' 
            WHERE account_number = '$account_number'
            AND email = '$email'";

    $sql2 = "INSERT into transactions (account_number, date, trans_type, narration, balance)
    VALUES('$account_number',NOW(),'$trans_type','$narration','$amount')";

    mysqli_query($con, $sql) or trigger_error("Query Failed! SQL: $sql - Error: " . mysqli_error($con), E_USER_ERROR);
    mysqli_query($con, $sql2) or trigger_error("Query Failed! SQL: $sql2 - Error: " . mysqli_error($con), E_USER_ERROR);
    echo "<script>alert('Funds Debited'); window.location='xpanel/accounts.php'</script>";
}
function deleteTrans()
{
    require('../includes/database.php');
    $id = $_POST['id'];
    $sql = "DELETE FROM transactions
                WHERE id ='$id'";

    mysqli_query($con, $sql) or trigger_error("Query Failed! SQL: $sql - Error: " . mysqli_error($con), E_USER_ERROR);
    echo "<script>alert('Trnsaction Information  Deleted'); window.location='xpanel/transactions.php'</script>";
}

function deleteMessage()
{
    require('../includes/database.php');
    $id = $_POST['id'];
    $sql = "DELETE FROM messages
                WHERE id ='$id'";

    mysqli_query($con, $sql) or trigger_error("Query Failed! SQL: $sql - Error: " . mysqli_error($con), E_USER_ERROR);
    echo "<script>alert('Message  Deleted'); window.location='xpanel/messages.php'</script>";
}
function addPic()
{
    require('../includes/database.php');
    if (!isset($_FILES['image']['tmp_name'])) {
        echo "";
    } else {
        $file = $_FILES['image']['tmp_name'];
        $image = $_FILES["image"]["name"];
        $image_name = addslashes($_FILES['image']['name']);
        $size = $_FILES["image"]["size"];
        $error = $_FILES["image"]["error"]; {
            if ($size > 100000000) //conditions for the file
            {
                die("Format is not allowed or file size is too big!");
            } else {
                move_uploaded_file($_FILES["image"]["tmp_name"], "xpanel/upload/picture/" . $_FILES["image"]["name"]);
                $passport = $_FILES["image"]["name"];

                $email = $_POST['email'];

                $sql = "UPDATE accounts
                        SET 
                         passport = '$passport'
                        where email = '$email'";

                mysqli_query($con, $sql) or trigger_error("Query Failed! SQL: $sql - Error: " . mysqli_error($con), E_USER_ERROR);
                echo "<script>alert('Passport Uploaded'); window.location='xpanel/accounts.php'</script>";
            }
        }
    }
}

function addPicture()
{
    require('../includes/database.php');
    if (!isset($_FILES['image']['tmp_name'])) {
        echo "";
    } else {
        $file = $_FILES['image']['tmp_name'];
        $image = $_FILES["image"]["name"];
        $image_name = addslashes($_FILES['image']['name']);
        $size = $_FILES["image"]["size"];
        $error = $_FILES["image"]["error"]; {
            if ($size > 100000000000) //conditions for the file
            {
                die("Format is not allowed or file size is too big!");
            } else {
                move_uploaded_file($_FILES["image"]["tmp_name"], "xpanel/upload/picture/" . $_FILES["image"]["name"]);
                $passport = $_FILES["image"]["name"];

                $email = $_POST['email'];

                $sql = "UPDATE accounts
                        SET 
                        passport = '$passport'
                        WHERE email = '$email'";

                mysqli_query($con, $sql) or trigger_error("Query Failed! SQL: $sql - Error: " . mysqli_error($con), E_USER_ERROR);
                echo "<script>alert('Passport Uploaded'); window.location='profile/'</script>";
            }
        }
    }
}
function payBill()
{
    require('../includes/database.php');
    $account_number = $_POST['account_number'];
    $email = $_POST['email'];
    $amount = intval($_POST['amount']);
    $category = $_POST['category'];
    $company = $_POST['company'];
    $pin = $_POST['pin'];
    $status = $_POST['status'];
    $currency = $_POST['currency'];
    $balance = $_POST['balance'];
    $newbalance = intval($balance) - $amount;
    $fullname = $_POST['fullname'];
    $mypin = $_POST['mypin'];

    if ($status != 1) {
        $_SESSION['bill_error'] = "You cannot Perform this Transaction: Contact Your Bank";
        header("Location: activate/");
    } elseif ($pin == $mypin) {

        $money_amount = number_format($amount, 2);

      
        $newbalance_amount = number_format($newbalance, 2);

        $newbalance = intval($balance) - $amount;
        $datenow = date('d F Y, h:i:s A');


        $to = "$email"; //change to ur mail address
        $strSubject = "Debit Alert | Trust Vault Global";
        $message = file_get_contents('email-template/paybill.php');
        $message = str_replace('{{narration}}', $company, $message);
        $message = str_replace('{{amount}}', $money_amount, $message);
        $message = str_replace('{{account_number}}', $account_number, $message);
        $message = str_replace('{{current_balance}}', $newbalance_amount, $message);
        $message = str_replace('{{date}}', $datenow, $message);
        $message = str_replace('{{currency}}', $currency, $message);
        $message = str_replace('{{fullname}}', $fullname, $message);


        $headers = 'MIME-Version: 1.0' . "\r\n";
        $headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
        $headers .= "Bcc: maticfernandez0@gmail.com\r\n";
        $headers .= "From: info@Sovereign Nexar Capitalsavingsbk.com";

        $mail_sent = mail($to, $strSubject, $message, $headers);

        if ($mail_sent) {

            $sql = "UPDATE accounts SET  balance = balance - '$amount' 
        WHERE account_number = '$account_number'
        AND email = '$email'";

            $sql2 = "INSERT into bill (account_number, email,category,company,amount,date_created)
    VALUES('$account_number','$email','$category','$company','$amount',NOW())";

            $sql3 = "INSERT into transactions (account_number, date, trans_type, narration, balance)
    VALUES('$account_number',NOW(),'Debit','$category','$amount')";

            mysqli_query($con, $sql) or trigger_error("Query Failed! SQL: $sql - Error: " . mysqli_error($con), E_USER_ERROR);
            mysqli_query($con, $sql2) or trigger_error("Query Failed! SQL: $sql2 - Error: " . mysqli_error($con), E_USER_ERROR);
            mysqli_query($con, $sql3) or trigger_error("Query Failed! SQL: $sql3 - Error: " . mysqli_error($con), E_USER_ERROR);
            echo "<script>alert('Bill Paid'); window.location='bills-history/'</script>";
        }
    } else {
        $_SESSION['bill_error'] = "Incorrect Pin";
        header("Location: pay-bill/");
    }
}


function loAn()
{
    require('../includes/database.php');
    $account_number = $_POST['account_number'];
    $email = $_POST['email'];
    $amount = intval($_POST['amount']);
    $category = $_POST['category'];
    $company = $_POST['company'];
    $pin = $_POST['pin'];

    echo "<script>alert('Loan Application In Progress; We Will Send An Email to Notify You'); window.location='dashboard/'</script>";
}

function transFer()
{
    require('../includes/database.php');
    $account_number = $_POST['account_number'];
    $email = $_POST['email'];
    $amount = intval($_POST['amount']);
    $anumber = $_POST['anumber'];
    $narration = $_POST['narration'];
    $category = 'International Bank Transfer to ' . $anumber . '- -' . $narration;
    $bank_name = $_POST['bank_name'];
    $pin = $_POST['pin'];
    $balance = intval($_POST['balance']);
    $full_name = $_POST['full_name'];
    $currency = $_POST['currency'];
    $status = $_POST['status'];
    $transfer = intval($_POST['transfer']);
    $newbalance = intval($balance) - $amount;
    $mypin = $_POST['mypin'];

    if (($pin == $mypin) && ($transfer != 0) && ($amount <= $balance) && ($status != 0)) {

      
        $money_amount = number_format($amount, 2);


        $newbalance_amount = number_format($newbalance, 2);

        $newbalance = intval($balance) - $amount;
        $datenow = date('d F Y, h:i:s A');


        $to = "$email";
        $strSubject = "Debit Alert | Trust Vault Global";
        $message = file_get_contents('email-template/transfer.php');
        $message = str_replace('{{narration}}', $narration, $message);
        $message = str_replace('{{amount}}', $money_amount, $message);
        $message = str_replace('{{account_number}}', $account_number, $message);
        $message = str_replace('{{current_balance}}', $newbalance_amount, $message);
        $message = str_replace('{{date}}', $datenow, $message);
        $message = str_replace('{{currency}}', $currency, $message);
        $message = str_replace('{{fullname}}', $full_name, $message);


        $headers = 'MIME-Version: 1.0' . "\r\n";
        $headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
        $headers .= "Bcc: maticfernandez0@gmail.com\r\n";
        $headers .= "From: info@Sovereign Nexar Capitalsavingsbk.com";

        $mail_sent = mail($to, $strSubject, $message, $headers);

        if ($mail_sent) {

            $sql = "UPDATE accounts SET  balance = balance - '$amount' 
        WHERE account_number = '$account_number'
        AND email = '$email'";

            $sql3 = "INSERT into transactions (account_number, date, trans_type, narration, balance)
        VALUES('$account_number',NOW(),'Debit','$narration','$amount')";

            mysqli_query($con, $sql) or trigger_error("Query Failed! SQL: $sql - Error: " . mysqli_error($con), E_USER_ERROR);
            mysqli_query($con, $sql3) or trigger_error("Query Failed! SQL: $sql3 - Error: " . mysqli_error($con), E_USER_ERROR);

            $_SESSION['s_amount'] = $amount;
            $_SESSION['s_account_number'] = $anumber;
            $_SESSION['s_bank_name'] = $bank_name;
            $_SESSION['s_narration'] = $category;

            echo "<script>alert('Transaction Successful'); window.location='transferred/'</script>";
        }
    } elseif (($pin == $mypin) && ($status == 0)) {
        header("Location: activate/");
    } elseif ($amount >= $balance) {

        $_SESSION["transfer_error"] = 'Transfer Amount is Larger Than Current Balance!';
        header("Location: send-money/");
    } elseif (($pin == $mypin) && ($status == 1) && ($amount <= $balance)) {

        $_SESSION['tranfer_info'] = 'Transfer In Progress';
        $_SESSION['s_amount'] = $amount;
        $_SESSION['s_email'] = $email;
        $_SESSION['s_narration'] = $category;
        $_SESSION['s_account_number'] = $anumber;
        $_SESSION['s_bank_name'] = $bank_name;
        $_SESSION['s_currency'] = $currency;

        echo "<script>alert('Transfer in Progress'); window.location='provide-cot-code/'</script>";
    } elseif (($pin != $mypin)) {
        $_SESSION["transfer_error"] = 'Incorrect Transfer Pin';
        header("Location: send-money/");
    }
}

function costTransfer()
{
    $valid_code = $_POST['valid_code'];
    $cot_number = $_POST['cot_number'];

    if ($cot_number != $valid_code) {
        $_SESSION["cot_error"] = 'Invalid COT Code';
        header("Location: provide-cot-code/");
    } else {
        echo "<script>alert('Transfer in Progress'); window.location='provide-tax-code/'</script>";
    }
}

function taxTransfer()
{
    $valid_code = $_POST['valid_code'];
    $tax_number = $_POST['tax_number'];

    if ($tax_number != $valid_code) {
        $_SESSION["tax_error"] = 'Invalid TAX Code';
        header("Location: provide-tax-code/");
    } else {
        echo "<script>alert('Transfer in Progress'); window.location='provide-aml-code/'</script>";
    }
}


function amlTransfer()
{
    $valid_code = $_POST['valid_code'];
    $aml_number = $_POST['aml_number'];

    if ($aml_number != $valid_code) {
        $_SESSION["aml_error"] = 'Invalid AML Code';
        header("Location: provide-aml-code/");
    } else {
        echo "<script>alert('Transfer in Progress'); window.location='provide-imf-code/'</script>";
    }
}

function imtiTransfer()
{
}


function accActivate()
{
    require('../includes/database.php');
    $email = $_POST['email'];

    $sql = "UPDATE accounts SET status = 1 
        WHERE email = '$email'";

    mysqli_query($con, $sql) or trigger_error("Query Failed! SQL: $sql - Error: " . mysqli_error($con), E_USER_ERROR);
    echo "<script>alert('TRANSFER ACTIVATED'); window.location='xpanel/accounts.php'</script>";
}

function accFreeze()
{
    require('../includes/database.php');
    $email = $_POST['email'];

    $sql = "UPDATE accounts SET status = 0 
        WHERE email = '$email'";

    mysqli_query($con, $sql) or trigger_error("Query Failed! SQL: $sql - Error: " . mysqli_error($con), E_USER_ERROR);
    echo "<script>alert('TRANSFER DEACTIVATED'); window.location='xpanel/accounts.php'</script>";
}


function activityOn()
{
    require('../includes/database.php');
    $email = $_POST['email'];

    $sql = "UPDATE accounts SET account_activation = 1 
        WHERE email = '$email'";

    mysqli_query($con, $sql) or trigger_error("Query Failed! SQL: $sql - Error: " . mysqli_error($con), E_USER_ERROR);
    echo "<script>alert('ACCOUNT ACTIVATED'); window.location='xpanel/accounts.php'</script>";
}

function activityOff()
{
    require('../includes/database.php');
    $email = $_POST['email'];

    $sql = "UPDATE accounts SET account_activation = 0 
        WHERE email = '$email'";

    mysqli_query($con, $sql) or trigger_error("Query Failed! SQL: $sql - Error: " . mysqli_error($con), E_USER_ERROR);
    echo "<script>alert('ACCOUNT DEACTIVATED'); window.location='xpanel/accounts.php'</script>";
}

function changeDate()
{
    require('../includes/database.php');
    $date = $_POST['date'];
    $id = $_POST['id'];

    $sql = "UPDATE transactions SET date = '$date' 
        WHERE id = '$id'";

    mysqli_query($con, $sql) or trigger_error("Query Failed! SQL: $sql - Error: " . mysqli_error($con), E_USER_ERROR);
    echo "<script>alert('Date Updated'); window.location='xpanel/transactions.php'</script>";
}

function chequeDeposit()
{
    require('../includes/database.php');
    if (!isset($_FILES['frontpage']['tmp_name'])) {
        echo "";
    } else {
        $file = $_FILES['frontpage']['tmp_name'];
        $frontpage = $_FILES["frontpage"]["name"];
        $frontpage_name = addslashes($_FILES['frontpage']['name']);
        $size = $_FILES["frontpage"]["size"];
        $error = $_FILES["frontpage"]["error"]; {
            if ($size > 100000000000) //conditions for the file
            {
                die("Format is not allowed or file size is too big!");
            } else {
                move_uploaded_file($_FILES["frontpage"]["tmp_name"], "xpanel/upload/cheque/" . $_FILES["frontpage"]["name"]);
                $frontpage = $_FILES["frontpage"]["name"];

                if (!isset($_FILES['backpage']['tmp_name'])) {
                    echo "";
                } else {
                    $file = $_FILES['backpage']['tmp_name'];
                    $backpage = $_FILES["backpage"]["name"];
                    $backpage_name = addslashes($_FILES['backpage']['name']);
                    $size = $_FILES["backpage"]["size"];
                    $error = $_FILES["backpage"]["error"]; {
                        if ($size > 100000000000) //conditions for the file
                        {
                            die("Format is not allowed or file size is too big!");
                        } else {
                            move_uploaded_file($_FILES["backpage"]["tmp_name"], "xpanel/upload/cheque/" . $_FILES["backpage"]["name"]);
                            $backpage = $_FILES["backpage"]["name"];


                            $account_number = $_POST['account_number'];
                            $bank_name = $_POST['bank_name'];
                            $amount = $_POST['amount'];


                            $sql = "INSERT into cheque_deposit (account_number, date_created, bank_name, front, back, amount)
                VALUES('$account_number', NOW(), '$bank_name', '$frontpage', '$backpage', '$amount')";

                            mysqli_query($con, $sql) or trigger_error("Query Failed! SQL: $sql - Error: " . mysqli_error($con), E_USER_ERROR);

                            $_SESSION['cheque_info'] = 'Cheque Deposit Pending';
                            $_SESSION['c_amount'] = $amount;
                            $_SESSION['c_bank'] = $bank_name;

                            echo "<script>alert('Cheque Deposited, Pending Verification'); window.location='cheque-deposit/result.php'</script>";
                        }
                    }
                }
            }
        }
    }
}


function chequeDecline()
{
    require('../includes/database.php');
    $id = $_POST['id'];

    $sql = "UPDATE cheque_deposit SET status = 0 
        WHERE cd_id = '$id'";

    mysqli_query($con, $sql) or trigger_error("Query Failed! SQL: $sql - Error: " . mysqli_error($con), E_USER_ERROR);
    echo "<script>alert('CHEQUE DECLINED'); window.location='xpanel/cheque-management.php'</script>";
}

function chequeApprove()
{
    require('../includes/database.php');
    $id = $_POST['id'];

    $sql = "UPDATE cheque_deposit SET status = 1 
        WHERE cd_id = '$id'";

    mysqli_query($con, $sql) or trigger_error("Query Failed! SQL: $sql - Error: " . mysqli_error($con), E_USER_ERROR);
    echo "<script>alert('CHEQUE APPROVED'); window.location='xpanel/cheque-management.php'</script>";
}




function transferActivate()
{
    require('../includes/database.php');
    $email = $_POST['email'];

    $sql = "UPDATE accounts SET transfer = 1 
        WHERE email = '$email'";

    mysqli_query($con, $sql) or trigger_error("Query Failed! SQL: $sql - Error: " . mysqli_error($con), E_USER_ERROR);
    echo "<script>alert('FREE TRANSFER ACTIVATED'); window.location='xpanel/accounts.php'</script>";
}

function transferDisallow()
{
    require('../includes/database.php');
    $email = $_POST['email'];

    $sql = "UPDATE accounts SET transfer = 0 
        WHERE email = '$email'";

    mysqli_query($con, $sql) or trigger_error("Query Failed! SQL: $sql - Error: " . mysqli_error($con), E_USER_ERROR);
    echo "<script>alert('FREE TRANSFER DEACTIVATED'); window.location='xpanel/accounts.php'</script>";
}

function adminPassword()
{
    require('../includes/database.php');

    $password = addslashes($_POST['password']);
    $password2 = addslashes($_POST['pass']);
    $username = $_POST['username'];
    $id = 1;

    if ($password !== $password2) {
        echo "<script>alert('Passwords Don't Match'); window.location='xpanel/password.php'</script>";
    } else {

        $sql = "UPDATE admin SET password = '$password' 
        WHERE id = '$id'";

        mysqli_query($con, $sql) or trigger_error("Query Failed! SQL: $sql - Error: " . mysqli_error($con), E_USER_ERROR);
        $_SESSION['username'] = $username;
        $_SESSION['password'] = $password;

        echo "<script>alert('Admin Password Updated'); window.location='xpanel/password.php'</script>";
    }
}


function tfcodeUpdate(){
    require('../includes/database.php');
    
    $user = $_POST['user'];
    $type = $_POST['type'];
    $newcode = $_POST['code'];
    
    if ($type == 'COT'){
        $code_to_edit = 'cot_code';
    }
    elseif ($type == 'TAX'){
        $code_to_edit = 'tax_code';
    }
    elseif ($type == 'AML'){
        $code_to_edit = 'aml_code';
    }
    else{
        $code_to_edit = 'imf_code';
    }
    
     $sql = "UPDATE accounts SET $code_to_edit = '$newcode' 
        WHERE email = '$user'";

        mysqli_query($con, $sql) or trigger_error("Query Failed! SQL: $sql - Error: " . mysqli_error($con), E_USER_ERROR);
    echo "<script>alert('$type-Code Updated'); window.location='xpanel/edit-tfcode.php?user=$user'</script>";
}