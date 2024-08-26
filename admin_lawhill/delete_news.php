<?php
require("include/connection.php");
session_start();
if (!isset($_SESSION['email'])) {
    header("Location: index.php");
    exit();
}

if(isset($_GET['id']) && is_numeric($_GET['id'])){
	$newsId = $_GET['id'];

	$deleteQuery = "DELETE FROM news_tbl WHERE id = $newsId";
	$deleteResult = mysqli_query($connection, $deleteQuery);

	if ($deleteResult) {
		echo '<script>alert("Success: News is deleted");</script>';
		echo '<script>window.location.href="news.php";</script>';
	}else{
		echo '<script>alert("Fail: News is not deleted");</script>';
		echo '<script>window.location.href="news.php";</script>';
	}
}


?>