<?php
session_start();
require('../includes/database.php');

$account_number = $_POST['account_number'];
$password = $_POST['password'];

$query = "SELECT *
			FROM accounts
			WHERE account_number = '$account_number'
			&&   password = '$password'";

$result = mysqli_query($con, $query) or die(mysqli_error());
$rows = mysqli_num_rows($result);
if ($rows == 1) {
	while ($data = mysqli_fetch_assoc($result)) {
		extract($data);
		$_SESSION["account_number"] = $account_number;
		$_SESSION["password"] = $password;

		$_SESSION["account_name"] = ucfirst($fname . " " . $mname . " " . $lname);
		if ($account_activation != 1) {
			header("Location:../login/acc_activation.php");
		} else {
			header("Location:dashboard/");
		}
	}
} else {
	$_SESSION["message"] = 'Incorrect Account Number or Password';
	header("Location:../login/");
}
