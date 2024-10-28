<?php
require("admin_lawhill/include/connection.php");
// Set the number of articles per page
$articles_per_page = 9;
// Determine the current page from the URL, default is 1
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $articles_per_page;
// Get the total number of articles to calculate total pages
$total_query = "SELECT COUNT(*) as total FROM article_tbl";
$total_result = mysqli_query($connection, $total_query);
$total_row = mysqli_fetch_assoc($total_result);
$total_articles = $total_row['total'];
// Calculate total pages needed
$total_pages = ceil($total_articles / $articles_per_page);
// Fetch only the articles for the current page
$query = "SELECT id, article_name, article_img, article_publisher, article_date FROM article_tbl ORDER BY article_date DESC LIMIT $offset, $articles_per_page";
$result = mysqli_query($connection, $query);
$articles = [];
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $articles[] = [
            'id' => $row['id'],
            'article_name' => $row['article_name'],
            'article_img' => $row['article_img'],
            'article_publisher' => $row['article_publisher'],
            'article_date' => $row['article_date'],
        ];
    }
} else {
    echo "Error: " . mysqli_error($connection);
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Lawhill - Articles</title>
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
.lifestyle .lifestyle-item {
    position: relative;
    overflow: hidden;
}
.lifestyle .lifestyle-item img {
    transition: 0.5s;
}
.lifestyle .lifestyle-item:hover img {
    transform: scale(1.2);
}
.lifestyle .lifestyle-item .lifestyle-content {
    position: absolute;
    width: 100%; 
    height: 100%; 
    top: 0; 
    left: 0; 
    padding: 20px; 
    display: flex; 
    flex-direction: column; 
    background: rgba(0, 0, 0, 0.3);
    border-radius: 10px;
}
</style>
<body>
    <?php include_once 'include/top-social.php'; ?>
    <?php include_once 'include/header.php'; ?>
    <div class="container-fluid">
        <div class="jumbotron jumbotron p-5" id="team">
            <div class="container">
                <h1 class="display-4 text-white text-center p-2">Articles</h1>
                <p class="lead text-white text-center"><a href="index.php" class="text-decoration-none text-white">Home</a> / <a href="article.php" class="text-decoration-none">Articles</a></p>
            </div>
        </div>
    </div>
    <section class="container-fluid team">
        <div class="container" data-aos="fade-up">
            <div class="section-header mt-4">
                <h4 class="text-center fw-bold" style="color: #2e5072">
                    Latest Articles
                </h4>
                <hr class="m-auto" style="width: 180px; position: center; color: #2e5072;">
            </div>
        </div>
        <section class="py-3 py-md-5 py-xl-8">
            <div class="mt-1 lifestyle">
                <div class="row g-4">
                    <?php if(!empty($articles)): ?>
                        <?php foreach($articles as $article): ?>
                            <div class="col-lg-4 col-md-3 col-sm-12">
                                <div class="lifestyle-item rounded">
                                    <img src="admin_lawhill/<?php echo $article['article_img']; ?>" class="img-fluid w-100 rounded" alt="<?php echo $article['article_name']; ?>">
                                    <div class="lifestyle-content">
                                        <div class="mt-auto">
                                            <a href="article-details.php?id=<?php echo $article['id']; ?>" class="h4 text-white link-hover text-decoration-none"><?php echo $article['article_name']; ?></a>
                                            <div class="d-flex justify-content-between mt-4">
                                                <span class="small text-white"><?php echo $article['article_publisher']; ?></span>
                                                <small class="text-white d-block"><i class="bi bi-calendar-event"></i> <?php echo date('d/m/Y', strtotime($article['article_date'])); ?></small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-center p-4 bg-light">No articles available at this time.</p>
                    <?php endif; ?>
                </div>
            </div>
        </section>
        <div class="pagination mt-4">
            <nav aria-label="Page navigation">
                <ul class="pagination justify-content-center">
                    <?php if ($page > 1): ?>
                        <li class="page-item">
                            <a class="page-link" href="?page=<?php echo $page - 1; ?>" aria-label="Previous">
                                <span aria-hidden="true">&laquo;</span>
                            </a>
                        </li>
                    <?php endif; ?>
                    <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                        <li class="page-item mr-1 <?php echo ($i == $page) ? 'active' : ''; ?>">
                            <a class="page-link" href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                        </li>
                    <?php endfor; ?>
                    <?php if ($page < $total_pages): ?>
                        <li class="page-item">
                            <a class="page-link" href="?page=<?php echo $page + 1; ?>" aria-label="Next">
                                <span aria-hidden="true">&raquo;</span>
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
        <section class="footer mt-2" style="background-color: #2e5072">
            <div class="row">
                <?php require("include/footer.php"); ?>
            </div>
        </section>
    </section>
    <script src="assets/swiper/swiper-bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>AOS.init();</script>
    <?php include_once 'include/scripts.php'; ?>
</body>
</html>