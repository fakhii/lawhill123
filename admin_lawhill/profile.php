<?php
require("include/connection.php");
session_start();
if (!isset($_SESSION['email'])) {
    header("Location: index.php");
    exit();
}

// Initialize variables
$name = $email = $mobile = $address = "";

// Check if form is submitted
if (isset($_POST['update_profile'])) {
    // Get form data
    $name = mysqli_real_escape_string($connection, $_POST['fullname']);
    $email = mysqli_real_escape_string($connection, $_POST['email']);
    $mobile = mysqli_real_escape_string($connection, $_POST['mobile']);
    $address = mysqli_real_escape_string($connection, $_POST['address']);

    // Prepare and execute update query
    $stmt = $connection->prepare("UPDATE admin_tbl SET fullname = ?, mobile = ?, address = ? WHERE email = ?");
    $stmt->bind_param("ssss", $name, $mobile, $address, $email); // Adjusted to match the number of placeholders

    if ($stmt->execute()) {
        echo '<script>alert("Success: Profile updated successfully")</script>';
    } else {
        echo '<script>alert("Error updating details. Please try again.")</script>';
    }
    $stmt->close();
}

// Check if password update form is submitted
// Check if password update form is submitted
if (isset($_POST['update_password'])) {
    $old_pass = mysqli_real_escape_string($connection, $_POST['old_pass']);
    $new_pass = mysqli_real_escape_string($connection, $_POST['new_pass']);
    $conf_new_pass = mysqli_real_escape_string($connection, $_POST['conf_new_pass']);
    
    // Fetch current password
    $email = $_SESSION['email'];
    $query = "SELECT password FROM admin_tbl WHERE email = '$email'";
    $result = mysqli_query($connection, $query);
    $row = mysqli_fetch_assoc($result);
    $current_password = $row['password'];

    // Verify old password using MD5
    if (md5($old_pass) === $current_password) {
        if ($new_pass === $conf_new_pass) {
            $hashed_new_pass = md5($new_pass);

            // Update password
            $stmt = $connection->prepare("UPDATE admin_tbl SET password = ? WHERE email = ?");
            $stmt->bind_param("ss", $hashed_new_pass, $email);

            if ($stmt->execute()) {
                echo '<script>alert("Success: Password updated successfully")</script>';
            } else {
                echo '<script>alert("Error updating password. Please try again.")</script>';
            }
            $stmt->close();
        } else {
            echo '<script>alert("New passwords do not match.")</script>';
        }
    } else {
        echo '<script>alert("Old password is incorrect.")</script>';
    }
}


if (isset($_POST['upload_image'])) {
    $email = $_SESSION['email'];
    
    // Check if a file was uploaded
    if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] == 0) {
        $fileName = $_FILES['profile_image']['name'];
        $fileTmpName = $_FILES['profile_image']['tmp_name'];
        $fileSize = $_FILES['profile_image']['size'];
        $fileError = $_FILES['profile_image']['error'];
        $fileType = $_FILES['profile_image']['type'];

        // Define allowed file types and size
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
        $maxFileSize = 2 * 1024 * 1024; // 2MB

        if (in_array($fileType, $allowedTypes) && $fileSize <= $maxFileSize) {
            // Generate a unique file name and move the file
            $fileExt = pathinfo($fileName, PATHINFO_EXTENSION);
            $newFileName = uniqid('', true) . '.' . $fileExt;
            $fileDestination = 'assets/images/adminprofileimage/' . $newFileName;

            if (move_uploaded_file($fileTmpName, $fileDestination)) {
                // Update the database with the new image path
                $stmt = $connection->prepare("UPDATE admin_tbl SET adminprofileimage = ? WHERE email = ?");
                $stmt->bind_param("ss", $newFileName, $email);

                if ($stmt->execute()) {
                    echo '<script>alert("Success: Image updated successfully")</script>';
                } else {
                    echo '<script>alert("Error updating image. Please try again.")</script>';
                }
                $stmt->close();
            } else {
                echo '<script>alert("Failed to move uploaded file.")</script>';
            }
        } else {
            echo '<script>alert("Invalid file type or size.")</script>';
        }
    } else {
        echo '<script>alert("No file uploaded or upload error.")</script>';
    }
}

