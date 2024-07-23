<?php
$hname = "localhost";
$huser = "root";
$pass = "";
$dname = "lawhilldb";


$connection = mysqli_connect($hname, $huser, $pass, $dname);

if (!$connection) {
	die('Could not Connect to Database'. mysqli_connect_error());
}
?>