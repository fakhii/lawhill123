<?php
require ("admin_lawhill/include/connection.php");
$newsPerPage = 3;
$totalNewsQuery = "SELECT COUNT(*) AS total FROM news_tbl";
$totalNewsResult = mysqli_query($connection, $totalNewsQuery);
$totalNewsRow = mysqli_fetch_assoc($totalNewsResult);
$totalNews = $totalNewsRow['total'];
$totalPages = ceil($totalNews / $newsPerPage);
$currentPage = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$currentPage = max(1, min($totalPages, $currentPage));
$offset = ($currentPage - 1) * $newsPerPage;
$query = "SELECT * FROM events_tbl ORDER BY event_date DESC LIMIT $newsPerPage OFFSET $offset";
$newsResult = mysqli_query($connection, $query);
// Pagination variables
$articlesPerPage = 4;
$totalArticlesQuery = "SELECT COUNT(*) AS total FROM article_tbl";
$totalArticlesResult = mysqli_query($connection, $totalArticlesQuery);
$totalArticlesRow = mysqli_fetch_assoc($totalArticlesResult);
$totalArticles = $totalArticlesRow['total'];
$totalPages = ceil($totalArticles / $articlesPerPage);
$currentPage = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$currentPage = max(1, min($totalPages, $currentPage)); // Ensure current page is within valid range
$offset = ($currentPage - 1) * $articlesPerPage;
// Fetch articles for the current page
$query = "SELECT * FROM article_tbl ORDER BY article_date DESC LIMIT $articlesPerPage OFFSET $offset";
$result = mysqli_query($connection, $query);
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Lawhill - Home</title>
  <link href="https://fonts.googleapis.com/css2?family=Times New Roman:wght@400;700&display=swap" rel="stylesheet">
	<link rel="stylesheet" type="text/css" href="assets/css/main.css">
	<?php include_once 'include/links.php'; ?>
  <link rel="stylesheet" type="text/css" href="others.css">
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
	<link rel="icon" type="image/x-icon" href="assets/images/lawhill_icon.ico">
  <link href="https://fonts.googleapis.com/css2?family=Lora:wght@400;700&display=swap" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/typed.js@2.0.12"></script>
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
/* Default border style for active nav items */
.nav-item.active > .nav-link, 
.nav-item.dropdown.active > .nav-link {
  border: 2px solid #2e5072;
  border-radius: 5px;
}
/* Adjust border style for smaller devices */
@media (max-width: 767.98px) {
  .nav-item.active > .nav-link, 
  .nav-item.dropdown.active > .nav-link {
    border: 1px solid #2e5072; /* Smaller border */
    border-radius: 3px; /* Smaller border-radius */
  }
}
.custom-image {
  width: 100%; /* Fixed width for the image */
  height: auto; /* Maintain aspect ratio */
}
@media (max-width: 576px) {
  .custom-image {
    width: 100px; /* Adjust width for extra small devices */
  }
}
/* Icon Styling */
.icon {
  font-size: 3rem;
  margin-bottom: 10px;
  color: white;
}
.affiliations img {
    max-width: 60px;
    max-height: 60px;
    transition: transform 0.3s ease;
}
.affiliations img:hover {
    transform: scale(1.1);
}
.affiliations p {
    font-family: 'Times New Roman', sans-serif;
    color: #2e5072;
}
#hero #hero-button {
    display: inline-block;
    padding: 10px 20px;
    font-size: 16px;
    font-weight: bold;
    text-transform: uppercase;
    color: #FFFFFF;
    background-color: #000000;
    position: relative;
    text-decoration: none;
    overflow: hidden;
}

#hero #hero-button::before,
#hero #hero-button::after {
    content: '';
    position: absolute;
    width: 20%;
    height: 2px;
    background-color: #FFFFFF;
    transition: width 0.4s ease;
}

#hero #hero-button::before {
    top: 0;
    left: 0;
}

#hero #hero-button::after {
    bottom: 0;
    right: 0;
}

#hero #hero-button:hover::before,
#hero #hero-button:hover::after {
    width: 100%;
}

#hero #hero-button:hover {
    background-color: #2e5072; /* Matches your primary color */
    transition: background-color 0.4s ease;
}