// Handle image deletion
if (isset($_POST['delete_image'])) {
    $email = $_SESSION['email'];
    
    // Fetch current image path
    $stmt = $connection->prepare("SELECT adminprofileimage FROM admin_tbl WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->bind_result($currentImage);
    $stmt->fetch();
    $stmt->close();
    
    // Delete the current image file
    if ($currentImage) {
        $fileToDelete = 'assets/images/adminprofileimage/' . $currentImage;
        if (file_exists($fileToDelete)) {
            unlink($fileToDelete);
        }
        
        // Update the database to remove image path
        $stmt = $connection->prepare("UPDATE admin_tbl SET adminprofileimage = NULL WHERE email = ?");
        $stmt->bind_param("s", $email);
        
        if ($stmt->execute()) {
            echo '<script>alert("Success: Image deleted successfully")</script>';
        } else {
            echo '<script>alert("Error deleting image. Please try again.")</script>';
        }
        $stmt->close();
    }
}


// Fetch admin data
$email = $_SESSION['email'];
$query = "SELECT * FROM admin_tbl WHERE email = '$email'";
$result = mysqli_query($connection, $query);

// Check for errors
if (!$result) {
    die("Query failed: " . mysqli_error($connection));
}

// Fetch and store the data
if (mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
    $fullname = $row['fullname'];
    $email = $row['email'];
    $address = $row['address'];
    $mobile = $row['mobile'];
}

// Close the result set
mysqli_free_result($result);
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
    <!-- Modal for changing Password -->
    <div class="modal fade" id="passwordModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Change Your Password</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form method="POST" action="">
                        <div class="form">
                            <label class="form-label">Old Password</label>
                            <input type="password" name="old_pass" class="form-control" placeholder="Old Password" required>
                        </div>
                        <div class="form">
                            <label class="form-label">New Password</label>
                            <input type="password" name="new_pass" class="form-control" placeholder="New Password" required>
                        </div>
                        <div class="form">
                            <label class="form-label">Confirm New Password</label>
                            <input type="password" name="conf_new_pass" class="form-control" placeholder="Confirm New Password" required>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="submit" name="update_password" class="btn btn-primary">Save changes</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- Modal for Edit profile -->
    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Update Your Information</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form method="POST" action="">
                        <div class="form">
                            <label class="form-label">Fullname</label>
                            <input type="text" name="fullname" class="form-control" value="<?php echo htmlspecialchars($fullname); ?>" placeholder="Admin Strator">
                        </div>
                        <div class="form">
                            <label class="form-label">Email address</label>
                            <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($email); ?>" placeholder="email@gmail.com">
                        </div>
                        <div class="form">
                            <label class="form-label">Mobile number</label>
                            <input type="text" name="mobile" class="form-control" value="<?php echo htmlspecialchars($mobile); ?>" placeholder="(097) 234-5678">
                        </div>
                        <div class="form">
                            <label class="form-label">Physical address</label>
                            <input type="text" name="address" class="form-control" value="<?php echo htmlspecialchars($address); ?>" placeholder="Bay Area, San Francisco, CA">
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="submit" name="update_profile" class="btn btn-primary">Save changes</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <div class="container mt-5">
        <div class="d-flex justify-content-between align-items-center">
            <h6 class="mb-0 p-3"><span class="fw-bold">Hello: </span> <?php echo htmlspecialchars($fullname); ?></h6>
            <h6 class="mb-0 p-3"><a href="dashboard.php" class="text-primary text-decoration-none">Dashboard </a>/ Profile</h6>
        </div>
        <section class="bg-light">
            <div class="container py-5">
                <div class="row">
                    <div class="col-lg-4">
                        <div class="card mb-4">
                            <div class="card-body text-center">
                                <img src="assets/images/adminprofileimage/<?php echo htmlspecialchars($row['adminprofileimage']); ?>" alt="avatar" class="rounded-circle img-fluid" style="width: 150px;">
                                <h5 class="my-3"><?php echo htmlspecialchars($fullname); ?></h5>
                                <p class="text-muted mb-1">Administrator</p>
                            </div>
                            <div class="d-flex justify-content-center mb-2">
                                <!-- Image Edit Form -->
                                <form method="POST" action="" enctype="multipart/form-data">
                                    <input type="file" name="profile_image" class="form-control mb-3" style="max-width: 300px;">
                                    <div class="d-flex justify-content-center">
                                        <button type="submit" name="upload_image" class="btn btn-outline-primary">Upload Image</button>
                                        <button type="submit" name="delete_image" class="btn btn-outline-danger ms-2">Delete</button>
                                    </div>
                                </form>    
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-8">
                        <div class="card mb-4">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-sm-3">
                                        <p class="mb-0">Full Name</p>
                                    </div>
                                    <div class="col-sm-9">
                                        <p class="text-muted mb-0"><?php echo htmlspecialchars($fullname); ?></p>
                                    </div>
                                </div>
                                <hr>
                                <div class="row">
                                    <div class="col-sm-3">
                                        <p class="mb-0">Email</p>
                                    </div>
                                    <div class="col-sm-9">
                                        <p class="text-muted mb-0"><?php echo htmlspecialchars($email); ?></p>
                                    </div>
                                </div>
                                <hr>
                                <div class="row">
                                    <div class="col-sm-3">
                                        <p class="mb-0">Mobile</p>
                                    </div>
                                    <div class="col-sm-9">
                                        <p class="text-muted mb-0"><?php echo htmlspecialchars($mobile); ?></p>
                                    </div>
                                </div>
                                <hr>
                                <div class="row">
                                    <div class="col-sm-3">
                                        <p class="mb-0">Address</p>
                                    </div>
                                    <div class="col-sm-9">
                                        <p class="text-muted mb-0"><?php echo htmlspecialchars($address); ?></p>
                                    </div>
                                </div>
                            </div>
                            <br>
                            <div class="d-flex justify-content-center mb-2 mt-2">
                                <button type="button" data-mdb-button-init data-mdb-ripple-init class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#exampleModal">Edit Profile</button>
                                <button type="button" data-mdb-button-init data-mdb-ripple-init class="btn btn-outline-primary ms-5" data-bs-toggle="modal" data-bs-target="#passwordModal">Change Password</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>    
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script> AOS.init(); </script>
    <?php include_once 'include/scripts.php'; ?>
</body>
</html>
