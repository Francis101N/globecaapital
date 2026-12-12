<?php

error_reporting(E_ALL & ~E_NOTICE & ~E_STRICT & ~E_DEPRECATED);
ini_set('display_errors', 1);

date_default_timezone_set('America/New_York');


$mysqlUserName      = "globecapital";
$mysqlPassword      = "GLOBEcapital@2026";
$mysqlHostName      = "localhost";
$DbName             = "globecapital";
$backup_name        = "mybackup.sql";
$tables             = "login";

@$conn = mysqli_connect($mysqlHostName, $mysqlUserName, $mysqlPassword, $DbName);
// @ $conn = mysqli_connect('localhost','nitapri1_gbnk','certification231','nitapri1_gbnk');

if (!$conn) {

    echo 'Could not connect to host';

    exit;
}



