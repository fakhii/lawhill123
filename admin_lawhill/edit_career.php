<?php
require("include/connection.php");
session_start();

if (!isset($_SESSION['email'])) {
    header("Location: index.php");
    exit();
}

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $careerId = $_GET['id'];

    $query = "SELECT * FROM careers_tbl WHERE id = ?";
    $stmt = $connection->prepare($query);
    $stmt->bind_param("i", $careerId);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $careerTitle = htmlspecialchars($row['career_title']);
        $careerLocation = htmlspecialchars($row['career_location']);
        $careerDesc = htmlspecialchars($row['career_desc']);
        $careerPost = htmlspecialchars($row['career_post']);
        $careerType = htmlspecialchars($row['career_type']);
        $careerDate = htmlspecialchars($row['career_date']);
        $careerFile = htmlspecialchars($row['career_file']);
    } else {
        $_SESSION['error_message'] = "Career opportunity not found.";
        header("Location: careers.php");
        exit();
    }
} else {
    $_SESSION['error_message'] = "Invalid request.";
    header("Location: careers.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $new_career_title = mysqli_real_escape_string($connection, $_POST['career_title']);
    $new_career_location = mysqli_real_escape_string($connection, $_POST['career_location']);
    $new_career_desc = mysqli_real_escape_string($connection, $_POST['career_desc']);
    $new_career_post = mysqli_real_escape_string($connection, $_POST['career_post']);
    $new_career_type = mysqli_real_escape_string($connection, $_POST['career_type']);
    $new_career_date = mysqli_real_escape_string($connection, $_POST['career_date']);
    $new_career_file = $careerFile;

    if (isset($_FILES['career_file']) && $_FILES['career_file']['error'] == 0) {
        $targetDirectory = "assets/files/careers/";
        $uploaded_file_name = basename($_FILES['career_file']['name']);
        $targetFile = $targetDirectory . $uploaded_file_name;
        $fileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));

        $allowedTypes = ['pdf', 'doc', 'docx'];
        if (in_array($fileType, $allowedTypes)) {
            if (move_uploaded_file($_FILES['career_file']['tmp_name'], $targetFile)) {
                $new_career_file = $targetFile;
            } else {
                echo '<script>alert("Error uploading the file.");</script>';
                exit();
            }
        } else {
            echo '<script>alert("Invalid file type. Only PDF, DOC, and DOCX are allowed.");</script>';
            exit();
        }
    }

    $updateQuery = "UPDATE careers_tbl SET career_title = ?, career_location = ?, career_desc = ?, career_post = ?, career_type = ?, career_date = ?, career_file = ? WHERE id = ?";
    $stmt = $connection->prepare($updateQuery);
    $stmt->bind_param("sssssssi", $new_career_title, $new_career_location, $new_career_desc, $new_career_post, $new_career_type, $new_career_date, $new_career_file, $careerId);
    $updateResult = $stmt->execute();

    if ($updateResult) {
        echo '<script>alert("Career updated successfully.");</script>';
        echo '<script>window.location.href="careers.php";</script>';
        exit();
    } else {
        echo '<script>alert("Failed to update career.");</script>';
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lawhill - Control Panel</title>
    <?php require('include/links.php'); ?>
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="icon" type="image/x-icon" href="assets/images/lawhill_icon.ico">
    <link href="assets/css/main.css" rel="stylesheet">
</head>
<body class="bg-light">
<?php require('include/header.php'); ?>
    <div class="container">
        <div class="row m-1 p-4 bg-white shadow mt-3">
            <div class="d-flex justify-content-between align-items-center">
                <h6 class="mb-0 p-3">Update Career</h6>
                <h6 class="mb-0 p-3"><a href="dashboard.php" class="text-primary text-decoration-none">Dashboard</a> / Update Career</h6>
            </div>
            <hr>
            <div class="col-lg-12 col-md-8 mt-3">
                <form action="" method="POST" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-md-6 ps-0 mb-3">
                            <label class="form-label">Job Title</label>
                            <input type="text" class="form-control shadow-none" name="career_title" value="<?php echo $careerTitle; ?>">
                        </div>
                        <div class="col-md-6 ps-0 mb-3">
                            <label class="form-label">Location</label>
                            <input type="text" class="form-control shadow-none" name="career_location" value="<?php echo $careerLocation; ?>">
                        </div>
                        <div class="col-md-12 ps-0 mb-3">
                            <label class="form-label">Job Description</label>
                            <textarea name="career_desc" class="form-control" rows="5"><?php echo $careerDesc; ?></textarea>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 ps-0 mb-3">
                            <label class="form-label">Job Type</label>
                            <input type="text" class="form-control shadow-none" name="career_post" value="<?php echo $careerPost; ?>">
                        </div>
                        <div class="col-md-6 ps-0 mb-3">
                            <label class="form-label">Job Post</label>
                            <input type="text" class="form-control shadow-none" name="career_type" value="<?php echo $careerType; ?>">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 ps-0 mb-3">
                            <label class="form-label">Job Posted Date</label>
                            <input type="date" class="form-control shadow-none" name="career_date" value="<?php echo $careerDate; ?>">
                        </div>
                        <div class="col-md-6 ps-0 mb-3">
                            <label class="form-label">Current Document</label><br>
                            <a href="<?php echo $careerFile; ?>" target="_blank">View Current Document</a>
                        </div>
                        <div class="col-md-6 ps-0 mb-3">
                            <label class="form-label">Update Document</label>
                            <input type="file" class="form-control shadow-none" name="career_file">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <button class="btn btn-outline-success">Update Career</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script> AOS.init(); </script>
    <?php include_once 'include/scripts.php'; ?>
</body>
</html>
