<?php
require ("include/connection.php");
session_start();
if (!isset($_SESSION['email'])) {
	header("Location: index.php");
	exit();
}
    $email = $_SESSION['email'];
    $query = "SELECT fullname FROM admin_tbl WHERE email = '$email'";
    $result = mysqli_query($connection, $query);
    $row = mysqli_fetch_assoc($result);
    $fullname = $row['fullname'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lawhill - Control Panel</title>
    <?php require('include/links.php'); ?>
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="icon" type="image/x-icon" href="assets/images/lawhill_icon.ico">
    <link href="assets/css/main.css" rel="stylesheet">
</head>
<body>
    <?php require('include/header.php'); ?>
    <div class="container mt-5">
    	 <div class="d-flex justify-content-between align-items-center">
    		<h6 class="mb-0 p-3"><span class="fw-bold">Hello: </span> <?php echo $fullname; ?></h6>
    		<h6 class="mb-0 p-3"><a href="dashboard.php" class="text-primary text-decoration-none">Dashboard</a> / Events and News</h6>
		</div>
    </div>


    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script> AOS.init(); </script>
    <?php include_once 'include/scripts.php'; ?>
</body>
</html>