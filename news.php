<?php
require ("admin_lawhill/include/connection.php");

// Fetch images from the database
$query = "SELECT news_title, news_details, news_img_one FROM news_tbl ORDER BY news_date DESC LIMIT 1";
$result = mysqli_query($connection, $query);

$images = [];
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $images[] = [
            'news_img_one' => $row['news_img_one'],
            
        ];
        $newsTitle[] = $row['news_title'];
        $newsDetails[] = $row['news_details'];
    }
} else {
    echo "Error: " . mysqli_error($connection);
}


$query = "SELECT event_title, event_img, event_details FROM events_tbl ORDER BY event_date DESC LIMIT 1";
$result = mysqli_query($connection, $query);

$events = [];
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $events[] = [
            'event_title' => $row['event_title'],
            'event_img' => $row['event_img'],
            'event_details' => $row['event_details']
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
    <title>Lawhill - News & Events</title>
    <link rel="stylesheet" type="text/css" href="assets/css/main.css">
    <link rel="stylesheet" type="text/css" href="others.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <?php include_once 'include/links.php'; ?>
    <link href="assets/swiper/swiper-bundle.min.css" rel="stylesheet">
    <link rel="icon" type="image/x-icon" href="assets/images/lawhill_icon.ico">
</head>
<style type="text/css">  
body {
  font-family: 'Times New Roman', sans-serif;
}

/* Specific styling for titles */
h2, h3, h4, h5, h6 {
  font-family: 'Times New Roman', sans-serif;
  font-weight: 700;
}

/* Paragraphs and general text */
p {
  font-family: 'Times New Roman', sans-serif;
  font-weight: 400;
} 
  .nav-item.active > .nav-link, .nav-item.dropdown.active > .nav-link {
    border: 2px solid #2e5072;
    border-radius: 5px;
}
#show-lawyers.active, #show-supporting-staff.active {
    border-bottom: 2px solid #2e5072;
    padding-bottom: 5px;
}
</style>
<body>
    <?php include_once 'include/top-social.php'; ?>
    <?php include_once 'include/header.php'; ?>
    <div class="container-fluid">
        <div class="jumbotron jumbotron p-5" id="team">
            <div class="container">
                <h1 class="display-4 text-white text-center p-2">News & Events</h1>
                <p class="lead text-white text-center"><a href="index.php" class="text-decoration-none text-white">Home</a> / <a href="news.php" class="text-decoration-none">News & Events</a></p>
            </div>
        </div>
    </div>
    <section class="container-fluid team">
    <div class="container" data-aos="fade-up">
        <div class="section-header mt-4">
            <h4 class="text-center fw-bold" style="color: #2e5072">
                Latest News
            </h4>
            <hr class="w-25 m-auto mt-2">
        </div>
    </div>
        <section class="py-3 py-md-5 py-xl-8">
            <div class="container bg-light mb-5 p-4">
                <?php if (empty($images)): ?>
                    <p class="text-center text-secondary lead">No Records Found</p>
                <?php else: ?>
                <div class="row justify-content-md-center">
                    <div class="col-12 col-md-10 col-lg-8 col-xl-7 col-xxl-6" data-aos="fade-up" data-aos-delay="500" data-aos-duration="1000">
                        <p class="text-secondary text-center lead fs-5">
                        <?php
                            echo $newsTitle[0];
                         ?>
                        </p>
                        </p>
                        <hr class="w-50 mx-auto mb-3 mb-xl-9 border-dark-subtle">
                    </div>
                </div>
                <div class="row">
                    <div class="col-8 col-md-6 col-lg-7 mb-3" data-aos="fade-right" data-aos-delay="500" data-aos-duration="1000">
                    <div id="carouselExampleCaptions" class="carousel slide" data-bs-ride="carousel">
                        <div class="carousel-indicators">
                            <?php foreach ($images as $index => $imageSet): ?>
                                <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="<?php echo $index; ?>" 
                                    class="<?php echo $index === 0 ? 'active' : ''; ?>" 
                                    aria-current="<?php echo $index === 0 ? 'true' : 'false'; ?>" 
                                    aria-label="Slide <?php echo $index + 1; ?>"></button>
                            <?php endforeach; ?>
                        </div>
                        <div class="carousel-inner">
                            <?php foreach ($images as $index => $imageSet): ?>
                                <div class="carousel-item <?php echo $index === 0 ? 'active' : ''; ?>">
                                    <div id="nestedCarousel<?php echo $index; ?>" class="carousel slide" data-bs-ride="carousel">
                                        <div class="carousel-inner">
                                            <div class="carousel-item active">
                                                <img src="admin_lawhill/<?php echo $imageSet['news_img_one']; ?>" class="d-block w-100" alt="Image 1" style="height: auto;">
                                            </div>                                            
                                        </div>
                                        </button>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                            </div>
                    </div>
                        <br>
                    </div>
                    <div class="col-4 col-md-6 col-lg-5 mb-3" data-aos="fade-left" data-aos-delay="500" data-aos-duration="1000">
                        <p style="text-align: justify;">
                        <?php 
                        echo $newsDetails[0]; ?>
                        </p>
                    </div>
                </div>
                <?php endif; ?>
            </div>
            <div class="container bg-light p-5">
                <div class="section-header mb-3">
                    <h4 class="text-center fw-bold" style="color: #2e5072">Latest Event</h4>
                    <hr class="w-25 m-auto mt-2">
                </div>
                <?php if (empty($events)): ?>
                    <p class="text-center text-secondary lead">No Records Found</p>
                <?php else: ?>
                <?php foreach ($events as $event): ?>
                    <div class="row justify-content-md-center mb-4">
                        <div class="col-12 col-md-10 col-lg-8 col-xl-7 col-xxl-6" data-aos="fade-up" data-aos-delay="500" data-aos-duration="1000">
                            <p class="text-secondary text-center lead fs-5">
                                <?php echo $event['event_title']; ?>
                            </p>
                            <hr class="w-50 mx-auto mb-3 mb-xl-9 border-dark-subtle">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-8 col-md-6 col-lg-7 mb-3" data-aos="fade-right" data-aos-delay="500" data-aos-duration="1000">
                            <div id="carouselExampleCaptions<?php echo $event['event_title']; ?>" class="carousel slide" data-bs-ride="carousel">
                                <div class="carousel-inner">
                                    <div class="carousel-item active">
                                        <img src="admin_lawhill/<?php echo $event['event_img']; ?>" class="d-block w-100" alt="<?php echo $event['event_title']; ?>" style="height: auto;">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-4 col-md-6 col-lg-5 mb-3" data-aos="fade-left" data-aos-delay="500" data-aos-duration="1000">
                            <p style="text-align: justify;">
                                <?php echo $event['event_details']; ?>
                            </p>
                        </div>
                    </div>
                <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </section>
        <section class="footer mt-2" style="background-color: #2e5072">
            <div class="row">
                <?php require("include/footer.php"); ?>
            </div>
        </section>
    <script src="assets/swiper/swiper-bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>AOS.init();</script>
    <?php include_once 'include/scripts.php'; ?>
</body>
</html>
