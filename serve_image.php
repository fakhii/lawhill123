<?php
require("admin_lawhill/include/connection.php");

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    
    // Prepare the query to retrieve the image BLOB data
    $query = "SELECT article_img FROM article_tbl WHERE id = ?";
    $stmt = $connection->prepare($query);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->bind_result($imageData);
    $stmt->fetch();
    $stmt->close();
    
    // Output the image with the appropriate header
    header("Content-Type: image/jpeg"); // Adjust the content type based on the image format
    echo $imageData;
} else {
    // Handle case where id is not provided or not valid
    echo "Image not found.";
}
?>
