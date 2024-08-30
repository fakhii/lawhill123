<?php
require("include/connection.php");
session_start();
if (!isset($_SESSION['email'])) {
    header("Location: index.php");
    exit();
}

if(isset($_GET['id']) && is_numeric($_GET['id'])){
	$eventId = $_GET['id'];

	$deleteQuery = "DELETE FROM events_tbl WHERE id = $eventId";
	$deleteResult = mysqli_query($connection, $deleteQuery);

	if ($deleteResult) {
		echo '<script>alert("Success: Event is deleted");</script>';
		echo '<script>window.location.href="events.php";</script>';
	}else{
		echo '<script>alert("Fail: Event is not deleted");</script>';
		echo '<script>window.location.href="events.php";</script>';
	}
}


?>