</style>
<body>
	<?php include_once 'include/top-social.php'; ?>
	<?php include_once 'include/header.php'; ?>
	<div class="container-fluid">
    <section id="hero" class="hero d-flex align-items-center" style="background-image: url('assets/images/members/lit.png');">
      <div class="container">
        <div class="row justify-content-start">
          <div class="col-xl-4 text-left">
            <h3 id="typing" class="text-white"></h3>
            <hr class="w-25 m-auto text-bold" style="color: #FFFFFF;">
            <h2 id="hero-title" data-aos="fade-up">Premier Tax & Corporate Attorneys</h2>
            <blockquote data-aos="fade-up" data-aos-delay="100">
              <p id="hero-description">LAWHILL is a fully fledged Tax and Corporate Law Firm based in Dar es Salaam, the Tanzania’s business city.</p>
            </blockquote>
            <div class="d-flex justify-content-start" data-aos="fade-up" data-aos-delay="200">
              <a id="hero-button" href="" class="btn text-decoration-none" style="background-color: #2e5072; color: white;">Home</a>
            </div>
          </div>
        </div>
      </div>
    </section>
	</div>
	<section class="about my-5" id="about">
    <div class="container">
      <div class="row bg-light p-3">
            <div class="text-start my-5">
                <h2 data-aos="fade-up" data-aos-delay="500" data-aos-duration="1000"><span style="color: #2e5072" class="fw-bold">Get to Know Us More</span></h2>
                <!-- <hr class="w-25"> -->
            </div>
        <div class="col-sm-12 col-md-4 col-lg-7 col-12 mb-2">
        <p style="text-align: justify;"><span style="color: #2e5072">LAWHILL</span> is a fully fledged Tax and Corporate Law Firm based in Dar es Salaam, the Tanzania’s business city. 
        The Firm has been established to cater for the acute needs of multi-jurisdictional clients in various sectors, on a wide range of policy and legal issues. 
        It is a one-stop centre for your corporate and tax services for both, those intending to set up businesses and those with existing business establishments. 
        The Firm is well placed to service regional and international markets leveraging on its well-established contacts with local law firms in various jurisdiction 
        and through collaborating and member firms of Andersen Global.<br><br>
        The Firm is comprised of reputable and highly ranked and experienced attorneys with vast experiences in their areas of specialization who are dedicated in offering quality,
        cost effective and efficient services at the acceptable international standards. At LAWHILL, you will be attended to and served by the finest legal minds who are highly specialized in their respective areas of practices.
          We attract and recruit the finest legal minds, attentive to details and who provides solutions to your troubling issues.<br><br>
          <a href="about_us.php" class="btn text-decoration-none" style="background-color: #2e5072; color: white;">
                  <span>Read More</span>
                <i class="bi bi-arrow-right"></i> 
              </a>
      </p>
        </div>
        <div class="col-sm-12 col-md-4 col-lg-5 col-12 mb-2">
          <div class="card">
            <div class="card-body">
              <img src="assets/images/others/about-image.jpg" class="img-fluid custom-image" width="0">
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="container-fluid mt-5" style="background-color: #2e5072;"><br>
    <div class="container">
      <div class="text-center my-5">
          <h4 data-aos="fade-up" data-aos-delay="500" data-aos-duration="1000">
              <span style="color: white">Recent Posts</span>
          </h4>
          <hr class="m-auto" style="width: 100px; position: center; color: #FFFFFFFF;">
      </div>
    </div>
    <div class="container p-5" >
        <div class="row gy-5">
            <?php
            if (mysqli_num_rows($newsResult) > 0) {
                while ($row = mysqli_fetch_assoc($newsResult)) {
                    $news_title = htmlspecialchars($row['event_title']);
                    $news_details = htmlspecialchars($row['event_details']);
                    $news_img_one = htmlspecialchars($row['event_img']);
                    $news_date = htmlspecialchars(date("jS F Y", strtotime($row['event_date'])));
                    $news_id = $row['id'];
                    ?>
                    <div class="col-xl-4 col-md-6" data-aos="fade-up" data-aos-delay="100" style="text-align: justify;">
                        <div class="card shadow-lg h-100" style="border: 2px solid white;">
                            <img src="admin_lawhill/<?php echo $news_img_one; ?>" class="card-img-top" alt="News Image" style="height: 200px; object-fit: cover; background-color: #2e5072;">
                            <div class="card-body">
                                <h5 class="card-title"><?php echo $news_title; ?></h5>
                                <p class="card-text">
                                    <?php echo substr($news_details, 0, 50); ?>...
                                </p>
                                <a href="event_news_details.php?id=<?php echo $news_id; ?>" class="btn btn-light text-white" style="background-color: #2e5072;">Read More</a>
                            </div>
                        </div>
                    </div>
                    <?php
                }
            } else {
                echo '<p class="text-center bg-light p-4">No News Found.</p>';
            }
            ?>
            <div class="d-flex justify-content-center" data-aos="fade-down" data-aos-delay="500" data-aos-duration="1000">
                <a href="news.php" class="btn text-decoration-none" style="background-color: #FFFFFF; color:#2e5072">More Posts</a>
            </div>
        </div>
    </div>
    </div>
    <div class="container">
          <div class="container mt-4 mb-3">
            <div class="text-center my-5">
              <h4 data-aos="fade-up" data-aos-delay="500" data-aos-duration="1000"> <span style="color: #2e5072">Recent Article</span></h4>
              <hr class="m-auto" style="width: 100px; position: center; color: #2e5072;">
            </div>
          </div>
            <div class="row gy-5">
                <?php
                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        $article_name = htmlspecialchars($row['article_name']);
                        $article_desc = htmlspecialchars($row['article_desc']);
                        $article_img = htmlspecialchars($row['article_img']);
                        $article_date = htmlspecialchars(date("jS F Y", strtotime($row['article_date'])));
                        $article_id = $row['id'];
                        ?>
                        <div class="col-xl-3 col-md-6" data-aos="fade-up" data-aos-delay="100" style="text-align: justify;">
                            <div class="post-box shadow p-3">
                                <div class="post-img">
                                  <?php echo '<img src="admin_lawhill/' . htmlspecialchars($row['article_img']) . '" class="img-fluid" alt="Article Image">';?>
                                </div>
                                <div class="meta">
                                    <span class="post-date"><?php echo $article_date; ?></span>
                                    <span class="post-author"> / Issued on this</span>
                                </div>
                                <h6 class="post-title"><?php echo $article_name; ?></h6>
                                <p class="text-sm-start fs-6"><?php echo substr($article_desc, 0, 100); ?>...</p>
                                <a href="article-details.php?id=<?php echo $article_id; ?>" class="btn text-decoration-none" style="background-color: #2e5072; color: white;">
                                    <span>Read More</span>
                                </a>
                            </div>
                        </div>
                        <?php
                    }
                } else {
                    echo '<p class="text-center bg-light p-4">No articles found.</p>';
                }
                ?>
            </div>
                  <div class="d-flex justify-content-center mt-4" data-aos="fade-down" data-aos-delay="500" data-aos-duration="1000">
                      <a href="articles.php" class="btn text-decoration-none" style="background-color: #2e5072; color: white;">
                          <span>More Articles</span>
                      </a>
                  </div>
    </div>
	</section>
              <!-- Affiliations Section -->
          <section class="affiliations mt-5">
            <div class="container mt-5">
                <h4 class="text-center mb-2" style="color: #2e5072;">Our Affiliations</h4>
                <hr class="m-auto" style="width: 100px; position: center; color: #2e5072;">
                <!-- Carousel for Affiliates -->
                <div id="affiliationCarousel" class="carousel slide mt-5 mb-5" data-ride="carousel">
                    <div class="carousel-inner">
                        <div class="carousel-item active">
                            <div class="row justify-content-center">
                                <!-- Affiliate 1 -->
                                <div class="col-lg-4 col-md-6 col-sm-12 text-center">
                                    <img src="assets/images/others/partner.png" class="img-fluid mb-3" alt="Affiliate 1 Logo" style="width: auto;">
                                    <p><strong>Andersen Global.</strong></p>
                                </div>
                                <!-- Affiliate 2 -->
                                <div class="col-lg-4 col-md-6 col-sm-12 text-center">
                                    <img src="assets/images/others/partner1.png" class="img-fluid mb-3" alt="Affiliate 2 Logo" style="width: auto;">
                                    <p><strong>One Pacific Hotel.</strong></p>
                                </div>
                                <!-- Affiliate 3 -->
                                <div class="col-lg-4 col-md-6 col-sm-12 text-center">
                                    <img src="assets/images/others/partner2.png" class="img-fluid mb-3" alt="Affiliate 3 Logo" style="width: auto;">
                                    <p><strong>NMB</strong></p>
                                </div>
                            </div>
                        </div>
                        <div class="carousel-item">
                            <div class="row justify-content-center">
                                <!-- Affiliate 4 -->
                                <div class="col-lg-4 col-md-6 col-sm-12 text-center">
                                    <img src="assets/images/others/partner3.png" class="img-fluid mb-3" alt="Affiliate 4 Logo" style="width: auto;">
                                    <p><strong>CRDB</strong></p>
                                </div>
                                <!-- Affiliate 5 -->
                                <div class="col-lg-4 col-md-6 col-sm-12 text-center">
                                    <img src="assets/images/others/partner4.png" class="img-fluid mb-3" alt="Affiliate 5 Logo" style="width: auto;">
                                    <p><strong>Tigo.</strong></p>
                                </div>
                                <!-- Affiliate 6 -->
                                <div class="col-lg-4 col-md-6 col-sm-12 text-center">
                                    <img src="assets/images/others/partner5.png" class="img-fluid mb-3" alt="Affiliate 6 Logo" style="width: auto;">
                                    <p><strong>NHC.</strong></p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Controls for the carousel -->
                    <a class="carousel-control-prev" href="#affiliationCarousel" role="button" data-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="sr-only">Previous</span>
                    </a>
                    <a class="carousel-control-next" href="#affiliationCarousel" role="button" data-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="sr-only">Next</span>
                    </a>
                </div>
            </div>
        </section>
	<section class="footer mt-2" style="background-color: #2e5072">
		<div class="row">
			<?php require("include/footer.php"); ?>
		</div>
	</section>
  <!--Start of Tawk.to Script-->
    <script type="text/javascript">
      var Tawk_API=Tawk_API||{}, Tawk_LoadStart=new Date();
      (function(){
      var s1=document.createElement("script"),s0=document.getElementsByTagName("script")[0];
      s1.async=true;
      s1.src='https://embed.tawk.to/670dfbd94304e3196ad1a776/1ia79vjga';
      s1.charset='UTF-8';
      s1.setAttribute('crossorigin','*');
      s0.parentNode.insertBefore(s1,s0);
      })();
    </script>
  <!--End of Tawk.to Script-->
	<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
	<script> AOS.init(); </script>
  <script>
    document.addEventListener("DOMContentLoaded", function() {
      const images = [
        "assets/images/members/lit.png",
        "assets/images/members/19.jpg",
        "assets/images/members/about-image.jpg"
      ];
      const contents = [
        {
          typingText: 'Welcome to LAWHILL',
          title: 'Premier Tax & Corporate Attorneys',
          description: 'LAWHILL is a fully fledged Tax and Corporate Law Firm based in Dar es Salaam, the Tanzania’s business city.',
          buttonText: 'Home',
          buttonLink: 'index.php'
        },
        {
          typingText: 'Expert Legal Advisors',
          title: 'Expert Legal Advisors',
          description: 'We provide expert legal advice to help you navigate complex legal matters.',
          buttonText: 'Expert',
          buttonLink: 'practise1.php'
        },
        {
          typingText: 'Your Trusted Partners',
          title: 'Your Trusted Partners',
          description: 'Trust us to be your reliable partners in all your legal needs.',
          buttonText: 'Contact Us',
          buttonLink: 'contact.php'
        }
      ];
      let currentIndex = 0;
      const heroElement = document.getElementById('hero');
      const heroTitle = document.getElementById('hero-title');
      const heroDescription = document.getElementById('hero-description');
      const heroButton = document.getElementById('hero-button');
      // Initialize Typed.js
      var typed = new Typed("#typing", {
        strings: [contents[0].typingText],
        typeSpeed: 50,
        showCursor: false
      });
      function changeBackgroundAndContent() {
        currentIndex = (currentIndex + 1) % images.length;
        heroElement.style.backgroundImage = `url(${images[currentIndex]})`;
        const content = contents[currentIndex];
        heroTitle.innerText = content.title;
        heroDescription.innerText = content.description;
        heroButton.innerText = content.buttonText;
        heroButton.href = content.buttonLink;
        // Re-initialize Typed.js for new content
        typed.destroy();
        typed = new Typed("#typing", {
          strings: [content.typingText],
          typeSpeed: 50,
          showCursor: false
        });
      }
      setInterval(changeBackgroundAndContent, 5000); // Change image and content every 2 seconds
    });
  </script>
	<?php include_once 'include/scripts.php'; ?>
</body>
</html>