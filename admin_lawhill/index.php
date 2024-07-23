<?php
require("include/connection.php");
require('include/alert.php');
session_start();

if (isset($_POST['admin_login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];
    $hashedPassword = md5($password); 
    $stmt = $connection->prepare("SELECT * FROM admin_tbl WHERE email = ? AND password = ?");
    $stmt->bind_param("ss", $email, $hashedPassword);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        
        $_SESSION['email'] = $email;
        header("Location: dashboard.php");
        exit();
    } else {
        echo '<script>
                window.onload = function() {
                    Swal.fire({
                        title: "Authentication Failed",
                        text: "Invalid email or password. Please try again.",
                        icon: "error",
                        confirmButtonText: "OK"
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.href = "index.php"; // Redirect to the login page
                        }
                    });
                };
            </script>';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lawhill - Control Panel</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="icon" type="image/x-icon" href="assets/images/lawhill_icon.ico">
    <style>
        body {
            background: linear-gradient(rgba(46, 80, 114, 0.8), rgba(46, 80, 114, 0.8)), url('assets/images/others/ab.jpeg') no-repeat center center fixed;
            background-size: cover;
        }
    </style>
</head>
<body>
<div class="container" id="admin-back">
    <div class=" mt-5">
        <div class="container">
            <div class="row mt-5 justify-content-center">
                <div class="d-flex justify-content-center align-items-center col-lg-5 col-md-4 col-sm-10 col-12 shadow p-4 bg-light" data-aos="fade-right" data-aos-delay="500" data-aos-duration="1000">
                    <img class="img img-fluid w-75" src="assets/images/newlawhill.png">  
                </div>
                <div class="col-lg-5 col-md-8 col-sm-10 col-12 shadow p-4 bg-light" data-aos="fade-left" data-aos-delay="500" data-aos-duration="1000">
                    <form action="" method="POST">
                        <div class="row">
                            <div class="col-lg-12 text-dark text-center">
                                <h4 style="color: #2e5072">Lawhill Control Panel <strong>(LCP)</strong></h4>
                            </div>
                        </div>
                        <h5 class="text-dark m-3" style="color: #2e5072">
                            Hello! let's get started<br>
                        </h5>
                        <div class="modal-body text-dark">
                            <div class="mb-3">
                                <label class="form-label">Enter Email</label>
                                <input type="email" class="form-control shadow-none" name="email" placeholder="Enter Email" required>
                            </div>
                            <div class="mb-4">
                                <label class="form-label">Enter Password</label>
                                <input type="password" class="form-control shadow-none" name="password" placeholder="Enter Password" required>
                            </div>
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <button type="submit" class="btn btn-outline-success shadow-none" name="admin_login">Login</button>
                            </div>
                            <a href="../index.php" class="btn btn-outline-info w-100 mt-4"> Back Home</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <div class="footer text-center text-white mt-4" data-aos="zoom-in" data-aos-delay="500" data-aos-duration="1000">
        <a class="m-5 text-white text-decoration-none disabled" href="">© <script type="text/javascript">var year = new Date();document.write(year.getFullYear());</script> Copyright LAWHILL. All Rights Reserved.</a>
    </div>
</div>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script> AOS.init(); </script>
<?php include_once 'include/scripts.php'; ?>
</body>
</html>
