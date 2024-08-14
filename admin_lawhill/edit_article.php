<?php
require("include/connection.php");
session_start();

if (!isset($_SESSION['email'])) {
    header("Location: index.php");
    exit();
}

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $articleId = $_GET['id'];

    $query = "SELECT * FROM article_tbl WHERE id = ?";
    $stmt = $connection->prepare($query);
    $stmt->bind_param("i", $articleId);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $articleTitle = htmlspecialchars($row['article_name']);
        $articleContent = htmlspecialchars($row['article_desc']);
        $articleImg = htmlspecialchars($row['article_img']);
    } else {
        $_SESSION['error_message'] = "Article not found.";
        header("Location: article.php");
        exit();
    }
} else {
    $_SESSION['error_message'] = "Invalid request.";
    header("Location: article.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $new_article_title = mysqli_real_escape_string($connection, $_POST['article_name']);
    $new_article_content = mysqli_real_escape_string($connection, $_POST['article_desc']);
    $new_article_img = $articleImg; // Default to current image

    // Check if a new image has been uploaded
    if (isset($_FILES['article_img']) && $_FILES['article_img']['error'] == 0) {
        $targetDirectory = "assets/images/article_img/"; // Define your image directory
        $uploaded_file_name = basename($_FILES['article_img']['name']);
        $targetFile = $targetDirectory . $uploaded_file_name;
        $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));

        // Validate file type (optional)
        $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];
        if (in_array($imageFileType, $allowedTypes)) {
            // Move the uploaded file to the target directory
            if (move_uploaded_file($_FILES['article_img']['tmp_name'], $targetFile)) {
                $new_article_img = $uploaded_file_name;
            } else {
                echo '<script>alert("Fail: There was an error uploading the file.");</script>';
                exit();
            }
        } else {
            echo '<script>alert("Fail: Invalid file type. Only JPG, JPEG, PNG, and GIF are allowed.");</script>';
            exit();
        }
    }

    $updateQuery = "UPDATE article_tbl SET article_name = ?, article_desc = ?, article_img = ? WHERE id = ?";
    $stmt = $connection->prepare($updateQuery);
    $stmt->bind_param("sssi", $new_article_title, $new_article_content, $new_article_img, $articleId);
    $updateResult = $stmt->execute();

    if ($updateResult) {
        echo '<script>alert("Success: Article updated successfully.");</script>';
        echo '<script>window.location.href="articles.php";</script>';
        exit();
    } else {
        echo '<script>alert("Fail: Article not updated.");</script>';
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
                        <input type="text" class="form-control shadow-none" name="article_name" value="<?php echo $articleTitle; ?>">
                    </div>
                    <div class="col-md-6 ps-0 mb-3">
                        <label class="form-label">Article Content</label>
                        <textarea name="article_desc" class="form-control" rows="5"><?php echo $articleContent; ?></textarea>
                    </div>
                    </div>
                    <div class="col-md-12 ps-0 mb-3">
                        <label class="form-label">Current Image</label><br>
                        <img src="<?php echo 'assets/images/article_img/' . $articleImg; ?>" alt="Article Image" width="150">
                    </div>
                    <div class="col-md-12 ps-0 mb-3">
                        <label class="form-label">Update Image</label>
                        <input type="file" class="form-control shadow-none" name="article_img">
                    </div>
                    <div class="col-md-3">
                        <button class="btn btn-outline-success">Update Article</button>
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
