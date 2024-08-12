<?php
require("include/connection.php");
session_start();
if (!isset($_SESSION['email'])) {
    header("Location: index.php");
    exit();
}

if(isset($_GET['id']) && is_numeric($_GET['id'])){
	$tableId = $_GET['id'];

	$deleteQuery = "DELETE FROM article_tbl WHERE id = $tableId";
	$deleteResult = mysqli_query($connection, $deleteQuery);

	if ($deleteResult) {
		echo '<script>alert("Success: Article is deleted");</script>';
		echo '<script>window.location.href="articles.php";</script>';
	}else{
		echo '<script>alert("Fail: Article is not deleted");</script>';
		echo '<script>window.location.href="articles.php";</script>';
	}
}


?>