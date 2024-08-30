<?php
require("include/connection.php");
session_start();

if (!isset($_SESSION['email'])) {
    header("Location: index.php");
    exit();
}

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $newsId = $_GET['id'];

    $query = "SELECT * FROM news_tbl WHERE id = ?";
    $stmt = $connection->prepare($query);
    $stmt->bind_param("i", $newsId);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $articleTitle = htmlspecialchars($row['news_title']);
        $articleContent = htmlspecialchars($row['news_details']);
        $articleImg = htmlspecialchars($row['news_img_one']);
    } else {
        $_SESSION['error_message'] = "News not found.";
        header("Location: news.php");
        exit();
    }
} else {
    $_SESSION['error_message'] = "Invalid request.";
    header("Location: news.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $new_article_title = mysqli_real_escape_string($connection, $_POST['news_title']);
    $new_article_content = mysqli_real_escape_string($connection, $_POST['news_details']);
    $new_news_img_one = $articleImg; 

    
    if (isset($_FILES['news_img_one']) && $_FILES['news_img_one']['error'] == 0) {
        $targetDirectory = "assets/images/news_img/"; 
        $uploaded_file_name = basename($_FILES['news_img_one']['name']);
        $targetFile = $targetDirectory . $uploaded_file_name;
        $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));

        
        $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];
        if (in_array($imageFileType, $allowedTypes)) {
            
            if (move_uploaded_file($_FILES['news_img_one']['tmp_name'], $targetFile)) {
                $new_news_img_one = $targetDirectory.$uploaded_file_name;
            } else {
                echo '<script>alert("Fail: There was an error uploading the file.");</script>';
                exit();
            }
        } else {
            echo '<script>alert("Fail: Invalid file type. Only JPG, JPEG, PNG, and GIF are allowed.");</script>';
            exit();
        }
    }

    $updateQuery = "UPDATE news_tbl SET news_title = ?, news_details = ?, news_img_one = ? WHERE id = ?";
    $stmt = $connection->prepare($updateQuery);
    $stmt->bind_param("sssi", $new_article_title, $new_article_content, $new_news_img_one, $newsId);
    $updateResult = $stmt->execute();

    if ($updateResult) {
        echo '<script>alert("Success:  Updated successfully.");</script>';
        echo '<script>window.location.href="news.php";</script>';
        exit();
    } else {
        echo '<script>alert("Fail: News not updated.");</script>';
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
                <h6 class="mb-0 p-3">Update Article</h6>
                <h6 class="mb-0 p-3"><a href="dashboard.php" class="text-primary text-decoration-none">Dashboard</a> / Update Article</h6>
            </div>
            <hr>
            <div class="col-lg-12 col-md-8 mt-3">
                <form action="" method="POST" enctype="multipart/form-data">
                    <div class="row">
                    <div class="col-md-6 ps-0 mb-3">
                        <label class="form-label">Article Title</label>
                        <input type="text" class="form-control shadow-none" name="news_title" value="<?php echo $articleTitle; ?>">
                    </div>
                    <div class="col-md-6 ps-0 mb-3">
                        <label class="form-label">Article Content</label>
                        <textarea name="news_details" class="form-control" rows="5"><?php echo $articleContent; ?></textarea>
                    </div>
                    </div>
                    <div class="row">
                    <div class="col-md-6 ps-0 mb-3">
                        <label class="form-label">Current Image</label><br>
                        <img src="<?php echo $articleImg; ?>" alt="Article Image" width="220">
                    </div>
                    <div class="col-md-6 ps-0 mb-3">
                        <label class="form-label">Update Image</label>
                        <input type="file" class="form-control shadow-none" name="news_img_one">
                    </div>
                    </div>
                    <div class="col-md-3">
                        <button class="btn btn-outline-success">Update News</button>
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
