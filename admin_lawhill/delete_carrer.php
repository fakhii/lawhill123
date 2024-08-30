<?php
require("include/connection.php");
session_start();
if (!isset($_SESSION['email'])) {
    header("Location: index.php");
    exit();
}

if(isset($_GET['id']) && is_numeric($_GET['id'])){
	$tableId = $_GET['id'];

	$deleteQuery = "DELETE FROM careers_tbl WHERE id = $tableId";
	$deleteResult = mysqli_query($connection, $deleteQuery);

	if ($deleteResult) {
		echo '<script>alert("Success: Career is deleted");</script>';
		echo '<script>window.location.href="careers.php";</script>';
	}else{
		echo '<script>alert("Fail: Career is not deleted");</script>';
		echo '<script>window.location.href="careers.php";</script>';
	}
}


?>