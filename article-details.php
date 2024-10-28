<?php
require_once "admin_lawhill/include/connection.php";
// Get article ID from URL
$article_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($article_id > 0) {
    // Fetch article details from the database
    $sql = "SELECT * FROM article_tbl WHERE id = ?";
    $stmt = $connection->prepare($sql);
    $stmt->bind_param("i", $article_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $article = $result->fetch_assoc();
    } else {
        echo "article not found.";
        exit();
    }
} else {
    echo "Invalid article ID.";
    exit();
}
$timestamp = strtotime($article['article_date']);
// Format the date to display the month in words
$formatted_date = date("jS F Y", $timestamp);
// Assuming you have a database connection already established
$query = "SELECT article_name, article_img, article_date FROM article_tbl ORDER BY article_date DESC LIMIT 3";
$result = mysqli_query($connection, $query);
if (!$result) {
    // If the query failed, output the error and exit
    die("Query failed: " . mysqli_error($connection));
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Lawhill - Article Details</title>
    <link rel="stylesheet" type="text/css" href="assets/css/main.css">
    <link rel="stylesheet" type="text/css" href="others.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <?php include_once 'include/links.php'; ?>
    <link href="assets/swiper/swiper-bundle.min.css" rel="stylesheet">
    <link rel="icon" type="image/x-icon" href="assets/images/lawhill_icon.ico">
    <link href="https://fonts.googleapis.com/css2?family=Lora:wght@400;700&display=swap" rel="stylesheet">
</head>
<style type="text/css"> 
       body {
  font-family: 'Lora', serif;
}
/* Specific styling for titles */
h1, h2, h3, h4, h5, h6 {
  font-family: 'Lora', serif;
  font-weight: 700; /* Use bold for headings */
}
/* Paragraphs and general text */
p {
  font-family: 'Times New Roman', sans-serif;
  font-weight: 400;
} 
</style>
<body>
<?php include_once 'include/top-social.php'; ?>
<?php include_once 'include/header.php'; ?>
    <div class="container">
        <div class="row">
            <div class="col-12 col-md-6 col-lg-7 p-3">
                <div class="card">
                    <div class="card-body">
                    <?php echo '<img src="admin_lawhill/' . htmlspecialchars($article['article_img']) . '" class="img-fluid" alt="article Image">'; ?>
                    </div>
                </div>
                <div class="">
                    <h1 class="mb-4"><?php echo htmlspecialchars($article['article_name']); ?></h1>
                    <p class="mt-5"><i class="bi bi-calendar-event" style="font-size: 1rem; color: #2e5072;"></i> <?php echo htmlspecialchars($formatted_date); ?></p>
                    <p class="mt-5"><i class="bi bi-person" style="font-size: 1rem; color: #2e5072;"></i> <strong>By <?php echo htmlspecialchars($article['article_publisher']); ?></strong></p><br<br>
                    <p><?php echo nl2br(htmlspecialchars($article['article_desc'])); ?></p>
                    <h1 class="mb-4">Disclaimer</h1>
                    <p><?php echo nl2br(htmlspecialchars($article['article_declimer'])); ?></p>
                </div>
            </div>
            <div class="col-12 col-md-6 col-lg-5 p-3">
                <h4>Recent Post</h4>
                <div class="">
                    <?php
                    if (mysqli_num_rows($result) > 0) {
                        while ($row = mysqli_fetch_assoc($result)) {
                            $article_name = htmlspecialchars($row['article_name']);
                            $article_img = htmlspecialchars($row['article_img']);
                            $article_date = htmlspecialchars(date("jS F Y", strtotime($row['article_date'])));
                            ?>
                            <div class="recent-post-item mb-4 d-flex align-items-center">
                                <div class="post-img">
                                    <img src="admin_lawhill/<?php echo $article_img; ?>" class="img-fluid" alt="Article Image" style="width: 80px; height: auto; margin-right: 15px;">
                                </div>
                                <div class="post-info mr-2">
                                    <h6 class="mb-0"><?php echo $article_name; ?></h6>
                                    <span class="text-muted"><?php echo $article_date; ?></span>
                                </div>
                            </div>
                            <?php
                        }
                    } else {
                        echo "<p>No recent posts found.</p>";
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
    <section class="footer mt-2" style="background-color: #2e5072">
        <div class="row">
            <?php require("include/footer.php"); ?>
        </div>
    </section>
    <script src="assets/swiper/swiper-bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
	<script> AOS.init(); </script>
    <?php include_once 'include/scripts.php'; ?>
</body>
</html>